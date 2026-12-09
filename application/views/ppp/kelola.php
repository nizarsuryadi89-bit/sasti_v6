<style>
    .card-ppp {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: white;
    }
    .custom-radio {
        display: none;
    }
    .radio-label {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid #e2e8f0;
        color: #64748b;
    }
    .custom-radio:checked + .radio-label.hadir {
        background-color: #10b981;
        border-color: #10b981;
        color: white;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }
    .custom-radio:checked + .radio-label.tidak-hadir {
        background-color: #ef4444;
        border-color: #ef4444;
        color: white;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }
    .custom-checkbox-wrapper {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 12px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        transition: 0.2s;
    }
    .custom-checkbox-wrapper:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .form-check-input {
        width: 1.25em;
        height: 1.25em;
        margin-top: 0;
        cursor: pointer;
    }
    .form-check-label {
        cursor: pointer;
        font-weight: 500;
        margin-left: 10px;
        color: #334155;
    }
</style>

<style>
@media (max-width: 768px) {
    .table th, .table td {
        font-size: 0.75rem !important;
        padding: 0.5rem 0.25rem !important;
    }
    .radio-label {
        padding: 4px 8px !important;
        font-size: 0.7rem !important;
    }
    .d-inline-flex {
        gap: 0.25rem !important;
    }
}
</style>

