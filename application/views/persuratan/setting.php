<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container-fluid py-4">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('persuratan') ?>" class="text-decoration-none">Persuratan Kedinasan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaturan Nomor</li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="bi bi-gear-wide-connected text-primary me-2"></i> Pengaturan Format & Penomoran Surat
            </h3>
            <p class="text-muted small mb-0">Atur pola nomor surat berurutan, kode klasifikasi kedinasan, panjang digit, dan kalibrasi counter nomor surat.</p>
        </div>

        <div>
            <a href="<?= base_url('persuratan') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Arsip Surat</span>
            </a>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 text-success"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <div><?= $this->session->flashdata('error') ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- PANDUAN TAG / PLACEHOLDER FORMAT -->
    <div class="card border-0 rounded-4 shadow-sm mb-4" style="background: linear-gradient(135deg, #f0f4ff 0%, #ffffff 100%); border-left: 5px solid #002366 !important;">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary d-none d-md-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-info-circle-fill fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold text-primary mb-2">Panduan Penulisan Tag / Placeholder Format Nomor Surat</h5>
                    <p class="text-muted small mb-3">
                        Gunakan tag dinamis di bawah ini pada kolom <strong>Format Template Nomor</strong>. Sistem akan otomatis mengganti tag dengan nilai riil saat surat dibuat:
                    </p>
                    <div class="row g-2">
                        <div class="col-md-4 col-sm-6">
                            <div class="bg-white p-2 px-3 rounded-3 border small">
                                <code class="fw-bold text-danger">{KODE}</code>
                                <span class="text-muted d-block mt-1">Kode klasifikasi arsip surat dinas (contoh: <code>800</code>, <code>421.3</code>).</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="bg-white p-2 px-3 rounded-3 border small">
                                <code class="fw-bold text-danger">{NOMOR}</code>
                                <span class="text-muted d-block mt-1">Nomor urut otomatis dengan padding nol (contoh: <code>001</code>, <code>002</code>).</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="bg-white p-2 px-3 rounded-3 border small">
                                <code class="fw-bold text-danger">{BULAN_ROMAWI}</code>
                                <span class="text-muted d-block mt-1">Bulan surat angka Romawi (contoh: <code>I</code>, <code>V</code>, <code>X</code>, <code>XII</code>).</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="bg-white p-2 px-3 rounded-3 border small">
                                <code class="fw-bold text-danger">{BULAN}</code>
                                <span class="text-muted d-block mt-1">Bulan surat 2 digit angka (contoh: <code>01</code>, <code>05</code>, <code>10</code>).</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="bg-white p-2 px-3 rounded-3 border small">
                                <code class="fw-bold text-danger">{TAHUN}</code>
                                <span class="text-muted d-block mt-1">Tahun surat 4 digit penuh (contoh: <code><?= date('Y') ?></code>).</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="bg-white p-2 px-3 rounded-3 border small">
                                <span class="fw-bold text-secondary">Contoh Format Cadisdik XII:</span>
                                <span class="text-muted d-block mt-1"><code>{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}</code></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR PENGATURAN PER JENIS SURAT -->
    <div class="row g-4">
        <?php foreach ($settings as $st): 
            // Warna & icon berdasarkan jenis
            $theme_color = 'primary';
            $icon = 'bi-file-earmark-text';
            if ($st->jenis_surat === 'tugas_guru') {
                $theme_color = 'primary';
                $icon = 'bi-person-workspace';
            } elseif ($st->jenis_surat === 'keterangan_guru') {
                $theme_color = 'info';
                $icon = 'bi-person-check';
            } elseif ($st->jenis_surat === 'dispen_siswa') {
                $theme_color = 'warning';
                $icon = 'bi-mortarboard';
            } elseif ($st->jenis_surat === 'keterangan_siswa') {
                $theme_color = 'success';
                $icon = 'bi-file-earmark-check';
            } else {
                $theme_color = 'secondary';
                $icon = 'bi-file-text';
            }
        ?>
            <div class="col-lg-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-<?= $theme_color ?> bg-opacity-10 p-2 text-<?= $theme_color ?> d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi <?= $icon ?> fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($st->nama_jenis) ?></h6>
                                <span class="badge bg-light text-secondary border small">Kode: <?= htmlspecialchars($st->jenis_surat) ?></span>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-<?= $theme_color ?> bg-opacity-10 text-<?= $theme_color ?> px-3 py-2 fw-semibold">
                            Counter: #<?= $st->last_number ?>
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <?php if (!empty($st->keterangan_default)): ?>
                            <p class="text-muted small mb-3 fst-italic">
                                <i class="bi bi-info-circle me-1"></i> <?= htmlspecialchars($st->keterangan_default) ?>
                            </p>
                        <?php endif; ?>

                        <form action="<?= base_url('persuratan/simpan_setting') ?>" method="POST" id="form_setting_<?= $st->id ?>">
                            <input type="hidden" name="id" value="<?= $st->id ?>">

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">Format Template Penomoran <span class="text-danger">*</span></label>
                                <input type="text" 
                                    name="format_nomor" 
                                    id="format_nomor_<?= $st->id ?>"
                                    class="form-control font-monospace format-input" 
                                    data-id="<?= $st->id ?>"
                                    value="<?= htmlspecialchars($st->format_nomor) ?>" 
                                    required>
                                <div class="form-text small">Gunakan tag: <code>{KODE}</code>, <code>{NOMOR}</code>, <code>{BULAN_ROMAWI}</code>, <code>{BULAN}</code>, <code>{TAHUN}</code></div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark">Kode Klasifikasi <span class="text-danger">*</span></label>
                                    <input type="text" 
                                        name="kode_klasifikasi" 
                                        id="kode_<?= $st->id ?>"
                                        class="form-control kode-input" 
                                        data-id="<?= $st->id ?>"
                                        value="<?= htmlspecialchars($st->kode_klasifikasi) ?>" 
                                        placeholder="Contoh: 800"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark">Panjang Digit Nomor</label>
                                    <select name="panjang_digit" id="digit_<?= $st->id ?>" class="form-select digit-input" data-id="<?= $st->id ?>">
                                        <option value="2" <?= ($st->panjang_digit == 2) ? 'selected' : '' ?>>2 Digit (01, 02, ...)</option>
                                        <option value="3" <?= ($st->panjang_digit == 3) ? 'selected' : '' ?>>3 Digit (001, 002, ...)</option>
                                        <option value="4" <?= ($st->panjang_digit == 4) ? 'selected' : '' ?>>4 Digit (0001, 0002, ...)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark">Counter Terakhir (Nomor Terpakai)</label>
                                    <input type="number" 
                                        name="last_number" 
                                        id="last_number_<?= $st->id ?>"
                                        class="form-control last-number-input" 
                                        data-id="<?= $st->id ?>"
                                        value="<?= (int)$st->last_number ?>" 
                                        min="0">
                                    <div class="form-text small">Surat berikutnya akan memakai nomor: <strong>#<?= (int)$st->last_number + 1 ?></strong></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark">Reset Otomatis Tiap Tahun</label>
                                    <select name="reset_tahunan" class="form-select">
                                        <option value="1" <?= ($st->reset_tahunan == 1) ? 'selected' : '' ?>>Ya, Reset ke 0 tiap tahun baru</option>
                                        <option value="0" <?= ($st->reset_tahunan == 0) ? 'selected' : '' ?>>Tidak, Nomor terus berlanjut</option>
                                    </select>
                                </div>
                            </div>

                            <!-- LIVE PREVIEW BADGE -->
                            <div class="p-3 bg-light rounded-3 mb-3 border">
                                <span class="small text-muted d-block mb-1">
                                    <i class="bi bi-eye-fill text-primary me-1"></i> <strong>Live Preview Nomor Surat Berikutnya:</strong>
                                </span>
                                <div class="font-monospace fw-bold text-primary fs-6 p-2 bg-white rounded border text-break" id="preview_<?= $st->id ?>">
                                    Memuat preview...
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <span class="text-muted small">
                                    Terakhir diubah: <?= !empty($st->updated_at) ? date('d/m/Y H:i', strtotime($st->updated_at)) : '-' ?>
                                </span>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Simpan Format</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- JAVASCRIPT LIVE PREVIEW LOGIC -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const romawiBulan = {
        1: 'I', 2: 'II', 3: 'III', 4: 'IV', 5: 'V', 6: 'VI',
        7: 'VII', 8: 'VIII', 9: 'IX', 10: 'X', 11: 'XI', 12: 'XII'
    };

    const sekarang = new Date();
    const blnNum = sekarang.getMonth() + 1;
    const blnStr = blnNum < 10 ? '0' + blnNum : '' + blnNum;
    const blnRomawi = romawiBulan[blnNum] || 'X';
    const tahunStr = sekarang.getFullYear().toString();

    function updatePreview(id) {
        const formatInput = document.getElementById('format_nomor_' + id);
        const kodeInput = document.getElementById('kode_' + id);
        const digitInput = document.getElementById('digit_' + id);
        const lastNumInput = document.getElementById('last_number_' + id);
        const previewEl = document.getElementById('preview_' + id);

        if (!formatInput || !previewEl) return;

        let format = formatInput.value || '';
        let kode = kodeInput ? kodeInput.value : '';
        let digit = digitInput ? parseInt(digitInput.value, 10) : 3;
        let lastNum = lastNumInput ? parseInt(lastNumInput.value, 10) : 0;
        let nextNum = lastNum + 1;

        let numStr = nextNum.toString().padStart(digit, '0');

        let hasil = format
            .replace(/\{KODE\}/g, kode)
            .replace(/\{NOMOR\}/g, numStr)
            .replace(/\{BULAN_ROMAWI\}/g, blnRomawi)
            .replace(/\{BULAN\}/g, blnStr)
            .replace(/\{TAHUN\}/g, tahunStr);

        previewEl.textContent = hasil;
    }

    // Inisialisasi awal semua preview
    document.querySelectorAll('.format-input').forEach(function (el) {
        const id = el.getAttribute('data-id');
        updatePreview(id);

        el.addEventListener('input', function () { updatePreview(id); });
    });

    document.querySelectorAll('.kode-input').forEach(function (el) {
        const id = el.getAttribute('data-id');
        el.addEventListener('input', function () { updatePreview(id); });
    });

    document.querySelectorAll('.digit-input').forEach(function (el) {
        const id = el.getAttribute('data-id');
        el.addEventListener('change', function () { updatePreview(id); });
    });

    document.querySelectorAll('.last-number-input').forEach(function (el) {
        const id = el.getAttribute('data-id');
        el.addEventListener('input', function () { updatePreview(id); });
    });
});
</script>
