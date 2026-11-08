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
        --accent-color: #f59e0b;
        /* Amber/Orange for Quiz */
        --accent-glow: rgba(245, 158, 11, 0.3);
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

    .quiz-status-badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.65rem;
        text-transform: uppercase;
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
                        <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.png')) ?>"
                            alt="Profile">
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-0 outfit"><?= $siswa_data['nama'] ?? 'LMS' ?></h5>
                        <p class="text-white-50 small mb-0"><?= $info['mapel'] ?></p>
                    </div>
                </div>
                <a href="<?= base_url('home') ?>" class="btn btn-premium-light rounded-circle p-2">
                    <i class="bi bi-house-door text-white"></i>
                </a>
            </div>

            <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10">
                <h4 class="text-white fw-bold mb-0 outfit">Daftar Kuis</h4>
                <p class="text-white-50 extra-small mb-0"><?= count($kuis) ?> Penilaian Aktif</p>
            </div>
        </div>

        <div class="px-3" style="margin-top: -1.5rem;">
            <?php if (empty($kuis)): ?>
                <div class="jr-card p-5 text-center reveal">
                    <i class="bi bi-clock display-4 text-muted opacity-25 mb-3 d-block"></i>
                    <p class="text-muted small">Belum ada kuis yang tersedia.</p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($kuis as $i => $k):
                        $status = $this->Kuis_model->check_siswa_quiz_status($k->id, $nim);
                        $now = date('Y-m-d H:i:s');
                        $isOpen = ($now >= $k->waktu_mulai && $now <= $k->waktu_selesai);
                        $show_nilai = isset($k->tampilkan_nilai) && (int) $k->tampilkan_nilai === 1;
                        $is_locked = $status && $status->status == 'diskualifikasi';
                        ?>
                        <div class="jr-card p-2 px-3 reveal" style="animation-delay: <?= $i * 0.1 ?>s">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="bg-warning bg-opacity-10 p-1 px-2 rounded-2 text-warning d-flex align-items-center justify-content-center">
                                    <i class="bi bi-lightning-charge-fill fs-6"></i>
                                </div>
                                <?php if ($status && $status->status == 'selesai'): ?>
                                    <span class="quiz-status-badge bg-success bg-opacity-10 text-success py-1">
                                        Selesai<?= $show_nilai ? ' • ' . round($status->skor, 0) : '' ?>
                                    </span>
                                <?php elseif ($is_locked): ?>
                                    <span class="quiz-status-badge bg-danger bg-opacity-10 text-danger py-1">Terkunci</span>
                                <?php elseif (!$isOpen): ?>
                                    <span class="quiz-status-badge bg-secondary bg-opacity-10 text-secondary py-1">Tutup</span>
                                <?php else: ?>
                                    <span class="quiz-status-badge bg-warning bg-opacity-10 text-warning py-1">Terbuka</span>
                                <?php endif; ?>
                            </div>

                            <h6 class="fw-bold outfit mb-1" style="font-size: 0.95rem;"><?= $k->judul ?></h6>
                            <div class="text-muted extra-small mb-2">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1" style="font-size: 0.65rem;">
                                    <span><i class="bi bi-hourglass-split me-1"></i><?= $k->durasi_menit ?> Menit</span>
                                    <span>•</span>
                                    <span><i
                                            class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($k->waktu_mulai)) ?></span>
                                    <span>•</span>
                                    <span class="fw-bold text-dark"><i class="bi bi-clock-history text-primary me-1"></i><?= date('H:i', strtotime($k->waktu_mulai)) ?> - <?= date('H:i', strtotime($k->waktu_selesai)) ?> WIB</span>
                                </div>
                            </div>

                            <?php if ($status && $status->status == 'selesai'): ?>
                                <button class="btn btn-sm btn-light w-100 rounded-pill fw-bold" disabled>Hasil Tersimpan</button>
                            <?php elseif ($is_locked): ?>
                                <button class="btn btn-sm btn-danger w-100 rounded-pill fw-bold" disabled>Butuh Reset Guru</button>
                            <?php elseif (!$isOpen): ?>
                                <button class="btn btn-sm btn-secondary w-100 rounded-pill fw-bold" disabled>Tidak Tersedia</button>
                            <?php else: ?>
                                <a href="<?= base_url('home/kerjakan_kuis/' . $k->id) ?>"
                                    class="btn btn-sm btn-dark w-100 rounded-pill fw-bold">Kerjakan Sekarang</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DESKTOP VERSION -->
