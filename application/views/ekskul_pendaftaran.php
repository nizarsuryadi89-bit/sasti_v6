<style>
    .ekskul-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem 1rem;
    }
    
    .info-card {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
    }
    
    .ekskul-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }
    
    .ekskul-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border-color: #3b82f6;
    }
    
    .ekskul-terdaftar-card {
        border: 2px solid #10b981;
        border-radius: 12px;
        background: white;
        height: 100%;
    }
    
    .content-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: white;
        overflow: hidden;
    }
    
    .content-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }
    
    @media (max-width: 768px) {
        .ekskul-container {
            padding: 1rem 0.75rem;
        }
        
        .info-card {
            padding: 1.25rem 1rem;
        }
        
        .ekskul-card,
        .ekskul-terdaftar-card {
            margin-bottom: 0.75rem;
        }
        
        .content-card .card-header {
            padding: 1rem;
        }
    }
</style>

<div class="ekskul-container">
    <!-- Header -->
    <div class="mb-4">
        <h2 class="mb-2 fw-bold">
            <i class="bi bi-clipboard-check me-2 text-primary"></i>
            Pendaftaran Ekskul
        </h2>
        <p class="text-muted mb-0">Daftar ekskul yang tersedia di sekolah</p>
    </div>

    <!-- Info Siswa -->
    <div class="mb-4">
        <div class="info-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="flex-grow-1 mb-2 mb-md-0">
                    <h5 class="mb-2 fw-bold">
                        <i class="bi bi-person-circle me-2"></i>
                        <?= html_escape($siswa['nama']) ?>
                    </h5>
                    <p class="mb-0 opacity-90 small">
                        <i class="bi bi-building me-2"></i>
                        <?= html_escape($siswa['rombel_nama'] ?? '-') ?> | 
                        <i class="bi bi-card-text me-2"></i>
                        NIM: <?= html_escape($siswa['nim']) ?>
                    </p>
                </div>
                <div class="text-center text-md-end">
                    <div class="badge bg-white bg-opacity-20 text-white fs-6 px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Terdaftar: <?= $jumlah_terdaftar ?>/<?= $max_ekskul ?> Ekskul
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ekskul yang Sudah Terdaftar -->
    <?php if (!empty($ekskul_terdaftar)): ?>
    <div class="mb-4">
        <div class="content-card border-success border-2">
            <div class="card-header">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    Ekskul yang Sudah Terdaftar
                </h5>
            </div>
            <div class="card-body p-3">
                <div class="row g-3">
                    <?php 
                    $nim_siswa = is_array($siswa) ? ($siswa['nim'] ?? $this->session->userdata('username')) : (is_object($siswa) ? ($siswa->nim ?? $this->session->userdata('username')) : $this->session->userdata('username'));
                    ?>
                    <?php foreach ($ekskul_terdaftar as $ekskul): ?>
                        <?php
                        $is_ketua = (!empty($ekskul->ketua_nis) && $ekskul->ketua_nis == $nim_siswa);
                        $is_pengurus = ($is_ketua || 
                                        (!empty($ekskul->wakil_nis) && $ekskul->wakil_nis == $nim_siswa) || 
                                        (!empty($ekskul->sekretaris_nis) && $ekskul->sekretaris_nis == $nim_siswa) || 
                                        (!empty($ekskul->bendahara_nis) && $ekskul->bendahara_nis == $nim_siswa) || 
                                        (isset($ekskul->jabatan_id) && in_array(strtolower(trim($ekskul->jabatan_id)), ['ketua', 'ketua ekskul', 'wakil ketua', 'sekretaris', 'bendahara', 'pengurus'])));
                        $jabatan_label = $is_ketua ? 'Ketua Ekskul' : (!empty($ekskul->jabatan_id) && $ekskul->jabatan_id != 'Anggota' ? $ekskul->jabatan_id : ($is_pengurus ? 'Pengurus' : 'Anggota'));
                        ?>
                        <div class="col-12 col-md-6">
                            <div class="ekskul-terdaftar-card <?= $is_pengurus ? 'border-primary' : '' ?>">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0 fw-semibold">
                                            <i class="bi bi-star-fill text-warning me-2"></i>
                                            <?= html_escape($ekskul->ekskul_nama) ?>
                                        </h6>
                                        <?php if ($is_pengurus): ?>
                                            <span class="badge bg-warning text-dark"><i class="bi bi-shield-check me-1"></i><?= $jabatan_label ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Terdaftar</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($ekskul->deskripsi)): ?>
                                        <p class="card-text text-muted small mb-2">
                                            <?= html_escape($ekskul->deskripsi) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (!empty($ekskul->pembina)): ?>
                                        <p class="card-text mb-3">
                                            <small class="text-muted">
                                                <i class="bi bi-person-badge me-1"></i>
                                                Pembina: <?= html_escape($ekskul->pembina) ?>
                                            </small>
                                        </p>
                                    <?php endif; ?>
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('ekskul/detail/' . $ekskul->ekskul_id) ?>" class="btn <?= $is_pengurus ? 'btn-primary' : 'btn-outline-primary' ?> btn-sm flex-grow-1 fw-semibold">
                                            <i class="bi <?= $is_pengurus ? 'bi-gear-fill' : 'bi-eye' ?> me-1"></i> <?= $is_pengurus ? 'Kelola Ekskul (' . $jabatan_label . ')' : 'Detail Ekskul' ?>
                                        </a>
                                        <?php if (!$is_ketua): ?>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="hapusPendaftaran(<?= $ekskul->ekskul_id ?>, '<?= html_escape($ekskul->ekskul_nama) ?>')" title="Hapus Pendaftaran">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Ekskul yang Tersedia -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-list-ul me-2 text-primary"></i>
                Ekskul yang Tersedia
                <?php if ($jumlah_terdaftar >= $max_ekskul): ?>
                    <span class="badge bg-warning text-dark ms-2">Batas Maksimal Tercapai</span>
                <?php endif; ?>
            </h5>
        </div>
        <div class="card-body p-3">
            <?php if (!empty($ekskul_available)): ?>
                <?php if ($jumlah_terdaftar >= $max_ekskul): ?>
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Anda sudah mencapai batas maksimal <?= $max_ekskul ?> ekskul. Hapus salah satu ekskul terlebih dahulu untuk mendaftar ekskul baru.
                    </div>
                <?php endif; ?>
                
                <div class="row g-3">
                    <?php foreach ($ekskul_available as $ekskul): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="ekskul-card">
                                <div class="card-body p-3">
                                    <h6 class="card-title fw-semibold mb-2">
                                        <i class="bi bi-bookmark-star me-2 text-primary"></i>
                                        <?= html_escape($ekskul->ekskul_nama) ?>
                                    </h6>
                                    <?php if (!empty($ekskul->deskripsi)): ?>
                                        <p class="card-text text-muted small mb-3">
                                            <?= html_escape($ekskul->deskripsi) ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <?php if (!empty($ekskul->guru_namalengkap)): ?>
                                            <small class="text-muted d-block mb-1">
                                                <i class="bi bi-person-badge me-1"></i>
                                                Pembina: <?= html_escape($ekskul->guru_namalengkap) ?>
                                            </small>
                                        <?php endif; ?>
                                        <?php if (!empty($ekskul->nama_pelatih)): ?>
                                            <small class="text-muted d-block mb-1">
                                                <i class="bi bi-person me-1"></i>
                                                Pelatih: <?= html_escape($ekskul->nama_pelatih) ?>
                                            </small>
                                        <?php endif; ?>
                                        <small class="text-muted d-block">
                                            <i class="bi bi-people me-1"></i>
                                            Anggota: <?= number_format($ekskul->jumlah_anggota ?? 0) ?> siswa
                                        </small>
                                    </div>
                                    
                                    <?php if ($jumlah_terdaftar < $max_ekskul): ?>
                                        <form action="<?= base_url('ekskul/daftar') ?>" method="post">
                                            <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                                            <button type="submit" class="btn btn-primary btn-sm w-100" onclick="return confirm('Yakin ingin mendaftar ke ekskul <?= html_escape($ekskul->ekskul_nama) ?>?')">
                                                <i class="bi bi-plus-circle me-1"></i> Daftar
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                                            <i class="bi bi-lock me-1"></i> Batas Maksimal
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 px-3">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mt-3 mb-0">
                        <?php if ($jumlah_terdaftar > 0): ?>
                            Anda sudah terdaftar di semua ekskul yang tersedia.
                        <?php else: ?>
                            Belum ada ekskul yang tersedia untuk didaftar.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Form untuk hapus pendaftaran -->
<form id="formHapus" action="" method="post" style="display: none;">
    <input type="hidden" name="confirm" value="1">
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function hapusPendaftaran(ekskul_id, ekskul_nama) {
        Swal.fire({
            title: 'Hapus Pendaftaran?',
            html: `Yakin ingin menghapus pendaftaran dari ekskul <strong>${ekskul_nama}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke URL hapus
                window.location.href = '<?= base_url('ekskul/hapus_daftar/') ?>' + ekskul_id;
            }
        });
    }
</script>
