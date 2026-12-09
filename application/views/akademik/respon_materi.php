<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap');

    :root {
        --p-primary: #4f46e5;
        --p-primary-soft: #eef2ff;
        --p-success: #10b981;
        --p-success-soft: #ecfdf5;
        --p-info: #0ea5e9;
        --p-info-soft: #f0f9ff;
        --p-dark: #0f172a;
        --p-gray: #64748b;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.25rem 1.5rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--p-dark);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .badge-soft {
        padding: 0.35rem 0.65rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-soft-primary { background: var(--p-primary-soft); color: var(--p-primary); }
    .badge-soft-info { background: var(--p-info-soft); color: var(--p-info); }

    .table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 0.85rem;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--p-gray);
        font-weight: 700;
    }

    .table tbody td {
        padding: 0.75rem 0.85rem;
        vertical-align: top;
        border-bottom: 1px solid #f1f5f9;
    }

    .btn-xs {
        padding: 0.2rem 0.45rem;
        font-size: 0.72rem;
        line-height: 1.2;
        border-radius: 6px;
    }

    .btn-score-pill {
        transition: all 0.15s ease;
    }
    .btn-score-pill:hover {
        transform: translateY(-1px);
    }

    /* Custom Sleek Scrollbar */
    .custom-scroll::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.03);
        border-radius: 4px;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: rgba(100, 116, 139, 0.3);
        border-radius: 4px;
    }
    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(100, 116, 139, 0.5);
    }

    .font-monospace {
        font-family: 'JetBrains Mono', Consolas, 'Courier New', monospace !important;
    }

    .student-avatar-thumb {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
        transition: transform 0.15s ease;
    }
    .student-avatar-thumb:hover {
        transform: scale(1.05);
    }

    @media (max-width: 768px) {
        .pengguna-body { padding: 0.75rem; }
    }
</style>

