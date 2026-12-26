<?php defined('BASEPATH') or exit('No direct script access allowed');
$klasemen       = $klasemen ?? [];
$active_players = $active_players ?? [];
$riwayat        = $riwayat ?? [];
$matchdays      = $matchdays ?? [];
$top_scorers    = $top_scorers ?? [];
$top_poin       = $top_poin ?? null;
$top_gol        = $top_gol ?? null;
$season_stats   = $season_stats ?? ['total_pekan' => 0, 'total_gol' => 0, 'total_catatan' => 0, 'total_guru' => 0, 'total_guest' => 0, 'total_aktif' => 0];
$is_logged_in        = !empty($is_logged_in);
$is_admin            = !empty($is_admin);
$gurus               = $gurus ?? [];
$guests              = $guests ?? [];
$all_guests          = $all_guests ?? [];
$inputted_today_keys = $inputted_today_keys ?? [];
$latest_md           = !empty($matchdays) ? $matchdays[0] : null;
$podium_top3    = array_slice(array_values(array_filter($klasemen, function ($p) { return (int) $p->total_main > 0; })), 0, 3);
$top10_sidebar  = array_slice(!empty($active_players) ? $active_players : $klasemen, 0, 10);
$strip_players  = array_slice(!empty($active_players) ? $active_players : $klasemen, 0, 18);

$resolve_player_photo = function ($p) {
    $is_guest = (($p->player_type ?? 'guru') === 'guest');
    if ($is_guest) {
        return '';
    }
    $g_foto = trim((string) ($p->guru_photo ?? ''));
    if ($g_foto === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $g_foto)) {
        return $g_foto;
    }
    if (file_exists(FCPATH . 'assets/foto_guru/' . $g_foto)) {
        return base_url('assets/foto_guru/' . $g_foto);
    }
    if (file_exists(FCPATH . 'assets/images/guru/' . $g_foto)) {
        return base_url('assets/images/guru/' . $g_foto);
    }
    return 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . rawurlencode($g_foto);
};

$get_initials = function ($name) {
    $words = preg_split('/\s+/', trim((string) $name));
    $init = strtoupper(substr($words[0] ?? 'P', 0, 1));
    if (isset($words[1])) {
        $init .= strtoupper(substr($words[1], 0, 1));
    }
    return $init;
};

