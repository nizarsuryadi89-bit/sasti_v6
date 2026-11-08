<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Persuratan Kedinasan</li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="bi bi-file-earmark-text-fill text-primary me-2"></i> Manajemen Persuratan Sekolah
            </h3>
            <p class="text-muted small mb-0">Pengelolaan nomor surat berurutan, surat tugas guru, surat dispensasi, dan surat keterangan resmi.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <!-- Dropdown Buat Surat -->
            <div class="dropdown">
                <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm dropdown-toggle d-flex align-items-center gap-2"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Buat Surat Baru</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 p-2">
                    <li>
                        <a class="dropdown-item py-2 rounded-2" href="<?= base_url('persuratan/buat/tugas_guru') ?>">
                            <i class="bi bi-person-workspace text-primary me-2"></i> Surat Tugas Guru / GTK
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 rounded-2" href="<?= base_url('persuratan/buat/keterangan_guru') ?>">
                            <i class="bi bi-person-check text-info me-2"></i> Surat Keterangan Aktif Bertugas Guru
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 rounded-2" href="<?= base_url('persuratan/buat/dispen_siswa') ?>">
                            <i class="bi bi-mortarboard text-warning me-2"></i> Surat Dispensasi Siswa
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 rounded-2" href="<?= base_url('persuratan/buat/keterangan_siswa') ?>">
                            <i class="bi bi-file-earmark-check text-success me-2"></i> Surat Keterangan Siswa
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-2 rounded-2" href="<?= base_url('persuratan/buat/umum') ?>">
                            <i class="bi bi-file-text text-secondary me-2"></i> Surat Dinas Umum / Lainnya
                        </a>
                    </li>
                </ul>
            </div>

            <a href="<?= base_url('persuratan/setting') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold d-flex align-items-center gap-2"
                title="Setting Format & Counter Nomor Surat">
                <i class="bi bi-gear-fill"></i>
                <span class="d-none d-sm-inline">Setting Nomor</span>
            </a>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 h-100" style="background: linear-gradient(135deg, #001744 0%, #002366 100%); color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small text-white-50 text-uppercase d-block mb-1" style="font-size: 0.75rem;">Total Surat Keluar</span>
                        <h2 class="fw-bold mb-0"><?= number_format($stats['total'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-white bg-opacity-10 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-archive-fill text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem;">Surat Tugas Guru</span>
                        <h2 class="fw-bold text-primary mb-0"><?= number_format($stats['tugas_guru'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-workspace text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem;">Surat Dispensasi</span>
                        <h2 class="fw-bold text-warning mb-0"><?= number_format($stats['dispen_siswa'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-mortarboard text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem;">Surat Keterangan</span>
                        <h2 class="fw-bold text-success mb-0"><?= number_format($stats['keterangan_siswa'] ?? 0) ?></h2>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-file-earmark-check text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CARD TABLE -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 py-3 px-4">
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Filter Tabs -->
                <div class="col-lg-7 col-md-6">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= base_url('persuratan') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= empty($jenis_filter) ? 'btn-primary' : 'btn-light border' ?>">
                            Semua Surat
                        </a>
                        <a href="<?= base_url('persuratan?jenis=tugas_guru') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= ($jenis_filter === 'tugas_guru') ? 'btn-primary' : 'btn-light border' ?>">
                            Tugas Guru
                        </a>
                        <a href="<?= base_url('persuratan?jenis=keterangan_guru') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= ($jenis_filter === 'keterangan_guru') ? 'btn-primary' : 'btn-light border' ?>">
                            Keterangan Guru
                        </a>
                        <a href="<?= base_url('persuratan?jenis=dispen_siswa') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= ($jenis_filter === 'dispen_siswa') ? 'btn-primary' : 'btn-light border' ?>">
                            Dispensasi Siswa
                        </a>
                        <a href="<?= base_url('persuratan?jenis=keterangan_siswa') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= ($jenis_filter === 'keterangan_siswa') ? 'btn-primary' : 'btn-light border' ?>">
                            Keterangan Siswa
                        </a>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="col-lg-5 col-md-6">
                    <form action="<?= base_url('persuratan') ?>" method="get" class="position-relative">
                        <?php if (!empty($jenis_filter)): ?>
                            <input type="hidden" name="jenis" value="<?= htmlspecialchars($jenis_filter) ?>">
                        <?php endif; ?>
                        <input type="text" name="q" class="form-control rounded-pill pe-5 py-2 ps-3 border"
                            placeholder="Cari nomor surat, perihal, nama..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                        <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y me-1 rounded-circle p-1 text-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th class="ps-4" style="width: 60px;">No</th>
                            <th>Nomor Surat & Tanggal</th>
                            <th>Jenis Surat</th>
                            <th>Perihal / Kegiatan</th>
                            <th>Penerima / Sasaran</th>
                            <th class="text-center" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($surat_list)): ?>
                            <?php $no = 1; foreach ($surat_list as $s): ?>
                                <?php
                                $badge_class = 'bg-secondary';
                                $badge_text = 'Umum';
                                if ($s->jenis_surat === 'tugas_guru') {
                                    $badge_class = 'bg-primary';
                                    $badge_text = 'Tugas Guru';
                                } elseif ($s->jenis_surat === 'keterangan_guru') {
                                    $badge_class = 'bg-info text-dark';
                                    $badge_text = 'Ket. Guru';
                                } elseif ($s->jenis_surat === 'dispen_siswa') {
                                    $badge_class = 'bg-warning text-dark';
                                    $badge_text = 'Dispensasi';
                                } elseif ($s->jenis_surat === 'keterangan_siswa') {
                                    $badge_class = 'bg-success';
                                    $badge_text = 'Ket. Siswa';
                                }
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <code class="fw-bold text-primary d-block fs-6"><?= htmlspecialchars($s->nomor_surat) ?></code>
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($s->tanggal_surat)) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill <?= $badge_class ?> px-2 py-1 small">
                                            <?= $badge_text ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-dark d-block"><?= htmlspecialchars($s->perihal) ?></strong>
                                        <?php if (!empty($s->kegiatan)): ?>
                                            <small class="text-muted d-block text-truncate" style="max-width: 320px;">
                                                <i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($s->kegiatan) ?> 
                                                <?= !empty($s->tempat_pelaksanaan) ? ' - ' . htmlspecialchars($s->tempat_pelaksanaan) : '' ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($s->total_penerima > 0): ?>
                                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                                <i class="bi bi-people-fill me-1 text-primary"></i> <?= $s->total_penerima ?> Penerima
                                            </span>
                                        <?php elseif (!empty($s->tujuan_surat)): ?>
                                            <span class="text-muted small"><?= htmlspecialchars($s->tujuan_surat) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="d-inline-flex gap-1">
                                            <!-- Tombol Cetak A4 -->
                                            <a href="<?= base_url('persuratan/cetak/' . $s->id) ?>" target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1" title="Cetak Surat Resmi A4">
                                                <i class="bi bi-printer-fill me-1"></i> Cetak
                                            </a>
                                            <!-- Tombol Edit -->
                                            <a href="<?= base_url('persuratan/edit/' . $s->id) ?>"
                                                class="btn btn-sm btn-light rounded-pill px-2 py-1 text-secondary" title="Edit Surat">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <!-- Tombol Hapus -->
                                            <a href="<?= base_url('persuratan/hapus/' . $s->id) ?>"
                                                class="btn btn-sm btn-light rounded-pill px-2 py-1 text-danger btn-hapus-surat"
                                                title="Hapus Surat" data-nomor="<?= htmlspecialchars($s->nomor_surat) ?>">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x fs-1 opacity-50 d-block mb-2"></i>
                                    <h6>Belum Ada Arsip Surat Keluar</h6>
                                    <p class="small text-muted mb-3">Mulai buat surat tugas guru, surat dispensasi, atau surat keterangan baru sekarang.</p>
                                    <a href="<?= base_url('persuratan/buat/tugas_guru') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-semibold">
                                        <i class="bi bi-plus-circle me-1"></i> Buat Surat Tugas Pertama
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-hapus-surat').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const nomor = this.getAttribute('data-nomor');

            Swal.fire({
                title: 'Hapus Surat Keluar?',
                text: `Surat nomor "${nomor}" akan dihapus dari arsip resmi. Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
});
</script>
