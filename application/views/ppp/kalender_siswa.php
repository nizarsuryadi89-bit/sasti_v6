<?php
$user_id = $this->session->userdata('user_id');
$siswa = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
    ->from('tbl_siswa')
    ->join('users', 'users.username = tbl_siswa.nim')
    ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
    ->where('users.id', $user_id)
    ->get()
    ->row_array();

// Prepare absensi map for JavaScript
$absensi_map = [];
foreach ($absensi as $a) {
    $absensi_map[$a['tanggal']] = [
        'status' => $a['status'],
        'hari' => $a['hari']
    ];
}
?>

<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #f59e0b;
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
        background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, transparent 70%);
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
    
    /* Reveal Animation */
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
                    <div class="text-white-50 small mb-0 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Siswa</div>
                    <h5 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;"><?= !empty($siswa) ? htmlspecialchars($siswa['nama']) : 'Siswa' ?></h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.8rem;"><?= !empty($siswa) ? htmlspecialchars($siswa['rombel_nama'] ?? '-') : 'Kelas' ?></p>
                </div>
            </div>
            <a href="<?= base_url('home') ?>" class="bg-white bg-opacity-10 rounded-circle p-2 text-white shadow-sm" style="z-index: 1; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>

        <div class="text-center mt-3" style="z-index: 1; position: relative;">
            <h3 class="fw-bold text-white mb-1 outfit">Kehadiran PPP</h3>
            <p class="text-white-50 small mb-0">Pembiasaan Positif Pagi</p>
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
                    <i class="bi bi-calendar text-primary mb-2 fs-3"></i>
                    <h3 class="fw-bold text-dark mb-0"><?= $total ?></h3>
                    <div class="text-muted small fw-bold" style="font-size: 0.7rem;">HARI TERCATAT</div>
                </div>
            </div>
        </div>

        <!-- History Calendar -->
        <div class="reveal" style="animation-delay: 0.2s;">
            <h6 class="fw-bold mb-3 outfit d-flex align-items-center justify-content-between">
                <span><i class="bi bi-calendar3 me-2 text-primary"></i> KALENDER KEHADIRAN</span>
            </h6>

            <div class="jr-card p-3 mb-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-sm btn-light bg-light rounded-circle text-primary" onclick="changeMonth(-1)"><i class="bi bi-chevron-left"></i></button>
                    <div class="text-center fw-bold outfit text-primary" id="calendarMonthYear" style="font-size: 1.1rem;"></div>
                    <button class="btn btn-sm btn-light bg-light rounded-circle text-primary" onclick="changeMonth(1)"><i class="bi bi-chevron-right"></i></button>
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

        <!-- SOP Timeline Hari Ini -->
        <div class="reveal" style="animation-delay: 0.3s;">
            <h6 class="fw-bold mb-3 outfit d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-task me-2 text-primary"></i> SOP PPP HARI INI</span>
            </h6>
            <div class="jr-card p-0 mb-4 shadow-sm overflow-hidden">
                <?php if (in_array($day_number, [2,3,4,5])): ?>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item border-0 p-3">
                            <div class="fw-bold text-dark mb-1">06.30 - 07.00 <span class="badge bg-primary ms-1">Pembukaan</span></div>
                            <div class="text-muted small">Asmaul Husna, Tadarus, Pengabsenan, Pengecekan Kelengkapan</div>
                            <div class="mt-3 d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-sm btn-info text-white rounded-pill shadow-sm" onclick="bukaAsmaulHusna()"><i class="bi bi-book me-1"></i> Asmaul Husna</button>
                                <?php if (isset($jadwal_tadarus) && !empty($jadwal_tadarus)): ?>
                                    <?php 
                                        $surat_parts = explode(' - ', $jadwal_tadarus['surat']);
                                        $surat_nomor = isset($surat_parts[0]) ? trim($surat_parts[0]) : '';
                                    ?>
                                    <button type="button" class="btn btn-sm btn-success rounded-pill shadow-sm" onclick="bukaTadarus('<?= htmlspecialchars($surat_nomor) ?>', '<?= htmlspecialchars($jadwal_tadarus['ayat']) ?>', '<?= htmlspecialchars(addslashes($jadwal_tadarus['surat'])) ?>')"><i class="bi bi-book-half me-1"></i> Tadarus (<?= htmlspecialchars($jadwal_tadarus['surat']) ?>: <?= htmlspecialchars($jadwal_tadarus['ayat']) ?>)</button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-secondary rounded-pill shadow-sm" disabled><i class="bi bi-book-half me-1"></i> Tadarus (Belum Diatur)</button>
                                <?php endif; ?>
                            </div>
                        </li>
                        <li class="list-group-item border-0 p-3 border-top">
                            <div class="fw-bold text-dark mb-1">07.00 - 07.30 <span class="badge bg-success ms-1">Utama</span></div>
                            <div class="text-muted small">
                                <?php 
                                    if ($day_number == 2) echo "Senam Anak Indonesia Hebat di Lapang";
                                    if ($day_number == 3) echo "Shalat Dhuha (Atau Pengajian Bulanan)";
                                    if ($day_number == 4) echo "Berseka";
                                    if ($day_number == 5) echo "Shalat Dhuha / Pengajian Bersama";
                                ?>
                            </div>
                        </li>
                        <li class="list-group-item border-0 p-3 border-top">
                            <div class="fw-bold text-dark mb-1">07.30 - 08.00 <span class="badge bg-warning text-dark ms-1">Sarapan</span></div>
                            <div class="text-muted small">Sarapan Bersama (MBG) di Kelas</div>
                        </li>
                    </ul>
                <?php else: ?>
                    <div class="p-4 text-center text-muted small">Tidak ada SOP khusus untuk hari ini.</div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Modal Asmaul Husna -->
