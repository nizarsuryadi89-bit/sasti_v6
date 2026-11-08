<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #3b82f6;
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
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(59, 130, 246, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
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

    .stat-pill-izin {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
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
        text-align: center;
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

    .badge-izin-premium {
        padding: 0.5rem 0.75rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .iz-blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .iz-orange {
        background: #ffedd5;
        color: #9a3412;
    }

    .iz-red {
        background: #fee2e2;
        color: #b91c1c;
    }

    .iz-green {
        background: #dcfce7;
        color: #15803d;
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }
</style>

<?php
$total_data = !empty($rekap_izin) ? count($rekap_izin) : 0;
$sakit = 0;
$izin = 0;
$dispen = 0;
if (!empty($rekap_izin)) {
    foreach ($rekap_izin as $row) {
        if ($row->keterangan_absen == 's')
            $sakit++;
        elseif ($row->keterangan_absen == 'i')
            $izin++;
        elseif ($row->keterangan_absen == 'd')
            $dispen++;
    }
}
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-outline-primary bg-white shadow-sm fw-bold rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-journal-text me-1"></i> Panduan SOP
    </button>
    <a href="<?= base_url('absensi/rekap_izin') ?>" class="btn btn-warning shadow-sm fw-bold text-dark rounded-pill px-3">
        <i class="bi bi-file-earmark-excel me-1"></i> Export Report
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Rekap Data Izin Siswa 📄',
        'subtitle' => 'Log perizinan, surat sakit, dan dispensasi siswa selama jam sekolah aktif.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Section -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill-izin">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Total
                        Data</small>
                    <span class="fw-bold fs-5"><?= $total_data ?> <small
                            class="fs-6 fw-normal opacity-50">Data</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill-izin">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Sakit
                        (s)</small>
                    <span class="fw-bold fs-5"><?= $sakit ?> <small
                            class="fs-6 fw-normal opacity-50">Siswa</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill-izin">
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-person-x"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Izin
                        (i)</small>
                    <span class="fw-bold fs-5"><?= $izin ?> <small
                            class="fs-6 fw-normal opacity-50">Siswa</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill-izin">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-trophy"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Dispen
                        (d)</small>
                    <span class="fw-bold fs-5"><?= $dispen ?> <small
                            class="fs-6 fw-normal opacity-50">Siswa</small></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-info);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabel-rekap-izin" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-start">Informasi Siswa</th>
                            <th class="text-start">Kelas</th>
                            <th class="text-center">Tanggal Izin</th>
                            <th class="text-center">Status Label</th>
                            <th class="text-center">Jenis Izin</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rekap_izin)): ?>
                            <?php $no = 1;
                            foreach ($rekap_izin as $row): ?>
                                <?php
                                $badge_class = '';
                                $badge_text = '';
                                $icon = '';
                                switch ($row->keterangan_absen) {
                                    case 'i':
                                        $badge_class = 'iz-blue';
                                        $badge_text = 'Izin';
                                        $icon = 'bi-person-x';
                                        break;
                                    case 's':
                                        $badge_class = 'iz-orange';
                                        $badge_text = 'Sakit';
                                        $icon = 'bi-heart-pulse';
                                        break;
                                    case 'd':
                                        $badge_class = 'iz-green';
                                        $badge_text = 'Dispensasi';
                                        $icon = 'bi-trophy';
                                        break;
                                    case 'k':
                                        $badge_class = 'iz-red';
                                        $badge_text = 'Kesiangan';
                                        $icon = 'bi-clock-history';
                                        break;
                                    case 'a':
                                        $badge_class = 'bg-dark text-white';
                                        $badge_text = 'Alpa';
                                        $icon = 'bi-exclamation-circle';
                                        break;
                                    default:
                                        $badge_class = 'bg-secondary text-white';
                                        $badge_text = html_escape($row->keterangan_absen);
                                        $icon = 'bi-question-circle';
                                }
                                ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark fs-6"><?= html_escape($row->nama) ?></div>
                                        <small class="text-muted"><i class="bi bi-hash me-1"></i> ID:
                                            <?= html_escape($row->id) ?></small>
                                    </td>
                                    <td class="text-start">
                                        <span
                                            class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"><?= html_escape($row->rombel_nama ?? 'Belum ada kelas') ?></span>
                                    </td>
                                    <td class="text-center fw-semibold text-dark">
                                        <?= date('d M Y', strtotime($row->tanggal_absen)) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="badge bg-light text-dark border font-monospace px-3 py-2 fw-bold"
                                            style="font-size: 0.85rem;">(<?= html_escape($row->keterangan_absen) ?>)</div>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge-izin-premium <?= $badge_class ?> d-inline-flex align-items-center gap-2">
                                            <i class="bi <?= $icon ?>"></i> <?= $badge_text ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('surat/print_surat_izin/' . $row->id) ?>"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                            <i class="bi bi-printer-fill me-1"></i> Print Surat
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
</div>

