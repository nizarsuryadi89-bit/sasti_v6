<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        color: white;
        margin-bottom: 1.25rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px -3px rgba(79, 70, 229, 0.15);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-soal {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        gap: 0.75rem;
    }

    .stat-icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .soal-card-inner {
        padding: 2.5rem 2rem 2rem 3rem;
        position: relative;
    }

    .soal-number {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--p-primary);
        color: white;
        font-weight: 800;
        position: absolute;
        left: -20px;
        top: 25px;
        box-shadow: 0 8px 20px -5px rgba(79, 70, 229, 0.5);
        font-size: 1.1rem;
        border: 4px solid white;
    }

    .opsi-item {
        padding: 1rem 1.25rem;
        border-radius: 14px;
        border: 1px solid #f1f5f9;
        margin-bottom: 0.75rem;
        transition: 0.2s;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        background: #fcfdfe;
    }

    .opsi-item.correct {
        background: #ecfdf5;
        border-color: #10b981;
        color: #065f46;
        font-weight: 600;
        position: relative;
    }

    .opsi-item.correct::after {
        content: '\F272';
        font-family: 'bootstrap-icons';
        position: absolute;
        right: 1.25rem;
        font-size: 1.1rem;
    }

    .soal-img {
        max-width: 100%;
        border-radius: 20px;
        margin-bottom: 2rem;
        border: 4px solid white;
        box-shadow: var(--card-shadow);
        max-height: 250px;
        object-fit: contain;
        display: block;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    .max-w-4xl {
        max-width: 900px;
        margin: 0 auto;
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }

        .soal-card-inner {
            padding: 2rem;
        }

        .soal-number {
            left: 1rem;
            top: -20px;
            border-width: 2px;
        }
    }
    .rich-content { line-height: 1.6; color: #334155; }
    .rich-content p { margin-bottom: 1rem; }
    .rich-content ul, .rich-content ol { padding-left: 1.5rem; margin-bottom: 1rem; }
    .rich-content table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; border: 1px solid #e2e8f0; }
    .rich-content table td, .rich-content table th { border: 1px solid #e2e8f0; padding: 0.75rem; }
    .rich-content blockquote { border-left: 4px solid #e2e8f0; padding-left: 1rem; color: #64748b; font-style: italic; margin-bottom: 1rem; }
    .rich-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 1rem 0; }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('kokurikuler/kelola_quiz')?>" class="btn btn-premium btn-premium-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <button class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportCSV">
        <i class="bi bi-file-earmark-excel"></i> Import Excel
    </button>
    <button class="btn btn-premium btn-premium-light shadow-sm" id="btnTambahSoal">
        <i class="bi bi-plus-circle-fill"></i> Tambah Pertanyaan
    </button>
    <?php
    $actions = ob_get_clean();

    $subtitle = htmlspecialchars($kuis->judul) . ' | Total ' . count($soal) . ' Butir Soal';
    if (isset($kuis->limit_soal) && $kuis->limit_soal > 0) {
        $subtitle .= ' <span class="badge bg-warning text-dark ms-2"><i class="bi bi-hash"></i> Tampil ' . (int) $kuis->limit_soal . ' soal/siswa</span>';
    }
    $rand_soal = !isset($kuis->random_soal) || (int) $kuis->random_soal === 1;
    if ($rand_soal) {
        $subtitle .= ' <span class="badge bg-info text-dark ms-1"><i class="bi bi-shuffle"></i> Acak per siswa</span>';
    }

    $this->load->view('components/header', [
        'title' => 'Kelola Bank Soal ✍️',
        'subtitle' => $subtitle,
        'actions' => $actions
    ]);
    ?>



    <!-- Question List Section -->
    <div class="max-w-4xl">
        <?php if (empty($soal)): ?>
        <div class="col-12 py-5 text-center">
            <div class="p-card p-5 border border-dashed text-center">
                <i class="bi bi-pencil-square display-1 text-muted opacity-25 mb-4 d-block"></i>
                <h5 class="fw-bold text-dark">Belum ada soal kuis</h5>
                <p class="text-muted">Mulai susun pertanyaan kuis Anda untuk menguji pemahaman siswa.</p>
            </div>
        </div>
        <?php
else:
    foreach ($soal as $i => $s): ?>
        <div class="p-card mb-5 reveal" style="overflow: visible;">
            <div class="soal-card-inner">
                <div class="soal-number">#
                    <?= $i + 1?>
                </div>

                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="pe-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <?php 
                            $ts = trim($s->tipe_soal);
                            if (empty($ts)) {
                                $ts = (!empty($s->opsi_a) || !empty($s->opsi_b)) ? 'pilihan_ganda' : 'isian';
                            }
                            ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 small fw-bold">
                                <?= strtoupper(str_replace('_', ' ', $ts))?>
                            </span>
                            <span
                                class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 small fw-bold">
                                <i class="bi bi-award-fill me-1"></i>
                                <?= $s->bobot ?? 1?> POINT
                            </span>
                        </div>
                        <div class="text-dark lh-base mt-2 rich-content">
                            <?= $s->pertanyaan ?>
                        </div>
                        <?php if ($s->materi): ?>
                        <small class="text-muted d-block mt-2"><i class="bi bi-tag-fill me-1"></i> Materi:
                            <?= htmlspecialchars($s->materi)?>
                        </small>
                        <?php
        endif; ?>
                    </div>
                    <div class="btn-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <button class="btn btn-white btn-sm px-3 py-2 btn-duplicate-soal" data-id="<?= $s->id?>"
                            style="border-right: 1px solid #f1f5f9;">
                            <i class="bi bi-files text-success me-1"></i> Duplikat
                        </button>
                        <button class="btn btn-white btn-sm px-3 py-2 btn-edit-soal" data-id="<?= $s->id?>"
                            style="border-right: 1px solid #f1f5f9;">
                            <i class="bi bi-pencil-square text-primary me-1"></i> Edit
                        </button>
                        <button class="btn btn-white btn-sm px-3 py-2 btn-delete-soal" data-id="<?= $s->id?>">
                            <i class="bi bi-trash3 text-danger me-1"></i> Hapus
                        </button>
                    </div>
                </div>

                <?php if ($s->foto): ?>
                <div class="p-2 bg-light rounded-4 mb-4 d-inline-block">
                    <img src="<?= base_url('assets/kuis/' . $s->foto)?>" class="soal-img mb-0" alt="Lampiran Soal">
                </div>
                <?php
        endif; ?>

                <div class="row g-3">
                    <?php if ($s->tipe_soal == 'matching'):
            $data = json_decode($s->matching_data, true);
            if ($data && isset($data['pairs'])):
                foreach ($data['pairs'] as $p): ?>
                    <div class="col-md-12">
                        <div
                            class="bg-light p-3 rounded-4 border-0 shadow-sm d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">
                                <?= htmlspecialchars($p['left'])?>
                            </span>
                            <div class="px-3 text-primary"><i class="bi bi-arrow-right-circle-fill fs-5"></i></div>
                            <span class="fw-bold text-primary">
                                <?= htmlspecialchars($p['right'])?>
                            </span>
                        </div>
                    </div>
                    <?php
                endforeach;
            endif; ?>
                    <?php
        elseif (in_array($ts, ['isian', 'isian_singkat', 'isian singkat'])): ?>
                    <div class="col-md-12">
                        <div class="bg-light p-4 rounded-4 border-0 shadow-sm">
                            <small class="text-muted d-block fw-bold text-uppercase mb-2"
                                style="font-size: 0.7rem;">Kunci Jawaban Isian / Angka:</small>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded-3">
                                    <i class="bi bi-check2-circle fs-5"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-0">
                                    <?= htmlspecialchars($s->jawaban_benar)?>
                                </h5>
                            </div>
                        </div>
                    </div>
                    <?php
        elseif (in_array($ts, ['essai', 'essay', 'uraian'])): ?>
                    <div class="col-md-12">
                        <div class="bg-light p-4 rounded-4 border-0 shadow-sm">
                            <small class="text-muted d-block fw-bold text-uppercase mb-2"
                                style="font-size: 0.7rem;">Referensi Jawaban Essai:</small>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 text-info p-2 rounded-3">
                                    <i class="bi bi-card-text fs-5"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-0">
                                    <?= htmlspecialchars($s->jawaban_benar)?>
                                </h5>
                            </div>
                        </div>
                    </div>
                    <?php
        else: ?>
                    <?php
            $answers = ($s->tipe_soal == 'ceklis') ? explode(',', $s->jawaban_benar) : [$s->jawaban_benar];
            foreach (['a', 'b', 'c', 'd', 'e'] as $o):
                $opsi_text = $s->{ 'opsi_' . $o};
                if (!$opsi_text)
                    continue;
                $letter = strtoupper($o);
                $is_correct = in_array($letter, $answers);
?>
                    <div class="col-md-6">
                        <div class="opsi-item <?= $is_correct ? 'correct shadow-sm' : ''?>">
                            <span class="me-3 fw-bold opacity-25" style="width: 20px;">
                                <?= $letter?>.
                            </span>
                            <span>
                                <?= $opsi_text ?>
                            </span>
                            <?php if (!empty($s->{'opsi_' . $o . '_foto'})): ?>
                                <div class="mt-2">
                                    <img src="<?= base_url('assets/kuis/' . $s->{'opsi_' . $o . '_foto'}) ?>" alt="Option <?= $letter ?> Image" style="max-height: 80px; border-radius: 4px;" />
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
            endforeach; ?>
                    <?php
        endif; ?>
                </div>
            </div>
        </div>
        <?php
    endforeach;
endif; ?>
    </div>
</div>

<!-- Modal Tambah/Edit Soal -->
<div class="modal fade" id="modalSoal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <form id="formTambahSoal" action="<?= base_url('kokurikuler/simpan_soal')?>" method="post" enctype="multipart/form-data" novalidate>
                <div class="modal-header border-0 p-4 bg-primary text-white" id="modalHeaderSoal"
                    style="border-radius: 28px 28px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-4 p-2 me-3">
                            <i class="bi bi-pencil-fill fs-4" id="modalIcon"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalTitleSoal">Tambah Pertanyaan Baru</h5>
                            <small class="opacity-75" id="modalSubtitle">Susun butir soal evaluasi</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light bg-opacity-50" style="max-height: 70vh; overflow-y: auto;">
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id?>">
                    <input type="hidden" name="soal_id" id="form_soal_id" value="">

                    <!-- Meta Akademik (Point, KD, Materi) -->
                    <div class="p-4 bg-white rounded-4 shadow-sm mb-4 border-start border-primary border-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Jenis
                                    Soal</label>
                                <select name="tipe_soal" id="tipe_soal"
                                    class="form-select rounded-3 border-0 bg-light fw-bold py-2">
                                    <option value="pilihan_ganda">Pilihan Ganda</option>
                                    <option value="ceklis">Ceklis (Ganda Kompleks)</option>
                                    <option value="isian">Isian / Angka (Singkat)</option>
                                    <option value="essai">Essai / Uraian (Panjang)</option>
                                    <option value="matching">Menjodohkan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Bobot
                                    Point</label>
                                <input type="number" name="bobot" id="form_bobot"
                                    class="form-control rounded-3 border-0 bg-light fw-bold py-2 text-center" value="1"
                                    min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Buku
                                    Sumber</label>
                                <input type="text" name="buku_sumber" id="form_buku_sumber"
                                    class="form-control rounded-3 border-0 bg-light py-2" placeholder="Nama Buku...">
                            </div>
                            <div class="col-md-12 mt-3">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Capaian
                                    Pembelajaran (CP)</label>
                                <input type="text" name="kd" id="form_kd" list="list_cp"
                                    class="form-control rounded-3 border-0 bg-light py-2"
                                    placeholder="Pilih atau ketik Capaian baru...">
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Materi
                                    Soal</label>
                                <input type="text" name="materi" id="form_materi"
                                    class="form-control rounded-3 border-0 bg-light py-2"
                                    placeholder="Contoh: Ide Pokok Paragraf">
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Tujuan
                                    Pembelajaran (TP)</label>
                                <input type="text" name="indikator" id="form_indikator" list="list_tp"
                                    class="form-control rounded-3 border-0 bg-light py-2"
                                    placeholder="Pilih atau ketik Tujuan baru...">
                            </div>
                        </div>
                    </div>

                    <div id="section-umum">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pertanyaan / Narasi
                                Soal</label>
                            <textarea name="pertanyaan" id="form_pertanyaan"
    class="form-control rounded-4 p-3 border-0 shadow-sm" rows="5"
    placeholder="Tuliskan pertanyaan di sini..."></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Foto/Gambar
                                (Opsional)</label>
                            <input type="file" name="foto" class="form-control rounded-4 px-3 py-2 border-0 shadow-sm"
                                accept="image/*">
                            <div id="edit-img-preview" class="mt-2" style="display:none;">
                                <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                                <img src="" id="img_preview" style="height: 60px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>

                    <!-- Layout untuk Pilihan Ganda & Ceklis -->
                    <div id="layout-pilihan" class="p-3 bg-white rounded-4 shadow-sm mb-4">
                        <div class="row g-3 mb-4">
                            <?php foreach (['a', 'b', 'c', 'd', 'e'] as $l): ?>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-muted">OPSI <?= strtoupper($l) ?></label>
                                    <textarea name="opsi_<?= $l ?>" id="form_opsi_<?= $l ?>" class="summernote-opsi"></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div id="section-jawaban-tunggal">
                            <label class="form-label fw-bold text-primary small text-uppercase d-block mb-2">Kunci
                                Jawaban Benar</label>
                            <select name="jawaban_benar_tunggal" id="form_jawaban_tunggal"
                                class="form-select rounded-pill shadow-sm border-0 fw-bold py-2 bg-primary bg-opacity-10 text-primary">
                                <?php foreach (['A', 'B', 'C', 'D', 'E'] as $l): ?>
                                <option value="<?= $l?>">PILIHAN
                                    <?= $l?>
                                </option>
                                <?php
endforeach; ?>
                            </select>
                        </div>

                        <div id="section-jawaban-kompleks" style="display:none;">
                            <label class="form-label fw-bold text-primary small text-uppercase d-block mb-3">Kunci
                                Jawaban (Pilih minimal satu)</label>
                            <div class="d-flex flex-wrap gap-4 px-2">
                                <?php foreach (['A', 'B', 'C', 'D', 'E'] as $l): ?>
                                <div class="form-check">
                                    <input class="form-check-input border-primary form_jawaban_multi" type="checkbox"
                                        name="jawaban_benar_multi[]" value="<?= $l?>" id="chk_<?= $l?>">
                                    <label class="form-check-label fw-bold text-primary" for="chk_<?= $l?>">
                                        <?= $l?>
                                    </label>
                                </div>
                                <?php
endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Layout untuk Isian -->
                    <div id="layout-isian" style="display:none;" class="p-4 bg-white rounded-4 shadow-sm mb-4">
                        <label class="form-label fw-bold text-primary small text-uppercase d-block mb-2">Kunci Jawaban
                            Isian / Angka</label>
                        <input type="text" name="jawaban_isian" id="form_jawaban_isian"
                            class="form-control rounded-pill border bg-light py-3 px-4 fw-bold text-primary"
                            placeholder="Masukkan jawaban yang benar...">
                    </div>

                    <!-- Layout untuk Matching -->
                    <div id="layout-matching" style="display:none;" class="p-4 bg-white rounded-4 shadow-sm mb-4">
                        <label class="form-label fw-bold text-primary small text-uppercase d-block mb-3">Pasangan
                            Jawaban (Matching)</label>
                        <div id="matching-container"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-2 fw-bold"
                            onclick="addMatchRow()">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Pasangan
                        </button>
                    </div>

                </div>
                <div class="modal-footer border-0 p-4 bg-light" style="border-radius: 0 0 28px 28px;">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm"
                        id="btnSubmitSoal">
                        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Soal ke Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="modalImportCSV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <form action="<?= base_url('kokurikuler/import_soal_csv')?>" method="post" enctype="multipart/form-data">
                <div class="modal-header border-0 p-4 bg-success text-white" style="border-radius: 28px 28px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-4 p-2 me-3">
                            <i class="bi bi-file-earmark-excel fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Import Soal Massal</h5>
                            <small class="opacity-75">Gunakan file Microsoft Excel (.xlsx)</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id?>">
                    <div class="alert alert-info rounded-4 small border-0 bg-info bg-opacity-10 text-info mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Format Wajib 13 Kolom!</strong> Silakan <strong>Unduh Template</strong> terlebih dahulu. Pastikan format kolom tidak diubah. Tipe soal harus diisi: <code>pilihan_ganda</code>, <code>ceklis</code>, <code>isian</code>, atau <code>essai</code>.
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pilih File Excel (.xlsx)</label>
                        <input type="file" name="file_csv" class="form-control rounded-4 px-3 py-2 border-0 shadow-sm"
                            accept=".csv, .xlsx, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                    </div>

                    <a href="<?= base_url('kokurikuler/download_template_soal')?>"
                        class="btn btn-light w-100 rounded-pill py-2 fw-bold text-success border">
                        <i class="bi bi-download me-2"></i> Download Template Excel (.xlsx)
                    </a>
                </div>
                <div class="modal-footer border-0 p-4 bg-light" style="border-radius: 0 0 28px 28px;">
                    <button type="submit" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload & Import Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bank Soal -->
<div class="modal fade" id="modalBankSoal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <form action="<?= base_url('kokurikuler/import_soal_bank') ?>" method="post">
                <div class="modal-header border-0 p-4 bg-dark text-white" style="border-radius: 28px 28px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-4 p-2 me-3">
                            <i class="bi bi-archive-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Ambil dari Bank Soal</h5>
                            <small class="opacity-75">Koleksi soal dari kuis lain</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tableBankSoal">
                            <thead class="bg-light">
                                <tr>
                                    <th width="40" class="text-center">
                                        <input type="checkbox" id="checkAllBank" class="form-check-input">
                                    </th>
                                    <th>Pertanyaan</th>
                                    <th>Tipe</th>
                                    <th>Dari Kuis</th>
                                    <th>Pembuat</th>
                                    <th>Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($bank_soal as $bs): ?>
                                <tr class="<?= !empty($bs->is_duplikat) ? 'table-warning' : '' ?>">
                                    <td class="text-center">
                                        <input type="checkbox" name="soal_ids[]" value="<?= $bs->id ?>" class="form-check-input check-bank" <?= !empty($bs->is_duplikat) ? 'disabled' : '' ?>>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark mb-1"><?= mb_strimwidth(strip_tags($bs->pertanyaan), 0, 100, "...") ?></div>
                                        <small class="text-muted d-block"><?= $bs->materi ?: '-' ?></small>
                                        <?php if (!empty($bs->is_duplikat)): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle mt-2">Sudah ada di kuis ini</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark rounded-pill border"><?= strtoupper(str_replace('_', ' ', $bs->tipe_soal)) ?></span>
                                    </td>
                                    <td><small><?= $bs->nama_kuis ?></small></td>
                                    <td><small class="fw-semibold text-dark"><?= htmlspecialchars($bs->pembuat ?? '-') ?></small></td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary"><?= $bs->nama_kelas ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light" style="border-radius: 0 0 28px 28px;">
                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-3 fw-bold shadow-sm">
                        <i class="bi bi-cloud-arrow-down-fill me-2"></i> Impor Soal Terpilih
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Floating Stats & Action Button -->
<?php
$total_poin = array_sum(array_column($soal, 'bobot'));
?>
<div class="d-flex flex-column align-items-end gap-2" style="position: fixed; bottom: 30px; right: 30px; z-index: 999;">
    <!-- Floating Stats Compact -->
    <div class="d-flex justify-content-end gap-3 px-4 py-2 shadow-sm align-items-center" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 50px; border: 1px solid rgba(0,0,0,0.08);">
        <div class="d-flex align-items-center gap-2" title="Total Soal">
            <i class="bi bi-patch-question-fill text-primary"></i>
            <span class="fw-bold text-dark" style="font-size: 0.85rem;"><?= count($soal)?> Soal</span>
        </div>
        <div class="vr" style="opacity: 0.15;"></div>
        <div class="d-flex align-items-center gap-2" title="Total Point">
            <i class="bi bi-star-fill text-success"></i>
            <span class="fw-bold text-dark" style="font-size: 0.85rem;"><?= $total_poin?> Poin</span>
        </div>
        <div class="vr d-none d-md-block" style="opacity: 0.15;"></div>
        <div class="d-flex align-items-center gap-2 d-none d-md-flex" title="Durasi Kuis">
            <i class="bi bi-stopwatch-fill text-warning"></i>
            <span class="fw-bold text-dark" style="font-size: 0.85rem;"><?= $kuis->durasi_menit?> Menit</span>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button class="btn btn-primary shadow-lg d-flex align-items-center" id="btnTambahSoalFAB" style="border-radius: 50px; padding: 12px 24px; font-weight: bold; font-size: 15px; gap: 8px;">
        <i class="bi bi-plus-lg fs-5"></i> Tambah Pertanyaan
    </button>
</div>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    function cleanWordJunk(html) {
        if (!html) return html;
        // Hapus komentar MS Word (<!--[if gte mso 9]> ... <![endif]-->)
        html = html.replace(/<!--[\s\S]*?-->/gi, '');
        // Hapus tag spesifik MS Word
        html = html.replace(/<\/?(w|m|o|v):[^>]*>/gi, '');
        // Hapus tag XML
        html = html.replace(/<xml[\s\S]*?<\/xml>/gi, '');
        // Hapus style dan meta tag bawaan Word
        html = html.replace(/<style[^>]*>[\s\S]*?<\/style>/gi, '');
        html = html.replace(/<meta[^>]*>/gi, '');
        html = html.replace(/<link[^>]*>/gi, '');
        // Hapus class MS Word
        html = html.replace(/ class="?Mso[a-zA-Z0-9-]*"?/gi, '');
        // Hapus gambar base64 (jika ada yang lolos) karena bikin payload raksasa & diblokir WAF
        html = html.replace(/<img[^>]+src="data:image\/[^;]+;base64[^>]*>/gi, '<br><span class="text-danger">[Gambar dari Word dihapus otomatis. Silakan upload gambar melalui tombol Picture di editor]</span><br>');
        return html;
    }

    $(document).ready(function() {
        $('#formTambahSoal').on('submit', function() {
            let rawPertanyaan = $('#form_pertanyaan').summernote('code');
            $('#form_pertanyaan').val(cleanWordJunk(rawPertanyaan));

            ['a','b','c','d','e'].forEach(l => {
                let rawOpsi = $('#form_opsi_' + l).summernote('code');
                $('#form_opsi_' + l).val(cleanWordJunk(rawOpsi));
            });
        });


        $('#form_pertanyaan').summernote({
            placeholder: 'Tuliskan pertanyaan di sini atau Copy-Paste (Ctrl+V) gambar/screenshot soal...',
            tabsize: 2,
            height: 250,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear', 'superscript', 'subscript']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    let $editor = $(this);
                    for(let i=0; i < files.length; i++) {
                        let data = new FormData();
                        data.append("image", files[i]);
                        $.ajax({
                            url: "<?= base_url('kokurikuler/upload_summernote_image') ?>",
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: data,
                            type: "post",
                            success: function(url) {
                                let img = $('<img>').attr('src', url).css('max-width', '100%');
                                $editor.summernote('insertNode', img[0]);
                            },
                            error: function(data) {
                                alert("Gagal mengupload gambar. Error: " + data.statusText);
                            }
                        });
                    }
                }
            }
        });

        $('.summernote-opsi').summernote({
            placeholder: 'Teks opsi atau paste gambar...',
            tabsize: 2,
            height: 120,
            toolbar: [
                ['font', ['bold', 'italic', 'superscript', 'subscript', 'clear']],
                ['insert', ['picture']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    let $editor = $(this);
                    for(let i=0; i < files.length; i++) {
                        let data = new FormData();
                        data.append("image", files[i]);
                        $.ajax({
                            url: "<?= base_url('kokurikuler/upload_summernote_image') ?>",
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: data,
                            type: "post",
                            success: function(url) {
                                let img = $('<img>').attr('src', url).css('max-width', '100%');
                                $editor.summernote('insertNode', img[0]);
                            },
                            error: function(data) {
                                alert("Gagal mengupload gambar. Error: " + data.statusText);
                            }
                        });
                    }
                }
            }
        });
    });

    $(document).ready(function () {
        $('#tipe_soal').change(function () {
            const tipe = $(this).val();
            $('#layout-pilihan, #layout-matching, #layout-isian, #section-jawaban-tunggal, #section-jawaban-kompleks').hide();

            if (tipe === 'pilihan_ganda') {
                $('#layout-pilihan, #section-jawaban-tunggal').show();
            } else if (tipe === 'ceklis') {
                $('#layout-pilihan, #section-jawaban-kompleks').show();
            } else if (tipe === 'matching') {
                $('#layout-matching').show();
            } else if (tipe === 'isian' || tipe === 'essai') {
                $('#layout-isian').show();
                if (tipe === 'essai') {
                    $('#layout-isian label').text('Referensi Jawaban Essai (Opsional)');
                    $('#form_jawaban_isian').attr('placeholder', 'Tuliskan poin kunci jawaban di sini...');
                } else {
                    $('#layout-isian label').text('Kunci Jawaban Isian / Angka');
                    $('#form_jawaban_isian').attr('placeholder', 'Masukkan jawaban yang benar...');
                }
            }
        });

        // Bank Soal Scripts
        if ($.fn.DataTable.isDataTable('#tableBankSoal')) {
            $('#tableBankSoal').DataTable().destroy();
        }
        $('#tableBankSoal').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            language: {
                search: "Cari Soal:",
                lengthMenu: "Tampilkan _MENU_ soal",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ soal",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Lanjut",
                    previous: "Balik"
                }
            }
        });

        $('#checkAllBank').click(function() {
            $('.check-bank').not(':disabled').prop('checked', this.checked);
        });

        // Reset Modal for Add
        $('#btnTambahSoal, #btnTambahSoalFAB').click(function () {
            $('#form_soal_id').val('');
            $('#modalTitleSoal').text('Tambah Pertanyaan Baru');
            $('#modalSubtitle').text('Susun butir soal evaluasi');
            $('#modalHeaderSoal').removeClass('bg-warning').addClass('bg-primary');
            $('#btnSubmitSoal').html('<i class="bi bi-plus-circle-fill me-2"></i> Tambah Soal ke Kuis');
            $('#form_pertanyaan').val('');
            $('#form_bobot').val('1');
            $('#form_kd, #form_materi, #form_indikator, #form_buku_sumber').val('');
            $('#edit-img-preview').hide();
            $('input[type="text"]').val('');
            $('.form_jawaban_multi').prop('checked', false);
            $('#tipe_soal').val('pilihan_ganda').trigger('change');
            $('#form_points').val(10);
            
            // Clear editor
            $('#form_pertanyaan').summernote('code', '');
            ['a', 'b', 'c', 'd', 'e'].forEach(l => $('#form_opsi_' + l).summernote('code', ''));
            $('#modalSoal').modal('show');
        });

        // Handle Edit
        $('.btn-edit-soal').click(function () {
            const id = $(this).data('id');
            $.get('<?= base_url("kokurikuler/get_soal_json/")?>' + id, function (res) {
                const s = JSON.parse(res);
                $('#form_soal_id').val(s.id);
                $('#modalTitleSoal').text('Edit Pertanyaan');
                $('#modalSubtitle').text('Sesuaikan data butir soal');
                $('#modalHeaderSoal').removeClass('bg-primary').addClass('bg-warning');
                $('#btnSubmitSoal').html('<i class="bi bi-save-fill me-2"></i> Simpan Perubahan');

                $('#form_pertanyaan').val(s.pertanyaan);
                $('#form_bobot').val(s.bobot || 1);
                $('#form_kd').val(s.kd);
                $('#form_materi').val(s.materi);
                $('#form_indikator').val(s.indikator);
                $('#form_buku_sumber').val(s.buku_sumber);

                // Set Editor Content
                $('#form_pertanyaan').summernote('code', s.pertanyaan);
                
                $('#form_bobot').val(s.bobot || 1);

                $('#tipe_soal').val(s.tipe_soal).trigger('change');

                if (s.foto) {
                    $('#img_preview').attr('src', '<?= base_url("assets/kuis/")?>' + s.foto);
                    $('#edit-img-preview').show();
                } else { $('#edit-img-preview').hide(); }

                if (s.tipe_soal === 'pilihan_ganda' || s.tipe_soal === 'ceklis') {
                    ['a', 'b', 'c', 'd', 'e'].forEach(l => {
                        $('#form_opsi_' + l).val(s['opsi_' + l]);
                        $('#form_opsi_' + l).summernote('code', s['opsi_' + l] || '');
                    });
                    if (s.tipe_soal === 'pilihan_ganda') {
                        $('#form_jawaban_tunggal').val(s.jawaban_benar);
                    } else {
                        const ans = s.jawaban_benar.split(',');
                        $('.form_jawaban_multi').prop('checked', false);
                        ans.forEach(a => {
                            if(a.trim()) $(`#chk_${a.trim().toUpperCase()}`).prop('checked', true);
                        });
                    }
                } else if (s.tipe_soal === 'isian' || s.tipe_soal === 'essai') {
                    $('#form_jawaban_isian').val(s.jawaban_benar);
                } else if (s.tipe_soal === 'matching') {
                    const data = JSON.parse(s.matching_data);
                    $('#matching-container').empty();
                    if (data.pairs) data.pairs.forEach(p => addMatchRow(p.left, p.right));
                }

                $('#modalSoal').modal('show');
            });
        });

        $('.btn-delete-soal').click(function () {
            const id = $(this).data('id');
            const card = $(this).closest('.p-card');
            if (confirm('Yakin ingin menghapus butir soal ini Permanen?')) {
                $.post('<?= base_url("kokurikuler/delete_soal_ajax/")?>' + id, function (res) {
                    const data = JSON.parse(res);
                    if (data.success) {
                        card.fadeOut(400, function () {
                            location.reload();
                        });
                    }
                });
            }
        });

        $('.btn-duplicate-soal').click(function () {
            const id = $(this).data('id');
            if (confirm('Yakin ingin menduplikat soal ini?')) {
                $.post('<?= base_url("kokurikuler/duplicate_soal_ajax/")?>' + id, function (res) {
                    const data = JSON.parse(res);
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal menduplikat soal.');
                    }
                });
            }
        });
    });

    function addMatchRow(l = '', r = '') {
        const html = `
        <div class="row g-2 mb-3 align-items-center matching-row">
            <div class="col-5">
                <input type="text" name="match_left[]" class="form-control rounded-3 border bg-light" value="${l}" placeholder="Item Kiri...">
            </div>
            <div class="col-2 text-center text-muted"><i class="bi bi-arrow-right-circle-fill fs-5"></i></div>
            <div class="col-5">
                <input type="text" name="match_right[]" class="form-control rounded-3 border bg-light" value="${r}" placeholder="Item Kanan...">
            </div>
        </div>
    `;
        $('#matching-container').append(html);
    }
</script>

<datalist id="list_cp">
    <?php foreach($bank_cp as $cp): ?>
        <option value="<?= htmlspecialchars($cp->isi) ?>"></option>
    <?php endforeach; ?>
</datalist>

<datalist id="list_tp">
    <?php foreach($bank_tp as $tp): ?>
        <option value="<?= htmlspecialchars($tp->isi) ?>"></option>
    <?php endforeach; ?>
</datalist>
