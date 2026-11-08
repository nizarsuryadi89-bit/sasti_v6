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

    .form-card {
        border-radius: 24px;
        box-shadow: var(--card-shadow);
        background: #ffffff;
        padding: 2rem;
        width: 100%;
        max-width: 600px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    /* Siswa Header Card */
    .siswa-header {
        background: #f8fafc;
        border-radius: 20px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }

    .foto-preview {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        background: #fff;
    }

    .avatar-placeholder {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        background: var(--primary-blue);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .siswa-details h4 {
        margin: 0;
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
    }

    .siswa-details p {
        margin: 2px 0 0;
        color: #64748b;
        font-size: 0.85rem;
    }

    .section-title {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group-custom {
        margin-bottom: 1.5rem;
    }

    /* Reward List Styling */
    .reward-container {
        max-height: 280px;
        overflow-y: auto;
        padding: 4px;
        margin-bottom: 1rem;
    }

    .reward-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: #fff;
        border: 1.5px solid #f1f5f9;
        border-radius: 14px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .reward-item:hover {
        background: #f0fdf4;
        border-color: #86efac;
    }

    .reward-item.selected {
        background: #f0fdf4;
        border-color: var(--success-green);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
    }

    .reward-nama {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
        display: flex;
        flex-direction: column;
    }

    .reward-point {
        background: #f0fdf4;
        color: var(--success-green);
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid #dcfce7;
    }

    .reward-item.selected .reward-point {
        background: var(--success-green);
        color: white;
        border-color: var(--success-green);
    }

    /* Summary Area */
    #selectionSummary {
        background: #f0fdf4;
        border: 1px dashed #86efac;
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    /* Form Inputs */
    .custom-input {
        border-radius: 14px;
        padding: 12px 16px;
        border: 1.5px solid #f1f5f9;
        background: #f8fafc;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .custom-input:focus {
        background: white;
        border-color: var(--success-green);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        outline: none;
    }

    .btn-save {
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

    .btn-save:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-save:disabled {
        background: #e2e8f0;
        color: #94a3b8;
        box-shadow: none;
        cursor: not-allowed;
    }

    .btn-back {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        border-radius: 16px;
        padding: 12px;
        width: 100%;
        font-weight: 600;
        margin-top: 10px;
        transition: all 0.2s ease;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #475569;
    }

    /* Scrollbar */
    .reward-container::-webkit-scrollbar { width: 5px; }
    .reward-container::-webkit-scrollbar-track { background: transparent; }
    .reward-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    @media (max-width: 600px) {
        .form-card { padding: 1.5rem; }
        .siswa-header { padding: 1rem; gap: 1rem; }
        .foto-preview, .avatar-placeholder { width: 60px; height: 60px; }
    }
</style>

<div class="input-reward-wrapper">
    <div class="form-card">
        <!-- Siswa Header -->
        <div class="siswa-header" style="display: block;">
            <p class="text-muted small fw-bold mb-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Memberikan Reward Kepada:</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($siswa_list as $s): ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-person me-1"></i> <?= htmlspecialchars($s->nama) ?>
                    </span>
                <?php endforeach; ?>
            </div>
            <div class="alert alert-warning border-0 rounded-4 small mb-0">
                <i class="bi bi-info-circle-fill me-2"></i> Reward yang Anda pilih di bawah ini akan <b>diberikan kepada semua siswa di atas</b>.
            </div>
        </div>

        <form method="post" action="<?php echo site_url('reward/simpan_reward'); ?>" id="mainForm">
            <?php foreach ($siswa_list as $s): ?>
                <input type="hidden" name="siswa_id[]" value="<?= htmlspecialchars($s->nim) ?>">
            <?php endforeach; ?>
            
            <!-- Area Hidden Inputs -->
            <div id="hidden_inputs_container"></div>

            <!-- Pilih Reward -->
            <div class="form-group-custom">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="section-title mb-0"><i class="bi bi-trophy text-success"></i> Jenis Reward</label>
                    <span id="selectedCountBadge" class="badge bg-success rounded-pill d-none">0 Terpilih</span>
                </div>
                
                <div class="position-relative mb-2">
                    <i class="bi bi-search position-absolute" style="left: 15px; top: 12px; color: #94a3b8;"></i>
                    <input type="text" class="form-control custom-input ps-5" id="rewardSearch" placeholder="Cari reward..." autocomplete="off">
                </div>

                <div class="reward-container" id="rewardList">
                    <?php foreach ($reward_types as $r): ?>
                        <div class="reward-item" 
                             data-id="<?= $r->reward_id ?>" 
                             data-search="<?= strtolower($r->reward_nama) ?>"
                             data-point="<?= $r->reward_point ?>">
                            <div class="reward-nama">
                                <?= htmlspecialchars($r->reward_nama) ?>
                                <span class="badge bg-success-subtle text-success border-success-subtle d-none selected-badge" style="font-size: 0.6rem; align-self: flex-start; margin-top: 4px;">
                                    <i class="bi bi-check-lg"></i> Terpilih
                                </span>
                            </div>
                            <div class="reward-point">+<?= $r->reward_point ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Summary Area -->
            <div id="selectionSummary" class="d-none">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-success fw-bold d-block">TOTAL POIN REWARD</small>
                        <h4 class="mb-0 text-success" id="totalPointsDisplay">0</h4>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block">Item Dipilih</small>
                        <span class="fw-bold" id="totalItemsDisplay">0 Item</span>
                    </div>
                </div>
            </div>

            <!-- Tanggal -->
            <div class="form-group-custom">
                <label class="section-title"><i class="bi bi-calendar-check text-primary"></i> Tanggal Penghargaan</label>
                <input type="date" class="form-control custom-input" name="reward_tgl" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </div>

            <!-- Keterangan -->
            <div class="form-group-custom">
                <label class="section-title"><i class="bi bi-chat-left-text text-primary"></i> Keterangan</label>
                <textarea class="form-control custom-input" name="keterangan" rows="2" placeholder="Detail prestasi atau catatan tambahan..."></textarea>
            </div>

            <button type="submit" class="btn btn-save" id="submitBtn" disabled>
                <i class="bi bi-save2"></i> Simpan Reward
            </button>

            <a href="<?php echo site_url('reward/input_reward'); ?>" class="btn btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rSearch = document.getElementById('rewardSearch');
        const rItems = document.querySelectorAll('.reward-item');
        const submitBtn = document.getElementById('submitBtn');
        const totalPointsDisplay = document.getElementById('totalPointsDisplay');
        const totalItemsDisplay = document.getElementById('totalItemsDisplay');
        const selectionSummary = document.getElementById('selectionSummary');
        const selectedCountBadge = document.getElementById('selectedCountBadge');
        const hiddenInputsContainer = document.getElementById('hidden_inputs_container');

        let selectedIds = new Set();
        let totalPoints = 0;

        // Search Reward
        rSearch.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            rItems.forEach(item => {
                const text = item.getAttribute('data-search');
                item.style.display = text.includes(query) ? 'flex' : 'none';
            });
        });

        // Toggle Selection
        rItems.forEach(item => {
            item.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const point = parseInt(this.getAttribute('data-point'));
                const selectedBadge = this.querySelector('.selected-badge');

                if (selectedIds.has(id)) {
                    selectedIds.delete(id);
                    totalPoints -= point;
                    this.classList.remove('selected');
                    selectedBadge.classList.add('d-none');
                } else {
                    selectedIds.add(id);
                    totalPoints += point;
                    this.classList.add('selected');
                    selectedBadge.classList.remove('d-none');
                }

                updateSummary();
                if ('vibrate' in navigator) navigator.vibrate(10);
            });
        });

        function updateSummary() {
            const count = selectedIds.size;
            totalPointsDisplay.textContent = '+' + totalPoints;
            totalItemsDisplay.textContent = count + ' Item';
            selectedCountBadge.textContent = count + ' Terpilih';
            
            if (count > 0) {
                selectionSummary.classList.remove('d-none');
                selectedCountBadge.classList.remove('d-none');
                submitBtn.disabled = false;
            } else {
                selectionSummary.classList.add('d-none');
                selectedCountBadge.classList.add('d-none');
                submitBtn.disabled = true;
            }

            hiddenInputsContainer.innerHTML = '';
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'reward_ids[]';
                input.value = id;
                hiddenInputsContainer.appendChild(input);
            });
        }

        document.getElementById('mainForm').addEventListener('submit', function (e) {
            if (selectedIds.size === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu jenis reward!');
            }
        });
    });
</script>