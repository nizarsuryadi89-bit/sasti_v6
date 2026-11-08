<?php
if (!$this->session->userdata('pengumuman_csrf')) {
    $this->session->set_userdata('pengumuman_csrf', bin2hex(random_bytes(32)));
}
?>
<div class="container py-5 animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="<?= base_url('pengumuman') ?>" class="btn btn-dark rounded-circle me-3"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="h4 fw-bold outfit mb-0">
                        <?= $judul ?>
                    </h2>
                    <p class="text-muted small mb-0">Pastikan informasi yang ditulis sudah benar sebelum disimpan.</p>
                </div>
            </div>

            <!-- include summernote css/js -->
            <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden overflow-visible" style="margin-top: 2rem;">
                <div class="card-body p-4 p-md-5">
                    <form action="<?= base_url('pengumuman/simpan') ?>" method="POST">
                        <input type="hidden" name="pengumuman_csrf" value="<?= html_escape($this->session->userdata('pengumuman_csrf')) ?>">
                        <input type="hidden" name="id" value="<?= $pengumuman['id'] ?? '' ?>">

                        <div class="mb-4">
                            <label class="form-label fw-bold outfit text-muted small">JUDUL PENGUMUMAN</label>
                            <input type="text" name="judul"
                                class="form-control form-control-lg rounded-4 bg-light border-0 px-4"
                                placeholder="Masukkan judul pengumuman yang menarik..."
                                value="<?= $pengumuman['judul'] ?? '' ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold outfit text-muted small">ISI PENGUMUMAN</label>
                            <textarea id="summernote" name="isi" required><?= $pengumuman['isi'] ?? '' ?></textarea>
                            <div class="form-text small opacity-75">Tulis pengumuman dengan mudah seperti menggunakan
                                Word.</div>
                        </div>

                        <script>
                            $(document).ready(function () {
                                $('#summernote').summernote({
                                    placeholder: 'Tuliskan detail pengumuman di sini...',
                                    tabsize: 2,
                                    height: 300,
                                    toolbar: [
                                        ['style', ['style']],
                                        ['font', ['bold', 'underline', 'clear']],
                                        ['color', ['color']],
                                        ['para', ['ul', 'ol', 'paragraph']],
                                        ['table', ['table']],
                                        ['insert', ['link']],
                                        ['view', ['fullscreen', 'codeview', 'help']]
                                    ],
                                    styleTags: ['p', 'h4', 'h5', 'h6']
                                });
                                // Fix Summernote UI to match our design
                                $('.note-editor').addClass('rounded-4 border-0 bg-light overflow-hidden');
                                $('.note-toolbar').addClass('bg-light border-0 py-3 px-4');
                                $('.note-editing-area').addClass('bg-white');
                            });
                        </script>

                        <div class="row g-4">
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold outfit text-muted small">TEMA PENGUMUMAN</label>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <input type="radio" class="btn-check" name="tipe" id="tipe1" value="keagamaan"
                                            <?= (isset($pengumuman['tipe']) && $pengumuman['tipe'] == 'keagamaan') ? 'checked' : (!isset($pengumuman['tipe']) ? 'checked' : '') ?>>
                                        <label class="btn btn-outline-success rounded-4 p-3 w-100 h-100 text-start"
                                            for="tipe1">
                                            <i class="bi bi-moon-stars-fill d-block fs-3 mb-2"></i>
                                            <span class="fw-bold d-block">Keagamaan</span>
                                            <small class="opacity-75">Hijau + Bulan Bintang</small>
                                        </label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="radio" class="btn-check" name="tipe" id="tipe2" value="akademik"
                                            <?= (isset($pengumuman['tipe']) && $pengumuman['tipe'] == 'akademik') ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-primary rounded-4 p-3 w-100 h-100 text-start"
                                            for="tipe2">
                                            <i class="bi bi-book-half d-block fs-3 mb-2"></i>
                                            <span class="fw-bold d-block">Akademik</span>
                                            <small class="opacity-75">Biru + Buku</small>
                                        </label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="radio" class="btn-check" name="tipe" id="tipe3" value="kesiswa"
                                            <?= (isset($pengumuman['tipe']) && $pengumuman['tipe'] == 'kesiswa') ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-warning rounded-4 p-3 w-100 h-100 text-start"
                                            for="tipe3">
                                            <i class="bi bi-journal-text d-block fs-3 mb-2"></i>
                                            <span class="fw-bold d-block">Kesiswaan</span>
                                            <small class="opacity-75">Kuning + Buku</small>
                                        </label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="radio" class="btn-check" name="tipe" id="tipe4" value="sistem"
                                            <?= (isset($pengumuman['tipe']) && $pengumuman['tipe'] == 'sistem') ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-orange rounded-4 p-3 w-100 h-100 text-start"
                                            for="tipe4" style="border-color: #f97316; color: #f97316;">
                                            <i class="bi bi-gear-wide-connected d-block fs-3 mb-2"></i>
                                            <span class="fw-bold d-block">Sistem</span>
                                            <small class="opacity-75">Orange + Sistem</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold outfit text-muted small">TARGET AUDIENCE</label>
                                <select name="target_level"
                                    class="form-select form-select-lg rounded-pill bg-light border-0 px-4 pb-2 pt-2">
                                    <option value="semua" <?= (isset($pengumuman['target_level']) && $pengumuman['target_level'] == 'semua') ? 'selected' : '' ?>>Semua Pengguna
                                    </option>
                                    <option value="siswa" <?= (isset($pengumuman['target_level']) && $pengumuman['target_level'] == 'siswa') ? 'selected' : '' ?>>Khusus Siswa
                                    </option>
                                    <option value="guru" <?= (isset($pengumuman['target_level']) && $pengumuman['target_level'] == 'guru') ? 'selected' : '' ?>>Khusus Guru/Staf
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold outfit text-muted small">STATUS PUBLIKASI</label>
                                <select name="status"
                                    class="form-select form-select-lg rounded-pill bg-light border-0 px-4 pb-2 pt-2">
                                    <option value="aktif" <?= (isset($pengumuman['status']) && $pengumuman['status'] == 'aktif') ? 'selected' : '' ?>>Publikasikan (Aktif)
                                    </option>
                                    <option value="nonaktif" <?= (isset($pengumuman['status']) && $pengumuman['status'] == 'nonaktif') ? 'selected' : '' ?>>Simpan Draft (Nonaktif)
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="pt-4 border-top mt-2 text-end">
                            <a href="<?= base_url('pengumuman') ?>"
                                class="btn btn-outline-secondary rounded-pill px-4 py-2 me-2">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow">
                                <i class="bi bi-save-fill me-2 text-white"></i> Simpan Pengumuman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus,
    .form-select:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.15) !important;
        border-color: #6366f1 !important;
    }
</style>
