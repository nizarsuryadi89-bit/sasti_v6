<div class="container-fluid mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">Portofolio & Informasi Siswa</h4>
            <p class="text-muted">Kelas Perwalian: <strong><?= $rombel->rombel_nama ?></strong></p>
        </div>
    </div>

    <div class="card p-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle" id="tablePortofolio">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>NIS / NISN</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($siswa as $s): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="text-muted small"><?= $s->nim ?></span><br>
                                    <span class="text-muted small"><?= $s->nisn ?></span>
                                </td>
                                <td><strong class="text-dark"><?= $s->nama ?></strong></td>
                                <td><?= strtoupper($s->jenis_kelamin) ?></td>
                                <td>
                                    <a href="<?= base_url('siswa/detail/' . $s->nim) ?>" class="btn btn-sm btn-secondary rounded-pill px-3">
                                        <i class="bi bi-folder2-open me-1"></i> Buka Portofolio
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tablePortofolio').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