<div class="d-none d-md-block">
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <a href="<?= base_url('home/mapel') ?>" class="btn btn-outline-dark btn-sm rounded-pill px-2"><i
                            class="bi bi-arrow-left"></i></a>
                    <h4 class="fw-bold mb-0 outfit">Evaluasi & Kuis</h4>
                </div>
                <p class="text-secondary small mb-0"><?= $info['mapel'] ?> • Assessment Center</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php if (empty($kuis)): ?>
                <div class="col-12 text-center py-5">
                    <div class="jr-card p-5">
                        <i class="bi bi-clipboard-x display-1 text-muted opacity-25 mb-4 d-block"></i>
                        <h5 class="fw-bold">Tidak Ada Kuis</h5>
                        <p class="text-muted">Instruktur Anda belum mempublikasikan evaluasi apapun.</p>
                    </div>
                </div>
            <?php else:
                foreach ($kuis as $i => $k):
                    $status = $this->Kuis_model->check_siswa_quiz_status($k->id, $nim);
                    $now = date('Y-m-d H:i:s');
                    $isOpen = ($now >= $k->waktu_mulai && $now <= $k->waktu_selesai);
                    $show_nilai = isset($k->tampilkan_nilai) && (int) $k->tampilkan_nilai === 1;
                    $is_locked = $status && $status->status == 'diskualifikasi';
                    ?>
                    <div class="col-md-9 col-lg-8">
                        <div class="jr-card p-4 reveal" style="animation-delay: <?= $i * 0.1 ?>s">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-4">
                                            <i class="bi bi-lightning-charge fs-3"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-1 outfit text-dark"><?= $k->judul ?></h5>
                                            <div class="d-flex gap-2 align-items-center">
                                                <span class="badge bg-light text-muted fw-normal"><i
                                                        class="bi bi-clock me-1"></i><?= $k->durasi_menit ?> Menit</span>
                                                <span class="badge bg-light text-muted fw-normal"><i
                                                        class="bi bi-question-circle me-1"></i>CAT Online</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-3"><?= $k->deskripsi ?></p>
                                    <div class="d-flex gap-4">
                                        <div class="small fw-bold text-primary d-flex align-items-center gap-1">
                                            <i class="bi bi-play-circle"></i> Mulai:
                                            <?= date('d M Y, H:i', strtotime($k->waktu_mulai)) ?>
                                        </div>
                                        <div class="small fw-bold text-danger d-flex align-items-center gap-1">
                                            <i class="bi bi-stop-circle"></i> Selesai:
                                            <?= date('d M Y, H:i', strtotime($k->waktu_selesai)) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center text-md-end mt-4 mt-md-0 border-start ps-md-4">
                                    <?php if ($status && $status->status == 'selesai'): ?>
                                        <div class="bg-success bg-opacity-10 rounded-4 p-3 mb-2">
                                            <h3 class="fw-bold text-success mb-0">
                                                <?php if ($show_nilai): ?>
                                                    <?= round($status->skor, 0) ?>
                                                <?php else: ?>
                                                    <i class="bi bi-check2-all"></i>
                                                <?php endif; ?>
                                            </h3>
                                            <small class="text-success fw-bold text-uppercase"
                                                style="font-size: 10px; letter-spacing: 1px;"><?= $show_nilai ? 'Skor Anda' : 'Hasil Tersimpan' ?></small>
                                        </div>
                                        <button class="btn btn-outline-success rounded-pill fw-bold w-100 btn-sm" disabled><i
                                                class="bi bi-check2-all me-1"></i> SELESAI</button>
                                    <?php elseif ($is_locked): ?>
                                        <div class="bg-danger bg-opacity-10 rounded-4 p-3 mb-2">
                                            <i class="bi bi-shield-lock-fill text-danger fs-3"></i>
                                            <small class="text-danger fw-bold text-uppercase d-block mt-1"
                                                style="font-size: 10px; letter-spacing: 1px;">Butuh Reset Guru</small>
                                        </div>
                                        <button class="btn btn-danger rounded-pill fw-bold w-100 btn-sm" disabled>TERKUNCI</button>
                                    <?php elseif (!$isOpen): ?>
                                        <div class="bg-light rounded-4 p-3 mb-2">
                                            <i class="bi bi-lock-fill text-muted fs-4"></i>
                                        </div>
                                        <button class="btn btn-secondary rounded-pill fw-bold w-100 btn-sm" disabled>KUIS
                                            TUTUP</button>
                                    <?php else: ?>
                                        <a href="<?= base_url('home/kerjakan_kuis/' . $k->id) ?>"
                                            class="btn btn-dark rounded-pill fw-bold w-100 py-3 mb-2 shadow-lg animation-pulse">
                                            KERJAKAN
                                        </a>
                                        <small class="text-muted extra-small d-block text-center mt-2">Jangan tutup browser saat
                                            kuis berlangsung.</small>
                                    <?php endif; ?>
                                 <?php if ($status && $status->status == 'selesai'): ?>
                                     <?php
                                         $startTime = strtotime($status->waktu_mulai);
                                         $endTime = strtotime($status->waktu_selesai);
                                         $durationMinutes = ($startTime && $endTime) ? round(($endTime - $startTime) / 60) : 0;
                                     ?>
                                     <div class="text-muted small mt-1">Waktu Pengerjaan: <?= $durationMinutes ?> menit</div>
                                 <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
        </div>
    </div>
</div>
