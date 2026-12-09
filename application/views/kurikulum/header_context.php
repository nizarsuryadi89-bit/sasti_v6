<?php
// Reusable Academic Context Header for Kurikulum Center
$ctx = $context ?? (object) [
    'tahun_ajaran' => '2026/2027',
    'semester'     => 'Ganjil',
    'name'         => 'Blok 2',
    'start_date'   => '2026-11-02',
    'end_date'     => '2026-11-27',
];
$active_page = $this->uri->segment(2) ?: 'index';
?>
<style>
.kc-hero-banner {
    background: linear-gradient(135deg, #0b1f44 0%, #173878 50%, #1e4a9e 100%);
    border-radius: 20px;
    color: #ffffff;
    box-shadow: 0 10px 25px -5px rgba(11, 31, 68, 0.25);
    position: relative;
    overflow: hidden;
}
.kc-hero-banner::after {
    content: '';
    position: absolute;
    top: -40%;
    right: -10%;
    width: 320px;
    height: 320px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.kc-badge-glass {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 0.4rem 0.85rem;
    border-radius: 50rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}
.kc-nav-pills {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
    scrollbar-width: thin;
}
.kc-nav-pills::-webkit-scrollbar {
    height: 4px;
}
.kc-nav-pills::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.kc-nav-item {
    white-space: nowrap;
    padding: 0.55rem 1.15rem;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
}
.kc-nav-item:hover {
    background: #f1f5f9;
    color: #1e3a8a;
    border-color: #cbd5e1;
}
.kc-nav-item.active {
    background: #1e3a8a;
    color: #ffffff;
    border-color: #1e3a8a;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
}
</style>

<!-- Hero Banner Header -->
<div class="kc-hero-banner p-4 p-md-4 mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div style="z-index: 1;">
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                <span class="kc-badge-glass" style="background: rgba(245, 158, 11, 0.25); border-color: rgba(245, 158, 11, 0.4); color: #fef3c7;">
                    <i class="bi bi-mortarboard-fill text-warning"></i> SMAN 4 TASIKMALAYA
                </span>
                <span class="kc-badge-glass">
                    <i class="bi bi-calendar-check text-info"></i> Tahun Ajaran <?= htmlspecialchars($ctx->tahun_ajaran ?? '2026/2027') ?>
                </span>
                <span class="kc-badge-glass">
                    <i class="bi bi-bookmarks-fill text-light"></i> Semester <?= htmlspecialchars($ctx->semester ?? 'Ganjil') ?>
                </span>
                <span class="kc-badge-glass" style="background: rgba(16, 185, 129, 0.25); border-color: rgba(16, 185, 129, 0.4); color: #d1fae5;">
                    <i class="bi bi-layers-fill text-success"></i> <?= htmlspecialchars($ctx->name ?? 'Blok 2') ?>
                </span>
            </div>
            <h2 class="fw-bold mb-1 outfit text-white">Kurikulum Center</h2>
            <p class="mb-0 text-white-50 small">
                Pusat layanan akademik, penjadwalan, jurnal KBM digital, monitoring pembelajaran, dan dokumen resmi kurikulum.
            </p>
        </div>
        <div class="text-lg-end" style="z-index: 1;">
            <div class="text-white-50 small mb-1">Hari & Tanggal Real-time</div>
            <div class="h5 fw-bold text-white mb-2 outfit">
                <i class="bi bi-clock-history text-warning me-1"></i> <?= $today_formatted ?? date('l, d F Y') ?>
            </div>
            <?php if (!empty($is_kurikulum)): ?>
                <a href="<?= base_url('kurikulum/periode') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">
                    <i class="bi bi-gear-fill me-1"></i> Kelola Periode Blok
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Navigasi Menu Cepat Kurikulum Center -->
<div class="kc-nav-pills">
    <a href="<?= base_url('kurikulum') ?>" class="kc-nav-item <?= in_array($active_page, ['index', '']) ? 'active' : '' ?>">
        <i class="bi bi-grid-fill"></i> Dashboard
    </a>
    <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="kc-nav-item <?= $active_page == 'jadwal_guru' ? 'active' : '' ?>">
        <i class="bi bi-person-workspace"></i> Jadwal Guru
    </a>
    <a href="<?= base_url('kurikulum/jadwal_kelas') ?>" class="kc-nav-item <?= $active_page == 'jadwal_kelas' ? 'active' : '' ?>">
        <i class="bi bi-collection"></i> Jadwal Kelas
    </a>
    <a href="<?= base_url('kurikulum/jadwal_ruang') ?>" class="kc-nav-item <?= $active_page == 'jadwal_ruang' ? 'active' : '' ?>">
        <i class="bi bi-door-open"></i> Jadwal Ruang
    </a>
    <a href="<?= base_url('kurikulum/jurnal') ?>" class="kc-nav-item <?= in_array($active_page, ['jurnal', 'isi_jurnal']) ? 'active' : '' ?>">
        <i class="bi bi-journal-bookmark-fill"></i> Jurnal KBM
    </a>
    <?php if (!empty($is_kurikulum)): ?>
        <a href="<?= base_url('kurikulum/monitoring_jurnal') ?>" class="kc-nav-item <?= $active_page == 'monitoring_jurnal' ? 'active' : '' ?>">
            <i class="bi bi-broadcast text-danger"></i> Monitoring Jurnal
        </a>
    <?php endif; ?>
    <a href="<?= base_url('kurikulum/dokumen') ?>" class="kc-nav-item <?= $active_page == 'dokumen' ? 'active' : '' ?>">
        <i class="bi bi-folder2-open"></i> Dokumen Kurikulum
    </a>
    <a href="<?= base_url('dok_akademik') ?>" class="kc-nav-item">
        <i class="bi bi-diagram-3-fill text-primary"></i> CP, TP &amp; ATP
    </a>
    <a href="<?= base_url('kurikulum/pengumuman') ?>" class="kc-nav-item <?= $active_page == 'pengumuman' ? 'active' : '' ?>">
        <i class="bi bi-megaphone"></i> Pengumuman
    </a>
    <?php if (!empty($is_kurikulum)): ?>
        <a href="<?= base_url('kurikulum/periode') ?>" class="kc-nav-item <?= $active_page == 'periode' ? 'active' : '' ?>">
            <i class="bi bi-sliders"></i> Konteks Periode
        </a>
    <?php endif; ?>
</div>
