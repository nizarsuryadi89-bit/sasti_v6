<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --info-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        --card-radius: 20px;
    }
    
    .dashboard-v3 {
        font-family: 'Outfit', 'Inter', sans-serif;
        color: #334155;
    }

    .kpi-card {
        border: none;
        border-radius: var(--card-radius);
        background: #fff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }

    .kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .kpi-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
    }

    .kpi-title {
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .kpi-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
    }

    .section-title {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        position: relative;
        padding-left: 1rem;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 10%;
        height: 80%;
        width: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    .piket-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    .piket-item:hover {
        background: #fff;
        border-color: #cbd5e1;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .hall-card {
        border-radius: var(--card-radius);
        border: none;
        overflow: hidden;
    }
    
    .rfid-scanner-card {
        background: var(--primary-gradient);
        color: white;
        border-radius: var(--card-radius);
        border: none;
    }
    .rfid-input {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 12px;
    }
    .rfid-input:focus {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255,255,255,0.5);
        color: white;
        box-shadow: none;
    }
    .rfid-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .student-avatar {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .list-group-custom .list-group-item {
        border: none;
        padding: 1rem;
        margin-bottom: 0.5rem;
        border-radius: 12px !important;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<div class="container-fluid px-4 py-4 dashboard-v3">
    
    <!-- Mobile Dark Header -->
    <div class="d-block d-md-none mb-4 shadow" style="background-color: #1e293b; margin: -1.5rem -1.5rem 2rem -1.5rem; padding: 3rem 1.5rem 2.5rem 1.5rem; border-bottom-left-radius: 35px; border-bottom-right-radius: 35px; text-align: center;">
        <div class="position-relative d-inline-block mt-2">
            <?php 
                $ci =& get_instance();
                $username = $this->session->userdata('username');
                $guru_data = $ci->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
                
                $display_name = $this->session->userdata('nama') ?? $username;
                $display_foto = $this->session->userdata('foto') ? $this->session->userdata('foto') : 'default.jpg';
                
                // If it's a NIP in session nama, or if we just want to guarantee we show the real name/foto
                if ($guru_data) {
                    $display_name = $guru_data->guru_namalengkap ?: $display_name;
                    $display_foto = $guru_data->foto ?: $display_foto;
                }
                
                $foto_path_user = FCPATH . 'assets/foto_guru/' . $display_foto;
                if (!file_exists($foto_path_user)) {
                    $display_foto = 'default.jpg';
                }
            ?>
            <img src="<?= base_url('assets/foto_guru/' . $display_foto) ?>" class="rounded-circle border border-4 border-white shadow-sm" style="width: 100px; height: 100px; object-fit: cover; background: white;" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($display_name) ?>&background=random';">
            <div class="position-absolute bg-success rounded-circle border border-2 border-white" style="width: 18px; height: 18px; bottom: 5px; right: 5px;"></div>
        </div>
        <h3 class="text-white fw-bold mt-3 mb-1" style="font-size: 1.3rem;"><?= htmlspecialchars($display_name) ?></h3>
        <?php if($this->session->userdata('level') == 'administrator'): ?>
            <div class="text-white-50 small mb-2" style="font-size: 0.9rem;">Kepala Sekolah</div>
        <?php else: ?>
            <div class="text-white-50 small mb-2" style="font-size: 0.9rem;"><?= ucfirst($this->session->userdata('level')) ?></div>
        <?php endif; ?>
        <div class="badge rounded-pill mt-1 mb-2" style="background-color: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); font-weight: normal; padding: 6px 15px;">
            <i class="bi bi-shield-check me-1"></i> Administrator
        </div>
    </div>

    <!-- Desktop Welcome Header & Filter -->
    <div class="d-none d-md-block mb-4">
        <?php 
        $jam = date('H');
        if ($jam >= 5 && $jam < 11) $sapa = "Selamat Pagi";
        elseif ($jam >= 11 && $jam < 15) $sapa = "Selamat Siang";
        elseif ($jam >= 15 && $jam < 18) $sapa = "Selamat Sore";
        else $sapa = "Selamat Malam";
        
        $header_title = $sapa . ', ' . ($this->session->userdata('nama') ?: 'Admin') . '! 👋';
        $header_subtitle = 'Overview Akademik & Operasional Sekolah (Tahun ' . $selected_tahun_label . ')';
        
        ob_start();
        ?>
        <form action="<?= base_url('home') ?>" method="get" class="d-flex bg-white p-1 rounded-pill shadow-sm">
            <select name="tahun_id" class="form-select border-0 bg-transparent fw-bold" style="box-shadow:none;">
                <?php foreach ($tahunajaran_list as $ta): ?>
                    <option value="<?= $ta->tahun_id ?>" <?= $tahun_id == $ta->tahun_id ? 'selected' : '' ?>>
                        Tahun Akademik <?= $ta->tahun_ajaran ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Terapkan</button>
        </form>
        <?php 
        $header_actions = ob_get_clean();

        $this->load->view('components/header', [
            'title' => $header_title,
            'subtitle' => $header_subtitle,
            'actions' => $header_actions,
            'full_width' => true
        ]);
        ?>
    </div>

    <!-- RESET REQUESTS ALERT -->
    <?php $this->load->view('dashboard/reset_requests_alert'); ?>

    <!-- PPP NOTIFICATION -->
    <div id="ppp-notification-container">
        <?php 
        $ppp_belum_isi = [];
        if(isset($petugas_ppp_hari_ini)) {
            foreach($petugas_ppp_hari_ini as $ppp) {
                // Jika jurnal atau absen belum diisi
                if($ppp->sudah_input_jurnal == 0 || $ppp->sudah_input_absen == 0) {
                    $ppp_belum_isi[] = $ppp;
                }
            }
        }
        ?>
        <?php if (!empty($ppp_belum_isi)): ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" style="background: linear-gradient(to right, #fffbeb, #fef3c7); border-left: 5px solid #f59e0b !important;">
            <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; flex-shrink: 0;">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="fw-bold text-dark mb-1">Pengingat Jurnal & Absensi PPP (Hari Ini: <?= isset($hari_ini_nama) ? $hari_ini_nama : '' ?>)</h6>
                <p class="text-dark opacity-75 small mb-0">Terdapat <?= count($ppp_belum_isi) ?> petugas PPP yang belum mengisi jurnal/absensi hari ini:
                    <?php 
                    $nama_guru_belum = array_map(function($g) {
                        // Ambil nama depan saja agar tidak terlalu panjang
                        $nama = explode(' ', trim($g->guru_namalengkap))[0];
                        return "<strong>{$nama}</strong> ({$g->rombel_nama})";
                    }, $ppp_belum_isi);
                    echo implode(', ', $nama_guru_belum);
                    ?>.
                </p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Auto-Reload Script for PPP Notification -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        setInterval(function() {
            fetch('<?= base_url("home/ajax_ppp_notification") ?>')
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('ppp-notification-container');
                    if(data.count > 0) {
                        container.innerHTML = `
                            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" style="background: linear-gradient(to right, #fffbeb, #fef3c7); border-left: 5px solid #f59e0b !important;">
                                <div class="bg-warning bg-opacity-25 text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; flex-shrink: 0;">
                                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">Pengingat Jurnal & Absensi PPP (Hari Ini: ${data.hari})</h6>
                                    <p class="text-dark opacity-75 small mb-0">Terdapat ${data.count} petugas PPP yang belum mengisi jurnal/absensi hari ini:
                                        ${data.list}.
                                    </p>
                                </div>
                            </div>
                        `;
                    } else {
                        container.innerHTML = '';
                    }
                })
                .catch(err => console.error('Error fetching PPP notification:', err));
        }, 30000); // 30 detik
    });
    </script>

    <!-- Menu Utama / Layanan Cepat -->
    <div class="row g-3 mb-5">
        <div class="col-12">
            <h5 class="fw-bold text-dark mb-2" style="border-left: 4px solid #4f46e5; padding-left: 10px;">Menu Utama</h5>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('siswa') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color:#3b82f6; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Siswa</div>
            </a>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('guru') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); color:#10b981; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-person-badge fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Guru</div>
            </a>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('pelanggaran') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); color:#ef4444; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-exclamation-triangle fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Pelanggaran</div>
            </a>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('reward') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); color:#f59e0b; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-trophy fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Reward</div>
            </a>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('absensi_ppp') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%); color:#14b8a6; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-sun fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Absen PPP</div>
            </a>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('piket') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); color:#475569; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-shield-check fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Piket</div>
            </a>
        </div>
        
        <div class="col-4 col-md-2">
            <a href="<?= base_url('absensi_keputrian') ?>" class="card kpi-card h-100 text-decoration-none text-center p-3" style="border-radius: 16px;">
                <div class="mx-auto mb-2 shadow-sm" style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #fdf2f8 0%, #fbcfe8 100%); color:#ec4899; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-gender-female fs-4"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size:0.75rem;">Keputrian</div>
            </a>
        </div>
    </div>

    <!-- Quick Scan RFID & Top Stats Row -->
    <div class="row g-4 mb-5">
        
        <!-- High Level KPIs -->
        <div class="col-xl-12 col-md-12">
            <div class="row g-2 h-100">
                <div class="col-3 col-md-3">
                    <div class="kpi-card p-2 h-100 d-flex flex-column align-items-center text-center justify-content-center border-0 shadow-sm rounded-4 bg-white">
                        <div class="kpi-icon mb-1 shadow-sm" style="background: var(--info-gradient); width:40px; height:40px; font-size:1.2rem; min-width:40px;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="kpi-value fw-bold text-dark lh-1 mb-1 mt-1" style="font-size: clamp(0.9rem, 3.5vw, 1.5rem);"><?= number_format($jumlah_siswa ?? 0) ?></div>
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.55rem; line-height: 1.2;">Siswa Aktif</div>
                    </div>
                </div>
                <div class="col-3 col-md-3">
                    <div class="kpi-card p-2 h-100 d-flex flex-column align-items-center text-center justify-content-center border-0 shadow-sm rounded-4 bg-white">
                        <div class="kpi-icon mb-1 shadow-sm" style="background: var(--primary-gradient); width:40px; height:40px; font-size:1.2rem; min-width:40px;">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="kpi-value fw-bold text-dark lh-1 mb-1 mt-1" style="font-size: clamp(0.9rem, 3.5vw, 1.5rem);"><?= number_format($jumlah_guru ?? 0) ?></div>
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.55rem; line-height: 1.2;">Guru & Staff</div>
                    </div>
                </div>
                <div class="col-3 col-md-3">
                    <div class="kpi-card p-2 h-100 d-flex flex-column align-items-center text-center justify-content-center border-0 shadow-sm rounded-4 bg-white">
                        <div class="kpi-icon mb-1 shadow-sm" style="background: var(--success-gradient); width:40px; height:40px; font-size:1.2rem; min-width:40px;">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div class="kpi-value fw-bold text-success lh-1 mb-1 mt-1" style="font-size: clamp(0.9rem, 3.5vw, 1.5rem);"><?= number_format($jumlah_reward_siswa ?? 0) ?></div>
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.55rem; line-height: 1.2;">Poin Reward</div>
                    </div>
                </div>
                <div class="col-3 col-md-3">
                    <div class="kpi-card p-2 h-100 d-flex flex-column align-items-center text-center justify-content-center border-0 shadow-sm rounded-4 bg-white">
                        <div class="kpi-icon mb-1 shadow-sm" style="background: var(--danger-gradient); width:40px; height:40px; font-size:1.2rem; min-width:40px;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="kpi-value fw-bold text-danger lh-1 mb-1 mt-1" style="font-size: clamp(0.9rem, 3.5vw, 1.5rem);"><?= number_format($jumlah_pelanggaran_siswa ?? 0) ?></div>
                        <div class="text-muted fw-bold text-uppercase" style="font-size: 0.55rem; line-height: 1.2;">Pelanggaran</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Piket / Operational Summary Hari Ini -->
    <h4 class="section-title">Ringkasan Kedisiplinan & Operasional Hari Ini</h4>
    <div class="row g-2 mb-5">
        <div class="col-3 col-md-3">
            <div class="piket-item text-center h-100 p-2 border-0 shadow-sm rounded-4 bg-white" style="cursor: pointer;" onclick="showPiketModal('kesiangan')">
                <i class="bi bi-alarm text-warning fs-4 mb-1 d-block"></i>
                <div class="fs-5 fw-bold text-dark mb-1 lh-1"><?= $piket_summary['kesiangan'] ?? 0 ?></div>
                <div class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem; line-height: 1.2;">Kesiangan</div>
            </div>
        </div>
        <div class="col-3 col-md-3">
            <div class="piket-item text-center h-100 p-2 border-0 shadow-sm rounded-4 bg-white" style="cursor: pointer;" onclick="showPiketModal('penampilan')">
                <i class="bi bi-scissors text-danger fs-4 mb-1 d-block"></i>
                <div class="fs-5 fw-bold text-dark mb-1 lh-1"><?= $piket_summary['penampilan'] ?? 0 ?></div>
                <div class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem; line-height: 1.2;">Penampilan</div>
            </div>
        </div>
        <div class="col-3 col-md-3">
            <div class="piket-item text-center h-100 p-2 border-0 shadow-sm rounded-4 bg-white" style="cursor: pointer;" onclick="showPiketModal('siswa_absen')">
                <i class="bi bi-person-dash text-secondary fs-4 mb-1 d-block"></i>
                <div class="fs-5 fw-bold text-dark mb-1 lh-1"><?= $piket_summary['siswa_absen'] ?? 0 ?></div>
                <div class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem; line-height: 1.2;">Siswa Absen</div>
            </div>
        </div>
        <div class="col-3 col-md-3">
            <div class="piket-item text-center h-100 p-2 border-0 shadow-sm rounded-4 bg-white" style="cursor: pointer;" onclick="showPiketModal('guru_absen')">
                <i class="bi bi-journal-x text-info fs-4 mb-1 d-block"></i>
                <div class="fs-5 fw-bold text-dark mb-1 lh-1"><?= $piket_summary['guru_absen'] ?? 0 ?></div>
                <div class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem; line-height: 1.2;">Guru Absen</div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts & Demografi -->
    <div class="row g-4 mb-5">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 h-100" style="border-radius: var(--card-radius);">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="bi bi-graph-up text-primary me-2"></i> Tren Perilaku (Reward vs Pelanggaran)</h5>
                    <div style="height: 350px;">
                        <canvas id="grafikPelanggaranReward"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 h-100" style="border-radius: var(--card-radius);">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="bi bi-pie-chart-fill text-success me-2"></i> Demografi Gender Siswa</h5>
                    <div style="height: 250px;" class="mb-4">
                        <canvas id="grafikDemografi"></canvas>
                    </div>
                    <?php 
                        $l = 0; $p = 0;
                        if(isset($demografi_siswa)) {
                            foreach($demografi_siswa as $d) {
                                if(strtoupper($d->jenis_kelamin) == 'L') $l += $d->jumlah;
                                if(strtoupper($d->jenis_kelamin) == 'P') $p += $d->jumlah;
                            }
                        }
                    ?>
                    <div class="d-flex justify-content-around text-center border-top pt-3">
                        <div>
                            <div class="text-muted small fw-bold">Laki-Laki</div>
                            <div class="fs-4 fw-bold text-primary"><?= number_format($l) ?></div>
                        </div>
                        <div class="border-start"></div>
                        <div>
                            <div class="text-muted small fw-bold">Perempuan</div>
                            <div class="fs-4 fw-bold" style="color: #e83e8c;"><?= number_format($p) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Demografi Siswa Per Kelas -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="fw-bold text-dark mb-3" style="font-size: 1rem;"><i class="bi bi-pie-chart-fill text-info me-2"></i> DEMOGRAFI SISWA PER KELAS</div>
            
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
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
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover text-center align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr class="text-nowrap border-bottom">
                                    <th class="align-middle text-start ps-4" style="width: 40%;">Kelas</th>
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
                                            <td class="fw-bold text-start ps-4"><?= htmlspecialchars($k) ?></td>
                                            <td><?= $v['l'] ?></td>
                                            <td><?= $v['p'] ?></td>
                                            <td class="fw-bold bg-light text-primary"><?= $v['total'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-muted py-3">Belum ada data demografi siswa.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hall of Fame & Hall of Shame & Top 5 Pelanggaran -->
    <div class="row g-4 mb-5">
        <!-- Hall of Fame -->
        <div class="col-6 col-lg-6 col-xl-4">
            <div class="card hall-card shadow bg-white h-100">
                <div class="p-2 p-md-4 bg-success bg-opacity-10 text-center border-bottom border-success border-opacity-25">
                    <i class="bi bi-star-fill text-warning fs-3 mb-1 d-block shadow-sm rounded-circle d-inline-flex p-2 bg-white"></i>
                    <h5 class="fw-bold text-success mb-0" style="font-size: 0.9rem;">Star of The Year</h5>
                    <p class="text-success small mb-0" style="font-size: 0.65rem;">Poin Reward Tertinggi</p>
                </div>
                <div class="card-body p-2 p-md-4 text-center">
                    <?php if (!empty($top_reward_siswa) && is_object($top_reward_siswa)): ?>
                        <?php
                        $foto = !empty($top_reward_siswa->foto) ? $top_reward_siswa->foto : 'default.jpg';
                        $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                        if (!file_exists($foto_path)) $foto = 'default.jpg';
                        ?>
                        <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" class="student-avatar mb-2" alt="Foto" style="width: 70px; height: 70px;">
                        <h4 class="fw-bold mb-1" style="font-size: 0.9rem;">
                            <a href="<?= base_url('siswa/detail/' . $top_reward_siswa->nim) ?>" class="text-dark text-decoration-none hover-primary">
                                <?= $top_reward_siswa->nama ?>
                            </a>
                        </h4>
                        <div class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill fw-bold border border-success border-opacity-25 mt-1" style="font-size: 0.75rem;">
                            <i class="bi bi-trophy-fill me-1"></i> <?= $top_reward_siswa->total_point ?> Pts
                        </div>
                    <?php else: ?>
                        <div class="text-muted mt-2" style="font-size: 0.75rem;">Belum ada data prestasi tercatat.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Hall of Shame -->
        <div class="col-6 col-lg-6 col-xl-4">
            <div class="card hall-card shadow bg-white h-100">
                <div class="p-2 p-md-4 bg-danger bg-opacity-10 text-center border-bottom border-danger border-opacity-25">
                    <i class="bi bi-shield-exclamation text-danger fs-3 mb-1 d-block shadow-sm rounded-circle d-inline-flex p-2 bg-white"></i>
                    <h5 class="fw-bold text-danger mb-0" style="font-size: 0.9rem;">Perhatian Khusus</h5>
                    <p class="text-danger small mb-0" style="font-size: 0.65rem;">Poin Pelanggaran Tertinggi</p>
                </div>
                <div class="card-body p-2 p-md-4 text-center">
                    <?php if (!empty($top_pelanggaran_siswa) && is_object($top_pelanggaran_siswa)): ?>
                        <?php
                        $foto_p = !empty($top_pelanggaran_siswa->foto) ? $top_pelanggaran_siswa->foto : 'default.jpg';
                        $foto_path_p = FCPATH . 'assets/foto_siswa/' . $foto_p;
                        if (!file_exists($foto_path_p)) $foto_p = 'default.jpg';
                        ?>
                        <img src="<?= base_url('assets/foto_siswa/' . $foto_p) ?>" class="student-avatar mb-2" alt="Foto" style="width: 70px; height: 70px; border-color: #fee2e2;">
                        <h4 class="fw-bold mb-1" style="font-size: 0.9rem;">
                            <a href="<?= base_url('siswa/detail/' . $top_pelanggaran_siswa->nim) ?>" class="text-dark text-decoration-none hover-danger">
                                <?= $top_pelanggaran_siswa->nama ?>
                            </a>
                        </h4>
                        <div class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-bold border border-danger border-opacity-25 mt-1" style="font-size: 0.75rem;">
                            <i class="bi bi-exclamation-octagon-fill me-1"></i> <?= $top_pelanggaran_siswa->total_point ?> Pts
                        </div>
                    <?php else: ?>
                        <div class="text-muted mt-2" style="font-size: 0.75rem;">Belum ada pelanggaran tercatat.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Top 5 Jenis Pelanggaran -->
        <div class="col-xl-4 col-lg-12">
            <div class="card shadow border-0 h-100" style="border-radius: var(--card-radius);">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="bi bi-list-ol text-danger me-2"></i> 5 Kasus Terbanyak</h5>
                    <ul class="list-group list-group-custom">
                        <?php if(!empty($top_pelanggaran_types)): ?>
                            <?php foreach($top_pelanggaran_types as $index => $type): ?>
                                <li class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <div class="badge bg-secondary rounded-pill me-3"><?= $index + 1 ?></div>
                                        <div class="text-dark fw-bold small text-truncate" style="max-width: 180px;" title="<?= $type->pelanggaran_nama ?>">
                                            <?= $type->pelanggaran_nama ?>
                                        </div>
                                    </div>
                                    <div class="fw-bold text-danger"><?= $type->jumlah ?>x</div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item justify-content-center text-muted">Belum ada data.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load Chart.js and SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Chart.js Default styling
    Chart.defaults.font.family = "'Outfit', 'Inter', sans-serif";
    Chart.defaults.color = '#64748b';

    // 1. Grafik Tren Reward vs Pelanggaran
    const ctxBar = document.getElementById('grafikPelanggaranReward');
    if (ctxBar) {
        new Chart(ctxBar.getContext('2d'), {
            type: 'line',
            data: {
                labels: <?= json_encode(isset($grafik_bulan) ? $grafik_bulan : []) ?>,
                datasets: [
                    {
                        label: 'Pelanggaran',
                        data: <?= json_encode(isset($grafik_pelanggaran) ? $grafik_pelanggaran : []) ?>,
                        backgroundColor: 'rgba(239, 68, 68, 0.2)',
                        borderColor: '#ef4444',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#ef4444'
                    },
                    {
                        label: 'Reward',
                        data: <?= json_encode(isset($grafik_reward) ? $grafik_reward : []) ?>,
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                        borderColor: '#10b981',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#10b981'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { borderDash: [5, 5], color: '#e2e8f0' } 
                    },
                    x: { 
                        grid: { display: false } 
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false,
                }
            }
        });
    }

    // 2. Grafik Demografi Gender
    const ctxPie = document.getElementById('grafikDemografi');
    if (ctxPie) {
        new Chart(ctxPie.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Laki-Laki', 'Perempuan'],
                datasets: [{
                    data: [<?= $l ?? 0 ?>, <?= $p ?? 0 ?>],
                    backgroundColor: [
                        '#3b82f6', // blue
                        '#e83e8c'  // pink
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // Handle Flashdata Error
    <?php if ($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Ups..',
            text: '<?= $this->session->flashdata('error') ?>',
            confirmButtonText: 'OK',
            customClass: { confirmButton: 'btn btn-primary rounded-pill px-4' },
            buttonsStyling: false
        });
    <?php endif; ?>   
});
</script>

<!-- ================= SHARED COMPONENTS ================= -->

<?php $this->load->view('dashboard/modal_petugas'); ?>
<?php $this->load->view('dashboard/modal_inbox_guru'); ?>

<!-- Modal Pengumuman -->
<div class="modal fade" id="detailPiketModal" tabindex="-1" aria-labelledby="detailPiketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: var(--card-radius); border: none;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-1" id="detailPiketContent">
                <!-- Content loaded via AJAX -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-2 text-muted">Memuat data...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showPiketModal(type) {
    let detailModal = new bootstrap.Modal(document.getElementById('detailPiketModal'));
    
    // Set loading state
    $('#detailPiketContent').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="mt-2 text-muted">Memuat data...</div>
        </div>
    `);
    
    detailModal.show();
    
    $.ajax({
        url: '<?= base_url("home/ajax_piket_detail/") ?>' + type,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if(res.status) {
                $('#detailPiketContent').html(res.html);
            } else {
                $('#detailPiketContent').html('<div class="py-5 text-center text-danger"><i class="bi bi-x-circle fs-1"></i><br>Gagal memuat data.</div>');
            }
        },
        error: function() {
            $('#detailPiketContent').html('<div class="py-5 text-center text-danger"><i class="bi bi-x-circle fs-1"></i><br>Terjadi kesalahan koneksi.</div>');
        }
    });
}
</script>
