<style>
    .rekap-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem 2rem;
    }

    .rekap-kpi-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        padding: 1rem 1.25rem;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }

    .rekap-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .rekap-table thead th {
        background: #f1f5f9;
        color: #1e293b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 2px solid #cbd5e1;
        vertical-align: middle;
        padding: 0.65rem 0.5rem;
    }

    .rekap-table tbody td {
        font-size: 0.82rem;
        padding: 0.55rem 0.5rem;
        vertical-align: middle;
        border-color: #e2e8f0;
    }

    .cell-done {
        background: #dcfce7 !important;
        color: #166534;
        font-weight: 700;
        border-radius: 8px;
        padding: 0.25rem 0.45rem;
        display: inline-block;
        font-size: 0.75rem;
        min-width: 48px;
    }

    .cell-miss {
        background: #fee2e2 !important;
        color: #991b1b;
        font-weight: 700;
        border-radius: 8px;
        padding: 0.25rem 0.45rem;
        display: inline-block;
        font-size: 0.75rem;
        min-width: 48px;
    }

    .cell-warn {
        background: #fef3c7 !important;
        color: #92400e;
        font-weight: 700;
        border-radius: 8px;
        padding: 0.25rem 0.45rem;
        display: inline-block;
        font-size: 0.75rem;
        min-width: 48px;
    }

    .sticky-col-no {
        position: sticky;
        left: 0;
        background: inherit;
        z-index: 2;
    }

    .sticky-col-nama {
        position: sticky;
        left: 42px;
        background: #ffffff;
        z-index: 2;
        box-shadow: 2px 0 6px rgba(15, 23, 42, 0.04);
    }

    .rekap-table thead th.sticky-col-no,
    .rekap-table thead th.sticky-col-nama {
        background: #f1f5f9;
        z-index: 3;
    }

    .print-only-header,
    .print-only-ttd,
    .print-only-inline {
        display: none;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 8mm 8mm;
        }

        html,
        body,
        .content-wrapper,
        .main-content,
        main,
        .rekap-body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            min-height: auto !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .top-header,
        .mobile-header,
        #sidebar,
        .sidebar,
        .sidebar-overlay,
        .mobile-dock,
        .navbar,
        header,
        nav,
        footer,
        .main-footer,
        .no-print,
        .rekap-header-wrap,
        .screen-only-inline {
            display: none !important;
        }

        .print-only-inline {
            display: inline !important;
        }

        .rekap-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            margin-bottom: 6px !important;
        }

        .rekap-legend {
            padding: 5px 8px !important;
            margin-bottom: 6px !important;
        }

        .rekap-legend-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 3px 10px !important;
        }

        .rekap-legend-item {
            font-size: 7pt !important;
            padding: 2px 5px !important;
            border-radius: 4px !important;
            text-align: left !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            display: block !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .sticky-col-no,
        .sticky-col-nama {
            position: static !important;
            box-shadow: none !important;
        }

        .rekap-table {
            table-layout: fixed !important;
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .rekap-table thead {
            display: table-header-group;
        }

        .rekap-table tfoot {
            display: table-footer-group;
        }

        .rekap-table tr {
            page-break-inside: avoid;
        }

        .rekap-table th,
        .rekap-table td,
        .rekap-table thead th,
        .rekap-table tbody td {
            min-width: 0 !important;
            font-size: 7.2pt !important;
            padding: 2.5px 4px !important;
            border: 1px solid #94a3b8 !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }

        .rekap-table th.col-no { width: 26px !important; }
        .rekap-table th.col-nama { width: 145px !important; }
        .rekap-table th.col-stat { width: 38px !important; }
        .rekap-table th.col-ket { width: 125px !important; }

        .cell-done,
        .cell-miss,
        .cell-warn {
            font-size: 6.8pt !important;
            padding: 1px 3px !important;
            min-width: 0 !important;
            border-radius: 4px !important;
        }

        .print-only-header {
            display: block !important;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 6px;
            margin-bottom: 6px;
        }

        .print-only-ttd {
            display: flex !important;
            justify-content: space-between;
            margin-top: 14px;
            page-break-inside: avoid;
            font-size: 8.5pt !important;
        }
    }
</style>

<?php
    $is_kuis = (isset($mode) && $mode === 'kuis');
    $aktif_param = $only_active ? '?status=aktif' : '';
    $back_url = base_url(($is_kuis ? 'akademik/kuis/' : 'akademik/materi/') . $jadwal->id);
    $rekap_base_url = base_url(($is_kuis ? 'akademik/rekap_kuis/' : 'akademik/rekap_tugas/') . $jadwal->id . ($only_active ? '' : '?status=aktif'));
    $excel_url = base_url(($is_kuis ? 'akademik/export_rekap_kuis_excel/' : 'akademik/export_rekap_tugas_excel/') . $jadwal->id . $aktif_param);
    $detail_base_url = base_url($is_kuis ? 'akademik/lihat_hasil_kuis/' : 'akademik/respon_materi/');

    $noun_title = $is_kuis ? 'Ulangan / Kuis' : 'Semua Tugas';
    $noun_short = $is_kuis ? 'Kuis / Ulangan' : 'Materi / Tugas';
    $wa_lines = [
        $is_kuis ? "*REKAPAN LAPORAN ULANGAN / KUIS SISWA*" : "*REKAPAN LAPORAN TUGAS SISWA*",
        "Mapel: " . $info['mapel'],
        "Kelas: " . $info['rombel'],
        "Wali Kelas: " . $info['walikelas'],
        "Guru Mapel: " . $info['guru'],
        "Total " . $noun_short . ": " . $summary['total_materi'] . " | Siswa Tuntas: " . $summary['siswa_tuntas'] . "/" . $summary['total_siswa'],
        "",
        $is_kuis ? "*Daftar Siswa Belum Ikut / Belum Selesai Ulangan:*" : "*Daftar Siswa Belum Lengkap Tugas:*"
    ];
    $wa_no = 1;
    foreach ($rekap_siswa as $rs) {
        if ($rs['belum'] > 0) {
            $wa_lines[] = $wa_no++ . ". " . $rs['nama'] . " (Sudah " . $rs['sudah'] . "/" . $summary['total_materi'] . ", Belum: " . implode(", ", $rs['belum_list']) . ")";
        }
    }
    if ($wa_no === 1) {
        $wa_lines[] = $is_kuis ? "Semua siswa sudah menyelesaikan seluruh ulangan/kuis." : "Semua siswa sudah tuntas mengerjakan seluruh tugas.";
    }
    $wa_report_text = implode("\n", $wa_lines);
?>

<div class="rekap-body">
    <div class="rekap-header-wrap no-print">
        <?php $this->load->view('components/header', [
            'title' => '<a href="' . $back_url . '" class="text-white text-decoration-none me-2" title="Kembali"><i class="bi bi-arrow-left"></i></a> Rekapan Laporan ' . $noun_title,
            'subtitle' => htmlspecialchars($info['mapel']) . ' &middot; ' . htmlspecialchars($info['rombel']) . ' &middot; Wali Kelas: <strong>' . htmlspecialchars($info['walikelas']) . '</strong>',
            'actions' => '
                <div class="d-flex align-items-center gap-2 flex-wrap mt-2 mt-md-0">
                    <a href="' . $rekap_base_url . '" class="btn btn-sm ' . ($only_active ? 'btn-light text-dark' : 'btn-outline-light') . ' rounded-pill fw-bold px-3" style="font-size:0.78rem;">
                        <i class="bi bi-funnel me-1"></i>' . ($only_active ? ($is_kuis ? 'Tampilkan Semua (+Mendatang)' : 'Tampilkan Semua (+Draft)') : ($is_kuis ? 'Hanya Sudah Dibuka' : 'Hanya Materi Aktif')) . '
                    </a>
                    <button type="button" id="btnSalinWa" class="btn btn-sm btn-success rounded-pill fw-bold px-3 shadow-sm" style="font-size:0.78rem;">
                        <i class="bi bi-whatsapp me-1"></i>Salin Laporan WA
                    </button>
                    <a href="' . $excel_url . '" class="btn btn-sm btn-light text-success rounded-pill fw-bold px-3 shadow-sm" style="font-size:0.78rem;">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i>Excel
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-warning text-dark rounded-pill fw-bold px-3 shadow-sm" style="font-size:0.78rem;">
                        <i class="bi bi-printer-fill me-1"></i>Cetak / PDF
                    </button>
                </div>
            '
        ]); ?>
    </div>

    <!-- Kop Laporan Cetak -->
    <div class="print-only-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">LAPORAN REKAPAN KETUNTASAN <?= strtoupper($noun_short) ?> SISWA</h5>
                <div style="font-size: 9.5pt;">
                    <strong>Mata Pelajaran:</strong> <?= htmlspecialchars($info['mapel']) ?> &nbsp;|&nbsp;
                    <strong>Kelas:</strong> <?= htmlspecialchars($info['rombel']) ?> &nbsp;|&nbsp;
                    <strong>Wali Kelas:</strong> <?= htmlspecialchars($info['walikelas']) ?>
                </div>
            </div>
            <div class="text-end" style="font-size: 9pt;">
                <div><strong>Guru Pengampu:</strong> <?= htmlspecialchars($info['guru']) ?></div>
                <div>Dicetak: <?= $tanggal ?></div>
            </div>
        </div>
    </div>

    <!-- KPI Ringkasan -->
    <div class="row g-3 mb-3 no-print">
        <div class="col-6 col-lg-3">
            <div class="rekap-kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-bold d-block">SISWA AKTIF</small>
                    <h4 class="fw-bold mb-0"><?= $summary['total_siswa'] ?></h4>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 fs-4"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="rekap-kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted fw-bold d-block">TOTAL <?= strtoupper($noun_short) ?></small>
                    <h4 class="fw-bold mb-0"><?= $summary['total_materi'] ?></h4>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 fs-4"><i class="bi bi-<?= $is_kuis ? 'lightning-charge-fill' : 'journals' ?>"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="rekap-kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-success fw-bold d-block">TUNTAS SEMUA</small>
                    <h4 class="fw-bold text-success mb-0"><?= $summary['siswa_tuntas'] ?> <small class="text-muted fs-6">Siswa</small></h4>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 fs-4"><i class="bi bi-check-circle-fill"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="rekap-kpi-card d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-danger fw-bold d-block">MASIH ADA BELUM</small>
                    <h4 class="fw-bold text-danger mb-0"><?= $summary['siswa_belum'] ?> <small class="text-muted fs-6">Siswa</small></h4>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2 fs-4"><i class="bi bi-exclamation-triangle-fill"></i></div>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="rekap-card p-3 mb-3 no-print">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2">
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3 js-filter-rekap active" data-filter="all">
                    Semua (<?= $summary['total_siswa'] ?>)
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3 js-filter-rekap" data-filter="belum">
                    Belum Lengkap (<?= $summary['siswa_belum'] ?>)
                </button>
                <button type="button" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 js-filter-rekap" data-filter="tuntas">
                    Sudah Tuntas (<?= $summary['siswa_tuntas'] ?>)
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark rounded-pill fw-bold px-3 js-filter-rekap" data-filter="kosong">
                    Belum Sama Sekali (<?= $summary['siswa_kosong'] ?>)
                </button>
            </div>
            <div style="max-width: 280px;" class="w-100">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="rekapSearch" class="form-control border-start-0" placeholder="Cari nama atau NIS siswa...">
                </div>
            </div>
        </div>
    </div>

    <!-- Legenda Kolom Tugas / Kuis -->
    <?php if (!empty($materi)): ?>
    <div class="rekap-card p-3 mb-3 rekap-legend">
        <div class="fw-bold small text-dark mb-1"><i class="bi bi-list-ol me-1 text-primary no-print"></i> Keterangan Daftar <?= $noun_short ?>:</div>
        <div class="d-flex flex-wrap gap-2 rekap-legend-grid">
            <?php foreach ($materi as $m): ?>
                <?php $st = $materi_stats[$m->id] ?? ['sudah' => 0, 'belum' => 0]; ?>
                <a href="<?= $detail_base_url . $m->id ?>" class="text-decoration-none badge bg-light text-dark border px-2 py-2 rekap-legend-item" title="Klik untuk cek detail <?= htmlspecialchars($m->judul) ?>">
                    <span class="badge bg-primary me-1"><?= $m->kode_singkat ?></span>
                    <?= htmlspecialchars(mb_strimwidth($m->judul, 0, 38, '...')) ?>
                    <?php if (!$is_kuis && isset($m->status) && (int) $m->status === 0): ?>
                        <span class="badge bg-warning text-dark ms-1">Draft</span>
                    <?php elseif ($is_kuis && !empty($m->waktu_mulai) && strtotime($m->waktu_mulai) > time()): ?>
                        <span class="badge bg-info text-dark ms-1">Mendatang</span>
                    <?php endif; ?>
                    <span class="text-success fw-bold ms-1">(<?= $st['sudah'] ?>/<?= $summary['total_siswa'] ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabel Matriks Rekapan 1 Halaman -->
    <div class="rekap-card">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0 rekap-table" id="rekapTugasTable">
                <thead>
                    <tr>
                        <th class="text-center sticky-col-no col-no" style="width: 42px;">No</th>
                        <th class="sticky-col-nama col-nama" style="min-width: 200px;">Nama Siswa / NIS</th>
                        <?php foreach ($materi as $m): ?>
                            <th class="text-center" style="min-width: 82px;" title="<?= htmlspecialchars($m->judul) ?> (<?= !empty($m->created_at) ? date('d M Y', strtotime($m->created_at)) : '-' ?>)">
                                <div><?= $m->kode_singkat ?></div>
                                <div class="fw-normal text-muted" style="font-size: 0.64rem; text-transform: none;">
                                    <?= htmlspecialchars(mb_strimwidth($m->judul, 0, 14, '..')) ?>
                                </div>
                            </th>
                        <?php endforeach; ?>
                        <th class="text-center col-stat" style="min-width: 72px;">Sudah</th>
                        <th class="text-center col-stat" style="min-width: 72px;">Belum</th>
                        <th class="text-center col-stat" style="min-width: 68px;">%</th>
                        <th class="col-ket" style="min-width: 220px;"><?= $is_kuis ? 'Kuis Belum Selesai (Wali Kelas)' : 'Tugas Belum (Wali Kelas)' ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap_siswa)): ?>
                        <tr>
                            <td colspan="<?= 6 + count($materi) ?>" class="text-center py-4 text-muted">Belum ada siswa aktif pada rombel ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($rekap_siswa as $rs): ?>
                            <tr class="js-rekap-row"
                                data-search="<?= strtolower(htmlspecialchars($rs['nama'] . ' ' . $rs['nim'])) ?>"
                                data-belum="<?= (int) $rs['belum'] ?>"
                                data-sudah="<?= (int) $rs['sudah'] ?>">
                                <td class="text-center fw-bold text-muted sticky-col-no"><?= $no++ ?></td>
                                <td class="sticky-col-nama">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($rs['nama']) ?></div>
                                    <div class="text-muted screen-only-inline" style="font-size: 0.7rem;"><?= htmlspecialchars($rs['nim']) ?></div>
                                </td>
                                <?php foreach ($materi as $m): ?>
                                    <?php $c = $rs['cells'][$m->id]; $st_cell = $c['state'] ?? ($c['sudah'] ? 'done' : 'miss'); ?>
                                    <td class="text-center">
                                        <?php if ($c['sudah']): ?>
                                            <span class="cell-done" title="Sudah menyelesaikan <?= htmlspecialchars($m->judul) ?>">
                                                ✓ <span class="screen-only-inline">Sudah</span>
                                            </span>
                                        <?php elseif ($st_cell === 'proses'): ?>
                                            <span class="cell-warn" title="Sedang proses / belum klik kirim pada <?= htmlspecialchars($m->judul) ?>">
                                                ⏳ <span class="screen-only-inline">Proses</span>
                                            </span>
                                        <?php elseif ($st_cell === 'diskualifikasi'): ?>
                                            <span class="cell-warn" title="Terblokir / diskualifikasi pada <?= htmlspecialchars($m->judul) ?>">
                                                ⚠ <span class="screen-only-inline">Blokir</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="cell-miss" title="Belum mengerjakan <?= htmlspecialchars($m->judul) ?>">
                                                ✗ <span class="screen-only-inline">Belum</span>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-center fw-bold text-success"><?= $rs['sudah'] ?>/<?= $summary['total_materi'] ?></td>
                                <td class="text-center fw-bold <?= $rs['belum'] > 0 ? 'text-danger' : 'text-success' ?>"><?= $rs['belum'] ?></td>
                                <td class="text-center fw-bold"><?= $rs['persen'] ?>%</td>
                                <td>
                                    <?php if (empty($rs['belum_list'])): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Tuntas</span>
                                    <?php else: ?>
                                        <span class="text-danger fw-semibold screen-only-inline" style="font-size: 0.74rem;"><?= htmlspecialchars(implode(', ', $rs['belum_list'])) ?></span>
                                        <span class="text-danger fw-bold print-only-inline"><?= htmlspecialchars(implode(', ', $rs['belum_codes'])) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($materi)): ?>
                <tfoot>
                    <tr class="table-light fw-bold" style="font-size: 0.76rem;">
                        <td colspan="2" class="text-end">Total Sudah / Belum per Tugas:</td>
                        <?php foreach ($materi as $m): ?>
                            <?php $st = $materi_stats[$m->id] ?? ['sudah' => 0, 'belum' => 0]; ?>
                            <td class="text-center">
                                <span class="text-success"><?= $st['sudah'] ?></span> /
                                <span class="text-danger"><?= $st['belum'] ?></span>
                            </td>
                        <?php endforeach; ?>
                        <td colspan="4" class="text-muted">Ringkasan Kelas <?= htmlspecialchars($info['rombel']) ?></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <!-- Tanda Tangan Cetak -->
    <div class="print-only-ttd">
        <div style="width: 240px;">
            <p class="mb-0">Mengetahui,</p>
            <p class="mb-5">Wali Kelas <?= htmlspecialchars($info['rombel']) ?></p>
            <div class="fw-bold text-decoration-underline mt-4"><?= htmlspecialchars($info['walikelas']) ?></div>
            <div style="font-size: 8.5pt;">NIP. <?= htmlspecialchars($info['walikelas_nip']) ?></div>
        </div>
        <div style="width: 240px;">
            <p class="mb-0">Tasikmalaya, <?= $tanggal ?></p>
            <p class="mb-5">Guru Mata Pelajaran <?= htmlspecialchars($info['mapel']) ?></p>
            <div class="fw-bold text-decoration-underline mt-4"><?= htmlspecialchars($info['guru']) ?></div>
            <div style="font-size: 8.5pt;">NIP. <?= htmlspecialchars($info['guru_nip']) ?></div>
        </div>
    </div>
