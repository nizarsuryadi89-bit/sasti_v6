<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-4"><i class="bi bi-person-circle"></i> Data Absensi Siswa</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?= base_url('profile') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Profil
            </a>
        </div>
    </div>
    
    <?php if ($siswa): ?>
        <!-- Informasi Siswa yang Login -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        <?php
                        $jenis_kelamin_display = ($siswa['jenis_kelamin']=='l') ? 'Laki-laki' : 'Perempuan';
                        $foto = !empty($siswa['foto']) ? $siswa['foto'] : 'default.jpg';
                        $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                        if (!file_exists($foto_path) || empty($siswa['foto'])) {
                            $foto = 'default.jpg';
                        }
                        ?>
                        <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" 
                             alt="Foto Siswa" 
                             class="img-fluid rounded-circle shadow-sm" 
                             style="width:120px; height:120px; object-fit:cover; border:4px solid #fff;">
                    </div>
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="text-primary mb-3"><?= htmlspecialchars($siswa['nama']) ?></h4>
                                <div class="info-item mb-2">
                                    <i class="bi bi-card-text text-primary"></i>
                                    <strong>NIS:</strong> <?= htmlspecialchars($siswa['nim']) ?>
                                </div>
                                <div class="info-item mb-2">
                                    <i class="bi bi-mortarboard text-success"></i>
                                    <strong>Kelas:</strong> <?= htmlspecialchars($siswa['rombel_nama']) ?>
                                </div>
                                <div class="info-item mb-2">
                                    <i class="bi bi-gender-ambiguous text-info"></i>
                                    <strong>Jenis Kelamin:</strong> <?= htmlspecialchars($jenis_kelamin_display) ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-2">
                                    <i class="bi bi-calendar-event text-warning"></i>
                                    <strong>TTL:</strong> <?= htmlspecialchars($siswa['tempat_lahir']) ?>, <?= date('d/m/Y', strtotime($siswa['tgl_lahir'])) ?>
                                </div>
                                <div class="info-item mb-2">
                                    <i class="bi bi-geo-alt text-danger"></i>
                                    <strong>Alamat:</strong> <?= htmlspecialchars($siswa['alamat_lengkap']) ?>
                                </div>
                                <div class="info-item mb-2">
                                    <i class="bi bi-pray text-success"></i>
                                    <strong>Agama:</strong> <?= htmlspecialchars($siswa['agama'] ?? '-') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> Data profil tidak ditemukan.
        </div>
    <?php endif; ?>
</div>

