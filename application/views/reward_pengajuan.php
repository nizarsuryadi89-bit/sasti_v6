<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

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

    .dashboard-container {
        /* obsolete but keep for other elements inside if any */
    }

    .content-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: white;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
    }

    .content-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }

    .content-card .card-header h5 {
        color: #1e40af;
        display: flex;
        align-items: center;
        font-weight: 600;
        margin: 0;
    }

    .content-card .card-body {
        padding: 1.5rem;
    }

    .table-modern thead th {
        font-weight: 600;
        color: #1e293b;
        background-color: #f1f5f9;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem;
    }
    
    .table-modern tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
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
            <a href="javascript:history.back()" class="bg-white bg-opacity-10 rounded-circle p-2 text-white" style="z-index: 1; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>

        <div class="d-flex align-items-center justify-content-between bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10" style="z-index: 1; position: relative;">
            <div>
                <h4 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;">Pengajuan</h4>
                <p class="text-white-50 mb-0" style="font-size: 0.75rem;">Ajukan Reward Baru</p>
            </div>
            <i class="bi bi-award-fill fs-2 text-white opacity-50"></i>
        </div>
    </div>

    <div class="px-3 mt-4">

    <div class="row g-4">
        <!-- Form Pengajuan -->
        <div class="col-lg-5">
            <div class="content-card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Ajukan Reward Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('reward/ajukan_reward') ?>" method="post" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="reward_id" class="form-label fw-semibold text-muted small">
                                    Jenis Reward <span class="text-danger">*</span>
                                </label>
                                <select name="reward_id" id="reward_id" class="form-select" required>
                                    <option value="">-- Pilih Jenis Reward --</option>
                                    <?php foreach ($reward_types as $reward): ?>
                                        <option value="<?= $reward->reward_id ?>" data-point="<?= $reward->reward_point ?>">
                                            <?= html_escape($reward->reward_nama) ?>
                                            (<?= number_format($reward->reward_point) ?> poin)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="tanggal_prestasi" class="form-label fw-semibold text-muted small">
                                    Tanggal Prestasi <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal_prestasi" id="tanggal_prestasi" class="form-control"
                                    max="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="deskripsi_prestasi" class="form-label fw-semibold text-muted small">
                                    Deskripsi Prestasi <span class="text-danger">*</span>
                                </label>
                                <textarea name="deskripsi_prestasi" id="deskripsi_prestasi" class="form-control" rows="4"
                                    placeholder="Jelaskan prestasi yang telah Anda capai secara detail..."
                                    required></textarea>
                            </div>

                            <div class="col-12">
                                <label for="bukti" class="form-label fw-semibold text-muted small">
                                    Bukti Prestasi <span class="text-muted small">(Opsional)</span>
                                </label>
                                <input type="file" name="bukti" id="bukti" class="form-control" accept="image/*,.pdf">
                                <small class="text-muted d-block mt-1">Format: JPG, PNG, PDF (Maks. 2MB)</small>
                            </div>

                            <div class="col-12">
                                <div class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 text-info mb-0 small">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Catatan:</strong> Pengajuan Anda akan ditinjau oleh guru. Pastikan deskripsi prestasi jelas.
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="d-grid gap-2 d-md-flex">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="bi bi-send me-2"></i> Kirim Pengajuan
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Pengajuan -->
        <div class="col-lg-7">
            <div class="content-card h-100">
                <div class="card-header border-bottom border-primary border-opacity-25 bg-primary bg-opacity-10">
                    <h5 class="mb-0 text-primary">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Pengajuan Saya
                    </h5>
                </div>
                <div class="card-body p-0 table-responsive">
                    <?php if (!empty($pengajuan)): ?>
                        <table class="table table-modern table-hover mb-0">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Jenis Reward</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center d-none d-md-table-cell">Tanggal</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($pengajuan as $p): ?>
                                    <tr>
                                        <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= html_escape($p->reward_nama) ?></div>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill">
                                                +<?= number_format($p->reward_point) ?> poin
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;"
                                                title="<?= html_escape($p->deskripsi_prestasi) ?>">
                                                <?= html_escape($p->deskripsi_prestasi) ?>
                                            </div>
                                        </td>
                                        <td class="text-center d-none d-md-table-cell">
                                            <small class="text-muted"><?= date('d M Y', strtotime($p->tanggal_prestasi)) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($p->status == 'pending'): ?>
                                                <span class="badge bg-warning text-dark border border-warning border-opacity-25">
                                                    <i class="bi bi-clock me-1"></i>Menunggu
                                                </span>
                                            <?php elseif ($p->status == 'approved'): ?>
                                                <span class="badge bg-success border border-success border-opacity-25">
                                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger border border-danger border-opacity-25">
                                                    <i class="bi bi-x-circle me-1"></i>Ditolak
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('reward/detail_pengajuan/' . $p->id) ?>"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="text-center py-5 px-3">
                            <i class="bi bi-inbox text-muted display-1 opacity-25"></i>
                            <p class="text-muted mt-3 mb-0 fw-bold">Belum ada pengajuan reward</p>
                            <small class="text-muted">Silakan ajukan reward baru pada formulir di samping.</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#reward_id').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Pilih Jenis Reward --',
            width: '100%'
        });
    });

    // Validasi tanggal tidak boleh lebih dari hari ini
    document.getElementById('tanggal_prestasi').addEventListener('change', function () {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedDate > today) {
            Swal.fire({
                icon: 'warning',
                title: 'Tanggal Invalid',
                text: 'Tanggal prestasi tidak boleh lebih dari hari ini!',
                confirmButtonColor: '#3b82f6'
            });
            this.value = '';
        }
    });
</script>