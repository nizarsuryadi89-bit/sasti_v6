<?php
/**
 * SASTI v6 - Modern School ERP Operator & Cashier Dashboard
 * Enterprise POS Edition - Optimized for High Usability & Dark Mode
 */

$jam = (int)date('H');
$salam = 'Selamat Malam';
if ($jam >= 3 && $jam < 11) $salam = 'Selamat Pagi';
elseif ($jam >= 11 && $jam < 15) $salam = 'Selamat Siang';
elseif ($jam >= 15 && $jam < 18) $salam = 'Selamat Sore';

$operator_nama = $this->session->userdata('nama') ?: 'Operator Kasir';
$total_tx = isset($total_transaksi_hari_ini) ? (int)$total_transaksi_hari_ini : 0;
$omzet_hari = isset($total_penjualan_hari_ini) ? (float)$total_penjualan_hari_ini : 0;
$omzet_bln = isset($total_penjualan_bulan_ini) ? (float)$total_penjualan_bulan_ini : 0;
$terjual_hari = isset($total_barang_terjual_hari_ini) ? (int)$total_barang_terjual_hari_ini : 0;
$stok_rendah = isset($barang_stok_rendah) ? $barang_stok_rendah : [];
?>

<!-- ==========================================
     CORE DESIGN SYSTEM & DARK MODE STYLING
     ========================================== -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');

:root {
    --op-bg: #f8fafc;
    --op-card: #ffffff;
    --op-card-subtle: #f1f5f9;
    --op-text: #0f172a;
    --op-muted: #64748b;
    --op-border: #e2e8f0;
    --op-primary: #4f46e5;
    --op-primary-soft: rgba(79, 70, 229, 0.08);
    --op-success: #10b981;
    --op-warning: #f59e0b;
    --op-danger: #ef4444;
    --op-info: #0ea5e9;
    --op-radius: 20px;
    --op-shadow: 0 4px 6px -1px rgba(0,0,0,0.04), 0 2px 4px -2px rgba(0,0,0,0.03);
    --op-shadow-hover: 0 20px 25px -5px rgba(79, 70, 229, 0.08), 0 8px 10px -6px rgba(79, 70, 229, 0.04);
    --op-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

[data-theme="dark"] {
    --op-bg: #0b1120;
    --op-card: #1e293b;
    --op-card-subtle: #162032;
    --op-text: #f8fafc;
    --op-muted: #94a3b8;
    --op-border: #334155;
    --op-primary: #6366f1;
    --op-primary-soft: rgba(99, 102, 241, 0.18);
    --op-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
    --op-shadow-hover: 0 12px 30px rgba(0, 0, 0, 0.5);
}

.op-dashboard {
    font-family: 'Inter', sans-serif;
    color: var(--op-text);
    transition: background var(--op-transition);
}

.op-dashboard .outfit {
    font-family: 'Outfit', sans-serif !important;
}

/* Card Modern Style */
.op-card {
    background: var(--op-card);
    border: 1px solid var(--op-border);
    border-radius: var(--op-radius);
    box-shadow: var(--op-shadow);
    transition: var(--op-transition);
    position: relative;
    overflow: hidden;
}

.op-card:hover {
    box-shadow: var(--op-shadow-hover);
    transform: translateY(-3px);
}

/* KPI Cards */
.kpi-op-card {
    border-radius: var(--op-radius);
    border: 1px solid var(--op-border);
    background: var(--op-card);
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    transition: var(--op-transition);
}

.kpi-op-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--op-shadow-hover);
}

.kpi-op-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: #ffffff;
    flex-shrink: 0;
}

.kpi-op-glow {
    position: absolute;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    top: -30px;
    right: -30px;
    opacity: 0.12;
    pointer-events: none;
}

/* Action Center Buttons */
.op-action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 0.85rem;
}

.op-action-tile {
    background: var(--op-card);
    border: 1px solid var(--op-border);
    border-radius: 16px;
    padding: 1.1rem 0.85rem;
    text-align: center;
    text-decoration: none;
    color: var(--op-text);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.65rem;
    transition: var(--op-transition);
}

