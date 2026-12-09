<style>
    .ekskul-detail-page {
        background-color: #f8fafc;
        min-height: 65vh;
    }

    .ekskul-detail-page .web-card {
        background: #ffffff !important;
        border-radius: 18px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05) !important;
        height: auto !important;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .ekskul-detail-page .stat-box {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 16px;
        padding: 1rem 1.25rem;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .ekskul-detail-page .card-section-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0;
    }

    .ekskul-detail-page .empty-state-box {
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 2rem 1.5rem;
        text-align: center;
    }

    .ekskul-detail-page .bph-item {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        transition: all 0.2s ease;
    }

    .ekskul-detail-page .bph-item:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
</style>

<!-- HERO HEADER BANNER -->
<section class="web-hero-sub py-5"
    style="background: linear-gradient(135deg, #001744 0%, #002b80 100%); position: relative; overflow: hidden;">
    <div class="container-xl position-relative" style="z-index: 2;">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>"
                        class="text-white text-opacity-75 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('web/ekskul') ?>"
                        class="text-white text-opacity-75 text-decoration-none">Ekstrakurikuler</a></li>
                <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">
                    <?= htmlspecialchars($ekskul->ekskul_nama) ?></li>
            </ol>
        </nav>

        <?php
        $nama_upper = strtoupper($ekskul->ekskul_nama);
        $icon = 'bi-compass-fill';
        $tag = 'Ekstrakurikuler';
        $tag_class = 'bg-primary';

        if (in_array($nama_upper, ['OSIS', 'MPK', 'POLSIS', 'PASKIBRA', 'PRAMUKA'])) {
            $icon = 'bi-shield-check';
            $tag = 'Organisasi & Kepemimpinan';
            $tag_class = 'bg-danger';
        } elseif (strpos($nama_upper, 'BASKET') !== false || strpos($nama_upper, 'VOLLEY') !== false || strpos($nama_upper, 'FUTSAL') !== false || strpos($nama_upper, 'TANGKIS') !== false || strpos($nama_upper, 'BOXING') !== false) {
            $icon = 'bi-trophy-fill';
            $tag = 'Olahraga & Prestasi';
            $tag_class = 'bg-warning text-dark';
        } elseif (in_array($nama_upper, ['BKC', 'TAEKWONDO', 'PERISAI DIRI'])) {
            $icon = 'bi-lightning-charge-fill';
            $tag = 'Bela Diri & Karakter';
            $tag_class = 'bg-dark text-white';
        } elseif (strpos($nama_upper, 'TARI') !== false || strpos($nama_upper, 'DIKSI') !== false || strpos($nama_upper, 'EKSKAL') !== false) {
            $icon = 'bi-palette-fill';
            $tag = 'Seni & Budaya';
            $tag_class = 'bg-info text-dark';
        } elseif (strpos($nama_upper, 'IRMA') !== false || strpos($nama_upper, 'PIJAR') !== false) {
            $icon = 'bi-moon-stars-fill';
            $tag = 'Kerohanian & Keagamaan';
            $tag_class = 'bg-success';
        } elseif (strpos($nama_upper, 'COMPUTER') !== false || strpos($nama_upper, 'ENGLISH') !== false || strpos($nama_upper, 'DEUTSCH') !== false || strpos($nama_upper, 'ILMIAH') !== false) {
            $icon = 'bi-cpu-fill';
            $tag = 'Akademik & Riset';
            $tag_class = 'bg-primary';
        } elseif (strpos($nama_upper, 'SAPALA') !== false || strpos($nama_upper, 'PMR') !== false) {
            $icon = 'bi-heart-pulse-fill';
            $tag = 'Kemanusiaan & Lingkungan';
            $tag_class = 'bg-danger';
        }
        ?>

        <div class="row align-items-center g-4">
            <!-- Logo Ekskul -->
            <div class="col-auto">
                <div class="rounded-4 bg-white p-3 shadow d-flex align-items-center justify-content-center"
                    style="width: 105px; height: 105px;">
                    <?php 
                    $detail_logo_url = '';
                    if (!empty($ekskul->logo)) {
                        if (strpos($ekskul->logo, 'http') === 0) {
                            $detail_logo_url = $ekskul->logo;
                        } elseif (strpos($ekskul->logo, 'assets/') === 0) {
                            $detail_logo_url = 'https://siaga.sman4-tsm.sch.id/' . ltrim($ekskul->logo, '/');
                        } else {
                            $detail_logo_url = 'https://siaga.sman4-tsm.sch.id/assets/img/ekskul/' . ltrim($ekskul->logo, '/');
                        }
                    }
                    ?>
                    <?php if (!empty($detail_logo_url)): ?>
                        <img src="<?= $detail_logo_url ?>"
                            alt="<?= htmlspecialchars($ekskul->ekskul_nama) ?>" class="img-fluid"
                            width="75" height="75" loading="lazy" decoding="async"
                            style="max-height: 75px; max-width: 75px; object-fit: contain;"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                        <i class="bi <?= $icon ?> display-5 text-primary" style="display: none;"></i>
                    <?php else: ?>
                        <i class="bi <?= $icon ?> display-5 text-primary"></i>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Header Info -->
            <div class="col">
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge <?= $tag_class ?> rounded-pill px-3 py-1 fw-bold" style="font-size: 0.72rem;">
                        <?= $tag ?>
                    </span>
                    <span
                        class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 rounded-pill px-3 py-1 fw-semibold"
                        style="font-size: 0.72rem;">
                        <i class="bi bi-check-circle-fill me-1 text-success"></i> Aktif Beroperasi
                    </span>
                </div>
                <h1 class="text-white fw-bold display-6 mb-2" style="font-size: clamp(1.8rem, 3.5vw, 2.4rem);">
                    <?= htmlspecialchars($ekskul->ekskul_nama) ?></h1>
                <p class="text-light opacity-75 mb-0" style="max-width: 750px; font-size: 0.95rem;">
                    <?= !empty($ekskul->ekskul_deskripsi) ? htmlspecialchars($ekskul->ekskul_deskripsi) : 'Kegiatan ekstrakurikuler resmi di bawah naungan SMA Negeri 4 Tasikmalaya.' ?>
                </p>
            </div>
        </div>

        <!-- Quick Stats Cards Row -->
        <div class="row g-3 mt-3 pt-2">
            <div class="col-6 col-md-3">
                <a href="#daftar-anggota" class="text-decoration-none d-block">
                    <div class="stat-box transition-hover" style="cursor: pointer;">
                        <small class="text-white-50 d-block" style="font-size: 0.75rem;">Anggota Aktif (TA Berjalan) <i class="bi bi-arrow-down-short text-warning"></i></small>
                        <div class="h4 text-warning fw-bold mb-0 mt-1">
                            <i class="bi bi-people-fill me-1"></i> <?= number_format($jumlah_anggota) ?> <span
                                class="fs-6 fw-normal text-white">Siswa</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <small class="text-white-50 d-block" style="font-size: 0.75rem;">Prestasi Terarsip</small>
                    <div class="h4 text-warning fw-bold mb-0 mt-1">
                        <i class="bi bi-trophy-fill me-1"></i> <?= count($prestasi) ?> <span
                            class="fs-6 fw-normal text-white">Capaian</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <small class="text-white-50 d-block" style="font-size: 0.75rem;">Program Kerja</small>
                    <div class="h4 text-warning fw-bold mb-0 mt-1">
                        <i class="bi bi-calendar2-check-fill me-1"></i> <?= count($proker) ?> <span
                            class="fs-6 fw-normal text-white">Agenda</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <small class="text-white-50 d-block" style="font-size: 0.75rem;">Jadwal Rutin</small>
                    <div class="h5 text-white fw-bold mb-0 mt-1 text-truncate"
                        title="<?= htmlspecialchars($ekskul->ekskul_jadwal ?: '-') ?>">
                        <i class="bi bi-clock-fill text-warning me-1"></i>
                        <?= htmlspecialchars($ekskul->ekskul_jadwal ?: 'Belum diset') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT SECTION -->
