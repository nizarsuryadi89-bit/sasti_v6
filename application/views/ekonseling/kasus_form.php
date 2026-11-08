<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-4 text-center">
                    <h4 class="fw-bold mb-0">Input Kasus Siswa Baru</h4>
                    <p class="text-muted small">Lengkapi detail kasus untuk memulai proses konseling.</p>
                </div>
                <div class="card-body p-4">
                    <?php 
                        $pre_nim = $this->input->get('nim');
                        $pre_summary = $this->input->get('summary');
                    ?>
                    <form action="<?= base_url('ekonseling/simpan_kasus') ?>" method="post">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Siswa</label>
                            <select name="nim" class="form-select select2" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php foreach($siswa as $s): ?>
                                    <option value="<?= $s->nim ?>" <?= $pre_nim == $s->nim ? 'selected' : '' ?>><?= $s->nim ?> - <?= $s->nama ?> (<?= $s->rombel_nama ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Kasus</label>
                            <input type="text" name="judul_kasus" class="form-control" placeholder="Contoh: Perkelahian di Kantin" value="<?= $pre_nim ? 'Akumulasi Poin Pelanggaran' : '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori Kasus</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Ringan">Ringan</option>
                                <option value="Sedang" <?= $pre_nim ? 'selected' : '' ?>>Sedang</option>
                                <option value="Berat">Berat</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Deskripsi Kasus</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail kejadian..."><?= $pre_summary ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                                <i class="bi bi-save me-2"></i> Simpan & Mulai Timeline
                            </button>
                            <a href="<?= base_url('ekonseling/kasus') ?>" class="btn btn-light rounded-pill fw-bold">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5'
    });
});
</script>
