
    
    <style>
        .pengguna-body {
            background: #f8fafc;
            min-height: 100vh;
            padding: 1.5rem;
            font-family: 'Inter', sans-serif;
        }
        :root {
            --primary-navy: #1e293b;
            --secondary-blue: #3b82f6;
            --accent-gold: #f59e0b;
            --card-bg: #ffffff;
            --card-radius: 16px;
        }

        .kartu-preview {
            background: white;
            border-radius: var(--card-radius);
            overflow: hidden;
            width: 100%;
            border: none;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }
        
        .kartu-preview:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.08);
        }

        .preview-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, #334155 100%);
            height: 70px;
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
            padding: 10px;
            position: relative;
        }

        .preview-header::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; width: 100%; height: 4px;
            background: linear-gradient(to right, var(--secondary-blue), var(--accent-gold));
        }

        .preview-body {
            padding: 0 16px 16px;
            text-align: center;
        }

        .preview-photo {
            width: 80px;
            height: 80px;
            background: #f8f9fa;
            border-radius: 50%;
            margin: -40px auto 12px;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .preview-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-info {
            margin-top: 5px;
        }

        .preview-nama {
            font-size: 14px;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            color: #1e293b;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 40px;
            line-height: 1.4;
        }

        .preview-nis {
            font-size: 11px;
            color: #64748b;
            font-weight: 700;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .preview-kelas {
            font-size: 11px;
            font-weight: 800;
            color: var(--secondary-blue);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Outfit', sans-serif;
        }

        .preview-actions {
            border-top: 1px dashed #e2e8f0;
            padding: 12px 16px;
            background: #f8fafc;
        }

        .btn-preview-print {
            background: #eff6ff;
            color: var(--secondary-blue);
            border: none;
            width: 100%;
            padding: 8px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-preview-print:hover {
            background: var(--secondary-blue);
            color: white;
            transform: scale(1.02);
        }

        /* Badge for Rombel */
        .rombel-indicator {
            font-size: 9px;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 4px 8px;
            border-radius: 20px;
            backdrop-filter: blur(4px);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
.action-buttons {
            margin-top: 15px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .kartu-item:hover .action-buttons {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-premium {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 13px;
            box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3);
            transition: all 0.3s ease;
        }

        .btn-premium:hover {
            color: white;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(30, 60, 114, 0.4);
        }

        @media print {
            .no-print { display: none !important; }
            .kartu-siswa {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                margin: 10px !important;
                break-inside: avoid;
            }
        }

        /* Entry Animation */
        .kartu-item {
            animation: cardEntrance 0.7s cubic-bezier(0.23, 1, 0.32, 1) both;
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(40px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Animation improvements */
        .kartu-item {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .kartu-item:nth-child(1) { animation-delay: 0.1s; }
        .kartu-item:nth-child(2) { animation-delay: 0.2s; }
        .kartu-item:nth-child(3) { animation-delay: 0.3s; }
        .kartu-item:nth-child(4) { animation-delay: 0.4s; }
        .kartu-item:nth-child(5) { animation-delay: 0.5s; }
        .kartu-item:nth-child(6) { animation-delay: 0.6s; }
        
        /* Hover effects for interactive elements */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .form-control:hover, .form-select:hover {
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102,126,234,0.1);
        }
        
        /* Loading animation */
        .spinner-border {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Card hover effects */
        .kartu-siswa {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .kartu-siswa:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }
        
        /* Logo animations */
        .logo-kiri, .logo-kanan {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .logo-kiri:hover, .logo-kanan:hover {
            transform: scale(1.15) rotate(5deg);
        }
        
        /* Photo hover effect */
        .foto-siswa {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .foto-siswa:hover {
            transform: scale(1.08);
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        }
        
        /* Info section hover */
        .info-siswa {
            transition: all 0.3s ease;
        }
        
        .info-siswa:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        /* Card improvements */
        .info-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            border: none;
            overflow: hidden;
        }
        
        .pagination-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            border: none;
        }
        
        /* Modern Header Title */
        .header-title {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 2.5rem 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }
        
        .header-title::before {
            content: '';
            position: absolute;
            top: -50%; right: -10%;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(59,130,246,0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .header-title h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }

        .search-container {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .form-control, .form-select {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .form-control:focus, .form-select:focus {
            background-color: white;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            padding: 0.75rem 1rem;
        }
    </style>
<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <div class="d-flex justify-content-md-end no-print">
        <a href="<?= site_url('siswa') ?>" class="btn btn-light fw-bold text-dark border shadow-sm" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Kartu Pelajar Digital 🪪',
        'subtitle' => 'Sistem Manajemen Kartu Identitas Siswa SMAN 4 Tasikmalaya',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Search dan Filter -->
    <div class="row mb-4 no-print">
        <div class="col-12">
            <div class="search-container">
                <form id="searchForm" method="GET" action="<?= site_url('siswa/kartu_siswa') ?>">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-4 col-md-12">
                            <label for="searchSiswa" class="form-label fw-bold text-dark small text-uppercase letter-spacing-1">
                                <i class="bi bi-search me-2 text-primary"></i>Pencarian Siswa
                            </label>
                            <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                <span class="input-group-text bg-primary text-white border-primary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" id="searchSiswa" name="search" class="form-control border-primary" 
                                       placeholder="Ketik nama atau NIS siswa..." 
                                       value="<?= htmlspecialchars(isset($search) ? $search : '') ?>" style="background: white;">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <label for="filterRombel" class="form-label fw-bold text-dark small text-uppercase letter-spacing-1">
                                <i class="bi bi-diagram-3 me-2 text-info"></i>Filter Rombel
                            </label>
                            <select id="filterRombel" name="rombel" class="form-select shadow-sm" onchange="this.form.submit()" style="background: white;">
                                <option value="">Semua Rombel</option>
                                <?php if (!empty($rombel)): ?>
                                    <?php foreach ($rombel as $r): ?>
                                        <option value="<?= $r->rombel_id ?>" <?= ($rombel_filter == $r->rombel_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($r->rombel_nama) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label for="perPageSelect" class="form-label fw-bold text-dark small text-uppercase letter-spacing-1">
                                <i class="bi bi-list-ul me-2 text-secondary"></i>Per Halaman
                            </label>
                            <select id="perPageSelect" class="form-select shadow-sm" onchange="changePerPage(this.value)" style="background: white;">
                                <option value="6" <?= ($per_page == 6) ? 'selected' : '' ?>>6 Kartu</option>
                                <option value="12" <?= ($per_page == 12) ? 'selected' : '' ?>>12 Kartu</option>
                                <option value="24" <?= ($per_page == 24) ? 'selected' : '' ?>>24 Kartu</option>
                                <option value="48" <?= ($per_page == 48) ? 'selected' : '' ?>>48 Kartu</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <div class="d-flex gap-2 h-100">
                                <button type="submit" class="btn btn-primary flex-fill rounded-3 shadow-sm py-2">
                                    <i class="bi bi-search d-xl-none"></i> <span class="d-none d-xl-inline">Cari</span>
                                </button>
                                <button type="button" id="cetakSemua" class="btn btn-success flex-fill rounded-3 shadow-sm py-2" title="Cetak Semua">
                                    <i class="bi bi-printer"></i> <span class="d-none d-xl-inline">Cetak</span>
                                </button>
                                <button type="button" onclick="window.location.href='<?= site_url('siswa/kartu_siswa') ?>'" class="btn btn-light border flex-fill rounded-3 shadow-sm py-2" title="Reset">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Pagination -->
    <div class="mb-4 no-print">
        <div class="info-card">
            <div class="card-body p-4">
                <div class="alert bg-primary bg-opacity-10 border-0 mb-0 rounded-4">
                    <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-info-circle-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold outfit text-primary">Informasi Tampilan</h6>
                                <p class="mb-0 small text-muted">Menampilkan <strong class="text-primary"><?= count($siswa) ?></strong> dari <strong class="text-primary"><?= $total_rows ?></strong> kartu siswa</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center ms-5 ps-2">
                            <span class="badge bg-white text-primary border border-primary-subtle me-2 rounded-pill px-3 py-2 shadow-sm">
                                <i class="bi bi-file-earmark-text me-1"></i>
                                Halaman <?= ($current_page / $per_page) + 1 ?> dari <?= ceil($total_rows / $per_page) ?>
                            </span>
                            <span class="badge bg-white text-success border border-success-subtle rounded-pill px-3 py-2 shadow-sm">
                                <i class="bi bi-lightning-fill me-1"></i>
                                <?= $per_page ?> kartu/hal
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end mt-3 mt-md-0">
                        <?php if ($search || $rombel_filter): ?>
                            <div class="mb-2">
                                <small class="text-muted fw-bold text-uppercase letter-spacing-1" style="font-size: 0.7rem;">Filter Aktif:</small>
                            </div>
                            <?php if ($search): ?>
                                <span class="badge bg-warning text-dark me-1 rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-search me-1"></i>
                                    "<?= htmlspecialchars($search) ?>"
                                </span>
                            <?php endif; ?>
                            <?php if ($rombel_filter): ?>
                                <?php 
                                $rombel_nama = '';
                                if (!empty($rombel)) {
                                    foreach ($rombel as $r) {
                                        if ($r->rombel_id == $rombel_filter) {
                                            $rombel_nama = $r->rombel_nama;
                                            break;
                                        }
                                    }
                                }
                                ?>
                                <span class="badge bg-info text-dark rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-diagram-3 me-1"></i>
                                    <?= htmlspecialchars($rombel_nama) ?>
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="badge bg-light text-muted border rounded-pill px-3 py-2">
                                <i class="bi bi-funnel me-1"></i>
                                Tanpa Filter
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Kartu Siswa -->
    <div class="row g-3" id="daftarKartu">
        <?php if (!empty($siswa)): ?>
            <?php foreach ($siswa as $row): ?>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3 kartu-item">
                    <div class="kartu-preview">
                        <!-- Header Bar -->
                        <div class="preview-header">
                            <span class="rombel-indicator">
                                <i class="bi bi-tag-fill me-1"></i>
                                <?= htmlspecialchars($row->rombel_nama ?? $row->kelas) ?>
                            </span>
                        </div>
                        
                        <!-- Body -->
                        <div class="preview-body">
                            <div class="preview-photo">
                                <?php if (!empty($row->foto) && file_exists('./assets/foto_siswa/' . $row->foto)): ?>
                                    <img src="<?= base_url('assets/foto_siswa/' . htmlspecialchars($row->foto)) ?>" 
                                         alt="<?= htmlspecialchars($row->nama) ?>">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center h-100 bg-white text-muted">
                                        <i class="bi bi-person-fill" style="font-size: 2.5rem; color: #cbd5e1;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="preview-info">
                                <div class="preview-nama" title="<?= htmlspecialchars($row->nama) ?>">
                                    <?= htmlspecialchars($row->nama) ?>
                                </div>
                                <div class="preview-nis">
                                    <?= htmlspecialchars($row->nim) ?>
                                </div>
                                <div class="preview-kelas">
                                    <i class="bi bi-mortarboard-fill me-1"></i>
                                    <?= htmlspecialchars($row->rombel_nama ?? $row->kelas) ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="preview-actions">
                            <a href="<?= base_url('siswa/cetak_kartu/' . $row->nim) ?>" class="btn-preview-print">
                                <i class="bi bi-printer-fill"></i>
                                Cetak Kartu
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="info-card">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                        <h5 class="mt-3 mb-2">Tidak Ada Data Ditemukan</h5>
                        <p class="mb-3 text-muted">
                            <?php if ($search || $rombel_filter): ?>
                                Tidak ada siswa yang sesuai dengan filter yang Anda pilih.
                                <br><small>Coba ubah kata kunci pencarian atau pilih rombel yang berbeda.</small>
                            <?php else: ?>
                                Belum ada data siswa yang tersedia dalam sistem.
                                <br><small>Silakan tambahkan data siswa terlebih dahulu.</small>
                            <?php endif; ?>
                        </p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <?php if ($search || $rombel_filter): ?>
                                <button onclick="window.location.href='<?= site_url('siswa/kartu_siswa') ?>'" class="btn btn-outline-primary">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                                </button>
                            <?php endif; ?>
                            <a href="<?= site_url('siswa') ?>" class="btn btn-primary">
                                <i class="bi bi-people me-2"></i>Kelola Data Siswa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (!empty($pagination)): ?>
    <div class="mt-4 no-print">
        <div class="pagination-card">
            <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-speedometer2 text-primary me-2" style="font-size: 1.2rem;"></i>
                            <div>
                                <small class="text-muted d-block">Halaman Saat Ini</small>
                                <span class="fw-bold text-primary"><?= ($current_page / $per_page) + 1 ?> dari <?= ceil($total_rows / $per_page) ?></span>
                            </div>
                        </div>
                        <div class="pagination-container">
                            <?= $pagination ?>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-people text-success me-2" style="font-size: 1.2rem;"></i>
                            <div>
                                <small class="text-muted d-block">Total Siswa</small>
                                <span class="fw-bold text-success"><?= $total_rows ?> siswa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Performance monitoring
    const startTime = performance.now();
    window.addEventListener('load', function() {
        const loadTime = performance.now() - startTime;
        
        // Remove loading indicator if still exists
        const existingLoading = document.getElementById('loadingIndicator');
        if (existingLoading) {
            existingLoading.remove();
        }
    });
    // Auto-submit form when search input changes (with delay)
    const searchInput = document.getElementById('searchSiswa');
    const searchForm = document.getElementById('searchForm');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            // Show loading indicator
            showLoading();
            searchForm.submit();
        }, 1000); // Submit after 1 second of no typing
    });
    
    // Auto-submit form when filter rombel changes
    const filterRombel = document.getElementById('filterRombel');
    filterRombel.addEventListener('change', function() {
        showLoading();
        searchForm.submit();
    });
    
    // Show loading indicator
    function showLoading() {
        const loadingDiv = document.createElement('div');
        loadingDiv.id = 'loadingIndicator';
        loadingDiv.className = 'position-fixed top-50 start-50 translate-middle';
        loadingDiv.style.zIndex = '9999';
        loadingDiv.innerHTML = `
            <div class="d-flex align-items-center bg-white p-3 rounded shadow">
                <div class="spinner-border text-primary me-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="text-primary">Memuat data...</span>
            </div>
        `;
        document.body.appendChild(loadingDiv);
        
        // Auto remove loading after 5 seconds (fallback)
        setTimeout(() => {
            const existingLoading = document.getElementById('loadingIndicator');
            if (existingLoading) {
                existingLoading.remove();
            }
        }, 5000);
    }
    
    // Change per page function
    function changePerPage(value) {
        showLoading();
        
        // Gunakan URLSearchParams untuk menangani parameter dengan lebih baik
        const url = new URL(window.location);
        url.searchParams.set('per_page', value);
        
        // Pertahankan parameter rombel jika ada
        const rombelFilter = document.getElementById('filterRombel').value;
        if (rombelFilter) {
            url.searchParams.set('rombel', rombelFilter);
        }
        
        // Pertahankan parameter search jika ada
        const searchTerm = document.getElementById('searchSiswa').value;
        if (searchTerm) {
            url.searchParams.set('search', searchTerm);
        }
        
        window.location.href = url.toString();
    }
    
    // Cetak kartu individual
    document.querySelectorAll('a[href*="cetak_kartu"]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const nim = href.split('/').pop();
            
            // Konfirmasi cetak
            Swal.fire({
                title: 'Cetak Kartu Siswa?',
                text: 'Apakah Anda yakin ingin mencetak kartu siswa ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Cetak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buka halaman cetak di tab baru
                    window.open(href, '_blank');
                }
            });
        });
    });
    
    // Cetak semua kartu
    const cetakSemuaBtn = document.getElementById('cetakSemua');
    if (cetakSemuaBtn) {
        cetakSemuaBtn.addEventListener('click', function() {
            const filterRombel = document.getElementById('filterRombel').value;
            const searchTerm = document.getElementById('searchSiswa').value;
            
            let url = '<?= site_url('siswa/cetak_kartu') ?>';
            let params = [];
            
            if (filterRombel) {
                params.push('rombel=' + encodeURIComponent(filterRombel));
            }
            
            if (searchTerm) {
                params.push('search=' + encodeURIComponent(searchTerm));
            }
            
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            
            // Hitung jumlah kartu yang akan dicetak
            const totalCards = <?= $total_rows ?>;
            const currentPageCards = <?= count($siswa) ?>;
            
            // Dapatkan nama rombel untuk display
            let rombelNama = 'semua rombel';
            if (filterRombel) {
                const rombelSelect = document.getElementById('filterRombel');
                const selectedOption = rombelSelect.options[rombelSelect.selectedIndex];
                rombelNama = selectedOption.text;
            }
            
            Swal.fire({
                title: 'Cetak Kartu Siswa?',
                text: `Apakah Anda yakin ingin mencetak ${totalCards} kartu siswa dari ${rombelNama}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Cetak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buka halaman cetak kartu di tab baru
                    window.open(url, '_blank');
                }
            });
        });
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + P untuk cetak
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            document.getElementById('cetakSemua').click();
        }
        
        // Ctrl/Cmd + F untuk focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            searchInput.focus();
        }
    });
});
</script>
