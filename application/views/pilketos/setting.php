<div class="pengguna-body">
    <?php
    $this->load->view('components/header', [
        'title' => 'Pengaturan Sistem Pemilihan',
        'subtitle' => 'Konfigurasi waktu dan status pemilihan ketua OSIS'
    ]);
    ?>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-lg">
        <div class="card-header bg-gradient-primary text-white py-3">
          <h5 class="mb-0">
            <i class="bi bi-sliders me-2"></i>
            Konfigurasi Pemilihan
          </h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('pilketos/save_setting') ?>" method="post" id="settingForm">
            
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <!-- Status Aktif/Nonaktif -->
            <div class="mb-4">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                       <?= !empty($setting) && (int)$setting->is_active === 1 ? 'checked' : '' ?>>
                <label class="form-check-label fw-bold fs-5" for="is_active">
                  <i class="bi bi-toggle-on text-success me-2"></i>
                  Aktifkan Sistem Pemilihan
                </label>
                <div class="form-text">
                  Centang untuk mengaktifkan sistem pemilihan ketua OSIS
                </div>
              </div>
            </div>
            
            <hr class="my-4">
            
            <!-- Waktu Pemilihan -->
            <div class="mb-4">
              <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-calendar-event me-2"></i>
                Periode Waktu Pemilihan
              </h6>
              
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-bold">
                    <i class="bi bi-play-circle text-success me-2"></i>
                    Waktu Mulai <span class="text-danger">*</span>
                  </label>
                  <input type="datetime-local" class="form-control form-control-lg" 
                         name="start_at" 
                         value="<?= !empty($setting) ? str_replace(' ', 'T', $setting->start_at) : '' ?>" 
                         required
                         id="startAt">
                  <div class="form-text">Kapan pemilihan akan dibuka</div>
                </div>
                
                <div class="col-md-6">
                  <label class="form-label fw-bold">
                    <i class="bi bi-stop-circle text-danger me-2"></i>
                    Waktu Selesai <span class="text-danger">*</span>
                  </label>
                  <input type="datetime-local" class="form-control form-control-lg" 
                         name="end_at" 
                         value="<?= !empty($setting) ? str_replace(' ', 'T', $setting->end_at) : '' ?>" 
                         required
                         id="endAt">
                  <div class="form-text">Kapan pemilihan akan ditutup</div>
                </div>
              </div>
            </div>
            
            <!-- Preview Waktu -->
            <div class="mb-4" id="timePreview" style="display: none;">
              <div class="alert alert-info border-0">
                <h6 class="alert-heading">
                  <i class="bi bi-info-circle me-2"></i>
                  Informasi Periode Pemilihan
                </h6>
                <div class="row">
                  <div class="col-md-6">
                    <strong>Mulai:</strong> <span id="startPreview"></span>
                  </div>
                  <div class="col-md-6">
                    <strong>Selesai:</strong> <span id="endPreview"></span>
                  </div>
                </div>
                <div class="mt-2">
                  <strong>Durasi:</strong> <span id="durationPreview"></span>
                </div>
              </div>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="d-flex gap-3 justify-content-end">
              <a href="<?= base_url('pilketos/admin') ?>" class="btn btn-secondary btn-lg px-4 py-2">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali
              </a>
              <button class="btn btn-primary btn-lg px-4 py-2" type="submit" id="submitBtn">
                <i class="bi bi-check-circle me-2"></i>
                Simpan Pengaturan
              </button>
            </div>
          </form>
        </div>
      </div>
      
      <!-- Informasi Tambahan -->
      <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
          <h6 class="card-title text-primary mb-3">
            <i class="bi bi-lightbulb-fill me-2"></i>
            Tips Pengaturan
          </h6>
          <ul class="list-unstyled mb-0">
            <li class="mb-2">
              <i class="bi bi-check-circle text-success me-2"></i>
              Pastikan waktu selesai lebih besar dari waktu mulai
            </li>
            <li class="mb-2">
              <i class="bi bi-check-circle text-success me-2"></i>
              Berikan waktu yang cukup untuk pemilihan (minimal 1 jam)
            </li>
            <li class="mb-2">
              <i class="bi bi-check-circle text-success me-2"></i>
              Aktifkan sistem hanya saat pemilihan akan dimulai
            </li>
            <li class="mb-2">
              <i class="bi bi-check-circle text-success me-2"></i>
              Nonaktifkan sistem setelah pemilihan selesai
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Danger Zone -->
  <div class="row justify-content-center mt-4">
    <div class="col-lg-8">
      <div class="card border-danger border-2 shadow-sm">
        <div class="card-header bg-danger text-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> Zona Bahaya
            </h5>
        </div>
        <div class="card-body p-4 d-flex align-items-center justify-content-between">
            <div>
                <h6 class="fw-bold text-danger">Mulai Pemilihan Baru Tahun Ini</h6>
                <p class="text-muted mb-0 small">Menghapus semua data kandidat dan suara tahun lalu agar siap digunakan untuk pemilihan tahun ini.</p>
            </div>
            <form action="<?= base_url('pilketos/reset_data') ?>" method="post" onsubmit="return confirm('PERINGATAN KERAS: Semua data kandidat dan hasil voting tahun lalu akan DIHAPUS PERMANEN. Anda yakin ingin melanjutkan?');">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <button type="submit" class="btn btn-outline-danger fw-bold">
                    <i class="bi bi-trash-fill me-2"></i> Reset Data
                </button>
            </form>
        </div>
      </div>
    </div>
  </div>
