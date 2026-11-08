<?php
/**
 * Portfolio Siswa - Mobile Edition
 * SIAGA PATAS Professional Edition
 */
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #10b981;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        --primary: #6366f1;
        --success: #10b981;
        --danger: #f43f5e;
        --warning: #f59e0b;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    .outfit {
        font-family: 'Outfit', sans-serif;
    }

    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    /* Header */
    .profile-header-premium {
        background: var(--primary-gradient);
        padding: 30px 20px 50px;
        border-radius: 0 0 30px 30px;
        position: relative;
        overflow: hidden;
    }

    .profile-header-premium::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%);
        border-radius: 50%;
    }

    .profile-image-container {
        position: relative;
        width: 70px;
        height: 70px;
        border-radius: 20px;
        padding: 3px;
        background: linear-gradient(45deg, var(--accent-color), transparent);
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .profile-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 17px;
        border: 2px solid #1e293b;
    }

    .initials-avatar {
        width: 100%;
        height: 100%;
        background: var(--primary);
        color: #fff;
        font-weight: 700;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
    }

    /* Hero Stats */
    .hero-stat-row {
        display: flex;
        gap: 10px;
        margin-top: 16px;
    }

    .hero-stat {
        flex: 1;
        min-width: 0;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow: hidden;
    }

    .hero-stat .stat-icon {
        width: 32px;
        height: 32px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .hero-stat .stat-text {
        min-width: 0;
        overflow: hidden;
    }

    .hero-stat .stat-text strong {
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Cards */
    .jr-card {
        background: white;
        border-radius: 20px;
        padding: 1.25rem;
        box-shadow: var(--card-shadow);
        margin-bottom: 1rem;
        border: none;
    }

    .section-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #475569;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::after {
        content: '';
        flex: 1;
        height: 2px;
        background: linear-gradient(to right, #e2e8f0, transparent);
        border-radius: 2px;
    }

    /* Bio List */
    .bio-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .bio-row:last-child {
        border-bottom: none;
    }

    .bio-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        flex-shrink: 0;
    }

    .bio-value {
        font-weight: 600;
        font-size: 0.85rem;
        text-align: right;
        color: #1e293b;
    }

    /* Timeline */
    .timeline-wrapper {
        position: relative;
        padding-left: 24px;
        border-left: 2px solid rgba(99, 102, 241, 0.15);
    }

    .timeline-item {
        position: relative;
        background: white;
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -32px;
        top: 16px;
        width: 14px;
        height: 14px;
        background: white;
        border: 4px solid var(--primary);
        border-radius: 50%;
        z-index: 2;
    }

    .timeline-item.pelanggaran::before {
        border-color: var(--danger);
    }

    .timeline-item.reward::before {
        border-color: var(--success);
    }

    /* Radar Chart */
    .radar-wrapper {
        background: white;
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        margin-bottom: 1rem;
    }

    /* Elite Badge */
    .elite-badge {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        padding: 4px 12px;
        border-radius: 100px;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 1px;
        display: inline-block;
    }

    /* Competency pills */
    .comp-pill {
        padding: 6px 12px;
        border-radius: 100px;
        font-size: 0.7rem;
        font-weight: 700;
        text-align: center;
    }

    /* Certificate Card */
    .cert-card {
        background: linear-gradient(135deg, #fef3c7, #fffbeb);
        border: 1px solid #fde68a;
        border-radius: 16px;
        padding: 1rem;
        text-align: center;
        margin-bottom: 0.75rem;
    }

    /* Karya Card in Portfolio */
    .karya-item-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 0.85rem;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .karya-item-card:hover {
        border-color: #6366f1;
        box-shadow: 0 6px 16px rgba(99,102,241,0.08);
    }
    .badge-kategori-pill {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        border-radius: 20px;
        padding: 4px 10px;
        display: inline-block;
    }

    /* Print */
    @media print {
        .student-mobile-wrapper {
            max-width: 100%;
            box-shadow: none;
        }

        .profile-header-premium {
            border-radius: 0;
        }

        .no-print {
            display: none !important;
        }
    }
</style>

<div class="student-mobile-wrapper">
    <!-- HEADER -->
    <div class="profile-header-premium">
        <!-- Top Row: Photo + Name + Print -->
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="profile-image-container">
                <?php
                $fotoPath = FCPATH . 'assets/foto_siswa/' . $siswa['foto'];
                $fotoExists = !empty($siswa['foto']) && file_exists($fotoPath);
                if ($fotoExists) {
                    echo '<img src="' . base_url('assets/foto_siswa/' . $siswa['foto']) . '" alt="Foto Siswa">';
                } else {
                    $nameParts = explode(' ', trim($siswa['nama']));
                    $initials = '';
                    foreach (array_slice($nameParts, 0, 2) as $part) {
                        $initials .= strtoupper(substr($part, 0, 1));
                    }
                    echo '<div class="initials-avatar">' . $initials . '</div>';
                }
                ?>
            </div>
            <div class="flex-grow-1">
                <h5 class="text-white fw-bold mb-0 outfit" style="line-height:1.2;">
                    <?= htmlspecialchars($siswa['nama']) ?>
                </h5>
                <p class="text-white-50 small mb-1"><?= $siswa['rombel_nama'] ?? 'Siswa' ?></p>
                <div class="elite-badge">ELITE STUDENT</div>
            </div>
            <button onclick="window.print()" class="btn no-print d-flex align-items-center justify-content-center"
                style="width:38px;height:38px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);border-radius:50%;flex-shrink:0;"
                title="Cetak">
                <i class="bi bi-printer text-white"></i>
            </button>
        </div>

        <!-- NISN -->
        <p class="text-white-50 small mb-3" style="font-size:0.75rem;">
            <i class="bi bi-fingerprint me-1"></i> NISN: <?= $siswa['nisn'] ?: '-' ?>
        </p>

        <!-- Stats Row -->
        <div class="hero-stat-row">
            <div class="hero-stat">
                <div class="stat-icon"><i class="bi bi-pin-map text-primary"></i></div>
                <div class="stat-text">
                    <small class="text-white-50" style="font-size:0.65rem;display:block;">Origin</small>
                    <strong class="text-white outfit"
                        style="font-size:0.82rem;"><?= htmlspecialchars($siswa['tempat_lahir'] ?: '-') ?></strong>
                </div>
            </div>
            <div class="hero-stat">
                <div class="stat-icon"><i class="bi bi-lightning-charge text-warning"></i></div>
                <div class="stat-text">
                    <small class="text-white-50" style="font-size:0.65rem;display:block;">Total Poin</small>
                    <?php
                    $r_count = is_array($rewards) || $rewards instanceof Countable ? count($rewards) : 0;
                    $v_count = is_array($violations) || $violations instanceof Countable ? count($violations) : 0;
                    ?>
                    <strong class="text-white outfit"
                        style="font-size:0.82rem;"><?= number_format($r_count - $v_count) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="px-3" style="margin-top: 1.25rem;">

        <!-- IDENTITAS UTAMA -->
        <div class="jr-card">
            <div class="section-title"><i class="bi bi-person-vcard-fill text-primary"></i> Identitas Utama</div>
            <div class="bio-row">
                <span class="bio-label">TTL</span>
                <span class="bio-value"><?php
                $tgl = $siswa['tgl_lahir'];
                $tglFmt = (!empty($tgl) && $tgl !== '0000-00-00') ? date('d/m/Y', strtotime($tgl)) : '-';
                echo htmlspecialchars($siswa['tempat_lahir'] ?: '-') . ', ' . $tglFmt;
                ?></span>
            </div>
            <div class="bio-row">
                <span class="bio-label">Gender</span>
                <span class="bio-value"><?= $siswa['jenis_kelamin'] == 'l' ? 'Laki-laki' : 'Perempuan' ?></span>
            </div>
            <div class="bio-row">
                <span class="bio-label">Orang Tua</span>
                <span class="bio-value"><?= $siswa['nama_ayah'] ?: '-' ?><br><small
                        class="text-muted"><?= $siswa['nama_ibu'] ?: '-' ?></small></span>
            </div>
            <div class="bio-row">
                <span class="bio-label">Agama</span>
                <span class="bio-value"><?= $siswa['agama'] ?></span>
            </div>
            <div class="mt-3 p-3 rounded-4 bg-light border">
                <small class="text-muted d-block mb-1 fw-bold">DOMISILI</small>
                <p class="fw-bold small mb-0"><?= $siswa['alamat_lengkap'] ?: 'Alamat belum dilengkapi.' ?></p>
            </div>
        </div>

        <!-- KARAKTER & KOMPETENSI -->
        <div class="jr-card">
            <div class="section-title"><i class="bi bi-graph-up-arrow text-success"></i> Karakter & Kompetensi</div>
            <div class="radar-wrapper">
                <canvas id="competencyRadar" height="220"></canvas>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <div class="comp-pill bg-primary bg-opacity-10 text-primary">SANTUN: 92%</div>
                </div>
                <div class="col-6">
                    <div class="comp-pill bg-success bg-opacity-10 text-success">CERDAS: 88%</div>
                </div>
                <div class="col-6">
                    <div class="comp-pill bg-warning bg-opacity-10 text-warning">SEHAT: 85%</div>
                </div>
                <div class="col-6">
                    <div class="comp-pill bg-info bg-opacity-10 text-info">AKTIF: 90%</div>
                </div>
            </div>
        </div>

        <!-- RAMADHAN IMPACT -->
        <div class="jr-card" style="background: linear-gradient(135deg, #065f46, #064e3b); color: white;">
            <div class="section-title" style="color: rgba(255,255,255,0.6);">
                <i class="bi bi-cash-coin text-warning"></i> POE IBU
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <div class="p-3 rounded-4"
                        style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);">
                        <small class="d-block opacity-75 mb-1" style="font-size:0.65rem;">KONTRIBUSI INFAK</small>
                        <h4 class="fw-bold mb-0 outfit">
                            Rp<?= number_format($ramadhan_stats->total_infak ?? 0, 0, ',', '.') ?></h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-4"
                        style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1);">
                        <small class="d-block opacity-75 mb-1" style="font-size:0.65rem;">KEDISIPLINAN</small>
                        <h4 class="fw-bold mb-0 outfit"><?= $ramadhan_stats->total_hari ?? 0 ?> <span
                                class="fs-6 fw-normal opacity-50">Hari</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARYA & PORTOFOLIO KREATIF -->
        <div class="jr-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="section-title mb-0" style="margin-bottom: 0 !important;">
                    <i class="bi bi-palette-fill text-primary"></i> Karya & Portofolio Kreatif
                </div>
                <?php if (!empty($karya_siswa)): ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill fw-bold" style="font-size:0.7rem;">
                        <?= count($karya_siswa) ?> Karya
                    </span>
                <?php endif; ?>
            </div>
            <p class="text-muted small mb-3" style="font-size:0.75rem;">
                Kompilasi karya, inovasi, dan tugas terbaik hasil kurasi guru mata pelajaran.
            </p>

            <?php if (empty($karya_siswa)): ?>
                <div class="text-center py-4 rounded-4 bg-light border border-dashed">
                    <i class="bi bi-palette display-6 text-muted mb-2 d-block opacity-50"></i>
                    <p class="small fw-bold outfit text-dark mb-1">Belum Ada Karya Terkurasi</p>
                    <p class="text-muted extra-small mb-2 px-3" style="font-size:0.7rem;">
                        Karya terbaik dari tugas atau proyek yang dinilai guru akan diinventarisir dan dipamerkan di sini.
                    </p>
                    <a href="<?= base_url('karya') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold" style="font-size:0.72rem;">
                        <i class="bi bi-grid-fill me-1"></i> Lihat Galeri Sekolah
                    </a>
                </div>
            <?php else: ?>
                <div class="karya-list">
                    <?php
                    $kat_colors = [
                        'proyek_p5' => ['bg' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25', 'name' => 'Proyek P5'],
                        'seni_desain' => ['bg' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25', 'name' => 'Seni & Desain'],
                        'coding_it' => ['bg' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-25', 'name' => 'IT & Coding'],
                        'literasi_esai' => ['bg' => 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25', 'name' => 'Literasi & Riset'],
                        'multimedia' => ['bg' => 'bg-purple bg-opacity-10 text-purple border border-purple border-opacity-25', 'name' => 'Multimedia'],
                        'sains_teknologi' => ['bg' => 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25', 'name' => 'Sains & Tekno'],
                        'proyek_tugas' => ['bg' => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25', 'name' => 'Tugas Proyek']
                    ];
                    foreach ($karya_siswa as $k):
                        $kcfg = $kat_colors[$k['kategori']] ?? ['bg' => 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25', 'name' => ucwords(str_replace('_', ' ', $k['kategori']))];
                    ?>
                        <div class="karya-item-card">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge-kategori-pill <?= $kcfg['bg'] ?>">
                                    <?= $kcfg['name'] ?>
                                </span>
                                <?php if (!empty($k['skor'])): ?>
                                    <span class="badge bg-success bg-opacity-15 text-success rounded-pill fw-bold" style="font-size:0.7rem;">
                                        <i class="bi bi-star-fill text-warning me-1"></i>Nilai: <?= $k['skor'] ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h6 class="fw-bold outfit text-dark mb-1" style="font-size:0.9rem; line-height: 1.35;">
                                <?= htmlspecialchars($k['judul_karya']) ?>
                            </h6>

                            <div class="text-muted extra-small mb-2 d-flex align-items-center gap-2 flex-wrap" style="font-size:0.7rem;">
                                <?php if (!empty($k['mapel_nama'])): ?>
                                    <span><i class="bi bi-journal-bookmark me-1 text-primary"></i><?= htmlspecialchars($k['mapel_nama']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($k['guru_nama'])): ?>
                                    <span>&bull;</span>
                                    <span><i class="bi bi-person-check me-1 text-success"></i><?= htmlspecialchars($k['guru_nama']) ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($k['deskripsi'])): ?>
                                <p class="text-muted small mb-2" style="font-size:0.76rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= nl2br(htmlspecialchars($k['deskripsi'])) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($k['feedback'])): ?>
                                <div class="p-2 mb-2 rounded-3 bg-light border-start border-3 border-info" style="font-size:0.72rem;">
                                    <strong class="text-info d-block mb-0.5"><i class="bi bi-chat-quote-fill me-1"></i>Catatan Kurator:</strong>
                                    <span class="text-secondary"><?= htmlspecialchars($k['feedback']) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                <small class="text-muted" style="font-size:0.65rem;">
                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($k['created_at'])) ?>
                                </small>
                                <div class="d-flex align-items-center gap-1">
                                    <?php if (!empty($k['link_eksternal'])): ?>
                                        <a href="<?= htmlspecialchars($k['link_eksternal']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-bold" style="font-size:0.7rem;">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Buka Link
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!empty($k['file_karya'])): ?>
                                        <a href="<?= base_url('assets/materi_respon/' . $k['file_karya']) ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 fw-bold" style="font-size:0.7rem;">
                                            <i class="bi bi-file-earmark-arrow-down me-1"></i>Berkas
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-3 pt-2">
                    <a href="<?= base_url('karya') ?>" class="btn btn-light border text-primary rounded-pill px-3 py-1.5 fw-bold w-100 shadow-sm" style="font-size:0.78rem;">
                        <i class="bi bi-grid-3x3-gap-fill me-1.5"></i>Buka Galeri Karya Sekolah
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- REKAM JEJAK TIMELINE -->
        <div class="jr-card">
            <div class="section-title"><i class="bi bi-clock-history text-primary"></i> Rekam Jejak Digital</div>
            <?php if (empty($history)): ?>
                <div class="text-center py-4 opacity-50">
                    <i class="bi bi-journal-x display-6 mb-2 d-block"></i>
                    <p class="small fw-bold outfit mb-0">Belum ada aktivitas tercatat.</p>
                </div>
            <?php else: ?>
                <div class="timeline-wrapper">
                    <?php
                    $current_year = '';
                    foreach ($history as $h):
                        $yr = date('Y', strtotime($h['tgl']));
                        if ($yr != $current_year):
                            $current_year = $yr; ?>
                            <div class="mb-3">
                                <span class="badge bg-dark px-3 py-2 rounded-pill outfit fw-bold"
                                    style="font-size:0.65rem; letter-spacing:1px;">PERIODE <?= $yr ?>/<?= $yr + 1 ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="timeline-item <?= $h['type'] ?>">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center <?= $h['type'] == 'reward' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?>"
                                        style="width:34px;height:34px;font-size:1rem;flex-shrink:0;">
                                        <i
                                            class="bi <?= $h['type'] == 'reward' ? 'bi-trophy-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold outfit" style="font-size:0.85rem;"><?= $h['nama'] ?></div>
                                        <small class="text-muted"
                                            style="font-size:0.65rem;letter-spacing:0.5px;"><?= strtoupper($h['type']) ?></small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold <?= $h['type'] == 'reward' ? 'text-success' : 'text-danger' ?>">
                                        <?= ($h['type'] == 'reward' ? '+' : '-') . $h['point'] ?>
                                    </div>
                                    <small class="text-muted"
                                        style="font-size:0.65rem;"><?= date('d M Y', strtotime($h['tgl'])) ?></small>
                                </div>
                            </div>
                            <?php if (!empty($h['ket'])): ?>
                                <p class="text-muted small mb-0 border-top pt-2"><?= $h['ket'] ?></p>
                            <?php endif; ?>
                            <?php if ($h['type'] == 'reward' && $h['point'] >= 50): ?>
                                <div
                                    class="mt-2 p-2 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-20 d-flex align-items-center gap-2">
                                    <span class="badge bg-warning text-dark" style="font-size:0.6rem;">ELITE</span>
                                    <small class="fw-bold text-warning" style="font-size:0.7rem;">Prestasi Luar Biasa!</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- SERTIFIKAT DIGITAL -->
        <div class="jr-card">
            <div class="section-title"><i class="bi bi-award-fill text-warning"></i> Sertifikat Digital</div>
            <?php
            $high_rewards = array_filter($history, function ($h) {
                return $h['type'] == 'reward' && $h['point'] >= 30;
            });
            if (empty($high_rewards)): ?>
                <div class="text-center py-4 opacity-50">
                    <i class="bi bi-patch-minus display-6 mb-2 d-block"></i>
                    <p class="small fw-bold outfit mb-0">Belum ada sertifikat terbit.</p>
                </div>
            <?php else:
                foreach (array_slice($high_rewards, 0, 4) as $hr): ?>
                    <div class="cert-card">
                        <i class="bi bi-award-fill text-warning fs-2 mb-2 d-block"
                            style="filter: drop-shadow(0 0 8px rgba(245,158,11,0.4));"></i>
                        <div class="fw-bold outfit mb-1" style="font-size:0.8rem;">CERTIFICATE OF RECOGNITION</div>
                        <p class="text-muted small mb-2"><?= $hr['nama'] ?></p>
                        <div class="badge bg-light text-dark border" style="font-size:0.6rem;letter-spacing:1px;">VERIFIED
                            SYSTEM PATAS</div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Footer -->


    </div><!-- /px-3 -->
</div><!-- /student-mobile-wrapper -->

<script>
    const radarCtx = document.getElementById('competencyRadar').getContext('2d');
    new Chart(radarCtx, {
        type: 'radar',
        data: {
            labels: ['BAGEUR', 'PINTER', 'CAGEUR', 'SINGER', 'RELIGIUS', 'DISIPLIN'],
            datasets: [{
                label: 'Kompetensi',
                data: [92, 88, 85, 90, 95, 87],
                fill: true,
                backgroundColor: 'rgba(99, 102, 241, 0.15)',
                borderColor: 'rgb(99, 102, 241)',
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgb(99, 102, 241)',
                borderWidth: 2
            }]
        },
        options: {
            scales: {
                r: {
                    angleLines: { color: 'rgba(0,0,0,0.05)' },
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    suggestedMin: 0,
                    suggestedMax: 100,
                    ticks: { display: false },
                    pointLabels: {
                        font: { family: 'Outfit', size: 10, weight: 'bold' },
                        color: '#64748b'
                    }
                }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>