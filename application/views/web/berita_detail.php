<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('web/berita') ?>" class="text-decoration-none">Warta & Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars(character_limiter($berita->judul, 40)) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <div class="row g-4 justify-content-between">
            <!-- Article Body -->
            <div class="col-lg-8">
                <div class="web-card p-4 p-md-5 mb-4">
                    <span class="badge bg-primary px-3 py-2 fw-bold text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 0.5px;"><?= htmlspecialchars($berita->kategori) ?></span>
                    <h1 class="display-6 fw-bold text-primary mb-3" style="line-height: 1.3; font-size: clamp(1.8rem, 3vw, 2.3rem);"><?= htmlspecialchars($berita->judul) ?></h1>
                    
                    <div class="d-flex align-items-center flex-wrap gap-3 py-3 border-top border-bottom mb-4 text-muted small">
                        <span><i class="bi bi-calendar-event me-1 text-primary"></i> <?= date('d F Y', strtotime($berita->tanggal)) ?></span>
                        <span>&bull;</span>
                        <span><i class="bi bi-person-circle me-1 text-primary"></i> <?= htmlspecialchars($berita->penulis) ?></span>
                        <span>&bull;</span>
                        <span><i class="bi bi-eye me-1 text-primary"></i> Dibaca <?= $berita->dibaca ?> kali</span>
                        <span>&bull;</span>
                        <a href="#komentar-section" class="text-muted text-decoration-none hover-primary">
                            <i class="bi bi-chat-dots me-1 text-primary"></i> <?= $total_komentar ?> Komentar
                        </a>
                    </div>

                    <?php if (!empty($berita->gambar)): ?>
                        <div class="rounded-4 overflow-hidden mb-4 shadow-sm">
                            <img src="<?= base_url($berita->gambar) ?>" alt="<?= htmlspecialchars($berita->judul) ?>" class="w-100" style="max-height: 450px; object-fit: cover;">
                        </div>
                    <?php endif; ?>

                    <?php
                    $rendered_content = $berita->isi;
                    if (strpos($rendered_content, '<p>') === false && strpos($rendered_content, '<div') === false) {
                        if (strpos($rendered_content, '**') !== false || strpos($rendered_content, '# ') !== false) {
                            $rendered_content = preg_replace('/^### (.*$)/m', '<h5 class="fw-bold text-dark mt-4 mb-2">$1</h5>', $rendered_content);
                            $rendered_content = preg_replace('/^## (.*$)/m', '<h4 class="fw-bold text-primary mt-4 mb-2">$1</h4>', $rendered_content);
                            $rendered_content = preg_replace('/^# (.*$)/m', '<h3 class="fw-bold text-primary mt-4 mb-2">$1</h3>', $rendered_content);
                            $rendered_content = preg_replace('/\*\*(.*?)\*\*/s', '<strong>$1</strong>', $rendered_content);
                            $rendered_content = preg_replace('/\*(.*?)\*/s', '<em>$1</em>', $rendered_content);
                            $rendered_content = nl2br($rendered_content);
                        } else {
                            $rendered_content = nl2br($rendered_content);
                        }
                    }
                    ?>

                    <div class="lh-lg text-secondary fs-6 mb-4 article-content" style="text-align: justify;">
                        <?= $rendered_content ?>
                    </div>

                    <style>
                    .article-content {
                        line-height: 1.85;
                        color: #334155;
                        font-size: 1.05rem;
                    }
                    .article-content p {
                        margin-bottom: 1.25rem;
                    }
                    .article-content h1, .article-content h2, .article-content h3, .article-content h4, .article-content h5, .article-content h6 {
                        color: #0f172a;
                        font-weight: 700;
                        margin-top: 1.75rem;
                        margin-bottom: 0.75rem;
                    }
                    .article-content img {
                        max-width: 100%;
                        height: auto;
                        border-radius: 12px;
                        margin: 1.25rem 0;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
                    }
                    .article-content table {
                        width: 100%;
                        margin: 1.5rem 0;
                        border-collapse: collapse;
                    }
                    .article-content table td, .article-content table th {
                        border: 1px solid #e2e8f0;
                        padding: 0.6rem 0.85rem;
                    }
                    .article-content blockquote {
                        border-left: 4px solid #f59e0b;
                        padding: 0.5rem 1rem;
                        margin: 1.5rem 0;
                        background: #f8fafc;
                        border-radius: 0 8px 8px 0;
                        font-style: italic;
                    }
                    </style>

                    <!-- Social Sharing -->
                    <div class="p-3 bg-light rounded-4 d-flex align-items-center justify-content-between flex-wrap gap-2 border">
                        <span class="fw-bold small text-dark"><i class="bi bi-share-fill me-2 text-primary"></i> Bagikan Warta Ini:</span>
                        <div class="d-inline-flex gap-2">
                            <a href="https://api.whatsapp.com/send?text=<?= urlencode($berita->judul . ' ' . current_url()) ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                                <i class="bi bi-facebook me-1"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?text=<?= urlencode($berita->judul) ?>&url=<?= urlencode(current_url()) ?>" target="_blank" class="btn btn-sm btn-dark rounded-pill px-3">
                                <i class="bi bi-twitter-x me-1"></i> X
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="web-card p-4 p-md-5 mb-4" id="komentar-section">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2 border-bottom pb-3">
                        <div>
                            <h4 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                                <i class="bi bi-chat-left-text-fill text-primary"></i> Tanggapan & Komentar
                            </h4>
                            <p class="text-muted small mb-0">Diskusi dan opini publik untuk artikel ini</p>
                        </div>
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 fw-bold" style="font-size: 0.85rem;">
                            <?= $total_komentar ?> Komentar
                        </span>
                    </div>

                    <!-- Flash Alerts -->
                    <?php if ($this->session->flashdata('comment_success')): ?>
                        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-start p-3 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="d-block mb-1">Berhasil Dikirim!</strong>
                                <span class="small"><?= $this->session->flashdata('comment_success') ?></span>
                            </div>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('comment_error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-start p-3 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-4 me-3 mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="d-block mb-1">Perhatian</strong>
                                <span class="small"><?= $this->session->flashdata('comment_error') ?></span>
                            </div>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Info Moderasi -->
                    <div class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 d-flex align-items-start gap-3 mb-4">
                        <i class="bi bi-shield-lock-fill fs-4 text-primary mt-1 flex-shrink-0"></i>
                        <div class="small text-secondary">
                            <strong class="text-primary d-block mb-1">Kebijakan Moderasi Komentar</strong>
                            Seluruh komentar yang masuk akan ditinjau dan disetujui (approve) oleh tim admin SMAN 4 Tasikmalaya sebelum ditampilkan ke publik untuk menjaga etika, kesopanan, dan ketertiban berdiskusi.
                        </div>
                    </div>

                    <!-- List Komentar -->
                    <div class="comment-list mb-5">
                        <?php if (empty($komentar_list)): ?>
                            <div class="text-center py-5 text-muted bg-light rounded-4 border border-dashed">
                                <div class="rounded-circle bg-white shadow-sm d-inline-flex p-3 mb-3">
                                    <i class="bi bi-chat-square-dots text-secondary fs-2"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Komentar</h6>
                                <p class="small text-muted mb-0">Jadilah yang pertama memberikan tanggapan pada warta ini melalui formulir di bawah!</p>
                            </div>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($komentar_list as $k): 
                                    $nama_trim = trim($k->nama);
                                    $initials = strtoupper(substr($nama_trim, 0, 1));
                                    if (strpos($nama_trim, ' ') !== false) {
                                        $parts = explode(' ', $nama_trim);
                                        $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts)-1], 0, 1));
                                    }
                                    $bg_colors = ['#4f46e5', '#0f766e', '#0284c7', '#d97706', '#9333ea', '#e11d48'];
                                    $avatar_bg = $bg_colors[abs(crc32($k->nama)) % count($bg_colors)];
                                ?>
                                    <div class="p-3 p-md-4 rounded-4 bg-light border">
                                        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 44px; height: 44px; background-color: <?= $avatar_bg ?>; font-size: 0.95rem;">
                                                    <?= $initials ?>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                                        <?= htmlspecialchars($k->nama) ?>
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2 py-0 fw-normal" style="font-size: 0.68rem;">Pembaca</span>
                                                    </h6>
                                                    <small class="text-muted" style="font-size: 0.75rem;">
                                                        <i class="bi bi-clock me-1"></i> <?= date('d M Y, H:i', strtotime($k->created_at)) ?> WIB
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-secondary small ps-md-5 pt-1" style="line-height: 1.7; font-size: 0.92rem;">
                                            <?= nl2br(htmlspecialchars($k->isi)) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Form Tambah Komentar -->
                    <div class="p-4 p-md-4 rounded-4 border bg-white shadow-sm" id="form-komentar">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-pencil-square text-primary fs-5"></i>
                            <h5 class="fw-bold text-dark mb-0">Tinggalkan Tanggapan Anda</h5>
                        </div>
                        <p class="text-muted small mb-4">Silakan isi formulir berikut. Komentar Anda akan melalui proses peninjauan (moderasi) oleh admin sebelum dipublikasikan.</p>

                        <form action="<?= base_url('web/kirim_komentar') ?>" method="POST">
                            <input type="hidden" name="berita_id" value="<?= $berita->id ?>">
                            <input type="hidden" name="slug" value="<?= $berita->slug ?>">
                            <!-- Honeypot anti-spam -->
                            <input type="text" name="website_url" style="display:none;" tabindex="-1" autocomplete="off">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-person text-muted"></i></span>
                                        <input type="text" name="nama" class="form-control rounded-end-3 bg-light border-start-0" placeholder="Contoh: Budi Santoso" required maxlength="100">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Alamat Email <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control rounded-end-3 bg-light border-start-0" placeholder="nama@email.com" required maxlength="150">
                                    </div>
                                    <div class="form-text text-muted" style="font-size: 0.72rem;">Email Anda dirahasiakan dan tidak akan dipublikasikan.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Tanggapan / Komentar <span class="text-danger">*</span></label>
                                    <textarea name="isi" class="form-control rounded-3 bg-light" rows="4" placeholder="Tuliskan tanggapan, pertanyaan, atau apresiasi Anda secara santun dan membangun..." required minlength="5" maxlength="2000"></textarea>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-send-fill"></i> Kirim Komentar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4 sticky-top" style="top: 100px;">
                    <!-- SMAN 4 Banner Portal -->
                    <div class="web-card p-4 text-white text-center" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%); border-left: 5px solid var(--accent);">
                        <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo Patas" style="width: 60px; height: 60px;" class="mb-3">
                        <h5 class="fw-bold text-white mb-2">Ekosistem SASTI PATAS</h5>
                        <p class="small text-light opacity-90 mb-3">Satu platform terintegrasi untuk absensi, PPP, kesiswaan, dan pelaporan dinas.</p>
                        <a href="<?= base_url('auth') ?>" class="btn btn-warning rounded-pill px-4 fw-bold text-dark w-100">
                            Masuk Portal SASTI <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <!-- Related / Recent News -->
                    <div class="web-card p-4">
                        <h5 class="fw-bold text-primary mb-3"><i class="bi bi-newspaper me-2 text-warning"></i> Berita Terkait Lainnya</h5>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($related_posts as $r): ?>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= base_url(!empty($r->gambar) ? $r->gambar : 'assets/web/berita1.jpg') ?>" alt="<?= htmlspecialchars($r->judul) ?>" class="rounded-3" style="width: 75px; height: 60px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1 small">
                                            <a href="<?= base_url('web/berita_detail/' . $r->slug) ?>" class="text-dark text-decoration-none hover-primary" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3;">
                                                <?= htmlspecialchars($r->judul) ?>
                                            </a>
                                        </h6>
                                        <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($r->tanggal)) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
