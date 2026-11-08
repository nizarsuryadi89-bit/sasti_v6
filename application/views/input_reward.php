<style>
    :root {
        --primary-blue: #1e40af;
        --accent-gold: #fbbf24;
        --success-green: #10b981;
        --bg-gradient: linear-gradient(135deg, #3b82f6 0%, #fbbf24 100%);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }

    .input-reward-wrapper {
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
        max-width: 500px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    .header-title {
        color: var(--primary-blue);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .header-title i {
        color: var(--accent-gold);
    }

    .search-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .search-bar {
        border-radius: 16px;
        font-size: 1rem;
        padding: 12px 12px 12px 45px;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        transition: all 0.3s ease;
        width: 100%;
    }

    .search-bar:focus {
        border-color: var(--primary-blue);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.1);
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.2rem;
    }

    /* Siswa List Styling */
    .siswa-container {
        max-height: 400px;
        overflow-y: auto;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        padding: 4px;
    }

    .siswa-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        margin-bottom: 8px;
        background: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        gap: 12px;
    }

    .siswa-item:hover {
        background: #f0f7ff;
        border-color: #3b82f6;
    }

    .siswa-item.selected {
        background: #eff6ff;
        border-color: var(--primary-blue);
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.1);
    }

    .siswa-avatar {
        width: 42px;
        height: 42px;
        background: var(--primary-blue);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .siswa-info {
        flex-grow: 1;
        overflow: hidden;
    }

    .siswa-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    .siswa-meta {
        font-size: 0.8rem;
        color: #64748b;
    }

    .check-icon {
        color: var(--primary-blue);
        font-size: 1.2rem;
    }

    /* Scrollbar */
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

    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 16px;
        padding: 14px;
        font-weight: 700;
        color: white;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-submit:disabled {
        background: #e2e8f0;
        color: #94a3b8;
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

    @media (max-width: 600px) {
        .input-reward-wrapper {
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

<div class="input-reward-wrapper">
    <div class="search-card">
        <h3 class="header-title">
            <i class="bi bi-trophy-fill"></i> Input Reward
        </h3>
        
        <form method="post" action="<?php echo site_url('reward/pilih_reward'); ?>" id="mainForm">
            <!-- Hidden Inputs Container -->
            <div id="hidden_inputs"></div>

            <div class="search-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="form-control search-bar" id="searchInput" placeholder="Scan QR atau ketik nama/NIM..." autocomplete="off" autofocus>
            </div>

            <label class="form-label small fw-bold text-muted mb-2 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Siswa Terpilih</label>
            <div class="selected-preview" id="selectedPreview">
                <span class="text-muted small w-100 text-center py-2 opacity-50" id="emptyPlaceholder">Belum ada siswa dipilih</span>
            </div>
            <label class="form-label small fw-bold text-muted mb-3 ms-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Hasil Pencarian</label>

            <div class="siswa-container" id="siswaContainer">
                <?php if (!empty($siswa)): ?>
                    <?php foreach ($siswa as $row): ?>
                        <div class="siswa-item" data-id="<?= $row->nim ?>" data-name="<?= $row->nama ?>" data-search="<?= strtolower($row->nama . ' ' . $row->nim . ' ' . $row->rombel_nama) ?>">
                            <div class="siswa-avatar">
                                <?= substr($row->nama, 0, 1) ?>
                            </div>
                            <div class="siswa-info">
                                <span class="siswa-name"><?= htmlspecialchars($row->nama) ?></span>
                                <span class="siswa-meta"><?= $row->nim ?> • <?= htmlspecialchars($row->rombel_nama) ?></span>
                            </div>
                            <div class="check-icon d-none">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-people mb-2 d-block" style="font-size: 2rem;"></i>
                        Tidak ada data siswa
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                Lanjutkan <span id="counter"></span> <i class="bi bi-arrow-right-short" style="font-size: 1.4rem;"></i>
            </button>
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

        // Real-time Search
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            siswaItems.forEach(item => {
                const text = item.getAttribute('data-search');
                item.style.display = text.includes(query) ? 'flex' : 'none';
            });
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

        // Item Selection (click)
        siswaItems.forEach(item => {
            item.addEventListener('click', function () {
                const nim = this.dataset.id;
                
                if ('vibrate' in navigator) navigator.vibrate(10);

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
        document.getElementById('mainForm').addEventListener('submit', function (e) {
            if (selectedSiswa.size === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu siswa terlebih dahulu!');
            }
        });
    });
</script>