<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php
    $header_actions = '<a href="' . base_url('poeibu') . '" class="btn btn-light rounded-pill px-3 fw-bold text-dark shadow-sm"><i class="bi bi-coin text-warning me-1"></i> Pelaporan Poe Ibu</a>';
    $title_html = '<a href="' . base_url('absensi_ppp') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Daftar"><i class="bi bi-arrow-left-circle-fill"></i></a> Pembiasaan Positif Pagi (PPP)';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Kelas ' . htmlspecialchars($jadwal->rombel_nama ?? 'Unknown') . ' &bull; ' . htmlspecialchars($jadwal->hari ?? 'Unknown'),
        'actions' => $header_actions
    ]);
    ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php 
    $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
    $is_admin = in_array($c_role, ['admin', 'superadmin', 'administrator']);
    if ($is_admin): 
    ?>
    <!-- Date Picker Form -->
    <div class="card card-ppp mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">Tanggal Pelaksanaan</h5>
                <p class="text-muted small mb-0">Pilih tanggal untuk melihat atau mengisi absensi dan jurnal.</p>
            </div>
            <form method="get" action="" class="d-flex align-items-center gap-2">
                <input type="date" name="tanggal" class="form-control form-control-lg rounded-pill" value="<?= htmlspecialchars($tanggal) ?>" required>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Tampilkan</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- SOP Timeline -->
    <div class="card card-ppp mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
            <?php
                $nama_hari = array(1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu');
                $hari_ini_sop = $nama_hari[$day_number];
            ?>
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-task text-primary me-2"></i> SOP PPP Hari <?= $hari_ini_sop ?></h5>
        </div>
        <div class="card-body px-4 pb-4">
            <?php if (in_array($day_number, [2,3,4,5])): ?>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-start border-0 px-0 py-3">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold fs-5 text-dark">06.30 - 07.00 <span class="badge bg-primary ms-2 rounded-pill">Pembukaan</span></div>
                            <div class="text-muted mt-1">Asmaul Husna, Tadarus, Pengabsenan, Pengecekan Kelengkapan attribut</div>
                            <div class="mt-3 d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm" onclick="bukaAsmaulHusna()"><i class="bi bi-book me-1"></i> Asmaul Husna</button>
                                <?php if (isset($jadwal_tadarus) && !empty($jadwal_tadarus)): ?>
                                    <?php 
                                        // $jadwal_tadarus['surat'] contains e.g. "1 - Al-Fatihah"
                                        $surat_parts = explode(' - ', $jadwal_tadarus['surat']);
                                        $surat_nomor = isset($surat_parts[0]) ? trim($surat_parts[0]) : '';
                                    ?>
                                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm" onclick="bukaTadarus('<?= htmlspecialchars($surat_nomor) ?>', '<?= htmlspecialchars($jadwal_tadarus['ayat']) ?>', '<?= htmlspecialchars(addslashes($jadwal_tadarus['surat'])) ?>')"><i class="bi bi-book-half me-1"></i> Tadarus (<?= htmlspecialchars($jadwal_tadarus['surat']) ?>: <?= htmlspecialchars($jadwal_tadarus['ayat']) ?>)</button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3 shadow-sm" disabled><i class="bi bi-book-half me-1"></i> Tadarus (Belum Diatur)</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-start border-0 px-0 py-3 border-top">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold fs-5 text-dark">07.00 - 07.30 <span class="badge bg-success ms-2 rounded-pill">Kegiatan Utama</span></div>
                            <div class="text-muted mt-1">
                                <?php 
                                    if ($day_number == 2) echo "Senam Anak Indonesia Hebat di Lapang";
                                    if ($day_number == 3) echo "Shalat Dhuha (Atau Pengajian Bulanan)";
                                    if ($day_number == 4) echo "Berseka";
                                    if ($day_number == 5) echo "Shalat Dhuha / Pengajian Bersama";
                                ?>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-start border-0 px-0 py-3 border-top">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold fs-5 text-dark">07.30 - 08.00 <span class="badge bg-warning text-dark ms-2 rounded-pill">Sarapan</span></div>
                            <div class="text-muted mt-1">Sarapan Bersama (MBG) di Kelas</div>
                        </div>
                    </li>
                </ul>
            <?php else: ?>
                <div class="alert alert-secondary mb-0">Tidak ada SOP khusus untuk hari ini.</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row g-4">
        <!-- Kolom Absensi -->
        <div class="col-lg-8">
            <div class="card card-ppp h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-lines-fill text-primary me-2"></i> Absensi Siswa</h5>
                    <span class="badge bg-primary rounded-pill"><?= count($siswa) ?> Siswa</span>
                </div>
                <div class="card-body p-0">
                    <?php 
                    $siswa_piket_count = 0;
                    if (isset($piket_kesiangan_map)) {
                        foreach ($siswa as $s) {
                            if (isset($piket_kesiangan_map[$s->nim])) {
                                $siswa_piket_count++;
                            }
                        }
                    }
                    ?>
                    <?php if ($siswa_piket_count > 0): ?>
                        <div class="mx-4 mt-3 mb-2 p-3 alert alert-warning border-0 rounded-4 shadow-sm d-flex align-items-center gap-3">
                            <div class="bg-warning bg-opacity-25 p-2 rounded-circle text-dark fs-5">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="small">
                                <strong>Info Kesiangan & MBG:</strong> Ada <strong><?= $siswa_piket_count ?> siswa</strong> kelas ini tercatat di piket karena terlambat. Siswa yang tertahan di piket tetap hadir di sekolah dan <strong>berhak mendapatkan MBG (Makan Bergizi Gratis)</strong>.
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('absensi_ppp/simpan_absen') ?>" method="post">
                        <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">No</th>
                                        <th>Nama Siswa</th>
                                        <th>L/P</th>
                                        <th class="text-center">Kelengkapan</th>
                                        <th class="text-center pe-4">Status Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; foreach($siswa as $s): ?>
                                    <?php 
                                        $status = isset($absensi[$s->nim]) ? $absensi[$s->nim] : 'Hadir'; // Default Hadir 
                                        $foto_url = !empty($s->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $s->foto) ? base_url('assets/foto_siswa/' . $s->foto) : base_url('assets/foto_siswa/default.jpg');
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($s->nama) ?></div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="small text-muted"><?= htmlspecialchars($s->nim) ?></span>
                                                <?php if (isset($piket_kesiangan_map[$s->nim])): ?>
                                                    <span class="badge bg-warning bg-opacity-25 text-dark border border-warning rounded-pill px-2 py-0" style="font-size: 0.72rem;" title="<?= htmlspecialchars($piket_kesiangan_map[$s->nim]) ?>">
                                                        <i class="bi bi-clock-history text-warning me-1"></i>Tertahan di Piket (Berhak MBG)
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td><?= strtoupper(substr(trim($s->jenis_kelamin),0,1)) ?></td>
                                        <td class="text-center">
                                            <?php if (isset($recorded_kelengkapan) && in_array($s->nim, $recorded_kelengkapan)): ?>
                                                <button type="button" class="btn btn-sm btn-danger text-white py-0 px-2 rounded-pill"
                                                    onclick="openKelengkapanModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', '<?= $foto_url ?>')"
                                                    id="btn-kelengkapan-<?= $s->nim ?>"
                                                    title="Cek Kelengkapan">
                                                    <i class="bi bi-check2-circle"></i> <small>Dicatat</small>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"
                                                    onclick="openKelengkapanModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', '<?= $foto_url ?>')"
                                                    id="btn-kelengkapan-<?= $s->nim ?>"
                                                    title="Cek Kelengkapan">
                                                    <i class="bi bi-search"></i> <small>Cek</small>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="d-inline-flex gap-2">
                                                <input type="radio" id="hadir_<?= $s->nim ?>" name="absensi[<?= $s->nim ?>]" value="Hadir" class="custom-radio" <?= $status == 'Hadir' ? 'checked' : '' ?>>
                                                <label for="hadir_<?= $s->nim ?>" class="radio-label hadir"><i class="bi bi-check-lg me-1"></i>Hadir</label>
                                                
                                                <input type="radio" id="alpha_<?= $s->nim ?>" name="absensi[<?= $s->nim ?>]" value="Tidak Hadir" class="custom-radio" <?= $status == 'Tidak Hadir' ? 'checked' : '' ?>>
                                                <label for="alpha_<?= $s->nim ?>" class="radio-label tidak-hadir"><i class="bi bi-x-lg me-1"></i>Tidak Hadir</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php
                        $val_poe_jml = isset($poeibu_kelas['jumlah_siswa_ikut']) ? (int) $poeibu_kelas['jumlah_siswa_ikut'] : 0;
                        $val_poe_nom = isset($poeibu_kelas['total_nominal']) ? (int) $poeibu_kelas['total_nominal'] : 0;
                        $val_poe_ket = isset($poeibu_kelas['keterangan']) ? (string) $poeibu_kelas['keterangan'] : '';
                        ?>
                        <!-- Input Akumulasi Gerakan Rereongan Poe Ibu Per Kelas -->
                        <div class="m-4 p-3 p-md-4 rounded-4 border" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfeff 100%);">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h6 class="fw-bold text-success-emphasis mb-0"><i class="bi bi-coin text-warning me-1"></i> Akumulasi Rereongan Poe Ibu Kelas (Sukarela)</h6>
                                    <div class="text-muted" style="font-size: 0.78rem;">Inputkan total akumulasi per kelas (standar Rp 1.000/siswa hadir, sukarela tidak memaksa).</div>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill fw-semibold" onclick="poeibuIsiSesuaiHadir()">
                                        <i class="bi bi-people-fill me-1"></i> Hitung Sesuai Siswa Hadir
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-semibold" onclick="poeibuKosongkanKelas()">
                                        Rp 0
                                    </button>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark mb-1">Jumlah Siswa Ikut (Opsional)</label>
                                    <input type="number" class="form-control rounded-3" id="poeibuJumlahSiswa" name="poeibu_jumlah_siswa" min="0" value="<?= $val_poe_jml ?>" placeholder="0">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark mb-1">Total Terkumpul Kelas (Rp)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white fw-bold text-success">Rp</span>
                                        <input type="number" class="form-control fw-bold text-success" id="poeibuTotalNominal" name="poeibu_total_nominal" min="0" step="500" value="<?= $val_poe_nom ?>" placeholder="0" oninput="updatePoeibuTotal()">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark mb-1">Catatan (Opsional)</label>
                                    <input type="text" class="form-control rounded-3" name="poeibu_keterangan" value="<?= htmlspecialchars($val_poe_ket) ?>" placeholder="Contoh: Kas Poe Ibu kelas pagi">
                                </div>
                            </div>
                        </div>

                        <div class="p-4 border-top bg-light d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                            <div class="small fw-semibold text-dark" id="poeibuFooterSummary">
                                <i class="bi bi-coin text-warning me-1"></i> Akumulasi Poe Ibu kelas: <b class="text-success">Rp <?= number_format($val_poe_nom, 0, ',', '.') ?></b>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="bi bi-save me-2"></i> Simpan Absensi &amp; Poe Ibu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Jurnal -->
        <div class="col-lg-4">
            <div class="card card-ppp sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-journal-check text-success me-2"></i> Jurnal Kegiatan</h5>
                    <p class="text-muted small mb-0">Ceklis kegiatan yang terlaksana hari ini.</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (isset($jadwal_tadarus) && !empty($jadwal_tadarus)): ?>
                        <div class="alert alert-info rounded-4 mb-4 shadow-sm border-0 d-flex align-items-center">
                            <div class="bg-info bg-opacity-25 p-3 rounded-circle me-3">
                                <i class="bi bi-book-half text-info fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Jadwal Tadarus Hari Ini</h6>
                                <p class="mb-0 small text-muted">
                                    <strong>Surat:</strong> <?= htmlspecialchars($jadwal_tadarus['surat']) ?> &bull; 
                                    <strong>Ayat:</strong> <?= htmlspecialchars($jadwal_tadarus['ayat']) ?>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary rounded-4 mb-4 shadow-sm border-0 d-flex align-items-center">
                            <div class="bg-secondary bg-opacity-25 p-3 rounded-circle me-3">
                                <i class="bi bi-calendar-x text-secondary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Jadwal Tadarus Belum Diatur</h6>
                                <p class="mb-0 small text-muted">
                                    Tidak ada data jadwal tadarus untuk tanggal ini.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('absensi_ppp/simpan_jurnal') ?>" method="post">
                        <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">

                        <?php 
                            // Journal Logic
                            // 2 = Selasa, 3 = Rabu, 4 = Kamis, 5 = Jumat
                            $j_alquran = isset($jurnal['membaca_alquran']) && $jurnal['membaca_alquran'] == 1 ? 'checked' : '';
                            $j_senam = isset($jurnal['senam']) && $jurnal['senam'] == 1 ? 'checked' : '';
                            $j_sarapan = isset($jurnal['sarapan']) && $jurnal['sarapan'] == 1 ? 'checked' : '';
                            $j_dhuha = isset($jurnal['shalat_dhuha']) && $jurnal['shalat_dhuha'] == 1 ? 'checked' : '';
                            $j_pengajian = isset($jurnal['pengajian']) && $jurnal['pengajian'] == 1 ? 'checked' : '';
                            $j_berseka = isset($jurnal['berseka']) && $jurnal['berseka'] == 1 ? 'checked' : '';
                        ?>

                        <!-- Always show Membaca Al-Quran -->
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_alquran" name="membaca_alquran" value="1" <?= $j_alquran ?>>
                            <label class="form-check-label w-100" for="j_alquran">Membaca Al-Quran</label>
                        </div>
                        
                        <!-- Selasa -->
                        <?php if ($day_number == 2): ?>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_senam" name="senam" value="1" <?= $j_senam ?>>
                            <label class="form-check-label w-100" for="j_senam">Senam Anak Indonesia Hebat</label>
                        </div>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_sarapan" name="sarapan" value="1" <?= $j_sarapan ?>>
                            <label class="form-check-label w-100" for="j_sarapan">Sarapan Bersama</label>
                        </div>
                        <?php endif; ?>

                        <!-- Rabu -->
                        <?php if ($day_number == 3): ?>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_dhuha" name="shalat_dhuha" value="1" <?= $j_dhuha ?>>
                            <label class="form-check-label w-100" for="j_dhuha">Shalat Dhuha</label>
                        </div>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_sarapan" name="sarapan" value="1" <?= $j_sarapan ?>>
                            <label class="form-check-label w-100" for="j_sarapan">Sarapan Bersama</label>
                        </div>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_pengajian" name="pengajian" value="1" <?= $j_pengajian ?>>
                            <label class="form-check-label w-100" for="j_pengajian">Pengajian Bulanan (1 Bulan 1x)</label>
                        </div>
                        <?php endif; ?>

                        <!-- Kamis -->
                        <?php if ($day_number == 4): ?>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_berseka" name="berseka" value="1" <?= $j_berseka ?>>
                            <label class="form-check-label w-100" for="j_berseka">Kegiatan Berseka</label>
                        </div>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_sarapan" name="sarapan" value="1" <?= $j_sarapan ?>>
                            <label class="form-check-label w-100" for="j_sarapan">Sarapan Bersama</label>
                        </div>
                        <?php endif; ?>

                        <!-- Jumat -->
                        <?php if ($day_number == 5): ?>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_dhuha" name="shalat_dhuha" value="1" <?= $j_dhuha ?>>
                            <label class="form-check-label w-100" for="j_dhuha">Shalat Dhuha</label>
                        </div>
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_sarapan" name="sarapan" value="1" <?= $j_sarapan ?>>
                            <label class="form-check-label w-100" for="j_sarapan">Sarapan Bersama</label>
                        </div>
                        <?php endif; ?>

                        <?php if(!in_array($day_number, [2,3,4,5])): ?>
                            <div class="alert alert-warning small rounded-3 mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i> Tidak ada jurnal spesifik yang dijadwalkan pada hari ini (Sabtu/Minggu/Senin).
                            </div>
                        <?php endif; ?>

                        <div class="mt-4 pt-3 border-top text-center">
                            <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
                                <i class="bi bi-check2-square me-2"></i> Simpan Jurnal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Modal Kelengkapan Logic
    function openKelengkapanModal(nim, nama, fotoUrl) {
        $('#k_siswa_nama').text(nama);
        $('#k_siswa_nim').val(nim);
        if (fotoUrl) {
            $('#k_siswa_foto').attr('src', fotoUrl).show();
        } else {
            $('#k_siswa_foto').hide();
        }
        
        // Reset checkboxes
        $('.k_checkbox').prop('checked', false);
        
        let modal = new bootstrap.Modal(document.getElementById('modalKelengkapan'));
        modal.show();
    }

    function simpanKelengkapan() {
        let nim = $('#k_siswa_nim').val();
        let tanggal = $('input[name="tanggal"]').val();
        
        let pelanggaran_ids = [];
        $('.k_checkbox:checked').each(function() {
            pelanggaran_ids.push($(this).val());
        });
        
        if (pelanggaran_ids.length === 0) {
            alert('Pilih minimal satu item yang tidak lengkap.');
            return;
        }

        let btnSubmit = $('#btnSimpanKelengkapan');
        let ogText = btnSubmit.html();
        btnSubmit.html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...').prop('disabled', true);

        $.post('<?= base_url("absensi_ppp/ajax_simpan_pelanggaran_absen") ?>', {
            nim: nim,
            tanggal: tanggal,
            pelanggaran_ids: pelanggaran_ids
        }, function(response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
                // Ubah tombol di tabel jadi merah tanda sudah dicatat
                let rowBtn = $('#btn-kelengkapan-' + nim);
                rowBtn.removeClass('btn-outline-danger').addClass('btn-danger text-white').html('<i class="bi bi-check2-circle"></i> <small>Dicatat</small>');
                
                bootstrap.Modal.getInstance(document.getElementById('modalKelengkapan')).hide();
            } else {
                alert(res.message);
            }
        }).fail(function() {
            alert('Terjadi kesalahan koneksi.');
        }).always(function() {
            btnSubmit.html(ogText).prop('disabled', false);
        });
    }

    function poeibuIsiSesuaiHadir() {
        let hadirCount = 0;
        document.querySelectorAll('input[type="radio"][value="Hadir"]:checked').forEach(() => hadirCount++);
        const jmlInp = document.getElementById('poeibuJumlahSiswa');
        const nomInp = document.getElementById('poeibuTotalNominal');
        if (jmlInp) jmlInp.value = hadirCount;
        if (nomInp) nomInp.value = hadirCount * 1000;
        updatePoeibuTotal();
    }

    function poeibuKosongkanKelas() {
        const jmlInp = document.getElementById('poeibuJumlahSiswa');
        const nomInp = document.getElementById('poeibuTotalNominal');
        if (jmlInp) jmlInp.value = 0;
        if (nomInp) nomInp.value = 0;
        updatePoeibuTotal();
    }

    function updatePoeibuTotal() {
        const nomInp = document.getElementById('poeibuTotalNominal');
        const total = nomInp ? (parseInt(nomInp.value, 10) || 0) : 0;
        const fmt = 'Rp ' + total.toLocaleString('id-ID');
        const foot = document.getElementById('poeibuFooterSummary');
        if (foot) foot.innerHTML = '<i class="bi bi-coin text-warning me-1"></i> Akumulasi Poe Ibu kelas: <b class="text-success">' + fmt + '</b>';
    }

    document.addEventListener('DOMContentLoaded', updatePoeibuTotal);
