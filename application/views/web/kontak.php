<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kontak Kami</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Hubungi SMAN 4 Tasikmalaya</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="web-card p-4 p-md-5 h-100 text-white" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%);">
                    <span class="badge bg-warning text-dark fw-bold mb-3 px-3 py-1">Layanan Informasi</span>
                    <h3 class="fw-bold text-white mb-3">Informasi & Kontak Resmi</h3>
                    <p class="text-light opacity-90 small mb-4">
                        Silakan hubungi kami untuk informasi seputar PPDB, mutasi siswa, permohonan legalisir, surat keterangan, atau kerjasama sekolah.
                    </p>

                    <div class="d-flex flex-column gap-3 small mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center p-2" style="width: 40px; height: 40px;">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Alamat Kampus</div>
                                <div class="text-white-50"><?= !empty($sekolah->alamat) ? htmlspecialchars($sekolah->alamat) : 'Jl. Letkol RE. Djaelani' ?>, <?= !empty($sekolah->kota) ? htmlspecialchars($sekolah->kota) : 'Kota Tasikmalaya' ?></div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center p-2" style="width: 40px; height: 40px;">
                                <i class="bi bi-telephone-fill fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Nomor Telepon</div>
                                <div class="text-white-50"><?= !empty($sekolah->telepon) ? htmlspecialchars($sekolah->telepon) : '(0265) 330015' ?></div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center p-2" style="width: 40px; height: 40px;">
                                <i class="bi bi-envelope-fill fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Email Resmi</div>
                                <div class="text-white-50"><?= !empty($sekolah->email) ? htmlspecialchars($sekolah->email) : 'info@sman4-tsm.sch.id' ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top border-secondary">
                        <a href="<?= !empty($profil->sosmed_wa) ? htmlspecialchars($profil->sosmed_wa) : 'https://wa.me/6285129697470' ?>" target="_blank" class="btn btn-success fw-bold rounded-pill w-100 py-2">
                            <i class="bi bi-whatsapp me-2"></i> Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="web-card p-4 p-md-5 h-100">
                    <h4 class="fw-bold text-primary mb-3">Peta Lokasi SMAN 4 Tasikmalaya</h4>
                    <p class="text-muted small mb-4">Temukan lokasi kampus kami melalui peta navigasi Google Maps interaktif di bawah ini.</p>
                    <div class="rounded-4 overflow-hidden shadow-sm" style="height: 380px;">
                        <?php if (!empty($profil->maps_embed)): ?>
                            <?= str_replace('height="280"', 'height="380"', str_replace('height="160"', 'height="380"', $profil->maps_embed)) ?>
                        <?php else: ?>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2114444980175!2d108.20444937506075!3d-7.330133472092138!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f573bcbafaa23%3A0xc019c7b3fa82240d!2sTasikmalaya%20State%20Senior%20High%20School%204!5e0!3m2!1sen!2sid!4v1704869656075!5m2!1sen!2sid" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
