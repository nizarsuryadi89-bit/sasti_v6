<style>
    .pengguna-body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
    }

    .img-zoomable {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .img-zoomable:hover {
        transform: scale(1.15);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .header-section {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        border-radius: 0 0 12px 12px;
    }

    .nav-tabs {
        border-bottom: 2px solid #e2e8f0;
    }

    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #64748b;
        font-weight: 600;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover {
        border-bottom-color: #3b82f6;
        color: #3b82f6;
    }

    .nav-tabs .nav-link.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
        background: transparent;
    }

    .card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-warning {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
    }

    .table {
        border-radius: 8px;
        overflow: hidden;
    }

    .table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .table thead th {
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #e2e8f0;
    }

    .table tbody tr:hover {
        background-color: #f8fafc;
        transition: all 0.2s ease;
    }

    .badge {
        border-radius: 6px;
        padding: 0.35rem 0.65rem;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('kantin') ?>" class="btn btn-outline-primary bg-white shadow-sm fw-bold rounded-pill px-3 me-2">
        <i class="bi bi-shop me-1"></i> Lihat Kantin
    </a>
    <a href="#" class="btn btn-danger shadow-sm fw-bold rounded-pill px-3" id="btnLogout">
        <i class="bi bi-box-arrow-right me-1"></i> Keluar
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Kelola E-Kantin',
        'subtitle' => 'Manajemen stok, penjualan, pembelian, dan stok opname',
        'actions' => $header_actions
    ]);
    ?>

