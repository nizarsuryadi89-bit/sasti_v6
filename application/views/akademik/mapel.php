<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-mapel {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-mapel {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
    }

    .table-premium thead th {
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border-top: none;
        padding: 1rem;
    }

    .table-premium tbody td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .subject-avatar {
        width: 45px;
        height: 45px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        color: white;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-primary {
        background: white;
        color: var(--p-primary);
        border: none;
    }

    .btn-premium-primary:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }
    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-premium btn-premium-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalMapel">
        <i class="bi bi-plus-circle-fill"></i> Tambah Mapel
    </button>
    <button type="button" class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill"></i> Panduan SOP
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Mata Pelajaran 📖',
        'subtitle' => 'Manajemen kurikulum dan daftar kompetensi mata pelajaran secara terpusat.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Singkat -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="p-card stat-pill-mapel">
                <div class="stat-icon-mapel bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Kompetensi</small>
                    <span class="fw-bold fs-4"><?= count($mapel) ?> <span class="fs-6 fw-normal text-muted">Mata Pelajaran</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="p-card stat-pill-mapel">
                <div class="stat-icon-mapel bg-info bg-opacity-10 text-info">
                    <i class="bi bi-layers-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Basis Kurikulum</small>
                    <span class="fw-bold fs-4">Nasional <span class="fs-6 fw-normal text-muted">& Muatan Lokal</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tableMapel" class="table table-hover align-middle mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 70px;">#</th>
                            <th class="text-start">Informasi Mata Pelajaran</th>
                            <th class="text-center">Tipe / Status</th>
                            <th class="text-center">Urutan Eraport</th>
                            <th style="width: 150px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#0ea5e9', '#8b5cf6', '#ec4899'];
                        foreach ($mapel as $m): 
                            $initials = strtoupper(substr($m->nama_mapel, 0, 2));
                            $color = $colors[array_rand($colors)];
                        ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="subject-avatar shadow-sm" style="background-color: <?= $color ?>;">
                                                <?= $initials ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark mb-0"><?= htmlspecialchars($m->nama_mapel) ?></div>
                                                <div class="text-muted extra-small d-flex align-items-center gap-1">
                                                    <i class="bi bi-hash"></i> <?= htmlspecialchars($m->kode_mapel ?: '-') ?>
                                                    <span class="mx-1 text-light">|</span>
                                                    <i class="bi bi-book"></i> Kurikulum Nasional
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2" style="font-size: 0.65rem;">
                                            <i class="bi bi-check-circle-fill me-1"></i> AKTIF
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2" style="font-size: 0.75rem; font-weight: 600;">
                                            <i class="bi bi-sort-numeric-down me-1"></i> <?= $m->no_urut ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="btn btn-warning btn-sm rounded-pill px-3 shadow-sm btn-edit text-white" 
                                                data-id="<?= $m->id ?>" data-nama="<?= $m->nama_mapel ?>" data-kode="<?= $m->kode_mapel ?>" data-urut="<?= $m->no_urut ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <a href="<?= base_url('akademik/delete_mapel/' . $m->id) ?>" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm btn-delete">
                                                <i class="bi bi-trash3-fill"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalMapel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= base_url('akademik/simpan_mapel') ?>" method="post">
                <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-book-half fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalTitle">Tambah Mata Pelajaran</h5>
                            <small class="text-white-50">Pengaturan Data Kurikulum</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="mapel_id">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Kode Mapel <small class="text-muted">(Opsional)</small></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-hash"></i></span>
                            <input type="text" class="form-control border-light bg-light" name="kode_mapel" id="kode_mapel" placeholder="Contoh: MM, IPA" style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-journal-text"></i></span>
                            <input type="text" class="form-control border-light bg-light" name="nama_mapel" id="nama_mapel" required placeholder="Contoh: Matematika" style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold text-dark">No. Urut Eraport <small class="text-muted">(Opsional / Acuan Tampilan)</small></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-sort-numeric-down"></i></span>
                            <input type="number" class="form-control border-light bg-light" name="no_urut" id="no_urut" min="0" placeholder="Contoh: 1, 2, 3" style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Manajemen Mata Pelajaran</h5>
                        <small class="text-white-50">Panduan Operasional Kurikulum</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <button class="nav-link active rounded-4 fw-bold py-3" id="v-pills-add-tab" data-bs-toggle="pill" data-bs-target="#v-pills-add" type="button" role="tab"><i class="bi bi-plus-circle me-2"></i> Penambahan</button>
                            <button class="nav-link rounded-4 fw-bold py-3" id="v-pills-edit-tab" data-bs-toggle="pill" data-bs-target="#v-pills-edit" type="button" role="tab"><i class="bi bi-pencil-square me-2"></i> Pengubahan</button>
                            <button class="nav-link rounded-4 fw-bold py-3" id="v-pills-delete-tab" data-bs-toggle="pill" data-bs-target="#v-pills-delete" type="button" role="tab"><i class="bi bi-trash3 me-2"></i> Penghapusan</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-add" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-success">Langkah Menambah Mapel</h6>
                                <p class="text-muted small">Mata pelajaran yang ditambahkan akan muncul sebagai opsi dalam penginputan nilai dan pemilihan mata pelajaran guru.</p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> Kode Mapel sebaiknya disingkat (Contoh: B.IND, MTK).</li>
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> Nama Mapel harus menggunakan penamaan formal.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="v-pills-edit" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-success">Langkah Mengubah Data</h6>
                                <ol class="small text-muted ps-3 mb-0">
                                    <li class="mb-2">Klik ikon pensil kuning pada kolom tindakan.</li>
                                    <li class="mb-2">Perbarui informasi yang diperlukan pada formulir.</li>
                                    <li class="mb-2">Pastikan perubahan tidak merusak relasi data jika mapel sudah digunakan.</li>
                                </ol>
                            </div>
                            <div class="tab-pane fade" id="v-pills-delete" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-danger">Peringatan Penghapusan</h6>
                                <p class="text-muted small">Menghapus mata pelajaran akan berdampak pada data nilai dan histori akademik yang sudah ada. Sangat disarankan untuk tidak menghapus mapel yang sudah memiliki data nilai.</p>
                                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-4 small">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    Konfirmasi penghapusan memerlukan persetujuan pada pop-up keamanan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Initialize DataTable
        const table = $('#tableMapel').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Mapel:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            columnDefs: [
                { className: "text-center", targets: [0, 2, 3, 4] }
            ]
        });

        // Edit Button Logic
        $('.btn-edit').on('click', function () {
            const id = $(this).data('id');
            const nama = $(this).data('nama');
            const kode = $(this).data('kode');
            const urut = $(this).data('urut');

            $('#modalTitle').text('Edit Mata Pelajaran');
            $('#mapel_id').val(id);
            $('#nama_mapel').val(nama);
            $('#kode_mapel').val(kode);
            $('#no_urut').val(urut);
            $('#modalMapel').modal('show');
        });

        // Reset Modal State
        $('#modalMapel').on('hidden.bs.modal', function () {
            $('#modalTitle').text('Tambah Mata Pelajaran');
            $('#mapel_id').val('');
            $(this).find('form')[0].reset();
        });

        // Premium Delete Confirmation
        $('.btn-delete').on('click', function (e) {
            e.preventDefault();
            const href = $(this).attr('href');

            Swal.fire({
                title: 'Hapus Mata Pelajaran?',
                text: "Data nilai terkait mapel ini mungkin akan hilang!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus Data',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4 shadow-lg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
</script>