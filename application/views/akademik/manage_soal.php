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
        cursor: zoom-in;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .soal-img:hover {
        transform: scale(1.02);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .soal-card-inner img,
    .opsi-item img {
        cursor: zoom-in;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .soal-card-inner img:hover,
    .opsi-item img:hover {
        transform: scale(1.02);
    }

    .image-zoom-trigger {
        position: relative;
        display: inline-block;
        max-width: 100%;
        cursor: zoom-in;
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

    .hover-card {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e2e8f0 !important;
    }
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -5px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1 !important;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .opsi-box-card {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        transition: all 0.2s ease;
        background: #ffffff;
        overflow: hidden;
    }
    .opsi-box-card.is-correct-selected {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .opsi-box-card.is-correct-selected .opsi-card-header {
        background-color: #ecfdf5 !important;
    }
    .opsi-box-card.is-correct-selected .opsi-badge {
        background-color: #10b981 !important;
        color: #ffffff !important;
    }
    .extra-small {
        font-size: 0.72rem;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('akademik/kuis/' . $kuis->jadwal_id)?>" class="btn btn-premium btn-premium-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <a href="<?= base_url('akademik/cetak_kartu_soal/' . $kuis->id)?>" target="_blank"
        class="btn btn-premium btn-premium-light shadow-sm">
        <i class="bi bi-printer"></i> Cetak Kartu Soal
    </a>
    <a href="<?= base_url('akademik/cetak_lembar_soal/' . $kuis->id)?>" target="_blank"
        class="btn btn-premium btn-premium-light shadow-sm text-dark fw-semibold"
        title="Cetak naskah soal ujian kertas untuk siswa jika listrik padam atau tidak ada jaringan internet">
        <i class="bi bi-file-earmark-text-fill text-danger me-1"></i> Cetak Soal Ujian (Offline)
    </a>
    <button class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal"
        data-bs-target="#modalImportCSV">
        <i class="bi bi-file-earmark-excel"></i> Import Excel
    </button>
    <a href="<?= base_url('akademik/export_soal_excel/' . $kuis->id)?>"
        class="btn btn-premium btn-premium-light shadow-sm"
        title="Export soal ke Excel (.xlsx) agar dapat dibagikan dan diimport oleh guru lain se-MGMP">
        <i class="bi bi-file-earmark-arrow-down text-success"></i> Export Excel
    </a>
    <button class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal"
        data-bs-target="#modalBankSoal">
        <i class="bi bi-archive-fill"></i> Bank Soal
    </button>
    <button class="btn btn-warning text-dark rounded-pill fw-bold px-3 shadow-sm" id="btnTambahSoal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pertanyaan
    </button>
    <button class="btn btn-primary text-white rounded-pill fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGenerateAI">
        <i class="bi bi-magic me-1"></i> Generate AI
    </button>
    <?php
    $actions = ob_get_clean();

    $subtitle = htmlspecialchars($kuis->judul) . ' &bull; ' . count($soal) . ' Butir Soal di Bank';
    if (!empty($kuis->is_komposisi_soal) && !empty($kuis->komposisi_soal)) {
        $komposisi_badge = $this->Kuis_model->format_komposisi_label($kuis->komposisi_soal);
        if (!empty($komposisi_badge)) {
            $subtitle .= ' <span class="badge bg-info bg-opacity-25 text-white border border-white border-opacity-25 ms-2"><i class="bi bi-pie-chart-fill me-1"></i> Kuota Ujian: ' . htmlspecialchars($komposisi_badge) . '</span>';
        }
    } elseif(isset($kuis->limit_soal) && $kuis->limit_soal > 0) {
        $subtitle .= ' <span class="badge bg-warning text-dark ms-2"><i class="bi bi-shuffle"></i> Tampil ' . $kuis->limit_soal . ' Soal Acak/Siswa</span>';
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
        <div class="col-12 py-4">
            <div class="p-card p-4 p-md-5 border-0 text-center shadow-sm" style="border-radius: 24px;">
                <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-10 text-primary mb-3">
                    <i class="bi bi-pencil-square display-5"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Kuis Ini Belum Memiliki Soal</h4>
                <p class="text-muted mb-4 mx-auto" style="max-width: 520px; font-size: 0.9rem;">
                    Mulai buat butir pertanyaan evaluasi untuk siswa Anda. Pilih salah satu cara mudah di bawah ini untuk memulai:
                </p>
                <div class="row g-3 justify-content-center mx-auto" style="max-width: 820px;">
                    <div class="col-md-4">
                        <div class="card h-100 p-4 border bg-white rounded-4 text-center hover-card" onclick="$('#btnTambahSoal').click()" style="cursor: pointer;">
                            <div class="fs-1 text-primary mb-2"><i class="bi bi-pencil-fill"></i></div>
                            <h6 class="fw-bold text-dark mb-1">Tulis Soal Langsung</h6>
                            <p class="text-muted extra-small mb-3">Susun pilihan ganda, isian, esai, atau menjodohkan.</p>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill fw-bold w-100 mt-auto py-2">
                                <i class="bi bi-plus-lg me-1"></i> Buat Sekarang
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 p-4 border bg-white rounded-4 text-center hover-card" data-bs-toggle="modal" data-bs-target="#modalImportCSV" style="cursor: pointer;">
                            <div class="fs-1 text-success mb-2"><i class="bi bi-file-earmark-excel-fill"></i></div>
                            <h6 class="fw-bold text-dark mb-1">Import dari Excel</h6>
                            <p class="text-muted extra-small mb-3">Upload banyak butir soal sekaligus pakai file template.</p>
                            <button type="button" class="btn btn-sm btn-success rounded-pill fw-bold w-100 mt-auto py-2">
                                <i class="bi bi-cloud-arrow-up me-1"></i> Upload Excel
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 p-4 border bg-white rounded-4 text-center hover-card" data-bs-toggle="modal" data-bs-target="#modalBankSoal" style="cursor: pointer;">
                            <div class="fs-1 text-warning mb-2"><i class="bi bi-archive-fill"></i></div>
                            <h6 class="fw-bold text-dark mb-1">Ambil Bank Soal</h6>
                            <p class="text-muted extra-small mb-3">Salin butir soal dari kuis atau kelas yang sudah pernah dibuat.</p>
                            <button type="button" class="btn btn-sm btn-warning text-dark rounded-pill fw-bold w-100 mt-auto py-2">
                                <i class="bi bi-collection me-1"></i> Buka Bank
                            </button>
                        </div>
                    </div>
                </div>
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
                    <div class="btn-group shadow-sm flex-shrink-0" style="border-radius: 12px; overflow: hidden;">
                        <button class="btn btn-white btn-sm px-3 py-2 btn-duplicate-soal" data-id="<?= $s->id?>"
                            style="border-right: 1px solid #f1f5f9; white-space: nowrap;" title="Duplikat Soal">
                            <i class="bi bi-files text-success me-1"></i> Duplikat
                        </button>
                        <button class="btn btn-white btn-sm px-3 py-2 btn-edit-soal" data-id="<?= $s->id?>"
                            style="border-right: 1px solid #f1f5f9; white-space: nowrap;" title="Edit Soal">
                            <i class="bi bi-pencil-square text-primary me-1"></i> Edit
                        </button>
                        <button class="btn btn-white btn-sm px-3 py-2 btn-delete-soal" data-id="<?= $s->id?>" style="white-space: nowrap;" title="Hapus Soal">
                            <i class="bi bi-trash3 text-danger me-1"></i> Hapus
                        </button>
                    </div>
                </div>

                <?php if ($s->foto): ?>
                <div class="p-2 bg-light rounded-4 mb-4 d-inline-block">
                    <div class="image-zoom-trigger position-relative d-inline-block" data-zoom-src="<?= base_url('assets/kuis/' . $s->foto)?>" data-zoom-title="Lampiran Gambar Soal #<?= $no ?>">
                        <img src="<?= base_url('assets/kuis/' . $s->foto)?>" class="soal-img mb-0" alt="Lampiran Soal">
                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-50 translate-middle-x mb-2 px-3 py-1 rounded-pill" style="font-size: 0.72rem; pointer-events: none;"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk Zoom</span>
                    </div>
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
                                    <div class="image-zoom-trigger position-relative d-inline-block" data-zoom-src="<?= base_url('assets/kuis/' . $s->{'opsi_' . $o . '_foto'}) ?>" data-zoom-title="Gambar Opsi <?= $letter ?> - Soal #<?= $no ?>">
                                        <img src="<?= base_url('assets/kuis/' . $s->{'opsi_' . $o . '_foto'}) ?>" alt="Option <?= $letter ?> Image" style="max-height: 80px; border-radius: 4px;" />
                                        <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 end-0 m-1 px-1.5 py-0.5 rounded" style="font-size: 0.6rem; pointer-events: none;"><i class="bi bi-zoom-in"></i></span>
                                    </div>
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
    <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 1050px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <form id="formTambahSoal" action="<?= base_url('akademik/simpan_soal')?>" method="post" enctype="multipart/form-data" novalidate>
                <div class="modal-header border-0 p-4 bg-primary text-white" id="modalHeaderSoal"
                    style="border-radius: 28px 28px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-4 p-2 me-3" id="modalIconWrapper">
                            <i class="bi bi-pencil-fill fs-4" id="modalIcon"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalTitleSoal">Tambah Pertanyaan Baru</h5>
                            <small class="opacity-75" id="modalSubtitle">Susun butir soal evaluasi</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light bg-opacity-50" style="max-height: 75vh; overflow-y: auto;">
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id?>">
                    <input type="hidden" name="soal_id" id="form_soal_id" value="">

                    <!-- Card 1: Pengaturan Utama Soal (Jenis & Bobot) -->
                    <div class="p-3 bg-white rounded-4 shadow-sm mb-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-7">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">
                                    <i class="bi bi-tag-fill text-primary me-1"></i>Jenis Soal
                                </label>
                                <select name="tipe_soal" id="tipe_soal" class="form-select rounded-3 border-0 bg-light fw-bold py-2">
                                    <option value="pilihan_ganda">🔘 Pilihan Ganda (1 Jawaban Benar)</option>
                                    <option value="benar_salah">⚖️ Benar / Salah</option>
                                    <option value="ceklis">☑️ Ceklis (Ganda Kompleks / Banyak Jawaban)</option>
                                    <option value="isian">✏️ Isian Singkat / Angka</option>
                                    <option value="essai">📝 Essai / Uraian Bebas</option>
                                    <option value="matching">🔄 Menjodohkan (Matching Pairs)</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-1">
                                    <i class="bi bi-award-fill text-warning me-1"></i>Bobot Nilai / Poin
                                </label>
                                <div class="input-group">
                                    <input type="number" name="bobot" id="form_bobot" class="form-control rounded-start-3 border-0 bg-light fw-bold py-2 text-center" value="1" min="1">
                                    <span class="input-group-text border-0 bg-light text-muted small fw-semibold">Point</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Pertanyaan / Soal -->
                    <div id="section-umum" class="p-3 p-md-4 bg-white rounded-4 shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-dark small text-uppercase mb-0">
                                <i class="bi bi-question-circle-fill text-primary me-1"></i> Teks Pertanyaan Soal <span class="text-danger">*</span>
                            </label>
                            <span class="badge bg-light text-muted border extra-small">
                                <i class="bi bi-clipboard-check text-success me-1"></i>Bisa paste gambar (Ctrl+V) langsung
                            </span>
                        </div>
                        <textarea name="pertanyaan" id="form_pertanyaan" class="form-control rounded-4 p-3 border-0 shadow-sm" rows="4" placeholder="Tuliskan pertanyaan di sini..."></textarea>
                        
                        <div class="mt-3">
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light border text-secondary rounded-pill px-3 py-1 extra-small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUploadGambar">
                                    <i class="bi bi-image me-1 text-primary"></i> Lampirkan File Gambar Soal (Opsional)
                                </button>
                            </div>
                            <div class="collapse mt-2" id="collapseUploadGambar">
                                <div class="p-3 bg-light rounded-3 border">
                                    <input type="file" name="foto" class="form-control form-control-sm border-0 bg-white" accept="image/*">
                                    <div id="edit-img-preview" class="mt-2" style="display:none;">
                                        <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                                        <img src="" id="img_preview" style="height: 60px; border-radius: 8px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Layout Pilihan Ganda & Ceklis -->
                    <div id="layout-pilihan" class="p-3 p-md-4 bg-white rounded-4 shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">
                                    <i class="bi bi-ui-checks text-primary me-1"></i> Opsi Pilihan Jawaban
                                </h6>
                                <small class="text-muted extra-small">
                                    <span id="hint-pg">Tandai <strong class="text-success"><i class="bi bi-check-circle-fill"></i> Kunci Benar</strong> pada opsi yang benar.</span>
                                    <span id="hint-ceklis" class="d-none">Centang satu atau lebih opsi sebagai kunci jawaban benar.</span>
                                </small>
                            </div>
                            <!-- Toggle 4 Opsi vs 5 Opsi -->
                            <div class="btn-group btn-group-sm" role="group" id="btnGroupOpsiCount">
                                <button type="button" class="btn btn-outline-secondary active fw-semibold btn-opsi-toggle" data-count="5">5 Opsi (A-E)</button>
                                <button type="button" class="btn btn-outline-secondary fw-semibold btn-opsi-toggle" data-count="4">4 Opsi (A-D)</button>
                            </div>
                        </div>

                        <!-- Hidden select for backend compatibility -->
                        <select name="jawaban_benar_tunggal" id="form_jawaban_tunggal" class="d-none">
                            <option value="A" selected>A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>

                        <div class="row g-3">
                            <?php foreach (['a', 'b', 'c', 'd', 'e'] as $l): 
                                $upper = strtoupper($l);
                            ?>
                                <div class="col-md-6 <?= ($l === 'e') ? 'col-12' : '' ?>" id="col_opsi_<?= $l ?>">
                                    <div class="opsi-box-card h-100 d-flex flex-column <?= ($upper === 'A') ? 'is-correct-selected' : '' ?>" id="card_opsi_<?= $l ?>">
                                        <!-- Header bar of each option -->
                                        <div class="opsi-card-header d-flex justify-content-between align-items-center p-2.5 bg-light border-bottom">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-dark rounded-circle px-2 py-1 opsi-badge font-monospace"><?= $upper ?></span>
                                                <span class="fw-bold small text-secondary">PILIHAN <?= $upper ?></span>
                                            </div>

                                            <!-- Radio for PG (Single Answer) -->
                                            <div class="form-check form-check-inline mb-0 section-radio-opt">
                                                <input class="form-check-input radio-correct-opt cursor-pointer" type="radio" name="opt_correct_radio" value="<?= $upper ?>" id="rad_<?= $upper ?>" <?= ($upper === 'A') ? 'checked' : '' ?>>
                                                <label class="form-check-label fw-bold text-success cursor-pointer extra-small" for="rad_<?= $upper ?>">
                                                    <i class="bi bi-check-circle me-1"></i>Kunci Benar
                                                </label>
                                            </div>

                                            <!-- Checkbox for Ceklis (Multi Answer) -->
                                            <div class="form-check form-check-inline mb-0 section-check-opt d-none">
                                                <input class="form-check-input form_jawaban_multi border-primary cursor-pointer" type="checkbox" name="jawaban_benar_multi[]" value="<?= $upper ?>" id="chk_<?= $upper ?>">
                                                <label class="form-check-label fw-bold text-primary cursor-pointer extra-small" for="chk_<?= $upper ?>">
                                                    <i class="bi bi-check-square me-1"></i>Kunci Benar
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Summernote editor for Option -->
                                        <div class="p-2 flex-grow-1">
                                            <textarea name="opsi_<?= $l ?>" id="form_opsi_<?= $l ?>" class="summernote-opsi"></textarea>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Card 3.5: Layout Benar / Salah -->
                    <div id="layout-benarsalah" style="display:none;" class="p-3 p-md-4 bg-white rounded-4 shadow-sm mb-3">
                        <label class="form-label fw-bold text-primary small text-uppercase d-block mb-3">
                            <i class="bi bi-check-circle me-1"></i> Kunci Jawaban Benar/Salah
                        </label>
                        <div class="row g-3">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="jawaban_bs" id="bs_benar" value="A" autocomplete="off" checked>
                                <label class="btn btn-outline-success w-100 py-3 fw-bold rounded-4" for="bs_benar">
                                    <i class="bi bi-check-lg fs-4 d-block mb-1"></i> BENAR
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="jawaban_bs" id="bs_salah" value="B" autocomplete="off">
                                <label class="btn btn-outline-danger w-100 py-3 fw-bold rounded-4" for="bs_salah">
                                    <i class="bi bi-x-lg fs-4 d-block mb-1"></i> SALAH
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Layout Isian / Essai -->
                    <div id="layout-isian" style="display:none;" class="p-4 bg-white rounded-4 shadow-sm mb-3">
                        <label class="form-label fw-bold text-primary small text-uppercase d-block mb-2">
                            <i class="bi bi-key-fill me-1"></i> <span id="label_jawaban_isian">Kunci Jawaban Isian / Angka</span>
                        </label>
                        <input type="text" name="jawaban_isian" id="form_jawaban_isian"
                            class="form-control rounded-pill border bg-light py-2.5 px-4 fw-bold text-primary"
                            placeholder="Masukkan jawaban yang benar...">
                    </div>

                    <!-- Card 5: Layout Matching -->
                    <div id="layout-matching" style="display:none;" class="p-4 bg-white rounded-4 shadow-sm mb-3">
                        <label class="form-label fw-bold text-primary small text-uppercase d-block mb-3">
                            <i class="bi bi-arrow-left-right me-1"></i> Pasangan Jawaban (Matching)
                        </label>
                        <div id="matching-container"></div>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-2 fw-bold"
                            onclick="addMatchRow()">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Pasangan
                        </button>
                    </div>

                    <!-- Card 6: Collapsible Kurikulum & Analisis Soal (CP, TP, Materi, Buku Sumber) (Opsional) -->
                    <div class="accordion mb-3" id="accordionMetaSoal">
                        <div class="accordion-item border-0 bg-white rounded-4 shadow-sm overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light text-secondary py-2.5 px-3 fw-bold small" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMeta">
                                    <i class="bi bi-mortarboard me-2 text-primary"></i> Data Kurikulum & Analisis Soal (CP, TP, Materi, Buku Sumber) <span class="badge bg-light text-muted border ms-2">Opsional</span>
                                </button>
                            </h2>
                            <div id="collapseMeta" class="accordion-collapse collapse" data-bs-parent="#accordionMetaSoal">
                                <div class="accordion-body p-3 bg-white">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold extra-small text-muted text-uppercase mb-1">Capaian Pembelajaran (CP)</label>
                                            <input type="text" name="kd" id="form_kd" list="list_cp"
                                                class="form-control rounded-3 border-0 bg-light py-2"
                                                placeholder="Pilih atau ketik Capaian baru...">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold extra-small text-muted text-uppercase mb-1">Tujuan Pembelajaran (TP)</label>
                                            <input type="text" name="indikator" id="form_indikator" list="list_tp"
                                                class="form-control rounded-3 border-0 bg-light py-2"
                                                placeholder="Pilih atau ketik Tujuan baru...">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold extra-small text-muted text-uppercase mb-1">Materi Soal</label>
                                            <input type="text" name="materi" id="form_materi"
                                                class="form-control rounded-3 border-0 bg-light py-2"
                                                placeholder="Contoh: Operasi Aljabar">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold extra-small text-muted text-uppercase mb-1">Buku Sumber / Referensi</label>
                                            <input type="text" name="buku_sumber" id="form_buku_sumber"
                                                class="form-control rounded-3 border-0 bg-light py-2" placeholder="Nama Buku Paket...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-0 p-3 p-md-4 bg-light d-flex justify-content-between align-items-center" style="border-radius: 0 0 28px 28px;">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2.5 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2.5 fw-bold shadow-sm"
                        id="btnSubmitSoal">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Soal ke Kuis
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
            <form action="<?= base_url('akademik/import_soal_csv')?>" method="post" enctype="multipart/form-data">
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

                    <a href="<?= base_url('akademik/download_template_soal')?>"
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
            <form action="<?= base_url('akademik/import_soal_bank') ?>" method="post">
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

<!-- KaTeX & Summernote Math Plugin -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.9.0/katex.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.9.0/katex.min.js"></script>
<script src="<?= base_url('assets/summernote-math.js') ?>"></script>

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
            height: 240,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear', 'superscript', 'subscript']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'math']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    let $editor = $(this);
                    for(let i=0; i < files.length; i++) {
                        let data = new FormData();
                        data.append("image", files[i]);
                        $.ajax({
                            url: "<?= base_url('akademik/upload_summernote_image') ?>",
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
            height: 110,
            toolbar: [
                ['font', ['bold', 'italic', 'superscript', 'subscript', 'clear']],
                ['insert', ['picture', 'math']],
                ['view', ['codeview']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    let $editor = $(this);
                    for(let i=0; i < files.length; i++) {
                        let data = new FormData();
                        data.append("image", files[i]);
                        $.ajax({
                            url: "<?= base_url('akademik/upload_summernote_image') ?>",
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
            $('#layout-pilihan, #layout-matching, #layout-isian, #layout-benarsalah').hide();
            $('.section-radio-opt, .section-check-opt').addClass('d-none');
            $('#hint-pg, #hint-ceklis').addClass('d-none');
            $('#btnGroupOpsiCount').show();

            if (tipe === 'pilihan_ganda') {
                $('#layout-pilihan').show();
                $('.section-radio-opt').removeClass('d-none');
                $('#hint-pg').removeClass('d-none');
            } else if (tipe === 'ceklis') {
                $('#layout-pilihan').show();
                $('.section-check-opt').removeClass('d-none');
                $('#hint-ceklis').removeClass('d-none');
            } else if (tipe === 'benar_salah') {
                $('#layout-benarsalah').show();
                $('#btnGroupOpsiCount').hide();
            } else if (tipe === 'matching') {
                $('#layout-matching').show();
                $('#btnGroupOpsiCount').hide();
            } else if (tipe === 'isian' || tipe === 'essai') {
                $('#layout-isian').show();
                $('#btnGroupOpsiCount').hide();
                if (tipe === 'essai') {
                    $('#label_jawaban_isian').text('Referensi / Kunci Jawaban Essai (Opsional)');
                    $('#form_jawaban_isian').attr('placeholder', 'Tuliskan poin-poin kunci jawaban di sini...');
                } else {
                    $('#label_jawaban_isian').text('Kunci Jawaban Isian Singkat / Angka');
                    $('#form_jawaban_isian').attr('placeholder', 'Masukkan jawaban yang benar...');
                }
            }
        });

        // Direct answer selection handlers
        $(document).on('change', '.radio-correct-opt', function() {
            const val = $(this).val();
            $('#form_jawaban_tunggal').val(val);
            $('.opsi-box-card').removeClass('is-correct-selected');
            $(this).closest('.opsi-box-card').addClass('is-correct-selected');
        });

        $(document).on('change', '.form_jawaban_multi', function() {
            if (this.checked) {
                $(this).closest('.opsi-box-card').addClass('is-correct-selected');
            } else {
                $(this).closest('.opsi-box-card').removeClass('is-correct-selected');
            }
        });

        // 4 vs 5 options toggle
        $(document).on('click', '.btn-opsi-toggle', function() {
            $('.btn-opsi-toggle').removeClass('active');
            $(this).addClass('active');
            const count = parseInt($(this).data('count'));
            if (count === 4) {
                $('#col_opsi_e').addClass('d-none');
                if ($('#rad_E').is(':checked')) {
                    $('#rad_D').prop('checked', true).trigger('change');
                }
            } else {
                $('#col_opsi_e').removeClass('d-none');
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
            $('#modalIcon').attr('class', 'bi bi-pencil-fill fs-4');
            $('#btnSubmitSoal').html('<i class="bi bi-check2-circle me-2"></i> Simpan Soal ke Kuis');
            $('#form_pertanyaan').val('');
            $('#form_bobot').val('1');
            $('#form_kd, #form_materi, #form_indikator, #form_buku_sumber').val('');
            $('#edit-img-preview').hide();
            $('input[type="text"]').val('');
            $('.form_jawaban_multi').prop('checked', false);
            $('.opsi-box-card').removeClass('is-correct-selected');
            $('#tipe_soal').val('pilihan_ganda').trigger('change');
            $('#rad_A').prop('checked', true).trigger('change');
            $('#bs_benar').prop('checked', true);
            $('.btn-opsi-toggle[data-count="5"]').click();
            $('#collapseMeta').collapse('hide');
            $('#collapseUploadGambar').collapse('hide');
            
            // Clear editor
            $('#form_pertanyaan').summernote('code', '');
            ['a', 'b', 'c', 'd', 'e'].forEach(l => $('#form_opsi_' + l).summernote('code', ''));
            $('#modalSoal').modal('show');
        });

        // Handle Edit
        $('.btn-edit-soal').click(function () {
            const id = $(this).data('id');
            $.get('<?= base_url("akademik/get_soal_json/")?>' + id, function (res) {
                const s = JSON.parse(res);
                $('#form_soal_id').val(s.id);
                $('#modalTitleSoal').text('Edit Pertanyaan');
                $('#modalSubtitle').text('Sesuaikan data butir soal');
                $('#modalHeaderSoal').removeClass('bg-primary').addClass('bg-warning');
                $('#modalIcon').attr('class', 'bi bi-pencil-fill fs-4');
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
                    $('#collapseUploadGambar').collapse('show');
                } else { 
                    $('#edit-img-preview').hide();
                    $('#collapseUploadGambar').collapse('hide');
                }

                if (s.tipe_soal === 'pilihan_ganda' || s.tipe_soal === 'ceklis') {
                    ['a', 'b', 'c', 'd', 'e'].forEach(l => {
                        $('#form_opsi_' + l).val(s['opsi_' + l]);
                        $('#form_opsi_' + l).summernote('code', s['opsi_' + l] || '');
                    });
                    if (s.tipe_soal === 'pilihan_ganda') {
                        const ans = (s.jawaban_benar || 'A').trim().toUpperCase();
                        $('#form_jawaban_tunggal').val(ans);
                        $(`#rad_${ans}`).prop('checked', true).trigger('change');
                    } else {
                        const ans = (s.jawaban_benar || '').split(',');
                        $('.form_jawaban_multi').prop('checked', false);
                        $('.opsi-box-card').removeClass('is-correct-selected');
                        ans.forEach(a => {
                            if(a.trim()) $(`#chk_${a.trim().toUpperCase()}`).prop('checked', true).trigger('change');
                        });
                    }

                    if (!s.opsi_e && s.jawaban_benar !== 'E') {
                        $('.btn-opsi-toggle[data-count="4"]').click();
                    } else {
                        $('.btn-opsi-toggle[data-count="5"]').click();
                    }
                } else if (s.tipe_soal === 'isian' || s.tipe_soal === 'essai') {
                    $('#form_jawaban_isian').val(s.jawaban_benar);
                } else if (s.tipe_soal === 'benar_salah') {
                    if (s.jawaban_benar === 'A') {
                        $('#bs_benar').prop('checked', true);
                    } else {
                        $('#bs_salah').prop('checked', true);
                    }
                } else if (s.tipe_soal === 'matching') {
                    const data = JSON.parse(s.matching_data);
                    $('#matching-container').empty();
                    if (data.pairs) data.pairs.forEach(p => addMatchRow(p.left, p.right));
                }

                // Auto-open curriculum accordion if metadata is filled
                if (s.kd || s.materi || s.indikator || s.buku_sumber) {
                    $('#collapseMeta').collapse('show');
                } else {
                    $('#collapseMeta').collapse('hide');
                }

                $('#modalSoal').modal('show');
            });
        });

        $('.btn-delete-soal').click(function () {
            const id = $(this).data('id');
            const card = $(this).closest('.p-card');
            
            Swal.fire({
                title: 'Hapus Soal?',
                text: "Butir soal ini akan dihapus secara permanen dan tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    $.post('<?= base_url("akademik/delete_soal_ajax/")?>' + id, function (res) {
                        const data = JSON.parse(res);
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: 'Soal berhasil dihapus.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                card.fadeOut(400, function () {
                                    location.reload();
                                });
                            });
                        } else {
                            Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus.', 'error');
                        }
                    }).fail(function() {
                        Swal.fire('Error!', 'Terjadi kesalahan jaringan.', 'error');
                    });
                }
            });
        });

        $(document).on('click', '.btn-duplicate-soal', function () {
            const id = $(this).data('id');
            const $btn = $(this);
            
            Swal.fire({
                title: 'Duplikat Soal?',
                text: 'Salinan baru dari butir soal ini akan ditambahkan ke kuis ini.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-files me-1"></i> Ya, Duplikat!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyalin...');
                    
                    Swal.fire({
                        title: 'Menduplikat Soal...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    $.post('<?= base_url("akademik/duplicate_soal_ajax/")?>' + id, function (res) {
                        const data = typeof res === 'object' ? res : JSON.parse(res);
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Soal berhasil diduplikat.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal!', 'Gagal menduplikat soal.', 'error');
                            $btn.prop('disabled', false).html('<i class="bi bi-files text-success me-1"></i> Duplikat');
                        }
                    }).fail(function () {
                        Swal.fire('Error!', 'Terjadi kesalahan jaringan.', 'error');
                        $btn.prop('disabled', false).html('<i class="bi bi-files text-success me-1"></i> Duplikat');
                    });
                }
            });
        });
    });

    function addMatchRow(l = '', r = '') {
        const html = `
        <div class="row g-2 mb-3 align-items-center matching-row">
            <div class="col-5">
                <input type="text" name="match_left[]" class="form-control rounded-3 border bg-light" value="${l}" placeholder="Item Kiri...">
            </div>
            <div class="col-1 text-center text-muted"><i class="bi bi-arrow-right-circle-fill fs-5"></i></div>
            <div class="col-5">
                <input type="text" name="match_right[]" class="form-control rounded-3 border bg-light" value="${r}" placeholder="Item Kanan...">
            </div>
            <div class="col-1 text-center">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-1" style="width: 30px; height: 30px; line-height: 1;" onclick="$(this).closest('.matching-row').remove()" title="Hapus Baris">
                    <i class="bi bi-trash"></i>
                </button>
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

<!-- Modal Generate AI -->
<div class="modal fade" id="modalGenerateAI" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom-0" style="background: linear-gradient(135deg, #8b5cf6 0%, #4f46e5 100%); color: white;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-magic me-2"></i>Generate Soal dengan AI (Gemini)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info border-0 rounded-3 d-flex gap-3 align-items-start mb-4">
                    <i class="bi bi-info-circle-fill fs-4"></i>
                    <small>Fitur ini menggunakan AI Google Gemini untuk membuat soal Pilihan Ganda secara otomatis berdasarkan topik materi yang Anda berikan.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Topik / Materi Soal <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="ai_topik" rows="3" placeholder="Contoh: Sistem Ekskresi pada Manusia untuk kelas 11 SMA, fokus pada fungsi ginjal." required></textarea>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold text-dark">Jumlah Soal</label>
                        <select class="form-select" id="ai_jumlah">
                            <option value="3">3 Soal</option>
                            <option value="5" selected>5 Soal</option>
                            <option value="10">10 Soal</option>
                            <option value="15">15 Soal</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold text-dark">Tingkat Kesulitan</label>
                        <select class="form-select" id="ai_kesulitan">
                            <option value="Mudah">Mudah</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Sulit (HOTS)">Sulit (HOTS)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">API Key Gemini <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="ai_api_key" placeholder="Masukkan API Key Gemini Anda" required>
                    <div class="form-text mt-1"><small>Kunci ini hanya disimpan di browser Anda secara lokal.</small> <a href="https://aistudio.google.com/app/apikey" target="_blank" class="text-decoration-none fw-bold"><i class="bi bi-box-arrow-up-right me-1"></i>Dapatkan API Key (Gratis)</a></div>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" id="btnProsesAI" onclick="generateSoalAI()">
                    <i class="bi bi-stars me-1"></i> Generate Soal
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Gambar Soal -->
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
    const KUIS_ID_AI = <?= $kuis->id ?>;

    // Load API Key from local storage when modal opens
    $('#modalGenerateAI').on('show.bs.modal', function () {
        const savedApiKey = localStorage.getItem('gemini_api_key');
        if (savedApiKey) {
            $('#ai_api_key').val(savedApiKey);
        }
    });

    async function generateSoalAI() {
        const topik = $('#ai_topik').val().trim();
        const jumlah = $('#ai_jumlah').val();
        const kesulitan = $('#ai_kesulitan').val();
        const apiKey = $('#ai_api_key').val().trim();

        if (!topik) {
            Swal.fire('Peringatan', 'Topik materi tidak boleh kosong!', 'warning');
            return;
        }
        if (!apiKey) {
            Swal.fire('Peringatan', 'API Key Gemini harus diisi!', 'warning');
            return;
        }

        // Simpan API Key ke local storage
        localStorage.setItem('gemini_api_key', apiKey);

        const promptText = `Buatlah ${jumlah} soal pilihan ganda (A, B, C, D, E) tentang: "${topik}". 
Tingkat kesulitan: ${kesulitan}.
Pastikan pertanyaan jelas, akademis, dan tidak ada pengulangan.
Berikan opsi_a sampai opsi_e untuk masing-masing soal.

FORMAT BALASAN WAJIB JSON ARRAY STRICT (Tanpa awalan \`\`\`json dan tanpa akhiran \`\`\`). Format objeknya harus tepat seperti ini:
[
  {
    "pertanyaan": "Teks pertanyaan disini",
    "opsi_a": "Jawaban A",
    "opsi_b": "Jawaban B",
    "opsi_c": "Jawaban C",
    "opsi_d": "Jawaban D",
    "opsi_e": "Jawaban E",
    "jawaban_benar": "a"
  }
]
Kunci jawaban (jawaban_benar) harus berupa HANYA satu huruf kecil (a/b/c/d/e).
Berikan HANYA array JSON tersebut tanpa teks penjelasan apapun!`;

        // Tampilkan loading
        Swal.fire({
            title: 'AI Sedang Berpikir...',
            html: 'Sedang meracik soal-soal terbaik untuk Anda.<br>Mohon tunggu sekitar 10-20 detik.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Panggil Gemini API
        try {
            let modelName = "gemini-2.5-flash";
            let url = `https://generativelanguage.googleapis.com/v1beta/models/${modelName}:generateContent?key=${apiKey}`;
            let response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    contents: [{ parts: [{ text: promptText }] }],
                    generationConfig: {
                        temperature: 0.7,
                        topK: 40,
                        topP: 0.95,
                    }
                })
            });

            // Fallback otomatis jika 404 (tidak ditemukan) atau 503 (server penuh/sibuk)
            if (response.status === 404 || response.status === 503 || response.status === 429) {
                modelName = "gemini-flash-latest";
                url = `https://generativelanguage.googleapis.com/v1beta/models/${modelName}:generateContent?key=${apiKey}`;
                response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{ parts: [{ text: promptText }] }],
                        generationConfig: { temperature: 0.7 }
                    })
                });
                
                // Jika MASIH 503 atau 404, coba versi paling tangguh: gemini-2.5-pro
                if (response.status === 404 || response.status === 503 || response.status === 429) {
                    modelName = "gemini-2.5-pro";
                    url = `https://generativelanguage.googleapis.com/v1beta/models/${modelName}:generateContent?key=${apiKey}`;
                    response = await fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            contents: [{ parts: [{ text: promptText }] }],
                            generationConfig: { temperature: 0.7 }
                        })
                    });
                }
            }

            if (!response.ok) {
                let errData = {};
                try { errData = await response.json(); } catch(e){}
                console.error("API Error Response:", errData);
                
                let errMsg = `Gagal terhubung ke AI (Status: ${response.status}).`;
                if(errData && errData.error && errData.error.message) {
                    errMsg += `\nDetail: ${errData.error.message}`;
                } else if(response.status === 400) {
                    errMsg = "API Key tidak valid (Error 400). Silakan periksa kembali.";
                } else if(response.status === 403) {
                    errMsg = "Akses ditolak (Error 403). API Key mungkin salah atau dibatasi.";
                }
                
                throw new Error(errMsg);
            }

            const data = await response.json();
            
            if(!data.candidates || data.candidates.length === 0) {
                throw new Error("Respons API kosong atau diblokir filter keamanan.");
            }
            
            let aiText = data.candidates[0].content.parts[0].text;
            
            // Bersihkan markdown json jika ada
            aiText = aiText.replace(/```json/gi, '').replace(/```/gi, '').trim();
            
            let soalArray;
            try {
                soalArray = JSON.parse(aiText);
            } catch (e) {
                console.error("Gagal parse JSON:", aiText);
                throw new Error("Format respons AI rusak dan tidak bisa dibaca oleh sistem. Silakan coba klik Generate lagi.");
            }

            if (!Array.isArray(soalArray) || soalArray.length === 0) {
                throw new Error("AI tidak mengembalikan daftar soal apapun.");
            }

            Swal.fire({
                title: 'Menyimpan Soal...',
                html: 'Berhasil membuat soal! Sedang menyimpan ke database...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            // Kirim ke server
            $.ajax({
                url: '<?= base_url("akademik/simpan_soal_batch_ai") ?>',
                type: 'POST',
                data: {
                    kuis_id: KUIS_ID_AI,
                    soal_data: JSON.stringify(soalArray)
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#modalGenerateAI').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', res.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Gagal menyimpan soal ke server. Mungkin koneksi terputus.', 'error');
                }
            });

        } catch (error) {
            Swal.fire('Proses AI Gagal', error.message, 'error');
        }
    }

    // ==========================================
    // IMAGE ZOOM MODAL LOGIC (MANAGE SOAL)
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

    $(document).on('click', '.image-zoom-trigger', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const src = $(this).attr('data-zoom-src') || $(this).find('img').attr('src');
        const title = $(this).attr('data-zoom-title') || 'Pratinjau Gambar Soal';
        openImageZoomModal(src, title);
    });

    $(document).on('click', '.soal-card-inner img, .soal-img', function (e) {
        if ($(this).closest('.image-zoom-trigger').length > 0) return;
        e.preventDefault();
        e.stopPropagation();
        const src = $(this).attr('src');
        if (!src) return;
        const title = $(this).attr('alt') || 'Pratinjau Gambar Soal';
        openImageZoomModal(src, title);
    });
</script>