<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Inventaris Sarpras</h3>
            <div class="text-muted">Perubahan tersimpan pada data yang digunakan Live 3D.</div>
        </div>
        <a href="<?= base_url('live?mode=sarana') ?>" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-boxes me-1"></i> Kembali ke Live
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= html_escape($this->session->flashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= html_escape($this->session->flashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($can_edit): ?>
        <div class="d-flex justify-content-end gap-2 mb-3">
            <button type="button" class="btn btn-primary rounded-pill px-4" onclick="openNewAssetModal()"><i class="bi bi-plus-lg me-1"></i>Tambah Aset</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#masterItemModal"><i class="bi bi-box-seam me-1"></i>Master Barang</button>
        </div>

        <div class="modal fade" id="assetModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header">
                        <div><h5 class="modal-title fw-bold" id="assetFormTitle">Tambah Aset</h5><div class="small text-muted">Isi data barang untuk ruangan ini.</div></div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form method="post" action="<?= base_url('sarpras/save_live_asset') ?>" id="liveAssetForm" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="assetId" value="">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label class="form-label small fw-semibold">Nama Barang</label>
                                    <select name="barang_id" id="assetBarang" class="form-select select2-enhanced" data-placeholder="Pilih barang" required>
                                        <option value="">Pilih barang</option>
                                        <?php foreach ($items as $item): ?><option value="<?= (int)$item['id'] ?>"><?= html_escape($item['nama_barang']) ?><?= !empty($item['merk']) ? ' — ' . html_escape($item['merk']) : '' ?></option><?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small fw-semibold">Jumlah Unit</label>
                                    <input type="number" name="jumlah" id="assetQuantity" class="form-control" min="1" max="1000" value="1" required>
                                    <div class="form-text">Jumlah barang sejenis di ruangan ini.</div>
                                </div>
                                <?php if (!empty($selected_room)): ?>
                                    <input type="hidden" name="ruangan_id" id="assetRoom" value="<?= (int)$selected_room['id'] ?>">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Ruangan</label>
                                        <div class="form-control bg-light d-flex align-items-center" style="min-height:38px"><i class="bi bi-geo-alt-fill text-primary me-2"></i><?= html_escape($selected_room['nama_ruangan']) ?> · <?= html_escape($selected_room['kode_ruangan']) ?></div>
                                    </div>
                                <?php else: ?>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Ruangan</label>
                                        <select name="ruangan_id" id="assetRoom" class="form-select select2-enhanced" data-placeholder="Pilih ruangan" required>
                                            <option value="">Pilih ruangan</option>
                                            <?php foreach ($rooms as $room): ?><option value="<?= (int)$room['id'] ?>"><?= html_escape($room['nama_ruangan']) ?> · <?= html_escape($room['kode_ruangan']) ?></option><?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-12 col-md-4"><label class="form-label small fw-semibold">Kode Aset</label><input name="kode_aset" id="assetCode" class="form-control" maxlength="75" placeholder="Otomatis jika kosong"></div>
                                <div class="col-6 col-md-4"><label class="form-label small fw-semibold">Nomor Inventaris</label><input name="nomor_inventaris" id="assetInventoryNo" class="form-control" maxlength="100"></div>
                                <div class="col-6 col-md-4"><label class="form-label small fw-semibold">Nomor Seri</label><input name="nomor_seri" id="assetSerial" class="form-control" maxlength="150"></div>
                                <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Tahun Perolehan</label><input type="number" name="tahun_perolehan" id="assetYear" class="form-control" min="1950" max="2100" placeholder="2026"></div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label small fw-semibold">Kondisi</label>
                                    <select name="kondisi" id="assetCondition" class="form-select select2-enhanced" required><?php foreach (['SANGAT_BAIK', 'BAIK', 'PERLU_PERAWATAN', 'RUSAK_RINGAN', 'RUSAK_BERAT', 'TIDAK_DIGUNAKAN'] as $condition): ?><option value="<?= $condition ?>"><?= str_replace('_', ' ', $condition) ?></option><?php endforeach; ?></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label small fw-semibold">Status</label>
                                    <select name="status_aset" id="assetStatus" class="form-select select2-enhanced" required><?php foreach (['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG'] as $status): ?><option value="<?= $status ?>"><?= $status ?></option><?php endforeach; ?></select>
                                </div>
                                <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Sumber Dana</label><input name="sumber_dana" id="assetSource" class="form-control" maxlength="150"></div>
                                <div class="col-12"><label class="form-label small fw-semibold">Catatan</label><textarea name="keterangan" id="assetNotes" class="form-control" rows="2" maxlength="1000"></textarea></div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Foto Barang</label>
                                    <input type="file" name="foto" id="assetPhoto" class="form-control" accept="image/jpeg,image/png,image/webp">
                                    <div class="form-text">JPG, PNG, atau WEBP. Maksimal 4 MB. Kosongkan jika foto tidak diubah.</div>
                                    <img id="assetPhotoPreview" class="mt-2 rounded border" alt="Pratinjau foto barang" style="display:none;width:110px;height:80px;object-fit:cover">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" id="cancelAssetEdit" onclick="resetAssetForm()" hidden>Batal Edit</button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan Aset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="masterItemModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form method="post" action="<?= base_url('sarpras/save_live_item') ?>">
                        <div class="modal-header"><div><h5 class="modal-title fw-bold">Tambah Master Barang</h5><div class="small text-muted">Jenis barang baru akan tersedia saat mengisi aset.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                        <div class="modal-body row g-3">
                            <div class="col-12"><label class="form-label small fw-semibold">Nama Barang</label><input name="nama_barang" class="form-control" maxlength="150" required></div>
                            <div class="col-12"><label class="form-label small fw-semibold">Kategori</label><select name="kategori_id" class="form-select select2-enhanced" data-placeholder="Pilih kategori" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>"><?= html_escape($category['nama_kategori']) ?></option><?php endforeach; ?></select></div>
                            <div class="col-12"><label class="form-label small fw-semibold">Kode Barang</label><input name="kode_barang" class="form-control" maxlength="50" required></div>
                            <div class="col-6"><label class="form-label small fw-semibold">Merek</label><input name="merk" class="form-control" maxlength="100"></div>
                            <div class="col-6"><label class="form-label small fw-semibold">Tipe</label><input name="tipe" class="form-control" maxlength="100"></div>
                            <div class="col-6"><label class="form-label small fw-semibold">Satuan</label><input name="satuan" class="form-control" maxlength="50" value="Unit"></div>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Master</button></div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-lg-4">
            <div class="row g-3 align-items-end mb-3">
                <div class="col-12 col-xl-4"><h5 class="fw-bold mb-1">Daftar Aset</h5><div class="small text-muted"><?= count($assets) ?> aset ditemukan</div></div>
                <form method="get" action="<?= base_url('sarpras/manage_live') ?>" class="col-12 col-xl-8 row g-2 align-items-end asset-filters">
                    <div class="col-12 col-md-5"><label class="form-label small fw-semibold mb-1">Cari</label><input name="q" value="<?= html_escape($filters['q']) ?>" class="form-control" placeholder="Nama, kode, atau nomor inventaris"></div>
                    <div class="col-12 col-md-4"><label class="form-label small fw-semibold mb-1">Ruangan</label><select name="ruangan_id" class="form-select select2-enhanced" data-placeholder="Semua Ruangan">
                        <option value="">Semua Ruangan</option>
                        <?php foreach ($rooms as $room): ?><option value="<?= (int)$room['id'] ?>" <?= $filters['ruangan_id'] === (int)$room['id'] ? 'selected' : '' ?>><?= html_escape($room['nama_ruangan']) ?></option><?php endforeach; ?>
                    </select></div>
                    <div class="col-12 col-md-2"><label class="form-label small fw-semibold mb-1">Kondisi</label><select name="kondisi" class="form-select select2-enhanced" data-placeholder="Semua Kondisi">
                        <option value="">Semua Kondisi</option>
                        <?php foreach (['SANGAT_BAIK', 'BAIK', 'PERLU_PERAWATAN', 'RUSAK_RINGAN', 'RUSAK_BERAT', 'TIDAK_DIGUNAKAN'] as $condition): ?><option value="<?= $condition ?>" <?= $filters['kondisi'] === $condition ? 'selected' : '' ?>><?= str_replace('_', ' ', $condition) ?></option><?php endforeach; ?>
                    </select></div>
                    <div class="col-12 col-md-1 d-grid"><button class="btn btn-primary" title="Terapkan filter"><i class="bi bi-search"></i></button></div>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Kode Aset</th><th>Barang</th><th>Ruangan</th><th>Jumlah</th><th>Kondisi</th><th>Status</th><th>Tahun</th><?php if ($can_edit): ?><th class="text-end">Aksi</th><?php endif; ?></tr></thead>
                    <tbody>
                        <?php foreach ($assets as $asset): ?>
                            <tr>
                                <td class="fw-semibold"><?= html_escape($asset['kode_aset']) ?>
                                    <div class="small text-muted"><?= html_escape($asset['nomor_inventaris'] ?? '') ?></div>
                                    <?php if (count($asset['kode_aset_list'] ?? []) > 1): ?>
                                        <details class="small fw-normal mt-1"><summary class="text-primary">Rincian <?= count($asset['kode_aset_list']) ?> unit</summary><ul class="mb-0 ps-3"><?php foreach ($asset['kode_aset_list'] as $asset_code): ?><li><?= html_escape($asset_code) ?></li><?php endforeach; ?></ul></details>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($asset['foto'])): ?><img src="<?= base_url('assets/uploads/sarpras_aset/' . rawurlencode($asset['foto'])) ?>" alt="Foto <?= html_escape($asset['nama_barang']) ?>" class="rounded border" style="width:42px;height:42px;object-fit:cover"><?php endif; ?>
                                        <div><?= html_escape($asset['nama_barang']) ?><div class="small text-muted"><?= html_escape(trim(($asset['merk'] ?? '') . ' ' . ($asset['tipe'] ?? ''))) ?></div></div>
                                    </div>
                                </td>
                                <td><?= html_escape($asset['nama_ruangan'] ?? 'Belum ditempatkan') ?></td>
                                <td><?= (int)($asset['jumlah'] ?? 1) ?> unit</td>
                                <td><?= html_escape(str_replace('_', ' ', $asset['kondisi'])) ?></td>
                                <td><?= html_escape($asset['status_aset']) ?></td>
                                <td><?= html_escape($asset['tahun_perolehan'] ?? '-') ?></td>
                                <?php if ($can_edit): ?>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editLiveAsset(<?= html_escape(json_encode($asset, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)) ?>)" title="Edit / pindahkan"><i class="bi bi-pencil"></i></button>
                                        <form method="post" action="<?= base_url('sarpras/archive_live_asset/' . (int)$asset['id']) ?>" class="d-inline" onsubmit="return confirm('Arsipkan aset ini? Aset tidak akan tampil lagi di Live.');"><input type="hidden" name="ruangan_id" value="<?= (int)$filters['ruangan_id'] ?>"><button class="btn btn-sm btn-outline-danger" title="Arsipkan"><i class="bi bi-archive"></i></button></form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($assets)): ?><tr><td colspan="<?= $can_edit ? 8 : 7 ?>" class="text-center py-4 text-muted">Tidak ada aset yang cocok dengan filter.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #dee2e6;
        border-radius: .375rem;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: .75rem;
        padding-right: 2rem;
        color: #212529;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: .35rem; }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .2);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.select2) {
        jQuery('.select2-enhanced').each(function () {
            const $select = jQuery(this);
            $select.select2({
                width: '100%',
                dropdownParent: $select.closest('.modal').length ? $select.closest('.modal') : jQuery(document.body),
                placeholder: $select.data('placeholder') || 'Pilih opsi',
                allowClear: !$select.prop('required'),
                language: { noResults: function () { return 'Data tidak ditemukan'; } }
            });
        });
    }
});

