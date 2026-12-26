<?php
/**
 * SASTI v6 - Modern School ERP Admin Dashboard
 * Enterprise Edition - Optimized for High Performance & Dark Mode
 */

// Safe fallback defaults for all admin metrics
$jumlah_siswa            = $jumlah_siswa ?? 0;
$jumlah_guru             = $jumlah_guru ?? 0;
$total_l                 = $total_l ?? 0;
$total_p                 = $total_p ?? 0;
$jumlah_pelanggaran_siswa= $jumlah_pelanggaran_siswa ?? 0;
$jumlah_reward_siswa     = $jumlah_reward_siswa ?? 0;
$demografi_siswa         = $demografi_siswa ?? [];
$top_reward_siswa        = $top_reward_siswa ?? null;
$top_pelanggaran_siswa   = $top_pelanggaran_siswa ?? null;
$top_pelanggaran_types   = $top_pelanggaran_types ?? [];
$top_class_reward        = $top_class_reward ?? [];
$top_class_pelanggaran   = $top_class_pelanggaran ?? [];
$petugas_piket_hari_ini  = $petugas_piket_hari_ini ?? [];
$petugas_ppp_hari_ini    = $petugas_ppp_hari_ini ?? [];
$piket_summary           = $piket_summary ?? ['kesiangan' => 0, 'penampilan' => 0, 'guru_absen' => 0, 'siswa_absen' => 0];
$hari_ini_nama           = $hari_ini_nama ?? 'Hari Ini';
$grafik_bulan            = $grafik_bulan ?? [];
$grafik_pelanggaran      = $grafik_pelanggaran ?? [];
$grafik_reward           = $grafik_reward ?? [];
$siswa_ultah_hari_ini    = $siswa_ultah_hari_ini ?? [];
$guru_ultah_hari_ini     = $guru_ultah_hari_ini ?? [];
$reset_requests          = $reset_requests ?? [];
$tahunajaran_list        = $tahunajaran_list ?? [];
$tahun_id                = $tahun_id ?? null;
$selected_tahun_label    = $selected_tahun_label ?? date('Y');
$semester_aktif          = $semester_aktif ?? (function_exists('get_semester_aktif') ? get_semester_aktif($this) : (((int)date('n') >= 7) ? 'Ganjil' : 'Genap'));
$is_ramadhan             = $is_ramadhan ?? false;
$total_jurnal_hari_ini   = $total_jurnal_hari_ini ?? 0;
$total_infak_hari_ini    = $total_infak_hari_ini ?? 0;
$is_guru                 = $is_guru ?? false;
$jadwal_guru             = $jadwal_guru ?? [];

$jam = (int)date('H');
$salam = 'Selamat Malam';
if ($jam >= 3 && $jam < 11) $salam = 'Selamat Pagi';
elseif ($jam >= 11 && $jam < 15) $salam = 'Selamat Siang';
elseif ($jam >= 15 && $jam < 18) $salam = 'Selamat Sore';

$admin_nama = $this->session->userdata('nama') ?: 'Administrator';
$c_role_label = strtoupper(str_replace('_', ' ', $this->session->userdata('current_role') ?: $this->session->userdata('level')));

// Demografi gender summary
$rombel_list = [];
if (!empty($demografi_siswa)) {
    foreach ($demografi_siswa as $d) {
        if (strtoupper($d->jenis_kelamin ?? '') == 'L') $total_l += (int)$d->jumlah;
        elseif (strtoupper($d->jenis_kelamin ?? '') == 'P') $total_p += (int)$d->jumlah;
        if (!in_array($d->rombel_nama, $rombel_list)) $rombel_list[] = $d->rombel_nama;
    }
}
?>

<!-- ==========================================
     CORE DESIGN SYSTEM & DARK MODE STYLING
     ========================================== -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');

:root {
    --adm-bg: #f8fafc;
    --adm-card: #ffffff;
    --adm-card-subtle: #f1f5f9;
    --adm-text: #0f172a;
    --adm-muted: #64748b;
    --adm-border: #e2e8f0;
    --adm-primary: #4f46e5;
    --adm-primary-soft: rgba(79, 70, 229, 0.08);
    --adm-success: #10b981;
    --adm-warning: #f59e0b;
    --adm-danger: #ef4444;
    --adm-info: #0ea5e9;
    --adm-radius: 20px;
    --adm-shadow: 0 4px 6px -1px rgba(0,0,0,0.04), 0 2px 4px -2px rgba(0,0,0,0.03);
    --adm-shadow-hover: 0 20px 25px -5px rgba(79, 70, 229, 0.08), 0 8px 10px -6px rgba(79, 70, 229, 0.04);
    --adm-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

[data-theme="dark"] {
    --adm-bg: #0b1120;
    --adm-card: #1e293b;
    --adm-card-subtle: #162032;
    --adm-text: #f8fafc;
    --adm-muted: #94a3b8;
    --adm-border: #334155;
    --adm-primary: #6366f1;
    --adm-primary-soft: rgba(99, 102, 241, 0.18);
    --adm-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
    --adm-shadow-hover: 0 12px 30px rgba(0, 0, 0, 0.5);
}

.adm-dashboard {
    font-family: 'Inter', sans-serif;
    color: var(--adm-text);
    transition: background var(--adm-transition);
}

.adm-dashboard .outfit {
    font-family: 'Outfit', sans-serif !important;
}

/* Card Modern Style */
.adm-card {
    background: var(--adm-card);
    border: 1px solid var(--adm-border);
    border-radius: var(--adm-radius);
    box-shadow: var(--adm-shadow);
    transition: var(--adm-transition);
    position: relative;
    overflow: hidden;
}

.adm-card:hover {
    box-shadow: var(--adm-shadow-hover);
    transform: translateY(-3px);
}

.adm-card-flat {
    background: var(--adm-card);
    border: 1px solid var(--adm-border);
    border-radius: var(--adm-radius);
}

/* Executive KPI Cards */
.kpi-stat-card {
    border-radius: var(--adm-radius);
    border: 1px solid var(--adm-border);
    background: var(--adm-card);
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    transition: var(--adm-transition);
}

.kpi-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--adm-shadow-hover);
}

