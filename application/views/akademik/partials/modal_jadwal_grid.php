<?php
$time_slots = [
    1 => ['start' => '06:30', 'end' => '07:15', 'label' => '1) 06.30 - 07.15'],
    2 => ['start' => '07:15', 'end' => '08:00', 'label' => '2) 07.15 - 08.00'],
    3 => ['start' => '08:00', 'end' => '08:45', 'label' => '3) 08.00 - 08.45'],
    4 => ['start' => '08:45', 'end' => '09:30', 'label' => '4) 08.45 - 09.30'],
    'istirahat_1' => ['label' => 'Istirahat Ke-1', 'is_break' => true],
    5 => ['start' => '09:45', 'end' => '10:30', 'label' => '5) 09.45 - 10.30'],
    6 => ['start' => '10:30', 'end' => '11:15', 'label' => '6) 10.30 - 11.15'],
    'istirahat_2' => ['label' => 'Istirahat Ke-2', 'is_break' => true],
    7 => ['start' => '12:00', 'end' => '12:45', 'label' => '7) 12.00 - 12.45'],
    8 => ['start' => '12:45', 'end' => '13:30', 'label' => '8) 12.45 - 13.30'],
    9 => ['start' => '13:30', 'end' => '14:15', 'label' => '9) 13.30 - 14.15'],
    10 => ['start' => '14:15', 'end' => '15:00', 'label' => '10) 14.15 - 15.00'],
];

$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

$grid = [];
foreach ($days as $day) {
    for ($i = 1; $i <= 10; $i++) {
        $grid[$day][$i] = null;
    }
}

if (!function_exists('get_slots_for_time')) {
    function get_slots_for_time($start, $end, $time_slots) {
        $start = substr($start, 0, 5);
        $end = substr($end, 0, 5);
        $slots = [];
        
        // Special case for PPP
        if ($start == '07:00' && $end == '07:30') {
            return [1, 2];
        }

        foreach ($time_slots as $idx => $slot) {
            if (isset($slot['is_break'])) continue;
            // Overlap detection
            if ($start < $slot['end'] && $end > $slot['start']) {
                $slots[] = $idx;
            }
        }
        return $slots;
    }
}

if (isset($jadwal) && is_array($jadwal)) {
    foreach ($jadwal as $j) {
        // Process Sesi 1
        if (!empty($j->hari) && !empty($j->jam_mulai) && !empty($j->jam_selesai) && in_array($j->hari, $days)) {
            $slots = get_slots_for_time($j->jam_mulai, $j->jam_selesai, $time_slots);
            if (!empty($slots)) {
                $first_slot = $slots[0];
                $grid[$j->hari][$first_slot] = [
                    'jadwal' => $j,
                    'rowspan' => count($slots),
                    'tipe' => (stripos($j->nama_mapel, 'Pembiasaan') !== false || stripos($j->nama_mapel, 'PPP') !== false) ? 'PPP' : 'REGULER'
                ];
                for ($i = 1; $i < count($slots); $i++) {
                    $grid[$j->hari][$slots[$i]] = 'skip';
                }
            }
        }
        // Process Sesi 2
        if (!empty($j->hari_2) && !empty($j->jam_mulai_2) && !empty($j->jam_selesai_2) && in_array($j->hari_2, $days)) {
            $slots = get_slots_for_time($j->jam_mulai_2, $j->jam_selesai_2, $time_slots);
            if (!empty($slots)) {
                $first_slot = $slots[0];
                $grid[$j->hari_2][$first_slot] = [
                    'jadwal' => $j,
                    'rowspan' => count($slots),
                    'tipe' => (stripos($j->nama_mapel, 'Pembiasaan') !== false || stripos($j->nama_mapel, 'PPP') !== false) ? 'PPP' : 'REGULER'
                ];
                for ($i = 1; $i < count($slots); $i++) {
                    $grid[$j->hari_2][$slots[$i]] = 'skip';
                }
            }
        }
    }
}
$colors = [
    '#dbeafe', // blue
    '#dcfce7', // green
    '#fef3c7', // yellow/amber
    '#ffedd5', // orange
    '#fce7f3', // pink
    '#e0e7ff', // indigo
    '#ccfbf1', // teal
    '#fae8ff', // fuchsia
    '#f3e8ff', // purple
    '#d1fae5', // emerald
    '#fef08a', // yellow
    '#fed7aa', // orange light
];

