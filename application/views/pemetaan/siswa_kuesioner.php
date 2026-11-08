<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0 text-center fw-bold text-primary"><?= $title ?></h1>
                    <p class="text-center text-muted mt-2">Silakan isi kuesioner berikut sesuai dengan minat dan keadaan diri Anda yang sebenarnya.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card p-card border-0 shadow-sm">
                        <form action="<?= site_url('pemetaan/simpan_kuesioner') ?>" method="post">
                            <div class="card-body p-4">
                                
                                <!-- Pertanyaan 1 -->
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">1. Mata pelajaran apa saja yang paling Anda minati di sekolah?</h5>
                                    <p class="small text-muted mb-2">(Pilih minimal 1, maksimal 4 mata pelajaran)</p>
                                    <div class="row">
                                        <?php foreach ($opsi_mapel as $m): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="mapel[]" value="<?= $m->nama_opsi ?>" id="m_<?= $m->id ?>">
                                                <label class="form-check-label" for="m_<?= $m->id ?>">
                                                    <?= htmlspecialchars($m->nama_opsi) ?>
                                                </label>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <hr class="opacity-25 my-4">

                                <!-- Pertanyaan 2 -->
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">2. Apa cita-cita / profesi yang paling ingin Anda capai di masa depan?</h5>
                                    <div class="row">
                                        <?php foreach ($opsi_citacita as $c): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="citacita" value="<?= $c->nama_opsi ?>" id="c_<?= $c->id ?>" required>
                                                <label class="form-check-label" for="c_<?= $c->id ?>">
                                                    <?= htmlspecialchars($c->nama_opsi) ?>
                                                </label>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <hr class="opacity-25 my-4">

                                <!-- Pertanyaan 3 -->
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">3. Rencana Pendidikan Lanjutan (Kuliah/Karir)?</h5>
                                    <select name="kuliah" id="select_kuliah" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih Rencana Utama --</option>
                                        <option value="Melanjutkan Kuliah">Melanjutkan Kuliah</option>
                                        <option value="Bekerja">Bekerja</option>
                                    </select>
                                </div>

                                <hr class="opacity-25 my-4" id="hr_jurusan" style="display:none;">

                                <!-- Pertanyaan 4 (Muncul jika Kuliah) -->
                                <div class="mb-4" id="div_jurusan" style="display:none;">
                                    <h5 class="fw-bold mb-3">4. Jurusan yang diminati apabila akan melanjutkan kuliah?</h5>
                                    <select name="jurusan_kuliah" class="form-select form-select-lg">
                                        <option value="">-- Pilih Jurusan yang Diminati --</option>
                                        <option value="Teknik">Teknik</option>
                                        <option value="Kedokteran">Kedokteran</option>
                                        <option value="Farmasi">Farmasi</option>
                                        <option value="Hukum">Hukum</option>
                                        <option value="Sosial">Sosial</option>
                                        <option value="Keguruan">Keguruan</option>
                                        <option value="Sains">Sains</option>
                                        <option value="Seni">Seni</option>
                                        <option value="Informatika">Informatika</option>
                                    </select>
                                </div>

                                <hr class="opacity-25 my-4">

                                <!-- Pertanyaan 5 -->
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">5. Apakah anda masuk peringkat 10 besar di kelas di SMP asal?</h5>
                                    <select name="peringkat_smp" class="form-select form-select-lg" required>
                                        <option value="">-- Pilih Jawaban --</option>
                                        <option value="Ya">Ya</option>
                                        <option value="Tidak">Tidak</option>
                                        <option value="Tidak Tahu">Tidak Tahu</option>
                                    </select>
                                </div>

                                <div class="alert alert-info border-0 mt-4 mb-0">
                                    <i class="bi bi-info-circle-fill me-2"></i> 
                                    Pastikan pilihan Anda sudah sesuai dengan minat dan keadaan yang sebenarnya. Data ini akan digunakan untuk pemetaan peminatan Anda.
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 p-4 text-end">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold" onclick="return confirm('Apakah Anda yakin jawaban sudah benar?')">Simpan Kuesioner <i class="bi bi-check-circle ms-2"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<style>
.form-check-input:checked {
    background-color: var(--p-primary);
    border-color: var(--p-primary);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapelCheckboxes = document.querySelectorAll('input[name="mapel[]"]');
    
    mapelCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('input[name="mapel[]"]:checked').length;
            
            if (checkedCount > 4) {
                this.checked = false; // Uncheck it
                alert('Anda hanya bisa memilih maksimal 4 mata pelajaran.');
            }
        });
    });

    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const checkedCount = document.querySelectorAll('input[name="mapel[]"]:checked').length;
        if (checkedCount < 1) {
            e.preventDefault();
            alert('Silakan pilih minimal 1 mata pelajaran.');
            return false;
        }
    });

    const selectKuliah = document.getElementById('select_kuliah');
    const divJurusan = document.getElementById('div_jurusan');
    const hrJurusan = document.getElementById('hr_jurusan');
    const inputJurusan = document.querySelector('select[name="jurusan_kuliah"]');

    selectKuliah.addEventListener('change', function() {
        if (this.value === 'Melanjutkan Kuliah') {
            divJurusan.style.display = 'block';
            hrJurusan.style.display = 'block';
            inputJurusan.setAttribute('required', 'required');
        } else {
            divJurusan.style.display = 'none';
            hrJurusan.style.display = 'none';
            inputJurusan.removeAttribute('required');
            inputJurusan.value = '';
        }
    });
});
</script>
