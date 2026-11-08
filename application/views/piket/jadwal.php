<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pengaturan Jadwal Piket Harian</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title text-white">Jadwal 6 Guru Piket per Hari</h3>
                </div>
                <form action="<?= base_url('piket/simpan_jadwal') ?>" method="POST">
                    <div class="card-body">
                        <div class="row">
                            <?php 
                            $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                            foreach($hari_list as $hari): 
                                $jadwal_hari_ini = isset($jadwal_piket[$hari]) ? $jadwal_piket[$hari] : [];
                            ?>
                            <div class="col mb-4">
                                <div class="card shadow-sm h-100">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-event me-2"></i> <?= $hari ?></h5>
                                    </div>
                                    <div class="card-body">
                                        <?php for($i=0; $i<6; $i++): 
                                            $selected_guru = isset($jadwal_hari_ini[$i]) ? $jadwal_hari_ini[$i]->guru_id : '';
                                        ?>
                                        <div class="form-group mb-2">
                                            <label class="small text-muted">Guru Piket <?= $i+1 ?></label>
                                            <select name="<?= strtolower($hari) ?>[]" class="form-control select2">
                                                <option value="">-- Pilih Guru --</option>
                                                <?php foreach($guru as $g): ?>
                                                    <option value="<?= $g->guru_id ?>" <?= ($selected_guru == $g->guru_id) ? 'selected' : '' ?>>
                                                        <?= $g->guru_namalengkap ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Semua Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if($.fn.select2) {
        $('.select2').select2({
            width: '100%'
        });
    }
});
</script>
