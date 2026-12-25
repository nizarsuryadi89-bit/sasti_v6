<style>
    .s3d-hero {
        background: linear-gradient(135deg, #0f172a 0%, #312e81 55%, #0284c7 100%);
        border-radius: 22px;
        position: relative;
        overflow: hidden;
    }
    .s3d-hero::before {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: -40px;
        bottom: -60px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.4), transparent 70%);
    }
    .s3d-card {
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .s3d-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 960px; margin: 0 auto;">
    <!-- Hero Banner Siswa -->
    <div class="s3d-hero p-4 text-white shadow-sm mb-4">
        <div class="position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 fw-semibold">
                    <i class="bi bi-badge-3d-fill me-1"></i> EduQuest 3D SASTI
                </span>
                <a href="<?= base_url('home') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                    <i class="bi bi-house-door me-1"></i> Beranda
                </a>
            </div>
            <h3 class="fw-bold outfit mb-1">Simulasi Pembelajaran 3D</h3>
            <p class="small text-white text-opacity-75 mb-3" style="max-width: 560px;">
                Jelajahi dunia 3D, temukan setiap Pos Target Pembelajaran, selesaikan tantangannya, dan raih nilai terbaik untuk tugas mapelmu!
            </p>

            <!-- Gabung Cepat via Kode Misi -->
            <form action="<?= base_url('game3d/gabung_kode') ?>" method="post" class="d-flex gap-2" style="max-width: 380px;">
                <input type="text" name="kode_misi" class="form-control form-control-sm rounded-pill px-3 border-0 shadow-sm text-uppercase fw-bold"
                       placeholder="Masukkan Kode Misi (mis. Q3ABCD)" required maxlength="20">
                <button type="submit" class="btn btn-sm btn-warning fw-bold rounded-pill px-3 text-dark flex-shrink-0 shadow-sm">
                    <i class="bi bi-rocket-takeoff-fill me-1"></i> Masuk
                </button>
            </form>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($this->session->flashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($this->session->flashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Daftar Misi Tersedia -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold text-uppercase text-secondary mb-0" style="letter-spacing: 0.04em;">
            <i class="bi bi-compass-fill text-primary me-1"></i> Misi 3D untuk Kelasmu (<?= count($misi_list) ?>)
        </h6>
        <?php if (!empty($siswa['rombel_nama'])): ?>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1"><?= htmlspecialchars($siswa['rombel_nama']) ?></span>
        <?php endif; ?>
    </div>

    <?php if (empty($misi_list)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="mx-auto mb-3 rounded-circle bg-light d-flex align-items-center justify-content-center text-primary" style="width:76px;height:76px;">
                <i class="bi bi-globe-americas fs-1"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Belum Ada Misi 3D Aktif</h5>
            <p class="small text-muted mb-0">Guru belum membuka misi simulasi 3D untuk kelasmu. Kamu juga bisa memasukkan Kode Misi di atas jika guru sudah membagikannya.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($misi_list as $m):
                $tema = $tema_options[$m['tema_dunia']] ?? ['label' => 'Dunia 3D', 'icon' => 'bi-globe', 'badge' => '#3b82f6'];
                $mode_key = !empty($m['mode_game']) ? $m['mode_game'] : 'diorama';
                $mode_info = ($mode_options ?? [])[$mode_key] ?? ['label' => 'Simulator Diorama 3D', 'icon' => 'bi-house-heart-fill', 'badge' => '#f59e0b'];
                $has_active = !empty($m['sesi_aktif']);
                $max_try = (int)$m['max_percobaan'];
                $can_retry = ($max_try <= 0 || (int)$m['total_percobaan'] < $max_try);
                $best = $m['skor_terbaik'];
            ?>
            <div class="col-md-6">
                <div class="card s3d-card bg-white h-100 d-flex flex-column">
                    <div style="height: 6px; background: <?= htmlspecialchars($tema['badge']) ?>;"></div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex gap-1 flex-wrap">
                                <span class="badge rounded-pill px-2.5 py-1 text-white" style="background: <?= htmlspecialchars($mode_info['badge']) ?>; font-size:0.68rem;">
                                    <i class="bi <?= htmlspecialchars($mode_info['icon']) ?> me-1"></i><?= $mode_key === 'diorama' ? 'Simulator Diorama 3D' : 'Eksplorasi 3D' ?>
                                </span>
                                <span class="badge rounded-pill px-2.5 py-1 text-white" style="background: <?= htmlspecialchars($tema['badge']) ?>; font-size:0.68rem;">
                                    <i class="bi <?= htmlspecialchars($tema['icon']) ?> me-1"></i><?= htmlspecialchars($tema['label']) ?>
                                </span>
                            </div>
                            <?php if ($m['is_tuntas']): ?>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1" style="font-size:0.7rem;">
                                    <i class="bi bi-patch-check-fill me-1"></i> Tuntas
                                </span>
                            <?php elseif ($has_active): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1" style="font-size:0.7rem;">
                                    <i class="bi bi-hourglass-split me-1"></i> Sedang Berjalan
                                </span>
                            <?php else: ?>
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size:0.7rem;">
                                    Belum Dikerjakan
                                </span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($m['judul']) ?></h5>
                        <div class="small text-muted mb-2">
                            <i class="bi bi-book me-1"></i><?= htmlspecialchars($m['nama_mapel'] ?: 'Lintas Mapel') ?>
                            &bull; <i class="bi bi-person me-1"></i><?= htmlspecialchars($m['guru_nama'] ?: 'Guru') ?>
                        </div>

                        <?php if (!empty($m['deskripsi'])): ?>
                            <p class="small text-secondary mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <?= htmlspecialchars($m['deskripsi']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="d-flex flex-wrap gap-2 small mb-3 mt-auto">
                            <span class="badge bg-light text-dark border"><i class="bi bi-flag-fill text-primary me-1"></i><?= (int)$m['jumlah_pos'] ?> Target</span>
                            <span class="badge bg-light text-dark border"><i class="bi bi-trophy-fill text-warning me-1"></i>KKM <?= (int)$m['kkm'] ?></span>
                            <?php if ((int)$m['waktu_menit'] > 0): ?>
                                <span class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i><?= (int)$m['waktu_menit'] ?> Menit</span>
                            <?php endif; ?>
                            <span class="badge bg-light text-dark border">Percobaan <?= (int)$m['total_percobaan'] ?>/<?= $max_try ?></span>
                        </div>

                        <?php if ($best !== null): ?>
                            <div class="d-flex align-items-center justify-content-between p-2.5 rounded-3 mb-3 <?= $m['is_tuntas'] ? 'bg-success bg-opacity-10' : 'bg-warning bg-opacity-10' ?>">
                                <span class="small fw-semibold text-dark">Nilai Terbaik Kamu</span>
                                <span class="fs-5 fw-bold <?= $m['is_tuntas'] ? 'text-success' : 'text-danger' ?>"><?= number_format((float)$best, 1) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex gap-2">
                            <?php if ((int)$m['jumlah_pos'] === 0): ?>
                                <button class="btn btn-secondary btn-sm rounded-pill w-100" disabled>Pos Target Belum Tersedia</button>
                            <?php elseif ($has_active): ?>
                                <a href="<?= base_url('game3d/main/' . (int)$m['id']) ?>" class="btn btn-warning btn-sm rounded-pill w-100 fw-bold text-dark py-2 shadow-sm">
                                    <i class="bi bi-play-fill me-1"></i> Lanjutkan Eksplorasi 3D
                                </a>
                            <?php elseif ($can_retry): ?>
                                <a href="<?= base_url('game3d/main/' . (int)$m['id'] . ($best !== null ? '?ulangi=1' : '')) ?>" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold py-2 shadow-sm">
                                    <i class="bi bi-controller me-1"></i> <?= $best !== null ? 'Main Lagi (Tingkatkan Nilai)' : 'Mulai Eksplorasi 3D' ?>
                                </a>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary btn-sm rounded-pill w-100 py-2" disabled>
                                    <i class="bi bi-check2-all me-1"></i> Batas Percobaan Tercapai
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
