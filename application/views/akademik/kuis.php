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
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(245, 158, 11, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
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

    .stat-pill-kuis {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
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

    .kuis-card-inner {
        padding: 1.25rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .status-badge {
        font-size: 0.6rem;
        padding: 0.3rem 0.8rem;
        border-radius: 50px;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .status-pill {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        line-height: 1;
    }

    .status-pill.status-active {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .status-pill.status-upcoming {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .status-pill.status-expired {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .status-pill.status-susulan {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }

    .pulse-dot-active {
        background-color: #10b981;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulse-glow 1.8s infinite;
    }

    @keyframes pulse-glow {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .quiz-accent-bar {
        height: 4px;
        width: 100%;
        border-radius: 20px 20px 0 0;
    }

    .schedule-box {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: 14px;
        padding: 0.75rem 0.9rem;
    }

    .schedule-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 0.5rem;
        margin-bottom: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .schedule-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.75rem;
        padding: 0.15rem 0;
    }

    .schedule-row .time-label {
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 500;
    }

    .schedule-row .time-val {
        color: #1e293b;
        font-weight: 600;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .btn-quick-edit {
        font-size: 0.68rem;
        font-weight: 600;
        color: #4f46e5;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 0.2rem 0.65rem;
        transition: all 0.2s;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }

    .btn-quick-edit:hover {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    .token-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 50px;
        padding: 0.25rem 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        user-select: none;
    }

    .token-chip:hover {
        background: #fef3c7;
        border-color: #f59e0b;
        transform: scale(1.02);
    }

    .token-chip .token-lbl {
        font-size: 0.6rem;
        font-weight: 800;
        color: #b45309;
        letter-spacing: 0.5px;
    }

    .token-chip .token-code {
        font-size: 0.8rem;
        font-weight: 700;
        color: #92400e;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        letter-spacing: 0.5px;
    }

    .btn-quiz-pill {
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.38rem 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.2s;
    }

    .btn-action-ghost {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.25rem 0.6rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        transition: all 0.15s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        text-decoration: none;
        line-height: 1.2;
    }

    .btn-action-ghost:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.07);
    }

    .btn-action-ghost.btn-preview:hover {
        color: #0284c7;
        border-color: #7dd3fc;
        background: #f0f9ff;
    }

    .btn-action-ghost.btn-edit:hover {
        color: #4f46e5;
        border-color: #a5b4fc;
        background: #eef2ff;
    }

    .btn-action-ghost.btn-delete {
        padding: 0.25rem 0.45rem;
    }

    .btn-action-ghost.btn-delete:hover {
        color: #dc2626;
        border-color: #fca5a5;
        background: #fef2f2;
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 0.75rem;
        }

        .premium-hero {
            padding: 1.25rem;
            border-radius: 20px;
        }
    }

    @media (min-width: 992px) {
        .border-end-lg {
            border-right: 1px solid #f1f5f9;
        }
    }

    .hover-primary-btn:hover {
        color: var(--p-primary) !important;
        opacity: 1 !important;
    }

    .btn-xs {
        padding: 2px 6px;
        font-size: 0.75rem;
        line-height: 1.2;
        border-radius: 4px;
    }

    .extra-small {
        font-size: 0.65rem;
    }
</style>

<?php
$total_kuis = count($kuis);
$active_kuis = 0;
$today = date('Y-m-d H:i:s');
foreach ($kuis as $k) {
    if ($today >= $k->waktu_mulai && $today <= $k->waktu_selesai) {
        $active_kuis++;
    }
}
?>

<div class="pengguna-body">

    <!-- Header -->
    <?php
    $header_actions = '
    <div class="d-flex flex-wrap align-items-center gap-2 me-md-2">
        <span class="badge rounded-pill bg-white text-warning fw-bold shadow-sm px-3 py-2" style="font-size:0.75rem;"><i class="bi bi-lightning-charge me-1"></i>' . $total_kuis . ' Kuis</span>
        <span class="badge rounded-pill bg-white text-success fw-bold shadow-sm px-3 py-2" style="font-size:0.75rem;"><i class="bi bi-play-circle me-1"></i>' . $active_kuis . ' Aktif</span>
    </div>
    <button class="btn btn-light text-warning rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalBankKuis" style="font-size:0.8rem;">
        <i class="bi bi-collection-play me-1"></i>Impor Kuis
    </button>
    <button class="btn btn-warning text-dark rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahKuis" style="font-size:0.8rem;">
        <i class="bi bi-plus-lg me-1"></i>Buat Kuis
    </button>
    ';

    $this->load->view('components/header', [
        'title' => 'Manajemen Kuis',
        'subtitle' => htmlspecialchars($info['mapel']) . ' &bull; Kelas ' . htmlspecialchars($info['rombel']),
        'actions' => $header_actions
    ]);
    ?>

    <!-- ===== MAIN CONTENT GRID ===== -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        <?php if (empty($kuis)): ?>
            <div class="col-12">
                <div class="p-card text-center py-5 border-0">
                    <i class="bi bi-lightning-charge display-1 text-muted opacity-25 mb-3 d-block"></i>
                    <h5 class="text-muted fw-bold">Belum ada kuis yang dibuat</h5>
                    <p class="text-muted mb-0">Mulai kuis interaktif pertama Anda melalui tombol Buat Kuis di atas.</p>
                </div>
            </div>
        <?php else:
            foreach ($kuis as $k):
                $now = date('Y-m-d H:i:s');
                if ($now < $k->waktu_mulai) {
                    $status_class = 'status-upcoming';
                    $status_label = '<i class="bi bi-calendar-event"></i> Mendatang';
                    $border_color = 'var(--p-primary)';
                } elseif ($now > $k->waktu_selesai) {
                    $status_class = 'status-expired';
                    $status_label = '<i class="bi bi-clock-history"></i> Berakhir';
                    $border_color = 'var(--p-danger)';
                } else {
                    $status_class = 'status-active';
                    $status_label = '<span class="pulse-dot pulse-dot-active"></span> Aktif';
                    $border_color = 'var(--p-success)';
                }
                $is_susulan = isset($k->tipe_kuis) && $k->tipe_kuis === 'susulan';
                $ref_judul = '';
                $peserta_belum_ikut = 0;
                if ($is_susulan && !empty($k->kuis_referensi_id)) {
                    $ref_row = $this->Kuis_model->get_kuis_by_id($k->kuis_referensi_id);
                    $ref_judul = $ref_row ? $ref_row->judul : 'Kuis #' . $k->kuis_referensi_id;
                    $peserta_belum_ikut = $this->Kuis_model->count_siswa_belum_ikut($k->kuis_referensi_id, $rombel_id);
                }
        ?>
            <div class="col">
                <div class="p-card h-100 d-flex flex-column">
                    <!-- Top Accent Bar -->
                    <div class="quiz-accent-bar" style="background: <?= $border_color ?>;"></div>

                    <!-- Card Header (Status + Direct Action Buttons) -->
                    <div class="p-3 pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <span class="status-pill <?= $status_class ?>">
                                <?= $status_label ?>
                            </span>
                            <?php if ($is_susulan): ?>
                                <span class="status-pill status-susulan">
                                    <i class="bi bi-arrow-repeat"></i> Susulan
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Direct Actions: Preview, Edit, Hapus (Tidak disembunyikan di dropdown) -->
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <?php if ($status_class === 'status-active'): ?>
                                <button type="button" class="btn-action-ghost btn-stop text-danger" onclick="stopKuisNow(<?= $k->id ?>)" title="Hentikan Kuis Sekarang">
                                    <i class="bi bi-stop-circle-fill"></i> <span>Stop</span>
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn-action-ghost btn-start text-success" onclick="startKuisNow(<?= $k->id ?>)" title="Mulai Kuis Sekarang">
                                    <i class="bi bi-play-circle-fill"></i> <span>Start</span>
                                </button>
                            <?php endif; ?>
                            <a href="<?= base_url('akademik/preview_kuis/' . $k->id) ?>" target="_blank" class="btn-action-ghost btn-preview" title="Preview Tampilan Siswa">
                                <i class="bi bi-eye text-info"></i> <span>Preview</span>
                            </a>
                            <button type="button" class="btn-action-ghost btn-edit edit-kuis-btn"
                                data-id="<?= $k->id ?>" data-judul="<?= htmlspecialchars($k->judul, ENT_QUOTES) ?>"
                                data-deskripsi="<?= htmlspecialchars($k->deskripsi, ENT_QUOTES) ?>"
                                data-durasi="<?= $k->durasi_menit ?>"
                                data-token="<?= htmlspecialchars((string) $k->token, ENT_QUOTES) ?>"
                                data-random_opsi="<?= $k->random_opsi ?>"
                                data-tampilkan_nilai="<?= isset($k->tampilkan_nilai) ? $k->tampilkan_nilai : 0 ?>"
                                data-require_guru_izin="<?= isset($k->require_guru_izin) ? $k->require_guru_izin : 0 ?>"
                                data-limit_soal="<?= isset($k->limit_soal) && $k->limit_soal > 0 ? $k->limit_soal : '' ?>"
                                data-mulai="<?= date('Y-m-d\TH:i', strtotime($k->waktu_mulai)) ?>"
                                data-selesai="<?= date('Y-m-d\TH:i', strtotime($k->waktu_selesai)) ?>"
                                title="Edit Pengaturan Kuis">
                                <i class="bi bi-pencil-square text-primary"></i> <span>Edit</span>
                            </button>
                            <a href="<?= base_url('akademik/delete_kuis/' . $k->id) ?>" class="btn-action-ghost btn-delete" onclick="return confirm('Hapus kuis ini secara permanen?')" title="Hapus Kuis">
                                <i class="bi bi-trash3 text-danger"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="px-3 pt-1 pb-3 flex-grow-1 d-flex flex-column">
                        <h5 class="fw-bold text-dark mb-1 lh-sm" style="font-size: 1.05rem; letter-spacing: -0.2px;">
                            <?= htmlspecialchars($k->judul) ?>
                        </h5>
                        
                        <?php if ($is_susulan): ?>
                            <div class="text-muted mb-2 d-flex align-items-center gap-2" style="font-size:0.75rem;">
                                <span><i class="bi bi-link-45deg"></i> Ref: <?= htmlspecialchars($ref_judul) ?></span>
                                <span class="badge bg-warning bg-opacity-10 text-dark fw-bold px-2 py-0.5 rounded-pill">
                                    <i class="bi bi-people-fill text-warning me-1"></i><?= $peserta_belum_ikut ?> siswa belum ikut
                                </span>
                            </div>
                        <?php endif; ?>

                        <div class="text-muted small mb-3" style="font-size: 0.8rem; line-height: 1.45; min-height: 2.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= !empty($k->deskripsi) ? htmlspecialchars($k->deskripsi) : '<span class="opacity-50 fst-italic">Tidak ada keterangan kuis.</span>' ?>
                        </div>

                        <!-- Schedule / Time Box -->
                        <div class="schedule-box mt-auto">
                            <div id="time_display_<?= $k->id ?>">
                                <!-- Top line: Durasi & Tombol Ubah Waktu -->
                                <div class="schedule-header">
                                    <div class="d-flex align-items-center gap-1.5 text-secondary" style="font-size: 0.78rem;">
                                        <i class="bi bi-hourglass-split text-warning" style="font-size: 0.85rem;"></i>
                                        <span>Durasi: <strong class="text-dark"><?= $k->durasi_menit ?> Menit</strong></span>
                                    </div>
                                    <button type="button" class="btn-quick-edit" onclick="showQuickTimeEdit(<?= $k->id ?>)">
                                        <i class="bi bi-pencil-square me-1"></i>Ubah Waktu
                                    </button>
                                </div>

                                <!-- Mulai & Selesai -->
                                <div class="d-flex flex-column gap-1">
                                    <div class="schedule-row">
                                        <span class="time-label">
                                            <i class="bi bi-play-circle-fill text-success" style="font-size: 0.7rem;"></i> Mulai:
                                        </span>
                                        <span class="val-mulai time-val"><?= date('d M Y, H:i', strtotime($k->waktu_mulai)) ?></span>
                                    </div>
                                    <div class="schedule-row">
                                        <span class="time-label">
                                            <i class="bi bi-stop-circle-fill text-danger" style="font-size: 0.7rem;"></i> Selesai:
                                        </span>
                                        <span class="val-selesai time-val"><?= date('d M Y, H:i', strtotime($k->waktu_selesai)) ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Inline Edit Form (Hidden by default) -->
                            <div class="time-edit-wrapper d-none w-100" id="time_edit_<?= $k->id ?>">
                                <div class="mb-2">
                                    <label class="d-block text-start text-success fw-bold mb-1" style="font-size:0.7rem;">Waktu Mulai:</label>
                                    <input type="datetime-local" class="form-control form-control-sm py-1 px-2 font-monospace" id="input_mulai_<?= $k->id ?>" value="<?= date('Y-m-d\TH:i', strtotime($k->waktu_mulai)) ?>" style="font-size: 0.75rem;">
                                </div>
                                <div class="mb-2">
                                    <label class="d-block text-start text-danger fw-bold mb-1" style="font-size:0.7rem;">Waktu Selesai:</label>
                                    <input type="datetime-local" class="form-control form-control-sm py-1 px-2 font-monospace" id="input_selesai_<?= $k->id ?>" value="<?= date('Y-m-d\TH:i', strtotime($k->waktu_selesai)) ?>" style="font-size: 0.75rem;">
                                </div>
                                <div class="d-flex gap-2 justify-content-end mt-2">
                                    <button type="button" class="btn btn-sm btn-light border py-1 px-2 rounded-2 text-secondary" onclick="hideQuickTimeEdit(<?= $k->id ?>)" style="font-size:0.72rem;">
                                        Batal
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success py-1 px-3 rounded-2 fw-bold" onclick="saveQuickTime(<?= $k->id ?>)" style="font-size:0.72rem;">
                                        <i class="bi bi-check2 me-1"></i>Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer (Token & Action Buttons) -->
                    <div class="p-3 bg-white border-top mt-auto d-flex justify-content-between align-items-center" style="border-radius: 0 0 20px 20px; border-color: #f1f5f9 !important;">
                        <div>
                            <?php if (!empty($k->token)): ?>
                                <div class="token-chip" onclick="copyToken('<?= htmlspecialchars($k->token, ENT_QUOTES) ?>', this)" title="Klik untuk menyalin token">
                                    <i class="bi bi-key-fill text-warning" style="font-size: 0.8rem;"></i>
                                    <span class="token-lbl">TOKEN:</span>
                                    <span class="token-code"><?= htmlspecialchars((string) $k->token) ?></span>
                                    <i class="bi bi-copy text-muted opacity-75 ms-1" style="font-size: 0.65rem;"></i>
                                </div>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border rounded-pill px-2.5 py-1" style="font-size: 0.68rem; font-weight: 500;">
                                    <i class="bi bi-unlock me-1"></i>Tanpa Token
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <a href="<?= base_url('akademik/manage_soal/' . $k->id) ?>" class="btn-quiz-pill btn btn-dark shadow-sm">
                                <i class="bi bi-journal-plus"></i> Soal
                            </a>
                            <a href="<?= base_url('akademik/lihat_hasil_kuis/' . $k->id) ?>" class="btn-quiz-pill btn btn-outline-primary bg-white shadow-xs">
                                <i class="bi bi-graph-up text-primary"></i> Hasil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>

</div>


<!-- Modal Tambah Kuis -->
<div class="modal fade" id="modalTambahKuis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 880px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <form action="<?= base_url('akademik/simpan_kuis') ?>" method="post">
                <div class="modal-header border-0 p-4 bg-warning text-dark" style="border-radius: 24px 24px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-50 rounded-3 p-2 me-3">
                            <i class="bi bi-lightning-charge-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Buat Kuis Baru</h5>
                            <small class="opacity-75">Ukur Penguasaan Materi Siswa</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                    
                    <div class="row g-4">
                        <!-- Kolom Kiri: Informasi & Jadwal -->
                        <div class="col-lg-6 border-end-lg pe-lg-4">
                            <div class="d-flex align-items-center gap-1.5 mb-3">
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25 px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="bi bi-info-circle me-1"></i>Informasi & Jadwal
                                </span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Judul Kuis <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control border-0 bg-light py-2 rounded-3" required
                                    placeholder="Contoh: Ulangan Harian 1">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Keterangan / Deskripsi</label>
                                <textarea name="deskripsi" class="form-control border-0 bg-light rounded-3" rows="2"
                                    placeholder="Petunjuk pengerjaan kuis..."></textarea>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Durasi (Menit) <span class="text-danger">*</span></label>
                                    <input type="number" name="durasi_menit"
                                        class="form-control border-0 bg-light py-2 rounded-3" required value="30">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Limit Soal (Opsional)</label>
                                    <input type="number" name="limit_soal" class="form-control border-0 bg-light py-2 rounded-3"
                                        placeholder="Semua">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Waktu Mulai <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="waktu_mulai"
                                        class="form-control border-0 bg-light py-2 rounded-3 font-monospace" style="font-size: 0.8rem;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Waktu Selesai <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="waktu_selesai"
                                        class="form-control border-0 bg-light py-2 rounded-3 font-monospace" style="font-size: 0.8rem;" required>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Token & Pengaturan -->
                        <div class="col-lg-6 ps-lg-4">
                            <div class="d-flex align-items-center gap-1.5 mb-3">
                                <span class="badge bg-secondary bg-opacity-10 text-dark border px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="bi bi-sliders me-1"></i>Opsi & Pengaturan
                                </span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Token Kuis (Opsional)</label>
                                <input type="text" name="token" class="form-control border-0 bg-light py-2 rounded-3 font-monospace text-uppercase"
                                    placeholder="Contoh: KUIS01" maxlength="10">
                            </div>

                            <div class="d-flex flex-column gap-2 mb-3">
                                <div class="form-check form-switch bg-light px-3 py-2 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label fw-semibold text-dark mb-0 small" for="add_random_opsi">
                                        <i class="bi bi-shuffle me-1 text-primary"></i> Acak Pilihan (Random ABCD)
                                    </label>
                                    <input class="form-check-input ms-0" type="checkbox" name="random_opsi" value="1"
                                        id="add_random_opsi">
                                </div>

                                <div class="form-check form-switch bg-light px-3 py-2 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label fw-semibold text-dark mb-0 small" for="add_tampilkan_nilai">
                                        <i class="bi bi-eye me-1 text-success"></i> Tampilkan Nilai ke Siswa
                                    </label>
                                    <input class="form-check-input ms-0" type="checkbox" name="tampilkan_nilai" value="1"
                                        id="add_tampilkan_nilai" checked>
                                </div>

                                <div class="form-check form-switch bg-light px-3 py-2 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label fw-semibold text-dark mb-0 small" for="add_require_guru_izin">
                                        <i class="bi bi-shield-lock me-1 text-warning"></i> Butuh Izin Guru (Jika Dibanned)
                                    </label>
                                    <input class="form-check-input ms-0" type="checkbox" name="require_guru_izin" value="1"
                                        id="add_require_guru_izin">
                                </div>
                            </div>

                            <!-- Kuis Susulan -->
                            <div class="form-check form-switch bg-warning bg-opacity-10 px-3 py-2 rounded-3 border border-warning border-opacity-25 d-flex align-items-center justify-content-between">
                                <label class="form-check-label fw-bold text-dark mb-0 small" for="add_tipe_susulan">
                                    <i class="bi bi-arrow-repeat text-warning me-1"></i> Jadikan Kuis Susulan
                                </label>
                                <input class="form-check-input ms-0" type="checkbox" name="tipe_kuis" value="susulan"
                                    id="add_tipe_susulan">
                            </div>

                            <div id="susulanFields" class="mt-2 p-2.5 bg-light rounded-3 d-none">
                                <div class="mb-2">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.68rem;">Kuis Referensi (Ujian Utama)</label>
                                    <select name="kuis_referensi_id" id="kuis_referensi_id"
                                        class="form-select form-select-sm border-0 bg-white py-1.5 rounded-3">
                                        <option value="">— Pilih kuis utama —</option>
                                        <?php foreach ($kuis as $ref): ?>
                                            <?php if (!isset($ref->tipe_kuis) || $ref->tipe_kuis !== 'susulan'): ?>
                                                <option value="<?= $ref->id ?>"><?= htmlspecialchars($ref->judul) ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div id="susulanInfo" class="alert alert-warning border-0 py-1.5 px-2 rounded-2 small mb-2 d-none" style="font-size: 0.72rem;">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    <span id="susulanInfoText">Pilih kuis referensi untuk melihat daftar siswa.</span>
                                </div>
                                <div class="form-check form-switch small">
                                    <input class="form-check-input" type="checkbox" name="salin_soal_referensi"
                                        value="1" id="salin_soal_referensi" checked>
                                    <label class="form-check-label fw-semibold text-dark" for="salin_soal_referensi" style="font-size: 0.75rem;">Salin soal dari kuis referensi</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-between align-items-center" style="border-radius: 0 0 24px 24px;">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2.5 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-5 py-2.5 fw-bold shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i> Simpan & Lanjut ke Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bank Kuis -->
<div class="modal fade" id="modalBankKuis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 p-4 bg-info text-white" style="border-radius: 24px 24px 0 0;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-collection-play-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Bank Kuis - Pilih dari Kelas Lain</h5>
                        <small class="opacity-75">Gunakan kuis yang sudah ada untuk kelas ini</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info rounded-4 small border-0 bg-opacity-10 text-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i> Pilih kuis dan soal yang sudah Anda buat di kelas lain
                    untuk diimpor ke kelas ini.
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small fw-bold text-muted text-uppercase">
                                <th>Judul Kuis</th>
                                <th class="text-center">Asal Kelas</th>
                                <th class="text-center">Durasi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bank_kuis)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-inboxes text-muted opacity-25 d-block fs-1 mb-2"></i>
                                        <span class="text-muted">Tidak ada kuis dari kelas lain tersedia.</span>
                                    </td>
                                </tr>
                            <?php else:
                                foreach ($bank_kuis as $bk): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($bk->judul) ?></div>
                                            <div class="small text-muted text-truncate" style="max-width: 300px;">
                                                <?= htmlspecialchars($bk->deskripsi) ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 rounded-pill fw-semibold">
                                                Kelas <?= $bk->nama_kelas ?>
                                            </span>
                                        </td>
                                        <td class="text-center fw-bold text-warning"><?= $bk->durasi_menit ?>'</td>
                                        <td class="text-center">
                                            <form action="<?= base_url('akademik/impor_kuis') ?>" method="post">
                                                <input type="hidden" name="id" value="<?= $bk->id ?>">
                                                <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                                                <button type="submit"
                                                    class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm"
                                                    onclick="return confirm('Gunakan kuis ini di kelas ini?')">
                                                    Gunakan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Kuis -->
<div class="modal fade" id="modalEditKuis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 880px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <form action="<?= base_url('akademik/simpan_kuis') ?>" method="post">
                <div class="modal-header border-0 p-4 bg-primary text-white" style="border-radius: 24px 24px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-pencil-square fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Edit Pengaturan Kuis</h5>
                            <small class="opacity-75">Sesuaikan waktu, durasi, dan token</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_kuis_id">
                    <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">

                    <div class="row g-4">
                        <!-- Kolom Kiri: Informasi & Waktu -->
                        <div class="col-lg-6 border-end-lg pe-lg-4">
                            <div class="d-flex align-items-center gap-1.5 mb-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="bi bi-info-circle me-1"></i>Informasi & Jadwal
                                </span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Judul Kuis <span class="text-danger">*</span></label>
                                <input type="text" name="judul" id="edit_judul"
                                    class="form-control border-0 bg-light py-2 rounded-3" required
                                    placeholder="Contoh: Ulangan Harian 1">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Keterangan / Deskripsi</label>
                                <textarea name="deskripsi" id="edit_deskripsi" class="form-control border-0 bg-light rounded-3"
                                    rows="2" placeholder="Petunjuk pengerjaan kuis..."></textarea>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Durasi (Menit) <span class="text-danger">*</span></label>
                                    <input type="number" name="durasi_menit" id="edit_durasi"
                                        class="form-control border-0 bg-light py-2 rounded-3" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Limit Soal (Opsional)</label>
                                    <input type="number" name="limit_soal" id="edit_limit_soal"
                                        class="form-control border-0 bg-light py-2 rounded-3" placeholder="Semua">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Waktu Mulai <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="waktu_mulai" id="edit_waktu_mulai"
                                        class="form-control border-0 bg-light py-2 rounded-3 font-monospace" style="font-size: 0.8rem;" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Waktu Selesai <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="waktu_selesai" id="edit_waktu_selesai"
                                        class="form-control border-0 bg-light py-2 rounded-3 font-monospace" style="font-size: 0.8rem;" required>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Token & Pengaturan -->
                        <div class="col-lg-6 ps-lg-4">
                            <div class="d-flex align-items-center gap-1.5 mb-3">
                                <span class="badge bg-secondary bg-opacity-10 text-dark border px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="bi bi-sliders me-1"></i>Opsi & Pengaturan
                                </span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase" style="font-size: 0.72rem;">Token Kuis (Opsional)</label>
                                <input type="text" name="token" id="edit_token"
                                    class="form-control border-0 bg-light py-2 rounded-3 font-monospace text-uppercase" placeholder="Contoh: KUIS01"
                                    maxlength="10">
                            </div>

                            <div class="d-flex flex-column gap-2 mb-3">
                                <div class="form-check form-switch bg-light px-3 py-2 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label fw-semibold text-dark mb-0 small" for="edit_random_opsi">
                                        <i class="bi bi-shuffle me-1 text-primary"></i> Acak Pilihan (Random ABCD)
                                    </label>
                                    <input class="form-check-input ms-0" type="checkbox" name="random_opsi" value="1"
                                        id="edit_random_opsi">
                                </div>

                                <div class="form-check form-switch bg-light px-3 py-2 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label fw-semibold text-dark mb-0 small" for="edit_tampilkan_nilai">
                                        <i class="bi bi-eye me-1 text-success"></i> Tampilkan Nilai ke Siswa
                                    </label>
                                    <input class="form-check-input ms-0" type="checkbox" name="tampilkan_nilai" value="1"
                                        id="edit_tampilkan_nilai">
                                </div>

                                <div class="form-check form-switch bg-light px-3 py-2 rounded-3 d-flex align-items-center justify-content-between">
                                    <label class="form-check-label fw-semibold text-dark mb-0 small" for="edit_require_guru_izin">
                                        <i class="bi bi-shield-lock me-1 text-warning"></i> Butuh Izin Guru (Jika Dibanned)
                                    </label>
                                    <input class="form-check-input ms-0" type="checkbox" name="require_guru_izin" value="1"
                                        id="edit_require_guru_izin">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex justify-content-between align-items-center" style="border-radius: 0 0 24px 24px;">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2.5 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2.5 fw-bold shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i> Perbarui Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rombelId = <?= (int) ($rombel_id ?? 0) ?>;
        const countUrl = '<?= site_url('akademik/count_siswa_belum_ikut_kuis') ?>';
        const addTipeSusulan = document.getElementById('add_tipe_susulan');
        const susulanFields = document.getElementById('susulanFields');
        const kuisReferensiSelect = document.getElementById('kuis_referensi_id');
        const susulanInfo = document.getElementById('susulanInfo');
        const susulanInfoText = document.getElementById('susulanInfoText');

        function toggleSusulanFields() {
            const isSusulan = addTipeSusulan && addTipeSusulan.checked;
            if (susulanFields) {
                susulanFields.classList.toggle('d-none', !isSusulan);
            }
            if (kuisReferensiSelect) {
                kuisReferensiSelect.required = isSusulan;
            }
            if (!isSusulan && susulanInfo) {
                susulanInfo.classList.add('d-none');
            } else {
                loadBelumIkutCount();
            }
        }

        function loadBelumIkutCount() {
            if (!addTipeSusulan || !addTipeSusulan.checked || !kuisReferensiSelect || !kuisReferensiSelect.value) {
                return;
            }
            fetch(countUrl + '?kuis_id=' + encodeURIComponent(kuisReferensiSelect.value) + '&rombel_id=' + rombelId)
                .then(r => r.json())
                .then(data => {
                    if (!susulanInfo || !susulanInfoText) return;
                    susulanInfo.classList.remove('d-none');
                    if (!data.count) {
                        susulanInfoText.innerHTML = '<strong>0 siswa</strong> belum ikut ujian referensi. Kuis susulan tidak akan terlihat oleh siapa pun.';
                        return;
                    }
                    let names = (data.siswa || []).slice(0, 5).map(s => s.nama).join(', ');
                    if (data.count > 5) names += ', ...';
                    susulanInfoText.innerHTML = '<strong>' + data.count + ' siswa</strong> belum ikut ujian referensi dan dapat mengakses kuis susulan ini: ' + names;
                })
                .catch(() => { });
        }

        if (addTipeSusulan) {
            addTipeSusulan.addEventListener('change', toggleSusulanFields);
        }
        if (kuisReferensiSelect) {
            kuisReferensiSelect.addEventListener('change', loadBelumIkutCount);
        }

        const editBtns = document.querySelectorAll('.edit-kuis-btn');
        const modal = new bootstrap.Modal(document.getElementById('modalEditKuis'));

        editBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const judul = this.getAttribute('data-judul');
                const deskripsi = this.getAttribute('data-deskripsi');
                const durasi = this.getAttribute('data-durasi');
                const token = this.getAttribute('data-token');
                const random_opsi = this.getAttribute('data-random_opsi');
                const tampilkan_nilai = this.getAttribute('data-tampilkan_nilai');
                const require_guru_izin = this.getAttribute('data-require_guru_izin');
                const limit_soal = this.getAttribute('data-limit_soal');
                const mulai = this.getAttribute('data-mulai');
                const selesai = this.getAttribute('data-selesai');

                document.getElementById('edit_kuis_id').value = id;
                document.getElementById('edit_judul').value = judul;
                document.getElementById('edit_deskripsi').value = deskripsi;
                document.getElementById('edit_durasi').value = durasi;
                document.getElementById('edit_token').value = token;
                document.getElementById('edit_limit_soal').value = limit_soal;
                document.getElementById('edit_random_opsi').checked = (random_opsi == 1);
                document.getElementById('edit_tampilkan_nilai').checked = (tampilkan_nilai == 1);
                document.getElementById('edit_require_guru_izin').checked = (require_guru_izin == 1);
                document.getElementById('edit_waktu_mulai').value = mulai;
                document.getElementById('edit_waktu_selesai').value = selesai;

                modal.show();
            });
        });

        window.showQuickTimeEdit = function (id) {
            document.getElementById('time_display_' + id).classList.add('d-none');
            document.getElementById('time_edit_' + id).classList.remove('d-none');
        };

        window.hideQuickTimeEdit = function (id) {
            document.getElementById('time_display_' + id).classList.remove('d-none');
            document.getElementById('time_edit_' + id).classList.add('d-none');
        };

        window.saveQuickTime = function (id) {
            const mulai = document.getElementById('input_mulai_' + id).value;
            const selesai = document.getElementById('input_selesai_' + id).value;

            if (!mulai || !selesai) {
                alert('Waktu mulai dan selesai harus diisi!');
                return;
            }

            const formData = new FormData();
            formData.append('id', id);
            formData.append('waktu_mulai', mulai);
            formData.append('waktu_selesai', selesai);

            fetch('<?= base_url("akademik/update_waktu_kuis_ajax") ?>', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.reload();
                    } else {
                        alert('Gagal memperbarui waktu: ' + data.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi kesalahan koneksi.');
                });
        };

        window.startKuisNow = function(id) {
            Swal.fire({
                title: 'Mulai Kuis?',
                text: 'Waktu mulai akan diatur ke saat ini, dan waktu selesai akan menyesuaikan durasi.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Mulai Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url("akademik/start_kuis_now") ?>/' + id, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                Swal.fire('Berhasil!', data.message, 'success').then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire('Gagal!', data.message, 'error');
                            }
                        }).catch(err => Swal.fire('Error!', 'Terjadi kesalahan koneksi.', 'error'));
                }
            });
        };

        window.stopKuisNow = function(id) {
            Swal.fire({
                title: 'Hentikan Kuis?',
                text: 'Siswa yang sedang mengerjakan tidak dapat melanjutkan kuis ini.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hentikan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url("akademik/stop_kuis_now") ?>/' + id, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                Swal.fire('Berhasil!', data.message, 'success').then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire('Gagal!', data.message, 'error');
                            }
                        }).catch(err => Swal.fire('Error!', 'Terjadi kesalahan koneksi.', 'error'));
                }
            });
        };

        window.copyToken = function (token, el) {
            if (!token) return;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(token).then(() => {
                    showCopiedFeedback(el, token);
                }).catch(() => fallbackCopy(token, el));
            } else {
                fallbackCopy(token, el);
            }
        };

        function showCopiedFeedback(el, token) {
            const orig = el.innerHTML;
            el.innerHTML = '<i class="bi bi-check2 text-success"></i> <span class="token-lbl text-success">SALIN!</span> <span class="token-code text-success">' + token + '</span>';
            setTimeout(() => { el.innerHTML = orig; }, 1500);
        }

        function fallbackCopy(token, el) {
            const ta = document.createElement('textarea');
            ta.value = token;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            showCopiedFeedback(el, token);
        }
    });
</script>