<!-- Modal SOP Guide (Panduan) -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Rekap Izin</h5>
                        <small class="text-white-50">Standard Operating Procedure</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" role="tablist">
                            <button class="nav-link active rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-data" type="button"><i class="bi bi-database-fill me-2"></i> Sumber
                                Data</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-labels" type="button"><i class="bi bi-tag-fill me-2"></i> Label
                                Absensi</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-print" type="button"><i class="bi bi-printer-fill me-2"></i>
                                Pencetakan</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="sop-data">
                                <h6 class="fw-bold mb-3 text-primary">Integritas Data</h6>
                                <p class="text-muted small">Rekap izin ini merupakan kompilasi dari pengajuan mandiri
                                    siswa atau input manual melalui Guru Piket/BK.</p>
                                <ul class="small text-muted ps-3">
                                    <li class="mb-2"><b>Validitas:</b> Pastikan setiap status (S/I/D) memiliki dasar
                                        bukti (Surat dokter/Surat tugas).</li>
                                    <li class="mb-2"><b>Periode:</b> Data diurutkan berdasarkan tanggal terbaru paling
                                        atas.</li>
                                    <li><b>Sync:</b> Perubahan di modul ini akan langsung mengupdate rekap absensi
                                        bulanan.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sop-labels">
                                <h6 class="fw-bold mb-3 text-primary">Kamus Label (Sakti System)</h6>
                                <div class="row g-2 small">
                                    <div class="col-6"><span class="badge iz-orange w-100 py-2">(s) Sakit</span>
                                        <p class="text-muted mt-1 smaller">Disertai surat dokter.</p>
                                    </div>
                                    <div class="col-6"><span class="badge iz-blue w-100 py-2">(i) Izin</span>
                                        <p class="text-muted mt-1 smaller">Izin kepentingan keluarga.</p>
                                    </div>
                                    <div class="col-6"><span class="badge iz-green w-100 py-2">(d) Dispen</span>
                                        <p class="text-muted mt-1 smaller">Kegiatan sekolah/lomba.</p>
                                    </div>
                                    <div class="col-6"><span class="badge iz-red w-100 py-2">(k) Keluar</span>
                                        <p class="text-muted mt-1 smaller">Izin pulang sebelum jam.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="sop-print">
                                <h6 class="fw-bold mb-3 text-primary">Prosedur Cetak Ulang</h6>
                                <p class="text-muted small">Jika siswa membutuhkan bukti fisik surat izin yang telah
                                    disetujui:</p>
                                <ol class="small text-muted ps-3">
                                    <li class="mb-2">Gunakan kolom <b>Pencarian</b> untuk menemukan nama siswa.</li>
                                    <li class="mb-2">Klik tombol <b>Print Surat</b> di kolom paling kanan.</li>
                                    <li>Pastikan printer aktif. Format surat sudah otomatis standar sekolah.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Saya
                    Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Premium DataTable Initialization
        const table = $('#tabel-rekap-izin').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari Siswa atau Kelas...",
                lengthMenu: "_MENU_",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            responsive: true,
            order: [[3, 'desc']], // Sort by date descending
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ],
            dom: "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
        });

        // Style search input
        $('.dataTables_filter input').addClass('form-control border-0 bg-light rounded-pill px-4 py-2 shadow-sm');
        $('.dataTables_length select').addClass('form-select border-0 bg-light rounded-pill px-3 shadow-sm');
    });
</script>