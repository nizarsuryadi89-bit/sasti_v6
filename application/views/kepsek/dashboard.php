<style>
    .kepsek-dashboard {
        background-color: #f4f7f6;
        padding: 2rem;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }

    .kepsek-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 16px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.2);
        position: relative;
        overflow: hidden;
    }

    .kepsek-header::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .summary-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 1.5rem;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
    }

    .summary-card .icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 1rem;
    }

    .bg-soft-danger {
        background: #ffe2e5;
        color: #f64e60;
    }

    .bg-soft-success {
        background: #c9f7f5;
        color: #1bc5bd;
    }

    .bg-soft-primary {
        background: #e1e9ff;
        color: #3699ff;
    }

    .bg-soft-warning {
        background: #fff4de;
        color: #ffa800;
    }

    .bg-soft-info {
        background: #e1f0ff;
        color: #009ef7;
    }

    .bg-soft-dark {
        background: #ebedf3;
        color: #181c32;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #181c32;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #a1a5b7;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .progress-bar-custom {
        height: 8px;
        border-radius: 4px;
        background-color: #ebedf3;
        overflow: hidden;
        margin-top: 1rem;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
    }

    .table-custom {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }

    .table-custom thead th {
        background-color: #f9f9f9;
        color: #5e6278;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #ebedf3;
        padding: 1rem;
    }

    .table-custom tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: #3f4254;
        border-bottom: 1px dashed #ebedf3;
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }
</style>