$rombel_color_map = [];
$color_index = 0;

if (!function_exists('get_color_for_rombel')) {
    function get_color_for_rombel($rombel_nama, $colors, &$rombel_color_map, &$color_index) {
        if (!isset($rombel_color_map[$rombel_nama])) {
            $rombel_color_map[$rombel_nama] = $colors[$color_index % count($colors)];
            $color_index++;
        }
        return $rombel_color_map[$rombel_nama];
    }
}
?>

<style>
    .table-jadwal-grid th, .table-jadwal-grid td {
        white-space: nowrap;
        vertical-align: middle;
    }
    .table-jadwal-grid th:first-child, .table-jadwal-grid td:first-child {
        min-width: 110px;
    }
    .table-jadwal-grid td.cell-jadwal {
        min-width: 80px;
    }
    .jadwal-text-kelas {
        white-space: nowrap;
        font-size: 1.1rem !important;
    }
</style>

<div class="modal fade" id="modalJadwalGrid" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(90deg, #1e293b, #334155); border-bottom: 4px solid #4f46e5;">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo" style="height: 40px; background: white; padding: 3px; border-radius: 8px;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Jadwal Pelajaran Anda</h5>
                        <small class="text-white-50">Tahun Pelajaran Aktif</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="table-responsive p-3" style="max-height: 70vh; overflow-y: auto;">
                    <table class="table table-bordered table-jadwal-grid table-sm align-middle text-center mb-0" style="background: white; border-color: #cbd5e1;">
                        <thead style="background: #06b6d4; color: black; font-weight: bold; position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th class="py-2">WAKTU</th>
                                <?php foreach ($days as $day): ?>
                                    <th class="py-2 text-uppercase" style="width: 17%;"><?= $day ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($time_slots as $idx => $slot): ?>
                                <?php if (isset($slot['is_break'])): ?>
                                    <tr style="background: #e2e8f0;">
                                        <td colspan="6" class="fw-bold py-1 text-muted"><?= $slot['label'] ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td class="fw-bold text-dark" style="font-size: 0.8rem; white-space: nowrap;"><?= $slot['label'] ?></td>
                                        <?php foreach ($days as $day): ?>
                                            <?php 
                                            $cell = $grid[$day][$idx];
                                            if ($cell === 'skip') continue;

                                            if (is_array($cell)) {
                                                $j = $cell['jadwal'];
                                                $rowspan = $cell['rowspan'];
                                                $is_ppp = $cell['tipe'] == 'PPP';
                                                
                                                $bg_color = get_color_for_rombel($j->rombel_nama, $colors, $rombel_color_map, $color_index);

                                                if ($is_ppp) {
                                                    echo '<td rowspan="'.$rowspan.'" class="align-top text-start cell-jadwal" style="border: 2px solid #94a3b8; background: #f8fafc;">';
                                                    echo '<small class="text-muted" style="font-size: 0.65rem;">PPP</small><br>';
                                                    echo '<div class="fw-bold text-dark fs-5 text-center mt-1 jadwal-text-kelas">'.$j->rombel_nama.'</div>';
                                                    echo '</td>';
                                                } else {
                                                    echo '<td rowspan="'.$rowspan.'" class="align-top text-start cell-jadwal" style="border: 2px solid #94a3b8; background: '.$bg_color.';">';
                                                    // echo '<small class="text-muted" style="font-size: 0.65rem;">20.INF</small><br>'; // optional kode mapel
                                                    echo '<div class="fw-bold text-dark fs-5 text-center mt-2 jadwal-text-kelas">'.$j->rombel_nama.'</div>';
                                                    echo '</td>';
                                                }
                                            } else {
                                                echo '<td></td>';
                                            }
                                            ?>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white border-0 py-2">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-show modal once per session
    document.addEventListener("DOMContentLoaded", function() {
        if (!sessionStorage.getItem('has_seen_jadwal_grid')) {
            var myModal = new bootstrap.Modal(document.getElementById('modalJadwalGrid'));
            myModal.show();
            sessionStorage.setItem('has_seen_jadwal_grid', 'true');
        }
    });
</script>
