<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title><?= htmlspecialchars($judul ?? 'Lapor Kebersihan & Fasilitas Sekolah') ?> - SMAN 4 Tasikmalaya</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/logo_sasti_baru.png') ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --primary-light: #ecfdf5;
            --dark: #0f172a;
            --gray-bg: #f8fafc;
            --radius-card: 22px;
            --radius-input: 14px;
        }

        * {
            -webkit-tap-highlight-color: transparent;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            margin: 0;
            padding: 0 0 4rem 0;
            overflow-x: hidden;
        }

        .outfit { font-family: 'Outfit', sans-serif; }

        /* Compact Mobile Header Hero */
        .lapor-hero {
            background: linear-gradient(135deg, #064e3b 0%, #059669 60%, #10b981 100%);
            color: #ffffff;
            padding: 1.5rem 1rem 3rem;
            border-bottom-left-radius: 28px;
            border-bottom-right-radius: 28px;
            box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.35);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .lapor-hero::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 170px;
            height: 170px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .lapor-hero::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 4px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Container & Card */
        .lapor-container {
            max-width: 580px;
            margin: -2rem auto 0;
            padding: 0 12px;
        }

        .lapor-card {
            background: #ffffff;
            border-radius: var(--radius-card);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 12px 30px -8px rgba(15, 23, 42, 0.08), 0 4px 12px rgba(15, 23, 42, 0.03);
            padding: 1.4rem 1.15rem;
        }

        @media (min-width: 576px) {
            .lapor-container {
                padding: 0 1rem;
            }
            .lapor-card {
                padding: 2.2rem 1.85rem;
            }
        }

        /* Section Step Header */
        .step-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .step-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #059669;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* 1. Category 2x2 Grid for Mobile */
        .cat-card-label {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 0.9rem 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-height: 82px;
            position: relative;
        }

        .cat-card-label:active {
            transform: scale(0.97);
        }

        .cat-radio:checked + .cat-card-label {
            border-color: #059669;
            background: #ecfdf5;
            color: #065f46;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(5, 150, 105, 0.18);
        }

        .cat-radio:checked + .cat-card-label::after {
            content: '✓';
            position: absolute;
            top: 6px;
            right: 8px;
            width: 18px;
            height: 18px;
            background: #059669;
            color: #fff;
            border-radius: 50%;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        /* 2. Form Control iOS Safe Font Size (No auto-zoom) */
        .form-control, .form-select {
            font-size: 16px !important;
            border-radius: var(--radius-input);
            border: 1.5px solid #e2e8f0;
            padding: 0.75rem 1rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            color: #0f172a;
        }

        .form-control:focus, .form-select:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
            outline: none;
        }

        /* Horizontal Scrollable Quick Pills for Mobile */
        .quick-pills-scroll {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            white-space: nowrap;
            padding: 4px 2px 8px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .quick-pills-scroll::-webkit-scrollbar {
            display: none;
        }

        .quick-pill {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #334155;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
        }

        .quick-pill:hover, .quick-pill:active, .quick-pill.active {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
            transform: scale(0.98);
        }

        /* 3. Problem Condition Chips */
        .chip-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .check-chip {
            cursor: pointer;
            user-select: none;
            margin: 0;
        }

        .chip-badge {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #475569;
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.18s ease;
        }

        .check-chip input:checked + .chip-badge {
            background-color: #fef2f2;
            border-color: #ef4444 !important;
            color: #b91c1c !important;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.15);
        }

        .check-chip input:checked + .chip-badge::before {
            content: '✓';
            color: #ef4444;
            font-weight: 800;
        }

        /* 4. Native Camera Dropzone (Mobile Optimized) */
        .camera-dropzone {
            position: relative;
            border: 2px dashed #059669;
            border-radius: 18px;
            background: #f0fdf4;
            padding: 1.4rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .camera-dropzone:active {
            background: #dcfce7;
            transform: scale(0.99);
        }

        .preview-wrapper {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            display: none;
            max-height: 260px;
            background: #0f172a;
        }

        .preview-img {
            width: 100%;
            max-height: 260px;
            object-fit: cover;
            display: block;
        }

        .preview-overlay-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.65);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 5px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            backdrop-filter: blur(4px);
        }

        /* 5. Urgency Segmented Control */
        .urg-card-label {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 10px 4px;
            text-align: center;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
            font-size: 0.8rem;
            font-weight: 700;
            background: #ffffff;
            color: #475569;
        }

        .urg-radio:checked + .urg-card-label.urg-sedang {
            border-color: #eab308;
            background: #fefce8;
            color: #854d0e;
        }

        .urg-radio:checked + .urg-card-label.urg-tinggi {
            border-color: #f97316;
            background: #fff7ed;
            color: #9a3412;
        }

        .urg-radio:checked + .urg-card-label.urg-darurat {
            border-color: #ef4444;
            background: #fef2f2;
            color: #991b1b;
        }

        /* 6. Anonim Switch Card */
        .anonim-box {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 1rem 1.15rem;
        }

        /* 7. Submit Button (Thumb Friendly) */
        .btn-kirim {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: none;
            color: #ffffff;
            font-weight: 800;
            height: 52px;
            border-radius: 50px;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
            transition: all 0.18s ease;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }

        .btn-kirim:active {
            transform: scale(0.98);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
        }

        .btn-kirim:disabled {
            opacity: 0.75;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

    <!-- Header Hero (Mobile First Compact Banner) -->
    <div class="lapor-hero">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
            <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="Logo SASTI" style="height: 32px;" onerror="this.style.display='none';">
            <div class="hero-badge text-white">
                <i class="bi bi-shield-check"></i> SMAN 4 TASIKMALAYA
            </div>
        </div>
        <h1 class="fw-bold mb-1 outfit" style="font-size: 1.6rem; letter-spacing: -0.5px;">Lapor Kebersihan &amp; Fasilitas</h1>
        <p class="mb-0 text-white text-opacity-90 extra-small" style="max-width: 380px; margin: 0 auto; font-size: 0.78rem; line-height: 1.4;">
            Lihat sampah, toilet kotor, atau fasilitas rusak? Laporkan langsung ke tim supervisi &amp; Kepala Sekolah.
        </p>
    </div>

    <!-- Main Form Container -->
    <div class="lapor-container">
        <!-- Alert Error Flashdata -->
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-3 d-flex align-items-center gap-2 p-3">
            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 text-danger"></i>
            <div class="small fw-semibold"><?= $this->session->flashdata('error') ?></div>
        </div>
        <?php endif; ?>

        <div class="lapor-card">
            <form action="<?= base_url('lapor/kirim') ?>" method="post" enctype="multipart/form-data" id="formLapor">
                
                <!-- 1. Kategori Laporan (2x2 Grid) -->
                <div class="mb-4">
                    <label class="step-label outfit">
                        <span class="step-num">1</span>
                        <span>Kategori Masalah <span class="text-danger">*</span></span>
                    </label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="d-none cat-radio" name="kategori" id="kat_kebersihan" value="kebersihan" checked onchange="onCategoryChange('kebersihan')">
                            <label class="cat-card-label" for="kat_kebersihan">
                                <span style="font-size: 1.5rem;">🧹</span>
                                <span class="small outfit fw-bold">Kebersihan</span>
                                <span class="text-muted extra-small" style="font-size: 0.65rem;">Sampah, kotor, debu</span>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="d-none cat-radio" name="kategori" id="kat_toilet" value="toilet" onchange="onCategoryChange('toilet')">
                            <label class="cat-card-label" for="kat_toilet">
                                <span style="font-size: 1.5rem;">🚰</span>
                                <span class="small outfit fw-bold">Sanitasi / Toilet</span>
                                <span class="text-muted extra-small" style="font-size: 0.65rem;">Kran, bau, air mati</span>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="d-none cat-radio" name="kategori" id="kat_kerusakan" value="kerusakan" onchange="onCategoryChange('kerusakan')">
                            <label class="cat-card-label" for="kat_kerusakan">
                                <span style="font-size: 1.5rem;">🔨</span>
                                <span class="small outfit fw-bold">Kerusakan</span>
                                <span class="text-muted extra-small" style="font-size: 0.65rem;">Pintu, meja, lampu</span>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="d-none cat-radio" name="kategori" id="kat_lainnya" value="lainnya" onchange="onCategoryChange('lainnya')">
                            <label class="cat-card-label" for="kat_lainnya">
                                <span style="font-size: 1.5rem;">📢</span>
                                <span class="small outfit fw-bold">Lainnya</span>
                                <span class="text-muted extra-small" style="font-size: 0.65rem;">Kendala sarana lain</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 2. Area / Lokasi / Ruangan -->
                <div class="mb-4">
                    <label class="step-label outfit">
                        <span class="step-num">2</span>
                        <span>Lokasi / Area <span class="text-danger">*</span></span>
                    </label>
                    <div class="position-relative">
                        <input type="text" name="area_nama" id="area_nama" class="form-control" 
                               placeholder="Ketik lokasi (contoh: Toilet Putra Lt. 2, Kantin Depan)" 
                               value="<?= htmlspecialchars($preset_lokasi ?? '') ?>" required autocomplete="off">
                    </div>
                    
                    <!-- Quick Location Carousel (Touch Horizontal Scroll) -->
                    <div class="mt-2">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <small class="text-muted extra-small fw-bold text-uppercase" style="font-size: 0.68rem;">
                                <i class="bi bi-geo-alt-fill text-success me-1"></i>Pilihan Cepat (Geser):
                            </small>
                        </div>
                        <div class="quick-pills-scroll">
                            <span class="quick-pill" onclick="setArea('Toilet Siswa Putra', this)">🚽 Toilet Putra</span>
                            <span class="quick-pill" onclick="setArea('Toilet Siswa Putri', this)">🚻 Toilet Putri</span>
                            <span class="quick-pill" onclick="setArea('Kantin Sekolah', this)">🍲 Kantin</span>
                            <span class="quick-pill" onclick="setArea('Halaman & Lapangan', this)">🌳 Halaman</span>
                            <span class="quick-pill" onclick="setArea('Koridor Lantai 2', this)">🏢 Koridor Lt 2</span>
                            <span class="quick-pill" onclick="setArea('Perpustakaan', this)">📚 Perpustakaan</span>
                            <span class="quick-pill" onclick="setArea('Masjid Sekolah', this)">🕌 Masjid</span>
                            <span class="quick-pill" onclick="setArea('Lab Komputer', this)">🔬 Lab Komputer</span>
                        </div>
                    </div>
                </div>

                <!-- Terkait Ruang Kelas Tertentu (Opsional) -->
                <div class="mb-4">
                    <label class="d-flex align-items-center justify-content-between text-dark small fw-bold mb-1.5 outfit">
                        <span>Terkait Ruang Kelas Tertentu?</span>
                        <span class="text-muted fw-normal extra-small">(Opsional)</span>
                    </label>
                    <select name="rombel_id" id="rombel_id" class="form-select">
                        <option value="">-- Bukan di Ruang Kelas (Area Umum) --</option>
                        <?php if (!empty($rombel_list)): foreach ($rombel_list as $r): ?>
                        <option value="<?= $r->rombel_id ?>" <?= (isset($preset_rombel) && $preset_rombel == $r->rombel_id) ? 'selected' : '' ?>>
                            Kelas <?= htmlspecialchars($r->rombel_nama) ?>
                        </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <!-- 3. Kondisi Masalah (Interactive Chips) -->
                <div class="mb-4">
                    <label class="step-label outfit">
                        <span class="step-num">3</span>
                        <span>Kondisi Masalah Yang Ditemukan</span>
                    </label>
                    <p class="text-muted extra-small mb-2" style="font-size: 0.75rem;">
                        Pilih satu atau beberapa kondisi di bawah ini:
                    </p>
                    <div class="chip-grid" id="chipContainer">
                        <?php
                        $opsi_masalah = [
                            ['label' => 'Sampah Menumpuk', 'icon' => '🗑️'],
                            ['label' => 'Bau Tidak Sedap', 'icon' => '👃'],
                            ['label' => 'Lantai Becek / Kotor', 'icon' => '💧'],
                            ['label' => 'Kran Air Rusak / Bocor', 'icon' => '🚰'],
                            ['label' => 'Tempat Sampah Penuh', 'icon' => '🪣'],
                            ['label' => 'Pintu / Kunci Rusak', 'icon' => '🚪'],
                            ['label' => 'Lampu Mati / Gelap', 'icon' => '💡'],
                            ['label' => 'Coretan / Vandalisme', 'icon' => '🎨'],
                            ['label' => 'Meja / Kursi Rusak', 'icon' => '🪑'],
                            ['label' => 'AC / Kipas Mati', 'icon' => '❄️']
                        ];
                        foreach ($opsi_masalah as $m):
                        ?>
                        <label class="check-chip">
                            <input type="checkbox" name="kondisi[]" value="<?= $m['label'] ?>" class="d-none">
                            <span class="chip-badge">
                                <span><?= $m['icon'] ?></span>
                                <span><?= $m['label'] ?></span>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Catatan Tambahan (Textarea) -->
                <div class="mb-4">
                    <label class="d-flex align-items-center justify-content-between text-dark small fw-bold mb-1.5 outfit">
                        <span>Catatan Tambahan</span>
                        <span class="text-muted fw-normal extra-small">(Opsional)</span>
                    </label>
                    <textarea name="keterangan" id="keterangan" class="form-control" 
                              rows="2" placeholder="Tuliskan keterangan detail atau patokan lokasi jika perlu..."></textarea>
                </div>

                <!-- 4. Upload Foto Bukti (Native Camera Mobile Friendly) -->
                <div class="mb-4">
                    <label class="step-label outfit">
                        <span class="step-num">4</span>
                        <span>Foto Bukti Kondisi <span class="text-muted fw-normal extra-small text-lowercase">(sangat disarankan)</span></span>
                    </label>
                    
                    <input type="file" name="foto" id="foto_input" class="d-none" accept="image/*" capture="environment">
                    
                    <!-- Camera Dropzone Box -->
                    <div class="camera-dropzone" id="camera_box" onclick="document.getElementById('foto_input').click()">
                        <div class="d-flex flex-column align-items-center justify-content-center gap-1">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem;">
                                <i class="bi bi-camera-fill"></i>
                            </div>
                            <span class="fw-bold text-dark small mt-1">Ambil Foto / Pilih dari Galeri</span>
                            <small class="text-muted extra-small">Kamera HP langsung aktif saat diklik</small>
                        </div>
                    </div>

                    <!-- Image Preview -->
                    <div class="preview-wrapper mt-2" id="preview_box">
                        <img src="" id="foto_preview" class="preview-img" alt="Preview Foto Bukti">
                        <button type="button" class="preview-overlay-btn" onclick="resetFoto()">
                            <i class="bi bi-trash-fill text-danger me-1"></i> Hapus / Ganti
                        </button>
                    </div>
                </div>

                <!-- 5. Tingkat Urgensi -->
                <div class="mb-4">
                    <label class="step-label outfit">
                        <span class="step-num">5</span>
                        <span>Tingkat Urgensi</span>
                    </label>
                    <div class="row g-2">
                        <div class="col-4">
                            <input type="radio" class="d-none urg-radio" name="urgensi" id="urg_sedang" value="sedang" checked>
                            <label class="urg-card-label urg-sedang d-block w-100" for="urg_sedang">
                                🟡 Biasa
                                <small class="d-block extra-small text-muted fw-normal mt-0.5">Jadwal Rutin</small>
                            </label>
                        </div>
                        <div class="col-4">
                            <input type="radio" class="d-none urg-radio" name="urgensi" id="urg_tinggi" value="tinggi">
                            <label class="urg-card-label urg-tinggi d-block w-100" for="urg_tinggi">
                                🟠 Perlu Cepat
                                <small class="d-block extra-small text-muted fw-normal mt-0.5">Hari Ini</small>
                            </label>
                        </div>
                        <div class="col-4">
                            <input type="radio" class="d-none urg-radio" name="urgensi" id="urg_darurat" value="darurat">
                            <label class="urg-card-label urg-darurat d-block w-100" for="urg_darurat">
                                🔴 Mendesak!
                                <small class="d-block extra-small text-muted fw-normal mt-0.5">Segera!</small>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 6. Identitas Pelapor & Mode Anonim -->
                <div class="anonim-box mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-lock-fill text-success fs-5"></i>
                            <span class="fw-bold small outfit text-dark">Mode Anonim (Rahasia)</span>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" name="is_anonim" id="is_anonim" value="1" onchange="toggleAnonim(this)" style="cursor: pointer; width: 2.5em; height: 1.3em;">
                        </div>
                    </div>

                    <div id="identitas_fields">
                        <p class="text-muted extra-small mb-2" style="font-size: 0.72rem;">
                            Aktifkan toggle di atas jika Anda ingin melapor tanpa mencantumkan identitas sama sekali.
                        </p>
                        <?php if ($is_logged_in): ?>
                        <div class="d-flex align-items-center gap-2 mb-2 p-2 bg-white rounded-3 border">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 extra-small fw-bold">
                                <?= $user_role_display ?>
                            </span>
                            <span class="fw-bold small text-dark"><?= htmlspecialchars($user_nama) ?></span>
                            <input type="hidden" name="nama_pelapor" value="<?= htmlspecialchars($user_nama) ?>">
                        </div>
                        <?php else: ?>
                        <div class="mb-2">
                            <input type="text" name="nama_pelapor" id="nama_pelapor" class="form-control" 
                                   placeholder="Nama Anda (Boleh dikosongkan)">
                        </div>
                        <?php endif; ?>
                        
                        <div>
                            <input type="tel" inputmode="numeric" name="kontak" class="form-control" 
                                   placeholder="No WhatsApp (Opsional, untuk info penanganan)">
                        </div>
                    </div>

                    <div id="anonim_notice" class="extra-small text-success fw-semibold p-2 bg-success bg-opacity-10 rounded-3 mt-2" style="display: none;">
                        <i class="bi bi-shield-check me-1"></i> Mode Anonim Aktif: Laporan ini terkirim 100% rahasia tanpa nama, akun, atau nomor telepon.
                    </div>
                </div>

                <!-- 7. Submit Button -->
                <button type="submit" class="btn btn-kirim outfit" id="btnSubmit">
                    <i class="bi bi-send-fill"></i>
                    <span>Kirim Laporan Sekarang</span>
                </button>
            </form>
        </div>

        <!-- Footer Links -->
        <div class="text-center mt-3 mb-2">
            <a href="<?= base_url('lapor/poster_qr') ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1.5 fw-bold shadow-xs extra-small d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-qr-code-scan"></i> Cetak Poster QR (A4)
            </a>
            <div class="text-muted extra-small mt-2" style="font-size: 0.72rem;">
                &copy; <?= date('Y') ?> SASTI SIAGA PATAS &bull; SMAN 4 Tasikmalaya
            </div>
        </div>
    </div>

    <!-- JavaScript Mobile Enhancements -->
    <script>
        function setArea(nama, element) {
            document.getElementById('area_nama').value = nama;
            document.querySelectorAll('.quick-pill').forEach(p => p.classList.remove('active'));
            if (element) element.classList.add('active');
            if (navigator.vibrate) navigator.vibrate(20);
        }

        function onCategoryChange(kat) {
            if (navigator.vibrate) navigator.vibrate(25);
            // Auto preset placeholder jika area masih kosong
            const areaInput = document.getElementById('area_nama');
            if (!areaInput.value.trim()) {
                if (kat === 'toilet') areaInput.placeholder = 'Contoh: Toilet Siswa Putra Lt. 2';
                else if (kat === 'kebersihan') areaInput.placeholder = 'Contoh: Halaman Depan, Koridor, Kantin';
                else if (kat === 'kerusakan') areaInput.placeholder = 'Contoh: Pintu Kelas X-1, Lampu Koridor';
            }
        }

        function toggleAnonim(el) {
            const fields = document.getElementById('identitas_fields');
            const notice = document.getElementById('anonim_notice');
            if (el.checked) {
                fields.style.display = 'none';
                notice.style.display = 'block';
            } else {
                fields.style.display = 'block';
                notice.style.display = 'none';
            }
            if (navigator.vibrate) navigator.vibrate(20);
        }

        const fotoInput = document.getElementById('foto_input');
        const fotoPreview = document.getElementById('foto_preview');
        const cameraBox = document.getElementById('camera_box');
        const previewBox = document.getElementById('preview_box');

        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    fotoPreview.src = evt.target.result;
                    previewBox.style.display = 'block';
                    cameraBox.style.display = 'none';
                }
                reader.readAsDataURL(file);
                if (navigator.vibrate) navigator.vibrate(30);
            }
        });

        function resetFoto() {
            fotoInput.value = '';
            fotoPreview.src = '';
            previewBox.style.display = 'none';
            cameraBox.style.display = 'block';
            if (navigator.vibrate) navigator.vibrate(20);
        }

        document.getElementById('formLapor').addEventListener('submit', function(e) {
            const area = document.getElementById('area_nama').value.trim();
            if (!area) {
                e.preventDefault();
                alert('Silakan isi nama area atau lokasi yang ingin dilaporkan.');
                document.getElementById('area_nama').focus();
                return;
            }

            const btn = document.getElementById('btnSubmit');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim Laporan...';
            btn.disabled = true;
            if (navigator.vibrate) navigator.vibrate([30, 50, 30]);
        });
    </script>
</body>
</html>