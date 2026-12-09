<style>
    /* Styling Pesan DM Modern */
    .pesan-card {
        border-radius: 20px;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid #eef2f6;
        background: #ffffff;
    }
    .pesan-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px -8px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.03) !important;
    }
    .pesan-card.status-unread {
        border-left: 5px solid #ef4444 !important;
        background: linear-gradient(180deg, #ffffff 0%, #fffcfc 100%);
    }
    .pesan-card.status-read {
        border-left: 5px solid #0ea5e9 !important;
    }
    .pesan-card.status-replied {
        border-left: 5px solid #10b981 !important;
    }

    .pesan-bubble-msg {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        font-size: 0.92rem;
        line-height: 1.6;
        color: #1e293b;
    }
    .pesan-bubble-reply {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 16px;
        font-size: 0.92rem;
        line-height: 1.6;
        color: #14532d;
    }
    
    .tab-filter-btn {
        border-radius: 50rem;
        font-weight: 600;
        font-size: 0.84rem;
        padding: 0.5rem 1.25rem;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }
    .tab-filter-btn.active {
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
    }

    .quick-chip {
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
        color: #475569;
        border-radius: 50rem;
        padding: 0.25rem 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .quick-chip:hover {
        background: #ede9fe;
        color: #6366f1;
        border-color: #a78bfa;
        transform: translateY(-1px);
    }

    .stat-card-modern {
        border-radius: 20px;
        transition: all 0.2s ease;
        border: 1px solid #f1f5f9;
    }
    .stat-card-modern:hover {
        transform: translateY(-2px);
    }
    
    .pulsing-dot {
        width: 8px;
        height: 8px;
        background-color: #ef4444;
        border-radius: 50%;
        display: inline-block;
        animation: pulseDot 1.5s infinite;
    }
    @keyframes pulseDot {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Header Section -->
    <div class="row align-items-center mb-4 g-3">
        <div class="col-12 col-md-auto me-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Kotak Pesan</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-2">
                <h3 class="fw-bold outfit text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-chat-heart-fill text-primary"></i> Kotak Pesan & DM
                </h3>
                <?php if (!empty($is_monitoring_mode)): ?>
                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning-subtle rounded-pill px-2.5 py-1">Mode Supervisi (Semua Pesan)</span>
                <?php else: ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1">Pesan Saya</span>
                <?php endif; ?>
            </div>
            <small class="text-muted">
                <?php if (!empty($is_siswa)): ?>
                    Pesan dan konsultasi langsung Anda kepada Bapak/Ibu Guru.
                <?php else: ?>
                    Pesan pribadi dan konsultasi siswa yang ditujukan khusus untuk Anda.
                <?php endif; ?>
            </small>
        </div>

        <div class="col-12 col-md-auto d-flex flex-wrap align-items-center gap-2">
            <?php if (!empty($is_siswa)): ?>
                <button type="button" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#modalKirimPesan">
                    <i class="bi bi-pencil-square"></i> Kirim Pesan ke Guru
                </button>
            <?php else: ?>
                <?php if (($unread_count ?? 0) > 0): ?>
                    <button type="button" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-1.5" onclick="tandaiSemuaDibacaPage()">
                        <i class="bi bi-check2-all fs-6"></i> Tandai Semua Dibaca
                    </button>
                <?php endif; ?>
                
                <?php if (in_array($level, ['administrator', 'superadmin'])): ?>
                    <?php if (!empty($is_monitoring_mode)): ?>
                        <a href="<?= base_url('pesan') ?>" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-person-fill me-1"></i> Tampilkan Pesan Saya Saja
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('pesan?mode=all') ?>" class="btn btn-light border rounded-pill px-3 py-2 fw-semibold shadow-sm text-secondary" title="Supervisi seluruh pesan sekolah">
                            <i class="bi bi-shield-lock me-1"></i> Mode Supervisi Semua Pesan
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>

            <a href="<?= base_url('home') ?>" class="btn btn-light border rounded-pill px-3 py-2 fw-semibold shadow-sm text-secondary">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Stats Bar (4 Kartu Status) -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm stat-card-modern p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-2.5 mb-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-envelope-paper-fill fs-6"></i>
                    </div>
                    <span class="text-muted extra-small fw-bold text-uppercase" style="font-size:0.7rem; letter-spacing:0.4px;">Total Pesan</span>
                </div>
                <h3 class="fw-bold mb-0 text-dark outfit" id="stat-total"><?= number_format($total_pesan ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm stat-card-modern p-3 bg-white h-100" style="background: linear-gradient(180deg, #ffffff 0%, #fffbfb 100%);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                            <i class="bi bi-envelope-exclamation-fill fs-6"></i>
                        </div>
                        <span class="text-muted extra-small fw-bold text-uppercase" style="font-size:0.7rem; letter-spacing:0.4px;">Belum Dibaca</span>
                    </div>
                    <?php if (($unread_count ?? 0) > 0): ?>
                        <span class="pulsing-dot"></span>
                    <?php endif; ?>
                </div>
                <h3 class="fw-bold mb-0 text-danger outfit" id="stat-unread"><?= number_format($unread_count ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm stat-card-modern p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-2.5 mb-2">
                    <div class="rounded-circle bg-info bg-opacity-10 text-info p-2 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-eye-fill fs-6"></i>
                    </div>
                    <span class="text-muted extra-small fw-bold text-uppercase" style="font-size:0.7rem; letter-spacing:0.4px;">Sudah Dibaca</span>
                </div>
                <h3 class="fw-bold mb-0 text-info outfit" id="stat-read"><?= number_format($read_count ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm stat-card-modern p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-2.5 mb-2">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success p-2 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                        <i class="bi bi-reply-all-fill fs-6"></i>
                    </div>
                    <span class="text-muted extra-small fw-bold text-uppercase" style="font-size:0.7rem; letter-spacing:0.4px;">Sudah Dibalas</span>
                </div>
                <h3 class="fw-bold mb-0 text-success outfit" id="stat-replied"><?= number_format($replied_count ?? 0) ?></h3>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
        <div class="row g-2 align-items-center justify-content-between">
            <div class="col-12 col-lg-auto d-flex flex-wrap gap-1.5" id="filterBtnGroup">
                <button type="button" class="btn btn-primary tab-filter-btn active" data-filter="all" onclick="filterPesan('all', this)">
                    Semua (<span class="cnt-all"><?= number_format($total_pesan ?? 0) ?></span>)
                </button>
                <button type="button" class="btn btn-outline-danger tab-filter-btn" data-filter="unread" onclick="filterPesan('unread', this)">
                    <i class="bi bi-envelope-fill me-1"></i> Belum Dibaca (<span class="cnt-unread"><?= number_format($unread_count ?? 0) ?></span>)
                </button>
                <button type="button" class="btn btn-outline-info tab-filter-btn" data-filter="read" onclick="filterPesan('read', this)">
                    <i class="bi bi-eye-fill me-1"></i> Dibaca (<span class="cnt-read"><?= number_format($read_count ?? 0) ?></span>)
                </button>
                <button type="button" class="btn btn-outline-success tab-filter-btn" data-filter="replied" onclick="filterPesan('replied', this)">
                    <i class="bi bi-check-all me-1"></i> Sudah Dibalas (<span class="cnt-replied"><?= number_format($replied_count ?? 0) ?></span>)
                </button>
            </div>
            <div class="col-12 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-light border-start-0 py-2" id="searchPesan" placeholder="Cari nama siswa, kelas, isi pesan..." onkeyup="searchPesanHandler()">
                    <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="clearSearchPesan()" title="Bersihkan pencarian">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Container -->
    <div class="row g-3" id="pesanContainer">
        <?php if (!empty($pesan_list)): ?>
            <?php foreach ($pesan_list as $pm): ?>
                <?php
                $status_clean = strtolower($pm->status ?? 'unread');
                $is_replied = ($status_clean === 'replied' && !empty($pm->balasan_pesan));
                $is_unread = ($status_clean === 'unread');
                $is_read = ($status_clean === 'read');
                
                // Avatar logic
                $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                
                if (!empty($is_siswa)) {
                    // For student view: show teacher info
                    $party_name = $pm->nama_guru ?? 'Bapak/Ibu Guru';
                    $party_badge = 'Guru';
                    $foto_src = (!empty($pm->foto_guru) && file_exists(FCPATH . 'assets/foto_guru/' . $pm->foto_guru))
                        ? base_url('assets/foto_guru/' . $pm->foto_guru) : $default_avatar;
                } else {
                    // For teacher/admin view: show student info
                    $party_name = $pm->nama_siswa ?? ('Siswa (' . ($pm->pengirim_nim ?? '') . ')');
                    $party_badge = $pm->rombel_nama ?? 'Siswa';
                    $foto_src = (!empty($pm->foto_siswa) && file_exists(FCPATH . 'assets/foto_siswa/' . $pm->foto_siswa))
                        ? base_url('assets/foto_siswa/' . $pm->foto_siswa) : $default_avatar;
                }
                ?>
                <div class="col-12 pesan-item" 
                     data-status="<?= $status_clean ?>" 
                     data-search="<?= strtolower(htmlspecialchars($party_name . ' ' . ($party_badge ?? '') . ' ' . ($pm->isi_pesan ?? '') . ' ' . ($pm->balasan_pesan ?? ''))) ?>"
                     id="pesan-card-<?= $pm->pesan_id ?>">
                    <div class="card border-0 shadow-sm pesan-card p-3 p-md-4 position-relative status-<?= $status_clean ?>">
                        
                        <!-- Top Bar: Sender Info & Status Badge & Actions -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= $foto_src ?>" class="rounded-circle border" style="width:44px;height:44px;object-fit:cover; flex-shrink:0;" onerror="this.onerror=null; this.src='<?= $default_avatar ?>'">
                                <div>
                                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                        <h6 class="fw-bold mb-0 text-dark outfit" style="font-size:0.98rem;">
                                            <?= htmlspecialchars($party_name) ?>
                                        </h6>
                                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-2 py-0.5" style="font-size:0.7rem;">
                                            <?= htmlspecialchars($party_badge) ?>
                                        </span>
                                    </div>
                                    <small class="text-muted" style="font-size:0.75rem;">
                                        <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($pm->created_at)) ?> WIB
                                    </small>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <!-- Status Badge -->
                                <span class="badge-status-container" id="status-badge-<?= $pm->pesan_id ?>">
                                    <?php if ($is_unread): ?>
                                        <span class="badge rounded-pill px-3 py-1.5 bg-danger text-white shadow-sm fw-semibold" style="font-size:0.72rem;">
                                            <i class="bi bi-envelope-fill me-1"></i> Pesan Baru
                                        </span>
                                    <?php elseif ($is_replied): ?>
                                        <span class="badge rounded-pill px-3 py-1.5 bg-success bg-opacity-10 text-success border border-success-subtle fw-bold" style="font-size:0.72rem;">
                                            <i class="bi bi-check-all me-1"></i> Dibalas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill px-3 py-1.5 bg-info bg-opacity-10 text-info border border-info-subtle fw-semibold" style="font-size:0.72rem;">
                                            <i class="bi bi-eye-fill me-1"></i> Sudah Dibaca
                                        </span>
                                    <?php endif; ?>
                                </span>

                                <!-- Action: Tandai Sudah Dibaca (Khusus Guru jika belum dibaca) -->
                                <?php if (empty($is_siswa) && $is_unread): ?>
                                    <button type="button" class="btn btn-sm btn-light border border-success-subtle text-success rounded-pill px-3 py-1 fw-semibold shadow-sm btn-tandai-dibaca" 
                                            id="btn-mark-<?= $pm->pesan_id ?>"
                                            onclick="tandaiDibacaPage(<?= $pm->pesan_id ?>)" 
                                            title="Tandai pesan ini sudah Anda baca">
                                        <i class="bi bi-check2-circle me-1"></i> Tandai Dibaca
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Message Content Bubble -->
                        <div class="pesan-bubble-msg p-3 mb-3">
                            <small class="text-primary fw-bold text-uppercase d-flex align-items-center gap-1 mb-1.5" style="font-size:0.7rem; letter-spacing:0.4px;">
                                <i class="bi bi-chat-quote-fill"></i> Pesan Masuk:
                            </small>
                            <div class="text-dark" style="white-space: pre-wrap; font-size: 0.94rem;">
                                <?= htmlspecialchars($pm->isi_pesan) ?>
                            </div>
                        </div>

                        <!-- Reply Content (If Replied) -->
                        <?php if ($is_replied): ?>
                            <div class="pesan-bubble-reply p-3 mb-3 ms-md-4">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <small class="text-success text-uppercase fw-bold d-flex align-items-center gap-1" style="font-size:0.72rem; letter-spacing:0.4px;">
                                        <i class="bi bi-reply-fill fs-6"></i> Balasan Guru:
                                    </small>
                                    <?php if (!empty($pm->updated_at)): ?>
                                        <small class="text-muted" style="font-size:0.7rem;">
                                            <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($pm->updated_at)) ?> WIB
                                        </small>
                                    <?php endif; ?>
                                </div>
                                <div class="text-dark" style="white-space: pre-wrap; font-size:0.92rem;">
                                    <?= htmlspecialchars($pm->balasan_pesan) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Teacher Reply Box (If user is staff) -->
                        <?php if (empty($is_siswa)): ?>
                            <div class="mt-2 pt-2 border-top" id="reply-box-<?= $pm->pesan_id ?>">
                                <!-- Quick Response Chips -->
                                <div class="d-flex align-items-center gap-1.5 flex-wrap mb-2">
                                    <span class="text-muted extra-small me-1" style="font-size:0.72rem;"><i class="bi bi-lightning-charge-fill text-warning"></i> Pilihan Cepat:</span>
                                    <span class="quick-chip" onclick="isiBalasanCepat(<?= $pm->pesan_id ?>, 'Waalaikumsalam, baik sudah bapa/ibu baca dan dipahami.')">
                                        Waalaikumsalam, baik dipahami
                                    </span>
                                    <span class="quick-chip" onclick="isiBalasanCepat(<?= $pm->pesan_id ?>, 'Terima kasih banyak atas ucapannya, semoga senantiasa diberikan keberkahan.')">
                                        Terima kasih banyak ucapannya
                                    </span>
                                    <span class="quick-chip" onclick="isiBalasanCepat(<?= $pm->pesan_id ?>, 'Semangat terus belajarnya ya, jangan lupa berdoa dan persiapkan dengan baik.')">
                                        Semangat terus belajarnya ya!
                                    </span>
                                    <span class="quick-chip" onclick="isiBalasanCepat(<?= $pm->pesan_id ?>, 'Siap, nanti akan segera bapa/ibu tindaklanjuti.')">
                                        Siap, segera ditindaklanjuti
                                    </span>
                                </div>

                                <form onsubmit="balasPesanPage(event, <?= $pm->pesan_id ?>)">
                                    <input type="hidden" name="pesan_id" value="<?= $pm->pesan_id ?>">
                                    <div class="mb-2">
                                        <textarea name="balasan_pesan" id="textarea-balas-<?= $pm->pesan_id ?>" 
                                                  class="form-control rounded-3 text-sm py-2 px-3" 
                                                  rows="2" 
                                                  placeholder="<?= $is_replied ? 'Tulis pesan balasan tambahan...' : 'Ketik jawaban atau arahan untuk ' . htmlspecialchars($party_name) . '...' ?>" 
                                                  required></textarea>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <?php if ($is_unread): ?>
                                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted p-0" onclick="tandaiDibacaPage(<?= $pm->pesan_id ?>)">
                                                <i class="bi bi-check2 text-success"></i> Tandai Dibaca saja (tanpa balas)
                                            </button>
                                        <?php else: ?>
                                            <div></div>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold shadow-sm" id="btn-balas-<?= $pm->pesan_id ?>">
                                            <i class="bi bi-send-fill me-1"></i> <?= $is_replied ? 'Kirim Balasan Tambahan' : 'Kirim Balasan' ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12" id="emptyStateBox">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <div class="mb-3 text-primary opacity-50" style="font-size:3.5rem;">
                        <i class="bi bi-chat-square-heart"></i>
                    </div>
                    <h5 class="fw-bold text-dark outfit mb-1">Belum Ada Pesan Masuk</h5>
                    <p class="text-muted small mb-3">
                        <?php if (!empty($is_siswa)): ?>
                            Anda belum mengirimkan pesan atau belum ada balasan dari guru.
                        <?php else: ?>
                            Belum ada pesan yang dikirimkan oleh siswa khusus untuk akun Anda saat ini.
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($is_siswa)): ?>
                        <div>
                            <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKirimPesan">
                                <i class="bi bi-pencil-square me-1"></i> Mulai Kirim Pesan
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Empty Filter Search Result (Hidden by default) -->
    <div class="row g-3 d-none" id="noFilterResultBox">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="bi bi-funnel text-muted mb-2" style="font-size:2.5rem;"></i>
                <h6 class="fw-bold text-dark">Tidak Ada Pesan yang Sesuai</h6>
                <p class="text-muted small mb-0">Coba pilih tab filter lain atau gunakan kata kunci pencarian yang berbeda.</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kirim Pesan Baru (Untuk Siswa) -->
<?php if (!empty($is_siswa)): ?>
<div class="modal fade" id="modalKirimPesan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 p-3.5 bg-primary text-white">
                <h5 class="modal-title fw-bold outfit mb-0">
                    <i class="bi bi-send-plus-fill me-2"></i> Kirim Pesan / DM ke Guru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form onsubmit="kirimPesanSiswa(event)">
                <div class="modal-body p-4 bg-light">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Pilih Guru Tujuan <span class="text-danger">*</span></label>
                        <select name="penerima_nip" class="form-select rounded-3" required>
                            <option value="">-- Pilih Guru Tujuan --</option>
                            <?php if (!empty($guru_tujuan)): ?>
                                <?php foreach ($guru_tujuan as $g): ?>
                                    <option value="<?= htmlspecialchars($g->guru_nip) ?>">
                                        <?= htmlspecialchars($g->guru_namalengkap) ?> <?= !empty($g->guru_mapel) ? '('.htmlspecialchars($g->guru_mapel).')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Isi Pesan / Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="isi_pesan" class="form-control rounded-3" rows="4" placeholder="Tuliskan pertanyaan, konsultasi, atau pesan Anda dengan sopan..." required></textarea>
                        <small class="text-muted" style="font-size:0.75rem;">Gunakan bahasa yang santun dan jelas agar guru dapat memberikan jawaban yang tepat.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" id="btnSubmitKirimPesan">
                        <i class="bi bi-send-fill me-1"></i> Kirim Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Filter Tab Pesan
function filterPesan(status, btn) {
    document.querySelectorAll('.tab-filter-btn').forEach(b => {
        b.classList.remove('active');
        if (b.classList.contains('btn-primary')) {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline-primary');
        }
    });
    btn.classList.add('active');

    const searchVal = document.getElementById('searchPesan').value.toLowerCase().trim();
    applyFilterAndSearch(status, searchVal);
}

// Live Search
function searchPesanHandler() {
    const searchVal = document.getElementById('searchPesan').value.toLowerCase().trim();
    const activeBtn = document.querySelector('.tab-filter-btn.active');
    const activeFilter = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';
    applyFilterAndSearch(activeFilter, searchVal);
}

function clearSearchPesan() {
    document.getElementById('searchPesan').value = '';
    searchPesanHandler();
}

function applyFilterAndSearch(filterStatus, searchText) {
    const items = document.querySelectorAll('.pesan-item');
    let visibleCount = 0;

    items.forEach(item => {
        const itemStatus = item.getAttribute('data-status');
        const itemSearch = item.getAttribute('data-search') || '';

        const matchStatus = (filterStatus === 'all' || itemStatus === filterStatus);
        const matchSearch = (!searchText || itemSearch.includes(searchText));

        if (matchStatus && matchSearch) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    const noResult = document.getElementById('noFilterResultBox');
    if (noResult) {
        if (visibleCount === 0 && items.length > 0) {
            noResult.classList.remove('d-none');
        } else {
            noResult.classList.add('d-none');
        }
    }
}

// Quick Reply Chips
function isiBalasanCepat(pesanId, teks) {
    const textarea = document.getElementById('textarea-balas-' + pesanId);
    if (textarea) {
        textarea.value = teks;
        textarea.focus();
    }
}

// Guru Tandai Satu Pesan Sudah Dibaca
function tandaiDibacaPage(pesanId) {
    const btn = document.getElementById('btn-mark-' + pesanId);
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    }

    fetch('<?= base_url('pesan/baca_pesan/') ?>' + pesanId, {
        method: 'POST'
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            // Update Card Visuals
            const cardItem = document.getElementById('pesan-card-' + pesanId);
            if (cardItem) {
                cardItem.setAttribute('data-status', 'read');
                const cardInner = cardItem.querySelector('.pesan-card');
                if (cardInner) {
                    cardInner.classList.remove('status-unread');
                    cardInner.classList.add('status-read');
                }
            }

            // Update Badge
            const badgeContainer = document.getElementById('status-badge-' + pesanId);
            if (badgeContainer) {
                badgeContainer.innerHTML = `
                    <span class="badge rounded-pill px-3 py-1.5 bg-info bg-opacity-10 text-info border border-info-subtle fw-semibold" style="font-size:0.72rem;">
                        <i class="bi bi-eye-fill me-1"></i> Sudah Dibaca
                    </span>
                `;
            }

            // Remove button
            if (btn) btn.remove();

            // Update Stats Counter
            updateStatsCounts(-1, +1);

            // Toast notifikasi
            Swal.fire({
                icon: 'success',
                title: 'Ditandai Dibaca',
                text: 'Pesan telah ditandai sebagai sudah dibaca.',
                timer: 1200,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }
    })
    .catch(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Tandai Dibaca';
        }
    });
}

// Guru Tandai SEMUA Pesan Baru Menjadi Dibaca
function tandaiSemuaDibacaPage() {
    Swal.fire({
        title: 'Tandai Semua Dibaca?',
        text: 'Semua pesan baru yang masuk untuk akun Anda akan ditandai sebagai sudah dibaca.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Tandai Semua',
        cancelButtonText: 'Batal',
        borderRadius: '16px'
    }).then(result => {
        if (result.isConfirmed) {
            fetch('<?= base_url('pesan/tandai_semua_dibaca') ?>', {
                method: 'POST'
            })
            .then(r => r.json())
            .then(res => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message || 'Semua pesan ditandai sudah dibaca.',
                    timer: 1400,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            })
            .catch(() => {
                Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error');
            });
        }
    });
}

// Helper update stats in real-time
function updateStatsCounts(diffUnread, diffRead) {
    const unreadEl = document.getElementById('stat-unread');
    const readEl = document.getElementById('stat-read');
    if (unreadEl) {
        let cur = parseInt(unreadEl.innerText.replace(/,/g, '')) || 0;
        let next = Math.max(0, cur + diffUnread);
        unreadEl.innerText = next;
        
        document.querySelectorAll('.cnt-unread').forEach(el => el.innerText = next);
    }
    if (readEl) {
        let cur = parseInt(readEl.innerText.replace(/,/g, '')) || 0;
        let next = Math.max(0, cur + diffRead);
        readEl.innerText = next;

        document.querySelectorAll('.cnt-read').forEach(el => el.innerText = next);
    }
}

// Guru Balas Pesan
function balasPesanPage(e, pesanId) {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('btn-balas-' + pesanId);
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';

    const formData = new FormData(form);

    fetch('<?= base_url('pesan/balas_pesan') ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            Swal.fire({
                icon: 'success',
                title: 'Terkirim!',
                text: 'Balasan pesan berhasil dikirim ke siswa.',
                timer: 1400,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Balasan';
            Swal.fire('Gagal', res.message || 'Gagal mengirim balasan.', 'error');
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Balasan';
        Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error');
    });
}

// Siswa Kirim Pesan
function kirimPesanSiswa(e) {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('btnSubmitKirimPesan');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';

    const formData = new FormData(form);

    fetch('<?= base_url('pesan/kirim_pesan') ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            Swal.fire({
                icon: 'success',
                title: 'Terkirim!',
                text: 'Pesan Anda berhasil dikirim ke guru.',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Pesan';
            Swal.fire('Gagal', res.message || 'Gagal mengirim pesan.', 'error');
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Pesan';
        Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error');
    });
}

// Auto scroll dan highlight card pesan jika dibuka dari dropdown navbar
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.hash) {
        const targetEl = document.querySelector(window.location.hash);
        if (targetEl) {
            setTimeout(() => {
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                targetEl.style.transition = 'box-shadow 0.4s ease, border-color 0.4s ease, transform 0.3s ease';
                targetEl.style.boxShadow = '0 0 0 4px rgba(99, 102, 241, 0.4)';
                targetEl.style.borderColor = '#6366f1';
                targetEl.style.transform = 'translateY(-3px)';
                setTimeout(() => {
                    targetEl.style.boxShadow = '';
                    targetEl.style.borderColor = '';
                    targetEl.style.transform = '';
                }, 3000);
            }, 300);
        }
    }
});
</script>
