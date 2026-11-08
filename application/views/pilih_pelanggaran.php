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
        border: 3px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .siswa-detail h5 {
        margin: 0;
        font-weight: 800;
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    .siswa-meta {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 4px;
    }

    /* Form Styles */
    .section-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group-custom {
        margin-bottom: 1.5rem;
    }

    .custom-input {
        border-radius: 14px;
        padding: 0.75rem 1rem;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        transition: all 0.3s;
    }

    .custom-input:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* Searchable Violation List */
    .pelanggaran-container {
        max-height: 220px;
        overflow-y: auto;
        border-radius: 14px;
        border: 2px solid #f1f5f9;
        background: #fff;
    }

    .pelanggaran-item {
        padding: 12px 15px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pelanggaran-item:hover {
        background: #f0f7ff;
    }

    .pelanggaran-item.selected {
        background: #eff6ff;
        border-left: 4px solid #3b82f6;
    }

    .pelanggaran-nama {
        font-size: 0.9rem;
        font-weight: 600;
        color: #334155;
    }

    .pelanggaran-point {
        font-size: 0.75rem;
        font-weight: 700;
        background: #fee2e2;
        color: #dc2626;
        padding: 2px 8px;
        border-radius: 6px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border: none;
        border-radius: 16px;
        padding: 1rem;
        font-weight: 700;
        color: #fff;
        transition: all 0.3s;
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

    .btn-back {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 16px;
        padding: 1rem;
        font-weight: 700;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: #e2e8f0;
    }

    @media (max-width: 600px) {
        .input-pelanggaran-wrapper {
            padding: 20px 12px;
            align-items: flex-start;
        }
        .form-card {
            padding: 1.5rem 1.25rem;
        }
        .siswa-header {
            flex-direction: row;
            padding: 1rem;
            gap: 1rem;
        }
        .foto-preview {
            width: 55px;
            height: 55px;
        }
    }
</style>

<div class="input-pelanggaran-wrapper">
    <div class="form-card">
        <!-- Header Siswa (Multi) -->
        <div class="siswa-header" style="display: block;">
            <p class="text-muted small fw-bold mb-2 text-uppercase letter-spacing-1" style="font-size: 0.65rem;">Mencatat Pelanggaran Untuk:</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($siswa_list as $s): ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-person me-1"></i> <?= htmlspecialchars($s->nama) ?>
                    </span>
                <?php endforeach; ?>
            </div>
            <div class="alert alert-warning border-0 rounded-4 small mb-0">
                <i class="bi bi-info-circle-fill me-2"></i> Pelanggaran yang Anda pilih di bawah ini akan <b>diberikan kepada semua siswa di atas</b>.
            </div>
        </div>

        <form method="post" action="<?php echo site_url('pelanggaran/simpan_pelanggaran'); ?>" id="mainForm">
            <?php foreach ($siswa_list as $s): ?>
                <input type="hidden" name="siswa_id[]" value="<?= htmlspecialchars($s->nim) ?>">
            <?php endforeach; ?>
            
            <!-- Area Hidden Inputs (Akan diisi via JS) -->
            <div id="hidden_inputs_container"></div>

            <!-- Pilih Pelanggaran -->
            <div class="form-group-custom">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="section-title mb-0"><i class="bi bi-exclamation-octagon text-danger"></i> Jenis Pelanggaran</label>
                    <span id="selectedCountBadge" class="badge bg-primary rounded-pill d-none">0 Terpilih</span>
                </div>
                
                <div class="position-relative mb-2">
                    <i class="bi bi-search position-absolute" style="left: 15px; top: 12px; color: #94a3b8;"></i>
                    <input type="text" class="form-control custom-input ps-5" id="pelanggaranSearch" placeholder="Cari pelanggaran..." autocomplete="off">
                </div>

                <div class="pelanggaran-container" id="pelanggaranList">
                    <?php foreach ($pelanggaran_types as $p): ?>
                        <div class="pelanggaran-item" 
                             data-id="<?= $p->pelanggaran_id ?>" 
                             data-search="<?= strtolower($p->pelanggaran_nama) ?>"
                             data-point="<?= $p->display_point ?>">
                            <div class="pelanggaran-nama">
                                <?= htmlspecialchars($p->pelanggaran_nama) ?>
                                <div class="mt-1 d-flex gap-1">
                                    <span class="badge bg-danger-subtle text-danger border-danger-subtle d-none selected-badge" style="font-size: 0.6rem;">
                                        <i class="bi bi-check-lg"></i> Dipilih
                                    </span>
                                </div>
                            </div>
                            <div class="pelanggaran-point"><?= $p->display_point ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Summary Area (Floating/Sticky at bottom of card) -->
            <div id="selectionSummary" class="alert alert-primary d-none border-0 shadow-sm" style="border-radius: 14px; background: #f0f7ff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-primary fw-bold d-block">TOTAL POIN</small>
                        <h4 class="mb-0 text-primary" id="totalPointsDisplay">0</h4>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block">Pelanggaran Terpilih</small>
                        <span class="fw-bold" id="totalItemsDisplay">0 Item</span>
                    </div>
                </div>
            </div>

            <!-- Tanggal -->
            <div class="form-group-custom">
                <label class="section-title"><i class="bi bi-calendar-event text-primary"></i> Tanggal Kejadian</label>
                <input type="date" class="form-control custom-input" name="pelanggaran_tgl" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </div>

            <!-- Keterangan -->
            <div class="form-group-custom">
                <label class="section-title"><i class="bi bi-pencil-square text-success"></i> Keterangan Tambahan</label>
                <textarea class="form-control custom-input" name="keterangan" rows="2" placeholder="Contoh: Kejadian di kantin saat jam istirahat..."></textarea>
            </div>

            <div class="row g-2 mt-4">
                <div class="col-8">
                    <button type="submit" class="btn btn-submit w-100" id="submitBtn" disabled>
                        <i class="bi bi-save"></i> Simpan Data
                    </button>
                </div>
                <div class="col-4">
                    <a href="<?php echo site_url('pelanggaran/input_pelanggaran'); ?>" class="btn btn-back w-100">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pSearch = document.getElementById('pelanggaranSearch');
        const pItems = document.querySelectorAll('.pelanggaran-item');
        const submitBtn = document.getElementById('submitBtn');
        const totalPointsDisplay = document.getElementById('totalPointsDisplay');
        const totalItemsDisplay = document.getElementById('totalItemsDisplay');
        const selectionSummary = document.getElementById('selectionSummary');
        const selectedCountBadge = document.getElementById('selectedCountBadge');
        const hiddenInputsContainer = document.getElementById('hidden_inputs_container');

        let selectedIds = new Set();
        let totalPoints = 0;

        // Search Pelanggaran
        pSearch.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            pItems.forEach(item => {
                const text = item.getAttribute('data-search');
                item.style.display = text.includes(query) ? 'flex' : 'none';
            });
        });

        // Toggle Selection
        pItems.forEach(item => {
            item.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const point = parseInt(this.getAttribute('data-point'));
                const selectedBadge = this.querySelector('.selected-badge');

                if (selectedIds.has(id)) {
                    // Deselect
                    selectedIds.delete(id);
                    totalPoints -= point;
                    this.classList.remove('selected');
                    selectedBadge.classList.add('d-none');
                } else {
                    // Select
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
            
            // Update UI Displays
            totalPointsDisplay.textContent = totalPoints;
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

            // Update Hidden Inputs
            hiddenInputsContainer.innerHTML = '';
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'pelanggaran_ids[]';
                input.value = id;
                hiddenInputsContainer.appendChild(input);
            });
        }

        // Form Validation
        document.getElementById('mainForm').addEventListener('submit', function (e) {
            if (selectedIds.size === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu jenis pelanggaran!');
            }
        });
    });
</script>
