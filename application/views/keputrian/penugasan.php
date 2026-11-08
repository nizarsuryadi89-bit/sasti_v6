<div class="container-fluid py-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= base_url('absensi_keputrian') ?>" class="btn btn-light rounded-pill shadow-sm fw-bold text-dark">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-person-workspace me-2" style="color: #ec4899;"></i> Penugasan Guru Keputrian</h4>
            <p class="text-muted mb-0">Atur guru yang bertugas mengawasi Keputrian di masing-masing kelas (Khusus Hari Jumat).</p>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('absensi_keputrian/simpan_penugasan') ?>" method="post">
        <input type="hidden" name="mapel_id" value="<?= $mapel_id ?>">
        
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3" style="width: 250px;">Kelas</th>
                            <?php foreach($hari_valid as $h): ?>
                                <th class="py-3 text-center" style="background-color: rgba(236, 72, 153, 0.1); color: #ec4899; min-width: 150px;"><?= ucwords($h) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rombel as $r): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($r->rombel_nama) ?></td>
                            <?php foreach($hari_valid as $h): ?>
                            <td class="p-2">
                                <?php 
                                    $val_h = isset($jadwal_keputrian[$r->rombel_id][$h]) ? $jadwal_keputrian[$r->rombel_id][$h] : '';
                                ?>
                                <select name="guru[<?= $r->rombel_id ?>][<?= str_replace(' ', '_', $h) ?>]" class="form-select form-select-sm rounded-3">
                                    <option value="">-- Pilih Guru --</option>
                                    <?php foreach($guru as $g): ?>
                                        <option value="<?= $g->guru_id ?>" <?= $val_h == $g->guru_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($g->nama) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white p-4 text-end">
                <button type="submit" class="btn rounded-pill px-5 fw-bold shadow-sm" style="background-color: #ec4899; color: white;">
                    <i class="bi bi-save me-2"></i> Simpan Penugasan
                </button>
            </div>
        </div>
    </form>
</div>
