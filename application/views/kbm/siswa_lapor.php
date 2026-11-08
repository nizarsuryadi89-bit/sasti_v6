<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 900px; margin: 0 auto;">
    <?php if (!$is_pengurus): ?>
        <!-- Tampilan untuk siswa yang bukan KM / Sekretaris -->
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5 bg-white">
            <div class="mb-3">
                <div class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning rounded-circle" style="width: 80px; height: 80px;">
                    <i class="bi bi-shield-lock-fill" style="font-size: 2.5rem;"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-2">Akses Terbatas: Pengurus Kelas</h4>
            <p class="text-muted mx-auto mb-4" style="max-width: 500px; font-size: 0.95rem;">
                Halaman ini khusus diperuntukkan bagi <strong>Ketua Murid (KM)</strong> dan <strong>Sekretaris Kelas</strong> yang ditugaskan untuk melaporkan kehadiran guru mengajar (KBM) harian kepada Tim Kurikulum.
            </p>
            <div class="alert alert-light border rounded-3 text-start mx-auto p-3 mb-4" style="max-width: 480px;">
                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-bold">
                    <i class="bi bi-info-circle-fill"></i> Informasi Akun Anda:
                </div>
                <div class="small text-secondary">
                    <div><strong>NIS / NIM:</strong> <?= htmlspecialchars($nim) ?></div>
                    <div><strong>Nama Siswa:</strong> <?= htmlspecialchars($nama_siswa) ?></div>
                </div>
                <div class="mt-2 pt-2 border-top small text-muted">
                    Jika Anda adalah pengurus kelas yang baru ditunjuk, silakan hubungi <strong>Wali Kelas</strong> atau <strong>Tim Kurikulum</strong> agar didaftarkan ke sistem.
                </div>
            </div>
            <div>
                <a href="<?= base_url('home') ?>" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Header Profil Pengurus & Rombel -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #002366 0%, #0d6efd 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill">
                                <i class="bi bi-person-badge-fill me-1"></i> <?= htmlspecialchars($jabatan) ?>
                            </span>
                            <span class="badge bg-white text-primary fw-bold px-3 py-1 rounded-pill">
                                <i class="bi bi-door-open-fill me-1"></i> <?= htmlspecialchars($rombel->rombel_nama) ?>
                            </span>
                        </div>
                        <h4 class="fw-bold mb-1">Presensi KBM Guru Hari Ini</h4>
                        <p class="mb-0 text-white-50 small">
                            <i class="bi bi-calendar3 me-1"></i> <?= htmlspecialchars($hari) ?>, <?= date('d M Y') ?> &bull; Wali Kelas: <?= htmlspecialchars($rombel->nama_walikelas ?? '-') ?>
                        </p>
                    </div>
                    <div class="text-md-end">
                        <span class="d-inline-block bg-white bg-opacity-25 px-3 py-2 rounded-3 text-white small">
                            <i class="bi bi-person-fill me-1"></i> <?= htmlspecialchars($nama_siswa) ?> (<?= htmlspecialchars($nim) ?>)
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panduan Singkat -->
        <div class="alert alert-primary bg-primary-subtle border-0 rounded-4 p-3 mb-4 d-flex align-items-start gap-3">
            <i class="bi bi-info-circle-fill text-primary fs-4 mt-1"></i>
            <div class="small text-dark">
                <strong>Panduan Pelaporan:</strong>
                <ul class="mb-0 ps-3 mt-1 text-secondary">
                    <li>Pilih <strong>Masuk</strong> jika guru hadir secara fisik di kelas dan mengajar.</li>
                    <li>Pilih <strong>Ada Tugas</strong> jika guru berhalangan hadir fisik namun memberikan instruksi tugas.</li>
                    <li>Pilih <strong>Tanpa Tugas</strong> jika guru tidak hadir dan tidak ada tugas/instruksi.</li>
                </ul>
            </div>
        </div>

        <!-- Daftar Jadwal Pelajaran Hari Ini -->
        <?php if (empty($jadwal_list)): ?>
            <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="fw-bold mt-3 text-dark">Tidak Ada Jadwal Hari Ini</h5>
                <p class="text-muted small mb-0">Tidak ada mata pelajaran yang terjadwal untuk kelas <?= htmlspecialchars($rombel->rombel_nama) ?> pada hari <?= htmlspecialchars($hari) ?>.</p>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($jadwal_list as $idx => $j): 
                    $cur_status = $j->kbm_status ?? 'belum';
                    $jam_mulai = !empty($j->jam_efektif_mulai) ? date('H:i', strtotime($j->jam_efektif_mulai)) : '-';
                    $jam_selesai = !empty($j->jam_efektif_selesai) ? date('H:i', strtotime($j->jam_efektif_selesai)) : '-';
                ?>
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden kbm-item-card" id="card-jadwal-<?= $j->jadwal_id ?>">
                        <div class="card-body p-3 p-md-4">
                            <!-- Header Jadwal: Jam & Status Badge -->
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                                        <i class="bi bi-clock me-1"></i> Jam Ke-<?= $idx + 1 ?> &bull; <?= $jam_mulai ?> - <?= $jam_selesai ?> WIB
                                    </span>
                                </div>
                                <div id="status-badge-container-<?= $j->jadwal_id ?>">
                                    <?php if ($cur_status == 'masuk'): ?>
                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Masuk Mengajar
                                        </span>
                                    <?php elseif ($cur_status == 'ada_tugas'): ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold">
                                            <i class="bi bi-journal-check me-1"></i> Tidak Masuk - Ada Tugas
                                        </span>
                                    <?php elseif ($cur_status == 'tanpa_tugas'): ?>
                                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-semibold">
                                            <i class="bi bi-x-circle-fill me-1"></i> Tidak Masuk - Tanpa Tugas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill fw-semibold">
                                            <i class="bi bi-hourglass-split me-1"></i> Belum Dilaporkan
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Mapel & Guru -->
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-circle overflow-hidden bg-light border d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                    <?php if (!empty($j->guru_foto) && file_exists(FCPATH . 'uploads/guru/' . $j->guru_foto)): ?>
                                        <img src="<?= base_url('uploads/guru/' . $j->guru_foto) ?>" alt="Guru" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <i class="bi bi-person-fill text-secondary" style="font-size: 1.8rem;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.1rem;">
                                        <?= htmlspecialchars($j->nama_mapel) ?>
                                    </h5>
                                    <div class="text-muted small">
                                        <i class="bi bi-person-workspace text-primary me-1"></i>
                                        <strong><?= htmlspecialchars($j->guru_namalengkap ?? 'Guru Belum Diset') ?></strong>
                                        <?php if (!empty($j->guru_nip)): ?>
                                            <span class="text-secondary opacity-75"> &bull; NIP: <?= htmlspecialchars($j->guru_nip) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- 3 Tombol Opsi Pelaporan Status KBM -->
                            <div class="row g-2 mb-2">
                                <div class="col-12 col-md-4">
                                    <button type="button" 
                                            class="btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action <?= $cur_status == 'masuk' ? 'btn-success text-white shadow-sm' : 'btn-outline-success' ?>" 
                                            onclick="submitKbm(<?= $j->jadwal_id ?>, 'masuk')">
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="bi <?= $cur_status == 'masuk' ? 'bi-check-circle-fill' : 'bi-circle' ?> fs-5"></i>
                                            <span class="fw-bold">Masuk</span>
                                        </span>
                                        <small class="opacity-75 d-none d-md-inline" style="font-size: 0.75rem;">Hadir</small>
                                    </button>
                                </div>
                                <div class="col-12 col-md-4">
                                    <button type="button" 
                                            class="btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action <?= $cur_status == 'ada_tugas' ? 'btn-warning text-dark shadow-sm' : 'btn-outline-warning text-dark' ?>" 
                                            onclick="submitKbm(<?= $j->jadwal_id ?>, 'ada_tugas')">
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="bi <?= $cur_status == 'ada_tugas' ? 'bi-check-circle-fill' : 'bi-circle' ?> fs-5"></i>
                                            <span class="fw-bold">Ada Tugas</span>
                                        </span>
                                        <small class="opacity-75 d-none d-md-inline" style="font-size: 0.75rem;">Tidak Hadir</small>
                                    </button>
                                </div>
                                <div class="col-12 col-md-4">
                                    <button type="button" 
                                            class="btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action <?= $cur_status == 'tanpa_tugas' ? 'btn-danger text-white shadow-sm' : 'btn-outline-danger' ?>" 
                                            onclick="submitKbm(<?= $j->jadwal_id ?>, 'tanpa_tugas')">
                                        <span class="d-flex align-items-center gap-2">
                                            <i class="bi <?= $cur_status == 'tanpa_tugas' ? 'bi-check-circle-fill' : 'bi-circle' ?> fs-5"></i>
                                            <span class="fw-bold">Tanpa Tugas</span>
                                        </span>
                                        <small class="opacity-75 d-none d-md-inline" style="font-size: 0.75rem;">Kosong</small>
                                    </button>
                                </div>
                            </div>

                            <!-- Input Keterangan / Catatan Tambahan (Opsional) -->
                            <div class="mt-2 pt-2 border-top">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="bi bi-chat-text"></i>
                                    </span>
                                    <input type="text" 
                                           id="keterangan-<?= $j->jadwal_id ?>" 
                                           class="form-control bg-light border-start-0" 
                                           placeholder="Catatan tambahan (contoh: tugas di Google Classroom, digantikan guru piket...)" 
                                           value="<?= htmlspecialchars($j->kbm_keterangan ?? '') ?>"
                                           onchange="updateKeterangan(<?= $j->jadwal_id ?>)">
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
                                    <span id="reporter-info-<?= $j->jadwal_id ?>">
                                        <?php if (!empty($j->reported_by)): ?>
                                            <i class="bi bi-check2-all text-success"></i> Dilaporkan oleh: <?= htmlspecialchars($j->nama_reporter ?? $j->reported_by) ?> (<?= date('H:i', strtotime($j->kbm_waktu_lapor)) ?> WIB)
                                        <?php else: ?>
                                            <i class="bi bi-info-circle"></i> Sentuh salah satu tombol status di atas untuk melaporkan.
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Toast Feedback Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11000">
    <div id="kbmToast" class="toast align-items-center text-white bg-dark border-0 rounded-4 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 py-3 px-4">
                <i id="toastIcon" class="bi bi-check-circle-fill text-success fs-5"></i>
                <span id="toastMsg" class="fw-semibold">Laporan KBM berhasil disimpan.</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<style>
    .kbm-item-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kbm-item-card:hover {
        box-shadow: 0 0.5rem 1.25rem rgba(0, 35, 102, 0.08) !important;
    }
    .btn-kbm-action {
        font-size: 0.92rem;
        transition: all 0.2s ease;
    }
