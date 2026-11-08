<form action="<?= site_url('siswa/update/' . $siswa['nim']) ?>" method="post">
    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" name="nama" value="<?= $siswa['nama'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select class="form-control" name="jenis_kelamin">
            <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" class="form-control" name="tempat_lahir" value="<?= $siswa['tempat_lahir'] ?>">
    </div>
    <div class="mb-3">
        <label for="rombel_id" class="form-label">Rombel</label>
        <select class="form-control" name="rombel_id">
            <?php foreach ($rombels as $r): ?>
                <option value="<?= $r->id ?>" <?= $siswa['rombel_id'] == $r['id'] ? 'selected' : '' ?>><?= $r['rombel_nama'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
