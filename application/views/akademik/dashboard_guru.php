<style>
    .action-group {
        display: flex;
        gap: 4px;
        justify-content: center;
        flex-wrap: nowrap;
    }
    .btn-action-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: 0.2s;
        border: none;
        text-decoration: none;
    }
    .btn-action-sm:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
        color: white;
    }
    .badge-new {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ef4444;
        color: white;
        font-size: 0.55rem;
        padding: 2px 5px;
        border-radius: 50px;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 0 0 10px rgba(239, 68, 68, 0.4);
        border: 2px solid white;
    }
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<!-- MOBILE LAYOUT -->
<div class="d-block d-md-none" style="background-color: #f8f9fa; min-height: 100vh; padding-bottom: 80px; margin-top: -15px;">
    <!-- Dark Header Area -->
    <div style="background-color: #1c2331; padding: 30px 20px 60px 20px; text-align: center; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px;">
        <div class="position-relative d-inline-block mt-3">
            <?php 
                $CI =& get_instance();
                $CI->load->model('Guru_model');
                $guru_data = $CI->Guru_model->get_guru_by_nip($this->session->userdata('username'));
                
                $foto_user = (!empty($guru_data['foto'])) ? $guru_data['foto'] : $this->session->userdata('foto');
                $foto_path_user = FCPATH . 'assets/foto_guru/' . $foto_user;
                if (empty($foto_user) || !file_exists($foto_path_user)) {
                    $foto_user = 'default.jpg';
                }
                
                $informasi_guru = "Guru / Wali Kelas";
                if (!empty($jadwal_guru)) {
                    $mapel_unik = [];
                    foreach ($jadwal_guru as $j) {
                        if (!in_array($j->nama_mapel, $mapel_unik)) {
                            $mapel_unik[] = $j->nama_mapel;
                        }
                    }
                    $informasi_guru = "Guru " . implode(' & ', array_slice($mapel_unik, 0, 2));
                }
            ?>
            <img src="<?= base_url('assets/foto_guru/' . $foto_user) ?>" class="rounded-circle border border-4 border-white shadow-sm" style="width: 90px; height: 90px; object-fit: cover; background: white;" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($this->session->userdata('nama') ?? $this->session->userdata('username')) ?>&background=random';">
            <div class="position-absolute bg-success rounded-circle border border-2 border-white" style="width: 16px; height: 16px; bottom: 5px; right: 5px;"></div>
        </div>
        <h4 class="text-white fw-bold mt-3 mb-1"><?= htmlspecialchars($this->session->userdata('nama') ?? $this->session->userdata('username')) ?></h4>
        <div class="text-white-50 small mb-2"><?= htmlspecialchars($informasi_guru) ?></div>
        <div class="badge rounded-pill" style="background-color: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); font-weight: normal; padding: 6px 15px;"><i class="bi bi-shield-check me-1"></i> <?= ucfirst($this->session->userdata('level')) ?></div>
    </div>

    <!-- Container for overlapping content -->
    <div class="container-fluid px-3" style="margin-top: -30px;">
        
        <!-- Pencarian Cepat Siswa (Mimicking the Belum Presensi Card) -->
        <div class="card border-0 shadow mb-4" style="border-radius: 16px; border-left: 6px solid #ef4444 !important; overflow: visible;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; flex-shrink: 0;">
                        <i class="bi bi-search fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Pencarian Cepat Siswa!</h6>
                        <div class="text-muted" style="font-size: 0.8rem; line-height: 1.3;">Ketik nama atau NIS untuk melakukan aksi (Reward, Kasus, Izin).</div>
                    </div>
                </div>
                <!-- Search input for mobile -->
                <div class="position-relative d-flex align-items-center">
                    <input type="text" id="quickSearchStudentMobile" class="form-control bg-light border-0 shadow-none" style="border-radius: 8px; padding-right: 40px; height: 45px;" placeholder="Ketik nama/NIS..." autocomplete="off">
                    <button type="button" id="btnClearSearchMobile" class="btn btn-link text-muted position-absolute end-0 text-decoration-none" style="display: none; z-index: 10;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <!-- Search Results Dropdown Mobile -->
                    <div id="quickSearchResultsMobile" class="list-group position-absolute w-100 shadow-lg" style="z-index: 1000; display: none; max-height: 250px; overflow-y: auto; top: 100%; border-radius: 8px; margin-top: 5px;"></div>
                </div>

                <!-- Quick Actions Container Mobile -->
                <div id="quickActionsContainerMobile" class="mt-3 pt-3 border-top" style="display: none;">
                    <div class="d-flex align-items-center mb-3">
                        <img id="qa-student-photo-mobile" src="" alt="Foto" class="rounded-circle me-3 border" style="width: 45px; height: 45px; object-fit: cover; cursor: pointer;">
                        <div>
                            <h6 id="qa-student-name-mobile" class="fw-bold mb-0 text-dark" style="font-size: 0.95rem;">Nama Siswa</h6>
                            <small id="qa-student-kelas-mobile" class="text-muted">Kelas</small>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2">
                        <a id="qa-btn-reward-mobile" href="javascript:void(0)" class="btn btn-sm btn-success rounded-pill px-3 py-1">
                            <i class="bi bi-trophy me-1"></i> Reward
                        </a>
                        <a id="qa-btn-pelanggaran-mobile" href="javascript:void(0)" class="btn btn-sm btn-danger rounded-pill px-3 py-1">
                            <i class="bi bi-exclamation-triangle me-1"></i> Kasus
                        </a>
                        <a id="qa-btn-surat-input-mobile" href="javascript:void(0)" class="btn btn-sm btn-warning rounded-pill px-3 py-1 text-dark">
                            <i class="bi bi-pencil-square me-1"></i> Izin
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- RESET REQUESTS ALERT (MOBILE) -->
        <?php $this->load->view('dashboard/reset_requests_alert'); ?>

        <!-- PPP NOTIFICATION (MOBILE) -->
        <div id="ppp-notification-container-mobile">
            <?php 
            $ppp_belum_isi = [];
            $saya_belum_isi = false;
            $saya_jadwal_id = null;
            $current_nama = $this->session->userdata('nama') ?? '';
            $current_nip = $this->session->userdata('username') ?? '';

            if(isset($petugas_ppp_hari_ini)) {
                foreach($petugas_ppp_hari_ini as $ppp) {
                    if($ppp->sudah_input_jurnal == 0 || $ppp->sudah_input_absen == 0) {
                        $ppp_belum_isi[] = $ppp;
                        if (!empty($current_nip) && isset($ppp->guru_nip) && $ppp->guru_nip == $current_nip) {
                            $saya_belum_isi = true;
                            $saya_jadwal_id = $ppp->jadwal_id;
                        } elseif (!empty($guru_data) && isset($guru_data['guru_id']) && isset($ppp->guru_id) && $ppp->guru_id == $guru_data['guru_id']) {
                            $saya_belum_isi = true;
                            $saya_jadwal_id = $ppp->jadwal_id;
                        } elseif (!empty($current_nama) && stripos($ppp->guru_namalengkap, $current_nama) !== false) {
                            $saya_belum_isi = true;
                            $saya_jadwal_id = $ppp->jadwal_id;
                        }
                    }
                }
            }
            ?>
            <?php if (!empty($ppp_belum_isi)): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" style="background: linear-gradient(to right, #fffbeb, #fef3c7); border-left: 5px solid #f59e0b !important;">
                <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 45px; height: 45px;">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                        <h6 class="fw-bold text-dark mb-0">Pengingat Jurnal & Absensi PPP (Hari Ini: <?= isset($hari_ini_nama) ? $hari_ini_nama : '' ?>)</h6>
                        <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 shadow-xs">
                            <i class="bi bi-arrow-right-circle-fill me-1"></i> Buka PPP
                        </a>
                    </div>
                    <p class="text-dark opacity-75 small mb-0">Terdapat <?= count($ppp_belum_isi) ?> petugas PPP yang belum mengisi jurnal/absensi hari ini:
                        <?php 
                        $nama_guru_belum = array_map(function($g) {
                            $nama = explode(' ', trim($g->guru_namalengkap))[0];
                            return "<strong>{$nama}</strong> ({$g->rombel_nama})";
                        }, $ppp_belum_isi);
                        echo implode(', ', $nama_guru_belum);
                        ?>.
                    </p>
                    <?php if ($saya_belum_isi): ?>
                    <div class="mt-2 pt-2 border-top border-warning border-opacity-25 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="small fw-bold text-danger">
                            <i class="bi bi-bell-fill me-1"></i> Anda tercatat sebagai petugas PPP hari ini dan belum mengisi!
                        </div>
                        <a href="<?= $saya_jadwal_id ? base_url('absensi_ppp/kelola/' . $saya_jadwal_id) : base_url('absensi_ppp') ?>" class="btn btn-sm btn-danger text-white fw-bold rounded-pill px-3 shadow-sm">
                            <i class="bi bi-pencil-square me-1"></i> Isi Sekarang
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- PENCAPAIAN ANDA (Stats Row) -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-1 mt-2">
            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-trophy text-warning me-2"></i> PENCAPAIAN ANDA</div>
            <div class="text-muted" style="font-size: 0.75rem;">Bulan <?= date('F') ?></div>
        </div>
        
        <!-- Using the dark card style for Stats -->
        <div class="card border-0 shadow-sm mb-4" style="background-color: #283046; border-radius: 20px; color: white;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <!-- Pure CSS Circular Progress -->
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: conic-gradient(#f59e0b <?= $ppp_score ?? 0 ?>%, #3f4d67 0); position: relative;">
                            <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; background-color: #283046 !important;">
                                <span class="fw-bold fs-5 text-white"><?= $ppp_score ?? 0 ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="text-white-50" style="font-size: 0.65rem; font-weight: bold; letter-spacing: 1px;">KEDISIPLINAN INPUT PPP</div>
                        <h5 class="fw-bold text-warning mb-0" style="font-size: 1.1rem;"><?= $ppp_label ?? 'BELUM ADA DATA' ?></h5>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <div class="badge rounded-pill px-2 py-2 d-flex align-items-center" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);">
                        <i class="bi bi-check-circle text-success me-1"></i> <?= $ppp_actual ?? 0 ?> / <?= $ppp_target ?? 0 ?> Sesi Absen PPP
                    </div>
                    <div class="badge rounded-pill px-2 py-2 d-flex align-items-center" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);">
                        <i class="bi bi-calendar text-warning me-1"></i> <?= count($jadwal_guru ?? []) ?> Total Jadwal
                    </div>
                </div>
            </div>
        </div>

        <!-- LAYANAN MANDIRI (Menu Grid) -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-1 mt-2">
            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-grid text-secondary me-2"></i> LAYANAN GURU</div>
        </div>
        
        <div class="row g-3 mb-4 px-1">
            <!-- Mapel -->
            <div class="col-3">
                <a href="<?= base_url('akademik') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-book fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Mapel</span>
                    </div>
                </a>
            </div>
            
            <!-- Materi -->
            <div class="col-3">
                <a href="<?= base_url('akademik/semua_materi') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-journal-text fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Materi</span>
                    </div>
                </a>
            </div>

            <!-- Kuis -->
            <div class="col-3">
                <a href="<?= base_url('akademik/semua_kuis') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-controller fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Kuis</span>
                    </div>
                </a>
            </div>

            <!-- Nilai -->
            <div class="col-3">
                <a href="<?= base_url('nilai') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-pencil-square fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Nilai</span>
                    </div>
                </a>
            </div>

            <!-- Rekap Reward -->
            <div class="col-3">
                <a href="<?= base_url('reward') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-star fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Rekap Reward</span>
                    </div>
                </a>
            </div>

            <!-- Rekap Funisment -->
            <div class="col-3">
                <a href="<?= base_url('pelanggaran') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Rekap Funisment</span>
                    </div>
                </a>
            </div>

            <!-- Absensi PPP -->
            <div class="col-3">
                <a href="<?= base_url('absensi_ppp') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i class="bi bi-sun fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.65rem;">Absensi PPP</span>
                    </div>
                </a>
            </div>
            
            <?php 
            $CI =& get_instance();
            $CI->load->model('Guru_model');
            $guru_wk = $CI->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            $is_walikelas_mobile = false;
            if ($guru_wk) {
                $CI->db->where('walikelas_id', $guru_wk['guru_id']);
                $CI->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
                $CI->db->where('tbl_tahunajaran.status', 'Aktif');
                $is_walikelas_mobile = $CI->db->get('tbl_rombel')->num_rows() > 0;
            }
            ?>
            
            <?php if ($is_walikelas_mobile): ?>
                <div class="col-3">
                    <a href="<?= base_url('walikelas') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                        <div class="card-body p-2 d-flex flex-column align-items-center justify-content-center">
                            <div class="bg-dark bg-opacity-10 text-dark rounded-4 d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                <i class="bi bi-person-badge fs-4"></i>
                            </div>
                            <span class="text-dark fw-bold" style="font-size: 0.65rem;">Wali Kelas</span>
                        </div>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- JADWAL MENGAJAR -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-1 mt-2">
            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-folder2-open text-secondary me-2"></i> JADWAL MENGAJAR</div>
        </div>
        
        <?php if (!empty($jadwal_guru)): ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 border-bottom-0">Jadwal & Kelas</th>
                                <th class="text-center pe-3 border-bottom-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwal_guru as $j): ?>
                                <?php 
                                $is_ppp = (strtolower(trim($j->nama_mapel)) == 'ppp' || strpos(strtolower($j->nama_mapel), 'pembiasaan positif') !== false);
                                $is_keputrian = (strtolower(trim($j->nama_mapel)) == 'keputrian');
                                $url_absen = base_url('akademik/proses_absen/' . $j->id);
                                if ($is_ppp) $url_absen = base_url('absensi_ppp/kelola/' . $j->id);
                                if ($is_keputrian) $url_absen = base_url('absensi_keputrian/kelola/' . $j->id);
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-primary mb-1" style="font-size: 0.95rem;"><?= htmlspecialchars($j->nama_mapel) ?></div>
                                        <div class="text-dark fw-bold mb-1"><i class="bi bi-geo-alt text-secondary me-1"></i>Kelas <?= htmlspecialchars($j->rombel_nama) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <span class="badge bg-secondary rounded-pill me-1"><?= htmlspecialchars($j->hari) ?></span> 
                                            <i class="bi bi-clock me-1"></i><?= htmlspecialchars($j->jam_mulai) ?>
                                        </div>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary rounded-pill shadow-sm px-3" type="button" data-bs-toggle="dropdown">
                                                Aksi <i class="bi bi-chevron-down ms-1"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4" style="font-size: 0.85rem;">
                                                <li><a class="dropdown-item py-2" href="<?= $url_absen ?>"><i class="bi bi-qr-code-scan text-danger me-2"></i> Absen <?= ($is_ppp || $is_keputrian) ? '& Jurnal' : '' ?></a></li>
                                                <?php if(!$is_ppp): ?>
                                                <li><a class="dropdown-item py-2" href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"><i class="bi bi-star-fill text-primary me-2"></i> Nilai</a></li>
                                                <li><a class="dropdown-item py-2" href="<?= base_url('akademik/materi/' . $j->id) ?>"><i class="bi bi-journal-bookmark text-success me-2"></i> Materi</a></li>
                                                <li><a class="dropdown-item py-2" href="<?= base_url('akademik/kuis/' . $j->id) ?>"><i class="bi bi-lightning-fill text-warning me-2"></i> Kuis</a></li>
                                                <li><a class="dropdown-item py-2" href="<?= base_url('akademik/kelompok/' . $j->id) ?>"><i class="bi bi-people-fill text-info me-2"></i> Kelompok <span class="badge bg-danger ms-1">NEW</span></a></li>
                                                <?php endif; ?>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li><a class="dropdown-item py-2" href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>"><i class="bi bi-search text-secondary me-2"></i> Detail Kelas Lengkap</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-body text-center p-4">
                    <div class="text-muted mb-2"><i class="bi bi-calendar-x fs-1"></i></div>
                    <h6 class="fw-bold">Belum ada jadwal mengajar.</h6>
                </div>
            </div>
        <?php endif; ?>

        <!-- TUGAS KO-KURIKULER MOBILE -->
        <?php if (!empty($kokurikuler_tugas)): ?>
        <div class="d-flex justify-content-between align-items-center mb-3 px-1 mt-2">
            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-compass text-secondary me-2"></i> TUGAS KO-KURIKULER</div>
        </div>
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 border-bottom-0">Kelas & Peran</th>
                            <th class="text-center pe-3 border-bottom-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kokurikuler_tugas as $kt): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">Kelas <?= htmlspecialchars($kt->rombel_nama) ?></div>
                                    <div>
                                        <?php if ($kt->peran == 'koordinator'): ?>
                                        <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1" style="font-size: 0.65rem; color: #4f46e5; background: rgba(79, 70, 229, 0.1);">
                                            <i class="bi bi-shield-shaded me-1"></i> Koordinator
                                        </span>
                                        <?php else: ?>
                                        <span class="badge bg-teal-subtle text-teal rounded-pill px-2 py-1" style="font-size: 0.65rem; color: #0d9488; background: rgba(13, 148, 136, 0.1);">
                                            <i class="bi bi-people-fill me-1"></i> Fasilitator
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-center pe-3">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-info text-white rounded-pill shadow-sm px-3" type="button" style="background-color: var(--p-info); border: none;" data-bs-toggle="dropdown">
                                            Kelola <i class="bi bi-chevron-down ms-1"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4" style="font-size: 0.85rem;">
                                            <li><a class="dropdown-item py-2" href="<?= base_url('kokurikuler/input_nilai/' . $kt->rombel_id) ?>"><i class="bi bi-pencil-square text-primary me-2"></i> Input Nilai</a></li>
                                            <li><a class="dropdown-item py-2" href="<?= base_url('kokurikuler/proses_absen/' . $kt->rombel_id) ?>"><i class="bi bi-person-check-fill text-success me-2"></i> Input Presensi</a></li>
                                            <li><a class="dropdown-item py-2" href="<?= base_url('kokurikuler/jurnal/' . $kt->rombel_id) ?>"><i class="bi bi-journal-text text-info me-2"></i> Jurnal Kelas</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item py-2" href="<?= base_url('kokurikuler/rekap_absen/' . $kt->rombel_id) ?>"><i class="bi bi-table text-warning me-2"></i> Rekap Presensi</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- DEMOGRAFI SISWA -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-1 mt-4">
            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-pie-chart-fill text-info me-2"></i> DEMOGRAFI SISWA PER KELAS</div>
        </div>
        
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
            <div class="card-body p-0">
                <?php 
                    // Proses data demografi
                    $demo_mobile = [];
                    if (!empty($demografi_siswa)) {
                        foreach ($demografi_siswa as $d) {
                            $kelas = $d->rombel_nama;
                            $jk = strtolower(trim($d->jenis_kelamin));
                            if (!isset($demo_mobile[$kelas])) {
                                $demo_mobile[$kelas] = ['l' => 0, 'p' => 0, 'total' => 0];
                            }
                            if ($jk === 'l' || strpos($jk, 'laki') !== false) {
                                $demo_mobile[$kelas]['l'] += $d->jumlah;
                            } else if ($jk === 'p' || strpos($jk, 'perempuan') !== false) {
                                $demo_mobile[$kelas]['p'] += $d->jumlah;
                            } else {
                                $demo_mobile[$kelas]['p'] += 0;
                            }
                            $demo_mobile[$kelas]['total'] += $d->jumlah;
                        }
                    }
                ?>
                <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                    <table class="table table-hover text-center align-middle mb-0" style="font-size: 0.75rem;">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr class="text-nowrap border-bottom">
                                <th class="align-middle text-start ps-3" style="width: 40%;">Kelas</th>
                                <th class="text-primary" style="width: 20%;">L</th>
                                <th class="text-danger" style="width: 20%;">P</th>
                                <th class="bg-primary text-white" style="width: 20%;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($demo_mobile)): ?>
                                <?php 
                                    $grand_l = 0; $grand_p = 0; $grand_total = 0;
                                    foreach ($demo_mobile as $k => $v): 
                                        $grand_l += $v['l'];
                                        $grand_p += $v['p'];
                                        $grand_total += $v['total'];
                                ?>
                                    <tr class="border-bottom">
                                        <td class="fw-bold text-start ps-3"><?= htmlspecialchars($k) ?></td>
                                        <td><?= $v['l'] ?></td>
                                        <td><?= $v['p'] ?></td>
                                        <td class="fw-bold bg-light text-primary"><?= $v['total'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-active fw-bold border-0">
                                    <td class="text-start ps-3">Total</td>
                                    <td class="text-primary"><?= $grand_l ?></td>
                                    <td class="text-danger"><?= $grand_p ?></td>
                                    <td class="text-dark bg-light border-0"><?= $grand_total ?></td>
                                </tr>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Data tidak tersedia.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="pengguna-body d-none d-md-block">
    <!-- Header Section -->
    <?php
    $this->load->view('components/header', [
        'title' => 'Dashboard Guru',
        'subtitle' => 'Selamat datang, ' . htmlspecialchars($this->session->userdata('nama') ?? $this->session->userdata('username')) . '! Berikut adalah ringkasan informasi sekolah.'
    ]);
    ?>

    <!-- RESET REQUESTS ALERT -->
    <?php $this->load->view('dashboard/reset_requests_alert'); ?>

    <!-- PPP NOTIFICATION (DESKTOP) -->
    <div id="ppp-notification-container">
        <?php 
        $ppp_belum_isi_desktop = [];
        $saya_belum_isi_desktop = false;
        $saya_jadwal_id_desktop = null;
        $current_nama_desk = $this->session->userdata('nama') ?? '';
        $current_nip_desk = $this->session->userdata('username') ?? '';

        if(isset($petugas_ppp_hari_ini)) {
            foreach($petugas_ppp_hari_ini as $ppp) {
                if($ppp->sudah_input_jurnal == 0 || $ppp->sudah_input_absen == 0) {
                    $ppp_belum_isi_desktop[] = $ppp;
                    if (!empty($current_nip_desk) && isset($ppp->guru_nip) && $ppp->guru_nip == $current_nip_desk) {
                        $saya_belum_isi_desktop = true;
                        $saya_jadwal_id_desktop = $ppp->jadwal_id;
                    } elseif (!empty($current_nama_desk) && stripos($ppp->guru_namalengkap, $current_nama_desk) !== false) {
                        $saya_belum_isi_desktop = true;
                        $saya_jadwal_id_desktop = $ppp->jadwal_id;
                    }
                }
            }
        }
        ?>
        <?php if (!empty($ppp_belum_isi_desktop)): ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" style="background: linear-gradient(to right, #fffbeb, #fef3c7); border-left: 5px solid #f59e0b !important;">
            <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 45px; height: 45px;">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                    <h6 class="fw-bold text-dark mb-0">Pengingat Jurnal & Absensi PPP (Hari Ini: <?= isset($hari_ini_nama) ? $hari_ini_nama : '' ?>)</h6>
                    <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 shadow-xs">
                        <i class="bi bi-arrow-right-circle-fill me-1"></i> Buka PPP
                    </a>
                </div>
                <p class="text-dark opacity-75 small mb-0">Terdapat <?= count($ppp_belum_isi_desktop) ?> petugas PPP yang belum mengisi jurnal/absensi hari ini:
                    <?php 
                    $nama_guru_belum = array_map(function($g) {
                        $nama = explode(' ', trim($g->guru_namalengkap))[0];
                        return "<strong>{$nama}</strong> ({$g->rombel_nama})";
                    }, $ppp_belum_isi_desktop);
                    echo implode(', ', $nama_guru_belum);
                    ?>.
                </p>
                <?php if ($saya_belum_isi_desktop): ?>
                <div class="mt-2 pt-2 border-top border-warning border-opacity-25 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="small fw-bold text-danger">
                        <i class="bi bi-bell-fill me-1"></i> Anda tercatat sebagai petugas PPP hari ini dan belum mengisi!
                    </div>
                    <a href="<?= $saya_jadwal_id_desktop ? base_url('absensi_ppp/kelola/' . $saya_jadwal_id_desktop) : base_url('absensi_ppp') ?>" class="btn btn-sm btn-danger text-white fw-bold rounded-pill px-3 shadow-sm">
                        <i class="bi bi-pencil-square me-1"></i> Isi Sekarang
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Stats Row (Desktop) -->
    <div class="row g-3 mb-3 d-none d-md-flex">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #198754 !important; cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'" data-bs-toggle="modal" data-bs-target="#modal-reward">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3 d-flex justify-content-center align-items-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-trophy-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Total Data Reward</h6>
                        <h4 class="fw-bold mb-0"><?= number_format(count($master_reward ?? [])) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #dc3545 !important; cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'" data-bs-toggle="modal" data-bs-target="#modal-pelanggaran">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 me-3 d-flex justify-content-center align-items-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Pelanggaran Aktif</h6>
                        <h4 class="fw-bold mb-0"><?= number_format($jumlah_pelanggaran_aktif ?? 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #0dcaf0 !important; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-3 d-flex justify-content-center align-items-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Total Siswa Aktif</h6>
                        <h4 class="fw-bold mb-0"><?= number_format($jumlah_siswa ?? 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; border-left: 4px solid #6c757d !important; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle p-2 me-3 d-flex justify-content-center align-items-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-book-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-0">Jadwal Mapel (Anda)</h6>
                        <h4 class="fw-bold mb-0"><?= count($jadwal_guru ?? []) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Student Search -->
    <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
        <div class="card-body p-3 d-flex flex-column justify-content-center">
            <div class="d-flex align-items-center">
                <i class="bi bi-search text-primary me-2 ms-2 fs-5"></i>
                <div class="position-relative flex-grow-1">
                    <input type="text" id="quickSearchStudent" class="form-control border-0 shadow-none bg-transparent" style="padding-right: 35px; font-size: 1rem;" placeholder="Pencarian cepat nama atau NIS/NISN siswa..." autocomplete="off">
                    <button type="button" id="btnClearSearch" class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y text-decoration-none" style="display: none; z-index: 10; padding: 0 10px;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <div id="quickSearchResults" class="list-group position-absolute w-100 shadow-lg" style="z-index: 1000; display: none; max-height: 300px; overflow-y: auto; top: 100%; margin-top: 5px;"></div>
                </div>
            </div>
            
            <!-- Quick Actions Container -->
            <div id="quickActionsContainer" class="mt-4" style="display: none;">
                <div class="d-flex align-items-center mb-3 p-3 bg-white rounded-3 shadow-sm border border-light">
                    <img id="qa-student-photo" src="" alt="Foto" class="rounded-circle me-3 border" style="width: 50px; height: 50px; object-fit: cover;">
                    <div>
                        <h6 id="qa-student-name" class="fw-bold mb-0">Nama Siswa</h6>
                        <small id="qa-student-kelas" class="text-muted">Kelas</small>
                    </div>
                </div>
                
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="qa-btn-photo" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-image me-1"></i> Lihat Foto
                    </button>
                   
                    <a id="qa-btn-reward" href="javascript:void(0)" class="btn btn-sm btn-outline-success rounded-pill">
                        <i class="bi bi-trophy me-1"></i> Input Reward
                    </a>
                    <a id="qa-btn-reward-cek" href="javascript:void(0)" class="btn btn-sm btn-outline-primary rounded-pill">
                        <i class="bi bi-star me-1"></i> Cek Pengajuan Reward
                    </a>
                    <a id="qa-btn-pelanggaran" href="javascript:void(0)" class="btn btn-sm btn-outline-danger rounded-pill">
                        <i class="bi bi-exclamation-triangle me-1"></i> Input Pelanggaran
                    </a>
                    <a id="qa-btn-surat-input" href="javascript:void(0)" class="btn btn-sm btn-outline-warning rounded-pill">
                        <i class="bi bi-pencil-square me-1"></i> Input Izin/Sakit
                    </a>
                    <a id="qa-btn-surat-cek" href="javascript:void(0)" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-card-checklist me-1"></i> Cek Pengajuan Izin
                    </a>
                </div>
            </div>
            <!-- Hidden Forms for Quick Actions -->
            <form id="form-qa-reward" action="<?= base_url('reward/pilih_reward') ?>" method="post" style="display:none;">
                <input type="hidden" name="siswa_id" id="qa-reward-siswa-id">
            </form>
            <form id="form-qa-pelanggaran" action="<?= base_url('pelanggaran/pilih_pelanggaran') ?>" method="post" style="display:none;">
                <input type="hidden" name="siswa_id" id="qa-pelanggaran-siswa-id">
            </form>
            <form id="form-qa-surat-input" action="<?= base_url('surat/proses_surat_izin') ?>" method="post" style="display:none;">
                <input type="hidden" name="nim[]" id="qa-surat-input-nim">
            </form>
        </div>
    </div>



    <!-- Main Content Row -->
    <div class="row g-4 mb-4">
        <!-- Demografi & Jadwal -->
        <div class="col-lg-6">
            <!-- Jadwal Mengajar -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-calendar3 text-primary me-2"></i> Jadwal Mengajar Anda</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-nowrap">
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Kelas</th>
                                    <th class="text-center" style="min-width: 200px;">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal_guru)): ?>
                                    <?php foreach ($jadwal_guru as $j): ?>
                                        <?php 
                                        $nama_mapel = $j->nama_mapel ?? '';
                                        $is_ppp = (strtolower(trim($nama_mapel)) == 'ppp' || strpos(strtolower($nama_mapel), 'pembiasaan positif') !== false);
                                        $is_keputrian = (strtolower(trim($nama_mapel)) == 'keputrian');
                                        $url_absen = base_url('akademik/proses_absen/' . $j->id);
                                        if ($is_ppp) $url_absen = base_url('absensi_ppp/kelola/' . $j->id);
                                        if ($is_keputrian) $url_absen = base_url('absensi_keputrian/kelola/' . $j->id);
                                        ?>
                                        <tr>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars((string)($j->hari ?? '')) ?></span></td>
                                            <td><?= htmlspecialchars((string)(($j->jam_mulai ?? '') . ' - ' . ($j->jam_selesai ?? ''))) ?></td>
                                            <td class="fw-bold text-primary"><?= htmlspecialchars((string)($j->nama_mapel ?? '')) ?></td>
                                            <td><?= htmlspecialchars((string)($j->rombel_nama ?? '')) ?></td>
                                            <td>
                                                <div class="action-group">
                                                    <a href="<?= $url_absen ?>"
                                                        class="btn-action-sm bg-primary text-white" title="Input Absensi <?= ($is_ppp || $is_keputrian) ? '& Jurnal' : '' ?>">
                                                        <i class="bi bi-qr-code-scan"></i>
                                                    </a>
                                                    <?php if(!$is_ppp && !$is_keputrian): ?>
                                                    <a href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"
                                                        class="btn-action-sm bg-warning text-white" title="Penilaian">
                                                        <i class="bi bi-star-fill"></i>
                                                    </a>
                                                    <a href="<?= base_url('akademik/materi/' . $j->id) ?>"
                                                        class="btn-action-sm bg-info text-white" title="Materi">
                                                        <i class="bi bi-journal-bookmark"></i>
                                                    </a>
                                                    <a href="<?= base_url('akademik/kuis/' . $j->id) ?>"
                                                        class="btn-action-sm bg-danger text-white" title="Kuis">
                                                        <i class="bi bi-lightning-fill"></i>
                                                    </a>
                                                    <a href="<?= base_url('akademik/kelompok/' . $j->id) ?>"
                                                        class="btn-action-sm text-white position-relative"
                                                        style="background-color: #6366f1;" title="Kelompok Heterogen">
                                                        <i class="bi bi-people-fill"></i>
                                                        <span class="badge-new">NEW</span>
                                                    </a>
                                                    <?php endif; ?>
                                                    <div class="dropdown">
                                                        <button class="btn-action-sm bg-light text-dark" type="button"
                                                            data-bs-toggle="dropdown">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4">
                                                            <?php if($is_ppp): ?>
                                                                <li><a class="dropdown-item small"
                                                                    href="<?= base_url('absensi_ppp/rekap_ranking') ?>"><i
                                                                        class="bi bi-trophy me-2 text-warning"></i>
                                                                    Rekap Ranking PPP</a></li>
                                                            <?php else: ?>
                                                                <li><a class="dropdown-item small"
                                                                    href="<?= base_url('akademik/rekap_absen/' . $j->id) ?>"><i
                                                                        class="bi bi-clipboard2-check me-2 text-success"></i>
                                                                    Rekap Absensi</a></li>
                                                                <li><a class="dropdown-item small"
                                                                        href="<?= base_url('akademik/portofolio_pembelajaran/' . $j->id) ?>"><i
                                                                            class="bi bi-briefcase me-2 text-dark"></i> Portofolio &
                                                                        Ketuntasan</a></li>
                                                            <?php endif; ?>
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li><a class="dropdown-item small"
                                                                    href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>"><i
                                                                        class="bi bi-search me-2 text-primary"></i> Detail Kelas
                                                                    Lengkap</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada jadwal mengajar.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tugas Ko-Kurikuler Anda DESKTOP -->
            <?php if (!empty($kokurikuler_tugas)): ?>
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-compass text-info me-2"></i> Tugas Ko-Kurikuler Anda</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-nowrap">
                                    <th>Kelas</th>
                                    <th>Peran Tugas</th>
                                    <th class="text-center" style="min-width: 200px;">Aksi Kelola</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kokurikuler_tugas as $kt): ?>
                                    <tr>
                                        <td class="fw-bold">Kelas <?= htmlspecialchars((string)($kt->rombel_nama ?? '')) ?></td>
                                        <td>
                                            <?php if ($kt->peran == 'koordinator'): ?>
                                            <span class="badge bg-indigo-subtle text-indigo rounded-pill px-3 py-2 border border-indigo-subtle" style="font-size: 0.7rem; color: #4f46e5; background: rgba(79, 70, 229, 0.1);">
                                                <i class="bi bi-shield-shaded me-1"></i> Koordinator
                                            </span>
                                            <?php else: ?>
                                            <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-2 border border-teal-subtle" style="font-size: 0.7rem; color: #0d9488; background: rgba(13, 148, 136, 0.1);">
                                                <i class="bi bi-people-fill me-1"></i> Fasilitator
                                            </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-group">
                                                <a href="<?= base_url('kokurikuler/input_nilai/' . $kt->rombel_id) ?>"
                                                    class="btn-action-sm text-white" style="background-color: var(--p-primary);" title="Input Nilai Deskriptif">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="<?= base_url('kokurikuler/proses_absen/' . $kt->rombel_id) ?>"
                                                    class="btn-action-sm bg-success text-white" title="Input Presensi Kehadiran">
                                                    <i class="bi bi-person-check-fill"></i>
                                                </a>
                                                <a href="<?= base_url('kokurikuler/jurnal/' . $kt->rombel_id) ?>"
                                                    class="btn-action-sm bg-info text-white" title="Jurnal Harian">
                                                    <i class="bi bi-journal-text"></i>
                                                </a>
                                                <a href="<?= base_url('kokurikuler/rekap_absen/' . $kt->rombel_id) ?>"
                                                    class="btn-action-sm bg-warning text-white" title="Rekap Absensi">
                                                    <i class="bi bi-table"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Demografi Siswa -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-pie-chart-fill text-info me-2"></i> Demografi Siswa per Kelas</h5>
                </div>
                <div class="card-body">
                    <?php 
                        // Proses data demografi
                        $demo = [];
                        if (!empty($demografi_siswa)) {
                            foreach ($demografi_siswa as $d) {
                                $kelas = $d->rombel_nama;
                                $jk = strtolower(trim($d->jenis_kelamin));
                                if (!isset($demo[$kelas])) {
                                    $demo[$kelas] = ['l' => 0, 'p' => 0, 'total' => 0];
                                }
                                if ($jk === 'l' || strpos($jk, 'laki') !== false) {
                                    $demo[$kelas]['l'] += $d->jumlah;
                                } else if ($jk === 'p' || strpos($jk, 'perempuan') !== false) {
                                    $demo[$kelas]['p'] += $d->jumlah;
                                } else {
                                    // Fallback for empty or unknown
                                    $demo[$kelas]['p'] += 0;
                                }
                                $demo[$kelas]['total'] += $d->jumlah;
                            }
                        }
                    ?>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover text-center align-middle">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr class="text-nowrap">
                                    <th rowspan="2" class="align-middle">Kelas</th>
                                    <th colspan="2">Jenis Kelamin</th>
                                    <th rowspan="2" class="align-middle bg-primary text-white">Total</th>
                                </tr>
                                <tr class="text-nowrap">
                                    <th class="text-primary">Laki-Laki (L)</th>
                                    <th class="text-danger">Perempuan (P)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($demo)): ?>
                                    <?php 
                                        $grand_l = 0; $grand_p = 0; $grand_total = 0;
                                        foreach ($demo as $k => $v): 
                                            $grand_l += $v['l'];
                                            $grand_p += $v['p'];
                                            $grand_total += $v['total'];
                                    ?>
                                        <tr>
                                            <td class="fw-bold text-start"><?= htmlspecialchars($k) ?></td>
                                            <td><?= $v['l'] ?></td>
                                            <td><?= $v['p'] ?></td>
                                            <td class="fw-bold bg-light"><?= $v['total'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-active fw-bold">
                                        <td class="text-start">Total Keseluruhan</td>
                                        <td class="text-primary"><?= $grand_l ?></td>
                                        <td class="text-danger"><?= $grand_p ?></td>
                                        <td><?= $grand_total ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Data demografi tidak tersedia.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top 10 Ranking -->
        <div class="col-lg-6">
            <!-- Top 10 Reward -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-star-fill text-warning me-2"></i> 10 Besar Siswa Berprestasi</h5>
                </div>
                <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                        <?php if (!empty($top_10_reward_siswa)): ?>
                            <?php $no = 1; foreach ($top_10_reward_siswa as $r): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2 fw-bold <?= $no <= 3 ? 'text-warning' : 'text-muted' ?>" style="width: 20px; font-size: 0.9rem;">#<?= $no++ ?></div>
                                        <?php 
                                        $foto = !empty($r->foto) ? $r->foto : '';
                                        if ($foto && !file_exists(FCPATH . 'assets/foto_siswa/' . $foto)) $foto = '';
                                        if ($foto): ?>
                                            <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <?php else: 
                                            $words = explode(' ', trim($r->nama));
                                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                        ?>
                                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success fw-bold" style="width: 32px; height: 32px; font-size: 13px; flex-shrink: 0;">
                                                <?= htmlspecialchars($initials) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div style="line-height: 1.2;">
                                            <a href="<?= base_url('siswa/detail/' . $r->nim) ?>" class="text-decoration-none text-dark fw-bold" style="font-size: 0.85rem;">
                                                <?= htmlspecialchars($r->nama) ?>
                                            </a>
                                            <div class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($r->rombel_nama) ?></div>
                                        </div>
                                    </div>
                                    <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.75rem;"><?= $r->total_point ?> Pts</span>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item border-0 text-center text-muted py-3" style="font-size: 0.85rem;">Belum ada data prestasi.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Top 10 Pelanggaran -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="bi bi-emoji-frown-fill text-danger me-2"></i> 10 Besar Siswa Pelanggaran Terbanyak</h5>
                </div>
                <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                        <?php if (!empty($top_10_pelanggaran_siswa)): ?>
                            <?php $no = 1; foreach ($top_10_pelanggaran_siswa as $p): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2 fw-bold <?= $no <= 3 ? 'text-danger' : 'text-muted' ?>" style="width: 20px; font-size: 0.9rem;">#<?= $no++ ?></div>
                                        <?php 
                                        $foto_p = !empty($p->foto) ? $p->foto : '';
                                        if ($foto_p && !file_exists(FCPATH . 'assets/foto_siswa/' . $foto_p)) $foto_p = '';
                                        if ($foto_p): ?>
                                            <img src="<?= base_url('assets/foto_siswa/' . $foto_p) ?>" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        <?php else: 
                                            $words_p = explode(' ', trim($p->nama));
                                            $initials_p = strtoupper(substr($words_p[0], 0, 1) . (isset($words_p[1]) ? substr($words_p[1], 0, 1) : ''));
                                        ?>
                                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger fw-bold" style="width: 32px; height: 32px; font-size: 13px; flex-shrink: 0;">
                                                <?= htmlspecialchars($initials_p) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div style="line-height: 1.2;">
                                            <a href="<?= base_url('siswa/detail/' . $p->nim) ?>" class="text-decoration-none text-dark fw-bold" style="font-size: 0.85rem;">
                                                <?= htmlspecialchars($p->nama) ?>
                                            </a>
                                            <div class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($p->rombel_nama) ?></div>
                                        </div>
                                    </div>
                                    <span class="badge bg-danger rounded-pill px-2 py-1" style="font-size: 0.75rem;"><?= $p->total_point ?> Pts</span>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item border-0 text-center text-muted py-3" style="font-size: 0.85rem;">Belum ada data pelanggaran.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Master Reward -->
<div class="modal fade" id="modal-reward" tabindex="-1" aria-labelledby="modalRewardLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 bg-success bg-opacity-10 py-3">
                <h5 class="modal-title fw-bold text-success" id="modalRewardLabel"><i class="bi bi-trophy-fill me-2"></i>Daftar Prestasi (Reward)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Prestasi</th>
                                <th class="text-center pe-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_reward)): ?>
                                <?php $nr = 1; foreach ($master_reward as $mr): ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-bold"><?= $nr++ ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($mr->reward_nama) ?></td>
                                        <td class="text-center pe-4"><span class="badge bg-success rounded-pill px-3 py-2">+<?= $mr->reward_point ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada data prestasi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Master Pelanggaran -->
<div class="modal fade" id="modal-pelanggaran" tabindex="-1" aria-labelledby="modalPelanggaranLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 bg-danger bg-opacity-10 py-3">
                <h5 class="modal-title fw-bold text-danger" id="modalPelanggaranLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>Daftar Pelanggaran Aktif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Bentuk Pelanggaran</th>
                                <th class="text-center pe-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_pelanggaran)): ?>
                                <?php foreach ($master_pelanggaran as $mp): ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-bold"><?= htmlspecialchars($mp->pelanggaran_id) ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($mp->pelanggaran_nama) ?></td>
                                        <td class="text-center pe-4">
                                            <?php if (!empty($mp->pelanggaran_point) && $mp->pelanggaran_point > 0): ?>
                                                <span class="badge bg-danger rounded-pill px-3 py-2">-<?= $mp->pelanggaran_point ?></span>
                                            <?php else: ?>
                                                <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                                    <span class="badge bg-danger rounded-pill px-2 py-1">-<?= $mp->point_1 ?></span>
                                                    <span class="badge bg-danger rounded-pill px-2 py-1">-<?= $mp->point_2 ?></span>
                                                    <span class="badge bg-danger rounded-pill px-2 py-1">-<?= $mp->point_3 ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada data pelanggaran aktif.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    <?php if ($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= $this->session->flashdata('error') ?>',
            confirmButtonText: 'OK',
            timer: 3000
        });
    <?php endif; ?>   
    <?php if ($this->session->flashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= $this->session->flashdata('success') ?>',
            confirmButtonText: 'OK',
            timer: 3000
        });
    <?php endif; ?>
    
    // Quick Search Siswa Logic
    let searchTimer;
    
    $('#quickSearchStudent, #quickSearchStudentMobile').on('input', function() {
        clearTimeout(searchTimer);
        const query = $(this).val();
        const isMobile = $(this).attr('id') === 'quickSearchStudentMobile';
        const resultsContainer = isMobile ? $('#quickSearchResultsMobile') : $('#quickSearchResults');
        
        if (query.length < 2) {
            resultsContainer.hide();
            return;
        }
        
        searchTimer = setTimeout(() => {
            $.ajax({
                url: '<?= base_url("home/search_siswa_ajax") ?>',
                data: { q: query },
                dataType: 'json',
                success: function(res) {
                    resultsContainer.empty();
                    if (res.length > 0) {
                        res.forEach(item => {
                            const fotoUrl = item.foto ? `<?= base_url('assets/foto_siswa/') ?>${item.foto}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(item.nama)}&background=e9ecef&color=6c757d`;
                            
                            const html = `
                                <a href="#" class="list-group-item list-group-item-action quick-search-item" 
                                    data-nim="${item.nim}" 
                                    data-nama="${item.nama}" 
                                    data-kelas="${item.rombel_nama || 'Tidak ada kelas'}"
                                    data-foto="${fotoUrl}">
                                    <div class="d-flex align-items-center">
                                        <img src="${fotoUrl}" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">${item.nama}</h6>
                                            <small class="text-muted" style="font-size: 0.75rem;">${item.nim} - ${item.rombel_nama || 'Belum ada kelas'}</small>
                                        </div>
                                    </div>
                                </a>
                            `;
                            resultsContainer.append(html);
                        });
                        resultsContainer.show();
                    } else {
                        resultsContainer.html('<div class="list-group-item text-muted text-center py-3">Siswa tidak ditemukan</div>').show();
                    }
                }
            });
        }, 300);
    });
    
    function selectStudent(nim, nama, kelas, foto) {
        // Hide results and clear input
        $('#quickSearchResults, #quickSearchResultsMobile').hide();
        $('#quickSearchStudent, #quickSearchStudentMobile').val(nama);
        $('#btnClearSearch, #btnClearSearchMobile').show();
        
        // Show actions container
        $('#quickActionsContainer, #quickActionsContainerMobile').slideDown();
        
        // Set student info (Desktop & Mobile)
        $('#qa-student-name, #qa-student-name-mobile').text(nama);
        $('#qa-student-kelas, #qa-student-kelas-mobile').text(kelas);
        $('#qa-student-photo, #qa-student-photo-mobile').attr('src', foto);
        
        // Set buttons logic Desktop & Mobile Photo Click
        $('#qa-btn-photo, #qa-student-photo-mobile').off('click').on('click', function() {
            Swal.fire({
                title: nama,
                text: kelas,
                imageUrl: foto,
                imageWidth: 200,
                imageHeight: 200,
                imageAlt: 'Foto Siswa',
                confirmButtonText: 'Tutup',
                customClass: {
                    image: 'rounded-circle shadow'
                }
            });
        });
        
        $('#qa-btn-portfolio').attr('href', `<?= base_url('siswa/detail/') ?>${nim}`);
        
        $('#qa-btn-reward, #qa-btn-reward-mobile').off('click').on('click', function() {
            $('#qa-reward-siswa-id').val(nim);
            $('#form-qa-reward').submit();
        });
        
        $('#qa-btn-reward-cek').attr('href', `<?= base_url('reward/approval?nim=') ?>${nim}`);
        
        $('#qa-btn-pelanggaran, #qa-btn-pelanggaran-mobile').off('click').on('click', function() {
            $('#qa-pelanggaran-siswa-id').val(nim);
            $('#form-qa-pelanggaran').submit();
        });
        
        $('#qa-btn-surat-input, #qa-btn-surat-input-mobile').off('click').on('click', function() {
            $('#qa-surat-input-nim').val(nim);
            $('#form-qa-surat-input').submit();
        });
        
        $('#qa-btn-surat-cek').attr('href', `<?= base_url('surat/daftar_pengajuan?nim=') ?>${nim}`);
    }

    $(document).on('click', '.quick-search-item', function(e) {
        e.preventDefault();
        
        const nim = $(this).data('nim');
        const nama = $(this).data('nama');
        const kelas = $(this).data('kelas');
        const foto = $(this).data('foto');
        
        // Save to sessionStorage so it persists across navigation
        sessionStorage.setItem('sasti_last_student', JSON.stringify({
            nim: nim,
            nama: nama,
            kelas: kelas,
            foto: foto
        }));
        
        selectStudent(nim, nama, kelas, foto);
    });
    
    // Check if there is a saved student on page load
    $(document).ready(function() {
        const savedStudent = sessionStorage.getItem('sasti_last_student');
        if (savedStudent) {
            try {
                const data = JSON.parse(savedStudent);
                if (data.nim && data.nama) {
                    $('#quickActionsContainer, #quickActionsContainerMobile').show(); // Show immediately without slide animation
                    $('#btnClearSearch, #btnClearSearchMobile').show();
                    $('#quickSearchStudent, #quickSearchStudentMobile').val(data.nama);
                    selectStudent(data.nim, data.nama, data.kelas, data.foto);
                }
            } catch (e) {
                console.error("Error parsing saved student data", e);
            }
        }
    });
    
    // Hide search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.position-relative').length) {
            $('#quickSearchResults, #quickSearchResultsMobile').hide();
        }
    });

    // Clear search action
    $('#btnClearSearch, #btnClearSearchMobile').on('click', function() {
        $('#quickSearchStudent, #quickSearchStudentMobile').val('');
        $('#quickActionsContainer, #quickActionsContainerMobile').slideUp();
        $('#btnClearSearch, #btnClearSearchMobile').hide();
        sessionStorage.removeItem('sasti_last_student');
    });

    // Auto-Reload PPP Notification (every 30 seconds)
    function renderPPPNotification(data) {
        const desktopContainer = document.getElementById('ppp-notification-container');
        const mobileContainer = document.getElementById('ppp-notification-container-mobile');
        
        if (!desktopContainer && !mobileContainer) return;

        if (data && data.count > 0) {
            let userAlertHtml = '';
            if (data.user_belum) {
                const targetUrl = data.user_jadwal_id ? '<?= base_url("absensi_ppp/kelola/") ?>' + data.user_jadwal_id : '<?= base_url("absensi_ppp") ?>';
                userAlertHtml = `
                    <div class="mt-2 pt-2 border-top border-warning border-opacity-25 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="small fw-bold text-danger">
                            <i class="bi bi-bell-fill me-1"></i> Anda tercatat sebagai petugas PPP hari ini dan belum mengisi!
                        </div>
                        <a href="${targetUrl}" class="btn btn-sm btn-danger text-white fw-bold rounded-pill px-3 shadow-sm">
                            <i class="bi bi-pencil-square me-1"></i> Isi Sekarang
                        </a>
                    </div>
                `;
            }

            const alertHtml = `
                <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" style="background: linear-gradient(to right, #fffbeb, #fef3c7); border-left: 5px solid #f59e0b !important;">
                    <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 45px; height: 45px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                            <h6 class="fw-bold text-dark mb-0">Pengingat Jurnal & Absensi PPP (Hari Ini: ${data.hari})</h6>
                            <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 shadow-xs">
                                <i class="bi bi-arrow-right-circle-fill me-1"></i> Buka PPP
                            </a>
                        </div>
                        <p class="text-dark opacity-75 small mb-0">Terdapat ${data.count} petugas PPP yang belum mengisi jurnal/absensi hari ini:
                            ${data.list}.
                        </p>
                        ${userAlertHtml}
                    </div>
                </div>
            `;
            if (desktopContainer) desktopContainer.innerHTML = alertHtml;
            if (mobileContainer) mobileContainer.innerHTML = alertHtml;
        } else {
            if (desktopContainer) desktopContainer.innerHTML = '';
            if (mobileContainer) mobileContainer.innerHTML = '';
        }
    }

    setInterval(function() {
        fetch('<?= base_url("home/ajax_ppp_notification") ?>')
            .then(response => response.json())
            .then(data => renderPPPNotification(data))
            .catch(err => console.error("Error updating PPP notification:", err));
    }, 30000);
