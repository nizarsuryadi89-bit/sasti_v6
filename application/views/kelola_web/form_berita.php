<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web/berita') ?>" class="text-decoration-none">Berita</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= !empty($berita) ? 'Edit Berita' : 'Tulis Berita' ?></li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><?= !empty($berita) ? 'Edit Berita Sekolah' : 'Tulis Berita / Artikel Baru' ?></h3>
        </div>
        <a href="<?= base_url('kelola_web/berita') ?>" class="btn btn-outline-secondary fw-bold rounded-pill px-4 btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <form action="<?= base_url('kelola_web/simpan_berita') ?>" method="POST" enctype="multipart/form-data">
        <?php if (!empty($berita)): ?>
            <input type="hidden" name="id" value="<?= $berita->id ?>">
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Berita</label>
                        <input type="text" name="judul" class="form-control form-control-lg rounded-3 fw-bold" placeholder="Masukkan judul berita yang menarik..." value="<?= htmlspecialchars(!empty($berita) ? $berita->judul : '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Ringkasan Singkat (Lead Paragraph)</label>
                        <textarea name="ringkasan" rows="2" class="form-control rounded-3" placeholder="Ringkasan 1-2 kalimat untuk pratinjau kartu berita..."><?= htmlspecialchars(!empty($berita) ? $berita->ringkasan : '') ?></textarea>
                    </div>

                    <div class="mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-bold mb-0"><i class="bi bi-file-earmark-richtext text-primary me-1"></i> Konten / Isi Lengkap Berita (Editor ala Word)</label>
                            <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Mendukung Bold, Italic, Heading, List, Tabel & Gambar</small>
                        </div>
                        <textarea name="isi" id="editorKonten" rows="14" class="form-control rounded-3" required><?= !empty($berita) ? htmlspecialchars($berita->isi) : '' ?></textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h6 class="fw-bold text-primary mb-3">Atribut Berita</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <?php 
                            $cats = ['Berita Utama', 'Kesiswaan', 'Akademik', 'P5', 'Pojok Religi', 'Kepegawaian', 'Editorial'];
                            $current_cat = !empty($berita) ? $berita->kategori : 'Berita Utama';
                            foreach ($cats as $c): 
                            ?>
                                <option value="<?= $c ?>" <?= ($current_cat == $c) ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Terbit</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= !empty($berita) ? $berita->tanggal : date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Penulis / Kontributor</label>
                        <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars(!empty($berita) ? $berita->penulis : $this->session->userdata('nama')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status Publikasi</label>
                        <select name="status" class="form-select">
                            <option value="publish" <?= (!empty($berita) && $berita->status == 'publish') ? 'selected' : '' ?>>Publish (Tayang Terbuka)</option>
                            <option value="draft" <?= (!empty($berita) && $berita->status == 'draft') ? 'selected' : '' ?>>Draft (Konsep)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Gambar Utama (Thumbnail)</label>
                        <?php if (!empty($berita->gambar)): ?>
                            <div class="mb-2">
                                <img src="<?= base_url($berita->gambar) ?>" alt="Thumb" class="rounded-3 shadow-sm w-100" style="max-height: 150px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
                        <small class="text-muted" style="font-size: 0.72rem;">Format: JPG, PNG, WEBP. Maks 4MB.</small>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-success fw-bold rounded-pill w-100 py-2 shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan & Terbitkan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    let raw = $('#editorKonten').val();

    // Auto-convert existing Markdown to rich HTML if detected
    if (raw && (raw.includes('**') || raw.includes('# ') || raw.includes('## '))) {
        let converted = raw
            .replace(/^### (.*$)/gim, '<h5>$1</h5>')
            .replace(/^## (.*$)/gim, '<h4>$1</h4>')
            .replace(/^# (.*$)/gim, '<h3>$1</h3>')
            .replace(/\*\*(.*?)\*\*/gim, '<b>$1</b>')
            .replace(/\*(.*?)\*/gim, '<i>$1</i>')
            .replace(/\n\n/gim, '</p><p>')
            .replace(/\n/gim, '<br>');

        if (!converted.startsWith('<h') && !converted.startsWith('<p')) {
            converted = '<p>' + converted + '</p>';
        }
        $('#editorKonten').val(converted);
    }

    $('#editorKonten').summernote({
        placeholder: 'Tuliskan isi berita selengkapnya dengan format Word (Bold, Italic, Paragraf, Heading, Tabel, dsb)...',
        tabsize: 2,
        height: 480,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video', 'hr']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        styleTags: ['p', 'blockquote', 'pre', 'h2', 'h3', 'h4', 'h5', 'h6'],
        callbacks: {
            onImageUpload: function(files) {
                for (let i = 0; i < files.length; i++) {
                    uploadSummernoteImage(files[i]);
                }
            }
        }
    });

    function uploadSummernoteImage(file) {
        let data = new FormData();
        data.append("image", file);
        $.ajax({
            url: "<?= base_url('kelola_web/upload_image') ?>",
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "POST",
            success: function(res) {
                if (res && res.url) {
                    $('#editorKonten').summernote('insertImage', res.url);
                }
            },
            error: function(err) {
                console.error(err);
                // Fallback to base64 if upload endpoint encounters issue
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#editorKonten').summernote('insertImage', e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Styling tweaks to blend with SASTI UI
    $('.note-editor').addClass('rounded-4 border shadow-sm overflow-hidden');
    $('.note-toolbar').addClass('bg-light border-bottom p-2');
    $('.note-editing-area').addClass('bg-white');
});
</script>
