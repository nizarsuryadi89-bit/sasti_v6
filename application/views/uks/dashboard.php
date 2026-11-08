<!-- (Halaman dashboard.php yang sudah include Widget Real-time) -->
<div class="main-content p-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="container-fluid">
        <!-- 1. Header & Quick Action -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1" style="color: var(--p-dark);">Sasti UKS Digital</h2>
                <p class="text-secondary mb-0">Layanan Kesehatan Siswa Terintegrasi</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('uks/obat') ?>"
                    class="btn btn-outline-secondary d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-capsule fs-5"></i>
                    <span>Master Obat</span>
                </a>
                <a href="<?= site_url('uks/stok') ?>"
                    class="btn btn-outline-dark d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-box-seam fs-5"></i>
                    <span>Kelola Stok</span>
                </a>
                <button class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#modalKunjungan">
                    <i class="bi bi-plus-lg fs-5"></i>
                    <span class="fw-bold">Input Kunjungan Baru</span>
                </button>
            </div>
        </div>

        <!-- FLASH MESSAGES -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-4 text-success"></i>
                    <div><?= $this->session->flashdata('success') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-4 text-danger"></i>
                    <div><?= $this->session->flashdata('error') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- 2. Widget Status Siswa Hari Ini (Real-time) -->
        <div class="row g-4 mb-5">
            <!-- Widget: Sedang Istirahat -->
            <div class="col-md-4">
                <a href="<?= site_url('uks/list_kunjungan/' . urlencode('Istirahat UKS')) ?>"
                    class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-3"
                        style="background: #eef2f3; border-left: 5px solid #3a7bd5 !important;">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-4 me-3 text-primary">
                                <i class="bi bi-person-workspace fs-3"></i>
                            </div>
                            <div>
                                <h6 class="text-secondary small mb-1 uppercase fw-bold">Sedang Istirahat</h6>
                                <h3 class="fw-bold mb-0 text-primary"><?= (int) $count_istirahat ?> <small
                                        class="fs-6 fw-normal text-muted">Siswa</small></h3>
                                <small class="text-primary opacity-75">Klik untuk lihat list &rsaquo;</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Widget: Rujuk -->
            <div class="col-md-4">
                <a href="<?= site_url('uks/list_kunjungan/' . urlencode('Rujuk')) ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-3"
                        style="background: #fff5f5; border-left: 5px solid #eb3349 !important;">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-4 me-3 text-danger">
                                <i class="bi bi-hospital fs-3"></i>
                            </div>
                            <div>
                                <h6 class="text-secondary small mb-1 uppercase fw-bold">Rekomendasi Pulang</h6>
                                <h3 class="fw-bold mb-0 text-danger"><?= (int) $count_pulang ?> <small
                                        class="fs-6 fw-normal text-muted">Siswa</small></h3>
                                <small class="text-danger opacity-75">Klik untuk lihat list &rsaquo;</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Widget: Kembali ke Kelas -->
            <div class="col-md-4">
                <a href="<?= site_url('uks/list_kunjungan/' . urlencode('Kembali ke Kelas')) ?>"
                    class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-3"
                        style="background: #f0fff4; border-left: 5px solid #2ecc71 !important;">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded-4 me-3 text-success">
                                <i class="bi bi-mortarboard fs-3"></i>
                            </div>
                            <div>
                                <h6 class="text-secondary small mb-1 uppercase fw-bold">Kembali ke Kelas</h6>
                                <h3 class="fw-bold mb-0 text-success"><?= (int) $count_kembali ?> <small
                                        class="fs-6 fw-normal text-muted">Siswa</small></h3>
                                <small class="text-success opacity-75">Klik untuk lihat list &rsaquo;</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- 3. Visual & Alerts -->
        <div class="row g-4">
            <!-- Kolom Kiri: Alerts & Stok -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--p-dark);">
                            <i class="bi bi-capsule text-primary me-2"></i>Persediaan Obat UKS
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 small text-uppercase text-secondary">Nama Obat</th>
                                        <th class="border-0 small text-uppercase text-secondary text-center">Stok Sisa
                                        </th>
                                        <th class="border-0 small text-uppercase text-secondary text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($obat_list)):
                                        foreach ($obat_list as $o): ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold">
                                                        <?= $o->nama_obat ?>
                                                    </div>
                                                    <div class="text-muted small">
                                                        <?= isset($o->satuan) ? $o->satuan : 'Tab/Pcs' ?>
                                                    </div>
                                                </td>
                                                <td class="text-center fw-bold text-dark">
                                                    <?= (int) $o->total_stok ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($o->total_stok > 10): ?>
                                                        <span
                                                            class="badge bg-success bg-opacity-10 text-success p-2 rounded-pill small px-3">Tersedia</span>
                                                    <?php elseif ($o->total_stok > 0): ?>
                                                        <span
                                                            class="badge bg-warning bg-opacity-10 text-warning p-2 rounded-pill small px-3">Stok
                                                            Rendah</span>
                                                    <?php else: ?>
                                                        <span
                                                            class="badge bg-danger bg-opacity-10 text-danger p-2 rounded-pill small px-3">Habis</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-3 text-muted">Belum ada data obat.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: var(--p-dark);">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Notifikasi Stok &
                            Kadaluarsa
                        </h5>

                        <?php if (!empty($alerts)):
                            foreach ($alerts as $a): ?>
                                <div
                                    class="alert <?= $a->stok_sisa <= 0 ? 'alert-danger' : 'alert-warning' ?> border-0 rounded-4 d-flex align-items-center mb-3">
                                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                    <div>
                                        <span class="fw-bold"><?= $a->nama_obat ?></span>: Stok Sisa <?= $a->stok_sisa ?>.
                                        <small class="d-block">Kadaluarsa:
                                            <?= date('d M Y', strtotime($a->tgl_kadaluarsa)) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-check-circle text-success display-4 d-block mb-3"></i>
                                <p class="text-muted">Semua stok obat aman dan belum ada yang mendekati kadaluarsa.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Chart Tren Keluhan -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4" style="color: var(--p-dark);">Tren Penyakit Bulan Ini</h5>
                    <div style="height: 300px; position: relative;">
                        <?php if (!empty($top_keluhan)): ?>
                            <canvas id="chartKeluhan"></canvas>
                        <?php else: ?>
                            <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                <i class="bi bi-pie-chart fs-1 mb-2 opacity-50"></i>
                                <p class="small">Belum ada data statistik keluhan</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH KUNJUNGAN ================= -->