</div>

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

.form-check-input:checked {
  background-color: #28a745;
  border-color: #28a745;
}

.form-check-input:focus {
  border-color: #28a745;
  box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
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
  const startAt = document.getElementById('startAt');
  const endAt = document.getElementById('endAt');
  const timePreview = document.getElementById('timePreview');
  const startPreview = document.getElementById('startPreview');
  const endPreview = document.getElementById('endPreview');
  const durationPreview = document.getElementById('durationPreview');
  const form = document.getElementById('settingForm');
  const submitBtn = document.getElementById('submitBtn');
  
  // Update preview waktu
  function updateTimePreview() {
    if (startAt.value && endAt.value) {
      const start = new Date(startAt.value);
      const end = new Date(endAt.value);
      
      if (start < end) {
        startPreview.textContent = start.toLocaleString('id-ID');
        endPreview.textContent = end.toLocaleString('id-ID');
        
        // Hitung durasi
        const diff = end - start;
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        
        if (hours > 0) {
          durationPreview.textContent = `${hours} jam ${minutes} menit`;
        } else {
          durationPreview.textContent = `${minutes} menit`;
        }
        
        timePreview.style.display = 'block';
      } else {
        timePreview.style.display = 'none';
      }
    } else {
      timePreview.style.display = 'none';
    }
  }
  
  // Event listeners
  startAt.addEventListener('change', updateTimePreview);
  endAt.addEventListener('change', updateTimePreview);
  
  // Set minimum date untuk end_at
  startAt.addEventListener('change', function() {
    if (this.value) {
      endAt.min = this.value;
      // Set end_at 1 jam setelah start_at jika kosong
      if (!endAt.value) {
        const startDate = new Date(this.value);
        startDate.setHours(startDate.getHours() + 1);
        endAt.value = startDate.toISOString().slice(0, 16);
        updateTimePreview();
      }
    }
  });
  
  // Form validation
  form.addEventListener('submit', function(e) {
    const start = new Date(startAt.value);
    const end = new Date(endAt.value);
    
    if (start >= end) {
      e.preventDefault();
      alert('Waktu selesai harus lebih besar dari waktu mulai!');
      return;
    }
    
    // Disable submit button untuk mencegah double submit
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
  });
  
  // Set default values jika kosong
  if (!startAt.value) {
    const now = new Date();
    now.setMinutes(now.getMinutes() + 5); // 5 menit dari sekarang
    startAt.value = now.toISOString().slice(0, 16);
  }
  
  if (!endAt.value && startAt.value) {
    const startDate = new Date(startAt.value);
    startDate.setHours(startDate.getHours() + 2); // 2 jam setelah start
    endAt.value = startDate.toISOString().slice(0, 16);
  }
  
  // Update preview saat halaman dimuat
  updateTimePreview();
});
</script>

