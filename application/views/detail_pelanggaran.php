<div class="container mt-5">
    <h2 class="mb-4"><i class="bi bi-person-circle"></i> Profil Siswa</h2>
    <?php if (!empty($siswa)): ?>
        <div class="card mb-4">
            <div class="card-body d-flex align-items-center">
                <div class="me-4">
                    <?php
                    if ($siswa['jenis_kelamin']=='l'){
                        $siswa['jenis_kelamin'] = 'Laki-laki';
                    } else {
                        $siswa['jenis_kelamin'] = 'Perempuan';
                    }
                    $foto = !empty($siswa['foto']) ? $siswa['foto'] : 'default.jpg';
                    $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                    if (!file_exists($foto_path) || empty($siswa['foto'])) {
                        $foto = 'default.jpg';
                    }
                    ?>
                    <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" alt="Foto Profil" class="img-thumbnail" style="width:150px; object-fit:cover;">
                </div>
                <div>
                    <h4><?= htmlspecialchars($siswa['nama']) ?></h4>
                    <hr>
                    <p><strong>NIM:</strong> <?= htmlspecialchars($siswa['nim']) ?></p>
                    <p><strong>Kelas:</strong> <?= htmlspecialchars($siswa['rombel_nama']) ?></p>
                    <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($siswa['jenis_kelamin']) ?></p>
                    <p><strong>Tempat, Tanggal Lahir:</strong> <?= htmlspecialchars($siswa['tempat_lahir']) ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars($siswa['alamat_lengkap']) ?></p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Data profil tidak ditemukan.</div>
    <?php endif; ?>
</div>
<div class="container mt-5">
    <h2 class="mb-4"><i class="bi bi-exclamation-circle"></i> Pelanggaran Saya</h2>
    <div class="card mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pelanggaran</th>
                            <th>Pelanggaran</th>
                            <th>Point</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pelanggaran)): ?>
                            <?php $no = 1; $total = 0; foreach ($pelanggaran as $row): $total += $row['pelanggaran_point']; ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= date('d M Y', strtotime($row['pelanggaran_tgl'])) ?></td>
                                    <td><?= htmlspecialchars($row['pelanggaran_nama']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['pelanggaran_point']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                                    <td class="text-center"><strong><?= $total ?></strong></td>
                                </tr>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-danger">Tidak ada data pelanggaran ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