<!-- MOBILE LAYOUT -->
<div class="d-block d-md-none"
    style="background-color: #f8f9fa; min-height: 100vh; padding-bottom: 80px; margin-top: -15px;">
    <!-- Dark Header Area -->
    <div
        style="background-color: #1c2331; padding: 30px 20px 60px 20px; text-align: center; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px;">
        <div class="position-relative d-inline-block mt-3">
            <?php
            $foto_user = $this->session->userdata('foto') ? $this->session->userdata('foto') : 'default.jpg';
            $foto_path_user = FCPATH . 'assets/foto_guru/' . $foto_user;
            if (!file_exists($foto_path_user)) {
                $foto_user = 'default.jpg';
            }
            ?>
            <img src="<?= base_url('assets/foto_guru/' . $foto_user) ?>"
                class="rounded-circle border border-4 border-white shadow-sm"
                style="width: 90px; height: 90px; object-fit: cover; background: white;"
                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($this->session->userdata('nama') ?? $this->session->userdata('username')) ?>&background=random';">
            <div class="position-absolute bg-success rounded-circle border border-2 border-white"
                style="width: 16px; height: 16px; bottom: 5px; right: 5px;"></div>
        </div>
        <h4 class="text-white fw-bold mt-3 mb-1">
            <?= htmlspecialchars($this->session->userdata('nama') ?? $this->session->userdata('username')) ?></h4>
        <div class="text-white-50 small mb-2">Kepala Sekolah</div>
        <div class="badge rounded-pill"
            style="background-color: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); font-weight: normal; padding: 6px 15px;">
            <i class="bi bi-shield-check me-1"></i> <?= ucfirst($this->session->userdata('level')) ?></div>
    </div>

    <!-- Container for overlapping content -->
    <div class="container-fluid px-3" style="margin-top: -30px;">

        <!-- LAYANAN KEPALA SEKOLAH (Menu Grid) -->
        <div class="d-flex align-items-center mb-3 px-1 mt-2">
            <div style="width: 4px; height: 22px; background-color: #4f46e5; border-radius: 4px;" class="me-2"></div>
            <div class="fw-bold text-dark" style="font-size: 1.1rem;">Menu Utama</div>
        </div>

        <div class="row g-3 mb-4 px-1">
            <div class="col-4">
                <a href="<?= base_url('siswa') ?>"
                    class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center mb-2"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.75rem;">Siswa</span>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="<?= base_url('guru') ?>" class="card border-0 shadow-sm text-center text-decoration-none h-100"
                    style="border-radius: 16px;">
                    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center mb-2"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-person-badge fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.75rem;">Guru</span>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="<?= base_url('pelanggaran') ?>"
                    class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-4 d-flex align-items-center justify-content-center mb-2"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.75rem;">Pelanggaran</span>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="<?= base_url('reward') ?>"
                    class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-4 d-flex align-items-center justify-content-center mb-2"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-trophy fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.75rem;">Reward</span>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="<?= base_url('absensi_ppp') ?>"
                    class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-4 d-flex align-items-center justify-content-center mb-2"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-sun fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.75rem;">Absen PPP</span>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="<?= base_url('piket') ?>"
                    class="card border-0 shadow-sm text-center text-decoration-none h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-4 d-flex align-items-center justify-content-center mb-2"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-shield-check fs-4"></i>
                        </div>
                        <span class="text-dark fw-bold" style="font-size: 0.75rem;">Piket</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- STATISTIK MINGGUAN -->
        <div class="d-flex justify-content-between align-items-center mb-3 px-1 mt-4">
            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><i
                    class="bi bi-bar-chart-line text-primary me-2"></i> RINGKASAN MINGGUAN</div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 text-center">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-exclamation-triangle fs-5"></i>
                        </div>
                        <h4 class="fw-bold mb-0 text-dark">
                            <?= isset($pelanggaran->total_pelanggaran) ? $pelanggaran->total_pelanggaran : 0 ?></h4>
                        <div class="text-muted mt-1" style="font-size: 0.7rem; line-height: 1.1;">Siswa Melanggar</div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 text-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-award fs-5"></i>
                        </div>
                        <h4 class="fw-bold mb-0 text-dark">
                            <?= isset($reward->total_reward) ? $reward->total_reward : 0 ?></h4>
                        <div class="text-muted mt-1" style="font-size: 0.7rem; line-height: 1.1;">Siswa Berprestasi
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Penggunaan App -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center me-3"
                        style="width: 40px; height: 40px;">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark mb-0">Penggunaan Aplikasi</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Aktivitas input guru minggu ini</div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-end mt-3">
                    <div class="fs-3 fw-bold text-dark"><?= $penggunaan_app['sudah_menggunakan'] ?> <span
                            class="fs-5 text-muted fw-normal">/ <?= $penggunaan_app['total_guru'] ?> Guru</span></div>
                </div>
                <?php $pct = $penggunaan_app['total_guru'] > 0 ? ($penggunaan_app['sudah_menggunakan'] / $penggunaan_app['total_guru']) * 100 : 0; ?>
                <div class="progress-bar-custom mt-2" style="height: 6px;">
                    <div class="progress-fill bg-primary" style="width: <?= $pct ?>%;"></div>
                </div>
            </div>
        </div>

        <!-- Kehadiran Siswa -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-people text-info me-2"></i> Kehadiran Siswa (Minggu Ini)</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="text-muted" style="font-size: 0.85rem;">Sakit</span>
                    <span
                        class="badge bg-soft-warning text-warning rounded-pill px-3"><?= $kehadiran_siswa['sakit'] ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="text-muted" style="font-size: 0.85rem;">Izin</span>
                    <span class="badge bg-soft-info text-info rounded-pill px-3"><?= $kehadiran_siswa['izin'] ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted" style="font-size: 0.85rem;">Alpa / Bolos</span>
                    <span
                        class="badge bg-soft-danger text-danger rounded-pill px-3"><?= $kehadiran_siswa['alpa'] ?></span>
                </div>
            </div>
        </div>

        <!-- Ketidakhadiran Guru -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-x text-danger me-2"></i> Guru Absen (Minggu Ini)</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="text-muted" style="font-size: 0.85rem;">Sakit / Izin</span>
                    <span
                        class="badge bg-soft-warning text-warning rounded-pill px-3"><?= $kehadiran_guru['sakit'] + $kehadiran_guru['izin'] ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="text-muted" style="font-size: 0.85rem;">Dinas Luar</span>
                    <span
                        class="badge bg-soft-primary text-primary rounded-pill px-3"><?= $kehadiran_guru['dinas luar'] ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted" style="font-size: 0.85rem;">Tanpa Keterangan</span>
                    <span
                        class="badge bg-soft-danger text-danger rounded-pill px-3"><?= $kehadiran_guru['tanpa keterangan'] ?></span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- DESKTOP LAYOUT (The old dashboard layout, preserved for large screens) -->
