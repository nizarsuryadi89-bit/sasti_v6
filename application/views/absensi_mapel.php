<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Mata Pelajaran - SASTI</title>
    <!-- CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
        }

        .attendance-card {
            transition: transform 0.2s;
            cursor: pointer;
        }

        .attendance-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .status-btn.active {
            border: 2px solid #000;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold text-primary"><i class="bi bi-journal-check"></i> Absensi Mata Pelajaran</h2>
                <p class="text-muted">Silakan pilih Kelas dan Mata Pelajaran untuk memulai absensi.</p>
            </div>
        </div>

        <!-- Selection Form -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form action="<?= base_url('akademik/input_absen') ?>" method="post" id="form-selection">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-bold">Pilih Kelas (Rombel)</label>
                                    <select name="rombel_id" id="rombel_id" class="form-select" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php foreach ($rombel as $r): ?>
                                            <option value="<?= $r->rombel_id ?>">
                                                <?= $r->rombel_nama ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-bold">Pilih Mata Pelajaran</label>
                                    <select name="mapel_id" id="mapel_id" class="form-select" required>
                                        <option value="">-- Pilih Mapel --</option>
                                        <?php foreach ($mapel as $m): ?>
                                            <option value="<?= $m->id ?>">
                                                <?= $m->nama_mapel ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100" id="btn-load-siswa">
                                        <i class="bi bi-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student List Section (Hidden initially) -->
        <div id="student-list-container" style="display: none;">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Siswa - <span id="label-kelas"></span> - <span id="label-mapel"></span></h5>
                    <span class="badge bg-light text-dark h5 mb-0" id="label-tanggal">
                        <?= date('d M Y') ?>
                    </span>
                </div>
                <div class="card-body">
                    <form id="form-absensi">
                        <input type="hidden" name="rombel_id" id="input_rombel_id">
                        <input type="hidden" name="mapel_id" id="input_mapel_id">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="10%">NIM</th>
                                        <th width="30%">Nama Siswa</th>
                                        <th width="40%">Status Kehadiran</th>
                                        <th width="15%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="student-tbody">
                                    <!-- Data will be loaded here via AJAX -->
                                </tbody>
                            </table>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="button" class="btn btn-success px-4" id="btn-save">
                                <i class="bi bi-save"></i> Simpan Absensi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {

            // Load Siswa Button
            $('#btn-load-siswa').click(function () {
                const rombelId = $('#rombel_id').val();
                const mapelId = $('#mapel_id').val();

                if (!rombelId || !mapelId) {
                    Swal.fire('Perhatian', 'Silakan pilih Kelas dan Mata Pelajaran terlebih dahulu', 'warning');
                    return;
                }

                // Set labels
                $('#label-kelas').text($('#rombel_id option:selected').text());
                $('#label-mapel').text($('#mapel_id option:selected').text());

                // Set hidden inputs
                $('#input_rombel_id').val(rombelId);
                $('#input_mapel_id').val(mapelId);

                // Show Loading
                Swal.fire({
                    title: 'Memuat Data...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // AJAX Request
                $.ajax({
                    url: '<?= base_url("akademik/get_siswa_absen") ?>',
                    method: 'POST',
                    data: { rombel_id: rombelId, mapel_id: mapelId },
                    dataType: 'json',
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            let html = '';
                            if (response.data.length > 0) {
                                response.data.forEach((siswa, index) => {
                                    // Default status selected: Hadir
                                    let status = siswa.status_absen || 'Hadir';

                                    html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${siswa.nim}</td>
                                    <td>${siswa.nama}</td>
                                    <td>
                                        <div class="btn-group w-100" role="group">
                                            <input type="radio" class="btn-check" name="status[${siswa.nim}]" id="hadir_${siswa.nim}" value="Hadir" ${status == 'Hadir' ? 'checked' : ''}>
                                            <label class="btn btn-outline-success" for="hadir_${siswa.nim}">Hadir</label>

                                            <input type="radio" class="btn-check" name="status[${siswa.nim}]" id="izin_${siswa.nim}" value="Izin" ${status == 'Izin' ? 'checked' : ''}>
                                            <label class="btn btn-outline-warning" for="izin_${siswa.nim}">Izin</label>

                                            <input type="radio" class="btn-check" name="status[${siswa.nim}]" id="sakit_${siswa.nim}" value="Sakit" ${status == 'Sakit' ? 'checked' : ''}>
                                            <label class="btn btn-outline-info" for="sakit_${siswa.nim}">Sakit</label>

                                            <input type="radio" class="btn-check" name="status[${siswa.nim}]" id="alpha_${siswa.nim}" value="Alpha" ${status == 'Alpha' ? 'checked' : ''}>
                                            <label class="btn btn-outline-danger" for="alpha_${siswa.nim}">Alpha</label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" name="keterangan[${siswa.nim}]" value="${siswa.keterangan || ''}" placeholder="Ket...">
                                    </td>
                                </tr>
                            `;
                                });
                                $('#student-tbody').html(html);
                                $('#student-list-container').fadeIn();
                            } else {
                                Swal.fire('Info', 'Tidak ada siswa di kelas ini.', 'info');
                                $('#student-list-container').hide();
                            }
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function () {
                        Swal.close();
                        Swal.fire('Error', 'Terjadi kesalahan server', 'error');
                    }
                });
            });

            // Save Absensi
            $('#btn-save').click(function () {
                const formData = $('#form-absensi').serialize();

                Swal.fire({
                    title: 'Simpan Absensi?',
                    text: "Pastikan data sudah benar",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url("akademik/simpan_absen_mapel") ?>',
                            method: 'POST',
                            data: formData,
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Berhasil', 'Data absensi berhasil disimpan', 'success');
                                } else {
                                    Swal.fire('Gagal', 'Gagal menyimpan data', 'error');
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'Terjadi kesalahan server', 'error');
                            }
                        });
                    }
                });
            });

        });
    </script>

</body>

</html>