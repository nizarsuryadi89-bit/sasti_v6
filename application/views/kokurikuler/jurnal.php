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
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        border-radius: 24px;
        padding: 2rem 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(37, 99, 235, 0.15);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .table-premium {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        background: white;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.025em;
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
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

    .form-control-premium {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        padding: 10px 14px;
        font-size: 0.9rem;
        transition: 0.2s;
    }
    .form-control-premium:focus {
        background-color: white;
        border-color: var(--p-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        outline: none;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <div class="premium-hero d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="<?= base_url('kokurikuler/nilai') ?>" class="text-white text-decoration-none small fw-bold">
                    <i class="bi bi-chevron-left"></i> Kembali ke Daftar Kelas
                </a>
            </div>
            <h2 class="fw-bold mb-0">Jurnal Harian Ko-Kurikuler: <?= htmlspecialchars($rombel->rombel_nama) ?> 📖</h2>
        </div>
    </div>

    <div class="row g-4">
        <!-- Form Add/Edit Jurnal -->
        <div class="col-lg-4">
            <div class="p-card p-4 shadow-sm" style="border-top: 4px solid var(--p-info);">
                <h5 class="fw-bold mb-4 text-dark" id="form_title"><i class="bi bi-journal-plus text-info me-2"></i> Tambah Jurnal</h5>
                
                <form action="<?= base_url('kokurikuler/simpan_jurnal') ?>" method="post">
                    <input type="hidden" name="id" id="jurnal_id" value="">
                    <input type="hidden" name="rombel_id" value="<?= $rombel->rombel_id ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Pertemuan Ke</label>
                        <select name="pertemuan_ke" id="pertemuan_ke" class="form-select form-control-premium" required>
                            <?php for ($i = 1; $i <= 20; $i++): ?>
                            <option value="<?= $i ?>">Pertemuan Ke-<?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control form-control-premium" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Tema Kegiatan</label>
                        <select name="tema" id="tema" class="form-select form-control-premium" required>
                            <option value="Literasi">Literasi</option>
                            <option value="Numerasi">Numerasi</option>
                            <option value="Public Speaking">Public Speaking</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Deskripsi Kegiatan / Materi</label>
                        <textarea name="kegiatan" id="kegiatan" class="form-control form-control-premium" rows="3" placeholder="Tuliskan materi/aktivitas yang dilaksanakan..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">Catatan Selama Kegiatan</label>
                        <textarea name="catatan" id="catatan" class="form-control form-control-premium" rows="2" placeholder="Catatan kelas, respon siswa, dll..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Hambatan & Solusi</label>
                        <textarea name="hambatan_solusi" id="hambatan_solusi" class="form-control form-control-premium" rows="2" placeholder="Kendala yang terjadi serta penyelesaiannya..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" id="btn_cancel_edit" class="btn btn-light btn-premium flex-fill justify-content-center" style="display: none;">
                            Batal
                        </button>
                        <button type="submit" id="btn_submit" class="btn btn-info w-100 btn-premium py-2 justify-content-center text-white" style="background-color: var(--p-info); border: none;">
                            <i class="bi bi-save2-fill"></i> Simpan Jurnal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Jurnal Aktif -->
        <div class="col-lg-8">
            <div class="p-card table-premium shadow-sm p-4" style="border-top: 4px solid var(--p-primary);">
                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-table text-primary me-2"></i> Log Jurnal Harian</h5>
                
                <div class="table-responsive">
                    <table id="tableJurnal" class="table table-hover align-middle mb-0" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Pertemuan</th>
                                <th>Tanggal</th>
                                <th>Tema</th>
                                <th>Kegiatan</th>
                                <th>Fasil</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($journals as $j): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $j->pertemuan_ke ?></td>
                                <td class="fw-bold text-dark">Ke-<?= $j->pertemuan_ke ?></td>
                                <td class="small"><?= date('d/m/Y', strtotime($j->tanggal)) ?></td>
                                <td>
                                    <?php if ($j->tema == 'Literasi'): ?>
                                    <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1" style="font-size: 0.65rem; color: #4f46e5; background: rgba(79, 70, 229, 0.1);">Literasi</span>
                                    <?php elseif ($j->tema == 'Numerasi'): ?>
                                    <span class="badge bg-teal-subtle text-teal rounded-pill px-2 py-1" style="font-size: 0.65rem; color: #0d9488; background: rgba(13, 148, 136, 0.1);">Numerasi</span>
                                    <?php elseif ($j->tema == 'Public Speaking'): ?>
                                    <span class="badge bg-amber-subtle text-amber rounded-pill px-2 py-1" style="font-size: 0.65rem; color: #d97706; background: rgba(245, 158, 11, 0.1);">Public Speaking</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1" style="font-size: 0.65rem;">Lainnya</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($j->kegiatan) ?></span>
                                    <?php if (!empty($j->catatan)): ?>
                                    <div class="text-muted extra-small mt-1"><i class="bi bi-chat-left-text me-1"></i>Catatan: <?= htmlspecialchars($j->catatan) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($j->hambatan_solusi)): ?>
                                    <div class="text-danger extra-small mt-1"><i class="bi bi-exclamation-triangle me-1"></i>Hambatan: <?= htmlspecialchars($j->hambatan_solusi) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars(explode(', ', $j->nama_guru)[0]) ?></td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button class="btn btn-light-info rounded-3 btn-edit-jurnal btn-sm" 
                                                data-id="<?= $j->id ?>"
                                                data-pertemuan="<?= $j->pertemuan_ke ?>"
                                                data-tanggal="<?= $j->tanggal ?>"
                                                data-tema="<?= htmlspecialchars($j->tema) ?>"
                                                data-kegiatan="<?= htmlspecialchars($j->kegiatan) ?>"
                                                data-catatan="<?= htmlspecialchars($j->catatan) ?>"
                                                data-hambatan="<?= htmlspecialchars($j->hambatan_solusi) ?>"
                                                title="Edit Jurnal">
                                            <i class="bi bi-pencil text-info"></i>
                                        </button>
                                        <a href="<?= base_url('kokurikuler/delete_jurnal/' . $j->id) ?>" class="btn btn-light-danger rounded-3 btn-delete btn-sm" title="Hapus Jurnal">
                                            <i class="bi bi-trash text-danger"></i>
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
</div>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#tableJurnal').DataTable({
            paging: true,
            pageLength: 10,
            language: {
                search: "Cari Jurnal:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            }
        });

        // Edit Button Click Action
        $('.btn-edit-jurnal').on('click', function(e) {
            e.preventDefault();
            $('#jurnal_id').val($(this).data('id'));
            $('#pertemuan_ke').val($(this).data('pertemuan')).trigger('change');
            $('#tanggal').val($(this).data('tanggal'));
            $('#tema').val($(this).data('tema'));
            $('#kegiatan').val($(this).data('kegiatan'));
            $('#catatan').val($(this).data('catatan'));
            $('#hambatan_solusi').val($(this).data('hambatan'));
            
            $('#form_title').html('<i class="bi bi-pencil-square text-info me-2"></i> Edit Jurnal');
            $('#btn_submit').html('<i class="bi bi-save2-fill"></i> Perbarui Jurnal');
            $('#btn_cancel_edit').show();
        });

        // Cancel Edit Action
        $('#btn_cancel_edit').on('click', function() {
            $('#jurnal_id').val('');
            $('#pertemuan_ke').val('1').trigger('change');
            $('#tanggal').val('<?= date('Y-m-d') ?>');
            $('#tema').val('Literasi');
            $('#kegiatan').val('');
            $('#catatan').val('');
            $('#hambatan_solusi').val('');
            
            $('#form_title').html('<i class="bi bi-journal-plus text-info me-2"></i> Tambah Jurnal');
            $('#btn_submit').html('<i class="bi bi-save2-fill"></i> Simpan Jurnal');
            $(this).hide();
        });

        // Delete confirmation
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Hapus Jurnal Kegiatan?',
                text: "Jurnal harian ini akan dihapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
</script>
