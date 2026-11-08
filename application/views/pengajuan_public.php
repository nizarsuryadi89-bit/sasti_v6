<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Izin / Dispen - SASTI PATAS</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .header-section {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
        }
        .form-card .card-header {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            border: none;
            border-radius: 12px 12px 0 0;
            padding: 1.25rem 1.5rem;
        }
        .form-card .card-body {
            padding: 1.5rem;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        .btn-secondary {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
        }
        .student-list {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.5rem;
        }
        .student-item {
            padding: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .student-item:hover {
            background-color: #f8fafc;
        }
        .student-item:last-child {
            border-bottom: none;
        }
        .student-item input[type="checkbox"] {
            margin-right: 0.75rem;
        }
        .info-card {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        #siswaDropdown {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            margin-top: 0.25rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background: white;
        }
        #siswaDropdown .dropdown-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        #siswaDropdown .dropdown-item:hover {
            background-color: #f8fafc;
        }
        #siswaDropdown .dropdown-item-text {
            padding: 0.75rem 1rem;
        }
        .position-relative {
            position: relative;
        }
        @media (max-width: 768px) {
            body {
                padding: 1rem 0;
            }
            .header-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1000px;">
        <!-- Header -->
        <div class="header-section text-center">
            <h1 class="mb-2">
                <i class="bi bi-file-earmark-text-fill me-2"></i>
                Pengajuan Izin / Dispen
            </h1>
            <p class="mb-0" style="opacity: 0.9;">
                Sistem pengajuan surat izin dan dispensasi untuk siswa (Tanpa Login)
            </p>
        </div>

        <!-- Info Card -->
        <div class="info-card">
            <div class="d-flex align-items-start">
                <i class="bi bi-info-circle-fill text-primary me-2" style="font-size: 1.5rem;"></i>
                <div>
                    <h6 class="fw-bold mb-2">Informasi</h6>
                    <p class="mb-0 small">
                        Form ini dapat digunakan untuk mengajukan izin/dispen untuk satu siswa atau beberapa siswa sekaligus. 
                        Pengajuan akan ditinjau oleh piket/guru yang berwenang.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <div class="card-header">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-file-earmark-plus me-2"></i>
                    Form Pengajuan
                </h5>
            </div>
            <div class="card-body">
                <form id="formPengajuan" method="POST" action="<?= base_url('surat/simpan_pengajuan_public') ?>" novalidate>
                    <!-- Pilihan Jenis Pengajuan -->
                    <div class="mb-4">
                        <label class="form-label">Jenis Pengajuan <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="jenis_pengajuan" id="single" value="single" checked>
                            <label class="btn btn-outline-primary" for="single">
                                <i class="bi bi-person me-1"></i>Satu Siswa
                            </label>
                            
                            <input type="radio" class="btn-check" name="jenis_pengajuan" id="multiple" value="multiple">
                            <label class="btn btn-outline-primary" for="multiple">
                                <i class="bi bi-people me-1"></i>Beberapa Siswa
                            </label>
                        </div>
                    </div>

                    <!-- Form Satu Siswa -->
                    <div id="formSingle" class="pengajuan-form">
                        <div class="mb-3">
                            <label for="searchSiswaSingle" class="form-label">Cari Siswa <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="text" 
                                       class="form-control" 
                                       id="searchSiswaSingle" 
                                       placeholder="Cari berdasarkan nama, NIM, atau RFID..." 
                                       autocomplete="off">
                                <input type="hidden" name="nim" id="nim">
                                <div id="siswaDropdown" class="dropdown-menu w-100" style="max-height: 300px; overflow-y: auto; display: none;">
                                    <!-- Hasil pencarian akan muncul di sini -->
                                </div>
                            </div>
                            <small class="text-muted">Ketik nama, NIM, atau RFID siswa untuk mencari</small>
                            <div id="selectedSiswaInfo" class="mt-2" style="display: none;">
                                <div class="alert alert-info p-2 mb-0">
                                    <i class="bi bi-check-circle me-1"></i>
                                    <strong id="selectedSiswaName"></strong> 
                                    (NIM: <span id="selectedSiswaNim"></span>)
                                    - <span id="selectedSiswaKelas"></span>
                                    <button type="button" class="btn btn-sm btn-link p-0 ms-2" id="clearSiswa">
                                        <i class="bi bi-x-circle"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Beberapa Siswa -->
                    <div id="formMultiple" class="pengajuan-form" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">Filter Siswa</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <select class="form-select" id="filterKelas">
                                        <option value="">Semua Kelas</option>
                                        <?php foreach ($rombel as $r): ?>
                                            <option value="<?= $r->rombel_id ?>"><?= htmlspecialchars($r->rombel_nama) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="searchSiswa" placeholder="Cari nama atau NIM...">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Pilih Siswa <span class="text-danger">*</span>
                                <small class="text-muted">(Pilih beberapa siswa sesuai kebutuhan, minimal 1 siswa)</small>
                            </label>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll" style="display: none;">
                                        <i class="bi bi-check-all me-1"></i>Pilih Semua yang Tampil
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll" style="display: none;">
                                        <i class="bi bi-x-square me-1"></i>Batal Pilih Semua
                                    </button>
                                </div>
                                <span class="badge bg-primary" id="selectedCount">0 siswa dipilih</span>
                            </div>
                            <div class="student-list" id="studentList">
                                <?php foreach ($siswa as $s): ?>
                                    <div class="student-item" 
                                         data-nim="<?= htmlspecialchars($s->nim) ?>" 
                                         data-nama="<?= htmlspecialchars($s->nama) ?>" 
                                         data-kelas="<?= htmlspecialchars($s->rombel_nama ?? '-') ?>"
                                         data-rombel-id="<?= isset($s->rombel_id) ? htmlspecialchars($s->rombel_id) : '' ?>">
                                        <input type="checkbox" name="nims[]" value="<?= htmlspecialchars($s->nim) ?>" class="student-checkbox">
                                        <strong><?= htmlspecialchars($s->nama) ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            NIM: <?= htmlspecialchars($s->nim) ?> | 
                                            Kelas: <?= htmlspecialchars($s->rombel_nama ?? '-') ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Anda dapat memilih beberapa siswa sesuai kebutuhan. Tidak perlu memilih semua siswa.
                            </small>
                        </div>
                    </div>

                    <!-- Data Umum -->
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">Data Pengajuan</h6>

                    <div class="mb-3">
                        <label for="keterangan_absen" class="form-label">Keterangan Absen <span class="text-danger">*</span></label>
                        <select class="form-select" name="keterangan_absen" id="keterangan_absen" required>
                            <option value="">-- Pilih Keterangan --</option>
                            <option value="i">Izin</option>
                            <option value="s">Sakit</option>
                            <option value="d">Dispen / Pulang</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_absen" class="form-label">Tanggal Absen <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal_absen" id="tanggal_absen" required min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="waktu_absen" class="form-label">Waktu Absen</label>
                        <input type="time" class="form-control" name="waktu_absen" id="waktu_absen" value="<?= date('H:i') ?>">
                        <small class="text-muted">Kosongkan jika tidak diperlukan</small>
                    </div>

                    <div class="mb-4">
                        <label for="alasan" class="form-label">Alasan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="alasan" id="alasan" rows="4" required placeholder="Masukkan alasan izin/dispen..."></textarea>
                    </div>

                    <!-- Button -->
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= base_url('auth') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>Ajukan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    (function() {
        'use strict';
        
        let searchTimeout = null;
        let selectedSiswa = null;
        
        // Toggle form single/multiple
        $('input[name="jenis_pengajuan"]').on('change', function() {
            const jenis = $(this).val();
            if (jenis === 'single') {
                $('#formSingle').show();
                $('#formMultiple').hide();
                $('#formSingle input').prop('required', true);
                // Hapus required dari checkbox - validasi akan dilakukan di JavaScript
                $('#formMultiple input[type="checkbox"]').prop('required', false);
            } else {
                $('#formSingle').hide();
                $('#formMultiple').show();
                $('#formSingle input').prop('required', false);
                // JANGAN set required pada checkbox - hanya validasi JavaScript
                $('#formMultiple input[type="checkbox"]').prop('required', false);
                // Clear selected siswa saat switch ke multiple
                clearSelectedSiswa();
            }
            updateSelectedCount();
        });
        
        // Search siswa untuk single form
        $('#searchSiswaSingle').on('input', function() {
            const keyword = $(this).val().trim();
            
            // Clear timeout sebelumnya
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Jika keyword kurang dari 2 karakter, sembunyikan dropdown
            if (keyword.length < 2) {
                $('#siswaDropdown').hide().empty();
                return;
            }
            
            // Debounce search
            searchTimeout = setTimeout(function() {
                searchSiswa(keyword);
            }, 300);
        });
        
        // Hide dropdown saat klik di luar
        $(document).on('click', function(e) {
            if (!$(e.target).closest('#searchSiswaSingle, #siswaDropdown').length) {
                $('#siswaDropdown').hide();
            }
        });
        
        // Function untuk search siswa
        function searchSiswa(keyword) {
            $.ajax({
                url: '<?= site_url('surat/search_siswa_public') ?>',
                method: 'GET',
                data: { q: keyword },
                dataType: 'json',
                success: function(data) {
                    const dropdown = $('#siswaDropdown');
                    dropdown.empty();
                    
                    if (data.length === 0) {
                        dropdown.append('<div class="dropdown-item-text text-muted">Tidak ada siswa ditemukan</div>');
                    } else {
                        data.forEach(function(siswa) {
                            const item = $('<a class="dropdown-item" href="#" data-nim="' + siswa.nim + '" data-nama="' + htmlspecialchars(siswa.nama) + '" data-kelas="' + htmlspecialchars(siswa.rombel_nama) + '">' + htmlspecialchars(siswa.display) + '</a>');
                            item.on('click', function(e) {
                                e.preventDefault();
                                selectSiswa(siswa);
                            });
                            dropdown.append(item);
                        });
                    }
                    
                    dropdown.show();
                },
                error: function() {
                    $('#siswaDropdown').html('<div class="dropdown-item-text text-danger">Error saat mencari siswa</div>').show();
                }
            });
        }
        
        // Function untuk select siswa
        function selectSiswa(siswa) {
            selectedSiswa = siswa;
            $('#nim').val(siswa.nim);
            $('#searchSiswaSingle').val(siswa.display);
            $('#selectedSiswaName').text(siswa.nama);
            $('#selectedSiswaNim').text(siswa.nim);
            $('#selectedSiswaKelas').text(siswa.rombel_nama);
            $('#selectedSiswaInfo').show();
            $('#siswaDropdown').hide();
        }
        
        // Function untuk clear selected siswa
        function clearSelectedSiswa() {
            selectedSiswa = null;
            $('#nim').val('');
            $('#searchSiswaSingle').val('');
            $('#selectedSiswaInfo').hide();
            $('#siswaDropdown').hide().empty();
        }
        
        // Clear siswa button
        $('#clearSiswa').on('click', function(e) {
            e.preventDefault();
            clearSelectedSiswa();
        });
        
        // Helper function untuk escape HTML
        function htmlspecialchars(str) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return str.replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        // Filter siswa berdasarkan kelas
        $('#filterKelas').on('change', function() {
            filterStudents();
        });

        // Search siswa
        $('#searchSiswa').on('input', function() {
            filterStudents();
        });

        // Update selected count
        function updateSelectedCount() {
            const count = $('.student-checkbox:checked').length;
            $('#selectedCount').text(count + ' siswa dipilih');
            
            // Show/hide select all buttons
            if ($('#formMultiple').is(':visible')) {
                $('#selectAll, #deselectAll').show();
            } else {
                $('#selectAll, #deselectAll').hide();
            }
        }

        // Select all visible students
        $('#selectAll').on('click', function() {
            $('.student-item:visible .student-checkbox').prop('checked', true);
            updateSelectedCount();
        });

        // Deselect all
        $('#deselectAll').on('click', function() {
            $('.student-checkbox').prop('checked', false);
            updateSelectedCount();
        });

        // Update count when checkbox changes
        $(document).on('change', '.student-checkbox', function() {
            updateSelectedCount();
        });

        // Update count when form type changes
        $('input[name="jenis_pengajuan"]').on('change', function() {
            updateSelectedCount();
        });

        // Form submission
        $('#formPengajuan').on('submit', function(e) {
            e.preventDefault();
            
            const jenis = $('input[name="jenis_pengajuan"]:checked').val();
            
            // Validasi
            if (jenis === 'single') {
                const nim = $('#nim').val().trim();
                if (!nim || !selectedSiswa) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Pilih siswa terlebih dahulu dengan mencari nama, NIM, atau RFID'
                    });
                    return false;
                }
            } else {
                // Validasi untuk multiple - hanya perlu minimal 1 siswa dipilih
                // TIDAK perlu memilih semua siswa, cukup beberapa siswa sesuai kebutuhan
                const checked = $('.student-checkbox:checked').length;
                if (checked === 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        html: 'Pilih <strong>minimal satu siswa</strong> untuk diajukan izin/dispen.<br><br><small class="text-muted">Anda tidak perlu memilih semua siswa, cukup pilih beberapa siswa yang diperlukan.</small>'
                    });
                    return false;
                }
                
                // Jika sudah ada minimal 1 siswa dipilih, lanjutkan
                // Tidak ada validasi yang mengharuskan semua siswa dipilih
            }
            
            // Show loading
            Swal.fire({
                title: 'Mengirim pengajuan...',
                allowOutsideClick: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
            
            // Submit form via AJAX
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            html: response.message + '<br><br><small>Pengajuan akan ditinjau oleh piket/guru yang berwenang.</small>',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#10b981'
                        }).then(function() {
                            $('#formPengajuan')[0].reset();
                            $('input[name="jenis_pengajuan"][value="single"]').prop('checked', true).trigger('change');
                            $('.student-checkbox').prop('checked', false);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: response.message + (response.errors ? '<br><br><small>' + response.errors.join('<br>') + '</small>' : ''),
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                },
                error: function(xhr) {
                    let message = 'Terjadi kesalahan saat mengirim pengajuan';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: message,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        });

        // Filter siswa berdasarkan kelas - improved version
        function filterStudents() {
            const kelasId = $('#filterKelas').val();
            const searchTerm = $('#searchSiswa').val().toLowerCase();
            
            $('.student-item').each(function() {
                const $item = $(this);
                const nim = ($item.data('nim') || '').toLowerCase();
                const nama = ($item.data('nama') || '').toLowerCase();
                const kelas = ($item.data('kelas') || '').toLowerCase();
                const rombelId = $item.attr('data-rombel-id') || '';
                
                let show = true;
                
                // Filter by kelas
                if (kelasId && rombelId && rombelId !== kelasId) {
                    show = false;
                }
                
                // Filter by search
                if (searchTerm && !nim.includes(searchTerm) && !nama.includes(searchTerm) && !kelas.includes(searchTerm)) {
                    show = false;
                }
                
                $item.toggle(show);
            });
        }
    })();
    </script>
</body>
</html>

