<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="mb-1 fw-bold">
                        <i class="bi bi-credit-card-2-front me-2"></i>
                        Update Kode RFID Siswa
                    </h2>
                    <p class="text-muted mb-0">Update atau tambahkan kode RFID untuk kartu absensi siswa</p>
                </div>
                <div>
                    <a href="<?= base_url('siswa') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Update RFID -->
    <div class="row mb-4">
        <div class="col-12 col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>
                        Form Update RFID
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form id="formUpdateRFID">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="cari_nim" class="form-label">
                                    Cari Siswa (NIM / Nama) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="cari_nim" name="cari_nim"
                                        placeholder="Masukkan NIM atau Nama siswa..." autocomplete="off">
                                    <button type="button" class="btn btn-primary" onclick="cariSiswa()">
                                        <i class="bi bi-search"></i> Cari
                                    </button>
                                </div>
                                <small class="text-muted">Masukkan NIM atau Nama untuk mencari data</small>
                            </div>

                            <div class="col-md-6">
                                <label for="rfid" class="form-label">
                                    Kode RFID <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="rfid" name="rfid"
                                    placeholder="Tempelkan kartu RFID atau ketik manual..." autocomplete="off"
                                    style="font-size: 1.2rem; letter-spacing: 2px;" required>
                                <small class="text-muted">Tempelkan kartu RFID di reader atau ketik manual</small>
                            </div>

                            <!-- Info Siswa -->
                            <div class="col-12" id="infoSiswa" style="display: none;">
                                <div class="alert alert-info">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h6 class="mb-2 fw-bold">
                                                <i class="bi bi-person-circle me-2"></i>
                                                <span id="siswaNama">-</span>
                                            </h6>
                                            <p class="mb-0 text-muted">
                                                NIM: <strong id="siswaNim">-</strong> |
                                                Kelas: <strong id="siswaKelas">-</strong>
                                            </p>
                                            <p class="mb-0 mt-2">
                                                RFID Saat Ini: <strong id="siswaRfidLama"
                                                    class="text-warning">-</strong>
                                            </p>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <input type="hidden" id="nim" name="nim">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg" id="btnUpdate">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Update RFID
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Siswa dengan RFID -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-list-ul me-2"></i>
                            Daftar Siswa & RFID
                        </h5>
                        <div class="input-group" style="max-width: 300px;">
                            <input type="text" class="form-control" id="searchTable" placeholder="Cari siswa...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="tableSiswaRFID">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>NIM</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Kode RFID</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($siswa)): ?>
                                    <?php $no = 1;
                                    foreach ($siswa as $s): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= html_escape($s->nim) ?></td>
                                            <td><?= html_escape($s->nama) ?></td>
                                            <td><?= html_escape($s->rombel_nama ?? '-') ?></td>
                                            <td>
                                                <?php if (!empty($s->rfid)): ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-credit-card me-1"></i>
                                                        <?= html_escape($s->rfid) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                                        Belum Terdaftar
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if (!empty($s->rfid)): ?>
                                                    <span class="badge bg-success">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Tidak Aktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-primary"
                                                    onclick="editRFID('<?= $s->nim ?>', '<?= html_escape($s->nama) ?>', '<?= html_escape($s->rombel_nama ?? '-') ?>', '<?= html_escape($s->rfid ?? '') ?>')">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Tidak ada data siswa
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
    // Initialize DataTable
    $(document).ready(function () {
        $('#tableSiswaRFID').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            pageLength: 25,
            responsive: true
        });

        // Search functionality
        $('#searchTable').on('keyup', function () {
            $('#tableSiswaRFID').DataTable().search(this.value).draw();
        });
    });

    // Cari siswa
    function cariSiswa() {
        const nim = $('#cari_nim').val().trim();

        if (!nim) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Masukkan NIM siswa terlebih dahulu!',
                confirmButtonText: 'OK'
            });
            return;
        }

        fetch('<?= base_url('siswa/get_siswa_rfid') ?>?nim=' + encodeURIComponent(nim))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $('#siswaNama').text(data.siswa.nama);
                    $('#siswaNim').text(data.siswa.nim);
                    $('#siswaKelas').text(data.siswa.rombel_nama);
                    $('#siswaRfidLama').text(data.siswa.rfid || 'Belum Terdaftar');
                    $('#nim').val(data.siswa.nim);
                    $('#infoSiswa').show();
                    $('#rfid').focus();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: data.message || 'Siswa tidak ditemukan!',
                        confirmButtonText: 'OK'
                    });
                    $('#infoSiswa').hide();
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat mencari siswa',
                    confirmButtonText: 'OK'
                });
            });
    }

    // Edit RFID dari tabel
    function editRFID(nim, nama, kelas, rfidLama) {
        $('#cari_nim').val(nim);
        $('#siswaNama').text(nama);
        $('#siswaNim').text(nim);
        $('#siswaKelas').text(kelas);
        $('#siswaRfidLama').text(rfidLama || 'Belum Terdaftar');
        $('#nim').val(nim);
        $('#rfid').val(rfidLama || '');
        $('#infoSiswa').show();
        $('#rfid').focus();

        // Scroll to form
        $('html, body').animate({
            scrollTop: $('.card').offset().top - 100
        }, 500);
    }

    // Submit form
    $('#formUpdateRFID').on('submit', function (e) {
        e.preventDefault();

        const nim = $('#nim').val();
        const rfid = $('#rfid').val().trim();

        if (!nim) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Pilih siswa terlebih dahulu!',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (!rfid) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Kode RFID tidak boleh kosong!',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Update RFID?',
            html: `Yakin ingin mengupdate kode RFID untuk <strong>${$('#siswaNama').text()}</strong>?<br>
               RFID Baru: <strong>${rfid}</strong>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('nim', nim);
                formData.append('rfid', rfid);

                fetch('<?= base_url('siswa/proses_update_rfid') ?>', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonText: 'OK',
                                timer: 2000
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat mengupdate RFID',
                            confirmButtonText: 'OK'
                        });
                    });
            }
        });
    });

    // Enter key untuk cari siswa
    $('#cari_nim').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            cariSiswa();
        }
    });

    // Auto-focus RFID input setelah kartu terdeteksi (untuk RFID reader)
    let rfidTimeout;
    $('#rfid').on('input', function () {
        clearTimeout(rfidTimeout);
        rfidTimeout = setTimeout(function () {
            // Auto-submit jika sudah ada NIM dan RFID terdeteksi
            if ($('#nim').val() && $('#rfid').val().length >= 8) {
                // Bisa auto-submit atau hanya validasi
            }
        }, 500);
    });
</script>