.op-action-tile:hover {
    background: var(--op-primary-soft);
    border-color: var(--op-primary);
    transform: translateY(-3px);
    color: var(--op-primary);
}

.op-action-tile .action-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    transition: transform 0.2s ease;
}

.op-action-tile:hover .action-icon {
    transform: scale(1.12);
}

.op-action-tile .action-title {
    font-size: 0.82rem;
    font-weight: 700;
    line-height: 1.2;
    margin: 0;
}

/* Topbar Box */
.topbar-op-box {
    background: var(--op-card);
    border: 1px solid var(--op-border);
    border-radius: 24px;
    padding: 1.25rem 1.75rem;
    box-shadow: var(--op-shadow);
}

/* Floating Dark Mode Button */
.btn-dark-toggle-op {
    position: fixed;
    bottom: 24px;
    right: 24px;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: var(--op-card);
    border: 2px solid var(--op-border);
    color: var(--op-text);
    box-shadow: 0 8px 24px rgba(0,0,0,0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    cursor: pointer;
    z-index: 1050;
    transition: var(--op-transition);
}

.btn-dark-toggle-op:hover {
    transform: scale(1.1) rotate(15deg);
    border-color: var(--op-primary);
    color: var(--op-primary);
}

/* Animations */
.fade-in-up {
    animation: fadeInUp 0.45s ease forwards;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="op-dashboard">

    <!-- ==========================================
         TOP STATION & WELCOME BAR
         ========================================== -->
    <div class="topbar-op-box mb-4 fade-in-up">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                        style="width: 52px; height: 52px; font-size: 1.5rem; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h3 class="fw-bold outfit mb-0 text-dark"><?= $salam ?>, <?= htmlspecialchars($operator_nama) ?>! 👋</h3>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.68rem;">
                                POS & KANTIN
                            </span>
                        </div>
                        <p class="text-muted small mb-0 d-flex align-items-center gap-2">
                            <span><i class="bi bi-calendar3 me-1 text-primary"></i> <?= date('l, d F Y') ?></span>
                            <span>•</span>
                            <span id="realtime-clock-op" class="fw-bold text-primary font-monospace">--:--:-- WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-lg-end">
                <a href="<?= base_url('kantin') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                    <i class="bi bi-cart3 fs-5"></i> Buka Kasir POS Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- ==========================================
         4 EXECUTIVE KPI REVENUE & TRANSACTION STATS
         ========================================== -->
    <div class="row g-3 mb-4 fade-in-up">
        <!-- Transaksi Hari Ini -->
        <div class="col-6 col-xl-3">
            <div class="kpi-op-card">
                <div class="kpi-op-glow" style="background: #4f46e5;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-op-icon" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Transaksi Hari Ini</div>
                        <h2 class="fw-bold outfit mb-0 text-primary"><?= number_format($total_tx) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-muted fw-bold">Transaksi Berhasil</span>
                    <a href="<?= base_url('kantin/admin') ?>" class="text-primary text-decoration-none extra-small fw-bold">
                        Rekap <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Omzet Hari Ini -->
        <div class="col-6 col-xl-3">
            <div class="kpi-op-card">
                <div class="kpi-op-glow" style="background: #10b981;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-op-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Omzet Hari Ini</div>
                        <h2 class="fw-bold outfit mb-0 text-success" style="font-size: 1.5rem;">
                            Rp <?= number_format($omzet_hari, 0, ',', '.') ?>
                        </h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill extra-small">
                        Kas Harian
                    </span>
                    <a href="<?= base_url('kantin/admin') ?>" class="text-success text-decoration-none extra-small fw-bold">
                        Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Barang Terjual -->
        <div class="col-6 col-xl-3">
            <div class="kpi-op-card">
                <div class="kpi-op-glow" style="background: #0ea5e9;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-op-icon" style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Produk Terjual</div>
                        <h2 class="fw-bold outfit mb-0 text-info"><?= number_format($terjual_hari) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-muted fw-bold">Item & Makanan</span>
                    <a href="<?= base_url('kantin/kelola_kantin') ?>" class="text-info text-decoration-none extra-small fw-bold">
                        Stok <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Omzet Bulan Ini -->
        <div class="col-6 col-xl-3">
            <div class="kpi-op-card">
                <div class="kpi-op-glow" style="background: #f59e0b;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-op-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Omzet Bulan Ini</div>
                        <h2 class="fw-bold outfit mb-0 text-warning" style="font-size: 1.5rem;">
                            Rp <?= number_format($omzet_bln, 0, ',', '.') ?>
                        </h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill extra-small">
                        <?= date('F Y') ?>
                    </span>
                    <a href="<?= base_url('kantin/admin') ?>" class="text-warning text-decoration-none extra-small fw-bold">
                        Laporan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         LAYANAN CEPAT POS & KASIR (ACTION CENTER)
         ========================================== -->
    <div class="op-card p-3 mb-4 fade-in-up">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                <i class="bi bi-grid-fill text-primary me-2"></i> Layanan Cepat Kasir & Inventaris
            </h6>
            <span class="text-muted extra-small fw-bold text-uppercase">Point of Sale Hub</span>
        </div>
        <div class="op-action-grid">
            <a href="<?= base_url('kantin') ?>" class="op-action-tile">
                <div class="action-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-cart-check"></i>
                </div>
                <p class="action-title">Kasir POS</p>
            </a>
            <a href="<?= base_url('kantin/kelola_kantin') ?>" class="op-action-tile">
                <div class="action-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-box-seam"></i>
                </div>
                <p class="action-title">Kelola Barang</p>
            </a>
            <a href="<?= base_url('kantin/masuk_stok') ?>" class="op-action-tile">
                <div class="action-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-arrow-down-square"></i>
                </div>
                <p class="action-title">Stok Masuk</p>
            </a>
            <a href="<?= base_url('kantin/admin') ?>" class="op-action-tile">
                <div class="action-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
                <p class="action-title">Laporan Kasir</p>
            </a>
            <a href="<?= base_url('emoney') ?>" class="op-action-tile">
                <div class="action-icon bg-purple bg-opacity-10" style="color:#8b5cf6;">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>
                <p class="action-title">Cek Kartu RFID</p>
            </a>
            <a href="<?= base_url('kantin') ?>" class="op-action-tile">
                <div class="action-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-upc-scan"></i>
                </div>
                <p class="action-title">Scan Barcode</p>
            </a>
        </div>
    </div>

    <!-- ==========================================
         VISUAL PERFORMANCE & INVENTORY WARNING
         ========================================== -->
    <div class="row g-4 mb-4">
        <!-- Kolom Kiri: Kinerja Penjualan 7 Hari Terakhir -->
        <div class="col-lg-8">
            <div class="op-card p-4 h-100 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold outfit text-dark mb-1">Kinerja Penjualan & Omzet</h6>
                        <small class="text-muted">Tren pendapatan harian selama 7 hari terakhir</small>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1 extra-small fw-bold">
                        <i class="bi bi-clock-history me-1"></i> 7 Hari Terakhir
                    </span>
                </div>
                <div style="height: 320px;">
                    <canvas id="grafikPenjualan"></canvas>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Peringatan Stok Menipis (< 10) -->
        <div class="col-lg-4">
            <div class="op-card p-4 h-100 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.9rem;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <h6 class="fw-bold outfit text-dark mb-0">Stok Menipis</h6>
                    </div>
                    <span class="badge bg-danger rounded-pill px-2 py-1 extra-small">
                        <?= count($stok_rendah) ?> Produk
                    </span>
                </div>

                <div class="list-group list-group-flush" style="max-height: 320px; overflow-y: auto;">
                    <?php if (!empty($stok_rendah)):
                        foreach ($stok_rendah as $item): ?>
                            <div class="list-group-item px-0 border-0 mb-2 p-2 rounded-3" style="background: rgba(239, 68, 68, 0.05);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="pe-2 overflow-hidden">
                                        <div class="fw-bold small text-dark text-truncate" style="max-width: 170px;">
                                            <?= htmlspecialchars($item->nama_barang) ?>
                                        </div>
                                        <small class="text-muted extra-small">Kategori: E-Kantin</small>
                                    </div>
                                    <div class="text-end flex-shrink-0">
                                        <span class="badge bg-danger rounded-pill shadow-sm extra-small">
                                            Sisa <?= $item->stok ?>
                                        </span>
                                        <a href="<?= base_url('kantin/masuk_stok') ?>" class="d-block text-primary extra-small fw-bold text-decoration-none mt-1">
                                            + Stok
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle-fill fs-1 text-success opacity-50 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Semua Stok Aman</h6>
                            <p class="text-muted extra-small mb-0">Tidak ada barang dengan stok di bawah 10.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         PENGUMUMAN SEKOLAH (JIKA TERSEDIA)
         ========================================== -->
    <?php if (!empty($pengumuman_list)): ?>
    <div class="op-card p-4 mb-4 fade-in-up">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                <i class="bi bi-megaphone-fill text-primary me-2"></i> Pengumuman & Informasi Sekolah
            </h6>
        </div>
        <div class="row g-3">
            <?php foreach (array_slice($pengumuman_list, 0, 3) as $p): ?>
                <div class="col-md-4">
                    <div class="p-3 rounded-4 border bg-white h-100 shadow-sm"
                        onclick="showAnnounceModal(<?= htmlspecialchars(json_encode($p)) ?>)"
                        style="cursor: pointer; transition: all 0.2s;">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 extra-small mb-2">
                            <?= htmlspecialchars($p['tipe'] ?? 'Umum') ?>
                        </span>
                        <h6 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($p['judul']) ?></h6>
                        <small class="text-muted d-block text-truncate"><?= strip_tags($p['isi']) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- ==========================================
     FLOATING DARK MODE TOGGLE BUTTON
     ========================================== -->
<button type="button" class="btn-dark-toggle-op" id="btnToggleDarkModeOp" title="Ganti Mode Gelap / Terang">
    <i class="bi bi-moon-stars-fill"></i>
</button>

<!-- ==========================================
     CLIENT SCRIPTS & CHART CONFIG
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Digital Clock (WIB)
    function updateClockOp() {
        const el = document.getElementById('realtime-clock-op');
        if (el) {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            el.textContent = timeStr + ' WIB';
        }
    }
    updateClockOp();
    setInterval(updateClockOp, 1000);

    // 2. Dark Mode Toggle
    const themeBtn = document.getElementById('btnToggleDarkModeOp');
    const currentTheme = localStorage.getItem('sasti_theme') || 'light';
    applyThemeOp(currentTheme);

    function applyThemeOp(t) {
        document.documentElement.setAttribute('data-theme', t);
        localStorage.setItem('sasti_theme', t);
        if (themeBtn) {
            themeBtn.innerHTML = t === 'dark' ? '<i class="bi bi-sun-fill text-warning"></i>' : '<i class="bi bi-moon-stars-fill text-primary"></i>';
        }
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const now = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyThemeOp(now);
        });
    }

    // 3. Operator Sales Chart (Bar / Curve)
    const chartEl = document.getElementById('grafikPenjualan');
    if (chartEl && typeof Chart !== 'undefined') {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(0, 0, 0, 0.05)';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        new Chart(chartEl, {
            type: 'bar',
            data: {
                labels: <?= json_encode(isset($grafik_hari) ? $grafik_hari : []) ?>,
                datasets: [{
                    label: 'Omzet Penjualan',
                    data: <?= json_encode(isset($grafik_penjualan) ? $grafik_penjualan : []) ?>,
                    backgroundColor: 'rgba(99, 102, 241, 0.85)',
                    hoverBackgroundColor: '#4f46e5',
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return 'Omzet: Rp ' + Number(ctx.raw || 0).toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { family: 'Inter', size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: {
                            color: textColor,
                            font: { family: 'Inter', size: 11 },
                            callback: function(v) {
                                return 'Rp ' + Number(v).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
