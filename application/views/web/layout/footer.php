<!-- FOOTER SECTION -->
<footer class="text-white mt-5"
    style="background: linear-gradient(180deg, #001744 0%, #000f2e 100%); border-top: 4px solid var(--accent);">
    <div class="container-xl py-5">
        <div class="row g-4 justify-content-between">
            <!-- Col 1: School Info -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php if (file_exists('./assets/web/logo_web.png')): ?>
                        <img src="<?= base_url('assets/web/logo_web.png') ?>" alt="SMAN 4 Tasikmalaya" width="220" height="52" loading="lazy" decoding="async"
                            style="max-height: 58px; width: auto; background: rgba(255,255,255,0.9); padding: 4px 8px; border-radius: 8px;">
                    <?php else: ?>
                        <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo Patas" width="50" height="50" loading="lazy" decoding="async"
                            style="width: 50px; height: 50px;">
                    <?php endif; ?>
                </div>
                <p class="text-light opacity-75 small mb-3">
                    SMA Negeri 4 Tasikmalaya (PATAS) adalah Sekolah Menengah Atas Negeri unggulan di Kota Tasikmalaya
                    yang berdedikasi membentuk generasi emas berakhlak mulia, berprestasi, dan adaptif terhadap
                    perkembangan teknologi digital.
                </p>
                <div class="d-flex flex-column gap-2 small text-light opacity-75">
                    <div><i class="bi bi-geo-alt-fill text-warning me-2"></i>
                        <?= !empty($sekolah->alamat) ? htmlspecialchars($sekolah->alamat) : 'Jl. Letkol RE. Djaelani' ?>,
                        <?= !empty($sekolah->kota) ? htmlspecialchars($sekolah->kota) : 'Kota Tasikmalaya' ?>
                    </div>
                    <div><i class="bi bi-telephone-fill text-warning me-2"></i>
                        <?= !empty($sekolah->telepon) ? htmlspecialchars($sekolah->telepon) : '(0265) 330015' ?>
                    </div>
                    <div><i class="bi bi-envelope-fill text-warning me-2"></i>
                        <?= !empty($sekolah->email) ? htmlspecialchars($sekolah->email) : 'info@sman4-tsm.sch.id' ?>
                    </div>
                    <div><i class="bi bi-globe me-2 text-warning"></i>
                        <?= !empty($sekolah->website) ? htmlspecialchars($sekolah->website) : 'sman4-tsm.sch.id' ?>
                    </div>
                </div>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-warning text-uppercase mb-3" style="letter-spacing: 0.5px;">Jelajah</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="<?= base_url('web/profil/sejarah') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Sejarah Patas</a></li>
                    <li><a href="<?= base_url('web/profil/visi_misi') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Visi & Misi</a></li>
                    <li><a href="<?= base_url('web/guru') ?>" class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Dewan Guru & GTK</a></li>
                    <li><a href="<?= base_url('web/fasilitas') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Sarana & Prasarana</a></li>
                    <li><a href="<?= base_url('web/prestasi') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Galeri Prestasi</a></li>
                    <li><a href="<?= base_url('web/ekskul') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Ekstrakurikuler</a></li>
                    <li><a href="<?= base_url('web/agenda') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Kalender Agenda</a></li>
                    <li><a href="<?= base_url('web/pengumuman') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> Pengumuman Resmi</a></li>
                    <li><a href="<?= base_url('alumni') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> E-Alumni & Tracer Study</a></li>
                    <li><a href="<?= base_url('kantin') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-chevron-right text-warning small me-1"></i> E-Kantin Sekolah</a></li>
                </ul>
            </div>

            <!-- Col 3: Portal & Layanan -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="fw-bold text-warning text-uppercase mb-3" style="letter-spacing: 0.5px;">Layanan Digital</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li>
                        <a href="https://siaga.sman4-tsm.sch.id" target="_blank"
                            class="text-warning fw-bold text-decoration-none d-flex align-items-center gap-1">
                            <i class="bi bi-shield-lock-fill text-warning me-1"></i> SASTI PATAS (SIAGA)
                            <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;">LOGIN</span>
                        </a>
                    </li>
                    <li><a href="<?= base_url('alumni') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-mortarboard-fill me-1 text-warning small"></i> Portal Database E-Alumni</a>
                    </li>
                    <li><a href="<?= base_url('kantin') ?>"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-shop me-1 text-warning small"></i> E-Kantin Digital Sehat</a>
                    </li>

                    <li><a href="https://perpus.sman4-tsm-site-693530.hostingersite.com/" target="_blank"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-box-arrow-up-right me-1 text-warning small"></i> E-Perpustakaan SMAN 4</a>
                    </li>
                    <li><a href="https://disdik.jabarprov.go.id/" target="_blank"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-box-arrow-up-right me-1 text-warning small"></i> Disdik Provinsi Jawa
                            Barat</a></li>
                    <li><a href="https://spmb.jabarprov.go.id/" target="_blank"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-box-arrow-up-right me-1 text-warning small"></i> Portal SPMB / PPDB
                            Jabar</a></li>
                    <li><a href="https://sma.dikdasmen.go.id/" target="_blank"
                            class="text-white-50 text-decoration-none hover-white"><i
                                class="bi bi-box-arrow-up-right me-1 text-warning small"></i> Ditjen SMA Kemendikbud</a>
                    </li>
                </ul>
            </div>

            <!-- Col 4: Maps & Social -->
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-warning text-uppercase mb-3" style="letter-spacing: 0.5px;">Lokasi Kampus</h6>
                <div class="rounded-3 overflow-hidden shadow-sm mb-3" style="border: 1px solid rgba(255,255,255,0.15);">
                    <?php if (!empty($profil->maps_embed)): ?>
                        <?= $profil->maps_embed ?>
                    <?php else: ?>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2114444980175!2d108.20444937506075!3d-7.330133472092138!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f573bcbafaa23%3A0xc019c7b3fa82240d!2sTasikmalaya%20State%20Senior%20High%20School%204!5e0!3m2!1sen!2sid!4v1704869656075!5m2!1sen!2sid"
                            width="100%" height="160" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <?php if (!empty($profil->sosmed_fb)): ?>
                        <a href="<?= htmlspecialchars($profil->sosmed_fb) ?>" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;"><i
                                class="bi bi-facebook"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($profil->sosmed_ig)): ?>
                        <a href="<?= htmlspecialchars($profil->sosmed_ig) ?>" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;"><i
                                class="bi bi-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($profil->sosmed_yt)): ?>
                        <a href="<?= htmlspecialchars($profil->sosmed_yt) ?>" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;"><i
                                class="bi bi-youtube"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($profil->sosmed_wa)): ?>
                        <a href="<?= htmlspecialchars($profil->sosmed_wa) ?>" target="_blank"
                            class="btn btn-sm btn-outline-light rounded-circle"
                            style="width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;"><i
                                class="bi bi-whatsapp"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <hr class="border-secondary opacity-25 my-4">
        <div class="row align-items-center small text-white-50">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                &copy; <?= date('Y') ?> <strong>SMAN 4 Tasikmalaya</strong>. All Rights Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span>Terintegrasi dengan Ekosistem Digital <strong>SASTI PATAS</strong></span>
            </div>
        </div>
    </div>