</style>

<script>
    const CSRF_TOKEN = '<?= $this->security->get_csrf_hash() ?>';
    const CSRF_NAME = '<?= $this->security->get_csrf_token_name() ?>';

    function showToast(message, isSuccess = true) {
        const toastEl = document.getElementById('kbmToast');
        const toastMsg = document.getElementById('toastMsg');
        const toastIcon = document.getElementById('toastIcon');

        toastMsg.textContent = message;
        if (isSuccess) {
            toastIcon.className = 'bi bi-check-circle-fill text-success fs-5';
            toastEl.className = 'toast align-items-center text-white bg-dark border-0 rounded-4 shadow-lg';
        } else {
            toastIcon.className = 'bi bi-exclamation-triangle-fill text-warning fs-5';
            toastEl.className = 'toast align-items-center text-white bg-danger border-0 rounded-4 shadow-lg';
        }

        const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
        toast.show();
    }

    // Fungsi submit status KBM
    function submitKbm(jadwalId, status) {
        const keteranganInput = document.getElementById('keterangan-' + jadwalId);
        const keterangan = keteranganInput ? keteranganInput.value : '';

        const formData = new FormData();
        formData.append('jadwal_id', jadwalId);
        formData.append('status', status);
        formData.append('keterangan', keterangan);
        formData.append('tanggal', '<?= date('Y-m-d') ?>');
        formData.append(CSRF_NAME, CSRF_TOKEN);

        // Feedback animasi sementara
        const card = document.getElementById('card-jadwal-' + jadwalId);
        if (card) card.style.opacity = '0.7';

        fetch('<?= site_url('kbm/ajax_simpan_laporan') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (card) card.style.opacity = '1';
            if (data.status === 'success') {
                showToast(data.message, true);
                updateCardUi(jadwalId, status, data.updated_at);
            } else {
                showToast(data.message || 'Gagal menyimpan laporan', false);
            }
        })
        .catch(err => {
            if (card) card.style.opacity = '1';
            console.error('Error KBM:', err);
            showToast('Terjadi kesalahan jaringan.', false);
        });
    }

    // Update UI setelah status tersimpan
    function updateCardUi(jadwalId, status, waktu) {
        const card = document.getElementById('card-jadwal-' + jadwalId);
        if (!card) return;

        // Update badge
        const badgeContainer = document.getElementById('status-badge-container-' + jadwalId);
        if (badgeContainer) {
            if (status === 'masuk') {
                badgeContainer.innerHTML = '<span class="badge bg-success text-white px-3 py-2 rounded-pill fw-semibold"><i class="bi bi-check-circle-fill me-1"></i> Masuk Mengajar</span>';
            } else if (status === 'ada_tugas') {
                badgeContainer.innerHTML = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold"><i class="bi bi-journal-check me-1"></i> Tidak Masuk - Ada Tugas</span>';
            } else if (status === 'tanpa_tugas') {
                badgeContainer.innerHTML = '<span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-semibold"><i class="bi bi-x-circle-fill me-1"></i> Tidak Masuk - Tanpa Tugas</span>';
            }
        }

        // Update buttons state
        const buttons = card.querySelectorAll('.btn-kbm-action');
        buttons.forEach(btn => {
            const isMasuk = btn.getAttribute('onclick').includes("'masuk'");
            const isTugas = btn.getAttribute('onclick').includes("'ada_tugas'");
            const isTanpa = btn.getAttribute('onclick').includes("'tanpa_tugas'");

            const icon = btn.querySelector('i');

            if (isMasuk) {
                if (status === 'masuk') {
                    btn.className = 'btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action btn-success text-white shadow-sm';
                    if (icon) icon.className = 'bi bi-check-circle-fill fs-5';
                } else {
                    btn.className = 'btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action btn-outline-success';
                    if (icon) icon.className = 'bi bi-circle fs-5';
                }
            } else if (isTugas) {
                if (status === 'ada_tugas') {
                    btn.className = 'btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action btn-warning text-dark shadow-sm';
                    if (icon) icon.className = 'bi bi-check-circle-fill fs-5';
                } else {
                    btn.className = 'btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action btn-outline-warning text-dark';
                    if (icon) icon.className = 'bi bi-circle fs-5';
                }
            } else if (isTanpa) {
                if (status === 'tanpa_tugas') {
                    btn.className = 'btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action btn-danger text-white shadow-sm';
                    if (icon) icon.className = 'bi bi-check-circle-fill fs-5';
                } else {
                    btn.className = 'btn w-100 py-2 rounded-3 text-start d-flex align-items-center justify-content-between btn-kbm-action btn-outline-danger';
                    if (icon) icon.className = 'bi bi-circle fs-5';
                }
            }
        });

        // Update reporter info
        const reporterInfo = document.getElementById('reporter-info-' + jadwalId);
        if (reporterInfo && waktu) {
            reporterInfo.innerHTML = '<i class="bi bi-check2-all text-success"></i> Dilaporkan oleh Anda (' + waktu + ')';
        }
    }

    // Auto update keterangan bila diedit
    function updateKeterangan(jadwalId) {
        const card = document.getElementById('card-jadwal-' + jadwalId);
        const activeBtn = card.querySelector('.btn-success, .btn-warning, .btn-danger');
        if (activeBtn) {
            if (activeBtn.classList.contains('btn-success')) {
                submitKbm(jadwalId, 'masuk');
            } else if (activeBtn.classList.contains('btn-warning')) {
                submitKbm(jadwalId, 'ada_tugas');
            } else if (activeBtn.classList.contains('btn-danger')) {
                submitKbm(jadwalId, 'tanpa_tugas');
            }
        }
    }
</script>
