<style>
    :root {
        --primary-blue: #1e40af;
        --accent-gold: #fbbf24;
        --bg-gradient: linear-gradient(135deg, #3b82f6 0%, #fbbf24 100%);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }

    .input-pelanggaran-wrapper {
        background: var(--bg-gradient);
        min-height: 100vh;
        padding: 20px 1rem 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .search-card {
        border-radius: 24px;
        box-shadow: var(--card-shadow);
        background: #ffffff;
        padding: 2rem;
        width: 100%;
        max-width: 550px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    .header-section {
        margin-bottom: 1.5rem;
    }

    .header-title {
        color: var(--primary-blue);
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .header-subtitle {
        color: #64748b;
        font-size: 0.875rem;
    }

    .search-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .search-bar {
        border-radius: 16px;
        font-size: 1rem;
        padding: 1rem 1rem 1rem 3.5rem;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        transition: all 0.3s ease;
        height: 60px;
    }

    .search-bar:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #3b82f6;
        font-size: 1.25rem;
    }

    /* Custom Siswa List */
    .siswa-container {
        max-height: 300px;
        overflow-y: auto;
        border-radius: 16px;
        border: 2px solid #f1f5f9;
        margin-bottom: 1.5rem;
        background: #fff;
    }

    .siswa-item {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .siswa-item:last-child {
        border-bottom: none;
    }

    .siswa-item:hover {
        background: #f0f7ff;
    }

    .siswa-item.selected {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
    }

    .siswa-avatar {
        width: 40px;
        height: 40px;
        background: #dbeafe;
        color: #1e40af;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .siswa-info {
        flex-grow: 1;
        min-width: 0;
    }

    .siswa-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.9375rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    .siswa-meta {
        font-size: 0.75rem;
        color: #64748b;
        display: flex;
        gap: 8px;
    }

    .check-icon {
        color: #3b82f6;
        font-size: 1.25rem;
    }

    .btn-submit {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border: none;
        border-radius: 16px;
        padding: 1rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #fff;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(30, 64, 175, 0.3);
    }

    .btn-submit:disabled {
        background: #cbd5e1;
        box-shadow: none;
        cursor: not-allowed;
    }

    /* Selected Chips Preview */
    .selected-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 16px;
        border: 1px dashed rgba(59, 130, 246, 0.4);
        min-height: 50px;
    }

    .chip {
        background: var(--primary-blue);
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

    @keyframes scaleIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    /* Scrollbar Styling */
    .siswa-container::-webkit-scrollbar {
        width: 6px;
    }

    .siswa-container::-webkit-scrollbar-track {
        background: transparent;
    }

    .siswa-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    @media (max-width: 600px) {
        .input-pelanggaran-wrapper {
            padding: 20px 12px;
            align-items: flex-start;
        }

        .search-card {
            padding: 1.5rem 1.25rem;
            border-radius: 20px;
        }

        .header-title {
            font-size: 1.25rem;
        }

        .siswa-container {
            max-height: 350px;
        }
    }
</style>

<div class="input-pelanggaran-wrapper">
    <div class="search-card">
        <div class="header-section text-center">
            <h3 class="header-title">
                Input Pelanggaran
            </h3>
            <p class="header-subtitle">Cari dan pilih siswa untuk melanjutkan</p>
        </div>

        <form method="post" action="<?php echo site_url('pelanggaran/pilih_pelanggaran'); ?>" id="searchForm">
            <!-- Hidden Inputs Container -->
            <div id="hidden_inputs"></div>

            <div class="search-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="form-control search-bar" id="searchInput" placeholder="Scan QR atau ketik nama/NIS..."
                    autocomplete="off" autofocus>
            </div>
            
            <label class="form-label small fw-bold text-muted mb-2 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Siswa Terpilih</label>
            <div class="selected-preview" id="selectedPreview">
                <span class="text-muted small w-100 text-center py-2 opacity-50" id="emptyPlaceholder">Belum ada siswa dipilih</span>
            </div>
            <label class="form-label small fw-bold text-muted mb-3 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Hasil Pencarian</label>

            <div class="siswa-container" id="siswaContainer">
                <?php if (!empty($siswa)): ?>
                    <?php foreach ($siswa as $row): ?>
                        <div class="siswa-item" data-id="<?= $row->nim ?>" data-name="<?= $row->nama ?>"
                            data-search="<?= strtolower($row->nama . ' ' . $row->nim . ' ' . $row->rombel_nama) ?>">
                            <div class="siswa-avatar">
                                <?= substr($row->nama, 0, 1) ?>
                            </div>
                            <div class="siswa-info">
                                <span class="siswa-name"><?= htmlspecialchars($row->nama) ?></span>
                                <div class="siswa-meta">
                                    <span><i class="bi bi-hash"></i> <?= htmlspecialchars($row->nim) ?></span>
                                    <span><i class="bi bi-door-open"></i> <?= htmlspecialchars($row->rombel_nama) ?></span>
                                </div>
                            </div>
                            <div class="check-icon d-none">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-people d-block mb-2" style="font-size: 2rem;"></i>
                        Tidak ada data siswa
                    </div>
                <?php endif; ?>
                <div id="noResults" class="p-4 text-center text-muted d-none">
                    <i class="bi bi-search d-block mb-2" style="font-size: 2rem;"></i>
                    Siswa tidak ditemukan
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-submit" id="submitBtn" disabled>
                    Lanjutkan <span id="counter"></span> <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const siswaItems = document.querySelectorAll('.siswa-item');
        const selectedPreview = document.getElementById('selectedPreview');
        const emptyPlaceholder = document.getElementById('emptyPlaceholder');
        const hiddenInputsContainer = document.getElementById('hidden_inputs');
        const submitBtn = document.getElementById('submitBtn');
        const counterSpan = document.getElementById('counter');
        const noResults = document.getElementById('noResults');

        let selectedSiswa = new Set();
        
        // Auto-focus input for hardware scanner
        searchInput.focus();

        // Mencegah alat scanner men-submit form secara otomatis (scanner biasanya mengirimkan tombol Enter)
        // Dan menggunakan momen Enter ini untuk trigger auto-select
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                
                // Cek apakah ada tepat 1 siswa yang tampil setelah discan
                let visibleItems = Array.from(siswaItems).filter(item => !item.classList.contains('d-none'));
                
                if (visibleItems.length === 1) {
                    const nim = visibleItems[0].dataset.id;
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

        // Search logic
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            let hasResults = false;

            siswaItems.forEach(item => {
                const searchData = item.getAttribute('data-search');
                if (searchData.includes(query)) {
                    item.classList.remove('d-none');
                    hasResults = true;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (hasResults) {
                noResults.classList.add('d-none');
            } else {
                noResults.classList.remove('d-none');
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
                    const item = document.querySelector(`.siswa-item[data-id="${nim}"]`);
                    const name = item.dataset.name;

                    // Add Chip
                    const chip = document.createElement('div');
                    chip.className = 'chip';
                    chip.innerHTML = `${name} <i class="bi bi-x-circle-fill" onclick="removeSiswa('${nim}')"></i>`;
                    selectedPreview.appendChild(chip);

                    // Add Hidden Input
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'siswa_id[]'; // Array for multiple students
                    input.value = nim;
                    hiddenInputsContainer.appendChild(input);
                });

                submitBtn.disabled = false;
                counterSpan.innerText = `(${selectedSiswa.size})`;
            }

            // Sync visual selection state
            siswaItems.forEach(item => {
                if (selectedSiswa.has(item.dataset.id)) {
                    item.classList.add('selected');
                    item.querySelector('.check-icon').classList.remove('d-none');
                } else {
                    item.classList.remove('selected');
                    item.querySelector('.check-icon').classList.add('d-none');
                }
            });
        }

        // Selection logic (click)
        siswaItems.forEach(item => {
            item.addEventListener('click', function () {
                const nim = this.dataset.id;
                
                // Vibration feedback if supported
                if ('vibrate' in navigator) {
                    navigator.vibrate(10);
                }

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

        // Form validation
        document.getElementById('searchForm').addEventListener('submit', function (e) {
            if (selectedSiswa.size === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu siswa terlebih dahulu!');
            }
        });
    });
</script>