</footer>

<!-- MOBILE BOTTOM FLOATING BAR -->
<div class="mobile-bottom-bar">
    <a href="<?= base_url('web') ?>"
        class="mobile-bottom-link <?= (uri_string() == '' || uri_string() == 'web') ? 'active' : '' ?>">
        <i class="bi bi-house-door-fill"></i>
        <span>Beranda</span>
    </a>
    <a href="<?= base_url('web/berita') ?>"
        class="mobile-bottom-link <?= (strpos(uri_string(), 'berita') !== false) ? 'active' : '' ?>">
        <i class="bi bi-newspaper"></i>
        <span>Warta</span>
    </a>
    <a href="https://siaga.sman4-tsm.sch.id" class="mobile-bottom-link highlight">
        <i class="bi bi-grid-fill text-warning"></i>
        <span class="text-warning fw-bold">SASTI</span>
    </a>
    <a href="tel:<?= !empty($sekolah->telepon) ? preg_replace('/[^0-9]/', '', $sekolah->telepon) : '0265330015' ?>"
        class="mobile-bottom-link">
        <i class="bi bi-telephone-fill"></i>
        <span>Kontak</span>
    </a>
    <?php if (!empty($profil->sosmed_wa)): ?>
        <a href="<?= htmlspecialchars($profil->sosmed_wa) ?>" target="_blank" class="mobile-bottom-link text-success">
            <i class="bi bi-whatsapp"></i>
            <span>WA</span>
        </a>
    <?php else: ?>
        <a href="<?= base_url('web/profil/sejarah') ?>" class="mobile-bottom-link">
            <i class="bi bi-info-circle-fill"></i>
            <span>Profil</span>
        </a>
    <?php endif; ?>
