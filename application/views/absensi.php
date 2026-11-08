<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="mb-1 fw-bold">
                        <i class="bi bi-credit-card me-2"></i>
                        Absensi RFID
                    </h2>
                    <p class="text-muted mb-0">Tempelkan kartu RFID siswa untuk absensi</p>
                </div>
                <div>
                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="bi bi-calendar3 me-1"></i>
                        <?= date('d M Y') ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-2">
                        <i class="bi bi-people-fill text-primary fs-3"></i>
                    </div>
                    <h4 class="mb-0 fw-bold"><?= number_format($statistik['total_siswa']) ?></h4>
                    <small class="text-muted">Total Siswa</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-success">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-2">
                        <i class="bi bi-check-circle-fill text-success fs-3"></i>
                    </div>
                    <h4 class="mb-0 fw-bold text-success"><?= number_format($statistik['sudah_absen']) ?></h4>
                    <small class="text-muted">Sudah Absen</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-warning">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-2">
                        <i class="bi bi-clock text-warning fs-3"></i>
                    </div>
                    <h4 class="mb-0 fw-bold text-warning"><?= number_format($statistik['terlambat']) ?></h4>
                    <small class="text-muted">Terlambat</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-info">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-2">
                        <i class="bi bi-percent text-info fs-3"></i>
                    </div>
                    <h4 class="mb-0 fw-bold text-info"><?= number_format($statistik['persentase'], 1) ?>%</h4>
                    <small class="text-muted">Tingkat Kehadiran</small>
                </div>
            </div>
        </div>
    </div>

    <!-- RFID Reader Section -->
    <div class="row mb-4">
        <div class="col-12 col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg border-primary">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="bi bi-credit-card-2-front text-primary" style="font-size: 5rem;"></i>
                    </div>
                    <h3 class="mb-3 fw-bold">TAP KARTU RFID</h3>
                    <p class="text-muted mb-4">Tempelkan kartu siswa pada reader untuk melakukan absensi</p>
                    
                    <form method="post" action="<?= base_url('absensi/input_absen_harian') ?>" id="rfidForm">
                        <div class="mb-4">
                            <input type="text" 
                                   class="form-control form-control-lg text-center fw-bold" 
                                   id="rfid" 
                                   name="rfid" 
                                   placeholder="Tempelkan kartu di reader..." 
                                   autofocus 
                                   autocomplete="off" 
                                   style="font-size: 2rem; letter-spacing: 3px; height: 80px;"
                                   required>
                        </div>
                        <div id="rfidStatus" class="mb-3"></div>
                    </form>

                    <!-- Status Display -->
                    <div id="statusDisplay" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Absensi Terbaru -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history me-2"></i>
                        Absensi Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="tableAbsenTerbaru">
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
                                    <?php $no = 1; foreach ($absen_terbaru as $absen): ?>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let rfidInput = document.getElementById('rfid');
let rfidForm = document.getElementById('rfidForm');
let statusDisplay = document.getElementById('statusDisplay');
let rfidStatus = document.getElementById('rfidStatus');

// Auto-submit ketika RFID terdeteksi (untuk hardware RFID reader)
let rfidTimeout;
rfidInput.addEventListener('input', function() {
    clearTimeout(rfidTimeout);
    rfidTimeout = setTimeout(function() {
        if (rfidInput.value.length >= 8) { // Minimal 8 karakter untuk RFID
            processRFID(rfidInput.value);
        }
    }, 500); // Delay 500ms setelah input berhenti
});

// Process RFID via AJAX
function processRFID(rfid) {
    if (!rfid || rfid.length < 8) return;

    // Show loading
    rfidStatus.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
    statusDisplay.innerHTML = '';

    // Send to API
    fetch('<?= base_url('absensi/api_rfid_scan') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'rfid=' + encodeURIComponent(rfid)
    })
    .then(response => response.json())
    .then(data => {
        rfidStatus.innerHTML = '';
        
        if (data.success) {
            // Success
            Swal.fire({
                icon: 'success',
                title: 'Absensi Berhasil!',
                html: `<strong>${data.siswa.nama}</strong><br>
                       NIM: ${data.siswa.nim}<br>
                       Kelas: ${data.siswa.kelas}<br>
                       Waktu: ${data.absen.jam}<br>
                       Status: ${data.absen.status == 'terlambat' ? 'Terlambat' : 'Hadir'}`,
                confirmButtonText: 'OK',
                timer: 3000
            });

            // Update table
            updateAbsenTerbaru(data);
            
            // Clear input
            rfidInput.value = '';
            rfidInput.focus();
        } else {
            // Error
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message,
                confirmButtonText: 'OK'
            });
            
            // Clear input after delay
            setTimeout(() => {
                rfidInput.value = '';
                rfidInput.focus();
            }, 2000);
        }
    })
    .catch(error => {
        rfidStatus.innerHTML = '';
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
    
    // Update row numbers
    const rows = tbody.querySelectorAll('tr');
    rows.forEach((row, index) => {
        if (row.querySelector('td')) {
            row.querySelector('td').textContent = index + 2;
        }
    });
    
    // Insert at top
    if (tbody.firstChild) {
        tbody.insertBefore(newRow, tbody.firstChild);
    } else {
        tbody.appendChild(newRow);
    }
    
    // Remove last row if more than 10
    if (tbody.children.length > 10) {
        tbody.removeChild(tbody.lastChild);
    }
}

// Auto-refresh statistik setiap 10 detik
setInterval(function() {
    fetch('<?= base_url('absensi') ?>')
        .then(response => response.text())
        .then(html => {
            // Parse dan update statistik jika perlu
        })
        .catch(error => console.error('Error refreshing:', error));
}, 10000);

// Focus on input when page loads
window.addEventListener('load', function() {
    rfidInput.focus();
});
</script>
