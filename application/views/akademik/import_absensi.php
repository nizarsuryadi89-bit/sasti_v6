<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">Import Absensi Siswa</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('akademik') ?>">Akademik</a></li>
                <li class="breadcrumb-item active">Import Absensi</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Upload File Excel</h5>
            </div>
            <div class="card-body">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?= form_open_multipart('import/process_absensi'); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>File Excel (.xlsx, .xls, .csv)</label>
                            <input type="file" name="file" class="form-control" required
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                            <small class="text-muted">Pastikan format sesuai template.</small>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">Upload & Import</button>
                        <a href="<?= base_url('import/download_template') ?>" class="btn btn-secondary">Download
                            Template</a>
                    </div>
                </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>