</div>

<!-- PWA & APK Install Floating Banner (Android / Chrome / Desktop) -->
<div id="pwaInstallBanner" class="pwa-install-banner position-fixed start-50 translate-middle-x p-3"
    style="z-index: 9999; max-width: 500px; width: 95%; display: none;">
    <div class="card border-0 rounded-4 shadow-lg p-3 bg-white d-flex flex-row align-items-center gap-3"
        style="border: 1px solid rgba(0,35,102,0.15) !important;">
        <img src="<?= base_url('assets/pwa/icon-192.png') ?>" alt="SMAN 4 App" class="rounded-3 shadow-sm"
            style="width: 48px; height: 48px; object-fit: contain;">
        <div class="flex-grow-1">
            <h6 class="fw-bold mb-0 text-primary" style="font-size: 0.95rem;">Aplikasi SASTI Mobile</h6>
            <small class="text-muted d-block" style="font-size: 0.75rem;">Unduh APK Android (v1.2) resmi SMAN 4.</small>
        </div>
        <div class="d-flex align-items-center gap-1">
            <a href="<?= base_url('downloads/sasti-v1.2.apk') ?>" download="sasti-v1.2.apk" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm"
                style="font-size: 0.8rem;">
                <i class="bi bi-android2 me-1"></i> Unduh APK
            </a>
            <button type="button" id="btnPwaClose" class="btn btn-sm btn-light rounded-circle text-muted"
                style="width: 28px; height: 28px; padding: 0;">
                <i class="bi bi-x-lg" style="font-size: 0.75rem;"></i>
            </button>
        </div>
    </div>
</div>

