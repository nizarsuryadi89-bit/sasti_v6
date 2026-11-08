<div class="mb-5 reveal" style="animation-delay: 0.5s;">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark mb-1">LAYANAN ADMINISTRASI</h2>
        <p class="text-muted">Akses cepat ke berbagai layanan pendidikan SMAN 4 Tasikmalaya</p>
    </div>
    
    <style>
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 1.5rem;
        }

        .service-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 28px;
            padding: 2rem 1.5rem;
            text-decoration: none;
            color: inherit;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #e2e8f0;
        }

        .service-card .card-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
        }

        .service-card:hover .card-icon-wrapper {
            transform: scale(1.1);
        }

        .service-card .service-title {
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            line-height: 1.2;
            color: #0f172a;
            text-transform: uppercase;
        }

        .service-card .service-desc {
            font-size: 0.825rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 0;
            opacity: 0.8;
        }

        /* Colors */
        .color-uks { color: #ef4444; background: #fef2f2; }
        .color-ramadhan { color: #059669; background: #ecfdf5; }
        .color-perpus { color: #2563eb; background: #eff6ff; }
        .color-kantin { color: #d97706; background: #fffbeb; }
        .color-money { color: #10b981; background: #f0fdf4; }
        .color-izin { color: #dc2626; background: #fef2f2; }
        .color-reward { color: #0891b2; background: #ecfeff; }
        .color-alumni { color: #475569; background: #f8fafc; }
        .color-rfid { color: #7c3aed; background: #f5f3ff; }
        .color-learning { color: #6366f1; background: #f5f3ff; }
    </style>

    <div class="services-grid">
        <a href="<?= base_url('akademik') ?>" class="service-card"
            style="border: 2px solid #6366f1; background: linear-gradient(to bottom right, #ffffff, #f5f3ff);">
            <div class="card-icon-wrapper color-learning shadow-sm"><i class="bi bi-mortarboard-fill"></i></div>
            <h3 class="service-title text-primary">E-Learning</h3>
            <p class="service-desc fw-medium text-dark">Akses materi pembelajaran, tugas daring, dan kuis interaktif
                siswa secara terintegrasi.</p>
        </a>
        <a href="<?= base_url('jurnal_ramadhan/statistik') ?>" class="service-card">
            <div class="card-icon-wrapper color-ramadhan"><i class="bi bi-moon-stars-fill"></i></div>
            <h3 class="service-title">Jurnal Ramadhan</h3>
            <p class="service-desc">Laporan harian ibadah, infak (Poe Ibu), dan aksi ekologi ramadhan digital.</p>
        </a>
        <a href="<?= base_url('perpus') ?>" class="service-card">
            <div class="card-icon-wrapper color-perpus"><i class="bi bi-book-fill"></i></div>
            <h3 class="service-title">E-Perpus</h3>
            <p class="service-desc">Sistem manajemen perpustakaan digital untuk akses referensi belajar siswa.</p>
        </a>
        <a href="<?= base_url('kantin') ?>" class="service-card">
            <div class="card-icon-wrapper color-kantin"><i class="bi bi-cup-hot-fill"></i></div>
            <h3 class="service-title">E-Kantin</h3>
            <p class="service-desc">Kemudahan transaksi pembelian makanan dan minuman di lingkungan sekolah.</p>
        </a>
        <a href="<?= base_url('emoney') ?>" class="service-card">
            <div class="card-icon-wrapper color-money"><i class="bi bi-cash-stack"></i></div>
            <h3 class="service-title">E-Money</h3>
            <p class="service-desc">Sistem dompet digital untuk pembayaran cashless di area sekolah.</p>
        </a>
        <a href="<?= base_url('surat/pengajuan_public') ?>" class="service-card">
            <div class="card-icon-wrapper color-izin"><i class="bi bi-file-earmark-text-fill"></i></div>
            <h3 class="service-title">Pengajuan Izin</h3>
            <p class="service-desc">Akses pengajuan kartu izin atau dispensasi secara cepat (Tanpa Login).</p>
        </a>
        <a href="<?= base_url('pelanggaran/laporan_pelanggaran_reward') ?>" class="service-card">
            <div class="card-icon-wrapper color-reward"><i class="bi bi-award-fill"></i></div>
            <h3 class="service-title">Reward & Punishment</h3>
            <p class="service-desc">Monitoring riwayat apresiasi dan catatan kedisiplinan siswa.</p>
        </a>
        <a href="<?= base_url('alumni') ?>" class="service-card">
            <div class="card-icon-wrapper color-alumni"><i class="bi bi-mortarboard-fill"></i></div>
            <h3 class="service-title">E-Alumni</h3>
            <p class="service-desc">Penelusuran data alumni dan informasi karir pasca sekolah.</p>
        </a>
        <a href="<?= site_url('absensi') ?>" class="service-card">
            <div class="card-icon-wrapper color-rfid"><i class="bi bi-person-bounding-box"></i></div>
            <h3 class="service-title">Absensi Wajah</h3>
            <p class="service-desc">Portal verifikasi kehadiran menggunakan wajah.</p>
        </a>
        <a href="<?= site_url('uks') ?>" class="service-card"
            style="border: 2px solid #ef4444; background: linear-gradient(to bottom right, #ffffff, #fff5f5);">
            <div class="card-icon-wrapper color-uks shadow-sm"><i class="bi bi-heart-pulse-fill"></i></div>
            <h3 class="service-title text-danger">UKS Digital</h3>
            <p class="service-desc fw-medium text-dark">Portal pelayanan medis sekolah, manajemen rekam medis & stok
                obat terpantau.</p>
        </a>
        <a href="<?= base_url('PatasAI') ?>" class="service-card"
            style="border: 2px solid #8b5cf6; background: linear-gradient(to bottom right, #ffffff, #f5f3ff);">
            <div class="card-icon-wrapper shadow-sm" style="color: #8b5cf6; background: #ede9fe;"><i class="bi bi-robot"></i></div>
            <h3 class="service-title" style="color: #8b5cf6;">PatasAI Assistant</h3>
            <p class="service-desc fw-medium text-dark">Asisten cerdas berbasis AI untuk analisis data dan operasional sekolah.</p>
        </a>
        <a href="#modalInboxGuru" data-bs-toggle="modal" class="service-card"
            style="border: 2px solid #8e44ad; background: linear-gradient(to bottom right, #ffffff, #fdf4ff);">
            <div class="card-icon-wrapper shadow-sm" style="color: #8e44ad; background: #f3e8ff;">
                <i class="bi bi-envelope-paper-fill"></i>
                <?php if(isset($unread_pesan_guru) && $unread_pesan_guru > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.8rem; margin-top: 15px; margin-left: -15px;">
                        <?= $unread_pesan_guru ?>
                    </span>
                <?php endif; ?>
            </div>
            <h3 class="service-title" style="color: #8e44ad;">Kotak Masuk DM</h3>
            <p class="service-desc fw-medium text-dark">Membaca dan membalas pesan (DM) masuk dari siswa.</p>
        </a>
    </div>
</div>
