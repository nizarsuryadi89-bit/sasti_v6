<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .piket-container {
        width: 100%;
        padding: 1.5rem;
    }

    .piket-dash-header {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 20px;
        padding: 2.5rem 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }

    .piket-dash-header::before {
        content: '\F4B4'; /* bi-journal-check */
        font-family: 'bootstrap-icons';
        position: absolute;
        right: -5%;
        bottom: -20%;
        font-size: 15rem;
        opacity: 0.1;
        transform: rotate(15deg);
    }

    @media (max-width: 768px) {
        .piket-container {
            padding: 0;
            background: #f8fafc;
        }

        .piket-dash-header {
            padding: 1rem;
        }

        .menu-grid-btn {
            padding: 0.5rem 0.15rem !important;
            border-radius: 8px !important;
        }
        .menu-grid-btn i {
            font-size: 18px !important;
            margin-bottom: 2px !important;
        }
        .menu-grid-btn span {
            font-size: 9.5px !important;
            line-height: 1.1;
            letter-spacing: -0.3px;
        }
    }

    .menu-grid-btn {
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        background: #fff;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .menu-grid-btn:hover, .menu-grid-btn.active {
        background: #eef2ff;
        border-color: #3b82f6;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
    }
    .menu-grid-btn i {
        font-size: 28px;
        color: #3b82f6;
        margin-bottom: 8px;
    }
    .menu-grid-btn span {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
    }
    .menu-grid-btn.active span {
        color: #3b82f6;
    }
</style>

