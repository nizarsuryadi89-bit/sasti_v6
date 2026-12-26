<?php
error_reporting(0);
?>
<style>
    .bg-orange {
        background-color: #ff8c00 !important;
        color: white !important;
    }

    .bg-light-yellow {
        background-color: #fff8dc !important;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #000 !important;
    }

    .cell-hadir {
        background-color: #00ff00 !important;
        color: black;
        font-weight: bold;
        text-align: center;
        font-size: 0.8rem;
    }

    .cell-sakit {
        background-color: #fffacd !important;
        color: black;
        text-align: center;
    }

    /* LemonChiffon? Image shows white/clear for sakit or maybe different. Using text. */
    .cell-izin {
        background-color: yellow !important;
        color: black;
        text-align: center;
    }

    .cell-alpha {
        background-color: red !important;
        color: white;
        text-align: center;
    }

    /* Image specific styling */
    .header-orange {
        background-color: #FFA500;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }

    .row-yellow {
        background-color: #FFF8DC;
    }

    .cell-green {
        background-color: #00FF00 !important;
        text-align: center;
        vertical-align: middle;
        -webkit-print-color-adjust: exact;
    }

    /* Print Styling */
    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            visibility: hidden;
            background: white !important;
        }

        .main-content, .card, .card-body, .table-responsive {
            visibility: visible;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }

        /* Hide specific elements */
        #sidebar, .navbar, .btn, .d-flex.justify-content-between .d-flex, footer, .text-muted.small {
            display: none !important;
        }

        /* Ensure Table colors print */
        .table {
            border-collapse: collapse !important;
            width: 100% !important;
        }
        
        .header-orange {
            background-color: #FFA500 !important;
            -webkit-print-color-adjust: exact; 
        }
        .header-orange.text-white {
             color: black !important; /* Save Ink? Or keep white text? Keep white if background prints */
        }
    }
</style>