<?php if ($siswa): ?>
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="mb-4"><i class="bi bi-calendar-check"></i> Riwayat Absensi & Izin</h2>
            <?php if (isset($periode) && $periode == 'custom'): ?>
                <p class="text-muted mb-0">
                    <i class="bi bi-calendar-range"></i> 
                    Menampilkan data dari: <strong><?= date('d/m/Y', strtotime($start_date)) ?></strong> 
                    sampai: <strong><?= date('d/m/Y', strtotime($end_date)) ?></strong>
                </p>
            <?php elseif (isset($nama_bulan)): ?>
                <p class="text-muted mb-0">
                    <i class="bi bi-calendar-event"></i> 
                    Menampilkan data untuk: <strong><?= $nama_bulan ?></strong>
                </p>
            <?php endif; ?>
        </div>
        <div class="col-md-6 text-end">
            <div class="btn-group" role="group">
                <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-calendar-week"></i> Semua
                </a>
                <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?bulan=<?= date('m') ?>" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-calendar-month"></i> Bulan Ini
                </a>
                <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?bulan=<?= date('m', strtotime('-1 month')) ?>" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-calendar-minus"></i> Bulan Lalu
                </a>
                <a href="<?= base_url('profile/detail_absen_juli_2025/' . $siswa['nim']) ?>" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-calendar-range"></i> Juli 2025 - Sekarang
                </a>
            </div>
        </div>
    </div>
    
    <!-- Form Filter Tanggal Custom -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-funnel"></i> Filter Tanggal Custom</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>" method="get" class="row g-3">
                        <div class="col-md-4">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?= isset($start_date) ? $start_date : '2025-07-01' ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="end_date" class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?= isset($end_date) ? $end_date : date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filter Data
                            </button>
                        </div>
                    </form>
                    
                    <!-- Tombol Shortcut Periode -->
                    <div class="mt-3">
                        <small class="text-muted">Shortcut periode:</small>
                        <div class="btn-group btn-group-sm mt-1" role="group">
                            <a href="<?= base_url('profile/detail_absen_juli_2025/' . $siswa['nim']) ?>" class="btn btn-outline-secondary">
                                Juli 2025 - Sekarang
                            </a>
                            <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?start_date=<?= date('Y-01-01') ?>&end_date=<?= date('Y-m-d') ?>" class="btn btn-outline-secondary">
                                Tahun <?= date('Y') ?>
                            </a>
                            <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?start_date=<?= date('Y-m-01') ?>&end_date=<?= date('Y-m-d') ?>" class="btn btn-outline-secondary">
                                Bulan Ini
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Absensi -->
    <?php if (!empty($absen)): ?>
    <div class="row mb-4">
        <div class="col-md-2 mb-3">
            <div class="card bg-primary text-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check fs-2"></i>
                    <h5 class="mt-2"><?= count($absen) ?></h5>
                    <p class="mb-0">Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-warning text-dark border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-envelope-open fs-2"></i>
                    <h5 class="mt-2"><?= count(array_filter($absen, function($a) { return $a->keterangan_absen == 'i'; })) ?></h5>
                    <p class="mb-0">Izin</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-info text-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-heart-pulse fs-2"></i>
                    <h5 class="mt-2"><?= count(array_filter($absen, function($a) { return $a->keterangan_absen == 's'; })) ?></h5>
                    <p class="mb-0">Sakit</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-danger text-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle fs-2"></i>
                    <h5 class="mt-2"><?= count(array_filter($absen, function($a) { return $a->keterangan_absen == 'a'; })) ?></h5>
                    <p class="mb-0">Tanpa Keterangan</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-success text-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle fs-2"></i>
                    <h5 class="mt-2"><?= count(array_filter($absen, function($a) { return $a->keterangan_absen == 'd'; })) ?></h5>
                    <p class="mb-0">Dispensasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-secondary text-white border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-alarm fs-2"></i>
                    <h5 class="mt-2"><?= count(array_filter($absen, function($a) { return $a->keterangan_absen == 'k'; })) ?></h5>
                    <p class="mb-0">Kesiangan</p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0"><i class="bi bi-table"></i> Data Absensi dari tbl_absen</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="15%">Tanggal</th>
                            <th class="text-center" width="15%">Waktu</th>
                            <th class="text-center" width="20%">Jenis Absensi</th>
                            <th class="text-center" width="25%">Alasan</th>
                            <th class="text-center" width="20%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($absen)): ?>
                            <?php $no = 1; foreach ($absen as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center">
                                        <strong><?= date('d/m/Y', strtotime($row->tanggal_absen ?? '')) ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <i class="bi bi-clock"></i> <?= date('H:i', strtotime($row->waktu_absen ?? '')) ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $keterangan = $row->keterangan_absen ?? '';
                                        $badge_class = '';
                                        $keterangan_text = '';
                                        $icon = '';
                                        
                                        switch($keterangan) {
                                            case 'i':
                                                $keterangan_text = 'Izin';
                                                $badge_class = 'bg-warning text-dark';
                                                $icon = 'bi-envelope-open';
                                                break;
                                            case 's':
                                                $keterangan_text = 'Sakit';
                                                $badge_class = 'bg-info text-white';
                                                $icon = 'bi-heart-pulse';
                                                break;
                                            case 'a':
                                                $keterangan_text = 'Tanpa Keterangan';
                                                $badge_class = 'bg-danger text-white';
                                                $icon = 'bi-exclamation-triangle';
                                                break;
                                            case 'k':
                                                $keterangan_text = 'Kesiangan';
                                                $badge_class = 'bg-danger text-white';
                                                $icon = 'bi-alarm';
                                                break;
                                            case 'd':
                                                $keterangan_text = 'Dispensasi';
                                                $badge_class = 'bg-success text-white';
                                                $icon = 'bi-check-circle';
                                                break;
                                            default:
                                                $keterangan_text = ucfirst($keterangan);
                                                $badge_class = 'bg-secondary text-white';
                                                $icon = 'bi-question-circle';
                                        }
                                        ?>
                                        <span class="badge <?= $badge_class ?>">
                                            <i class="bi <?= $icon ?>"></i> <?= $keterangan_text ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-chat-text text-muted"></i>
                                        <?= htmlspecialchars($row->alasan ?? '-') ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $today = date('Y-m-d');
                                        $absen_date = $row->tanggal_absen ?? '';
                                        
                                        if ($absen_date == $today) {
                                            echo '<span class="badge bg-success"><i class="bi bi-calendar-check"></i> Hari Ini</span>';
                                        } elseif ($absen_date < $today) {
                                            echo '<span class="badge bg-secondary"><i class="bi bi-calendar-minus"></i> Lalu</span>';
                                        } else {
                                            echo '<span class="badge bg-primary"><i class="bi bi-calendar-plus"></i> Mendatang</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    <h5>Belum ada data absensi</h5>
                                    <p class="mb-0">Riwayat absensi dan izin akan muncul di sini.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Informasi Tambahan -->
    <?php if (!empty($absen)): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Tambahan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="bi bi-calendar-range text-primary fs-1"></i>
                                <h6 class="mt-2">Periode Data</h6>
                                <p class="text-muted mb-0">
                                    <?php if (isset($periode) && $periode == 'custom'): ?>
                                        <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?>
                                        <br><small>(<?= (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1 ?> hari)</small>
                                    <?php elseif (isset($nama_bulan)): ?>
                                        <?= $nama_bulan ?>
                                    <?php else: ?>
                                        Semua Data
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="bi bi-clock-history text-success fs-1"></i>
                                <h6 class="mt-2">Terakhir Update</h6>
                                <p class="text-muted mb-0">
                                    <?php 
                                    $terakhir = end($absen);
                                    if ($terakhir) {
                                        echo date('d/m/Y H:i', strtotime($terakhir->waktu_absen ?? $terakhir->tanggal_absen));
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="bi bi-database text-info fs-1"></i>
                                <h6 class="mt-2">Sumber Data</h6>
                                <p class="text-muted mb-0">tbl_absen</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<style>
.info-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-item i {
    width: 20px;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card {
    border-radius: 15px;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.8rem;
}

.btn-group .btn {
    border-radius: 8px;
    margin: 0 2px;
}

.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.fs-1 {
    font-size: 2.5rem !important;
}

@media (max-width: 768px) {
    .btn-group .btn {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
    }
}

.form-control[type="date"] {
    border-radius: 8px;
}

.btn-group-sm .btn {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.card-header.bg-light {
    background-color: #f8f9fa !important;
    border-bottom: 1px solid #dee2e6;
}
</style>
