<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izin Keluar Siswa - SMAN 4 TSM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #FF512F 0%, #DD2476 100%);
            --secondary-bg: #f4f6f9;
            --card-radius: 12px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: var(--secondary-bg);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow: hidden;
            /* Prevent body scroll on large screens */
        }

        .main-layout {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Left Panel (Camera) */
        .left-panel {
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
        }

        .camera-wrapper {
            position: relative;
            background: #000;
            border-radius: var(--card-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            aspect-ratio: 4/3;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        #videoElement {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }

        .camera-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 0.9rem;
            backdrop-filter: blur(4px);
        }

        /* Right Panel (Content) */
        .right-panel {
            padding: 2rem;
            overflow-y: auto;
            height: 100%;
            background: var(--secondary-bg);
        }

        .header-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            border-left: 5px solid #FF512F;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .clock-display {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3436;
            line-height: 1;
        }

        .date-display {
            font-size: 1rem;
            color: #636e72;
            font-weight: 500;
        }

        .stat-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            height: 100%;
            display: flex;
            align-items: center;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 1rem;
        }

        .bg-icon-warning {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }

        .bg-icon-success {
            background: rgba(25, 135, 84, 0.15);
            color: #198754;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3436;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #b2bec3;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Table Area */
        .recent-card {
            background: white;
            border-radius: var(--card-radius);
            box-shadow: var(--shadow-sm);
            margin-top: 1.5rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: calc(100vh - 350px);
            /* Fill remaining height */
            min-height: 300px;
        }

        .recent-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
        }

        .table-scroll {
            overflow-y: auto;
            flex-grow: 1;
        }

        .table thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #636e72;
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .btn-scan {
            background: var(--primary-gradient);
            border: none;
            color: white;
            font-weight: 600;
            padding: 1rem;
            border-radius: 50px;
            width: 100%;
            max-width: 300px;
            margin-top: 2rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(255, 81, 47, 0.4);
        }

        .btn-scan:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 81, 47, 0.6);
            background: linear-gradient(135deg, #e64522 0%, #d41e69 100%);
        }

        .btn-scan:disabled {
            background: #bdc3c7;
            box-shadow: none;
            transform: none;
        }

        /* 19-inch Logic Override */
        @media (max-width: 991.98px) {
            body {
                overflow: auto;
            }

            .main-layout {
                height: auto;
                display: block;
            }

            .left-panel {
                height: auto;
                padding: 2rem;
                border-right: none;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }

            .right-panel {
                height: auto;
            }

            .recent-card {
                height: auto;
                min-height: auto;
            }
        }
    </style>
</head>