function editLiveAsset(asset) {
    document.getElementById('assetFormTitle').textContent = 'Edit Data Aset';
    document.getElementById('assetId').value = asset.id || '';
    document.getElementById('assetQuantity').value = asset.jumlah || 1;
    jQuery('#assetBarang').val(asset.barang_id || '').trigger('change');
    if (jQuery('#assetRoom').is('select')) {
        jQuery('#assetRoom').val(asset.ruangan_id || '').trigger('change');
    }
    document.getElementById('assetCode').value = asset.kode_aset || '';
    document.getElementById('assetInventoryNo').value = asset.nomor_inventaris || '';
    document.getElementById('assetSerial').value = asset.nomor_seri || '';
    document.getElementById('assetYear').value = asset.tahun_perolehan || '';
    jQuery('#assetCondition').val(asset.kondisi || 'BAIK').trigger('change');
    jQuery('#assetStatus').val(asset.status_aset || 'AKTIF').trigger('change');
    document.getElementById('assetSource').value = asset.sumber_dana || '';
    document.getElementById('assetNotes').value = asset.keterangan || '';
    showAssetPhoto(asset.foto ? '<?= base_url('assets/uploads/sarpras_aset/') ?>' + encodeURIComponent(asset.foto) : '');
    document.getElementById('cancelAssetEdit').hidden = false;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('assetModal')).show();
}
function openNewAssetModal() {
    resetAssetForm();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('assetModal')).show();
}
function resetAssetForm() {
    document.getElementById('liveAssetForm').reset();
    jQuery('#assetBarang, #assetCondition, #assetStatus').trigger('change');
    if (jQuery('#assetRoom').is('select')) jQuery('#assetRoom').trigger('change');
    document.getElementById('assetId').value = '';
    document.getElementById('assetQuantity').value = '1';
    document.getElementById('assetPhoto').value = '';
    showAssetPhoto('');
    document.getElementById('assetFormTitle').textContent = 'Tambah Aset';
    document.getElementById('cancelAssetEdit').hidden = true;
}
function showAssetPhoto(src) {
    const preview = document.getElementById('assetPhotoPreview');
    if (!preview) return;
    preview.src = src || '';
    preview.style.display = src ? 'block' : 'none';
}
document.getElementById('assetPhoto')?.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (file) showAssetPhoto(URL.createObjectURL(file));
});
</script>

