<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #3b82f6;
        --secondary: #fbbf24;
        --glass: rgba(255, 255, 255, 0.85);
        --glass-dark: rgba(255, 255, 255, 0.95);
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
        background: radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.1) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(251, 191, 36, 0.1) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.05) 0px, transparent 50%);
        z-index: 0;
        pointer-events: none;
    }

    .input-wrapper {
        position: relative;
        z-index: 1;
        padding: 2rem 0;
    }

    .glass-card {
        background: var(--glass);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 28px;
        box-shadow: var(--shadow);
        padding: 2rem;
        max-width: 500px;
        margin: 0 auto;
    }

    .header-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, var(--primary), #1d4ed8);
        color: white;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin: 0 auto 1.5rem;
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
    }

    .search-group {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border-radius: 18px;
        border: 2px solid rgba(59, 130, 246, 0.1);
        background: white;
        font-weight: 500;
        transition: all 0.3s ease;
        outline: none;
    }

    .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.05);
    }

    .siswa-container {
        max-height: 260px;
        overflow-y: auto;
        padding-right: 5px;
        margin-bottom: 1.5rem;
    }

    .siswa-item {
        display: flex;
        align-items: center;
        padding: 0.85rem;
        background: white;
        border-radius: 18px;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
    }

    .siswa-item:hover {
        background: #f1f5f9;
        transform: translateX(5px);
    }

    .siswa-item.selected {
        background: #eff6ff;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }

    .siswa-avatar {
        width: 40px;
        height: 40px;
        background: #f1f5f9;
        color: var(--primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 1rem;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .siswa-item.selected .siswa-avatar {
        background: var(--primary);
        color: white;
    }

    .siswa-info {
        overflow: hidden;
    }

    .siswa-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.9rem;
        margin-bottom: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .siswa-meta {
        font-size: 0.7rem;
        color: #64748b;
        font-weight: 500;
    }

    /* Selected Chips Preview */
    .selected-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        padding: 0.75rem;
        background: rgba(59, 130, 246, 0.03);
        border-radius: 18px;
        border: 1px dashed rgba(59, 130, 246, 0.2);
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

    .btn-continue {
        width: 100%;
        padding: 1.1rem;
        border-radius: 20px;
        border: none;
        background: linear-gradient(135deg, var(--primary), #1d4ed8);
        color: white;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
    }

    .btn-continue:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(59, 130, 246, 0.3);
    }

    .btn-continue:disabled {
        background: #cbd5e1;
        box-shadow: none;
        cursor: not-allowed;
    }

    /* Custom Scrollbar */
    .siswa-container::-webkit-scrollbar { width: 5px; }
    .siswa-container::-webkit-scrollbar-track { background: transparent; }
    .siswa-container::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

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
    $this->load->view('components/header', [
        'title' => 'Input Surat Izin & Dispen 📝',
        'subtitle' => 'Pilih satu atau beberapa siswa sekaligus untuk dibuatkan surat izin.',
    ]);
    ?>

    <div class="input-wrapper">
        <div class="mb-3 mx-auto" style="max-width: 500px;">
            <div class="card border-0 rounded-4 shadow-sm p-3 text-white" style="background: linear-gradient(135deg, #001744 0%, #002366 100%);">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold small mb-1"><i class="bi bi-file-earmark-text-fill text-warning me-1"></i> Persuratan Kedinasan Resmi</div>
                        <div class="text-white-50" style="font-size: 0.75rem;">Surat Tugas Guru, Dispensasi Siswa, Surat Keterangan dengan penomoran berurutan.</div>
                    </div>
                    <a href="<?= base_url('persuratan') ?>" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold ms-2 text-nowrap" style="font-size: 0.75rem;">
                        Buka E-Surat <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="glass-card reveal">
            <div class="text-center">
                <div class="header-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h4 class="fw-bold outfit text-dark mb-1">Pilih Siswa</h4>
                <p class="text-muted small mb-4">Pilih satu atau beberapa siswa sekaligus</p>
            </div>

        <form method="post" action="<?= site_url('surat/proses_surat_izin'); ?>" id="mainForm">
            <!-- Container for hidden NIM inputs -->
            <div id="hidden_inputs"></div>

            <div class="search-group" style="position: relative;">
                <i class="bi bi-search" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--primary); font-size: 1.1rem; z-index: 2;"></i>
                <input type="text" id="searchInput" class="search-input w-100" placeholder="Scan QR atau cari nama/NIM siswa..." autocomplete="off" autofocus>
            </div>

            <label class="form-label small fw-bold text-muted mb-2 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Siswa Terpilih</label>
            <div class="selected-preview" id="selectedPreview">
                <span class="text-muted small w-100 text-center py-2 opacity-50" id="emptyPlaceholder">Belum ada siswa dipilih</span>
            </div>

            <label class="form-label small fw-bold text-muted mb-3 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Daftar Siswa</label>
            
            <div class="siswa-container" id="siswaList">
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

            <button type="submit" class="btn-continue" id="submitBtn" disabled>
                LANJUTKAN PROSES <span id="counter"></span> <i class="bi bi-arrow-right-short fs-4 ms-1 align-middle"></i>
            </button>
        </form>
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
        const siswaContainer = document.getElementById('siswaList');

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

            const noResult = document.getElementById('no-result-msg');
            if (count === 0) {
                if (!noResult) {
                    const msg = document.createElement('div');
                    msg.id = 'no-result-msg';
                    msg.className = 'text-center py-4 text-muted small';
                    msg.innerHTML = '<i class="bi bi-search fs-3 d-block mb-2 opacity-25"></i> Tidak ditemukan';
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

        // Selection Toggle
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