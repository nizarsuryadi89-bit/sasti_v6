<div class="table-responsive">
    <table class="table table-bordered">
        
        <tr>
            <th rowspan="5">
                <?php
                $foto = !empty($siswa['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $siswa['foto'])
                    ? base_url('assets/foto_siswa/' . $siswa['foto'])
                    : base_url('assets/foto_siswa/default.jpg');
                ?>

                <img width="150px" src="<?= $foto ?>" class="img img-responsive img-thumbnail">
            </th>
            <th>NIM</th>
            <td><?= $siswa['nim'] ?></td>
        </tr>
        <tr>
            <th>Nama</th>
            <td><?= $siswa['nama'] ?></td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td><?= $siswa['jenis_kelamin'] ?></td>
        </tr>
        <tr>
            <th>Tempat Lahir</th>
            <td><?= $siswa['tempat_lahir'] ?></td>
        </tr>
        <tr>
            <th>Kelas</th>
            <td><?= $siswa['rombel_nama'] ?></td>
        </tr>
        <?php if (!empty($siswa['belajarid_email'])): ?>
        <tr>
            <th>Akun Belajar.id</th>
            <td>
                <span class="badge bg-light text-primary border border-primary-subtle px-2.5 py-1 font-monospace">
                    <i class="bi bi-google me-1"></i> <?= htmlspecialchars($siswa['belajarid_email']) ?>
                </span>
                <?php if (!empty($siswa['belajarid_password'])): ?>
                    <div class="mt-1 small text-muted">
                        Password Awal: <code class="text-dark fw-bold"><?= htmlspecialchars($siswa['belajarid_password']) ?></code>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
        <?php endif; ?>
    </table>
</div>
