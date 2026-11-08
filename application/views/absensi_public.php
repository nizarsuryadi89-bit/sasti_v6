<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi RFID - SASTI PATAS</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .absensi-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <!-- Navbar Public -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= base_url('absensi') ?>">
                <i class="bi bi-credit-card-2-front me-2"></i>
                Absensi RFID
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="<?= base_url('auth') ?>">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <div class="absensi-container">
        <div class="container-fluid px-3 px-md-4">
            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12 text-center text-white mb-3">

                    <div class="badge bg-white text-primary fs-6 px-3 py-2">
                        <i class="bi bi-calendar3 me-1"></i>
                        <?= date('d M Y') ?>
                    </div>
                </div>
            </div>

            <!-- RFID Reader Section -->
            <div class="row mb-4">
                <div class="col-12 col-lg-8 mx-auto">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5 text-center">
                            <div class="mb-4">
                                <!-- Camera View -->
                                <div class="position-relative mx-auto"
                                    style="width: 320px; height: 240px; border-radius: 15px; overflow: hidden; background: #000; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                                    <video id="video" width="320" height="240" autoplay
                                        style="width: 100%; height: 100%; object-fit: cover;"></video>
                                    <canvas id="canvas" width="320" height="240" style="display: none;"></canvas>
                                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center pointer-events-none"
                                        style="border: 2px solid rgba(255,255,255,0.5); border-radius: 15px;">
                                        <i class="bi bi-person-bounding-box text-white opacity-50"
                                            style="font-size: 5rem;"></i>
                                    </div>
                                    <div
                                        class="position-absolute bottom-0 start-0 w-100 text-center bg-dark bg-opacity-50 text-white p-1">
                                        <small id="face-status">AI Loading...</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 d-none">
                                <i class="bi bi-credit-card-2-front text-primary" style="font-size: 5rem;"></i>
                            </div>
                            <h3 class="mb-3 fw-bold">TAP KARTU RFID</h3>
                            <p class="text-muted mb-4">Tempelkan kartu siswa pada reader untuk melakukan absensi</p>

                            <form method="post" action="<?= base_url('absensi/input_absen_harian') ?>" id="rfidForm">
                                <div class="mb-4">
                                    <input type="text" class="form-control form-control-lg text-center fw-bold"
                                        id="rfid" name="rfid" placeholder="Tempelkan kartu di reader..." autofocus
                                        autocomplete="off" style="font-size: 2rem; letter-spacing: 3px; height: 80px;"
                                        required>
                                </div>
                                <div id="rfidStatus" class="mb-3"></div>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#manualModal">
                                    <i class="bi bi-keyboard me-1"></i>Lupa Kartu? Klik Disini
                                </button>
                            </form>

                            <!-- Status Display -->
                            <div id="statusDisplay" class="mt-4"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik Ringkas -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm bg-white bg-opacity-90">
                        <div class="card-body text-center p-3">
                            <i class="bi bi-check-circle-fill text-success fs-3 mb-2"></i>
                            <h5 class="mb-0 fw-bold text-success"><?= number_format($statistik['sudah_absen']) ?></h5>
                            <small class="text-muted">Sudah Absen</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm bg-white bg-opacity-90">
                        <div class="card-body text-center p-3">
                            <i class="bi bi-clock text-warning fs-3 mb-2"></i>
                            <h5 class="mb-0 fw-bold text-warning"><?= number_format($statistik['terlambat']) ?></h5>
                            <small class="text-muted">Terlambat</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm bg-white bg-opacity-90">
                        <div class="card-body text-center p-3">
                            <i class="bi bi-people-fill text-primary fs-3 mb-2"></i>
                            <h5 class="mb-0 fw-bold text-primary"><?= number_format($statistik['total_siswa']) ?></h5>
                            <small class="text-muted">Total Siswa</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm bg-white bg-opacity-90">
                        <div class="card-body text-center p-3">
                            <i class="bi bi-percent text-info fs-3 mb-2"></i>
                            <h5 class="mb-0 fw-bold text-info"><?= number_format($statistik['persentase'], 1) ?>%</h5>
                            <small class="text-muted">Kehadiran</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Absensi Terbaru -->
            <div class="row">
                <div class="col-12 col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm bg-white bg-opacity-90">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-clock-history me-2"></i>
                                Absensi Terbaru
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="tableAbsenTerbaru">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th>Nama Siswa</th>
                                            <th>NIM</th>
                                            <th>Kelas</th>
                                            <th class="text-center">Waktu</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyAbsenTerbaru">
                                        <?php if (!empty($absen_terbaru)): ?>
                                            <?php $no = 1;
                                            foreach ($absen_terbaru as $absen): ?>
                                                <tr>
                                                    <td class="text-center"><?= $no++ ?></td>
                                                    <td><?= html_escape($absen->nama ?? '-') ?></td>
                                                    <td><?= html_escape($absen->nim ?? '-') ?></td>
                                                    <td><?= html_escape($absen->rombel_nama ?? '-') ?></td>
                                                    <td class="text-center">
                                                        <span class="badge bg-info">
                                                            <?= date('H:i:s', strtotime($absen->jam)) ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($absen->keterangan == 'terlambat'): ?>
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="bi bi-clock me-1"></i>Terlambat
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-success">
                                                                <i class="bi bi-check-circle me-1"></i>Hadir
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    Belum ada absensi hari ini
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Manual Input Modal -->
            <div class="modal fade" id="manualModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-person-lines-fill me-2"></i>Absen Manual</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Cari Nama Siswa / NIM</label>
                                <input type="text" class="form-control" id="searchSiswa" placeholder="Ketik nama...">
                            </div>
                            <div class="list-group" id="searchResult" style="max-height: 200px; overflow-y: auto;">
                                <!-- Results go here -->
                                <div class="text-center text-muted small py-3">Ketik nama siswa untuk mencari</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        let rfidInput = document.getElementById('rfid');
        let rfidForm = document.getElementById('rfidForm');
        let statusDisplay = document.getElementById('statusDisplay');
        let rfidStatus = document.getElementById('rfidStatus');
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let stream = null;

        // Initialize Camera
        async function initCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true });
                video.srcObject = stream;
            } catch (err) {
                console.error("Error accessing camera: ", err);
                Swal.fire({
                    icon: 'warning',
                    title: 'Kamera Error',
                    text: 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.'
                });
            }
        }

        // Capture Photo
        function capturePhoto() {
            if (!stream) return null;

            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            return canvas.toDataURL('image/png');
        }

        // Auto-submit ketika RFID terdeteksi
        let rfidTimeout;
        rfidInput.addEventListener('input', function () {
            clearTimeout(rfidTimeout);
            rfidTimeout = setTimeout(function () {
                if (rfidInput.value.length >= 8) {
                    let photo = capturePhoto();
                    processRFID(rfidInput.value, photo);
                }
            }, 500);
        });

        // Process RFID via AJAX
        function processRFID(rfid, photo) {
            if (!rfid || rfid.length < 8) return;

            rfidStatus.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
            statusDisplay.innerHTML = '';

            let formData = new FormData();
            formData.append('rfid', rfid);
            if (photo) {
                formData.append('foto', photo);
            }

            fetch('<?= base_url('absensi/api_rfid_scan') ?>', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    rfidStatus.innerHTML = '';

                    if (data.success) {
                        let photoHtml = '';
                        if (data.absen.foto) {
                            photoHtml = `<img src="<?= base_url('assets/uploads/absensi/') ?>${data.absen.foto}" class="img-fluid rounded mb-3" style="max-height: 200px;" onerror="this.onerror=null;this.src='<?= base_url('assets/img/default-avatar.png') ?>';">`;
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Absensi Berhasil!',
                            html: `${photoHtml}<br>
                           <strong>${data.siswa.nama}</strong><br>
                           NIM: ${data.siswa.nim}<br>
                           Kelas: ${data.siswa.kelas}<br>
                           Waktu: ${data.absen.jam}<br>
                           Status: ${data.absen.status == 'terlambat' ? 'Terlambat' : 'Hadir'}`,
                            confirmButtonText: 'OK',
                            timer: 5000 // Tampil lebih lama biar kelihatan fotonya
                        });

                        updateAbsenTerbaru(data);
                        rfidInput.value = '';
                        rfidInput.focus();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message,
                            confirmButtonText: 'OK'
                        });

                        setTimeout(() => {
                            rfidInput.value = '';
                            rfidInput.focus();
                        }, 2000);
                    }
                })
                .catch(error => {
                    rfidStatus.innerHTML = '';
                    console.error(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat memproses RFID',
                        confirmButtonText: 'OK'
                    });
                    rfidInput.value = '';
                    rfidInput.focus();
                });
        }

        // Update table absen terbaru
        function updateAbsenTerbaru(data) {
            const tbody = document.getElementById('tbodyAbsenTerbaru');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td class="text-center">1</td>
            <td>${data.siswa.nama}</td>
            <td>${data.siswa.nim}</td>
            <td>${data.siswa.kelas}</td>
            <td class="text-center">
                <span class="badge bg-info">${data.absen.jam}</span>
            </td>
            <td class="text-center">
                <span class="badge ${data.absen.status == 'terlambat' ? 'bg-warning text-dark' : 'bg-success'}">
                    <i class="bi ${data.absen.status == 'terlambat' ? 'bi-clock' : 'bi-check-circle'} me-1"></i>
                    ${data.absen.status == 'terlambat' ? 'Terlambat' : 'Hadir'}
                </span>
            </td>
        `;

            const rows = tbody.querySelectorAll('tr');
            rows.forEach((row, index) => {
                if (row.querySelector('td')) {
                    row.querySelector('td').textContent = index + 2;
                }
            });

            if (tbody.firstChild) {
                tbody.insertBefore(newRow, tbody.firstChild);
            } else {
                tbody.appendChild(newRow);
            }

            if (tbody.children.length > 10) {
                tbody.removeChild(tbody.lastChild);
            }
        }

        // Auto-refresh statistik setiap 10 detik
        setInterval(function () {
            // Cek dulu apakah sedang ada input atau tidak, biar ga refresh pas lagi ngetik
            if (document.activeElement !== rfidInput && rfidInput.value === '') {
                location.reload();
            }
        }, 60000); // Ubah jadi 60 detik biar ga ganggu kamera

        // Start camera when page loads
        window.addEventListener('load', function () {
            initCamera();
            rfidInput.focus();
        });

        // --- Manual Search Logic ---
        const searchInput = document.getElementById('searchSiswa');
        const searchResult = document.getElementById('searchResult');
        let searchTimeout;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const keyword = this.value;

            if (keyword.length < 3) {
                searchResult.innerHTML = '<div class="text-center text-muted small py-3">Ketik minimal 3 huruf</div>';
                return;
            }

            searchTimeout = setTimeout(() => {
                fetch('<?= base_url('absensi/api_search_siswa?keyword=') ?>' + keyword)
                    .then(res => res.json())
                    .then(data => {
                        if (data.length === 0) {
                            searchResult.innerHTML = '<div class="text-center text-danger small py-3">Data tidak ditemukan</div>';
                            return;
                        }

                        let html = '';
                        data.forEach(siswa => {
                            html += `
                            <button type="button" class="list-group-item list-group-item-action" onclick="selectSiswa('${siswa.nim}', '${siswa.nama}')">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>${siswa.nama}</strong>
                                        <div class="small text-muted">${siswa.kelas}</div>
                                    </div>
                                    <span class="badge bg-light text-dark opacity-50">${siswa.nim}</span>
                                </div>
                            </button>
                        `;
                        });
                        searchResult.innerHTML = html;
                    });
            }, 500);
        });

        function selectSiswa(nim, nama) {
            Swal.fire({
                title: 'Konfirmasi Absen',
                text: `Absen atas nama ${nama}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Absen',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Close modal
                    const modalEl = document.getElementById('manualModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();

                    let photo = capturePhoto();
                    processRFID(nim, photo); // Reuse existing process function with NIM
                }
            });
        }

        // Prevent RFID input stealing focus when typing in modal
        const modalEl = document.getElementById('manualModal');
        modalEl.addEventListener('shown.bs.modal', function () {
            rfidInput.blur(); // Remove focus from RFID input
        });
        rfidInput.focus(); // Restore focus
        });

        // --- FACE RECOGNITION LOGIC ---
        let labeledFaceDescriptors = [];
        let faceMatcher = null;
        let isProcessingFace = false;
        let lastScannedNim = null;
        let lastScanTime = 0;
        const DEBOUNCE_TIME = 5000; // 5 seconds ignore same person

        async function loadModelsAndDescriptors() {
            try {
                // Load Models
                const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
                await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);

                document.getElementById('face-status').innerHTML = '<i class="bi bi-cpu text-warning me-1"></i>Loading Data...';

                // Fetch Descriptors
                const response = await fetch('<?= base_url("absensi/get_all_descriptors") ?>');
                const data = await response.json();

                if (data.success && data.data.length > 0) {
                    labeledFaceDescriptors = data.data.map(student => {
                        const descriptor = new Float32Array(student.descriptor);
                        return new faceapi.LabeledFaceDescriptors(student.nim, [descriptor]);
                    });

                    faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors, 0.6); // Distance threshold 0.6
                    document.getElementById('face-status').innerHTML = '<i class="bi bi-eye text-success me-1"></i>Face ID Active';
                    startFaceDetection();
                } else {
                    document.getElementById('face-status').innerHTML = '<i class="bi bi-exclamation-triangle text-warning me-1"></i>No Face Data';
                }

            } catch (err) {
                console.error("Error init API:", err);
                document.getElementById('face-status').innerText = 'AI Error';
            }
        }

        function startFaceDetection() {
            const video = document.getElementById('video');

            video.addEventListener('play', () => {
                setInterval(async () => {
                    if (!faceMatcher || isProcessingFace || video.paused || video.ended) return;

                    const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks()
                        .withFaceDescriptors();

                    if (detections.length > 0) {
                        detections.forEach(detection => {
                            const result = faceMatcher.findBestMatch(detection.descriptor);

                            if (result.label !== 'unknown') {
                                const nim = result.label;
                                const now = Date.now();

                                // Debounce check
                                if (lastScannedNim === nim && (now - lastScanTime < DEBOUNCE_TIME)) {
                                    return; // Ignore
                                }

                                if (!isProcessingFace) {
                                    handleFaceMatch(nim);
                                }
                            }
                        });
                    }
                }, 500); // Check every 500ms
            });
        }

        function handleFaceMatch(nim) {
            isProcessingFace = true;
            lastScannedNim = nim;
            lastScanTime = Date.now();

            Swal.fire({
                title: 'Wajah Terdeteksi!',
                text: 'Memproses Absensi...',
                timer: 1000,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            }).then(() => {
                let photo = capturePhoto();
                processRFID(nim, photo); // Reuse processRFID

                // Reset flag after delay
                setTimeout(() => { isProcessingFace = false; }, 3000);
            });
        }

        // Trigger load after window load
        window.addEventListener('load', loadModelsAndDescriptors);

    </script>
</body>

</html>