<div class="pengguna-body">

    <!-- ===== COMPACT TOP BAR ===== -->
    <div class="bg-white border-bottom px-4 py-2 d-flex flex-wrap align-items-center gap-3" style="border-radius:16px 16px 0 0; box-shadow:0 2px 8px rgba(0,0,0,0.04); margin-bottom:0;">

        <!-- Back + Title -->
        <a href="<?= base_url('akademik/materi/' . $materi->jadwal_id) ?>" class="btn btn-sm btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;" title="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="flex-shrink-0">
            <div class="fw-bold text-dark" style="font-size:0.92rem; line-height:1.2;"><?= htmlspecialchars($materi->judul) ?></div>
            <div class="text-muted" style="font-size:0.72rem;"><?= $info['mapel'] ?> &middot; <?= $info['rombel'] ?></div>
        </div>

        <!-- Soal Toggle -->
        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-shrink-0" onclick="toggleSoal()" id="btnSoal" title="Lihat deskripsi materi/soal" style="font-size:0.78rem;">
            <i class="bi bi-eye me-1"></i>Lihat Soal
        </button>

        <!-- Divider -->
        <div class="vr d-none d-md-block" style="opacity:0.2;"></div>

        <!-- Stats chip -->
        <?php
            $graded = 0;
            foreach($respon as $r_tmp) if($r_tmp->skor > 0) $graded++;
        ?>
        <div class="d-flex align-items-center gap-1 flex-shrink-0">
            <span class="badge rounded-pill bg-success bg-opacity-10 text-success fw-bold" style="font-size:0.78rem;">
                <i class="bi bi-check-all me-1"></i><?= $graded ?>/<?= count($respon) ?> Dinilai
            </span>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-bold" style="font-size:0.78rem;">
                <i class="bi bi-chat-left-text me-1"></i><?= count($respon) ?> Respon
            </span>
        </div>

        <!-- Divider -->
        <div class="vr d-none d-md-block" style="opacity:0.2;"></div>

        <!-- Group toggle switch -->
        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2 flex-shrink-0" style="font-size:0.78rem;">
            <input class="form-check-input mt-0" type="checkbox" role="switch" id="switch_kelompok" style="cursor:pointer;">
            <label class="form-check-label fw-semibold text-dark mb-0" for="switch_kelompok" style="cursor:pointer; white-space:nowrap;">
                <i class="bi bi-people-fill text-primary me-1"></i>Nilai ke Kelompok
            </label>
        </div>

        <!-- Bulk score -->
        <?php if (!empty($respon)): ?>
        <div class="input-group input-group-sm flex-shrink-0" style="width:190px;">
            <span class="input-group-text border-primary text-primary" style="font-size:0.75rem;"><i class="bi bi-lightning-charge-fill text-warning"></i></span>
            <input type="number" id="bulk_score" class="form-control fw-bold text-center border-primary" placeholder="Nilai semua" min="0" max="100" style="font-size:0.82rem;">
            <button class="btn btn-primary fw-bold" type="button" id="btn_bulk_skor" onclick="bulkSaveSkor()" style="font-size:0.78rem;">Terapkan</button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold flex-shrink-0" data-bs-toggle="modal" data-bs-target="#transferNilaiModal" style="font-size:0.78rem;">
            <i class="bi bi-box-arrow-in-right me-1"></i>Konversi
        </button>
        <?php endif; ?>

        <a href="<?= base_url('karya') ?>" target="_blank" class="btn btn-sm btn-outline-warning rounded-pill fw-bold flex-shrink-0 ms-auto" style="font-size:0.78rem;">
            <i class="bi bi-collection-fill me-1"></i>Galeri Karya
        </a>

    </div>

    <!-- Soal collapsible (hidden by default) -->
    <div id="soalPanel" class="bg-primary bg-opacity-10 border border-primary border-opacity-10 px-4 py-3 mb-3" style="display:none; border-radius:0 0 12px 12px; font-size:0.88rem; line-height:1.8;">
        <div class="text-dark"><?= stripslashes(htmlspecialchars_decode($materi->deskripsi)) ?></div>
    </div>

    <?php if (!isset($soalPanelToggled)): ?><div style="height:12px;"></div><?php endif; ?>

    <!-- Main Content Table -->
    <div class="p-card">
        <div class="table-responsive">
            <table class="table table-hover align-top mb-0" id="tableRespon">
                <thead>
                    <tr>
                        <th class="ps-3" style="width: 210px; min-width: 190px;">Siswa</th>
                        <th>Jawaban / Rangkuman Belajar</th>
                        <th class="text-center" style="width: 190px; min-width: 180px;">Nilai Apresiasi</th>
                        <th class="text-end pe-3" style="width: 110px; min-width: 100px;">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($respon)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="opacity-25 mb-3"><i class="bi bi-person-x display-4"></i></div>
                                <h6 class="text-muted fw-bold">Belum ada respon dari siswa kelas ini.</h6>
                            </td>
                        </tr>
                    <?php else: foreach ($respon as $r): ?>
                        <tr id="row_respon_<?= $r->id ?>">
                            <!-- KOLOM 1: SISWA -->
                            <td class="ps-3">
                                <div class="d-flex align-items-start gap-2">
                                    <?php 
                                        $foto_path = FCPATH . 'assets/foto_siswa/' . $r->foto;
                                    ?>
                                    <?php if (!empty($r->foto) && file_exists($foto_path)): ?>
                                        <img src="<?= base_url('assets/foto_siswa/' . $r->foto) ?>" 
                                             class="student-avatar-thumb border shadow-sm" 
                                             style="object-fit: cover; cursor: zoom-in;"
                                             onclick="zoomStudentFoto('<?= base_url('assets/foto_siswa/' . $r->foto) ?>', '<?= htmlspecialchars($r->nama, ENT_QUOTES) ?>')"
                                             title="Klik untuk memperbesar foto">
                                    <?php else: ?>
                                        <div class="student-avatar-thumb bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25" style="font-size: 1.15rem;">
                                            <?= strtoupper(substr($r->nama, 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="flex-grow-1 min-w-0" style="line-height: 1.25;">
                                        <div class="fw-bold text-dark" style="font-size: 0.82rem; word-break: break-word;">
                                            <?= htmlspecialchars($r->nama) ?>
                                        </div>
                                        <div class="text-muted mt-0.5" style="font-size: 0.72rem;">
                                            NIM: <?= $r->siswa_nim ?>
                                        </div>
                                        <?php if (!empty($r->nama_kelompok)): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-1.5 py-0.5" style="font-size: 0.65rem; font-weight: 600;">
                                                    <i class="bi bi-people-fill me-0.5"></i> <?= htmlspecialchars($r->nama_kelompok) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- KOLOM 2: JAWABAN & FEEDBACK -->
                            <td>
                                <div class="response-wrapper">
                                    <?php 
                                        $is_coding = (
                                            strpos($r->jawaban, '=== HASIL PRAKTIKUM PYTHON') !== false || 
                                            strpos($r->jawaban, '=== KODE PROGRAM') !== false ||
                                            strpos($r->jawaban, 'Terminal Output') !== false ||
                                            preg_match('/(print\s*\(|def\s+\w+|import\s+\w+|#include|console\.log|<\?php)/i', $r->jawaban)
                                        );

                                        $file_ext = !empty($r->file_respon) ? strtolower(pathinfo($r->file_respon, PATHINFO_EXTENSION)) : '';
                                        $preview_url = !empty($r->file_respon) ? base_url('assets/materi_respon/' . rawurlencode($r->file_respon)) : '';
                                    ?>

                                    <!-- Header Bar Jawaban -->
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                            <?php if ($is_coding): ?>
                                                <span class="badge bg-dark text-warning border border-secondary border-opacity-25 px-2 py-0.5" style="font-size: 0.68rem;">
                                                    <i class="bi bi-terminal me-1"></i> Praktikum Code / Terminal
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-secondary border px-2 py-0.5" style="font-size: 0.68rem;">
                                                    <i class="bi bi-file-text me-1"></i> Teks Respon
                                                </span>
                                            <?php endif; ?>

                                            <?php if (!empty($r->file_respon)): ?>
                                                <a href="<?= $preview_url ?>" target="_blank" class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 text-decoration-none px-2 py-0.5" style="font-size: 0.68rem;" title="Klik untuk mengunduh / membuka lampiran">
                                                    <i class="bi bi-paperclip me-0.5"></i> Lampiran: <?= strtoupper($file_ext) ?>
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                        <button type="button" 
                                                class="btn btn-xs btn-link text-decoration-none text-muted p-0" 
                                                id="btn_expand_<?= $r->id ?>" 
                                                onclick="toggleExpandResponse(<?= $r->id ?>)" 
                                                style="font-size: 0.72rem;">
                                            <i class="bi bi-arrows-expand me-0.5"></i> Perbesar
                                        </button>
                                    </div>

                                    <!-- Content Container (Scrollable) -->
                                    <div class="response-content custom-scroll p-2 px-3 rounded-3 <?= $is_coding ? 'font-monospace' : '' ?>" 
                                         id="content_<?= $r->id ?>" 
                                         style="<?= $is_coding ? 'background: #0f172a; color: #4ade80; border: 1px solid #1e293b;' : 'background: #f8fafc; color: #1e293b; border: 1px solid #e2e8f0;' ?> max-height: 105px; overflow-y: auto; line-height: 1.42; font-size: 0.8rem; white-space: pre-wrap; word-break: break-word; transition: max-height 0.3s ease;">
                                        <?php 
                                            $escaped_jawaban = htmlspecialchars($r->jawaban);
                                            $clickable_jawaban = preg_replace('/(https?:\/\/[^\s<>]+)/i', '<a href="$1" target="_blank" class="text-info fw-semibold" style="text-decoration: underline;">$1</a>', $escaped_jawaban);
                                            echo nl2br($clickable_jawaban);
                                        ?>
                                    </div>

                                    <!-- Lampiran Preview (Jika Ada Gambar) -->
                                    <?php if (!empty($r->file_respon) && in_array($file_ext, ['jpg', 'jpeg', 'png'])): ?>
                                        <div class="mt-1 d-inline-flex align-items-center gap-2 p-1 px-2 bg-white border rounded-2 shadow-xs">
                                            <img src="<?= $preview_url ?>" alt="Lampiran" class="rounded" style="height: 32px; width: 44px; object-fit: cover; cursor: pointer;" onclick="zoomStudentFoto('<?= $preview_url ?>', 'Lampiran: <?= htmlspecialchars($r->nama, ENT_QUOTES) ?>')">
                                            <div class="pe-1">
                                                <span class="text-dark fw-bold d-block" style="font-size: 0.7rem;">Foto Lampiran</span>
                                                <a href="<?= $preview_url ?>" target="_blank" class="text-primary text-decoration-none" style="font-size: 0.65rem;">Lihat Penuh <i class="bi bi-box-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Feedback Guru (Compact & Non-Intrusive) -->
                                    <div class="feedback-area mt-1" id="feedback_area_<?= $r->id ?>">
                                        <!-- Display Banner -->
                                        <div id="fb_display_<?= $r->id ?>">
                                            <?php if (!empty($r->feedback)): ?>
                                                <div class="d-flex align-items-center justify-content-between p-1 px-2 bg-warning bg-opacity-10 border border-warning border-opacity-30 rounded-2" style="font-size: 0.74rem;">
                                                    <div class="d-flex align-items-center gap-1.5 text-truncate me-2">
                                                        <i class="bi bi-chat-quote-fill text-warning flex-shrink-0"></i>
                                                        <span class="text-dark text-truncate"><strong class="text-warning-emphasis">Feedback:</strong> <span id="fb_text_<?= $r->id ?>"><?= htmlspecialchars($r->feedback) ?></span></span>
                                                    </div>
                                                    <button type="button" class="btn btn-link btn-xs p-0 text-decoration-none fw-bold flex-shrink-0 text-primary" onclick="toggleEditFeedback(<?= $r->id ?>)" style="font-size: 0.7rem;">
                                                        <i class="bi bi-pencil-square"></i> Edit
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-xs btn-light border text-muted py-0.5 px-2 rounded-pill" onclick="toggleEditFeedback(<?= $r->id ?>)" style="font-size: 0.7rem;">
                                                    <i class="bi bi-chat-left-dots text-primary me-1"></i> + Beri Feedback Guru
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Collapsible Edit Box -->
                                        <div class="feedback-box mt-1" id="fb_box_<?= $r->id ?>" style="display: none;">
                                            <div class="p-2 bg-warning bg-opacity-10 border border-warning border-opacity-30 rounded-3">
                                                <textarea id="feedback_<?= $r->id ?>" class="form-control form-control-sm border-0 mb-1.5 shadow-none" rows="2" placeholder="Tulis catatan/arahan untuk siswa..." style="font-size: 0.78rem; background: rgba(255,255,255,0.95); resize: vertical;"><?= htmlspecialchars($r->feedback ?? '') ?></textarea>
                                                <div class="d-flex justify-content-end gap-1">
                                                    <button type="button" class="btn btn-xs btn-light border py-0.5 px-2 fw-semibold" onclick="toggleEditFeedback(<?= $r->id ?>)" style="font-size: 0.7rem;">Batal</button>
                                                    <button type="button" class="btn btn-xs btn-warning py-0.5 px-2.5 fw-bold" onclick="saveFeedback(<?= $r->id ?>, this)" style="font-size: 0.7rem;">
                                                        <i class="bi bi-check-lg me-0.5"></i> Simpan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- KOLOM 3: NILAI APRESIASI -->
                            <td class="text-center">
                                <!-- Status Badge Skor -->
                                <div class="mb-1 d-flex align-items-center justify-content-center" id="score_badge_container_<?= $r->id ?>">
                                    <?php if ($r->skor > 0): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-0.5" style="font-size: 0.8rem; font-weight: 700;">
                                            <i class="bi bi-check2-circle me-1"></i> Skor: <?= $r->skor ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20 px-2 py-0.5" style="font-size: 0.7rem;">
                                            Belum Dinilai
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Quick Score Grid: 2 Baris x 4 Tombol -->
                                <div class="d-grid gap-1 mb-1" style="grid-template-columns: repeat(4, 1fr); max-width: 170px; margin: 0 auto;">
                                    <?php 
                                        $options = [70, 75, 80, 85, 90, 95, 100, 0];
                                        foreach ($options as $op): 
                                            $is_active = ((int)$r->skor === (int)$op);
                                    ?>
                                        <button type="button" 
                                                class="btn btn-xs fw-bold btn-score-pill <?= $is_active ? 'btn-primary shadow-sm' : 'btn-outline-secondary' ?>" 
                                                data-score="<?= $op ?>"
                                                onclick="quickSaveSkor(<?= $r->id ?>, <?= $op ?>, this)"
                                                style="padding: 2px 0; font-size: 0.72rem; border-radius: 6px; <?= $is_active ? 'border-color: var(--p-primary); color: #fff;' : 'border-color: #e2e8f0; color: #475569;' ?>"
                                                title="Beri nilai <?= $op ?>">
                                            <?= $op ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" id="skor_<?= $r->id ?>" value="<?= $r->skor ?>">

                                <!-- Baris Bawah: Jadikan Karya & Input Custom -->
                                <div class="d-flex align-items-center justify-content-center gap-1 mt-1">
                                    <!-- Tombol Kurasi Karya Siswa -->
                                    <?php $is_karya = in_array((int)$r->id, $curated_respon_ids ?? []); ?>
                                    <button type="button" 
                                            id="btn_karya_<?= $r->id ?>"
                                            class="btn btn-xs rounded-pill px-2 py-0.5 fw-bold <?= $is_karya ? 'btn-warning text-dark shadow-sm' : 'btn-outline-warning text-dark' ?>" 
                                            onclick="bukaModalKurasi(<?= $r->id ?>, '<?= htmlspecialchars(addslashes($r->nama), ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($materi->judul), ENT_QUOTES) ?>', <?= $is_karya ? 'true' : 'false' ?>)"
                                            style="font-size: 0.67rem; border-width: 1px;"
                                            title="<?= $is_karya ? 'Karya sudah tersimpan di inventaris (klik untuk kelola)' : 'Simpan tugas ini ke inventaris karya siswa' ?>">
                                        <i class="bi bi-star-fill text-warning me-0.5"></i> <?= $is_karya ? 'Karya' : '+ Karya' ?>
                                    </button>

                                    <!-- Input Nilai Custom -->
                                    <div class="input-group input-group-sm" style="width: 78px;">
                                        <input type="number" 
                                               class="form-control form-control-sm text-center p-0 fw-bold border-secondary border-opacity-25" 
                                               id="custom_skor_<?= $r->id ?>" 
                                               placeholder="Kustom" 
                                               min="0" max="100" 
                                               value="<?= $r->skor > 0 ? $r->skor : '' ?>"
                                               style="font-size: 0.72rem; height: 22px; border-radius: 4px 0 0 4px;"
                                               onkeydown="if(event.key==='Enter') saveCustomSkor(<?= $r->id ?>, this)">
                                        <button class="btn btn-xs btn-outline-primary p-0 px-1" 
                                                type="button" 
                                                onclick="saveCustomSkor(<?= $r->id ?>, document.getElementById('custom_skor_<?= $r->id ?>'))" 
                                                style="font-size: 0.68rem; height: 22px; border-radius: 0 4px 4px 0;"
                                                title="Simpan skor kustom">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>

                            <!-- KOLOM 4: WAKTU RESPON -->
                            <td class="text-end pe-3">
                                <div class="fw-bold text-dark" style="font-size: 0.75rem;">
                                    <?= date('d M Y', strtotime($r->created_at)) ?>
                                </div>
                                <div class="text-muted mt-0.5" style="font-size: 0.7rem;">
                                    <i class="bi bi-clock me-0.5"></i> <?= date('H:i', strtotime($r->created_at)) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Zoom Foto Siswa -->
<div class="modal fade" id="modalZoomFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 340px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark" id="zoomStudentName" style="font-size:0.85rem;">Foto Siswa</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size:0.75rem;"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark">
                <img id="zoomStudentImg" src="" class="img-fluid w-100" style="object-fit: contain; max-height: 420px; display: block;">
            </div>
        </div>
    </div>
</div>

<script>
function toggleSoal() {
    const panel = document.getElementById('soalPanel');
    const btn   = document.getElementById('btnSoal');
    if (!panel) return;
    const visible = panel.style.display !== 'none';
    panel.style.display = visible ? 'none' : 'block';
    btn.innerHTML = visible
        ? '<i class="bi bi-eye me-1"></i>Lihat Soal'
        : '<i class="bi bi-eye-slash me-1"></i>Tutup Soal';
}

function toggleExpandResponse(id) {
    const el = document.getElementById('content_' + id);
    const btn = document.getElementById('btn_expand_' + id);
    if (!el) return;

    if (el.classList.contains('expanded')) {
        el.style.maxHeight = '105px';
        el.classList.remove('expanded');
        if (btn) btn.innerHTML = '<i class="bi bi-arrows-expand me-0.5"></i> Perbesar';
    } else {
        el.style.maxHeight = '420px';
        el.classList.add('expanded');
        if (btn) btn.innerHTML = '<i class="bi bi-arrows-collapse me-0.5"></i> Perkecil';
    }
}

function toggleEditFeedback(id) {
    const box = document.getElementById('fb_box_' + id);
    if (!box) return;
    if (box.style.display === 'none' || box.style.display === '') {
        box.style.display = 'block';
        const textarea = document.getElementById('feedback_' + id);
        if (textarea) textarea.focus();
    } else {
        box.style.display = 'none';
    }
}

function quickSaveSkor(responId, skor, btn) {
    const row = document.getElementById('row_respon_' + responId);
    const allBtns = row ? row.querySelectorAll('.btn-score-pill') : [];
    const originalClasses = Array.from(allBtns).map(b => b.className);

    // Disable buttons temporarily
    allBtns.forEach(b => {
        b.disabled = true;
    });

    const switchKelompok = document.getElementById('switch_kelompok');
    const applyToGroup = switchKelompok && switchKelompok.checked ? 1 : 0;

    const formData = new FormData();
    formData.append('respon_id', responId);
    formData.append('skor', skor);
    formData.append('apply_to_group', applyToGroup);

    fetch('<?= base_url("akademik/update_skor_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if(res.status) {
            // Update badge display
            const badgeContainer = document.getElementById('score_badge_container_' + responId);
            if (badgeContainer) {
                if (parseInt(skor) > 0) {
                    badgeContainer.innerHTML = `<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-0.5" style="font-size: 0.8rem; font-weight: 700;"><i class="bi bi-check2-circle me-1"></i> Skor: ${skor}</span>`;
                } else {
                    badgeContainer.innerHTML = `<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20 px-2 py-0.5" style="font-size: 0.7rem;">Belum Dinilai</span>`;
                }
            }

            // Update button active state
            allBtns.forEach(b => {
                b.disabled = false;
                const bVal = parseInt(b.getAttribute('data-score') || b.textContent.trim());
                if (bVal === parseInt(skor)) {
                    b.className = 'btn btn-xs fw-bold btn-score-pill btn-primary shadow-sm';
                    b.style.borderColor = 'var(--p-primary)';
                    b.style.color = '#fff';
                } else {
                    b.className = 'btn btn-xs fw-bold btn-score-pill btn-outline-secondary';
                    b.style.borderColor = '#e2e8f0';
                    b.style.color = '#475569';
                }
            });

            // Update hidden input and custom input
            const input = document.getElementById('skor_' + responId);
            if(input) input.value = skor;
            const customInput = document.getElementById('custom_skor_' + responId);
            if(customInput) customInput.value = parseInt(skor) > 0 ? skor : '';

            if (applyToGroup) {
                setTimeout(() => {
                    location.reload();
                }, 800);
            }
        } else {
            alert(res.message);
            allBtns.forEach((b, i) => {
                b.className = originalClasses[i];
                b.disabled = false;
            });
        }
    })
    .catch(() => {
        allBtns.forEach((b, i) => {
            b.className = originalClasses[i];
            b.disabled = false;
        });
    });
}

