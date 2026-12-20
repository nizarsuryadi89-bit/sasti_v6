<?php if (isset($dashboard_mode) && $dashboard_mode == 'ranking_paralel'): ?>
    <!-- Modal Apresiasi Juara Paralel (Loaded early for ranking mode) -->
    <div class="modal fade" id="modalApresiasiJuara" tabindex="-1" aria-hidden="true">
        <!-- ... modal content ... -->
    </div>
<?php endif; ?>

<?php
$bg_url         = base_url('assets/bg_sasti_navy.png');
$logo_url       = base_url('assets/logo_sasti_baru.png');
$emblem_url     = base_url('assets/logo_patas.png');
$nama_sekolah   = 'SMAN 4 Tasikmalaya';
$alamat_sekolah = 'Jl. Letkol RE. Djaelani Kota Tasikmalaya';
$email_sekolah  = 'info@sman4-tsm.sch.id';
$telp_sekolah   = '(0265) 330015';

if (isset($sekolah) && is_object($sekolah)) {
    if (!empty($sekolah->bg_login)) {
        $bg_url = base_url('assets/' . $sekolah->bg_login);
    }
    if (!empty($sekolah->sekolah)) {
        $nama_sekolah = $sekolah->sekolah;
    }
    if (!empty($sekolah->alamat)) {
        $alamat_sekolah = trim($sekolah->alamat . (!empty($sekolah->kota) ? ', ' . $sekolah->kota : ''));
    }
    if (!empty($sekolah->email)) {
        $email_sekolah = $sekolah->email;
    }
    if (!empty($sekolah->telepon)) {
        $telp_sekolah = $sekolah->telepon;
    }
}

$deskripsi = 'SASTI (Sistem Aplikasi Sekolah Terintegrasi) ' . $nama_sekolah . '. Integrasi layanan akademik, kesiswaan, presensi, dan komunikasi sekolah dalam satu portal modern.';