</script>

<?php if (isset($is_piket_hari_ini) && $is_piket_hari_ini): ?>
<!-- Modal Notifikasi Piket -->
<div class="modal fade" id="modalNotifPiket" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
      <div class="modal-header bg-primary text-white border-0 py-3">
        <h5 class="modal-title fw-bold"><i class="bi bi-bell-fill me-2 text-warning"></i> Pengingat Jadwal Piket</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-4">
        <div class="mb-3">
            <i class="bi bi-calendar-check text-primary" style="font-size: 4rem;"></i>
        </div>
        <h5 class="fw-bold mb-2">Anda Memiliki Jadwal Piket Hari Ini!</h5>
        <p class="text-muted mb-4">Silakan masuk ke halaman Jurnal Piket Harian untuk mencatat kejadian, absensi guru, dan absensi siswa hari ini.</p>
        <div class="d-grid gap-2">
            <a href="<?= base_url('piket/jurnal') ?>" class="btn btn-primary btn-lg rounded-pill shadow-sm fw-bold">
                <i class="bi bi-journal-check me-2"></i> Buka Jurnal Piket
            </a>
            <button type="button" class="btn btn-light rounded-pill fw-bold" data-bs-dismiss="modal">Nanti Saja</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    if (!sessionStorage.getItem('piket_modal_shown')) {
        var piketModal = new bootstrap.Modal(document.getElementById('modalNotifPiket'));
        piketModal.show();
        sessionStorage.setItem('piket_modal_shown', '1');
    }
});
</script>
<?php endif; ?>

<?php $this->load->view('dashboard/modal_petugas'); ?>