function saveCustomSkor(responId, inputEl) {
    const val = parseInt(inputEl.value);
    if (isNaN(val) || val < 0 || val > 100) {
        alert("Mohon masukkan skor antara 0 - 100");
        return;
    }
    const row = document.getElementById('row_respon_' + responId);
    const matchBtn = row ? row.querySelector(`.btn-score-pill[data-score="${val}"]`) : null;
    quickSaveSkor(responId, val, matchBtn || inputEl);
}

function saveFeedback(responId, btn) {
    const textarea = document.getElementById('feedback_' + responId);
    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" style="width: 10px; height: 10px;"></span>';

    const switchKelompok = document.getElementById('switch_kelompok');
    const applyToGroup = switchKelompok && switchKelompok.checked ? 1 : 0;
    const feedbackVal = textarea ? textarea.value.trim() : '';

    const formData = new FormData();
    formData.append('respon_id', responId);
    formData.append('feedback', feedbackVal);
    formData.append('apply_to_group', applyToGroup);

    fetch('<?= base_url("akademik/update_skor_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.status) {
            btn.innerHTML = '<i class="bi bi-check-lg me-0.5"></i> OK';
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;

                // Close the edit box
                const box = document.getElementById('fb_box_' + responId);
                if (box) box.style.display = 'none';

                // Update display
                const fbDisplay = document.getElementById('fb_display_' + responId);
                if (fbDisplay) {
                    if (feedbackVal !== '') {
                        fbDisplay.innerHTML = `
                            <div class="d-flex align-items-center justify-content-between p-1 px-2 bg-warning bg-opacity-10 border border-warning border-opacity-30 rounded-2" style="font-size: 0.74rem;">
                                <div class="d-flex align-items-center gap-1.5 text-truncate me-2">
                                    <i class="bi bi-chat-quote-fill text-warning flex-shrink-0"></i>
                                    <span class="text-dark text-truncate"><strong class="text-warning-emphasis">Feedback:</strong> <span id="fb_text_${responId}">${escapeHtml(feedbackVal)}</span></span>
                                </div>
                                <button type="button" class="btn btn-link btn-xs p-0 text-decoration-none fw-bold flex-shrink-0 text-primary" onclick="toggleEditFeedback(${responId})" style="font-size: 0.7rem;">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                            </div>
                        `;
                    } else {
                        fbDisplay.innerHTML = `
                            <button type="button" class="btn btn-xs btn-light border text-muted py-0.5 px-2 rounded-pill" onclick="toggleEditFeedback(${responId})" style="font-size: 0.7rem;">
                                <i class="bi bi-chat-left-dots text-primary me-1"></i> + Beri Feedback Guru
                            </button>
                        `;
                    }
                }
            }, 400);

            if (applyToGroup) {
                setTimeout(() => {
                    location.reload();
                }, 800);
            }
        } else {
            alert(res.message);
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(() => {
        alert('Gagal menyimpan feedback. Silakan coba lagi.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function escapeHtml(str) {
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

function bulkSaveSkor() {
    const skorVal = document.getElementById('bulk_score').value;
    const skor = parseInt(skorVal);
    
    if(skorVal === '' || isNaN(skor) || skor < 0 || skor > 100) {
        alert("Mohon masukkan nilai yang Benar (0 - 100)!");
        return;
    }
    
    if(!confirm(`Anda yakin ingin memberikan Apresiasi Nilai sebesar ${skor} kepada SEMUA siswa yang telah merespon?`)) {
        return;
    }

    const responIds = [];
    document.querySelectorAll('input[id^="skor_"]').forEach(input => {
        const id = input.id.split('_')[1];
        if (id) responIds.push(id);
    });

    if(responIds.length === 0) {
        alert("Belum ada data respon siswa untuk dinilai.");
        return;
    }

    let btn = document.getElementById('btn_bulk_skor');
    let originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> PROSES...';
    btn.disabled = true;

    const switchKelompok = document.getElementById('switch_kelompok');
    const applyToGroup = switchKelompok && switchKelompok.checked ? 1 : 0;

    const formData = new FormData();
    formData.append('materi_id', '<?= $materi->id ?>');
    formData.append('skor', skor);
    formData.append('respon_ids', responIds.join(','));
    formData.append('apply_to_group', applyToGroup);

    // Kirim 1 Request Batch ke Backend (Cepat & Anti Rate-Limit)
    fetch('<?= base_url("akademik/bulk_update_skor_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(async r => {
        if (!r.ok) {
            throw new Error('HTTP ' + r.status);
        }
        return r.json();
    })
    .then(res => {
        if(res.status) {
            alert(res.message);
            location.reload();
        } else {
            alert(res.message || "Gagal menyimpan nilai.");
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(async () => {
        // Fallback aman berurutan jika file Akademik.php belum terupdate di server
        try {
            for (let i = 0; i < responIds.length; i++) {
                const singleData = new FormData();
                singleData.append('respon_id', responIds[i]);
                singleData.append('skor', skor);
                singleData.append('apply_to_group', applyToGroup);

                await fetch('<?= base_url("akademik/update_skor_materi") ?>', {
                    method: 'POST',
                    body: singleData
                });
                // Jeda 40ms antar request agar tidak memicu flood protection web server
                await new Promise(resolve => setTimeout(resolve, 40));
            }
            alert(`Berhasil! Nilai apresiasi ${skor} telah sukses diterapkan kepada seluruh respon siswa.`);
            location.reload();
        } catch (fallbackErr) {
            alert("Oops... Terjadi gangguan pada koneksi saat menyimpan nilai massal. Silakan coba lagi.");
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });
}

function zoomStudentFoto(imgSrc, studentName) {
    document.getElementById('zoomStudentImg').src = imgSrc;
    document.getElementById('zoomStudentName').textContent = studentName;
    const zoomModal = new bootstrap.Modal(document.getElementById('modalZoomFoto'));
    zoomModal.show();
}
</script>

<?php if (!empty($respon)): ?>
<!-- Modal Konversi Nilai ke Nilai Utama -->
<div class="modal fade" id="transferNilaiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-primary bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-box-arrow-in-right me-2"></i> Konversi ke Nilai Utama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('akademik/transfer_nilai_materi') ?>" method="POST">
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-4">Anda dapat mentransfer seluruh perolehan nilai siswa pada Materi ini secara otomatis ke buku <strong class="text-dark">Rekap Nilai Siswa</strong> tanpa perlu input ulang manual.</p>
                    
                    <input type="hidden" name="materi_id" value="<?= $materi->id ?>">
                    
                    <?php
                        if (!isset($jadwal) || empty($jadwal)) {
                            $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $materi->jadwal_id])->row();
                        }
                        $jumlah_tugas_opt = isset($jadwal->jumlah_tugas) && $jadwal->jumlah_tugas > 0 ? (int)$jadwal->jumlah_tugas : 4;
                        $jumlah_uh_opt = isset($jadwal->jumlah_uh) && $jadwal->jumlah_uh > 0 ? (int)$jadwal->jumlah_uh : 2;
                    ?>
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-dark small text-uppercase">Pilih Kolom Tujuan</label>
                        <select name="kolom_tujuan" class="form-select form-select-lg fw-bold border-2" required>
                            <option value="">-- Tentukan Tujuan Evaluasi --</option>
                            <optgroup label="Kelompok Tugas (Sesuai Konfigurasi: <?= $jumlah_tugas_opt ?> Tugas)">
                                <?php for ($ti = 1; $ti <= $jumlah_tugas_opt; $ti++): ?>
                                    <option value="tugas<?= $ti ?>">Tugas / Latihan <?= $ti ?> (T<?= $ti ?>)</option>
                                <?php endfor; ?>
                            </optgroup>
                            <optgroup label="Ulangan Harian (Sesuai Konfigurasi: <?= $jumlah_uh_opt ?> UH)">
                                <?php for ($ui = 1; $ui <= $jumlah_uh_opt; $ui++): ?>
                                    <option value="uh<?= $ui ?>">Ulangan Harian <?= $ui ?> (H<?= $ui ?>)</option>
                                <?php endfor; ?>
                            </optgroup>
                            <optgroup label="Ujian Semester">
                                <option value="uts">Ujian Tengah Semester (UTS)</option>
                                <option value="uas">Ujian Akhir Semester (UAS)</option>
                            </optgroup>
                        </select>
                    </div>
                    
                    <div class="alert alert-warning border-0 small mb-0 rounded-4 mt-4">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> <span class="fw-bold text-dark">Data ditimpa</span><br>
                        Apabila ada nilai sebelumnya pada kolom yang dipilih, nilainya akan berubah mengikuti skor materi ini.
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="this.innerHTML='<span class=\'spinner-border spinner-border-sm\'></span> Loading...';">Mulai Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Kurasi Karya Siswa -->
<div class="modal fade" id="modalKurasiKarya" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 bg-warning text-dark p-4 pb-3">
                <h5 class="modal-title fw-bold outfit mb-0"><i class="bi bi-star-fill me-2"></i> Inventarisir Karya Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKurasiKarya">
                <input type="hidden" name="respon_id" id="kurasi_respon_id">
                <div class="modal-body p-4 bg-light">
                    <div class="p-3 bg-white rounded-4 border mb-3">
                        <small class="text-muted extra-small d-block fw-bold text-uppercase">Siswa Pembuat Karya</small>
                        <h6 class="fw-bold text-dark mb-0" id="kurasi_nama_siswa">Nama Siswa</h6>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Kategori Karya</label>
                        <select name="kategori" id="kurasi_kategori" class="form-select rounded-3 py-2 px-3 border bg-white small fw-bold" required>
                            <option value="proyek_tugas">Tugas Pembelajaran</option>
                            <option value="proyek_p5">Proyek P5</option>
                            <option value="seni_desain">Seni & Desain</option>
                            <option value="teknologi_coding">Teknologi & Coding</option>
                            <option value="esai_literasi">Esai & Literasi</option>
                            <option value="video_multimedia">Video & Multimedia</option>
                            <option value="karya_ilmiah">Karya Ilmiah / Riset</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Judul Karya (Opsional)</label>
                        <input type="text" name="judul_karya" id="kurasi_judul" class="form-control rounded-3 py-2 px-3 bg-white small" placeholder="Default: Judul materi">
                    </div>

                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="kurasi_featured">
                        <label class="form-check-label small fw-semibold text-dark" for="kurasi_featured">
                            Tandai sebagai Karya Pilihan Utama (Featured) ⭐
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3 px-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-danger rounded-pill px-3 fw-bold btn-sm" id="btnHapusKurasi" onclick="hapusDariKurasi()" style="display:none;">
                        <i class="bi bi-trash me-1"></i> Batalkan / Hapus
                    </button>
                    <div class="d-flex gap-2 ms-auto">
                        <button type="button" class="btn btn-light rounded-pill px-3 fw-bold" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" id="btnSimpanKurasi">
                            Simpan Karya
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentKurasiResponId = 0;
let modalKurasiInstance = null;

function bukaModalKurasi(responId, namaSiswa, judulMateri, isAlready) {
    currentKurasiResponId = responId;
    document.getElementById('kurasi_respon_id').value = responId;
    document.getElementById('kurasi_nama_siswa').textContent = namaSiswa;
    document.getElementById('kurasi_judul').value = judulMateri;
    
    const btnHapus = document.getElementById('btnHapusKurasi');
    const btnSimpan = document.getElementById('btnSimpanKurasi');
    
    if (isAlready) {
        btnHapus.style.display = 'block';
        btnSimpan.textContent = 'Perbarui Karya';
    } else {
        btnHapus.style.display = 'none';
        btnSimpan.textContent = 'Simpan Karya';
    }

    const modalEl = document.getElementById('modalKurasiKarya');
    modalKurasiInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalKurasiInstance.show();
}

document.getElementById('formKurasiKarya')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanKurasi');
    const origText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

    const formData = new FormData(this);
    if (document.getElementById('kurasi_featured').checked) {
        formData.append('status', 'featured');
    }

    fetch('<?= base_url("karya/ajax_simpan_dari_respon") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        alert(res.message);
        if (res.status) {
            const btnRow = document.getElementById('btn_karya_' + currentKurasiResponId);
            if (btnRow) {
                btnRow.className = 'btn btn-xs rounded-pill px-2 py-0.5 fw-bold btn-warning text-dark shadow-sm';
                btnRow.innerHTML = '<i class="bi bi-star-fill text-warning me-0.5"></i> Karya';
            }
            modalKurasiInstance.hide();
        }
        btn.disabled = false;
        btn.innerHTML = origText;
    })
    .catch(() => {
        alert('Terjadi kesalahan koneksi.');
        btn.disabled = false;
        btn.innerHTML = origText;
    });
});

function hapusDariKurasi() {
    if (!confirm('Yakin ingin membatalkan dan menghapus karya ini dari galeri inventaris?')) {
        return;
    }

    const formData = new FormData();
    formData.append('respon_id', currentKurasiResponId);

    fetch('<?= base_url("karya/ajax_toggle_karya") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        alert(res.message);
        if (res.status) {
            const btnRow = document.getElementById('btn_karya_' + currentKurasiResponId);
            if (btnRow) {
                btnRow.className = 'btn btn-xs rounded-pill px-2 py-0.5 fw-bold btn-outline-warning text-dark';
                btnRow.innerHTML = '<i class="bi bi-star-fill text-warning me-0.5"></i> + Karya';
            }
            modalKurasiInstance.hide();
        }
    });
}
</script>
