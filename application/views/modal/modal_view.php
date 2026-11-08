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
    </table>
</div>
