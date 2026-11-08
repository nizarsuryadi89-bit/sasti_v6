<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $title ?></h1>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="<?= site_url('pemetaan_admin') ?>" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali ke Setting</a>
                    <a href="<?= site_url('pemetaan_admin/simulasi_tes') ?>" class="btn btn-info btn-sm text-white" target="_blank"><i class="bi bi-eye"></i> Simulasi Tes</a>
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportKuis"><i class="bi bi-box-arrow-in-down"></i> Import dari Kuis</button>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSoal" onclick="tambahSoal()"><i class="bi bi-plus-circle"></i> Tambah Soal</button>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle" id="tableSoal">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="10%" class="text-center">Kategori</th>
                                <th width="40%">Pertanyaan</th>
                                <th width="35%">Pilihan Jawaban</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($soal as $s): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center">
                                    <?php 
                                        $badge_class = 'secondary';
                                        if($s->kategori == 'Literasi') $badge_class = 'info';
                                        else if($s->kategori == 'Numerasi') $badge_class = 'warning';
                                        else if($s->kategori == 'Exact') $badge_class = 'primary';
                                        else if($s->kategori == 'Bahasa') $badge_class = 'success';
                                    ?>
                                    <span class="badge rounded-pill bg-<?= $badge_class ?> px-3 py-2"><?= $s->kategori ?></span>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark" style="font-size: 0.95rem;">
                                        <?= nl2br(htmlspecialchars($s->pertanyaan)) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                        $opsi = [
                                            'A' => $s->opsi_a,
                                            'B' => $s->opsi_b,
                                            'C' => $s->opsi_c,
                                            'D' => $s->opsi_d,
                                            'E' => $s->opsi_e ?? ''
                                        ];
                                    ?>
                                    <ul class="list-unstyled mb-0 small">
                                        <?php foreach($opsi as $key => $val): ?>
                                            <?php if(!empty(trim($val))): ?>
                                                <li class="mb-1 p-2 rounded border <?= $s->jawaban_benar == $key ? 'bg-success text-white border-success' : 'bg-light border-light text-secondary' ?>">
                                                    <strong><?= $key ?>.</strong> <?= htmlspecialchars($val) ?>
                                                    <?php if($s->jawaban_benar == $key): ?> 
                                                        <i class="bi bi-check-circle-fill float-end mt-1"></i> 
                                                    <?php endif; ?>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-warning mb-1" onclick='editSoal(<?= json_encode($s) ?>)' title="Edit Soal"><i class="bi bi-pencil"></i></button>
                                    <a href="<?= site_url('pemetaan_admin/hapus_soal/'.$s->id_soal) ?>" class="btn btn-sm btn-outline-danger mb-1" onclick="return confirm('Yakin ingin menghapus soal ini?')" title="Hapus Soal"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah/Edit Soal -->
<div class="modal fade" id="modalSoal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="<?= site_url('pemetaan_admin/simpan_soal') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSoalLabel">Form Soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_soal" id="id_soal">
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori" id="kategori" class="form-control" required>
                            <option value="Literasi">Literasi</option>
                            <option value="Numerasi">Numerasi</option>
                            <option value="Exact">Exact</option>
                            <option value="Bahasa">Bahasa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Pertanyaan</label>
                        <textarea name="pertanyaan" id="pertanyaan" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Opsi A</label>
                            <input type="text" name="opsi_a" id="opsi_a" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Opsi B</label>
                            <input type="text" name="opsi_b" id="opsi_b" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Opsi C</label>
                            <input type="text" name="opsi_c" id="opsi_c" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Opsi D</label>
                            <input type="text" name="opsi_d" id="opsi_d" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Opsi E</label>
                            <input type="text" name="opsi_e" id="opsi_e" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Jawaban Benar</label>
                        <select name="jawaban_benar" id="jawaban_benar" class="form-control" required>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Kuis -->
<div class="modal fade" id="modalImportKuis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= site_url('pemetaan_admin/import_kuis') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Soal dari Kuis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2">
                        <small><i class="bi bi-info-circle"></i> Hanya soal berjenis <b>Pilihan Ganda</b> yang akan di-import.</small>
                    </div>
                    <div class="mb-3">
                        <label>Pilih Kuis Sumber</label>
                        <select name="kuis_id" class="form-control" required>
                            <option value="">-- Pilih Kuis --</option>
                            <?php foreach($kuis_list as $k): ?>
                                <option value="<?= $k->id ?>"><?= htmlspecialchars($k->judul) ?> (<?= date('d/m/Y', strtotime($k->created_at)) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Masukkan ke Kategori Pemetaan</label>
                        <select name="kategori" class="form-control" required>
                            <option value="Literasi">Literasi</option>
                            <option value="Numerasi">Numerasi</option>
                            <option value="Exact">Exact</option>
                            <option value="Bahasa">Bahasa</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-download"></i> Import Soal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function tambahSoal() {
    document.getElementById('id_soal').value = '';
    document.getElementById('kategori').value = 'Literasi';
    document.getElementById('pertanyaan').value = '';
    document.getElementById('opsi_a').value = '';
    document.getElementById('opsi_b').value = '';
    document.getElementById('opsi_c').value = '';
    document.getElementById('opsi_d').value = '';
    document.getElementById('opsi_e').value = '';
    document.getElementById('jawaban_benar').value = 'A';
    document.getElementById('modalSoalLabel').innerText = 'Tambah Soal Baru';
}

function editSoal(data) {
    document.getElementById('id_soal').value = data.id_soal;
    document.getElementById('kategori').value = data.kategori;
    document.getElementById('pertanyaan').value = data.pertanyaan;
    document.getElementById('opsi_a').value = data.opsi_a;
    document.getElementById('opsi_b').value = data.opsi_b;
    document.getElementById('opsi_c').value = data.opsi_c;
    document.getElementById('opsi_d').value = data.opsi_d;
    document.getElementById('opsi_e').value = data.opsi_e;
    document.getElementById('jawaban_benar').value = data.jawaban_benar;
    document.getElementById('modalSoalLabel').innerText = 'Edit Soal';
    var myModal = new bootstrap.Modal(document.getElementById('modalSoal'));
    myModal.show();
}
</script>
