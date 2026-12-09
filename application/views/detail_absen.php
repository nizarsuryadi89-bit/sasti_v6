<?php defined('BASEPATH') or exit('No direct script access allowed');
$is_nomenu = isset($_GET['nomenu']) && $_GET['nomenu'] == 1;
$qs_nomenu = $is_nomenu ? '&nomenu=1' : '';
$qs_nomenu_first = $is_nomenu ? '?nomenu=1' : '';

$cnt_total = count($absen ?? []);
$cnt_i = 0; $cnt_s = 0; $cnt_a = 0; $cnt_d = 0; $cnt_k = 0;
foreach (($absen ?? []) as $a) {
    $ket = strtolower((string) ($a->keterangan_absen ?? ''));
    if ($ket === 'i') $cnt_i++;
    elseif ($ket === 's') $cnt_s++;
    elseif ($ket === 'a') $cnt_a++;
    elseif ($ket === 'd') $cnt_d++;
    elseif ($ket === 'k') $cnt_k++;
}
?>

<style>
    .absen-hero {
        background: linear-gradient(135deg, #0b1f44 0%, #1e3a8a 60%, #0284c7 100%);
        color: #fff;
        border-radius: 18px;
    }
    .absen-avatar {
        width: 74px;
        height: 74px;
        border-radius: 16px;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.15);
    }
    .absen-kpi {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 10px;
        text-align: center;
    }
</style>

