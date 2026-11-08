
<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
    .header-section {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }
    .header-section h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .header-section p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 0.875rem;
    }
    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        padding: 2rem 1.5rem;
    }
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }
    .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.1);
        outline: none;
    }
    .btn-submit {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        color: white;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1rem;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    .info-text {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-left: 4px solid #3b82f6;
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        font-size: 0.875rem;
        color: #1e40af;
    }
    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }
        .header-section {
            padding: 1.25rem;
        }
        .header-section h2 {
            font-size: 1.25rem;
        }
        .form-card {
            padding: 1.5rem 1rem;
        }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    $this->load->view('components/header', [
        'title' => 'Cetak Raport 🖨️',
        'subtitle' => 'Pilih kelas untuk mencetak raport semua siswa dalam kelas tersebut'
    ]);
    ?>

    <!-- Form Card -->
    <div class="form-card mx-auto" style="max-width: 800px;">
        <form action="<?= site_url('home/cetak_semua') ?>" method="get" target="_blank" id="formCetakRaport">
            <div class="mb-4">
                <label for="kelas" class="form-label">
                    <i class="bi bi-bookmark me-2 text-primary"></i>Pilih Kelas
                </label>
                <select name="kelas" id="kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php if (!empty($rombel)): ?>
                        <?php foreach ($rombel as $k): ?>
                            <option value="<?= htmlspecialchars($k->rombel_id) ?>"><?= htmlspecialchars($k->rombel_nama) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <div class="info-text">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Catatan:</strong> Raport akan dibuka di tab baru dan siap untuk dicetak.
            </div>

            <button type="submit" class="btn btn-submit">
                <i class="bi bi-printer-fill me-2"></i>Tampilkan & Cetak Raport
            </button>
        </form>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    const form = document.getElementById('formCetakRaport');
    const kelasSelect = document.getElementById('kelas');
    
    if (form && kelasSelect) {
        form.addEventListener('submit', function(e) {
            if (!kelasSelect.value) {
                e.preventDefault();
                alert('Silakan pilih kelas terlebih dahulu!');
                kelasSelect.focus();
                return false;
            }
        });
    }
})();
</script>
