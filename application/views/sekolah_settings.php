<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('home')?>" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Pengaturan Sekolah',
        'subtitle' => 'Kelola profil dan identitas sekolah',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form id="formSekolah" enctype="multipart/form-data">
                        <div class="row g-4">
                            <!-- Dashboard Configuration -->
                            <div class="col-12">
                                <h5 class="fw-bold text-primary mb-3"><i
                                        class="bi bi-grid-1x2-fill me-2"></i>Konfigurasi Antarmuka Dashboard</h5>
                                <div class="row g-3 bg-light p-3 rounded-4 border border-info border-opacity-25">
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Dashboard Admin</label>
                                        <select class="form-select border-primary" name="dash_admin">
                                            <option value="v4" <?=($sekolah->dash_admin ?? 'v4') == 'v4' ? 'selected' :
                                                ''?>>v4 (Modern Premium)</option>
                                            <option value="v3" <?=($sekolah->dash_admin ?? '') == 'v3' ? 'selected' : ''?>>v3 (Classic Standard)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Dashboard Guru</label>
                                        <select class="form-select border-primary" name="dash_guru">
                                            <option value="v4" <?=($sekolah->dash_guru ?? 'v4') == 'v4' ? 'selected' :
                                                ''?>>v4 (Modern Premium)</option>
                                            <option value="v3" <?=($sekolah->dash_guru ?? '') == 'v3' ? 'selected' : ''?>>v3 (Classic Standard)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Dashboard Siswa</label>
                                        <select class="form-select border-primary" name="dash_siswa">
                                            <option value="v4" <?=($sekolah->dash_siswa ?? 'v4') == 'v4' ? 'selected' :
                                                ''?>>v4 (Ultimate Mobile)</option>
                                            <option value="v3" <?=($sekolah->dash_siswa ?? '') == 'v3' ? 'selected' : ''?>>v3 (Classic Web)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Dashboard Operator</label>
                                        <select class="form-select border-primary" name="dash_operator">
                                            <option value="v4" <?=($sekolah->dash_operator ?? 'v4') == 'v4' ? 'selected'
                                                : ''?>>v4 (Cashier Optimized)</option>
                                            <option value="v3" <?=($sekolah->dash_operator ?? '') == 'v3' ? 'selected' :
                                                ''?>>v3 (Classic Stats)</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Pengaturan ini
                                            menentukan versi tampilan dashboard yang akan dilihat oleh masing-masing
                                            level pengguna.</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Identitas Utama -->
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-2"></i>Identitas
                                    Utama</h5>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Mode Dashboard <span
                                        class="badge bg-info text-dark">NEW</span></label>
                                <select class="form-select" name="dashboard_mode">
                                    <option value="default" <?=(!empty($sekolah->dashboard_mode) &&
                                        $sekolah->dashboard_mode == 'default') ? 'selected' : ''?>>Default (Statistik
                                        Umum)</option>
                                    <option value="ranking_paralel" <?=(!empty($sekolah->dashboard_mode) &&
                                        $sekolah->dashboard_mode == 'ranking_paralel') ? 'selected' : ''?>>Ranking
                                        Paralel (Top 3)</option>
                                    <option value="ramadhan" <?=(!empty($sekolah->dashboard_mode) &&
                                        $sekolah->dashboard_mode == 'ramadhan') ? 'selected' : ''?>>Ramadhan (Manual
                                        Toggle)</option>
                                </select>
                                <div class="form-text">Pilih tampilan widget utama pada dashboard admin/guru.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Mulai Ramadhan (Auto)</label>
                                <input type="date" class="form-control" name="ramadhan_start"
                                    value="<?= isset($sekolah->ramadhan_start) ? $sekolah->ramadhan_start : ''?>">
                                <div class="form-text">Tanggal dashboard otomatis berubah ke tema Ramadhan.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Selesai Ramadhan (Auto)</label>
                                <input type="date" class="form-control" name="ramadhan_end"
                                    value="<?= isset($sekolah->ramadhan_end) ? $sekolah->ramadhan_end : ''?>">
                                <div class="form-text">Batas akhir tema Ramadhan aktif otomatis.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Sekolah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="sekolah"
                                    value="<?= html_escape($sekolah->sekolah)?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Lembaga/Yayasan</label>
                                <input type="text" class="form-control" name="lembaga"
                                    value="<?= html_escape($sekolah->lembaga)?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Domisili/Cabang Dinas</label>
                                <input type="text" class="form-control" name="domisili"
                                    value="<?= html_escape($sekolah->domisili)?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Lokasi (Kab/Kota)</label>
                                <input type="text" class="form-control" name="lokasi"
                                    value="<?= html_escape($sekolah->lokasi)?>">
                            </div>

                            <!-- Kontak & Alamat -->
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-geo-alt me-2"></i>Kontak & Alamat
                                </h5>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control" name="alamat"
                                    rows="2"><?= html_escape($sekolah->alamat)?></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Kota</label>
                                <input type="text" class="form-control" name="kota"
                                    value="<?= html_escape($sekolah->kota)?>">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" name="kode_pos"
                                    value="<?= html_escape($sekolah->kode_pos)?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="<?= html_escape($sekolah->email)?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon"
                                    value="<?= html_escape($sekolah->telepon)?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Website</label>
                                <input type="text" class="form-control" name="website"
                                    value="<?= html_escape($sekolah->website)?>">
                            </div>

                            <!-- Kepala Sekolah -->
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge me-2"></i>Kepala
                                    Sekolah</h5>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Kepala Sekolah</label>
                                <input type="text" class="form-control" name="kepsek"
                                    value="<?= html_escape($sekolah->kepsek)?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control" name="nip"
                                    value="<?= html_escape($sekolah->nip)?>">
                            </div>

                            <!-- Logo & Gambar -->
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-images me-2"></i>Logo & Gambar
                                </h5>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Logo Sekolah</label>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($sekolah->logo): ?>
                                    <img src="<?= base_url('assets/' . $sekolah->logo)?>" class="rounded" width="60"
                                        height="60" style="object-fit: cover;">
                                    <?php
