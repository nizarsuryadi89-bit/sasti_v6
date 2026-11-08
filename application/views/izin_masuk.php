
<div class="container mt-5">
    <!-- <h2 class="mb-4  text-center">Cek Kesiangan Siswa</h2> -->
    <?php if (isset($hasil_rfid)): ?>
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <div class="card shadow border-success">
                    <div class="card-body text-center">
                        <h4 class="mb-2 text-success"><i class="bi bi-person-check"></i> Hasil Cek Kartu Siswa RFID</h4>
                        <p class="mb-3 text-muted">Berikut adalah hasil cek kartu RFID siswa.</p>
                            <div class="alert text-start mt-4 alert-success">
                            
                                Nama:               <?= htmlspecialchars($hasil_rfid['nama']); ?><br>
                                Kelas:              <?= htmlspecialchars($hasil_rfid['rombel_nama']); ?><br>
                                <!-- Jam Masuk:          <?= htmlspecialchars($hasil_rfid['jam_masuk']); ?><br>
                                Batas Jam Masuk:    <?= htmlspecialchars($hasil_rfid['batas_jam']); ?> -->
                            </div>
                            <form action="<?= site_url('surat/action_izin_masuk') ?>" method="post">
                                <input type="hidden" name="nim" value="<?= htmlspecialchars($hasil_rfid['nim']); ?>">
                                <button type="submit" class="btn btn-warning mt-2">Buat Surat Izin Masuk Karena Kesiangan</button>
                            </form>
                            
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (isset($hasil)): ?>
            <div class="alert mt-4 <?= $hasil['kesiangan'] ? 'alert-danger' : 'alert-success'; ?>">
                <strong><?= $hasil['kesiangan'] ? 'Kesiangan' : 'Tepat Waktu'; ?></strong><br>
                Jam Masuk: <?= htmlspecialchars($hasil['jam_masuk']); ?><br>
                Batas Jam Masuk: <?= htmlspecialchars($hasil['batas_jam']); ?>
            </div>
            <?php endif; ?>
        </div>
          <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <div class="card shadow border-success">
                    <div class="card-body text-center">
                        <h4 class="mb-2 text-success"><i class="bi bi-person-check"></i> Buat Surat Izin Keluar / Masuk</h4>
                        <form action="<?= site_url('surat/action_izin_keluar') ?>" method="post">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nama_siswa" value="<?= isset($hasil_rfid['nama']) ? htmlspecialchars($hasil_rfid['nama']) : ''; ?>" readonly>
                                <input type="hidden" class="form-control" name="nim" value="<?= isset($hasil_rfid['nim']) ? htmlspecialchars($hasil_rfid['nim']) : ''; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="" value="<?= isset($hasil_rfid['rombel_nama']) ? htmlspecialchars($hasil_rfid['rombel_nama']) : ''; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <input type="hidden" class="form-control" name="tanggal_izin" value="<?= date('Y-m-d'); ?>" readonly>
                                <input type="hidden" class="form-control" name="waktu_absen" value="<?= date('Y-m-d H:i:s'); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <select name="keterangan_absen" id="keterangan_absen" class="form-control" required>
                                    <option value="">-- Pilih Alasan --</option>
                                    <option value="s">Sakit</option>
                                    <option value="i">Izin</option>
                                    <option value="a">Alfa</option>
                                    <option value="d">Dispensasi</option>
                                    <option value="k">Kesiangan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" name="alasan" rows="2" placeholder="Keterangan tambahan..." required></textarea> 
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Buat Surat Izin</button>
                        </form>
                    </div>  
                <div>
            </div>
        </div>
    </div>
</div>              

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        width: '100%',
        placeholder: '-- Pilih Siswa --',
        allowClear: true
    });
});

document.getElementById('rfid').focus();
</script>
</body>
</html>