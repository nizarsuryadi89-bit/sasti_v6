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
    <a href="' . base_url('akademik/rekap_kuis/' . $jadwal->id) . '" class="btn btn-info text-white rounded-pill fw-bold shadow-sm px-3" style="font-size:0.8rem;">
        <i class="bi bi-clipboard2-check-fill me-1"></i>Rekap Laporan
    </a>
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
                            <?php if (!empty($k->is_publik)): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-0.5 fw-bold" style="font-size: 0.68rem;">
                                    <i class="bi bi-globe2 me-1"></i> Publik
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Direct Actions: Preview, Edit, Hapus (Tidak disembunyikan di dropdown) -->
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <?php if (!empty($k->is_publik)): ?>
                                <button type="button" class="btn-action-ghost text-primary fw-bold" onclick="copyPublicLink('<?= site_url('kuis_umum/ikut/' . $k->id) ?>', this)" title="Salin Tautan Kuis untuk Siswa Umum / Eksternal">
                                    <i class="bi bi-share-fill"></i> <span>Link Publik</span>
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
                                data-max_pelanggaran="<?= isset($k->max_pelanggaran) && (int) $k->max_pelanggaran > 0 ? (int) $k->max_pelanggaran : 3 ?>"
                                data-is_publik="<?= isset($k->is_publik) ? $k->is_publik : 0 ?>"
                                data-deskripsi_publik="<?= htmlspecialchars($k->deskripsi_publik ?? '', ENT_QUOTES) ?>"
                                data-limit_soal="<?= isset($k->limit_soal) && $k->limit_soal > 0 ? $k->limit_soal : '' ?>"
                                data-mulai="<?= date('Y-m-d\TH:i', strtotime($k->waktu_mulai)) ?>"
                                data-selesai="<?= date('Y-m-d\TH:i', strtotime($k->waktu_selesai)) ?>"
                                data-is_sesi="<?= isset($k->is_sesi) ? $k->is_sesi : 0 ?>"
                                data-tipe_sesi="<?= htmlspecialchars($k->tipe_sesi ?? 'none', ENT_QUOTES) ?>"
                                data-sesi_aktif="<?= htmlspecialchars($k->sesi_aktif ?? '1', ENT_QUOTES) ?>"
                                data-token_sesi_2="<?= htmlspecialchars((string) ($k->token_sesi_2 ?? ''), ENT_QUOTES) ?>"
                                data-is_komposisi_soal="<?= isset($k->is_komposisi_soal) ? $k->is_komposisi_soal : 0 ?>"
                                data-komposisi_soal="<?= htmlspecialchars($k->komposisi_soal ?? '', ENT_QUOTES) ?>"
                                title="Edit Pengaturan Kuis">
                                <i class="bi bi-pencil-square text-primary"></i> <span>Edit</span>
                            </button>
                            <?php
                            $peserta_aktif_count = (int) ($k->total_peserta ?? 0);
                            $data_siswa_count = $peserta_aktif_count
                                + (int) ($k->total_arsip ?? 0)
                                + (int) ($k->total_remedial ?? 0)
                                + (int) ($k->total_peserta_umum ?? 0);
                            $has_student_data = $data_siswa_count > 0;
                            $delete_title = $has_student_data
                                ? 'Tidak dapat dihapus: sudah ada data pengerjaan siswa'
                                : 'Hapus Kuis';
                            ?>
                            <a href="<?= base_url('akademik/delete_kuis/' . $k->id) ?>"
                                class="btn-action-ghost btn-delete js-delete-kuis<?= $has_student_data ? ' opacity-75' : '' ?>"
                                data-has-data="<?= $has_student_data ? '1' : '0' ?>"
                                data-peserta="<?= $peserta_aktif_count > 0 ? $peserta_aktif_count : $data_siswa_count ?>"
                                data-judul="<?= htmlspecialchars($k->judul, ENT_QUOTES) ?>"
                                title="<?= $delete_title ?>">
                                <i class="bi bi-trash3 text-danger"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="px-3 pt-1 pb-3 flex-grow-1 d-flex flex-column">
                        <h5 class="fw-bold text-dark mb-1 lh-sm" style="font-size: 1.05rem; letter-spacing: -0.2px;">
                            <?= htmlspecialchars($k->judul) ?>
                        </h5>
                        <?php $lapor_walikelas = !isset($k->lapor_walikelas) || (int) $k->lapor_walikelas === 1; ?>
                        <div class="mb-2">
                            <button type="button" class="btn btn-sm rounded-pill js-toggle-tagihan <?= $lapor_walikelas ? 'btn-outline-success' : 'btn-outline-secondary' ?>"
                                data-id="<?= (int) $k->id ?>" data-active="<?= $lapor_walikelas ? '1' : '0' ?>"
                                title="Tentukan apakah kuis ini dihitung sebagai tagihan pada rekap wali kelas">
                                <i class="bi <?= $lapor_walikelas ? 'bi-check-circle-fill' : 'bi-dash-circle' ?> me-1"></i>
                                <span><?= $lapor_walikelas ? 'Tagihan wali kelas: Aktif' : 'Tagihan wali kelas: Nonaktif' ?></span>
                            </button>
                        </div>

                        <!-- Fitur Badge & Quick Switcher 2 Sesi -->
                        <?php if (!empty($k->is_sesi) && !empty($k->tipe_sesi) && $k->tipe_sesi !== 'none'): 
                            $sesi_label = ($k->tipe_sesi === 'ganjil_genap') ? 'Ganjil / Genap' : 'Kecil / Besar';
                            $sesi_btn_class = 'btn-outline-primary';
                            $sesi_aktif_text = '🟢 Sesi 1 Aktif';
                            if ($k->sesi_aktif === '2') {
                                $sesi_btn_class = 'btn-outline-warning text-dark';
                                $sesi_aktif_text = '🟡 Sesi 2 Aktif';
                            } elseif ($k->sesi_aktif === 'all') {
                                $sesi_btn_class = 'btn-outline-success';
                                $sesi_aktif_text = '🔵 Semua Sesi Buka';
                            }
                        ?>
                            <div class="mb-2 d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background: #fdf4ff; color: #86198f; border: 1px solid #f0abfc; font-size: 0.72rem;">
                                    <i class="bi bi-people-fill me-1"></i>2 Sesi: <?= $sesi_label ?>
                                </span>

                                <!-- Quick Switcher Dropdown -->
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-xs rounded-pill px-2.5 py-1 fw-bold dropdown-toggle d-inline-flex align-items-center gap-1 <?= $sesi_btn_class ?>" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btnSesiDropdown_<?= $k->id ?>" style="font-size: 0.72rem;">
                                        <i class="bi bi-broadcast"></i>
                                        <span id="labelSesiText_<?= $k->id ?>"><?= $sesi_aktif_text ?></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 0.78rem;">
                                        <li><h6 class="dropdown-header small text-uppercase">Pilih Sesi Ujian:</h6></li>
                                        <li><a class="dropdown-item fw-semibold text-primary" href="javascript:void(0)" onclick="quickSwitchSesi(<?= $k->id ?>, '1')"><i class="bi bi-check2 <?= $k->sesi_aktif === '1' ? '' : 'invisible' ?> me-1" id="checkSesi1_<?= $k->id ?>"></i>🟢 Aktifkan Sesi 1</a></li>
                                        <li><a class="dropdown-item fw-semibold text-warning-emphasis" href="javascript:void(0)" onclick="quickSwitchSesi(<?= $k->id ?>, '2')"><i class="bi bi-check2 <?= $k->sesi_aktif === '2' ? '' : 'invisible' ?> me-1" id="checkSesi2_<?= $k->id ?>"></i>🟡 Aktifkan Sesi 2</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item fw-semibold text-success" href="javascript:void(0)" onclick="quickSwitchSesi(<?= $k->id ?>, 'all')"><i class="bi bi-check2 <?= $k->sesi_aktif === 'all' ? '' : 'invisible' ?> me-1" id="checkSesiAll_<?= $k->id ?>"></i>🔵 Buka Kedua Sesi</a></li>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($is_susulan): ?>
                            <div class="text-muted mb-2 d-flex align-items-center gap-2" style="font-size:0.75rem;">
                                <span><i class="bi bi-link-45deg"></i> Ref: <?= htmlspecialchars($ref_judul) ?></span>
                                <span class="badge bg-warning bg-opacity-10 text-dark fw-bold px-2 py-0.5 rounded-pill">
                                    <i class="bi bi-people-fill text-warning me-1"></i><?= $peserta_belum_ikut ?> siswa belum ikut
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Badge Kuota Komposisi Soal -->
                        <?php if (!empty($k->is_komposisi_soal) && !empty($k->komposisi_soal)): 
                            $komposisi_label = $this->Kuis_model->format_komposisi_label($k->komposisi_soal);
                            if (!empty($komposisi_label)):
                        ?>
                            <div class="mb-2">
                                <span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; font-size: 0.72rem;" title="Komposisi Soal Ujian">
                                    <i class="bi bi-pie-chart-fill me-1"></i>Kuota: <?= htmlspecialchars($komposisi_label) ?>
                                </span>
                            </div>
                        <?php endif; endif; ?>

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

                                <!-- Tombol Besar Mulai / Selesai Kuis -->
                                <div class="mt-2 pt-2 border-top d-flex gap-2">
                                    <?php if ($status_class === 'status-active'): ?>
                                        <button type="button" class="btn btn-danger btn-sm w-100 rounded-3 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-2" onclick="stopKuisNow(<?= $k->id ?>)" style="font-size: 0.85rem;">
                                            <i class="bi bi-stop-circle-fill fs-5"></i>
                                            <span>Selesaikan Kuis</span>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-success btn-sm w-100 rounded-3 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-2" onclick="startKuisNow(<?= $k->id ?>)" style="font-size: 0.85rem;">
                                            <i class="bi bi-play-circle-fill fs-5"></i>
                                            <span>Mulai Kuis Sekarang</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Inline Edit Form (Hidden by default) -->
                            <div class="time-edit-wrapper d-none w-100" id="time_edit_<?= $k->id ?>">
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    <button type="button" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0 fw-semibold" onclick="quickPresetTime(<?= $k->id ?>, 0, <?= (int) $k->durasi_menit ?: 30 ?>)" style="font-size: 0.68rem;">Mulai Sekarang</button>
                                    <button type="button" class="btn btn-xs btn-outline-success rounded-pill px-2 py-0 fw-semibold" onclick="quickExtendTime(<?= $k->id ?>, 15)" style="font-size: 0.68rem;">+15 Mnt</button>
                                    <button type="button" class="btn btn-xs btn-outline-success rounded-pill px-2 py-0 fw-semibold" onclick="quickExtendTime(<?= $k->id ?>, 30)" style="font-size: 0.68rem;">+30 Mnt</button>
                                    <button type="button" class="btn btn-xs btn-outline-success rounded-pill px-2 py-0 fw-semibold" onclick="quickExtendTime(<?= $k->id ?>, 60)" style="font-size: 0.68rem;">+60 Mnt</button>
                                </div>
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
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <?php if (!empty($k->is_sesi) && !empty($k->token_sesi_2)): ?>
                                <div class="token-chip" onclick="copyToken('<?= htmlspecialchars($k->token, ENT_QUOTES) ?>', this)" title="Klik untuk menyalin token Sesi 1">
                                    <i class="bi bi-key-fill text-primary" style="font-size: 0.8rem;"></i>
                                    <span class="token-lbl">SESI 1:</span>
                                    <span class="token-code"><?= htmlspecialchars((string) $k->token) ?></span>
                                    <i class="bi bi-copy text-muted opacity-75 ms-1" style="font-size: 0.65rem;"></i>
                                </div>
                                <div class="token-chip" onclick="copyToken('<?= htmlspecialchars($k->token_sesi_2, ENT_QUOTES) ?>', this)" title="Klik untuk menyalin token Sesi 2">
                                    <i class="bi bi-key-fill text-warning" style="font-size: 0.8rem;"></i>
                                    <span class="token-lbl">SESI 2:</span>
                                    <span class="token-code"><?= htmlspecialchars((string) $k->token_sesi_2) ?></span>
                                    <i class="bi bi-copy text-muted opacity-75 ms-1" style="font-size: 0.65rem;"></i>
                                </div>
                            <?php elseif (!empty($k->token)): ?>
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
                            <a href="<?= base_url('akademik/cetak_lembar_soal/' . $k->id) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center p-0 shadow-xs" style="width: 34px; height: 34px;" title="Cetak Naskah Soal Ujian Kertas (Darurat / Listrik Mati / Tanpa Jaringan)">
                                <i class="bi bi-printer"></i>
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
                                    <input type="number" name="limit_soal" id="add_limit_soal" class="form-control border-0 bg-light py-2 rounded-3"
                                        placeholder="Semua">
                                </div>
                            </div>

                            <!-- Fitur Komposisi / Kuota Soal per Tipe (PG, MCMA, dll) -->
                            <div class="p-3 rounded-3 border mb-3" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                                <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                                    <div>
                                        <label class="form-check-label fw-bold mb-0 small text-dark" for="add_is_komposisi_soal" style="font-size: 0.78rem;">
                                            <i class="bi bi-pie-chart-fill text-primary me-1"></i> Atur Kuota per Tipe Soal (Kebutuhan Ujian)
                                        </label>
                                        <div class="text-muted" style="font-size: 0.67rem;">Ambil acak sebagian soal sesuai tipe (misal: 30 PG &amp; 5 MCMA)</div>
                                    </div>
                                    <input class="form-check-input ms-0" type="checkbox" name="is_komposisi_soal" value="1" id="add_is_komposisi_soal" onchange="toggleKomposisiFields('add')">
                                </div>

                                <div id="add_komposisi_container" class="mt-2.5 pt-2 border-top d-none">
                                    <div class="row g-2">
                                        <!-- Pilihan Ganda (PG) -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>🔘 Pilihan Ganda (PG)</span>
                                                <span class="text-primary fw-bold" id="add_avail_pg">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_pg" id="add_komposisi_pg" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('add')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Ganda Kompleks (MCMA / Ceklis) -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>☑️ MCMA / Ceklis</span>
                                                <span class="text-primary fw-bold" id="add_avail_ceklis">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_ceklis" id="add_komposisi_ceklis" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('add')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Menjodohkan (Matching) -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>🔄 Menjodohkan</span>
                                                <span class="text-muted" id="add_avail_matching">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_matching" id="add_komposisi_matching" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('add')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Benar / Salah -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>⚖️ Benar / Salah</span>
                                                <span class="text-muted" id="add_avail_benar_salah">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_benar_salah" id="add_komposisi_benar_salah" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('add')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Isian Singkat -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>✏️ Isian Singkat</span>
                                                <span class="text-muted" id="add_avail_isian">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_isian" id="add_komposisi_isian" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('add')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Essai / Uraian -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>📝 Essai / Uraian</span>
                                                <span class="text-muted" id="add_avail_essai">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_essai" id="add_komposisi_essai" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('add')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-2.5 p-2 rounded-2 bg-primary bg-opacity-10 d-flex align-items-center justify-content-between border border-primary-subtle" style="font-size: 0.72rem;">
                                        <span class="fw-bold text-primary"><i class="bi bi-info-circle me-1"></i>Total Soal Ujian Terpilih:</span>
                                        <span class="badge bg-primary text-white" id="add_komposisi_total_badge">0 Soal</span>
                                    </div>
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

                                <div class="bg-light px-3 py-2 rounded-3">
                                    <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                                        <label class="form-check-label fw-semibold text-dark mb-0 small" for="add_require_guru_izin">
                                            <i class="bi bi-shield-lock me-1 text-warning"></i> Butuh Izin Guru (Jika Dibanned)
                                        </label>
                                        <input class="form-check-input ms-0" type="checkbox" name="require_guru_izin" value="1"
                                            id="add_require_guru_izin">
                                    </div>
                                    <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                        <label class="small text-muted fw-semibold mb-0" for="add_max_pelanggaran">Batas Pelanggaran (Banned):</label>
                                        <select name="max_pelanggaran" id="add_max_pelanggaran" class="form-select form-select-sm border-0 bg-white fw-bold w-auto">
                                            <option value="1">1x (Langsung Banned)</option>
                                            <option value="2">2x Pelanggaran</option>
                                            <option value="3" selected>3x Pelanggaran</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-check form-switch bg-primary bg-opacity-10 px-3 py-2 rounded-3 border border-primary border-opacity-25 d-flex align-items-center justify-content-between">
                                    <div>
                                        <label class="form-check-label fw-bold text-primary mb-0 small" for="add_is_publik">
                                            <i class="bi bi-globe2 me-1"></i> Buka untuk Siswa Umum / Eksternal
                                        </label>
                                        <div class="text-muted" style="font-size: 0.68rem;">Peserta luar sekolah dapat mendaftar mandiri</div>
                                    </div>
                                    <input class="form-check-input ms-0" type="checkbox" name="is_publik" value="1"
                                        id="add_is_publik">
                                </div>

                                <!-- Fitur Pembagian 2 Sesi Ujian (50% Siswa) -->
                                <div class="p-3 rounded-3 border" style="background: #fdf4ff; border-color: #f0abfc !important;">
                                    <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                                        <div>
                                            <label class="form-check-label fw-bold mb-0 small" for="add_is_sesi" style="color: #86198f;">
                                                <i class="bi bi-people-fill me-1"></i> Bagi Menjadi 2 Sesi (50% Siswa)
                                            </label>
                                            <div class="text-muted" style="font-size: 0.68rem;">Siswa dibagi 50% berdasarkan nomor urut absen kelas</div>
                                        </div>
                                        <input class="form-check-input ms-0" type="checkbox" name="is_sesi" value="1" id="add_is_sesi" onchange="toggleSesiFields('add')">
                                    </div>

                                    <div id="add_sesi_container" class="mt-2.5 pt-2 border-top border-purple border-opacity-25 d-none">
                                        <!-- Metode Pembagian -->
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-uppercase text-muted mb-1" style="font-size: 0.68rem;">Pilihan Pembagian:</label>
                                            <div class="d-flex gap-2">
                                                <div class="form-check form-check-inline bg-white px-2.5 py-1.5 rounded-2 border flex-fill mb-0">
                                                    <input class="form-check-input" type="radio" name="tipe_sesi" id="add_tipe_ganjil_genap" value="ganjil_genap" checked onchange="previewSesiRoster('add')">
                                                    <label class="form-check-label small fw-semibold text-dark" for="add_tipe_ganjil_genap" style="font-size: 0.72rem;">
                                                        <span class="d-block fw-bold text-primary">Ganjil / Genap</span>
                                                        <span class="text-muted extra-small">Sesi 1: Ganjil &bull; Sesi 2: Genap</span>
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline bg-white px-2.5 py-1.5 rounded-2 border flex-fill mb-0">
                                                    <input class="form-check-input" type="radio" name="tipe_sesi" id="add_tipe_besar_kecil" value="besar_kecil" onchange="previewSesiRoster('add')">
                                                    <label class="form-check-label small fw-semibold text-dark" for="add_tipe_besar_kecil" style="font-size: 0.72rem;">
                                                        <span class="d-block fw-bold text-success">Kecil / Besar</span>
                                                        <span class="text-muted extra-small">Sesi 1: 1-50% &bull; Sesi 2: 51-100%</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Sesi Aktif Saat Ini -->
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-uppercase text-muted mb-1" style="font-size: 0.68rem;">Sesi Yang Boleh Masuk:</label>
                                            <div class="btn-group w-100 btn-group-sm" role="group">
                                                <input type="radio" class="btn-check" name="sesi_aktif" id="add_sesi_aktif_1" value="1" checked>
                                                <label class="btn btn-outline-primary fw-bold" for="add_sesi_aktif_1" style="font-size: 0.73rem;">🟢 Sesi 1 Saja</label>

                                                <input type="radio" class="btn-check" name="sesi_aktif" id="add_sesi_aktif_2" value="2">
                                                <label class="btn btn-outline-warning fw-bold text-dark" for="add_sesi_aktif_2" style="font-size: 0.73rem;">🟡 Sesi 2 Saja</label>

                                                <input type="radio" class="btn-check" name="sesi_aktif" id="add_sesi_aktif_all" value="all">
                                                <label class="btn btn-outline-success fw-bold" for="add_sesi_aktif_all" style="font-size: 0.73rem;">🔵 Buka Semua</label>
                                            </div>
                                        </div>

                                        <!-- Token Sesi 2 Opsional -->
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-1" style="font-size: 0.68rem;">Token Sesi 2 (Opsional):</label>
                                            <input type="text" name="token_sesi_2" id="add_token_sesi_2" class="form-control form-control-sm border-0 bg-white font-monospace text-uppercase" placeholder="Kosongkan jika sama dengan token utama" maxlength="10">
                                        </div>

                                        <!-- Preview Roster Box -->
                                        <div class="bg-white p-2 rounded-2 border" id="add_sesi_preview_box" style="font-size: 0.72rem;">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <span class="fw-bold text-dark"><i class="bi bi-eye me-1"></i> Daftar Siswa per Sesi:</span>
                                                <span class="badge bg-light text-muted border" id="add_sesi_total_siswa">Memuat...</span>
                                            </div>
                                            <div class="row g-1">
                                                <div class="col-6">
                                                    <div class="p-1.5 rounded border border-primary-subtle bg-primary bg-opacity-10">
                                                        <strong class="text-primary d-block mb-1" id="add_label_sesi_1">Sesi 1</strong>
                                                        <div class="overflow-auto text-muted" id="add_list_sesi_1" style="max-height: 90px; font-size: 0.67rem; line-height: 1.35;">-</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="p-1.5 rounded border border-warning-subtle bg-warning bg-opacity-10">
                                                        <strong class="text-warning-emphasis d-block mb-1" id="add_label_sesi_2">Sesi 2</strong>
                                                        <div class="overflow-auto text-muted" id="add_list_sesi_2" style="max-height: 90px; font-size: 0.67rem; line-height: 1.35;">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

                            <!-- Fitur Komposisi / Kuota Soal per Tipe (PG, MCMA, dll) -->
                            <div class="p-3 rounded-3 border mb-3" style="background: #f8fafc; border-color: #cbd5e1 !important;">
                                <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                                    <div>
                                        <label class="form-check-label fw-bold mb-0 small text-dark" for="edit_is_komposisi_soal" style="font-size: 0.78rem;">
                                            <i class="bi bi-pie-chart-fill text-primary me-1"></i> Atur Kuota per Tipe Soal (Kebutuhan Ujian)
                                        </label>
                                        <div class="text-muted" style="font-size: 0.67rem;">Ambil acak sebagian soal sesuai tipe (misal: 30 PG &amp; 5 MCMA)</div>
                                    </div>
                                    <input class="form-check-input ms-0" type="checkbox" name="is_komposisi_soal" value="1" id="edit_is_komposisi_soal" onchange="toggleKomposisiFields('edit')">
                                </div>

                                <div id="edit_komposisi_container" class="mt-2.5 pt-2 border-top d-none">
                                    <div class="row g-2">
                                        <!-- Pilihan Ganda (PG) -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>🔘 Pilihan Ganda (PG)</span>
                                                <span class="text-primary fw-bold" id="edit_avail_pg">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_pg" id="edit_komposisi_pg" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('edit')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Ganda Kompleks (MCMA / Ceklis) -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>☑️ MCMA / Ceklis</span>
                                                <span class="text-primary fw-bold" id="edit_avail_ceklis">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_ceklis" id="edit_komposisi_ceklis" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('edit')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Menjodohkan (Matching) -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>🔄 Menjodohkan</span>
                                                <span class="text-muted" id="edit_avail_matching">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_matching" id="edit_komposisi_matching" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('edit')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Benar / Salah -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>⚖️ Benar / Salah</span>
                                                <span class="text-muted" id="edit_avail_benar_salah">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_benar_salah" id="edit_komposisi_benar_salah" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('edit')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Isian Singkat -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>✏️ Isian Singkat</span>
                                                <span class="text-muted" id="edit_avail_isian">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_isian" id="edit_komposisi_isian" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('edit')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>

                                        <!-- Essai / Uraian -->
                                        <div class="col-6">
                                            <label class="form-label fw-semibold small text-muted mb-0.5 d-flex justify-content-between" style="font-size: 0.68rem;">
                                                <span>📝 Essai / Uraian</span>
                                                <span class="text-muted" id="edit_avail_essai">Tersedia: 0</span>
                                            </label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="komposisi_essai" id="edit_komposisi_essai" class="form-control border-0 bg-white fw-bold py-1.5" placeholder="0" min="0" oninput="calcKomposisiTotal('edit')">
                                                <span class="input-group-text border-0 bg-white text-muted small" style="font-size: 0.7rem;">Soal</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-2.5 p-2 rounded-2 bg-primary bg-opacity-10 d-flex align-items-center justify-content-between border border-primary-subtle" style="font-size: 0.72rem;">
                                        <span class="fw-bold text-primary"><i class="bi bi-info-circle me-1"></i>Total Soal Ujian Terpilih:</span>
                                        <span class="badge bg-primary text-white" id="edit_komposisi_total_badge">0 Soal</span>
                                    </div>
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

                                <div class="bg-light px-3 py-2 rounded-3">
                                    <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                                        <label class="form-check-label fw-semibold text-dark mb-0 small" for="edit_require_guru_izin">
                                            <i class="bi bi-shield-lock me-1 text-warning"></i> Butuh Izin Guru (Jika Dibanned)
                                        </label>
                                        <input class="form-check-input ms-0" type="checkbox" name="require_guru_izin" value="1"
                                            id="edit_require_guru_izin">
                                    </div>
                                    <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                        <label class="small text-muted fw-semibold mb-0" for="edit_max_pelanggaran">Batas Pelanggaran (Banned):</label>
                                        <select name="max_pelanggaran" id="edit_max_pelanggaran" class="form-select form-select-sm border-0 bg-white fw-bold w-auto">
                                            <option value="1">1x (Langsung Banned)</option>
                                            <option value="2">2x Pelanggaran</option>
                                            <option value="3">3x Pelanggaran</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-check form-switch bg-primary bg-opacity-10 px-3 py-2 rounded-3 border border-primary border-opacity-25 d-flex align-items-center justify-content-between">
                                    <div>
                                        <label class="form-check-label fw-bold text-primary mb-0 small" for="edit_is_publik">
                                            <i class="bi bi-globe2 me-1"></i> Buka untuk Siswa Umum / Eksternal
                                        </label>
                                        <div class="text-muted" style="font-size: 0.68rem;">Peserta luar sekolah dapat mendaftar mandiri</div>
                                    </div>
                                    <input class="form-check-input ms-0" type="checkbox" name="is_publik" value="1"
                                        id="edit_is_publik">
                                </div>

                                <!-- Fitur Pembagian 2 Sesi Ujian (50% Siswa) -->
                                <div class="p-3 rounded-3 border mt-3" style="background: #fdf4ff; border-color: #f0abfc !important;">
                                    <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                                        <div>
                                            <label class="form-check-label fw-bold mb-0 small" for="edit_is_sesi" style="color: #86198f;">
                                                <i class="bi bi-people-fill me-1"></i> Bagi Menjadi 2 Sesi (50% Siswa)
                                            </label>
                                            <div class="text-muted" style="font-size: 0.68rem;">Siswa dibagi 50% berdasarkan nomor urut absen kelas</div>
                                        </div>
                                        <input class="form-check-input ms-0" type="checkbox" name="is_sesi" value="1" id="edit_is_sesi" onchange="toggleSesiFields('edit')">
                                    </div>

                                    <div id="edit_sesi_container" class="mt-2.5 pt-2 border-top border-purple border-opacity-25 d-none">
                                        <!-- Metode Pembagian -->
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-uppercase text-muted mb-1" style="font-size: 0.68rem;">Pilihan Pembagian:</label>
                                            <div class="d-flex gap-2">
                                                <div class="form-check form-check-inline bg-white px-2.5 py-1.5 rounded-2 border flex-fill mb-0">
                                                    <input class="form-check-input" type="radio" name="tipe_sesi" id="edit_tipe_ganjil_genap" value="ganjil_genap" checked onchange="previewSesiRoster('edit')">
                                                    <label class="form-check-label small fw-semibold text-dark" for="edit_tipe_ganjil_genap" style="font-size: 0.72rem;">
                                                        <span class="d-block fw-bold text-primary">Ganjil / Genap</span>
                                                        <span class="text-muted extra-small">Sesi 1: Ganjil &bull; Sesi 2: Genap</span>
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline bg-white px-2.5 py-1.5 rounded-2 border flex-fill mb-0">
                                                    <input class="form-check-input" type="radio" name="tipe_sesi" id="edit_tipe_besar_kecil" value="besar_kecil" onchange="previewSesiRoster('edit')">
                                                    <label class="form-check-label small fw-semibold text-dark" for="edit_tipe_besar_kecil" style="font-size: 0.72rem;">
                                                        <span class="d-block fw-bold text-success">Kecil / Besar</span>
                                                        <span class="text-muted extra-small">Sesi 1: 1-50% &bull; Sesi 2: 51-100%</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Sesi Aktif Saat Ini -->
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-uppercase text-muted mb-1" style="font-size: 0.68rem;">Sesi Yang Boleh Masuk:</label>
                                            <div class="btn-group w-100 btn-group-sm" role="group">
                                                <input type="radio" class="btn-check" name="sesi_aktif" id="edit_sesi_aktif_1" value="1" checked>
                                                <label class="btn btn-outline-primary fw-bold" for="edit_sesi_aktif_1" style="font-size: 0.73rem;">🟢 Sesi 1 Saja</label>

                                                <input type="radio" class="btn-check" name="sesi_aktif" id="edit_sesi_aktif_2" value="2">
                                                <label class="btn btn-outline-warning fw-bold text-dark" for="edit_sesi_aktif_2" style="font-size: 0.73rem;">🟡 Sesi 2 Saja</label>

                                                <input type="radio" class="btn-check" name="sesi_aktif" id="edit_sesi_aktif_all" value="all">
                                                <label class="btn btn-outline-success fw-bold" for="edit_sesi_aktif_all" style="font-size: 0.73rem;">🔵 Buka Semua</label>
                                            </div>
                                            <div class="text-muted mt-1" style="font-size: 0.66rem;">
                                                <i class="bi bi-shield-lock-fill text-danger me-1"></i>Siswa di luar sesi aktif otomatis ditolak sistem meskipun tahu token.
                                            </div>
                                        </div>

                                        <!-- Token Sesi 2 Opsional -->
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-1" style="font-size: 0.68rem;">Token Sesi 2 (Opsional):</label>
                                            <input type="text" name="token_sesi_2" id="edit_token_sesi_2" class="form-control form-control-sm border-0 bg-white font-monospace text-uppercase" placeholder="Kosongkan jika sama dengan token utama" maxlength="10">
                                            <div class="text-muted" style="font-size: 0.65rem;">Jika dikosongkan, Sesi 2 memakai token utama di atas.</div>
                                        </div>

                                        <!-- Preview Roster Box -->
                                        <div class="bg-white p-2 rounded-2 border" id="edit_sesi_preview_box" style="font-size: 0.72rem;">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <span class="fw-bold text-dark"><i class="bi bi-eye me-1"></i> Daftar Siswa per Sesi:</span>
                                                <span class="badge bg-light text-muted border" id="edit_sesi_total_siswa">Memuat...</span>
                                            </div>
                                            <div class="row g-1">
                                                <div class="col-6">
                                                    <div class="p-1.5 rounded border border-primary-subtle bg-primary bg-opacity-10">
                                                        <strong class="text-primary d-block mb-1" id="edit_label_sesi_1">Sesi 1</strong>
                                                        <div class="overflow-auto text-muted" id="edit_list_sesi_1" style="max-height: 90px; font-size: 0.67rem; line-height: 1.35;">-</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="p-1.5 rounded border border-warning-subtle bg-warning bg-opacity-10">
                                                        <strong class="text-warning-emphasis d-block mb-1" id="edit_label_sesi_2">Sesi 2</strong>
                                                        <div class="overflow-auto text-muted" id="edit_list_sesi_2" style="max-height: 90px; font-size: 0.67rem; line-height: 1.35;">-</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
        const parseJsonResponse = async function(response) {
            if (!response.ok) {
                throw new Error('Permintaan gagal (HTTP ' + response.status + ')');
            }
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.toLowerCase().includes('application/json')) {
                throw new Error('Server tidak mengembalikan data JSON');
            }
            return response.json();
        };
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
                const max_pelanggaran = this.getAttribute('data-max_pelanggaran') || '3';
                const is_publik = this.getAttribute('data-is_publik');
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
                if (document.getElementById('edit_max_pelanggaran')) {
                    document.getElementById('edit_max_pelanggaran').value = max_pelanggaran;
                }
                if (document.getElementById('edit_is_publik')) {
                    document.getElementById('edit_is_publik').checked = (is_publik == 1);
                }
                document.getElementById('edit_waktu_mulai').value = mulai;
                document.getElementById('edit_waktu_selesai').value = selesai;

                // Set field Sesi Ujian
                const is_sesi = this.getAttribute('data-is_sesi');
                const tipe_sesi = this.getAttribute('data-tipe_sesi') || 'ganjil_genap';
                const sesi_aktif = this.getAttribute('data-sesi_aktif') || '1';
                const token_sesi_2 = this.getAttribute('data-token_sesi_2') || '';

                const editIsSesiEl = document.getElementById('edit_is_sesi');
                if (editIsSesiEl) {
                    editIsSesiEl.checked = (is_sesi == 1);
                }

                if (tipe_sesi === 'besar_kecil') {
                    const el = document.getElementById('edit_tipe_besar_kecil');
                    if (el) el.checked = true;
                } else {
                    const el = document.getElementById('edit_tipe_ganjil_genap');
                    if (el) el.checked = true;
                }

                if (sesi_aktif === '2') {
                    const el = document.getElementById('edit_sesi_aktif_2');
                    if (el) el.checked = true;
                } else if (sesi_aktif === 'all') {
                    const el = document.getElementById('edit_sesi_aktif_all');
                    if (el) el.checked = true;
                } else {
                    const el = document.getElementById('edit_sesi_aktif_1');
                    if (el) el.checked = true;
                }

                const editTokenSesi2El = document.getElementById('edit_token_sesi_2');
                if (editTokenSesi2El) {
                    editTokenSesi2El.value = token_sesi_2;
                }

                toggleSesiFields('edit');

                // Set field Komposisi Soal per Tipe
                const is_komposisi = this.getAttribute('data-is_komposisi_soal');
                const komposisi_raw = this.getAttribute('data-komposisi_soal') || '';
                let komposisi = {};
                try {
                    komposisi = komposisi_raw ? JSON.parse(komposisi_raw) : {};
                } catch(e) {
                    komposisi = {};
                }

                const editIsKomposisiEl = document.getElementById('edit_is_komposisi_soal');
                if (editIsKomposisiEl) {
                    editIsKomposisiEl.checked = (is_komposisi == 1);
                }

                document.getElementById('edit_komposisi_pg').value = (komposisi && komposisi.pilihan_ganda > 0) ? komposisi.pilihan_ganda : '';
                document.getElementById('edit_komposisi_ceklis').value = (komposisi && komposisi.ceklis > 0) ? komposisi.ceklis : '';
                document.getElementById('edit_komposisi_matching').value = (komposisi && komposisi.matching > 0) ? komposisi.matching : '';
                document.getElementById('edit_komposisi_benar_salah').value = (komposisi && komposisi.benar_salah > 0) ? komposisi.benar_salah : '';
                document.getElementById('edit_komposisi_isian').value = (komposisi && komposisi.isian > 0) ? komposisi.isian : '';
                document.getElementById('edit_komposisi_essai').value = (komposisi && komposisi.essai > 0) ? komposisi.essai : '';

                toggleKomposisiFields('edit');
                loadBreakdownSoal('edit', id);

                modal.show();
            });
        });

        window.toggleKomposisiFields = function(prefix) {
            const checkbox = document.getElementById(prefix + '_is_komposisi_soal');
            const container = document.getElementById(prefix + '_komposisi_container');
            const isChecked = checkbox && checkbox.checked;
            if (container) {
                container.classList.toggle('d-none', !isChecked);
            }
            if (isChecked) {
                calcKomposisiTotal(prefix);
            }
        };

        window.calcKomposisiTotal = function(prefix) {
            const pg = parseInt(document.getElementById(prefix + '_komposisi_pg').value) || 0;
            const ceklis = parseInt(document.getElementById(prefix + '_komposisi_ceklis').value) || 0;
            const matching = parseInt(document.getElementById(prefix + '_komposisi_matching').value) || 0;
            const bs = parseInt(document.getElementById(prefix + '_komposisi_benar_salah').value) || 0;
            const isian = parseInt(document.getElementById(prefix + '_komposisi_isian').value) || 0;
            const essai = parseInt(document.getElementById(prefix + '_komposisi_essai').value) || 0;

            const total = pg + ceklis + matching + bs + isian + essai;
            const badge = document.getElementById(prefix + '_komposisi_total_badge');
            if (badge) {
                badge.textContent = total + ' Soal';
            }
            const limitInput = document.getElementById(prefix + '_limit_soal');
            const checkbox = document.getElementById(prefix + '_is_komposisi_soal');
            if (checkbox && checkbox.checked && limitInput && total > 0) {
                limitInput.value = total;
            }
        };

        window.loadBreakdownSoal = function(prefix, kuisId) {
            if (!kuisId) return;
            fetch('<?= base_url("akademik/get_breakdown_soal_ajax") ?>?kuis_id=' + kuisId)
                .then(parseJsonResponse)
                .then(data => {
                    if (data) {
                        const elPg = document.getElementById(prefix + '_avail_pg');
                        if (elPg) elPg.textContent = 'Tersedia: ' + (data.pilihan_ganda || 0);

                        const elCeklis = document.getElementById(prefix + '_avail_ceklis');
                        if (elCeklis) elCeklis.textContent = 'Tersedia: ' + (data.ceklis || 0);

                        const elMatching = document.getElementById(prefix + '_avail_matching');
                        if (elMatching) elMatching.textContent = 'Tersedia: ' + (data.matching || 0);

                        const elBs = document.getElementById(prefix + '_avail_benar_salah');
                        if (elBs) elBs.textContent = 'Tersedia: ' + (data.benar_salah || 0);

                        const elIsian = document.getElementById(prefix + '_avail_isian');
                        if (elIsian) elIsian.textContent = 'Tersedia: ' + (data.isian || 0);

                        const elEssai = document.getElementById(prefix + '_avail_essai');
                        if (elEssai) elEssai.textContent = 'Tersedia: ' + (data.essai || 0);
                    }
                })
                .catch(err => console.error('Error fetching breakdown:', err));
        };

        window.toggleSesiFields = function(prefix) {
            const checkbox = document.getElementById(prefix + '_is_sesi');
            const container = document.getElementById(prefix + '_sesi_container');
            const isChecked = checkbox && checkbox.checked;
            if (container) {
                container.classList.toggle('d-none', !isChecked);
            }
            if (isChecked) {
                previewSesiRoster(prefix);
            }
        };

        window.previewSesiRoster = function(prefix) {
            const radioBesarKecil = document.getElementById(prefix + '_tipe_besar_kecil');
            const tipe = (radioBesarKecil && radioBesarKecil.checked) ? 'besar_kecil' : 'ganjil_genap';
            
            const totalEl = document.getElementById(prefix + '_sesi_total_siswa');
            const list1El = document.getElementById(prefix + '_list_sesi_1');
            const list2El = document.getElementById(prefix + '_list_sesi_2');
            const label1El = document.getElementById(prefix + '_label_sesi_1');
            const label2El = document.getElementById(prefix + '_label_sesi_2');

            if (label1El) label1El.textContent = (tipe === 'ganjil_genap') ? 'Sesi 1 (Absen Ganjil)' : 'Sesi 1 (Absen 1 - 50%)';
            if (label2El) label2El.textContent = (tipe === 'ganjil_genap') ? 'Sesi 2 (Absen Genap)' : 'Sesi 2 (Absen 51% - 100%)';

            fetch('<?= base_url("akademik/preview_sesi_siswa") ?>?rombel_id=' + rombelId + '&tipe_sesi=' + tipe)
                .then(parseJsonResponse)
                .then(data => {
                    if (totalEl) totalEl.textContent = (data.total_siswa || 0) + ' Siswa';
                    if (list1El) {
                        if (data.sesi_1 && data.sesi_1.length > 0) {
                            list1El.innerHTML = data.sesi_1.map(s => '<div class="text-truncate"><strong>' + s.no_absen + '.</strong> ' + s.nama + '</div>').join('');
                        } else {
                            list1El.innerHTML = '<span class="opacity-50 fst-italic">Tidak ada siswa</span>';
                        }
                    }
                    if (list2El) {
                        if (data.sesi_2 && data.sesi_2.length > 0) {
                            list2El.innerHTML = data.sesi_2.map(s => '<div class="text-truncate"><strong>' + s.no_absen + '.</strong> ' + s.nama + '</div>').join('');
                        } else {
                            list2El.innerHTML = '<span class="opacity-50 fst-italic">Tidak ada siswa</span>';
                        }
                    }
                })
                .catch(err => {
                    console.error('Gagal memuat preview sesi', err);
                });
        };

        window.quickSwitchSesi = function(kuisId, sesi) {
            const formData = new FormData();
            formData.append('kuis_id', kuisId);
            formData.append('sesi', sesi);

            fetch('<?= base_url("akademik/switch_sesi_kuis") ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sesi Berhasil Diubah!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else {
                        alert(data.message);
                    }
                    setTimeout(() => {
                        location.reload();
                    }, 700);
                } else {
                    alert(data.message || 'Gagal mengubah sesi');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
            });
        };

        window.copyPublicLink = function (url, btn) {
            navigator.clipboard.writeText(url).then(function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tautan Kuis Publik Disalin!',
                        html: '<p class="small text-muted mb-2">Bagikan tautan berikut ke siswa umum/eksternal untuk pendaftaran mandiri:</p><div class="input-group"><input type="text" class="form-control form-control-sm font-monospace bg-light" readonly value="' + url + '"><button class="btn btn-sm btn-primary" onclick="navigator.clipboard.writeText(\'' + url + '\')">Salin</button></div>',
                        confirmButtonColor: '#0d6efd',
                        confirmButtonText: 'Selesai'
                    });
                } else {
                    alert('Tautan kuis publik berhasil disalin:\n' + url);
                }
            }).catch(function () {
                prompt('Salin tautan kuis publik berikut:', url);
            });
        };

        window.showQuickTimeEdit = function (id) {
            document.getElementById('time_display_' + id).classList.add('d-none');
            document.getElementById('time_edit_' + id).classList.remove('d-none');
        };

        window.hideQuickTimeEdit = function (id) {
            document.getElementById('time_display_' + id).classList.remove('d-none');
            document.getElementById('time_edit_' + id).classList.add('d-none');
        };

        function toLocalDatetimeValue(d) {
            const pad = n => String(n).padStart(2, '0');
            return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
        }

        window.quickPresetTime = function (id, offsetMinutes, durasiMinutes) {
            const start = new Date(Date.now() + offsetMinutes * 60000);
            const end = new Date(start.getTime() + (durasiMinutes || 30) * 60000);
            document.getElementById('input_mulai_' + id).value = toLocalDatetimeValue(start);
            document.getElementById('input_selesai_' + id).value = toLocalDatetimeValue(end);
        };

        window.quickExtendTime = function (id, addMinutes) {
            const endInput = document.getElementById('input_selesai_' + id);
            const base = endInput.value ? new Date(endInput.value) : new Date();
            const now = new Date();
            const ref = base > now ? base : now;
            endInput.value = toLocalDatetimeValue(new Date(ref.getTime() + addMinutes * 60000));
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

        document.querySelectorAll('.js-delete-kuis').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const hasData = link.dataset.hasData === '1';
                const peserta = parseInt(link.dataset.peserta || '0', 10);
                const judul = link.dataset.judul || 'kuis ini';
                const targetUrl = link.getAttribute('href');

                if (hasData) {
                    const msg = 'Kuis "' + judul + '" tidak dapat dihapus karena sudah terdapat isi data pengerjaan/hasil kuis siswa' + (peserta > 0 ? ' (' + peserta + ' data siswa).' : '.');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kuis Tidak Dapat Dihapus',
                            text: msg,
                            confirmButtonColor: '#ef4444',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert(msg);
                    }
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Kuis?',
                        text: 'Hapus kuis "' + judul + '" secara permanen?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            window.location.href = targetUrl;
                        }
                    });
                } else if (confirm('Hapus kuis ini secara permanen?')) {
                    window.location.href = targetUrl;
                }
            });
        });

        document.querySelectorAll('.js-toggle-tagihan').forEach(function(button) {
            button.addEventListener('click', function() {
                const nextActive = button.dataset.active === '1' ? '0' : '1';
                const payload = new FormData();
                payload.append('id', button.dataset.id);
                payload.append('active', nextActive);
                button.disabled = true;

                fetch('<?= base_url('akademik/set_tagihan_kuis') ?>', { method: 'POST', body: payload })
                    .then(response => response.json())
                    .then(result => {
                        if (!result.status) throw new Error(result.message || 'Pengaturan gagal disimpan.');
                        button.dataset.active = String(result.active);
                        const enabled = String(result.active) === '1';
                        button.classList.toggle('btn-outline-success', enabled);
                        button.classList.toggle('btn-outline-secondary', !enabled);
                        button.querySelector('i').className = 'bi ' + (enabled ? 'bi-check-circle-fill' : 'bi-dash-circle') + ' me-1';
                        button.querySelector('span').textContent = 'Tagihan wali kelas: ' + (enabled ? 'Aktif' : 'Nonaktif');
                    })
                    .catch(error => alert(error.message))
                    .finally(() => { button.disabled = false; });
            });
        });
    });
</script>
