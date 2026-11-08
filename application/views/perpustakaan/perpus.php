<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<style>
    .perpus-container {
            width: 100%;
            padding: 1.5rem;
        }

        .profile-header-card {
            background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
            color: white;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            position: relative;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .profile-header-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -5%;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stat-card {
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            background: white;
        }

        .card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem;
            color: #1f2937;
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        #rfid {
            font-size: 1.25rem;
            letter-spacing: 3px;
            text-align: center;
            height: 50px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
        }

        #rfid:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        @media (max-width: 768px) {
            .perpus-container {
                padding: 1rem 0.75rem;
            }

            .profile-header-card {
                padding: 1rem;
            }
        }
    </style>

    <div class="perpus-container">
        <!-- Header Section -->
        <div class="profile-header-card position-relative">
            <div class="d-flex align-items-center justify-content-between flex-wrap position-relative" style="z-index: 1;">
                <div class="mb-0">
                    <h4 class="mb-1 fw-bold">
                        <i class="bi bi-book-half me-2 text-info"></i>
                        E-Perpus
                    </h4>
                    <p class="mb-0 opacity-75 small">Sistem Absensi Kunjungan Perpustakaan</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Side: Scan & Stats -->
            <div class="col-12 col-lg-5">
                <?php if(isset($user_level) && $user_level !== 'guru'): ?>
                <div class="card p-4 mb-4 text-center border-0 shadow-sm">
                    <div class="mb-3">
                        <i class="bi bi-upc-scan text-primary opacity-75" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Scan Kartu / QR Code</h5>
                    <p class="text-muted small mb-4">Arahkan kartu RFID atau QR Code ke Scanner</p>
                    
                    <div class="mb-3">
                        <input type="text" id="rfid" class="form-control" placeholder="Tap Here..." autofocus autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary w-100" id="btn-scan-qr">
                            <i class="bi bi-qr-code-scan me-2"></i>Scan QR Kamera
                        </button>
                    </div>
                    
                    <div id="reader-container" style="display: none; border-radius: 12px; overflow: hidden; border: 2px solid #e2e8f0;" class="mb-3">
                        <div id="reader" style="width:100%;"></div>
                        <button type="button" class="btn btn-sm btn-danger w-100 mt-2" id="btn-close-qr" style="border-radius: 0;">Tutup Kamera</button>
                    </div>
                    
                    <div id="status-area"></div>
                </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="row g-2 mb-4">
                    <div class="col-4">
                        <div class="stat-card bg-primary text-center p-3" style="border-radius: 8px;">
                            <h4 class="fw-bold mb-0" id="stat-total"><?= $stats['total'] ?></h4>
                            <small class="opacity-75" style="font-size: 0.75rem;">Total</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card bg-success text-center p-3" style="border-radius: 8px;">
                            <h4 class="fw-bold mb-0" id="stat-active"><?= $stats['active'] ?></h4>
                            <small class="opacity-75" style="font-size: 0.75rem;">Aktif</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card bg-info text-white text-center p-3" style="border-radius: 8px;">
                            <h4 class="fw-bold mb-0" id="stat-finished"><?= $stats['finished'] ?></h4>
                            <small class="opacity-75" style="font-size: 0.75rem;">Selesai</small>
                        </div>
                    </div>
                </div>

                <!-- Peringkat Kunjungan -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom pb-2 pt-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-star-fill text-warning me-2"></i>Peringkat Pengunjung (Bulan Ini)</h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush" id="ranking-list">
                            <?php if(empty($top_visitors)): ?>
                                <li class="list-group-item text-center text-muted py-4 small">Belum ada data</li>
                            <?php else: ?>
                                <?php $rank = 1; foreach($top_visitors as $tv): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3 fw-bold <?php echo $rank <= 3 ? 'text-warning' : 'text-muted'; ?>" style="width: 20px; text-align: center;">#<?= $rank++ ?></div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;"><?= htmlspecialchars($tv->nama) ?></h6>
                                                <small class="text-muted" style="font-size: 0.75rem;"><?= $tv->rombel_nama ?></small>
                                            </div>
                                        </div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.75rem;"><?= $tv->total_visits ?>x</span>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Side: Recent Visits Table -->
            <div class="col-12 col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-clock-history me-2"></i>Kunjungan Terkini
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Siswa</th>
                                        <th>Kelas</th>
                                        <th>Tujuan</th>
                                        <th class="text-center">Masuk</th>
                                        <th class="text-center">Keluar</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="visit-list">
                                    <?php if(empty($recent)): ?>
                                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada kunjungan hari ini</td></tr>
                                    <?php else: ?>
                                        <?php foreach($recent as $row): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-semibold"><?= htmlspecialchars($row->nama) ?></div>
                                                    <small class="text-muted"><?= $row->nim ?></small>
                                                </td>
                                                <td><?= $row->rombel_nama ?></td>
                                                <td><small class="text-muted"><?= htmlspecialchars($row->tujuan ?: '-') ?></small></td>
                                                <td class="text-center"><?= date('H:i', strtotime($row->jam_masuk)) ?></td>
                                                <td class="text-center"><?= $row->jam_keluar ? date('H:i', strtotime($row->jam_keluar)) : '-' ?></td>
                                                <td class="text-center">
                                                    <?php if($row->status == 'berkunjung'): ?>
                                                        <span class="badge bg-success">Berkunjung</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Selesai</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tujuan Kunjungan -->
    <div class="modal fade" id="modalTujuan" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-primary text-white" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-question-circle me-2"></i>Tujuan Kunjungan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <h4 id="tujuanStudentName" class="fw-bold mb-1"></h4>
                    <p class="text-muted mb-4" id="tujuanStudentClass"></p>
                    
                    <input type="hidden" id="tujuanRfid">
                    
                    <p class="fw-semibold mb-3">Apa tujuan Anda ke perpustakaan hari ini?</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-tujuan" data-tujuan="Membaca Buku">Membaca Buku</button>
                        <button type="button" class="btn btn-outline-success btn-tujuan" data-tujuan="Meminjam Buku">Meminjam Buku</button>
                        <button type="button" class="btn btn-outline-warning btn-tujuan" data-tujuan="Mengembalikan Buku">Mengembalikan Buku</button>
                        <button type="button" class="btn btn-outline-info btn-tujuan" data-tujuan="Mengerjakan Tugas">Mengerjakan Tugas</button>
                        <button type="button" class="btn btn-outline-secondary btn-tujuan" data-tujuan="Lainnya">Lainnya</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const rfidInput = $('#rfid');
            let isProcessing = false;

            // Auto focus
            rfidInput.focus();
            $(document).on('click', function() { rfidInput.focus(); });

            // Handle Input
            let timer;
            rfidInput.on('input', function() {
                clearTimeout(timer);
                const val = $(this).val();
                if (val.length >= 5) { // Assuming min RFID length
                    timer = setTimeout(() => {
                        processRfid(val);
                    }, 300);
                }
            });

            function processRfid(rfid) {
                if(isProcessing) return;
                isProcessing = true;
                
                $.ajax({
                    url: '<?= base_url("perpus/scan") ?>',
                    method: 'POST',
                    data: { rfid: rfid },
                    dataType: 'json',
                    success: function(resp) {
                        rfidInput.val('');
                        if (resp.success) {
                            if (resp.type === 'prompt_tujuan') {
                                // Tampilkan Modal Tujuan
                                $('#tujuanStudentName').text(resp.siswa.nama);
                                $('#tujuanStudentClass').text(resp.siswa.kelas);
                                $('#tujuanRfid').val(resp.rfid);
                                $('#modalTujuan').modal('show');
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: resp.type === 'checkin' ? 'Check In Berhasil' : 'Check Out Berhasil',
                                    html: `<h4>${resp.siswa.nama}</h4><p>${resp.message}</p>`,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                refreshData();
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: resp.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan sistem',
                            timer: 2000
                        });
                        rfidInput.val('');
                    },
                    complete: function() {
                        isProcessing = false;
                        rfidInput.focus();
                    }
                });
            }

            function refreshData() {
                $.ajax({
                    url: '<?= base_url("perpus/refresh_data") ?>',
                    dataType: 'json',
                    success: function(data) {
                        // Update Stats
                        $('#stat-total').text(data.stats.total);
                        $('#stat-active').text(data.stats.active);
                        $('#stat-finished').text(data.stats.finished);

                        // Update Table
                        let html = '';
                        if (data.recent.length === 0) {
                            html = '<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada kunjungan hari ini</td></tr>';
                        } else {
                            data.recent.forEach(r => {
                                const statusBadge = r.status === 'berkunjung' 
                                    ? '<span class="badge bg-success">Berkunjung</span>' 
                                    : '<span class="badge bg-secondary">Selesai</span>';
                                const jamKeluar = r.jam_keluar ? r.jam_keluar.substring(0,5) : '-';
                                
                                html += `
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold">${r.nama}</div>
                                            <small class="text-muted">${r.nim}</small>
                                        </td>
                                        <td>${r.rombel_nama}</td>
                                        <td><small class="text-muted">${r.tujuan ? r.tujuan : '-'}</small></td>
                                        <td class="text-center">${r.jam_masuk.substring(0,5)}</td>
                                        <td class="text-center">${jamKeluar}</td>
                                        <td class="text-center">${statusBadge}</td>
                                    </tr>
                                `;
                            });
                        }
                        $('#visit-list').html(html);
                    }
                });
            }

            // Auto Refresh every 30s
            setInterval(refreshData, 30000);

            // Handle Tujuan Selection
            $('.btn-tujuan').on('click', function() {
                const tujuan = $(this).data('tujuan');
                const rfid = $('#tujuanRfid').val();
                
                $('#modalTujuan').modal('hide');
                
                $.ajax({
                    url: '<?= base_url("perpus/submit_kunjungan") ?>',
                    method: 'POST',
                    data: { rfid: rfid, tujuan: tujuan },
                    dataType: 'json',
                    success: function(resp) {
                        if (resp.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Check In Berhasil',
                                html: `<h4>${resp.siswa.nama}</h4><p>${resp.message}</p>`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            refreshData();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: resp.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan sistem',
                            timer: 2000
                        });
                    },
                    complete: function() {
                        rfidInput.val('').focus();
                    }
                });
            });
            
            // Auto focus when modal closed
            $('#modalTujuan').on('hidden.bs.modal', function () {
                rfidInput.val('').focus();
            });

            // QR Code Scanner Webcam Integration
            let html5QrcodeScanner;
            $('#btn-scan-qr').on('click', function() {
                $('#reader-container').show();
                $(this).hide();
                if (!html5QrcodeScanner) {
                    html5QrcodeScanner = new Html5QrcodeScanner(
                        "reader", 
                        { fps: 10, qrbox: {width: 250, height: 250} }, 
                        false
                    );
                    html5QrcodeScanner.render(
                        function(decodedText, decodedResult) {
                            // On Success
                            html5QrcodeScanner.pause(true); // Pause scanner temporarily
                            
                            // Emit fake beep sound (optional)
                            const audio = new Audio('data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YU');
                            audio.play().catch(e => {});

                            processRfid(decodedText);
                            
                            setTimeout(() => {
                                html5QrcodeScanner.resume();
                            }, 4000);
                        },
                        function(error) {
                            // On Error/Scan progress
                        }
                    );
                }
            });

            $('#btn-close-qr').on('click', function() {
                $('#reader-container').hide();
                $('#btn-scan-qr').show();
            });
        });
    </script>