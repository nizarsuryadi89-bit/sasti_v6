<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Check In/Out</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8fafc;
            color: #1f2937;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .perpus-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
        }

        .profile-header-card {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .profile-header-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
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
            font-size: 2rem;
            letter-spacing: 5px;
            text-align: center;
            height: 80px;
            border-radius: 12px;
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
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="perpus-container">
        <!-- Header Section -->
        <div class="profile-header-card position-relative">
            <div class="d-flex align-items-center justify-content-between flex-wrap position-relative" style="z-index: 1;">
                <div class="mb-3 mb-md-0">
                    <h1 class="mb-1 fw-bold">
                        <i class="bi bi-book-half me-2"></i>
                        E-Perpus
                    </h1>
                    <p class="mb-0 opacity-90">Sistem Absensi Kunjungan Perpustakaan</p>
                </div>
                <div>
                     <a href="<?= base_url('auth') ?>" class="btn btn-light btn-sm fw-semibold text-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login Sistem
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Side: Scan & Stats -->
            <div class="col-12 col-lg-5">
                <div class="card p-4 mb-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-broadcast text-primary" style="font-size: 4rem; animation: pulse 2s infinite;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Scan Kartu RFID</h3>
                    <p class="text-muted mb-4">Tempelkan kartu untuk Check-In / Check-Out</p>
                    
                    <div class="mb-3">
                        <input type="text" id="rfid" class="form-control" placeholder="Tap Here..." autofocus autocomplete="off">
                    </div>
                    
                    <div id="status-area"></div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3">
                    <div class="col-4">
                        <div class="stat-card bg-primary">
                            <h2 class="fw-bold mb-0" id="stat-total"><?= $stats['total'] ?></h2>
                            <small class="opacity-75">Total</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card bg-success">
                            <h2 class="fw-bold mb-0" id="stat-active"><?= $stats['active'] ?></h2>
                            <small class="opacity-75">Aktif</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card bg-info text-white">
                            <h2 class="fw-bold mb-0" id="stat-finished"><?= $stats['finished'] ?></h2>
                            <small class="opacity-75">Selesai</small>
                        </div>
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
                                        <th class="text-center">Masuk</th>
                                        <th class="text-center">Keluar</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="visit-list">
                                    <?php if(empty($recent)): ?>
                                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada kunjungan hari ini</td></tr>
                                    <?php else: ?>
                                        <?php foreach($recent as $row): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-semibold"><?= htmlspecialchars($row->nama) ?></div>
                                                    <small class="text-muted"><?= $row->nim ?></small>
                                                </td>
                                                <td><?= $row->rombel_nama ?></td>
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
                            Swal.fire({
                                icon: 'success',
                                title: resp.type === 'checkin' ? 'Check In Berhasil' : 'Check Out Berhasil',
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
                            html = '<tr><td colspan="5" class="text-center py-5 text-muted">Belum ada kunjungan hari ini</td></tr>';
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
        });
    </script>
</body>
</html>