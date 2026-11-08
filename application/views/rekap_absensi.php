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

    .stat-pill-absensi {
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

    .badge-absensi-premium {
        padding: 0.5rem 0.75rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .abs-hadir { background: #dcfce7; color: #15803d; }
    .abs-izin { background: #dbeafe; color: #1d4ed8; }
    .abs-sakit { background: #fef9c3; color: #a16207; }
    .abs-alpa { background: #fee2e2; color: #b91c1c; }
    .abs-kesiangan { background: #f1f5f9; color: #475569; }
    .abs-dispensasi { background: #e0f2fe; color: #0369a1; }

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
$total_data = !empty($absensi) ? count($absensi) : 0;
$hadir = 0;
$tidak_hadir = 0;
if (!empty($absensi)) {
    foreach ($absensi as $row) {
        if ($row->keterangan == 'hadir')
            $hadir++;
        else
            $tidak_hadir++;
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
    <a href="<?= base_url('absensi/export_rekap') ?>" class="btn btn-warning shadow-sm fw-bold text-dark rounded-pill px-3">
        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Rekap Absensi Siswa 📋',
        'subtitle' => 'Monitoring kehadiran harian, perizinan, dan kedisiplinan siswa secara akurat.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Section -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-absensi">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Record</small>
                    <span class="fw-bold fs-4"><?= $total_data ?> <span class="fs-6 fw-normal text-muted">Data</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-absensi">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-person-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Hadir</small>
                    <span class="fw-bold fs-4"><?= $hadir ?> <span class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="p-card stat-pill-absensi w-100">
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-person-x"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Izin/Sakit/Alpa</small>
                    <span class="fw-bold fs-4"><?= $tidak_hadir ?> <span class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="p-card table-premium shadow-sm mb-4 d-none d-md-block" style="border-top: 4px solid var(--p-info);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabel-rekap-absensi" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-start">Informasi Siswa</th>
                            <th class="text-start">Kelas</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Waktu</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($absensi)): ?>
                                <?php $no = 1;
                                foreach ($absensi as $row): ?>
                                        <?php
                                        $badge_class = '';
                                        $badge_text = '';
                                        switch ($row->keterangan) {
                                            case 'hadir':
                                                $badge_class = 'hadir';
                                                $badge_text = 'Hadir';
                                                break;
                                            case 'izin':
                                                $badge_class = 'izin';
                                                $badge_text = 'Izin';
                                                break;
                                            case 'sakit':
                                                $badge_class = 'sakit';
                                                $badge_text = 'Sakit';
                                                break;
                                            case 'alpa':
                                                $badge_class = 'alpa';
                                                $badge_text = 'Alpa';
                                                break;
                                            case 'kesiangan':
                                                $badge_class = 'kesiangan';
                                                $badge_text = 'Kesiangan';
                                                break;
                                            case 'dispensasi':
                                                $badge_class = 'dispensasi';
                                                $badge_text = 'Dispensasi';
                                                break;
                                            default:
                                                $badge_class = 'bg-secondary';
                                                $badge_text = html_escape($row->keterangan);
                                        }
                                        ?>
                                        <tr>
                                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                            <td class="text-start">
                                                <div class="fw-bold text-dark fs-6"><?= html_escape($row->nama) ?></div>
                                                <small class="text-muted"><i class="bi bi-hash me-1"></i> <?= html_escape($row->nim) ?></small>
                                            </td>
                                            <td class="text-start">
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"><?= html_escape($row->rombel_nama) ?></span>
                                            </td>
                                            <td class="text-center font-monospace">
                                                <div class="fw-semibold"><?= date('d M Y', strtotime($row->tanggal)) ?></div>
                                            </td>
                                            <td class="text-center">
                                                <div class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($row->jam)) ?></div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge-absensi-premium abs-<?= $badge_class ?>"><?= $badge_text ?></span>
                                            </td>
                                        </tr>
                                <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-block d-md-none mt-3">
        <?php if (!empty($absensi)): ?>
                <?php $no = 1;
                foreach ($absensi as $row): ?>
                        <?php
                        $badge_class = '';
                        $badge_text = '';
                        switch ($row->keterangan) {
                            case 'hadir':
                                $badge_class = 'hadir';
                                $badge_text = 'Hadir';
                                break;
                            case 'izin':
                                $badge_class = 'izin';
                                $badge_text = 'Izin';
                                break;
                            case 'sakit':
                                $badge_class = 'sakit';
                                $badge_text = 'Sakit';
                                break;
                            case 'alpa':
                                $badge_class = 'alpa';
                                $badge_text = 'Alpa';
                                break;
                            case 'kesiangan':
                                $badge_class = 'kesiangan';
                                $badge_text = 'Kesiangan';
                                break;
                            case 'dispensasi':
                                $badge_class = 'dispensasi';
                                $badge_text = 'Dispensasi';
                                break;
                            default:
                                $badge_class = 'bg-secondary';
                                $badge_text = html_escape($row->keterangan);
                        }
                        ?>
                        <div class="p-card mb-3 p-3 border-start border-4 border-<?= ($row->keterangan == 'hadir') ? 'success' : 'danger' ?>">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark rounded-pill">#<?= $no++ ?></span>
                                <span class="badge-absensi-premium abs-<?= $badge_class ?>"><?= $badge_text ?></span>
                            </div>
                            <h6 class="mb-1 fw-bold text-dark"><?= html_escape($row->nama) ?></h6>
                            <div class="mb-2">
                                <span class="badge bg-light text-muted border me-1 small"><?= html_escape($row->nim) ?></span>
                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill small"><?= html_escape($row->rombel_nama) ?></span>
                            </div>
                            <div class="small text-muted d-flex gap-3">
                                <span><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($row->tanggal)) ?></span>
                                <span><i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($row->jam)) ?></span>
                            </div>
                        </div>
                <?php endforeach; ?>
        <?php else: ?>
                <div class="p-4 text-center p-card bg-light border-0">
                    <i class="bi bi-inbox fs-1 opacity-25"></i>
                    <p class="text-muted mt-2">Belum ada data absensi</p>
                </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal SOP Guide (Panduan) -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Rekap Absensi</h5>
                        <small class="text-white-50">Monitoring Kehadiran & Kedisiplinan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" role="tablist">
                            <button class="nav-link active rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-general" type="button"><i class="bi bi-info-circle-fill me-2"></i> Umum</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-status" type="button"><i class="bi bi-tags-fill me-2"></i> Status Presensi</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-export" type="button"><i class="bi bi-file-earmark-arrow-down-fill me-2"></i> Ekspor Data</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="sop-general">
                                <h6 class="fw-bold mb-3 text-primary">Prinsip Rekapitulasi</h6>
                                <p class="text-muted small">Halaman ini menyajikan akumulasi data kehadiran siswa yang bersumber dari:</p>
                                <ul class="small text-muted ps-3">
                                    <li class="mb-2"><b>Fingerprint/Alat Presensi:</b> Sync otomatis setiap hari.</li>
                                    <li class="mb-2"><b>Input Manual:</b> Oleh guru piket atau admin untuk kasus khusus.</li>
                                    <li><b>Surat Izin:</b> Otomatis terupdate jika pengajuan izin disetujui.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sop-status">
                                <h6 class="fw-bold mb-3 text-primary">Definisi Status</h6>
                                <div class="row g-2 small">
                                    <div class="col-6"><span class="badge abs-hadir w-100 py-2">Hadir</span> <p class="text-muted mt-1 smaller">Presensi tepat waktu.</p></div>
                                    <div class="col-6"><span class="badge abs-izin w-100 py-2">Izin</span> <p class="text-muted mt-1 smaller">Meninggalkan sekolah dengan izin resmi.</p></div>
                                    <div class="col-6"><span class="badge abs-sakit w-100 py-2">Sakit</span> <p class="text-muted mt-1 smaller">Disertai bukti keterangan dokter.</p></div>
                                    <div class="col-6"><span class="badge abs-alpa w-100 py-2">Alpa</span> <p class="text-muted mt-1 smaller">Tanpa keterangan (Alpha).</p></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="sop-export">
                                <h6 class="fw-bold mb-3 text-primary">Prosedur Ekspor</h6>
                                <p class="text-muted small">Untuk kebutuhan pelaporan bulanan atau wali kelas:</p>
                                <ol class="small text-muted ps-3">
                                    <li class="mb-2">Klik tombol <b>Export Excel</b> di bagian kanan atas.</li>
                                    <li class="mb-2">Data akan diatur otomatis sesuai periode yang sedang ditampilkan.</li>
                                    <li>Gunakan file excel tersebut untuk rekapitulasi poin atau penilaian karakter.</li>
                                </ol>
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
$(document).ready(function() {
    // Premium DataTable Initialization
    const table = $('#tabel-rekap-absensi').DataTable({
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
        order: [[3, 'desc'], [4, 'desc']], // Sort by date & time descending
        columnDefs: [
            { orderable: false, targets: [0] }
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