endif; ?>
                                    <input type="file" class="form-control" name="logo" accept="image/*">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Logo Dinas</label>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($sekolah->dinas): ?>
                                    <img src="<?= base_url('assets/' . $sekolah->dinas)?>" class="rounded" width="60"
                                        height="60" style="object-fit: cover;">
                                    <?php
endif; ?>
                                    <input type="file" class="form-control" name="dinas" accept="image/*">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tanda Tangan Kepsek</label>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($sekolah->tanda_tangan): ?>
                                    <img src="<?= base_url('assets/' . $sekolah->tanda_tangan)?>" class="rounded"
                                        width="60" height="60" style="object-fit: cover;">
                                    <?php
endif; ?>
                                    <input type="file" class="form-control" name="tanda_tangan" accept="image/*">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kop Surat (Header Laporan)</label>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (!empty($sekolah->kop_surat)): ?>
                                    <img src="<?= base_url('assets/' . $sekolah->kop_surat)?>" class="rounded"
                                        width="120" height="40" style="object-fit: cover;">
                                    <?php
endif; ?>
                                    <input type="file" class="form-control" name="kop_surat" accept="image/*">
                                </div>
                                <small class="text-muted">Gambar panjang untuk header laporan/surat.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Background Layar Login</label>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (!empty($sekolah->bg_login)): ?>
                                    <img src="<?= base_url('assets/' . $sekolah->bg_login)?>" class="rounded"
                                        width="120" height="60" style="object-fit: cover;">
                                    <?php
endif; ?>
                                    <input type="file" class="form-control" name="bg_login" accept="image/*">
                                </div>
                                <small class="text-muted">Gambar besar (landscape) untuk background halaman login. Rekomendasi ukuran: <strong>1920x1080 pixel</strong> (Aspek Rasio 16:9) agar terlihat tajam di Web maupun Mobile.</small>
                            </div>

                            <!-- Visi Misi -->
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-list-check me-2"></i>Visi & Misi /
                                    Catatan Kartu</h5>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Isi Catatan (HTML Allowed)</label>
                                <textarea class="form-control" name="visi_misi"
                                    rows="5"><?= $sekolah->visi_misi?></textarea>
                                <small class="text-muted">Gunakan tag &lt;li&gt; untuk list item.</small>
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary px-4 py-2" id="btnSave">
                                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $('#formSekolah').on('submit', function (e) {
            e.preventDefault();

            const btn = $('#btnSave');
            const originalText = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...').prop('disabled', true);

            const formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('sekolah/update')?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (resp) {
                    if (resp.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: resp.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: resp.message
                        });
                        btn.html(originalText).prop('disabled', false);
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan sistem'
                    });
                    btn.html(originalText).prop('disabled', false);
                }
            });
    });
    });
</script>