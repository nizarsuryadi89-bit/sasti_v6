<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <?php
    $title_html = '<a href="' . base_url('absensi_ppp') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Dashboard"><i class="bi bi-arrow-left-circle-fill"></i></a> Jadwal Tadarus PPP';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Kelola jadwal tadarus (Surat & Ayat) untuk kegiatan PPP.',
        'actions' => ''
    ]);
    ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-plus-circle text-primary me-2"></i> Tambah / Edit Jadwal</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('absensi_ppp/simpan_jadwal_tadarus') ?>" method="post">
                        <input type="hidden" name="id" id="form_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" id="form_tanggal" class="form-control rounded-pill" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Surat</label>
                            <!-- Menggunakan Dropdown untuk mencari surat -->
                            <select name="surat" id="form_surat" class="form-select rounded-pill" required>
                                <option value="">-- Pilih Surat --</option>
                                <?php if(isset($surat_list) && !empty($surat_list)): ?>
                                    <?php foreach($surat_list as $s): ?>
                                        <?php $value = $s['nomor'] . ' - ' . $s['namaLatin']; ?>
                                        <option value="<?= $value ?>"><?= $s['nomor'] ?>. <?= $s['namaLatin'] ?> (<?= $s['nama'] ?>)</option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Gagal memuat data surat dari API.</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ayat</label>
                            <input type="text" name="ayat" id="form_ayat" class="form-control rounded-pill" placeholder="Contoh: 1-5" required>
                            <div class="form-text small">Masukkan rentang ayat, contoh: 1-5 atau 1,2,3</div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-light rounded-pill w-100" onclick="resetForm()">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold"><i class="bi bi-save me-1"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-ul text-success me-2"></i> Daftar Jadwal Tadarus</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Surat</th>
                                    <th>Ayat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($jadwal_tadarus)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data jadwal tadarus.</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($jadwal_tadarus as $jt): ?>
                                    <tr>
                                        <td class="fw-bold"><?= date('d M Y', strtotime($jt->tanggal)) ?></td>
                                        <td>
                                            <?php 
                                            // Extract number if formatted as "1 - Al-Fatihah"
                                            $surat_display = $jt->surat;
                                            ?>
                                            <span class="badge bg-info text-dark rounded-pill px-3"><?= htmlspecialchars($surat_display) ?></span>
                                        </td>
                                        <td>Ayat: <?= htmlspecialchars($jt->ayat) ?></td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3" 
                                                onclick="editJadwal('<?= $jt->id ?>', '<?= $jt->tanggal ?>', '<?= addslashes($jt->surat) ?>', '<?= addslashes($jt->ayat) ?>')">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <a href="<?= base_url('absensi_ppp/hapus_jadwal_tadarus/'.$jt->id) ?>" 
                                                class="btn btn-sm btn-outline-danger rounded-pill py-1 px-3"
                                                onclick="return confirm('Hapus jadwal ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    function editJadwal(id, tanggal, surat, ayat) {
        $('#form_id').val(id);
        $('#form_tanggal').val(tanggal);
        // Timeout untuk memastikan opsi dropdown sudah di-render
        setTimeout(function() {
            $('#form_surat').val(surat);
        }, 500);
        $('#form_ayat').val(ayat);
    }

    function resetForm() {
        $('#form_id').val('');
    }
</script>
