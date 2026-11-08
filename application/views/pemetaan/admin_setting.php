<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-primary {
        background: var(--p-primary);
        border: none;
        color: white;
    }

    .btn-premium-primary:hover {
        background: #3730a3;
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <div class="premium-hero d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
        <div>
            <h2 class="fw-bold mb-1"><?= $title ?> ⚙️</h2>
            <p class="mb-0 text-white-50">Pengaturan jadwal kuesioner, tes psikotes, dan parameter pemetaan lainnya.</p>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="p-card h-100" style="border-top: 4px solid var(--p-primary);">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="bi bi-sliders me-2 text-primary"></i> Konfigurasi Pemetaan</h5>
                    <form action="<?= site_url('pemetaan_admin/update_setting') ?>" method="post">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Status Kuesioner (Minat & Cita-cita)</label>
                            <select name="is_kuesioner_active" class="form-select border-light bg-light py-2 rounded-3">
                                <option value="1" <?= ($setting && $setting->is_kuesioner_active == '1') ? 'selected' : '' ?>>Buka (Aktif)</option>
                                <option value="0" <?= (!$setting || $setting->is_kuesioner_active == '0') ? 'selected' : '' ?>>Tutup (Nonaktif)</option>
                            </select>
                            <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Jika dibuka, siswa kelas X dapat mengisi kuesioner.</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Status Tes Psikotes (Literasi & Numerasi)</label>
                            <select name="is_tes_active" class="form-select border-light bg-light py-2 rounded-3">
                                <option value="1" <?= ($setting && $setting->is_tes_active == '1') ? 'selected' : '' ?>>Buka (Aktif)</option>
                                <option value="0" <?= (!$setting || $setting->is_tes_active == '0') ? 'selected' : '' ?>>Tutup (Nonaktif)</option>
                            </select>
                            <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Jika dibuka, siswa kelas X dapat mulai mengerjakan tes ujian psikotes.</small>
                        </div>
                        <div class="mb-4">
                            <label for="waktu_tes" class="form-label fw-bold text-dark">Waktu Tes Psikotes (Menit)</label>
                            <input type="number" class="form-control border-light bg-light py-2 rounded-3" id="waktu_tes" name="waktu_tes" value="<?= isset($setting->waktu_tes) ? $setting->waktu_tes : 60 ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="token_tes" class="form-label fw-bold text-dark">Token Ujian (Opsional)</label>
                            <input type="text" class="form-control border-light bg-light py-2 rounded-3" id="token_tes" name="token_tes" value="<?= isset($setting->token_tes) ? htmlspecialchars($setting->token_tes) : '' ?>" placeholder="Contoh: X7Y8Z">
                            <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Jika diisi, siswa wajib memasukkan token ini sebelum bisa memulai ujian. Kosongkan jika tanpa token.</small>
                        </div>
                        <hr class="opacity-25 my-4">
                        <button type="submit" class="btn btn-premium btn-premium-primary w-100 shadow-sm">
                            <i class="bi bi-save-fill"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="p-card h-100" style="border-top: 4px solid var(--p-success);">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="bi bi-compass me-2 text-success"></i> Navigasi Pintas</h5>
                    
                    <div class="d-grid gap-3">
                        <a href="<?= site_url('pemetaan_admin/opsi') ?>" class="btn btn-light text-start py-3 rounded-4 shadow-sm fw-semibold d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                <i class="bi bi-ui-checks fs-5"></i>
                            </div>
                            <div>
                                <div class="text-dark">Kelola Opsi Kuesioner</div>
                                <small class="text-muted fw-normal">Mapel, Cita-cita, & Pilihan Kuliah</small>
                            </div>
                        </a>
                        
                        <a href="<?= site_url('pemetaan_admin/soal') ?>" class="btn btn-light text-start py-3 rounded-4 shadow-sm fw-semibold d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 text-info p-2 rounded-circle me-3">
                                <i class="bi bi-file-earmark-text fs-5"></i>
                            </div>
                            <div>
                                <div class="text-dark">Kelola Bank Soal</div>
                                <small class="text-muted fw-normal">Soal Tes Literasi & Numerasi</small>
                            </div>
                        </a>
                        
                        <a href="<?= site_url('pemetaan_admin/laporan') ?>" class="btn btn-light text-start py-3 rounded-4 shadow-sm fw-semibold d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle me-3">
                                <i class="bi bi-bar-chart-fill fs-5"></i>
                            </div>
                            <div>
                                <div class="text-dark">Laporan Hasil Pemetaan</div>
                                <small class="text-muted fw-normal">Lihat rekomendasi dan cetak rekap Excel</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
