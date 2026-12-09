<?php $this->load->view('components/header', ['title' => $title, 'subtitle' => $subtitle]); ?>
<div class="container-fluid">
    <!-- Navigasi Tab Sarpras -->
    <div class="p-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($sarpras_menu as $key => $item): ?>
                <a href="<?= html_escape(base_url($item['url'])) ?>"
                   class="btn btn-sm rounded-pill px-3 <?= $key === $sarpras_section ? 'btn-primary fw-semibold' : 'btn-outline-secondary' ?>">
                    <?= html_escape($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('live/qr_ruangan') ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                <i class="bi bi-qr-code me-1"></i> Cetak QR Ruangan
            </a>
            <a href="<?= base_url('live') ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="bi bi-box me-1"></i> Lihat Peta Sarana 3D
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> <?= html_escape($this->session->flashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= html_escape($this->session->flashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ((int)$counts['ruangan'] === 0 && ($can_manage_master || $can_create_asset)): ?>
        <div class="p-card p-4 mb-4 border border-primary bg-primary-subtle">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h6 class="fw-bold text-primary mb-1"><i class="bi bi-magic me-1"></i>Data Ruangan Belum Tersedia</h6>
                    <div class="small text-dark">Klik tombol di samping untuk mengisi otomatis seluruh ruangan sekolah (34 Kelas + 22 Fasilitas Kampus) beserta kategori &amp; barang dasar agar langsung siap diisi aset.</div>
                </div>
                <form method="post" action="<?= base_url('sarpras/module/sync_campus_rooms') ?>">
                    <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-arrow-repeat me-1"></i> Sinkronkan Ruangan Sekolah Sekarang
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="p-card p-3 h-100">
                <div class="text-muted small fw-semibold">Master Area</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?= (int) $counts['area'] ?></div>
                <a href="<?= base_url('sarpras/area') ?>" class="small text-decoration-none">Kelola Area &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="p-card p-3 h-100">
                <div class="text-muted small fw-semibold">Gedung</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?= (int) $counts['gedung'] ?></div>
                <a href="<?= base_url('sarpras/gedung') ?>" class="small text-decoration-none">Kelola Gedung &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="p-card p-3 h-100">
                <div class="text-muted small fw-semibold">Ruangan</div>
                <div class="fs-3 fw-bold text-primary mt-1"><?= (int) $counts['ruangan'] ?></div>
                <a href="<?= base_url('sarpras/ruangan') ?>" class="small text-decoration-none">Kelola Ruangan &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="p-card p-3 h-100">
                <div class="text-muted small fw-semibold">Master Barang</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?= (int) $counts['barang'] ?></div>
                <a href="<?= base_url('sarpras/barang') ?>" class="small text-decoration-none">Kelola Barang &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="p-card p-3 h-100">
                <div class="text-muted small fw-semibold">Total Aset</div>
                <div class="fs-3 fw-bold text-success mt-1"><?= (int) $counts['aset'] ?></div>
                <a href="<?= base_url('sarpras/inventaris') ?>" class="small text-decoration-none">Data Inventaris &rarr;</a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <?php $jml_masalah = (int) $kondisi_summary['PERLU_PERAWATAN'] + (int) $kondisi_summary['RUSAK_RINGAN'] + (int) $kondisi_summary['RUSAK_BERAT']; ?>
            <div class="p-card p-3 h-100 border <?= $jml_masalah > 0 ? 'border-warning' : '' ?>">
                <div class="text-muted small fw-semibold">Perlu Perhatian</div>
                <div class="fs-3 fw-bold <?= $jml_masalah > 0 ? 'text-warning' : 'text-success' ?> mt-1"><?= $jml_masalah ?></div>
                <a href="<?= base_url('sarpras/inventaris?kondisi=RUSAK_RINGAN') ?>" class="small text-decoration-none">Cek Aset &rarr;</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Kondisi Aset -->
        <div class="col-12 col-lg-6">
            <div class="p-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-pulse text-primary me-2"></i>Rekap Kondisi Aset</h6>
                <?php
                $total_aset = max(1, (int) $counts['aset']);
                $k_labels = [
                    'SANGAT_BAIK'     => ['Sangat Baik', 'bg-success'],
                    'BAIK'            => ['Baik', 'bg-info'],
                    'PERLU_PERAWATAN' => ['Perlu Perawatan', 'bg-warning'],
                    'RUSAK_RINGAN'    => ['Rusak Ringan', 'bg-danger'],
                    'RUSAK_BERAT'     => ['Rusak Berat', 'bg-dark'],
                    'TIDAK_DIGUNAKAN' => ['Tidak Digunakan', 'bg-secondary'],
                ];
                foreach ($k_labels as $k_key => [$k_name, $k_bg]):
                    $val = (int) ($kondisi_summary[$k_key] ?? 0);
                    $pct = $counts['aset'] > 0 ? round(($val / $total_aset) * 100) : 0;
                ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold"><?= $k_name ?></span>
                            <span class="text-muted"><?= $val ?> unit (<?= $pct ?>%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar <?= $k_bg ?>" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Status Aset -->
        <div class="col-12 col-lg-6">
            <div class="p-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-tags text-primary me-2"></i>Status Penggunaan Aset</h6>
                <div class="row g-2 mb-3">
                    <?php
                    $st_badges = [
                        'AKTIF'      => 'bg-success-subtle text-success border-success-subtle',
                        'DIPINJAM'   => 'bg-primary-subtle text-primary border-primary-subtle',
                        'DIPERBAIKI' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                        'HILANG'     => 'bg-danger-subtle text-danger border-danger-subtle',
                        'DIHAPUSKAN' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                    ];
                    foreach ($st_badges as $st_key => $st_cls):
                    ?>
                        <div class="col-6 col-sm-4">
                            <a href="<?= base_url('sarpras/inventaris?status_aset=' . $st_key) ?>" class="d-block p-3 rounded-3 border text-decoration-none <?= $st_cls ?>">
                                <div class="small fw-semibold"><?= $st_key ?></div>
                                <div class="fs-4 fw-bold"><?= (int) ($status_summary[$st_key] ?? 0) ?></div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Seluruh Ruangan Sekolah untuk Pengisian Aset -->
    <div class="p-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0"><i class="bi bi-door-open text-primary me-2"></i>Daftar Ruangan Sekolah (<?= count($ruangan_list) ?> Ruangan)</h6>
                <small class="text-muted">Pilih ruangan untuk melihat atau langsung mengisi inventaris aset.</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <input type="text" id="dashRoomSearch" class="form-control form-control-sm" style="width: 220px;" placeholder="Cari ruangan / gedung..." oninput="filterDashRooms(this.value)">
                <?php if ($can_manage_master || $can_create_asset): ?>
                    <form method="post" action="<?= base_url('sarpras/module/sync_campus_rooms') ?>" class="d-inline">
                        <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="Sinkronkan Kelas & Fasilitas Kampus">
                            <i class="bi bi-arrow-repeat me-1"></i> Sinkron Ruangan
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php if (empty($ruangan_list)): ?>
            <div class="text-center py-4 text-muted">Belum ada data ruangan. Gunakan tombol <b>Sinkronkan Ruangan Sekolah Sekarang</b> di atas atau tambah lewat menu <b>Master Ruangan</b>.</div>
        <?php else: ?>
            <div class="table-responsive" style="max-height: 440px; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0" id="dashRoomsTable">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Ruangan</th>
                            <th>Gedung / Lantai</th>
                            <th>Jenis</th>
                            <th class="text-center">Total Aset</th>
                            <th class="text-center">Baik / Masalah</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ruangan_list as $rl): ?>
                            <tr class="dash-room-row" data-hay="<?= html_escape(strtolower($rl['kode_ruangan'] . ' ' . $rl['nama_ruangan'] . ' ' . ($rl['nama_gedung'] ?? '') . ' ' . ($rl['jenis_ruangan'] ?? ''))) ?>">
                                <td class="fw-semibold small"><?= html_escape($rl['kode_ruangan']) ?></td>
                                <td class="fw-semibold text-dark"><?= html_escape($rl['nama_ruangan']) ?></td>
                                <td class="small text-muted"><?= html_escape(($rl['nama_gedung'] ?? '-') . ' • ' . ($rl['nama_lantai'] ?? '-')) ?></td>
                                <td><span class="badge bg-light text-secondary border"><?= html_escape($rl['jenis_ruangan'] ?? 'KELAS') ?></span></td>
                                <td class="text-center fw-bold"><?= (int) $rl['total_aset'] ?></td>
                                <td class="text-center small">
                                    <span class="text-success fw-semibold"><?= (int) $rl['jml_baik'] ?></span> /
                                    <span class="<?= (int)$rl['jml_masalah'] > 0 ? 'text-danger fw-semibold' : 'text-muted' ?>"><?= (int) $rl['jml_masalah'] ?></span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?php if ($can_create_asset): ?>
                                        <a href="<?= base_url('sarpras/inventaris?ruangan_id=' . (int)$rl['id'] . '&add=1') ?>" class="btn btn-sm btn-primary rounded-pill px-2.5">
                                            <i class="bi bi-plus-lg"></i> Isi Aset
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('sarpras/inventaris?ruangan_id=' . (int)$rl['id']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Ruangan Membutuhkan Perhatian -->
    <div class="p-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Ruangan Dengan Aset Perlu Perawatan / Rusak</h6>
            <a href="<?= base_url('sarpras/inventaris') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua Inventaris</a>
        </div>
        <?php if (empty($ruangan_bermasalah)): ?>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-check-circle fs-3 text-success d-block mb-1"></i>
                Tidak ada ruangan dengan aset bermasalah saat ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Ruangan</th>
                            <th class="text-center">Total Aset</th>
                            <th class="text-center">Perlu Perhatian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ruangan_bermasalah as $rb): ?>
                            <tr>
                                <td class="fw-semibold"><?= html_escape($rb['kode_ruangan']) ?></td>
                                <td><?= html_escape($rb['nama_ruangan']) ?></td>
                                <td class="text-center"><?= (int) $rb['total_aset'] ?></td>
                                <td class="text-center"><span class="badge bg-warning text-dark rounded-pill"><?= (int) $rb['jml_masalah'] ?> aset</span></td>
                                <td class="text-end">
                                    <a href="<?= base_url('sarpras/inventaris?ruangan_id=' . (int) $rb['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                        Detail Aset
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
function filterDashRooms(val) {
    const q = (val || '').toLowerCase().trim();
    document.querySelectorAll('#dashRoomsTable .dash-room-row').forEach(tr => {
        const hay = tr.getAttribute('data-hay') || '';
        tr.style.display = (!q || hay.includes(q)) ? '' : 'none';
    });
}
</script>
