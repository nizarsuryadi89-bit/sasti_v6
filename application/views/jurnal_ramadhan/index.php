<?php $is_siswa = ($this->session->userdata('level') == 'siswa');
$user_id = $this->session->userdata('user_id');
$siswa_data = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
    ->from('tbl_siswa')
    ->join('users', 'users.username = tbl_siswa.nim')
    ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
    ->where('users.id', $user_id)
    ->get()
    ->row_array();
?>

<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">

<!-- HEIC to JPG Converter -->
<script src="https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js"></script>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #10b981;
        --accent-glow: rgba(16, 185, 129, 0.3);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        --glass-bg: rgba(255, 255, 255, 0.8);
        --glass-border: rgba(255, 255, 255, 0.2);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .outfit {
        font-family: 'Outfit', sans-serif;
    }

    /* Student Mobile Wrapper */
    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    /* Profile Header Styling (Same as Dashboard) */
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
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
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

    .status-indicator {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 16px;
        height: 16px;
        background: #10b981;
        border: 3px solid #1e293b;
        border-radius: 50%;
    }

    .premium-badge {
        background: rgba(16, 185, 129, 0.1);
        color: var(--accent-color);
        padding: 4px 12px;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .jr-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        background: white;
    }

    .jr-stat-box {
        padding: 0.75rem;
        text-align: center;
    }

    /* Stat Box Icons */
    .jr-stat-box i {
        font-size: 1.2rem;
        margin-bottom: 0.25rem;
        display: block;
    }

    .jr-stat-box .count {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
    }

    .jr-stat-box .label {
        font-size: 0.65rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
    }

    .jr-history-item {
        position: relative;
        padding-left: 1.25rem;
        border-left: 2px dashed #e2e8f0;
        margin-left: 0.5rem;
        margin-bottom: 1rem;
    }

    .jr-history-item::before {
        content: '';
        position: absolute;
        left: -7px;
        top: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #10b981;
        border: 2px solid white;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    .reveal {
        animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    @keyframes reveal {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .extra-small {
        font-size: 0.7rem;
    }
</style>

<div class="student-mobile-wrapper pb-5">
        <!-- Profile Header Premium -->
        <div class="profile-header-premium reveal">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="profile-image-container">
                        <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.png'))?>"
                            alt="Profile">
                        <div class="status-indicator"></div>
                    </div>
                    <div>
                        <div class="premium-badge mb-1">E-Reporting</div>
                        <h5 class="text-white fw-bold mb-0 outfit">
                            <?= isset($siswa_data['nama']) ? $siswa_data['nama'] : 'Siswa'?>
                        </h5>
                        <p class="text-white-50 small mb-0">
                            <?= isset($siswa_data['rombel_nama']) ? $siswa_data['rombel_nama'] : 'Kelas'?>
                        </p>
                    </div>
                </div>
                <div class="bg-white bg-opacity-10 rounded-circle p-2">
                    <i class="bi bi-bell text-white"></i>
                </div>
            </div>

            <div
                class="d-flex flex-column bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10 glass-card">
                <div class="mb-2">
                    <h4 class="text-white fw-bold mb-0 outfit">Jurnal Ekologi</h4>
                    <p class="text-white-50 extra-small mb-0">Pesantren Ekologi • <?= count($jurnal_list)?> Entri</p>
                </div>
                <div class="d-flex gap-2 w-100 mt-3">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#modalModul"
                        class="btn btn-sm btn-light bg-opacity-25 text-white rounded-pill flex-grow-1 fw-bold border-0">
                        <i class="bi bi-folder-fill me-1"></i> Panduan
                    </button>
                    <a href="<?= base_url('jurnal_ramadhan/tambah')?>"
                        class="btn btn-sm btn-success rounded-pill flex-grow-1 fw-bold text-center decoration-none">
                        <i class="bi bi-plus-lg me-1"></i> Lapor
                    </a>
                </div>
            </div>
        </div>

        <div class="px-3" style="margin-top: -1rem;">
            <!-- Summary Stats -->
            <div class="row justify-content-center g-2 mb-4 reveal" style="animation-delay: 0.1s;">
                <div class="<?= $punishment > 0 ? 'col-3' : 'col-4'?>">
                    <div class="jr-card jr-stat-box">
                        <i class="bi bi-tree text-success"></i>
                        <div class="count"><?= isset($stats['total_jurnal']) ? $stats['total_jurnal'] : 0?></div>
                        <div class="label">Ekologi</div>
                    </div>
                </div>
                <div class="<?= $punishment > 0 ? 'col-3' : 'col-4'?>">
                    <div class="jr-card jr-stat-box">
                        <i class="bi bi-heart text-danger"></i>
                        <div class="count"><?= number_format((isset($stats['total_infak']) ? $stats['total_infak'] : 0) / 1000, 0)?>k</div>
                        <div class="label">Poe Ibu</div>
                    </div>
                </div>
                <div class="<?= $punishment > 0 ? 'col-3' : 'col-4'?>">
                    <div class="jr-card jr-stat-box">
                        <i class="bi bi-award text-warning"></i>
                        <div class="count"><?= $grade?></div>
                        <div class="label">Predikat</div>
                    </div>
                </div>
                <?php if ($punishment > 0): ?>
                <div class="col-3">
                    <div class="jr-card jr-stat-box bg-danger bg-opacity-10">
                        <i class="bi bi-exclamation-triangle text-danger"></i>
                        <div class="count text-danger"><?= $punishment?></div>
                        <div class="label text-danger">Juz</div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Verse Quote -->
            <div class="jr-card p-4 mb-4 reveal" style="animation-delay: 0.2s;">
                <p class="text-center fst-italic text-muted small mb-2">"(Ingatlah) ketika Tuhanmu berfirman kepada para
                    malaikat, “Aku hendak menjadikan khalifah di bumi.”..."</p>
                <div class="text-center fw-bold extra-small text-uppercase" style="letter-spacing: 1px;">QS. Al-Baqarah:
                    30
                </div>
            </div>

            <!-- History Calendar -->
            <div class="reveal" style="animation-delay: 0.4s;">
                <h6 class="fw-bold mb-3 outfit d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-calendar3 me-2 text-warning"></i> KALENDER LAPORAN</span>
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

                <!-- Selected Jurnal Detail Container -->
                <div id="jurnalDetailContainer" style="display: none; animation: reveal 0.5s;">
                    <!-- Detail content will be injected here -->
                </div>
                
                <div id="emptyJurnalMessage" class="text-center py-4" style="display: none; animation: reveal 0.5s;">
                    <i class="bi bi-journal-x text-muted opacity-25" style="font-size: 3rem;"></i>
                    <p class="text-muted small mt-2">Tidak ada laporan pada tanggal ini.</p>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- MODALS -->

<!-- Modal Modul & Panduan -->
<div class="modal fade" id="modalModul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-folder-fill me-2"></i>Modul & Panduan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="d-flex flex-column gap-2">
                    <div class="jr-card bg-white p-3 d-flex justify-content-between align-items-center shadow-sm rounded-3" data-bs-toggle="modal" data-bs-target="#modalSOP" style="cursor: pointer;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary-subtle p-2 rounded-3 text-primary"><i class="bi bi-info-circle fs-5"></i></div>
                            <div class="fw-bold small">Panduan Jurnal (SOP)</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </div>
                    <?php if (!empty($modul_files)): ?>
                    <?php foreach ($modul_files as $file): ?>
                    <div class="jr-card bg-white p-3 d-flex justify-content-between align-items-center shadow-sm rounded-3"
                        onclick="openPdfViewer('<?= $file?>', '<?= htmlspecialchars($file)?>', 'modul')" style="cursor: pointer;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success-subtle p-2 rounded-3 text-success"><i class="bi bi-file-pdf fs-5"></i></div>
                            <div class="fw-bold small"><?= htmlspecialchars($file)?></div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Jurnal -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold outfit">Panduan Jurnal Ramadhan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width:24px; height:24px; flex-shrink:0;">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Laporan Harian</h6>
                        <p class="extra-small text-muted mb-0">Isi laporan setiap hari maksimal H+1 untuk mendapatkan nilai penuh.</p>
                    </div>
                </div>
                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Data -->
<div class="modal fade" id="modalUpdateFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-pencil-square me-2"></i>Edit Data Laporan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUpdateJurnal" action="<?= base_url('jurnal_ramadhan/update_foto')?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" id="update_jurnal_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">Infak (POE IBU)</label>
                        <div class="input-group"><span class="input-group-text">Rp</span><input type="number" name="infak" id="update_infak" class="form-control" required></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Refleksi Pembelajaran</label>
                        <textarea name="refleksi_cageur" id="update_refleksi" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Foto Infak</label>
                        <div id="preview_infak" class="mb-2" style="display:none;"><img src="" class="img-thumbnail" style="max-height:100px;"></div>
                        <input type="file" name="foto_infak" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Foto Ekologi</label>
                        <div id="preview_ekologi" class="mb-2" style="display:none;"><img src="" class="img-thumbnail" style="max-height:100px;"></div>
                        <input type="file" name="foto_ekologi" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal PDF Viewer -->
<div class="modal fade" id="modalPdfViewer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="height: 90vh;">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fw-bold mb-0 outfit" id="pdfViewerTitle">PDF Viewer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 bg-light"><iframe src="" id="pdfViewerFrame" width="100%" height="100%" frameborder="0"></iframe></div>
        </div>
    </div>
</div>

<script>
    function openPdfViewer(fileName, title, folder) {
        const fileUrl = '<?= base_url()?>' + 'assets/' + folder + '/' + fileName;
        document.getElementById('pdfViewerTitle').innerText = title;
        document.getElementById('pdfViewerFrame').src = fileUrl;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPdfViewer')).show();
    }

    function openEditModal(id, infak, refleksi, fotoInfak, fotoEkologi) {
        document.getElementById('update_jurnal_id').value = id;
        document.getElementById('update_infak').value = infak;
        document.getElementById('update_refleksi').value = refleksi;

        const pi = document.getElementById('preview_infak');
        if (fotoInfak) { pi.querySelector('img').src = '<?= base_url('assets/uploads/jurnal/') ?>' + fotoInfak; pi.style.display = 'block'; }
        else pi.style.display = 'none';

        const pe = document.getElementById('preview_ekologi');
        if (fotoEkologi) { pe.querySelector('img').src = '<?= base_url('assets/uploads/jurnal/') ?>' + fotoEkologi; pe.style.display = 'block'; }
        else pe.style.display = 'none';

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUpdateFoto')).show();
    }

    async function compressImage(file, maxWidth = 1200, quality = 0.7) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader(); reader.readAsDataURL(file);
            reader.onload = event => {
                const img = new Image(); img.src = event.target.result;
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    let width = img.width; let height = img.height;
                    if (width > maxWidth) { height = (maxWidth / width) * height; width = maxWidth; }
                    canvas.width = width; canvas.height = height;
                    const ctx = canvas.getContext('2d'); ctx.drawImage(img, 0, 0, width, height);
                    canvas.toBlob(blob => { resolve(blob); }, 'image/jpeg', quality);
                };
            };
        });
    }

    document.getElementById('formUpdateJurnal').addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        Swal.fire({
            title: 'Menyimpan...',
            text: 'Mengonversi & mengirim perubahan.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        try {
            const handleImage = async (inputName) => {
                const fileInput = this.querySelector(`input[name="${inputName}"]`);
                if (!fileInput) return null;
                let file = fileInput.files[0];
                if (!file) return null;

                if (file.name.toLowerCase().endsWith('.heic') || file.type === 'image/heic') {
                    try {
                        const convertedBlob = await heic2any({
                            blob: file,
                            toType: "image/jpeg",
                            quality: 0.8
                        });
                        file = convertedBlob;
                    } catch (e) {
                        console.error("HEIC Conversion failed:", e);
                    }
                }
                return await compressImage(file);
            };

            const infakBlob = await handleImage('foto_infak');
            if (infakBlob) formData.set('foto_infak', infakBlob, 'infak.jpg');

            const ekologiBlob = await handleImage('foto_ekologi');
            if (ekologiBlob) formData.set('foto_ekologi', ekologiBlob, 'ekologi.jpg');

            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const result = await response.json();

            if (response.ok && result.status) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: result.message, showConfirmButton: false, timer: 1500 });
                setTimeout(() => { window.location.reload(); }, 1500);
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: result.message || 'Update gagal' });
            }
        } catch (error) {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan sistem atau format gambar tidak didukung.' });
        }
    });

    function scrollToJurnal(date) {
        // Obsolete function since calendar is now dynamic
    }

    // Dynamic Calendar Logic
    const jurnalData = <?= json_encode($jurnal_list) ?>;
    const jurnalMap = {};
    if (jurnalData && jurnalData.length > 0) {
        jurnalData.forEach(j => {
            jurnalMap[j.tanggal] = j;
        });
    }

    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();

    function renderCalendar(year, month) {
        const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        document.getElementById('calendarMonthYear').innerText = `${monthNames[month]} ${year}`;
        
        // Find day of week for 1st of month (0 = Sunday)
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        const grid = document.getElementById('calendarGrid');
        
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
            const hasJurnal = !!jurnalMap[dateStr];
            const isToday = dateStr === todayStr;
            
            let bgClass = 'text-muted';
            if (hasJurnal) bgClass = 'bg-success text-white shadow-sm';
            else if (isToday) bgClass = 'bg-light border text-primary fw-bold';
            
            const cursor = hasJurnal ? 'cursor: pointer; transform: scale(1.1); transition: 0.2s;' : 'cursor: pointer; opacity: 0.8;';
            const onclick = `onclick="showDetail('${dateStr}')"`;
            
            html += `<div class="rounded-circle d-flex align-items-center justify-content-center mx-auto ${bgClass}" 
                         style="width: 32px; height: 32px; font-size: 0.85rem; ${cursor}" 
                         ${onclick}>
                        ${d}
                    </div>`;
        }
        
        grid.innerHTML = html;
        
        // Hide detail when changing month
        document.getElementById('jurnalDetailContainer').style.display = 'none';
        document.getElementById('emptyJurnalMessage').style.display = 'none';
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
        const container = document.getElementById('jurnalDetailContainer');
        const emptyMsg = document.getElementById('emptyJurnalMessage');
        const j = jurnalMap[dateStr];
        
        if (j) {
            emptyMsg.style.display = 'none';
            
            const dObj = new Date(j.tanggal);
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateFormatted = dObj.toLocaleDateString('id-ID', options);
            
            let gradeStr = '-';
            let gradeColor = 'text-muted';
            if (j.nilai >= 80) { gradeStr = 'A'; gradeColor = 'text-success'; }
            else if (j.nilai >= 60) { gradeStr = 'B'; gradeColor = 'text-warning'; }
            else if (j.nilai > 0) { gradeStr = 'C'; gradeColor = 'text-danger'; }
            
            const statusHtml = j.is_approved == 1 ? '<span class="badge bg-success-subtle text-success rounded-pill extra-small"><i class="bi bi-check-circle-fill me-1"></i>Valid</span>' : '<span class="badge bg-light text-muted border rounded-pill extra-small">Pending</span>';
            const infakFormatted = new Intl.NumberFormat('id-ID').format(j.infak);
            const refleksi = j.refleksi_cageur ? j.refleksi_cageur.replace(/'/g, "\\'") : '';
            
            container.innerHTML = `
                <div class="jr-card p-3 border border-success border-opacity-25 shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-bold outfit text-primary" style="font-size: 0.95rem;">${dateFormatted}</div>
                            <div class="extra-small text-muted" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i>${j.created_at.substring(11,16)} WIB</div>
                        </div>
                        ${statusHtml}
                    </div>
                    
                    <div class="row g-2 mt-2 mb-3">
                        <div class="col-6">
                            <div class="bg-light p-2 rounded-3 text-center">
                                <div class="text-muted mb-0 fw-bold" style="font-size: 0.65rem;">POE IBU</div>
                                <div class="fw-bold text-primary" style="font-size: 0.85rem;">Rp ${infakFormatted}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light p-2 rounded-3 text-center">
                                <div class="text-muted mb-0 fw-bold" style="font-size: 0.65rem;">GRADE</div>
                                <div class="fw-bold ${gradeColor}" style="font-size: 0.85rem;">${gradeStr}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button onclick="openEditModal('${j.id}', '${j.infak}', '${refleksi}', '${j.foto_infak}', '${j.foto_ekologi}')" class="btn btn-outline-primary rounded-pill w-100 fw-bold" style="font-size: 0.8rem; padding: 0.4rem 0.5rem;">Edit Laporan</button>
                        <a href="<?= base_url('jurnal_ramadhan/detail/') ?>${j.id}" class="btn btn-dark rounded-pill w-100 fw-bold" style="font-size: 0.8rem; padding: 0.4rem 0.5rem;">Lihat Detail</a>
                    </div>
                </div>
            `;
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
            emptyMsg.style.display = 'block';
        }
    }

    // Load initial calendar
    document.addEventListener('DOMContentLoaded', () => {
        renderCalendar(currentYear, currentMonth);
    });
</script>