<style>
    .absensi-container {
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
    
    .ekskul-absensi-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }
    
    .ekskul-absensi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .ekskul-absensi-card.sudah-absen {
        border: 2px solid #10b981;
    }
    
    .ekskul-absensi-card.belum-absen {
        border: 2px solid #f59e0b;
    }
    
    @media (max-width: 768px) {
        .absensi-container {
            padding: 1rem 0.75rem;
        }
        
        .info-card {
            padding: 1.25rem 1rem;
        }
        
        .ekskul-absensi-card {
            margin-bottom: 0.75rem;
        }
    }
</style>

<div class="absensi-container">
    <!-- Header -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="mb-2 fw-bold">
                    <i class="bi bi-check-circle me-2 text-primary"></i>
                    Absensi Ekskul
                </h2>
                <p class="text-muted mb-0">Absensi kehadiran ekskul hari ini</p>
            </div>
            <span class="badge bg-primary fs-6 px-3 py-2">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d M Y') ?>
            </span>
        </div>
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
                        <?= html_escape(isset($siswa['rombel_nama']) ? $siswa['rombel_nama'] : '-') ?> | 
                        <i class="bi bi-card-text me-2"></i>
                        NIM: <?= html_escape($siswa['nim']) ?>
                    </p>
                </div>
                <div class="text-center text-md-end">
                    <div id="currentTime" class="badge bg-white bg-opacity-20 text-white fs-6 px-3 py-2">
                        <i class="bi bi-clock me-1"></i>
                        <span id="timeDisplay"><?= date('H:i:s') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scanner Action -->
    <div class="mb-4">
        <button type="button" class="btn w-100 py-3 text-white shadow-sm" style="background: linear-gradient(135deg, var(--qr-primary, #4f46e5), #3730a3); border-radius: 16px; font-weight: bold; font-size: 1.1rem; border: none;" data-bs-toggle="modal" data-bs-target="#qrScannerModal">
            <i class="bi bi-camera-fill me-2 fs-4 align-middle"></i> Buka Kamera & Scan QR Absensi
        </button>
    </div>

    <!-- Ekskul Terdaftar untuk Absensi -->
    <?php if (!empty($ekskul_terdaftar)): ?>
        <div class="row g-3">
            <?php foreach ($ekskul_terdaftar as $ekskul): ?>
                <div class="col-12 col-md-6">
                    <div class="ekskul-absensi-card <?= isset($absen_hari_ini[$ekskul->ekskul_id]) && $absen_hari_ini[$ekskul->ekskul_id] ? 'sudah-absen' : 'belum-absen' ?>">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-2 fw-semibold">
                                        <i class="bi bi-bookmark-star me-2 text-primary"></i>
                                        <?= html_escape($ekskul->ekskul_nama) ?>
                                    </h5>
                                    <?php if (!empty($ekskul->pembina)): ?>
                                        <p class="text-muted small mb-0">
                                            <i class="bi bi-person-badge me-1"></i>
                                            Pembina: <?= html_escape($ekskul->pembina) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <?php if (isset($absen_hari_ini[$ekskul->ekskul_id]) && $absen_hari_ini[$ekskul->ekskul_id]): ?>
                                    <span class="badge bg-success fs-6">
                                        <i class="bi bi-check-circle me-1"></i>Sudah Absen
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark fs-6">
                                        <i class="bi bi-clock me-1"></i>Belum Absen
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (isset($absen_hari_ini[$ekskul->ekskul_id]) && $absen_hari_ini[$ekskul->ekskul_id]): ?>
                                <div class="alert alert-success mb-0">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                        <div>
                                            <strong class="d-block">Anda sudah melakukan absensi hari ini.</strong>
                                            <small class="d-block mt-1">Terima kasih atas kehadiran Anda di ekskul <?= html_escape($ekskul->ekskul_nama) ?>.</small>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="d-grid">
                                    <button type="button" 
                                            class="btn btn-outline-secondary w-100 disabled" 
                                            title="Absensi manual dinonaktifkan, gunakan Scan QR">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Absen Manual Dinonaktifkan
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5 px-3">
            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
            <p class="text-muted mt-3 mb-2">Anda belum terdaftar di ekskul manapun.</p>
            <a href="<?= base_url('ekskul/pendaftaran') ?>" class="btn btn-primary">
                <i class="bi bi-clipboard-check me-2"></i>Daftar Ekskul
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Scanner QR -->
<div class="modal fade" id="qrScannerModal" tabindex="-1" aria-labelledby="qrScannerModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold mb-0" id="qrScannerModalLabel">
                    <i class="bi bi-qr-code-scan me-2"></i>Scan QR Absensi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="closeScannerBtn"></button>
            </div>
            <div class="modal-body p-0 bg-dark position-relative">
                <div id="reader" style="width: 100%; border: none;"></div>
                <div id="scannerOverlay" class="position-absolute top-50 start-50 translate-middle text-white text-center w-100" style="display: none; background: rgba(0,0,0,0.7); height: 100%; z-index: 10; align-items: center; justify-content: center; flex-direction: column;">
                    <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="fw-bold">Memproses Absensi...</h5>
                    <p class="small text-white-50">Mohon tunggu sebentar</p>
                </div>
            </div>
            <div class="modal-footer bg-dark border-0 p-3 justify-content-center">
                <p class="text-white-50 small mb-0"><i class="bi bi-info-circle me-1"></i> Arahkan kamera ke QR Code yang ditampilkan oleh guru pembina.</p>
            </div>
        </div>
    </div>
