<div class="row g-3">
  <div class="col-md-12">
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Pelanggaran</th>
            <th>Tanggal</th>
            <th>Poin</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($point)): $no = 1; foreach ($point as $p): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $p->pelanggaran_nama ?></td>
            <td><?= date('d-m-Y', strtotime($p->pelanggaran_tgl)) ?></td>
            <td><?= $p->pelanggaran_point ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="4" class="text-center">Tidak ada data pelanggaran</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-12">
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead class="table-success">
          <tr>
            <th>#</th>
            <th>Reward</th>
            <th>Tanggal</th>
            <th>Poin</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($reward)): $no = 1; foreach ($reward as $r): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $r->reward_nama ?></td>
            <td><?= isset($r->reward_tgl) ? date('d-m-Y', strtotime($r->reward_tgl)) : '-' ?></td>
            <td><?= $r->reward_point ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="4" class="text-center">Tidak ada data reward</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>