<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Detail Reward Siswa</h2>
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($siswa): ?>
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="mb-0">Informasi Siswa</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 text-center">
                    <img src="<?= base_url('assets/foto_siswa/' . $siswa->foto) ?>" alt="Foto Siswa" class="img-thumbnail" width="150">
                </div>
                <div class="col-md-10">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150px">NIM</th>
                            <td>: <?= $siswa->nim ?></td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>: <?= $siswa->nama ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>: <?= $siswa->rombel ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Daftar Reward</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Reward</th>
                            <th>Poin</th>
                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($reward)): ?>
                            <?php $no = 1; foreach ($reward as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($row->reward_tgl)) ?></td>
                                    <td><?= $row->reward_nama ?></td>
                                    <td class="text-center"><?= $row->reward_point ?></td>
                                    <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                    <td class="text-center">
                                        <a href="<?= base_url('reward/hapus_reward_siswa/' . $row->id . '/' . $siswa->nim . '?tanggal=' . $tanggal) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus reward ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= ($this->session->userdata('level') == 'administrator') ? '5' : '4'; ?>" class="text-center text-danger">Tidak ada data reward ditemukan untuk siswa ini pada tahun <?= $tanggal ?>.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>