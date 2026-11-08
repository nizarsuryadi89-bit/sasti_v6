<?php
$user_id = $this->session->userdata('user_id');
$siswa = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
    ->from('tbl_siswa')
    ->join('users', 'users.username = tbl_siswa.nim')
    ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
    ->where('users.id', $user_id)
    ->get()
    ->row_array();

$absensi_map = [];
foreach ($absensi as $a) {
    $absensi_map[$a['tanggal']] = [
        'status' => $a['status'],
        'hari' => $a['hari']
    ];
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #ec4899; /* Pink for keputrian */
    }
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }
    h1, h2, h3, h4, h5, h6, .outfit { font-family: 'Outfit', sans-serif; }
    
    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }
    
    .profile-header-premium {
        background: var(--primary-gradient);
        padding: 30px 20px 40px;
        border-radius: 0 0 30px 30px;
        position: relative;
        overflow: hidden;
    }
    .profile-header-premium::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .profile-image-container {
        position: relative;
        width: 65px;
        height: 65px;
        border-radius: 20px;
        padding: 3px;
        background: linear-gradient(45deg, var(--accent-color), transparent);
    }
    .profile-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 17px;
        border: 2px solid #1e293b;
    }
    .jr-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        background: white;
    }
    
    @keyframes reveal {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .reveal {
        animation: reveal 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }
</style>

<div class="student-mobile-wrapper pb-5">
    <!-- Header Section -->
    <div class="profile-header-premium shadow">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="profile-image-container shadow-sm">
                    <?php
                    $foto = (!empty($siswa) && !empty($siswa['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $siswa['foto']))
                        ? base_url('assets/foto_siswa/' . $siswa['foto'])
                        : base_url('assets/foto_siswa/default.jpg');
                    ?>
                    <img src="<?= $foto ?>" alt="Profile">
                </div>
                <div style="z-index: 1;">
                    <div class="text-white-50 small mb-0 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Siswi Putri</div>
                    <h5 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;"><?= !empty($siswa) ? htmlspecialchars($siswa['nama']) : 'Siswi' ?></h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.8rem;"><?= !empty($siswa) ? htmlspecialchars($siswa['rombel_nama'] ?? '-') : 'Kelas' ?></p>
                </div>
            </div>
            <a href="<?= base_url('home') ?>" class="bg-white bg-opacity-10 rounded-circle p-2 text-white shadow-sm" style="z-index: 1; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>

        <div class="text-center mt-3" style="z-index: 1; position: relative;">
            <h3 class="fw-bold text-white mb-1 outfit">Kehadiran Keputrian</h3>
            <p class="text-white-50 small mb-0">Kegiatan Rutin Hari Jumat</p>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="px-3" style="margin-top: -1.5rem; position: relative; z-index: 10;">
        
        <!-- Summary Stats Grid -->
        <div class="row g-2 mb-4 reveal">
            <div class="col-6">
                <div class="jr-card p-3 text-center h-100">
                    <i class="bi bi-calendar-check text-success mb-2 fs-3"></i>
                    <h3 class="fw-bold text-dark mb-0"><?= $hadir_count ?></h3>
                    <div class="text-muted small fw-bold" style="font-size: 0.7rem;">TOTAL HADIR</div>
                </div>
            </div>
            <div class="col-6">
                <div class="jr-card p-3 text-center h-100">
                    <i class="bi bi-calendar mb-2 fs-3" style="color: #ec4899;"></i>
                    <h3 class="fw-bold text-dark mb-0"><?= $total ?></h3>
                    <div class="text-muted small fw-bold" style="font-size: 0.7rem;">HARI TERCATAT</div>
                </div>
            </div>
        </div>

        <!-- History Calendar -->
        <div class="reveal" style="animation-delay: 0.2s;">
            <h6 class="fw-bold mb-3 outfit d-flex align-items-center justify-content-between">
                <span><i class="bi bi-calendar3 me-2" style="color: #ec4899;"></i> KALENDER KEHADIRAN</span>
            </h6>

            <div class="jr-card p-3 mb-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-sm btn-light bg-light rounded-circle" style="color: #ec4899;" onclick="changeMonth(-1)"><i class="bi bi-chevron-left"></i></button>
                    <div class="text-center fw-bold outfit" id="calendarMonthYear" style="font-size: 1.1rem; color: #ec4899;"></div>
                    <button class="btn btn-sm btn-light bg-light rounded-circle" style="color: #ec4899;" onclick="changeMonth(1)"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div class="d-grid" style="grid-template-columns: repeat(7, 1fr); gap: 0.35rem; text-align: center;" id="calendarGrid">
                    <!-- Days will be rendered here via JS -->
                </div>
            </div>

            <!-- Detail Container -->
            <div id="absensiDetailContainer" style="display: none; animation: reveal 0.5s;"></div>
            
            <div id="emptyMessage" class="text-center py-4" style="display: none; animation: reveal 0.5s;">
                <i class="bi bi-calendar-x text-muted opacity-25" style="font-size: 3rem;"></i>
                <p class="text-muted small mt-2">Tidak ada catatan kehadiran pada tanggal ini.</p>
            </div>
        </div>
    </div>
</div>

<script>
    const absensiMap = <?= json_encode($absensi_map) ?>;
    let currentYear = new Date().getFullYear();
    let currentMonth = new Date().getMonth(); // 0-11
    
    const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    
    document.addEventListener("DOMContentLoaded", function() {
        renderCalendar(currentYear, currentMonth);
    });

    function renderCalendar(year, month) {
        document.getElementById('calendarMonthYear').innerText = `${monthNames[month]} ${year}`;
        const grid = document.getElementById('calendarGrid');
        
        const firstDay = new Date(year, month, 1).getDay(); // 0(Sun) - 6(Sat)
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        let html = `
            <div class="extra-small text-muted fw-bold mb-1">M</div>
            <div class="extra-small text-muted fw-bold mb-1">S</div>
            <div class="extra-small text-muted fw-bold mb-1">S</div>
            <div class="extra-small text-muted fw-bold mb-1">R</div>
            <div class="extra-small text-muted fw-bold mb-1">K</div>
            <div class="extra-small text-muted fw-bold mb-1">J</div>
            <div class="extra-small text-muted fw-bold mb-1">S</div>
        `;
        
        for (let i = 0; i < firstDay; i++) {
            html += `<div></div>`;
        }
        
        const todayObj = new Date();
        const todayStr = `${todayObj.getFullYear()}-${String(todayObj.getMonth()+1).padStart(2, '0')}-${String(todayObj.getDate()).padStart(2, '0')}`;
        
        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = `${year}-${String(month+1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            const absen = absensiMap[dateStr];
            const isToday = dateStr === todayStr;
            
            let bgClass = 'text-muted';
            if (absen) {
                if (absen.status === 'Hadir') bgClass = 'bg-success text-white shadow-sm';
                else if (absen.status === 'Tidak Hadir') bgClass = 'bg-danger text-white shadow-sm';
                else if (absen.status === 'Sakit') bgClass = 'bg-warning text-dark shadow-sm';
                else if (absen.status === 'Izin') bgClass = 'bg-info text-white shadow-sm';
                else bgClass = 'bg-secondary text-white shadow-sm';
            } else if (isToday) {
                bgClass = 'bg-light border text-pink fw-bold';
            }
            
            const cursor = absen ? 'cursor: pointer; transform: scale(1.1); transition: 0.2s;' : 'cursor: pointer; opacity: 0.8;';
            const onclick = `onclick="showDetail('${dateStr}')"`;
            
            html += `<div class="rounded-circle d-flex align-items-center justify-content-center mx-auto ${bgClass}" 
                         style="width: 32px; height: 32px; font-size: 0.85rem; ${cursor}" 
                         ${onclick}>
                        ${d}
                    </div>`;
        }
        
        grid.innerHTML = html;
        
        document.getElementById('absensiDetailContainer').style.display = 'none';
        document.getElementById('emptyMessage').style.display = 'none';
    }

    function changeMonth(delta) {
        currentMonth += delta;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        } else if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar(currentYear, currentMonth);
    }

    function showDetail(dateStr) {
        const container = document.getElementById('absensiDetailContainer');
        const emptyMsg = document.getElementById('emptyMessage');
        const absen = absensiMap[dateStr];
        
        if (absen) {
            emptyMsg.style.display = 'none';
            
            const dObj = new Date(dateStr);
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateFormatted = dObj.toLocaleDateString('id-ID', options);
            
            let badgeClass = 'bg-secondary';
            if (absen.status === 'Hadir') badgeClass = 'bg-success';
            else if (absen.status === 'Tidak Hadir') badgeClass = 'bg-danger';
            else if (absen.status === 'Sakit') badgeClass = 'bg-warning text-dark';
            else if (absen.status === 'Izin') badgeClass = 'bg-info';
            
            container.innerHTML = `
                <div class="jr-card p-3 border shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-bold outfit" style="font-size: 0.95rem; color: #ec4899;">${dateFormatted}</div>
                        </div>
                        <span class="badge ${badgeClass} rounded-pill extra-small px-3 py-2">${absen.status}</span>
                    </div>
                </div>
            `;
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
            emptyMsg.style.display = 'block';
        }
    }
</script>
