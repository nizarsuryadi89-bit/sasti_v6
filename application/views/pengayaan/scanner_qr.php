<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold outfit text-dark mb-1">Scanner Absensi: <?= htmlspecialchars($jadwal->nama_kelas) ?></h3>
            <p class="text-muted mb-0">Tanggal: <?= date('d F Y', strtotime($jadwal->tanggal)) ?> | Waktu: <?= substr($jadwal->jam_mulai, 0, 5) ?> - <?= substr($jadwal->jam_selesai, 0, 5) ?></p>
        </div>
        <a href="<?= base_url('pengayaan/jadwal_guru') ?>" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="bi bi-x-lg me-2"></i>Tutup Scanner
        </a>
    </div>

    <div class="row g-4">
        <!-- Kamera Scanner -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                    <h5 class="fw-bold text-primary"><i class="bi bi-camera-video-fill me-2"></i>Arahkan QR ke Kamera</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <div id="reader" style="width: 100%; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);"></div>
                    <div class="mt-4">
                        <select id="cameraSelect" class="form-select rounded-pill w-75 mx-auto mb-3" style="display: none;">
                            <option value="">-- Pilih Kamera --</option>
                        </select>
                        <button id="btnStart" class="btn btn-primary rounded-pill px-5 shadow-sm fw-bold">Mulai Kamera</button>
                        <button id="btnStop" class="btn btn-danger rounded-pill px-5 shadow-sm fw-bold" style="display: none;">Hentikan Kamera</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Scan -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success"><i class="bi bi-clock-history me-2"></i>Riwayat Scan Real-time</h5>
                    <span class="badge bg-success rounded-pill" id="countHadir"><?= count($riwayat_absen) ?> Hadir</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush" id="riwayatList" style="max-height: 500px; overflow-y: auto;">
                        <?php if(empty($riwayat_absen)): ?>
                            <div class="text-center py-5 text-muted" id="emptyRiwayat">Belum ada siswa yang discan.</div>
                        <?php endif; ?>

                        <?php foreach($riwayat_absen as $r): ?>
                        <div class="list-group-item border-0 border-bottom px-4 py-3 d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 flex-shrink-0" style="width: 40px; height: 40px;">
                                <i class="bi bi-check-lg fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($r->nama_siswa) ?></h6>
                                <div class="small text-muted"><?= htmlspecialchars($r->rombel_nama) ?></div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-light text-dark border"><?= date('H:i:s', strtotime($r->waktu_scan)) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notifikasi (Mirip Alert Swal tapi lebih cepat) -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090">
  <div id="scanToast" class="toast align-items-center border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 12px;">
    <div class="d-flex">
      <div class="toast-body text-white fw-bold d-flex align-items-center" id="toastMessage">
        <!-- Message Goes Here -->
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- Include HTML5-QRCode Library via CDN -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let html5QrCode;
    const cameraIdSelect = document.getElementById('cameraSelect');
    const btnStart = document.getElementById('btnStart');
    const btnStop = document.getElementById('btnStop');
    
    // Toast setup
    const toastEl = document.getElementById('scanToast');
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    const toastMessage = document.getElementById('toastMessage');

    let isScanning = false;
    let lastScannedCode = '';
    let scanTimeout;

    // Load available cameras
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            cameraIdSelect.style.display = 'inline-block';
            devices.forEach(device => {
                const option = document.createElement('option');
                option.value = device.id;
                option.text = device.label || `Camera ${cameraIdSelect.length}`;
                cameraIdSelect.appendChild(option);
            });
            // Auto select back camera if available, else first
            let backCamera = devices.find(d => d.label.toLowerCase().includes('back') || d.label.toLowerCase().includes('belakang'));
            if(backCamera) {
                cameraIdSelect.value = backCamera.id;
            } else {
                cameraIdSelect.value = devices[0].id;
            }
        }
    }).catch(err => {
        console.error("Error getting cameras", err);
    });

    function showToast(message, type) {
        toastEl.className = 'toast align-items-center border-0 shadow-lg';
        if (type === 'success') {
            toastEl.classList.add('bg-success');
            toastMessage.innerHTML = '<i class="bi bi-check-circle-fill me-2 fs-5"></i>' + message;
        } else if (type === 'warning') {
            toastEl.classList.add('bg-warning', 'text-dark');
            toastMessage.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>' + message;
        } else {
            toastEl.classList.add('bg-danger');
            toastMessage.innerHTML = '<i class="bi bi-x-circle-fill me-2 fs-5"></i>' + message;
        }
        
        // Remove text-white if warning so it's readable
        if(type === 'warning') {
            toastMessage.classList.remove('text-white');
        } else {
            toastMessage.classList.add('text-white');
        }

        toast.show();
    }

    function addHistoryItem(data) {
        const emptyState = document.getElementById('emptyRiwayat');
        if(emptyState) emptyState.remove();

        const list = document.getElementById('riwayatList');
        const itemHtml = `
            <div class="list-group-item border-0 border-bottom px-4 py-3 d-flex align-items-center bg-success bg-opacity-10" style="transition: all 0.5s;">
                <div class="bg-success text-white rounded-circle d-flex justify-content-center align-items-center me-3 flex-shrink-0" style="width: 40px; height: 40px;">
                    <i class="bi bi-check-lg fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-0 text-dark">${data.nama}</h6>
                    <div class="small text-muted">${data.kelas}</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-success text-white border border-success">${data.waktu}</span>
                </div>
            </div>
        `;
        list.insertAdjacentHTML('afterbegin', itemHtml);
        
        // Update count
        const countBadge = document.getElementById('countHadir');
        let currentCount = parseInt(countBadge.innerText);
        countBadge.innerText = (currentCount + 1) + ' Hadir';
    }

    function processQRCode(qrData) {
        // Prevent duplicate fast scanning of the same code
        if (qrData === lastScannedCode) return;
        lastScannedCode = qrData;
        
        // Reset last scanned after 3 seconds so they can scan again if needed
        clearTimeout(scanTimeout);
        scanTimeout = setTimeout(() => { lastScannedCode = ''; }, 3000);

        // Send to backend via AJAX
        const formData = new FormData();
        formData.append('id_jadwal', '<?= $jadwal->id_jadwal ?>');
        formData.append('qr_data', qrData);

        fetch('<?= base_url('pengayaan/proses_scan_qr') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                showToast(res.message, 'success');
                addHistoryItem(res.data);
                
                // Beep sound
                const audio = new Audio('<?= base_url("assets/sounds/beep-success.mp3") ?>');
                audio.play().catch(e => console.log('Audio blocked by browser'));
            } else if (res.status === 'warning') {
                showToast(res.message, 'warning');
                const audio = new Audio('<?= base_url("assets/sounds/beep-warning.mp3") ?>');
                audio.play().catch(e => {});
            } else {
                showToast(res.message, 'error');
                const audio = new Audio('<?= base_url("assets/sounds/beep-error.mp3") ?>');
                audio.play().catch(e => {});
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan jaringan.', 'error');
        });
    }

    btnStart.addEventListener('click', () => {
        const cameraId = cameraIdSelect.value;
        if (!cameraId) {
            alert("Silakan pilih kamera terlebih dahulu.");
            return;
        }

        html5QrCode = new Html5Qrcode("reader");
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        html5QrCode.start(cameraId, config, (decodedText) => {
            processQRCode(decodedText);
        }, (errorMessage) => {
            // parse error, ignore
        })
        .then(() => {
            isScanning = true;
            btnStart.style.display = 'none';
            cameraIdSelect.style.display = 'none';
            btnStop.style.display = 'inline-block';
        })
        .catch((err) => {
            console.error(err);
            alert("Gagal mengakses kamera. Pastikan izin kamera diberikan.");
        });
    });

    btnStop.addEventListener('click', () => {
        if (html5QrCode && isScanning) {
            html5QrCode.stop().then(() => {
                isScanning = false;
                btnStart.style.display = 'inline-block';
                cameraIdSelect.style.display = 'inline-block';
                btnStop.style.display = 'none';
            }).catch(err => {
                console.error("Failed to stop", err);
            });
        }
    });
});
</script>
