<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark"><?= $title ?></h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Opsi Baru</h3>
                        </div>
                        <div class="card-body">
                            <form action="<?= site_url('pemetaan_admin/simpan_opsi') ?>" method="post">
                                <div class="form-group mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="mapel">Minat Mata Pelajaran</option>
                                        <option value="citacita">Minat Cita-cita</option>
                                        <option value="kuliah">Minat Perguruan Tinggi</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Nama Opsi</label>
                                    <input type="text" name="nama_opsi" class="form-control" placeholder="Contoh: Matematika" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Simpan Opsi</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Opsi Kuesioner</h3>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Kategori</th>
                                        <th>Nama Opsi</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; foreach($opsi as $o): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <?php
                                            if ($o->kategori == 'mapel') echo '<span class="badge bg-info">Mapel</span>';
                                            elseif ($o->kategori == 'citacita') echo '<span class="badge bg-warning text-dark">Cita-cita</span>';
                                            else echo '<span class="badge bg-success">Perguruan Tinggi</span>';
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($o->nama_opsi) ?></td>
                                        <td>
                                            <a href="<?= site_url('pemetaan_admin/hapus_opsi/'.$o->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus opsi ini?');"><i class="bi bi-trash"></i> Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