<div class="content-wrapper piket-container" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php ob_start(); ?>
    <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap">
        <form method="GET" action="<?= base_url('piket/jurnal') ?>" class="m-0 d-flex gap-2 align-items-center">
            <span class="fw-bold text-white fs-6 d-none d-md-block"><?= $hari_ini ?>, <?= date('d M Y', strtotime($tanggal_ini)) ?></span>
            <input type="date" name="tanggal" value="<?= $tanggal_ini ?>" class="form-control form-control-sm rounded-pill border-0 shadow-sm px-3 fw-bold" style="width: 140px; background: rgba(255,255,255,0.9); color: #333;" onchange="this.form.submit()" title="Pilih Tanggal Lain">
        </form>
    </div>
    <?php $actions = ob_get_clean(); ?>
    <?php $this->load->view('components/header', [
        'title' => '<i class="bi bi-journal-check me-2"></i> Jurnal Piket Harian',
        'subtitle' => 'Sistem Pencatatan Kejadian Harian',
        'actions' => $actions
    ]); ?>

    <div class="container-fluid pt-md-2 pb-4">
            
            <div class="alert alert-info shadow-sm mb-4 py-2 px-3">
                <div class="d-flex align-items-center mb-1">
                    <i class="bi bi-info-circle me-2 fs-5"></i>
                    <strong class="mb-0">Piket Hari Ini: <?= $hari_ini ?>, <?= date('d M Y', strtotime($tanggal_ini)) ?></strong>
                </div>
                <div class="small ms-4 mb-2">Anda sedang bertugas sebagai Guru Piket hari ini.</div>
                
                <div class="ms-4 p-2 rounded bg-white bg-opacity-50">
                    <div class="small fw-bold mb-1 text-dark" style="font-size: 0.75rem;"><i class="bi bi-list-check"></i> SOP Checklist:</div>
                    <div class="d-flex flex-wrap gap-1">
                        <?php 
                        $sop_items = [
                            'kesiangan' => 'Kesiangan',
                            'penampilan' => 'Penampilan',
                            'guru' => 'Absen Guru',
                            'siswa' => 'Absen Siswa'
                        ];
                        foreach($sop_items as $key => $title): 
                            $status = $sop[$key] ?? 'belum';
                            $badgeClass = 'bg-danger'; // belum
                            $icon = 'bi-x';
                            if ($status == 'saya') {
                                $badgeClass = 'bg-primary';
                                $icon = 'bi-check2';
                            } else if ($status == 'orang_lain') {
                                $badgeClass = 'bg-warning text-dark';
                                $icon = 'bi-check2';
                            }
                        ?>
                        <span class="badge <?= $badgeClass ?> fw-normal shadow-sm" style="font-size: 0.7rem;" title="<?= $status == 'saya' ? 'Selesai oleh Anda' : ($status == 'orang_lain' ? 'Selesai oleh Tim Lain' : 'Belum selesai') ?>">
                            <i class="bi <?= $icon ?>"></i> <?= $title ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>

            <!-- ICON MENU GRID -->
            <div class="row gx-2 mb-2 nav nav-pills" id="piket-tab" role="tablist">
                <div class="col-3 mb-3">
                    <div class="menu-grid-btn active" id="kesiangan-tab" data-bs-toggle="pill" data-bs-target="#kesiangan" role="tab" aria-controls="kesiangan" aria-selected="true">
                        <i class="bi bi-clock-history"></i>
                        <span>Kesiangan</span>
                    </div>
                </div>
                <div class="col-3 mb-3">
                    <div class="menu-grid-btn" id="penampilan-tab" data-bs-toggle="pill" data-bs-target="#penampilan" role="tab" aria-controls="penampilan" aria-selected="false">
                        <i class="bi bi-person-badge"></i>
                        <span>Penampilan</span>
                    </div>
                </div>
                <div class="col-3 mb-3">
                    <div class="menu-grid-btn" id="guruabsen-tab" data-bs-toggle="pill" data-bs-target="#guruabsen" role="tab" aria-controls="guruabsen" aria-selected="false">
                        <i class="bi bi-person-x"></i>
                        <span>Guru Absen</span>
                    </div>
                </div>
                <div class="col-3 mb-3">
                    <div class="menu-grid-btn" id="siswaabsen-tab" data-bs-toggle="pill" data-bs-target="#siswaabsen" role="tab" aria-controls="siswaabsen" aria-selected="false">
                        <i class="bi bi-people"></i>
                        <span>Siswa Absen</span>
                    </div>
                </div>
            </div>

            <!-- CONTENT AREA -->
            <div>
                <div>
                    <div class="tab-content" id="piket-tabContent">
                        
                        <!-- TAB KESIANGAN -->
                        <div class="tab-pane fade show active" id="kesiangan" role="tabpanel" aria-labelledby="kesiangan-tab">
                            <h5 class="mb-3">Catat Siswa Kesiangan (Input Cepat)</h5>
                            <div class="row">
                                <!-- LEFT COLUMN: Form -->
                                <div class="col-md-5">
                                    <div class="card shadow-sm border-0 mb-4 mb-md-0">
                                        <div class="card-body p-4">
                                            <div class="form-group mb-4">
                                                <label class="fw-bold mb-2">Mode Input Cepat (Scan NIS)</label>
                                                <div class="input-group input-group-lg">
                                                    <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                                                    <input type="text" id="barcode_input" class="form-control" placeholder="Arahkan kursor & Scan barcode..." autofocus autocomplete="off">
                                                    <button type="button" class="btn btn-secondary" id="btn-scan-kamera" data-bs-toggle="modal" data-bs-target="#kameraModal">
                                                        <i class="bi bi-camera"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted mt-1 d-block">Gunakan scanner fisik atau kamera untuk memindai kartu pelajar / HP siswa.</small>
                                            </div>

                                            <hr class="my-4">

                                            <div class="form-group mb-3" style="<?= count($kesiangan_jenis) <= 1 ? 'display:none;' : '' ?>">
                                                <label class="fw-bold mb-2">Jenis Kesiangan</label>
                                                <select id="jenis_kesiangan" class="form-control select2" style="width:100%;">
                                                    <?php foreach($kesiangan_jenis as $kj): ?>
                                                        <option value="<?= $kj->pelanggaran_id ?>" <?= $kj->pelanggaran_id == 53 ? 'selected' : '' ?>><?= $kj->pelanggaran_nama ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label class="fw-bold mb-2">Atau Pilih Berdasarkan Kelas</label>
                                                <select id="kelas_select_kesiangan" class="form-control select2" style="width:100%;">
                                                    <option value="">-- Pilih Kelas Terlebih Dahulu --</option>
                                                    <?php foreach($rombel as $r): ?>
                                                        <option value="<?= $r->rombel_id ?>"><?= $r->rombel_nama ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            
                                            <div id="siswa_list_container_kesiangan" class="mt-4" style="display: none;">
                                                <h6 class="fw-bold mb-3 text-primary">Daftar Siswa <span id="nama_kelas_label_kesiangan"></span></h6>
                                                <div class="list-group" id="siswa_list_group_kesiangan" style="max-height: 400px; overflow-y: auto;">
                                                    <!-- Javascript will populate this -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Alert response -->
                                    <div id="ajax-alert" class="mt-3" style="display:none;"></div>
                                </div>

                                <!-- RIGHT COLUMN: Preview & Recent -->
                                <div class="col-md-7">
                                    <div class="card shadow-sm border-0 mb-4">
                                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                                            <h6 class="mb-0 fw-bold text-primary">Preview Siswa Terpilih</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="preview-siswa" class="text-center p-4 border rounded" style="background:#f8f9fa;">
                                                <div class="text-muted my-3"><i class="bi bi-person-bounding-box" style="font-size: 2rem;"></i><br>Pilih atau scan siswa untuk melihat foto.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card shadow-sm border-0">
                                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                                            <h6 class="mb-0 fw-bold text-success">Siswa Kesiangan Hari Ini</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-borderless table-striped align-middle" id="tabel-kesiangan-recent">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="rounded-start">Waktu</th>
                                                            <th>NIS</th>
                                                            <th>Nama</th>
                                                            <th>Poin</th>
                                                            <th class="rounded-end">Ket</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(empty($kesiangan_hari_ini)): ?>
                                                            <tr><td colspan="5" class="text-center text-muted py-3" id="empty-recent">Belum ada data hari ini.</td></tr>
                                                        <?php else: ?>
                                                            <?php foreach($kesiangan_hari_ini as $kh): ?>
                                                            <tr>
                                                                <td><?= date('H:i:s', strtotime($kh->update_data)) ?></td>
                                                                <td><?= $kh->nim ?></td>
                                                                <td><?= $kh->nama ?></td>
                                                                <td><span class="badge bg-warning text-dark"><?= $kh->pelanggaran_point ?> Poin</span></td>
                                                                <td><?= empty($kh->keterangan) ? '-' : $kh->keterangan ?></td>
                                                            </tr>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL KAMERA SCANNER -->
                        <div class="modal fade" id="kameraModal" tabindex="-1" aria-labelledby="kameraModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="kameraModalLabel">Scan Barcode / QR Kamera</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <div id="reader" width="600px"></div>
                                        <p class="text-muted mt-2">Arahkan kamera ke Barcode/QR Code pada kartu pelajar atau layar HP siswa.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB PENAMPILAN -->
                        <div class="tab-pane fade" id="penampilan" role="tabpanel" aria-labelledby="penampilan-tab">
                            <h5 class="mb-3">Catat Penampilan Tidak Lengkap</h5>
                            
                            <div class="row">
                                <!-- LEFT COLUMN: Form -->
                                <div class="col-md-5">
                                    <div class="card shadow-sm border-0 mb-4 mb-md-0">
                                        <div class="card-body p-4">
                                            <form action="<?= base_url('piket/simpan_pelanggaran') ?>" method="POST">
                                                <input type="hidden" name="jenis_form" value="penampilan">
                                                
                                                <div class="form-group mb-3">
                                                    <label class="fw-bold mb-2">Siswa</label>
                                                    <select name="nim" id="nim_select_penampilan" class="form-control select2-siswa" style="width:100%;" required>
                                                        <option value="">Pilih Siswa</option>
                                                        <?php foreach($siswa as $s): ?>
                                                            <?php $foto_url = (!empty($s->foto) && file_exists(FCPATH.'assets/foto_siswa/'.$s->foto)) ? base_url('assets/foto_siswa/'.$s->foto) : ''; ?>
                                                            <option value="<?= $s->nim ?>" data-foto="<?= $foto_url ?>" data-nama="<?= htmlspecialchars($s->nama, ENT_QUOTES) ?>" data-kelas="<?= $s->rombel_nama ?>">
                                                                <?= $s->nim ?> - <?= $s->nama ?> (<?= $s->rombel_nama ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label class="fw-bold mb-2">Jenis Pelanggaran</label>
                                                    <select name="pelanggaran_id" class="form-control select2" style="width:100%;" required>
                                                        <option value="">Pilih Pelanggaran...</option>
                                                        <?php foreach($pelanggaran as $p): ?>
                                                            <?php if(!in_array($p->pelanggaran_id, $kesiangan_ids)): ?>
                                                                <option value="<?= $p->pelanggaran_id ?>"><?= $p->pelanggaran_nama ?> (Poin: <?= $p->pelanggaran_point ?>)</option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group mb-4">
                                                    <label class="mb-2 text-muted">Keterangan Tambahan (Opsional)</label>
                                                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Tidak pakai dasi dan sabuk">
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm" style="border-radius: 8px;">
                                                    <i class="bi bi-save me-1"></i> Simpan Catatan Penampilan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- RIGHT COLUMN: Preview -->
                                <div class="col-md-7">
                                    <div class="card shadow-sm border-0 mb-4">
                                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                                            <h6 class="mb-0 fw-bold text-primary">Preview Siswa Terpilih</h6>
                                        </div>
                                        <div class="card-body">
                                            <div id="preview-siswa-penampilan" class="text-center p-4 border rounded" style="background:#f8f9fa;">
                                                <div class="text-muted my-3"><i class="bi bi-person-bounding-box" style="font-size: 2rem;"></i><br>Pilih siswa untuk melihat foto.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB GURU ABSEN -->
                        <div class="tab-pane fade" id="guruabsen" role="tabpanel" aria-labelledby="guruabsen-tab">
                            <div class="row">
                                <div class="col-md-5 border-right">
                                    <h5 class="mb-3">Catat Guru Tidak Hadir</h5>
                                    <form action="<?= base_url('piket/simpan_guru_absen') ?>" method="POST">
                                        <div class="form-group mb-3">
                                            <label class="fw-bold mb-2">Guru</label>
                                            <select name="guru_id_absen" class="form-control select2" style="width:100%;" required>
                                                <option value="">Pilih Guru</option>
                                                <?php foreach($guru as $g): ?>
                                                    <option value="<?= $g->guru_id ?>"><?= $g->guru_namalengkap ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="fw-bold mb-2">Keterangan Absen</label>
                                            <select name="keterangan" class="form-control select2" style="width:100%;" required>
                                                <option value="Sakit">Sakit</option>
                                                <option value="Izin">Izin</option>
                                                <option value="Tanpa Keterangan">Tanpa Keterangan</option>
                                                <option value="Dinas Luar">Dinas Luar</option>
                                            </select>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="fw-bold mb-2">Kelas yang Ditinggalkan (Opsional)</label>
                                            <select name="rombel_id" class="form-control select2" style="width:100%;">
                                                <option value="">-- Pilih Kelas --</option>
                                                <?php foreach($rombel as $r): ?>
                                                    <option value="<?= $r->rombel_id ?>"><?= $r->rombel_nama ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="fw-bold mb-2">Jam Ke (Opsional)</label>
                                            <input type="text" name="jam_ke" class="form-control" placeholder="Contoh: 1-3">
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="fw-bold mb-2">Tugas yang Diberikan (Jika Ada)</label>
                                            <textarea name="tugas" class="form-control" rows="3" placeholder="Contoh: Mengerjakan LKS hal 20"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm" style="border-radius: 8px;">
                                            <i class="bi bi-save me-1"></i> Simpan Catatan Guru
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-7">
                                    <h5 class="mb-3">Daftar Guru Tidak Hadir Hari Ini</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-striped align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Nama Guru</th>
                                                    <th>Kelas & Jam</th>
                                                    <th>Ket</th>
                                                    <th>Tugas</th>
                                                    <th>Opsi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if(empty($guru_absen)): ?>
                                                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data.</td></tr>
                                                <?php else: ?>
                                                    <?php foreach($guru_absen as $ga): ?>
                                                    <tr>
                                                        <td class="fw-bold text-primary"><?= $ga->nama_guru ?></td>
                                                        <td>
                                                            <?php if(!empty($ga->rombel_nama)): ?>
                                                                <span class="badge bg-info text-dark mb-1"><?= $ga->rombel_nama ?></span><br>
                                                            <?php endif; ?>
                                                            <?php if(!empty($ga->jam_ke)): ?>
                                                                <small class="text-muted"><i class="bi bi-clock"></i> Jam: <?= $ga->jam_ke ?></small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><span class="badge bg-secondary"><?= $ga->keterangan ?></span></td>
                                                        <td style="font-size: 0.9em;"><?= nl2br(htmlspecialchars($ga->tugas)) ?></td>
                                                        <td>
                                                            <a href="<?= base_url('piket/hapus_guru_absen/'.$ga->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus catatan ini?')"><i class="bi bi-trash"></i></a>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB SISWA ABSEN -->
                        <div class="tab-pane fade" id="siswaabsen" role="tabpanel" aria-labelledby="siswaabsen-tab">
                            <div class="row">
                                <!-- LEFT COLUMN: Form -->
                                <div class="col-md-5">
                                    <div class="card shadow-sm border-0 mb-4 mb-md-0">
                                        <div class="card-body p-4">
                                            <div class="form-group mb-3">
                                                <label class="fw-bold mb-2">Pilih Kelas</label>
                                                <select id="kelas_select_absen" class="form-control select2" style="width:100%;">
                                                    <option value="">-- Pilih Kelas Terlebih Dahulu --</option>
                                                    <?php foreach($rombel as $r): ?>
                                                        <option value="<?= $r->rombel_id ?>"><?= $r->rombel_nama ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            
                                            <div id="siswa_list_container" class="mt-4" style="display: none;">
                                                <h6 class="fw-bold mb-3 text-primary">Daftar Siswa <span id="nama_kelas_label"></span></h6>
                                                <div class="list-group" id="siswa_list_group" style="max-height: 500px; overflow-y: auto;">
                                                    <!-- Javascript will populate this -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- RIGHT COLUMN: Table -->
                                <div class="col-md-7">
                                    
                                    <div class="card shadow-sm border-0">
                                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                                            <h6 class="mb-0 fw-bold text-success">Daftar Siswa Tidak Hadir Hari Ini</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-borderless table-striped align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="rounded-start">Nama Siswa</th>
                                                            <th>Kelas</th>
                                                            <th>Keterangan</th>
                                                            <th class="rounded-end">Opsi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tabel_siswa_absen_tbody">
                                                        <?php if(empty($siswa_absen)): ?>
                                                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                                                        <?php else: ?>
                                                            <?php foreach($siswa_absen as $sa): ?>
                                                            <tr>
                                                                <td class="fw-bold text-primary"><?= $sa->nama_siswa ?></td>
                                                                <td><span class="badge bg-info text-dark"><?= $sa->rombel_nama ?></span></td>
                                                                <td>
                                                                    <?php 
                                                                        $badgeClass = 'bg-secondary';
                                                                        if(strtolower($sa->keterangan) == 'sakit') $badgeClass = 'bg-warning text-dark';
                                                                        if(strtolower($sa->keterangan) == 'izin') $badgeClass = 'bg-info text-dark';
                                                                        if(strtolower($sa->keterangan) == 'alpa' || strtolower($sa->keterangan) == 'bolos') $badgeClass = 'bg-danger';
                                                                    ?>
                                                                    <span class="badge <?= $badgeClass ?>"><?= $sa->keterangan ?></span>
                                                                </td>
                                                                <td>
                                                                    <a href="<?= base_url('piket/hapus_siswa_absen/'.$sa->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus catatan ini?')"><i class="bi bi-trash"></i></a>
                                                                </td>
                                                            </tr>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- HTML5-QRCode Library -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Inisialisasi Select2 biasa
    if($.fn.select2) {
        $('.select2').select2({
            width: '100%'
        });

        // Templating foto untuk Select2-siswa
        function formatSiswa(siswa) {
            if (!siswa.id) { return siswa.text; }
            var option = $(siswa.element);
            var fotoUrl = option.data('foto');
            var nama = option.data('nama') || 'Siswa';
            
            var fallbackAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(nama) + '&background=eef2ff&color=3b82f6&bold=true';
            var finalSrc = fotoUrl ? fotoUrl : fallbackAvatar;
            
            var $siswa = $(
                '<span class="d-flex align-items-center"><img src="' + finalSrc + '" class="img-thumbnail me-2" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;" onerror="this.onerror=null; this.src=\'' + fallbackAvatar + '\';" /> <span style="white-space: normal; line-height: 1.2;">' + siswa.text + '</span></span>'
            );
            return $siswa;
        }



        $('#nim_select_penampilan').select2({
            width: '100%',
            templateResult: formatSiswa,
            templateSelection: formatSiswa
        }).on('change', function() {
            var selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                updatePreviewSiswaPenampilan(selectedOption);
            }
        });

        // Setup filter by kelas for Siswa Absen
        var allSiswaOptions = $('#nim_select_absen option').clone();
        
        $('#kelas_select_absen').select2({
            width: '100%'
        }).on('change', function() {
            var selectedRombelId = $(this).val();
            var $siswaSelect = $('#nim_select_absen');
            
            $siswaSelect.empty();
            if (selectedRombelId) {
                $siswaSelect.append('<option value="">Pilih Siswa</option>');
                allSiswaOptions.each(function() {
                    if ($(this).attr('data-rombel-id') == selectedRombelId || $(this).val() == "") {
                        if ($(this).val() !== "") {
                            $siswaSelect.append($(this).clone());
                        }
                    }
                });
                $siswaSelect.prop('disabled', false);
            } else {
                $siswaSelect.append('<option value="">Pilih Kelas Terlebih Dahulu</option>');
                $siswaSelect.prop('disabled', true);
            }
            
            // Re-initialize select2 for the dynamic options
            $siswaSelect.select2({
                width: '100%',
                templateResult: formatSiswa,
                templateSelection: formatSiswa
            });
            $siswaSelect.val('').trigger('change');
            $('#preview-siswa-absen').html('<div class="text-muted my-3"><i class="bi bi-person-bounding-box" style="font-size: 2rem;"></i><br>Pilih kelas lalu pilih siswa.</div>');
        });



    } // End if($.fn.select2)

    // Update foto preview kesiangan
    function updatePreviewSiswa(option) {
        var fotoUrl = option.data('foto');
        var nama = option.data('nama') || '';
        var kelas = option.data('kelas') || '';
        var nis = option.val() || '';
        
        var fallbackAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(nama) + '&background=eef2ff&color=3b82f6&bold=true&size=150';
        var finalSrc = fotoUrl ? fotoUrl : fallbackAvatar;

        $('#preview-siswa').html(`
            <img src="${finalSrc}" class="img-thumbnail mb-3 mx-auto shadow-sm" style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px;" onerror="this.onerror=null; this.src='${fallbackAvatar}'" />
            <h5 class="mb-1">${nama}</h5>
            <div class="badge bg-primary mb-2">${kelas}</div>
            <p class="text-muted mb-0">NIS: ${nis}</p>
        `);
    }

    // Update foto preview penampilan
    function updatePreviewSiswaPenampilan(option) {
        var fotoUrl = option.data('foto');
        var nama = option.data('nama') || '';
        var kelas = option.data('kelas') || '';
        var nis = option.val() || '';
        
        var fallbackAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(nama) + '&background=eef2ff&color=3b82f6&bold=true&size=150';
        var finalSrc = fotoUrl ? fotoUrl : fallbackAvatar;

        $('#preview-siswa-penampilan').html(`
            <img src="${finalSrc}" class="img-thumbnail mb-3 mx-auto shadow-sm" style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px;" onerror="this.onerror=null; this.src='${fallbackAvatar}'" />
            <h5 class="mb-1">${nama}</h5>
            <div class="badge bg-primary mb-2">${kelas}</div>
            <p class="text-muted mb-0">NIS: ${nis}</p>
        `);
    }

    // Data untuk Siswa Absen Bulk
    const semuaSiswa = <?php 
        $siswaData = [];
        foreach($siswa as $s) {
            $foto_url = (!empty($s->foto) && file_exists(FCPATH.'assets/foto_siswa/'.$s->foto)) ? base_url('assets/foto_siswa/'.$s->foto) : "";
            $siswaData[] = [
                'nim' => $s->nim,
                'nama' => htmlspecialchars($s->nama, ENT_QUOTES),
                'rombel_id' => $s->rombel_id,
                'foto' => $foto_url
            ];
        }
        echo json_encode($siswaData);
    ?>;

    const kesianganHariIni = <?php
        $kData = [];
        foreach($kesiangan_hari_ini as $k) {
            $kData[] = $k->nim;
        }
        echo json_encode($kData);
    ?>;

    const siswaAbsenHariIni = <?php
        $absenData = [];
        foreach($siswa_absen as $sa) {
            $absenData[$sa->nim] = strtolower($sa->keterangan);
        }
        // Pastikan mengembalikan array asosiatif (object JS) meskipun kosong
        echo json_encode((object)$absenData);
    ?>;

    $('#kelas_select_absen').on('change', function() {
        const rombel_id = $(this).val();
        const rombel_nama = $(this).find("option:selected").text();
        if (!rombel_id) {
            $('#siswa_list_container').hide();
            return;
        }
        
        $('#nama_kelas_label').text(rombel_nama);
        const filterSiswa = semuaSiswa.filter(s => s.rombel_id == rombel_id);
        
        let html = '';
        filterSiswa.forEach(s => {
            let status = siswaAbsenHariIni[s.nim] || '';
            let btnS = status == 'sakit' ? 'btn-warning text-dark' : 'btn-outline-warning';
            let btnI = status == 'izin' ? 'btn-info text-dark' : 'btn-outline-info';
            let btnA = (status == 'alpa' || status == 'bolos') ? 'btn-danger' : 'btn-outline-danger';
            let btnBatal = status ? `<button type="button" class="btn btn-sm btn-outline-secondary btn-absen" data-nim="${s.nim}" data-ket="batal" title="Batalkan/Hadir"><i class="bi bi-arrow-counterclockwise"></i></button>` : '';
            
            html += `
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">${s.nama}</div>
                    <small class="text-muted">${s.nim}</small>
                </div>
                <div class="btn-group shadow-sm" role="group">
                    <button type="button" class="btn btn-sm ${btnS} btn-absen fw-bold" data-nim="${s.nim}" data-ket="sakit">S</button>
                    <button type="button" class="btn btn-sm ${btnI} btn-absen fw-bold" data-nim="${s.nim}" data-ket="izin">I</button>
                    <button type="button" class="btn btn-sm ${btnA} btn-absen fw-bold" data-nim="${s.nim}" data-ket="alpa">A</button>
                    ${btnBatal}
                </div>
            </div>
            `;
        });
        
        if(filterSiswa.length == 0) {
            html = '<div class="alert alert-info border-0 shadow-sm"><i class="bi bi-info-circle me-2"></i>Tidak ada siswa di kelas ini.</div>';
        }
        
        $('#siswa_list_group').html(html);
        $('#siswa_list_container').fadeIn();
    });

    // Kesiangan Kelas Select
    $('#kelas_select_kesiangan').on('change', function() {
        const rombel_id = $(this).val();
        const rombel_nama = $(this).find("option:selected").text();
        if (!rombel_id) {
            $('#siswa_list_container_kesiangan').hide();
            return;
        }
        
        $('#nama_kelas_label_kesiangan').text(rombel_nama);
        const filterSiswa = semuaSiswa.filter(s => s.rombel_id == rombel_id);
        
        let html = '';
        filterSiswa.forEach(s => {
            let isKesiangan = kesianganHariIni.includes(s.nim);
            let btnKesiangan = isKesiangan 
                ? `<button type="button" class="btn btn-sm btn-success fw-bold shadow-sm" disabled><i class="bi bi-check-circle me-1"></i>Sudah Kesiangan</button>`
                : `<button type="button" class="btn btn-sm btn-outline-primary btn-kesiangan-cepat fw-bold shadow-sm" data-nim="${s.nim}"><i class="bi bi-clock-history me-1"></i>Kesiangan</button>`;

            html += `
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">${s.nama}</div>
                    <small class="text-muted">${s.nim}</small>
                </div>
                ${btnKesiangan}
            </div>
            `;
        });
        
        if(filterSiswa.length == 0) {
            html = '<div class="alert alert-info border-0 shadow-sm"><i class="bi bi-info-circle me-2"></i>Tidak ada siswa di kelas ini.</div>';
        }
        
        $('#siswa_list_group_kesiangan').html(html);
        $('#siswa_list_container_kesiangan').fadeIn();
    });

    $(document).on('click', '.btn-absen', function() {
        let btn = $(this);
        let nim = btn.data('nim');
        let ket = btn.data('ket');
        let group = btn.closest('.btn-group');
        
        group.find('.btn').prop('disabled', true);
        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        
        $.ajax({
            url: '<?= base_url('piket/simpan_siswa_absen_ajax') ?>',
            type: 'POST',
            data: { nim: nim, keterangan: ket },
            dataType: 'json',
            success: function(res) {
                if(res.status) {
                    if(ket == 'batal') {
                        delete siswaAbsenHariIni[nim];
                    } else {
                        siswaAbsenHariIni[nim] = ket;
                    }
                    // Refresh the right side table by fetching the page again silently
                    $.get(window.location.href, function(html) {
                        var newTbody = $(html).find('#tabel_siswa_absen_tbody').html();
                        $('#tabel_siswa_absen_tbody').html(newTbody);
                    });
                    
                    showAlert('success', 'Tersimpan otomatis: ' + btn.closest('.list-group-item').find('.fw-bold').text());
                    $('#kelas_select_absen').trigger('change');
                }
            },
            error: function() {
                showAlert('danger', 'Gagal menyimpan data.');
                group.find('.btn').prop('disabled', false);
                // Kembalikan tulisan tombol
                $('#kelas_select_absen').trigger('change');
            }
        });
    });

    // --- FITUR BARCODE SCANNER & AJAX ---
    
    let barcodeInput = document.getElementById('barcode_input');
    
    // Reusable function to post kesiangan
    function postKesiangan(nim) {
        let pelanggaran_id = $('#jenis_kesiangan').val() || 53;
        return $.ajax({
            url: '<?= base_url('piket/simpan_pelanggaran_ajax') ?>',
            type: 'POST',
            data: { jenis_form: 'kesiangan', nim: nim, pelanggaran_id: pelanggaran_id, keterangan: '' },
            dataType: 'json'
        });
    }

    $(document).on('click', '.btn-kesiangan-cepat', function() {
        let btn = $(this);
        let nim = btn.data('nim');
        
        btn.prop('disabled', true);
        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        
        postKesiangan(nim).done(function(response) {
            if(response.status === 'success') {
                showAlert('success', response.message);
                
                kesianganHariIni.push(response.data.nim);

                // Tambahkan ke tabel riwayat
                if($('#empty-recent').length > 0) {
                    $('#empty-recent').closest('tr').remove();
                }
                
                let row = `<tr>
                    <td>${response.data.waktu}</td>
                    <td>${response.data.nim}</td>
                    <td>${response.data.nama}</td>
                    <td><span class="badge bg-warning text-dark">${response.data.poin} Poin</span></td>
                    <td>${response.data.keterangan ? response.data.keterangan : '-'}</td>
                </tr>`;
                $('#tabel-kesiangan-recent tbody').prepend(row);
                
                btn.html('<i class="bi bi-check-circle me-1"></i>Sudah Kesiangan').removeClass('btn-outline-primary').addClass('btn-success').prop('disabled', true);
            } else {
                showAlert('danger', response.message);
                btn.html('<i class="bi bi-clock-history me-1"></i>Kesiangan').prop('disabled', false);
            }
        }).fail(function() {
            showAlert('danger', 'Gagal menyimpan data.');
            btn.html('<i class="bi bi-clock-history me-1"></i>Kesiangan').prop('disabled', false);
        });
    });

    barcodeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            let scannedNis = this.value.trim();
            if (scannedNis !== '') {
                postKesiangan(scannedNis).done(function(response) {
                    if(response.status === 'success') {
                        showAlert('success', response.message);
                        
                        $('#empty-recent').closest('tr').remove();
                        let row = `<tr>
                            <td>${response.data.waktu}</td>
                            <td>${response.data.nim}</td>
                            <td>${response.data.nama}</td>
                            <td><span class="badge bg-warning text-dark">${response.data.poin} Poin</span></td>
                            <td>-</td>
                        </tr>`;
                        $('#tabel-kesiangan-recent tbody').prepend(row);
                        
                        barcodeInput.value = '';
                    } else {
                        showAlert('danger', response.message);
                    }
                }).fail(function() {
                    showAlert('danger', 'Gagal menyimpan data kesiangan.');
                });
            }
        }
    });

    function showAlert(type, message) {
        var alertDiv = $('#ajax-alert');
        alertDiv.html(`<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`).show();
        
        // Auto hide setelah 3 detik
        setTimeout(() => alertDiv.fadeOut(), 3000);
    }

    // --- HTML5 QR CODE KAMERA SCANNER ---
    var html5QrcodeScanner = null;

    $('#kameraModal').on('shown.bs.modal', function () {
        if (!html5QrcodeScanner) {
            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", { fps: 10, qrbox: {width: 250, height: 250} }, /* verbose= */ false);
            
            html5QrcodeScanner.render(function(decodedText, decodedResult) {
                // Success callback
                console.log(`Code matched = ${decodedText}`);
                $('#barcode_input').val(decodedText);
                
                // Tutup modal
                $('#kameraModal').modal('hide');
                
                // Trigger proses seolah-olah ditekan Enter di input barcode
                let e = $.Event('keypress');
                e.which = 13; // Enter key
                e.keyCode = 13;
                e.key = "Enter";
                $('#barcode_input').trigger(e);

            }, function(error) {
                // Error callback, biarkan berjalan
            });
        }
    });

    $('#kameraModal').on('hidden.bs.modal', function () {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().catch(error => {
                console.error("Failed to clear html5QrcodeScanner. ", error);
            });
            html5QrcodeScanner = null; // Reset agar bisa re-init
        }
        $('#barcode_input').focus();
    });
});
</script>
