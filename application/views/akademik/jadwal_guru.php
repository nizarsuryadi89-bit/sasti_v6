<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$waktu_cfg = $this->Jadwal_model->get_waktu_pembelajaran();
$time_slots = $waktu_cfg['slots'];
$breaks_reg = $waktu_cfg['breaks']['reguler'] ?? [];
$breaks_jum = $waktu_cfg['breaks']['jumat'] ?? [];

$hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

// Pastels for mapel
$palette = [
    '#e0e7ff', '#dcfce7', '#fef3c7', '#ffedd5', '#fce7f3', 
    '#ccfbf1', '#fae8ff', '#f1f5f9', '#fed7aa', '#ddd6fe'
];
$mapel_colors = [];
$c_idx = 0;
foreach ($jadwal as $j) {
    if (!isset($mapel_colors[$j->mapel_id])) {
        $mapel_colors[$j->mapel_id] = $palette[$c_idx % count($palette)];
        $c_idx++;
    }
}

// Build 10x5 matrix
$matrix = [];
foreach ($hari_list as $h) {
    for ($i = 1; $i <= 10; $i++) {
        $matrix[$h][$i] = null;
    }
}

$total_jp_counter = 0;
$ringkasan_mapel = [];

foreach ($jadwal as $j) {
    $sessions = [
        ['hari' => $j->hari, 'jam_mulai' => $j->jam_mulai, 'jam_selesai' => $j->jam_selesai]
    ];
    if (!empty($j->hari_2) && !empty($j->jam_mulai_2) && !empty($j->jam_selesai_2)) {
        $sessions[] = ['hari' => $j->hari_2, 'jam_mulai' => $j->jam_mulai_2, 'jam_selesai' => $j->jam_selesai_2];
    }

    foreach ($sessions as $sess) {
        $start_time = !empty($sess['jam_mulai']) ? strtotime((string)$sess['jam_mulai']) : 0;
        $end_time = !empty($sess['jam_selesai']) ? strtotime((string)$sess['jam_selesai']) : 0;
        $h = $sess['hari'];
        if (!$start_time || !$end_time || empty($h) || !in_array($h, $hari_list)) continue;

        $start_slot = null;
        $end_slot = null;

        foreach ($time_slots as $idx => $ts) {
            $slot_start = strtotime(str_replace('.', ':', $h == 'Jumat' ? $ts['j_start'] : $ts['start']));
            $slot_end = strtotime(str_replace('.', ':', $h == 'Jumat' ? $ts['j_end'] : $ts['end']));

            if ($start_time < ($slot_end - 60) && $end_time > ($slot_start + 60)) {
                if ($start_slot === null) $start_slot = $idx;
                $end_slot = $idx;
            }
        }

        if ($start_slot !== null && $end_slot !== null) {
            if ($start_slot <= 4 && $end_slot >= 5) $end_slot = 4;
            if ($start_slot <= 6 && $end_slot >= 7) $end_slot = 6;

            $rowspan = $end_slot - $start_slot + 1;
            $total_jp_counter += $rowspan;

            // Summary data
            $r_key = $j->nama_mapel . '_' . $j->rombel_nama;
            if (!isset($ringkasan_mapel[$r_key])) {
                $ringkasan_mapel[$r_key] = [
                    'mapel' => $j->nama_mapel,
                    'kode'  => $j->kode_mapel ?: '-',
                    'rombel'=> $j->rombel_nama,
                    'jp'    => $rowspan,
                    'hari'  => [$h]
                ];
            } else {
                $ringkasan_mapel[$r_key]['jp'] += $rowspan;
                if (!in_array($h, $ringkasan_mapel[$r_key]['hari'])) {
                    $ringkasan_mapel[$r_key]['hari'][] = $h;
                }
            }

            $matrix[$h][$start_slot] = [
                'type' => 'cell',
                'rowspan' => $rowspan,
                'data' => $j,
                'jam_text' => substr($sess['jam_mulai'], 0, 5) . ' - ' . substr($sess['jam_selesai'], 0, 5)
            ];
            for ($s = $start_slot + 1; $s <= $end_slot; $s++) {
                $matrix[$h][$s] = 'skip';
            }
        }
    }
}

$guru_nama = $selected_guru ? $selected_guru->guru_namalengkap : ($this->session->userdata('nama') ?: 'Guru Pengampu');
$guru_nip  = $selected_guru ? ($selected_guru->guru_nip ?: '-') : '-';
$guru_foto = !empty($selected_guru->foto) && file_exists('./assets/foto_guru/' . $selected_guru->foto) 
    ? base_url('assets/foto_guru/' . $selected_guru->foto) 
    : base_url('assets/foto_siswa/Default.jpg');
