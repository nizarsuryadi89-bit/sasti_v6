<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">

<style>
    :root {
        --primary: #3b82f6;
        --secondary: #fbbf24;
        --glass: rgba(255, 255, 255, 0.85);
        --shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    .mesh-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.08) 0px, transparent 50%),
            radial-gradient(at 100% 0%, rgba(251, 191, 36, 0.08) 0px, transparent 50%);
        z-index: -1;
    }

    .form-wrapper {
        min-height: 100vh;
        padding: 100px 1.5rem 3rem;
    }

    .glass-card {
        background: var(--glass);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 30px;
        box-shadow: var(--shadow);
        max-width: 600px;
        margin: 0 auto;
        overflow: hidden;
    }

    .profile-section {
        background: rgba(255, 255, 255, 0.5);
        padding: 1.5rem 2rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .student-list-compact {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .student-mini-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: white;
        padding: 0.6rem 1rem;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    }

    .foto-mini {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: bold;
        flex-shrink: 0;
    }

    .student-name {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        color: #1e293b;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .student-meta {
        font-size: 0.75rem;
        font-weight: 500;
        color: #64748b;
    }

    .form-body {
        padding: 2rem;
    }

    .form-label {
        font-weight: 700;
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.75rem;
        display: block;
    }

    .custom-input {
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s;
        width: 100%;
        outline: none;
    }

    .custom-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.05);
    }

    .btn-action {
        padding: 1rem 2rem;
        border-radius: 18px;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        transition: all 0.3s;
        border: none;
    }

    .btn-save {
        background: linear-gradient(135deg, var(--primary), #1d4ed8);
        color: white;
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        flex-grow: 1;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(59, 130, 246, 0.3);
        color: white;
    }

    .btn-back {
        background: #f1f5f9;
        color: #64748b;
        width: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .reveal {
        animation: slideUp 0.6s ease-out forwards;
    }
</style>

<div class="mesh-bg"></div>

<div class="form-wrapper">
    <div class="glass-card reveal">
        <!-- Student Info Section (Batch) -->
        <div class="profile-section">
            <h6 class="form-label mb-3">Siswa yang Mengajukan Izin (<?= count($siswa_list) ?>)</h6>
            <div class="student-list-compact">
                <?php foreach ($siswa_list as $s): ?>
                    <div class="student-mini-item">
                        <?php if (!empty($s->foto)): ?>
                            <img src="<?= base_url('assets/foto_siswa/' . $s->foto) ?>" alt="Foto" class="foto-mini">
                        <?php else: ?>
                            <div class="foto-mini"><?= strtoupper(substr($s->nama, 0, 1)) ?></div>
                        <?php endif; ?>
                        <div>
                            <h4 class="student-name"><?= htmlspecialchars($s->nama) ?></h4>
                            <div class="student-meta">
                                <span><?= htmlspecialchars($s->nim) ?> • <?= htmlspecialchars($s->rombel) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-body">
            <form method="post" action="<?php echo site_url('surat/simpan_surat_izin'); ?>">
                <?php foreach ($siswa_list as $s): ?>
                    <input type="hidden" name="nim[]" value="<?= htmlspecialchars($s->nim) ?>">
                <?php endforeach; ?>

                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Izin</label>
                        <input type="date" class="custom-input" name="tanggal_absen" required
                            value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipe Absensi</label>
                        <select class="custom-input" name="keterangan_absen" required>
                            <option value="k" selected>Keluar (Izin Keluar)</option>
                            <option value="i">Izin (Sakit/Keperluan)</option>
                            <option value="s">Sakit</option>
                            <option value="a">Alpa</option>
                            <option value="d">Dispensasi</option>

                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Alasan Detail (Berlaku untuk semua)</label>
                    <textarea class="custom-input" name="alasan" rows="3"
                        placeholder="Contoh: Mengikuti lomba eksternal atau Keperluan mendesak lainnya..."
                        required></textarea>
                </div>

                <div class="d-flex gap-2">
                    <a href="<?php echo site_url('surat/input_surat_izin'); ?>" class="btn-action btn-back">
                        <i class="bi bi-arrow-left fs-4"></i>
                    </a>
                    <button type="submit" class="btn-action btn-save">
                        <?= count($siswa_list) > 1 ? 'SIMPAN SEMUA SURAT' : 'SIMPAN & CETAK SURAT' ?> <i
                            class="bi bi-check2-circle ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>