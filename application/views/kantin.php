<style>
    :root {
        --k-orange: #f59e0b;
        --k-orange-dark: #d97706;
        --k-bg: #f8fafc;
    }

    body {
        background-color: var(--k-bg);
    }

    .outfit {
        font-family: 'Outfit', sans-serif !important;
    }

    /* Mobile Header */
    .mobile-header {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* Saldo Card */
    .saldo-card {
        background: linear-gradient(135deg, var(--k-orange) 0%, var(--k-orange-dark) 100%);
        border-radius: 20px;
        color: white;
        padding: 1.5rem;
        box-shadow: 0 10px 20px -5px rgba(245, 158, 11, 0.4);
        position: relative;
        overflow: hidden;
    }

    .saldo-card::after {
        content: '';
        position: absolute;
        right: -20px;
        bottom: -20px;
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    /* Categories Scroll */
    .cat-scroll {
        display: flex;
        overflow-x: auto;
        gap: 0.5rem;
        padding-bottom: 0.5rem;
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE */
    }

    .cat-scroll::-webkit-scrollbar {
        display: none;
        /* WebKit */
    }

    .btn-cat {
        white-space: nowrap;
        border-radius: 50rem;
        padding: 0.5rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        background: white;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: 0.3s;
        text-decoration: none;
    }

    .btn-cat:hover {
        color: var(--k-orange);
    }

    .btn-cat.active {
        background: var(--k-orange);
        color: white;
        border-color: var(--k-orange);
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
    }

    /* Product Card */
    .product-card {
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.03);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s;
    }

    .product-card:active {
        transform: scale(0.97);
    }

    .product-img-wrapper {
        height: 120px;
        border-radius: 16px 16px 0 0;
        overflow: hidden;
        position: relative;
    }

    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-badge {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        color: white;
        font-size: 0.65rem;
        padding: 0.2rem 0.6rem;
        border-radius: 50rem;
    }

    .btn-add {
        background: var(--k-orange);
        color: white;
        border: none;
        border-radius: 10px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .btn-add:disabled {
        background: #e2e8f0;
        color: #94a3b8;
    }

    /* Floating Cart */
    .floating-cart-spacer {
        height: 90px;
    }

    .floating-cart {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: calc(100% - 32px);
        max-width: 400px;
        background: #1e293b;
        border-radius: 50rem;
        padding: 0.5rem 0.5rem 0.5rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        z-index: 1030;
    }

    /* Bottom Sheet Modal Adjustments */
    .modal-bottom-sheet .modal-dialog {
        display: flex;
        align-items: flex-end;
        min-height: 100%;
        margin: 0;
    }

    .modal-bottom-sheet .modal-content {
        border-radius: 24px 24px 0 0;
        border: none;
        padding-bottom: 20px;
        /* Safe area */
    }

    .sop-number {
        width: 28px;
        height: 28px;
        background: var(--k-orange);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        margin-right: 1rem;
        flex-shrink: 0;
        font-size: 0.8rem;
    }
</style>

<div class="student-mobile-wrapper">
    <!-- Mobile Header (Sticky) -->
    <div class="mobile-header py-3 px-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="javascript:history.back()"
                    class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center border shadow-sm"
                    style="width: 38px; height: 38px;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div class="ms-1">
                    <h5 class="mb-0 fw-bold outfit text-warning d-flex align-items-center">
                        <i class="bi bi-shop me-2"></i> E-Kantin Patas
                    </h5>
                </div>
            </div>
            <button
                class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center text-primary border shadow-sm"
                style="width: 38px; height: 38px;" data-bs-toggle="modal" data-bs-target="#modalRiwayatMenu">
                <i class="bi bi-clock-history"></i>
            </button>
        </div>
    </div>

    <div class="px-3 pt-3">
        <!-- FLASH MESSAGES -->
        <?php if ($this->session->flashdata('success_kantin')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3 small py-2 d-flex align-items-center"
                role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= $this->session->flashdata('success_kantin') ?></div>
            </div>
        <?php endif; ?>

        <!-- Saldo Card or Public Info -->
        <?php if (isset($siswa) && $siswa): ?>
        <div class="saldo-card mb-4 reveal">
            <div class="d-flex justify-content-between align-items-start mb-2 position-relative" style="z-index: 2;">
                <div>
                    <span class="text-uppercase small opacity-75 d-block mb-1"
                        style="font-size: 0.7rem; letter-spacing: 1px;">Saldo Emoney</span>
                    <h2 class="fw-bold mb-0">Rp <?= number_format($saldo, 0, ',', '.') ?></h2>
                </div>
                <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center"
                    style="width: 42px; height: 42px;">
                    <i class="bi bi-wallet2 text-white fs-5"></i>
                </div>
            </div>
            <div class="d-flex align-items-center mt-3 position-relative" style="z-index: 2;">
                <button class="btn btn-white bg-white text-warning rounded-pill px-3 py-1 fw-bold border-0 shadow-sm"
                    style="font-size: 0.8rem;" data-bs-toggle="modal" data-bs-target="#modalSOP">
                    <i class="bi bi-info-circle-fill me-1"></i> Cara Pesan
                </button>
            </div>
        </div>
        <?php else: ?>
        <div class="card border-0 rounded-4 shadow-sm mb-4 reveal position-relative overflow-hidden" style="background: linear-gradient(to bottom, #ffffff, #fffbeb); border: 1px solid rgba(245, 158, 11, 0.2) !important;">
            <div class="position-absolute rounded-circle bg-warning bg-opacity-10" style="width: 150px; height: 150px; top: -50px; left: -50px; filter: blur(20px);"></div>
            <div class="card-body text-center position-relative z-index-2 py-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-shop fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2 outfit">Selamat Datang di E-Kantin</h5>
                <p class="text-muted small mb-4 mx-auto" style="max-width: 320px; line-height: 1.5; font-size: 0.85rem;">
                    E-Kantin Patas adalah layanan pesan antar makanan digital yang praktis dan <strong>bebas antre</strong>. Lihat daftar menu yang tersedia di bawah ini dan login untuk melakukan pesanan.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= base_url('auth') ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center" style="font-size: 0.85rem;">
                        <i class="bi bi-box-arrow-in-right me-2 fs-6"></i> Login Sekarang
                    </a>
                    <button class="btn btn-white bg-white text-warning rounded-pill px-3 py-2 fw-bold border shadow-sm d-flex align-items-center" style="font-size: 0.85rem;" data-bs-toggle="modal" data-bs-target="#modalSOP">
                        <i class="bi bi-info-circle-fill me-1 fs-6"></i> Panduan
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Categories -->
        <div class="mb-3 reveal" style="animation-delay: 0.1s;">
            <div class="cat-scroll">
                <a href="<?= base_url('kantin') ?>" class="btn-cat <?= empty($kategori_aktif) ? 'active' : '' ?>">
                    Semua
                </a>
                <?php foreach ($kategori_list as $kat): ?>
                    <a href="<?= base_url('kantin?kategori=' . urlencode($kat->kategori)) ?>"
                        class="btn-cat <?= $kategori_aktif == $kat->kategori ? 'active' : '' ?>">
                        <?= htmlspecialchars($kat->kategori) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row g-3 pb-4 reveal" style="animation-delay: 0.2s;">
            <?php if (!empty($barang)): ?>
                <?php foreach ($barang as $item): ?>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="product-card">
                            <div class="product-img-wrapper">
                                <?php
                                $img_path = FCPATH . 'assets/kantin/' . $item->foto;
                                if (!empty($item->foto) && file_exists($img_path) && $item->foto != 'default.jpg'): ?>
                                    <img src="<?= base_url('assets/kantin/' . htmlspecialchars($item->foto)) ?>"
                                        class="product-img">
                                <?php else:
                                    $d_icon = 'basket2-fill';
                                    $d_bg = 'warning';
                                    $k_name = strtolower($item->kategori ?? '');
                                    if (strpos($k_name, 'minum') !== false || strpos($k_name, 'es') !== false) {
                                        $d_icon = 'cup-straw';
                                        $d_bg = 'info';
                                    } elseif (strpos($k_name, 'makan') !== false || strpos($k_name, 'nasi') !== false) {
                                        $d_icon = 'egg-fried';
                                        $d_bg = 'danger';
                                    } elseif (strpos($k_name, 'snack') !== false || strpos($k_name, 'camilan') !== false) {
                                        $d_icon = 'cookie';
                                        $d_bg = 'success';
                                    }
                                    ?>
                                    <div
                                        class="w-100 h-100 bg-<?= $d_bg ?> bg-opacity-10 d-flex flex-column align-items-center justify-content-center text-<?= $d_bg ?>">
                                        <i class="bi bi-<?= $d_icon ?> opacity-50" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="product-badge"><?= htmlspecialchars($item->kategori ?: 'Menu') ?></div>
                            </div>
                            <div class="p-2 d-flex flex-column flex-grow-1 justify-content-between">
                                <div>
                                    <h6 class="fw-bold mb-1 text-truncate" style="font-size: 0.85rem;"
                                        title="<?= htmlspecialchars($item->nama_barang) ?>">
                                        <?= htmlspecialchars($item->nama_barang) ?>
                                    </h6>
                                    <p class="text-primary fw-bold mb-1" style="font-size: 0.9rem;">Rp
                                        <?= number_format($item->harga, 0, ',', '.') ?>
                                    </p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top"
                                    style="border-color: rgba(0,0,0,0.05) !important;">
                                    <span class="small text-muted" style="font-size: 0.7rem;">Stok: <span
                                            class="fw-bold <?= $item->stok > 0 ? 'text-success' : 'text-danger' ?>"><?= $item->stok ?></span></span>
                                    <button class="btn-add btn-add-cart" data-id="<?= $item->id ?>"
                                        data-nama="<?= htmlspecialchars($item->nama_barang) ?>" data-harga="<?= $item->harga ?>"
                                        data-stok="<?= $item->stok ?>" <?= $item->stok <= 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 py-5 text-center">
                    <img src="<?= base_url('assets/img/illustrations/no-data.svg') ?>" class="mb-3"
                        style="width: 120px; opacity: 0.5;">
                    <h6 class="text-muted">Menu belum tersedia</h6>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Spacer so content isn't hidden behind floating cart -->
    <div class="floating-cart-spacer"></div>

    <!-- Floating Cart -->
    <?php if (isset($cart_count) && $cart_count > 0): ?>
        <div class="floating-cart mx-auto reveal">
            <div class="d-flex align-items-center">
                <div class="position-relative me-3 bg-white bg-opacity-10 p-2 rounded-circle"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-cart3 text-white fs-5"></i>
                    <span
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm border border-dark"
                        style="font-size: 0.6rem;">
                        <?= $cart_count ?>
                    </span>
                </div>
                <div class="text-white">
                    <div class="opacity-75" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        Total</div>
                    <div class="fw-bold outfit text-warning" style="font-size: 1.1rem; line-height: 1;">Rp
                        <?= number_format(isset($total_cart) ? $total_cart : 0, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
            <a href="<?= base_url('kantin/cart') ?>" class="btn btn-warning rounded-pill px-4 fw-bold shadow">
                Checkout <i class="bi bi-chevron-right ms-1 small"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal Riwayat Menu -->
<div class="modal fade modal-bottom-sheet" id="modalRiwayatMenu" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-2 pt-4 px-4">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat
                    Transaksi</h5>
                <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-2">
                <?php if (!empty($riwayat_per_hari)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($riwayat_per_hari, 0, 7) as $row): ?>
                            <div
                                class="list-group-item px-0 py-3 border-bottom d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                        <?= date('d M Y', strtotime($row->tanggal)) ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;"><?= $row->jumlah_transaksi ?> Transaksi
                                        &bull; <?= date('l', strtotime($row->tanggal)) ?></div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">Rp
                                        <?= number_format($row->total_harian, 0, ',', '.') ?>
                                    </div>
                                    <button
                                        class="btn btn-sm btn-light rounded-pill text-primary fw-bold py-1 px-3 btn-detail-riwayat border"
                                        style="font-size: 0.7rem;" data-tanggal="<?= $row->tanggal ?>" data-bs-toggle="modal"
                                        data-bs-target="#modalDetailRiwayat">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-receipt fs-1 d-block mb-2 opacity-50"></i>
                        <span style="font-size: 0.9rem;">Belum ada riwayat transaksi.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP / Panduan -->
<div class="modal fade modal-bottom-sheet" id="modalSOP" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-2 pt-4 px-4">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-info-square-fill text-warning me-2"></i>Cara
                    Pesan</h5>
                <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-2">
                <div class="d-flex mb-3 align-items-start bg-light p-3 rounded-4 border border-light-subtle">
                    <div class="sop-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Pilih Menu Favorit</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.4;">Gunakan filter kategori
                            untuk mempermudah pencarian.</p>
                    </div>
                </div>
                <div class="d-flex mb-3 align-items-start bg-light p-3 rounded-4 border border-light-subtle">
                    <div class="sop-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Tambah ke Keranjang</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.4;">Klik ikon (+) pada menu
                            lalu tentukan jumlah pesanan.</p>
                    </div>
                </div>
                <div class="d-flex mb-3 align-items-start bg-light p-3 rounded-4 border border-light-subtle">
                    <div class="sop-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Checkout</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.4;">Klik tombol Checkout di
                            bawah untuk konfirmasi.</p>
                    </div>
                </div>
                <div class="d-flex mb-3 align-items-start bg-light p-3 rounded-4 border border-light-subtle">
                    <div class="sop-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Bayar Emoney</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem; line-height: 1.4;">Saldo akan terpotong
                            otomatis setelah pembayaran berhasil.</p>
                    </div>
                </div>

                <button type="button" class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow-sm mt-2"
                    data-bs-dismiss="modal">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Beli (Quantity Picker) -->
<div class="modal fade modal-bottom-sheet" id="modalBeli" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-center position-relative">
                <div class="position-absolute"
                    style="top: -15px; left: 50%; transform: translateX(-50%); width: 40px; height: 5px; background: #e2e8f0; border-radius: 10px;">
                </div>
                <h5 class="modal-title fw-bold outfit text-center w-100">Tambah Pesanan</h5>
                <button type="button" class="btn-close position-absolute end-0 me-4 bg-light rounded-circle p-2"
                    data-bs-dismiss="modal" style="top: 15px;"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3 text-center">
                <form id="formTambahKeranjang">
                    <input type="hidden" id="barang_id" name="barang_id">

                    <div class="bg-light rounded-4 p-3 mb-4 border border-light-subtle">
                        <h6 class="fw-bold mb-1 text-truncate" id="barang_nama_display" style="font-size: 0.95rem;">-
                        </h6>
                        <p class="text-primary fw-bold mb-0" id="barang_harga_display" style="font-size: 1.1rem;">Rp 0
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase"
                            style="font-size: 0.7rem; letter-spacing: 1px;">Jumlah Pesanan</label>
                        <div class="d-flex align-items-center justify-content-center bg-white border rounded-pill p-1 mx-auto"
                            style="max-width: 200px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                            <button type="button" class="btn btn-light rounded-circle shadow-sm"
                                style="width: 45px; height: 45px; display:flex; align-items:center; justify-content:center;"
                                onclick="const j=$('#jumlah'); j.val(Math.max(1, parseInt(j.val())-1)).trigger('input');">
                                <i class="bi bi-dash-lg fw-bold"></i>
                            </button>
                            <input type="number"
                                class="form-control text-center border-0 fw-bold fs-4 px-0 bg-transparent" id="jumlah"
                                name="jumlah" min="1" value="1" style="width: 60px;">
                            <button type="button" class="btn btn-warning rounded-circle shadow-sm text-dark"
                                style="width: 45px; height: 45px; display:flex; align-items:center; justify-content:center;"
                                onclick="const j=$('#jumlah'); const m=parseInt(j.attr('max')); j.val(Math.min(m, parseInt(j.val())+1)).trigger('input');">
                                <i class="bi bi-plus-lg fw-bold"></i>
                            </button>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">Tersedia: <span
                                    id="barang_stok" class="fw-bold">0</span></span>
                        </div>
                    </div>

                    <div
                        class="p-3 bg-primary bg-opacity-10 rounded-4 d-flex justify-content-between align-items-center mb-4 border border-primary border-opacity-25">
                        <span class="fw-bold text-primary small">Subtotal</span>
                        <span class="fs-5 fw-bold text-primary" id="total_harga_display">Rp 0</span>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow-sm btn-buy"
                        style="font-size: 1.05rem;">
                        <i class="bi bi-cart-plus me-1"></i> Masukkan Keranjang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Riwayat -->
<div class="modal fade modal-bottom-sheet" id="modalDetailRiwayat" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-2 pt-4 px-4 bg-dark text-white rounded-top-4"
                style="border-radius: 24px 24px 0 0;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-receipt me-2"></i>Detail Transaksi</h5>
                <button type="button" class="btn-close btn-close-white bg-white bg-opacity-25 rounded-circle p-2"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-0 pb-4 pt-0">
                <div id="loading-detail" class="text-center py-5">
                    <div class="spinner-border text-warning" role="status"></div>
                </div>
                <div id="content-detail" style="display: none;">
                    <div class="px-4 py-3 bg-light border-bottom text-center">
                        <h6 class="fw-bold mb-1 text-dark" id="detail-tanggal">-</h6>
                        <span class="badge bg-secondary bg-opacity-25 text-dark rounded-pill" id="detail-info">-</span>
                    </div>
                    <div class="px-4 py-3">
                        <div id="detail-list" class="mb-3">
                            <!-- Items filled by JS -->
                        </div>
                        <div
                            class="p-3 bg-primary bg-opacity-10 rounded-4 d-flex justify-content-between align-items-center border border-primary border-opacity-25 mt-2">
                            <span class="fw-bold text-primary small">Total</span>
                            <span class="fw-bold text-primary fs-5" id="detail-total">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        let hargaSatuan = 0;

        $('.btn-add-cart').on('click', function () {
            const data = $(this).data();
            $('#barang_id').val(data.id);
            $('#barang_nama_display').text(data.nama);
            $('#barang_harga_display').text('Rp ' + data.harga.toLocaleString('id-ID'));
            $('#barang_stok').text(data.stok);
            $('#jumlah').val(1).attr('max', data.stok);
            hargaSatuan = data.harga;
            updateTotal();
            new bootstrap.Modal('#modalBeli').show();
        });

        $('#jumlah').on('input', function () {
            let v = parseInt($(this).val()) || 1;
            const m = parseInt($(this).attr('max'));
            if (v > m) v = m;
            if (v < 1) v = 1;
            $(this).val(v);
            updateTotal();
        });

        function updateTotal() {
            const j = parseInt($('#jumlah').val()) || 0;
            $('#total_harga_display').text('Rp ' + (hargaSatuan * j).toLocaleString('id-ID'));
        }

        $('#formTambahKeranjang').on('submit', function (e) {
            e.preventDefault();
            const btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Memproses...');

            $.ajax({
                url: '<?= base_url('kantin/add_to_cart') ?>',
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (res) {
                    btn.prop('disabled', false).html('<i class="bi bi-cart-plus me-1"></i> Masukkan Keranjang');
                    if (res.success) {
                        bootstrap.Modal.getInstance(document.getElementById('modalBeli')).hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false,
                            customClass: {
                                popup: 'rounded-4'
                            }
                        }).then(() => location.reload());
                    } else {
                        if (res.require_login) {
                            bootstrap.Modal.getInstance(document.getElementById('modalBeli')).hide();
                            Swal.fire({
                                icon: 'info',
                                title: 'Perhatian',
                                text: res.message,
                                showCancelButton: true,
                                confirmButtonText: 'Login Sekarang',
                                cancelButtonText: 'Nanti',
                                customClass: {
                                    popup: 'rounded-4'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '<?= base_url('auth') ?>';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: res.message,
                                customClass: {
                                    popup: 'rounded-4'
                                }
                            });
                        }
                    }
                },
                error: function () {
                    btn.prop('disabled', false).html('<i class="bi bi-cart-plus me-1"></i> Masukkan Keranjang');
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
                }
            });
        });

        $('.btn-detail-riwayat').on('click', function () {
            const tgl = $(this).data('tanggal');
            $('#loading-detail').show();
            $('#content-detail').hide();

            $.ajax({
                url: '<?= base_url('kantin/get_detail_riwayat') ?>',
                method: 'POST',
                data: { tanggal: tgl },
                dataType: 'json',
                success: function (res) {
                    $('#loading-detail').hide();
                    if (res.success && res.data.length > 0) {
                        let h = ''; let t = 0;
                        res.data.forEach(x => {
                            t += parseFloat(x.total_harga);
                            h += `<div class="d-flex justify-content-between align-items-center py-2 border-bottom border-light-subtle">
                                    <div class="me-3">
                                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">${x.nama_barang}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">${x.jumlah} x Rp ${parseFloat(x.harga_satuan).toLocaleString('id-ID')}</div>
                                    </div>
                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;">Rp ${parseFloat(x.total_harga).toLocaleString('id-ID')}</div>
                                  </div>`;
                        });
                        $('#detail-list').html(h);
                        $('#detail-total').text('Rp ' + t.toLocaleString('id-ID'));
                        $('#detail-tanggal').text(new Date(tgl).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }));
                        $('#detail-info').text(res.data.length + ' Item');
                        $('#content-detail').show();
                    }
                }
            });
        });
    });
</script>