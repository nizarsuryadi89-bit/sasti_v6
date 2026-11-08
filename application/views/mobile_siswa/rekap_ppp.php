<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #f59e0b;
        --accent-glow: rgba(245, 158, 11, 0.3);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        --p-info: #3b82f6;
    }

    body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    h1, h2, h3, h4, h5, h6, .outfit { font-family: 'Outfit', sans-serif; }

    .student-mobile-wrapper {
        max-width: 450px; margin: 0 auto; background: #f8fafc; min-height: 100vh;
        padding-bottom: 100px; position: relative; box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    .header-premium {
        background: var(--primary-gradient); padding: 40px 20px 60px;
        border-radius: 0 0 40px 40px; position: relative; overflow: hidden;
    }

    .header-premium::after {
        content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
    }

    .reveal { animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    @keyframes reveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .filter-box {
        background: white; border-radius: 24px; padding: 15px;
        border: 1px solid #e2e8f0; position: relative; z-index: 10;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }

    .jr-card {
        border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); box-shadow: var(--card-shadow);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); background: white;
        overflow: hidden;
    }
    
    .stat-pill {
        display: flex; align-items: center; justify-content: center; flex-direction: column;
        padding: 1rem 0.5rem; border-radius: 20px; background: white;
        box-shadow: var(--card-shadow);
    }
    
    .stat-icon {
        width: 40px; height: 40px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; margin-bottom: 8px;
    }

    /* Calendar CSS */
    .calendar-container {
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: white;
        box-shadow: var(--card-shadow);
    }
    .calendar-header {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
        font-weight: bold;
        font-size: 0.75rem;
        color: #64748b;
        padding: 1rem 0;
    }
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        grid-auto-rows: minmax(70px, auto);
    }
    .calendar-cell {
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.25rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        background: white;
    }
    .calendar-cell:nth-child(5n) { border-right: none; }
    .calendar-cell.empty { background: #f1f5f9; }
    
    .calendar-date {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-top: 4px;
        margin-bottom: 4px;
        width: 28px;
        height: 28px;
        line-height: 28px;
        text-align: center;
        border-radius: 50%;
    }
    .calendar-cell.today .calendar-date {
        background: var(--p-info);
        color: white;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }
    
    .cal-badge {
        font-size: 0.55rem;
        padding: 4px;
        border-radius: 6px;
        text-align: center;
        width: 90%;
        font-weight: 800;
        letter-spacing: 0.5px;
    }
    
    .abs-hadir { background: #dcfce7; color: #15803d; }
    .abs-izin { background: #dbeafe; color: #1d4ed8; }
    .abs-sakit { background: #fef9c3; color: #a16207; }
    .abs-alpa { background: #fee2e2; color: #b91c1c; }
    .abs-tidak { background: #fee2e2; color: #b91c1c; }

    @media (max-width: 380px) {
        .calendar-grid { grid-auto-rows: minmax(60px, auto); }
        .cal-badge { font-size: 0.5rem; padding: 2px; }
        .calendar-date { font-size: 0.75rem; width: 24px; height: 24px; line-height: 24px; }
    }
</style>

<?php $this->load->view('mobile_siswa/components/header', [
    'title' => 'Rekap Kehadiran PPP',
    'back_url' => base_url('dashboard_siswa')
]); ?>

    <div class="px-3 mhs-overlap-container">
        <!-- Filter Form -->
        <div class="filter-box reveal" style="animation-delay: 0.1s;">
            <form method="GET" action="<?= base_url('absensi_ppp/rekap_siswa') ?>" class="d-flex gap-2">
                <select name="bulan" class="form-select border-0 bg-light rounded-pill shadow-none fw-bold text-dark" onchange="this.form.submit()">
                    <?php
                    $months = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                    foreach ($months as $m_num => $m_name):
                    ?>
                        <option value="<?= $m_num ?>" <?= ($bulan == $m_num) ? 'selected' : '' ?>><?= $m_name ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="tahun" class="form-select border-0 bg-light rounded-pill shadow-none fw-bold text-dark" onchange="this.form.submit()">
                    <?php
                    $current_year = date('Y');
                    for ($y = $current_year - 1; $y <= $current_year + 1; $y++):
                    ?>
                        <option value="<?= $y ?>" <?= ($tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </form>
        </div>

        <!-- Statistik Section -->
        <div class="row g-3 mt-1 mb-4 reveal" style="animation-delay: 0.2s;">
            <div class="col-4">
                <div class="stat-pill">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <span class="fw-bold fs-5 text-dark"><?= $total_hadir ?></span>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem;">Hadir</small>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-pill">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-person-x-fill"></i>
                    </div>
                    <span class="fw-bold fs-5 text-dark"><?= $total_tidak_hadir ?></span>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem;">Alpha</small>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-pill">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-envelope-paper-heart-fill"></i>
                    </div>
                    <span class="fw-bold fs-5 text-dark"><?= $total_izin ?></span>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 0.6rem;">Izin/Skt</small>
                </div>
            </div>
        </div>

        <!-- Calendar View -->
        <?php 
        $rekap_map = [];
        if (!empty($rekap)) {
            foreach ($rekap as $r) {
                $rekap_map[$r['tanggal']] = strtolower($r['status']);
            }
        }

        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $first_day_date = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01";
        $first_day_of_week = date('N', strtotime($first_day_date)); 
        $empty_cells_before = ($first_day_of_week <= 5) ? ($first_day_of_week - 1) : 0;
        ?>
        
        <div class="calendar-container reveal" style="animation-delay: 0.3s;">
            <div class="calendar-header">
                <div>Sen</div>
                <div>Sel</div>
                <div>Rab</div>
                <div>Kam</div>
                <div>Jum</div>
            </div>
            <div class="calendar-grid">
                <?php 
                // empty cells before month starts
                for($i = 0; $i < $empty_cells_before; $i++) {
                    echo '<div class="calendar-cell empty"></div>';
                }
                
                $rendered_cells = $empty_cells_before;
                $today_date = date('Y-m-d');

                for($day = 1; $day <= $days_in_month; $day++) {
                    $date_str = $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                    $day_of_week = date('N', strtotime($date_str));
                    
                    // Skip Saturday (6) and Sunday (7)
                    if ($day_of_week > 5) continue;

                    $is_today = ($date_str == $today_date) ? 'today' : '';
                    
                    echo '<div class="calendar-cell '.$is_today.'">';
                    echo '<span class="calendar-date">'.$day.'</span>';
                    
                    if (isset($rekap_map[$date_str])) {
                        $s = $rekap_map[$date_str];
                        if (strpos($s, 'hadir') !== false && strpos($s, 'tidak') === false) {
                            $badge_class = 'abs-hadir';
                            $lbl = 'Hadir';
                        } elseif (strpos($s, 'izin') !== false) {
                            $badge_class = 'abs-izin';
                            $lbl = 'Izin';
                        } elseif (strpos($s, 'sakit') !== false) {
                            $badge_class = 'abs-sakit';
                            $lbl = 'Sakit';
                        } else {
                            $badge_class = 'abs-tidak';
                            $lbl = 'Alpha';
                        }
                        echo '<span class="cal-badge '.$badge_class.'">'.$lbl.'</span>';
                    }
                    echo '</div>';
                    
                    $rendered_cells++;
                }
                
                // empty cells after month ends to complete the grid of 5 columns
                $remaining = 5 - ($rendered_cells % 5);
                if($remaining < 5) {
                    for($i = 0; $i < $remaining; $i++) {
                        echo '<div class="calendar-cell empty"></div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