</div>

<!-- Load HTML5 QR Code Scanner -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Update waktu realtime
    function updateTime() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('timeDisplay').textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateTime, 1000);

    // QR Scanner Logic
    let html5QrcodeScanner;
    const scannerModal = document.getElementById('qrScannerModal');
    
    // Inisialisasi scanner saat modal dibuka
    scannerModal.addEventListener('shown.bs.modal', function () {
        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 10, 
                qrbox: {width: 250, height: 250},
                aspectRatio: 1.0,
                supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
            }, 
            /* verbose= */ false
        );
        
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    });

    // Hentikan scanner saat modal ditutup
    scannerModal.addEventListener('hidden.bs.modal', function () {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().catch(error => {
                console.error("Failed to clear html5QrcodeScanner. ", error);
            });
        }
        document.getElementById('scannerOverlay').style.display = 'none';
    });

    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan scan agar tidak multiple request
        if (html5QrcodeScanner) {
            html5QrcodeScanner.pause();
        }
        
        // Tampilkan loading overlay
        document.getElementById('scannerOverlay').style.display = 'flex';
        
        // Cek apakah hasil scan adalah URL yang valid untuk sistem kita
        // Format yang diharapkan: http(s)://domain/sasti_v5/ekskul/scan/{token}
        if (decodedText.includes('/ekskul/scan/')) {
            // Redirect langsung ke URL tersebut
            // Controller akan memproses dan menampilkan hasilnya (berhasil/gagal)
            window.location.href = decodedText;
        } else {
            // Bukan QR code dari sistem ini
            Swal.fire({
                icon: 'error',
                title: 'QR Code Tidak Valid',
                text: 'QR Code yang discan bukan untuk sistem absensi ekskul ini.',
                confirmButtonColor: '#0d6efd'
            }).then(() => {
                // Resume scanning
                document.getElementById('scannerOverlay').style.display = 'none';
                if (html5QrcodeScanner) {
                    html5QrcodeScanner.resume();
                }
            });
        }
    }

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning.
        // console.warn(`Code scan error = ${error}`);
    }

    // Auto buka scanner jika ada URL param ?scan=1
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('scan') === '1') {
            const scannerModalInstance = new bootstrap.Modal(document.getElementById('qrScannerModal'));
            scannerModalInstance.show();
        }
    });
</script>

