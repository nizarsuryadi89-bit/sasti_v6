<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
    .card-jadwal-ppp {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: white;
        transition: 0.3s;
        display: block;
        text-decoration: none;
        color: inherit;
        overflow: hidden;
    }
    .card-jadwal-ppp:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        color: inherit;
    }
    .card-jadwal-ppp .card-body {
        padding: 1.5rem;
    }
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: rgba(79, 70, 229, 0.1);
        color: #4f46e5;
        margin-bottom: 1rem;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    $current_role = isset($current_role) ? $current_role : ($this->session->userdata('current_role') ?: $this->session->userdata('level'));
    $is_admin = isset($is_admin) ? $is_admin : in_array($current_role, ['admin', 'superadmin', 'administrator']);
    ?>
    <?php if($is_admin): ?>
    <a href="<?= base_url('absensi_ppp/penugasan') ?>" class="btn btn-warning rounded-pill px-3 fw-bold text-dark shadow-sm me-2">
        <i class="bi bi-person-workspace me-1"></i> Kelola Penugasan
    </a>
    <a href="<?= base_url('absensi_ppp/jadwal_tadarus') ?>" class="btn btn-info rounded-pill px-3 fw-bold text-white shadow-sm me-2">
        <i class="bi bi-book-half me-1"></i> Kelola Jadwal Tadarus
    </a>
    <a href="<?= base_url('absensi_ppp/monitoring') ?>" class="btn btn-danger rounded-pill px-3 fw-bold text-white shadow-sm me-2">
        <i class="bi bi-activity me-1"></i> Monitoring Harian
    </a>
    <?php endif; ?>
    <a href="<?= base_url('poeibu') ?>" class="btn btn-success rounded-pill px-3 fw-bold text-white shadow-sm me-2">
        <i class="bi bi-coin text-warning me-1"></i> Pelaporan Poe Ibu
    </a>
    <a href="<?= base_url('absensi_ppp/rekap_ranking') ?>" class="btn btn-light border rounded-pill px-3 fw-bold text-primary shadow-sm me-2">
        <i class="bi bi-trophy-fill text-warning me-1"></i> Rekap Ranking PPP
    </a>
    <?php if($is_admin || in_array($current_role, ['kepsek'])): ?>
    <a href="<?= base_url('absensi_ppp/rekap_kehadiran') ?>" class="btn btn-primary rounded-pill px-3 fw-bold text-white shadow-sm">
        <i class="bi bi-file-earmark-person-fill me-1"></i> Rekap Kehadiran
    </a>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Dashboard Pembiasaan Positif Pagi',
        'subtitle' => 'Kelola absensi dan jurnal kegiatan harian siswa untuk program PPP.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Jadwal List -->
    <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-calendar-check text-primary me-2"></i> Jadwal PPP Anda</h4>
    
    <div class="row g-4">
        <?php if(empty($jadwal_ppp)): ?>
            <div class="col-12">
                <div class="alert alert-light border-0 shadow-sm rounded-4 text-center py-5">
                    <i class="bi bi-folder-x text-muted" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mt-3 text-dark">Belum ada jadwal PPP</h5>
                    <p class="text-muted mb-0">Anda belum ditugaskan untuk mengelola Pembiasaan Positif Pagi di kelas mana pun.</p>
                </div>
            </div>
        <?php else: 
            $hari_ini_en = date('l');
            $hari_map = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            $hari_ini = $hari_map[$hari_ini_en];
        ?>
            <?php foreach($jadwal_ppp as $j): ?>
            <?php 
                // Only allow access if the schedule matches today's day
                // Admin dapat bypass untuk keperluan pengecekan/monitoring
                $is_active = (strcasecmp(trim($j->hari), $hari_ini) == 0) || $is_admin;
            ?>
            <div class="col-md-6 col-lg-4">
                <?php if ($is_active): ?>
                <a href="<?= base_url('absensi_ppp/kelola/' . $j->id) ?>" class="card-jadwal-ppp h-100 text-decoration-none d-block">
                <?php else: ?>
                <div class="card-jadwal-ppp h-100" style="opacity: 0.65; cursor: not-allowed; background-color: #f8f9fa;">
                <?php endif; ?>
                
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-2">
                            <div class="icon-box d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; min-width: 45px; border-radius: 12px; background: #e0e7ff; color: #4338ca;">
                                <i class="bi bi-people-fill fs-5"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <h5 class="fw-bold text-dark mb-1 text-truncate">Kelas <?= htmlspecialchars($j->rombel_nama) ?></h5>
                                <div class="text-muted text-truncate" style="font-size: 0.75rem;">
                                    <i class="bi bi-book me-1"></i> <?= htmlspecialchars($j->nama_mapel) ?>
                                </div>
                            </div>
                            <div class="ms-2">
                                <span class="badge <?= $is_active ? 'bg-primary' : 'bg-secondary' ?> rounded-pill py-1 px-2" style="font-size: 0.7rem;">
                                    <i class="bi bi-clock me-1"></i><?= htmlspecialchars($j->hari) ?>
                                </span>
                            </div>
                        </div>
                        
                        <?php if($is_admin): ?>
                            <div class="text-muted small mb-2 text-truncate" style="font-size: 0.75rem;">
                                <i class="bi bi-person me-1"></i> <?= htmlspecialchars($j->nama_guru) ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                            <span class="<?= $is_active ? 'text-primary' : 'text-muted' ?> fw-bold" style="font-size: 0.8rem;">
                                <?= $is_active ? 'Kelola Absensi & Jurnal' : 'Terkunci (Bukan Hari Ini)' ?>
                            </span>
                            <?php if($is_active): ?>
                                <i class="bi bi-arrow-right text-primary"></i>
                            <?php else: ?>
                                <i class="bi bi-lock-fill text-muted"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                
                <?php if ($is_active): ?>
                </a>
                <?php else: ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    

</div>