// Auto-generated real-data stories for the center "Sorotan Liga" feed (I-League style)
$stories = [];
if ($top_poin) {
    $stories[] = [
        'badge'   => 'PUNCAK KLASEMEN',
        'title'   => $top_poin->guru_namalengkap . ' Pimpin Klasemen Patas Super League dengan ' . (int) $top_poin->total_poin . ' Poin',
        'date'    => $latest_md ? $latest_md['tanggal_fmt'] : date('d M Y'),
        'excerpt' => 'Tampil konsisten dalam ' . (int) $top_poin->total_main . ' pertandingan (' . (int) $top_poin->total_menang . 'M ' . (int) $top_poin->total_seri . 'S ' . (int) $top_poin->total_kalah . 'K) dengan koleksi ' . (int) $top_poin->total_gol . ' gol untuk menempati posisi teratas klasemen sementara.',
        'href'    => '#klasemen',
        'theme'   => 'linear-gradient(135deg, #0b1f44 0%, #0052cc 60%, #2563eb 100%)',
        'icon'    => 'bi-trophy-fill',
        'stat'    => (int) $top_poin->total_poin . ' PTS',
        'photo'   => $resolve_player_photo($top_poin),
        'init'    => $get_initials($top_poin->guru_namalengkap),
    ];
}
if ($latest_md) {
    $md_star = $latest_md['top_scorer_day'];
    $stories[] = [
        'badge'   => 'REKAP PEKAN ' . (int) $latest_md['pekan'],
        'title'   => 'Pekan ' . (int) $latest_md['pekan'] . ' Bergulir Seru: ' . (int) $latest_md['total_pemain'] . ' Pemain Turun, ' . (int) $latest_md['total_gol'] . ' Gol Tercipta',
        'date'    => $latest_md['tanggal_fmt'],
        'excerpt' => $md_star
            ? ($md_star->guru_namalengkap . ' tampil tajam pada pekan ini dengan mencetak ' . (int) $md_star->jumlah_gol . ' gol dan membawa pulang +' . (int) $md_star->poin . ' poin klasemen.')
            : 'Pertandingan berlangsung ketat penuh sportivitas dan kebersamaan antara guru dan pemain tamu SMAN 4 Tasikmalaya.',
        'href'    => '#matchday',
        'theme'   => 'linear-gradient(135deg, #064e3b 0%, #059669 65%, #10b981 100%)',
        'icon'    => 'bi-calendar2-event-fill',
        'stat'    => (int) $latest_md['total_gol'] . ' GOL',
        'photo'   => $md_star ? $resolve_player_photo($md_star) : '',
        'init'    => $md_star ? $get_initials($md_star->guru_namalengkap) : 'P' . (int) $latest_md['pekan'],
    ];
}
if ($top_gol) {
    $stories[] = [
        'badge'   => 'GOLDEN BOOT RACE',
        'title'   => 'Perburuan Top Skor: ' . $top_gol->guru_namalengkap . ' Koleksi ' . (int) $top_gol->total_gol . ' Gol Musim Ini',
        'date'    => $latest_md ? $latest_md['tanggal_fmt'] : date('d M Y'),
        'excerpt' => 'Rasio gol impresif dari ' . (int) $top_gol->total_main . ' penampilan menjadikannya pemuncak daftar pencetak gol terbanyak dari total ' . (int) $season_stats['total_gol'] . ' gol yang tercipta sepanjang musim.',
        'href'    => '#topskor',
        'theme'   => 'linear-gradient(135deg, #7f1d1d 0%, #dc2626 65%, #f97316 100%)',
        'icon'    => 'bi-fire',
        'stat'    => (int) $top_gol->total_gol . ' GOL',
        'photo'   => $resolve_player_photo($top_gol),
        'init'    => $get_initials($top_gol->guru_namalengkap),
    ];
}
if ((int) $season_stats['total_guest'] > 0) {
    $stories[] = [
        'badge'   => 'KOMUNITAS & GUEST',
        'title'   => (int) $season_stats['total_guest'] . ' Pemain Tamu (Guest) Ikut Ramaikan Persaingan Klasemen Musim 2026/27',
        'date'    => 'Musim 2026/2027',
        'excerpt' => 'Selain ' . (int) $season_stats['total_guru'] . ' guru laki-laki SMAN 4 Tasikmalaya, pemain tamu (guest) kini tercatat resmi dalam sistem klasemen gabungan dengan penanda khusus.',
        'href'    => '#skuad',
        'theme'   => 'linear-gradient(135deg, #3b0764 0%, #6d28d9 65%, #8b5cf6 100%)',
        'icon'    => 'bi-people-fill',
        'stat'    => (int) $season_stats['total_guest'] . ' GUEST',
        'photo'   => '',
        'init'    => 'GS',
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patas Super League — Mini Soccer SMAN 4 Tasikmalaya</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <?php if ($is_admin): ?>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/css/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --il-blue: #0052cc;
            --il-blue-dark: #003d99;
            --il-blue-light: #1a73e8;
            --il-dark: #161d2b;
            --il-dark-2: #1f293d;
            --il-red: #dc2626;
            --il-gold: #f59e0b;
            --il-bg: #eef2f6;
            --il-border: #dde4ee;
            --font-display: 'Barlow Condensed', sans-serif;
            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            padding: 0;
            background: var(--il-bg);
            color: #0f172a;
            font-family: var(--font-body);
            overflow-x: hidden;
        }

        /* ===== TOP PLAYER BADGE STRIP (I-LEAGUE CLUB CREST BAR) ===== */
        .il-crest-strip {
            background: #ffffff;
            border-bottom: 1px solid #eef2f6;
            padding: 8px 0;
        }
        .il-crest-scroll {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            overflow-x: auto;
            scrollbar-width: none;
            padding: 2px 12px;
        }
        .il-crest-scroll::-webkit-scrollbar { display: none; }
        .il-crest-item {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 2px solid #e2e8f0;
            background: #f1f5f9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: 800;
            color: var(--il-blue);
            text-decoration: none;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .il-crest-item.is-guest {
            border-color: rgba(124, 58, 237, 0.45);
            background: #f5f3ff;
            color: #6d28d9;
        }
        .il-crest-item:hover {
            transform: scale(1.18) translateY(-2px);
            border-color: var(--il-blue);
            box-shadow: 0 4px 10px rgba(0, 82, 204, 0.25);
        }
        .il-crest-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ===== MAIN WHITE LEAGUE NAVBAR ===== */
        .il-navbar {
            background: #ffffff;
            border-bottom: 3px solid var(--il-blue);
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        }
        .il-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .il-brand img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }
        .il-brand-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-style: italic;
            font-size: 1.4rem;
            line-height: 0.95;
            color: var(--il-blue);
            letter-spacing: 0.02em;
        }
        .il-brand-sub {
            font-size: 0.62rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            color: #475569;
            text-transform: uppercase;
        }
        .il-nav-link {
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #1e293b !important;
            padding: 7px 10px !important;
            border-radius: 6px;
            white-space: nowrap;
            transition: color 0.18s ease, background 0.18s ease;
        }
        .il-nav-link:hover,
        .il-nav-link.active {
            color: var(--il-blue) !important;
            background: rgba(0, 82, 204, 0.07);
        }
        .il-mark-right {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding-left: 12px;
            border-left: 1px solid #e2e8f0;
        }
        .il-mark-badge {
            font-family: var(--font-display);
            font-weight: 800;
            font-style: italic;
            font-size: 1.15rem;
            color: var(--il-blue);
            line-height: 1;
        }
        .il-mark-badge span {
            color: var(--il-red);
        }

        /* ===== HERO BROADCAST CAROUSEL (EXACT I-LEAGUE BLEED STYLE) ===== */
        .il-hero-stage {
            position: relative;
            background:
                radial-gradient(circle at 20% 20%, rgba(0, 82, 204, 0.35), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(220, 38, 38, 0.28), transparent 50%),
                repeating-linear-gradient(-45deg, rgba(255,255,255,0.025) 0 14px, transparent 14px 28px),
                #111827;
            padding: 22px 0;
            overflow: hidden;
        }
        .il-hero-stage::before,
        .il-hero-stage::after {
            content: 'PATAS SUPER LEAGUE';
            position: absolute;
            font-family: var(--font-display);
            font-weight: 800;
            font-style: italic;
            font-size: 8.5rem;
            line-height: 1;
            color: rgba(255, 255, 255, 0.04);
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
        }
        .il-hero-stage::before { left: -60px; top: 10px; }
        .il-hero-stage::after { right: -60px; bottom: 0; }

        .il-hero-frame {
            position: relative;
            z-index: 2;
            max-width: 1120px;
            margin: 0 auto;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .il-slide {
            min-height: 360px;
            position: relative;
            padding: 36px 56px;
            color: #ffffff;
            display: flex;
            align-items: center;
        }
        .il-slide-1 {
            background:
                radial-gradient(circle at 82% 28%, rgba(56, 189, 248, 0.25), transparent 45%),
                repeating-linear-gradient(-55deg, rgba(255,255,255,0.03) 0 18px, transparent 18px 36px),
                linear-gradient(115deg, #0b1324 0%, #0d2b6b 55%, #0052cc 100%);
        }
        .il-slide-2 {
            background:
                radial-gradient(circle at 50% 0%, rgba(245, 158, 11, 0.25), transparent 55%),
                repeating-linear-gradient(-55deg, rgba(255,255,255,0.03) 0 18px, transparent 18px 36px),
                linear-gradient(120deg, #111827 0%, #1e293b 52%, #0f3d7a 100%);
        }
        .il-slide-3 {
            background:
                radial-gradient(circle at 85% 25%, rgba(16, 185, 129, 0.28), transparent 48%),
                repeating-linear-gradient(-55deg, rgba(255,255,255,0.03) 0 18px, transparent 18px 36px),
                linear-gradient(115deg, #071b16 0%, #064e3b 55%, #047857 100%);
        }
        .il-hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--il-red);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 4px;
            margin-bottom: 12px;
        }
        .il-hero-headline {
            font-family: var(--font-display);
            font-weight: 800;
            font-style: italic;
            font-size: clamp(2.1rem, 4.2vw, 3.6rem);
            line-height: 0.96;
            text-transform: uppercase;
            letter-spacing: 0.01em;
            margin-bottom: 12px;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.45);
        }
        .il-hero-headline .accent-gold { color: #fbbf24; }
        .il-hero-headline .accent-cyan { color: #38bdf8; }

        .il-spotlight-card {
            background: rgba(15, 23, 42, 0.62);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 18px 20px;
        }
        .il-spotlight-avatar {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fbbf24;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            flex-shrink: 0;
        }
        .il-spotlight-avatar-init {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            border: 3px solid #fbbf24;
            background: linear-gradient(135deg, #1d4ed8, #0ea5e9);
            color: #ffffff;
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .il-hero-bar {
            background: #0b0f19;
            color: rgba(255, 255, 255, 0.78);
            padding: 10px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .il-carousel-btn {
            width: 38px !important;
            height: 38px !important;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9) !important;
            color: #0f172a !important;
            top: 50% !important;
            transform: translateY(-50%);
            opacity: 0.9 !important;
            margin: 0 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .il-carousel-btn:hover { opacity: 1 !important; background: #ffffff !important; }

        /* ===== I-LEAGUE 3-COLUMN WIDGET SYSTEM ===== */
        .il-box {
            background: #ffffff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            border: 1px solid var(--il-border);
        }
        .il-box-header {
            background: linear-gradient(105deg, var(--il-blue) 0%, #0b63e5 70%, #1976f2 100%);
            color: #ffffff;
            padding: 14px 18px;
            position: relative;
            overflow: hidden;
        }
        .il-box-header::after {
            content: '';
            position: absolute;
            top: 0;
            right: -25px;
            width: 90px;
            height: 100%;
            background: rgba(255, 255, 255, 0.09);
            transform: skewX(-22deg);
            pointer-events: none;
        }
        .il-box-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.35rem;
            line-height: 1.05;
            letter-spacing: 0.02em;
            margin: 0;
        }
        .il-box-sub {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
        }

        /* Left Column: Matchday Scoreboard Rows */
        .il-match-date-bar {
            background: #f8fafc;
            padding: 9px 14px;
            border-bottom: 1px solid var(--il-border);
            font-size: 0.76rem;
            font-weight: 800;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .il-match-row {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: background 0.15s ease;
        }
        .il-match-row:hover { background: #f8fafc; }
        .il-score-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 54px;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 0.03em;
            color: #ffffff;
            flex-shrink: 0;
        }
        .il-score-pill.win { background: var(--il-blue); }
        .il-score-pill.draw { background: #d97706; }
        .il-score-pill.loss { background: #dc2626; }

        /* Center Column: News/Stories (Exact I-League horizontal cards) */
        .il-story-item {
            display: flex;
            gap: 16px;
            padding: 16px 18px;
            border-bottom: 1px solid #eef2f6;
            transition: background 0.18s ease;
        }
        .il-story-item:last-child { border-bottom: none; }
        .il-story-item:hover { background: #f8fafc; }
        .il-story-thumb {
            width: 170px;
            height: 112px;
            border-radius: 6px;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-align: center;
            padding: 10px;
        }
        .il-story-thumb-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.85);
            margin-bottom: 5px;
        }
        .il-story-stat {
            font-family: var(--font-display);
            font-weight: 800;
            font-style: italic;
            font-size: 1.35rem;
            line-height: 1;
            letter-spacing: 0.03em;
        }
        .il-story-tag {
            display: inline-block;
            background: var(--il-blue);
            color: #ffffff;
            font-size: 0.62rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 3px;
            margin-bottom: 5px;
        }
        .il-story-headline {
            font-size: 0.96rem;
            font-weight: 800;
            color: #0b4db5;
            line-height: 1.32;
            margin-bottom: 4px;
        }
        .il-story-meta {
            font-size: 0.72rem;
            color: #64748b;
            margin-bottom: 6px;
        }

        /* Right Column: Signature I-League Dark Standings Widget */
        .il-dark-standings {
            background: var(--il-dark);
            color: #ffffff;
        }
        .il-dark-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            font-size: 0.8rem;
            transition: background 0.15s ease;
        }
        .il-dark-row:hover { background: rgba(255, 255, 255, 0.05); }
        .il-dark-row.is-top1 { border-left: 3px solid #fbbf24; background: rgba(251, 191, 36, 0.07); }
        .il-dark-row.is-top3 { border-left: 3px solid #38bdf8; }
        .il-dark-rank {
            width: 20px;
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 800;
            color: #94a3b8;
            text-align: center;
            flex-shrink: 0;
        }
        .il-dark-row.is-top1 .il-dark-rank { color: #fbbf24; }
        .il-dark-row.is-top3 .il-dark-rank { color: #38bdf8; }
        .il-dark-pts {
            font-family: var(--font-display);
            font-size: 1.15rem;
            font-weight: 800;
            color: #ffffff;
            min-width: 26px;
            text-align: right;
            flex-shrink: 0;
        }

        /* Guest Pill */
        .il-guest-pill {
            display: inline-block;
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            border: 1px solid rgba(167, 139, 250, 0.35);
            font-size: 0.56rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            padding: 1px 5px;
            border-radius: 3px;
            text-transform: uppercase;
            vertical-align: middle;
        }
        .il-guest-pill.light {
            background: rgba(124, 58, 237, 0.11);
            color: #6d28d9;
            border-color: rgba(124, 58, 237, 0.25);
        }

        /* Full Standings Table */
        .il-filter-tabs {
            background: #eef2f6;
            padding: 3px;
            border-radius: 8px;
            display: inline-flex;
            gap: 3px;
        }
        .il-filter-tab {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 6px 13px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .il-filter-tab.active {
            background: var(--il-blue);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 82, 204, 0.25);
        }

        /* Squad Cards */
        .il-player-card {
            background: #ffffff;
            border: 1px solid var(--il-border);
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .il-player-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            border-color: #93c5fd;
        }
        .il-player-card-top {
            background: linear-gradient(135deg, #0b1f44 0%, #0052cc 100%);
            padding: 14px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .il-player-card-top.is-guest {
            background: linear-gradient(135deg, #3b0764 0%, #6d28d9 100%);
        }

        /* Footer */
        .il-footer {
            background: var(--il-dark);
            color: rgba(255, 255, 255, 0.78);
            border-top: 4px solid var(--il-blue);
        }
        .select2-container--bootstrap-5 .select2-results__option[aria-disabled="true"] {
            display: none !important;
        }

        @media (max-width: 767.98px) {
            .il-slide { padding: 24px 18px; min-height: 310px; }
            .il-story-item { flex-direction: column; }
            .il-story-thumb { width: 100%; height: 125px; }
            .il-carousel-btn { width: 32px !important; height: 32px !important; margin: 0 6px; }
        }
    </style>
</head>
<body>

<!-- ===== 1. TOP PLAYER BADGES STRIP (I-LEAGUE STYLE) ===== -->
<?php if (!empty($strip_players)): ?>
<div class="il-crest-strip">
    <div class="container-xl">
        <div class="il-crest-scroll">
            <?php foreach ($strip_players as $sp):
                $sp_is_guest = (($sp->player_type ?? 'guru') === 'guest');
                $sp_photo = $resolve_player_photo($sp);
                $sp_init = $get_initials($sp->guru_namalengkap);
            ?>
                <a href="#klasemen" class="il-crest-item <?= $sp_is_guest ? 'is-guest' : '' ?>"
                   title="<?= htmlspecialchars($sp->guru_namalengkap) ?> (<?= (int) $sp->total_poin ?> Poin &bull; <?= (int) $sp->total_gol ?> Gol)">
                    <?php if ($sp_photo !== ''): ?>
                        <img src="<?= htmlspecialchars($sp_photo) ?>" alt="<?= htmlspecialchars($sp->guru_namalengkap) ?>" loading="lazy"
                             onerror="this.style.display='none'; this.parentElement.textContent='<?= htmlspecialchars($sp_init) ?>';">
                    <?php else: ?>
                        <?= htmlspecialchars($sp_init) ?>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ===== 2. WHITE LEAGUE NAVBAR WITH ROYAL BLUE BORDER ===== -->
<nav class="navbar navbar-expand-lg il-navbar py-2">
    <div class="container-xl">
        <a class="il-brand" href="<?= base_url('liga') ?>">
            <img src="<?= base_url('assets/logo_patas.png') ?>" alt="SMAN 4 Tasikmalaya">
            <div>
                <div class="il-brand-title">PATAS SUPER LEAGUE</div>
                <div class="il-brand-sub">Mini Soccer SMAN 4 Tasikmalaya</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#ilNavbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="ilNavbarNav">
            <ul class="navbar-nav mx-auto gap-lg-1 mt-2 mt-lg-0">
                <li class="nav-item"><a class="nav-link il-nav-link active" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link il-nav-link" href="#matchday">Matchday</a></li>
                <li class="nav-item"><a class="nav-link il-nav-link" href="#sorotan">Sorotan</a></li>
                <li class="nav-item"><a class="nav-link il-nav-link" href="#klasemen">Klasemen</a></li>
                <li class="nav-item"><a class="nav-link il-nav-link" href="#topskor">Top Skor</a></li>
                <li class="nav-item"><a class="nav-link il-nav-link" href="#skuad">Skuad</a></li>
            </ul>

            <div class="d-flex flex-wrap flex-lg-nowrap align-items-center gap-2 mt-2 mt-lg-0">
                <button type="button" id="btnCopyLigaLink" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold text-nowrap" style="font-size: 0.74rem;" title="Salin link untuk dibagikan ke grup WA">
                    <i class="bi bi-share-fill me-1"></i> Bagikan
                </button>
                <?php if ($is_admin): ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold text-nowrap" style="font-size: 0.74rem;" data-bs-toggle="modal" data-bs-target="#modalKelolaGuest">
                        <i class="bi bi-person-plus-fill me-1"></i> Guest
                        <?php if (count($guests) > 0): ?>
                            <span class="badge bg-primary rounded-pill ms-1"><?= count($guests) ?></span>
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm text-nowrap" style="background: var(--il-blue); font-size: 0.74rem;" data-bs-toggle="modal" data-bs-target="#modalInputMiniSoccer">
                        <i class="bi bi-plus-circle-fill me-1"></i> Input Hasil
                    </button>
                    <a href="<?= base_url('minisoccer/logout_liga') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 fw-bold text-nowrap" style="font-size: 0.74rem;" title="Keluar Mode Admin Liga">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                <?php else: ?>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm text-nowrap" style="background: var(--il-blue); font-size: 0.74rem;" data-bs-toggle="modal" data-bs-target="#modalLoginLiga">
                        <i class="bi bi-shield-lock-fill me-1"></i> Login Update
                    </button>
                <?php endif; ?>
                <div class="il-mark-right d-none d-xxl-inline-flex">
                    <i class="bi bi-dribbble fs-4" style="color: var(--il-blue);"></i>
                    <div class="il-mark-badge"><span>P</span>League</div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- ===== 3. HERO BROADCAST CAROUSEL (I-LEAGUE STYLE) ===== -->
<section id="beranda" class="il-hero-stage">
    <div class="container-xl px-2 px-md-3">
        <div class="il-hero-frame">
            <div id="patasLeagueCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6500">
                <div class="carousel-inner">
                    <!-- SLIDE 1: PEMUNCAK KLASEMEN & MUSIM -->
                    <div class="carousel-item active">
                        <div class="il-slide il-slide-1">
                            <div class="row align-items-center g-4 w-100 m-0">
                                <div class="col-lg-7">
                                    <div class="il-hero-kicker">
                                        <i class="bi bi-broadcast"></i>
                                        <span>MUSIM 2026/2027 &bull; <?= (int) $season_stats['total_pekan'] ?> PEKAN BERJALAN</span>
                                    </div>
                                    <h1 class="il-hero-headline">
                                        PATAS SUPER LEAGUE<br>
                                        <span class="accent-gold">GURU &amp; GUEST</span> <span class="accent-cyan">SMAN 4</span>
                                    </h1>
                                    <p class="text-white-50 mb-4" style="max-width: 520px; font-size: 0.92rem;">
                                        Portal resmi klasemen, rekap pertandingan, dan statistik pencetak gol Mini Soccer keluarga besar SMAN 4 Tasikmalaya.
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="#klasemen" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2 shadow-sm">
                                            <i class="bi bi-list-ol me-1"></i> Lihat Klasemen
                                        </a>
                                        <a href="#matchday" class="btn btn-outline-light fw-semibold rounded-pill px-4 py-2">
                                            <i class="bi bi-calendar2-week me-1"></i> Hasil Pekan Terbaru
                                        </a>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="il-spotlight-card">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2.5">
                                                <i class="bi bi-trophy-fill me-1"></i> PEMUNCAK KLASEMEN #1
                                            </span>
                                            <span class="small text-white-50 fw-semibold">LIVE STANDINGS</span>
                                        </div>
                                        <?php if ($top_poin):
                                            $tp_photo = $resolve_player_photo($top_poin);
                                            $tp_init = $get_initials($top_poin->guru_namalengkap);
                                        ?>
                                            <div class="d-flex align-items-center gap-3 my-3">
                                                <?php if ($tp_photo !== ''): ?>
                                                    <img src="<?= htmlspecialchars($tp_photo) ?>" alt="" class="il-spotlight-avatar"
                                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="il-spotlight-avatar-init" style="display:none;"><?= htmlspecialchars($tp_init) ?></div>
                                                <?php else: ?>
                                                    <div class="il-spotlight-avatar-init"><?= htmlspecialchars($tp_init) ?></div>
                                                <?php endif; ?>
                                                <div class="overflow-hidden">
                                                    <div class="fw-bold fs-5 lh-sm text-white">
                                                        <?= htmlspecialchars($top_poin->guru_namalengkap) ?>
                                                    </div>
                                                    <?php if (($top_poin->player_type ?? 'guru') === 'guest'): ?>
                                                        <span class="il-guest-pill mt-1">Guest</span>
                                                    <?php else: ?>
                                                        <div class="small text-info fw-semibold">Guru SMAN 4 Tasikmalaya</div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="row g-2 text-center">
                                                <div class="col-4">
                                                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                                                        <div style="font-family: var(--font-display); font-size: 1.7rem; font-weight: 800; line-height: 1; color: #fbbf24;"><?= (int) $top_poin->total_poin ?></div>
                                                        <div style="font-size: 0.65rem; letter-spacing: 0.08em;" class="text-white-50 fw-bold">POIN</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                                                        <div style="font-family: var(--font-display); font-size: 1.7rem; font-weight: 800; line-height: 1; color: #38bdf8;"><?= (int) $top_poin->total_gol ?></div>
                                                        <div style="font-size: 0.65rem; letter-spacing: 0.08em;" class="text-white-50 fw-bold">GOL</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                                                        <div style="font-family: var(--font-display); font-size: 1.7rem; font-weight: 800; line-height: 1; color: #4ade80;"><?= (int) $top_poin->total_main ?></div>
                                                        <div style="font-size: 0.65rem; letter-spacing: 0.08em;" class="text-white-50 fw-bold">MAIN</div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="py-4 text-center text-white-50 small">Belum ada hasil pertandingan musim ini.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 2: TOP 3 PODIUM KLASEMEN -->
                    <div class="carousel-item">
                        <div class="il-slide il-slide-2">
                            <div class="w-100">
                                <div class="text-center mb-3">
                                    <span class="il-hero-kicker" style="background: #f59e0b; color: #0f172a;">
                                        <i class="bi bi-award-fill"></i> PERSAINGAN PAPAN ATAS
                                    </span>
                                    <h2 class="il-hero-headline mb-1" style="font-size: clamp(1.8rem, 3.4vw, 2.8rem);">
                                        TOP 3 KLASEMEN <span class="accent-gold">SEMENTARA</span>
                                    </h2>
                                </div>
                                <div class="row g-3 justify-content-center">
                                    <?php if (!empty($podium_top3)):
                                        $medals = [
                                            0 => ['rank' => '#1', 'color' => '#fbbf24', 'bg' => 'rgba(251, 191, 36, 0.16)'],
                                            1 => ['rank' => '#2', 'color' => '#cbd5e1', 'bg' => 'rgba(203, 213, 225, 0.12)'],
                                            2 => ['rank' => '#3', 'color' => '#fb923c', 'bg' => 'rgba(251, 146, 60, 0.14)'],
                                        ];
                                        foreach ($podium_top3 as $idx => $pd):
                                            $m = $medals[$idx];
                                            $pd_photo = $resolve_player_photo($pd);
                                            $pd_init = $get_initials($pd->guru_namalengkap);
                                    ?>
                                        <div class="col-md-4">
                                            <div class="p-3 rounded-4 h-100 text-center" style="background: <?= $m['bg'] ?>; border: 1px solid <?= $m['color'] ?>55;">
                                                <div style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800; color: <?= $m['color'] ?>;"><?= $m['rank'] ?></div>
                                                <div class="my-2 d-flex justify-content-center">
                                                    <?php if ($pd_photo !== ''): ?>
                                                        <img src="<?= htmlspecialchars($pd_photo) ?>" alt="" class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover; border: 2px solid <?= $m['color'] ?>;"
                                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="rounded-circle align-items-center justify-content-center fw-bold text-white" style="width: 60px; height: 60px; background: #1e3a8a; border: 2px solid <?= $m['color'] ?>; display:none;"><?= htmlspecialchars($pd_init) ?></div>
                                                    <?php else: ?>
                                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 60px; height: 60px; background: #1e3a8a; border: 2px solid <?= $m['color'] ?>;"><?= htmlspecialchars($pd_init) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="fw-bold text-white text-truncate"><?= htmlspecialchars($pd->guru_namalengkap) ?></div>
                                                <div class="small text-white-50 mt-1">
                                                    <strong style="color: <?= $m['color'] ?>;"><?= (int) $pd->total_poin ?> Poin</strong> &bull;
                                                    <?= (int) $pd->total_gol ?> Gol &bull; <?= (int) $pd->total_main ?> Main
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; else: ?>
                                        <div class="col-12 text-center text-white-50 py-4">Belum ada pemain pada podium klasemen.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 3: PEKAN TERBARU & STATISTIK -->
                    <div class="carousel-item">
                        <div class="il-slide il-slide-3">
                            <div class="row align-items-center g-4 w-100 m-0">
                                <div class="col-lg-7">
                                    <div class="il-hero-kicker" style="background: #10b981;">
                                        <i class="bi bi-lightning-charge-fill"></i>
                                        <span><?= $latest_md ? ('PEKAN ' . (int) $latest_md['pekan'] . ' &bull; ' . strtoupper($latest_md['tanggal_fmt'])) : 'MATCHDAY MINI SOCCER' ?></span>
                                    </div>
                                    <h2 class="il-hero-headline">
                                        SOLIDARITAS, SPORTIVITAS &amp; <span class="accent-gold">SEHAT BERSAMA</span>
                                    </h2>
                                    <p class="text-white-50 mb-0" style="max-width: 520px; font-size: 0.92rem;">
                                        Menang = 3 Poin &bull; Seri = 1 Poin &bull; Kalah = 0 Poin. Terbuka untuk seluruh guru laki-laki SMAN 4 Tasikmalaya dan pemain tamu (Guest).
                                    </p>
                                </div>
                                <div class="col-lg-5">
                                    <div class="row g-2 text-center">
                                        <div class="col-6">
                                            <div class="il-spotlight-card py-3">
                                                <div style="font-family: var(--font-display); font-size: 2.3rem; font-weight: 800; line-height: 1; color: #34d399;"><?= (int) $season_stats['total_gol'] ?></div>
                                                <div class="small text-white-50 fw-bold mt-1">TOTAL GOL MUSIM INI</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="il-spotlight-card py-3">
                                                <div style="font-family: var(--font-display); font-size: 2.3rem; font-weight: 800; line-height: 1; color: #fbbf24;"><?= (int) $season_stats['total_pekan'] ?></div>
                                                <div class="small text-white-50 fw-bold mt-1">PEKAN TERLAKSANA</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="il-spotlight-card py-3">
                                                <div style="font-family: var(--font-display); font-size: 2.3rem; font-weight: 800; line-height: 1; color: #60a5fa;"><?= (int) $season_stats['total_aktif'] ?></div>
                                                <div class="small text-white-50 fw-bold mt-1">PEMAIN AKTIF</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="il-spotlight-card py-3">
                                                <div style="font-family: var(--font-display); font-size: 2.3rem; font-weight: 800; line-height: 1; color: #c084fc;"><?= (int) $season_stats['total_guest'] ?></div>
                                                <div class="small text-white-50 fw-bold mt-1">PEMAIN GUEST</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="carousel-control-prev il-carousel-btn" type="button" data-bs-target="#patasLeagueCarousel" data-bs-slide="prev">
                    <i class="bi bi-chevron-left fw-bold"></i>
                </button>
                <button class="carousel-control-next il-carousel-btn" type="button" data-bs-target="#patasLeagueCarousel" data-bs-slide="next">
                    <i class="bi bi-chevron-right fw-bold"></i>
                </button>
            </div>

            <!-- Bottom Ticker Bar inside Hero Frame (matches I-League social strip) -->
            <div class="il-hero-bar">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span><i class="bi bi-trophy text-warning me-1"></i> PATAS SUPER LEAGUE 2026/27</span>
                    <span class="text-white-50">&bull;</span>
                    <span><i class="bi bi-people text-info me-1"></i> <?= (int) $season_stats['total_guru'] ?> Guru &amp; <?= (int) $season_stats['total_guest'] ?> Guest</span>
                    <span class="text-white-50">&bull;</span>
                    <span><i class="bi bi-dribbble text-success me-1"></i> <?= (int) $season_stats['total_gol'] ?> Gol Tercetak</span>
                </div>
                <div>
                    <span class="text-info"><i class="bi bi-geo-alt-fill me-1"></i> SMAN 4 Tasikmalaya</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== 4. SIGNATURE I-LEAGUE 3-COLUMN PORTAL GRID ===== -->
<main class="container-xl my-4">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3 fw-semibold small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3 fw-semibold small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">

        <!-- ===== LEFT COLUMN: HASIL MATCHDAY / JADWAL (col-lg-3) ===== -->
        <div class="col-lg-3" id="matchday">
            <div class="il-box">
                <div class="il-box-header text-center">
                    <h2 class="il-box-title">Hasil Matchday</h2>
                    <div class="il-box-sub" id="ilMdSubtitle">
                        <?= $latest_md ? ('PEKAN ' . (int) $latest_md['pekan'] . ' &bull; PATAS LEAGUE 2026-27') : 'PATAS SUPER LEAGUE 2026-27' ?>
                    </div>
                </div>

                <?php if (empty($matchdays)): ?>
                    <div class="p-4 text-center text-muted small">
                        Belum ada hasil pertandingan tercatat.
                    </div>
                <?php else: ?>
                    <?php if (count($matchdays) > 1): ?>
                        <div class="p-2 bg-light border-bottom">
                            <select id="ilMatchdaySelect" class="form-select form-select-sm fw-semibold">
                                <?php foreach ($matchdays as $mi => $md): ?>
                                    <option value="<?= $mi ?>">Pekan <?= (int) $md['pekan'] ?> — <?= htmlspecialchars($md['tanggal_fmt']) ?> (<?= (int) $md['total_pemain'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($matchdays as $mi => $md): ?>
                        <div class="il-md-pane <?= $mi === 0 ? '' : 'd-none' ?>" data-md-idx="<?= $mi ?>" data-md-label="PEKAN <?= (int) $md['pekan'] ?> &bull; PATAS LEAGUE 2026-27">
                            <div class="il-match-date-bar">
                                <span><?= htmlspecialchars($md['tanggal_fmt']) ?></span>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?= (int) $md['total_gol'] ?> Gol</span>
                            </div>
                            <div style="max-height: 460px; overflow-y: auto;">
                                <?php foreach ($md['players'] as $mp):
                                    $mp_is_guest = (($mp->player_type ?? 'guru') === 'guest');
                                    $mp_photo = $resolve_player_photo($mp);
                                    $mp_init = $get_initials($mp->guru_namalengkap);
                                    $res_cls = $mp->hasil === 'menang' ? 'win' : ($mp->hasil === 'seri' ? 'draw' : 'loss');
                                    $res_lbl = $mp->hasil === 'menang' ? 'M +' . (int) $mp->poin : ($mp->hasil === 'seri' ? 'S +' . (int) $mp->poin : 'K +0');
                                ?>
                                    <div class="il-match-row">
                                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                                            <?php if ($mp_photo !== ''): ?>
                                                <img src="<?= htmlspecialchars($mp_photo) ?>" alt="" class="rounded-circle border flex-shrink-0" style="width: 28px; height: 28px; object-fit: cover;"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="rounded-circle align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.65rem; background: #e0e7ff; color: #1d4ed8; display:none;"><?= htmlspecialchars($mp_init) ?></div>
                                            <?php else: ?>
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                                     style="width: 28px; height: 28px; font-size: 0.65rem; <?= $mp_is_guest ? 'background:#f3e8ff;color:#6d28d9;' : 'background:#dbeafe;color:#1d4ed8;' ?>">
                                                    <?= htmlspecialchars($mp_init) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.77rem;" title="<?= htmlspecialchars($mp->guru_namalengkap) ?>">
                                                    <?= htmlspecialchars($mp->guru_namalengkap) ?>
                                                </div>
                                                <div style="font-size: 0.67rem;" class="text-muted">
                                                    <?php if ($mp_is_guest): ?>
                                                        <span class="il-guest-pill light me-1">Guest</span>
                                                    <?php endif; ?>
                                                    <strong class="text-primary"><?= (int) $mp->jumlah_gol ?> Gol</strong> &bull; <?= (int) $mp->jumlah_main ?>x
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                            <span class="il-score-pill <?= $res_cls ?>"><?= $res_lbl ?></span>
                                            <?php if ($is_admin):
                                                $mp_pkey = $mp_is_guest ? ('guest:' . (int) $mp->guest_id) : ('guru:' . (int) $mp->guru_id);
                                            ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-link text-primary p-0 ms-1 btn-edit-liga-match"
                                                        data-id="<?= (int) $mp->id ?>"
                                                        data-tanggal="<?= htmlspecialchars((string) $mp->tanggal) ?>"
                                                        data-player-key="<?= htmlspecialchars($mp_pkey) ?>"
                                                        data-nama="<?= htmlspecialchars((string) $mp->guru_namalengkap) ?>"
                                                        data-main="<?= (int) $mp->jumlah_main ?>"
                                                        data-gol="<?= (int) $mp->jumlah_gol ?>"
                                                        data-hasil="<?= htmlspecialchars((string) $mp->hasil) ?>"
                                                        data-catatan="<?= htmlspecialchars((string) ($mp->catatan ?? '')) ?>"
                                                        title="Edit catatan ini">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <a href="<?= base_url('minisoccer/hapus/' . (int) $mp->id . '?return_to=liga') ?>"
                                                   class="btn btn-sm btn-link text-danger p-0"
                                                   onclick="return confirm('Hapus catatan main <?= htmlspecialchars($mp->guru_namalengkap, ENT_QUOTES, 'UTF-8') ?>?');"
                                                   title="Hapus catatan ini">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- ===== CENTER COLUMN: SOROTAN LIGA & TOP SKOR (col-lg-6) ===== -->
        <div class="col-lg-6" id="sorotan">
            <div class="il-box mb-4">
                <div class="il-box-header d-flex justify-content-between align-items-center">
                    <h2 class="il-box-title">Sorotan Patas Super League 2026-27</h2>
                    <span class="badge text-white rounded-pill px-2.5" style="background: rgba(255, 255, 255, 0.2); font-size: 0.68rem;">LIVE UPDATE</span>
                </div>

                <?php if (empty($stories)): ?>
                    <div class="p-4 text-center text-muted small">
                        Sorotan pertandingan akan tampil otomatis setelah hasil pertandingan pertama diinput.
                    </div>
                <?php else: ?>
                    <?php foreach ($stories as $st): ?>
                        <article class="il-story-item">
                            <div class="il-story-thumb" style="background: <?= $st['theme'] ?>;">
                                <?php if (!empty($st['photo'])): ?>
                                    <img src="<?= htmlspecialchars($st['photo']) ?>" alt="" class="il-story-thumb-avatar"
                                         onerror="this.style.display='none';">
                                <?php else: ?>
                                    <i class="bi <?= htmlspecialchars($st['icon']) ?> fs-3 mb-1 text-warning"></i>
                                <?php endif; ?>
                                <div class="il-story-stat"><?= htmlspecialchars($st['stat']) ?></div>
                            </div>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <span class="il-story-tag"><?= htmlspecialchars($st['badge']) ?></span>
                                <h3 class="il-story-headline"><?= htmlspecialchars($st['title']) ?></h3>
                                <div class="il-story-meta">
                                    <i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($st['date']) ?>
                                </div>
                                <p class="text-muted small mb-0" style="line-height: 1.5; font-size: 0.8rem;">
                                    <?= htmlspecialchars($st['excerpt']) ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- GOLDEN BOOT / TOP SKOR RACE -->
            <div class="il-box" id="topskor">
                <div class="il-box-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="il-box-title">Top Skor (Golden Boot)</h2>
                        <div class="il-box-sub">Pencetak Gol Terbanyak Musim 2026-27</div>
                    </div>
                    <i class="bi bi-fire fs-4 text-warning"></i>
                </div>
                <div class="p-3">
                    <?php if (empty($top_scorers)): ?>
                        <div class="text-center text-muted small py-3">Belum ada gol yang tercatat musim ini.</div>
                    <?php else:
                        $max_gol = max(1, (int) $top_scorers[0]->total_gol);
                        $ts_rank = 1;
                        foreach ($top_scorers as $ts):
                            $ts_is_guest = (($ts->player_type ?? 'guru') === 'guest');
                            $ts_photo = $resolve_player_photo($ts);
                            $ts_init = $get_initials($ts->guru_namalengkap);
                            $pct = round(((int) $ts->total_gol / $max_gol) * 100);
                            $ratio = (int) $ts->total_main > 0 ? number_format((int) $ts->total_gol / (int) $ts->total_main, 2) : '0.00';
                    ?>
                        <div class="d-flex align-items-center gap-3 py-2 <?= $ts_rank < count($top_scorers) ? 'border-bottom' : '' ?>" style="border-color: #f1f5f9 !important;">
                            <div style="width: 24px; font-family: var(--font-display); font-size: 1.15rem; font-weight: 800; color: <?= $ts_rank === 1 ? '#d97706' : '#64748b' ?>;" class="text-center">
                                #<?= $ts_rank ?>
                            </div>
                            <?php if ($ts_photo !== ''): ?>
                                <img src="<?= htmlspecialchars($ts_photo) ?>" alt="" class="rounded-circle border flex-shrink-0" style="width: 38px; height: 38px; object-fit: cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="rounded-circle align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.78rem; background: #dbeafe; color: #1d4ed8; display:none;"><?= htmlspecialchars($ts_init) ?></div>
                            <?php else: ?>
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                     style="width: 38px; height: 38px; font-size: 0.78rem; <?= $ts_is_guest ? 'background:#f3e8ff;color:#6d28d9;' : 'background:#dbeafe;color:#1d4ed8;' ?>">
                                    <?= htmlspecialchars($ts_init) ?>
                                </div>
                            <?php endif; ?>
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                    <div class="fw-bold text-dark small text-truncate">
                                        <?= htmlspecialchars($ts->guru_namalengkap) ?>
                                        <?php if ($ts_is_guest): ?>
                                            <span class="il-guest-pill light ms-1">Guest</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-muted flex-shrink-0" style="font-size: 0.7rem;"><?= (int) $ts->total_main ?> main &bull; <?= $ratio ?> gol/main</span>
                                </div>
                                <div class="progress" style="height: 6px; border-radius: 99px; background: #e2e8f0;">
                                    <div class="progress-bar" style="width: <?= $pct ?>%; background: <?= $ts_rank === 1 ? 'linear-gradient(90deg, #f59e0b, #ef4444)' : 'linear-gradient(90deg, #0052cc, #38bdf8)' ?>;"></div>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0" style="min-width: 52px;">
                                <span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background: <?= $ts_rank === 1 ? '#dc2626' : '#0052cc' ?>; font-size: 0.78rem;">
                                    <?= (int) $ts->total_gol ?> Gol
                                </span>
                            </div>
                        </div>
                    <?php $ts_rank++; endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- ===== RIGHT COLUMN: KLASEMEN DARK WIDGET (EXACT I-LEAGUE SIDEBAR, col-lg-3) ===== -->
        <div class="col-lg-3">
            <div class="il-box border-0">
                <div class="il-box-header text-center">
                    <h2 class="il-box-title">Klasemen</h2>
                    <div class="il-box-sub">PATAS SUPER LEAGUE 2026-27</div>
                </div>
                <div class="il-dark-standings">
                    <?php if (empty($top10_sidebar)): ?>
                        <div class="p-4 text-center text-white-50 small">Belum ada data klasemen.</div>
                    <?php else:
                        $srk = 1;
                        foreach ($top10_sidebar as $sk):
                            $sk_is_guest = (($sk->player_type ?? 'guru') === 'guest');
                            $sk_photo = $resolve_player_photo($sk);
                            $sk_init = $get_initials($sk->guru_namalengkap);
                            $row_cls = ($srk === 1 && $sk->total_poin > 0) ? 'is-top1' : (($srk <= 3 && $sk->total_poin > 0) ? 'is-top3' : '');
                    ?>
                        <div class="il-dark-row <?= $row_cls ?>">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="il-dark-rank"><?= $srk ?></span>
                                <?php if ($sk_photo !== ''): ?>
                                    <img src="<?= htmlspecialchars($sk_photo) ?>" alt="" class="rounded-circle flex-shrink-0" style="width: 24px; height: 24px; object-fit: cover; border: 1px solid rgba(255,255,255,0.2);"
                                         onerror="this.style.display='none';">
                                <?php else: ?>
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                          style="width: 24px; height: 24px; font-size: 0.6rem; <?= $sk_is_guest ? 'background:rgba(139,92,246,0.3);color:#ddd6fe;' : 'background:rgba(59,130,246,0.28);color:#bfdbfe;' ?>">
                                        <?= htmlspecialchars($sk_init) ?>
                                    </span>
                                <?php endif; ?>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-white text-truncate" style="font-size: 0.76rem;" title="<?= htmlspecialchars($sk->guru_namalengkap) ?>">
                                        <?= htmlspecialchars($sk->guru_namalengkap) ?>
                                    </div>
                                    <div style="font-size: 0.64rem;" class="text-white-50">
                                        <?= (int) $sk->total_main ?>M &bull; <?= (int) $sk->total_gol ?> Gol
                                        <?php if ($sk_is_guest): ?>
                                            <span class="il-guest-pill ms-1">Guest</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <span class="il-dark-pts"><?= (int) $sk->total_poin ?></span>
                        </div>
                    <?php $srk++; endforeach; endif; ?>

                    <div class="p-3 text-center">
                        <a href="#klasemen" class="btn btn-sm btn-primary w-100 rounded-1 fw-bold" style="background: var(--il-blue); font-size: 0.76rem;">
                            Lihat Klasemen Lengkap <i class="bi bi-arrow-down-short"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== 5. FULL STANDINGS SECTION (#klasemen) ===== -->
    <section id="klasemen" class="mt-4 pt-2">
        <div class="il-box">
            <div class="il-box-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="il-box-title"><i class="bi bi-list-ol me-2"></i>Klasemen Lengkap Patas Super League 2026-27</h2>
                    <div class="il-box-sub">Urutan Peringkat: Poin &rarr; Gol &rarr; Menang &bull; Menang (3) / Seri (1) / Kalah (0)</div>
                </div>
                <span class="badge bg-warning text-dark rounded-pill px-3 fw-bold">
                    <?= (int) $season_stats['total_aktif'] ?> Pemain Aktif
                </span>
            </div>

            <div class="p-3 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="il-filter-tabs" role="tablist">
                    <button type="button" class="il-filter-tab active" data-il-type="all">Semua</button>
                    <button type="button" class="il-filter-tab" data-il-type="guru">Guru SMAN 4</button>
                    <button type="button" class="il-filter-tab" data-il-type="guest">Guest</button>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="ilOnlyPlayed" <?= (int) $season_stats['total_aktif'] > 0 ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold text-muted" for="ilOnlyPlayed" style="cursor: pointer;">Sudah main saja</label>
                    </div>
                    <div class="input-group input-group-sm" style="width: 210px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="ilSearchStanding" class="form-control border-start-0" placeholder="Cari pemain...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th class="ps-3 text-center" width="60">Pos</th>
                            <th>Nama Pemain</th>
                            <th class="text-center" width="75">Status</th>
                            <th class="text-center" width="60">Main</th>
                            <th class="text-center" width="55">M</th>
                            <th class="text-center" width="55">S</th>
                            <th class="text-center" width="55">K</th>
                            <th class="text-center" width="60">Gol</th>
                            <th class="pe-3 text-center" width="80">Poin</th>
                        </tr>
                    </thead>
                    <tbody id="ilFullStandingsBody">
                        <?php $frk = 1; foreach ($klasemen as $k):
                            $is_guest = (($k->player_type ?? 'guru') === 'guest');
                            $photo = $resolve_player_photo($k);
                            $init = $get_initials($k->guru_namalengkap);
                            $ket = trim((string) ($k->keterangan ?? ''));
                            $blob = strtolower(trim((string) $k->guru_namalengkap . ' ' . $ket . ' ' . ($is_guest ? 'guest tamu' : 'guru')));
                        ?>
                            <tr class="il-full-row"
                                data-type="<?= $is_guest ? 'guest' : 'guru' ?>"
                                data-main="<?= (int) $k->total_main ?>"
                                data-poin="<?= (int) $k->total_poin ?>"
                                data-search="<?= htmlspecialchars($blob) ?>">
                                <td class="ps-3 text-center il-full-rank">
                                    <?php if ($frk <= 3 && $k->total_poin > 0): ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-2 fw-bold">#<?= $frk ?></span>
                                    <?php else: ?>
                                        <span class="text-muted fw-bold"><?= $frk ?></span>
                                    <?php endif; ?>
                                    <?php $frk++; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($photo !== ''): ?>
                                            <img src="<?= htmlspecialchars($photo) ?>" alt="" class="rounded-circle border flex-shrink-0" style="width: 34px; height: 34px; object-fit: cover;"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="rounded-circle align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.74rem; background: #dbeafe; color: #1d4ed8; display:none;"><?= htmlspecialchars($init) ?></div>
                                        <?php else: ?>
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                                 style="width: 34px; height: 34px; font-size: 0.74rem; <?= $is_guest ? 'background:#f3e8ff;color:#6d28d9;' : 'background:#dbeafe;color:#1d4ed8;' ?>">
                                                <?= htmlspecialchars($init) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.86rem;"><?= htmlspecialchars($k->guru_namalengkap) ?></div>
                                            <?php if ($is_guest && $ket !== ''): ?>
                                                <div class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($ket) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php if ($is_guest): ?>
                                        <span class="il-guest-pill light">Guest</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.65rem;">Guru</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center fw-semibold"><?= (int) $k->total_main ?></td>
                                <td class="text-center text-success fw-bold"><?= (int) $k->total_menang ?></td>
                                <td class="text-center text-warning fw-bold"><?= (int) $k->total_seri ?></td>
                                <td class="text-center text-danger fw-bold"><?= (int) $k->total_kalah ?></td>
                                <td class="text-center fw-bold text-primary"><?= (int) $k->total_gol ?></td>
                                <td class="pe-3 text-center">
                                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background: <?= (int) $k->total_poin > 0 ? 'var(--il-blue)' : '#94a3b8' ?>; font-size: 0.8rem;">
                                        <?= (int) $k->total_poin ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div id="ilFullEmpty" class="text-center py-4 text-muted small d-none">
                    Tidak ada pemain yang cocok dengan filter saat ini.
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 6. SKUAD PEMAIN AKTIF (#skuad) ===== -->
    <section id="skuad" class="mt-4 pt-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 style="font-family: var(--font-display); font-weight: 800; font-size: 1.65rem; color: #0f172a; margin: 0;">
                    <i class="bi bi-person-badge-fill me-1" style="color: var(--il-blue);"></i> SKUAD AKTIF MUSIM 2026/27
                </h2>
                <div class="small text-muted">Profil statistik pemain yang telah turun di lapangan musim ini</div>
            </div>
        </div>

        <?php if (empty($active_players)): ?>
            <div class="il-box p-4 text-center text-muted small">Belum ada pemain aktif tercatat musim ini.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php $sq_rank = 1; foreach ($active_players as $ap):
                    $ap_is_guest = (($ap->player_type ?? 'guru') === 'guest');
                    $ap_photo = $resolve_player_photo($ap);
                    $ap_init = $get_initials($ap->guru_namalengkap);
                ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="il-player-card">
                            <div class="il-player-card-top <?= $ap_is_guest ? 'is-guest' : '' ?>">
                                <?php if ($ap_photo !== ''): ?>
                                    <img src="<?= htmlspecialchars($ap_photo) ?>" alt="" class="rounded-circle flex-shrink-0" style="width: 48px; height: 48px; object-fit: cover; border: 2px solid rgba(255,255,255,0.65);"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="rounded-circle align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); display:none;"><?= htmlspecialchars($ap_init) ?></div>
                                <?php else: ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 48px; height: 48px; background: rgba(255,255,255,0.2);"><?= htmlspecialchars($ap_init) ?></div>
                                <?php endif; ?>
                                <div class="overflow-hidden">
                                    <div class="small text-white-50 fw-bold" style="font-size: 0.66rem;">
                                        RANK #<?= $sq_rank++ ?> &bull; <?= $ap_is_guest ? 'GUEST' : 'GURU SMAN 4' ?>
                                    </div>
                                    <div class="fw-bold text-white text-truncate" style="font-size: 0.85rem;" title="<?= htmlspecialchars($ap->guru_namalengkap) ?>">
                                        <?= htmlspecialchars($ap->guru_namalengkap) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="p-2.5 bg-white" style="padding: 10px 12px;">
                                <div class="row g-1 text-center">
                                    <div class="col-4">
                                        <div class="fw-bold text-dark" style="font-family: var(--font-display); font-size: 1.2rem; line-height: 1;"><?= (int) $ap->total_main ?></div>
                                        <div class="text-muted" style="font-size: 0.64rem; font-weight: 700;">MAIN</div>
                                    </div>
                                    <div class="col-4 border-start border-end">
                                        <div class="fw-bold text-primary" style="font-family: var(--font-display); font-size: 1.2rem; line-height: 1;"><?= (int) $ap->total_gol ?></div>
                                        <div class="text-muted" style="font-size: 0.64rem; font-weight: 700;">GOL</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold text-success" style="font-family: var(--font-display); font-size: 1.2rem; line-height: 1;"><?= (int) $ap->total_poin ?></div>
                                        <div class="text-muted" style="font-size: 0.64rem; font-weight: 700;">POIN</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- ===== 7. FOOTER ===== -->
<footer class="il-footer py-4 mt-5">
    <div class="container-xl d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" style="height: 40px;">
            <div>
                <div class="fw-bold text-white" style="font-family: var(--font-display); font-size: 1.25rem; letter-spacing: 0.03em;">
                    PATAS SUPER LEAGUE &mdash; SMAN 4 TASIKMALAYA
                </div>
                <div class="small text-white-50">Didukung oleh SASTI (Sistem Aplikasi Sekolah Terintegrasi)</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 small">
            <?php if ($is_admin): ?>
                <button type="button" class="btn btn-link btn-sm text-warning text-decoration-none p-0 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalInputMiniSoccer">
                    <i class="bi bi-plus-circle me-1"></i>Update Klasemen
                </button>
                <span class="text-white-50">&bull;</span>
                <a href="<?= base_url('minisoccer/logout_liga') ?>" class="text-white-50 text-decoration-none">Logout Admin</a>
            <?php else: ?>
                <button type="button" class="btn btn-link btn-sm text-white-50 text-decoration-none p-0" data-bs-toggle="modal" data-bs-target="#modalLoginLiga">
                    <i class="bi bi-shield-lock me-1"></i>Login Update Klasemen
                </button>
            <?php endif; ?>
        </div>
    </div>
</footer>

<!-- ===== MODAL LOGIN ADMIN UPDATE KLASEMEN (LANGSUNG DI LANDING PAGE) ===== -->
<div class="modal fade" id="modalLoginLiga" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 410px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(120deg, #0b1f44 0%, #0052cc 100%);">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-white bg-opacity-15 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0">Login Admin Liga</h6>
                        <div class="small text-white-50" style="font-size: 0.72rem;">Khusus untuk input &amp; update klasemen</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formLoginLiga">
                <div class="modal-body p-4">
                    <div id="ligaLoginError" class="alert alert-danger py-2 px-3 small rounded-3 d-none mb-3"></div>

                    <div class="mb-3">
                        <label for="ligaLoginUsername" class="form-label small fw-bold text-dark">Username / NIP Admin</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" id="ligaLoginUsername" name="username" class="form-control" placeholder="Masukkan username admin" autocomplete="username" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="ligaLoginPassword" class="form-label small fw-bold text-dark">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" id="ligaLoginPassword" name="password" class="form-control" placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="btn btn-outline-secondary" id="btnToggleLigaPwd" tabindex="-1" title="Tampilkan Password">
                                <i class="bi bi-eye" id="iconToggleLigaPwd"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitLigaLogin" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm" style="background: var(--il-blue);">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk &amp; Update Klasemen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($is_admin): ?>
<!-- ===== MODAL INPUT HASIL MAIN (INLINE DI LANDING PAGE) ===== -->
<div class="modal fade" id="modalInputMiniSoccer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('minisoccer/simpan') ?>">
                <input type="hidden" name="return_to" value="liga">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-trophy-fill text-primary me-2"></i>Input Hasil Main Liga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Main Tanggal *</label>
                        <input type="date" name="tanggal" id="ms_tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required onchange="filterLigaPlayerByDate(this.value)">
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold mb-0">Nama Pemain (Guru / Guest) *</label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" style="font-size: 0.74rem; color: #6d28d9;" id="btnLigaToggleQuickGuest">
                                <i class="bi bi-person-plus-fill me-1"></i>Tambah Guest Baru
                            </button>
                        </div>

                        <div id="msLigaQuickGuestBox" class="rounded-3 mb-2 d-none" style="background: #f5f3ff; border: 1px solid #ddd6fe; padding: 10px 12px;">
                            <div class="small fw-bold mb-1" style="color: #5b21b6;">Tambah Pemain Guest Cepat</div>
                            <div class="row g-2">
                                <div class="col-7">
                                    <input type="text" id="msLigaQuickGuestNama" class="form-control form-control-sm" placeholder="Nama lengkap guest">
                                </div>
                                <div class="col-5">
                                    <input type="text" id="msLigaQuickGuestKet" class="form-control form-control-sm" placeholder="Asal (Alumni/Rekan)">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small id="msLigaQuickGuestStatus" class="text-muted" style="font-size: 0.7rem;"></small>
                                <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background: #7c3aed; font-size: 0.72rem;" id="btnLigaSaveQuickGuest">
                                    Simpan &amp; Pilih
                                </button>
                            </div>
                        </div>

                        <select name="player_key" id="ms_liga_player_select" class="form-select" required>
                            <option value="">-- Pilih Guru atau Guest --</option>
                            <optgroup label="Guru SMAN 4 (Laki-laki)">
                                <?php foreach ($gurus as $g):
                                    $pkey = 'guru:' . (int) $g->guru_id;
                                    $is_used = in_array($pkey, $inputted_today_keys, true);
                                ?>
                                    <option value="<?= $pkey ?>" <?= $is_used ? 'hidden disabled' : '' ?>><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Pemain Tamu (Guest)" id="msLigaOptgroupGuest">
                                <?php foreach ($guests as $gst):
                                    $pkey = 'guest:' . (int) $gst->id;
                                    $is_used = in_array($pkey, $inputted_today_keys, true);
                                    $g_label = $gst->nama . (!empty($gst->keterangan) ? ' (' . $gst->keterangan . ')' : '');
                                ?>
                                    <option value="<?= $pkey ?>" <?= $is_used ? 'hidden disabled' : '' ?>>[GUEST] <?= htmlspecialchars($g_label) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                        <small class="text-muted">Pemain yang sudah diinput pada tanggal tersebut otomatis disembunyikan.</small>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Main (x) *</label>
                            <input type="number" name="jumlah_main" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Jumlah Gol *</label>
                            <input type="number" name="jumlah_gol" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Hasil *</label>
                            <select name="hasil" class="form-select" required>
                                <option value="menang">Menang (3 Poin)</option>
                                <option value="seri">Seri (1 Poin)</option>
                                <option value="kalah">Kalah (0 Poin)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Catatan (Opsional)</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Cth: Lapangan A / Pekan 3">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" style="background: var(--il-blue);">Simpan Hasil</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== MODAL EDIT HASIL MAIN (INLINE DI LANDING PAGE) ===== -->
<div class="modal fade" id="modalEditMiniSoccer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('minisoccer/update') ?>">
                <input type="hidden" name="return_to" value="liga">
                <input type="hidden" name="id" id="edit_liga_id">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Hasil Main Liga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Main Tanggal *</label>
                        <input type="date" name="tanggal" id="edit_liga_tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Pemain (Guru / Guest) *</label>
                        <select name="player_key" id="edit_liga_player_select" class="form-select" required>
                            <option value="">-- Pilih Guru atau Guest --</option>
                            <optgroup label="Guru SMAN 4 (Laki-laki)">
                                <?php foreach ($gurus as $g): ?>
                                    <option value="guru:<?= (int) $g->guru_id ?>"><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Pemain Tamu (Guest)">
                                <?php foreach ($all_guests as $gst):
                                    $g_label = $gst->nama . (!empty($gst->keterangan) ? ' (' . $gst->keterangan . ')' : '');
                                ?>
                                    <option value="guest:<?= (int) $gst->id ?>">[GUEST] <?= htmlspecialchars($g_label) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Main (x) *</label>
                            <input type="number" name="jumlah_main" id="edit_liga_main" class="form-control" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Jumlah Gol *</label>
                            <input type="number" name="jumlah_gol" id="edit_liga_gol" class="form-control" min="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Hasil *</label>
                            <select name="hasil" id="edit_liga_hasil" class="form-select" required>
                                <option value="menang">Menang (3 Poin)</option>
                                <option value="seri">Seri (1 Poin)</option>
                                <option value="kalah">Kalah (0 Poin)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Catatan (Opsional)</label>
                        <input type="text" name="catatan" id="edit_liga_catatan" class="form-control" placeholder="Cth: Lapangan A / Pekan 3">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                    <a href="#" id="edit_liga_delete_btn" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold"
                       onclick="return confirm('Yakin ingin menghapus catatan pertandingan ini?');">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" style="background: var(--il-blue);">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== MODAL KELOLA PEMAIN GUEST (INLINE DI LANDING PAGE) ===== -->
<div class="modal fade" id="modalKelolaGuest" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Kelola Pemain Tamu (Guest)</h5>
                    <div class="small text-white-50">Pemain luar SMAN 4 yang rutin ikut main &amp; masuk klasemen Liga</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="post" action="<?= base_url('minisoccer/simpan_guest') ?>" class="p-3 rounded-4 bg-light border mb-4">
                    <input type="hidden" name="return_to" value="liga">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold mb-1">Nama Lengkap Guest *</label>
                            <input type="text" name="nama" class="form-control form-control-sm" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Keterangan / Asal (Opsional)</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: Alumni / Rekan / TU">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-sm w-100 rounded-pill fw-bold text-white py-2" style="background: #7c3aed;">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Guest
                            </button>
                        </div>
                    </div>
                </form>

                <?php if (empty($all_guests)): ?>
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-person-plus fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada pemain guest terdaftar.
                    </div>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Nama Guest</th>
                                    <th>Keterangan</th>
                                    <th class="text-center">Main / Poin</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_guests as $ag): ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($ag->nama) ?></td>
                                        <td class="small text-muted"><?= !empty($ag->keterangan) ? htmlspecialchars($ag->keterangan) : '-' ?></td>
                                        <td class="text-center small">
                                            <span class="fw-semibold"><?= (int) $ag->total_catatan ?>x</span> &bull;
                                            <span class="text-success fw-bold"><?= (int) $ag->total_poin ?> pt</span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ((int) $ag->is_active === 1): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-15 text-secondary rounded-pill px-2">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="<?= base_url('minisoccer/toggle_guest/' . (int) $ag->id . '?return_to=liga') ?>"
                                               class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0" style="font-size: 0.72rem;">
                                                <?= (int) $ag->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </a>
                                            <a href="<?= base_url('minisoccer/hapus_guest/' . (int) $ag->id . '?return_to=liga') ?>"
                                               class="btn btn-sm btn-link text-danger p-0 ms-2"
                                               onclick="return confirm('Hapus guest ini? (Jika sudah punya riwayat main, guest hanya dinonaktifkan)');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($is_admin): ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Matchday Switcher (Left Column)
    const mdSelect = document.getElementById('ilMatchdaySelect');
    const mdSubtitle = document.getElementById('ilMdSubtitle');
    if (mdSelect) {
        mdSelect.addEventListener('change', function () {
            const idx = this.value;
            document.querySelectorAll('.il-md-pane').forEach(pane => {
                const match = pane.getAttribute('data-md-idx') === idx;
                pane.classList.toggle('d-none', !match);
                if (match && mdSubtitle) {
                    mdSubtitle.innerHTML = pane.getAttribute('data-md-label') || 'PATAS SUPER LEAGUE 2026-27';
                }
            });
        });
    }

    // 2. Full Standings Filter (Semua / Guru / Guest + Sudah Main Saja + Search)
    const tabs = document.querySelectorAll('.il-filter-tab');
    const onlyPlayed = document.getElementById('ilOnlyPlayed');
    const searchEl = document.getElementById('ilSearchStanding');
    const emptyEl = document.getElementById('ilFullEmpty');
    let activeType = 'all';

    function filterFullStandings() {
        const playedOnly = onlyPlayed ? onlyPlayed.checked : false;
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        const rows = document.querySelectorAll('tr.il-full-row');
        let rk = 1;
        let vis = 0;

        rows.forEach(row => {
            const tp = row.getAttribute('data-type') || 'guru';
            const mn = parseInt(row.getAttribute('data-main') || '0', 10);
            const pt = parseInt(row.getAttribute('data-poin') || '0', 10);
            const blob = row.getAttribute('data-search') || '';

            const show = (activeType === 'all' || tp === activeType) && (!playedOnly || mn > 0) && (!q || blob.includes(q));
            row.style.display = show ? '' : 'none';
            if (show) {
                vis++;
                const cell = row.querySelector('.il-full-rank');
                if (cell) {
                    cell.innerHTML = (rk <= 3 && pt > 0)
                        ? '<span class="badge bg-warning text-dark rounded-pill px-2 fw-bold">#' + rk + '</span>'
                        : '<span class="text-muted fw-bold">' + rk + '</span>';
                }
                rk++;
            }
        });

        if (emptyEl) emptyEl.classList.toggle('d-none', vis > 0);
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            activeType = this.getAttribute('data-il-type') || 'all';
            filterFullStandings();
        });
    });
    if (onlyPlayed) onlyPlayed.addEventListener('change', filterFullStandings);
    if (searchEl) searchEl.addEventListener('input', filterFullStandings);
    filterFullStandings();

    // 3. Copy Share Link Button (WhatsApp friendly)
    const copyBtn = document.getElementById('btnCopyLigaLink');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const url = window.location.href;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    const oldHtml = copyBtn.innerHTML;
                    copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin!';
                    setTimeout(() => { copyBtn.innerHTML = oldHtml; }, 1800);
                });
            }
        });
    }

    // 4. Modal Login Admin Liga (AJAX, stay on /liga)
    const loginModalEl = document.getElementById('modalLoginLiga');
    const loginForm    = document.getElementById('formLoginLiga');
    const loginUserEl  = document.getElementById('ligaLoginUsername');
    const loginPwdEl   = document.getElementById('ligaLoginPassword');
    const loginErrEl   = document.getElementById('ligaLoginError');
    const loginBtnEl   = document.getElementById('btnSubmitLigaLogin');
    const togglePwdBtn = document.getElementById('btnToggleLigaPwd');
    const togglePwdIco = document.getElementById('iconToggleLigaPwd');

    if (loginModalEl && loginUserEl) {
        loginModalEl.addEventListener('shown.bs.modal', function () {
            loginUserEl.focus();
        });
    }

    if (togglePwdBtn && loginPwdEl && togglePwdIco) {
        togglePwdBtn.addEventListener('click', function () {
            const hidden = loginPwdEl.type === 'password';
            loginPwdEl.type = hidden ? 'text' : 'password';
            togglePwdIco.className = hidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    }

    if (loginForm && loginBtnEl) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (loginErrEl) {
                loginErrEl.classList.add('d-none');
                loginErrEl.textContent = '';
            }
            const origHtml = loginBtnEl.innerHTML;
            loginBtnEl.disabled = true;
            loginBtnEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memverifikasi...';

            const fd = new FormData(loginForm);
            fetch('<?= base_url('minisoccer/login_admin') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    window.location.href = res.redirect || '<?= base_url('liga') ?>';
                } else {
                    loginBtnEl.disabled = false;
                    loginBtnEl.innerHTML = origHtml;
                    if (loginErrEl) {
                        loginErrEl.textContent = res.message || 'Login gagal.';
                        loginErrEl.classList.remove('d-none');
                    }
                }
            })
            .catch(() => {
                loginBtnEl.disabled = false;
                loginBtnEl.innerHTML = origHtml;
                if (loginErrEl) {
                    loginErrEl.textContent = 'Terjadi kesalahan koneksi. Coba lagi.';
                    loginErrEl.classList.remove('d-none');
                }
            });
        });
    }

    // 5. Select2 & Quick Add Guest (Admin Mode on /liga)
    if (window.jQuery && $.fn.select2 && document.getElementById('ms_liga_player_select')) {
        $('#ms_liga_player_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalInputMiniSoccer'),
            placeholder: '-- Cari & Pilih Guru atau Guest --',
            allowClear: true,
            width: '100%'
        });
    }
    if (window.jQuery && $.fn.select2 && document.getElementById('edit_liga_player_select')) {
        $('#edit_liga_player_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalEditMiniSoccer'),
            placeholder: '-- Cari & Pilih Guru atau Guest --',
            width: '100%'
        });
    }

    // 6. Edit Match Modal Handler
    const editModalEl = document.getElementById('modalEditMiniSoccer');
    const deleteBaseUrl = <?= json_encode(base_url('minisoccer/hapus/')) ?>;
    document.querySelectorAll('.btn-edit-liga-match').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const tgl = this.getAttribute('data-tanggal') || '';
            const pkey = this.getAttribute('data-player-key') || '';
            const mainVal = this.getAttribute('data-main') || '1';
            const golVal = this.getAttribute('data-gol') || '0';
            const hasilVal = this.getAttribute('data-hasil') || 'menang';
            const catVal = this.getAttribute('data-catatan') || '';

            document.getElementById('edit_liga_id').value = id;
            document.getElementById('edit_liga_tanggal').value = tgl;
            document.getElementById('edit_liga_main').value = mainVal;
            document.getElementById('edit_liga_gol').value = golVal;
            document.getElementById('edit_liga_hasil').value = hasilVal;
            document.getElementById('edit_liga_catatan').value = catVal;

            const selEdit = document.getElementById('edit_liga_player_select');
            if (selEdit) {
                selEdit.value = pkey;
                if (window.jQuery && $.fn.select2) {
                    $('#edit_liga_player_select').trigger('change');
                }
            }
            const delBtn = document.getElementById('edit_liga_delete_btn');
            if (delBtn) {
                delBtn.href = deleteBaseUrl + encodeURIComponent(id) + '?return_to=liga';
            }

            if (editModalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(editModalEl).show();
            }
        });
    });

    const qToggle = document.getElementById('btnLigaToggleQuickGuest');
    const qBox    = document.getElementById('msLigaQuickGuestBox');
    const qNama   = document.getElementById('msLigaQuickGuestNama');
    const qKet    = document.getElementById('msLigaQuickGuestKet');
    const qStat   = document.getElementById('msLigaQuickGuestStatus');
    const qSave   = document.getElementById('btnLigaSaveQuickGuest');

    if (qToggle && qBox) {
        qToggle.addEventListener('click', function () {
            qBox.classList.toggle('d-none');
            if (!qBox.classList.contains('d-none') && qNama) qNama.focus();
        });
    }

    if (qSave) {
        qSave.addEventListener('click', function () {
            const nama = (qNama ? qNama.value : '').trim();
            const ket  = (qKet ? qKet.value : '').trim();
            if (nama.length < 2) {
                if (qStat) { qStat.textContent = 'Nama guest minimal 2 karakter.'; qStat.className = 'text-danger fw-semibold'; }
                return;
            }
            qSave.disabled = true;
            qSave.textContent = 'Menyimpan...';
            const fd = new FormData();
            fd.append('nama', nama);
            fd.append('keterangan', ket);
            fd.append('ajax', '1');

            fetch('<?= base_url('minisoccer/simpan_guest') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                qSave.disabled = false;
                qSave.textContent = 'Simpan & Pilih';
                if (res.status === 'success') {
                    const og = document.getElementById('msLigaOptgroupGuest');
                    const sel = document.getElementById('ms_liga_player_select');
                    const labelText = '[GUEST] ' + res.nama + (res.keterangan ? ' (' + res.keterangan + ')' : '');
                    if (og && sel) {
                        let opt = Array.from(sel.options).find(o => o.value === res.player_key);
                        if (!opt) {
                            opt = document.createElement('option');
                            opt.value = res.player_key;
                            og.appendChild(opt);
                        }
                        opt.textContent = labelText;
                        opt.hidden = false;
                        opt.disabled = false;
                        sel.value = res.player_key;
                        if (window.jQuery && $.fn.select2) {
                            $('#ms_liga_player_select').trigger('change');
                        }
                    }
                    if (qNama) qNama.value = '';
                    if (qKet) qKet.value = '';
                    if (qStat) { qStat.textContent = res.message; qStat.className = 'text-success fw-semibold'; }
                    setTimeout(() => { if (qBox) qBox.classList.add('d-none'); if (qStat) qStat.textContent = ''; }, 900);
                } else {
                    if (qStat) { qStat.textContent = res.message || 'Gagal menambah guest.'; qStat.className = 'text-danger fw-semibold'; }
                }
            })
            .catch(() => {
                qSave.disabled = false;
                qSave.textContent = 'Simpan & Pilih';
                if (qStat) { qStat.textContent = 'Koneksi gagal.'; qStat.className = 'text-danger fw-semibold'; }
            });
        });
    }
});

function filterLigaPlayerByDate(tgl) {
    const sel = document.getElementById('ms_liga_player_select');
    if (!sel || !tgl) return;
    fetch('<?= base_url('minisoccer/get_guru_tersedia') ?>?tanggal=' + encodeURIComponent(tgl))
        .then(r => r.json())
        .then(res => {
            const used = new Set((res.used_keys || []).map(String));
            Array.from(sel.options).forEach((opt, idx) => {
                if (idx === 0 || !opt.value) return;
                const isUsed = used.has(String(opt.value));
                opt.hidden = isUsed;
                opt.disabled = isUsed;
                if (isUsed && opt.selected) sel.value = '';
            });
            if (window.jQuery && $.fn.select2) {
                $('#ms_liga_player_select').trigger('change.select2');
            }
        })
        .catch(() => {});
}
</script>
</body>
</html>
