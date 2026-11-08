<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold mb-1">Manajemen Kelulusan 🎓</h3>
            <p class="text-muted">Kelola jadwal rilis dan status kelulusan siswa kelas XII.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex gap-2 justify-content-md-end">
            <button class="btn btn-success rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBulk">
                <i class="bi bi-check-all me-2"></i> Luluskan Masal (Bulk)
            </button>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-circle me-2"></i> Individu
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <?php
        $total_data = count($list_kelulusan);
        $count_lulus = 0;
        $count_tidak_lulus = 0;
        $count_ditangguhkan = 0;

        foreach($list_kelulusan as $l) {
            if ($l->status == 'LULUS') $count_lulus++;
            elseif ($l->status == 'TIDAK LULUS') $count_tidak_lulus++;
            elseif ($l->status == 'DITANGGUHKAN') $count_ditangguhkan++;
        }
    ?>
    <div class="row g-4 mb-4">
        <div class="col-xl col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small opacity-75 fw-bold text-uppercase">Total Terinput</div>
                        <h3 class="fw-bold mb-0"><?= $total_data ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                        <i class="bi bi-patch-check-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small opacity-75 fw-bold text-uppercase">Lulus</div>
                        <h3 class="fw-bold mb-0"><?= $count_lulus ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 bg-danger text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                        <i class="bi bi-x-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small opacity-75 fw-bold text-uppercase">Tidak Lulus</div>
                        <h3 class="fw-bold mb-0"><?= $count_tidak_lulus ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 bg-warning text-white p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                        <i class="bi bi-pause-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small opacity-75 fw-bold text-uppercase">Ditangguhkan</div>
                        <h3 class="fw-bold mb-0"><?= $count_ditangguhkan ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Live Check Stats -->
        <div class="col-xl col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 bg-info text-white p-3 h-100" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%) !important;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                        <i class="bi bi-person-check-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small opacity-75 fw-bold text-uppercase">Sudah Cek</div>
                        <h3 class="fw-bold mb-0"><?= $login_today ?></h3>
                        <small class="opacity-75 small" style="font-size: 0.65rem;">Sejak hari ini 18:00</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Configuration Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Pengaturan Jadwal</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('kelulusan/simpan_konfigurasi') ?>" method="POST">
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Waktu Pembukaan</label>
                            <input type="datetime-local" name="waktu_buka" class="form-control form-control-lg rounded-3" value="<?= $config->kelulusan_buka ? date('Y-m-d\TH:i', strtotime($config->kelulusan_buka)) : '' ?>" required>
                            <div class="form-text mt-2">
                                Siswa hanya bisa melihat pengumuman setelah waktu yang ditentukan.
                            </div>
                        </div>

                        <?php 
                            $is_open = false;
                            if ($config->kelulusan_buka) {
                                $is_open = strtotime($config->kelulusan_buka) <= time();
                            }
                        ?>

                        <div class="alert <?= $is_open ? 'alert-success' : 'alert-warning' ?> border-0 rounded-4 p-3 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bi <?= $is_open ? 'bi-check-circle-fill' : 'bi-clock-history' ?> fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold"><?= $is_open ? 'Sudah Terbuka' : 'Menunggu Jadwal' ?></div>
                                    <small class="opacity-75"><?= $config->kelulusan_buka ? date('d M Y, H:i', strtotime($config->kelulusan_buka)) : 'Belum diatur' ?></small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 rounded-3 py-2 fw-bold">
                            <i class="bi bi-save me-2"></i> Simpan Jadwal
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Daftar Status Siswa</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tableKelulusan">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Siswa</th>
                                    <th>Rombel</th>
                                    <th>Status</th>
                                    <th>Pesan</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($list_kelulusan as $l): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= $l->nama ?></div>
                                        <small class="text-muted"><?= $l->nim ?></small>
                                    </td>
                                    <td><span class="badge bg-secondary-subtle text-secondary rounded-pill"><?= $l->rombel_nama ?></span></td>
                                    <td>
                                        <?php 
                                            $badge_class = 'bg-success';
                                            if ($l->status == 'TIDAK LULUS') $badge_class = 'bg-danger';
                                            elseif ($l->status == 'DITANGGUHKAN') $badge_class = 'bg-warning text-dark';
                                        ?>
                                        <span class="badge <?= $badge_class ?> rounded-pill">
                                            <?= $l->status ?>
                                        </span>
                                    </td>
                                    <td><small class="text-muted"><?= mb_strimwidth($l->pesan, 0, 30, "...") ?></small></td>
                                    <td class="text-center pe-4 d-flex gap-1 justify-content-center">
                                        <?php if($l->status == 'LULUS'): ?>
                                        <a href="<?= base_url('kelulusan/cetak/'.$l->nim) ?>" target="_blank" class="btn btn-light btn-sm rounded-3 text-success">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <?php endif; ?>
                                        <button class="btn btn-light btn-sm rounded-3 text-warning btn-edit" 
                                                data-id="<?= $l->id ?>" 
                                                data-nim="<?= $l->nim ?>" 
                                                data-status="<?= $l->status ?>" 
                                                data-pesan="<?= $l->pesan ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="<?= base_url('kelulusan/hapus/'.$l->id) ?>" class="btn btn-light btn-sm rounded-3 text-danger btn-hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Individu -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold modal-title">Input Status Kelulusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelulusan/simpan_individu') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Pilih Siswa XII</label>
                        <select name="nim" class="form-select form-select-lg rounded-3 select2-siswa" required>
                            <option value="">Cari Nama/NIM...</option>
                            <?php foreach($list_siswa_xii as $s): ?>
                                <option value="<?= $s->nim ?>"><?= $s->rombel_nama ?> - <?= $s->nama ?> (<?= $s->nim ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Status Kelulusan</label>
                        <select name="status" class="form-select form-select-lg rounded-3" required>
                            <option value="LULUS">LULUS</option>
                            <option value="TIDAK LULUS">TIDAK LULUS</option>
                            <option value="DITANGGUHKAN">DITANGGUHKAN</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">Pesan Tambahan (Opsional)</label>
                        <textarea name="pesan" class="form-control rounded-3" rows="3" placeholder="Contoh: Terus berkarya dan jaga nama baik almamater."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bulk Luluskan -->
<div class="modal fade" id="modalBulk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Luluskan Masal (Bulk)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelulusan/simpan_bulk') ?>" method="POST" id="formBulk">
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-4 mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Pilih siswa yang ingin Anda nyatakan <strong>LULUS</strong> secara bersamaan.
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="checkAll">
                            <label class="form-check-label fw-bold" for="checkAll">Pilih Semua Siswa XII</label>
                        </div>
                        <div class="text-muted small">Total: <span id="selectedCount">0</span>/<?= count($list_siswa_xii) ?> terpilih</div>
                    </div>

                    <div class="list-siswa-scroll" style="max-height: 400px; overflow-y: auto; border: 1px solid #eee; border-radius: 12px; padding: 1rem;">
                        <?php 
                        $current_rombel = '';
                        foreach($list_siswa_xii as $s): 
                            if ($current_rombel != $s->rombel_nama):
                                $current_rombel = $s->rombel_nama;
                        ?>
                            <div class="bg-light p-2 mb-2 fw-bold text-uppercase small rounded-3 mt-3"><?= $current_rombel ?></div>
                        <?php endif; ?>
                        <div class="form-check py-1">
                            <input class="form-check-input student-check" type="checkbox" name="nims[]" value="<?= $s->nim ?>" id="s_<?= $s->nim ?>">
                            <label class="form-check-label" for="s_<?= $s->nim ?>">
                                <?= $s->nama ?> <span class="text-muted small">(<?= $s->nim ?>)</span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4">
                        <label class="form-label text-muted small fw-bold">Pesan Kelulusan Masal</label>
                        <textarea name="pesan" class="form-control rounded-3" rows="2" placeholder="Contoh: Selamat atas kelulusannya!"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">Luluskan Terpilih</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableKelulusan').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
            }
        });

        // Bulk Checkbox Logic
        $('#checkAll').on('change', function() {
            $('.student-check').prop('checked', $(this).is(':checked'));
            updateCount();
        });

        $('.student-check').on('change', function() {
            updateCount();
        });

        function updateCount() {
            const count = $('.student-check:checked').length;
            $('#selectedCount').text(count);
        }

        // Edit Button Click (Event Delegation for DataTables compatibility)
        $(document).on('click', '.btn-edit', function() {
            const nim = $(this).data('nim');
            const status = $(this).data('status');
            const pesan = $(this).data('pesan');

            $('#modalTambah .modal-title').text('Edit Status Kelulusan');
            $('#modalTambah select[name="nim"]').val(nim).trigger('change');
            $('#modalTambah select[name="status"]').val(status);
            $('#modalTambah textarea[name="pesan"]').val(pesan);
            
            // Disable select NIM if editing to prevent accidental change
            $('#modalTambah select[name="nim"]').attr('style', 'pointer-events: none; background-color: #f8fafc;');
            
            $('#modalTambah').modal('show');
        });

        // Reset Modal on Close
        $('#modalTambah').on('hidden.bs.modal', function() {
            $('#modalTambah .modal-title').text('Input Status Kelulusan');
            $('#modalTambah form')[0].reset();
            $('#modalTambah select[name="nim"]').attr('style', '');
        });

        $(document).on('click', '.btn-hapus', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Hapus Data?',
                text: "Data kelulusan siswa ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
</script>
