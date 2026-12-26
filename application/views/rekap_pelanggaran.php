<style>
    :root {
        --rp-primary: #ef4444;
        --rp-dark: #1e293b;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .rekap-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
.p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .stat-pill {
        display: flex;
        align-items: center;
        padding: 1.25rem;
        gap: 1rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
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
        color: var(--rp-dark);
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
        .rekap-body {
            padding: 1rem;
        }
}
</style>

<?php
$total_point = array_sum(array_column($rekap, 'total_point'));
$total_siswa = count($rekap);
$total_kelas_terlibat = count(array_unique(array_column($rekap, 'rombel_nama')));
?>

<div class="rekap-body">
    <!-- MOBILE HEADER -->
    <div class="d-block d-md-none" style="background-color: #1c2331; padding: 30px 20px 60px 20px; text-align: center; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; margin: -1.5rem -1rem 2rem -1rem;">
        <h4 class="text-white fw-bold mb-1">Rekap Disiplin Siswa</h4>
        <div class="text-white-50 small mb-0">Monitoring akumulasi poin pelanggaran siswa</div>
    </div>
    
    <!-- Action buttons for mobile -->
    <div class="d-flex d-md-none justify-content-center flex-wrap gap-2 mb-4 position-relative px-2" style="margin-top: -50px; z-index: 10;">
        <button type="button" class="btn btn-sm btn-light fw-bold text-dark rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
            <i class="bi bi-info-circle-fill"></i> SOP
        </button>
        <button class="btn btn-sm btn-success fw-bold text-white rounded-pill shadow-sm" onclick="exportToExcel()">
            <i class="bi bi-file-earmark-excel-fill"></i> Export
        </button>
        <a href="javascript:history.back()" class="btn btn-sm btn-dark fw-bold text-white rounded-pill shadow-sm">
            <i class="bi bi-arrow-left-circle"></i> Kembali
        </a>
    </div>

    <!-- Header Section Desktop -->
    <?php ob_start(); ?>
<div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-premium btn-premium-light" data-bs-toggle="modal"
                data-bs-target="#modalSOP">
                <i class="bi bi-info-circle-fill"></i> Panduan SOP
            </button>
            <button class="btn btn-premium btn-light" onclick="exportToExcel()">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Report
            </button>
            <a href="<?= base_url('pelanggaran/cetak_rekap_pelanggaran?kelas=' . htmlspecialchars($kelas ?? '') . '&tanggal=' . htmlspecialchars($tanggal ?? '') . '&semester=' . htmlspecialchars($semester_filter ?? '')) ?>" target="_blank" class="btn btn-premium btn-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i> Cetak PDF
            </a>
            <a href="javascript:history.back()" class="btn btn-premium btn-dark">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>
<?php $actions = ob_get_clean(); ?>
<?php $this->load->view('components/header', [
    'title' => 'Rekap Disiplin Siswa 🛡️',
    'subtitle' => 'Monitoring akumulasi poin pelanggaran siswa - Tahun Akademik
                <?= $tanggal ?: date(\'Y\') ?>',
    'actions' => $actions
]); ?>

    <!-- Quick Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-person-x"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Siswa
                        Bermasalah</small>
                    <span class="fw-bold fs-5"><?= number_format($total_siswa) ?> <small
                            class="fs-6 fw-normal opacity-50">Orang</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-exclamation-octagon"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Total
                        Point</small>
                    <span class="fw-bold fs-5"><?= number_format($total_point) ?> <small
                            class="fs-6 fw-normal opacity-50">Point</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Kelas
                        Terlibat</small>
                    <span class="fw-bold fs-5"><?= $total_kelas_terlibat ?> <small
                            class="fs-6 fw-normal opacity-50">Rombel</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Periode
                        Filter</small>
                    <span class="fw-bold fs-5"><?= $tanggal ?: 'Semua' ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Main Content -->
    <div class="row g-4">
        <div class="col-lg-12">
            <div class="p-card mb-4 p-4 border-0 shadow-sm bg-white">
                <form action="<?= base_url('pelanggaran/rekap_pelanggaran') ?>" method="get"
                    class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Pilih Rombel</label>
                        <select name="kelas" class="form-select border-0 bg-light rounded-3 py-2 px-3">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($rombel as $r): ?>
                                <option value="<?= $r->rombel_id ?>" <?= ($r->rombel_id == $kelas) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r->rombel_nama) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Tahun Akademik</label>
                        <select name="tanggal" class="form-select border-0 bg-light rounded-3 py-2 px-3">
                            <?php if(isset($list_tahun)): ?>
                                <?php foreach($list_tahun as $t): ?>
                                    <option value="<?= $t->tahun_ajaran ?>" <?= ($tanggal == $t->tahun_ajaran) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($t->tahun_ajaran) ?> <?= ($t->status == 'aktif') ? '(Aktif)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">Semua Tahun</option>
                                <?php for ($i = date('Y'); $i >= 2023; $i--): ?>
                                    <option value="<?= $i ?>" <?= ($tanggal == $i) ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Semester</label>
                        <?php
                            $cur_sem_filter = isset($semester_filter) ? $semester_filter : (isset($semester_aktif) ? $semester_aktif : 'Ganjil');
                            $cur_sem_aktif  = isset($semester_aktif) ? $semester_aktif : '';
                        ?>
                        <select name="semester" class="form-select border-0 bg-light rounded-3 py-2 px-3">
                            <option value="Ganjil" <?= ($cur_sem_filter === 'Ganjil') ? 'selected' : '' ?>>Semester Ganjil <?= ($cur_sem_aktif === 'Ganjil') ? '(Aktif)' : '(History)' ?></option>
                            <option value="Genap" <?= ($cur_sem_filter === 'Genap') ? 'selected' : '' ?>>Semester Genap <?= ($cur_sem_aktif === 'Genap') ? '(Aktif)' : '(History)' ?></option>
                            <option value="all" <?= ($cur_sem_filter === 'all') ? 'selected' : '' ?>>Semua Semester (History Full TA)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-dark w-100 py-2 fw-bold rounded-3">
                            <i class="bi bi-funnel-fill me-2"></i> Tampilkan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table View -->
        <div class="col-lg-8">
            <div class="p-card mb-4 border-0 shadow-sm overflow-hidden">
                <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-table text-danger me-2"></i>Daftar Poin Siswa
                    </h5>
                    <div class="input-group" style="max-width: 250px;">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-light border-0 py-2 small"
                            placeholder="Cari nama/NIM...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="tabel-rekap" class="table table-hover table-premium mb-0">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th class="text-start">Identitas Siswa</th>
                                <th>Kelas</th>
                                <th>Total Poin</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rekap)): ?>
                                <?php $no = 1;
                                foreach ($rekap as $row): ?>
                                    <?php
                                    $predikat = '';
                                    $predikatClass = '';
                                    if ($row->total_point <= 14) {
                                        $predikat = 'Teguran';
                                        $predikatClass = 'info';
                                    } elseif ($row->total_point <= 24) {
                                        $predikat = 'Penugasan';
                                        $predikatClass = 'warning';
                                    } elseif ($row->total_point <= 50) {
                                        $predikat = 'SP 1';
                                        $predikatClass = 'danger';
                                    } elseif ($row->total_point <= 100) {
                                        $predikat = 'SP 2';
                                        $predikatClass = 'danger';
                                    } elseif ($row->total_point <= 150) {
                                        $predikat = 'SP 3';
                                        $predikatClass = 'dark';
                                    } else {
                                        $predikat = 'OUT';
                                        $predikatClass = 'dark';
                                    }
                                    ?>
                                    <tr class="data-row text-center" data-point="<?= $row->total_point ?>">
                                        <td class="fw-bold text-muted"><?= $no++ ?></td>
                                        <td class="text-start">
                                            <div class="fw-bold text-dark"><?= html_escape($row->nama) ?></div>
                                            <small class="text-muted"><i class="bi bi-hash"></i>
                                                <?= html_escape($row->nim) ?></small>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary px-3"><?= html_escape($row->rombel_nama) ?></span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 px-3 py-2 fw-bold"
                                                style="font-size: 0.9rem;">
                                                <?= $row->total_point ?> Poin
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $predikatClass ?> w-100 py-2"
                                                style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                                <?= $predikat ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('pelanggaran/detail_pelanggaran_siswa/' . $row->nim . '?tanggal=' . $tanggal) ?>"
                                                    class="btn btn-outline-dark px-3 rounded-pill-start" title="Detail Pelanggaran">
                                                    <i class="bi bi-eye"></i> Detail
                                                </a>
                                                <button
                                                    onclick="showQuickStats('<?= addslashes($row->nim) ?>', '<?= addslashes($row->nama) ?>')"
                                                    class="btn btn-outline-dark px-3 <?= ($this->session->userdata('level') == 'administrator') ? '' : 'rounded-pill-end' ?>" title="Grafik Cepat">
                                                    <i class="bi bi-graph-up"></i>
                                                </button>
                                                <?php if (in_array($this->session->userdata('level'), ['administrator', 'admin', 'superadmin'])): ?>
                                                <button
                                                    onclick="resetPelanggaran('<?= addslashes($row->nim) ?>', '<?= addslashes($row->nama) ?>', '<?= $tanggal ?>')"
                                                    class="btn btn-outline-danger px-3 rounded-pill-end" title="Reset Pelanggaran Siswa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="col-lg-4">
            <div class="p-card p-4 h-100 border-0 shadow-sm">
                <h6 class="fw-bold mb-4 text-dark"><i class="bi bi-bar-chart-fill text-danger me-2"></i>Pelanggaran
                    Terbanyak</h6>
                <div style="height: 300px;">
                    <canvas id="chartTopPelanggaran"></canvas>
                </div>
                <div class="mt-4 border-top pt-3">
                    <p class="small text-muted mb-0">Diagram ini menampilkan jenis pelanggaran yang paling sering
                        dilakukan selama periode terpilih.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Guide -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header bg-danger border-0 p-4 text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check-fill me-2"></i> SOP Pengelolaan Poin
                    Pelanggaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4">
                            <h6 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Batas
                                Ambang Poin</h6>
                            <ul class="small mb-0 mt-2">
                                <li class="mb-2"><b>15-24 Poin:</b> Siswa wajib diberikan tugas pembinaan oleh Guru
                                    Piket.</li>
                                <li class="mb-2"><b>25-50 Poin:</b> Panggilan Orang Tua ke-1 (SP 1 diarsipkan).</li>
                                <li class="mb-2"><b>51-100 Poin:</b> Skorsing / Panggilan ke-2 (SP 2).</li>
                                <li><b>>100 Poin:</b> Evaluasi khusus pengembalian ke Orang Tua.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4">
                            <h6 class="fw-bold text-primary"><i class="bi bi-clipboard-check-fill me-2"></i> Prosedur
                                Bimbingan BK</h6>
                            <ul class="small mb-0 mt-2">
                                <li class="mb-2">Data rekap ini tersinkronisasi dengan <b>Log Harian Pelanggaran</b>.
                                </li>
                                <li class="mb-2">Guru BK wajib menarik laporan ini setiap hari Jumat untuk evaluasi
                                    mingguan.</li>
                                <li>Pastikan setiap poin memiliki relasi dengan foto bukti yang diunggah di detail
                                    siswa.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-danger w-100 py-3 fw-bold rounded-pill shadow"
                    data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Stats -->