<main class="ekskul-detail-page py-5">
    <div class="container-xl">
        <div class="row g-4 align-items-start">
            <!-- ================= KOLOM UTAMA (KIRI - 8 KOLOM) ================= -->
            <div class="col-lg-8">
                <!-- 1. Profil & Visi Misi -->
                <div class="web-card p-4 p-md-5">
                    <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center"
                            style="width: 38px; height: 38px;">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                        </div>
                        <h4 class="card-section-title">Profil & Informasi Kegiatan</h4>
                    </div>

                    <?php
                    $deskripsi_konten = !empty($ekskul->deskripsi) ? $ekskul->deskripsi : (!empty($ekskul->ekskul_deskripsi) ? $ekskul->ekskul_deskripsi : '');
                    ?>

                    <?php if (!empty($deskripsi_konten)): ?>
                        <div class="text-secondary lh-lg mb-4" style="font-size: 1rem; text-align: justify;">
                            <?= nl2br(htmlspecialchars($deskripsi_konten)) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted fst-italic mb-4">
                            Ekstrakurikuler <?= htmlspecialchars($ekskul->ekskul_nama) ?> adalah salah satu wadah pembinaan
                            minat, bakat, serta kepemimpinan siswa di lingkungan SMA Negeri 4 Tasikmalaya yang aktif
                            menyelenggarakan kegiatan rutin dan pembinaan karakter berkesinambungan.
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($ekskul->ekskul_jadwal)): ?>
                        <div class="p-3 rounded-4 bg-light border d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 44px; height: 44px;">
                                <i class="bi bi-calendar-check-fill fs-5"></i>
                            </div>
                            <div>
                                <strong class="d-block text-dark" style="font-size: 0.9rem;">Waktu & Jadwal Pertemuan /
                                    Latihan</strong>
                                <span class="text-muted small"><?= htmlspecialchars($ekskul->ekskul_jadwal) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Prestasi & Penghargaan -->
                <div class="web-card p-4 p-md-5">
                    <div
                        class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px;">
                                <i class="bi bi-award-fill fs-5"></i>
                            </div>
                            <h4 class="card-section-title">Prestasi & Penghargaan</h4>
                        </div>
                        <span
                            class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-1.5 fw-bold"
                            style="font-size: 0.75rem;">
                            <?= count($prestasi) ?> Prestasi Terarsip
                        </span>
                    </div>

                    <?php if (!empty($prestasi)): ?>
                        <div class="row g-3">
                            <?php foreach ($prestasi as $p): ?>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-4 border bg-white h-100 shadow-sm d-flex align-items-start gap-3">
                                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center p-3 flex-shrink-0"
                                            style="width: 48px; height: 48px; font-size: 1.3rem;">
                                            <i class="bi bi-trophy-fill"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center justify-content-between mb-1 gap-2">
                                                <span class="badge bg-primary rounded-pill px-2.5 py-0.5"
                                                    style="font-size: 0.68rem;">
                                                    <?= htmlspecialchars($p->tingkat) ?>
                                                </span>
                                                <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">
                                                    Tahun <?= htmlspecialchars($p->tahun) ?>
                                                </span>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; line-height: 1.35;">
                                                <?= htmlspecialchars($p->prestasi_nama) ?>
                                            </h6>
                                            <?php if (!empty($p->deskripsi)): ?>
                                                <small class="text-muted d-block mt-1" style="font-size: 0.8rem; line-height: 1.4;">
                                                    <?= htmlspecialchars($p->deskripsi) ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state-box">
                            <i class="bi bi-trophy text-muted opacity-50 display-6 d-block mb-2"></i>
                            <h6 class="fw-semibold text-secondary mb-1">Belum Ada Riwayat Prestasi Terpublikasi</h6>
                            <p class="text-muted small mb-0">Arsip kejuaraan dan penghargaan ekstrakurikuler ini akan
                                otomatis tampil saat tercatat di sistem informasi sekolah.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 3. Program Kerja & Agenda -->
                <div class="web-card p-4 p-md-5">
                    <div
                        class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-info bg-opacity-10 text-info p-2 d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px;">
                                <i class="bi bi-calendar2-week-fill fs-5"></i>
                            </div>
                            <h4 class="card-section-title">Program Kerja & Agenda</h4>
                        </div>
                        <span
                            class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-3 py-1.5 fw-bold"
                            style="font-size: 0.75rem;">
                            <?= count($proker) ?> Program Kerja
                        </span>
                    </div>

                    <?php if (!empty($proker)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-3 py-3" style="width: 40px;">#</th>
                                        <th class="py-3">Program Kerja</th>
                                        <th class="py-3">Waktu Pelaksanaan</th>
                                        <th class="pe-3 py-3 text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($proker as $pr): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold text-muted"><?= $no++ ?></td>
                                            <td>
                                                <?php 
                                                $judul_pr = !empty($pr->judul_proker) ? $pr->judul_proker : (!empty($pr->nama_proker) ? $pr->nama_proker : '-');
                                                $desc_pr  = !empty($pr->deskripsi) ? $pr->deskripsi : (!empty($pr->tujuan) ? $pr->tujuan : '');
                                                ?>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($judul_pr) ?></div>
                                                <?php if (!empty($desc_pr)): ?>
                                                    <small class="text-muted d-block"><?= htmlspecialchars($desc_pr) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="bi bi-calendar3 me-1 text-primary"></i>
                                                    <?= !empty($pr->tanggal_pelaksanaan) ? date('d M Y', strtotime($pr->tanggal_pelaksanaan)) : '-' ?>
                                                </span>
                                            </td>
                                            <td class="pe-3 text-end">
                                                <?php
                                                $st_badge = 'bg-secondary';
                                                $st_label = $pr->status ?? 'Rencana';
                                                if (strtolower($st_label) === 'terlaksana' || strtolower($st_label) === 'selesai') {
                                                    $st_badge = 'bg-success';
                                                } elseif (strtolower($st_label) === 'berjalan' || strtolower($st_label) === 'proses') {
                                                    $st_badge = 'bg-warning text-dark';
                                                }
                                                ?>
                                                <span class="badge <?= $st_badge ?> rounded-pill px-2.5 py-1 small">
                                                    <?= ucfirst(htmlspecialchars($st_label)) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state-box">
                            <i class="bi bi-calendar-check text-muted opacity-50 display-6 d-block mb-2"></i>
                            <h6 class="fw-semibold text-secondary mb-1">Agenda Program Kerja Belum Diunggah</h6>
                            <p class="text-muted small mb-0">Rincian kalender kegiatan dan program kerja tahunan akan
                                diperbarui oleh pengurus ekskul.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 4. Daftar Anggota Ekskul Aktif -->
                <div class="web-card p-4 p-md-5" id="daftar-anggota">
                    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success p-2 d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px;">
                                <i class="bi bi-people-fill fs-5"></i>
                            </div>
                            <div>
                                <h4 class="card-section-title mb-0">Daftar Anggota Aktif</h4>
                                <small class="text-muted" style="font-size: 0.78rem;">Tahun Ajaran <?= !empty($anggota_list[0]->tahun_ajaran) ? htmlspecialchars($anggota_list[0]->tahun_ajaran) : 'Berjalan' ?> (Tersinkron SASTI)</small>
                            </div>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-bold"
                            style="font-size: 0.75rem;">
                            <?= count($anggota_list) ?> Siswa Terdaftar
                        </span>
                    </div>

                    <?php if (!empty($anggota_list)): ?>
                        <!-- Quick Search Filter Siswa -->
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" id="memberSearch" class="form-control bg-light border-start-0 rounded-end-pill shadow-none py-2" placeholder="Cari nama anggota atau kelas..." style="font-size: 0.85rem;">
                            </div>
                        </div>

                        <!-- Grid Daftar Anggota -->
                        <div class="row g-2.5 row-cols-1 row-cols-sm-2" id="memberList">
                            <?php foreach ($anggota_list as $m): 
                                $inisial = strtoupper(substr(trim($m->nama), 0, 1));
                                $avatar_bg = ($m->jenis_kelamin == 'P' || $m->jenis_kelamin == 'Perempuan') ? '#fdf2f8' : '#eff6ff';
                                $avatar_color = ($m->jenis_kelamin == 'P' || $m->jenis_kelamin == 'Perempuan') ? '#db2777' : '#2563eb';
                                $foto_url = '';
                                if (!empty($m->foto)) {
                                    if (file_exists(FCPATH . 'assets/foto_siswa/' . $m->foto)) {
                                        $foto_url = base_url('assets/foto_siswa/' . $m->foto);
                                    } else {
                                        $foto_url = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . ltrim($m->foto, '/');
                                    }
                                }
                            ?>
                                <div class="col member-item" data-search="<?= strtolower(htmlspecialchars($m->nama . ' ' . $m->rombel_nama . ' ' . $m->nim)) ?>">
                                    <div class="p-2.5 px-3 rounded-3 border bg-white d-flex align-items-center gap-3 h-100 shadow-sm" style="border-color: #f1f5f9 !important;">
                                        <!-- Avatar / Foto -->
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 overflow-hidden shadow-sm"
                                            style="width: 44px; height: 44px; background: <?= $avatar_bg ?>; color: <?= $avatar_color ?>; font-size: 0.95rem; border: 2px solid #ffffff;">
                                            <?php if (!empty($foto_url)): ?>
                                                <img src="<?= $foto_url ?>" alt="<?= htmlspecialchars($m->nama) ?>" class="w-100 h-100" width="44" height="44" loading="lazy" decoding="async" style="object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                                <span style="display: none;"><?= $inisial ?></span>
                                            <?php else: ?>
                                                <span><?= $inisial ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Rincian Siswa -->
                                        <div class="overflow-hidden flex-grow-1">
                                            <strong class="text-dark d-block text-truncate mb-0.5" style="font-size: 0.88rem;" title="<?= htmlspecialchars($m->nama) ?>">
                                                <?= htmlspecialchars($m->nama) ?>
                                            </strong>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 0.68rem;">
                                                    <?= htmlspecialchars($m->rombel_nama) ?>
                                                </span>
                                                <small class="text-muted" style="font-size: 0.72rem;">
                                                    NIS: <?= htmlspecialchars($m->nim) ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pesan Jika Hasil Pencarian Kosong -->
                        <div id="noMatchMember" class="text-center py-4 text-muted d-none">
                            <i class="bi bi-search opacity-25 fs-2 d-block mb-1"></i>
                            <span class="small">Anggota dengan nama atau kelas tersebut tidak ditemukan.</span>
                        </div>
                    <?php else: ?>
                        <div class="empty-state-box">
                            <i class="bi bi-people text-muted opacity-50 display-6 d-block mb-2"></i>
                            <h6 class="fw-semibold text-secondary mb-1">Belum Ada Anggota Aktif Terdaftar</h6>
                            <p class="text-muted small mb-0">Daftar anggota ekskul akan otomatis terisi saat siswa mendaftar dan aktif pada tahun ajaran berjalan.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Navigasi Bawah -->
                <div class="d-flex align-items-center justify-content-between pt-2">
                    <a href="<?= base_url('web/ekskul') ?>"
                        class="btn btn-outline-primary rounded-pill px-4 fw-semibold" style="font-size: 0.9rem;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Ekskul
                    </a>
                    <a href="<?= base_url('web') ?>" class="btn btn-link text-muted text-decoration-none small">
                        Halaman Beranda Utama <i class="bi bi-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- ================= KOLOM SIDEBAR (KANAN - 4 KOLOM) ================= -->
            <div class="col-lg-4">
                <!-- 1. Card Pembina & Pelatih -->
                <div class="web-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-person-badge-fill fs-5"></i>
                        </div>
                        <h5 class="card-section-title" style="font-size: 1.05rem;">Pembina & Pelatih</h5>
                    </div>

                    <!-- Pembina Utama -->
                    <div class="mb-3 p-3 rounded-4 bg-light border border-light-subtle">
                        <span class="badge bg-primary rounded-pill px-2.5 py-1 mb-2 fw-semibold"
                            style="font-size: 0.68rem;">Pembina Utama</span>
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                style="width: 42px; height: 42px; font-size: 1.1rem;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div class="overflow-hidden">
                                <strong class="text-dark d-block text-truncate" style="font-size: 0.88rem;"
                                    title="<?= htmlspecialchars($ekskul->pembina_nama ?? 'Belum Ditentukan') ?>">
                                    <?= htmlspecialchars($ekskul->pembina_nama ?? 'Belum Ditentukan') ?>
                                </strong>
                                <?php if (!empty($ekskul->pembina_nip)): ?>
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">NIP:
                                        <?= htmlspecialchars($ekskul->pembina_nip) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pembina 2 (jika ada) -->
                    <?php if (!empty($ekskul->pembina_2_nama)): ?>
                        <div class="mb-3 p-3 rounded-4 bg-light border border-light-subtle">
                            <span class="badge bg-info text-dark rounded-pill px-2.5 py-1 mb-2 fw-semibold"
                                style="font-size: 0.68rem;">Pembina Pendamping</span>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                    style="width: 42px; height: 42px; font-size: 1.1rem;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <strong class="text-dark d-block text-truncate" style="font-size: 0.88rem;">
                                        <?= htmlspecialchars($ekskul->pembina_2_nama) ?>
                                    </strong>
                                    <?php if (!empty($ekskul->pembina_2_nip)): ?>
                                        <small class="text-muted d-block" style="font-size: 0.72rem;">NIP:
                                            <?= htmlspecialchars($ekskul->pembina_2_nip) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Pelatih / Coach (jika ada) -->
                    <?php if (!empty($ekskul->nama_pelatih)): ?>
                        <div class="p-3 rounded-4 bg-light border border-light-subtle">
                            <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1 mb-2 fw-semibold"
                                style="font-size: 0.68rem;">Pelatih (Coach)</span>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                    style="width: 42px; height: 42px; font-size: 1.1rem;">
                                    <i class="bi bi-whistle-fill"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <strong class="text-dark d-block text-truncate" style="font-size: 0.88rem;">
                                        <?= htmlspecialchars($ekskul->nama_pelatih) ?>
                                    </strong>
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">Instruktur / Pelatih
                                        Ahli</small>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Card Pengurus Siswa (BPH) -->
                <div class="web-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 d-flex align-items-center justify-content-center"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-people-fill fs-5"></i>
                        </div>
                        <h5 class="card-section-title" style="font-size: 1.05rem;">Badan Pengurus Siswa</h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <!-- Ketua Umum -->
                        <div class="bph-item">
                            <div class="overflow-hidden">
                                <small class="text-muted text-uppercase fw-bold d-block"
                                    style="font-size: 0.68rem; letter-spacing: 0.5px;">Ketua Umum</small>
                                <strong class="text-dark d-block text-truncate" style="font-size: 0.88rem;">
                                    <?= !empty($pengurus->ketua) ? htmlspecialchars($pengurus->ketua->nama) : '<span class="text-muted fst-italic">Belum diset</span>' ?>
                                </strong>
                                <?php if (!empty($pengurus->ketua->rombel_nama)): ?>
                                    <small class="text-primary fw-semibold d-block"
                                        style="font-size: 0.72rem;"><?= htmlspecialchars($pengurus->ketua->rombel_nama) ?></small>
                                <?php endif; ?>
                            </div>
                            <span
                                class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1 small fw-bold">Ketua</span>
                        </div>

                        <!-- Wakil Ketua -->
                        <?php if (!empty($pengurus->wakil)): ?>
                            <div class="bph-item">
                                <div class="overflow-hidden">
                                    <small class="text-muted text-uppercase fw-bold d-block"
                                        style="font-size: 0.68rem; letter-spacing: 0.5px;">Wakil Ketua</small>
                                    <strong class="text-dark d-block text-truncate"
                                        style="font-size: 0.88rem;"><?= htmlspecialchars($pengurus->wakil->nama) ?></strong>
                                    <?php if (!empty($pengurus->wakil->rombel_nama)): ?>
                                        <small class="text-primary fw-semibold d-block"
                                            style="font-size: 0.72rem;"><?= htmlspecialchars($pengurus->wakil->rombel_nama) ?></small>
                                    <?php endif; ?>
                                </div>
                                <span
                                    class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2.5 py-1 small fw-bold">Wakil</span>
                            </div>
                        <?php endif; ?>

                        <!-- Sekretaris -->
                        <?php if (!empty($pengurus->sekretaris)): ?>
                            <div class="bph-item">
                                <div class="overflow-hidden">
                                    <small class="text-muted text-uppercase fw-bold d-block"
                                        style="font-size: 0.68rem; letter-spacing: 0.5px;">Sekretaris</small>
                                    <strong class="text-dark d-block text-truncate"
                                        style="font-size: 0.88rem;"><?= htmlspecialchars($pengurus->sekretaris->nama) ?></strong>
                                    <?php if (!empty($pengurus->sekretaris->rombel_nama)): ?>
                                        <small class="text-primary fw-semibold d-block"
                                            style="font-size: 0.72rem;"><?= htmlspecialchars($pengurus->sekretaris->rombel_nama) ?></small>
                                    <?php endif; ?>
                                </div>
                                <span
                                    class="badge bg-info bg-opacity-10 text-info rounded-pill px-2.5 py-1 small fw-bold">Sekretaris</span>
                            </div>
                        <?php endif; ?>

                        <!-- Bendahara -->
                        <?php if (!empty($pengurus->bendahara)): ?>
                            <div class="bph-item">
                                <div class="overflow-hidden">
                                    <small class="text-muted text-uppercase fw-bold d-block"
                                        style="font-size: 0.68rem; letter-spacing: 0.5px;">Bendahara</small>
                                    <strong class="text-dark d-block text-truncate"
                                        style="font-size: 0.88rem;"><?= htmlspecialchars($pengurus->bendahara->nama) ?></strong>
                                    <?php if (!empty($pengurus->bendahara->rombel_nama)): ?>
                                        <small class="text-primary fw-semibold d-block"
                                            style="font-size: 0.72rem;"><?= htmlspecialchars($pengurus->bendahara->rombel_nama) ?></small>
                                    <?php endif; ?>
                                </div>
                                <span
                                    class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2.5 py-1 small fw-bold">Bendahara</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 3. Ajakan Bergabung -->
                <div class="web-card p-4 text-center">
                    <div class="rounded-circle bg-warning bg-opacity-15 text-warning d-inline-flex align-items-center justify-content-center p-3 mb-2"
                        style="width: 58px; height: 58px;">
                        <i class="bi bi-star-fill fs-3 text-warning"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Tertarik Bergabung?</h5>
                    <p class="small text-dark mb-3"
                        style="font-size: 0.84rem; line-height: 1.5; color: #000000 !important;">
                        Kembangkan potensi, bangun solidaritas, dan torehkan prestasi bersama ekstrakurikuler
                        <?= htmlspecialchars($ekskul->ekskul_nama) ?> SMAN 4 Tasikmalaya.
                    </p>
                    <a href="https://siaga.sman4-tsm.sch.id/auth" target="_blank"
                        class="btn btn-warning rounded-pill px-4 fw-bold text-dark w-100 shadow-sm"
                        style="font-size: 0.88rem;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk SASTI Siswa
                    </a>
                </div>

                <!-- 4. Ekskul Lainnya -->
                <?php if (!empty($other_ekskul)): ?>
                    <div class="web-card p-4">
                        <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom" style="font-size: 0.95rem;">Ekskul Pilihan
                            Lainnya</h6>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($other_ekskul as $ot): ?>
                                <?php
                                $ot_logo_url = '';
                                if (!empty($ot->logo)) {
                                    if (strpos($ot->logo, 'http') === 0) {
                                        $ot_logo_url = $ot->logo;
                                    } elseif (strpos($ot->logo, 'assets/') === 0) {
                                        $ot_logo_url = 'https://siaga.sman4-tsm.sch.id/' . ltrim($ot->logo, '/');
                                    } else {
                                        $ot_logo_url = 'https://siaga.sman4-tsm.sch.id/assets/img/ekskul/' . ltrim($ot->logo, '/');
                                    }
                                }
                                ?>
                                <a href="<?= base_url('web/ekskul/' . $ot->ekskul_id) ?>"
                                    class="p-2.5 rounded-3 border text-decoration-none text-dark d-flex align-items-center gap-3 transition-hover bg-white"
                                    style="font-size: 0.85rem;">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-primary fw-bold flex-shrink-0"
                                        style="width: 36px; height: 36px; font-size: 0.85rem;">
                                        <?php if (!empty($ot_logo_url)): ?>
                                            <img src="<?= $ot_logo_url ?>" alt="<?= htmlspecialchars($ot->ekskul_nama) ?>" class="img-fluid" width="24" height="24" loading="lazy" decoding="async" style="max-height: 24px; max-width: 24px; object-fit: contain;" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                            <i class="bi bi-compass" style="display: none;"></i>
                                        <?php else: ?>
                                            <i class="bi bi-compass"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="overflow-hidden flex-grow-1">
                                        <strong class="d-block text-truncate"
                                            style="font-size: 0.85rem;"><?= htmlspecialchars($ot->ekskul_nama) ?></strong>
                                        <small class="text-muted d-block text-truncate"
                                            style="font-size: 0.72rem;"><?= htmlspecialchars($ot->pembina_nama ?: 'SMAN 4 Tasikmalaya') ?></small>
                                    </div>
                                    <i class="bi bi-arrow-up-right text-muted small"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<div class="clearfix"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const memberSearch = document.getElementById('memberSearch');
    if (memberSearch) {
        memberSearch.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            const items = document.querySelectorAll('#memberList .member-item');
            let visibleCount = 0;
            items.forEach(function (item) {
                const text = item.getAttribute('data-search') || '';
                if (text.includes(q)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            const noMatch = document.getElementById('noMatchMember');
            if (noMatch) {
                if (visibleCount === 0 && q !== '') {
                    noMatch.classList.remove('d-none');
                } else {
                    noMatch.classList.add('d-none');
                }
            }
        });
    }
});
</script>