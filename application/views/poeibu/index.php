<style>
    .poeibu-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
    .poeibu-kpi {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        padding: 1.25rem;
        height: 100%;
    }
    .poeibu-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .poeibu-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .nav-pills .nav-link.poeibu-tab {
        color: #475569;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.48rem 1rem;
    }
    .nav-pills .nav-link.poeibu-tab.active {
        background: #0f766e;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
    }
    @media print {
        .no-print, .global-premium-hero .d-flex.gap-2 {
            display: none !important;
        }
        .poeibu-body {
            background: #ffffff !important;
            padding: 0 !important;
        }
        .tab-pane {
            display: block !important;
            opacity: 1 !important;
            margin-bottom: 1.5rem;
        }
    }
</style>

<div class="poeibu-body">
    <?php
    ob_start();
    $qs = '?tgl_awal=' . urlencode($tgl_awal) . '&tgl_akhir=' . urlencode($tgl_akhir) . (!empty($rombel_id) ? '&rombel_id=' . (int) $rombel_id : '');
    ?>
    <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-light border rounded-pill px-3 fw-bold text-dark shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Dashboard PPP
    </a>
    <a href="<?= base_url('poeibu/export_saldo_csv' . $qs) ?>" class="btn btn-primary rounded-pill px-3 fw-bold shadow-sm">
        <i class="bi bi-journal-arrow-down me-1"></i> Export Buku Kas &amp; Saldo
    </a>
    <a href="<?= base_url('poeibu/export_csv' . $qs) ?>" class="btn btn-success rounded-pill px-3 fw-bold shadow-sm">
        <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Export Setoran
    </a>
    <a href="<?= base_url('poeibu/cetak_bku' . $qs) ?>" target="_blank" class="btn btn-light border rounded-pill px-3 fw-bold text-primary shadow-sm">
        <i class="bi bi-printer-fill me-1"></i> Cetak Format BKU
    </a>
    <?php if (!empty($can_manage_penyaluran)): ?>
    <button type="button" class="btn btn-success rounded-pill px-3 fw-bold shadow-sm" onclick="openInputPemasukanModal('manual_admin')">
        <i class="bi bi-plus-circle-fill me-1"></i> Input Pemasukan / Saldo Awal
    </button>
    <button type="button" class="btn btn-warning rounded-pill px-3 fw-bold text-dark shadow-sm" onclick="openInputPenggunaanModal()">
        <i class="bi bi-dash-circle-fill me-1 text-danger"></i> Input Penggunaan Dana
    </button>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => '<i class="bi bi-coin text-warning me-2"></i>Pelaporan &amp; Saldo Poe Ibu',
        'subtitle' => 'Gerakan Rereongan Sapoe Sarebu (SE Gub Jabar No. 149/PMD.03.04/KESRA) &bull; Pengumpulan, Penggunaan &amp; Buku Kas Saldo',
        'actions' => $header_actions,
    ]);
    ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm no-print" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm no-print" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Info Prinsip Program -->
    <div class="alert border-0 rounded-4 shadow-sm mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: linear-gradient(135deg, #ecfeff 0%, #f0fdf4 100%); border-left: 4px solid #0d9488 !important;">
        <div class="d-flex align-items-start gap-3">
            <div class="poeibu-icon bg-white text-success shadow-sm flex-shrink-0">
                <i class="bi bi-hand-thumbs-up-fill"></i>
            </div>
            <div class="small text-dark">
                <div class="fw-bold mb-1">Gerakan Rereongan Sapoe Sarebu (Poe Ibu) — Transparansi Pengumpulan, Penggunaan &amp; Saldo</div>
                <div class="text-muted">
                    Pengumpulan sukarela dicatat per kelas saat <strong>Absensi PPP</strong>, penggunaan dana dicatat per kategori kebutuhan darurat (Pendidikan, Kesehatan, Sosial), dan mutasi kas dihitung otomatis hingga <strong>Saldo Akhir</strong>.
                </div>
            </div>
        </div>
        <?php if (!empty($can_manage_penyaluran)): ?>
        <div class="d-flex flex-wrap gap-2 no-print">
            <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" onclick="openInputPemasukanModal('saldo_awal')">
                <i class="bi bi-wallet-fill me-1"></i> Input Saldo Awal
            </button>
            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" onclick="openInputPemasukanModal('manual_admin')">
                <i class="bi bi-plus-lg me-1"></i> Susulan Kelas
            </button>
            <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="openInputPenggunaanModal()">
                <i class="bi bi-cash-stack me-1"></i> Catat Penggunaan
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Filter Periode & Kelas -->
    <div class="poeibu-card p-3 mb-4 no-print">
        <form method="get" action="<?= base_url('poeibu') ?>" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-bold text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control form-control-sm rounded-3" value="<?= htmlspecialchars($tgl_awal) ?>">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-bold text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control form-control-sm rounded-3" value="<?= htmlspecialchars($tgl_akhir) ?>">
            </div>
            <div class="col-md-4 col-sm-8">
                <label class="form-label small fw-bold text-muted mb-1">Filter Kelas</label>
                <select name="rombel_id" class="form-select form-select-sm rounded-3">
                    <option value="">-- Semua Kelas --</option>
                    <?php foreach ($rombel_list as $rb): ?>
                        <option value="<?= (int) $rb->rombel_id ?>" <?= ((int) $rombel_id === (int) $rb->rombel_id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($rb->rombel_nama) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 col-sm-4 d-grid">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold">
                    <i class="bi bi-funnel-fill me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="poeibu-kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold">Pemasukan (Periode)</div>
                        <h4 class="fw-bold text-success mt-1 mb-1">Rp <?= number_format($ringkasan['periode_nominal'], 0, ',', '.') ?></h4>
                        <div class="text-muted" style="font-size: 0.75rem;">Total semua waktu: <b>Rp <?= number_format($ringkasan['total_masuk_semua'], 0, ',', '.') ?></b></div>
                    </div>
                    <div class="poeibu-icon bg-success-subtle text-success"><i class="bi bi-cash-coin"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="poeibu-kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold">Penggunaan (Periode)</div>
                        <h4 class="fw-bold text-danger mt-1 mb-1">Rp <?= number_format($ringkasan['periode_salur'], 0, ',', '.') ?></h4>
                        <div class="text-muted" style="font-size: 0.75rem;">Total penggunaan: <b>Rp <?= number_format($ringkasan['total_keluar_semua'], 0, ',', '.') ?></b></div>
                    </div>
                    <div class="poeibu-icon bg-danger-subtle text-danger"><i class="bi bi-heart-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="poeibu-kpi" style="border-color: #f59e0b; background: linear-gradient(135deg, #ffffff 0%, #fffbeb 100%);">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold">Saldo Kas Poe Ibu</div>
                        <h4 class="fw-bold text-dark mt-1 mb-1">Rp <?= number_format($ringkasan['saldo_kas'], 0, ',', '.') ?></h4>
                        <div class="text-muted" style="font-size: 0.75rem;">Seluruh pemasukan dikurangi penggunaan</div>
                    </div>
                    <div class="poeibu-icon bg-warning-subtle text-warning"><i class="bi bi-wallet2"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="poeibu-kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold">Laporan Kelas (Periode)</div>
                        <h4 class="fw-bold text-primary mt-1 mb-1"><?= number_format($ringkasan['periode_kali_setor']) ?> Laporan</h4>
                        <div class="text-muted" style="font-size: 0.75rem;">Dari <b><?= number_format($ringkasan['periode_kelas_aktif']) ?></b> kelas (&plusmn;<?= number_format($ringkasan['periode_siswa_ikut']) ?> siswa)</div>
                    </div>
                    <div class="poeibu-icon bg-primary-subtle text-primary"><i class="bi bi-building-check"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills gap-2 mb-3 no-print" id="poeibuTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link poeibu-tab active" data-bs-toggle="pill" data-bs-target="#tabSaldo" type="button">
                <i class="bi bi-journal-check me-1"></i> Buku Kas &amp; Saldo
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link poeibu-tab" data-bs-toggle="pill" data-bs-target="#tabSalur" type="button">
                <i class="bi bi-box2-heart me-1"></i> Input &amp; Rincian Penggunaan (<?= count($penyaluran) ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link poeibu-tab" data-bs-toggle="pill" data-bs-target="#tabKelas" type="button">
                <i class="bi bi-building me-1"></i> Rekap Per Kelas
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link poeibu-tab" data-bs-toggle="pill" data-bs-target="#tabHarian" type="button">
                <i class="bi bi-calendar-week me-1"></i> Rekap Harian
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link poeibu-tab" data-bs-toggle="pill" data-bs-target="#tabRiwayat" type="button">
                <i class="bi bi-journal-text me-1"></i> Riwayat Input Kelas (<?= count($riwayat_kelas) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Tab 1: Buku Kas & Pelaporan Saldo -->
        <div class="tab-pane fade show active" id="tabSaldo">
            <div class="poeibu-card overflow-hidden">
                <div class="p-3 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="bi bi-journal-check text-success me-2"></i>Laporan Buku Kas &amp; Mutasi Saldo Berjalan</h6>
                        <div class="small text-muted">Menampilkan arus pemasukan dari kelas, penggunaan dana, dan saldo berjalan per tanggal.</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 no-print">
                        <a href="<?= base_url('poeibu/cetak_bku' . $qs) ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                            <i class="bi bi-printer-fill me-1"></i> Cetak BKU Resmi
                        </a>
                        <a href="<?= base_url('poeibu/export_saldo_csv' . $qs) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                            <i class="bi bi-download me-1"></i> Export Saldo CSV
                        </a>
                        <?php if (!empty($can_manage_penyaluran)): ?>
                        <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="openInputPenggunaanModal()">
                            <i class="bi bi-plus-lg me-1"></i> Input Penggunaan
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Ringkasan Aliran Saldo Periode -->
                <div class="p-3 bg-light border-bottom">
                    <div class="row g-2 text-center">
                        <div class="col-6 col-md-3">
                            <div class="bg-white rounded-3 p-2.5 border">
                                <div class="text-muted" style="font-size:0.72rem;">Saldo Awal Periode</div>
                                <div class="fw-bold text-dark">Rp <?= number_format($buku_kas['saldo_awal'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="bg-white rounded-3 p-2.5 border">
                                <div class="text-muted" style="font-size:0.72rem;">(+) Pemasukan Periode</div>
                                <div class="fw-bold text-success">+ Rp <?= number_format($buku_kas['total_masuk_periode'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="bg-white rounded-3 p-2.5 border">
                                <div class="text-muted" style="font-size:0.72rem;">(-) Penggunaan Periode</div>
                                <div class="fw-bold text-danger">- Rp <?= number_format($buku_kas['total_keluar_periode'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="bg-success-subtle rounded-3 p-2.5 border border-success-subtle">
                                <div class="text-success-emphasis fw-semibold" style="font-size:0.72rem;">(=) Saldo Akhir Periode</div>
                                <div class="fw-bold text-success fs-6">Rp <?= number_format($buku_kas['saldo_akhir_periode'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Transaksi / Uraian</th>
                                <th>Kategori</th>
                                <th class="text-end">Pemasukan (Debit)</th>
                                <th class="text-end">Penggunaan (Kredit)</th>
                                <th class="text-end">Saldo Berjalan</th>
                                <th class="pe-4">Pencatat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-secondary bg-opacity-50">
                                <td class="ps-4 fw-semibold"><?= htmlspecialchars($tgl_awal) ?></td>
                                <td colspan="2" class="fw-bold text-dark">Saldo Awal Sebelum Periode (<?= htmlspecialchars($tgl_awal) ?>)</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end fw-bold text-dark">Rp <?= number_format($buku_kas['saldo_awal'], 0, ',', '.') ?></td>
                                <td class="pe-4 text-muted">-</td>
                            </tr>
                            <?php if (empty($buku_kas['mutasi'])): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada mutasi kas masuk/keluar pada rentang tanggal ini.</td></tr>
                            <?php else: foreach ($buku_kas['mutasi'] as $m): ?>
                                <tr>
                                    <td class="ps-4 text-nowrap"><?= htmlspecialchars($m['tanggal']) ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($m['judul']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($m['uraian']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($m['jenis'] === 'masuk'): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill"><?= htmlspecialchars($m['kategori']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill"><?= htmlspecialchars($m['kategori']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold <?= $m['debit'] > 0 ? 'text-success' : 'text-muted' ?>">
                                        <?= $m['debit'] > 0 ? '+ Rp ' . number_format($m['debit'], 0, ',', '.') : '-' ?>
                                    </td>
                                    <td class="text-end fw-bold <?= $m['kredit'] > 0 ? 'text-danger' : 'text-muted' ?>">
                                        <?= $m['kredit'] > 0 ? '- Rp ' . number_format($m['kredit'], 0, ',', '.') : '-' ?>
                                    </td>
                                    <td class="text-end fw-bold text-dark">Rp <?= number_format($m['saldo_berjalan'], 0, ',', '.') ?></td>
                                    <td class="pe-4 small text-muted"><?= htmlspecialchars($m['pencatat']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="ps-4">TOTAL MUTASI &amp; SALDO AKHIR</th>
                                <th class="text-end text-success">+ Rp <?= number_format($buku_kas['total_masuk_periode'], 0, ',', '.') ?></th>
                                <th class="text-end text-danger">- Rp <?= number_format($buku_kas['total_keluar_periode'], 0, ',', '.') ?></th>
                                <th class="text-end text-primary fs-6">Rp <?= number_format($buku_kas['saldo_akhir_periode'], 0, ',', '.') ?></th>
                                <th class="pe-4"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 2: Input & Rincian Penggunaan Dana -->
        <div class="tab-pane fade" id="tabSalur">
            <?php if (!empty($rekap_kategori)): ?>
            <div class="row g-2 mb-3">
                <?php foreach ($rekap_kategori as $rk_kat): ?>
                <div class="col-6 col-md-3">
                    <div class="poeibu-card p-3">
                        <div class="small text-muted fw-semibold"><?= htmlspecialchars($rk_kat['kategori']) ?></div>
                        <div class="fw-bold text-danger fs-6 mt-0.5">Rp <?= number_format((int) $rk_kat['total_nominal'], 0, ',', '.') ?></div>
                        <div class="text-muted" style="font-size:0.72rem;"><?= (int) $rk_kat['jumlah_transaksi'] ?>x penggunaan</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="poeibu-card overflow-hidden">
                <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="bi bi-box2-heart text-danger me-2"></i>Catatan Penggunaan / Penyaluran Dana Poe Ibu</h6>
                        <div class="small text-muted">Setiap penggunaan dana otomatis mengurangi saldo kas Poe Ibu secara transparan.</div>
                    </div>
                    <?php if (!empty($can_manage_penyaluran)): ?>
                    <button type="button" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold no-print" onclick="openInputPenggunaanModal()">
                        <i class="bi bi-plus-lg me-1"></i> Input Penggunaan
                    </button>
                    <?php endif; ?>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Penerima / Tujuan Penggunaan</th>
                                <th>Uraian Kebutuhan</th>
                                <th>Dicatat Oleh</th>
                                <th class="text-end">Nominal</th>
                                <?php if (!empty($can_manage_penyaluran)): ?><th class="text-center pe-4 no-print">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($penyaluran)): ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada catatan penggunaan dana pada periode ini.</td></tr>
                            <?php else: $no = 1; foreach ($penyaluran as $pn): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?= $no++ ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($pn['tanggal']) ?></td>
                                    <td><span class="badge bg-danger-subtle text-danger rounded-pill"><?= htmlspecialchars($pn['kategori']) ?></span></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($pn['penerima']) ?></td>
                                    <td class="small text-muted"><?= nl2br(htmlspecialchars($pn['uraian'] ?: '-')) ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($pn['dicatat_oleh'] ?: '-') ?></td>
                                    <td class="text-end fw-bold text-danger">Rp <?= number_format((int) $pn['nominal'], 0, ',', '.') ?></td>
                                    <?php if (!empty($can_manage_penyaluran)): ?>
                                    <td class="text-center pe-4 no-print text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 me-1"
                                            onclick='openEditPenggunaanModal(<?= json_encode([
                                                'id'       => (int) $pn['id'],
                                                'tanggal'  => $pn['tanggal'],
                                                'kategori' => $pn['kategori'],
                                                'penerima' => $pn['penerima'],
                                                'nominal'  => (int) $pn['nominal'],
                                                'uraian'   => (string) $pn['uraian'],
                                            ]) ?>)' title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="<?= base_url('poeibu/hapus_penyaluran/' . (int) $pn['id']) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" onclick="return confirm('Hapus catatan penggunaan ini? Saldo kas akan dikembalikan.')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 3: Rekap Per Kelas -->
        <div class="tab-pane fade" id="tabKelas">
            <div class="poeibu-card overflow-hidden">
                <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-building text-primary me-2"></i>Rekap Akumulasi Poe Ibu Per Kelas</h6>
                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($tgl_awal) ?> s/d <?= htmlspecialchars($tgl_akhir) ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Kelas</th>
                                <th class="text-center">Jumlah Siswa</th>
                                <th class="text-center">Hari Terlapor</th>
                                <th class="text-center">Total Siswa Ikut</th>
                                <th class="text-end pe-4">Total Akumulasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $sum_kelas_nom = 0;
                            $sum_kelas_hari = 0;
                            $sum_kelas_siswa = 0;
                            foreach ($rekap_kelas as $rk):
                                $sum_kelas_nom += (int) $rk['total_nominal'];
                                $sum_kelas_hari += (int) $rk['hari_lapor'];
                                $sum_kelas_siswa += (int) $rk['total_siswa_ikut'];
                            ?>
                            <tr>
                                <td class="ps-4 text-muted fw-semibold"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($rk['rombel_nama']) ?></td>
                                <td class="text-center"><?= (int) $rk['total_siswa_kelas'] ?></td>
                                <td class="text-center"><span class="badge bg-primary-subtle text-primary rounded-pill px-2.5"><?= (int) $rk['hari_lapor'] ?> hari</span></td>
                                <td class="text-center"><?= number_format((int) $rk['total_siswa_ikut']) ?></td>
                                <td class="text-end pe-4 fw-bold <?= ((int) $rk['total_nominal'] > 0) ? 'text-success' : 'text-muted' ?>">
                                    Rp <?= number_format((int) $rk['total_nominal'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="ps-4">TOTAL KESELURUHAN PERIODE</th>
                                <th class="text-center"><?= number_format($sum_kelas_hari) ?>x</th>
                                <th class="text-center"><?= number_format($sum_kelas_siswa) ?></th>
                                <th class="text-end pe-4 text-success fs-6">Rp <?= number_format($sum_kelas_nom, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 4: Rekap Harian -->
        <div class="tab-pane fade" id="tabHarian">
            <div class="poeibu-card overflow-hidden">
                <div class="p-3 border-bottom bg-white">
                    <h6 class="fw-bold mb-0"><i class="bi bi-calendar-week text-success me-2"></i>Rekap Pemasukan Harian Poe Ibu</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Tanggal</th>
                                <th class="text-center">Kelas Melapor</th>
                                <th class="text-center">Total Siswa Ikut</th>
                                <th class="text-end pe-4">Total Harian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekap_harian)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data setoran Poe Ibu pada periode ini.</td></tr>
                            <?php else: $no = 1; foreach ($rekap_harian as $rh): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= date('d M Y', strtotime($rh['tanggal'])) ?></td>
                                    <td class="text-center"><?= (int) $rh['jumlah_kelas'] ?> kelas</td>
                                    <td class="text-center"><?= number_format((int) $rh['jumlah_siswa_ikut']) ?> siswa</td>
                                    <td class="text-end pe-4 fw-bold text-success">Rp <?= number_format((int) $rh['total_nominal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 5: Riwayat Input Kelas -->
        <div class="tab-pane fade" id="tabRiwayat">
            <div class="poeibu-card overflow-hidden">
                <div class="p-3 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h6 class="fw-bold mb-0"><i class="bi bi-journal-text text-primary me-2"></i>Riwayat Pemasukan Kelas &amp; Saldo Awal</h6>
                    <div class="d-flex flex-wrap align-items-center gap-2 no-print">
                        <input type="text" id="searchRiwayatPoeibu" class="form-control form-control-sm rounded-pill" style="max-width: 240px;" placeholder="Cari kelas / tanggal / guru...">
                        <?php if (!empty($can_manage_penyaluran)): ?>
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" onclick="openInputPemasukanModal('manual_admin')">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Pemasukan
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tblRiwayatPoeibu">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Tanggal</th>
                                <th>Kelas / Sumber</th>
                                <th class="text-center">Siswa Ikut</th>
                                <th>Pencatat</th>
                                <th>Keterangan</th>
                                <th class="text-end">Total Pemasukan</th>
                                <?php if (!empty($can_manage_penyaluran)): ?><th class="text-center pe-4 no-print">Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayat_kelas)): ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat pemasukan pada periode ini.</td></tr>
                            <?php else: $no = 1; foreach ($riwayat_kelas as $rw):
                                $sumber = $rw['sumber_input'] ?? 'ppp';
                                $pencatat = !empty($rw['dicatat_oleh']) ? $rw['dicatat_oleh'] : ($rw['nama_guru'] ?: '-');
                            ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?= $no++ ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($rw['tanggal']) ?></td>
                                    <td>
                                        <?php if ($sumber === 'saldo_awal'): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill fw-bold">Saldo Awal Kas</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-dark border fw-bold"><?= htmlspecialchars($rw['rombel_nama'] ?: '-') ?></span>
                                            <?php if ($sumber === 'manual_admin'): ?>
                                                <span class="badge bg-info-subtle text-info rounded-pill ms-1" style="font-size:0.65rem;">Susulan</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= $sumber === 'saldo_awal' ? '-' : ((int) $rw['jumlah_siswa_ikut'] . ' siswa') ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($pencatat) ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($rw['keterangan'] ?: '-') ?></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format((int) $rw['total_nominal'], 0, ',', '.') ?></td>
                                    <?php if (!empty($can_manage_penyaluran)): ?>
                                    <td class="text-center pe-4 no-print text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 me-1"
                                            onclick='openEditPemasukanModal(<?= json_encode([
                                                'id'                => (int) $rw['id'],
                                                'sumber_input'      => $sumber === 'saldo_awal' ? 'saldo_awal' : 'manual_admin',
                                                'tanggal'           => $rw['tanggal'],
                                                'rombel_id'         => (int) $rw['rombel_id'],
                                                'jumlah_siswa_ikut' => (int) $rw['jumlah_siswa_ikut'],
                                                'total_nominal'     => (int) $rw['total_nominal'],
                                                'keterangan'        => (string) $rw['keterangan'],
                                            ]) ?>)' title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="<?= base_url('poeibu/hapus_pemasukan/' . (int) $rw['id']) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" onclick="return confirm('Hapus catatan pemasukan ini?')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($can_manage_penyaluran)): ?>
<!-- Modal Input Pemasukan Kelas Susulan / Saldo Awal -->
<div class="modal fade" id="modalPemasukanPoeibu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-success text-white px-4 py-3">
                <h5 class="modal-title fw-bold mb-0" id="modalPemasukanTitle"><i class="bi bi-plus-circle-fill me-2"></i>Input Pemasukan / Saldo Awal Poe Ibu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= base_url('poeibu/simpan_pemasukan') ?>">
                <input type="hidden" name="edit_id" id="pemasukanEditId" value="0">
                <input type="hidden" name="filter_tgl_awal" value="<?= htmlspecialchars($tgl_awal) ?>">
                <input type="hidden" name="filter_tgl_akhir" value="<?= htmlspecialchars($tgl_akhir) ?>">
                <input type="hidden" name="filter_rombel_id" value="<?= !empty($rombel_id) ? (int) $rombel_id : '' ?>">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Input Pemasukan</label>
                        <select name="sumber_input" id="pemasukanSumberInput" class="form-select" onchange="toggleJenisPemasukanModal()">
                            <option value="manual_admin">Setoran Kelas Susulan (Lupa Input di PPP)</option>
                            <option value="saldo_awal">Saldo Awal / Kas Eksisting Sebelum Sistem</option>
                        </select>
                    </div>
                    <div id="wrapPemasukanKelasFields">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pilih Kelas</label>
                            <select name="rombel_id" id="pemasukanRombelId" class="form-select">
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($rombel_list as $rb): ?>
                                    <option value="<?= (int) $rb->rombel_id ?>"><?= htmlspecialchars($rb->rombel_nama) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jumlah Siswa Ikut (Opsional)</label>
                            <input type="number" name="jumlah_siswa_ikut" id="pemasukanJumlahSiswa" class="form-control" min="0" value="0" placeholder="0">
                        </div>
                    </div>
                    <div id="wrapSaldoAwalHint" class="alert alert-info border-0 rounded-3 py-2 px-3 small mb-3 d-none">
                        <i class="bi bi-info-circle-fill me-1"></i> Gunakan opsi ini untuk memasukkan total saldo kas fisik/bank Poe Ibu yang sudah terkumpul sebelum pemakaian sistem.
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Transaksi / Pencatatan</label>
                        <input type="date" name="tanggal" id="pemasukanTanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Total Nominal Masuk (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                            <input type="number" name="total_nominal" id="pemasukanNominal" class="form-control fw-bold text-success" min="500" step="500" placeholder="25000" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Keterangan</label>
                        <input type="text" name="keterangan" id="pemasukanKeterangan" class="form-control" placeholder="Contoh: Setoran susulan PPP / Saldo awal kas BJB">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 py-3">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-4 fw-bold">Simpan Pemasukan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPenyaluranPoeibu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-danger text-white px-4 py-3">
                <h5 class="modal-title fw-bold mb-0" id="modalPenggunaanTitle"><i class="bi bi-heart-pulse-fill me-2"></i>Input Penggunaan Dana Poe Ibu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= base_url('poeibu/simpan_penyaluran') ?>">
                <input type="hidden" name="edit_id" id="penggunaanEditId" value="0">
                <input type="hidden" name="filter_tgl_awal" value="<?= htmlspecialchars($tgl_awal) ?>">
                <input type="hidden" name="filter_tgl_akhir" value="<?= htmlspecialchars($tgl_akhir) ?>">
                <input type="hidden" name="filter_rombel_id" value="<?= !empty($rombel_id) ? (int) $rombel_id : '' ?>">
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-0 rounded-3 py-2 px-3 small mb-3">
                        <i class="bi bi-wallet2 me-1"></i> Saldo kas siap pakai: <strong>Rp <?= number_format($ringkasan['saldo_kas'], 0, ',', '.') ?></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Penggunaan</label>
                        <input type="date" name="tanggal" id="penggunaanTanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori Penggunaan (SE Gub Jabar 149/2025)</label>
                        <select name="kategori" id="penggunaanKategori" class="form-select">
                            <option value="Pendidikan">Pendidikan (Biaya / Perlengkapan Sekolah)</option>
                            <option value="Kesehatan">Kesehatan (Biaya Berobat / Ongkos RS)</option>
                            <option value="Sosial Darurat">Sosial Darurat / Bencana / Kedukaan</option>
                            <option value="Lainnya">Operasional / Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Penerima / Tujuan Penggunaan</label>
                        <input type="text" name="penerima" id="penggunaanPenerima" class="form-control" placeholder="Contoh: Siswa XI-3 (Bantuan Seragam) / Warga" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nominal Penggunaan (Rp)</label>
                        <input type="number" name="nominal" id="penggunaanNominal" class="form-control" min="500" step="500" placeholder="50000" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Uraian Kebutuhan</label>
                        <textarea name="uraian" id="penggunaanUraian" class="form-control" rows="2" placeholder="Keterangan singkat penggunaan dana..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 py-3">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4 fw-bold">Simpan Penggunaan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    (function() {
        const searchInp = document.getElementById('searchRiwayatPoeibu');
        if (searchInp) {
            searchInp.addEventListener('input', function() {
                const q = this.value.toLowerCase();
                document.querySelectorAll('#tblRiwayatPoeibu tbody tr').forEach(tr => {
                    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        }
    })();

    function openInputPenggunaanModal() {
        document.getElementById('modalPenggunaanTitle').innerHTML = '<i class="bi bi-heart-pulse-fill me-2"></i>Input Penggunaan Dana Poe Ibu';
        document.getElementById('penggunaanEditId').value = '0';
        document.getElementById('penggunaanTanggal').value = '<?= date('Y-m-d') ?>';
        document.getElementById('penggunaanKategori').value = 'Pendidikan';
        document.getElementById('penggunaanPenerima').value = '';
        document.getElementById('penggunaanNominal').value = '';
        document.getElementById('penggunaanUraian').value = '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPenyaluranPoeibu')).show();
    }

    function openEditPenggunaanModal(row) {
        document.getElementById('modalPenggunaanTitle').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Edit Penggunaan Dana Poe Ibu';
        document.getElementById('penggunaanEditId').value = row.id || '0';
        document.getElementById('penggunaanTanggal').value = row.tanggal || '<?= date('Y-m-d') ?>';
        document.getElementById('penggunaanKategori').value = row.kategori || 'Pendidikan';
        document.getElementById('penggunaanPenerima').value = row.penerima || '';
        document.getElementById('penggunaanNominal').value = row.nominal || 0;
        document.getElementById('penggunaanUraian').value = row.uraian || '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPenyaluranPoeibu')).show();
    }

    function toggleJenisPemasukanModal() {
        const j = document.getElementById('pemasukanSumberInput').value;
        const wrapKelas = document.getElementById('wrapPemasukanKelasFields');
        const hintSaldo = document.getElementById('wrapSaldoAwalHint');
        const selRombel = document.getElementById('pemasukanRombelId');
        if (j === 'saldo_awal') {
            wrapKelas.classList.add('d-none');
            hintSaldo.classList.remove('d-none');
            if (selRombel) selRombel.required = false;
        } else {
            wrapKelas.classList.remove('d-none');
            hintSaldo.classList.add('d-none');
            if (selRombel) selRombel.required = true;
        }
    }

    function openInputPemasukanModal(defaultJenis) {
        document.getElementById('modalPemasukanTitle').innerHTML = defaultJenis === 'saldo_awal'
            ? '<i class="bi bi-wallet-fill me-2"></i>Input Saldo Awal / Kas Eksisting Poe Ibu'
            : '<i class="bi bi-plus-circle-fill me-2"></i>Input Pemasukan Susulan Kelas';
        document.getElementById('pemasukanEditId').value = '0';
        document.getElementById('pemasukanSumberInput').value = defaultJenis || 'manual_admin';
        document.getElementById('pemasukanRombelId').value = '<?= !empty($rombel_id) ? (int) $rombel_id : '' ?>';
        document.getElementById('pemasukanJumlahSiswa').value = '0';
        document.getElementById('pemasukanTanggal').value = defaultJenis === 'saldo_awal' ? '<?= htmlspecialchars($tgl_awal) ?>' : '<?= date('Y-m-d') ?>';
        document.getElementById('pemasukanNominal').value = '';
        document.getElementById('pemasukanKeterangan').value = defaultJenis === 'saldo_awal'
            ? 'Saldo awal kas Poe Ibu sebelum pencatatan sistem'
            : '';
        toggleJenisPemasukanModal();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPemasukanPoeibu')).show();
    }

    function openEditPemasukanModal(row) {
        document.getElementById('modalPemasukanTitle').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Edit Data Pemasukan Poe Ibu';
        document.getElementById('pemasukanEditId').value = row.id || '0';
        document.getElementById('pemasukanSumberInput').value = row.sumber_input || 'manual_admin';
        document.getElementById('pemasukanRombelId').value = row.rombel_id || '';
        document.getElementById('pemasukanJumlahSiswa').value = row.jumlah_siswa_ikut || 0;
        document.getElementById('pemasukanTanggal').value = row.tanggal || '<?= date('Y-m-d') ?>';
        document.getElementById('pemasukanNominal').value = row.total_nominal || 0;
        document.getElementById('pemasukanKeterangan').value = row.keterangan || '';
        toggleJenisPemasukanModal();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPemasukanPoeibu')).show();
    }
</script>