<div class="modal fade" id="modalKunjungan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 p-4">
                <h5 class="modal-title fw-bold d-flex align-items-center">
                    <i class="bi bi-plus-circle-fill me-2"></i> Input Kunjungan UKS
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form action="<?php echo site_url('uks/berikan_obat'); ?>" method="post">
                <div class="modal-body p-4 bg-light">
                    <!-- Area Peringatan (Hidden by Default) -->
                    <div id="warningDuplicate" class="alert alert-warning border-0 rounded-3 d-none mb-4 shadow-sm">
                        <div class="d-flex">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Perhatian!</h6>
                                <p class="small mb-0">Siswa ini sudah tercatat melakukan kunjungan UKS hari ini.</p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary">Data Pasien / Siswa</label>
                            <select id="cari_siswa_uks" name="nim" class="form-control" style="width: 100%;" required
                                data-placeholder="Ketik NIS atau Nama Siswa...">
                                <option value=""></option>
                                <?php if (isset($siswa_aktif)):
                                    foreach ($siswa_aktif as $s): ?>
                                        <option value="<?= $s->nim ?>">
                                            <?= $s->nim . ' - ' . $s->nama . ' (' . (isset($s->rombel_nama) ? $s->rombel_nama : 'Tanpa Rombel') . ')' ?>
                                        </option>
                                    <?php endforeach; endif; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary">Keluhan Fisik</label>
                            <textarea class="form-control shadow-sm p-3" rows="2" name="keluhan"
                                placeholder="Siswa mengeluh mual, pusing dsb..." required></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary text-primary">Obat Diberikan (FEFO)</label>
                            <select class="form-select form-select-lg shadow-sm p-3" name="id_obat">
                                <option value="" selected disabled>+ Pilih Obat (Opsional)</option>
                                <?php if(!empty($obat_list)): foreach($obat_list as $o): ?>
                                    <option value="<?= $o->id_obat ?>">
                                        <?= $o->nama_obat ?> - (Stok: <?= (int)$o->total_stok ?>)
                                    </option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Jumlah Diberikan</label>
                            <input type="number" name="jumlah" class="form-control form-control-lg shadow-sm" value="1"
                                min="1">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Aksi Selanjutnya</label>
                            <select class="form-select form-select-lg shadow-sm" name="tindakan" required>
                                <option value="Istirahat UKS">Istirahat di UKS</option>
                                <option value="Kembali ke Kelas">Kembali ke Kelas</option>
                                <option value="Rujuk">Rekomendasi Pulang / Rujuk</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 p-4">
                    <button type="button" class="btn btn-secondary px-4 py-2 rounded-3"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit"
                        class="btn btn-danger px-4 py-2 rounded-3 fw-bold d-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-save-fill"></i> Simpan Rekam Medis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    :root {
        --p-dark: #1e293b;
        --p-med: #3a7bd5;
        --p-light: #f8fafc;
    }

    .uppercase {
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 12px;
        padding: 10px;
        border-color: #dee2e6;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    let select2Initialized = false;

    // Chart.js - Top Keluhan (Donut Chart)
    <?php if (!empty($top_keluhan)):
        $labels = [];
        $counts = [];
        foreach ($top_keluhan as $tk) {
            $labels[] = $tk->keluhan;
            $counts[] = $tk->jumlah;
        }
        ?>
        const ctx = document.getElementById('chartKeluhan')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [{
                        data: <?= json_encode($counts) ?>,
                        backgroundColor: ['#3a7bd5', '#eb3349', '#2ecc71', '#f39c12', '#9b59b6'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } } }
                }
            });
        }
    <?php endif; ?>

    $(document).ready(function () {
        // Daftar NIM yang sudah berkunjung hari ini (dari PHP)
        const sudahBerkunjung = <?= json_encode(isset($sudah_berkunjung) ? $sudah_berkunjung : []) ?>;

        $('#modalKunjungan').on('shown.bs.modal', function () {
            if (!select2Initialized) {
                const selectElement = $('#cari_siswa_uks');
                selectElement.select2({
                    theme: "bootstrap-5",
                    dropdownParent: $('#modalKunjungan .modal-content'),
                    allowClear: true
                });

                // Deteksi Perubahan Siswa untuk Peringatan Real-time
                selectElement.on('change', function () {
                    const nimSelected = $(this).val();
                    const warningDiv = $('#warningDuplicate');

                    if (sudahBerkunjung.includes(nimSelected)) {
                        warningDiv.removeClass('d-none').hide().fadeIn();
                    } else {
                        warningDiv.addClass('d-none');
                    }
                });

                select2Initialized = true;
            }
        });
    });
</script>