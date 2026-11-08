<style>
    .ppp-dash-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2.5rem 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.3);
    }
    .ppp-dash-header::before {
        content: '\F4B1'; /* bi-person-workspace */
        font-family: 'bootstrap-icons';
        position: absolute;
        right: -5%;
        bottom: -20%;
        font-size: 15rem;
        opacity: 0.1;
        transform: rotate(15deg);
    }
    .table-penugasan th {
        background-color: #f8fafc;
        color: #334155;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        vertical-align: middle;
    }
    .table-penugasan td {
        vertical-align: middle;
    }
    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
        color: #475569;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
</style>

<!-- Load Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container-fluid py-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="mb-3">
        <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-light rounded-pill shadow-sm fw-bold text-dark">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Header -->
    <div class="ppp-dash-header">
        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-md-10">
                <h1 class="fw-bold mb-2">Penugasan Jadwal PPP</h1>
                <p class="mb-0 fs-5 text-white-75">
                    Setel guru yang bertugas mengelola Pembiasaan Positif Pagi untuk masing-masing kelas.
                </p>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-0">
            <form action="<?= base_url('absensi_ppp/simpan_penugasan') ?>" method="post">
                <input type="hidden" name="mapel_id" value="<?= $mapel_id ?>">
                
                <div class="table-responsive">
                    <table class="table table-penugasan table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-bottom-0" style="width: 20%; min-width: 150px;">Kelas / Rombel</th>
                                <th class="px-3 py-3 border-bottom-0 text-center">Selasa</th>
                                <th class="px-3 py-3 border-bottom-0 text-center">Rabu</th>
                                <th class="px-3 py-3 border-bottom-0 text-center">Kamis</th>
                                <th class="px-3 py-3 border-bottom-0 text-center">Jumat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $hari_list = ['selasa', 'rabu', 'kamis', 'jumat'];
                            foreach($rombel as $r): 
                            ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold text-dark bg-light border-end">
                                    <i class="bi bi-door-closed me-2 text-primary"></i> <?= htmlspecialchars($r->rombel_nama) ?>
                                </td>
                                <?php foreach($hari_list as $hari): ?>
                                <td class="px-3 py-3">
                                    <?php 
                                        $selected_guru = isset($jadwal_ppp[$r->rombel_id][$hari]) ? $jadwal_ppp[$r->rombel_id][$hari] : '';
                                    ?>
                                    <select name="guru[<?= $r->rombel_id ?>][<?= $hari ?>]" class="form-select select2-guru" style="width: 100%;">
                                        <option value="">-- Pilih Guru --</option>
                                        <?php foreach($guru as $g): ?>
                                            <option value="<?= $g->guru_id ?>" <?= ($selected_guru == $g->guru_id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($g->nama) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white p-4 text-end border-top rounded-bottom-4">
                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-save me-2"></i> Simpan Semua Penugasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Load jQuery and Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2-guru').select2({
            placeholder: "Pilih Guru",
            allowClear: true
        });
    });
</script>