</div>

<textarea id="waReportPayload" class="d-none"><?= htmlspecialchars($wa_report_text) ?></textarea>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.js-rekap-row');
    const searchInput = document.getElementById('rekapSearch');
    const filterButtons = document.querySelectorAll('.js-filter-rekap');
    let activeFilter = 'all';

    function applyFilter() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        rows.forEach(function (row) {
            const hay = row.getAttribute('data-search') || '';
            const belum = parseInt(row.getAttribute('data-belum') || '0', 10);
            const sudah = parseInt(row.getAttribute('data-sudah') || '0', 10);
            let matchFilter = true;
            if (activeFilter === 'belum') matchFilter = belum > 0;
            else if (activeFilter === 'tuntas') matchFilter = belum === 0;
            else if (activeFilter === 'kosong') matchFilter = sudah === 0;

            row.style.display = (hay.indexOf(q) !== -1 && matchFilter) ? '' : 'none';
        });
    }

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterButtons.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeFilter = btn.getAttribute('data-filter');
            applyFilter();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    const btnWa = document.getElementById('btnSalinWa');
    if (btnWa) {
        btnWa.addEventListener('click', function () {
            const payload = document.getElementById('waReportPayload').value;
            const onCopied = function () {
                const orig = btnWa.innerHTML;
                btnWa.innerHTML = '<i class="bi bi-check2-all me-1"></i>Tersalin! Siap Kirim ke Wali Kelas';
                setTimeout(function () { btnWa.innerHTML = orig; }, 2200);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(payload).then(onCopied);
            } else {
                const ta = document.getElementById('waReportPayload');
                ta.classList.remove('d-none');
                ta.select();
                document.execCommand('copy');
                ta.classList.add('d-none');
                onCopied();
            }
        });
    }
});
</script>