</script>

<!-- Modal Kelengkapan -->
<div class="modal fade" id="modalKelengkapan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header bg-danger text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold"><i class="bi bi-clipboard-x me-2"></i>Cek Kelengkapan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="mb-3 text-center">
                    <img src="" id="k_siswa_foto" class="rounded-circle mb-2 shadow-sm" style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #e2e8f0; display: none;" alt="Foto Siswa">
                    <br>
                    <span class="text-muted small">Siswa:</span><br>
                    <strong class="fs-5 text-dark" id="k_siswa_nama">Nama Siswa</strong>
                    <input type="hidden" id="k_siswa_nim">
                </div>
                <div class="bg-white p-3 rounded shadow-sm border border-danger border-opacity-25">
                    <p class="small text-danger fw-bold mb-2">Tandai kelengkapan yang TIDAK ADA / MELANGGAR:</p>
                    <div class="row">
                        <?php if(isset($list_pelanggaran) && !empty($list_pelanggaran)): ?>
                            <?php foreach($list_pelanggaran as $p): ?>
                                <div class="col-12 mb-2">
                                    <div class="form-check custom-checkbox">
                                        <input class="form-check-input k_checkbox" type="checkbox" value="<?= $p->pelanggaran_id ?>" id="p_<?= $p->pelanggaran_id ?>">
                                        <label class="form-check-label text-dark small" for="p_<?= $p->pelanggaran_id ?>">
                                            <?= $p->pelanggaran_nama ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-muted small text-center py-2">
                                Data pelanggaran tidak ditemukan.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger rounded-pill px-4" id="btnSimpanKelengkapan" onclick="simpanKelengkapan()">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Asmaul Husna -->