<div class="container-fluid py-4">
    <?php
    $semester_selected = isset($semester_selected) ? $semester_selected : ($info['semester'] ?? 'Ganjil');
    $actions = '<div class="btn-group btn-group-sm shadow-sm rounded-pill overflow-hidden me-1">
        <a href="' . base_url('akademik/rekap_absen/' . $info['id'] . '?semester=Ganjil') . '" class="btn ' . ($semester_selected === 'Ganjil' ? 'btn-warning text-dark fw-bold' : 'btn-outline-light') . ' px-3">Ganjil</a>
        <a href="' . base_url('akademik/rekap_absen/' . $info['id'] . '?semester=Genap') . '" class="btn ' . ($semester_selected === 'Genap' ? 'btn-success text-white fw-bold' : 'btn-outline-light') . ' px-3">Genap</a>
    </div>
    <a href="' . base_url('akademik/export_rekap_excel/' . $info['id'] . '?semester=' . urlencode($semester_selected)) . '" target="_blank" class="btn btn-light shadow-sm fw-bold text-success">
        <i class="bi bi-file-earmark-excel"></i> Excel
    </a>
    <button onclick="window.print()" class="btn btn-light shadow-sm fw-bold text-primary">
        <i class="bi bi-printer"></i> Cetak
    </button>
    <a href="' . base_url('akademik') . '" class="btn btn-outline-light shadow-sm fw-bold">
        Kembali
    </a>';

    $this->load->view('components/header', [
        'title' => 'Rekap Absensi (Semester ' . htmlspecialchars($semester_selected) . ')',
        'subtitle' => htmlspecialchars($info['mapel'] . ' - ' . $info['rombel']) . ' | Guru: ' . htmlspecialchars($info['guru']),
        'actions' => $actions
    ]);
    ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th rowspan="2" class="header-orange" width="3%">NO</th>
                            <th rowspan="2" class="header-orange" width="20%">NAMA SISWA</th>
                            <th rowspan="2" class="header-orange" width="5%">JK</th>
                            <th rowspan="2" class="header-orange" width="7%">KELAS</th>
                            <th colspan="20" class="header-orange">PERTEMUAN KE-</th>
                            <th colspan="4" class="header-orange">TOTAL</th>
                        </tr>
                        <?php
                        // Create a lookup map for dates/material by meeting number
                        $meeting_map = [];
                        if (!empty($dates)) {
                            foreach ($dates as $d) {
                                $meeting_map[$d->pertemuan_ke] = $d;
                            }
                        }

                        for ($i = 1; $i <= 20; $i++):
                            $meta = isset($meeting_map[$i]) ? $meeting_map[$i] : null;
                            $tooltip = $meta ? date('d-m-Y', strtotime($meta->tanggal)) . ' : ' . $meta->materi : 'Belum terlaksana';
                            ?>
                            <th class="header-orange" width="30px" title="<?= $tooltip ?>" data-bs-toggle="tooltip">
                                <?= $i ?>
                            </th>
                        <?php endfor; ?>

                        <!-- Empty Header Check Removed -->

                        <th class="header-orange bg-success text-white" width="30px">H</th>
                        <th class="header-orange bg-info text-white" width="30px">S</th>
                        <th class="header-orange bg-warning text-white" width="30px">I</th>
                        <th class="header-orange bg-danger text-white" width="30px">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($rekap as $r): ?>
                            <tr class="row-yellow">
                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>
                                <td class="fw-bold">
                                    <?= $r['nama'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $r['jk'] ?>
                                </td>
                                <td class="text-center">
                                    <?= $r['kelas'] ?>
                                </td>

                                <?php for ($i = 1; $i <= 20; $i++): ?>
                                    <?php
                                    // Lookup by Meeting Number Key
                                    $status = isset($r['absensi'][$i]) ? $r['absensi'][$i] : '';

                                    $class = '';
                                    $text = '-'; // Default empty
                            
                                    if ($status == 'H' || $status == 'Hadir') {
                                        $class = 'cell-green';
                                        $text = 'H';
                                    } elseif ($status == 'S' || $status == 'Sakit') {
                                        $class = '';
                                        $text = 'S';
                                    } elseif ($status == 'I' || $status == 'Izin') {
                                        $class = 'cell-izin';
                                        $text = 'I';
                                    } elseif ($status == 'A' || $status == 'Alpha') {
                                        $class = 'cell-alpha';
                                        $text = 'A';
                                    }

                                    // Tooltip info
                                    $meta = (isset($meeting_map) && isset($meeting_map[$i])) ? $meeting_map[$i] : null;
                                    $tgl_display = $meta ? date('d-m-Y', strtotime($meta->tanggal)) : '-';
                                    $tooltip = $meta ? "Pertemuan $i ($tgl_display): $status" : "Pertemuan $i : Belum terlaksana";
                                    ?>

                                    <td class="<?= $class ?>" title="<?= $tooltip ?>">
                                        <?= ($status) ? $text : '' ?>
                                    </td>
                                <?php endfor; ?>

                                <!-- Empty Dates Check Removed -->

                                <!-- Totals Calculation -->
                                <?php
                                $h = 0;
                                $s = 0;
                                $i = 0;
                                $a = 0;
                                foreach ($r['absensi'] as $status) {
                                    if ($status == 'H' || $status == 'Hadir')
                                        $h++;
                                    elseif ($status == 'S' || $status == 'Sakit')
                                        $s++;
                                    elseif ($status == 'I' || $status == 'Izin')
                                        $i++;
                                    elseif ($status == 'A' || $status == 'Alpha')
                                        $a++;
                                }
                                ?>
                                <td class="text-center fw-bold">
                                    <?= $h ?>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= $s ?>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= $i ?>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= $a ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3 px-3 pb-3">
        <small class="text-muted">* Tampilan disesuaikan dengan format yang diminta.</small>
    </div>
</div>