<body>

    <div class="row g-0 main-layout">
        <!-- Left Panel: Camera -->
        <div class="col-lg-5 col-xl-4 left-panel text-center">
            <h4 class="mb-4 fw-bold text-dark" style="letter-spacing: -0.5px;">
                <i class="bi bi-door-open-fill text-danger me-2"></i>IZIN KELUAR
            </h4>

            <div class="camera-wrapper">
                <video id="videoElement" autoplay playsinline></video>
                <canvas id="canvasElement" style="display:none;"></canvas>
                <div class="camera-overlay">
                    <span id="face-status">
                        <i class="bi bi-cpu text-warning me-2"></i>Menyiapkan AI...
                    </span>
                </div>
            </div>

            <div class="mt-4 w-100 d-flex flex-column align-items-center">
                <button id="btnStartScan" class="btn btn-scan" onclick="startManualScan()">
                    <i class="bi bi-qr-code-scan me-2"></i>MULAI SCAN WAJAH
                </button>
                <div id="scan-countdown" class="mt-3 fw-bold text-danger fs-5" style="display:none; height: 24px;">
                </div>

                <p class="text-muted mt-3 small opacity-75">
                    Klik tombol di atas, lalu arahkan wajah ke kamera.<br>pastikan pencahayaan cukup.
                </p>
            </div>

            <div class="mt-auto pt-4 text-muted small">
                SMAN 4 Tasikmalaya &copy; <?php echo date('Y'); ?>
            </div>
        </div>

        <!-- Right Panel: Data -->
        <div class="col-lg-7 col-xl-8 right-panel">

            <!-- Header Group -->
            <div class="header-card">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Sistem Absensi Digital</h5>
                    <p class="text-muted mb-0 small">
                        Pencatatan Izin Keluar & Masuk Realtime
                        <a href="<?= base_url('absensi/print_izin_keluar') ?>" target="_blank"
                            class="text-decoration-none ms-2 text-secondary" title="Cetak Laporan Hari Ini">
                            <i class="bi bi-printer"></i>
                        </a>
                    </p>
                </div>
                <div class="text-end">
                    <div class="clock-display" id="clock">00:00:00</div>
                    <div class="date-display" id="date">...</div>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon bg-icon-warning">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="stat-keluar">0</div>
                            <div class="stat-label">Siswa Sedang Keluar</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon bg-icon-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="stat-kembali">0</div>
                            <div class="stat-label">Siswa Sudah Kembali</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="recent-card">
                <div class="recent-header">
                    <h6 class="fw-bold mb-0 text-secondary">
                        <i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru
                    </h6>
                    <span class="badge bg-light text-dark border">Realtime Update</span>
                </div>
                <div class="table-scroll">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width: 50px;">No</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Foto</th>
                                <th class="text-center">Keluar</th>
                                <th class="text-center">Kembali</th>
                                <th class="text-center">Durasi</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyIzinTerbaru">
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="spinner-border spinner-border-sm text-secondary mb-2" role="status">
                                    </div>
                                    <div class="small">Memuat data...</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Script -->
    <script>
        // --- Clock & Date ---
        function updateClock() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('date').innerText = now.toLocaleDateString('id-ID', options);
            document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID', { hour12: false });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- Helper: Duration Calculator ---
        function calculateDuration(startTimeStr, endTimeStr) {
            if (!startTimeStr) return '-';

            const now = new Date();
            const start = new Date();
            const [sh, sm, ss] = startTimeStr.split(':');
            start.setHours(sh, sm, ss || 0);

            let end = new Date();
            if (endTimeStr) {
                const [eh, em, es] = endTimeStr.split(':');
                end.setHours(eh, em, es || 0);
            }

            let diffMs = end - start;
            if (diffMs < 0) diffMs = 0;

            const diffMins = Math.floor(diffMs / 60000);
            const hours = Math.floor(diffMins / 60);
            const minutes = diffMins % 60;

            if (hours > 0) {
                return `${hours}j ${minutes}m`;
            }
            return `${minutes} Menit`;
        }

        // --- Camera Logic ---
        let stream = null;

        async function initCamera() {
            try {
                const video = document.getElementById('videoElement');
                // Use ideal resolution for 4:3
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    }
                });
                video.srcObject = stream;
            } catch (err) {
                console.error("Error accessing camera: ", err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kamera Error',
                    text: 'Tidak dapat mengakses kamera. Pastikan izin diberikan.'
                });
            }
        }

        function capturePhoto() {
            const video = document.getElementById('videoElement');
            const canvas = document.getElementById('canvasElement');
            const context = canvas.getContext('2d');

            if (video.videoWidth && video.videoHeight) {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                // Draw without mirror for saving
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                return canvas.toDataURL('image/png');
            }
            return null;
        }

        // Initialize Camera on Load
        window.addEventListener('load', () => {
            initCamera();
            loadRecentActivity(); // Load initial data
        });

        // --- API Process Logic ---
        function processIzin(nim) {
            // Capture Photo
            const photoData = capturePhoto();

            // Send AJAX Request
            const formData = new FormData();
            formData.append('rfid', nim); // Backend expects 'rfid' param
            if (photoData) {
                formData.append('foto', photoData);
            }

            // Show loading
            Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            fetch('<?php echo base_url("absensi/api_izin_keluar"); ?>', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const isKembali = data.action === 'kembali';
                        const title = isKembali ? 'Selamat Datang Kembali!' : 'Hati-hati di Jalan!';
                        const icon = isKembali ? 'success' : 'warning';
                        const badgeClass = isKembali ? 'bg-success' : 'bg-warning text-dark';
                        const statusText = isKembali ? 'SUDAH KEMBALI' : 'IZIN KELUAR';

                        let htmlContent = `<div class="text-center">`;
                        if (data.siswa && data.siswa.nama) {
                            htmlContent += `<h3 class="fw-bold mb-1">${data.siswa.nama}</h3>`;
                            htmlContent += `<p class="text-muted mb-3">${data.siswa.kelas}</p>`;
                        }

                        htmlContent += `<div class="badge ${badgeClass} fs-5 px-4 py-2 rounded-pill mb-3">${statusText}</div>`;

                        const photo = data.izin.foto || data.izin.foto_kembali;
                        if (photo) {
                            const uploadDir = '<?php echo base_url("assets/uploads/izin_keluar/"); ?>';
                            htmlContent += `<div><img src="${uploadDir}${photo}" class="img-thumbnail shadow-sm" style="height: 180px; width: 180px; object-fit: cover; border-radius: 50%;" onerror="this.onerror=null;this.src='<?= base_url('assets/img/default-avatar.png') ?>';"></div>`;
                        }
                        htmlContent += `</div>`;

                        Swal.fire({
                            icon: icon,
                            title: title,
                            html: htmlContent,
                            timer: 4000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });

                        loadRecentActivity(); // Reload table
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message,
                            confirmButtonText: 'Tutup'
                        });
                    }
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan sistem.',
                        confirmButtonText: 'Tutup'
                    });
                });
        }

        // --- Load Recent Activity (Polling) ---
        function loadRecentActivity() {
            fetch('<?php echo base_url("absensi/api_get_recent_izin"); ?>')
                .then(response => response.json())
                .then(data => {
                    // Update Stats
                    document.getElementById('stat-keluar').innerText = data.stats.sedang_keluar;
                    document.getElementById('stat-kembali').innerText = data.stats.sudah_kembali;

                    // Update Table
                    const tbody = document.getElementById('tbodyIzinTerbaru');
                    if (data.recent.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>Belum ada data hari ini</td></tr>';
                        return;
                    }

                    let html = '';
                    data.recent.forEach((item, index) => {
                        const isReturned = item.status == '1';
                        // Clean status badge
                        const statusBadge = isReturned
                            ? '<span class="badge bg-success bg-opacity-10 text-success border border-success px-3 rounded-pill">Kembali</span>'
                            : '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 rounded-pill">Keluar</span>';

                        // Calculate Duration
                        const duration = calculateDuration(item.jam_keluar, isReturned ? item.jam_kembali : null);

                        // Photos
                        const uploadDir = '<?php echo base_url("assets/uploads/izin_keluar/"); ?>';
                        const defaultImg = '<?= base_url("assets/img/default-avatar.png") ?>';

                        let photoHtml = '<div class="d-flex justify-content-center gap-1">';

                        // Foto Keluar
                        if (item.foto_keluar) {
                            photoHtml += `<img src="${uploadDir}${item.foto_keluar}" class="rounded-circle border" style="width: 35px; height: 35px; object-fit: cover;" title="Foto Keluar" onerror="this.src='${defaultImg}'">`;
                        } else {
                            photoHtml += `<div class="rounded-circle border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 35px; height: 35px;" title="No Photo"><i class="bi bi-person"></i></div>`;
                        }

                        // Foto Kembali
                        if (item.foto_kembali) {
                            photoHtml += `<img src="${uploadDir}${item.foto_kembali}" class="rounded-circle border" style="width: 35px; height: 35px; object-fit: cover;" title="Foto Kembali" onerror="this.src='${defaultImg}'">`;
                        } else if (isReturned) {
                            // Jika status kembali tapi tidak ada foto (manual update without photo perhaps)
                            photoHtml += `<div class="rounded-circle border bg-light d-flex align-items-center justify-content-center text-muted" style="width: 35px; height: 35px;" title="No Photo"><i class="bi bi-person"></i></div>`;
                        }

                        photoHtml += '</div>';

                        html += `
                    <tr>
                        <td class="ps-4 fw-bold text-muted">${index + 1}</td>
                        <td>
                            <div class="fw-bold text-dark">${item.nama}</div>
                            <small class="text-muted" style="font-size: 0.75rem;">${item.kelas}</small>
                        </td>
                        <td class="text-center">${photoHtml}</td>
                        <td class="text-center font-monospace">${item.jam_keluar.substring(0, 5)}</td>
                        <td class="text-center font-monospace">${item.jam_kembali ? item.jam_kembali.substring(0, 5) : '-'}</td>
                        <td class="text-center fw-semibold text-secondary small">${duration}</td>
                        <td class="text-center">${statusBadge}</td>
                    </tr>
                `;
                    });
                    tbody.innerHTML = html;
                })
                .catch(err => console.error("Error loading recent data", err));
        }

        // Poll every 10 seconds
        setInterval(loadRecentActivity, 10000);

        // --- FACE RECOGNITION LOGIC ---
        let labeledFaceDescriptors = [];
        let faceMatcher = null;
        let isProcessingFace = false;
        let isFaceDetectionActive = false; // Flag for manual trigger
        let scanInterval = null;
        let countdownInterval = null;

        async function loadModelsAndDescriptors() {
            try {
                // Fix for "highest priority backend" error on Mac
                // Set backend BEFORE ready() to prevent auto-init failure
                try {
                    await faceapi.tf.setBackend('webgl');
                } catch (beErr) {
                    console.warn("WebGL backend failed, failing back to CPU", beErr);
                    try {
                        await faceapi.tf.setBackend('cpu');
                    } catch (cpuErr) {
                        console.error("CPU backend failed", cpuErr);
                    }
                }

                await faceapi.tf.ready();
                console.log("FaceAPI Backend:", faceapi.tf.getBackend());

                // Load Models
                const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
                await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);

                document.getElementById('face-status').innerHTML = '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Memuat Data Wajah...</span>';
                document.getElementById('btnStartScan').disabled = true;

                // Fetch Descriptors
                const response = await fetch('<?= base_url("absensi/get_all_descriptors") ?>');
                const data = await response.json();

                if (data.success && data.data.length > 0) {
                    labeledFaceDescriptors = data.data
                        .filter(student => student.descriptor && student.descriptor.length > 0) // Filter invalid
                        .map(student => {
                            const descriptor = new Float32Array(student.descriptor);
                            return new faceapi.LabeledFaceDescriptors(student.nim, [descriptor]);
                        });

                    if (labeledFaceDescriptors.length > 0) {
                        faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors, 0.5);
                        document.getElementById('face-status').innerHTML = '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Sistem Siap</span>';
                        document.getElementById('btnStartScan').disabled = false;
                    } else {
                        document.getElementById('face-status').innerHTML = '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>Data Wajah Tidak Valid</span>';
                    }
                } else {
                    document.getElementById('face-status').innerHTML = '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>Data Wajah Kosong</span>';
                }

            } catch (err) {
                console.error("Error init API:", err);
                document.getElementById('face-status').innerHTML = `<span class="badge bg-danger" title="${err.message}">Error: ${err.message}</span>`;
            }
        }

        // Manual Start Function
        function startManualScan() {
            if (!faceMatcher) return;
            if (isFaceDetectionActive) return;

            isFaceDetectionActive = true;
            isProcessingFace = false;

            // UI Updates
            const btn = document.getElementById('btnStartScan');
            const countdownEl = document.getElementById('scan-countdown');

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-grow spinner-grow-sm me-2"></span>Mencari Wajah...';
            btn.style.opacity = '0.8';

            document.getElementById('face-status').innerHTML = '<span class="badge bg-primary animate-pulse"><i class="bi bi-record-circle me-1"></i>Memindai...</span>';
            countdownEl.style.display = 'block';

            let timeLeft = 10; // 10 seconds scan window
            countdownEl.innerText = `00:${timeLeft < 10 ? '0' + timeLeft : timeLeft}`;

            // Start Detection Loop
            startDetectionLoop();

            // Countdown Timer
            countdownInterval = setInterval(() => {
                timeLeft--;
                countdownEl.innerText = `00:${timeLeft < 10 ? '0' + timeLeft : timeLeft}`;

                if (timeLeft <= 0) {
                    stopManualScan(false); // Timeout
                }
            }, 1000);
        }

        function stopManualScan(found = false) {
            isFaceDetectionActive = false;
            clearInterval(scanInterval);
            clearInterval(countdownInterval);

            const btn = document.getElementById('btnStartScan');
            const countdownEl = document.getElementById('scan-countdown');

            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-qr-code-scan me-2"></i>MULAI SCAN WAJAH';
            btn.style.opacity = '1';

            countdownEl.style.display = 'none';
            document.getElementById('face-status').innerHTML = '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Sistem Siap</span>';

            if (!found) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Wajah Tidak Dikenali',
                    text: 'Wajah tidak terdaftar atau kurang jelas. Silakan coba lagi.',
                    timer: 2000,
                    showConfirmButton: false,
                    backdrop: `rgba(0,0,123,0.1)`
                });
            }
        }



        function startDetectionLoop() {
            const video = document.getElementById('videoElement');

            if (scanInterval) clearInterval(scanInterval);

            scanInterval = setInterval(async () => {
                if (!isFaceDetectionActive || !faceMatcher || isProcessingFace || video.paused || video.ended) return;

                // inputSize 416 is balanced (Standard). 320 was too small/insensitive.
                const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.5 });

                const detections = await faceapi.detectAllFaces(video, options)
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                if (detections.length > 0) {
                    // Get closest face
                    const resizedDetections = faceapi.resizeResults(detections, { width: video.videoWidth, height: video.videoHeight });

                    // Simple heuristic: Take the largest face (closest to camera)
                    const largestFace = resizedDetections.reduce((prev, current) => {
                        return (prev.detection.box.area > current.detection.box.area) ? prev : current;
                    });

                    const result = faceMatcher.findBestMatch(largestFace.descriptor);

                    if (result.label !== 'unknown') {
                        const nim = result.label;
                        handleFaceMatch(nim);
                    }
                }
            }, 800); // Check every 800ms (Optimized for low-end devices)
        }

        function handleFaceMatch(nim) {
            if (isProcessingFace) return;
            isProcessingFace = true;

            stopManualScan(true);
            processIzin(nim);
        }

        // Trigger load after window load
        window.addEventListener('load', loadModelsAndDescriptors);

    </script>
</body>

</html>