<div class="d-none d-md-block content-wrapper kepsek-dashboard">
    <div class="container-fluid">
        <div class="kepsek-header">
            <h1 class="fw-bolder m-0">Dashboard Laporan Kepala Sekolah</h1>
            <p class="mt-2 mb-0 opacity-75 fs-5">Ringkasan Data & Aktivitas Sekolah (7 Hari Terakhir)</p>
        </div>

        <div class="row g-4 mb-4">
            <!-- 1. Pelanggaran Mingguan -->
            <div class="col-xl-4 col-md-6">
                <div class="summary-card">
                    <div class="icon-wrapper bg-soft-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="stat-value">
                        <?= isset($pelanggaran->total_pelanggaran) ? $pelanggaran->total_pelanggaran : 0 ?></div>
                    <div class="stat-label">Total Pelanggaran</div>
                    <div class="mt-3 text-muted small">
                        Total Poin Pelanggaran: <strong
                            class="text-danger"><?= isset($pelanggaran->total_poin) ? $pelanggaran->total_poin : 0 ?></strong>
                    </div>
                </div>
            </div>

            <!-- 2. Reward Mingguan -->
            <div class="col-xl-4 col-md-6">
                <div class="summary-card">
                    <div class="icon-wrapper bg-soft-success">
                        <i class="bi bi-award"></i>
                    </div>
                    <div class="stat-value"><?= isset($reward->total_reward) ? $reward->total_reward : 0 ?></div>
                    <div class="stat-label">Total Reward Diberikan</div>
                    <div class="mt-3 text-muted small">
                        Total Poin Reward: <strong
                            class="text-success"><?= isset($reward->total_poin) ? $reward->total_poin : 0 ?></strong>
                    </div>
                </div>
            </div>

            <!-- 6. Penggunaan Aplikasi Guru -->
            <div class="col-xl-4 col-md-12">
                <div class="summary-card">
                    <div class="icon-wrapper bg-soft-primary">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <div class="stat-value"><?= $penggunaan_app['sudah_menggunakan'] ?> <span
                                    class="fs-4 text-muted">/ <?= $penggunaan_app['total_guru'] ?></span></div>
                            <div class="stat-label">Guru Aktif di Aplikasi</div>
                        </div>
                    </div>
                    <?php
                    $pct = $penggunaan_app['total_guru'] > 0 ? ($penggunaan_app['sudah_menggunakan'] / $penggunaan_app['total_guru']) * 100 : 0;
                    ?>
                    <div class="progress-bar-custom mt-3">
                        <div class="progress-fill bg-primary" style="width: <?= $pct ?>%;"></div>
                    </div>
                    <div class="mt-2 text-muted small d-flex justify-content-between">
                        <span>Sudah Mengisi Absen Mapel</span>
                        <span><?= round($pct) ?>%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- 4. Kehadiran Siswa -->
            <div class="col-xl-4 col-lg-6">
                <div class="card table-custom h-100 border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="fw-bold"><i class="bi bi-people text-info me-2"></i> Ketidakhadiran Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Sakit</span>
                            <span class="badge bg-soft-warning px-3 py-2 fs-6"><?= $kehadiran_siswa['sakit'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Izin</span>
                            <span class="badge bg-soft-info px-3 py-2 fs-6"><?= $kehadiran_siswa['izin'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Alpa / Bolos</span>
                            <span class="badge bg-soft-danger px-3 py-2 fs-6"><?= $kehadiran_siswa['alpa'] ?></span>
                        </div>
                        <div class="alert alert-light-primary border-0 mt-4 text-center">
                            <strong><?= $kehadiran_siswa['hadir'] ?></strong> Catatan Hadir
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Ketidakhadiran Guru -->
            <div class="col-xl-4 col-lg-6">
                <div class="card table-custom h-100 border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="fw-bold"><i class="bi bi-person-x text-danger me-2"></i> Ketidakhadiran Guru</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Sakit</span>
                            <span class="badge bg-soft-warning px-3 py-2 fs-6"><?= $kehadiran_guru['sakit'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Izin</span>
                            <span class="badge bg-soft-info px-3 py-2 fs-6"><?= $kehadiran_guru['izin'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Dinas Luar</span>
                            <span
                                class="badge bg-soft-primary px-3 py-2 fs-6"><?= $kehadiran_guru['dinas luar'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted fw-bold">Tanpa Keterangan</span>
                            <span
                                class="badge bg-soft-danger px-3 py-2 fs-6"><?= $kehadiran_guru['tanpa keterangan'] ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Absensi PPP oleh Guru -->
            <div class="col-xl-4 col-lg-12">
                <div class="card table-custom h-100 border-0">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="fw-bold"><i class="bi bi-check2-circle text-success me-2"></i> Top Guru Input PPP
                        </h5>
                    </div>
                    <div class="card-body p-0 mt-3">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Guru</th>
                                        <th class="text-center">Total Sesi PPP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($absensi_ppp)): ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">Belum ada data PPP dalam 7
                                                hari terakhir.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($absensi_ppp as $ppp): ?>
                                            <tr>
                                                <td class="fw-bold text-dark"><?= $ppp->guru_namalengkap ?: 'Unknown' ?></td>
                                                <td class="text-center"><span
                                                        class="badge bg-success rounded-pill"><?= $ppp->total_sesi ?></span>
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