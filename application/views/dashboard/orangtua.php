<!-- ================= ORANG TUA VIEW ================= -->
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
        padding-top: 5rem !important;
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
            Orang Tua dari <?= isset($siswa_data['nama']) ? htmlspecialchars($siswa_data['nama']) : 'Siswa'?> - <?= isset($siswa_data['rombel_nama']) ? htmlspecialchars($siswa_data['rombel_nama']) : 'Kelas'?>
        </p>
        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
            <div class="role-badge shadow-sm">
                <?php if (isset($siswa_data['status']) && $siswa_data['status'] == 2): ?>
                    <i class="bi bi-mortarboard-fill text-warning me-1"></i> Alumni SAS-TI
                <?php else: ?>
                    <i class="bi bi-shield-check text-info me-1"></i> Siswa Aktif
                <?php endif; ?>
            </div>
            
            <?php if (isset($siblings) && count($siblings) > 1): ?>
            <div class="dropdown">
                <button class="btn btn-sm btn-light rounded-pill px-3 fw-bold dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.75rem; color: #1e293b;">
                    <i class="bi bi-people-fill me-1 text-primary"></i> Ganti Anak
                </button>
                <ul class="dropdown-menu border-0 shadow-lg rounded-4">
                    <?php foreach ($siblings as $sib): ?>
                        <li>
                            <a class="dropdown-item py-2 fw-bold <?= ($sib['nim'] == $siswa_data['nim']) ? 'active bg-primary text-white' : '' ?>" href="<?= base_url('home/switch_child/'.$sib['nim']) ?>">
                                <?= htmlspecialchars($sib['nama']) ?> 
                                <small class="d-block <?= ($sib['nim'] == $siswa_data['nim']) ? 'text-white-50' : 'text-muted' ?>"><?= htmlspecialchars($sib['rombel_nama']) ?></small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

    </div>
    <div class="container-fluid px-3 pt-3">

        <!-- 3. CONDITIONAL SPECIAL WIDGETS (Exam, Graduation, Alumni, Pemetaan) -->

        <?php if ($kelulusan_info): ?>
            <!-- Kelulusan Graduation Countdown (Class XII) -->
            <div class="mb-3 reveal" style="animation-delay: 0.14s;">
                <div class="card border-0 shadow-sm rounded-4 p-2 px-3 text-white overflow-hidden" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary bg-opacity-25 text-info rounded-pill px-2 py-1 fw-bold extra-small" style="font-size: 0.62rem;">GRADUATION 2025</span>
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



        <!-- 4. MENU LAYANAN PENGAMATAN ORANG TUA (GRID SERVICES) -->
        <div class="mb-4 reveal" style="animation-delay: 0.16s;">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-grid-3x3-gap-fill text-primary me-2 fs-5"></i>
                <h6 class="fw-bold mb-0 dash-section-title">PEMANTAUAN ANAK</h6>
            </div>
            <div class="row g-2">
                <?php
                $menus = [
                    ['url' => 'profile/nilai_siswa', 'icon' => 'graph-up-arrow', 'bg' => '#10b981', 'label' => 'Nilai & Rapor'],
                    ['url' => 'profile/detail_absen', 'icon' => 'calendar-check', 'bg' => '#3b82f6', 'label' => 'Absensi'],
                    ['url' => 'pelanggaran/laporan_pelanggaran_reward', 'icon' => 'shield-check', 'bg' => '#f59e0b', 'label' => 'Poin & Etika'],
                    ['url' => 'portfolio', 'icon' => 'person-badge-fill', 'bg' => '#8b5cf6', 'label' => 'Portofolio'],
                    ['url' => 'ekskul/riwayat_absensi', 'icon' => 'trophy-fill', 'bg' => '#06b6d4', 'label' => 'Ekskul'],
                    ['url' => 'kantin', 'icon' => 'shop', 'bg' => '#ff5e57', 'label' => 'Jajan Kantin'],
                ];
                foreach ($menus as $m): ?>
                    <div class="col-4 col-md-2">
                        <a href="<?= base_url($m['url'])?>" class="menu-card text-decoration-none text-center d-block p-2 rounded-3 bg-white shadow-sm border hover-shadow-sm transition-all h-100 d-flex flex-column justify-content-center" style="min-height:75px;">
                            <div class="menu-icon-box mx-auto mb-1 rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: <?= $m['bg']?>15; color: <?= $m['bg']?>;">
                                <i class="bi bi-<?= $m['icon']?> fs-5"></i>
                            </div>
                            <span class="d-block text-dark fw-bold mt-2" style="font-size: 0.65rem; line-height: 1.1; word-wrap: break-word;">
                                <?= $m['label']?>
                            </span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 5. ANNOUNCEMENTS & RECENT ACTIVITIES (2 COLUMNS) -->
        <div class="row g-3 mb-4 reveal" style="animation-delay: 0.18s;">
            <!-- Pengumuman Terbaru -->
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark dash-section-title mb-0 text-truncate" style="font-size: 0.8rem;"><i class="bi bi-megaphone text-primary me-2"></i>PENGUMUMAN</h6>
                    </div>
                    <?php if (empty($pengumuman_list)): ?>
                        <div class="text-center py-4 text-muted extra-small">Tidak ada pengumuman baru.</div>
                    <?php else: ?>
                        <div class="pengumuman-scroll" style="max-height: 220px; overflow-y: auto;">
                            <?php foreach ($pengumuman_list as $p): ?>
                                <div class="p-2 mb-2 rounded-3 bg-light cursor-pointer border border-light-subtle" onclick="showAnnounceModal(<?= htmlspecialchars(json_encode($p))?>)">
                                    <h6 class="fw-bold text-dark mb-1 small text-truncate"><?= htmlspecialchars($p['judul'])?></h6>
                                    <div class="text-muted extra-small text-truncate mb-1"><?= strip_tags($p['isi'])?></div>
                                    <small class="text-muted opacity-50 extra-small"><?= date('d M Y', strtotime($p['created_at']))?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Aktivitas Terbaru (Poin Reward/Pelanggaran) -->
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark dash-section-title mb-0 text-truncate" style="font-size: 0.8rem;"><i class="bi bi-lightning-charge text-warning me-2"></i>AKTIVITAS PENTING</h6>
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

