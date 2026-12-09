<?php $this->load->view('components/header', ['title' => $title, 'subtitle' => $subtitle]); ?>
<?php
$is_inventaris = ($sarpras_section === 'inventaris');
$can_add = $is_inventaris ? $can_create_asset : $can_manage_master;
$can_edit = $is_inventaris ? $can_update_asset : $can_manage_master;
?>
<div class="container-fluid">
    <!-- Navigasi Tab Sarpras -->
    <div class="p-card p-3 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($sarpras_menu as $key => $item): ?>
                <a href="<?= html_escape(base_url($item['url'])) ?>"
                   class="btn btn-sm rounded-pill px-3 <?= $key === $sarpras_section ? 'btn-primary fw-semibold' : 'btn-outline-secondary' ?>">
                    <?= html_escape($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if ($can_add): ?>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($sarpras_section === 'ruangan'): ?>
                    <a href="<?= base_url('live/qr_ruangan') ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                        <i class="bi bi-qr-code me-1"></i> Cetak QR Ruangan
                    </a>
                <?php endif; ?>
                <?php if ($is_inventaris): ?>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" onclick="openBulkAssetModal()">
                        <i class="bi bi-layers me-1"></i> Input Massal
                    </button>
                <?php endif; ?>
                <?php if (in_array($sarpras_section, ['kategori_barang', 'barang', 'inventaris'], true)): ?>
                    <form method="post" action="<?= base_url('sarpras/module/seed_school_assets') ?>" class="d-inline">
                        <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                        <input type="hidden" name="redirect_to" value="<?= html_escape('sarpras/' . $sarpras_section) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                            <i class="bi bi-magic me-1"></i> Lengkapi Data Barang &amp; Aset Sekolah
                        </button>
                    </form>
                <?php endif; ?>
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" onclick="openFormModal(null)">
                    <i class="bi bi-plus-lg me-1"></i> Tambah <?= html_escape($title) ?>
                </button>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> <?= html_escape($this->session->flashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= html_escape($this->session->flashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($is_inventaris): ?>
        <div id="sarpras-save-feedback" class="alert d-none" role="status" aria-live="polite"></div>
    <?php endif; ?>
    <?php if ($sarpras_section === 'barang' && empty($refs['barang_foto_tersedia'])): ?>
        <div class="alert alert-info py-2" role="status">
            <i class="bi bi-info-circle me-1"></i>
            Aktifkan foto barang dengan menerapkan migration
            <code>202612070001_sarpras_barang_foto.sql</code> pada database aplikasi.
        </div>
    <?php endif; ?>

    <!-- Filter & Pencarian -->
    <div class="p-card p-3 mb-3">
        <form method="get" action="<?= html_escape(base_url('sarpras/' . $sarpras_section)) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted mb-1">Cari Kata Kunci</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="<?= $is_inventaris ? 'Kode aset, nama barang, no. inventaris/seri...' : 'Kode / Nama...' ?>" value="<?= html_escape($filters['search'] ?? '') ?>">
            </div>

            <?php if ($sarpras_section === 'gedung'): ?>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Area</label>
                    <select name="area_id" class="form-select form-select-sm">
                        <option value="">Semua Area</option>
                        <?php foreach ($refs['area_list'] as $ar): ?>
                            <option value="<?= (int)$ar['id'] ?>" <?= ($filters['area_id'] ?? '') == $ar['id'] ? 'selected' : '' ?>><?= html_escape($ar['nama_area']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($sarpras_section === 'lantai'): ?>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Gedung</label>
                    <select name="gedung_id" class="form-select form-select-sm">
                        <option value="">Semua Gedung</option>
                        <?php foreach ($refs['gedung_list'] as $g): ?>
                            <option value="<?= (int)$g['id'] ?>" <?= ($filters['gedung_id'] ?? '') == $g['id'] ? 'selected' : '' ?>><?= html_escape($g['nama_gedung']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($sarpras_section === 'ruangan'): ?>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Gedung</label>
                    <select name="gedung_id" class="form-select form-select-sm">
                        <option value="">Semua Gedung</option>
                        <?php foreach ($refs['gedung_list'] as $g): ?>
                            <option value="<?= (int)$g['id'] ?>" <?= ($filters['gedung_id'] ?? '') == $g['id'] ? 'selected' : '' ?>><?= html_escape($g['nama_gedung']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($sarpras_section === 'barang'): ?>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Kategori</label>
                    <select name="kategori_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($refs['kategori_list'] as $kat): ?>
                            <option value="<?= (int)$kat['id'] ?>" <?= ($filters['kategori_id'] ?? '') == $kat['id'] ? 'selected' : '' ?>><?= html_escape($kat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($sarpras_section === 'inventaris'): ?>
                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted mb-1">Ruangan</label>
                    <select name="ruangan_id" class="form-select form-select-sm">
                        <option value="">Semua Ruangan</option>
                        <?php foreach ($refs['ruangan_list'] as $ru): ?>
                            <option value="<?= (int)$ru['id'] ?>" <?= ($filters['ruangan_id'] ?? '') == $ru['id'] ? 'selected' : '' ?>><?= html_escape($ru['nama_ruangan']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted mb-1">Kondisi</label>
                    <select name="kondisi" class="form-select form-select-sm">
                        <option value="">Semua Kondisi</option>
                        <?php foreach (Sarpras_model::KONDISI as $knd): ?>
                            <option value="<?= $knd ?>" <?= ($filters['kondisi'] ?? '') === $knd ? 'selected' : '' ?>><?= html_escape(str_replace('_', ' ', $knd)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted mb-1">Status Aset</label>
                    <select name="status_aset" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <?php foreach (Sarpras_model::STATUS_ASET as $sta): ?>
                            <option value="<?= $sta ?>" <?= ($filters['status_aset'] ?? '') === $sta ? 'selected' : '' ?>><?= $sta ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <?php if (!$is_inventaris): ?>
                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="AKTIF" <?= ($filters['status'] ?? '') === 'AKTIF' ? 'selected' : '' ?>>AKTIF</option>
                        <option value="NONAKTIF" <?= ($filters['status'] ?? '') === 'NONAKTIF' ? 'selected' : '' ?>>NONAKTIF</option>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary px-3"><i class="bi bi-search me-1"></i> Filter</button>
                <a href="<?= html_escape(base_url('sarpras/' . $sarpras_section)) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="p-card p-3" id="<?= $is_inventaris ? 'sarpras-listing' : 'sarpras-table-listing' ?>">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <?php if ($total_rows > 0): ?>
                <?php $range_start = (($page - 1) * $limit) + 1; $range_end = min($page * $limit, $total_rows); ?>
                <span class="small text-muted">
                    <i class="bi bi-box-seam me-1"></i>
                    Menampilkan aset <b><?= $range_start ?>–<?= $range_end ?></b> dari <b><?= (int) $total_rows ?></b>
                </span>
            <?php else: ?>
                <span class="small text-muted"><i class="bi bi-box-seam me-1"></i>Belum ada aset yang sesuai filter.</span>
            <?php endif; ?>
            <?php if ($is_inventaris): ?>
                <span class="small text-muted d-none d-md-inline">
                    Cari berdasarkan kode, nama barang, nomor inventaris, atau nomor seri.
                </span>
            <?php endif; ?>
        </div>
        <?php if ($is_inventaris): ?>
            <div class="small text-muted mb-2">
                <i class="bi bi-info-circle me-1"></i>
                Aksi: kunci inggris untuk ubah kondisi, panah untuk pindah ruangan, pensil untuk edit, dan tempat sampah untuk hapus.
            </div>
            <?php if ($can_edit): ?>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded p-2 mb-2 bg-light">
                    <div>
                        <strong id="selected-assets-count" class="small">0 aset dipilih</strong>
                        <div class="small text-muted">Pilihan berlaku pada halaman ini; satu baris menghapus seluruh jumlah asetnya.</div>
                    </div>
                    <form id="formDeleteSelectedAssets" method="post"
                          class="sarpras-delete-form"
                          action="<?= html_escape(base_url('sarpras/module/delete/inventaris/selected')) ?>"
                          onsubmit="return confirmSelectedInventoryDelete(this)">
                        <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                        <button type="submit" id="deleteSelectedAssetsButton" class="btn btn-sm btn-outline-danger" disabled>
                            <i class="bi bi-trash me-1"></i> Hapus Terpilih
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <?php if ($is_inventaris && $can_edit): ?>
                            <th class="text-center">
                                <input type="checkbox" class="form-check-input m-0" id="selectAllAssets" aria-label="Pilih semua aset di halaman ini" <?= empty($rows) ? 'disabled' : '' ?>>
                            </th>
                        <?php endif; ?>
                        <th>#</th>
                        <?php if ($sarpras_section === 'area'): ?>
                            <th>Kode Area</th><th>Nama Area</th><th>Sekolah</th><th class="text-center">Gedung</th><th>Status</th>
                        <?php elseif ($sarpras_section === 'gedung'): ?>
                            <th>Kode Gedung</th><th>Nama Gedung</th><th>Area</th><th class="text-center">Jml Lantai</th><th class="text-center">Ruangan</th><th>Status</th>
                        <?php elseif ($sarpras_section === 'lantai'): ?>
                            <th>Kode Lantai</th><th>Nama Lantai</th><th>Gedung</th><th class="text-center">No. Lantai</th><th class="text-center">Ruangan</th><th>Status</th>
                        <?php elseif ($sarpras_section === 'ruangan'): ?>
                            <th>Kode</th><th>Nama Ruangan</th><th>Gedung / Lantai</th><th>Jenis</th><th>Penanggung Jawab</th><th class="text-center">Aset</th><th>Status</th>
                        <?php elseif ($sarpras_section === 'kategori_barang'): ?>
                            <th>Kode Kategori</th><th>Nama Kategori</th><th class="text-center">Jml Barang</th><th class="text-center">Jml Aset</th><th>Status</th>
                        <?php elseif ($sarpras_section === 'barang'): ?>
                            <th>Kode Barang</th><th>Barang</th><th>Kategori</th><th>Merk / Tipe</th><th>Satuan</th><th class="text-center">Aset</th><th>Status</th>
                        <?php elseif ($sarpras_section === 'inventaris'): ?>
                            <th>Kode Aset</th><th>Barang</th><th class="text-center" title="Jumlah aset barang yang sama di ruangan tersebut">Jumlah di Ruang</th><th>Lokasi</th><th>Tahun</th><th>Kondisi</th><th>Status Aset</th>
                        <?php endif; ?>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                <?= $is_inventaris ? 'Tidak ada aset yang sesuai. Ubah filter atau gunakan Reset untuk melihat semua aset.' : 'Belum ada data ditemukan.' ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $idx => $r): ?>
                            <?php $no = (($page - 1) * $limit) + $idx + 1; ?>
                            <tr>
                                <?php if ($is_inventaris && $can_edit): ?>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input m-0 asset-select-checkbox"
                                               form="formDeleteSelectedAssets" name="asset_ids[]" value="<?= (int) $r['id'] ?>"
                                               aria-label="<?= html_escape('Pilih aset ' . ($r['nama_barang'] ?? $r['kode_aset'])) ?>">
                                    </td>
                                <?php endif; ?>
                                <td class="text-muted small"><?= $no ?></td>
                                <?php if ($sarpras_section === 'area'): ?>
                                    <td class="fw-semibold"><?= html_escape($r['kode_area']) ?></td>
                                    <td><?= html_escape($r['nama_area']) ?></td>
                                    <td><?= html_escape($r['nama_sekolah'] ?? '-') ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_gedung'] ?? 0) ?></td>
                                    <td><span class="badge <?= ($r['status'] ?? 'AKTIF') === 'AKTIF' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= html_escape($r['status'] ?? 'AKTIF') ?></span></td>
                                <?php elseif ($sarpras_section === 'gedung'): ?>
                                    <td class="fw-semibold"><?= html_escape($r['kode_gedung']) ?></td>
                                    <td><?= html_escape($r['nama_gedung']) ?></td>
                                    <td><?= html_escape($r['nama_area'] ?? '-') ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_lantai'] ?? 1) ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_ruangan'] ?? 0) ?></td>
                                    <td><span class="badge <?= ($r['status'] ?? 'AKTIF') === 'AKTIF' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= html_escape($r['status'] ?? 'AKTIF') ?></span></td>
                                <?php elseif ($sarpras_section === 'lantai'): ?>
                                    <td class="fw-semibold"><?= html_escape($r['kode_lantai']) ?></td>
                                    <td><?= html_escape($r['nama_lantai']) ?></td>
                                    <td><?= html_escape($r['nama_gedung'] ?? '-') ?></td>
                                    <td class="text-center"><?= (int) ($r['nomor_lantai'] ?? 1) ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_ruangan'] ?? 0) ?></td>
                                    <td><span class="badge <?= ($r['status'] ?? 'AKTIF') === 'AKTIF' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= html_escape($r['status'] ?? 'AKTIF') ?></span></td>
                                <?php elseif ($sarpras_section === 'ruangan'): ?>
                                    <td class="fw-semibold"><?= html_escape($r['kode_ruangan']) ?></td>
                                    <td><?= html_escape($r['nama_ruangan']) ?></td>
                                    <td><?= html_escape(($r['nama_gedung'] ?? '-') . ' • ' . ($r['nama_lantai'] ?? '-')) ?></td>
                                    <td><?= html_escape($r['jenis_ruangan'] ?? '-') ?></td>
                                    <td><?= html_escape($r['nama_penanggung_jawab'] ?? '-') ?></td>
                                    <td class="text-center"><a href="<?= base_url('sarpras/inventaris?ruangan_id=' . (int)$r['id']) ?>" class="badge bg-primary-subtle text-primary text-decoration-none"><?= (int) ($r['jumlah_aset'] ?? 0) ?></a></td>
                                    <td><span class="badge <?= ($r['status'] ?? 'AKTIF') === 'AKTIF' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= html_escape($r['status'] ?? 'AKTIF') ?></span></td>
                                <?php elseif ($sarpras_section === 'kategori_barang'): ?>
                                    <td class="fw-semibold"><?= html_escape($r['kode_kategori']) ?></td>
                                    <td><?= html_escape($r['nama_kategori']) ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_barang'] ?? 0) ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_aset'] ?? 0) ?></td>
                                    <td><span class="badge <?= ($r['status'] ?? 'AKTIF') === 'AKTIF' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= html_escape($r['status'] ?? 'AKTIF') ?></span></td>
                                <?php elseif ($sarpras_section === 'barang'): ?>
                                    <td class="fw-semibold"><?= html_escape($r['kode_barang']) ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php $foto_master = basename((string) ($r['foto'] ?? '')); ?>
                                            <div class="d-flex align-items-center justify-content-center rounded border bg-light text-muted flex-shrink-0 overflow-hidden"
                                                 role="img"
                                                 aria-label="<?= html_escape('Foto ' . $r['nama_barang']) ?>"
                                                 style="width:48px;height:44px">
                                                <?php if ($foto_master !== ''): ?>
                                                    <img src="<?= html_escape(base_url('assets/uploads/sarpras_barang/' . rawurlencode($foto_master))) ?>"
                                                         alt=""
                                                         class="w-100 h-100"
                                                         loading="lazy"
                                                         style="object-fit:cover"
                                                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                                    <span class="w-100 h-100 align-items-center justify-content-center" style="display:none" aria-hidden="true">
                                                        <i class="bi bi-image"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <i class="bi bi-image" aria-hidden="true"></i>
                                                <?php endif; ?>
                                            </div>
                                            <span class="fw-semibold"><?= html_escape($r['nama_barang']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= html_escape($r['nama_kategori'] ?? '-') ?></td>
                                    <td><?= html_escape(trim(($r['merk'] ?? '') . ' ' . ($r['tipe'] ?? '')) ?: '-') ?></td>
                                    <td><?= html_escape($r['satuan'] ?? 'Unit') ?></td>
                                    <td class="text-center"><?= (int) ($r['jumlah_aset'] ?? 0) ?></td>
                                    <td><span class="badge <?= ($r['status'] ?? 'AKTIF') === 'AKTIF' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= html_escape($r['status'] ?? 'AKTIF') ?></span></td>
                                <?php elseif ($sarpras_section === 'inventaris'): ?>
                                    <td>
                                        <div class="fw-semibold"><?= html_escape($r['kode_aset']) ?></div>
                                        <?php if (!empty($r['nomor_inventaris'])): ?>
                                            <div class="small text-muted">Inv: <?= html_escape($r['nomor_inventaris']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($r['nomor_seri'])): ?>
                                            <div class="small text-muted">Seri: <?= html_escape($r['nomor_seri']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php
                                            $foto_aset = basename((string) ($r['foto'] ?? ''));
                                            $foto_katalog = basename((string) ($r['foto_barang'] ?? ''));
                                            $foto_src = $foto_aset !== ''
                                                ? base_url('assets/uploads/sarpras_aset/' . rawurlencode($foto_aset))
                                                : ($foto_katalog !== '' ? base_url('assets/uploads/sarpras_barang/' . rawurlencode($foto_katalog)) : '');
                                            $foto_fallback_src = $foto_aset !== '' && $foto_katalog !== ''
                                                ? base_url('assets/uploads/sarpras_barang/' . rawurlencode($foto_katalog))
                                                : '';
                                            ?>
                                            <div class="d-flex align-items-center justify-content-center rounded border bg-light text-muted flex-shrink-0 overflow-hidden"
                                                 role="img"
                                                 aria-label="<?= html_escape('Foto ' . ($r['nama_barang'] ?? 'barang')) ?>"
                                                 style="width:48px;height:44px">
                                                <?php if ($foto_src !== ''): ?>
                                                    <img src="<?= html_escape($foto_src) ?>"
                                                         data-fallback-src="<?= html_escape($foto_fallback_src) ?>"
                                                         alt=""
                                                         class="w-100 h-100"
                                                         loading="lazy"
                                                         style="object-fit:cover"
                                                         onerror="if(this.dataset.fallbackSrc){this.src=this.dataset.fallbackSrc;this.dataset.fallbackSrc='';}else{this.style.display='none';this.nextElementSibling.style.display='flex'}">
                                                    <span class="w-100 h-100 align-items-center justify-content-center" style="display:none" aria-hidden="true">
                                                        <i class="bi bi-image"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <i class="bi bi-image" aria-hidden="true"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?= html_escape($r['nama_barang'] ?? '-') ?></div>
                                                <div class="small text-muted">
                                                    <?= html_escape($r['nama_kategori'] ?? '-') ?>
                                                    <?php $barang_meta = trim(($r['merk'] ?? '') . ' ' . ($r['tipe'] ?? '')); ?>
                                                    <?php if ($barang_meta !== ''): ?> · <?= html_escape($barang_meta) ?><?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($r['ruangan_id'])): ?>
                                            <span class="badge bg-primary-subtle text-primary" title="Jumlah aset barang yang sama di ruangan ini">
                                                <?= (int) ($r['jumlah_barang_di_ruangan'] ?? 0) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($r['nama_ruangan'])): ?>
                                            <div class="fw-medium"><?= html_escape($r['nama_ruangan']) ?></div>
                                            <div class="small text-muted">
                                                <i class="bi bi-building me-1"></i><?= html_escape($r['nama_gedung'] ?? 'Gedung belum ditentukan') ?>
                                                <?php if (!empty($r['nama_area'])): ?> · <?= html_escape($r['nama_area']) ?><?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                <i class="bi bi-geo-alt me-1"></i>Belum ditempatkan
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= html_escape($r['tahun_perolehan'] ?? '-') ?></td>
                                    <td>
                                        <?php
                                        $knd = $r['kondisi'] ?? 'BAIK';
                                        $kcls = in_array($knd, ['SANGAT_BAIK', 'BAIK']) ? 'bg-success-subtle text-success' : (in_array($knd, ['PERLU_PERAWATAN', 'RUSAK_RINGAN']) ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger');
                                        ?>
                                        <span class="badge <?= $kcls ?>"><?= html_escape(str_replace('_', ' ', $knd)) ?></span>
                                    </td>
                                    <?php
                                    $status_aset = $r['status_aset'] ?? 'AKTIF';
                                    $status_class = $status_aset === 'AKTIF'
                                        ? 'bg-success-subtle text-success'
                                        : (in_array($status_aset, ['DIPINJAM', 'DIPERBAIKI'], true)
                                            ? 'bg-warning-subtle text-warning-emphasis'
                                            : (in_array($status_aset, ['HILANG'], true)
                                                ? 'bg-danger-subtle text-danger'
                                                : 'bg-secondary-subtle text-secondary'));
                                    ?>
                                    <td><span class="badge <?= $status_class ?>"><?= html_escape(str_replace('_', ' ', $status_aset)) ?></span></td>
                                <?php endif; ?>
                                <td class="text-end text-nowrap">
                                    <?php $row_json = htmlspecialchars(json_encode($r), ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if ($is_inventaris && $can_update_condition): ?>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick='openConditionModal(<?= $row_json ?>)' title="Ubah kondisi" aria-label="Ubah kondisi aset"><i class="bi bi-wrench"></i></button>
                                    <?php endif; ?>
                                    <?php if ($is_inventaris && $can_move_asset): ?>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick='openMoveModal(<?= $row_json ?>)' title="Pindah ruangan" aria-label="Pindah ruangan aset"><i class="bi bi-arrow-left-right"></i></button>
                                    <?php endif; ?>
                                    <?php if ($can_edit): ?>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick='openFormModal(<?= $row_json ?>)' title="Edit data aset" aria-label="Edit data aset"><i class="bi bi-pencil"></i></button>
                                        <form method="post" action="<?= html_escape(base_url('sarpras/module/delete/' . $sarpras_section . '/' . (int)$r['id'])) ?>"
                                              class="d-inline<?= $is_inventaris ? ' sarpras-delete-form' : '' ?>"
                                              <?php if ($is_inventaris): ?>
                                                  data-asset-label="<?= html_escape($r['nama_barang'] ?? $r['kode_aset']) ?>"
                                                  onsubmit="return confirmSingleInventoryDelete(this)"
                                              <?php else: ?>
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                              <?php endif; ?>>
                                            <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus aset" aria-label="Hapus aset"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
            <nav class="mt-3">
                <ul class="pagination pagination-sm justify-content-end mb-0">
                    <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                        <?php $qs = array_merge($filters, ['page' => $p]); ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= html_escape(base_url('sarpras/' . $sarpras_section) . '?' . http_build_query($qs)) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah / Edit -->
<div class="modal fade" id="modalSarprasForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formSarprasMain" method="post" enctype="multipart/form-data" action="<?= html_escape(base_url('sarpras/module/save/' . $sarpras_section)) ?>">
                <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                <input type="hidden" name="id" id="frmId" value="">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="frmTitle">Tambah <?= html_escape($title) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if ($is_inventaris): ?>
                        <div id="sarpras-form-feedback" class="alert d-none mb-3" role="alert" aria-live="assertive"></div>
                    <?php endif; ?>
                    <?php if ($sarpras_section === 'area'): ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Sekolah</label>
                            <select name="sekolah_id" id="f_sekolah_id" class="form-select" required>
                                <?php foreach ($refs['sekolah_list'] as $s): ?>
                                    <option value="<?= (int)$s['id'] ?>"><?= html_escape($s['sekolah']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Kode Area</label><input type="text" name="kode_area" id="f_kode_area" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Nama Area</label><input type="text" name="nama_area" id="f_nama_area" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" id="f_keterangan" class="form-control" rows="2"></textarea></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Status</label><select name="status" id="f_status" class="form-select"><option value="AKTIF">AKTIF</option><option value="NONAKTIF">NONAKTIF</option></select></div>

                    <?php elseif ($sarpras_section === 'gedung'): ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Area</label>
                            <select name="area_id" id="f_area_id" class="form-select" required>
                                <?php foreach ($refs['area_list'] as $ar): ?>
                                    <option value="<?= (int)$ar['id'] ?>"><?= html_escape($ar['nama_area']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Kode Gedung</label><input type="text" name="kode_gedung" id="f_kode_gedung" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Nama Gedung</label><input type="text" name="nama_gedung" id="f_nama_gedung" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Jumlah Lantai</label><input type="number" name="jumlah_lantai" id="f_jumlah_lantai" class="form-control" min="1" value="1"></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" id="f_keterangan" class="form-control" rows="2"></textarea></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Status</label><select name="status" id="f_status" class="form-select"><option value="AKTIF">AKTIF</option><option value="NONAKTIF">NONAKTIF</option></select></div>

                    <?php elseif ($sarpras_section === 'lantai'): ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Gedung</label>
                            <select name="gedung_id" id="f_gedung_id" class="form-select" required>
                                <?php foreach ($refs['gedung_list'] as $g): ?>
                                    <option value="<?= (int)$g['id'] ?>"><?= html_escape($g['nama_gedung']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Kode Lantai</label><input type="text" name="kode_lantai" id="f_kode_lantai" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Nama Lantai</label><input type="text" name="nama_lantai" id="f_nama_lantai" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Nomor Lantai</label><input type="number" name="nomor_lantai" id="f_nomor_lantai" class="form-control" min="1" value="1"></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Status</label><select name="status" id="f_status" class="form-select"><option value="AKTIF">AKTIF</option><option value="NONAKTIF">NONAKTIF</option></select></div>

                    <?php elseif ($sarpras_section === 'ruangan'): ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Gedung / Lantai</label>
                            <select name="lantai_id" id="f_lantai_id" class="form-select" required>
                                <?php foreach ($refs['lantai_list'] as $ln): ?>
                                    <option value="<?= (int)$ln['id'] ?>"><?= html_escape(($ln['nama_gedung'] ?? '') . ' - ' . $ln['nama_lantai']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-5"><label class="form-label small fw-semibold">Kode Ruangan</label><input type="text" name="kode_ruangan" id="f_kode_ruangan" class="form-control" required></div>
                            <div class="col-7"><label class="form-label small fw-semibold">Nama Ruangan</label><input type="text" name="nama_ruangan" id="f_nama_ruangan" class="form-control" required></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6"><label class="form-label small fw-semibold">Jenis Ruangan</label><input type="text" name="jenis_ruangan" id="f_jenis_ruangan" class="form-control" value="KELAS"></div>
                            <div class="col-6"><label class="form-label small fw-semibold">Kapasitas</label><input type="number" name="kapasitas" id="f_kapasitas" class="form-control" min="0" value="36"></div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Penanggung Jawab</label>
                            <select name="penanggung_jawab_id" id="f_penanggung_jawab_id" class="form-select">
                                <option value="">-- Opsional --</option>
                                <?php foreach ($refs['guru_list'] as $gu): ?>
                                    <option value="<?= (int)$gu['guru_id'] ?>"><?= html_escape($gu['guru_namalengkap']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6"><label class="form-label small fw-semibold">Kode Peta 3D (opsional)</label><input type="text" name="svg_id" id="f_svg_id" class="form-control"></div>
                            <div class="col-6"><label class="form-label small fw-semibold">Status</label><select name="status" id="f_status" class="form-select"><option value="AKTIF">AKTIF</option><option value="NONAKTIF">NONAKTIF</option></select></div>
                        </div>

                    <?php elseif ($sarpras_section === 'kategori_barang'): ?>
                        <div class="mb-2"><label class="form-label small fw-semibold">Kode Kategori</label><input type="text" name="kode_kategori" id="f_kode_kategori" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Nama Kategori</label><input type="text" name="nama_kategori" id="f_nama_kategori" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" id="f_keterangan" class="form-control" rows="2"></textarea></div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Status</label><select name="status" id="f_status" class="form-select"><option value="AKTIF">AKTIF</option><option value="NONAKTIF">NONAKTIF</option></select></div>

                    <?php elseif ($sarpras_section === 'barang'): ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Kategori Barang</label>
                            <select name="kategori_id" id="f_kategori_id" class="form-select" required>
                                <?php foreach ($refs['kategori_list'] as $kat): ?>
                                    <option value="<?= (int)$kat['id'] ?>"><?= html_escape($kat['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-5"><label class="form-label small fw-semibold">Kode Barang</label><input type="text" name="kode_barang" id="f_kode_barang" class="form-control" required></div>
                            <div class="col-7"><label class="form-label small fw-semibold">Nama Barang</label><input type="text" name="nama_barang" id="f_nama_barang" class="form-control" required></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-4"><label class="form-label small fw-semibold">Merk</label><input type="text" name="merk" id="f_merk" class="form-control"></div>
                            <div class="col-4"><label class="form-label small fw-semibold">Tipe</label><input type="text" name="tipe" id="f_tipe" class="form-control"></div>
                            <div class="col-4"><label class="form-label small fw-semibold">Satuan</label><input type="text" name="satuan" id="f_satuan" class="form-control" value="Unit"></div>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Spesifikasi</label><textarea name="spesifikasi" id="f_spesifikasi" class="form-control" rows="2"></textarea></div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold" for="f_foto">Foto Barang</label>
                            <input type="file" name="foto" id="f_foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, atau WEBP; maksimal 4 MB. Foto ini menjadi gambar bawaan inventaris.</div>
                            <div class="mt-2 rounded border bg-light p-2 text-center">
                                <div id="f_barang_foto_empty" class="text-muted small py-3">
                                    <i class="bi bi-image me-1"></i>Belum ada foto barang
                                </div>
                                <img id="f_barang_foto_preview" src="" alt="" class="rounded"
                                     style="display:none;max-width:100%;max-height:160px;object-fit:contain">
                            </div>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Status</label><select name="status" id="f_status" class="form-select"><option value="AKTIF">AKTIF</option><option value="NONAKTIF">NONAKTIF</option></select></div>

                    <?php elseif ($sarpras_section === 'inventaris'): ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Foto Barang</label>
                            <div class="rounded border bg-light p-2 text-center">
                                <div id="f_foto_empty" class="text-muted small py-3">
                                    <i class="bi bi-image me-1"></i>Foto belum tersedia
                                </div>
                                <img id="f_foto_preview" src="" alt="" class="rounded"
                                     style="display:none;max-width:100%;max-height:180px;object-fit:contain">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Master Barang</label>
                            <select name="barang_id" id="f_barang_id" class="form-select" required>
                                <?php foreach ($refs['barang_list'] as $b): ?>
                                    <option value="<?= (int)$b['id'] ?>" data-photo="<?= html_escape($b['foto'] ?? '') ?>"><?= html_escape($b['nama_barang'] . ($b['merk'] ? ' (' . $b['merk'] . ')' : '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Ruangan Penempatan</label>
                            <select name="ruangan_id" id="f_ruangan_id" class="form-select">
                                <option value="">-- Belum Ditempatkan --</option>
                                <?php foreach ($refs['ruangan_list'] as $ru): ?>
                                    <option value="<?= (int)$ru['id'] ?>"><?= html_escape($ru['nama_ruangan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6"><label class="form-label small fw-semibold">Kode Aset</label><input type="text" name="kode_aset" id="f_kode_aset" class="form-control" required></div>
                            <div class="col-6"><label class="form-label small fw-semibold">No. Inventaris</label><input type="text" name="nomor_inventaris" id="f_nomor_inventaris" class="form-control"></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-4"><label class="form-label small fw-semibold">Tahun</label><input type="number" name="tahun_perolehan" id="f_tahun_perolehan" class="form-control" value="<?= date('Y') ?>"></div>
                            <div class="col-4"><label class="form-label small fw-semibold">Jumlah</label><input type="number" name="jumlah" id="f_jumlah" class="form-control" min="1" max="4294967295" step="1" value="1" required></div>
                            <div class="col-4"><label class="form-label small fw-semibold">Sumber Dana</label><input type="text" name="sumber_dana" id="f_sumber_dana" class="form-control" placeholder="BOS/APBD"></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Kondisi</label>
                                <select name="kondisi" id="f_kondisi" class="form-select">
                                    <?php foreach (Sarpras_model::KONDISI as $knd): ?>
                                        <option value="<?= $knd ?>"><?= $knd ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Status Aset</label>
                                <select name="status_aset" id="f_status_aset" class="form-select">
                                    <?php foreach (Sarpras_model::STATUS_ASET as $sta): ?>
                                        <option value="<?= $sta ?>"><?= $sta ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2"><label class="form-label small fw-semibold">Catatan</label><textarea name="catatan" id="f_catatan" class="form-control" rows="2"></textarea></div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($is_inventaris): ?>
<?php if ($can_add): ?>
<!-- Modal Input Inventaris Massal -->
<div class="modal fade" id="modalSarprasBulk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="formSarprasBulk" method="post" action="<?= html_escape(base_url('sarpras/module/save/inventaris')) ?>">
                <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                <input type="hidden" name="action_mode" value="bulk">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Input Inventaris ke Banyak Ruangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="sarpras-bulk-feedback" class="alert d-none mb-3" role="alert" aria-live="assertive"></div>
                    <div class="alert alert-info py-2 small">
                        Jumlah berlaku <strong>untuk setiap ruangan</strong>. Jika barang, kondisi, dan status yang sama sudah tercatat, jumlahnya akan ditambahkan.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" for="bulkBarangId">Master Barang</label>
                            <select name="barang_id" id="bulkBarangId" class="form-select" required>
                                <?php foreach ($refs['barang_list'] as $b): ?>
                                    <option value="<?= (int)$b['id'] ?>"><?= html_escape($b['nama_barang'] . ($b['merk'] ? ' (' . $b['merk'] . ')' : '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold" for="bulkQuantity">Jumlah per ruangan</label>
                            <input type="number" name="jumlah" id="bulkQuantity" class="form-control" min="1" max="4294967295" step="1" value="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold" for="bulkCondition">Kondisi</label>
                            <select name="kondisi" id="bulkCondition" class="form-select" required>
                                <?php foreach (Sarpras_model::KONDISI as $knd): ?>
                                    <option value="<?= $knd ?>" <?= $knd === 'BAIK' ? 'selected' : '' ?>><?= html_escape(str_replace('_', ' ', $knd)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <label class="form-label small fw-semibold mb-0">Pilih ruangan</label>
                                <span class="small text-muted" id="bulkRoomSelectionSummary">0 ruangan dipilih · 0 unit total</span>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <input type="search" id="bulkRoomSearch" class="form-control form-control-sm" style="max-width:320px" placeholder="Cari kode atau nama ruangan">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="bulkSelectAllRooms">Pilih semua</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="bulkClearRooms">Kosongkan</button>
                            </div>
                            <div class="border rounded p-2" style="max-height:260px;overflow:auto" id="bulkRoomList">
                                <?php if (empty($refs['ruangan_aktif_list'])): ?>
                                    <div class="small text-muted p-2">Belum ada ruangan aktif.</div>
                                <?php else: ?>
                                    <?php foreach ($refs['ruangan_aktif_list'] as $ru): ?>
                                        <label class="bulk-room-option form-check d-flex align-items-center gap-2 px-2 py-1 rounded" style="cursor:pointer">
                                            <input class="form-check-input mt-0 bulk-room-checkbox" type="checkbox" name="ruangan_ids[]" value="<?= (int)$ru['id'] ?>">
                                            <span class="small"><?= html_escape($ru['kode_ruangan'] . ' — ' . $ru['nama_ruangan']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold" for="bulkStatus">Status Aset</label>
                            <select name="status_aset" id="bulkStatus" class="form-select" required>
                                <?php foreach (['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG'] as $sta): ?>
                                    <option value="<?= $sta ?>" <?= $sta === 'AKTIF' ? 'selected' : '' ?>><?= $sta ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Simpan ke Ruangan Terpilih</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Ubah Kondisi Aset -->
<div class="modal fade" id="modalSarprasCondition" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="post" action="<?= html_escape(base_url('sarpras/module/save/inventaris')) ?>">
                <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                <input type="hidden" name="action_mode" value="condition">
                <input type="hidden" name="id" id="condAsetId" value="">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ubah Kondisi Aset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 small text-muted" id="condAsetLabel"></div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kondisi Baru</label>
                        <select name="kondisi" id="condVal" class="form-select">
                            <?php foreach (Sarpras_model::KONDISI as $knd): ?>
                                <option value="<?= $knd ?>"><?= $knd ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Catatan Pemeriksaan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Perlu servis rutin..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-warning px-3">Simpan Kondisi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Mutasi Ruangan Aset -->
<div class="modal fade" id="modalSarprasMove" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="post" action="<?= html_escape(base_url('sarpras/module/save/inventaris')) ?>">
                <input type="hidden" name="sarpras_token" value="<?= html_escape($form_token) ?>">
                <input type="hidden" name="action_mode" value="move">
                <input type="hidden" name="id" id="moveAsetId" value="">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Mutasi / Pindah Ruangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 small text-muted" id="moveAsetLabel"></div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Ruangan Tujuan</label>
                        <select name="ruangan_tujuan_id" id="moveRuanganTujuan" class="form-select" required>
                            <?php foreach ($refs['ruangan_list'] as $ru): ?>
                                <option value="<?= (int)$ru['id'] ?>"><?= html_escape($ru['nama_ruangan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Alasan Mutasi</label>
                        <textarea name="alasan" class="form-control" rows="2" placeholder="Contoh: Pemindahan ke Lab Komputer..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-info text-white px-3">Pindahkan Aset</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
<?php if ($sarpras_section === 'barang'): ?>
const masterPhotoBaseUrl = <?= json_encode(base_url('assets/uploads/sarpras_barang/')) ?>;
let savedMasterPhoto = '';
function showMasterPhoto(photo) {
    const preview = document.getElementById('f_barang_foto_preview');
    const emptyState = document.getElementById('f_barang_foto_empty');
    preview.onload = null;
    preview.onerror = null;
    preview.removeAttribute('src');
    if (!photo) {
        preview.style.display = 'none';
        emptyState.style.display = 'block';
        return;
    }

    preview.onload = function() {
        preview.style.display = 'inline-block';
        emptyState.style.display = 'none';
    };
    preview.onerror = function() {
        preview.style.display = 'none';
        emptyState.style.display = 'block';
    };
    preview.src = masterPhotoBaseUrl + encodeURIComponent(photo);
}

document.getElementById('f_foto').addEventListener('change', function() {
    const file = this.files && this.files[0];
    if (!file) {
        showMasterPhoto(savedMasterPhoto);
        return;
    }

    const reader = new FileReader();
    reader.onload = function(event) {
        const preview = document.getElementById('f_barang_foto_preview');
        preview.onload = null;
        preview.onerror = function() {
            preview.style.display = 'none';
            document.getElementById('f_barang_foto_empty').style.display = 'block';
        };
        preview.src = event.target.result;
        preview.style.display = 'inline-block';
        document.getElementById('f_barang_foto_empty').style.display = 'none';
    };
    reader.onerror = function() {
        showMasterPhoto(savedMasterPhoto);
    };
    reader.readAsDataURL(file);
});
<?php endif; ?>

<?php if ($is_inventaris): ?>
const inventoryFormFeedback = document.getElementById('sarpras-form-feedback');
const inventoryPageFeedback = document.getElementById('sarpras-save-feedback');
const inventoryBulkFeedback = document.getElementById('sarpras-bulk-feedback');

function setInventoryFormFeedback(message, type, feedback = inventoryFormFeedback) {
    feedback.textContent = message;
    feedback.className = 'alert alert-' + type + ' mb-3';
}

function setInventoryPageFeedback(message, type) {
    inventoryPageFeedback.textContent = message;
    inventoryPageFeedback.className = 'alert alert-' + type;
}

async function refreshInventoryListing() {
    const response = await fetch(window.location.href, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
    });
    if (!response.ok) {
        throw new Error('Daftar inventaris tidak dapat diperbarui.');
    }

    const html = await response.text();
    const nextDocument = new DOMParser().parseFromString(html, 'text/html');
    const nextListing = nextDocument.getElementById('sarpras-listing');
    const currentListing = document.getElementById('sarpras-listing');
    if (!nextListing || !currentListing) {
        throw new Error('Bagian daftar inventaris tidak ditemukan pada respons server.');
    }
    currentListing.replaceWith(nextListing);
}

async function submitInventoryForm(form, modalId, feedback) {
    if (form.dataset.saving === '1') return;
    if (form.id === 'formSarprasBulk' && !bulkRoomCheckboxes.some(checkbox => checkbox.checked)) {
        setInventoryFormFeedback('Pilih minimal satu ruangan.', 'danger', feedback);
        return;
    }

    const saveButton = form.querySelector('button[type="submit"]');
    const idleLabel = saveButton.textContent;
    form.dataset.saving = '1';
    saveButton.disabled = true;
    saveButton.textContent = 'Menyimpan...';
    feedback.classList.add('d-none');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const responseText = await response.text();
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (parseError) {
            throw new Error('Respons penyimpanan tidak dapat dibaca. Periksa log aplikasi.');
        }
        if (!response.ok || !result || result.success !== true) {
            throw new Error(result && result.message ? result.message : 'Data inventaris gagal disimpan.');
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById(modalId)).hide();
        try {
            await refreshInventoryListing();
            setInventoryPageFeedback(result.message, 'success');
        } catch (refreshError) {
            setInventoryPageFeedback(result.message + ' Daftar belum dapat diperbarui otomatis; muat ulang halaman untuk melihat perubahan.', 'warning');
        }
    } catch (error) {
        setInventoryFormFeedback(error.message || 'Data inventaris gagal disimpan. Coba kembali.', 'danger', feedback);
    } finally {
        form.dataset.saving = '';
        saveButton.disabled = false;
        saveButton.textContent = idleLabel;
    }
}

const inventoryForm = document.getElementById('formSarprasMain');
if (inventoryForm) {
    inventoryForm.addEventListener('submit', function(event) {
        event.preventDefault();
        submitInventoryForm(inventoryForm, 'modalSarprasForm', inventoryFormFeedback);
    });
}

const inventoryBulkForm = document.getElementById('formSarprasBulk');
if (inventoryBulkForm) {
    inventoryBulkForm.addEventListener('submit', function(event) {
        event.preventDefault();
        submitInventoryForm(inventoryBulkForm, 'modalSarprasBulk', inventoryBulkFeedback);
    });
}

const bulkRoomCheckboxes = Array.from(document.querySelectorAll('.bulk-room-checkbox'));
const bulkRoomSummary = document.getElementById('bulkRoomSelectionSummary');
const bulkRoomSearch = document.getElementById('bulkRoomSearch');
const bulkQuantityInput = document.getElementById('bulkQuantity');

function updateBulkRoomSummary() {
    if (!bulkRoomSummary || !bulkQuantityInput) return;
    const selectedCount = bulkRoomCheckboxes.filter(checkbox => checkbox.checked).length;
    const quantity = Math.max(0, parseInt(bulkQuantityInput.value, 10) || 0);
    bulkRoomSummary.textContent = selectedCount + ' ruangan dipilih · ' + (selectedCount * quantity).toLocaleString('id-ID') + ' unit total';
}

if (bulkRoomCheckboxes.length) {
    bulkRoomCheckboxes.forEach(checkbox => checkbox.addEventListener('change', updateBulkRoomSummary));
}
if (bulkQuantityInput) {
    bulkQuantityInput.addEventListener('input', updateBulkRoomSummary);
}
if (bulkRoomSearch) {
    bulkRoomSearch.addEventListener('input', function() {
        const query = this.value.trim().toLocaleLowerCase();
        document.querySelectorAll('.bulk-room-option').forEach(option => {
            option.hidden = !option.textContent.toLocaleLowerCase().includes(query);
        });
    });
}
const bulkSelectAllRooms = document.getElementById('bulkSelectAllRooms');
if (bulkSelectAllRooms) {
    bulkSelectAllRooms.addEventListener('click', function() {
        bulkRoomCheckboxes.forEach(checkbox => { checkbox.checked = true; });
        updateBulkRoomSummary();
    });
}
const bulkClearRooms = document.getElementById('bulkClearRooms');
if (bulkClearRooms) {
    bulkClearRooms.addEventListener('click', function() {
        bulkRoomCheckboxes.forEach(checkbox => { checkbox.checked = false; });
        updateBulkRoomSummary();
    });
}

function updateSelectedInventoryControls() {
    const checkboxes = Array.from(document.querySelectorAll('.asset-select-checkbox'));
    const selectedCount = checkboxes.filter(checkbox => checkbox.checked).length;
    const countLabel = document.getElementById('selected-assets-count');
    const deleteButton = document.getElementById('deleteSelectedAssetsButton');
    const selectAll = document.getElementById('selectAllAssets');

    if (countLabel) {
        countLabel.textContent = selectedCount + ' aset dipilih';
    }
    if (deleteButton) {
        deleteButton.disabled = selectedCount === 0;
    }
    if (selectAll) {
        selectAll.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
        selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
    }
}

function confirmSelectedInventoryDelete(form) {
    const selectedCount = document.querySelectorAll('.asset-select-checkbox:checked').length;
    if (selectedCount === 0 || !window.confirm(
        'Hapus ' + selectedCount + ' baris aset terpilih beserta seluruh jumlah pada setiap baris? Aset yang memiliki riwayat tidak dapat dihapus.'
    )) {
        return false;
    }
    form.dataset.confirmed = '1';
    return true;
}

function confirmSingleInventoryDelete(form) {
    if (!window.confirm(
        'Hapus aset ' + (form.dataset.assetLabel || 'terpilih') + ' beserta seluruh jumlahnya? Aset yang memiliki riwayat tidak dapat dihapus.'
    )) {
        return false;
    }
    form.dataset.confirmed = '1';
    return true;
}

document.addEventListener('change', function(event) {
    if (event.target.matches('.asset-select-checkbox')) {
        updateSelectedInventoryControls();
    } else if (event.target.id === 'selectAllAssets') {
        document.querySelectorAll('.asset-select-checkbox').forEach(checkbox => {
            checkbox.checked = event.target.checked;
        });
        updateSelectedInventoryControls();
    }
});

updateSelectedInventoryControls();

document.addEventListener('submit', async function(event) {
    const form = event.target;
    if (!form.matches('.sarpras-delete-form')) return;
    if (event.defaultPrevented) return;
    event.preventDefault();
    if (form.dataset.deleting === '1') return;

    const isBulkDelete = form.id === 'formDeleteSelectedAssets';
    const selectedCount = document.querySelectorAll('.asset-select-checkbox:checked').length;
    if (isBulkDelete && selectedCount === 0) {
        setInventoryPageFeedback('Pilih minimal satu aset untuk dihapus.', 'danger');
        return;
    }
    if (form.dataset.confirmed !== '1') {
        const confirmation = isBulkDelete
            ? 'Hapus ' + selectedCount + ' baris aset terpilih beserta seluruh jumlah pada setiap baris? Aset yang memiliki riwayat tidak dapat dihapus.'
            : 'Hapus aset ' + (form.dataset.assetLabel || 'terpilih') + ' beserta seluruh jumlahnya? Aset yang memiliki riwayat tidak dapat dihapus.';
        if (!window.confirm(confirmation)) return;
    }
    form.dataset.confirmed = '';

    const button = form.querySelector('button[type="submit"]');
    const originalContent = button.innerHTML;
    form.dataset.deleting = '1';
    button.disabled = true;
    if (isBulkDelete) button.textContent = 'Menghapus...';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const responseText = await response.text();
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (parseError) {
            throw new Error('Respons penghapusan tidak dapat dibaca. Muat ulang halaman dan coba kembali.');
        }
        if (!response.ok || !result || result.success !== true) {
            throw new Error(result && result.message ? result.message : 'Aset gagal dihapus.');
        }

        try {
            await refreshInventoryListing();
            setInventoryPageFeedback(result.message, 'success');
        } catch (refreshError) {
            setInventoryPageFeedback(result.message + ' Daftar belum dapat diperbarui otomatis; muat ulang halaman untuk melihat perubahan.', 'warning');
        }
    } catch (error) {
        setInventoryPageFeedback(error.message || 'Aset gagal dihapus. Coba kembali.', 'danger');
    } finally {
        form.dataset.deleting = '';
        button.disabled = false;
        button.innerHTML = originalContent;
        updateSelectedInventoryControls();
    }
});

const inventoryAssetPhotoBaseUrl = <?= json_encode(base_url('assets/uploads/sarpras_aset/')) ?>;
const inventoryMasterPhotoBaseUrl = <?= json_encode(base_url('assets/uploads/sarpras_barang/')) ?>;
let currentInventoryAssetPhoto = '';
function showInventoryPhoto(assetPhoto, catalogPhoto, itemName) {
    const preview = document.getElementById('f_foto_preview');
    const emptyState = document.getElementById('f_foto_empty');
    const photoSources = [];
    if (assetPhoto) {
        photoSources.push(inventoryAssetPhotoBaseUrl + encodeURIComponent(assetPhoto));
    }
    if (catalogPhoto) {
        photoSources.push(inventoryMasterPhotoBaseUrl + encodeURIComponent(catalogPhoto));
    }

    preview.onload = null;
    preview.onerror = null;
    preview.removeAttribute('src');
    preview.alt = 'Foto ' + (itemName || 'barang');
    if (photoSources.length === 0) {
        preview.style.display = 'none';
        emptyState.style.display = 'block';
        return;
    }

    let sourceIndex = 0;
    const loadNextPhoto = function() {
        if (sourceIndex >= photoSources.length) {
            preview.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }
        preview.src = photoSources[sourceIndex++];
    };
    preview.onload = function() {
        preview.style.display = 'inline-block';
        emptyState.style.display = 'none';
    };
    preview.onerror = loadNextPhoto;
    loadNextPhoto();
}

const inventoryBarangSelect = document.getElementById('f_barang_id');
if (inventoryBarangSelect) {
    inventoryBarangSelect.addEventListener('change', function() {
        const selected = this.selectedOptions[0];
        showInventoryPhoto(
            currentInventoryAssetPhoto,
            selected ? selected.dataset.photo : '',
            selected ? selected.textContent.trim() : ''
        );
    });
}
<?php endif; ?>

function openBulkAssetModal() {
    const form = document.getElementById('formSarprasBulk');
    if (!form) return;
    form.reset();
    bulkRoomCheckboxes.forEach(checkbox => { checkbox.checked = false; });
    document.getElementById('bulkRoomSearch').value = '';
    document.getElementById('bulkQuantity').value = '1';
    document.getElementById('bulkCondition').value = 'BAIK';
    document.getElementById('bulkStatus').value = 'AKTIF';
    inventoryBulkFeedback.classList.add('d-none');
    inventoryBulkFeedback.textContent = '';
    document.querySelectorAll('.bulk-room-option').forEach(option => { option.hidden = false; });
    updateBulkRoomSummary();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSarprasBulk')).show();
}

function openFormModal(row) {
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSarprasForm'));
    <?php if ($is_inventaris): ?>
    inventoryFormFeedback.classList.add('d-none');
    inventoryFormFeedback.textContent = '';
    <?php endif; ?>
    document.getElementById('frmId').value = row ? (row.id || '') : '';
    document.getElementById('frmTitle').textContent = (row ? 'Edit ' : 'Tambah ') + <?= json_encode($title) ?>;

    const fields = [
        'sekolah_id','area_id','gedung_id','lantai_id','ruangan_id','kategori_id','barang_id',
        'kode_area','nama_area','kode_gedung','nama_gedung','jumlah_lantai',
        'kode_lantai','nama_lantai','nomor_lantai',
        'kode_ruangan','nama_ruangan','jenis_ruangan','kapasitas','penanggung_jawab_id','svg_id',
        'kode_kategori','nama_kategori',
        'kode_barang','nama_barang','merk','tipe','satuan','spesifikasi',
        'kode_aset','nomor_inventaris','tahun_perolehan','jumlah','sumber_dana','kondisi','status_aset','catatan',
        'keterangan','status'
    ];
    fields.forEach(f => {
        const el = document.getElementById('f_' + f);
        if (!el) return;
        if (row && row[f] !== undefined && row[f] !== null) {
            el.value = row[f];
        } else if (el.tagName === 'SELECT') {
            el.selectedIndex = 0;
        } else if (f === 'tahun_perolehan') {
            el.value = new Date().getFullYear();
        } else if (f === 'jumlah' || f === 'jumlah_lantai' || f === 'nomor_lantai') {
            el.value = 1;
        } else if (f === 'satuan') {
            el.value = 'Unit';
        } else if (f === 'jenis_ruangan') {
            el.value = 'KELAS';
        } else if (f === 'kapasitas') {
            el.value = 36;
        } else {
            el.value = '';
        }
    });
    <?php if ($sarpras_section === 'barang'): ?>
    savedMasterPhoto = row && row.foto ? row.foto : '';
    document.getElementById('f_foto').value = '';
    showMasterPhoto(savedMasterPhoto);
    <?php endif; ?>
    <?php if ($is_inventaris): ?>
    currentInventoryAssetPhoto = row && row.foto ? row.foto : '';
    const selectedBarang = document.getElementById('f_barang_id').selectedOptions[0];
    showInventoryPhoto(
        currentInventoryAssetPhoto,
        row && row.foto_barang ? row.foto_barang : (selectedBarang ? selectedBarang.dataset.photo : ''),
        row && row.nama_barang ? row.nama_barang : (selectedBarang ? selectedBarang.textContent.trim() : '')
    );
    <?php endif; ?>
    modal.show();
}

function openConditionModal(row) {
    document.getElementById('condAsetId').value = row.id;
    document.getElementById('condAsetLabel').textContent = (row.kode_aset || '') + ' - ' + (row.nama_barang || '');
    document.getElementById('condVal').value = row.kondisi || 'BAIK';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSarprasCondition')).show();
}

function openMoveModal(row) {
    document.getElementById('moveAsetId').value = row.id;
    document.getElementById('moveAsetLabel').textContent = (row.kode_aset || '') + ' - ' + (row.nama_barang || '') + ' (Saat ini: ' + (row.nama_ruangan || 'Belum ditempatkan') + ')';
    if (row.ruangan_id) {
        document.getElementById('moveRuanganTujuan').value = row.ruangan_id;
    }
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSarprasMove')).show();
}

document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('add') === '1') {
        openFormModal(null);
        const rid = params.get('ruangan_id');
        const rEl = document.getElementById('f_ruangan_id');
        if (rid && rEl) {
            rEl.value = rid;
        }
    }
});
</script>
