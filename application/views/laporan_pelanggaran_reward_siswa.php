<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --rp-primary: #3b82f6;
        --rp-danger: #ef4444;
        --rp-success: #10b981;
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    }

    body {
        background-color: #f8fafc;
    }

    .outfit {
        font-family: 'Outfit', sans-serif;
    }

    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    .profile-header-premium {
        background: var(--primary-gradient);
        padding: 30px 20px 40px;
        border-radius: 0 0 30px 30px;
        position: relative;
        overflow: hidden;
    }

    .profile-header-premium::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .profile-image-container {
        position: relative;
        width: 55px;
        height: 55px;
        border-radius: 18px;
        padding: 2px;
        background: linear-gradient(45deg, #10b981, transparent);
    }

    .profile-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 16px;
        border: 2px solid #1e293b;
    }

    .rp-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    /* Hero Section */
    .rp-hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.2);
    }

    .rp-hero::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .rp-hero-pattern {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        opacity: 0.05;
        background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
        background-size: 24px 24px;
    }

    /* Stats Overview */
    .stat-rp-card {
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .stat-rp-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    /* Table Styling */
    .table-premium {
        width: 100% !important;
        margin-bottom: 0 !important;
    }

    .table-premium thead th {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.25rem;
    }

    .table-premium tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.9rem;
    }

    /* SOP Modal Styling */
    .sop-rp-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .sop-rp-number {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: #1e293b;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .rp-body { padding: 1rem; }
        .rp-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<div class="student-mobile-wrapper pb-5">
    <div class="profile-header-premium">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="profile-image-container">
                    <?php
                    $foto = (!empty($siswa) && !empty($siswa['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $siswa['foto']))
                        ? base_url('assets/foto_siswa/' . $siswa['foto'])
                        : base_url('assets/foto_siswa/default.jpg');
                    ?>
                    <img src="<?= $foto ?>" alt="Profile">
                </div>
                <div style="z-index: 1;">
                    <div class="text-white-50 small mb-0 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Siswa</div>
                    <h5 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;"><?= !empty($siswa) ? htmlspecialchars($siswa['nama']) : 'Siswa' ?></h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.8rem;"><?= !empty($siswa) ? htmlspecialchars($siswa['rombel_nama'] ?? '-') : 'Kelas' ?></p>
                </div>
            </div>
            <a href="<?= base_url('home') ?>" class="bg-white bg-opacity-10 rounded-circle p-2 text-white" style="z-index: 1; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>

        <div class="d-flex align-items-center justify-content-between bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10 mb-3" style="z-index: 1; position: relative;">
            <div>
                <h4 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;">Kedisiplinan</h4>
                <p class="text-white-50 mb-0" style="font-size: 0.75rem;">Reward & Punishment</p>
            </div>
            <button class="btn btn-sm btn-light bg-opacity-25 text-white rounded-pill px-3 fw-bold flex-shrink-0 border-0" data-bs-toggle="modal" data-bs-target="#modalSOP">
                <i class="bi bi-shield-check me-1"></i> Panduan
            </button>
        </div>
        
        <div class="text-center" style="z-index: 1; position: relative;">
            <a href="<?= base_url('reward/pengajuan') ?>" class="btn btn-sm btn-white bg-white text-primary rounded-pill px-4 fw-bold w-100 shadow-sm py-2">
                <i class="bi bi-plus-circle me-1"></i> Ajukan Reward
            </a>
        </div>
    </div>

    <div class="px-3 mt-4">

    <div class="row g-4 mb-4">
        <!-- Filter Card -->
        <div class="col-12">
            <div class="p-card shadow-sm h-100">
                <div class="p-4 bg-light bg-opacity-50 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-funnel-fill me-2 text-primary"></i>Saring Berdasarkan Periode</h6>
                </div>
                <div class="p-4">
                    <form action="<?= base_url('pelanggaran/laporan_pelanggaran_reward') ?>" method="get" class="row g-3">
                        <div class="col-9">
                            <label class="form-label fw-bold text-muted small text-uppercase">Tahun Ajaran</label>
                            <select name="tahun_id" id="tahun_id" class="form-select rounded-3 border-light shadow-sm" onchange="this.form.submit()">
                                <?php if (!empty($tahunajaran_list)): ?>
                                    <?php foreach ($tahunajaran_list as $t): ?>
                                        <option value="<?= $t->tahun_id ?>" <?= ($t->tahun_id == $tahun_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($t->tahun_ajaran) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Belum ada Tahun Ajaran</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 shadow-sm">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="col-12">
            <div class="row g-3">
                <div class="col-12">
                    <div class="p-card stat-rp-card">
                        <div class="stat-rp-icon bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-exclamation-octagon-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px;">
                                Poin Pelanggaran (Semester <?= htmlspecialchars($semester_aktif ?? 'Aktif') ?>)
                            </p>
                            <h4 class="fw-bold text-danger mb-0"><?= number_format($total_pelanggaran, 0, ',', '.') ?> <small class="fw-normal opacity-50 fs-6">Poin</small></h4>
                            <?php if (isset($total_pelanggaran_history) && (int) $total_pelanggaran_history !== (int) $total_pelanggaran): ?>
                                <small class="text-muted" style="font-size: 0.72rem;">Total riwayat 1 tahun: <?= number_format((int) $total_pelanggaran_history, 0, ',', '.') ?> Poin</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-card stat-rp-card">
                        <div class="stat-rp-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px;">Total Reward</p>
                            <h4 class="fw-bold text-success mb-0"><?= number_format($total_reward, 0, ',', '.') ?> <small class="fw-normal opacity-50 fs-6">Poin</small></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Tables -->
    <div class="row g-4">
        <!-- Pelanggaran Section -->
        <div class="col-12">
            <div class="p-card h-100 border-top border-4 border-danger">
                <div class="p-4 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-danger"><i class="bi bi-slash-circle-fill me-2"></i>Catatan Pelanggaran</h5>
                </div>
                <div class="p-0">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <?php if (!empty($pelanggaran_siswa)): ?>
                                <table class="table table-premium table-hover">
                                    <thead class="sticky-top" style="z-index: 2;">
                                        <tr>
                                            <th class="text-center" width="50">#</th>
                                            <th>Tanggal & Waktu</th>
                                            <th>Jenis Kejadian</th>
                                            <th class="text-end">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($pelanggaran_siswa as $p): ?>
                                                <tr>
                                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                    <td>
                                                        <div class="fw-bold text-dark">
                                                            <?= date('d M Y', strtotime($p->pelanggaran_tgl)) ?>
                                                            <?php $p_sem = $p->semester ?? 'Ganjil'; ?>
                                                            <span class="badge <?= $p_sem === ($semester_aktif ?? 'Ganjil') ? 'bg-danger bg-opacity-10 text-danger' : 'bg-secondary bg-opacity-10 text-secondary' ?> rounded-pill ms-1" style="font-size: 0.62rem;">
                                                                <?= htmlspecialchars($p_sem) ?>
                                                            </span>
                                                        </div>
                                                        <small class="text-muted"><?= date('H:i', strtotime($p->pelanggaran_tgl)) ?> WIB</small>
                                                    </td>
                                                    <td class="fw-medium"><?= htmlspecialchars($p->pelanggaran_nama) ?></td>
                                                    <td class="text-end">
                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-bold">
                                                            -<?= number_format($p->pelanggaran_point) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                        <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="bg-light p-4 rounded-circle d-inline-flex mb-3">
                                        <i class="bi bi-shield-check fs-1 text-success opacity-50"></i>
                                    </div>
                                    <h6 class="text-dark fw-bold">Catatan Bersih!</h6>
                                    <p class="text-muted small mb-0 px-4">Hebat! Anda tidak memiliki catatan pelanggaran dalam periode ini.</p>
                                </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reward Section -->
        <div class="col-12">
            <div class="p-card h-100 border-top border-4 border-success">
                <div class="p-4 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success"><i class="bi bi-award-fill me-2"></i>Catatan Prestasi</h5>
                </div>
                <div class="p-0">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <?php if (!empty($reward_siswa)): ?>
                                <table class="table table-premium table-hover">
                                    <thead class="sticky-top" style="z-index: 2;">
                                        <tr>
                                            <th class="text-center" width="50">#</th>
                                            <th>Tanggal & Waktu</th>
                                            <th>Jenis Reward</th>
                                            <th class="text-end">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($reward_siswa as $r): ?>
                                                <tr>
                                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                    <td>
                                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($r->reward_tgl)) ?></div>
                                                        <small class="text-muted"><?= date('H:i', strtotime($r->reward_tgl)) ?> WIB</small>
                                                    </td>
                                                    <td class="fw-medium"><?= htmlspecialchars($r->reward_nama) ?></td>
                                                    <td class="text-end">
                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold">
                                                            +<?= number_format($r->reward_point) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                        <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="bg-light p-4 rounded-circle d-inline-flex mb-3">
                                        <i class="bi bi-trophy fs-1 opacity-25"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Belum Ada Reward</h6>
                                    <p class="text-muted small mb-0 px-4">Ayo tingkatkan keaktifan dan prestasi Anda untuk mendapatkan poin reward!</p>
                                </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP Reward Punishment -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Panduan Sistem Kedisiplinan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-rp-item">
                    <div class="sop-rp-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Akumulasi Poin Pelanggaran</h6>
                        <p class="small text-muted mb-0">Setiap pelanggaran memiliki bobot poin. Jika poin mencapai ambang batas tertentu, sistem BK akan memberikan pembinaan otomatis.</p>
                    </div>
                </div>
                <div class="sop-rp-item">
                    <div class="sop-rp-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Sistem Reward Prestasi</h6>
                        <p class="small text-muted mb-0">Prestasi akademik maupun non-akademik akan diberikan poin reward yang dapat menambah reputasi digital Anda di raport karakter.</p>
                    </div>
                </div>
                <div class="sop-rp-item">
                    <div class="sop-rp-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pengajuan Reward Mandiri</h6>
                        <p class="small text-muted mb-0">Jika Anda memiliki sertifikat atau bukti prestasi yang belum tercatat, silakan gunakan tombol "Ajukan Reward" untuk ditinjau pembina.</p>
                    </div>
                </div>
                <div class="sop-rp-item">
                    <div class="sop-rp-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Integrasi Data Raport</h6>
                        <p class="small text-muted mb-0">Seluruh catatan dalam halaman ini akan menjadi bahan pertimbangan dalam nilai perilaku di raport semesteran.</p>
                    </div>
                </div>

                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill fs-4 text-primary me-3"></i>
                        <p class="small text-primary fw-medium mb-0">Halaman ini adalah cerminan integritas Anda. Mari jaga sikap dan tingkatkan prestasi!</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>