?>

<style>
    /* Screen Styles */
    .rekap-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 15px 40px;
    }
    .jadwal-sheet {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        padding: 30px;
        border: 1px solid #e2e8f0;
    }
    .sheet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #0f172a;
        padding-bottom: 15px;
        margin-bottom: 15px;
    }
    .school-info h4 {
        font-family: 'Times New Roman', serif;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        font-size: 1.4rem;
        letter-spacing: 0.5px;
    }
    .school-info p {
        margin: 2px 0 0;
        font-size: 0.85rem;
        color: #475569;
    }
    .teacher-badge-box {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        color: #ffffff;
        padding: 10px 18px;
        border-radius: 10px;
        text-align: right;
    }
    .teacher-badge-box .t-name {
        font-weight: 700;
        font-size: 1rem;
        margin: 0;
    }
    .teacher-badge-box .t-nip {
        font-size: 0.78rem;
        opacity: 0.9;
        margin: 0;
    }
    
    /* Table Styling */
    .table-rekap-guru {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Inter', sans-serif;
        table-layout: fixed;
    }
    .table-rekap-guru th, .table-rekap-guru td {
        border: 1px solid #334155;
        padding: 4px;
        text-align: center;
        vertical-align: middle;
    }
    .table-rekap-guru thead th {
        background-color: #f1f5f9;
        color: #0f172a;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 8px 4px;
    }
    .table-rekap-guru thead th.col-waktu {
        width: 110px;
    }
    .table-rekap-guru .waktu-cell {
        font-size: 0.75rem;
        font-weight: 600;
        color: #334155;
        background: #f8fafc;
        line-height: 1.2;
    }
    .table-rekap-guru .waktu-cell small {
        color: #64748b;
        font-size: 0.68rem;
        display: block;
        margin-top: 1px;
    }
    .table-rekap-guru .istirahat-cell {
        background: #e2e8f0 !important;
        color: #1e293b;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 4px !important;
    }
    .cell-slot {
        border-radius: 6px;
        padding: 6px 4px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transition: transform 0.1s;
    }
    .cell-slot .r-nama {
        font-weight: 800;
        font-size: 1rem;
        color: #0f172a;
        line-height: 1.1;
    }
    .cell-slot .m-nama {
        font-size: 0.75rem;
        font-weight: 600;
        color: #334155;
        margin-top: 2px;
        line-height: 1.1;
    }
    .cell-slot .m-jam {
        font-size: 0.68rem;
        color: #64748b;
        margin-top: 2px;
    }
    .slot-empty {
        color: #cbd5e1;
        font-size: 0.8rem;
    }

    /* Print Styles: Fits cleanly on 1 page A4 Landscape */
    @media print {
        @page {
            size: A4 landscape;
            margin: 5mm 7mm;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        html, body {
            width: 100% !important;
            height: auto !important;
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            color: #000000 !important;
        }
        .top-header, .mobile-header, .mobile-dock, .navbar, .sidebar, .sidebar-overlay, .no-print, header, footer, #ai-chat-fab, .ai-fab {
            display: none !important;
        }
        .main-content, .content-wrapper, .rekap-wrapper {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .jadwal-sheet {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            border-radius: 0 !important;
            width: 100% !important;
        }
        .sheet-header {
            border-bottom: 1.5px solid #000 !important;
            margin-bottom: 5px !important;
            padding-bottom: 4px !important;
        }
        .sheet-header img {
            width: 42px !important;
            height: 42px !important;
        }
        .school-info h4 {
            font-size: 1.05rem !important;
        }
        .school-info p {
            font-size: 0.76rem !important;
            margin: 1px 0 0 !important;
        }
        .school-info small {
            font-size: 0.68rem !important;
        }
        .teacher-badge-box {
            background: #e2e8f0 !important;
            color: #000 !important;
            border: 1px solid #000 !important;
            padding: 5px 12px !important;
        }
        .teacher-badge-box .t-name {
            font-size: 0.85rem !important;
        }
        .teacher-badge-box .t-nip {
            font-size: 0.68rem !important;
        }
        .table-rekap-guru th, .table-rekap-guru td {
            border: 1px solid #000 !important;
            padding: 2px 3px !important;
        }
        .table-rekap-guru thead th {
            background-color: #e2e8f0 !important;
            color: #000 !important;
            font-size: 0.72rem !important;
            padding: 4px 2px !important;
        }
        .table-rekap-guru .waktu-cell {
            font-size: 0.65rem !important;
            line-height: 1.1 !important;
        }
        .table-rekap-guru .waktu-cell small {
            font-size: 0.58rem !important;
        }
        .table-rekap-guru .istirahat-cell {
            font-size: 0.64rem !important;
            padding: 2px !important;
        }
        .cell-slot {
            padding: 2px 3px !important;
        }
        .cell-slot .r-nama {
            font-size: 0.82rem !important;
        }
        .cell-slot .m-nama {
            font-size: 0.64rem !important;
            margin-top: 1px !important;
        }
        .cell-slot .m-jam {
            font-size: 0.58rem !important;
            margin-top: 1px !important;
        }
        .page-break-avoid {
            page-break-inside: avoid;
            break-inside: avoid;
            margin-top: 6px !important;
            padding-top: 4px !important;
            font-size: 0.7rem !important;
        }
    }
</style>

<div class="rekap-wrapper">
    <!-- Action Bar (Hidden on Print) -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 no-print">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('akademik') ?>" class="btn btn-outline-secondary rounded-pill btn-sm px-3 fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Akademik
            </a>
            <h5 class="fw-bold mb-0 text-dark ms-2">
                <i class="bi bi-calendar-week text-primary me-2"></i>Rekap Jadwal Guru (1 Halaman)
            </h5>
        </div>
        
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if ($is_admin && !empty($all_guru)): ?>
                <!-- Filter Guru (Khusus Admin) -->
                <form method="get" action="<?= base_url('akademik/jadwal_guru') ?>" class="d-flex align-items-center m-0">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 fw-bold text-muted"><i class="bi bi-person me-1"></i> Guru:</span>
                        <select name="guru_id" class="form-select border-start-0 fw-semibold" onchange="this.form.submit()" style="max-width: 250px;">
                            <?php foreach ($all_guru as $g): ?>
                                <option value="<?= $g->guru_id ?>" <?= (string)$guru_id === (string)$g->guru_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($g->guru_namalengkap) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            <?php endif; ?>

            <button type="button" class="btn btn-primary rounded-pill btn-sm px-4 fw-bold shadow-sm" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i> Cetak Jadwal (1 Halaman A4)
            </button>
        </div>
    </div>

    <!-- Sheet Container -->
    <div class="jadwal-sheet">
        <!-- Header Kop -->
        <div class="sheet-header">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= base_url('assets/' . ($sekolah['logo'] ?? 'logo_sasti_baru.png')) ?>" alt="Logo" style="width: 55px; height: 55px; object-fit: contain;">
                <div class="school-info">
                    <?php
                    $nama_sekolah = trim((string) ($sekolah['sekolah'] ?? 'SMA NEGERI 4'));
                    $kota_sekolah = trim((string) ($sekolah['kota'] ?? ''));
                    $judul_sekolah = ($kota_sekolah !== '' && stripos($nama_sekolah, $kota_sekolah) === false)
                        ? ($nama_sekolah . ' ' . $kota_sekolah)
                        : $nama_sekolah;
                    $alamat_sekolah = trim((string) ($sekolah['alamat'] ?? ''));
                    if ($alamat_sekolah !== '' && $kota_sekolah !== '' && stripos($alamat_sekolah, $kota_sekolah) === false) {
                        $alamat_sekolah .= ', ' . $kota_sekolah;
                    }
                    ?>
                    <h4><?= strtoupper(htmlspecialchars($judul_sekolah)) ?></h4>
                    <p class="fw-bold text-dark" style="font-size: 0.95rem;">
                        JADWAL MENGAJAR GURU &bull; <?= strtoupper($semester_label) ?> &bull; TAHUN PELAJARAN <?= $tahun_label ?>
                    </p>
                    <small class="text-muted d-block" style="font-size: 0.75rem;">
                        <?= htmlspecialchars($alamat_sekolah) ?>
                        <?php if (!empty($sekolah['telepon'])): ?>
                            &bull; Telp: <?= htmlspecialchars($sekolah['telepon']) ?>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <img src="<?= $guru_foto ?>" alt="Foto Guru" class="rounded-circle object-fit-cover d-none d-sm-block" width="48" height="48" style="border: 2px solid #e2e8f0;">
                <div class="teacher-badge-box">
                    <div class="t-name"><?= htmlspecialchars($guru_nama) ?></div>
                    <div class="t-nip">NIP: <?= htmlspecialchars($guru_nip) ?></div>
                    <div class="badge bg-white text-dark fw-bold mt-1" style="font-size: 0.72rem;">
                        Total Beban: <?= $total_jp_counter ?> JP / Minggu
                    </div>
                </div>
            </div>
        </div>

        <!-- Matrix Table -->
        <div class="table-responsive">
            <table class="table-rekap-guru">
                <thead>
                    <tr>
                        <th class="col-waktu">Waktu</th>
                        <?php foreach ($hari_list as $h): ?>
                            <th><?= $h ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($time_slots as $slot_idx => $slot): ?>
                        <?php if (!empty($breaks_reg[$slot_idx]) || !empty($breaks_jum[$slot_idx])): ?>
                            <?php
                            $parts = [];
                            if (!empty($breaks_reg[$slot_idx])) {
                                foreach ($breaks_reg[$slot_idx] as $br) {
                                    $parts[] = 'Senin-Kamis: ' . htmlspecialchars($br['label']) . ' (' . htmlspecialchars($br['waktu']) . ')';
                                }
                            }
                            if (!empty($breaks_jum[$slot_idx])) {
                                foreach ($breaks_jum[$slot_idx] as $bj) {
                                    $parts[] = 'Jumat: ' . htmlspecialchars($bj['label']) . ' (' . htmlspecialchars($bj['waktu']) . ')';
                                }
                            }
                            ?>
                            <tr>
                                <td colspan="6" class="istirahat-cell">
                                    <i class="bi bi-cup-hot me-1"></i> <?= implode(' &nbsp;|&nbsp; ', $parts) ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <tr>
                            <td class="waktu-cell">
                                <strong>Jam <?= $slot_idx ?></strong><br>
                                <?= $slot['start'] ?> - <?= $slot['end'] ?>
                                <small>(Jum: <?= $slot['j_start'] ?> - <?= $slot['j_end'] ?>)</small>
                            </td>

                            <?php foreach ($hari_list as $h): ?>
                                <?php 
                                $cell = $matrix[$h][$slot_idx];
                                if ($cell === 'skip'): 
                                    continue;
                                elseif ($cell === null): 
                                ?>
                                    <td><span class="slot-empty">-</span></td>
                                <?php 
                                else: 
                                    $d = $cell['data'];
                                    $rowspan = $cell['rowspan'];
                                    $bg_color = $mapel_colors[$d->mapel_id] ?? '#e0e7ff';
                                    $is_ppp = stripos($d->nama_mapel, 'Pembiasaan') !== false || stripos($d->nama_mapel, 'PPP') !== false;
                                ?>
                                    <td rowspan="<?= $rowspan ?>" style="padding: 3px;">
                                        <div class="cell-slot shadow-xs" style="background-color: <?= $bg_color ?>; border: 1px solid rgba(0,0,0,0.12);">
                                            <div class="r-nama"><?= htmlspecialchars($d->rombel_nama) ?></div>
                                            <div class="m-nama"><?= htmlspecialchars($is_ppp ? 'PPP' : $d->nama_mapel) ?></div>
                                            <div class="m-jam"><?= $cell['jam_text'] ?></div>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Summary & Signatures (Page Break Avoid) -->
        <div class="row mt-3 pt-2 page-break-avoid" style="font-size: 0.8rem;">
            <!-- Ringkasan Kelas & JP -->
            <div class="col-7">
                <div class="fw-bold mb-1 text-dark">Ringkasan Mengajar:</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (!empty($ringkasan_mapel)): ?>
                        <?php foreach ($ringkasan_mapel as $rm): ?>
                            <div class="border rounded px-2 py-1 bg-light">
                                <strong><?= htmlspecialchars($rm['rombel']) ?></strong>: 
                                <?= htmlspecialchars($rm['mapel']) ?> 
                                <span class="badge bg-secondary"><?= $rm['jp'] ?> JP</span>
                                <small class="text-muted">(<?= implode(', ', $rm['hari']) ?>)</small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted fst-italic">Belum ada jadwal mengajar aktif pada semester ini.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tanda Tangan -->
            <div class="col-5 text-end">
                <div style="display: inline-block; text-align: center; min-width: 220px;">
                    <div>Tasikmalaya, <?= date('d F Y') ?></div>
                    <div class="fw-bold mt-1">Guru Mata Pelajaran,</div>
                    <div style="height: 50px;"></div>
                    <div class="fw-bold text-decoration-underline"><?= htmlspecialchars($guru_nama) ?></div>
                    <div>NIP. <?= htmlspecialchars($guru_nip) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
