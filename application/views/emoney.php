<style>
    :root {
        --em-primary: #4f46e5;
        --em-success: #10b981;
        --em-danger: #ef4444;
        --em-warning: #f59e0b;
        --em-info: #0ea5e9;
    }

    .emoney-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
    }

    /* Hero Header Section */
    .emoney-hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.2);
    }

    .emoney-hero::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .emoney-hero-pattern {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        opacity: 0.05;
        background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
        background-size: 24px 24px;
    }

    /* Virtual Card Styling */
    .virtual-wallet-card {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px -5px rgba(79, 70, 229, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .virtual-wallet-card::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .chip-icon {
        width: 50px;
        height: 40px;
        background: linear-gradient(135deg, #ffd700 0%, #f59e0b 100%);
        border-radius: 8px;
        margin-bottom: 2rem;
        position: relative;
    }

    /* Stat Highlight */
    .stat-pill-premium {
        display: flex;
        align-items: center;
        padding: 1.5rem;
    }

    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-right: 1.25rem;
        flex-shrink: 0;
    }

    /* Table Styling */
    .table-premium {
        width: 100% !important;
        margin-bottom: 0 !important;
    }

    .table-premium thead th {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
    }

    .table-premium tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.9rem;
    }

    /* Enhanced Badges */
    .badge-rounded {
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .badge-topup {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .badge-beli {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .badge-refund {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }

    /* Modal SOP Styles */
    .sop-card-mini {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
    }

    .sop-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--em-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        margin-right: 1.25rem;
        flex-shrink: 0;
    }

    /* DataTables Customization */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        border: none !important;
        padding: 6px 14px !important;
        margin: 0 2px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--em-primary) !important;
        color: white !important;
    }

    .dataTables_filter input {
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 8px 16px !important;
        outline: none;
        transition: 0.3s;
    }

    .dataTables_filter input:focus {
        border-color: var(--em-primary) !important;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    @media (max-width: 768px) {
        .emoney-body {
            padding: 1rem;
        }

        .emoney-hero {
            padding: 1.5rem;
            text-align: center;
        }

        .virtual-wallet-card {
            padding: 1.5rem;
        }
    }
</style>

<div class="emoney-body">
    <!-- Hero Section -->
    <div class="emoney-hero">
        <div class="emoney-hero-pattern"></div>
        <div class="position-relative d-flex flex-column flex-md-row justify-content-between align-items-center"
            style="z-index: 1;">
            <div class="text-center text-md-start mb-4 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3 me-3">
                        <i class="bi bi-wallet2 fs-3"></i>
                    </div>
                    <h2 class="fw-bold mb-0">E-Money Digital</h2>
                </div>
                <p class="mb-3 opacity-90 fw-medium">Kelola saldo, pantau pengeluaran, dan verifikasi transaksi harian
                    Anda.</p>
                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    <button class="btn btn-white bg-white text-primary rounded-pill px-4 fw-bold shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#modalSOP">
                        <i class="bi bi-question-circle-fill me-1"></i> Panduan
                    </button>
                    <a href="javascript:history.back()" class="btn btn-outline-light rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-5">
                <div class="virtual-wallet-card">
                    <div class="chip-icon"></div>
                    <div class="mb-4">
                        <p class="text-uppercase small fw-bold opacity-75 mb-1" style="letter-spacing: 2px;">Saldo
                            Digital</p>
                        <h2 class="fw-bold mb-0 display-6">Rp <?= number_format($saldo, 0, ',', '.') ?></h2>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <p class="small text-uppercase opacity-75 mb-0" style="letter-spacing: 1px;">Status Akun</p>
                            <span
                                class="badge bg-white bg-opacity-20 rounded-pill px-3 py-1 fw-bold"><?= isset($siswa) && $siswa ? 'TERVERIFIKASI' : 'BELUM LOGIN' ?></span>
                        </div>
                        <i class="bi bi-shield-check fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($siswa) && $siswa): ?>
    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="p-card stat-pill-premium">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-plus-circle-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Topup Bulan
                        Ini</h6>
                    <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($total_topup_bulan_ini, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card stat-pill-premium">
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-cart-dash-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Belanja
                        Bulan Ini</h6>
                    <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($total_beli_bulan_ini, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card stat-pill-premium">
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Jajan Hari
                        Ini</h6>
                    <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($total_hari_ini, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="p-card">
        <div class="p-3 bg-light border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-list-ul me-2 text-primary"></i>Riwayat Transaksi Lengkap
            </h5>
        </div>
        <div class="p-0">
            <div class="table-responsive">
                <table id="tabel-riwayat" class="table table-premium table-hover">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Waktu & Tanggal</th>
                            <th>Jenis Transaksi</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Saldo Akhir</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($riwayat)): ?>
                            <?php $no = 1;
                            foreach ($riwayat as $row): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold"><?= date('d M Y', strtotime($row->created_at)) ?></div>
                                        <small class="text-muted"><i
                                                class="bi bi-clock me-1"></i><?= date('H:i', strtotime($row->created_at)) ?>
                                            WIB</small>
                                    </td>
                                    <td>
                                        <?php
                                        $b_class = '';
                                        $icon = '';
                                        $label = '';
                                        if ($row->jenis == 'topup') {
                                            $b_class = 'badge-topup';
                                            $icon = 'bi-arrow-down-left-circle';
                                            $label = 'TOP UP';
                                        } elseif ($row->jenis == 'beli') {
                                            $b_class = 'badge-beli';
                                            $icon = 'bi-cart-check';
                                            $label = 'BELI';
                                        } else {
                                            $b_class = 'badge-refund';
                                            $icon = 'bi-arrow-counterclockwise';
                                            $label = 'REFUND';
                                        }
                                        ?>
                                        <span class="badge-rounded <?= $b_class ?>">
                                            <i class="bi <?= $icon ?>"></i> <?= $label ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <span
                                            class="fw-bold fs-6 <?= $row->jenis == 'topup' ? 'text-success' : 'text-danger' ?>">
                                            <?= $row->jenis == 'topup' ? '+' : '-' ?> Rp
                                            <?= number_format($row->jumlah, 0, ',', '.') ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold text-dark">Rp <?= number_format($row->saldo_sesudah, 0, ',', '.') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-muted small"><?= htmlspecialchars(isset($row->keterangan) ? $row->keterangan : '-') ?></div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="<?= base_url('assets/img/illustrations/empty-state.svg') ?>" class="mb-3"
                                        style="width: 120px; opacity: 0.5;"
                                        onerror="this.src='https://cdn-icons-png.flaticon.com/512/7486/7486744.png'">
                                    <h6 class="text-muted fw-bold">Riwayat Transaksi Kosong</h6>
                                    <p class="text-muted small"><?= isset($siswa) && $siswa ? 'Mulai transaksi di kantin untuk melihat datamu di sini.' : 'Silakan login untuk melihat riwayat transaksi Anda.' ?></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Info Section for Non-Logged-In Users -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="p-card text-center py-5 px-4 position-relative overflow-hidden" style="background: linear-gradient(to bottom, #ffffff, #f8fafc);">
                <!-- Decorative background elements -->
                <div class="position-absolute rounded-circle bg-primary bg-opacity-10" style="width: 300px; height: 300px; top: -100px; left: -100px; filter: blur(40px);"></div>
                <div class="position-absolute rounded-circle bg-warning bg-opacity-10" style="width: 250px; height: 250px; bottom: -50px; right: -50px; filter: blur(40px);"></div>
                
                <div class="position-relative z-index-1">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-wallet2 display-4"></i>
                    </div>
                    
                    <h2 class="fw-bold text-dark mb-3">Apa itu E-Money Digital?</h2>
                    <p class="text-muted mb-5 mx-auto" style="max-width: 650px; font-size: 1.1rem; line-height: 1.6;">
                        E-Money Digital adalah dompet elektronik resmi sekolah yang dirancang untuk mempermudah seluruh transaksi finansial sivitas akademika. Nikmati pengalaman jajan di kantin dan belanja di koperasi sekolah secara <span class="fw-bold text-dark">cashless</span> (tanpa uang tunai), cepat, dan lebih aman.
                    </p>

                    <div class="row justify-content-center g-4 mb-5 mx-auto" style="max-width: 900px;">
                        <div class="col-md-4 text-center text-md-start">
                            <div class="bg-white rounded-4 p-4 h-100 border shadow-sm" style="transition: 0.3s; cursor: default;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div class="bg-success bg-opacity-10 text-success rounded-3 d-inline-flex p-3 mb-3">
                                    <i class="bi bi-shield-check fs-2"></i>
                                </div>
                                <h6 class="fw-bold fs-5">Aman & Terverifikasi</h6>
                                <p class="small text-muted mb-0">Saldo terlindungi dalam sistem sekolah. Setiap transaksi diverifikasi dan dicatat otomatis secara real-time.</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center text-md-start">
                            <div class="bg-white rounded-4 p-4 h-100 border shadow-sm" style="transition: 0.3s; cursor: default;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-inline-flex p-3 mb-3">
                                    <i class="bi bi-lightning-charge fs-2"></i>
                                </div>
                                <h6 class="fw-bold fs-5">Praktis & Cepat</h6>
                                <p class="small text-muted mb-0">Tidak perlu repot membawa uang tunai atau menunggu kembalian saat berbelanja di kantin saat jam istirahat.</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center text-md-start">
                            <div class="bg-white rounded-4 p-4 h-100 border shadow-sm" style="transition: 0.3s; cursor: default;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div class="bg-info bg-opacity-10 text-info rounded-3 d-inline-flex p-3 mb-3">
                                    <i class="bi bi-clock-history fs-2"></i>
                                </div>
                                <h6 class="fw-bold fs-5">Transparan</h6>
                                <p class="small text-muted mb-0">Lacak setiap pemasukan (top-up) dan pengeluaran harian Anda dengan fitur riwayat transaksi yang detail.</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <a href="<?= base_url('auth') ?>" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm d-flex align-items-center justify-content-center">
                            <i class="bi bi-box-arrow-in-right me-2 fs-5"></i> Login untuk Top-Up
                        </a>
                        <a href="<?= base_url('kantin') ?>" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-bold d-flex align-items-center justify-content-center">
                            <i class="bi bi-shop me-2 fs-5"></i> Cek Menu Kantin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP E-Money -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-lock-fill me-2 text-warning"></i>Panduan E-Money
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-card-mini">
                    <div class="sop-icon-box">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Cek Saldo Berkala</h6>
                        <p class="small text-muted mb-0">Pastikan saldo Anda cukup sebelum berbelanja di kantin atau
                            koperasi sekolah.</p>
                    </div>
                </div>
                <div class="sop-card-mini">
                    <div class="sop-icon-box">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Metode Top-Up</h6>
                        <p class="small text-muted mb-0">Lakukan Top-Up melalui petugas administrasi atau mesin kios
                            otomatis yang tersedia.</p>
                    </div>
                </div>
                <div class="sop-card-mini">
                    <div class="sop-icon-box">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pantau Transaksi</h6>
                        <p class="small text-muted mb-0">Gunakan tabel riwayat untuk memverifikasi setiap pengeluaran
                            yang terjadi.</p>
                    </div>
                </div>
                <div class="sop-card-mini">
                    <div class="sop-icon-box">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Laporkan Masalah</h6>
                        <p class="small text-muted mb-0">Jika terdapat transaksi mencurigakan, segera hubungi bagian IT
                            atau Tata Usaha.</p>
                    </div>
                </div>

                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex">
                        <i class="bi bi-info-circle-fill fs-5 text-primary me-3"></i>
                        <p class="small text-primary fw-medium mb-0">Transaksi digital Anda terlindungi dengan enkripsi
                            keamanan tinggi tingkat sekolah.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-4 shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        <?php if (!empty($riwayat)): ?>
            var table = $('#tabel-riwayat').DataTable({
                paging: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                ordering: true,
                order: [[1, 'desc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari riwayat...",
                    lengthMenu: "_MENU_",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: '<i class="bi bi-chevron-left"></i>',
                        next: '<i class="bi bi-chevron-right"></i>'
                    }
                },
                dom: '<"d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-bottom"<"mb-2 mb-md-0"l><"w-100 w-md-auto"f>>rt<"d-flex flex-column flex-md-row justify-content-between align-items-center p-4"<"mb-2 mb-md-0"i><"w-100 w-md-auto"p>>'
            });
        <?php endif; ?>
    });
</script>