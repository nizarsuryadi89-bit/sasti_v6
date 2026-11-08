<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Detail Pelanggaran Siswa</h2>
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($siswa): ?>
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="mb-0">Informasi Siswa</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 text-center">
                    <img src="<?= base_url('assets/foto_siswa/' . $siswa->foto) ?>" alt="Foto Siswa" class="img-thumbnail" width="150">
                </div>
                <div class="col-md-10">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150px">NIM</th>
                            <td>: <?= $siswa->nim ?></td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>: <?= $siswa->nama ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>: <?= $siswa->rombel ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Daftar Pelanggaran</h4>
                <?php if (isset($is_admin) && $is_admin): ?>
                <div class="admin-controls">
                    <span class="badge bg-danger me-2">
                        <i class="bi bi-shield-lock me-1"></i>Mode Administrator
                    </span>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Filter Periode -->
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small text-muted">
                        <i class="bi bi-calendar-range me-1"></i>Periode Awal
                    </label>
                    <input type="date" class="form-control form-control-sm" id="startDate" 
                           value="<?= $start_date ?>" onchange="filterPeriode()">
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted">
                        <i class="bi bi-calendar-range me-1"></i>Periode Akhir
                    </label>
                    <input type="date" class="form-control form-control-sm" id="endDate" 
                           value="<?= $end_date ?>" onchange="filterPeriode()">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="resetPeriode()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="applyFilter()">
                        <i class="bi bi-search me-1"></i>Terapkan
                    </button>
                </div>
            </div>
            
            <div class="mt-2">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Periode saat ini: <strong><?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></strong>
                    <span class="badge bg-info ms-2">
                        <?= date('F Y', strtotime($start_date)) ?> - <?= date('F Y', strtotime($end_date)) ?>
                    </span>
                </small>
            </div>
        </div>
        <div class="card-body">
            <!-- Statistik Pelanggaran -->
            <?php if (!empty($pelanggaran)): ?>
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center py-2">
                            <h6 class="card-title mb-1">Total Pelanggaran</h6>
                            <h4 class="mb-0"><?= count($pelanggaran) ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center py-2">
                            <h6 class="card-title mb-1">Total Poin</h6>
                            <h4 class="mb-0"><?= array_sum(array_column($pelanggaran, 'pelanggaran_point')) ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center py-2">
                            <h6 class="card-title mb-1">Rata-rata Poin</h6>
                            <h4 class="mb-0"><?= round(array_sum(array_column($pelanggaran, 'pelanggaran_point')) / count($pelanggaran), 1) ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center py-2">
                            <h6 class="card-title mb-1">Periode</h6>
                            <h6 class="mb-0"><?= date('M Y', strtotime($start_date)) ?> - <?= date('M Y', strtotime($end_date)) ?></h6>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <?php if (isset($is_admin) && $is_admin): ?>
                            <th width="120px">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pelanggaran)): ?>
                            <?php $no = 1; foreach ($pelanggaran as $row): ?>
                                <tr data-id="<?= $row->id ?>">
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($row->pelanggaran_tgl)) ?></td>
                                    <td><?= $row->pelanggaran_nama ?></td>
                                    <td class="text-center"><?= $row->pelanggaran_point ?></td>
                                    <?php if (isset($is_admin) && $is_admin): ?>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="hapusPelanggaran(<?= $row->id ?>, '<?= htmlspecialchars($row->pelanggaran_nama) ?>', '<?= date('d M Y', strtotime($row->pelanggaran_tgl)) ?>')"
                                                title="Hapus Pelanggaran">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= (isset($is_admin) && $is_admin) ? '5' : '4' ?>" class="text-center text-danger">
                                    <div class="py-3">
                                        <i class="bi bi-calendar-x display-4 text-muted"></i>
                                        <h5 class="mt-2">Tidak ada data pelanggaran</h5>
                                        <p class="text-muted mb-0">
                                            Tidak ada data pelanggaran ditemukan untuk siswa ini<br>
                                            pada periode <strong><?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></strong>
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function hapusPelanggaran(id, namaPelanggaran, tanggal) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        html: `
            <div class="text-start">
                <p><strong>Apakah Anda yakin ingin menghapus pelanggaran ini?</strong></p>
                <div class="alert alert-warning">
                    <strong>Detail Pelanggaran:</strong><br>
                    • Jenis: ${namaPelanggaran}<br>
                    • Tanggal: ${tanggal}<br>
                    • ID: ${id}
                </div>
                <p class="text-danger"><small><i class="bi bi-exclamation-triangle me-1"></i>Tindakan ini tidak dapat dibatalkan!</small></p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Ya, Hapus!',
        cancelButtonText: '<i class="bi bi-x-circle me-1"></i>Batal',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading
            Swal.fire({
                title: 'Menghapus...',
                text: 'Sedang memproses penghapusan pelanggaran',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Kirim request hapus
            fetch('<?= site_url('pelanggaran/hapus_pelanggaran') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    id: id,
                    nim: '<?= $siswa->nim ?? '' ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#28a745',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        // Reload halaman untuk memperbarui data
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: data.message || 'Terjadi kesalahan saat menghapus pelanggaran',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem. Silakan coba lagi.',
                    icon: 'error',
                    confirmButtonColor: '#d33'
                });
            });
        }
    });
}

// Keyboard shortcut untuk administrator (Ctrl+Shift+H untuk hapus)
<?php if (isset($is_admin) && $is_admin): ?>
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.shiftKey && e.key === 'H') {
        e.preventDefault();
        // Tampilkan dialog untuk memilih pelanggaran yang akan dihapus
        Swal.fire({
            title: 'Hapus Pelanggaran',
            text: 'Pilih ID pelanggaran yang akan dihapus:',
            input: 'number',
            inputPlaceholder: 'Masukkan ID pelanggaran',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            inputValidator: (value) => {
                if (!value) {
                    return 'ID pelanggaran harus diisi!';
                }
                if (value <= 0) {
                    return 'ID pelanggaran tidak valid!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const id = result.value;
                // Cari data pelanggaran berdasarkan ID
                const row = document.querySelector(`tr[data-id="${id}"]`);
                if (row) {
                    const namaPelanggaran = row.querySelector('td:nth-child(3)').textContent;
                    const tanggal = row.querySelector('td:nth-child(2)').textContent;
                    hapusPelanggaran(id, namaPelanggaran, tanggal);
                } else {
                    Swal.fire('Error!', 'ID pelanggaran tidak ditemukan', 'error');
                }
            }
        });
    }
});
<?php endif; ?>

// Fungsi untuk filter periode
function filterPeriode() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    if (startDate && endDate) {
        if (startDate > endDate) {
            Swal.fire({
                title: 'Periode Tidak Valid',
                text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return false;
        }
    }
    return true;
}

function resetPeriode() {
    // Reset ke periode default (Juli tahun berjalan sampai sekarang)
    const currentYear = new Date().getFullYear();
    const currentMonth = new Date().getMonth() + 1; // 0-11
    
    let startYear = currentYear;
    if (currentMonth < 7) {
        startYear = currentYear - 1;
    }
    
    const startDate = startYear + '-07-01';
    const endDate = new Date().toISOString().split('T')[0];
    
    document.getElementById('startDate').value = startDate;
    document.getElementById('endDate').value = endDate;
}

function applyFilter() {
    if (filterPeriode()) {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        // Reload halaman dengan parameter periode baru
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('start_date', startDate);
        currentUrl.searchParams.set('end_date', endDate);
        
        window.location.href = currentUrl.toString();
    }
}
</script>

<style>
.admin-controls .badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.btn-danger {
    transition: all 0.3s ease;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
}

.table tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

/* Responsive untuk mobile */
@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .admin-controls {
        text-align: center;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
    
    .row.g-2 {
        margin: 0;
    }
    
    .col-md-4 {
        margin-bottom: 1rem;
    }
}

/* Styling untuk filter periode */
.form-control-sm {
    font-size: 0.875rem;
}

.form-label {
    font-weight: 500;
    color: #6c757d;
}

.btn-outline-primary:hover {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}

/* Badge styling */
.badge.bg-info {
    background-color: #17a2b8 !important;
    color: white;
}

.badge.bg-danger {
    background-color: #dc3545 !important;
    color: white;
}

/* Statistik cards styling */
.card.bg-primary, .card.bg-warning, .card.bg-info, .card.bg-success {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card.bg-primary:hover, .card.bg-warning:hover, .card.bg-info:hover, .card.bg-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.card.bg-primary .card-title,
.card.bg-warning .card-title,
.card.bg-info .card-title,
.card.bg-success .card-title {
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card.bg-primary h4,
.card.bg-warning h4,
.card.bg-info h4,
.card.bg-success h4,
.card.bg-success h6 {
    font-weight: 700;
    margin: 0;
}




</style>
</body>