<div class="container mb-5">
    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="kantinTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="barang-tab" data-bs-toggle="tab" data-bs-target="#barang" type="button"
                role="tab">
                <i class="bi bi-box-seam me-2"></i>Kelola Barang
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="masuk-stok-tab" data-bs-toggle="tab" data-bs-target="#masuk-stok" type="button"
                role="tab">
                <i class="bi bi-box-arrow-in-down me-2"></i>Masuk Stok
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="penjualan-tab" data-bs-toggle="tab" data-bs-target="#penjualan" type="button"
                role="tab">
                <i class="bi bi-cart-check me-2"></i>Penjualan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pembelian-tab" data-bs-toggle="tab" data-bs-target="#pembelian" type="button"
                role="tab">
                <i class="bi bi-cart-plus me-2"></i>Pembelian
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="opname-tab" data-bs-toggle="tab" data-bs-target="#opname" type="button"
                role="tab">
                <i class="bi bi-clipboard-check me-2"></i>Stok Opname
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="kantinTabsContent">
        <!-- Tab 1: Kelola Barang -->
        <div class="tab-pane fade show active" id="barang" role="tabpanel">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Daftar Barang</h5>
                    <button class="btn btn-primary btn-sm" onclick="tambahBarang()">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Barang
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="tabelBarang">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($barang as $item): ?>
                                    <tr>
                                        <td>
                                            <?= $no++ ?>
                                        </td>
                                        <td>
                                            <?php
                                            $img_path = FCPATH . 'assets/kantin/' . $item->foto;
                                            if (!empty($item->foto) && file_exists($img_path) && $item->foto != 'default.jpg'): ?>
                                                <img src="<?= base_url('assets/kantin/' . htmlspecialchars($item->foto)) ?>"
                                                    alt="Foto" class="img-zoomable" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;"
                                                    onclick="previewImage('<?= base_url('assets/kantin/' . htmlspecialchars($item->foto)) ?>', '<?= htmlspecialchars($item->nama_barang) ?>')">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted fs-4"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><code><?= htmlspecialchars(isset($item->kode_barang) ? $item->kode_barang : '-') ?></code></td>
                                        <td>
                                            <?= htmlspecialchars(isset($item->nama_barang) ? $item->nama_barang : '') ?>
                                        </td>
                                        <td><span class="badge bg-secondary">
                                                <?= htmlspecialchars(isset($item->kategori) ? $item->kategori : '-') ?>
                                            </span>
                                        </td>
                                        <td>Rp
                                            <?= number_format($item->harga, 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge <?= $item->stok > 10 ? 'bg-success' : ($item->stok > 0 ? 'bg-warning' : 'bg-danger') ?>">
                                                <?= $item->stok ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge <?= $item->status == 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= ucfirst($item->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" onclick="editBarang(<?= $item->id ?>)"
                                                title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="hapusBarang(<?= $item->id ?>)"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Masuk Stok -->
        <div class="tab-pane fade" id="masuk-stok" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-in-down me-2"></i>Masuk Stok Barang</h5>
                </div>
                <div class="card-body">
                    <form id="formMasukStok">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select class="form-select" name="barang_id" id="masukStokBarang" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang as $item): ?>
                                        <?php if ($item->status == 'aktif'): ?>
                                            <option value="<?= $item->id ?>" data-stok="<?= $item->stok ?>">
                                                <?= htmlspecialchars(isset($item->nama_barang) ? $item->nama_barang : '') ?> (Stok:
                                                <?= $item->stok ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="jumlah" id="masukStokJumlah" min="1"
                                    required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea class="form-control" name="keterangan" id="masukStokKeterangan"
                                    rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-2"></i>Simpan Masuk Stok
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 3: Penjualan -->
        <div class="tab-pane fade" id="penjualan" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i>Riwayat Penjualan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Transaksi</th>
                                    <th>Barang</th>
                                    <th>Siswa</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($transaksi as $t): ?>
                                    <tr>
                                        <td>
                                            <?= $no++ ?>
                                        </td>
                                        <td><code><?= htmlspecialchars(isset($t->kode_transaksi) ? $t->kode_transaksi : '') ?></code></td>
                                        <td>
                                            <?= htmlspecialchars(isset($t->nama_barang) ? $t->nama_barang : '') ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(isset($t->nama_siswa) ? $t->nama_siswa : 'N/A') ?>
                                        </td>
                                        <td>
                                            <?= $t->jumlah ?>
                                        </td>
                                        <td>Rp
                                            <?= number_format($t->harga_satuan, 0, ',', '.') ?>
                                        </td>
                                        <td class="fw-bold text-primary">Rp
                                            <?= number_format($t->total_harga, 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <?= date('d M Y H:i', strtotime(isset($t->created_at) ? $t->created_at : 'now')) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: Pembelian -->
        <div class="tab-pane fade" id="pembelian" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-cart-plus me-2"></i>Pembelian Barang Baru</h5>
                    <small class="text-muted">Form ini untuk menambahkan barang baru ke dalam sistem</small>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-4" style="border-left: 4px solid #3b82f6;">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Info:</strong> Form ini akan menambahkan barang baru ke sistem dengan stok sesuai jumlah
                        yang diinput.
                    </div>
                    <form id="formPembelian">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_barang" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Barang</label>
                                <input type="text" class="form-control" name="kode_barang" placeholder="Opsional">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" name="kategori">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori_list as $kat): ?>
                                        <option value="<?= htmlspecialchars(isset($kat->kategori) ? $kat->kategori : '') ?>">
                                            <?= htmlspecialchars(isset($kat->kategori) ? $kat->kategori : '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="harga" min="0" required placeholder="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jumlah Stok Awal <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="jumlah" id="pembelianJumlah" min="1"
                                    required placeholder="0">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="deskripsi" rows="2"
                                    placeholder="Deskripsi barang (opsional)"></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Foto Produk (Opsional)</label>
                                <input type="file" class="form-control" name="foto" accept="image/*">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-2"></i>Simpan Pembelian & Tambah Barang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 5: Stok Opname -->
        <div class="tab-pane fade" id="opname" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Stok Opname</h5>
                </div>
                <div class="card-body">
                    <form id="formOpname">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select class="form-select" name="barang_id" id="opnameBarang" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang as $item): ?>
                                        <?php if ($item->status == 'aktif'): ?>
                                            <option value="<?= $item->id ?>" data-stok="<?= $item->stok ?>">
                                                <?= htmlspecialchars(isset($item->nama_barang) ? $item->nama_barang : '') ?> (Stok Sistem:
                                                <?= $item->stok ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Sistem</label>
                                <input type="number" class="form-control" id="opnameStokSistem" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Fisik <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="stok_fisik" id="opnameStokFisik" min="0"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Selisih</label>
                                <input type="number" class="form-control" id="opnameSelisih" readonly>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea class="form-control" name="keterangan" rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle me-2"></i>Simpan Opname
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Barang -->
<div class="modal fade" id="modalBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                <h5 class="modal-title" id="modalBarangTitle">Tambah Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formBarang">
                <div class="modal-body">
                    <input type="hidden" name="id" id="barangId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_barang" id="barangNama" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" name="kode_barang" id="barangKode">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori" id="barangKategori">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori_list as $kat): ?>
                                    <option value="<?= htmlspecialchars(isset($kat->kategori) ? $kat->kategori : '') ?>">
                                        <?= htmlspecialchars(isset($kat->kategori) ? $kat->kategori : '') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="harga" id="barangHarga" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="stok" id="barangStok" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="barangStatus">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="barangDeskripsi" rows="3"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Foto Produk (Opsional)</label>
                            <input type="file" class="form-control" name="foto" id="barangFoto" accept="image/*">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah/menambahkan gambar.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        // Form Tambah/Edit Barang
        $('#formBarang').on('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('kantin/simpan_barang') ?>',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                }
            });
        });

        // Form Masuk Stok
        $('#formMasukStok').on('submit', function (e) {
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: '<?= base_url('kantin/masuk_stok') ?>',
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            $('#formMasukStok')[0].reset();
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                }
            });
        });

        // Form Pembelian
        $('#formPembelian').on('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('kantin/simpan_pembelian') ?>',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            $('#formPembelian')[0].reset();
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                }
            });
        });

        // Form Opname
        $('#opnameBarang').on('change', function () {
            const stok = $(this).find(':selected').data('stok');
            $('#opnameStokSistem').val(stok || 0);
            $('#opnameStokFisik').val('');
            $('#opnameSelisih').val('');
        });

        $('#opnameStokFisik').on('input', function () {
            const stokSistem = parseInt($('#opnameStokSistem').val()) || 0;
            const stokFisik = parseInt($(this).val()) || 0;
            const selisih = stokFisik - stokSistem;
            $('#opnameSelisih').val(selisih);
        });

        $('#formOpname').on('submit', function (e) {
            e.preventDefault();
            const formData = $(this).serialize();
            const stokSistem = parseInt($('#opnameStokSistem').val()) || 0;

            $.ajax({
                url: '<?= base_url('kantin/simpan_opname') ?>',
                method: 'POST',
                data: formData + '&stok_sistem=' + stokSistem,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message + (response.selisih != 0 ? ' (Selisih: ' + response.selisih + ')' : ''),
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            $('#formOpname')[0].reset();
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                }
            });
        });
    });

    function tambahBarang() {
        $('#modalBarangTitle').text('Tambah Barang');
        $('#formBarang')[0].reset();
        $('#barangId').val('');
        $('#barangFoto').val('');
        $('#modalBarang').modal('show');
    }

    function editBarang(id) {
        $.ajax({
            url: '<?= base_url('kantin/get_barang') ?>',
            method: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    const barang = response.data;
                    $('#modalBarangTitle').text('Edit Barang');
                    $('#barangId').val(barang.id);
                    $('#barangNama').val(barang.nama_barang);
                    $('#barangKode').val(barang.kode_barang);
                    $('#barangKategori').val(barang.kategori);
                    $('#barangHarga').val(barang.harga);
                    $('#barangStok').val(barang.stok);
                    $('#barangStatus').val(barang.status);
                    $('#barangDeskripsi').val(barang.deskripsi);
                    $('#barangFoto').val('');
                    $('#modalBarang').modal('show');
                }
            }
        });
    }

    function hapusBarang(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Barang akan dihapus secara permanen',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('kantin/hapus_barang') ?>',
                    method: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message
                            });
                        }
                    }
                });
            }
        });
    }

    function previewImage(url, title) {
        Swal.fire({
            title: title,
            imageUrl: url,
            imageAlt: title,
            showConfirmButton: false,
            showCloseButton: true,
            backdrop: 'rgba(15, 23, 42, 0.75)',
            customClass: {
                image: 'img-fluid rounded-4 shadow'
            }
        });
    }
</script>