<div class="modal fade" id="modalQuickStats" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div id="quickStatsContent" class="modal-body p-0">
                <!-- Loaded via JS -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Fitur Reset Pelanggaran (Khusus Admin)
    function resetPelanggaran(nim, nama, tanggal) {
        if (confirm(`Apakah Anda yakin ingin MENGHAPUS SEMUA rekap pelanggaran untuk siswa: ${nama} pada periode ini? Aksi ini tidak dapat dibatalkan.`)) {
            $.ajax({
                url: '<?= base_url("pelanggaran/reset_pelanggaran_siswa/") ?>' + nim + '?tanggal=' + tanggal,
                type: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.status === 'success') {
                        alert(res.message);
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                },
                error: function () {
                    alert('Terjadi kesalahan saat menghapus data.');
                }
            });
        }
    }

    $(document).ready(function () {
        // Search Functionality
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            $("#tabel-rekap tbody tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Chart initialization
        <?php if (isset($top_types)):
            $labels = array_map(function ($t) {
                return addslashes($t->pelanggaran_nama); }, $top_types);
            $dataPts = array_map(function ($t) {
                return (int) $t->jumlah; }, $top_types);
        else:
            $labels = [];
            $dataPts = [];
        endif; ?>

        const ctx = document.getElementById('chartTopPelanggaran').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?= json_encode($dataPts) ?>,
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                    borderColor: '#ef4444',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { display: false } },
                    y: { grid: { display: false } }
                }
            }
        });
    });

    function showQuickStats(nim, nama) {
        // Basic lookup from table attribute data-point
        let row = $(`.data-row td:contains('${nim}')`).closest('tr');
        let point = parseInt(row.attr('data-point')) || 0;

        let predikat = ''; let pClass = '';
        if (point <= 14) { predikat = 'Teguran'; pClass = 'info'; }
        else if (point <= 50) { predikat = 'SP 1 / SP 2'; pClass = 'danger'; }
        else { predikat = 'SIAGA 1 / OUT'; pClass = 'dark'; }

        const html = `
        <div class="bg-danger text-white p-4 text-center">
            <h6 class="mb-1 opacity-75">Statistik Cepat</h6>
            <h4 class="fw-bold mb-0">${nama}</h4>
        </div>
        <div class="p-4">
            <div class="row g-3 mb-4 text-center">
                <div class="col-6">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Poin</small>
                        <h4 class="fw-bold mb-0 text-danger">${point}</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Status</small>
                        <h4 class="text-${pClass} fw-bold mb-0" style="font-size: 1rem;">${predikat}</h4>
                    </div>
                </div>
            </div>
            <div class="mb-4 text-center">
                <small class="text-muted d-block mb-1">NIM / ID SISWA</small>
                <code class="fw-bold fs-5 text-dark">${nim}</code>
            </div>
            <button class="btn btn-dark w-100 py-3 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
        </div>
    `;
        $("#quickStatsContent").html(html);
        const modal = new bootstrap.Modal(document.getElementById('modalQuickStats'));
        modal.show();
    }

    function exportToExcel() {
        alert('Menyiapkan file Excel... Mohon tunggu.');
        window.location.href = '<?= base_url("pelanggaran/rekap_pelanggaran?export=excel&kelas=$kelas&tanggal=$tanggal") ?>';
    }
</script>