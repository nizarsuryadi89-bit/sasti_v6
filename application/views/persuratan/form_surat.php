<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container-fluid py-4">
    <!-- Breadcrumb & Title -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('persuratan') ?>" class="text-decoration-none">Persuratan</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= ($mode === 'edit') ? 'Edit Surat' : 'Buat Surat Baru' ?></li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="bi <?= ($mode === 'edit') ? 'bi-pencil-square text-warning' : 'bi-plus-circle-fill text-primary' ?> me-2"></i>
                <?= ($mode === 'edit') ? 'Edit Surat Keluar' : 'Form Pembuatan Surat Resmi' ?>
            </h3>
        </div>

        <div>
            <a href="<?= base_url('persuratan') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Arsip
            </a>
        </div>
    </div>

    <!-- FORM CARD -->
    <form action="<?= ($mode === 'edit') ? base_url('persuratan/update/' . $surat->id) : base_url('persuratan/simpan') ?>" method="post" id="formPersuratan">
        <div class="row g-4">
            <!-- LEFT COLUMN: DETAIL SURAT & PENOMORAN -->
            <div class="col-lg-8">
                <!-- Card 1: Informasi Pokok & Penomoran -->
                <div class="card border-0 rounded-4 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-card-heading text-primary"></i> 1. Informasi Pokok & Penomoran Surat
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Jenis Surat Selector -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Jenis Surat Kedinasan <span class="text-danger">*</span></label>
                                <select name="jenis_surat" id="selectJenisSurat" class="form-select rounded-3 py-2" required <?= ($mode === 'edit') ? '' : '' ?>>
                                    <option value="tugas_guru" <?= ($jenis_surat === 'tugas_guru') ? 'selected' : '' ?>>
                                        📄 Surat Tugas Guru / GTK (800)
                                    </option>
                                    <option value="keterangan_guru" <?= ($jenis_surat === 'keterangan_guru') ? 'selected' : '' ?>>
                                        📋 Surat Keterangan Aktif Bertugas Guru (KPG.11.01)
                                    </option>
                                    <option value="dispen_siswa" <?= ($jenis_surat === 'dispen_siswa') ? 'selected' : '' ?>>
                                        🎓 Surat Dispensasi Siswa (421.3)
                                    </option>
                                    <option value="keterangan_siswa" <?= ($jenis_surat === 'keterangan_siswa') ? 'selected' : '' ?>>
                                        📋 Surat Keterangan Siswa (421.7)
                                    </option>
                                    <option value="umum" <?= ($jenis_surat === 'umum') ? 'selected' : '' ?>>
                                        📑 Surat Dinas Umum / Lainnya (421)
                                    </option>
                                </select>
                            </div>

                            <!-- Tanggal Surat -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Tanggal Surat <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_surat" id="inputTanggalSurat" class="form-control rounded-3 py-2"
                                    value="<?= ($mode === 'edit') ? $surat->tanggal_surat : date('Y-m-d') ?>" required>
                            </div>

                            <!-- Live Nomor Surat Preview / Edit -->
                            <div class="col-12">
                                <div class="p-3 rounded-3 shadow-xs position-relative" style="background: #f8fafc; border: 1.5px dashed #cbd5e1;">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label class="form-label small fw-bold text-primary mb-0">
                                            <i class="bi bi-upc-scan me-1"></i> Nomor Surat Resmi (Berurutan Otomatis)
                                        </label>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            Format: Pemprov Jabar - Cadisdik XII
                                        </small>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 text-primary"><i class="bi bi-hash"></i></span>
                                        <input type="text" name="<?= ($mode === 'edit') ? 'nomor_surat' : 'custom_nomor_surat' ?>" id="inputNomorSurat"
                                            class="form-control border-start-0 fw-bold fs-6 text-primary"
                                            value="<?= htmlspecialchars($preview_nomor ?? '') ?>"
                                            placeholder="Nomor surat digenerate otomatis...">
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">
                                        Nomor surat berurutan di-generate secara otomatis sesuai setting. Anda juga dapat mengubah/menyesuaikan nomor di atas jika diperlukan nomor manual.
                                    </small>
                                </div>
                            </div>

                            <!-- Perihal Surat -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Perihal / Hal Surat <span class="text-danger">*</span></label>
                                <input type="text" name="perihal" id="inputPerihal" class="form-control rounded-3 py-2"
                                    placeholder="Contoh: SURAT KETERANGAN AKTIF BERTUGAS DAN BERKELAKUAN BAIK / Dispensasi Lomba OSN"
                                    value="<?= htmlspecialchars($surat->perihal ?? '') ?>" required>
                            </div>

                            <!-- Template Cepat Preset -->
                            <div class="col-12" id="templatePresetBox">
                                <div class="d-flex align-items-center gap-2 flex-wrap p-2 rounded-3 bg-light border">
                                    <span class="small text-muted fw-bold"><i class="bi bi-magic me-1 text-primary"></i> Isi Otomatis Template:</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3 small" id="btnTplKetGuru">
                                        <i class="bi bi-file-earmark-check me-1"></i> Contoh: Aktif Bertugas & Kelakuan Baik Guru (KPG.11.01)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill py-1 px-3 small" id="btnTplKetSiswa">
                                        <i class="bi bi-mortarboard me-1"></i> Contoh: Aktif Belajar & Kelakuan Baik Siswa (421.7)
                                    </button>
                                </div>
                            </div>

                            <!-- Dasar Hukum / Menimbang -->
                            <div class="col-12" id="boxDasarHukum">
                                <label class="form-label small fw-bold text-dark">Dasar Penugasan / Konsiderans (Opsional)</label>
                                <textarea name="dasar_hukum" id="inputDasarHukum" class="form-control rounded-3" rows="2"
                                    placeholder="Contoh: Surat Undangan dari Balai Penjaminan Mutu Pendidikan (BPMP) Nomor: 012/BPMP/2026 perihal..."><?= htmlspecialchars($surat->dasar_hukum ?? '') ?></textarea>
                            </div>

                            <!-- Kegiatan, Tempat & Waktu -->
                            <div class="col-md-6 box-kegiatan">
                                <label class="form-label small fw-bold text-dark">Nama Kegiatan / Acara</label>
                                <input type="text" name="kegiatan" id="inputKegiatan" class="form-control rounded-3 py-2"
                                    placeholder="Contoh: Olimpiade Sains Nasional (OSN) Tingkat Kota"
                                    value="<?= htmlspecialchars($surat->kegiatan ?? '') ?>">
                            </div>

                            <div class="col-md-6 box-kegiatan">
                                <label class="form-label small fw-bold text-dark">Tempat / Lokasi Kegiatan</label>
                                <input type="text" name="tempat_pelaksanaan" id="inputTempatPelaksanaan" class="form-control rounded-3 py-2"
                                    placeholder="Contoh: SMAN 1 Tasikmalaya / Daring via Zoom"
                                    value="<?= htmlspecialchars($surat->tempat_pelaksanaan ?? '') ?>">
                            </div>

                            <div class="col-12 box-kegiatan">
                                <label class="form-label small fw-bold text-dark">Waktu / Jadwal Pelaksanaan</label>
                                <input type="text" name="waktu_pelaksanaan" id="inputWaktuPelaksanaan" class="form-control rounded-3 py-2"
                                    placeholder="Contoh: Senin - Rabu, 10 - 12 November 2026, Pukul 08.00 WIB s.d Selesai"
                                    value="<?= htmlspecialchars($surat->waktu_pelaksanaan ?? '') ?>">
                            </div>

                            <!-- Isi Redaksi Tambahan (Opsional) -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Redaksi Isi Surat <span class="text-danger">*</span></label>
                                <textarea name="isi_surat" id="inputIsiSurat" class="form-control rounded-3" rows="5"
                                    placeholder="Redaksi isi surat atau pernyataan keterangan..."><?= htmlspecialchars($surat->isi_surat ?? '') ?></textarea>
                            </div>

                            <!-- Paragraf Penutup Surat -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Paragraf Penutup Surat (Opsional)</label>
                                <textarea name="penutup_surat" id="inputPenutupSurat" class="form-control rounded-3" rows="2"
                                    placeholder="Demikian surat keterangan ini dibuat dengan sesungguhnya dan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya."><?= htmlspecialchars($surat->penutup_surat ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Daftar Penerima (Guru / Siswa) -->
                <div class="card border-0 rounded-4 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill text-primary"></i> 2. Daftar Penerima Tugas / Siswa Terkait
                        </h5>
                        <button type="button" id="btnTambahPenerima" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Orang
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <!-- Quick Add Helper for Guru -->
                        <div class="p-3 bg-light rounded-3 mb-3" id="quickAddGuruBox">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-9">
                                    <label class="form-label small text-muted mb-1">Pilih Cepat dari Database Guru & GTK:</label>
                                    <select id="selectQuickGuru" class="form-select form-select-sm rounded-pill">
                                        <option value="">-- Pilih Nama Guru / Tendik untuk Ditambahkan --</option>
                                        <?php if (!empty($guru_list)): ?>
                                            <?php foreach ($guru_list as $g): ?>
                                                <option value="<?= $g->guru_id ?>"
                                                    data-nama="<?= htmlspecialchars($g->guru_namalengkap) ?>"
                                                    data-nip="<?= htmlspecialchars($g->guru_nip ?: '-') ?>"
                                                    data-pangkat="-"
                                                    data-jabatan="<?= htmlspecialchars(!empty($g->guru_mapel) ? 'Guru ' . $g->guru_mapel : 'Guru') ?>">
                                                    <?= htmlspecialchars($g->guru_namalengkap) ?> (NIP: <?= htmlspecialchars($g->guru_nip ?: '-') ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 text-md-end pt-md-3">
                                    <button type="button" id="btnApplyQuickGuru" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-bold w-100">
                                        <i class="bi bi-person-plus-fill me-1"></i> Masukkan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Table Daftar Penerima -->
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle small mb-0" id="tablePenerima">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;" class="text-center">#</th>
                                        <th style="min-width: 180px;">Nama Lengkap <span class="text-danger">*</span></th>
                                        <th style="min-width: 140px;">NIP / NISN / Identitas</th>
                                        <th style="min-width: 140px;">Pangkat / Gol / Kelas</th>
                                        <th style="min-width: 130px;">Jabatan / Peran</th>
                                        <th style="width: 50px;" class="text-center">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody id="penerimaContainer">
                                    <?php if ($mode === 'edit' && !empty($surat->penerima)): ?>
                                        <?php foreach ($surat->penerima as $idx => $p): ?>
                                            <tr class="row-penerima">
                                                <td class="text-center fw-bold text-muted row-num"><?= $idx + 1 ?></td>
                                                <td>
                                                    <input type="text" name="penerima_nama[]" class="form-control form-control-sm"
                                                        value="<?= htmlspecialchars($p->nama) ?>" required placeholder="Nama lengkap">
                                                </td>
                                                <td>
                                                    <input type="text" name="penerima_identitas[]" class="form-control form-control-sm"
                                                        value="<?= htmlspecialchars($p->identitas_id) ?>" placeholder="NIP / NIS">
                                                </td>
                                                <td>
                                                    <input type="text" name="penerima_pangkat[]" class="form-control form-control-sm"
                                                        value="<?= htmlspecialchars($p->pangkat_gol) ?>" placeholder="Golongan / Kelas">
                                                </td>
                                                <td>
                                                    <input type="text" name="penerima_jabatan[]" class="form-control form-control-sm"
                                                        value="<?= htmlspecialchars($p->jabatan) ?>" placeholder="Jabatan / Peran">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row">
                                                        <i class="bi bi-trash fs-6"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <!-- Row 1 Default -->
                                        <tr class="row-penerima">
                                            <td class="text-center fw-bold text-muted row-num">1</td>
                                            <td>
                                                <input type="text" name="penerima_nama[]" class="form-control form-control-sm"
                                                    placeholder="Nama lengkap penerima tugas" required>
                                            </td>
                                            <td>
                                                <input type="text" name="penerima_identitas[]" class="form-control form-control-sm"
                                                    placeholder="NIP / NIS">
                                            </td>
                                            <td>
                                                <input type="text" name="penerima_pangkat[]" class="form-control form-control-sm"
                                                    placeholder="Pangkat, Golongan, atau Kelas">
                                            </td>
                                            <td>
                                                <input type="text" name="penerima_jabatan[]" class="form-control form-control-sm"
                                                    placeholder="Jabatan / Peran">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row">
                                                    <i class="bi bi-trash fs-6"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: PENANDATANGAN & TINDAKAN -->
            <div class="col-lg-4">
                <!-- Card 3: Pejabat Penandatangan -->
                <div class="card border-0 rounded-4 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-pen-fill text-primary"></i> 3. Penandatangan Surat
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Nama Penandatangan <span class="text-danger">*</span></label>
                            <input type="text" name="penandatangan_nama" class="form-control rounded-3"
                                value="<?= htmlspecialchars($surat->penandatangan_nama ?? ($sekolah->kepsek ?? 'Kepala Sekolah')) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">NIP Penandatangan</label>
                            <input type="text" name="penandatangan_nip" class="form-control rounded-3"
                                value="<?= htmlspecialchars($surat->penandatangan_nip ?? ($sekolah->nip ?? '-')) ?>" placeholder="NIP. 19xxxxxxxxxxxxxx">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Pangkat / Golongan</label>
                            <input type="text" name="penandatangan_pangkat" class="form-control rounded-3"
                                value="<?= htmlspecialchars($surat->penandatangan_pangkat ?? 'Pembina Tk. I, IV/b') ?>" placeholder="Contoh: Pembina Tk. I, IV/b">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Jabatan Surat</label>
                            <input type="text" name="penandatangan_jabatan" class="form-control rounded-3"
                                value="<?= htmlspecialchars($surat->penandatangan_jabatan ?? 'Kepala Sekolah') ?>" placeholder="Contoh: Kepala Sekolah / a.n. Kepala Sekolah">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Tembusan (Opsional)</label>
                            <textarea name="tembusan" class="form-control rounded-3" rows="2"
                                placeholder="1. Kepala Cabang Dinas Pendidikan Wil. XII&#10;2. Arsip"><?= htmlspecialchars($surat->tembusan ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Action Submit -->
                <div class="card border-0 rounded-4 shadow-sm">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 mb-2">
                            <i class="bi bi-printer-fill"></i>
                            <span><?= ($mode === 'edit') ? 'Simpan Perubahan Surat' : 'Terbitkan & Cetak Surat' ?></span>
                        </button>
                        <a href="<?= base_url('persuratan') ?>" class="btn btn-light border rounded-pill w-100 py-2 text-muted fw-semibold">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = '<?= base_url() ?>';
    const selectJenis = document.getElementById('selectJenisSurat');
    const inputTanggal = document.getElementById('inputTanggalSurat');
    const inputNomor = document.getElementById('inputNomorSurat');
    const container = document.getElementById('penerimaContainer');
    const btnTambah = document.getElementById('btnTambahPenerima');

    const inputPerihal = document.getElementById('inputPerihal');
    const inputIsi = document.getElementById('inputIsiSurat');
    const inputPenutup = document.getElementById('inputPenutupSurat');
    const boxKegiatan = document.querySelectorAll('.box-kegiatan');
    const boxDasarHukum = document.getElementById('boxDasarHukum');
    const btnTplKetGuru = document.getElementById('btnTplKetGuru');
    const btnTplKetSiswa = document.getElementById('btnTplKetSiswa');

    const templateKetGuru = {
        perihal: 'SURAT KETERANGAN AKTIF BERTUGAS DAN BERKELAKUAN BAIK',
        isi: "Adalah benar-benar pegawai/tenaga kerja yang masih aktif bertugas di SMA Negeri 4 Tasikmalaya terhitung sejak tanggal 1 April 2022 sampai dengan saat ini.\n\nSelama menjalankan tugasnya di lingkungan kerja kami, yang bersangkutan:\n1. Memiliki kelakuan baik, menjunjung tinggi norma hukum, serta tidak pernah melakukan perbuatan tercela.\n2. Tidak sedang menjalani hukuman disiplin, sanksi administratif, maupun tersangkut dalam suatu tindak pidana/kriminal.\n3. Tidak pernah mendapat pengaduan masyarakat yang merugikan nama baik instansi.",
        penutup: "Demikian surat keterangan ini dibuat dengan sesungguhnya dan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya."
    };

    const templateKetSiswa = {
        perihal: 'SURAT KETERANGAN AKTIF BELAJAR DAN BERKELAKUAN BAIK',
        isi: "Adalah benar-benar siswa/siswi yang masih aktif belajar di SMA Negeri 4 Tasikmalaya pada Tahun Ajaran 2025/2026.\n\nSelama menjadi siswa di lingkungan sekolah kami, yang bersangkutan:\n1. Memiliki kelakuan baik, rajin, sopan, dan berakhlak mulia.\n2. Menaati seluruh tata tertib sekolah serta tidak pernah terlibat perbuatan tercela, kriminal, maupun pelanggaran hukum.\n3. Tidak pernah mendapat sanksi pelanggaran tata tertib tingkat berat.",
        penutup: "Demikian surat keterangan ini dibuat dengan sesungguhnya dan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya."
    };

    function applyTemplate(tpl) {
        if (inputPerihal) inputPerihal.value = tpl.perihal;
        if (inputIsi) inputIsi.value = tpl.isi;
        if (inputPenutup) inputPenutup.value = tpl.penutup;
    }

    if (btnTplKetGuru) {
        btnTplKetGuru.addEventListener('click', function () {
            if (selectJenis) selectJenis.value = 'keterangan_guru';
            applyTemplate(templateKetGuru);
            refreshPreviewNomor();
            toggleFieldVisibility();
        });
    }

    if (btnTplKetSiswa) {
        btnTplKetSiswa.addEventListener('click', function () {
            if (selectJenis) selectJenis.value = 'keterangan_siswa';
            applyTemplate(templateKetSiswa);
            refreshPreviewNomor();
            toggleFieldVisibility();
        });
    }

    function toggleFieldVisibility() {
        if (!selectJenis) return;
        const val = selectJenis.value;
        const isKet = (val === 'keterangan_guru' || val === 'keterangan_siswa');

        boxKegiatan.forEach(el => {
            el.style.display = isKet ? 'none' : 'block';
        });

        if (boxDasarHukum) {
            boxDasarHukum.style.display = isKet ? 'none' : 'block';
        }
    }

    toggleFieldVisibility();

    // 1. AJAX Preview Nomor Surat saat ganti jenis atau tanggal
    function refreshPreviewNomor() {
        if (!selectJenis || !inputTanggal || !inputNomor) return;

        toggleFieldVisibility();

        // Auto apply template in tambah mode if perihal is empty or default
        <?php if ($mode !== 'edit'): ?>
        if (selectJenis.value === 'keterangan_guru' && (!inputPerihal.value || inputPerihal.value.includes('Tugas'))) {
            applyTemplate(templateKetGuru);
        } else if (selectJenis.value === 'keterangan_siswa' && (!inputPerihal.value || inputPerihal.value.includes('Tugas'))) {
            applyTemplate(templateKetSiswa);
        }
        <?php endif; ?>

        const formData = new FormData();
        formData.append('jenis_surat', selectJenis.value);
        formData.append('tanggal_surat', inputTanggal.value);

        fetch(baseUrl + 'persuratan/api_preview_nomor', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.nomor_surat) {
                inputNomor.value = data.nomor_surat;
            }
        })
        .catch(err => console.error(err));
    }

    if (selectJenis) selectJenis.addEventListener('change', refreshPreviewNomor);
    if (inputTanggal) inputTanggal.addEventListener('change', refreshPreviewNomor);

    // 2. Tambah Baris Penerima Manual
    function renumberRows() {
        const rows = container.querySelectorAll('.row-penerima');
        rows.forEach((r, idx) => {
            const numEl = r.querySelector('.row-num');
            if (numEl) numEl.textContent = idx + 1;
        });
    }

    if (btnTambah) {
        btnTambah.addEventListener('click', function () {
            const rowCount = container.querySelectorAll('.row-penerima').length + 1;
            const tr = document.createElement('tr');
            tr.className = 'row-penerima';
            tr.innerHTML = `
                <td class="text-center fw-bold text-muted row-num">${rowCount}</td>
                <td>
                    <input type="text" name="penerima_nama[]" class="form-control form-control-sm" placeholder="Nama lengkap penerima" required>
                </td>
                <td>
                    <input type="text" name="penerima_identitas[]" class="form-control form-control-sm" placeholder="NIP / NIS">
                </td>
                <td>
                    <input type="text" name="penerima_pangkat[]" class="form-control form-control-sm" placeholder="Pangkat, Golongan, atau Kelas">
                </td>
                <td>
                    <input type="text" name="penerima_jabatan[]" class="form-control form-control-sm" placeholder="Jabatan / Peran">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row">
                        <i class="bi bi-trash fs-6"></i>
                    </button>
                </td>
            `;
            container.appendChild(tr);
            attachRemoveEvent(tr.querySelector('.btn-remove-row'));
        });
    }

    function attachRemoveEvent(btn) {
        if (!btn) return;
        btn.addEventListener('click', function () {
            const rows = container.querySelectorAll('.row-penerima');
            if (rows.length > 1) {
                this.closest('tr').remove();
                renumberRows();
            } else {
                alert('Minimal harus ada 1 nama penerima di daftar surat.');
            }
        });
    }

    document.querySelectorAll('.btn-remove-row').forEach(attachRemoveEvent);

    // 3. Quick Add Guru dari Database
    const btnQuickGuru = document.getElementById('btnApplyQuickGuru');
    const selectGuru = document.getElementById('selectQuickGuru');

    if (btnQuickGuru && selectGuru) {
        btnQuickGuru.addEventListener('click', function () {
            const selectedOpt = selectGuru.options[selectGuru.selectedIndex];
            if (!selectedOpt || !selectedOpt.value) {
                alert('Pilih nama guru terlebih dahulu.');
                return;
            }

            const nama = selectedOpt.getAttribute('data-nama');
            const nip = selectedOpt.getAttribute('data-nip');
            const pangkat = selectedOpt.getAttribute('data-pangkat');
            const jabatan = selectedOpt.getAttribute('data-jabatan');

            // Cek jika baris pertama masih kosong
            const firstRow = container.querySelector('.row-penerima');
            const firstNama = firstRow ? firstRow.querySelector('input[name="penerima_nama[]"]') : null;

            if (firstNama && firstNama.value.trim() === '') {
                firstNama.value = nama;
                firstRow.querySelector('input[name="penerima_identitas[]"]').value = nip;
                firstRow.querySelector('input[name="penerima_pangkat[]"]').value = pangkat;
                firstRow.querySelector('input[name="penerima_jabatan[]"]').value = jabatan;
            } else {
                // Tambah baris baru
                const rowCount = container.querySelectorAll('.row-penerima').length + 1;
                const tr = document.createElement('tr');
                tr.className = 'row-penerima';
                tr.innerHTML = `
                    <td class="text-center fw-bold text-muted row-num">${rowCount}</td>
                    <td>
                        <input type="text" name="penerima_nama[]" class="form-control form-control-sm" value="${nama}" required>
                    </td>
                    <td>
                        <input type="text" name="penerima_identitas[]" class="form-control form-control-sm" value="${nip}">
                    </td>
                    <td>
                        <input type="text" name="penerima_pangkat[]" class="form-control form-control-sm" value="${pangkat}">
                    </td>
                    <td>
                        <input type="text" name="penerima_jabatan[]" class="form-control form-control-sm" value="${jabatan}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row">
                            <i class="bi bi-trash fs-6"></i>
                        </button>
                    </td>
                `;
                container.appendChild(tr);
                attachRemoveEvent(tr.querySelector('.btn-remove-row'));
            }

            selectGuru.value = '';
        });
    }
});
</script>
