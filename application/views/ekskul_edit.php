<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --card-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
    }

    .form-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-card {
        background: white;
        border-radius: 24px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .card-header-gradient {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        padding: 2rem;
        color: white;
        border: none;
    }

    .form-label {
        font-weight: 600;
        color: var(--p-dark);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #818cf8;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-premium-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    .btn-premium-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.3);
        color: white;
    }

    .btn-premium-light {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .btn-premium-light:hover {
        background: #e2e8f0;
        color: #1e293b;
    }
</style>

<div class="form-body">
    <div class="container max-width-md" style="max-width: 800px;">
        <!-- Back Link -->
        <div class="mb-4">
            <a href="<?= base_url('ekskul') ?>" class="text-decoration-none text-muted fw-semibold">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Manajemen Ekskul
            </a>
        </div>

        <div class="card premium-card">
            <!-- Header -->
            <div class="card-header card-header-gradient">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-3 me-3">
                        <i class="bi bi-pencil-square fs-3 text-white"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Edit Data Ekskul</h4>
                        <p class="mb-0 text-white-50 small">Perbarui detail, pembina, atau pelatih dari kegiatan ekstrakurikuler.</p>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body p-4">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger border-0 rounded-4 mb-4 small">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= validation_errors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('ekskul/edit/' . $ekskul->ekskul_id) ?>" method="POST" class="needs-validation" novalidate>
                    <!-- Row 1: Nama & Status -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label for="ekskul_nama" class="form-label">Nama Ekskul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ekskul_nama" name="ekskul_nama" 
                                placeholder="Masukkan nama ekskul (cth: PASKIBRA, BKC)" 
                                value="<?= htmlspecialchars(set_value('ekskul_nama', $ekskul->ekskul_nama)) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="ekskul_status" class="form-label">Status Ekskul</label>
                            <select class="form-select" id="ekskul_status" name="ekskul_status">
                                <option value="1" <?= set_select('ekskul_status', '1', $ekskul->ekskul_status == '1') ?>>Aktif</option>
                                <option value="0" <?= set_select('ekskul_status', '0', $ekskul->ekskul_status == '0') ?>>Non-Aktif</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Pembina 1 & Pembina 2 -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="pembina_1" class="form-label">Pembina Utama <span class="text-danger">*</span></label>
                            <select class="form-select" id="pembina_1" name="pembina_1" required>
                                <option value="" disabled>Pilih Pembina Utama</option>
                                <?php foreach ($guru_list as $guru): ?>
                                    <option value="<?= $guru->guru_id ?>" <?= set_select('pembina_1', $guru->guru_id, $guru->guru_id == $ekskul->pembina_1) ?>>
                                        <?= htmlspecialchars($guru->guru_namalengkap) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="pembina_2" class="form-label">Pembina Pendamping</label>
                            <select class="form-select" id="pembina_2" name="pembina_2">
                                <option value="0" <?= set_select('pembina_2', '0', $ekskul->pembina_2 == 0) ?>>Tidak Ada</option>
                                <?php foreach ($guru_list as $guru): ?>
                                    <option value="<?= $guru->guru_id ?>" <?= set_select('pembina_2', $guru->guru_id, $guru->guru_id == $ekskul->pembina_2) ?>>
                                        <?= htmlspecialchars($guru->guru_namalengkap) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Row 3: Pelatih & Jadwal -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="pelatih" class="form-label">Pelatih (Coach)</label>
                            <select class="form-select" id="pelatih" name="pelatih">
                                <option value="0" <?= set_select('pelatih', '0', $ekskul->pelatih == 0) ?>>Tidak Ada / Guru Internal</option>
                                <?php foreach ($pelatih_list as $p): ?>
                                    <option value="<?= $p->pelatih_id ?>" <?= set_select('pelatih', $p->pelatih_id, $p->pelatih_id == $ekskul->pelatih) ?>>
                                        <?= htmlspecialchars($p->nama_pelatih) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="ekskul_jadwal" class="form-label">Jadwal Latihan</label>
                            <input type="text" class="form-control" id="ekskul_jadwal" name="ekskul_jadwal" 
                                placeholder="Cth: Sabtu, 08:00 - 10:00" 
                                value="<?= htmlspecialchars(set_value('ekskul_jadwal', $ekskul->ekskul_jadwal)) ?>">
                        </div>
                    </div>

                    <!-- Row 4: Deskripsi Singkat -->
                    <div class="mb-4">
                        <label for="ekskul_deskripsi" class="form-label">Deskripsi Singkat</label>
                        <textarea class="form-control" id="ekskul_deskripsi" name="ekskul_deskripsi" rows="2" 
                            placeholder="Deskripsi singkat untuk mobile view atau kartu info"><?= htmlspecialchars(set_value('ekskul_deskripsi', $ekskul->ekskul_deskripsi)) ?></textarea>
                    </div>

                    <!-- Row 5: Deskripsi Lengkap -->
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">Deskripsi Lengkap / Program Kerja</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                            placeholder="Detail kegiatan, visi, misi, atau program kerja ekstrakurikuler"><?= htmlspecialchars(set_value('deskripsi', $ekskul->deskripsi)) ?></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="<?= base_url('ekskul') ?>" class="btn btn-premium btn-premium-light">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-premium btn-premium-primary">
                            <i class="bi bi-check-circle-fill me-2"></i>Perbarui Ekskul
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Form Validation Bootstrap
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
