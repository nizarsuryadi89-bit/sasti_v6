<style>
    .ecard-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    /* Premium Header */
    .ecard-hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.2);
    }

    .ecard-hero::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .ecard-hero-pattern {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        opacity: 0.05;
        background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
        background-size: 24px 24px;
    }

    /* Premium Kartu Pelajar */
    .kartu-premium-wrapper {
        max-width: 480px;
        margin: 0 auto;
        perspective: 1000px;
    }

    .kartu-pelajar {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .kartu-pelajar:hover {
        transform: translateY(-10px) rotateX(5deg);
        box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6);
    }

    .kartu-header {
        background: white;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .kartu-header-text {
        text-align: center;
        flex-grow: 1;
    }

    .kartu-header-text .gov { font-size: 8px; font-weight: 800; color: #1e293b; margin-bottom: 0; line-height: 1.2; }
    .kartu-header-text .school { font-size: 14px; font-weight: 900; color: #1e3c72; margin-bottom: 0; }

    .logo-img { width: 36px; height: 36px; object-fit: contain; }

    .kartu-body {
        padding: 2rem;
        position: relative;
        z-index: 2;
        color: white;
    }

    .foto-box {
        width: 120px;
        height: 150px;
        border-radius: 16px;
        border: 4px solid white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        overflow: hidden;
        margin: 0 auto 1.5rem;
        background: white;
    }

    .foto-box img { width: 100%; height: 100%; object-fit: cover; }

    .info-grid-premium {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .info-item-ecard {
        margin-bottom: 0.75rem;
        display: flex;
        flex-direction: column;
    }

    .info-item-ecard:last-child { margin-bottom: 0; }

    .info-label-ecard {
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        opacity: 0.7;
        margin-bottom: 2px;
    }

    .info-value-ecard {
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .card-title-rotated {
        position: absolute;
        top: 50%;
        right: -60px;
        transform: rotate(-90deg) translateY(-50%);
        font-size: 40px;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.05);
        white-space: nowrap;
        pointer-events: none;
    }

    /* Print styling */
    @media print {
        .no-print { display: none !important; }
        .ecard-body { padding: 0; background: white; }
        .kartu-premium-wrapper { margin: 0; max-width: none; }
        .kartu-pelajar { box-shadow: none; border: 1px solid #ddd; border-radius: 15px; }
    }

    /* SOP Card Styles */
    .sop-item-card {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #f1f5f9;
        display: flex;
    }

    .sop-number-box {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #4f46e5;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        margin-right: 1.25rem;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .ecard-body { padding: 1rem; }
        .ecard-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<div class="ecard-body">
    <!-- Header Section -->
    <div class="ecard-hero no-print">
        <div class="ecard-hero-pattern"></div>
        <div class="position-relative d-flex flex-column flex-md-row justify-content-between align-items-center" style="z-index: 1;">
            <div class="text-center text-md-start mb-4 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3 me-3">
                        <i class="bi bi-person-badge-fill fs-3"></i>
                    </div>
                    <h2 class="fw-bold mb-0">Identity E-Card</h2>
                </div>
                <p class="mb-3 opacity-90 fw-medium">Kartu Pelajar Digital Resmi SMA Negeri 4 Tasikmalaya.</p>
                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    <button class="btn btn-white bg-white text-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
                        <i class="bi bi-info-circle-fill me-1"></i> Panduan
                    </button>
                    <a href="<?= base_url('home') ?>" class="btn btn-outline-light rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            
            <div class="d-flex gap-3 no-print">
                <a href="<?= base_url('profile/cetak_kartu/' . $siswa['nim']) ?>" target="_blank" class="btn btn-success rounded-pill px-4 fw-bold shadow-lg">
                    <i class="bi bi-printer-fill me-2"></i> Cetak Fisik
                </a>
            </div>
        </div>
    </div>

    <div class="kartu-premium-wrapper">
        <?php if (!empty($siswa)): ?>
                <div class="kartu-pelajar">
                    <div class="card-title-rotated">STUDENT CARD</div>
                
                    <!-- Header Kartu -->
                    <div class="kartu-header">
                        <img src="<?= base_url('assets/logo_jabar.png') ?>" class="logo-img" onerror="this.src='https://sman4-tsm.sch.id/assets/img/logo_jabar.png'">
                        <div class="kartu-header-text">
                            <div class="gov">PEMERINTAH PROVINSI JAWA BARAT</div>
                            <div class="school">SMAN 4 TASIKMALAYA</div>
                            <div class="gov" style="font-size: 7px;">CABDIN PENDIDIKAN WILAYAH XII</div>
                        </div>
                        <img src="<?= base_url('assets/logo_patas.png') ?>" class="logo-img" onerror="this.src='https://sman4-tsm.sch.id/assets/img/logo.png'">
                    </div>

                    <!-- Body Kartu -->
                    <div class="kartu-body">
                        <div class="foto-box">
                            <?php
                            $foto = !empty($siswa['foto']) ? $siswa['foto'] : 'default.jpg';
                            $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                            if (!file_exists($foto_path) || empty($siswa['foto'])) {
                                $foto = 'default.jpg';
                            }
                            ?>
                            <img src="<?= base_url('assets/foto_siswa/' . htmlspecialchars($foto)) ?>" alt="Foto Siswa">
                        </div>

                        <div class="info-grid-premium">
                            <div class="info-item-ecard">
                                <span class="info-label-ecard">Nama Lengkap</span>
                                <span class="info-value-ecard"><?= htmlspecialchars($siswa['nama']) ?></span>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="info-item-ecard">
                                        <span class="info-label-ecard">NIM / NISN</span>
                                        <span class="info-value-ecard"><?= htmlspecialchars($siswa['nim']) ?></span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-item-ecard">
                                        <span class="info-label-ecard">Kelas</span>
                                        <span class="info-value-ecard"><?= htmlspecialchars($siswa['rombel_nama'] ?? '-') ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="info-item-ecard">
                                <span class="info-label-ecard">Tempat, Tgl Lahir</span>
                                <span class="info-value-ecard" style="font-size: 0.85rem;">
                                    <?= htmlspecialchars($siswa['tempat_lahir'] ?? '-') ?>, <?= !empty($siswa['tgl_lahir']) ? date('d/m/Y', strtotime($siswa['tgl_lahir'])) : '-' ?>
                                </span>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <p class="mb-0 fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 2px; opacity: 0.8;">Student Digital Identification</p>
                            <div class="mt-2 pt-2 border-top border-white border-opacity-10">
                                <small class="opacity-75" style="font-size: 8px;">SMAN 4 Tasikmalaya - Jl. Letkol R.E. Djaelani, Tasikmalaya</small>
                            </div>
                        </div>
                    </div>
                </div>
        <?php else: ?>
                <div class="p-card text-center py-5">
                    <i class="bi bi-exclamation-triangle-fill text-warning display-1 mb-4"></i>
                    <h4 class="fw-bold">Data Tidak Ditemukan</h4>
                    <p class="text-muted">Maaf, profil siswa belum tersedia di sistem.</p>
                </div>
        <?php endif; ?>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP E-Card -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check-fill me-2 text-primary"></i>Panduan E-Card</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-item-card">
                    <div class="sop-number-box">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Verifikasi Identitas</h6>
                        <p class="small text-muted mb-0">Pastikan Nama, NIM, dan Foto sudah benar. Segera lapor ke Tata Usaha jika data tidak sesuai.</p>
                    </div>
                </div>
                <div class="sop-item-card">
                    <div class="sop-number-box">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Fungsi Digital</h6>
                        <p class="small text-muted mb-0">Kartu ini sah digunakan sebagai identitas digital untuk akses layanan Internal SIAGA PATAS.</p>
                    </div>
                </div>
                <div class="sop-item-card">
                    <div class="sop-number-box">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pencetakan Fisik</h6>
                        <p class="small text-muted mb-0">Gunakan tombol "Cetak Fisik" untuk mencetak kartu pada media PVC atau kertas untuk penggunaan offline.</p>
                    </div>
                </div>
                <div class="sop-item-card">
                    <div class="sop-number-box">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Privasi Keamanan</h6>
                        <p class="small text-muted mb-0">Jangan bagikan screenshot atau akses akun Anda untuk mencegah penyalahgunaan identitas.</p>
                    </div>
                </div>

                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-patch-check-fill fs-4 text-primary me-3"></i>
                        <p class="small text-primary fw-medium mb-0">E-Card ini merupakan dokumen resmi sekolah SMA Negeri 4 Tasikmalaya.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Mengerti & Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>