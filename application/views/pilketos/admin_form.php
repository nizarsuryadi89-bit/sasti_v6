<div class="pengguna-body">
    <?php
    $this->load->view('components/header', [
        'title' => isset($candidate) ? 'Edit Calon Ketua OSIS' : 'Tambah Calon Baru',
        'subtitle' => isset($candidate) ? 'Perbarui informasi calon ketua OSIS' : 'Tambahkan calon baru untuk pemilihan ketua OSIS'
    ]);
    ?>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-lg">
        <div class="card-header bg-gradient-primary text-white py-3">
          <h5 class="mb-0">
            <i class="bi bi-form-text me-2"></i>
            <?= isset($candidate) ? 'Form Edit Calon' : 'Form Tambah Calon' ?>
          </h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= isset($candidate) ? base_url('pilketos/update/'.$candidate->id) : base_url('pilketos/store') ?>" 
                method="post" enctype="multipart/form-data" id="candidateForm">
            
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-bold">
                    <i class="bi bi-hash text-primary me-2"></i>
                    Nomor Urut <span class="text-danger">*</span>
                  </label>
                  <input type="number" class="form-control form-control-lg" 
                         name="no_urut" 
                         value="<?= isset($candidate) ? (int)$candidate->no_urut : '' ?>" 
                         min="1" max="99" required
                         placeholder="Masukkan nomor urut">
                  <div class="form-text">Nomor urut untuk urutan tampilan calon</div>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-bold">
                    <i class="bi bi-person text-primary me-2"></i>
                    Nama Lengkap <span class="text-danger">*</span>
                  </label>
                  <select class="form-select form-select-lg select2" name="nama" required>
                    <option value="" disabled <?= !isset($candidate) ? 'selected' : '' ?>>Pilih Nama Calon</option>
                    <?php if (isset($siswa)): ?>
                        <?php foreach ($siswa as $s): ?>
                            <?php $selected = (isset($candidate) && $candidate->nama == $s->nama) ? 'selected' : ''; ?>
                            <option value="<?= htmlspecialchars($s->nama) ?>" <?= $selected ?>>
                                <?= htmlspecialchars($s->nama) ?> - <?= htmlspecialchars($s->rombel_nama) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                  <div class="form-text">Nama lengkap calon ketua OSIS diambil dari data siswa aktif</div>
                </div>
              </div>
            </div>
            
            <div class="mb-4">
              <label class="form-label fw-bold">
                <i class="bi bi-chat-quote text-primary me-2"></i>
                Slogan/Visi <span class="text-danger">*</span>
              </label>
              <textarea class="form-control form-control-lg" 
                        name="slogan" 
                        rows="4" 
                        required minlength="10" maxlength="500"
                        placeholder="Masukkan slogan atau visi calon ketua OSIS"><?= isset($candidate) ? htmlspecialchars($candidate->slogan) : '' ?></textarea>
              <div class="form-text">Slogan atau visi yang menarik dan inspiratif (minimal 10 karakter)</div>
            </div>
            
            <?php if (isset($candidate) && !empty($candidate->foto)): ?>
            <div class="mb-4">
              <label class="form-label fw-bold">
                <i class="bi bi-image text-primary me-2"></i>
                Foto Saat Ini
              </label>
              <div>
                <img src="<?= base_url('assets/pilketos/'.$candidate->foto) ?>" 
                     alt="Foto <?= htmlspecialchars($candidate->nama) ?>" 
                     class="img-thumbnail" 
                     style="max-width: 150px; max-height: 150px;">
                <div class="form-text mt-2">Foto diambil otomatis dari data siswa. Jika nama diubah, foto akan diperbarui secara otomatis.</div>
              </div>
            </div>
            <?php else: ?>
            <div class="mb-4">
                <div class="alert alert-info border-0 shadow-sm py-2 px-3 d-inline-flex align-items-center mb-0">
                    <i class="bi bi-info-circle-fill text-info me-2 fs-5"></i>
                    <span>Foto calon akan diambil secara otomatis dari data siswa.</span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="d-flex gap-3 justify-content-end">
              <a href="<?= base_url('pilketos/admin') ?>" class="btn btn-secondary btn-lg px-4 py-2">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali
              </a>
              <button class="btn btn-primary btn-lg px-4 py-2" type="submit" id="submitBtn">
                <i class="bi bi-check-circle me-2"></i>
                <?= isset($candidate) ? 'Update Calon' : 'Simpan Calon' ?>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- CSS untuk Styling -->
<style>
.bg-gradient-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.form-control-lg {
  border-radius: 10px;
  border: 2px solid #e9ecef;
  transition: all 0.3s ease;
}

.form-control-lg:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-lg {
  border-radius: 10px;
  transition: all 0.3s ease;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.card {
  border-radius: 20px;
  overflow: hidden;
}

.form-label {
  color: #495057;
  margin-bottom: 0.5rem;
}

.form-text {
  color: #6c757d;
  font-size: 0.875rem;
}
</style>

<!-- JavaScript untuk Interaktivitas -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('candidateForm');
  const submitBtn = document.getElementById('submitBtn');

  // Inisialisasi Select2 jika tersedia
  if (typeof jQuery !== 'undefined' && $.fn.select2) {
      $('.select2').select2({
          theme: 'bootstrap-5',
          width: '100%'
      });
  }

  // Form validation
  form.addEventListener('submit', function(e) {
    const noUrut = form.querySelector('input[name="no_urut"]').value;
    const namaSelect = form.querySelector('select[name="nama"]');
    const nama = namaSelect ? namaSelect.value : '';
    const slogan = form.querySelector('textarea[name="slogan"]').value;
    
    if (!noUrut || !nama || !slogan) {
      e.preventDefault();
      alert('Semua field wajib diisi!');
      return;
    }
    
    if (nama.length < 3) {
      e.preventDefault();
      alert('Nama minimal 3 karakter!');
      return;
    }
    
    if (slogan.length < 10) {
      e.preventDefault();
      alert('Slogan minimal 10 karakter!');
      return;
    }
    
    // Disable submit button untuk mencegah double submit
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
  });
  
  // Auto-resize textarea
  const sloganTextarea = form.querySelector('textarea[name="slogan"]');
  sloganTextarea.addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = Math.min(this.scrollHeight, 200) + 'px';
  });
});
</script>

