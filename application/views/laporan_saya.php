<body>
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Laporan Saya</h2>
    <a href="<?= base_url('profile') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>

  <div class="card card-body mb-4">
    <form action="<?= base_url('profile/laporan_saya') ?>" method="get" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start" class="form-control" value="<?= htmlspecialchars($start) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="end" class="form-control" value="<?= htmlspecialchars($end) ?>">
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-funnel-fill"></i> Terapkan</button>
      </div>
    </form>
  </div>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header">Reward</div>
        <div class="card-body table-responsive">
          <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr><th>Tanggal</th><th>Reward</th><th>Poin</th></tr>
            </thead>
            <tbody>
            <?php if (!empty($reward_rows)): foreach ($reward_rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r->reward_tgl ?? '') ?></td>
                <td><?= htmlspecialchars($r->reward_nama ?? '') ?></td>
                <td class="fw-bold"><?= htmlspecialchars($r->reward_point ?? '') ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="3" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header">Pelanggaran</div>
        <div class="card-body table-responsive">
          <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr><th>Tanggal</th><th>Pelanggaran</th><th>Poin</th></tr>
            </thead>
            <tbody>
            <?php if (!empty($pelanggaran_rows)): foreach ($pelanggaran_rows as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p->pelanggaran_tgl ?? '') ?></td>
                <td><?= htmlspecialchars($p->pelanggaran_nama ?? '') ?></td>
                <td class="fw-bold"><?= htmlspecialchars($p->pelanggaran_point ?? '') ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="3" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header">Izin</div>
        <div class="card-body table-responsive">
          <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr><th>Tanggal</th><th>Keterangan</th><th>Alasan</th></tr>
            </thead>
            <tbody>
            <?php if (!empty($izin_rows)): foreach ($izin_rows as $i): ?>
              <tr>
                <td><?= htmlspecialchars(($i->tanggal_absen ?? $i->waktu_absen) ?? '') ?></td>
                <td><?= htmlspecialchars($i->keterangan_absen ?? '') ?></td>
                <td><?= htmlspecialchars($i->alasan ?? '') ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="3" class="text-center">Tidak ada data</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