<div class="container-fluid px-3 px-md-4 py-3">
    <?php if (!$is_nomenu): ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0"><i class="bi bi-calendar2-check text-primary me-2"></i>Data Absensi Siswa</h4>
            <a href="<?= base_url('profile') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Profil
            </a>
        </div>
    <?php endif; ?>

    <?php if ($siswa):
        $jenis_kelamin_display = (strtolower((string) ($siswa['jenis_kelamin'] ?? '')) === 'l') ? 'Laki-laki' : 'Perempuan';
        $foto = !empty($siswa['foto']) ? $siswa['foto'] : 'default.jpg';
        if (!file_exists(FCPATH . 'assets/foto_siswa/' . $foto) || empty($siswa['foto'])) {
            $foto = 'default.jpg';
        }
        $tgl_raw = trim((string) ($siswa['tgl_lahir'] ?? ''));
        $tgl_valid = ($tgl_raw !== '' && $tgl_raw !== '0000-00-00' && strtotime($tgl_raw) > 0);
        $ttl_text = trim((string) ($siswa['tempat_lahir'] ?? ''));
        if ($tgl_valid) {
            $ttl_text = ($ttl_text !== '' ? $ttl_text . ', ' : '') . date('d/m/Y', strtotime($tgl_raw));
        }
        if ($ttl_text === '') $ttl_text = '-';
    ?>
        <!-- Kartu Identitas Siswa -->
        <div class="absen-hero p-3 p-md-4 mb-3 shadow-sm">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" alt="Foto Siswa" class="absen-avatar">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge bg-warning text-dark rounded-pill fw-bold">Kelas <?= htmlspecialchars($siswa['rombel_nama'] ?? '-') ?></span>
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill">NIS: <?= htmlspecialchars($siswa['nim']) ?></span>
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill"><?= htmlspecialchars($jenis_kelamin_display) ?></span>
                        </div>
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($siswa['nama']) ?></h4>
                        <div class="small text-white-50">
                            <i class="bi bi-calendar-event me-1"></i>TTL: <span class="text-white"><?= htmlspecialchars($ttl_text) ?></span>
                            &bull; <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($siswa['alamat_lengkap'] ?: '-') ?>
                            &bull; Agama: <?= htmlspecialchars($siswa['agama'] ?? '-') ?>
                        </div>
                    </div>
                </div>
                <div class="text-md-end">
                    <div class="small text-white-50">Periode Ditampilkan</div>
                    <div class="fw-bold">
                        <?php if (isset($periode) && $periode === 'custom'): ?>
                            <?= date('d/m/Y', strtotime($start_date)) ?> – <?= date('d/m/Y', strtotime($end_date)) ?>
                        <?php elseif (isset($nama_bulan)): ?>
                            <?= htmlspecialchars($nama_bulan) ?>
                        <?php else: ?>
                            Semua Riwayat
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Statistik Absensi -->
        <div class="row g-2 mb-3">
            <div class="col-4 col-md-2">
                <div class="absen-kpi shadow-sm">
                    <div class="small text-muted fw-semibold">Total Catatan</div>
                    <div class="fs-4 fw-bold text-primary"><?= $cnt_total ?></div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="absen-kpi shadow-sm">
                    <div class="small text-muted fw-semibold">Izin (I)</div>
                    <div class="fs-4 fw-bold text-warning"><?= $cnt_i ?></div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="absen-kpi shadow-sm">
                    <div class="small text-muted fw-semibold">Sakit (S)</div>
                    <div class="fs-4 fw-bold text-info"><?= $cnt_s ?></div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="absen-kpi shadow-sm">
                    <div class="small text-muted fw-semibold">Alpa (A)</div>
                    <div class="fs-4 fw-bold text-danger"><?= $cnt_a ?></div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="absen-kpi shadow-sm">
                    <div class="small text-muted fw-semibold">Dispensasi (D)</div>
                    <div class="fs-4 fw-bold text-success"><?= $cnt_d ?></div>
                </div>
            </div>
            <div class="col-4 col-md-2">
                <div class="absen-kpi shadow-sm">
                    <div class="small text-muted fw-semibold">Kesiangan (K)</div>
                    <div class="fs-4 fw-bold text-secondary"><?= $cnt_k ?></div>
                </div>
            </div>
        </div>

        <!-- Filter Periode Terpadu -->
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="fw-bold text-dark small text-uppercase"><i class="bi bi-funnel text-primary me-1"></i> Filter Periode Kehadiran</div>
                    <div class="d-flex flex-wrap gap-1">
                        <a href="<?= base_url('profile/detail_absen/' . $siswa['nim'] . $qs_nomenu_first) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">Semua</a>
                        <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?bulan=<?= date('m') . $qs_nomenu ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">Bulan Ini</a>
                        <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?bulan=<?= date('m', strtotime('-1 month')) . $qs_nomenu ?>" class="btn btn-outline-info btn-sm rounded-pill px-3">Bulan Lalu</a>
                        <a href="<?= base_url('profile/detail_absen_juli_2025/' . $siswa['nim'] . $qs_nomenu_first) ?>" class="btn btn-outline-warning text-dark btn-sm rounded-pill px-3">Juli 2025 – Sekarang</a>
                        <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>?start_date=<?= date('Y-01-01') ?>&end_date=<?= date('Y-m-d') . $qs_nomenu ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Tahun <?= date('Y') ?></a>
                    </div>
                </div>
                <form action="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>" method="get" class="row g-2 align-items-end">
                    <?php if ($is_nomenu): ?>
                        <input type="hidden" name="nomenu" value="1">
                    <?php endif; ?>
                    <div class="col-6 col-md-4">
                        <label for="start_date" class="form-label small fw-bold text-muted mb-1">Tanggal Mulai</label>
                        <input type="date" class="form-control form-control-sm" id="start_date" name="start_date" value="<?= isset($start_date) ? $start_date : '2025-07-01' ?>" required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label for="end_date" class="form-label small fw-bold text-muted mb-1">Tanggal Akhir</label>
                        <input type="date" class="form-control form-control-sm" id="end_date" name="end_date" value="<?= isset($end_date) ? $end_date : date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-search me-1"></i> Terapkan Rentang Tanggal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat Absensi -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Riwayat Ketidakhadiran &amp; Presensi Siswa</h6>
                <span class="badge bg-light text-dark border rounded-pill px-3"><?= $cnt_total ?> entri</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 text-center" width="50">No</th>
                                <th width="130">Tanggal</th>
                                <th width="100">Waktu</th>
                                <th width="180">Keterangan</th>
                                <th>Alasan / Catatan</th>
                                <th class="pe-3 text-center" width="120">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($absen)): ?>
                                <?php $no = 1; foreach ($absen as $row):
                                    $keterangan = strtolower((string) ($row->keterangan_absen ?? ''));
                                    $badge_class = 'bg-secondary text-white';
                                    $keterangan_text = ucfirst($keterangan);
                                    $icon = 'bi-question-circle';
                                    switch ($keterangan) {
                                        case 'i': $keterangan_text = 'Izin'; $badge_class = 'bg-warning text-dark'; $icon = 'bi-envelope-open'; break;
                                        case 's': $keterangan_text = 'Sakit'; $badge_class = 'bg-info text-white'; $icon = 'bi-heart-pulse'; break;
                                        case 'a': $keterangan_text = 'Tanpa Keterangan'; $badge_class = 'bg-danger text-white'; $icon = 'bi-exclamation-triangle'; break;
                                        case 'k': $keterangan_text = 'Kesiangan'; $badge_class = 'bg-danger text-white'; $icon = 'bi-alarm'; break;
                                        case 'd': $keterangan_text = 'Dispensasi'; $badge_class = 'bg-success text-white'; $icon = 'bi-check-circle'; break;
                                    }
                                    $absen_date = $row->tanggal_absen ?? '';
                                    $today = date('Y-m-d');
                                ?>
                                    <tr>
                                        <td class="ps-3 text-center text-muted"><?= $no++ ?></td>
                                        <td class="fw-semibold"><?= !empty($absen_date) ? date('d/m/Y', strtotime($absen_date)) : '-' ?></td>
                                        <td class="text-muted small"><i class="bi bi-clock me-1"></i><?= !empty($row->waktu_absen) ? date('H:i', strtotime($row->waktu_absen)) : '-' ?></td>
                                        <td>
                                            <span class="badge <?= $badge_class ?> rounded-pill px-3">
                                                <i class="bi <?= $icon ?> me-1"></i><?= $keterangan_text ?>
                                            </span>
                                        </td>
                                        <td class="small text-dark"><?= htmlspecialchars($row->alasan ?? '-') ?></td>
                                        <td class="pe-3 text-center">
                                            <?php if ($absen_date === $today): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill">Hari Ini</span>
                                            <?php elseif ($absen_date < $today): ?>
                                                <span class="badge bg-light text-secondary border rounded-pill">Tercatat</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary bg-opacity-10 text-primary border rounded-pill">Mendatang</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-check-circle fs-2 text-success opacity-75 d-block mb-2"></i>
                                        Tidak ada catatan ketidakhadiran pada periode ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel Ketidakhadiran PPP (Pembiasaan Positif Pagi) -->
        <?php
        $ppp_list = $absen_ppp ?? [];
        $ppp_s = 0; $ppp_i = 0; $ppp_a = 0;
        foreach ($ppp_list as $pr) {
            $st = strtoupper(trim((string) ($pr->status ?? '')));
            if ($st === 'S' || $st === 'SAKIT') $ppp_s++;
            elseif ($st === 'I' || $st === 'IZIN') $ppp_i++;
            else $ppp_a++;
        }
        ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-3">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-sunrise-fill text-warning me-2"></i>Ketidakhadiran Pembiasaan Positif Pagi (PPP)</h6>
                    <small class="text-muted">Rekap ketidakhadiran siswa pada kegiatan Pembiasaan Positif Pagi</small>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge bg-warning bg-opacity-15 text-dark border rounded-pill px-2">Izin: <?= $ppp_i ?></span>
                    <span class="badge bg-info bg-opacity-15 text-dark border rounded-pill px-2">Sakit: <?= $ppp_s ?></span>
                    <span class="badge bg-danger bg-opacity-15 text-danger border rounded-pill px-2">Alpa/Lainnya: <?= $ppp_a ?></span>
                    <span class="badge bg-light text-dark border rounded-pill px-2 fw-bold">Total: <?= count($ppp_list) ?></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 text-center" width="50">No</th>
                                <th width="140">Tanggal</th>
                                <th width="180">Status Ketidakhadiran</th>
                                <th class="pe-3">Guru Pendamping</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ppp_list)): ?>
                                <?php $pn = 1; foreach ($ppp_list as $pr):
                                    $st = strtoupper(trim((string) ($pr->status ?? '')));
                                    if ($st === 'I' || $st === 'IZIN') {
                                        $st_label = 'Izin';
                                        $st_cls = 'bg-warning text-dark';
                                    } elseif ($st === 'S' || $st === 'SAKIT') {
                                        $st_label = 'Sakit';
                                        $st_cls = 'bg-info text-white';
                                    } elseif ($st === 'A' || $st === 'ALPA' || $st === 'ALPHA') {
                                        $st_label = 'Tanpa Keterangan (Alpa)';
                                        $st_cls = 'bg-danger text-white';
                                    } else {
                                        $st_label = ucfirst(strtolower($st));
                                        $st_cls = 'bg-secondary text-white';
                                    }
                                ?>
                                    <tr>
                                        <td class="ps-3 text-center text-muted"><?= $pn++ ?></td>
                                        <td class="fw-semibold"><?= !empty($pr->tanggal) ? date('d/m/Y', strtotime($pr->tanggal)) : '-' ?></td>
                                        <td><span class="badge <?= $st_cls ?> rounded-pill px-3"><?= htmlspecialchars($st_label) ?></span></td>
                                        <td class="pe-3 small text-muted"><?= htmlspecialchars($pr->pendamping ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-check-circle text-success me-1"></i> Tidak ada catatan ketidakhadiran PPP pada periode ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning rounded-4 border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle me-2"></i>Data profil siswa tidak ditemukan.
        </div>
    <?php endif; ?>
</div>
