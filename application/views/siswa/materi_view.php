<?php
$user_id = $this->session->userdata('user_id');
$siswa_data = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
    ->from('tbl_siswa')
    ->join('users', 'users.username = tbl_siswa.nim')
    ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
    ->where('users.id', $user_id)
    ->get()
    ->row_array();
?>

<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #10b981;
        --accent-glow: rgba(16, 185, 129, 0.3);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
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

    .profile-header-premium {
        background: var(--primary-gradient);
        padding: 30px 20px 40px;
        border-radius: 0 0 30px 30px;
        position: relative;
        overflow: hidden;
    }

    .profile-image-container {
        position: relative;
        width: 60px;
        height: 60px;
        border-radius: 18px;
        padding: 3px;
        background: linear-gradient(45deg, var(--accent-color), transparent);
    }

    .profile-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 15px;
        border: 2px solid #1e293b;
    }

    .jr-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        background: white;
        border-left: 0 solid var(--accent-color);
    }

    .jr-card.completed {
        border-left-width: 6px;
    }

    .reveal {
        animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    @keyframes reveal {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .extra-small {
        font-size: 0.7rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        transition: 0.3s;
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .ratio-16x9 {
        margin-bottom: 1.5rem;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
</style>

<!-- MOBILE VERSION -->
<div class="d-block d-md-none">
    <div class="student-mobile-wrapper pb-5">
        <div class="profile-header-premium reveal">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <a href="<?= base_url('home/mapel') ?>" class="btn btn-sm btn-light bg-white bg-opacity-25 border-0 rounded-circle text-white shadow-sm" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; backdrop-filter: blur(5px); flex-shrink: 0;">
                        <i class="bi bi-chevron-left fs-5" style="margin-right:2px;"></i>
                    </a>
                    <div class="profile-image-container">
                        <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.png'))?>"
                            alt="Profile">
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-0 outfit">
                            <?= $siswa_data['nama'] ?? 'LMS'?>
                        </h5>
                        <p class="text-white-50 small mb-0">
                            <?= $info['mapel']?>
                        </p>
                    </div>
                </div>
                <a href="<?= base_url('home')?>" class="btn btn-premium-light rounded-circle p-2">
                    <i class="bi bi-house-door text-white"></i>
                </a>
            </div>

            <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10">
                <h4 class="text-white fw-bold mb-0 outfit">Materi Belajar</h4>
                <p class="text-white-50 extra-small mb-0">
                    <?= count($materi)?> Materi Tersedia
                </p>
            </div>

            <!-- Completion Stats & Alert -->
            <?php if ($stats['total'] > 0): ?>
            <div class="mt-3">
                <!-- Progress Bar -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-white-50 fw-bold extra-small">PROGRESS PENYELESAIAN</small>
                    <small class="text-white fw-bold"><?= $stats['percentage']?>%</small>
                </div>
                <div class="progress" style="height: 8px; border-radius: 10px; background: rgba(255,255,255,0.1);">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: <?= $stats['percentage']?>%; border-radius: 10px;" 
                         aria-valuenow="<?= $stats['percentage']?>" 
                         aria-valuemin="0" 
                         aria-valuemax="100"></div>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <small class="text-white-50 extra-small">
                        <i class="bi bi-check-circle-fill text-success me-1"></i><?= $stats['completed']?> Selesai
                    </small>
                    <small class="text-white-50 extra-small">
                        <i class="bi bi-circle me-1"></i><?= $stats['incomplete']?> Belum
                    </small>
                </div>

                <!-- Alert for Incomplete Materials -->
                <?php if ($stats['incomplete'] > 0): ?>
                <div class="alert alert-warning bg-warning bg-opacity-10 border border-warning border-opacity-25 text-white mt-3 mb-0 rounded-4 py-2 px-3" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                        <small class="fw-bold">
                            Kamu masih punya <strong><?= $stats['incomplete']?> materi</strong> yang belum diselesaikan!
                        </small>
                    </div>
                </div>
                <?php elseif ($stats['completed'] === $stats['total']): ?>
                <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-25 text-white mt-3 mb-0 rounded-4 py-2 px-3" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <small class="fw-bold">
                            Selamat! Semua materi sudah kamu selesaikan! 🎉
                        </small>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="px-3" style="margin-top: -1.5rem;">
            <?php if (empty($materi)): ?>
            <div class="jr-card p-5 text-center reveal">
                <i class="bi bi-journal-x display-4 text-muted opacity-25 mb-3 d-block"></i>
                <p class="text-muted small">Belum ada materi yang tersedia.</p>
            </div>
            <?php
else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($materi as $i => $m):
                    $is_completed = in_array($m->id, $selesai_ids ?? []);
                    $m_tipe = $m->tipe_materi ?? 'dokumen';
                    $m_jlab = $m->jenis_lab ?? '';
                    $m_icon = 'file-earmark-' . ($m->file_path ? 'pdf' : 'text');
                    if ($m_tipe === 'lab') {
                        $m_icon = ($m_jlab === 'coding_python') ? 'code-slash' : (($m_jlab === 'phet_sains') ? 'radioactive' : 'cpu');
                    } elseif ($m_tipe === 'interaktif') {
                        $m_icon = 'diagram-3-fill';
                    }
                ?>
                <div class="jr-card p-3 d-flex justify-content-between align-items-center reveal <?= $is_completed ? 'completed' : ''?>"
                    style="animation-delay: <?= $i * 0.1?>s">
                    <div class="d-flex align-items-center gap-3">
                        <div
                            class="<?= $is_completed ? 'bg-success' : ($m_tipe === 'lab' ? 'bg-dark text-warning' : 'bg-primary')?> bg-opacity-10 p-2 rounded-3 text-<?= $is_completed ? 'success' : ($m_tipe === 'lab' ? 'dark' : 'primary')?> position-relative">
                            <i
                                class="bi bi-<?= $is_completed ? 'check-lg' : $m_icon ?> fs-5"></i>
                            <?php if (!$is_completed): ?>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                <span class="visually-hidden">Belum selesai</span>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div style="max-width: 180px;">
                            <div class="fw-bold small text-truncate">
                                <?= $m->judul?>
                            </div>
                            <div class="d-flex align-items-center gap-1 extra-small mt-1">
                                <?php if ($m_tipe === 'lab'): ?>
                                    <span class="badge bg-dark text-warning rounded-pill" style="font-size: 9px;"><i class="bi bi-cpu"></i> Lab</span>
                                <?php elseif ($m_tipe === 'interaktif'): ?>
                                    <span class="badge bg-primary text-white rounded-pill" style="font-size: 9px;"><i class="bi bi-diagram-3"></i> Modul</span>
                                <?php endif; ?>
                                <span class="text-muted"><?= date('d M Y', strtotime($m->created_at))?></span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button onclick="toggleSelesai(<?= $m->id ?>)" class="btn btn-sm <?= $is_completed ? 'btn-success' : 'btn-outline-success' ?> rounded-circle p-2" title="<?= $is_completed ? 'Batal Selesai' : 'Tandai Selesai' ?>">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <a href="<?= base_url('home/buka_materi/' . $m->id)?>"
                            class="btn btn-sm <?= $is_completed ? 'btn-success' : 'btn-dark'?> rounded-pill px-3">Buka</a>
                    </div>
                </div>
                <?php
    endforeach; ?>
            </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<!-- DESKTOP VERSION -->
<div class="d-none d-md-block">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <a href="<?= base_url('home/mapel')?>" class="btn btn-outline-dark btn-sm rounded-pill px-2"><i
                            class="bi bi-arrow-left"></i></a>
                    <h4 class="fw-bold mb-0 outfit">Materi Pembelajaran</h4>
                </div>
                <p class="text-secondary small mb-0">
                    <?= $info['mapel']?> •
                    <?= count($materi)?> Materi
                </p>
            </div>
            
            <!-- Completion Badge Desktop -->
            <?php if ($stats['total'] > 0): ?>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-bold text-dark"><?= $stats['completed']?> / <?= $stats['total']?> Selesai</div>
                    <small class="text-muted">Progress: <?= $stats['percentage']?>%</small>
                </div>
                <div style="width: 60px; height: 60px;" class="position-relative">
                    <svg viewBox="0 0 36 36" class="position-absolute">
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                              fill="none" stroke="#e5e7eb" stroke-width="3"/>
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                              fill="none" stroke="#10b981" stroke-width="3" 
                              stroke-dasharray="<?= $stats['percentage']?>, 100"/>
                    </svg>
                    <div class="position-absolute top-50 start-50 translate-middle fw-bold" style="font-size: 0.7rem;">
                        <?= $stats['percentage']?>%
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Alert for Incomplete Materials Desktop -->
        <?php if ($stats['total'] > 0): ?>
            <?php if ($stats['incomplete'] > 0): ?>
            <div class="alert alert-warning border-start border-4 border-warning bg-warning bg-opacity-10 mb-4 rounded-4" role="alert">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Ada Materi yang Belum Diselesaikan!</h6>
                        <p class="mb-0 small text-muted">
                            Kamu masih memiliki <strong class="text-warning"><?= $stats['incomplete']?> materi</strong> yang perlu diselesaikan. 
                            Tandai sebagai selesai setelah kamu mempelajarinya.
                        </p>
                    </div>
                </div>
            </div>
            <?php elseif ($stats['completed'] === $stats['total']): ?>
            <div class="alert alert-success border-start border-4 border-success bg-success bg-opacity-10 mb-4 rounded-4" role="alert">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Luar Biasa! Semua Materi Selesai! 🎉</h6>
                        <p class="mb-0 small text-muted">
                            Kamu telah menyelesaikan semua materi untuk mata pelajaran ini. Pertahankan semangat belajarmu!
                        </p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="row g-4">
            <?php if (empty($materi)): ?>
            <div class="col-12 text-center py-5">
                <div class="jr-card p-5">
                    <i class="bi bi-folder2-open display-1 text-muted opacity-25 mb-4 d-block"></i>
                    <h5 class="fw-bold">Belum ada materi</h5>
                    <p class="text-muted">Guru mata pelajaran belum mengunggah materi apapun.</p>
                </div>
            </div>
            <?php
else:
    foreach ($materi as $i => $m):
        $is_completed = in_array($m->id, $selesai_ids ?? []);
        $m_tipe = $m->tipe_materi ?? 'dokumen';
        $m_jlab = $m->jenis_lab ?? '';
        $m_icon = 'file-earmark-' . ($m->file_path ? 'pdf' : 'text');
        if ($m_tipe === 'lab') {
            $m_icon = ($m_jlab === 'coding_python') ? 'code-slash' : (($m_jlab === 'phet_sains') ? 'radioactive' : 'cpu');
        } elseif ($m_tipe === 'interaktif') {
            $m_icon = 'diagram-3-fill';
        }
?>
            <div class="col-md-6 col-lg-4">
                <div class="jr-card p-4 h-100 d-flex flex-column reveal <?= $is_completed ? 'completed' : ''?>"
                    style="animation-delay: <?= $i * 0.1?>s">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div
                                class="<?= $is_completed ? 'bg-success' : ($m_tipe === 'lab' ? 'bg-dark text-warning' : 'bg-primary')?> bg-opacity-10 text-<?= $is_completed ? 'success' : ($m_tipe === 'lab' ? 'dark' : 'primary')?> p-3 rounded-4 position-relative">
                                <i
                                    class="bi bi-<?= $is_completed ? 'check-circle-fill' : $m_icon ?> fs-3"></i>
                                <?php if (!$is_completed): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    !
                                    <span class="visually-hidden">Belum selesai</span>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 outfit text-truncate" style="max-width: 170px;">
                                    <?= $m->judul?>
                                </h6>
                                <div class="d-flex align-items-center gap-1 extra-small">
                                    <?php if ($m_tipe === 'lab'): ?>
                                        <span class="badge bg-dark text-warning rounded-pill" style="font-size: 9px;"><i class="bi bi-cpu"></i> Lab</span>
                                    <?php elseif ($m_tipe === 'interaktif'): ?>
                                        <span class="badge bg-primary text-white rounded-pill" style="font-size: 9px;"><i class="bi bi-diagram-3"></i> Modul</span>
                                    <?php endif; ?>
                                    <small class="text-muted"><?= date('d F Y', strtotime($m->created_at))?></small>
                                </div>
                            </div>
                        </div>
                        <?php if ($is_completed): ?>
                        <span
                            class="badge bg-success bg-opacity-10 text-success rounded-pill extra-small px-3 py-2">SELESAI</span>
                        <?php else: ?>
                        <span
                            class="badge bg-warning bg-opacity-10 text-warning rounded-pill extra-small px-3 py-2">BELUM</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?= nl2br(substr(strip_tags($m->deskripsi), 0, 150))?>
                        <?= strlen($m->deskripsi) > 150 ? '...' : ''?>
                    </p>
                    <div class="mb-2">
                        <?php if ($m->file_path): ?>
                        <a href="<?= base_url('assets/materi/' . $m->file_path)?>" target="_blank"
                            class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold w-100 mb-2">
                            <i class="bi bi-file-earmark-arrow-down me-2"></i> File Materi
                        </a>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button onclick="toggleSelesai(<?= $m->id ?>)" class="btn btn-sm <?= $is_completed ? 'btn-success' : 'btn-outline-success' ?> rounded-pill px-3 fw-bold flex-grow-1" title="<?= $is_completed ? 'Batal Selesai' : 'Tandai Selesai' ?>">
                            <i class="bi bi-check-lg me-1"></i> <?= $is_completed ? 'Selesai' : 'Tandai Selesai' ?>
                        </button>
                        <a href="<?= base_url('home/buka_materi/' . $m->id)?>"
                            class="btn btn-sm btn-<?= $is_completed ? 'success' : 'light'?> rounded-pill px-3"><i
                                class="bi bi-eye"></i> Buka</a>
                    </div>
                </div>
            </div>
            <?php
    endforeach;
endif; ?>
        </div>
    </div>
</div>

<!-- Modal Detail Materi Hapus (Ganti Full Page) -->

<script>
    fetch('<?= base_url("home/tandai_materi_selesai/")?>' + materiId)
        .then(r => r.json())
        .then(res => {
            if (res.status) {
                window.location.reload();
            }
        });
}
</script>