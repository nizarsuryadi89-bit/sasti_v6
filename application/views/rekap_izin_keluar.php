<div class="container-fluid container-modern mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card card-modern shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-journal-text me-2"></i>Rekap Data Izin Keluar
                    </h5>
                    <!-- Optional: Add button to print summary if needed -->
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form action="" method="get" class="row g-3 mb-4 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter me-1"></i>Filter
                            </button>
                        </div>
                    </form>

                    <hr class="text-muted opacity-25">

                    <!-- Table -->
                    <div class="table-responsive">
                        <table id="tableRekap" class="table table-hover table-bordered table-modern w-100 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th class="text-center" width="12%">Tanggal</th>
                                    <th width="25%">Siswa</th>
                                    <th class="text-center" width="10%">Kelas</th>
                                    <th class="text-center" width="10%">Keluar</th>
                                    <th class="text-center" width="10%">Kembali</th>
                                    <th class="text-center" width="10%">Status</th>
                                    <th class="text-center" width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($izin_keluar)): ?>
                                    <?php foreach ($izin_keluar as $i => $row): ?>
                                        <tr>
                                            <td class="text-center">
                                                <?= $i + 1 ?>
                                            </td>
                                            <td class="text-center">
                                                <?= date('d/m/Y', strtotime($row->tanggal)) ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">
                                                    <?= $row->nama ?>
                                                </div>
                                                <div class="small text-muted">
                                                    <?= $row->nim ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?= $row->kelas ?>
                                            </td>
                                            <td class="text-center font-monospace">
                                                <?= substr($row->jam_keluar, 0, 5) ?>
                                            </td>
                                            <td class="text-center font-monospace">
                                                <?= $row->jam_kembali ? substr($row->jam_kembali, 0, 5) : '-' ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($row->status == '1'): ?>
                                                    <span
                                                        class="badge bg-success bg-opacity-10 text-success border border-success px-2 rounded-pill">Kembali</span>
                                                <?php else: ?>
                                                    <span
                                                        class="badge bg-warning bg-opacity-10 text-warning border border-warning px-2 rounded-pill">Keluar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="<?= base_url('absensi/cetak_struk_izin/' . $row->id) ?>"
                                                        target="_blank" class="btn btn-sm btn-outline-dark" title="Cetak Struk">
                                                        <i class="bi bi-receipt"></i>
                                                    </a>
                                                    <a href="<?= base_url('absensi/print_izin_keluar?tanggal=' . $row->tanggal) ?>"
                                                        target="_blank" class="btn btn-sm btn-outline-secondary"
                                                        title="Cetak Laporan Tanggal Ini">
                                                        <i class="bi bi-printer"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#tableRekap').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
            },
            ordering: false // Disable initial sorting since we sort in SQL
        });
    });
</script>