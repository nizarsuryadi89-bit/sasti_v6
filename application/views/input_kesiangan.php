<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #f59e0b;
        --primary-dark: #d97706;
        --glass: rgba(255, 255, 255, 0.85);
        --shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
        position: relative;
    }

    .mesh-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(at 0% 0%, rgba(245, 158, 11, 0.1) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(245, 158, 11, 0.05) 0px, transparent 50%),
                    radial-gradient(at 50% 100%, rgba(245, 158, 11, 0.05) 0px, transparent 50%);
        z-index: 0;
        pointer-events: none;
    }

    .wrapper {
        position: relative;
        z-index: 1;
        padding: 2rem 0;
    }

    /* Hero Glass */
    .hero-glass {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 30px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 15px 35px rgba(245, 158, 11, 0.2);
        position: relative;
        overflow: hidden;
    }

    .hero-glass::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -50px;
        right: -50px;
    }

    .glass-card {
        background: var(--glass);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 28px;
        box-shadow: var(--shadow);
        padding: 2rem;
        max-width: 600px;
        margin: 0 auto;
    }

    .search-input {
        width: 100%;
        padding: 1.1rem 1.1rem 1.1rem 3.25rem;
        border-radius: 18px;
        border: 2px solid rgba(245, 158, 11, 0.1);
        background: white;
        font-weight: 500;
        transition: all 0.3s;
        outline: none;
        margin-bottom: 1.5rem;
    }

    .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.05);
    }

    .search-container { position: relative; }
    .search-container i {
        position: absolute;
        left: 1.25rem;
        top: 38%;
        transform: translateY(-50%);
        color: var(--primary);
        font-size: 1.2rem;
    }

    /* List Styling */
    .siswa-list {
        max-height: 300px;
        overflow-y: auto;
        padding-right: 5px;
        margin-bottom: 2rem;
    }

    .siswa-item {
        display: flex;
        align-items: center;
        padding: 1rem;
        background: white;
        border-radius: 18px;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
    }

    .siswa-item:hover {
        background: #fffbeb;
        transform: translateX(5px);
    }

    .siswa-item.selected {
        background: #fef3c7;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.1);
    }

    .siswa-avatar {
        width: 48px;
        height: 48px;
        background: #fef3c7;
        color: var(--primary-dark);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .siswa-item.selected .siswa-avatar {
        background: var(--primary);
        color: white;
    }

    .siswa-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.95rem;
        margin-bottom: 2px;
    }

    .siswa-meta {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 500;
    }

    .btn-submit {
        width: 100%;
        padding: 1.1rem;
        border-radius: 20px;
        border: none;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(245, 158, 11, 0.3);
    }

    .btn-submit:disabled {
        background: #cbd5e1;
        box-shadow: none;
        cursor: not-allowed;
    }

    .btn-header {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 0.6rem 1.25rem;
        border-radius: 14px;
        font-weight: 600;
        backdrop-filter: blur(5px);
        transition: 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-header:hover {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        transform: translateY(-2px);
    }

    /* Selected Chips Preview */
    .selected-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        padding: 0.75rem;
        background: rgba(245, 158, 11, 0.03);
        border-radius: 18px;
        border: 1px dashed rgba(245, 158, 11, 0.2);
        min-height: 50px;
    }

    .chip {
        background: var(--primary);
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        animation: scaleIn 0.2s ease-out;
    }

    .chip i {
        cursor: pointer;
        opacity: 0.8;
    }

    .chip i:hover { opacity: 1; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes scaleIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .reveal { animation: fadeIn 0.6s ease-out forwards; }
</style>

<div class="pengguna-body">
    <div class="mesh-bg"></div>

    <?php
    ob_start();
    ?>
    <button class="btn btn-warning text-white fw-bold shadow-sm rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-journal-text me-1"></i> PANDUAN
    </button>
    <a href="<?= base_url('surat/rekap_kesiangan') ?>" class="btn btn-outline-warning fw-bold bg-white shadow-sm rounded-pill px-3">
        <i class="bi bi-clock-history me-1"></i> REKAP
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Kesiangan ⏰',
        'subtitle' => 'Pencatatan kedisiplinan siswa datang terlambat.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="wrapper pt-0">
        <div class="glass-card reveal">
            <div class="text-center mb-4">
                <h5 class="fw-bold text-dark mb-1">Pilih Identitas Siswa</h5>
                <p class="text-muted small">Cari berdasarkan Nama atau NIM untuk memulai</p>
            </div>
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success border-0 rounded-4 mb-4 small fw-bold">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('info')): ?>
                <div class="alert alert-info border-0 rounded-4 mb-4 small fw-bold">
                    <i class="bi bi-info-circle-fill me-2"></i> <?= $this->session->flashdata('info') ?>
                </div>
            <?php endif; ?>

        <form method="post" action="<?= site_url('surat/proses_kesiangan'); ?>" id="mainForm">
            <!-- Container for hidden NIM inputs -->
            <div id="hidden_inputs"></div>

            <div class="search-container">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Scan QR atau cari nama/NIM siswa..." autocomplete="off" autofocus>
            </div>

            <label class="form-label small fw-bold text-muted mb-2 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Siswa Terpilih</label>
            <div class="selected-preview" id="selectedPreview">
                <span class="text-muted small w-100 text-center py-2 opacity-50" id="emptyPlaceholder">Belum ada siswa dipilih</span>
            </div>

            <label class="form-label small fw-bold text-muted mb-3 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Hasil Pencarian</label>
            
            <div class="siswa-list" id="siswaContainer">
                <?php if (!empty($siswa)): ?>
                    <?php foreach ($siswa as $row): ?>
                        <div class="siswa-item" data-nim="<?= $row->nim ?>" data-name="<?= $row->nama ?>" data-rombel="<?= $row->rombel_nama ?>" data-search="<?= strtolower($row->nama . ' ' . $row->nim . ' ' . $row->rombel_nama) ?>">
                            <div class="siswa-avatar">
                                <?= strtoupper(substr($row->nama, 0, 1)) ?>
                            </div>
                            <div class="siswa-info">
                                <div class="siswa-name"><?= $row->nama ?></div>
                                <div class="siswa-meta"><?= $row->nim ?> • <?= $row->rombel_nama ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                LANJUTKAN PENCATATAN <span id="counter"></span> <i class="bi bi-arrow-right-short fs-4 ms-1 align-middle"></i>
            </button>
        </form>
    </div>
    </div>
</div>

<!-- Modal SOP Modern -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 outfit">SOP Kesiangan</h5>
                        <small class="text-white-50">Manajemen Kedisiplinan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4 h-100">
                            <h6 class="fw-bold text-warning mb-2"><i class="bi bi-search me-1"></i> Pencarian Cepat</h6>
                            <p class="small text-muted mb-0">Gunakan NIM untuk akurasi tinggi. Ketik nama minimal 3 karakter untuk memicu pencarian otomatis.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4 h-100">
                            <h6 class="fw-bold text-warning mb-2"><i class="bi bi-shield-check me-1"></i> Verifikasi</h6>
                            <p class="small text-muted mb-0">Pastikan data yang muncul di layar sesuai dengan identitas siswa di depan Anda sebelum klik lanjut.</p>
                        </div>
                    </div>
                </div>
                <div class="alert alert-warning border-0 rounded-4 mt-4 mb-0 small">
                    <i class="bi bi-info-circle-fill me-2"></i> Penginputan kesiangan akan secara otomatis menambah poin pelanggaran siswa sesuai aturan sekolah.
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0 text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">SAYA MENGERTI</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const siswaItems = document.querySelectorAll('.siswa-item');
        const selectedPreview = document.getElementById('selectedPreview');
        const emptyPlaceholder = document.getElementById('emptyPlaceholder');
        const hiddenInputsContainer = document.getElementById('hidden_inputs');
        const submitBtn = document.getElementById('submitBtn');
        const counterSpan = document.getElementById('counter');
        const siswaContainer = document.getElementById('siswaContainer');

        let selectedSiswa = new Set();
        
        // Auto-focus input for hardware scanner
        searchInput.focus();

        // Mencegah alat scanner men-submit form secara otomatis (scanner biasanya mengirimkan tombol Enter)
        // Dan menggunakan momen Enter ini untuk trigger auto-select
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                
                // Cek apakah ada tepat 1 siswa yang tampil setelah discan
                let visibleItems = Array.from(siswaItems).filter(item => item.style.display !== 'none');
                
                if (visibleItems.length === 1) {
                    const nim = visibleItems[0].dataset.nim;
                    if (!selectedSiswa.has(nim)) {
                        selectedSiswa.add(nim);
                        updateUI();
                    }
                    
                    // Kosongkan input setelah enter ditekan (scanner selesai scan)
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                }
            }
        });

        // Search Logic
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            let count = 0;

            siswaItems.forEach(item => {
                if (item.dataset.search.includes(query)) {
                    item.style.display = 'flex';
                    count++;
                } else {
                    item.style.display = 'none';
                }
            });

            const noResult = document.getElementById('empty-msg');
            if (count === 0) {
                if (!noResult) {
                    const msg = document.createElement('div');
                    msg.id = 'empty-msg';
                    msg.className = 'text-center py-5 opacity-25';
                    msg.innerHTML = '<i class="bi bi-search display-6"></i><p class="small mt-2">Siswa tidak ditemukan</p>';
                    siswaContainer.appendChild(msg);
                }
            } else {
                if (noResult) noResult.remove();
            }
        });

        // UI Update Logic
        function updateUI() {
            // Update Chips
            selectedPreview.innerHTML = '';
            hiddenInputsContainer.innerHTML = '';

            if (selectedSiswa.size === 0) {
                selectedPreview.appendChild(emptyPlaceholder);
                submitBtn.disabled = true;
                counterSpan.innerText = '';
            } else {
                selectedSiswa.forEach(nim => {
                    const item = document.querySelector(`.siswa-item[data-nim="${nim}"]`);
                    const name = item.dataset.name;

                    // Add Chip
                    const chip = document.createElement('div');
                    chip.className = 'chip';
                    chip.innerHTML = `${name} <i class="bi bi-x-circle-fill" onclick="removeSiswa('${nim}')"></i>`;
                    selectedPreview.appendChild(chip);

                    // Add Hidden Input
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'nim[]'; // Array for multiple students
                    input.value = nim;
                    hiddenInputsContainer.appendChild(input);
                });

                submitBtn.disabled = false;
                counterSpan.innerText = `(${selectedSiswa.size} SISWA)`;
            }

            // Sync visual selection state
            siswaItems.forEach(item => {
                if (selectedSiswa.has(item.dataset.nim)) {
                    item.classList.add('selected');
                } else {
                    item.classList.remove('selected');
                }
            });
        }

        // Selection Toggle (Click)
        siswaItems.forEach(item => {
            item.addEventListener('click', function() {
                const nim = this.dataset.nim;
                
                if (window.navigator.vibrate) window.navigator.vibrate(15);

                if (selectedSiswa.has(nim)) {
                    selectedSiswa.delete(nim);
                } else {
                    selectedSiswa.add(nim);
                }
                
                updateUI();
            });
        });

        // Global remove function for chips
        window.removeSiswa = function(nim) {
            selectedSiswa.delete(nim);
            updateUI();
        };

        // Form Validation
        document.getElementById('mainForm').addEventListener('submit', function(e) {
            if (selectedSiswa.size === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu siswa');
            }
        });
    });
</script>