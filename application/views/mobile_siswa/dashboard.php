<!-- ================= SISWA VIEW (ULTIMATE) ================= -->
<div class="student-mobile-wrapper pb-5">
    <div class="profile-header-container reveal">
        <div class="profile-img-box">
            <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.jpg'))?>"
                loading="lazy" alt="Profile">
            <div class="status-dot"></div>
        </div>
        <h2 class="profile-name outfit">
            <?= isset($siswa_data['nama']) ? $siswa_data['nama'] : 'Siswa'?>
        </h2>
        <p class="profile-role">Siswa -
            <?= isset($siswa_data['rombel_nama']) ? $siswa_data['rombel_nama'] : 'Kelas'?>
        </p>
        <div class="role-badge">
            <?php if (isset($siswa_data['status']) && $siswa_data['status'] == 2): ?>
                <i class="bi bi-mortarboard-fill text-warning"></i>
                Alumni SAS-TI (Terverifikasi)
            <?php else: ?>
                <i class="bi bi-shield-check text-info"></i>
                Siswa Aktif (Terverifikasi)
            <?php endif; ?>
        </div>
    </div>

    <!-- ALUMNI TRACKER WIDGET (NEW) -->
    <?php if (isset($siswa_data['status']) && $siswa_data['status'] == 2): ?>
    <div class="px-4 mb-4 reveal" style="animation-delay: 0.05s;">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" 
             style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold outfit mb-0">Status Alumni Anda 🎓</h5>
                    <button class="btn btn-sm btn-light rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalUpdateAlumni">
                        <i class="bi bi-pencil-square"></i> Perbarui
                    </button>
                </div>
                
                <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="stat-icon-siswa bg-accent bg-opacity-20 text-accent" style="width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <?php 
                                    $status = $siswa_data['status_alumni'] ?? 'mencari_kerja';
                                    $icon = 'briefcase';
                                    if($status == 'kuliah') $icon = 'mortarboard';
                                    elseif($status == 'wirausaha') $icon = 'shop';
                                    echo '<i class="bi bi-'.$icon.' fs-4"></i>';
                                ?>
                            </div>
                        </div>
                        <div class="col">
                            <small class="text-white-50 d-block text-uppercase fw-bold" style="font-size: 0.65rem;">KONDISI SAAT INI</small>
                            <div class="fw-bold fs-6">
                                <?php 
                                    $map = ['kuliah' => 'Kuliah', 'kerja' => 'Bekerja', 'wirausaha' => 'Berwirausaha', 'mencari_kerja' => 'Mencari Kerja', 'lainnya' => 'Lainnya'];
                                    echo $map[$status] ?? 'Mencari Kerja';
                                ?>
                            </div>
                            <small class="text-white-50 d-block mt-1" style="font-size: 0.75rem;">
                                <?= !empty($siswa_data['detail_alumni']) ? htmlspecialchars($siswa_data['detail_alumni']) : 'Belum mengisi detail instansi' ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- ACTIVE QUIZ SHORTCUT (COMPACT VERSION) -->
    <?php if (!empty($active_quizzes)): ?>
    <div class="px-4 mb-4 reveal" style="animation-delay: 0.05s;">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" 
             style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-2 py-1 fw-bold" style="font-size: 0.6rem;">
                        <i class="bi bi-broadcast animate-pulse"></i> LIVE EXAM
                    </span>
                    <small class="text-white opacity-50 fw-bold" style="font-size: 0.65rem;">TERDETEKSI <?= count($active_quizzes) ?> UJIAN AKTIF</small>
                </div>
                
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($active_quizzes as $aq): ?>
                    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                        <div class="overflow-hidden me-2">
                            <h6 class="fw-bold text-white mb-0 text-truncate" style="font-size: 0.85rem;"><?= htmlspecialchars($aq->judul) ?></h6>
                            <small class="text-white-50 d-block" style="font-size: 0.7rem;"><?= htmlspecialchars($aq->nama_mapel) ?></small>
                        </div>
                        <a href="<?= base_url('home/kerjakan_kuis/' . $aq->id) ?>" 
                           class="btn btn-sm btn-light rounded-pill px-3 fw-bold shadow-sm flex-shrink-0" 
                           style="font-size: 0.7rem; color: #4f46e5;">
                            MULAI <i class="bi bi-play-fill ms-1"></i>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- PEMETAAN SISWA KELAS X WIDGETS -->
    <?php if (isset($pemetaan_info)): ?>
        <!-- WIDGET KUESIONER -->
        <?php if ($pemetaan_info['is_kuesioner_active']): ?>
        <div class="px-4 mb-4 reveal" style="animation-delay: 0.06s;">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" 
                 style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold outfit mb-0">Kuesioner Pemetaan Kelas X 📝</h5>
                    </div>
                    
                    <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="stat-icon-siswa bg-light bg-opacity-20 text-white" style="width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-card-checklist fs-4"></i>
                                </div>
                            </div>
                            <div class="col px-0">
                                <?php if ($pemetaan_info['kuesioner_selesai']): ?>
                                    <h6 class="fw-bold mb-1">Sudah Selesai</h6>
                                    <p class="mb-0 text-white text-opacity-75" style="font-size: 0.8rem;">Anda telah menyelesaikan kuesioner.</p>
                                <?php else: ?>
                                    <h6 class="fw-bold mb-1">Belum Selesai</h6>
                                    <p class="mb-0 text-white text-opacity-75" style="font-size: 0.8rem;">Silakan lengkapi kuesioner minat dan cita-cita.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if (!$pemetaan_info['kuesioner_selesai']): ?>
                    <a href="<?= site_url('pemetaan') ?>" class="btn btn-light w-100 mt-3 rounded-pill fw-bold text-primary shadow-sm">Mulai Kuesioner <i class="bi bi-arrow-right ms-1"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- WIDGET TES PSIKOTES -->
        <?php if ($pemetaan_info['is_tes_active']): ?>
        <div class="px-4 mb-4 reveal" style="animation-delay: 0.07s;">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" 
                 style="background: linear-gradient(135deg, #10b981 0%, #047857 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold outfit mb-0">Tes Psikotes Kelas X 🧠</h5>
                    </div>
                    
                    <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="stat-icon-siswa bg-light bg-opacity-20 text-white" style="width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-stopwatch fs-4"></i>
                                </div>
                            </div>
                            <div class="col px-0">
                                <?php if ($pemetaan_info['tes_selesai']): ?>
                                    <h6 class="fw-bold mb-1">Sudah Selesai</h6>
                                    <p class="mb-0 text-white text-opacity-75" style="font-size: 0.8rem;">Anda telah mengerjakan tes psikotes.</p>
                                <?php else: ?>
                                    <h6 class="fw-bold mb-1">Tes Tersedia</h6>
                                    <p class="mb-0 text-white text-opacity-75" style="font-size: 0.8rem;">Jadwal tes telah dibuka. Siapkan diri Anda.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if (!$pemetaan_info['tes_selesai']): ?>
                    <a href="<?= site_url('pemetaan/tes') ?>" class="btn btn-light w-100 mt-3 rounded-pill fw-bold text-success shadow-sm">Mulai Tes <i class="bi bi-play-circle ms-1"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php /* LIVE QUIZ - HIDDEN (belum digunakan) ?>
    <!-- LIVE QUIZ JOIN WIDGET -->
    <div class="px-4 mb-4 reveal" style="animation-delay: 0.08s;">
        <div class="card border-0 shadow-sm rounded-4 p-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="position-absolute top-0 end-0 p-3 opacity-25">
                <i class="bi bi-controller text-white" style="font-size: 5rem; transform: rotate(-15deg) translate(10px, -20px);"></i>
            </div>
            <div class="position-relative z-1 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-white text-warning rounded-pill fw-bold small"><i class="bi bi-broadcast me-1"></i> LIVE QUIZ</span>
                </div>
                <h5 class="fw-bold outfit mb-1">Gabung Kuis Live</h5>
                <p class="extra-small opacity-75 mb-3">Masukkan PIN dari guru untuk bergabung ke sesi kuis interaktif.</p>
                <form action="<?= base_url('livekuis/join_submit') ?>" method="post" id="form-join-livekuis">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg border-0 fw-bold text-center" name="pin" placeholder="Contoh: 123456" required style="letter-spacing: 2px;">
                        <button type="submit" class="btn btn-dark fw-bold px-4" id="btn-join-livekuis">Mulai <i class="bi bi-arrow-right"></i></button>
                    </div>
                </form>
                <div id="join-error-msg" class="text-white mt-2 small fw-bold d-none"></div>
            </div>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const formJoin = document.getElementById('form-join-livekuis');
        if(formJoin) {
            formJoin.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('btn-join-livekuis');
                const errMsg = document.getElementById('join-error-msg');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                errMsg.classList.add('d-none');
                
                const formData = new FormData(this);
                fetch(this.action, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        window.location.href = data.redirect;
                    } else {
                        errMsg.textContent = data.message;
                        errMsg.classList.remove('d-none');
                        btn.disabled = false;
                        btn.innerHTML = 'Mulai <i class="bi bi-arrow-right"></i>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    errMsg.textContent = "Terjadi kesalahan koneksi";
                    errMsg.classList.remove('d-none');
                    btn.disabled = false;
                    btn.innerHTML = 'Mulai <i class="bi bi-arrow-right"></i>';
                });
            });
        }
    });
    </script>
    <?php */ ?>
    <!-- KELULUSAN DASHBOARD WIDGET (Class XII Only) -->
    <?php if ($kelulusan_info): ?>
    <div class="px-4 mb-3 reveal" style="animation-delay: 0.1s;">
        <div class="d-flex align-items-center gap-3 px-3 py-2 rounded-4"
             style="background: rgba(30,41,59,0.06); border: 1px solid rgba(30,41,59,0.12);">
            <i class="bi bi-mortarboard-fill text-dark opacity-50" style="font-size:1.2rem; flex-shrink:0;"></i>
            <div class="flex-grow-1 min-width-0">
                <?php if (!$kelulusan_info['is_open']): ?>
                    <div class="fw-bold outfit small text-dark mb-0">Kelulusan</div>
                    <small class="text-muted" style="font-size:0.7rem;">
                        <span id="dash-days-sm">--</span>h
                        <span id="dash-hours-sm">--</span>j
                        <span id="dash-mins-sm">--</span>m tersisa
                    </small>
                    <script>
                        function updateSmCountdown() {
                            const target = new Date("<?= $kelulusan_info['opening_time'] ?>").getTime();
                            const now = new Date().getTime();
                            const dist = target - now;
                            if (dist < 0) { window.location.reload(); return; }
                            document.getElementById("dash-days-sm").innerText = Math.floor(dist / (1000 * 60 * 60 * 24));
                            document.getElementById("dash-hours-sm").innerText = Math.floor((dist % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            document.getElementById("dash-mins-sm").innerText = Math.floor((dist % (1000 * 60 * 60)) / (1000 * 60));
                        }
                        setInterval(updateSmCountdown, 1000);
                        updateSmCountdown();
                    </script>
                <?php else: ?>
                    <div class="fw-bold outfit small text-dark mb-0">Status Kelulusan</div>
                    <small class="text-muted" style="font-size:0.7rem;">Pengumuman sudah dibuka</small>
                <?php endif; ?>
            </div>
            <?php if ($kelulusan_info['is_open']): ?>
                <a href="<?= base_url('kelulusan') ?>" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold outfit" style="font-size:0.7rem;flex-shrink:0;">
                    Lihat <i class="bi bi-arrow-right"></i>
                </a>
            <?php else: ?>
                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill outfit fw-bold" style="font-size:0.65rem;flex-shrink:0;">GRADUATION 2025</span>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>


    <?php if ($is_ramadhan): ?>
    <div class="px-4 mb-4">
        <div class="ramadhan-banner shadow-lg reveal" style="animation-delay: 0.2s;">
            <div class="ramadhan-badge">
                <i class="bi bi-moon-stars-fill"></i> Edisi Ramadhan
            </div>
            <h2 class="fw-bold outfit text-white mb-2">Marhaban,
                <?= strtoupper(explode(' ', trim(isset($siswa_data['nama']) ? $siswa_data['nama'] : 'Siswa'))[0])?>!
                🌙
            </h2>
            <p class="opacity-75 small mb-4">
                Yuk, maksimalkan ibadah dan aksi lingkunganmu di bulan suci ini. Catat setiap kebaikanmu di Jurnal
                Digital.
            </p>
            <div class="d-flex flex-column gap-2">
                <a href="<?= base_url('jurnal_ramadhan/tambah')?>" class="btn-ramadhan btn-ramadhan-primary py-3">
                    Isi Jurnal Hari Ini
                </a>
                <a href="<?= base_url('jurnal_ramadhan')?>" class="btn-ramadhan btn-ramadhan-outline py-3">
                    Lihat Riwayat
                </a>
            </div>
        </div>
    </div>
    <?php
    endif; ?>

    <div class="px-4">
        <?php
        $CI =& get_instance();
        $CI->load->model('Web_model');
        $web_profil = $CI->Web_model->get_profil();
        $visi_text = trim((string) ($web_profil->visi ?? ''));
        $misi_text = trim((string) ($web_profil->misi ?? ''));
        if ($visi_text !== '' || $misi_text !== ''):
        ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 reveal" style="background: #ffffff; border-left: 4px solid #2563eb !important; animation-delay: 0.45s;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2" data-bs-toggle="collapse" data-bs-target="#collapseVisiMisiSiswa" role="button" aria-expanded="true" style="cursor: pointer;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                            <i class="bi bi-compass-fill"></i>
                        </span>
                        <h6 class="fw-bold mb-0 outfit text-dark">Visi &amp; Misi Sekolah</h6>
                    </div>
                    <i class="bi bi-chevron-down text-muted small"></i>
                </div>
                <div class="collapse show" id="collapseVisiMisiSiswa">
                    <?php if ($visi_text !== ''): ?>
                        <div class="mb-2">
                            <div class="small fw-bold text-primary mb-1">Visi</div>
                            <div class="small text-dark" style="line-height: 1.55;"><?= nl2br(htmlspecialchars($visi_text)) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($misi_text !== ''): ?>
                        <div>
                            <div class="small fw-bold text-success mb-1">Misi</div>
                            <div class="small text-secondary" style="line-height: 1.55;"><?= nl2br(htmlspecialchars($misi_text)) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- MANDATORY SERVICES -->
        <div class="mb-4 reveal" style="animation-delay: 0.5s;">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-folder2-open me-2 fs-5"></i>
                <h6 class="fw-bold mb-0 outfit">LAYANAN MANDIRI</h6>
            </div>
            <div class="row g-3">
                <?php
    $menus = [
        ['url' => 'home/mapel',                             'icon' => 'book-half',           'bg' => '#6366f1', 'label' => 'Mapel'],
        ['url' => '#modalMenuEkskul',                       'icon' => 'trophy-fill',          'bg' => '#10b981', 'label' => 'Ekskul'],
        ['url' => 'kantin',                                 'icon' => 'shop',                 'bg' => '#ff5e57', 'label' => 'Kantin'],
        ['url' => 'jurnal_ramadhan/tambah',                 'icon' => 'tree-fill',            'bg' => '#22c55e', 'label' => 'Ekologi'],
        ['url' => 'surat',                                  'icon' => 'file-earmark-text',    'bg' => '#18dcff', 'label' => 'Izin'],
        ['url' => '#modalQRPerpus',                         'icon' => 'qr-code-scan',         'bg' => '#7d5fff', 'label' => 'Absen Perpus'],
        ['url' => 'profile/nilai_siswa',                    'icon' => 'graph-up-arrow',       'bg' => '#4b4b4b', 'label' => 'Nilai'],
        ['url' => 'pelanggaran/laporan_pelanggaran_reward', 'icon' => 'shield-check',         'bg' => '#7efff5', 'label' => 'Poin'],
        ['url' => 'absensi_ppp/rekap_siswa',                'icon' => 'sun-fill',             'bg' => '#f59e0b', 'label' => 'PPP'],
    ];
    foreach ($menus as $m): ?>
                <div class="col-3">
                    <a href="<?= strpos($m['url'], '#') === 0 ? $m['url'] : base_url($m['url'])?>" <?= strpos($m['url'], '#') === 0 ? 'data-bs-toggle="modal"' : '' ?> class="menu-card">
                        <div class="menu-icon-box" style="background: <?= $m['bg']?>15; color: <?= $m['bg']?>;">
                            <i class="bi bi-<?= $m['icon']?>"></i>
                        </div>
                        <span class="d-block text-dark fw-bold" style="font-size: 0.65rem;">
                            <?= $m['label']?>
                        </span>
                    </a>
                </div>
                <?php
    endforeach; ?>
            </div>
        </div>

        <!-- RECENT ACTIVITIES -->
        <div class="reveal" style="animation-delay: 0.7s;">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-lightning-charge me-2 fs-5"></i>
                <h6 class="fw-bold mb-0 outfit">AKTIVITAS TERBARU</h6>
            </div>
            <div class="bg-white rounded-4 p-4 shadow-sm">
                <div class="timeline-v4">
                    <?php
    $acts = [];
    if (!empty($recent_rewards))
        foreach ($recent_rewards as $r)
            $acts[] = ['t' => 'R', 'v' => $r->reward_nama, 'd' => $r->reward_tgl, 'p' => $r->reward_point];
    if (!empty($recent_pelanggaran))
        foreach ($recent_pelanggaran as $p)
            $acts[] = ['t' => 'P', 'v' => $p->pelanggaran_nama, 'd' => $p->pelanggaran_tgl, 'p' => $p->pelanggaran_point];
    usort($acts, function ($a, $b) {
        return strtotime($b['d']) - strtotime($a['d']);
    });

    if (empty($acts)): ?>
                    <div class="text-center py-5 text-muted small">Belum ada aktivitas.</div>
                    <?php
    else: ?>
                    <?php foreach (array_slice($acts, 0, 4) as $act): ?>
                    <div class="d-flex gap-3 mb-4 last-child-mb-0">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 40px; height: 40px; background: <?= $act['t'] == 'R' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(244, 63, 94, 0.1)'?>; color: <?= $act['t'] == 'R' ? '#10b981' : '#f43f5e'?>;">
                                <i class="bi bi-<?= $act['t'] == 'R' ? 'trophy' : 'shield-exclamation'?>"
                                    style="font-size: 1rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 border-bottom pb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="fw-bold small text-dark d-block">
                                        <?= $act['v']?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
        endforeach; ?>
                    <?php
    endif; ?>
                </div>
            </div>
        </div>
    </div>

</div> <!-- End of student-mobile-wrapper -->



<!-- Modal Update Alumni -->

<div class="modal fade" id="modalUpdateAlumni" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 p-4">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-mortarboard-fill text-warning me-2"></i> Update Karir Alumni</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('alumni/update_status') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Saat Ini</label>
                        <select name="status_alumni" class="form-select rounded-3 p-3 bg-light border-0" required style="box-shadow: none;">
                            <option value="kuliah" <?= (isset($siswa_data['status_alumni']) && $siswa_data['status_alumni'] == 'kuliah') ? 'selected' : '' ?>>Kuliah</option>
                            <option value="kerja" <?= (isset($siswa_data['status_alumni']) && $siswa_data['status_alumni'] == 'kerja') ? 'selected' : '' ?>>Bekerja</option>
                            <option value="wirausaha" <?= (isset($siswa_data['status_alumni']) && $siswa_data['status_alumni'] == 'wirausaha') ? 'selected' : '' ?>>Berwirausaha</option>
                            <option value="mencari_kerja" <?= (isset($siswa_data['status_alumni']) && $siswa_data['status_alumni'] == 'mencari_kerja') ? 'selected' : '' ?>>Mencari Kerja / Persiapan</option>
                            <option value="lainnya" <?= (isset($siswa_data['status_alumni']) && $siswa_data['status_alumni'] == 'lainnya') ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Instansi / Perusahaan / Usaha</label>
                        <input type="text" name="detail_alumni" class="form-control rounded-3 p-3 bg-light border-0" 
                               list="list_universitas_siswa"
                               placeholder="Contoh: Universitas Indonesia - Teknik Informatika atau PT. Maju Jaya - Staff IT" 
                               style="box-shadow: none;" value="<?= $siswa_data['detail_alumni'] ?? '' ?>">
                        <datalist id="list_universitas_siswa">
                            <!-- Data dari API akan masuk ke sini -->
                        </datalist>
                        <div id="loading_univ_siswa" class="extra-small mt-2 text-info d-none">
                            <div class="spinner-border spinner-border-sm me-1" role="status"></div> Mengambil daftar universitas...
                        </div>
                        <small class="text-muted extra-small mt-1 d-block">* Kosongkan jika belum ada instansi tetap</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-5 fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal QR Code Perpus -->
<div class="modal fade" id="modalQRPerpus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #7d5fff 0%, #5a3eaa 100%); color: white;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-qr-code-scan me-2"></i> Absensi E-Perpus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-5 text-center bg-white">
                <p class="text-muted mb-4 small">Tunjukkan QR Code ini ke Scanner / Kamera di Perpustakaan untuk melakukan Check In atau Check Out.</p>
                <div class="p-3 rounded-4 d-inline-block border border-2 border-primary border-opacity-10 mb-3" style="background: #f8fafc;">
                    <?php 
                        $nis = isset($siswa_data['nim']) ? $siswa_data['nim'] : (isset($siswa_data['rfid']) ? $siswa_data['rfid'] : '');
                        if(empty($nis)) $nis = $this->session->userdata('username');
                        
                        // Fetch total kunjungan
                        $this->db->where('nim', $nis);
                        $total_kunjungan = $this->db->count_all_results('perpus_kunjungan');
                    ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?= urlencode($nis) ?>" alt="QR Code" class="img-fluid rounded" style="width: 200px; height: 200px;">
                </div>
                <h5 class="fw-bold outfit text-dark mb-1"><?= isset($siswa_data['nama']) ? $siswa_data['nama'] : 'Siswa' ?></h5>
                <p class="text-muted small mb-3 fw-bold" style="letter-spacing: 2px;"><?= $nis ?></p>
                
                <div class="d-inline-block bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill fw-bold" style="font-size: 0.9rem;">
                    <i class="bi bi-award-fill text-warning me-2" style="font-size: 1.1rem;"></i>Total Kunjungan: <?= $total_kunjungan ?> Kali
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Function untuk fetch universitas untuk Siswa
    async function fetchUniversitasSiswa() {
        const datalist = document.getElementById('list_universitas_siswa');
        const loading = document.getElementById('loading_univ_siswa');
        
        if (datalist.options.length > 0) return;

        try {
            loading.classList.remove('d-none');
            const response = await fetch('<?= base_url("web/get_universitas") ?>');
            const resJson = await response.json();
            const listData = resJson.data || [];
            
            // Filter unique names and sort
            const uniqueUnivs = [...new Set(listData)].sort();
            
            uniqueUnivs.forEach(name => {
                const option = document.createElement('option');
                option.value = name;
                datalist.appendChild(option);
            });
        } catch (error) {
            console.error('Gagal mengambil data universitas:', error);
        } finally {
            loading.classList.add('d-none');
        }
    }

    // Listener untuk perubahan status di modal Siswa
    document.querySelector('select[name="status_alumni"]').addEventListener('change', function() {
        if (this.value === 'kuliah') {
            fetchUniversitasSiswa();
        }
    });

    // Check on load if already 'kuliah'
    window.addEventListener('load', function() {
        const statusSelect = document.querySelector('select[name="status_alumni"]');
        if (statusSelect && statusSelect.value === 'kuliah') {
            fetchUniversitasSiswa();
        }
    });
</script>

<!-- Modal Menu Ekskul -->
<div class="modal fade" id="modalMenuEkskul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-trophy-fill me-2"></i> Ekstrakurikuler</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="d-flex flex-column gap-3">
                    <?php
                    $nim_login = $this->session->userdata('username');
                    $managed_ekskuls = [];
                    if (!empty($nim_login)) {
                        $managed_ekskuls = $this->db->query("
                            SELECT e.ekskul_id, e.ekskul_nama, e.logo, 
                                   CASE 
                                       WHEN e.ketua_nis = ? THEN 'Ketua Ekskul'
                                       WHEN e.wakil_nis = ? THEN 'Wakil Ketua'
                                       WHEN e.sekretaris_nis = ? THEN 'Sekretaris'
                                       WHEN e.bendahara_nis = ? THEN 'Bendahara'
                                       ELSE r.jabatan_id
                                   END as jabatan_title
                            FROM tbl_ekskul e
                            LEFT JOIN tbl_ekskul_rombel r ON r.ekskul_id = e.ekskul_id AND r.nis = ? AND r.status = 'approved'
                            WHERE e.ketua_nis = ? 
                               OR e.wakil_nis = ? 
                               OR e.sekretaris_nis = ? 
                               OR e.bendahara_nis = ?
                               OR (r.nis = ? AND LOWER(TRIM(r.jabatan_id)) IN ('ketua', 'ketua ekskul', 'wakil ketua', 'sekretaris', 'bendahara', 'pengurus'))
                            GROUP BY e.ekskul_id
                        ", [$nim_login, $nim_login, $nim_login, $nim_login, $nim_login, $nim_login, $nim_login, $nim_login, $nim_login, $nim_login])->result();
                    }
                    ?>
                    <?php if (!empty($managed_ekskuls)): ?>
                        <?php foreach ($managed_ekskuls as $me): ?>
                            <a href="<?= base_url('ekskul/detail/' . $me->ekskul_id) ?>" class="text-decoration-none">
                                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-shadow-sm transition-all" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: white;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold" style="width: 45px; height: 45px;">
                                                <i class="bi bi-shield-check fs-4"></i>
                                            </div>
                                            <div>
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-1 mb-1 font-monospace" style="font-size: 0.65rem;"><?= htmlspecialchars($me->jabatan_title ?: 'Ketua Ekskul') ?></span>
                                                <h6 class="fw-bold mb-0 text-white">Kelola <?= htmlspecialchars($me->ekskul_nama) ?></h6>
                                                <p class="mb-0 text-white-50 small" style="font-size: 0.75rem;">Edit profil, anggota, proker & absensi</p>
                                            </div>
                                        </div>
                                        <i class="bi bi-chevron-right text-white-50"></i>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <a href="<?= base_url('ekskul/absensi?scan=1') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-shadow-sm transition-all" style="background: white;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                                    <i class="bi bi-qr-code-scan fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">Absen Ekskul</h6>
                                    <p class="mb-0 text-muted small">Lakukan scan QR Code untuk absen kehadiran.</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="<?= base_url('ekskul/pendaftaran') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-shadow-sm transition-all" style="background: white;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                                    <i class="bi bi-clipboard-check fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">Daftar Ekskul</h6>
                                    <p class="mb-0 text-muted small">Pilih ekskul yang ingin kamu ikuti (Maks 3).</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="<?= base_url('ekskul/riwayat_absensi') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-shadow-sm transition-all" style="background: white;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                                    <i class="bi bi-star-fill fs-3"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">Riwayat & Nilai</h6>
                                    <p class="mb-0 text-muted small">Cek rekap absensi kehadiran ekskulmu.</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light pt-0">
                <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php /* ============================================================
   MODAL SEKALI DATANG - Pengumuman & Perhatian Keamanan
   Muncul otomatis saat pertama kali masuk dashboard (per session)
   ============================================================ */ ?>

<!-- Modal Pengumuman & Keamanan -->
<div class="modal fade" id="modalWelcomeInfo" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:420px; margin:auto;">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">

            <!-- Header -->
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="fw-bold outfit mb-0">📋 Info Penting</h5>
                    <small class="text-muted" style="font-size:0.72rem;">Harap baca sebelum mulai beraktivitas</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="markWelcomeSeen()"></button>
            </div>

            <div class="modal-body px-4 pb-2 pt-3">

                <?php if ($is_default_password || $is_incomplete_profile): ?>
                <!-- Perhatian Keamanan -->
                <div class="p-3 rounded-4 mb-3 d-flex align-items-center gap-3" style="background:#fff1f2; border:1.5px solid #fecdd3;">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-danger small mb-1">Perhatian Keamanan!</div>
                        <p class="text-muted mb-0" style="font-size:0.78rem;">Password Anda masih default. Segera ganti demi keamanan akun.</p>
                    </div>
                    <a href="<?= base_url('profile') ?>" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold flex-shrink-0" onclick="markWelcomeSeen()">Ganti</a>
                </div>
                <?php endif; ?>

                <?php if (!empty($pengumuman_list)): ?>
                <!-- Pengumuman Terbaru -->
                <div class="mb-2">
                    <div class="fw-bold outfit mb-2 d-flex align-items-center gap-2" style="font-size:0.8rem; color:#6366f1;">
                        <i class="bi bi-megaphone-fill"></i> PENGUMUMAN TERBARU
                    </div>
                    <?php
                    $themes_modal = [
                        'keagamaan' => ['bg' => '#10b981', 'icon' => 'moon-stars-fill'],
                        'akademik'  => ['bg' => '#6366f1', 'icon' => 'book-half'],
                        'kesiswa'   => ['bg' => '#f59e0b', 'icon' => 'journal-text'],
                        'sistem'    => ['bg' => '#f97316', 'icon' => 'gear-wide-connected'],
                    ];
                    foreach ($pengumuman_list as $p):
                        $tipe = isset($p['tipe']) ? $p['tipe'] : 'akademik';
                        $th = $themes_modal[$tipe] ?? $themes_modal['akademik'];
                    ?>
                    <div class="d-flex gap-3 p-3 rounded-3 mb-2" style="background:#f8fafc; border:1px solid #e2e8f0;">
                        <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center"
                             style="width:36px;height:36px;background:<?= $th['bg'] ?>18;color:<?= $th['bg'] ?>;">
                            <i class="bi bi-<?= $th['icon'] ?>"></i>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-bold small text-dark mb-0"><?= htmlspecialchars($p['judul']) ?></div>
                            <p class="text-muted mb-1" style="font-size:0.72rem; line-height:1.4;"><?= mb_substr(strip_tags($p['isi']), 0, 100) ?>...</p>
                            <small class="text-muted opacity-50" style="font-size:0.65rem;"><?= date('d M Y', strtotime($p['created_at'])) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-dark rounded-pill w-100 fw-bold outfit" data-bs-dismiss="modal" onclick="markWelcomeSeen()">
                    <i class="bi bi-check-circle me-2"></i> Mengerti, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function markWelcomeSeen() {
        sessionStorage.setItem('welcome_modal_seen_<?= $this->session->userdata('user_id') ?>', '1');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const key = 'welcome_modal_seen_<?= $this->session->userdata('user_id') ?>';
        const seen = sessionStorage.getItem(key);
        const hasContent = <?= (!empty($pengumuman_list) || $is_default_password || $is_incomplete_profile) ? 'true' : 'false' ?>;

        if (!seen && hasContent) {
            setTimeout(function () {
                const modal = new bootstrap.Modal(document.getElementById('modalWelcomeInfo'));
                modal.show();
            }, 800);
        }
    });
</script>

