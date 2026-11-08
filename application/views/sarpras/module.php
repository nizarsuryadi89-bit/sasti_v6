<?php $this->load->view('components/header', ['title' => $title, 'subtitle' => $subtitle]); ?>
<div class="container-fluid">
    <div class="p-card p-4 mb-4">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-buildings fs-2 text-primary" aria-hidden="true"></i>
            <div>
                <h5 class="fw-bold"><?= html_escape($title) ?></h5>
                <p class="text-muted mb-0">
                    Halaman ini akan tersedia pada tahap berikutnya.
                    Menu Sarana Prasarana sudah dapat diakses sesuai hak akses akun Anda.
                </p>
            </div>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <?php foreach ($sarpras_menu as $key => $item): ?>
            <div class="col-12 col-sm-6 col-xl-3">
                <a class="p-card p-3 d-block h-100 text-decoration-none <?= $key === $sarpras_section ? 'border border-primary' : '' ?>"
                    href="<?= html_escape(base_url($item['url'])) ?>">
                    <span class="fw-semibold text-dark"><?= html_escape($item['label']) ?></span>
                    <i class="bi bi-arrow-right float-end text-primary" aria-hidden="true"></i>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