<div class="modal fade" id="modalAsmaulHusna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header bg-info text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-book me-2"></i>Asmaul Husna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="contentAsmaulHusna">
                <div class="text-center py-5">
                    <div class="spinner-border text-info" role="status"></div>
                    <p class="mt-2 text-muted">Memuat data Asmaul Husna...</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tadarus -->
<div class="modal fade" id="modalTadarus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header bg-success text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-book-half me-2"></i><span id="titleTadarus">Tadarus</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light" id="contentTadarus">
                <div class="text-center py-5">
                    <div class="spinner-border text-success" role="status"></div>
                    <p class="mt-2 text-muted">Memuat data Tadarus...</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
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
                bgClass = 'bg-light border text-primary fw-bold';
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
        
        // Hide detail when changing month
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
                            <div class="fw-bold outfit text-primary" style="font-size: 0.95rem;">${dateFormatted}</div>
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
    let asmaulHusnaLoaded = false;

    function bukaAsmaulHusna() {
        let modal = new bootstrap.Modal(document.getElementById('modalAsmaulHusna'));
        modal.show();
        
        if (asmaulHusnaLoaded) return; // Prevent multiple fetches
        
        $.get('https://api.aladhan.com/v1/asmaAlHusna', function(response) {
            if(response.code === 200) {
                let html = '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-2">';
                response.data.forEach(function(item) {
                    html += `
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius:10px;">
                            <div class="card-body text-center p-2">
                                <h4 class="text-dark mb-1" style="font-family: 'Amiri', serif; font-size: 1.5rem;" dir="rtl">${item.name}</h4>
                                <div class="fw-bold text-info" style="font-size: 0.85rem;">${item.transliteration}</div>
                                <small class="text-muted d-block" style="font-size: 0.7rem; line-height: 1.1; margin-top: 2px;">${item.en.meaning}</small>
                            </div>
                        </div>
                    </div>`;
                });
                html += '</div>';
                $('#contentAsmaulHusna').html(html);
                asmaulHusnaLoaded = true;
            } else {
                $('#contentAsmaulHusna').html('<div class="alert alert-danger">Gagal memuat data.</div>');
            }
        }).fail(function() {
            $('#contentAsmaulHusna').html('<div class="alert alert-danger">Gagal menghubungi server API.</div>');
        });
    }

    function parseRentangAyat(ayatString) {
        let ayatList = [];
        let parts = ayatString.split(',');
        parts.forEach(function(part) {
            if (part.includes('-')) {
                let range = part.split('-');
                let start = parseInt(range[0]);
                let end = parseInt(range[1]);
                if (!isNaN(start) && !isNaN(end)) {
                    for (let i = start; i <= end; i++) {
                        ayatList.push(i);
                    }
                }
            } else {
                let num = parseInt(part);
                if (!isNaN(num)) ayatList.push(num);
            }
        });
        return ayatList;
    }

    function bukaTadarus(suratNomor, ayatString, suratNama) {
        $('#titleTadarus').text(suratNama + ' Ayat ' + ayatString);
        let modal = new bootstrap.Modal(document.getElementById('modalTadarus'));
        modal.show();
        
        $('#contentTadarus').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-success" role="status"></div>
                <p class="mt-2 text-muted">Memuat Surat...</p>
            </div>
        `);

        // Validasi apakah suratNomor mengandung angka
        if (!suratNomor || isNaN(parseInt(suratNomor))) {
            $('#contentTadarus').html('<div class="alert alert-danger"><strong>Format surat lama terdeteksi.</strong><br>Sistem kini menggunakan API Al-Quran. Silakan beri tahu Guru Anda untuk memperbarui Jadwal Tadarus hari ini.</div>');
            return;
        }

        let suratNomorInt = parseInt(suratNomor);
        let ayatToRead = parseRentangAyat(ayatString);

        $.get('https://equran.id/api/v2/surat/' + suratNomorInt, function(response) {
            if(response.code === 200) {
                let html = '<div class="vstack gap-3">';
                let ayats = response.data.ayat;
                let found = false;
                
                ayats.forEach(function(a) {
                    if (ayatToRead.includes(a.nomorAyat)) {
                        found = true;
                        html += `
                        <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                                    <span class="badge bg-success rounded-pill px-3 py-2">Ayat ${a.nomorAyat}</span>
                                </div>
                                <div class="text-end mb-4" dir="rtl">
                                    <div class="fw-bold lh-lg" style="font-family: 'Amiri', serif; color: #1e293b; font-size: 2.2rem;">${a.teksArab}</div>
                                </div>
                                <p class="text-muted mb-0 small">"${a.teksIndonesia}"</p>
                            </div>
                        </div>`;
                    }
                });
                html += '</div>';
                
                if (!found) {
                    html = '<div class="alert alert-warning">Ayat yang dijadwalkan tidak ditemukan dalam surat ini.</div>';
                }
                $('#contentTadarus').html(html);
            } else {
                $('#contentTadarus').html('<div class="alert alert-danger">Gagal memuat data surat.</div>');
            }
        }).fail(function() {
            $('#contentTadarus').html('<div class="alert alert-danger">Gagal menghubungi server Equran.</div>');
        });
    }
</script>
