<div class="pengguna-body">
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('pilketos/setting') ?>" class="btn btn-light rounded-pill border-0 shadow-sm px-4 fw-bold me-2">
        <i class="bi bi-clock-history text-warning me-2"></i> Pengaturan Waktu
    </a>
    <a href="<?= base_url('pilketos/create') ?>" class="btn btn-primary rounded-pill border-0 shadow-sm px-4 fw-bold">
        <i class="bi bi-plus-lg text-white me-2"></i> Tambah Calon
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Kelola Calon Ketua OSIS',
        'subtitle' => 'Administrasi dan pengelolaan data calon ketua OSIS',
        'actions' => $header_actions
    ]);
    ?>

  <!-- Statistik Dashboard -->
  <div class="row mb-4">
    <div class="col-md-3 mb-3">
      <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body text-center text-white p-3">
          <i class="bi bi-people-fill fs-1 mb-2"></i>
          <h4 class="mb-1"><?= count($candidates ?? []) ?></h4>
          <p class="mb-0 small">Total Calon</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
        <div class="card-body text-center text-white p-3">
          <i class="bi bi-check-circle-fill fs-1 mb-2"></i>
          <h4 class="mb-1"><?= !empty($setting) && (int)$setting->is_active === 1 ? 'Aktif' : 'Nonaktif' ?></h4>
          <p class="mb-0 small">Status Sistem</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
        <div class="card-body text-center text-white p-3">
          <i class="bi bi-calendar-event-fill fs-1 mb-2"></i>
          <h4 class="mb-1"><?= !empty($setting) ? date('d/m/Y', strtotime($setting->start_at)) : '-' ?></h4>
          <p class="mb-0 small">Tanggal Mulai</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
        <div class="card-body text-center text-white p-3">
          <i class="bi bi-clock-fill fs-1 mb-2"></i>
          <h4 class="mb-1"><?= !empty($setting) ? date('H:i', strtotime($setting->start_at)) : '-' ?></h4>
          <p class="mb-0 small">Waktu Mulai</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Tombol Aksi -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2">
      <a class="btn btn-outline-primary btn-lg px-4 py-2 shadow-sm" href="<?= base_url('pilketos/setting') ?>">
        <i class="bi bi-gear-fill me-2"></i>
        Pengaturan Sistem
      </a>
      <a class="btn btn-success btn-lg px-4 py-2 shadow-sm" href="<?= base_url('pilketos/create') ?>">
        <i class="bi bi-plus-circle-fill me-2"></i>
        Tambah Calon Baru
      </a>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-info btn-lg px-4 py-2 shadow-sm" href="<?= base_url('pilketos/hasil') ?>">
        <i class="bi bi-bar-chart-fill me-2"></i>
        Lihat Hasil
      </a>
      <a class="btn btn-warning btn-lg px-4 py-2 shadow-sm" href="<?= base_url('home') ?>">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali
      </a>
    </div>
  </div>

  <!-- Statistik Pemilih -->
  <div class="row mb-4">
    <!-- Statistik Guru -->
    <div class="col-md-4 mb-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-info text-white py-3">
          <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Statistik Guru</h5>
        </div>
        <div class="card-body">
          <?php if(isset($voter_stats['guru'])): ?>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fs-5 text-muted">Total Guru:</span>
            <span class="fs-4 fw-bold"><?= $voter_stats['guru']['total'] ?></span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fs-5 text-muted">Sudah Memilih:</span>
            <span class="fs-4 fw-bold text-success"><?= $voter_stats['guru']['voted'] ?></span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fs-5 text-muted">Belum Memilih:</span>
            <span class="fs-4 fw-bold text-danger"><?= $voter_stats['guru']['total'] - $voter_stats['guru']['voted'] ?></span>
          </div>
          <div class="progress mt-4" style="height: 10px;">
            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $voter_stats['guru']['percentage'] ?>%" aria-valuenow="<?= $voter_stats['guru']['percentage'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="text-center mt-2 small text-muted"><?= $voter_stats['guru']['percentage'] ?>% Partisipasi</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <!-- Statistik Siswa Per Kelas -->
    <div class="col-md-8 mb-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Statistik Pemilih Siswa Per Kelas</h5>
          <a href="<?= base_url('pilketos/laporan_pemilih') ?>" class="btn btn-sm btn-light rounded-pill fw-bold">
            <i class="bi bi-graph-up me-1"></i> Lihat Laporan Lengkap (T.A Aktif)
          </a>
        </div>
        <div class="card-body p-0" style="max-height: 300px; overflow-y: auto;">
          <table class="table table-hover table-striped mb-0">
            <thead class="table-light sticky-top">
              <tr>
                <th class="py-3 px-4">Kelas</th>
                <th class="text-center py-3">Total Siswa</th>
                <th class="text-center py-3">Sudah Memilih</th>
                <th class="text-center py-3">Belum Memilih</th>
                <th class="text-center py-3">Partisipasi</th>
              </tr>
            </thead>
            <tbody>
              <?php if(isset($voter_stats['kelas']) && !empty($voter_stats['kelas'])): ?>
                <?php foreach($voter_stats['kelas'] as $k): 
                  $belum_memilih = $k->total_siswa - $k->sudah_memilih;
                  $partisipasi = $k->total_siswa > 0 ? round(($k->sudah_memilih / $k->total_siswa) * 100, 1) : 0;
                  $bg_color = $partisipasi == 100 ? 'bg-success' : ($partisipasi >= 50 ? 'bg-info' : 'bg-warning text-dark');
                ?>
                <tr>
                  <td class="px-4 fw-bold"><?= htmlspecialchars($k->rombel_nama ?: 'Tanpa Kelas') ?></td>
                  <td class="text-center"><?= $k->total_siswa ?></td>
                  <td class="text-center text-success fw-bold"><?= $k->sudah_memilih ?></td>
                  <td class="text-center text-danger"><?= $belum_memilih ?></td>
                  <td class="text-center">
                    <span class="badge <?= $bg_color ?>"><?= $partisipasi ?>%</span>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">Belum ada data siswa</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Calon yang Lebih Menarik -->
  <div class="card border-0 shadow-lg">
    <div class="card-header bg-gradient-primary text-white py-3">
      <div class="d-flex align-items-center">
        <i class="bi bi-list-ul fs-4 me-2"></i>
        <h5 class="mb-0">Daftar Calon Ketua OSIS</h5>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th class="text-center py-3" style="width: 80px;">
                <i class="bi bi-hash text-primary"></i>
                <br><small>No Urut</small>
              </th>
              <th class="py-3">
                <i class="bi bi-person text-primary me-2"></i>
                <small>Nama & Foto</small>
              </th>
              <th class="py-3">
                <i class="bi bi-chat-quote text-primary me-2"></i>
                <small>Slogan</small>
              </th>
              <th class="text-center py-3" style="width: 200px;">
                <i class="bi bi-tools text-primary"></i>
                <br><small>Aksi</small>
              </th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($candidates)): foreach ($candidates as $c): ?>
              <tr class="align-middle">
                <td class="text-center">
                  <div class="badge bg-primary fs-6 px-3 py-2 rounded-pill">
                    <i class="bi bi-hash me-1"></i>
                    <?= (int)$c->no_urut ?>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="position-relative me-3">
                      <?php if (!empty($c->foto)): ?>
                        <img src="<?= base_url('assets/pilketos/'.$c->foto) ?>" 
                             alt="Foto <?= htmlspecialchars($c->nama) ?>" 
                             class="rounded-circle shadow-sm" 
                             style="width: 60px; height: 60px; object-fit: cover; border: 3px solid #e9ecef;">
                        <div class="position-absolute bottom-0 end-0 bg-success rounded-circle p-1" 
                             style="width: 20px; height: 20px; border: 2px solid white;">
                          <i class="bi bi-check text-white" style="font-size: 0.7rem;"></i>
                        </div>
                      <?php else: ?>
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                             style="width: 60px; height: 60px;">
                          <i class="bi bi-person-fill text-muted fs-4"></i>
                        </div>
                      <?php endif; ?>
                    </div>
                    <div>
                      <h6 class="mb-1 fw-bold text-primary"><?= htmlspecialchars($c->nama) ?></h6>
                      <small class="text-muted">ID: <?= $c->id ?></small>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="slogan-box p-3 bg-light rounded">
                    <i class="bi bi-quote text-muted fs-5"></i>
                    <p class="mb-0 fst-italic text-dark" style="line-height: 1.4;">
                      "<?= htmlspecialchars($c->slogan) ?>"
                    </p>
                    <i class="bi bi-quote text-muted fs-5 float-end"></i>
                  </div>
                </td>
                <td class="text-center">
                  <div class="d-flex gap-2 justify-content-center">
                    <a class="btn btn-warning btn-sm px-3 py-2 shadow-sm" 
                       href="<?= base_url('pilketos/edit/'.$c->id) ?>"
                       title="Edit Calon">
                      <i class="bi bi-pencil-fill me-1"></i>
                      Edit
                    </a>
                    <a class="btn btn-danger btn-sm px-3 py-2 shadow-sm" 
                       href="<?= base_url('pilketos/delete/'.$c->id) ?>" 
                       onclick="return confirm('Yakin ingin menghapus calon <?= htmlspecialchars($c->nama) ?>?')"
                       title="Hapus Calon">
                      <i class="bi bi-trash-fill me-1"></i>
                      Hapus
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr>
                <td colspan="4" class="text-center py-5">
                  <div class="text-muted">
                    <i class="bi bi-people fs-1 mb-3 d-block"></i>
                    <h5>Belum Ada Data Calon</h5>
                    <p class="mb-3">Mulai dengan menambahkan calon ketua OSIS pertama</p>
                    <a href="<?= base_url('pilketos/create') ?>" class="btn btn-primary">
                      <i class="bi bi-plus-circle-fill me-2"></i>
                      Tambah Calon Pertama
                    </a>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Informasi Tambahan -->
  <?php if (!empty($candidates)): ?>
  <div class="row mt-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h6 class="card-title text-primary mb-3">
            <i class="bi bi-info-circle-fill me-2"></i>
            Informasi Sistem
          </h6>
          <ul class="list-unstyled mb-0">
            <li class="mb-2">
              <i class="bi bi-check-circle text-success me-2"></i>
              Total calon: <strong><?= count($candidates) ?></strong> orang
            </li>
            <li class="mb-2">
              <i class="bi bi-clock text-info me-2"></i>
              Status: <strong><?= !empty($setting) && (int)$setting->is_active === 1 ? 'Aktif' : 'Nonaktif' ?></strong>
            </li>
            <?php if (!empty($setting)): ?>
            <li class="mb-2">
              <i class="bi bi-calendar text-warning me-2"></i>
              Periode: <strong><?= date('d/m/Y H:i', strtotime($setting->start_at)) ?> - <?= date('d/m/Y H:i', strtotime($setting->end_at)) ?></strong>
            </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h6 class="card-title text-primary mb-3">
            <i class="bi bi-lightbulb-fill me-2"></i>
            Tips Pengelolaan
          </h6>
          <ul class="list-unstyled mb-0">
            <li class="mb-2">
              <i class="bi bi-arrow-right text-primary me-2"></i>
              Pastikan foto calon berkualitas baik dan sesuai
            </li>
            <li class="mb-2">
              <i class="bi bi-arrow-right text-primary me-2"></i>
              Slogan yang menarik dan inspiratif
            </li>
            <li class="mb-2">
              <i class="bi bi-arrow-right text-primary me-2"></i>
              Aktifkan sistem sebelum pemilihan dimulai
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- CSS untuk Styling -->
<style>
.bg-gradient-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.slogan-box {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  border-left: 4px solid #667eea;
  position: relative;
}

.card {
  border-radius: 15px;
  overflow: hidden;
}

.btn {
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.table th {
  border-top: none;
  font-weight: 600;
}

.table td {
  vertical-align: middle;
  border-top: 1px solid #f8f9fa;
}

.badge {
  font-weight: 600;
}

/* Hover effect untuk baris tabel */
.table tbody tr:hover {
  background-color: #f8f9fa;
  transform: scale(1.01);
  transition: all 0.2s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .display-5 {
    font-size: 2rem;
  }
  
  .btn-lg {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
  }
  
  .d-flex.gap-2 {
    flex-direction: column;
  }
  
  .d-flex.gap-2 .btn {
    margin-bottom: 0.5rem;
  }
}
</style>

