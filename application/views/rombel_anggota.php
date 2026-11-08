<style>
    .pengguna-body {
        padding: 2rem;
        background: #f8fafc;
        min-height: 100vh;
    }



    .p-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        height: 100%;
    }

    .table-premium {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-premium tbody td {
        padding: 1rem;
        vertical-align: middle;
        font-size: 0.875rem;
    }

    .custom-checkbox .form-check-input {
        width: 1.25em;
        height: 1.25em;
        cursor: pointer;
    }

    .btn-action-remove {
        color: #ef4444;
        background: #fef2f2;
        border: none;
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.2s;
    }

    .btn-action-remove:hover {
        background: #fee2e2;
        color: #b91c1c;
    }
</style>

<div class="pengguna-body">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
        <a href="<?= site_url('rombel') ?>" class="text-secondary text-decoration-none me-3 fs-3" title="Kembali">
            <i class="bi bi-arrow-left-circle-fill"></i>
        </a>
        <div>
            <h4 class="fw-bold text-dark mb-1">Distribusi Siswa: <span
                    class="text-primary"><?= html_escape($rombel->rombel_nama) ?></span> 🎓</h4>
            <p class="mb-0 text-muted small">Atur keanggotaan siswa untuk rombongan belajar ini.</p>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Panel Kiri: Anggota Saat Ini -->
        <div class="col-lg-5">
            <div class="p-card" style="border-top: 4px solid #10b981;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-people-fill text-success me-2"></i> Anggota Kelas
                        Saat Ini</h5>
                    <span
                        class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><?= count($anggota) ?>
                        Siswa</span>
                </div>

                <div class="table-responsive table-premium">
                    <table class="table table-hover mb-0" id="table-anggota">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($anggota)): ?>
                                <?php $no = 1;
                                foreach ($anggota as $a): ?>
                                    <tr>
                                        <td class="text-muted fw-bold"><?= $no++ ?></td>
                                        <td><?= html_escape($a->nim) ?></td>
                                        <td class="fw-semibold text-dark"><?= html_escape($a->nama) ?></td>
                                        <td class="text-center">
                                            <a href="<?= site_url('rombel/keluarkan_anggota/' . $a->nim . '/' . $rombel->rombel_id) ?>"
                                                class="btn-action-remove text-decoration-none"
                                                onclick="return confirm('Keluarkan siswa ini dari kelas?')">
                                                <i class="bi bi-x-circle-fill me-1"></i>Keluarkan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Tambahkan Siswa -->
        <div class="col-lg-7">
            <div class="p-card" style="border-top: 4px solid #3b82f6;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i> Tambahkan
                    Siswa Massal</h5>
                <p class="text-muted small mb-4">Pilih siswa dari daftar di bawah ini untuk ditambahkan ke
                    <strong><?= html_escape($rombel->rombel_nama) ?></strong>. Anda dapat memfilter siswa dari kelas
                    sebelumnya melalui kolom pencarian.</p>

                <form action="<?= site_url('rombel/tambah_anggota_massal') ?>" method="post" id="form-tambah-massal">
                    <input type="hidden" name="rombel_id" value="<?= $rombel->rombel_id ?>">

                    <div class="row align-items-center mb-3 g-3">
                        <div class="col-md-5">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-primary"><i
                                        class="bi bi-search"></i></span>
                                <input type="text" id="customSearchSiswa" class="form-control border-start-0 ps-0"
                                    placeholder="Cari Nama/NIM/Kelas Asal..." autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-7 d-flex justify-content-between align-items-center">
                            <div class="custom-control custom-checkbox ms-1">
                                <input type="checkbox" class="form-check-input shadow-sm" id="checkAll">
                                <label class="form-check-label fw-bold ms-2 text-primary" for="checkAll"
                                    style="cursor: pointer;">Pilih Semua</label>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Tambahkan ke Kelas
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive table-premium">
                        <table class="table table-hover mb-0" id="table-calon-anggota" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 40px;">#</th>
                                    <th>NIM</th>
                                    <th>Nama Siswa</th>
                                    <th>Rombel Saat Ini</th>
                                    <th>L/P</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($semua_siswa)): ?>
                                    <?php foreach ($semua_siswa as $s): ?>
                                        <tr>
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox custom-checkbox-row">
                                                    <input type="checkbox" class="form-check-input row-checkbox" name="nim[]"
                                                        value="<?= $s->nim ?>">
                                                </div>
                                            </td>
                                            <td><?= html_escape($s->nim) ?></td>
                                            <td class="fw-semibold text-dark"><?= html_escape($s->nama) ?></td>
                                            <td>
                                                <?php if ($s->rombel_nama): ?>
                                                    <span
                                                        class="badge bg-secondary bg-opacity-10 text-secondary"><?= html_escape($s->rombel_nama) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning">Belum Ada Kelas</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center text-muted"><?= strtoupper($s->jenis_kelamin) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Initialize DataTable for Anggota
        $('#table-anggota').DataTable({
            paging: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari:",
                lengthMenu: "_MENU_",
                info: "_START_ - _END_ dari _TOTAL_",
                paginate: { previous: "<", next: ">" },
                emptyTable: "Belum ada anggota di kelas ini."
            },
            responsive: true
        });

        // Initialize DataTable for Calon Anggota
        var tableCalon = $('#table-calon-anggota').DataTable({
            dom: "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>", // Hide default search (f)
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            language: {
                lengthMenu: "Tampilkan _MENU_ siswa",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ siswa",
                zeroRecords: "Siswa tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            },
            responsive: true,
            order: [[2, 'asc']], // Sort by Name
            columnDefs: [
                { orderable: false, targets: [0] } // Disable sorting on checkbox column
            ]
        });

        // Link Custom Search to DataTable
        $('#customSearchSiswa').on('keyup', function () {
            tableCalon.search(this.value).draw();
        });

        // Handle "Check All" across all filtered rows in DataTable
        $('#checkAll').on('click', function () {
            // Get all rows with search applied
            var rows = tableCalon.rows({ 'search': 'applied' }).nodes();
            // Check/uncheck checkboxes for all rows in the table
            $('input[type="checkbox"]', rows).prop('checked', this.checked);
        });

        // Handle form submission to include all checkboxes from all pages (hidden pages)
        $('#form-tambah-massal').on('submit', function (e) {
            var form = this;
            // Iterate over all checkboxes in the table
            tableCalon.$('input[type="checkbox"]').each(function () {
                // If checkbox is checked and not in the DOM, create a hidden input
                if (this.checked && !$.contains(document, this)) {
                    $(form).append(
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('name', this.name)
                            .val(this.value)
                    );
                }
            });

            // Cek apakah ada yang dicentang
            var checkedCount = tableCalon.$('input[type="checkbox"]:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                Swal.fire('Peringatan', 'Pilih minimal satu siswa untuk ditambahkan!', 'warning');
                return false;
            }

            // Tampilkan loading state pada tombol
            var btn = $(this).find('button[type="submit"]');
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span> Memproses...').prop('disabled', true);
        });
    });
</script>