<div class="modal fade" id="modalAsmaulHusna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header bg-info text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold"><i class="bi bi-book me-2"></i>Asmaul Husna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="contentAsmaulHusna">
                <div class="text-center py-5">
                    <div class="spinner-border text-info" role="status"></div>
                    <p class="mt-2 text-muted">Memuat data Asmaul Husna...</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tadarus -->
<div class="modal fade" id="modalTadarus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header bg-success text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold"><i class="bi bi-book-half me-2"></i>Tadarus: <span id="titleTadarus"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="contentTadarus">
                <div class="text-center py-5">
                    <div class="spinner-border text-success" role="status"></div>
                    <p class="mt-2 text-muted">Memuat data Tadarus...</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    let asmaulHusnaLoaded = false;
    function bukaAsmaulHusna() {
        let modal = new bootstrap.Modal(document.getElementById('modalAsmaulHusna'));
        modal.show();
        
        if (asmaulHusnaLoaded) return; // Prevent multiple fetches
        
        $.get('https://api.aladhan.com/v1/asmaAlHusna', function(response) {
            if(response.code === 200) {
                let html = '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-2">';
                response.data.forEach(function(item) {
                    html += `
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius:10px;">
                            <div class="card-body text-center p-2">
                                <h4 class="text-dark mb-1" style="font-family: 'Amiri', serif; font-size: 1.5rem;" dir="rtl">${item.name}</h4>
                                <div class="fw-bold text-info" style="font-size: 0.85rem;">${item.transliteration}</div>
                                <small class="text-muted d-block" style="font-size: 0.7rem; line-height: 1.1; margin-top: 2px;">${item.en.meaning}</small>
                            </div>
                        </div>
                    </div>`;
                });
                html += '</div>';
                $('#contentAsmaulHusna').html(html);
                asmaulHusnaLoaded = true;
            } else {
                $('#contentAsmaulHusna').html('<div class="alert alert-danger">Gagal memuat data.</div>');
            }
        }).fail(function() {
            $('#contentAsmaulHusna').html('<div class="alert alert-danger">Gagal menghubungi server API.</div>');
        });
    }

    function parseRentangAyat(ayatString) {
        let ayatList = [];
        let parts = ayatString.split(',');
        parts.forEach(function(part) {
            if (part.includes('-')) {
                let range = part.split('-');
                let start = parseInt(range[0]);
                let end = parseInt(range[1]);
                if (!isNaN(start) && !isNaN(end)) {
                    for (let i = start; i <= end; i++) {
                        ayatList.push(i);
                    }
                }
            } else {
                let num = parseInt(part);
                if (!isNaN(num)) ayatList.push(num);
            }
        });
        return ayatList;
    }

    function bukaTadarus(suratNomor, ayatString, suratNama) {
        $('#titleTadarus').text(suratNama + ' Ayat ' + ayatString);
        let modal = new bootstrap.Modal(document.getElementById('modalTadarus'));
        modal.show();
        
        $('#contentTadarus').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-success" role="status"></div>
                <p class="mt-2 text-muted">Memuat Surat...</p>
            </div>
        `);

        // Validasi apakah suratNomor mengandung angka
        if (!suratNomor || isNaN(parseInt(suratNomor))) {
            $('#contentTadarus').html('<div class="alert alert-danger"><strong>Format surat lama terdeteksi.</strong><br>Sistem kini menggunakan API Al-Quran. Silakan perbarui Jadwal Tadarus hari ini melalui menu <b>Jadwal Tadarus</b> dan pilih surat dari daftar Dropdown.</div>');
            return;
        }

        let suratNomorInt = parseInt(suratNomor);
        let ayatToRead = parseRentangAyat(ayatString);

        $.get('https://equran.id/api/v2/surat/' + suratNomorInt, function(response) {
            if(response.code === 200) {
                let html = '<div class="vstack gap-3">';
                let ayats = response.data.ayat;
                let found = false;
                
                ayats.forEach(function(a) {
                    if (ayatToRead.includes(a.nomorAyat)) {
                        found = true;
                        html += `
                        <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                                    <span class="badge bg-success rounded-pill px-3 py-2">Ayat ${a.nomorAyat}</span>
                                </div>
                                <div class="text-end mb-4" dir="rtl">
                                    <div class="fw-bold lh-lg" style="font-family: 'Amiri', serif; color: #1e293b; font-size: 2.2rem;">${a.teksArab}</div>
                                </div>
                                <p class="text-muted mb-0 small">"${a.teksIndonesia}"</p>
                            </div>
                        </div>`;
                    }
                });
                html += '</div>';
                
                if (!found) {
                    html = '<div class="alert alert-warning">Ayat yang dijadwalkan tidak ditemukan dalam surat ini.</div>';
                }
                $('#contentTadarus').html(html);
            } else {
                $('#contentTadarus').html('<div class="alert alert-danger">Gagal memuat data surat.</div>');
            }
        }).fail(function() {
            $('#contentTadarus').html('<div class="alert alert-danger">Gagal menghubungi server Equran.</div>');
        });
    }
</script>
