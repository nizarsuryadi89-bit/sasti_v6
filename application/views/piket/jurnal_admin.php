<style>
    .piket-admin-container {
        padding: 2rem;
        background: #f8f9fa;
        min-height: 100vh;
    }
    


    .report-card {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: transform 0.2s;
    }
    
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    
    .table-container {
        max-height: 400px;
        overflow-y: auto;
    }

    .table-container::-webkit-scrollbar {
        width: 6px;
    }
    
    .table-container::-webkit-scrollbar-track {
        background: #f1f1f1; 
        border-radius: 10px;
    }
    
    .table-container::-webkit-scrollbar-thumb {
        background: #c1c1c1; 
        border-radius: 10px;
    }
</style>

<div class="content-wrapper piket-admin-container">
    <!-- Header Section -->
    <?php ob_start(); ?>
    <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap">
        <form method="GET" action="<?= base_url('piket/jurnal') ?>" class="m-0 d-flex gap-2 align-items-center">
            <span class="fw-bold text-white fs-6 d-none d-md-block"><?= $hari_ini ?>, <?= date('d M Y', strtotime($tanggal_ini)) ?></span>
            <input type="date" name="tanggal" value="<?= $tanggal_ini ?>" class="form-control form-control-sm rounded-pill border-0 shadow-sm px-3 fw-bold" style="width: 140px; background: rgba(255,255,255,0.9); color: #333;" onchange="this.form.submit()" title="Pilih Tanggal Lain">
        </form>
        <a href="<?= base_url('piket/jadwal') ?>" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm fw-bold text-primary">
            <i class="bi bi-gear-fill me-1"></i> Pengaturan
        </a>
    </div>
    <?php $actions = ob_get_clean(); ?>
    <?php $this->load->view('components/header', [
        'title' => '<i class="bi bi-clipboard2-data me-2"></i> Laporan Realtime Jurnal Piket',
        'subtitle' => 'Rekapitulasi data hasil inputan guru piket hari ini',
        'actions' => $actions
    ]); ?>

    <div class="row g-4">
        <!-- 1. KESIANGAN -->
        <div class="col-lg-6">
            <div class="report-card">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Siswa Kesiangan</h5>
                            <small class="text-muted">Total: <?= count($kesiangan) ?> Siswa</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-container">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Poin</th>
                                    <th>Pencatat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($kesiangan)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kesiangan hari ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($kesiangan as $k): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $k->nama ?></td>
                                        <td><span class="badge bg-secondary"><?= $k->rombel_nama ?></span></td>
                                        <td><span class="badge bg-danger"><?= $k->pelanggaran_point ?></span></td>
                                        <?php
                                        $pencatat = $k->guru_nip;
                                        if (!empty($k->pencatat_guru)) {
                                            $pencatat = $k->pencatat_guru;
                                        } elseif (!empty($k->pencatat_admin)) {
                                            $pencatat = $k->pencatat_admin;
                                        }
                                        if (empty($pencatat)) {
                                            $pencatat = 'Sistem / Tidak Diketahui';
                                        }
                                        ?>
                                        <td><small class="text-muted"><?= $pencatat ?></small></td>
                                        <td class="text-end">
                                            <a href="<?= base_url('piket/hapus_pelanggaran_siswa/' . $k->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data kesiangan ini?');"><i class="bi bi-trash"></i></a>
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

        <!-- 2. PENAMPILAN -->
        <div class="col-lg-6">
            <div class="report-card">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-badge fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Semua Pelanggaran</h5>
                            <small class="text-muted">Total: <?= count($penampilan) ?> Pelanggaran</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-container">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Pelanggaran</th>
                                    <th>Kelas</th>
                                    <th>Pencatat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($penampilan)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pelanggaran hari ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($penampilan as $p): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $p->nama ?></td>
                                        <td><?= $p->pelanggaran_nama ?></td>
                                        <td><span class="badge bg-secondary"><?= $p->rombel_nama ?></span></td>
                                        <?php
                                        $pencatat = $p->guru_nip;
                                        if (!empty($p->pencatat_guru)) {
                                            $pencatat = $p->pencatat_guru;
                                        } elseif (!empty($p->pencatat_admin)) {
                                            $pencatat = $p->pencatat_admin;
                                        }
                                        if (empty($pencatat)) {
                                            $pencatat = 'Sistem / Tidak Diketahui';
                                        }
                                        ?>
                                        <td><small class="text-muted"><?= $pencatat ?></small></td>
                                        <td class="text-end">
                                            <a href="<?= base_url('piket/hapus_pelanggaran_siswa/' . $p->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus pelanggaran ini?');"><i class="bi bi-trash"></i></a>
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

        <!-- 3. SISWA ABSEN (KELAS) -->
        <div class="col-lg-6">
            <div class="report-card">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Siswa Tidak Hadir</h5>
                            <small class="text-muted">Total: <?= count($siswa_absen) ?> Siswa</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-container">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Keterangan</th>
                                    <th>Pencatat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($siswa_absen)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Semua siswa hadir atau belum dicatat.</td></tr>
                                <?php else: ?>
                                    <?php foreach($siswa_absen as $s): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $s->nama_siswa ?></td>
                                        <td><span class="badge bg-secondary"><?= $s->rombel_nama ?></span></td>
                                        <td>
                                            <?php
                                                $bg = 'bg-secondary';
                                                if($s->keterangan == 'Sakit') $bg = 'bg-info';
                                                else if($s->keterangan == 'Izin') $bg = 'bg-warning';
                                                else if($s->keterangan == 'Alpa' || $s->keterangan == 'Bolos') $bg = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $bg ?>"><?= $s->keterangan ?></span>
                                        </td>
                                        <td><small class="text-muted"><?= $s->nama_pencatat ?></small></td>
                                        <td class="text-end">
                                            <a href="<?= base_url('piket/hapus_siswa_absen/' . $s->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus absen siswa ini?');"><i class="bi bi-trash"></i></a>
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

        <!-- 4. GURU ABSEN -->
        <div class="col-lg-6">
            <div class="report-card">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-x fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">Guru Tidak Hadir / Izin</h5>
                            <small class="text-muted">Total: <?= count($guru_absen) ?> Guru</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-container">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>Nama Guru</th>
                                    <th>Ket</th>
                                    <th>Tugas</th>
                                    <th>Pencatat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($guru_absen)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada guru absen hari ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($guru_absen as $g): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $g->nama_guru ?></td>
                                        <td><span class="badge bg-primary"><?= $g->keterangan ?></span></td>
                                        <td><small class="text-muted"><?= $g->tugas ?></small></td>
                                        <td><small class="text-muted"><?= $g->nama_pencatat ?></small></td>
                                        <td class="text-end">
                                            <a href="<?= base_url('piket/hapus_guru_absen/' . $g->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus absen guru ini?');"><i class="bi bi-trash"></i></a>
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

    <!-- REKAP PER KELAS -->
    <div class="row mt-4 mb-4">
        <div class="col-12">
            <div class="report-card border border-dark rounded-3 shadow-sm">
                <div class="card-header bg-white border-bottom pt-3 pb-3 px-4">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-table me-2"></i> Rekap Per Kelas</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle mb-0" style="border-color: #dee2e6;">
                            <thead class="table-light text-dark fw-bold">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="25%">Kelas</th>
                                    <th width="35%">Jumlah kesiangan</th>
                                    <th width="35%">Jumlah Semua Pelanggaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_kesiangan = 0;
                                $total_penampilan = 0;
                                $max_kesiangan = 0;
                                $max_penampilan = 0;

                                if(!empty($rekap_kelas)){
                                    foreach($rekap_kelas as $rk) {
                                        if ($rk->jumlah_kesiangan > $max_kesiangan) $max_kesiangan = $rk->jumlah_kesiangan;
                                        if ($rk->jumlah_penampilan > $max_penampilan) $max_penampilan = $rk->jumlah_penampilan;
                                    }
                                }

                                if(empty($rekap_kelas)): 
                                ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data rekap per kelas hari ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($rekap_kelas as $index => $rk): 
                                        $total_kesiangan += $rk->jumlah_kesiangan;
                                        $total_penampilan += $rk->jumlah_penampilan;
                                        
                                        $hl_k = ($rk->jumlah_kesiangan > 0 && $rk->jumlah_kesiangan == $max_kesiangan) ? 'text-danger fw-bold bg-danger bg-opacity-10' : '';
                                        $hl_p = ($rk->jumlah_penampilan > 0 && $rk->jumlah_penampilan == $max_penampilan) ? 'text-danger fw-bold bg-danger bg-opacity-10' : '';
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td class="fw-bold"><?= $rk->kelas ?></td>
                                        <td class="<?= $hl_k ?>"><?= $rk->jumlah_kesiangan ?> Siswa</td>
                                        <td class="<?= $hl_p ?>"><?= $rk->jumlah_penampilan ?> Siswa</td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr class="fw-bold bg-light" style="font-size: 1.05rem;">
                                        <td colspan="2">Jumlah</td>
                                        <td><?= $total_kesiangan ?> Siswa</td>
                                        <td><?= $total_penampilan ?> Siswa</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
