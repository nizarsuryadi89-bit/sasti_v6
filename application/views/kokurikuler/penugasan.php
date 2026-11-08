<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(99, 102, 241, 0.2);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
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

    /* Select2 Custom Premium Styling */
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        height: calc(2.5rem + 2px) !important;
        padding: 6px 12px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b;
        line-height: normal;
        padding-left: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 10px;
    }
    .select2-dropdown {
        border: none !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('kokurikuler/nilai') ?>" class="btn btn-premium btn-light shadow-sm text-primary">
        <i class="bi bi-card-checklist"></i> Input Penilaian Deskriptif
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Penugasan Ko-Kurikuler 🎯',
        'subtitle' => 'Petakan guru koordinator dan fasilitator untuk setiap kelas rombel aktif.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row g-4">
        <!-- Form Penugasan -->
        <div class="col-lg-4">
            <div class="p-card p-4 shadow-sm" style="border-top: 4px solid var(--p-primary);">
                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-person-plus-fill text-primary me-2"></i> Tambah Penugasan</h5>
                
                <form action="<?= base_url('kokurikuler/simpan_penugasan') ?>" method="post">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Target Rombel (Kelas)</label>
                        <select name="rombel_id" id="rombel_id" class="form-select select2-basic" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($rombels as $r): ?>
                            <option value="<?= $r->rombel_id ?>"><?= htmlspecialchars($r->rombel_nama) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Guru Pengampu</label>
                        <select name="guru_id" id="guru_id" class="form-select select2-basic" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($gurus as $g): ?>
                            <option value="<?= $g->guru_id ?>"><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Peran Ko-Kurikuler</label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="peran" id="role_koor" value="koordinator" checked>
                                <label class="form-check-label fw-semibold" for="role_koor">
                                    Koordinator
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="peran" id="role_fasil" value="fasilitator">
                                <label class="form-check-label fw-semibold" for="role_fasil">
                                    Fasilitator
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-premium py-2 justify-content-center shadow-sm">
                        <i class="bi bi-save2-fill"></i> Simpan Penugasan
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Penugasan -->
        <div class="col-lg-8">
            <div class="p-card table-premium shadow-sm p-4" style="border-top: 4px solid var(--p-success);">
                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-table text-success me-2"></i> Daftar Penugasan Aktif</h5>
                
                <div class="table-responsive">
                    <table id="tablePenugasan" class="table table-hover align-middle mb-0" style="width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Kelas / Rombel</th>
                                <th>Nama Guru</th>
                                <th class="text-center">Peran</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($penugasan as $p): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($p->rombel_nama) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 text-success p-1 rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <span class="fw-semibold small"><?= htmlspecialchars($p->nama_guru) ?></span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php if ($p->peran == 'koordinator'): ?>
                                    <span class="badge bg-indigo-subtle text-indigo rounded-pill px-3 py-2 border border-indigo-subtle" style="font-size: 0.7rem; color: #4f46e5; background: rgba(79, 70, 229, 0.1);">
                                        <i class="bi bi-shield-shaded me-1"></i> Koordinator
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-2 border border-teal-subtle" style="font-size: 0.7rem; color: #0d9488; background: rgba(13, 148, 136, 0.1);">
                                        <i class="bi bi-people-fill me-1"></i> Fasilitator
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('kokurikuler/delete_penugasan/' . $p->id) ?>" class="btn btn-light-danger rounded-3 btn-delete btn-sm" title="Hapus Penugasan">
                                        <i class="bi bi-trash3 text-danger"></i>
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

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2-basic').select2({
            width: '100%'
        });

        // Initialize DataTable
        $('#tablePenugasan').DataTable({
            paging: true,
            pageLength: 10,
            language: {
                search: "Cari Penugasan:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            }
        });

        // SweetAlert Delete Confirmation
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Hapus Penugasan?',
                text: "Tugas guru ko-kurikuler ini akan dihapus secara permanen.",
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
