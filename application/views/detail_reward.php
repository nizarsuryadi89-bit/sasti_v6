<div class="container mt-5">
    <h2 class="mb-4"><i class="bi bi-person-circle"></i> Profil Siswa</h2>
    <?php if (!empty($siswa)): ?>
        <div class="card mb-4">
            <div class="card-body d-flex flex-column flex-md-row align-items-center">
                <div class="me-0 me-md-4 mb-3 mb-md-0 text-center">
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
                <div class="w-100">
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
    <div class="card mb-4">
        <div class="card-body">
            <h2 class="mb-4"><i class="bi bi-award"></i> Reward Saya </h2>
            <div class="table-responsive" style="overflow-x:auto;">
                <table class="table table-bordered table-striped mb-0 small">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Reward</th>
                            <th>Reward</th>
                            <th>Point</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($reward)): ?>
                            <?php $no = 1; $total = 0; foreach ($reward as $row): $total += $row->reward_point; ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= date('d M Y', strtotime($row->reward_tgl)) ?></td>
                                    <td><?= htmlspecialchars($row->reward_nama) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row->reward_point) ?></td>
                                </tr>
                            <?php endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                                    <td class="text-center"><strong><?= $total ?></strong></td>
                                </tr>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-danger">Tidak ada data reward ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