.kpi-icon-box {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: #ffffff;
    flex-shrink: 0;
}

.kpi-glow {
    position: absolute;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    top: -30px;
    right: -30px;
    opacity: 0.12;
    pointer-events: none;
}

/* Action Center Buttons */
.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 0.85rem;
}

.action-tile {
    background: var(--adm-card);
    border: 1px solid var(--adm-border);
    border-radius: 16px;
    padding: 1rem 0.75rem;
    text-align: center;
    text-decoration: none;
    color: var(--adm-text);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    transition: var(--adm-transition);
}

.action-tile:hover {
    background: var(--adm-primary-soft);
    border-color: var(--adm-primary);
    transform: translateY(-3px);
    color: var(--adm-primary);
}

.action-tile .action-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    transition: transform 0.2s ease;
}

.action-tile:hover .action-icon {
    transform: scale(1.12);
}

.action-tile .action-title {
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.2;
    margin: 0;
}

/* Modern Pill Badges */
.badge-pill-custom {
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.72rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Topbar Styling */
.topbar-box {
    background: var(--adm-card);
    border: 1px solid var(--adm-border);
    border-radius: 24px;
    padding: 1.25rem 1.75rem;
    box-shadow: var(--adm-shadow);
}

/* RFID Bar */
.rfid-box {
    background: var(--adm-card-subtle);
    border: 1px solid var(--adm-border);
    border-radius: 50px;
    padding: 0.45rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    transition: var(--adm-transition);
}

.rfid-box:focus-within {
    border-color: var(--adm-primary);
    box-shadow: 0 0 0 3px var(--adm-primary-soft);
}

.rfid-pulse {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: pulse-green 2s infinite;
}

@keyframes pulse-green {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

/* Floating Dark Mode Button */
.btn-dark-toggle {
    position: fixed;
    bottom: 24px;
    right: 24px;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: var(--adm-card);
    border: 2px solid var(--adm-border);
    color: var(--adm-text);
    box-shadow: 0 8px 24px rgba(0,0,0,0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    cursor: pointer;
    z-index: 1050;
    transition: var(--adm-transition);
}

.btn-dark-toggle:hover {
    transform: scale(1.1) rotate(15deg);
    border-color: var(--adm-primary);
    color: var(--adm-primary);
}

/* Animations */
.fade-in-up {
    animation: fadeInUp 0.45s ease forwards;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="adm-dashboard">

    <!-- ==========================================
         EXECUTIVE HEADER & TOP BAR STATION
         ========================================== -->
    <div class="topbar-box mb-4 fade-in-up">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI" style="height: 48px; object-fit: contain;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h3 class="fw-bold outfit mb-0 text-dark"><?= $salam ?>, <?= htmlspecialchars($admin_nama) ?>! 👋</h3>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.68rem;">
                                <?= $c_role_label ?>
                            </span>
                        </div>
                        <p class="text-muted small mb-0 d-flex align-items-center gap-2">
                            <span><i class="bi bi-calendar-event me-1 text-primary"></i> <?= date('l, d F Y') ?></span>
                            <span>•</span>
                            <span id="realtime-clock" class="fw-bold text-primary font-monospace">--:--:-- WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                    <!-- RFID Scanner Station -->
                    <div class="rfid-box">
                        <div class="rfid-pulse" title="Scanner Siap"></div>
                        <i class="bi bi-upc-scan text-muted"></i>
                        <input type="text" id="rfid_global" class="bg-transparent border-0 small fw-bold text-dark"
                            placeholder="Scan Kartu RFID..." autofocus style="outline:none; width: 145px;">
                    </div>

                    <!-- Tahun Akademik Filter -->
                    <form action="<?= base_url('home') ?>" method="get" class="m-0">
                        <select name="tahun_id" class="form-select border-0 shadow-sm rounded-pill px-3 py-2 small fw-bold text-dark bg-white"
                            onchange="this.form.submit()" style="cursor: pointer; min-width: 170px;">
                            <?php foreach ($tahunajaran_list as $ta): ?>
                                <option value="<?= $ta->tahun_id ?>" <?= $tahun_id == $ta->tahun_id ? 'selected' : '' ?>>
                                    T.A. <?= $ta->tahun_ajaran ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- RESET REQUESTS ALERT (IF ANY) -->
    <?php $this->load->view('dashboard/reset_requests_alert'); ?>

    <!-- ==========================================
         HUMAN-CENTRIC: ULANG TAHUN HARI INI
         ========================================== -->
    <?php 
    $ada_guru_ultah  = !empty($guru_ultah_hari_ini);
    $ada_siswa_ultah = !empty($siswa_ultah_hari_ini);
    if ($ada_guru_ultah || $ada_siswa_ultah): 
        $ultah_names_list_adm = [];
        if (!empty($guru_ultah_hari_ini)) {
            foreach ($guru_ultah_hari_ini as $gu) {
                $ultah_names_list_adm[] = trim($gu->guru_namalengkap) . ' (Guru)';
            }
        }
        if (!empty($siswa_ultah_hari_ini)) {
            foreach ($siswa_ultah_hari_ini as $su) {
                $r_nama = trim($su->rombel_nama ?? 'Siswa');
                $ultah_names_list_adm[] = trim($su->nama) . (!empty($r_nama) ? ' (' . $r_nama . ')' : '');
            }
        }
        $nama_akun_ttd_adm = $this->session->userdata('nama') ?? $this->session->userdata('username') ?? 'Administrator';
        $default_teks_ucapan_adm = "Assalamualaikum\nSeluruh warga PATAS mengucapkan\nSelamat Ulang Tahun \n" . implode("\n", $ultah_names_list_adm) . "\nSemoga di usia yg baru ini, semakin semangat belajar, dimudahkan dalam  menggapai cita2 dan terus menjadi pribadi yg membanggakan. Aamiin...";
    ?>
    <div class="adm-card border-0 mb-4 p-3 fade-in-up" 
        style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.08) 0%, rgba(99, 102, 241, 0.08) 100%); border-left: 5px solid #f59e0b !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm"
                style="width: 48px; height: 48px; font-size: 1.5rem;">
                🎂
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2 flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold outfit text-dark mb-0">Ulang Tahun Hari Ini! 🎉</h6>
                        <span class="badge bg-warning text-dark rounded-pill extra-small">Keluarga SMAN 4</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-light border shadow-sm fw-bold rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1.5 btn-copy-ultah-action" onclick="copyUcapanUltahAdmin()" title="Salin teks ucapan ke clipboard" style="color: #be185d; border-color: #fbcfe8; background: #fff; font-size: 0.8rem;">
                            <i class="bi bi-clipboard-check-fill" style="color: #be185d;"></i>
                            <span>Salin Ucapan</span>
                        </button>
                        <button type="button" class="btn btn-sm text-white fw-bold rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1.5" onclick="openModalUcapanUltahAdmin()" title="Lihat pratinjau teks & kirim via WhatsApp" style="background: #25D366; border: none; font-size: 0.8rem;">
                            <i class="bi bi-whatsapp"></i>
                            <span>Kirim / Pratinjau</span>
                        </button>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <?php if ($ada_guru_ultah): ?>
                        <?php foreach($guru_ultah_hari_ini as $gu): ?>
                            <span class="badge bg-white text-dark border border-warning-subtle rounded-pill px-3 py-1 fw-bold shadow-sm">
                                👨‍🏫 <?= htmlspecialchars($gu->guru_namalengkap) ?> (Guru)
                            </span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <?php if ($ada_siswa_ultah): ?>
                        <?php foreach(array_slice($siswa_ultah_hari_ini, 0, 5) as $su): ?>
                            <span class="badge bg-white text-dark border border-primary-subtle rounded-pill px-3 py-1 fw-bold shadow-sm">
                                🎓 <?= htmlspecialchars($su->nama) ?> (<?= htmlspecialchars($su->rombel_nama ?? 'Siswa') ?>)
                            </span>
                        <?php endforeach; ?>
                        <?php if (count($siswa_ultah_hari_ini) > 5): ?>
                            <span class="text-muted small fw-bold">+<?= count($siswa_ultah_hari_ini) - 5 ?> siswa lainnya</span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pratinjau & Kirim Ucapan Ulang Tahun (Admin) -->
    <div class="modal fade" id="modalUcapanUltahAdmin" tabindex="-1" aria-labelledby="modalUcapanUltahAdminLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-0 p-3 px-4" style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 100%); border-bottom: 1px solid #fce7f3 !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span style="font-size: 1.6rem; line-height: 1;">🎂</span>
                        <div>
                            <h6 class="modal-title fw-bold mb-0" id="modalUcapanUltahAdminLabel" style="color: #9d174d;">Ucapan Ulang Tahun Hari Ini</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Siap disalin atau dikirimkan ke WhatsApp / Grup</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-2 d-flex align-items-center justify-content-between">
                        <label class="form-label small fw-bold text-muted mb-0 text-uppercase">
                            <i class="bi bi-pencil-square me-1"></i> Format Teks Ucapan
                        </label>
                        <button type="button" class="btn btn-link text-decoration-none p-0 text-muted extra-small" onclick="resetUcapanUltahAdmin()" style="font-size: 0.75rem;">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset Teks
                        </button>
                    </div>
                    <textarea id="textareaUcapanUltahAdmin" class="form-control p-3 mb-3" rows="8" style="font-size: 0.9rem; line-height: 1.6; border-radius: 12px; border: 1.5px solid #fce7f3; background: #fffdfd; font-family: inherit; resize: vertical;"><?= htmlspecialchars($default_teks_ucapan_adm) ?></textarea>
                    <div class="alert alert-light border small p-2.5 mb-0 text-muted d-flex align-items-center gap-2" style="border-radius: 10px; font-size: 0.78rem;">
                        <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                        <div>Teks ucapan mencakup seluruh siswa dan guru yang berulang tahun hari ini. Anda dapat mengedit teks sebelum menyalin atau mengirimkannya.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 px-4 bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-bold" data-bs-dismiss="modal">Tutup</button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light border rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm btn-copy-ultah-action" onclick="copyUcapanUltahAdmin()" style="color: #be185d; border-color: #fbcfe8; background: #fff;">
                            <i class="bi bi-clipboard-check-fill me-1" style="color: #be185d;"></i> Salin Teks
                        </button>
                        <button type="button" class="btn btn-success text-white rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm" onclick="sendWhatsAppUcapanUltahAdmin()" style="background: #25D366; border: none;">
                            <i class="bi bi-whatsapp me-1"></i> Kirim ke WhatsApp
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const DEFAULT_TEKS_UCAPAN_ADMIN = <?= json_encode($default_teks_ucapan_adm) ?>;

        function resetUcapanUltahAdmin() {
            const textarea = document.getElementById('textareaUcapanUltahAdmin');
            if (textarea) textarea.value = DEFAULT_TEKS_UCAPAN_ADMIN;
        }

        function openModalUcapanUltahAdmin() {
            const modalEl = document.getElementById('modalUcapanUltahAdmin');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        }

        function sendWhatsAppUcapanUltahAdmin() {
            const textarea = document.getElementById('textareaUcapanUltahAdmin');
            const text = textarea ? textarea.value : DEFAULT_TEKS_UCAPAN_ADMIN;
            window.open('https://api.whatsapp.com/send?text=' + encodeURIComponent(text), '_blank');
        }

        function copyUcapanUltahAdmin() {
            const textarea = document.getElementById('textareaUcapanUltahAdmin');
            const text = textarea ? textarea.value : DEFAULT_TEKS_UCAPAN_ADMIN;

            function showSuccessFeedback() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Ucapan Berhasil Disalin!',
                        text: 'Teks ucapan ulang tahun sudah disalin ke clipboard dan siap dikirim ke WhatsApp / Grup.',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                } else {
                    alert('Teks ucapan berhasil disalin ke clipboard!');
                }

                const buttons = document.querySelectorAll('.btn-copy-ultah-action');
                buttons.forEach(btn => {
                    const orig = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-check2-circle text-success me-1"></i> <span class="text-success">Tersalin!</span>';
                    setTimeout(() => { btn.innerHTML = orig; }, 2000);
                });
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(showSuccessFeedback).catch(() => {
                    fallbackCopyUltahAdmin(text, showSuccessFeedback);
                });
            } else {
                fallbackCopyUltahAdmin(text, showSuccessFeedback);
            }
        }

        function fallbackCopyUltahAdmin(text, callback) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.left = '-9999px';
            ta.style.top = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try {
                const successful = document.execCommand('copy');
                if (successful && callback) callback();
            } catch (e) {
                console.error('Copy failed', e);
                alert('Gagal menyalin otomatis. Silakan buka menu Pratinjau dan salin teks secara manual.');
            }
            document.body.removeChild(ta);
        }
    </script>
    <?php endif; ?>

    <!-- ==========================================
         EXECUTIVE KPI STAT CARDS (4 HERO CARDS)
         ========================================== -->
    <div class="row g-3 mb-4 fade-in-up">
        <!-- Total Siswa -->
        <div class="col-6 col-xl-3">
            <div class="kpi-stat-card">
                <div class="kpi-glow" style="background: #4f46e5;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Siswa Aktif</div>
                        <h2 class="fw-bold outfit mb-0 text-dark"><?= number_format($jumlah_siswa) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-muted fw-bold">
                        👦 <?= number_format($total_l) ?> L &nbsp;|&nbsp; 👧 <?= number_format($total_p) ?> P
                    </span>
                    <a href="<?= base_url('siswa') ?>" class="text-primary text-decoration-none extra-small fw-bold">
                        Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Guru & Staff -->
        <div class="col-6 col-xl-3">
            <div class="kpi-stat-card">
                <div class="kpi-glow" style="background: #0ea5e9;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Guru & Staf</div>
                        <h2 class="fw-bold outfit mb-0 text-dark"><?= number_format($jumlah_guru) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill extra-small">
                        100% Terdata
                    </span>
                    <a href="<?= base_url('guru') ?>" class="text-info text-decoration-none extra-small fw-bold">
                        Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Poin Reward Siswa -->
        <div class="col-6 col-xl-3">
            <div class="kpi-stat-card">
                <div class="kpi-glow" style="background: #10b981;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Poin Reward</div>
                        <h2 class="fw-bold outfit mb-0 text-success"><?= number_format($jumlah_reward_siswa) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill extra-small">
                        Apresiasi Positif
                    </span>
                    <a href="<?= base_url('reward') ?>" class="text-success text-decoration-none extra-small fw-bold">
                        Lihat <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Catatan Pelanggaran -->
        <div class="col-6 col-xl-3">
            <div class="kpi-stat-card">
                <div class="kpi-glow" style="background: #ef4444;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                        <i class="bi bi-shield-fill-exclamation"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Pelanggaran</div>
                        <h2 class="fw-bold outfit mb-0 text-danger"><?= number_format($jumlah_pelanggaran_siswa) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill extra-small">
                        Semester <?= htmlspecialchars($semester_aktif) ?>
                    </span>
                    <a href="<?= base_url('pelanggaran') ?>" class="text-danger text-decoration-none extra-small fw-bold">
                        Bimbingan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         EXECUTIVE CONTROL CENTER: LAYANAN CEPAT
         ========================================== -->
    <div class="adm-card p-3 mb-4 fade-in-up">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                <i class="bi bi-grid-fill text-primary me-2"></i> Layanan Cepat Administrasi & Operasional
            </h6>
            <span class="text-muted extra-small fw-bold text-uppercase">Pusat Kendali ERP</span>
        </div>
        <div class="action-grid">
            <a href="<?= base_url('piket') ?>" class="action-tile">
                <div class="action-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <p class="action-title">Presensi & Piket</p>
            </a>
            <a href="<?= base_url('pelanggaran/tambah') ?>" class="action-tile">
                <div class="action-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <p class="action-title">Input Pelanggaran</p>
            </a>
            <a href="<?= base_url('reward/tambah') ?>" class="action-tile">
                <div class="action-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-award"></i>
                </div>
                <p class="action-title">Input Reward</p>
            </a>
            <a href="<?= base_url('siswa') ?>" class="action-tile">
                <div class="action-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-person-lines-fill"></i>
                </div>
                <p class="action-title">Data Siswa</p>
            </a>
            <a href="<?= base_url('guru') ?>" class="action-tile">
                <div class="action-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <p class="action-title">Data Guru</p>
            </a>
            <a href="<?= base_url('pengumuman/tambah') ?>" class="action-tile">
                <div class="action-icon bg-purple bg-opacity-10 text-purple" style="color:#8b5cf6;">
                    <i class="bi bi-megaphone"></i>
                </div>
                <p class="action-title">Pengumuman</p>
            </a>
            <a href="<?= base_url('rombel') ?>" class="action-tile">
                <div class="action-icon bg-teal bg-opacity-10" style="color:#0d9488;">
                    <i class="bi bi-door-open"></i>
                </div>
                <p class="action-title">Rombel Kelas</p>
            </a>
            <a href="<?= base_url('home/cetak_semua') ?>" class="action-tile">
                <div class="action-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-printer"></i>
                </div>
                <p class="action-title">Cetak Rekap</p>
            </a>
            <a href="<?= base_url('pengaturan') ?>" class="action-tile">
                <div class="action-icon bg-dark bg-opacity-10 text-dark">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <p class="action-title">Pengaturan</p>
            </a>
            <button type="button" class="action-tile border-0 w-100" data-bs-toggle="modal" data-bs-target="#modalPetugas">
                <div class="action-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
                <p class="action-title">Petugas Hari Ini</p>
            </button>
        </div>
    </div>

    <!-- ==========================================
         LIVE OPERASIONAL & JURNAL PIKET HARI INI
         ========================================== -->
    <?php if (isset($piket_summary)): ?>
    <div class="adm-card p-4 mb-4 fade-in-up">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-clipboard-pulse"></i>
                </div>
                <div>
                    <h6 class="fw-bold outfit text-dark mb-0">Laporan Kedisiplinan & Operasional Hari Ini</h6>
                    <small class="text-muted"><?= date('d F Y') ?> — Rekap Kehadiran & Tata Tertib Harian</small>
                </div>
            </div>
            <a href="<?= base_url('piket/jurnal') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                Buka Jurnal Piket <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            <!-- Siswa Kesiangan -->
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-4 border text-center h-100" style="background: rgba(245, 158, 11, 0.04); border-color: rgba(245, 158, 11, 0.2) !important;">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px;">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark outfit"><?= $piket_summary['kesiangan'] ?></h3>
                    <small class="text-muted fw-bold">Siswa Kesiangan</small>
                </div>
            </div>

            <!-- Pelanggaran Penampilan -->
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-4 border text-center h-100" style="background: rgba(239, 68, 68, 0.04); border-color: rgba(239, 68, 68, 0.2) !important;">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px;">
                        <i class="bi bi-person-badge fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark outfit"><?= $piket_summary['penampilan'] ?></h3>
                    <small class="text-muted fw-bold">Pelanggaran Seragam</small>
                </div>
            </div>

            <!-- Guru Absen -->
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-4 border text-center h-100" style="background: rgba(79, 70, 229, 0.04); border-color: rgba(79, 70, 229, 0.2) !important;">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px;">
                        <i class="bi bi-person-x fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark outfit"><?= $piket_summary['guru_absen'] ?></h3>
                    <small class="text-muted fw-bold">Guru Izin / Absen</small>
                </div>
            </div>

            <!-- Siswa Absen -->
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-4 border text-center h-100" style="background: rgba(16, 185, 129, 0.04); border-color: rgba(16, 185, 129, 0.2) !important;">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px;">
                        <i class="bi bi-people fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark outfit"><?= $piket_summary['siswa_absen'] ?></h3>
                    <small class="text-muted fw-bold">Siswa Tidak Hadir (S/I/A)</small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ==========================================
         MODE KHUSUS: RAMADHAN KHIDMAT (JIKA AKTIF)
         ========================================== -->
    <?php if ($is_ramadhan): ?>
    <div class="adm-card border-0 mb-4 p-4 text-white fade-in-up" 
        style="background: linear-gradient(135deg, #059669 0%, #064e3b 100%);">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                <i class="bi bi-stars"></i> RAMADHAN KHIDMAT 1447H
            </span>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="fw-bold outfit text-white mb-2">Marhaban Ya Ramadhan! ✨</h2>
                <p class="text-white text-opacity-75 mb-3 fs-6">
                    Pantau kegiatan pembiasaan ibadah puasa dan jurnal kebaikan siswa setiap harinya.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('jurnal_ramadhan') ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                        <i class="bi bi-grid-fill me-1"></i> Dashboard Monitoring
                    </a>
                    <a href="<?= base_url('jurnal_ramadhan/rekap') ?>" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor Laporan
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-end">
                <i class="bi bi-moon-stars text-white text-opacity-25" style="font-size: 6.5rem;"></i>
            </div>
        </div>
    </div>

    <!-- Ramadhan Stats -->
    <div class="row g-3 mb-4 fade-in-up">
        <div class="col-md-6">
            <div class="adm-card p-4 text-white" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; font-size: 1.8rem;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        <div class="text-white text-opacity-75 small fw-bold">JURNAL MASUK HARI INI</div>
                        <h2 class="fw-bold outfit mb-0 text-white"><?= number_format($total_jurnal_hari_ini ?? 0) ?> Aksi</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="adm-card p-4 text-dark" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-black bg-opacity-10 text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; font-size: 1.8rem;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <div class="text-dark text-opacity-75 small fw-bold">TOTAL INFAK (POE IBU)</div>
                        <h2 class="fw-bold outfit mb-0 text-dark">Rp <?= number_format($total_infak_hari_ini ?? 0, 0, ',', '.') ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ==========================================
         MODE KHUSUS: HALL OF FAME / RANKING PARALEL
         ========================================== -->
    <?php if (isset($dashboard_mode) && $dashboard_mode == 'ranking_paralel'): ?>
    <div class="adm-card p-4 mb-4 fade-in-up">
        <div class="text-center mb-4">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-1">HALL OF FAME</span>
            <h3 class="fw-bold outfit text-dark mb-1">Siswa Berprestasi Akademik Tertinggi</h3>
            <p class="text-muted small">Peringkat paralel nilai terbaik per angkatan</p>
        </div>
        <div class="row g-3">
            <?php
            $grades = ['X', 'XI', 'XII'];
            $grade_colors = ['X' => '#0ea5e9', 'XI' => '#f59e0b', 'XII' => '#f43f5e'];
            foreach ($grades as $grade):
                $gr = isset($rankings[$grade]) ? $rankings[$grade] : []; ?>
                <div class="col-md-4">
                    <div class="adm-card-flat overflow-hidden h-100">
                        <div class="px-4 py-2 text-center fw-bold text-white shadow-sm" style="background: <?= $grade_colors[$grade] ?>;">
                            KELAS <?= $grade ?>
                        </div>
                        <div class="p-3">
                            <?php if (!empty($gr)):
                                foreach ($gr as $rank => $s): ?>
                                    <div class="d-flex align-items-center p-2 mb-2 rounded-3 <?= $rank == 0 ? 'bg-light border shadow-sm' : '' ?>">
                                        <div class="position-relative me-3">
                                            <?php 
                                            $foto_src = (!empty($s['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $s['foto'])) 
                                                ? base_url('assets/foto_siswa/' . $s['foto']) 
                                                : base_url('assets/foto_siswa/default.jpg'); 
                                            ?>
                                            <img src="<?= $foto_src ?>"
                                                loading="lazy" class="rounded-circle border" style="width:42px; height:42px; object-fit:cover;"
                                                onerror="this.src='<?= base_url('assets/foto_siswa/default.jpg') ?>'">
                                            <span class="position-absolute bottom-0 start-50 translate-middle-x badge rounded-pill <?= $rank == 0 ? 'bg-warning text-dark' : 'bg-dark' ?>" style="font-size: 0.55rem;">
                                                #<?= $rank + 1 ?>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 text-truncate">
                                            <div class="fw-bold small text-dark text-truncate"><?= htmlspecialchars($s['nama']) ?></div>
                                            <small class="text-muted d-block" style="font-size:0.7rem;"><?= htmlspecialchars($s['rombel']) ?></small>
                                        </div>
                                        <div class="text-end ms-2">
                                            <span class="fw-bold text-primary small"><?= number_format($s['total']) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach;
                            else: ?>
                                <div class="p-4 text-center text-muted small">Belum ada data nilai.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ==========================================
         JADWAL MENGAJAR ADMIN (JIKA ADMIN ADALAH GURU)
         ========================================== -->
    <?php if ($is_guru && !empty($jadwal_guru)): ?>
    <div class="adm-card p-4 mb-4 fade-in-up">
        <div class="d-flex align-items-center mb-3">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                <i class="bi bi-calendar-check-fill fs-5"></i>
            </div>
            <div>
                <h6 class="fw-bold outfit text-dark mb-0">Jadwal Mengajar Saya</h6>
                <small class="text-muted">Mata pelajaran yang Anda ampu sebagai Guru</small>
            </div>
        </div>
        <div class="row g-3">
            <?php foreach ($jadwal_guru as $j): ?>
                <div class="col-md-4">
                    <div class="p-3 rounded-4 bg-light d-flex align-items-center gap-3">
                        <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            <span class="fw-bold outfit"><?= substr($j->nama_mapel, 0, 1) ?></span>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 0.85rem;"><?= $j->nama_mapel ?></h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-white text-primary border rounded-pill extra-small">
                                    <?= $j->rombel_nama ?>
                                </span>
                                <a href="<?= base_url('akademik/kuis/' . $j->id) ?>" class="text-decoration-none extra-small fw-bold text-primary">
                                    Kelola <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ==========================================
         CORE ANALYTICS & INSIGHT SECTION
         ========================================== -->
    <div class="row g-4 mb-4">
        <!-- Kolom Kiri: Tren Evaluasi 12 Bulan & Demografi -->
        <div class="col-xl-8">
            <!-- Grafik Evaluasi Perilaku -->
            <div class="adm-card p-4 mb-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold outfit text-dark mb-1">Tren Evaluasi Perilaku Siswa</h6>
                        <small class="text-muted">Perbandingan Reward Prestasi vs Pelanggaran (TA <?= htmlspecialchars($selected_tahun_label) ?> • Pelanggaran: Semester <?= htmlspecialchars($semester_aktif) ?>)</small>
                    </div>
                    <div class="d-flex gap-3">
                        <span class="badge-pill-custom bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Reward Siswa
                        </span>
                        <span class="badge-pill-custom bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Pelanggaran
                        </span>
                    </div>
                </div>
                <div style="height: 320px;">
                    <canvas id="grafikAdmin"></canvas>
                </div>
            </div>

            <!-- Demografi Siswa Per Rombel -->
            <?php if (!empty($demografi_siswa)): ?>
            <div class="adm-card p-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0">
                        <i class="bi bi-bar-chart-steps text-primary me-2"></i> Distribusi Demografi Kelas & Gender
                    </h6>
                    <span class="text-muted extra-small fw-bold">Total <?= count($rombel_list) ?> Kelas</span>
                </div>
                <div class="table-responsive" style="max-height: 250px;">
                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Rombel</th>
                                <th class="text-center">Laki-laki (L)</th>
                                <th class="text-center">Perempuan (P)</th>
                                <th class="text-center">Total Siswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grouped_rombel = [];
                            foreach ($demografi_siswa as $d) {
                                if (!isset($grouped_rombel[$d->rombel_nama])) {
                                    $grouped_rombel[$d->rombel_nama] = ['L' => 0, 'P' => 0];
                                }
                                if (strtoupper($d->jenis_kelamin ?? '') == 'L') $grouped_rombel[$d->rombel_nama]['L'] = (int)$d->jumlah;
                                elseif (strtoupper($d->jenis_kelamin ?? '') == 'P') $grouped_rombel[$d->rombel_nama]['P'] = (int)$d->jumlah;
                            }
                            foreach ($grouped_rombel as $r_nama => $counts):
                                $sub_tot = $counts['L'] + $counts['P'];
                            ?>
                            <tr>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($r_nama) ?></td>
                                <td class="text-center text-primary fw-bold"><?= $counts['L'] ?></td>
                                <td class="text-center text-danger fw-bold"><?= $counts['P'] ?></td>
                                <td class="text-center fw-bold"><?= $sub_tot ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: Star of the Year, Top Pelanggaran, Petugas -->
        <div class="col-xl-4">
            <!-- STAR OF THE YEAR -->
            <div class="adm-card p-4 mb-4 text-center fade-in-up" 
                style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.05) 0%, rgba(251, 191, 36, 0.1) 100%); border-top: 4px solid #f59e0b !important;">
                <div class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-3" style="font-size: 0.7rem;">
                    ⭐ STAR OF THE YEAR
                </div>
                
                <?php if (!empty($top_reward_siswa)): ?>
                    <div class="position-relative d-inline-block mb-3">
                        <?php 
                        $top_foto_src = (!empty($top_reward_siswa->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $top_reward_siswa->foto))
                            ? base_url('assets/foto_siswa/' . $top_reward_siswa->foto)
                            : base_url('assets/foto_siswa/default.jpg');
                        ?>
                        <img src="<?= $top_foto_src ?>"
                            loading="lazy" class="rounded-circle border border-4 border-white shadow"
                            style="width: 105px; height: 105px; object-fit: cover;"
                            onerror="this.src='<?= base_url('assets/foto_siswa/default.jpg') ?>'">
                        <div class="position-absolute bottom-0 end-0 bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center shadow"
                            style="width: 32px; height: 32px; font-size: 0.9rem;">
                            🏆
                        </div>
                    </div>
                    <h5 class="fw-bold outfit text-dark mb-1 text-truncate"><?= htmlspecialchars($top_reward_siswa->nama) ?></h5>
                    <p class="text-muted extra-small mb-3 fw-medium">Siswa Teladan & Paling Aktif Berprestasi</p>
                    <div class="badge bg-warning bg-opacity-20 text-dark border border-warning border-opacity-50 px-4 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                        <i class="bi bi-star-fill text-warning me-1"></i> <?= number_format($top_reward_siswa->total_point) ?> POIN
                    </div>
                <?php else: ?>
                    <div class="py-4 text-muted">
                        <i class="bi bi-award fs-1 opacity-25"></i>
                        <p class="small mt-2 mb-0">Belum ada data reward periode ini.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TOP 5 PELANGGARAN -->
            <div class="adm-card p-4 mb-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0">
                        <i class="bi bi-exclamation-octagon text-danger me-2"></i> 5 Pelanggaran Terbanyak
                    </h6>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 extra-small fw-semibold">Sem. <?= htmlspecialchars($semester_aktif) ?></span>
                </div>
                <div class="list-group list-group-flush">
                    <?php if (!empty($top_pelanggaran_types)):
                        foreach ($top_pelanggaran_types as $i => $item): ?>
                            <div class="list-group-item px-0 border-0 bg-transparent py-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <span class="badge rounded-circle bg-danger bg-opacity-10 text-danger fw-bold" style="width:22px; height:22px; display:inline-flex; align-items:center; justify-content:center; font-size:0.65rem;">
                                            <?= $i + 1 ?>
                                        </span>
                                        <span class="text-dark fw-bold small text-truncate" style="max-width: 175px;">
                                            <?= htmlspecialchars($item->pelanggaran_nama) ?>
                                        </span>
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 extra-small fw-bold">
                                        <?= $item->jumlah ?>x
                                    </span>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div class="text-center py-3 text-muted">
                            <i class="bi bi-shield-check text-success fs-3 opacity-50"></i>
                            <p class="small mt-1 mb-0">Kondisi ketertiban sangat kondusif.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PETUGAS PIKET & PPP HARI INI SHORTCUT -->
            <div class="adm-card p-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0">
                        <i class="bi bi-shield-shaded text-primary me-2"></i> Petugas Hari Ini
                    </h6>
                    <button class="btn btn-sm btn-link p-0 text-decoration-none fw-bold extra-small" data-bs-toggle="modal" data-bs-target="#modalPetugas">
                        Selengkapnya <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
                <div class="p-3 rounded-4 bg-light mb-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small fw-bold text-dark">Petugas Piket</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill extra-small">
                            <?= !empty($petugas_piket_hari_ini) ? count($petugas_piket_hari_ini).' Guru' : 'Belum Ditentukan' ?>
                        </span>
                    </div>
                </div>
                <div class="p-3 rounded-4 bg-light">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small fw-bold text-dark">Pembiasaan Positif (PPP)</span>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill extra-small">
                            <?= !empty($petugas_ppp_hari_ini) ? count($petugas_ppp_hari_ini).' Petugas' : 'Belum Ditentukan' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         PENGUMUMAN & INFORMASI SEKOLAH
         ========================================== -->
    <?php if (!empty($pengumuman_list)): ?>
    <div class="adm-card p-4 mb-4 fade-in-up">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <div>
                    <h6 class="fw-bold outfit text-dark mb-0">Pengumuman & Warta Sekolah</h6>
                    <small class="text-muted">Informasi resmi untuk pendidik dan staf</small>
                </div>
            </div>
            <a href="<?= base_url('pengumuman') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                Semua Pengumuman <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            <?php foreach ($pengumuman_list as $p):
                $theme = [
                    'keagamaan' => ['bg' => '#10b981', 'icon' => 'moon-stars-fill', 'label' => 'Keagamaan'],
                    'akademik'  => ['bg' => '#6366f1', 'icon' => 'book-half', 'label' => 'Akademik'],
                    'kesiswa'   => ['bg' => '#f59e0b', 'icon' => 'journal-text', 'label' => 'Kesiswaan'],
                    'sistem'    => ['bg' => '#f97316', 'icon' => 'gear-wide-connected', 'label' => 'Sistem'],
                ][isset($p['tipe']) ? $p['tipe'] : 'akademik'];
            ?>
                <div class="col-md-6">
                    <div class="p-3 rounded-4 border bg-white shadow-sm position-relative overflow-hidden h-100"
                        onclick="showAnnounceModal(<?= htmlspecialchars(json_encode($p)) ?>)"
                        style="cursor: pointer; transition: all 0.2s;">
                        <div class="d-flex align-items-center mb-2 gap-2">
                            <span class="badge rounded-pill px-2 py-1 extra-small"
                                style="background: <?= $theme['bg'] ?>15; color: <?= $theme['bg'] ?>;">
                                <i class="bi bi-<?= $theme['icon'] ?> me-1"></i> <?= $theme['label'] ?>
                            </span>
                            <small class="text-muted extra-small ms-auto">
                                <?= date('d/m/Y', strtotime($p['created_at'])) ?>
                            </small>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($p['judul']) ?></h6>
                        <div class="extra-small text-muted text-truncate"><?= strip_tags($p['isi']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- ==========================================
     FLOATING DARK MODE TOGGLE BUTTON
     ========================================== -->
<button type="button" class="btn-dark-toggle" id="btnToggleDarkMode" title="Ganti Mode Gelap / Terang">
    <i class="bi bi-moon-stars-fill"></i>
</button>

<!-- ==========================================
     SHARED MODAL COMPONENTS
     ========================================== -->
<?php $this->load->view('dashboard/modal_petugas'); ?>
<?php $this->load->view('dashboard/modal_inbox_guru'); ?>

<!-- MODAL APRESIASI LUXURY (IF RANKING PARALEL) -->
<?php if (isset($dashboard_mode) && $dashboard_mode == 'ranking_paralel'): ?>
<div class="modal fade" id="modalApresiasi" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0"
            style="border-radius: 40px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
            <div id="confetti-side" style="position: absolute; width: 100%; height: 100%; pointer-events: none; z-index: 1;"></div>
            <div class="modal-body p-5 text-center position-relative" style="z-index: 2;">
                <div class="position-absolute top-0 end-0 p-4">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="mb-4">
                    <i class="bi bi-trophy-fill text-warning" style="font-size: 5rem; filter: drop-shadow(0 0 20px rgba(245, 158, 11, 0.4));"></i>
                </div>
                <h2 class="text-white fw-bold mb-2 outfit">Pencapaian Terbaik! 🏆</h2>
                <p class="text-white-50 mb-4 fs-6">Selamat kepada para juara yang telah menunjukkan dedikasi luar biasa tahun ini.</p>

                <div class="row g-4 justify-content-center">
                    <?php foreach ($grades as $grade):
                        $top_s = isset($rankings[$grade][0]) ? $rankings[$grade][0] : null;
                        if ($top_s): ?>
                            <div class="col-md-4">
                                <div class="p-4 rounded-5 h-100 shadow-lg border border-white border-opacity-10"
                                    style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                                    <h6 class="text-warning-emphasis fw-bold mb-3">KELAS <?= $grade ?></h6>
                                    <div class="position-relative mb-3 d-inline-block">
                                        <?php 
                                        $modal_foto_src = (!empty($top_s['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $top_s['foto']))
                                            ? base_url('assets/foto_siswa/' . $top_s['foto'])
                                            : base_url('assets/foto_siswa/default.jpg');
                                        ?>
                                        <img src="<?= $modal_foto_src ?>"
                                            loading="lazy" class="rounded-circle border border-4 border-warning shadow-lg"
                                            style="width: 100px; height: 100px; object-fit: cover;"
                                            onerror="this.src='<?= base_url('assets/foto_siswa/default.jpg') ?>'">
                                        <div class="position-absolute bottom-0 start-50 translate-middle-x bg-warning text-dark px-2 py-0 rounded-pill fw-bold shadow border" style="font-size:0.6rem;">
                                            #1 Champion
                                        </div>
                                    </div>
                                    <h6 class="text-white fw-bold mb-1 px-2 text-truncate"><?= htmlspecialchars($top_s['nama']) ?></h6>
                                    <small class="text-white-50 d-block"><?= htmlspecialchars($top_s['rombel']) ?></small>
                                </div>
                            </div>
                        <?php endif;
                    endforeach; ?>
                </div>
                <div class="mt-4">
                    <button type="button" class="btn btn-warning rounded-pill px-5 py-2 fw-bold shadow-lg" data-bs-dismiss="modal">
                        TUTUP APRESIASI
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ==========================================
     CLIENT SCRIPTS & CHART CONFIG
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Digital Clock (WIB)
    function updateClock() {
        const el = document.getElementById('realtime-clock');
        if (el) {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            el.textContent = timeStr + ' WIB';
        }
    }
    updateClock();
    setInterval(updateClock, 1000);

    // 2. Dark Mode Toggle
    const themeBtn = document.getElementById('btnToggleDarkMode');
    const currentTheme = localStorage.getItem('sasti_theme') || 'light';
    applyTheme(currentTheme);

    function applyTheme(t) {
        document.documentElement.setAttribute('data-theme', t);
        localStorage.setItem('sasti_theme', t);
        if (themeBtn) {
            themeBtn.innerHTML = t === 'dark' ? '<i class="bi bi-sun-fill text-warning"></i>' : '<i class="bi bi-moon-stars-fill text-primary"></i>';
        }
    }

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const now = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(now);
        });
    }

    // 3. RFID Global Scanner
    const rfidInput = document.getElementById('rfid_global');
    if (rfidInput) {
        rfidInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const rfid = this.value.trim();
                if (!rfid) return;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= site_url("surat/cek_rfid") ?>';
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'rfid';
                input.value = rfid;
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // 4. Chart Evaluasi Perilaku
    const chartEl = document.getElementById('grafikAdmin');
    if (chartEl && typeof Chart !== 'undefined') {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(0, 0, 0, 0.05)';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        new Chart(chartEl, {
            type: 'line',
            data: {
                labels: <?= json_encode(isset($grafik_bulan) ? $grafik_bulan : []) ?>,
                datasets: [
                    {
                        label: 'Reward',
                        data: <?= json_encode(isset($grafik_reward) ? $grafik_reward : []) ?>,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.12)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#10b981',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Pelanggaran',
                        data: <?= json_encode(isset($grafik_pelanggaran) ? $grafik_pelanggaran : []) ?>,
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.12)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#ef4444',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 12,
                        cornerRadius: 10
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { family: 'Inter', size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { family: 'Inter', size: 11 } }
                    }
                }
            }
        });
    }

    // 5. Auto Show Appreciation Modal (if ranking mode active)
    <?php if (isset($dashboard_mode) && $dashboard_mode == 'ranking_paralel'): ?>
        setTimeout(() => {
            const appreciationModal = new bootstrap.Modal('#modalApresiasi');
            appreciationModal.show();
        }, 600);
    <?php endif; ?>
});
</script>