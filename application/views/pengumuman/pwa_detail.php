<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<main class="container py-4">
    <a class="btn btn-outline-secondary mb-3" href="<?= site_url('home') ?>">Kembali ke beranda</a>
    <article class="card border-0 shadow-sm rounded-4 p-4">
        <p class="text-muted">Pengumuman sekolah</p>
        <h1><?= html_escape($pengumuman['judul']) ?></h1>
        <div style="white-space: pre-wrap; overflow-wrap: anywhere"><?= html_escape(html_entity_decode(strip_tags(preg_replace('/<\/(p|div|h[1-6])>|<br\s*\/?\s*>/i', "\n", $pengumuman['isi'])), ENT_QUOTES, 'UTF-8')) ?></div>
    </article>
</main>
