<?php
$is_siswa = ($this->session->userdata('level') == 'siswa');
$user_id = $this->session->userdata('user_id');

// Get student data for profile header
$siswa_data = null;
if ($is_siswa) {
    $siswa_data = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
        ->from('tbl_siswa')
        ->join('users', 'users.username = tbl_siswa.nim')
        ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
        ->where('users.id', $user_id)
        ->get()
        ->row_array();
}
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

    /* Form Card Styling */
    .jr-form-card {
        background: white;
        border-radius: 25px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        position: relative;
        z-index: 2;
    }

    .jr-section-card {
        background: white;
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        padding: 20px;
        margin-bottom: 15px;
    }

    .action-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px;
        padding: 15px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .action-card:hover {
        border-color: var(--accent-color) !important;
        background: #f0fdf4;
    }

    .action-card input:checked+div+i,
    .action-card:has(input:checked) {
        border-color: var(--accent-color) !important;
        background: #f0fdf4 !important;
    }

    .form-control-premium {
        background: #f1f5f9;
        border: 2px solid transparent;
        border-radius: 15px;
        padding: 12px 18px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .form-control-premium:focus {
        background: white;
        border-color: var(--accent-color);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    .section-title-premium {
        font-size: 0.85rem;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title-premium i {
        color: var(--accent-color);
        font-size: 1.1rem;
    }

    .btn-submit-premium {
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 18px;
        padding: 16px;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
        transition: all 0.3s ease;
    }

    .btn-submit-premium:active {
        transform: scale(0.98);
    }

    .extra-small {
        font-size: 0.75rem;
    }

    .text-xxs {
        font-size: 0.65rem;
    }

    @media (min-width: 992px) {
        .desktop-container {
            padding: 2rem 0;
        }
    }
</style>

<?php if ($is_siswa): ?>
    <div class="student-mobile-wrapper">
        <!-- Profile Header -->
        <?php $this->load->view('mobile_siswa/components/header', [
            'title' => 'Laporan Ekologi',
            'back_url' => base_url('home')
        ]); ?>
        
        <div class="px-3 mhs-overlap-container">
            <div class="d-flex align-items-center justify-content-between bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10 glass-card shadow-sm mb-3" style="background: var(--primary-gradient);">
                <div>
                    <h5 class="text-white fw-bold mb-0 outfit">Lapor Jurnal</h5>
                </div>
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" data-bs-toggle="modal"
                    data-bs-target="#modalPanduan">
                    <i class="bi bi-info-circle me-1"></i> Panduan
                </button>
            </div>

        <div class="px-3 pb-5">
            <div class="jr-form-card p-4">
                <!-- Literacy Banner -->
                <div
                    class="alert alert-success border-0 rounded-4 p-3 mb-4 d-flex align-items-center bg-success bg-opacity-5">
                    <div class="bg-success text-white rounded-circle p-2 me-3 flex-shrink-0 d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px;">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-success small outfit">Baca Modul Hari Ini?</h6>
                        <p class="mb-2 text-xxs text-dark opacity-75">Sangat disarankan membaca E-Book Ramadhan sebelum
                            melapor.</p>
                        <div class="d-flex gap-2">

                            <?php if (!empty($modul_files)): ?>
                                <button type="button" onclick="openPdfViewer('<?= $modul_files[0] ?>', 'Modul Utama', 'modul')"
                                    class="btn btn-xs btn-outline-success rounded-pill px-3 text-xxs fw-bold">Modul</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Alert Susulan -->
                <?php if (date('Y-m-d') <= '2026-03-12'): ?>
                    <div
                        class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center bg-warning bg-opacity-10">
                        <div class="bg-warning text-white rounded-circle p-2 me-3 flex-shrink-0 d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-clock-history fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-warning small outfit">Masa Susulan Dibuka!</h6>
                            <p class="mb-0 text-xxs text-dark opacity-75">Hingga 12 Maret 2026, Anda bisa mengisi jurnal yang
                                tertinggal dengan mengubah kolom tanggal.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <form id="formJurnal" action="<?= base_url('jurnal_ramadhan/simpan') ?>" method="POST"
                    enctype="multipart/form-data">
                    <!-- Basic Info -->
                    <div class="mb-4">
                        <div class="section-title-premium"><i class="bi bi-calendar-check"></i> Data Utama</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="text-xxs fw-bold text-muted text-uppercase mb-1">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control form-control-premium"
                                    value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-6">
                                <label class="text-xxs fw-bold text-primary text-uppercase mb-1">Infak (POE IBU)</label>
                                <div class="input-group">
                                    <span
                                        class="input-group-text bg-primary text-white border-0 rounded-start-4 text-xxs">Rp</span>
                                    <input type="number" name="infak"
                                        class="form-control form-control-premium rounded-start-0" placeholder="0"
                                        step="1000" min="0" value="1000" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ekologi -->
                    <div class="mb-4">
                        <div class="section-title-premium"><i class="bi bi-tree-fill"></i> Aksi Ekologi</div>
                        <div class="row g-2">
                            <?php
                            $ecology_actions = [
                                ['id' => 'menanam', 'name' => 'ekologi_menanam', 'label' => 'Menanam Pohon', 'icon' => 'bi-flower1'],
                                ['id' => 'bersih', 'name' => 'ekologi_bersih_lingkungan', 'label' => 'Bersih Lingk.', 'icon' => 'bi-trash3'],
                                ['id' => 'hemat', 'name' => 'ekologi_hemat_energi', 'label' => 'Hemat Energi', 'icon' => 'bi-droplet']
                            ];
                            foreach ($ecology_actions as $action): ?>
                                <div class="col-12">
                                    <label class="action-card d-flex align-items-center gap-3" for="m_<?= $action['id'] ?>">
                                        <input class="form-check-input border-success" type="checkbox"
                                            name="<?= $action['name'] ?>" value="1" id="m_<?= $action['id'] ?>">
                                        <div>
                                            <span class="fw-bold small d-block"><?= $action['label'] ?></span>
                                            <span class="text-muted text-xxs">Wujud nyata aksi hari ini</span>
                                        </div>
                                        <i class="<?= $action['icon'] ?> ms-auto text-success fs-5 opacity-25"></i>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Refleksi -->
                    <div class="mb-4">
                        <div class="section-title-premium"><i class="bi bi-journal-text"></i> Cerita Hari Ini</div>
                        <textarea name="refleksi_cageur" class="form-control form-control-premium" rows="4"
                            placeholder="Ceritakan hikmah ibadah Anda hari ini..." required></textarea>
                    </div>

                    <!-- Dokumentasi -->
                    <div class="mb-4">
                        <div class="section-title-premium"><i class="bi bi-camera"></i> Dokumentasi</div>
                        <div class="jr-section-card bg-light p-3">
                            <div class="mb-3">
                                <label class="text-xxs fw-bold text-muted mb-1">Bukti Infak</label>
                                <input type="file" name="foto_infak"
                                    class="form-control form-control-sm border-0 bg-white rounded-3 shadow-none"
                                    accept="image/*">
                            </div>
                            <div class="mb-0">
                                <label class="text-xxs fw-bold text-muted mb-1">Foto Aksi Ekologi <span
                                        class="text-danger">*</span></label>
                                <input type="file" name="foto_ekologi"
                                    class="form-control form-control-sm border-0 bg-white rounded-3 shadow-none"
                                    accept="image/*" required>
                            </div>
                        </div>
                    </div>

                    <!-- Integrity -->
                    <div
                        class="p-3 rounded-4 mb-4 bg-warning bg-opacity-10 border border-warning border-opacity-20 d-flex gap-3">
                        <i class="bi bi-shield-check text-warning fs-4"></i>
                        <p class="mb-0 text-xxs text-dark opacity-75 lh-sm">"Sesungguhnya kejujuran membawa kepada
                            kebaikan." Mohon isi laporan dengan apa adanya.</p>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?= base_url('jurnal_ramadhan') ?>"
                            class="btn btn-light rounded-4 px-4 py-3 fw-bold text-muted">Batal</a>
                        <button type="submit" class="btn btn-submit-premium flex-grow-1">
                            Kirim Laporan <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
<?php else: ?>
    <!-- DESKTOP VERSION (STAFF) -->
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-success text-white p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="fw-bold mb-0 outfit">Laporan Jurnal Ramadhan</h4>
                            <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-toggle="modal"
                                data-bs-target="#modalPanduan">Panduan</button>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Alert Susulan Desktop -->
                        <?php if (date('Y-m-d') <= '2026-03-12'): ?>
                            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                                <i class="bi bi-info-circle-fill fs-4 me-3 text-warning"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Pengumuman: Masa Pengisian Jurnal Susulan</h6>
                                    <p class="mb-0 small text-muted">Siswa diberikan kesempatan untuk mengisi jurnal yang
                                        terlewat hingga <strong>Kamis, 12 Maret 2026</strong>. Silakan sesuaikan tanggal pada
                                        form di bawah.</p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form id="formJurnal" action="<?= base_url('jurnal_ramadhan/simpan') ?>" method="POST"
                            enctype="multipart/form-data">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6 text-center text-md-start">
                                    <label class="form-label fw-bold text-muted">Tanggal Jurnal</label>
                                    <input type="date" name="tanggal"
                                        class="form-control form-control-lg bg-light border-0 rounded-3"
                                        value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-primary">Infak (POE IBU)</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-primary text-white border-0">Rp</span>
                                        <input type="number" name="infak" class="form-control bg-light border-0"
                                            value="1000" step="1000" min="0" required>
                                    </div>
                                </div>
                            </div>

                            <h5 class="fw-bold mb-3 outfit text-success"><i class="bi bi-tree me-2"></i>Aksi Ekologi
                            </h5>
                            <div class="row g-3 mb-4">
                                <?php foreach ($ecology_actions as $action): ?>
                                    <div class="col-md-4">
                                        <label class="action-card h-100 d-flex align-items-center" for="d_<?= $action['id'] ?>">
                                            <input class="form-check-input me-3 border-success" type="checkbox"
                                                name="<?= $action['name'] ?>" value="1" id="d_<?= $action['id'] ?>">
                                            <span class="fw-bold small"><?= $action['label'] ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-3 outfit text-dark"><i class="bi bi-journal-text me-2"></i>Refleksi
                                    Pembelajaran</h5>
                                <textarea name="refleksi_cageur" class="form-control bg-light border-0 rounded-4 p-3"
                                    rows="5" required placeholder="Tuliskan hikmah hari ini..."></textarea>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small">Bukti Infak</label>
                                    <input type="file" name="foto_infak" class="form-control bg-light border-0 rounded-3">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small">Foto Aksi Ekologi <span
                                            class="text-danger">*</span></label>
                                    <input type="file" name="foto_ekologi" class="form-control bg-light border-0 rounded-3"
                                        required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= base_url('jurnal_ramadhan') ?>"
                                    class="btn btn-light px-4 py-2 rounded-3">Batal</a>
                                <button type="submit" class="btn btn-success px-5 py-2 rounded-3 fw-bold">Kirim
                                    Laporan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- MODALS (COMMON) -->
<div class="modal fade" id="modalPanduan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold small text-uppercase letter-spacing-1 outfit">Panduan Pengisian</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">1</div>
                    <div>
                        <h6 class="fw-bold mb-1 small">Infak</h6>
                        <p class="mb-0 extra-small text-muted">Isi nominal koin/uang Poe Ibu.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">2</div>
                    <div>
                        <h6 class="fw-bold mb-1 small">Ekologi</h6>
                        <p class="mb-0 extra-small text-muted">Pilih satu atau lebih aksi menjaga alam.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">3</div>
                    <div>
                        <h6 class="fw-bold mb-1 small">Refleksi</h6>
                        <p class="mb-0 extra-small text-muted">Tulis hikmah kegiatan Anda.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-0">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">4</div>
                    <div>
                        <h6 class="fw-bold mb-1 small">Foto</h6>
                        <p class="mb-0 extra-small text-muted">Unggah bukti foto infak & aksi ekologi.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 pt-0">
                <button type="button" class="btn btn-dark w-100 py-3 rounded-4 fw-bold small"
                    data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal PDF Viewer -->
<div class="modal fade" id="modalPdfViewer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="height: 90vh;">
            <div
                class="modal-header bg-dark text-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fw-bold mb-0 outfit" id="pdfViewerTitle">PDF Viewer</h5>
                <div class="d-flex gap-2">
                    <a href="" id="btnDownloadPdf" target="_blank"
                        class="btn btn-sm btn-primary rounded-pill px-3">Unduh</a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0 bg-secondary bg-opacity-10">
                <iframe src="" id="pdfViewerFrame" width="100%" height="100%" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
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

    // Daftar tanggal yang sudah diisi (dari controller)
    const existingDates = <?= json_encode(isset($existing_dates) ? $existing_dates : []) ?>;

    document.querySelectorAll('#formJurnal').forEach(form => {
        const dateInput = form.querySelector('input[name="tanggal"]');

        // Validasi Real-time saat memilih tanggal
        dateInput.addEventListener('change', function () {
            if (existingDates.includes(this.value)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanggal Sudah Terisi',
                    text: 'Anda sudah mengirim jurnal untuk tanggal ini. Silakan pilih tanggal lain yang belum diisi.',
                    confirmButtonColor: '#10b981'
                });
                this.value = '<?= date('Y-m-d') ?>'; // Reset ke hari ini
            }
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            // Re-validate before submit
            if (existingDates.includes(dateInput.value)) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Jurnal untuk tanggal ini sudah ada!' });
                return false;
            }

            const formData = new FormData(this);
            Swal.fire({
                title: 'Memproses...',
                text: 'Mengonversi & mengirim laporan.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            try {
                // Progressive Image Handler (HEIC -> JPG -> Compress)
                const handleImage = async (inputName) => {
                    const fileInput = this.querySelector(`input[name="${inputName}"]`);
                    let file = fileInput.files[0];
                    if (!file) return null;

                    // 1. Handle HEIC conversion if needed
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

                    // 2. Compress the image (works for all JPG/PNG)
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

                if (response.ok) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', showConfirmButton: false, timer: 1500 });
                    setTimeout(() => { window.location.href = '<?= base_url('jurnal_ramadhan') ?>'; }, 1500);
                } else {
                    throw new Error('Upload gagal');
                }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat memproses gambar.' });
            }
        });
    });

    function openPdfViewer(fileName, title, folder) {
        const fileUrl = '<?= base_url() ?>assets/' + folder + '/' + fileName;
        document.getElementById('pdfViewerTitle').innerText = title;
        document.getElementById('btnDownloadPdf').href = fileUrl;
        document.getElementById('pdfViewerFrame').src = fileUrl;
        new bootstrap.Modal(document.getElementById('modalPdfViewer')).show();
    }
</script>