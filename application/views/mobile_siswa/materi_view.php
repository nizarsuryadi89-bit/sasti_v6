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
<div>
    <div class="student-mobile-wrapper pb-5">
<?php $this->load->view('mobile_siswa/components/header', [
    'title' => 'Materi Belajar',
    'back_url' => base_url('home')
]); ?>

    <div class="px-3 mhs-overlap-container">
        
        <div class="jr-card p-3 mb-3 text-center">
            <h5 class="fw-bold mb-1 outfit text-dark"><?= $siswa_data['nama'] ?? 'LMS'?></h5>
            <p class="text-muted small mb-2"><?= $info['mapel']?></p>
            <div class="bg-light rounded-3 p-2 d-inline-block">
                <span class="fw-bold outfit text-primary"><?= count($materi)?></span> <span class="text-muted small">Materi Tersedia</span>
            </div>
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

        <div class="px-3">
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
?>
                <div class="jr-card p-3 d-flex justify-content-between align-items-center reveal <?= $is_completed ? 'completed' : ''?>"
                    style="animation-delay: <?= $i * 0.1?>s">
                    <div class="d-flex align-items-center gap-3">
                        <div
                            class="<?= $is_completed ? 'bg-success' : 'bg-primary'?> bg-opacity-10 p-2 rounded-3 text-<?= $is_completed ? 'success' : 'primary'?> position-relative">
                            <i
                                class="bi bi-<?= $is_completed ? 'check-lg' : 'file-earmark-' . ($m->file_path ? 'pdf' : 'text')?> fs-5"></i>
                            <?php if (!$is_completed): ?>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                <span class="visually-hidden">Belum selesai</span>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div style="max-width: 180px;">
                            <div class="fw-bold small text-truncate">
                                <?= $m->judul?>
                                <?php if (!$is_completed): ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill extra-small ms-1">BELUM</span>
                                <?php endif; ?>
                            </div>
                            <div class="extra-small text-muted">
                                <?= date('d M Y', strtotime($m->created_at))?>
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