<!-- PWA iOS Instructions Banner -->
<div id="pwaIosPrompt" class="pwa-install-banner position-fixed start-50 translate-middle-x p-3"
    style="z-index: 9999; max-width: 480px; width: 95%; display: none;">
    <div class="card border-0 rounded-4 shadow-lg p-3 bg-white d-flex flex-row align-items-center gap-3"
        style="border: 1px solid rgba(0,35,102,0.15) !important;">
        <img src="<?= base_url('assets/pwa/icon-192.png') ?>" alt="SMAN 4 App" class="rounded-3 shadow-sm"
            style="width: 46px; height: 46px; object-fit: contain;">
        <div class="flex-grow-1">
            <h6 class="fw-bold mb-1 text-primary" style="font-size: 0.9rem;">Pasang di iPhone / iPad</h6>
            <small class="text-muted d-block" style="font-size: 0.73rem; line-height: 1.35;">
                Ketuk tombol <strong>Bagikan</strong> (<i class="bi bi-box-arrow-up text-primary"></i>) di bawah, lalu
                pilih <strong>"Tambah ke Layar Utama"</strong>.
            </small>
        </div>
        <button type="button" id="btnPwaIosClose" class="btn btn-sm btn-light rounded-circle text-muted"
            style="width: 28px; height: 28px; padding: 0;">
            <i class="bi bi-x-lg" style="font-size: 0.75rem;"></i>
        </button>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS (Deferred for zero Total Blocking Time) -->
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- PWA Service Worker & Install Script -->
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('<?= base_url("sw.js") ?>')
                .catch(function (err) {
                    // Silently ignore or debug
                });
        });
    }

    let pwaDeferredPrompt = null;

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        pwaDeferredPrompt = e;

        // Tampilkan floating banner jika belum ditutup di sesi ini
        const banner = document.getElementById('pwaInstallBanner');
        if (banner && !sessionStorage.getItem('pwa_dismissed')) {
            banner.style.display = 'block';
        }

        // Tampilkan tombol pasang di navbar & offcanvas
        document.querySelectorAll('.btn-trigger-pwa-install').forEach(function (el) {
            if (el.tagName === 'LI') {
                el.style.setProperty('display', 'block', 'important');
            } else {
                el.style.setProperty('display', 'inline-flex', 'important');
            }
        });
    });

    window.addEventListener('appinstalled', () => {
        pwaDeferredPrompt = null;
        const banner = document.getElementById('pwaInstallBanner');
        if (banner) banner.style.display = 'none';
        document.querySelectorAll('.btn-trigger-pwa-install').forEach(function (el) {
            el.style.setProperty('display', 'none', 'important');
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const btnInstall = document.getElementById('btnPwaInstall');
        const btnClose = document.getElementById('btnPwaClose');
        const banner = document.getElementById('pwaInstallBanner');

        // Fungsi pemicu instalasi
        async function triggerInstall() {
            if (pwaDeferredPrompt) {
                pwaDeferredPrompt.prompt();
                const { outcome } = await pwaDeferredPrompt.userChoice;
                pwaDeferredPrompt = null;
                if (banner) banner.style.display = 'none';
            } else {
                alert('Aplikasi sudah terpasang atau Anda dapat memasangnya lewat menu browser Anda (titik tiga > Tambahkan ke Layar Utama / Install).');
            }
        }

        if (btnInstall) {
            btnInstall.addEventListener('click', triggerInstall);
        }

        // Delegasi klik untuk semua tombol dengan class .btn-trigger-pwa-install
        document.addEventListener('click', function (e) {
            if (e.target.closest('.btn-trigger-pwa-install')) {
                e.preventDefault();
                triggerInstall();
            }
        });

        if (btnClose) {
            btnClose.addEventListener('click', () => {
                if (banner) banner.style.display = 'none';
                sessionStorage.setItem('pwa_dismissed', '1');
            });
        }

        // Deteksi iOS Safari
        const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent.toLowerCase());
        const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
        const isInStandalone = ('standalone' in window.navigator) && (window.navigator.standalone);

        if (isIos && isSafari && !isInStandalone && !sessionStorage.getItem('pwa_ios_dismissed')) {
            const iosPrompt = document.getElementById('pwaIosPrompt');
            const btnIosClose = document.getElementById('btnPwaIosClose');
            if (iosPrompt) {
                setTimeout(function () {
                    iosPrompt.style.display = 'block';
                }, 2500);
            }
            if (btnIosClose) {
                btnIosClose.addEventListener('click', function () {
                    if (iosPrompt) iosPrompt.style.display = 'none';
                    sessionStorage.setItem('pwa_ios_dismissed', '1');
                });
            }
        }
    });
</script>

<style>
    .hover-white:hover {
        color: #ffffff !important;
        padding-left: 4px;
        transition: all 0.2s ease;
    }
</style>
</body>

</html>