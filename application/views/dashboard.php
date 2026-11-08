<?php
/**
 * Dashboard SIAGA PATAS - Ultimate Refactor v5.0 "Splendor"
 * Optimized Architecture: Role-Based View Splitting
 */
?>

<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Optimized Dashboard Styles -->
<link rel="stylesheet" href="<?= base_url('assets/css/dashboard_v4.css')?>">

<div class="mesh-bg"></div>

<div class="dash-wrapper <?= ($is_siswa || (isset($is_orangtua) && $is_orangtua)) ? 'student-mode' : ''?>">
    <?php 
    if ($is_siswa) {
        $this->load->view('dashboard/siswa');
    } elseif (isset($is_orangtua) && $is_orangtua) {
        $this->load->view('dashboard/orangtua');
    } elseif (isset($is_bk) && $is_bk) {
        $this->load->view('dashboard/bk');
    } elseif ($is_operator) {
        $this->load->view('dashboard/operator');
    } else {
        $this->load->view('dashboard/admin');
    }
    ?>
</div>

<!-- ================= SHARED COMPONENTS ================= -->

<!-- Modal Pengumuman -->
<div class="modal fade" id="modalPengumuman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 bg-light p-4">
                <div class="d-flex align-items-center gap-3">
                    <div id="announceThemeBox" class="rounded-pill d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"></div>
                    <div>
                        <h5 class="modal-title fw-bold outfit text-dark mb-0" id="announceTitle"></h5>
                        <small class="text-muted" id="announceDate"></small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div id="announceContent" class="text-dark fs-5 fw-normal line-height-base" style="line-height: 1.8;"></div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Global Chart Configuration
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { 
                display: true, 
                position: 'bottom', 
                labels: { usePointStyle: true, font: { family: 'Outfit', size: 12 } } 
            } 
        },
        scales: {
            y: { grid: { borderDash: [5, 5], color: '#e2e8f0' }, border: { display: false }, ticks: { font: { family: 'Outfit' } } },
            x: { grid: { display: false }, ticks: { font: { family: 'Outfit' } } }
        }
    };

    // ANNOUNCEMENT MODAL HANDLER
    function showAnnounceModal(data) {
        const modal = new bootstrap.Modal(document.getElementById('modalPengumuman'));
        document.getElementById('announceTitle').innerText = data.judul;
        document.getElementById('announceContent').innerHTML = data.isi;
        document.getElementById('announceDate').innerText = 'Diterbitkan pada: ' + new Date(data.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });

        const themeBox = document.getElementById('announceThemeBox');
        const themeMap = {
            'keagamaan': { bg: '#10b981', icon: 'moon-stars-fill' },
            'akademik': { bg: '#6366f1', icon: 'book-half' },
            'kesiswa': { bg: '#f59e0b', icon: 'journal-text' },
            'sistem': { bg: '#f97316', icon: 'gear-wide-connected' }
        };
        const theme = themeMap[data.tipe] || themeMap['akademik'];

        themeBox.style.background = theme.bg + '15';
        themeBox.style.color = theme.bg;
        themeBox.innerHTML = `<i class="bi bi-${theme.icon} fs-4"></i>`;

        modal.show();
    }
</script>