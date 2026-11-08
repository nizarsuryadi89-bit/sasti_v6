<style>
    :root {
        --k-orange: #f59e0b;
        --k-orange-dark: #d97706;
    }

    .kantin-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
        overflow: hidden;
    }

    .kantin-header-mini {
        background: linear-gradient(135deg, var(--k-orange) 0%, var(--k-orange-dark) 100%);
        border-radius: 24px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 25px -10px rgba(245, 158, 11, 0.3);
    }

    .cart-item-card {
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem;
        transition: 0.2s;
    }

    .cart-item-card:last-child {
        border-bottom: none;
    }

    .cart-item-card:hover {
        background: #f8fafc;
    }

    .qty-control {
        display: flex;
        align-items: center;
        background: #f1f5f9;
        border-radius: 12px;
        padding: 4px;
        width: fit-content;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--k-orange);
        font-weight: bold;
        transition: 0.2s;
    }

    .qty-btn:hover {
        background: var(--k-orange);
        color: white;
    }

    .qty-input-premium {
        width: 45px;
        border: none;
        background: transparent;
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .btn-checkout-premium {
        background: var(--k-orange);
        color: white;
        border: none;
        border-radius: 16px;
        padding: 1rem;
        font-weight: 800;
        width: 100%;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    }

    .btn-checkout-premium:hover:not(:disabled) {
        background: var(--k-orange-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-checkout-premium:disabled {
        background: #e2e8f0;
        color: #94a3b8;
        box-shadow: none;
    }

    @media (max-width: 768px) {
        .kantin-body {
            padding: 1rem;
        }

        .qty-control {
            width: 100%;
            justify-content: space-between;
            margin-top: 1rem;
        }
    }
</style>

<div class="kantin-body">
    <!-- Header -->
    <div class="kantin-header-mini">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-cart-check-fill me-2"></i>Keranjang Belanja</h3>
                <p class="mb-0 opacity-75 small text-uppercase fw-bold" style="letter-spacing: 1px;">Review & Konfirmasi
                    Pesanan</p>
            </div>
            <a href="<?= base_url('kantin') ?>"
                class="btn btn-white bg-white text-warning rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Lagi
            </a>
        </div>
    </div>

    <?php if (!empty($cart)): ?>
        <div class="row g-4">
            <!-- Item List -->
            <div class="col-lg-8">
                <div class="p-card">
                    <div class="p-3 bg-light border-bottom">
                        <h6 class="fw-bold mb-0">Item dalam Keranjang (<?= count($cart) ?>)</h6>
                    </div>
                    <div>
                        <?php foreach ($cart as $index => $item): ?>
                            <div class="cart-item-card" id="cart-item-<?= $index ?>">
                                <div class="row align-items-center">
                                    <div class="col-md-5 mb-3 mb-md-0">
                                        <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($item['nama_barang']) ?></h6>
                                        <div class="d-flex gap-2">
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary small rounded-pill">ID:
                                                <?= htmlspecialchars($item['kode_barang']) ?></span>
                                            <span class="badge bg-success bg-opacity-10 text-success small rounded-pill">Stok:
                                                <?= $item['stok'] ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 mb-md-0">
                                        <label class="small text-muted mb-2 d-none d-md-block">Kuantitas</label>
                                        <div class="qty-control">
                                            <button class="qty-btn"
                                                onclick="const i=$('#qty-<?= $index ?>'); i.val(Math.max(1, parseInt(i.val())-1)).trigger('change');">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" class="qty-input-premium qty-input" id="qty-<?= $index ?>"
                                                value="<?= $item['jumlah'] ?>" min="1" max="<?= $item['stok'] ?>"
                                                data-index="<?= $index ?>" data-barang-id="<?= $item['barang_id'] ?>" readonly>
                                            <button class="qty-btn"
                                                onclick="const i=$('#qty-<?= $index ?>'); const m=parseInt(i.attr('max')); i.val(Math.min(m, parseInt(i.val())+1)).trigger('change');">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <label class="small text-muted mb-1 d-none d-md-block">Subtotal</label>
                                        <div class="fw-bold text-dark fs-5" id="subtotal-<?= $index ?>">
                                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                        </div>
                                        <small class="text-muted">@ Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button class="btn btn-link text-danger p-0 btn-remove-item" data-index="<?= $index ?>"
                                            title="Hapus">
                                            <i class="bi bi-trash fs-5"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-4">
                <div class="p-card p-4 sticky-top" style="top: 2rem;">
                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Barang</span>
                            <span class="fw-bold" id="total-items"><?= count($cart) ?> Item</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold" id="total-cart">Rp <?= number_format($total_cart, 0, ',', '.') ?></span>
                        </div>
                        <hr class="my-3 opacity-10">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-5">Total Bayar</span>
                            <span class="fw-bold fs-3 text-primary" id="total-payment">Rp
                                <?= number_format($total_cart, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <div class="p-3 rounded-4 bg-light mb-4 border-start border-4 border-info">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-wallet2 fs-4 me-3 text-info"></i>
                            <div>
                                <p class="small text-muted mb-0">Sisa Saldo Anda</p>
                                <h6 class="fw-bold mb-0">Rp <?= number_format($saldo, 0, ',', '.') ?></h6>
                            </div>
                        </div>
                    </div>

                    <?php if ($saldo >= $total_cart): ?>
                        <button class="btn btn-checkout-premium btn-checkout py-3">
                            <i class="bi bi-shield-check me-2"></i> Konfirmasi Pembayaran
                        </button>
                    <?php else: ?>
                        <div class="alert alert-danger border-0 rounded-4 mb-3">
                            <small><i class="bi bi-exclamation-triangle-fill me-2"></i>Saldo tidak mencukupi untuk pesanan
                                ini.</small>
                        </div>
                        <a href="<?= base_url('emoney') ?>" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">
                            <i class="bi bi-cash-stack me-2"></i> Top Up Sekarang
                        </a>
                    <?php endif; ?>

                    <p class="text-center small text-muted mt-3 mb-0">
                        <i class="bi bi-lock-fill me-1"></i> Transaksi Aman & Terenkripsi
                    </p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="p-card text-center py-5">
            <img src="<?= base_url('assets/img/illustrations/empty-cart.svg') ?>" class="mb-4"
                style="width: 200px; opacity: 0.5;"
                onerror="this.src='https://cdn-icons-png.flaticon.com/512/11329/11329060.png'">
            <h4 class="fw-bold">Yah, Keranjangnya Kosong!</h4>
            <p class="text-muted mb-4">Silakan pilih menu lezat di kantin sebelum checkout.</p>
            <a href="<?= base_url('kantin') ?>" class="btn btn-warning rounded-pill px-5 py-3 fw-bold shadow-sm">
                Cari Makanan Enak
            </a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        // Update jumlah item
        $('.qty-input').on('change', function () {
            const index = $(this).data('index');
            const jumlah = parseInt($(this).val()) || 1;
            const max = parseInt($(this).attr('max')) || 1;

            if (jumlah > max) { $(this).val(max); return; }
            if (jumlah <= 0) { $(this).val(1); return; }

            $.ajax({
                url: '<?= base_url('kantin/update_cart') ?>',
                method: 'POST',
                data: { index: index, jumlah: jumlah },
                dataType: 'json',
                success: function (res) {
                    if (res.success) {
                        $('#subtotal-' + index).text('Rp ' + res.subtotal.toLocaleString('id-ID'));
                        $('#total-cart, #total-payment').text('Rp ' + res.total_cart.toLocaleString('id-ID'));
                        $('#total-items').text(res.cart_count + ' Item');

                        if (res.total_cart > <?= $saldo ?>) location.reload();
                    } else {
                        location.reload();
                    }
                }
            });
        });

        // Hapus item
        $('.btn-remove-item').on('click', function () {
            const index = $(this).data('index');
            Swal.fire({
                title: 'Hapus Item?',
                text: 'Barang ini akan dikeluarkan dari keranjang.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4', confirmButton: 'rounded-pill px-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('kantin/remove_from_cart') ?>',
                        method: 'POST',
                        data: { index: index },
                        dataType: 'json',
                        success: function (res) {
                            if (res.success) location.reload();
                        }
                    });
                }
            });
        });

        // Checkout
        $('.btn-checkout').on('click', function () {
            Swal.fire({
                title: 'Konfirmasi Bayar',
                text: 'Pastikan pesanan Anda sudah benar. Saldo akan otomatis terpotong.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                confirmButtonText: 'Ya, Bayar Sekarang',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Memproses Pembayaran...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    $.ajax({
                        url: '<?= base_url('kantin/checkout') ?>',
                        method: 'POST',
                        dataType: 'json',
                        success: function (res) {
                            if (res.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Pembayaran Berhasil!',
                                    text: 'Terima kasih telah berbelanja di E-Kantin.',
                                    confirmButtonText: 'Lihat Struk',
                                    customClass: { popup: 'rounded-4' }
                                }).then(() => {
                                    window.location.href = '<?= base_url('kantin/bukti?kode=') ?>' + res.kode_transaksi;
                                });
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal!', text: res.message });
                            }
                        }
                    });
                }
            });
        });
    });
</script>