// Server-side fallback greeting (refined live by JS on load)
$jam_sekarang = (int) date('G');
if ($jam_sekarang >= 4 && $jam_sekarang < 11) {
    $salam_awal = 'Selamat Pagi';
} elseif ($jam_sekarang >= 11 && $jam_sekarang < 15) {
    $salam_awal = 'Selamat Siang';
} elseif ($jam_sekarang >= 15 && $jam_sekarang < 18) {
    $salam_awal = 'Selamat Sore';
} else {
    $salam_awal = 'Selamat Malam';
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* Hide default app chrome on login page */
    .navbar-modern,
    .mobile-dock,
    .sidebar,
    .sidebar-overlay,
    .top-header,
    .mobile-header {
        display: none !important;
    }

    :root {
        --sasti-navy: #0b1224;
        --sasti-navy-2: #111c38;
        --sasti-primary: #2563eb;
        --sasti-primary-hover: #1d4ed8;
        --sasti-indigo: #4f46e5;
        --sasti-cyan: #06b6d4;
        --sasti-surface: #ffffff;
        --sasti-surface-soft: #f8fafc;
        --sasti-border: #e2e8f0;
        --sasti-text: #0f172a;
        --sasti-muted: #64748b;
    }

    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        min-height: 100vh !important;
        background: var(--sasti-surface-soft) !important;
        background-image: none !important;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif !important;
        overflow-x: hidden !important;
        color: var(--sasti-text);
    }

    /* ===== MAIN SHELL ===== */
    .sasti-login-shell {
        display: flex;
        min-height: 100vh;
        width: 100%;
        position: relative;
        background: var(--sasti-surface-soft);
    }

    /* ===== LEFT SHOWCASE PANEL (DESKTOP) ===== */
    .sasti-showcase {
        flex: 1 1 56%;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 2.75rem 3.75rem;
        color: #ffffff;
        background-color: var(--sasti-navy);
        background-image: url('<?= $bg_url ?>');
        background-size: cover;
        background-position: center;
        overflow: hidden;
    }

    .sasti-showcase::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 15% 18%, rgba(59, 130, 246, 0.32) 0%, transparent 45%),
            radial-gradient(circle at 85% 80%, rgba(99, 102, 241, 0.28) 0%, transparent 48%),
            linear-gradient(145deg, rgba(8, 15, 34, 0.94) 0%, rgba(15, 27, 56, 0.84) 55%, rgba(11, 20, 44, 0.92) 100%);
        z-index: 1;
    }

    .sasti-showcase::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 26px 26px;
        opacity: 0.55;
        z-index: 1;
        pointer-events: none;
    }

    .sasti-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        z-index: 1;
        pointer-events: none;
        animation: sastiFloat 11s ease-in-out infinite alternate;
    }

    .sasti-orb-1 {
        width: 320px;
        height: 320px;
        background: rgba(37, 99, 235, 0.28);
        top: -80px;
        right: -60px;
    }

    .sasti-orb-2 {
        width: 260px;
        height: 260px;
        background: rgba(6, 182, 212, 0.2);
        bottom: 60px;
        left: -60px;
        animation-delay: -4s;
    }

    @keyframes sastiFloat {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(18px, -16px) scale(1.08); }
    }

    .sasti-showcase-inner {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        max-width: 640px;
    }

    /* Brand Bar */
    .sasti-brand-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .sasti-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        padding: 8px 16px 8px 10px;
        border-radius: 16px;
    }

    .sasti-logo-box {
        background: #ffffff;
        border-radius: 11px;
        padding: 5px 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
    }

    .sasti-logo-box img {
        height: 28px;
        width: auto;
        object-fit: contain;
        display: block;
    }

    .sasti-emblem-mini {
        width: 34px;
        height: 34px;
        object-fit: contain;
        filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
    }

    .sasti-school-meta {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .sasti-school-meta .school-tag {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #93c5fd;
    }

    .sasti-school-meta .school-name {
        font-size: 0.88rem;
        font-weight: 700;
        color: #ffffff;
    }

    .sasti-live-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.14);
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        color: #e2e8f0;
        backdrop-filter: blur(10px);
    }

    .sasti-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.22);
    }

    /* Hero Copy */
    .sasti-hero-body {
        margin: 2.5rem 0;
    }

    .sasti-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.24), rgba(6, 182, 212, 0.18));
        border: 1px solid rgba(147, 197, 253, 0.32);
        color: #bae6fd;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        margin-bottom: 1.25rem;
    }

    .sasti-hero-title {
        font-size: clamp(2.15rem, 3.1vw, 3.15rem) !important;
        font-weight: 800 !important;
        line-height: 1.15 !important;
        letter-spacing: -0.03em !important;
        color: #ffffff !important;
        margin-bottom: 1.15rem !important;
    }

    .sasti-hero-title span {
        background: linear-gradient(95deg, #60a5fa 0%, #38bdf8 55%, #a5b4fc 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .sasti-hero-desc {
        font-size: 1rem !important;
        line-height: 1.65;
        color: rgba(226, 232, 240, 0.86);
        max-width: 540px;
        margin-bottom: 2rem;
    }

    /* Feature Bento Cards */
    .sasti-feature-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .sasti-feature-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.11);
        border-radius: 16px;
        padding: 14px 16px;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease;
    }

    .sasti-feature-card:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(147, 197, 253, 0.35);
    }

    .sasti-feature-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .sasti-feature-icon.blue {
        background: rgba(59, 130, 246, 0.22);
        color: #93c5fd;
    }

    .sasti-feature-icon.emerald {
        background: rgba(16, 185, 129, 0.22);
        color: #6ee7b7;
    }

    .sasti-feature-icon.violet {
        background: rgba(139, 92, 246, 0.22);
        color: #c4b5fd;
    }

    .sasti-feature-icon.amber {
        background: rgba(245, 158, 11, 0.22);
        color: #fcd34d;
    }

    .sasti-feature-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 2px;
    }

    .sasti-feature-sub {
        font-size: 0.75rem;
        color: rgba(203, 213, 225, 0.8);
        line-height: 1.4;
    }

    /* Showcase Footer */
    .sasti-showcase-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        font-size: 0.78rem;
        color: rgba(203, 213, 225, 0.82);
    }

    .sasti-showcase-footer-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* ===== MOBILE TOP HERO (< 992px) ===== */
    .sasti-mobile-hero {
        display: none;
    }

    /* ===== RIGHT AUTH PANEL ===== */
    .sasti-auth-panel {
        flex: 0 0 44%;
        max-width: 560px;
        min-width: 430px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2.5rem 2.75rem;
        position: relative;
        z-index: 5;
        box-shadow: -16px 0 48px rgba(15, 23, 42, 0.08);
    }

    .sasti-auth-card {
        width: 100%;
        max-width: 400px;
    }

    .sasti-auth-header {
        margin-bottom: 1.75rem;
    }

    .sasti-greeting-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        margin-bottom: 0.9rem;
    }

    .sasti-card-title {
        font-size: 1.75rem !important;
        font-weight: 800 !important;
        letter-spacing: -0.025em !important;
        color: #0f172a !important;
        margin-bottom: 0.35rem !important;
        line-height: 1.2 !important;
    }

    .sasti-card-subtitle {
        font-size: 0.9rem !important;
        color: #64748b;
        margin-bottom: 0;
        line-height: 1.5;
    }

    /* Error & Success Alerts */
    .sasti-alert {
        border-radius: 14px;
        padding: 13px 15px;
        font-size: 0.84rem;
        line-height: 1.45;
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 1.35rem;
        animation: sastiFadeSlide 0.28s ease-out;
    }

    .sasti-alert-error {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        color: #ffffff;
        box-shadow: 0 8px 20px -6px rgba(220, 38, 38, 0.45);
    }

    .sasti-alert-error a {
        color: #fef08a !important;
        text-decoration: underline !important;
        font-weight: 700;
    }

    .sasti-alert-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff;
        box-shadow: 0 8px 20px -6px rgba(5, 150, 105, 0.4);
    }

    .sasti-alert i {
        font-size: 1.15rem;
        margin-top: 1px;
        flex-shrink: 0;
    }

    @keyframes sastiFadeSlide {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Modern Input Groups */
    .sasti-field {
        margin-bottom: 1.15rem;
    }

    .sasti-field-label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 7px;
    }

    .sasti-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #334155;
        letter-spacing: 0.01em;
        margin: 0;
    }

    .sasti-forgot-link {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--sasti-primary);
        text-decoration: none;
        transition: color 0.2s;
        white-space: nowrap;
    }

    .sasti-forgot-link:hover {
        color: var(--sasti-primary-hover);
        text-decoration: underline;
    }

    .sasti-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .sasti-input-wrap:hover {
        border-color: #cbd5e1;
    }

    .sasti-input-wrap:focus-within {
        background: #ffffff;
        border-color: var(--sasti-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13);
    }

    .sasti-input-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 48px;
        color: #94a3b8;
        font-size: 1.08rem;
        flex-shrink: 0;
        transition: color 0.2s;
    }

    .sasti-input-wrap:focus-within .sasti-input-icon {
        color: var(--sasti-primary);
    }

    .sasti-input {
        width: 100%;
        height: 48px;
        border: none !important;
        outline: none !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 14px 0 0 !important;
        font-size: 0.94rem !important;
        font-weight: 500;
        color: #0f172a !important;
        min-width: 0;
    }

    .sasti-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .sasti-pwd-toggle {
        border: none;
        background: transparent;
        color: #64748b;
        width: 44px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.08rem;
        cursor: pointer;
        flex-shrink: 0;
        border-radius: 0 12px 12px 0;
        transition: color 0.2s, background-color 0.2s;
    }

    .sasti-pwd-toggle:hover {
        color: #0f172a;
        background: rgba(15, 23, 42, 0.04);
    }

    .sasti-capslock-hint {
        display: none;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        font-size: 0.74rem;
        font-weight: 600;
        color: #d97706;
    }

    .sasti-capslock-hint.show {
        display: inline-flex;
    }

    /* Primary Submit Button */
    .sasti-submit-btn {
        width: 100%;
        height: 50px;
        margin-top: 0.5rem;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        color: #ffffff;
        font-size: 0.94rem !important;
        font-weight: 700;
        letter-spacing: 0.01em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        cursor: pointer;
        box-shadow: 0 10px 24px -6px rgba(37, 99, 235, 0.48);
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        white-space: nowrap;
    }

    .sasti-submit-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 14px 28px -6px rgba(37, 99, 235, 0.56);
        filter: brightness(1.04);
    }

    .sasti-submit-btn:active:not(:disabled) {
        transform: translateY(0);
    }

    .sasti-submit-btn:disabled {
        opacity: 0.85;
        cursor: not-allowed;
    }

    /* Divider */
    .sasti-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 1.5rem 0 1.1rem;
        color: #94a3b8;
        font-size: 0.73rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .sasti-divider::before,
    .sasti-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    /* Kiosk Quick Button */
    .sasti-kiosk-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 11px 14px;
        border-radius: 13px;
        background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
        border: 1px solid #bae6fd;
        color: #0369a1;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 700;
        transition: all 0.2s ease;
        margin-bottom: 0.75rem;
    }

    .sasti-kiosk-btn:hover {
        background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
        border-color: #7dd3fc;
        color: #0c4a6e;
        transform: translateY(-1px);
    }

    .sasti-kiosk-left {
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    .sasti-kiosk-icon {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #ffffff;
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.14);
        flex-shrink: 0;
    }

    /* Register 2-Column Buttons */
    .sasti-register-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .sasti-register-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 12px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        text-align: center;
    }

    .sasti-register-btn i {
        color: #64748b;
        font-size: 0.95rem;
        transition: color 0.2s;
    }

    .sasti-register-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .sasti-register-btn:hover i {
        color: var(--sasti-primary);
    }

    /* Footer inside Auth Panel */
    .sasti-auth-footer {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
        text-align: center;
    }

    .sasti-help-inline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .sasti-help-inline:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .sasti-mobile-contact {
        display: none;
    }

    /* ===== RESPONSIVE: TABLET & MOBILE (< 992px) ===== */
    @media (max-width: 991.98px) {
        .sasti-login-shell {
            flex-direction: column;
            min-height: 100vh;
            background: #f1f5f9;
        }

        .sasti-showcase {
            display: none !important;
        }

        .sasti-mobile-hero {
            display: block;
            position: relative;
            width: 100%;
            padding: 1.65rem 1.25rem 3.5rem;
            background-color: var(--sasti-navy);
            background-image: url('<?= $bg_url ?>');
            background-size: cover;
            background-position: center;
            color: #ffffff;
            overflow: hidden;
            border-bottom-left-radius: 28px;
            border-bottom-right-radius: 28px;
        }

        .sasti-mobile-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 85% 15%, rgba(59, 130, 246, 0.38) 0%, transparent 50%),
                linear-gradient(155deg, rgba(8, 15, 34, 0.92) 0%, rgba(18, 34, 72, 0.85) 100%);
            z-index: 1;
        }

        .sasti-mobile-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.75rem;
        }

        .sasti-mobile-logos {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 6px 12px 6px 8px;
            border-radius: 16px;
        }

        .sasti-mobile-logos .sasti-logo-box {
            height: 36px;
            padding: 4px 9px;
            border-radius: 10px;
        }

        .sasti-mobile-logos .sasti-logo-box img {
            height: 24px;
        }

        .sasti-mobile-logos .sasti-emblem-mini {
            width: 30px;
            height: 30px;
        }

        .sasti-mobile-school-title {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
            margin: 0;
        }

        .sasti-mobile-school-sub {
            font-size: 0.76rem;
            color: rgba(226, 232, 240, 0.85);
            margin: 0;
        }

        .sasti-auth-panel {
            flex: 1 0 auto;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            background: transparent;
            box-shadow: none;
            padding: 0 16px 28px;
            justify-content: flex-start;
        }

        .sasti-auth-card {
            width: 100%;
            max-width: 440px;
            margin-top: -2.25rem;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 24px;
            padding: 1.6rem 1.35rem 1.4rem;
            box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.14);
        }

        .sasti-auth-header {
            text-align: center;
            margin-bottom: 1.4rem;
        }

        .sasti-card-title {
            font-size: 1.45rem !important;
        }

        .sasti-card-subtitle {
            font-size: 0.84rem !important;
        }

        .sasti-mobile-contact {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            margin-top: 1.15rem;
            font-size: 0.74rem;
            color: #64748b;
            text-align: center;
            max-width: 440px;
            width: 100%;
        }

        .sasti-mobile-contact .contact-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px 14px;
        }
    }

    @media (max-width: 375px) {
        .sasti-auth-card {
            padding: 1.35rem 1.1rem;
        }

        .sasti-register-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="sasti-login-shell">
    <!-- ===== DESKTOP LEFT SHOWCASE ===== -->
    <section class="sasti-showcase" aria-label="Informasi Portal SASTI">
        <div class="sasti-orb sasti-orb-1"></div>
        <div class="sasti-orb sasti-orb-2"></div>

        <div class="sasti-showcase-inner">
            <!-- Top Branding -->
            <div class="sasti-brand-bar">
                <div class="sasti-brand-pill">
                    <div class="sasti-logo-box">
                        <img src="<?= $logo_url ?>" alt="Logo SASTI">
                    </div>
                    <img src="<?= $emblem_url ?>" alt="Logo <?= html_escape($nama_sekolah) ?>" class="sasti-emblem-mini">
                    <div class="sasti-school-meta">
                        <span class="school-tag">Portal Resmi</span>
                        <span class="school-name"><?= html_escape($nama_sekolah) ?></span>
                    </div>
                </div>

                <div class="sasti-live-chip">
                    <span class="sasti-live-dot"></span>
                    <span id="sastiLiveClock">Sistem Aktif</span>
                </div>
            </div>

            <!-- Main Hero Copy & Bento Features -->
            <div class="sasti-hero-body">
                <div class="sasti-eyebrow">
                    <i class="bi bi-stars"></i>
                    <span>Smart, Solutif dan Powerfull</span>
                </div>

                <h1 class="sasti-hero-title">
                    Sistem Aplikasi <span>Sekolah Terintegrasi</span>
                </h1>

                <p class="sasti-hero-desc">
                    <?= html_escape($deskripsi) ?>
                </p>

                <div class="sasti-feature-grid">
                    <div class="sasti-feature-card">
                        <div class="sasti-feature-icon blue"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <div>
                            <div class="sasti-feature-title">Akademik &amp; KBM Digital</div>
                            <div class="sasti-feature-sub">Jadwal, materi, kuis, dan rekap nilai terintegrasi.</div>
                        </div>
                    </div>
                    <div class="sasti-feature-card">
                        <div class="sasti-feature-icon emerald"><i class="bi bi-qr-code-scan"></i></div>
                        <div>
                            <div class="sasti-feature-title">Presensi Real-Time</div>
                            <div class="sasti-feature-sub">Scan RFID, QR ruangan, dan pantauan kehadiran instan.</div>
                        </div>
                    </div>
                    <div class="sasti-feature-card">
                        <div class="sasti-feature-icon violet"><i class="bi bi-shield-lock-fill"></i></div>
                        <div>
                            <div class="sasti-feature-title">Akses Multi-Peran Aman</div>
                            <div class="sasti-feature-sub">Terpisah rapi untuk Guru, Siswa, Wali Kelas, &amp; Orang Tua.</div>
                        </div>
                    </div>
                    <div class="sasti-feature-card">
                        <div class="sasti-feature-icon amber"><i class="bi bi-award-fill"></i></div>
                        <div>
                            <div class="sasti-feature-title">Kesiswaan &amp; Prestasi</div>
                            <div class="sasti-feature-sub">Monitoring poin prestasi, kedisiplinan, dan layanan BK.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom School Info -->
            <div class="sasti-showcase-footer">
                <span class="sasti-showcase-footer-item">
                    <i class="bi bi-geo-alt-fill text-info"></i>
                    <?= html_escape($alamat_sekolah) ?>
                </span>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span class="sasti-showcase-footer-item">
                        <i class="bi bi-envelope"></i>
                        <?= html_escape($email_sekolah) ?>
                    </span>
                    <span class="sasti-showcase-footer-item">
                        <i class="bi bi-telephone"></i>
                        <?= html_escape($telp_sekolah) ?>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MOBILE TOP HERO ===== -->
    <header class="sasti-mobile-hero">
        <div class="sasti-mobile-hero-inner">
            <div class="sasti-mobile-logos">
                <div class="sasti-logo-box">
                    <img src="<?= $logo_url ?>" alt="Logo SASTI">
                </div>
                <img src="<?= $emblem_url ?>" alt="Logo <?= html_escape($nama_sekolah) ?>" class="sasti-emblem-mini">
            </div>
            <div>
                <div class="sasti-mobile-school-title"><?= html_escape($nama_sekolah) ?></div>
                <div class="sasti-mobile-school-sub">Sistem Aplikasi Sekolah Terintegrasi &bull; Smart, Solutif dan Powerfull</div>
            </div>
        </div>
    </header>

    <!-- ===== RIGHT / MAIN AUTH PANEL ===== -->
    <main class="sasti-auth-panel">
        <div class="sasti-auth-card">
            <div class="sasti-auth-header">
                <div class="sasti-greeting-pill">
                    <i class="bi bi-sun-fill" id="sastiGreetingIcon"></i>
                    <span id="sastiGreetingText"><?= html_escape($salam_awal) ?></span>
                </div>
                <h2 class="sasti-card-title">Selamat Datang</h2>
                <p class="sasti-card-subtitle">Masuk dengan akun Guru, Siswa, atau Orang Tua Anda.</p>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="sasti-alert sasti-alert-error" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= $this->session->flashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="sasti-alert sasti-alert-success" role="status">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?= $this->session->flashdata('success') ?></div>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('auth/login') ?>" id="loginForm" novalidate>
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>

                <div class="sasti-field">
                    <div class="sasti-field-label-row">
                        <label for="loginUsername" class="sasti-label">Username / NIP / NIS</label>
                    </div>
                    <div class="sasti-input-wrap">
                        <span class="sasti-input-icon"><i class="bi bi-person"></i></span>
                        <input
                            type="text"
                            id="loginUsername"
                            name="username"
                            class="sasti-input"
                            placeholder="Masukkan NIS, NIP, atau Username"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                            autofocus>
                    </div>
                </div>

                <div class="sasti-field">
                    <div class="sasti-field-label-row">
                        <label for="loginPassword" class="sasti-label">Password</label>
                        <a href="<?= site_url('auth/forgot_password') ?>" tabindex="-1" class="sasti-forgot-link">Lupa Password?</a>
                    </div>
                    <div class="sasti-input-wrap">
                        <span class="sasti-input-icon"><i class="bi bi-lock"></i></span>
                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            class="sasti-input"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            required>
                        <button type="button" class="sasti-pwd-toggle" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan password" title="Tampilkan Password">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    <div class="sasti-capslock-hint" id="capsLockHint">
                        <i class="bi bi-capslock-fill"></i>
                        <span>Caps Lock sedang aktif</span>
                    </div>
                </div>

                <button type="submit" class="sasti-submit-btn" id="loginSubmitBtn">
                    <span id="loginBtnLabel">Masuk Sekarang</span>
                    <i class="bi bi-arrow-right" id="loginBtnArrow"></i>
                </button>
            </form>

            <div class="sasti-divider">Registrasi Akun</div>

            <?php /* Temporer disembunyikan: ubah ke true jika Pilketos aktif */ if (false): ?>
            <a href="<?= base_url('bilik') ?>" class="sasti-kiosk-btn">
                <span class="sasti-kiosk-left">
                    <span class="sasti-kiosk-icon"><i class="bi bi-display"></i></span>
                    <span>Buka Layar KIOSK Pilketos</span>
                </span>
                <i class="bi bi-chevron-right"></i>
            </a>
            <?php endif; ?>

            <div class="sasti-register-grid">
                <a href="<?= site_url('auth/register') ?>" class="sasti-register-btn">
                    <i class="bi bi-mortarboard"></i>
                    <span>Daftar Siswa</span>
                </a>
                <a href="<?= site_url('auth/register_orangtua') ?>" class="sasti-register-btn">
                    <i class="bi bi-people"></i>
                    <span>Daftar Orang Tua</span>
                </a>
            </div>

            <div class="sasti-auth-footer">
                <button type="button" class="sasti-help-inline" id="btnPortalHelp">
                    <i class="bi bi-headset text-primary"></i>
                    <span>Butuh bantuan akses? Hubungi Admin</span>
                </button>
            </div>
        </div>

        <!-- Mobile-only School Contact Footer (Stacked cleanly below card) -->
        <footer class="sasti-mobile-contact">
            <div><?= html_escape($alamat_sekolah) ?></div>
            <div class="contact-row">
                <span><i class="bi bi-envelope me-1"></i><?= html_escape($email_sekolah) ?></span>
                <span><i class="bi bi-telephone me-1"></i><?= html_escape($telp_sekolah) ?></span>
            </div>
        </footer>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Live Greeting & Clock
        const greetingText = document.getElementById('sastiGreetingText');
        const greetingIcon = document.getElementById('sastiGreetingIcon');
        const liveClockEl  = document.getElementById('sastiLiveClock');

        function updateTimeUI() {
            const now = new Date();
            const hour = now.getHours();
            let greeting = 'Selamat Malam';
            let iconClass = 'bi bi-moon-stars-fill';

            if (hour >= 4 && hour < 11) {
                greeting = 'Selamat Pagi';
                iconClass = 'bi bi-sunrise-fill';
            } else if (hour >= 11 && hour < 15) {
                greeting = 'Selamat Siang';
                iconClass = 'bi bi-sun-fill';
            } else if (hour >= 15 && hour < 18) {
                greeting = 'Selamat Sore';
                iconClass = 'bi bi-sunset-fill';
            }

            if (greetingText) greetingText.textContent = greeting;
            if (greetingIcon) greetingIcon.className = iconClass;

            if (liveClockEl) {
                const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const hh = String(hour).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                liveClockEl.textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' • ' + hh + ':' + mm;
            }
        }
        updateTimeUI();
        setInterval(updateTimeUI, 30000);

        // 2. Show / Hide Password Toggle
        const pwdInput  = document.getElementById('loginPassword');
        const pwdToggle = document.getElementById('togglePasswordBtn');
        const pwdIcon   = document.getElementById('togglePasswordIcon');

        if (pwdInput && pwdToggle && pwdIcon) {
            pwdToggle.addEventListener('click', function () {
                const isHidden = pwdInput.type === 'password';
                pwdInput.type = isHidden ? 'text' : 'password';
                pwdIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                pwdToggle.setAttribute('title', isHidden ? 'Sembunyikan Password' : 'Tampilkan Password');
                pwdInput.focus();
            });
        }

        // 3. Caps Lock Detector
        const capsHint = document.getElementById('capsLockHint');
        if (pwdInput && capsHint) {
            const checkCaps = function (e) {
                if (typeof e.getModifierState === 'function') {
                    capsHint.classList.toggle('show', e.getModifierState('CapsLock'));
                }
            };
            pwdInput.addEventListener('keydown', checkCaps);
            pwdInput.addEventListener('keyup', checkCaps);
            pwdInput.addEventListener('blur', function () {
                capsHint.classList.remove('show');
            });
        }

        // 4. Submit Validation & Loading State
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('loginSubmitBtn');
        const btnLabel  = document.getElementById('loginBtnLabel');
        const btnArrow  = document.getElementById('loginBtnArrow');
        const userInput = document.getElementById('loginUsername');

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function (e) {
                if (!userInput.value.trim() || !pwdInput.value) {
                    e.preventDefault();
                    if (!userInput.value.trim()) {
                        userInput.focus();
                    } else {
                        pwdInput.focus();
                    }
                    return;
                }
                submitBtn.disabled = true;
                if (btnLabel) btnLabel.textContent = 'Memverifikasi...';
                if (btnArrow) btnArrow.className = 'spinner-border spinner-border-sm';
            });
        }

        // 5. Helpdesk Modal
        const helpBtn = document.getElementById('btnPortalHelp');
        if (helpBtn) {
            helpBtn.addEventListener('click', function () {
                Swal.fire({
                    icon: 'info',
                    title: 'Bantuan Akses SASTI',
                    html: '<p class="mb-2 text-muted small">Jika Anda mengalami kendala login atau lupa akun, silakan hubungi Admin IT atau bagian Kesiswaan sekolah.</p>' +
                          '<div class="p-3 rounded-3 bg-light text-start small">' +
                          '<div class="mb-1"><i class="bi bi-envelope text-primary me-2"></i><strong>Email:</strong> ' + <?= json_encode(html_escape($email_sekolah)) ?> + '</div>' +
                          '<div><i class="bi bi-telephone text-primary me-2"></i><strong>Telepon:</strong> ' + <?= json_encode(html_escape($telp_sekolah)) ?> + '</div>' +
                          '</div>',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#2563eb'
                });
            });
        }
    });
</script>
