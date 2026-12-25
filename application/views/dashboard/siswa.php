<!-- ================= SISWA VIEW (REFACTORED & MODERN) ================= -->
<style>
    .dash-section-title {
        font-family: 'Outfit', 'Inter', sans-serif;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #475569;
    }
    .compact-widget-card {
        border-radius: 18px;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .compact-widget-card:hover {
        transform: translateY(-2px);
    }
    .btn-pin-submit {
        background: #1e293b;
        color: #ffffff;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.2s;
    }
    .btn-pin-submit:hover {
        background: #0f172a;
        color: #ffffff;
    }
    body {
        padding-top: 0 !important;
    }
    .student-mobile-wrapper {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    .profile-header-container {
        margin-top: 0 !important;
        padding-top: 1.5rem !important;
    }
    .birthday-pill {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .birthday-pill:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1) !important;
    }
</style>

<div class="student-mobile-wrapper pb-5">
    <!-- 1. HEADER PROFILE CONTAINER (RESTORED CENTERED LAYOUT) -->
    <div class="profile-header-container reveal py-4">
        <div class="profile-img-box">
            <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.jpg'))?>"
                loading="lazy" alt="Profile">
            <div class="status-dot"></div>
        </div>
        <h2 class="profile-name outfit text-white fw-bold mb-0 mt-2">
            <?= isset($siswa_data['nama']) ? htmlspecialchars($siswa_data['nama']) : 'Siswa'?>
        </h2>
        <p class="profile-role text-white-50 small mb-2">
            Siswa - <?= isset($siswa_data['rombel_nama']) ? htmlspecialchars($siswa_data['rombel_nama']) : 'Kelas'?>
        </p>
        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
            <div class="role-badge shadow-sm">
                <?php if (isset($siswa_data['status']) && $siswa_data['status'] == 2): ?>
                    <i class="bi bi-mortarboard-fill text-warning me-1"></i> Alumni SAS-TI
                <?php else: ?>
                    <i class="bi bi-shield-check text-info me-1"></i> Siswa Aktif
                <?php endif; ?>
            </div>
        </div>


    </div>

    <div class="px-3 px-md-4">
        <?php
        $guru_ultah_hari_ini = $guru_ultah_hari_ini ?? [];
        $siswa_ultah_hari_ini = $siswa_ultah_hari_ini ?? [];
        $current_nim = $siswa_data['nim'] ?? ($this->session->userdata('username') ?? '');
        $current_rombel_id = $siswa_data['rombel_id'] ?? 0;

        $is_my_birthday = false;
        foreach ($siswa_ultah_hari_ini as $su) {
            if ($su->nim == $current_nim) {
                $is_my_birthday = true;
                break;
            }
        }
        if (!$is_my_birthday && !empty($siswa_data['tgl_lahir']) && $siswa_data['tgl_lahir'] != '0000-00-00') {
            if (date('md', strtotime($siswa_data['tgl_lahir'])) == date('md')) {
                $is_my_birthday = true;
            }
        }
        $ada_ultah = (!empty($guru_ultah_hari_ini) || !empty($siswa_ultah_hari_ini) || $is_my_birthday);
        ?>

        <?php if ($is_my_birthday): ?>
            <!-- Special Personal Birthday Greeting Card -->
            <div class="mb-3 reveal" style="animation-delay: 0.05s;">
                <div class="card border-0 shadow-sm rounded-4 p-3 text-white position-relative overflow-hidden" 
                     style="background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #6366f1 100%);">
                    <div class="position-absolute end-0 top-0 opacity-25 p-2 pe-3" style="font-size: 5rem; line-height: 1; pointer-events:none;">
                        🎂
                    </div>
                    <div class="position-relative" style="z-index: 1;">
                        <div class="d-flex align-items-center gap-2 mb-1.5">
                            <span class="badge bg-white text-danger rounded-pill fw-bold extra-small px-3 py-1 shadow-sm" style="font-size: 0.7rem;">
                                🎉 HARI SPESIALMU!
                            </span>
                            <span class="text-white-50 extra-small" style="font-size: 0.7rem;">
                                <?= date('d M Y') ?>
                            </span>
                        </div>
                        <h5 class="fw-bold outfit text-white mb-1">
                            Selamat Ulang Tahun, <?= htmlspecialchars($siswa_data['nama'] ?? 'Siswa') ?>! 🎂✨
                        </h5>
                        <p class="text-white text-opacity-90 small mb-0" style="font-size: 0.8rem; line-height: 1.45;">
                            Selamat bertambah usia! Semoga senantiasa diberikan kesehatan, kebahagiaan, keberkahan, kemudahan dalam menuntut ilmu, dan tercapai semua cita-citamu! 🎈🎁
                        </p>
                    </div>
                </div>
            </div>
            <!-- Confetti Script for Birthday Celebrant -->
            <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof confetti === 'function') {
                    confetti({
                        particleCount: 80,
                        spread: 70,
                        origin: { y: 0.6 }
                    });
                }
            });
            </script>
        <?php endif; ?>

        <?php if ($ada_ultah): ?>
            <!-- Birthday Celebrants Announcement Banner -->
            <div class="mb-3 reveal" style="animation-delay: 0.08s;">
                <div class="card border-0 shadow-sm rounded-4 p-3" style="background: linear-gradient(135deg, #fff1f2 0%, #fce7f3 50%, #f5f3ff 100%); border-left: 4px solid #ec4899;">
                    <div class="d-flex align-items-start gap-2.5">
                        <span style="font-size: 1.8rem; line-height: 1; flex-shrink: 0;">🎂</span>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold" style="color: #be185d; font-size: 0.88rem;">Ulang Tahun Hari Ini! 🎉</span>
                                    <span class="badge rounded-pill" style="background: #fce7f3; color: #be185d; font-size: 0.65rem;">Keluarga SMAN 4</span>
                                </div>
                                <?php if (!empty($guru_ultah_hari_ini)): ?>
                                    <a href="#modalPesanSiswa" data-bs-toggle="modal" class="text-decoration-none extra-small fw-bold" style="color: #8e44ad; font-size: 0.7rem;">
                                        <i class="bi bi-chat-heart-fill me-1"></i>Kirim Ucapan Guru
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex flex-wrap gap-1.5 align-items-center">
                                <?php if (!empty($guru_ultah_hari_ini)): ?>
                                    <?php foreach($guru_ultah_hari_ini as $gu): ?>
                                        <button type="button" 
                                                onclick="ucapanGuruUltah('<?= htmlspecialchars($gu->guru_nip ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($gu->guru_namalengkap ?? ''), ENT_QUOTES) ?>')"
                                                class="btn p-0 border-0 text-start"
                                                title="Klik untuk kirim ucapan">
                                            <span class="badge bg-white text-dark border border-warning-subtle rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1 birthday-pill">
                                                <span>👨‍🏫</span> <?= htmlspecialchars($gu->guru_namalengkap) ?> 
                                                <span class="badge bg-warning bg-opacity-10 text-warning-emphasis rounded-pill" style="font-size:0.65rem;">Guru</span>
                                                <i class="bi bi-chat-dots-fill text-muted ms-1" style="font-size:0.65rem;"></i>
                                            </span>
                                        </button>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php foreach($siswa_ultah_hari_ini as $su): 
                                    $is_me = ($su->nim == $current_nim);
                                    $is_classmate = (!$is_me && !empty($current_rombel_id) && $su->rombel_id == $current_rombel_id);
                                ?>
                                    <?php if ($is_me): ?>
                                        <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1 birthday-pill">
                                            <span>🎂</span> <?= htmlspecialchars($su->nama) ?> 
                                            <span class="badge bg-white text-danger rounded-pill" style="font-size:0.65rem;">Kamu Hari Ini! 🎉</span>
                                        </span>
                                    <?php elseif ($is_classmate): ?>
                                        <span class="badge bg-white text-dark border border-danger border-opacity-50 rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1 birthday-pill">
                                            <span>🎓</span> <span style="color: #be185d;"><?= htmlspecialchars($su->nama) ?></span>
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill" style="font-size:0.65rem;">Teman Sekelas ⭐</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-white text-dark border border-primary-subtle rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1 birthday-pill">
                                            <span>🎓</span> <?= htmlspecialchars($su->nama) ?> 
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size:0.65rem;"><?= htmlspecialchars($su->rombel_nama ?? '') ?></span>
                                        </span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 2. QUICK ACTION HUB (ULTRA-COMPACT 2-COLUMN SIDE-BY-SIDE) -->
        <div class="row g-2 mb-3 reveal" style="animation-delay: 0.1s;">
            <?php if (!empty($active_quizzes)): ?>
            <!-- Ujian Aktif -->
            <div class="col-12 col-md-12">
                <div class="card compact-widget-card shadow-sm h-100 p-2 p-md-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-white text-success rounded-pill fw-bold extra-small px-3 py-1 shadow-sm" style="font-size: 0.65rem;">
                            <i class="bi bi-journal-text me-1"></i> KUIS AKTIF
                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-2 py-1" style="font-size:0.65rem;">
                            <?= count($active_quizzes) ?> Tersedia
                        </span>
                    </div>
                    <div class="d-flex flex-column gap-1 mt-auto">
                        <?php foreach ($active_quizzes as $aq): ?>
                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25 mb-1">
                                <div class="overflow-hidden me-2">
                                    <span class="fw-bold text-white d-block text-truncate mb-1" style="font-size:0.75rem;"><?= htmlspecialchars($aq->judul) ?></span>
                                    <div class="d-flex flex-column gap-0">
                                        <span class="text-white-50 d-block text-truncate" style="font-size:0.65rem;"><i class="bi bi-book me-1"></i><?= htmlspecialchars($aq->nama_mapel) ?> &bull; <?= htmlspecialchars($aq->nama_guru) ?></span>
                                        <span class="text-warning d-block" style="font-size:0.65rem;"><i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($aq->waktu_mulai)) ?> - <?= date('H:i', strtotime($aq->waktu_selesai)) ?></span>
                                    </div>
                                </div>
                                <a href="<?= base_url('home/kerjakan_kuis/' . $aq->id) ?>" class="btn btn-sm btn-light rounded-pill px-3 py-1 fw-bold text-success shadow-sm flex-shrink-0" style="font-size: 0.7rem;">
                                    <i class="bi bi-play-fill"></i> Mulai
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>


        </div>



        <?php if ($kelulusan_info): ?>
            <!-- Kelulusan Graduation Countdown (Class XII) -->
            <div class="mb-3 reveal" style="animation-delay: 0.14s;">
                <div class="card border-0 shadow-sm rounded-4 p-2 px-3 text-white overflow-hidden" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary bg-opacity-25 text-info rounded-pill px-2 py-1 fw-bold extra-small" style="font-size: 0.62rem;">GRADUATION 2026</span>
                            <h6 class="fw-bold outfit text-white mb-0 extra-small">Kelulusan</h6>
                        </div>
                        <?php if (!$kelulusan_info['is_open']): ?>
                            <div class="d-flex gap-2 text-center align-items-center">
                                <div><span class="fw-bold text-warning small mb-0 d-block" id="dash-days">00</span><small class="extra-small text-white-50" style="font-size: 0.55rem;">HARI</small></div>
                                <span class="text-white-50 small">:</span>
                                <div><span class="fw-bold text-warning small mb-0 d-block" id="dash-hours">00</span><small class="extra-small text-white-50" style="font-size: 0.55rem;">JAM</small></div>
                                <span class="text-white-50 small">:</span>
                                <div><span class="fw-bold text-warning small mb-0 d-block" id="dash-mins">00</span><small class="extra-small text-white-50" style="font-size: 0.55rem;">MNT</small></div>
                                <span class="text-white-50 small">:</span>
                                <div><span class="fw-bold text-warning small mb-0 d-block" id="dash-secs">00</span><small class="extra-small text-white-50" style="font-size: 0.55rem;">DET</small></div>
                            </div>
                            <script>
                                function updateDashCountdown() {
                                    const target = new Date("<?= $kelulusan_info['opening_time'] ?>").getTime();
                                    const now = new Date().getTime();
                                    const dist = target - now;
                                    if (dist < 0) { window.location.reload(); return; }
                                    document.getElementById("dash-days").innerText = Math.floor(dist / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
                                    document.getElementById("dash-hours").innerText = Math.floor((dist % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
                                    document.getElementById("dash-mins").innerText = Math.floor((dist % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                                    document.getElementById("dash-secs").innerText = Math.floor((dist % (1000 * 60)) / 1000).toString().padStart(2, '0');
                                }
                                setInterval(updateDashCountdown, 1000);
                                updateDashCountdown();
                            </script>
                        <?php else: ?>
                            <a href="<?= base_url('kelulusan') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-bold extra-small">LIHAT DETAIL</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($siswa_data['status']) && $siswa_data['status'] == 2): ?>
            <!-- Alumni Status Card -->
            <div class="mb-4 reveal">
                <div class="card border-0 shadow-sm rounded-4 p-3" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 extra-small d-block">STATUS ALUMNI</small>
                            <h6 class="fw-bold mb-0 text-white">
                                <?php 
                                    $map = ['kuliah' => 'Kuliah', 'kerja' => 'Bekerja', 'wirausaha' => 'Berwirausaha', 'mencari_kerja' => 'Mencari Kerja', 'lainnya' => 'Lainnya'];
                                    echo $map[$siswa_data['status_alumni'] ?? 'mencari_kerja'] ?? 'Mencari Kerja';
                                ?>
                            </h6>
                        </div>
                        <button class="btn btn-sm btn-light rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalUpdateAlumni" style="font-size:0.75rem;">
                            <i class="bi bi-pencil-square"></i> Perbarui
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php
        $CI =& get_instance();
        $CI->load->model('Web_model');
        $web_profil = $CI->Web_model->get_profil();
        $visi_text = trim((string) ($web_profil->visi ?? ''));
        $misi_text = trim((string) ($web_profil->misi ?? ''));
        if ($visi_text !== '' || $misi_text !== ''):
        ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 reveal" style="background: #ffffff; border-left: 4px solid #2563eb !important; animation-delay: 0.14s;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                        <i class="bi bi-compass-fill"></i>
                    </span>
                    <h6 class="fw-bold mb-0 dash-section-title text-dark">Visi &amp; Misi Sekolah</h6>
                </div>
                <div id="visiMisiPreview" class="small text-secondary" style="line-height: 1.5; max-height: 92px; overflow: hidden; position: relative;">
                    <?php if ($visi_text !== ''): ?>
                        <div class="mb-2">
                            <span class="fw-bold text-primary">Visi:</span>
                            <span class="text-dark"><?= nl2br(htmlspecialchars($visi_text)) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($misi_text !== ''): ?>
                        <div>
                            <span class="fw-bold text-success">Misi:</span>
                            <span><?= nl2br(htmlspecialchars($misi_text)) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" id="btnToggleVisiMisi" class="btn btn-link btn-sm p-0 mt-2 fw-semibold text-decoration-none"
                    onclick="const box=document.getElementById('visiMisiPreview'); const expanded=box.style.maxHeight==='none'; box.style.maxHeight=expanded?'92px':'none'; this.innerHTML=expanded?'Selengkapnya <i class=\'bi bi-chevron-down\'></i>':'Sembunyikan <i class=\'bi bi-chevron-up\'></i>';">
                    Selengkapnya <i class="bi bi-chevron-down"></i>
                </button>
            </div>
        </div>
        <?php endif; ?>

        <!-- 4. LAYANAN MANDIRI (GRID SERVICES) -->
        <div class="mb-4 reveal" style="animation-delay: 0.16s;">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-grid-3x3-gap-fill text-primary me-2 fs-5"></i>
                <h6 class="fw-bold mb-0 dash-section-title">LAYANAN MANDIRI</h6>
            </div>
            <div class="row g-2">
                <?php
                $menus = [
                    ['url' => 'game3d/siswa', 'icon' => 'badge-3d-fill', 'bg' => '#4f46e5', 'label' => 'Game 3D'],
                    ['url' => '#modalPesanSiswa', 'icon' => 'chat-dots-fill', 'bg' => '#8e44ad', 'label' => 'DM Guru'],
                    ['url' => 'karya', 'icon' => 'palette-fill', 'bg' => '#6366f1', 'label' => 'Karya Siswa'],
                    ['url' => 'portfolio', 'icon' => 'person-badge-fill', 'bg' => '#0ea5e9', 'label' => 'Portofolio'],
                    ['url' => '#modalMenuEkskul', 'icon' => 'trophy-fill', 'bg' => '#10b981', 'label' => 'Ekskul'],
                    ['url' => 'kantin', 'icon' => 'shop', 'bg' => '#ff5e57', 'label' => 'Kantin'],
                    ['url' => 'jurnal_harian', 'icon' => 'star-fill', 'bg' => '#f59e0b', 'label' => '7 Kebiasaan'],
                    ['url' => 'jurnal_ramadhan', 'icon' => 'moon-stars', 'bg' => '#32ff7e', 'label' => 'Ekologi'],
                    ['url' => 'surat', 'icon' => 'file-earmark-text', 'bg' => '#18dcff', 'label' => 'Izin'],
                    ['url' => '#modalQRPerpus', 'icon' => 'qr-code-scan', 'bg' => '#7d5fff', 'label' => 'Perpus'],
                    ['url' => 'profile/nilai_siswa', 'icon' => 'graph-up-arrow', 'bg' => '#4b4b4b', 'label' => 'Nilai'],
                    ['url' => 'pelanggaran/laporan_pelanggaran_reward', 'icon' => 'shield-check', 'bg' => '#06b6d4', 'label' => 'Poin'],
                    ['url' => 'absensi_ppp/kalender_siswa', 'icon' => 'calendar-check', 'bg' => '#ff9f43', 'label' => 'PPP'],
                    ['url' => '#modalDaftarReward', 'icon' => 'award-fill', 'bg' => '#f1c40f', 'label' => 'Dft. Reward'],
                    ['url' => '#modalDaftarPelanggaran', 'icon' => 'exclamation-triangle-fill', 'bg' => '#e74c3c', 'label' => 'Dft. Pelanggaran'],
                    ['url' => 'pilketos', 'icon' => 'box-seam-fill', 'bg' => '#ec4899', 'label' => 'Bilik Suara'],
                    ['url' => 'profile', 'icon' => 'person-circle', 'bg' => '#64748b', 'label' => 'Profilku']
                ];
                foreach ($menus as $m): ?>
                    <div class="col-3">
                        <a href="<?= strpos($m['url'], '#') === 0 ? $m['url'] : base_url($m['url'])?>" <?= strpos($m['url'], '#') === 0 ? 'data-bs-toggle="modal"' : '' ?> class="menu-card text-decoration-none text-center d-flex flex-column align-items-center justify-content-center rounded-3 bg-white shadow-sm border hover-shadow-sm transition-all p-2 py-3" style="min-height:85px;" title="<?= $m['label']?>">
                            <div class="menu-icon-box rounded-circle d-flex align-items-center justify-content-center mb-1" style="width: 40px; height: 40px; background: <?= $m['bg']?>15; color: <?= $m['bg']?>;">
                                <i class="bi bi-<?= $m['icon']?> fs-5"></i>
                            </div>
                            <span class="text-dark fw-bold text-truncate w-100 mt-1" style="font-size: 0.65rem;"><?= $m['label'] ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- BERITA TERBARU SEKOLAH -->
        <?php
        $berita_terbaru = $CI->Web_model->get_berita(5);
        if (!empty($berita_terbaru)):
        ?>
        <div class="mb-4 reveal" style="animation-delay: 0.17s;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center">
                    <i class="bi bi-newspaper text-primary me-2 fs-5"></i>
                    <h6 class="fw-bold mb-0 dash-section-title">BERITA TERBARU SEKOLAH</h6>
                </div>
                <a href="<?= base_url('web/berita') ?>" class="small text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
            </div>
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="list-group list-group-flush">
                    <?php foreach ($berita_terbaru as $b):
                        $b_url = base_url('web/berita_detail/' . (!empty($b->slug) ? $b->slug : $b->id));
                        $b_tgl = !empty($b->created_at) ? date('d M Y', strtotime($b->created_at)) : (!empty($b->tanggal) ? date('d M Y', strtotime($b->tanggal)) : '');
                    ?>
                        <a href="<?= $b_url ?>" class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3">
                            <?php if (!empty($b->gambar)): ?>
                                <img src="<?= base_url($b->gambar) ?>" alt="Berita" class="rounded-3 flex-shrink-0 border" style="width: 54px; height: 54px; object-fit: cover;">
                            <?php else: ?>
                                <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-newspaper fs-4"></i>
                                </div>
                            <?php endif; ?>
                            <div class="overflow-hidden flex-grow-1">
                                <div class="fw-bold text-dark small text-truncate"><?= htmlspecialchars($b->judul) ?></div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <?php if (!empty($b->kategori)): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.65rem;"><?= htmlspecialchars($b->kategori) ?></span>
                                    <?php endif; ?>
                                    <?php if ($b_tgl !== ''): ?>
                                        <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-calendar3 me-1"></i><?= $b_tgl ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-muted small flex-shrink-0"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 5. RECENT ACTIVITIES -->
        <div class="row g-3 mb-4 reveal" style="animation-delay: 0.18s;">
            <!-- Aktivitas Terbaru (Poin Reward/Pelanggaran) -->
            <div class="col-12 col-md-12">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark dash-section-title mb-0"><i class="bi bi-lightning-charge text-warning me-2"></i>AKTIVITAS TERBARU</h6>
                    </div>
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
                        <div class="text-center py-4 text-muted extra-small">Belum ada catatan poin aktivitas.</div>
                    <?php else: ?>
                        <div style="max-height: 220px; overflow-y: auto;">
                            <?php foreach (array_slice($acts, 0, 4) as $act): ?>
                                <div class="d-flex align-items-center gap-2 p-2 mb-2 rounded-3 bg-light border border-light-subtle">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background: <?= $act['t'] == 'R' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(244, 63, 94, 0.1)'?>; color: <?= $act['t'] == 'R' ? '#10b981' : '#f43f5e'?>;">
                                        <i class="bi bi-<?= $act['t'] == 'R' ? 'trophy' : 'shield-exclamation'?> small"></i>
                                    </div>
                                    <div class="overflow-hidden me-auto">
                                        <span class="fw-bold extra-small text-dark d-block text-truncate"><?= htmlspecialchars($act['v'])?></span>
                                        <small class="text-muted extra-small"><?= date('d M Y', strtotime($act['d']))?></small>
                                    </div>
                                    <span class="badge <?= $act['t'] == 'R' ? 'bg-success' : 'bg-danger' ?> rounded-pill extra-small">
                                        <?= $act['t'] == 'R' ? '+' : '-' ?><?= $act['p'] ?> Poin
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


    </div>
</div> <!-- End student-mobile-wrapper -->

<!-- SCRIPT LIVE QUIZ JOIN HANDLER -->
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

<!-- MODALS -->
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
                               placeholder="Contoh: Universitas Indonesia - Teknik Informatika" 
                               style="box-shadow: none;" value="<?= $siswa_data['detail_alumni'] ?? '' ?>">
                        <datalist id="list_universitas_siswa"></datalist>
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
                        
                        $this->db->where('nim', $nis);
                        $total_kunjungan = $this->db->count_all_results('perpus_kunjungan');
                    ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?= urlencode($nis) ?>" alt="QR Code" class="img-fluid rounded" style="width: 200px; height: 200px;">
                </div>
                <h5 class="fw-bold outfit text-dark mb-1"><?= isset($siswa_data['nama']) ? htmlspecialchars($siswa_data['nama']) : 'Siswa' ?></h5>
                <p class="text-muted small mb-3 fw-bold" style="letter-spacing: 2px;"><?= htmlspecialchars($nis) ?></p>
                
                <div class="d-inline-block bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill fw-bold" style="font-size: 0.9rem;">
                    <i class="bi bi-award-fill text-warning me-2"></i>Total Kunjungan: <?= $total_kunjungan ?> Kali
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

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
                                <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px;">
                                    <i class="bi bi-qr-code-scan fs-4"></i>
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
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px;">
                                    <i class="bi bi-clipboard-check fs-4"></i>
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
                                <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px;">
                                    <i class="bi bi-star-fill fs-4"></i>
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

<!-- Modal Daftar Reward -->
<div class="modal fade" id="modalDaftarReward" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%); color: white;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-award-fill me-2"></i> Daftar Reward</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:50px;">#</th>
                                <th>Nama Reward</th>
                                <th class="text-center" style="width:80px;">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($master_reward)): $no=1; foreach($master_reward as $mr): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($mr->reward_nama) ?></td>
                                <td class="text-center"><span class="badge bg-success rounded-pill">+<?= $mr->reward_point ?></span></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Data reward tidak tersedia.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light pt-0">
                <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Daftar Pelanggaran -->
<div class="modal fade" id="modalDaftarPelanggaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-exclamation-triangle-fill me-2"></i> Daftar Pelanggaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:50px;">#</th>
                                <th>Nama Pelanggaran</th>
                                <th class="text-center" style="width:80px;">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($master_pelanggaran)): $no=1; foreach($master_pelanggaran as $mp): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($mp->pelanggaran_nama) ?></td>
                                <td class="text-center"><span class="badge bg-danger rounded-pill">-<?= !empty($mp->pelanggaran_point) ? $mp->pelanggaran_point : (!empty($mp->point_1) ? $mp->point_1 : 0) ?></span></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Data pelanggaran tidak tersedia.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light pt-0">
                <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Security Notice Awal -->
<?php if ($is_default_password || $is_incomplete_profile): ?>
<div class="modal fade" id="modalSecurityAwal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);">
            <div class="modal-body p-4 text-center">
                <?php if ($is_default_password && $is_incomplete_profile): ?>
                    <i class="bi bi-exclamation-triangle-fill text-danger mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark mb-2">Perhatian Akun!</h5>
                    <p class="text-dark opacity-75 mb-4 text-sm">Password Anda masih default dan <strong>Data Profil (Tanggal Lahir, Alamat, No HP Orang Tua) belum lengkap</strong>. Mohon segera perbarui di menu Profil.</p>
                <?php elseif ($is_default_password): ?>
                    <i class="bi bi-shield-lock-fill text-danger mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark mb-2">Perhatian Keamanan!</h5>
                    <p class="text-dark opacity-75 mb-4 text-sm">Password Anda masih default. Demi keamanan akun Anda, segera ganti password di menu Profil.</p>
                <?php elseif ($is_incomplete_profile): ?>
                    <i class="bi bi-person-vcard-fill text-danger mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark mb-2">Lengkapi Biodata Anda!</h5>
                    <p class="text-dark opacity-75 mb-4 text-sm">Data penting seperti <strong>Tanggal Lahir, Alamat, atau No HP Orang Tua</strong> belum diisi. Mohon segera lengkapi di menu Profil untuk keperluan pendataan wali kelas.</p>
                <?php endif; ?>
                
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">Nanti Saja</button>
                    <a href="<?= base_url('profile')?>" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">Ke Menu Profil</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Pengumuman Awal -->
<?php if (!empty($pengumuman_list)): ?>
<div class="modal fade" id="modalPengumumanAwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-megaphone-fill text-primary me-2"></i> Pengumuman Terbaru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($pengumuman_list as $p): ?>
                        <div class="p-3 rounded-4 bg-light border border-light-subtle">
                            <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($p['judul'])?></h6>
                            <small class="text-primary d-block mb-2" style="font-size: 0.7rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($p['created_at']))?></small>
                            <div class="text-secondary small" style="font-size: 0.85rem;"><?= strip_tags($p['isi'])?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 pb-4 px-4">
                <button type="button" class="btn btn-primary rounded-pill w-100 fw-bold shadow-sm" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (!sessionStorage.getItem('dashboard_modals_shown')) {
        sessionStorage.setItem('dashboard_modals_shown', 'true');
        
        let securityModalEl = document.getElementById('modalSecurityAwal');
        let pengumumanModalEl = document.getElementById('modalPengumumanAwal');
        
        if (securityModalEl) {
            let securityModal = new bootstrap.Modal(securityModalEl);
            securityModal.show();
            
            if (pengumumanModalEl) {
                securityModalEl.addEventListener('hidden.bs.modal', function () {
                    let pengumumanModal = new bootstrap.Modal(pengumumanModalEl);
                    pengumumanModal.show();
                });
            }
        } else if (pengumumanModalEl) {
            let pengumumanModal = new bootstrap.Modal(pengumumanModalEl);
            pengumumanModal.show();
        }
    }
});

function ucapanGuruUltah(nip, nama) {
    const modalEl = document.getElementById('modalPesanSiswa');
    if (!modalEl) return;
    
    // Switch ke tab Tulis Pesan Baru jika sedang di tab riwayat
    const tabBtn = document.getElementById('pills-kirim-tab');
    if (tabBtn) {
        bootstrap.Tab.getOrCreateInstance(tabBtn).show();
    }
    
    const select = modalEl.querySelector('select[name="penerima_nip"]');
    const textarea = modalEl.querySelector('textarea[name="isi_pesan"]');
    
    if (select && nip) {
        let exists = false;
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === nip) {
                exists = true;
                break;
            }
        }
        if (!exists) {
            const newOpt = new Option(nama, nip, true, true);
            select.add(newOpt);
        }
        select.value = nip;
    }
    if (textarea) {
        textarea.value = `Selamat ulang tahun Bapak/Ibu ${nama}! Semoga senantiasa diberikan kesehatan, umur panjang, keberkahan, dan kemudahan dalam membimbing kami. Aamiin 🎂🎉`;
    }
    
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
}
</script>

<?php $this->load->view('dashboard/modal_pesan_siswa'); ?>
