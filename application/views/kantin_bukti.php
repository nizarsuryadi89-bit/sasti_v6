<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi - E-Kantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
        }
        .bukti-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border: 2px solid #3b82f6;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.2);
        }
        .header-bukti {
            text-align: center;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .barcode-container {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin: 20px 0;
        }
        .barcode-image {
            max-width: 100%;
            height: auto;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
        }
        .info-value {
            font-weight: 500;
            color: #212529;
            text-align: right;
        }
        .total-section {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border: 1px solid #fbbf24;
        }
        .footer-note {
            text-align: center;
            color: #6c757d;
            font-size: 0.875rem;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="bukti-container">
            <!-- Header -->
            <div class="header-bukti">
                <?php if (!empty($sekolah)): ?>
                    <h4 class="fw-bold mb-2"><?= htmlspecialchars($sekolah['sekolah'] ?? 'SMA Negeri 4 Tasikmalaya') ?></h4>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($sekolah['domisili'] ?? 'Tasikmalaya') ?></p>
                <?php else: ?>
                    <h4 class="fw-bold mb-2">E-Kantin</h4>
                    <p class="text-muted small mb-0">SMA Negeri 4 Tasikmalaya</p>
                <?php endif; ?>
                <h5 class="mt-3 mb-0 text-warning">
                    <i class="bi bi-receipt-cutoff me-2"></i>BUKTI TRANSAKSI
                </h5>
            </div>

            <!-- Info Transaksi -->
            <div class="mb-4">
                <div class="info-row">
                    <span class="info-label">Kode Transaksi:</span>
                    <span class="info-value fw-bold text-primary"><?= htmlspecialchars($transaksi->kode_transaksi) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal & Waktu:</span>
                    <span class="info-value"><?= date('d/m/Y H:i:s', strtotime($transaksi->created_at)) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama Siswa:</span>
                    <span class="info-value"><?= htmlspecialchars($siswa['nama']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">NIM:</span>
                    <span class="info-value"><?= htmlspecialchars($siswa['nim']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kelas:</span>
                    <span class="info-value"><?= htmlspecialchars($siswa['rombel_nama'] ?? '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Item:</span>
                    <span class="info-value"><?= count($transaksi_list) ?> jenis barang</span>
                </div>
            </div>

            <!-- Detail Barang -->
            <div class="mb-4">
                <h6 class="fw-bold mb-3">Detail Pembelian:</h6>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Nama Barang</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($transaksi_list as $item): ?>
                                        <tr>
                                            <td class="fw-bold text-muted"><?= $no++ ?></td>
                                            <td>
                                                <div class="fw-semibold"><?= htmlspecialchars($item->nama_barang) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($item->kode_barang) ?></small>
                                            </td>
                                            <td class="text-center"><?= $item->jumlah ?> pcs</td>
                                            <td class="text-end">Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></td>
                                            <td class="text-end fw-bold">Rp <?= number_format($item->total_harga, 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="total-section">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold fs-5">Total Pembayaran:</span>
                    <span class="fw-bold fs-4 text-white">Rp <?= number_format($total_transaksi, 0, ',', '.') ?></span>
                </div>
            </div>

            <!-- Barcode -->
            <div class="barcode-container">
                <p class="mb-2 fw-semibold">Kode Transaksi:</p>
                <div class="mb-3">
                    <img src="<?= base_url('kantin/barcode/' . urlencode($transaksi->kode_transaksi)) ?>" 
                         alt="Barcode" 
                         class="barcode-image">
                </div>
                <p class="mb-0 small text-muted"><?= htmlspecialchars($transaksi->kode_transaksi) ?></p>
            </div>

            <!-- Footer Note -->
            <div class="footer-note">
                <p class="mb-2">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Catatan:</strong> Tunjukkan barcode ini ke kasir kantin untuk mengambil barang yang sudah dibeli.
                </p>
                <p class="mb-0 small">
                    Terima kasih telah berbelanja di E-Kantin!
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="mt-4 text-center no-print">
                <button onclick="window.print()" class="btn btn-warning me-2">
                    <i class="bi bi-printer me-2"></i>Cetak Bukti
                </button>
                <a href="<?= base_url('kantin') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Kantin
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

