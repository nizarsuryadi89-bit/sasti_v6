<?php
// ============================================================
// DASHBOARD GURU — SASTI v6
// Semua business logic sudah dipindah ke controller.
// View ini hanya untuk presentasi.
// ============================================================

// Fallback safe defaults
$guru_foto_display = $guru_foto_display ?? 'default.jpg';
$is_walikelas = $is_walikelas ?? false;
$jadwal_guru = $jadwal_guru ?? [];
$kokurikuler_tugas = $kokurikuler_tugas ?? [];
$kehadiran_hari_ini = $kehadiran_hari_ini ?? [];
$pending_kuis = $pending_kuis ?? [];
$guru_ultah_hari_ini = $guru_ultah_hari_ini ?? [];
$siswa_ultah_hari_ini = $siswa_ultah_hari_ini ?? [];
$siswa_ultah_kelas_guru = $siswa_ultah_kelas_guru ?? [];
$pengumuman_list = $pengumuman_list ?? [];
$pesan_masuk_guru = $pesan_masuk_guru ?? [];
$unread_pesan_guru = $unread_pesan_guru ?? 0;
$berita_web_list = $berita_web_list ?? [];

// Daftar NIM siswa di kelas yang diajar guru untuk penanda khusus
$my_class_nims = [];
if (!empty($siswa_ultah_kelas_guru)) {
    foreach ($siswa_ultah_kelas_guru as $sug) {
        $my_class_nims[] = $sug->nim;
    }
}
$ada_ultah = (!empty($guru_ultah_hari_ini) || !empty($siswa_ultah_hari_ini) || !empty($siswa_ultah_kelas_guru));

// ============================================================
// FORMAT TEKS UCAPAN ULANG TAHUN UNTUK COPY & WHATSAPP
// ============================================================
$ultah_names_list = [];
if (!empty($guru_ultah_hari_ini)) {
    foreach ($guru_ultah_hari_ini as $gu) {
        $ultah_names_list[] = trim($gu->guru_namalengkap) . ' (Guru)';
    }
}
$list_siswa_ultah_all = !empty($siswa_ultah_hari_ini) ? $siswa_ultah_hari_ini : ($siswa_ultah_kelas_guru ?? []);
if (!empty($list_siswa_ultah_all)) {
    foreach ($list_siswa_ultah_all as $su) {
        $r_nama = trim($su->rombel_nama ?? 'Siswa');
        $ultah_names_list[] = trim($su->nama) . (!empty($r_nama) ? ' (' . $r_nama . ')' : '');
    }
}
$nama_akun_ttd = $this->session->userdata('nama') ?? $this->session->userdata('username') ?? 'Guru';
$default_teks_ucapan = "Assalamualaikum\nSeluruh warga PATAS mengucapkan\nSelamat Ulang Tahun \n" . implode("\n", $ultah_names_list) . "\nSemoga di usia yg baru ini, semakin semangat belajar, dimudahkan dalam  menggapai cita2 dan terus menjadi pribadi yg membanggakan. Aamiin...";

// Informasi mapel guru
$informasi_guru = "Guru / Staf";
if (!empty($jadwal_guru)) {
    $mapel_unik = [];
    foreach ($jadwal_guru as $j) {
        if (!in_array($j->nama_mapel, $mapel_unik))
            $mapel_unik[] = $j->nama_mapel;
    }
    $informasi_guru = "Guru " . implode(' & ', array_slice($mapel_unik, 0, 2));
}

// Hari ini
$hari_map_view = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];
$hari_ini_str = $hari_map_view[date('l')] ?? date('l');
$bulan_map_view = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$dg_jam_init = (int) date('G');
if ($dg_jam_init >= 4 && $dg_jam_init < 11) {
    $dg_salam_init = 'Selamat pagi';
    $dg_sky_init = 'morning';
} elseif ($dg_jam_init >= 11 && $dg_jam_init < 15) {
    $dg_salam_init = 'Selamat siang';
    $dg_sky_init = 'noon';
} elseif ($dg_jam_init >= 15 && $dg_jam_init < 18) {
    $dg_salam_init = 'Selamat sore';
    $dg_sky_init = 'afternoon';
} else {
    $dg_salam_init = 'Selamat malam';
    $dg_sky_init = 'night';
}
$dg_nama_raw = trim((string) ($this->session->userdata('nama') ?: ($this->session->userdata('username') ?: 'Guru')));
$dg_nama_depan = trim(explode(',', $dg_nama_raw)[0]);
if ($dg_nama_depan !== '' && strtoupper($dg_nama_depan) === $dg_nama_depan) {
    $dg_nama_depan = ucwords(strtolower($dg_nama_depan));
}
$dg_tgl_init = $hari_ini_str . ', ' . (int) date('j') . ' ' . ($bulan_map_view[(int) date('n')] ?? date('F')) . ' ' . date('Y');
$dg_clock_init = date('H.i');
$dg_ta_label = !empty($selected_tahun_label)
    ? trim((string) $selected_tahun_label)
    : (((int) date('n') >= 7) ? (date('Y') . '/' . ((int) date('Y') + 1)) : (((int) date('Y') - 1) . '/' . date('Y')));
$this->load->helper('semester');
$dg_semester_label = get_semester_aktif($this);

// Profil avatar dinamis berdasarkan jenis kelamin & usia guru
$dg_avatar_jk = (isset($guru_jk) && strtoupper((string) $guru_jk) === 'P') ? 'P' : 'L';
$dg_avatar_umur = isset($guru_umur) && is_numeric($guru_umur) ? (int) $guru_umur : null;
$dg_avatar_age = isset($guru_age_group) && in_array($guru_age_group, ['young', 'adult', 'senior'], true)
    ? $guru_age_group
    : (($dg_avatar_umur !== null && $dg_avatar_umur < 35) ? 'young' : (($dg_avatar_umur !== null && $dg_avatar_umur >= 50) ? 'senior' : 'adult'));
$dg_avatar_age_label = ($dg_avatar_age === 'young') ? 'Muda' : (($dg_avatar_age === 'senior') ? 'Senior' : 'Dewasa');
$dg_avatar_tooltip = 'Avatar Guru (' . ($dg_avatar_jk === 'P' ? 'Perempuan' : 'Laki-laki') . ' • ' . $dg_avatar_age_label . ($dg_avatar_umur !== null ? ', ' . $dg_avatar_umur . ' th' : '') . ') — Klik untuk ganti sapaan!';
$dg_bubble_init = ($dg_sky_init === 'morning')
    ? 'Semangat mengajar hari ini! ✨'
    : (($dg_sky_init === 'noon')
        ? 'Tetap semangat & jaga stamina! ☀️'
        : (($dg_sky_init === 'afternoon')
            ? 'Terima kasih atas dedikasinya! 🌇'
            : 'Waktunya santai bersama keluarga 🌙'));

$render_teacher_avatar_svg = function ($sfx = '') use ($dg_avatar_jk, $dg_avatar_age, $dg_avatar_tooltip) {
    $av_is_female = ($dg_avatar_jk === 'P');
    $av_is_young = ($dg_avatar_age === 'young');
    $av_is_senior = ($dg_avatar_age === 'senior');

    if ($av_is_female) {
        $hijab_main = $av_is_young ? '#6366f1' : ($av_is_senior ? '#881337' : '#0f766e');
        $hijab_dark = $av_is_young ? '#4338ca' : ($av_is_senior ? '#4c0519' : '#115e59');
        $hijab_inner = $av_is_young ? '#e0e7ff' : ($av_is_senior ? '#ffe4e6' : '#ccfbf1');
        $outfit_main = $av_is_young ? '#4f46e5' : ($av_is_senior ? '#4c1d3d' : '#1e3a5f');
        $outfit_accent = $av_is_young ? '#c7d2fe' : ($av_is_senior ? '#fbbf24' : '#99f6e4');
    } else {
        $hair_main = $av_is_senior ? '#475569' : '#1e293b';
        $hair_highlight = $av_is_senior ? '#cbd5e1' : '#334155';
        $outfit_main = $av_is_young ? '#2563eb' : ($av_is_senior ? '#0f172a' : '#1e3a8a');
        $outfit_accent = $av_is_young ? '#f59e0b' : ($av_is_senior ? '#eab308' : '#f59e0b');
    }
    $book_color = $av_is_female ? '#0ea5e9' : '#10b981';
    $skin_id = 'dgAvSkin' . $sfx;
    $outfit_id = 'dgAvOutfit' . $sfx;
    $svg_class = ($sfx === 'M') ? 'dg-mobile-avatar-svg' : 'dg-avatar-svg';

    ob_start(); ?>
    <svg class="<?= $svg_class ?>" viewBox="0 0 150 160" xmlns="http://www.w3.org/2000/svg" aria-label="<?= htmlspecialchars($dg_avatar_tooltip) ?>">
        <defs>
            <linearGradient id="<?= $skin_id ?>" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#ffe4c7" />
                <stop offset="100%" stop-color="#f7c89e" />
            </linearGradient>
            <linearGradient id="<?= $outfit_id ?>" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="<?= $outfit_main ?>" />
                <stop offset="100%" stop-color="<?= $av_is_female ? $hijab_dark : '#0f172a' ?>" />
            </linearGradient>
        </defs>

        <ellipse cx="75" cy="154" rx="44" ry="5" fill="rgba(15, 23, 42, 0.10)" />

        <g class="dg-av-wave-arm">
            <path d="M102,106 C116,96 125,84 128,70" fill="none" stroke="<?= $outfit_main ?>" stroke-width="14" stroke-linecap="round" />
            <circle cx="127" cy="72" r="7" fill="#ffffff" opacity="0.9" />
            <circle cx="131" cy="64" r="8.5" fill="url(#<?= $skin_id ?>)" stroke="#e5b085" stroke-width="0.8" />
            <path d="M126,57 L125,52 M130,56 L130,51 M134,57 L136,52" stroke="#f3c095" stroke-width="2.5" stroke-linecap="round" />
        </g>

        <path d="M48,106 C38,116 36,128 45,134" fill="none" stroke="<?= $outfit_main ?>" stroke-width="14" stroke-linecap="round" />
        <rect x="26" y="114" width="24" height="30" rx="4" fill="<?= $book_color ?>" transform="rotate(-10 38 129)" stroke="#ffffff" stroke-width="1.5" />
        <line x1="31" y1="122" x2="43" y2="120" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" opacity="0.85" />
        <line x1="32" y1="128" x2="44" y2="126" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" opacity="0.7" />
        <circle cx="46" cy="133" r="6.5" fill="url(#<?= $skin_id ?>)" />

        <path d="M42,154 L46,104 C47,94 58,88 75,88 C92,88 103,94 104,104 L108,154 Z" fill="url(#<?= $outfit_id ?>)" />

        <?php if ($av_is_female): ?>
            <path d="M44,82 C44,108 56,126 75,128 C94,126 106,108 106,82 C106,68 94,66 75,66 C56,66 44,68 44,82 Z" fill="<?= $hijab_main ?>" />
            <path d="M52,96 C62,114 88,114 98,96" fill="none" stroke="<?= $hijab_dark ?>" stroke-width="1.6" opacity="0.45" />
            <circle cx="75" cy="96" r="3.4" fill="<?= $outfit_accent ?>" stroke="#ffffff" stroke-width="1" />
            <?php if ($av_is_young): ?>
                <path d="M62,122 L75,138 L88,122" fill="none" stroke="#f59e0b" stroke-width="2" />
                <rect x="70" y="136" width="10" height="12" rx="2" fill="#ffffff" stroke="#cbd5e1" stroke-width="1" />
            <?php endif; ?>
        <?php else: ?>
            <polygon points="63,89 75,108 87,89" fill="#ffffff" />
            <?php if ($av_is_young): ?>
                <path d="M65,92 L75,126 L85,92" fill="none" stroke="<?= $outfit_accent ?>" stroke-width="2.2" />
                <rect x="69" y="124" width="12" height="14" rx="2.5" fill="#ffffff" stroke="#94a3b8" stroke-width="1" />
                <rect x="71" y="127" width="8" height="3.5" rx="1" fill="#2563eb" />
            <?php else: ?>
                <polygon points="75,97 71,105 75,134 79,105" fill="<?= $outfit_accent ?>" />
                <polygon points="72,94 78,94 76,100 74,100" fill="<?= $outfit_accent ?>" />
                <path d="M63,89 L56,118 L66,114" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.8" />
                <path d="M87,89 L94,118 L84,114" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.8" />
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!$av_is_female): ?>
            <rect x="67" y="76" width="16" height="16" rx="6" fill="url(#<?= $skin_id ?>)" />
        <?php endif; ?>

        <g class="dg-av-head">
            <?php if ($av_is_female): ?>
                <ellipse cx="75" cy="54" rx="34" ry="35" fill="<?= $hijab_main ?>" />
                <ellipse cx="75" cy="54" rx="27" ry="29" fill="<?= $hijab_inner ?>" />
                <ellipse cx="75" cy="57" rx="24" ry="25" fill="url(#<?= $skin_id ?>)" />
                <path d="M47,54 C48,32 61,24 75,24 C89,24 102,32 103,54 C97,40 87,35 75,35 C63,35 53,40 47,54 Z" fill="<?= $hijab_main ?>" />
                <path d="M51,64 C56,82 94,82 99,64 C95,86 85,92 75,92 C65,92 55,86 51,64 Z" fill="<?= $hijab_main ?>" />
            <?php else: ?>
                <circle cx="49" cy="57" r="5.5" fill="url(#<?= $skin_id ?>)" />
                <circle cx="101" cy="57" r="5.5" fill="url(#<?= $skin_id ?>)" />
                <ellipse cx="75" cy="56" rx="25" ry="27" fill="url(#<?= $skin_id ?>)" />
                <?php if ($av_is_young): ?>
                    <path d="M48,54 C47,30 61,21 77,22 C93,23 103,33 102,54 C98,42 92,35 84,36 C74,38 66,31 58,39 C53,43 51,48 48,54 Z" fill="<?= $hair_main ?>" />
                    <path d="M62,25 C72,20 86,21 94,29" fill="none" stroke="<?= $hair_highlight ?>" stroke-width="2.5" stroke-linecap="round" />
                <?php elseif ($av_is_senior): ?>
                    <path d="M49,54 C49,33 60,24 75,24 C90,24 101,33 101,54 C97,41 88,36 75,36 C62,36 53,41 49,54 Z" fill="<?= $hair_main ?>" />
                    <path d="M49,49 C50,43 53,40 56,41" fill="none" stroke="<?= $hair_highlight ?>" stroke-width="3.5" stroke-linecap="round" />
                    <path d="M101,49 C100,43 97,40 94,41" fill="none" stroke="<?= $hair_highlight ?>" stroke-width="3.5" stroke-linecap="round" />
                    <path d="M64,29 C71,27 80,27 86,30" fill="none" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round" />
                <?php else: ?>
                    <path d="M49,54 C48,31 60,22 75,22 C91,22 102,32 101,54 C97,41 88,35 76,36 C66,37 59,34 55,40 C52,44 50,49 49,54 Z" fill="<?= $hair_main ?>" />
                    <path d="M58,30 C64,26 70,26 74,29" fill="none" stroke="#334155" stroke-width="2" stroke-linecap="round" />
                <?php endif; ?>
            <?php endif; ?>

            <path d="M60,46 Q65,43.5 70,46" fill="none" stroke="<?= $av_is_senior && !$av_is_female ? '#64748b' : '#334155' ?>" stroke-width="2" stroke-linecap="round" />
            <path d="M80,46 Q85,43.5 90,46" fill="none" stroke="<?= $av_is_senior && !$av_is_female ? '#64748b' : '#334155' ?>" stroke-width="2" stroke-linecap="round" />

            <g class="dg-av-eyes">
                <ellipse cx="65" cy="54" rx="3.1" ry="3.8" fill="#1e293b" />
                <ellipse cx="85" cy="54" rx="3.1" ry="3.8" fill="#1e293b" />
                <circle cx="64" cy="52.6" r="1.2" fill="#ffffff" />
                <circle cx="84" cy="52.6" r="1.2" fill="#ffffff" />
                <?php if ($av_is_female): ?>
                    <path d="M61,52 L59.5,50.5 M89,52 L90.5,50.5" stroke="#1e293b" stroke-width="1.2" stroke-linecap="round" />
                <?php endif; ?>
            </g>

            <?php if ($av_is_senior): ?>
                <g stroke="#334155" stroke-width="1.7" fill="rgba(255,255,255,0.22)">
                    <rect x="56.5" y="48.5" width="16" height="11.5" rx="4.5" />
                    <rect x="77.5" y="48.5" width="16" height="11.5" rx="4.5" />
                    <line x1="72.5" y1="53.5" x2="77.5" y2="53.5" />
                </g>
            <?php endif; ?>

            <ellipse cx="57" cy="61.5" rx="4" ry="2.2" fill="#fb7185" opacity="0.45" />
            <ellipse cx="93" cy="61.5" rx="4" ry="2.2" fill="#fb7185" opacity="0.45" />

            <?php if (!$av_is_female && !$av_is_young): ?>
                <path d="M68,64 Q75,61 82,64" fill="none" stroke="<?= $av_is_senior ? '#64748b' : '#334155' ?>" stroke-width="2.4" stroke-linecap="round" />
            <?php endif; ?>

            <path d="M68,67.5 Q75,73.5 82,67.5" fill="none" stroke="#9a3412" stroke-width="2.1" stroke-linecap="round" />
        </g>
    </svg>
    <?php
    return ob_get_clean();
};

$render_celestial_svg = function ($sfx = '') use ($dg_sky_init) {
    ob_start(); ?>
    <svg class="dg-celestial-svg" viewBox="0 0 320 220" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <radialGradient id="dgSunHaloGrad<?= $sfx ?>" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#fb923c" stop-opacity="0.58" id="dgHaloStop1<?= $sfx ?>" />
                <stop offset="55%" stop-color="#fde047" stop-opacity="0.22" id="dgHaloStop2<?= $sfx ?>" />
                <stop offset="100%" stop-color="#fde047" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="dgSunBodyGrad<?= $sfx ?>" cx="38%" cy="32%" r="68%">
                <stop offset="0%" stop-color="#fef9c3" id="dgSunBodyStop1<?= $sfx ?>" />
                <stop offset="48%" stop-color="#fde047" id="dgSunBodyStop2<?= $sfx ?>" />
                <stop offset="100%" stop-color="#f59e0b" id="dgSunBodyStop3<?= $sfx ?>" />
            </radialGradient>
            <linearGradient id="dgSunRayGrad<?= $sfx ?>" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#fbbf24" id="dgRayStop1<?= $sfx ?>" />
                <stop offset="100%" stop-color="#f97316" id="dgRayStop2<?= $sfx ?>" />
            </linearGradient>

            <radialGradient id="dgMoonHaloGrad<?= $sfx ?>" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#c7d2fe" stop-opacity="0.55" />
                <stop offset="60%" stop-color="#818cf8" stop-opacity="0.18" />
                <stop offset="100%" stop-color="#6366f1" stop-opacity="0" />
            </radialGradient>
            <linearGradient id="dgMoonBodyGrad<?= $sfx ?>" x1="15%" y1="10%" x2="85%" y2="90%">
                <stop offset="0%" stop-color="#fef9c3" />
                <stop offset="55%" stop-color="#fde68a" />
                <stop offset="100%" stop-color="#f59e0b" />
            </linearGradient>

            <radialGradient id="dgEarthOceanGrad<?= $sfx ?>" cx="42%" cy="22%" r="72%">
                <stop offset="0%" stop-color="#38bdf8" />
                <stop offset="42%" stop-color="#0284c7" />
                <stop offset="82%" stop-color="#1e3a8a" />
                <stop offset="100%" stop-color="#0f172a" />
            </radialGradient>
            <radialGradient id="dgEarthAtmoGrad<?= $sfx ?>" cx="50%" cy="10%" r="65%">
                <stop offset="0%" stop-color="#7dd3fc" stop-opacity="0.72" />
                <stop offset="65%" stop-color="#38bdf8" stop-opacity="0.18" />
                <stop offset="100%" stop-color="#38bdf8" stop-opacity="0" />
            </radialGradient>
            <clipPath id="dgEarthClip<?= $sfx ?>">
                <circle cx="235" cy="272" r="118" />
            </clipPath>
        </defs>

        <circle cx="235" cy="272" r="148" fill="none" stroke="rgba(148,163,184,0.16)" stroke-width="1" />
        <circle cx="235" cy="272" r="196" fill="none" stroke="rgba(148,163,184,0.11)" stroke-width="1" />

        <g id="dgNightStars<?= $sfx ?>" style="opacity: <?= $dg_sky_init === 'night' ? '1' : '0' ?>; transition: opacity 0.6s ease;">
            <g class="dg-star-twinkle" transform="translate(132, 36)">
                <path d="M0,-6 L1.5,-1.5 L6,0 L1.5,1.5 L0,6 L-1.5,1.5 L-6,0 L-1.5,-1.5 Z" fill="#fef08a" />
            </g>
            <g class="dg-star-twinkle s2" transform="translate(172, 22)">
                <path d="M0,-4.5 L1.2,-1.2 L4.5,0 L1.2,1.2 L0,4.5 L-1.2,1.2 L-4.5,0 L-1.2,-1.2 Z" fill="#e0e7ff" />
            </g>
            <g class="dg-star-twinkle s3" transform="translate(292, 42)">
                <path d="M0,-5 L1.3,-1.3 L5,0 L1.3,1.3 L0,5 L-1.3,1.3 L-5,0 L-1.3,-1.3 Z" fill="#fef08a" />
            </g>
            <g class="dg-star-twinkle s4" transform="translate(148, 86)">
                <circle cx="0" cy="0" r="2" fill="#c7d2fe" />
            </g>
            <circle cx="284" cy="96" r="1.8" fill="#fef08a" opacity="0.8" />
            <circle cx="195" cy="48" r="1.4" fill="#ffffff" opacity="0.7" />
        </g>

        <g id="dgCelestialSun<?= $sfx ?>" class="dg-sun-group" transform="translate(226, 76)" style="opacity: <?= $dg_sky_init === 'night' ? '0' : '1' ?>;">
            <g class="dg-sun-float">
                <circle cx="0" cy="0" r="64" fill="url(#dgSunHaloGrad<?= $sfx ?>)" />
                <g class="dg-sun-rays">
                    <?php for ($deg = 0; $deg < 360; $deg += 30): ?>
                        <polygon points="-6,-34 0,-46 6,-34" fill="url(#dgSunRayGrad<?= $sfx ?>)" transform="rotate(<?= $deg ?>)" />
                    <?php endfor; ?>
                </g>
                <circle cx="0" cy="0" r="32" fill="url(#dgSunBodyGrad<?= $sfx ?>)" stroke="#f59e0b" stroke-width="1.5" />
                <ellipse cx="-9" cy="-14" rx="11" ry="6" fill="#ffffff" opacity="0.42" transform="rotate(-18 -9 -14)" />
                <ellipse cx="-10" cy="-2" rx="3.2" ry="4.4" fill="#451a03" />
                <ellipse cx="10" cy="-2" rx="3.2" ry="4.4" fill="#451a03" />
                <circle cx="-11" cy="-3.8" r="1.3" fill="#ffffff" />
                <circle cx="9" cy="-3.8" r="1.3" fill="#ffffff" />
                <ellipse cx="-16.5" cy="4.5" rx="4.2" ry="2.4" fill="#fb7185" opacity="0.6" />
                <ellipse cx="16.5" cy="4.5" rx="4.2" ry="2.4" fill="#fb7185" opacity="0.6" />
                <path d="M-6,5.5 Q0,11.5 6,5.5" fill="none" stroke="#78350f" stroke-width="2.2" stroke-linecap="round" />
            </g>
        </g>

        <g id="dgCelestialMoon<?= $sfx ?>" class="dg-moon-group" transform="translate(226, 76)" style="opacity: <?= $dg_sky_init === 'night' ? '1' : '0' ?>;">
            <g class="dg-moon-float">
                <circle cx="0" cy="0" r="56" fill="url(#dgMoonHaloGrad<?= $sfx ?>)" />
                <path d="M12,-28 A30,30 0 1,0 28,16 A23,23 0 1,1 12,-28 Z" fill="url(#dgMoonBodyGrad<?= $sfx ?>)" stroke="#f59e0b" stroke-width="1.2" />
                <path d="M-12,-4 Q-9,-7.5 -6,-4" fill="none" stroke="#78350f" stroke-width="2" stroke-linecap="round" />
                <circle cx="-13" cy="2" r="2.6" fill="#fb7185" opacity="0.45" />
                <path d="M-8,4 Q-4,7.5 0,4.5" fill="none" stroke="#78350f" stroke-width="1.8" stroke-linecap="round" />
            </g>
        </g>

        <circle cx="235" cy="272" r="126" fill="url(#dgEarthAtmoGrad<?= $sfx ?>)" />
        <g clip-path="url(#dgEarthClip<?= $sfx ?>)">
            <circle cx="235" cy="272" r="118" fill="url(#dgEarthOceanGrad<?= $sfx ?>)" />
            <path d="M155,195 C172,175 198,172 214,185 C224,193 218,210 205,214 C190,219 175,212 162,218 Z" fill="#15803d" opacity="0.88" />
            <path d="M224,172 C246,162 278,168 296,184 C308,195 304,218 286,222 C268,226 254,209 238,205 C225,202 216,184 224,172 Z" fill="#16a34a" opacity="0.84" />
            <path d="M188,220 C208,212 232,216 244,228 C252,236 240,248 222,246 C204,244 180,236 188,220 Z" fill="#22c55e" opacity="0.72" />
            <path d="M242,176 C258,172 274,178 282,188 C272,193 255,190 242,176 Z" fill="#a3e635" opacity="0.45" />
            <ellipse cx="192" cy="186" rx="28" ry="7" fill="#ffffff" opacity="0.65" transform="rotate(-14 192 186)" />
            <ellipse cx="268" cy="182" rx="34" ry="8" fill="#ffffff" opacity="0.58" transform="rotate(10 268 182)" />
            <ellipse cx="228" cy="208" rx="38" ry="6.5" fill="#ffffff" opacity="0.48" transform="rotate(-6 228 208)" />
            <ellipse cx="164" cy="212" rx="22" ry="5" fill="#ffffff" opacity="0.52" transform="rotate(-22 164 212)" />
            <circle cx="235" cy="272" r="117" fill="none" stroke="#bae6fd" stroke-width="3.5" opacity="0.75" />
        </g>
    </svg>
    <?php
    return ob_get_clean();
};

$resolve_berita_img = function ($gambar) {
    if (empty($gambar)) {
        return '';
    }
    $g = ltrim((string) $gambar, '/');
    if (preg_match('#^https?://#i', $g)) {
        return $g;
    }
    if (is_file(FCPATH . $g)) {
        return base_url($g);
    }
    return 'https://siaga.sman4-tsm.sch.id/' . $g;
};

$fmt_berita_tgl = function ($tgl) use ($bulan_map_view) {
    if (empty($tgl)) {
        return '-';
    }
    $ts = strtotime($tgl);
    if (!$ts) {
        return $tgl;
    }
    $bln = $bulan_map_view[(int) date('n', $ts)] ?? date('M', $ts);
    return (int) date('j', $ts) . ' ' . substr($bln, 0, 3) . ' ' . date('Y', $ts);
};
?>

<!-- ============================
     DARK MODE & CORE STYLES
     ============================ -->
<style>
    /* ---- Google Fonts ---- */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dg-bg: #f1f5f9;
        --dg-card: #ffffff;
        --dg-text: #1e293b;
        --dg-muted: #64748b;
        --dg-border: #e2e8f0;
        --dg-primary: #6366f1;
        --dg-success: #22c55e;
        --dg-warning: #f59e0b;
        --dg-danger: #ef4444;
        --dg-info: #06b6d4;
        --dg-header-bg: #1e1b4b;
        --dg-sidebar: #1e1b4b;
        --dg-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
        --dg-shadow-hover: 0 8px 24px rgba(99, 102, 241, .18);
        --dg-radius: 14px;
        --dg-transition: .25s cubic-bezier(.4, 0, .2, 1);
    }

    [data-theme="dark"] {
        --dg-bg: #0f172a;
        --dg-card: #1e293b;
        --dg-text: #f1f5f9;
        --dg-muted: #94a3b8;
        --dg-border: #334155;
        --dg-shadow: 0 1px 3px rgba(0, 0, 0, .4), 0 4px 16px rgba(0, 0, 0, .3);
    }

    .dg-wrap * {
        font-family: 'Inter', sans-serif !important;
    }

    .dg-wrap {
        background: var(--dg-bg);
        color: var(--dg-text);
        min-height: 100vh;
        transition: background var(--dg-transition);
    }

    /* --- Cards --- */
    .dg-card {
        background: var(--dg-card);
        border-radius: var(--dg-radius);
        box-shadow: var(--dg-shadow);
        border: 1px solid var(--dg-border);
        transition: box-shadow var(--dg-transition), transform var(--dg-transition);
    }

    .dg-card:hover {
        box-shadow: var(--dg-shadow-hover);
        transform: translateY(-2px);
    }

    .dg-card-flat {
        background: var(--dg-card);
        border-radius: var(--dg-radius);
        border: 1px solid var(--dg-border);
    }

    /* Unified Card Header & Icon Alignment across all blocks */
    .dg-card > .card-header {
        padding: 14px 16px 12px !important;
        border-bottom: 1px solid var(--dg-border) !important;
        gap: 10px;
    }

    .dg-card > .card-header h6 {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        line-height: 1.3;
    }

    .dg-card > .card-header h6 > i.bi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(99, 102, 241, 0.12);
        font-size: 0.95rem;
        line-height: 1;
        margin-right: 0 !important;
        flex-shrink: 0;
    }

    .dg-card > .card-header h6 > i.bi.text-info {
        background: rgba(6, 182, 212, 0.13);
    }

    .dg-card > .card-header h6 > i.bi.text-warning {
        background: rgba(245, 158, 11, 0.14);
    }

    .dg-card > .card-header h6 > i.bi.text-success {
        background: rgba(16, 185, 129, 0.13);
    }

    .dg-card > .card-header h6 > i.bi.text-danger {
        background: rgba(239, 68, 68, 0.12);
    }

    .dg-section-title {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .dg-section-title > i.bi {
        margin-right: 0 !important;
        line-height: 1;
    }

    /* --- Stat Cards --- */
    .dg-stat {
        position: relative;
        overflow: hidden;
    }

    .dg-stat .dg-stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .dg-stat .dg-stat-glow {
        position: absolute;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        top: -20px;
        right: -20px;
        opacity: .08;
    }

    /* --- Section Header --- */
    .dg-section-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .dg-section-header .dg-badge-pill {
        font-size: .65rem;
        background: var(--dg-primary);
        color: #fff;
        border-radius: 50px;
        padding: 2px 8px;
        font-weight: 700;
    }

    .dg-section-title {
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--dg-muted);
    }

    /* --- Action buttons table --- */
    .action-group {
        display: flex;
        gap: 4px;
        justify-content: center;
        flex-wrap: nowrap;
    }

    .btn-action-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: .9rem;
        transition: .2s;
        border: none;
        text-decoration: none;
    }

    .btn-action-sm:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
        color: #fff;
    }

    /* --- Badge NEW --- */
    .badge-new {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ef4444;
        color: white;
        font-size: .55rem;
        padding: 2px 5px;
        border-radius: 50px;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 0 0 10px rgba(239, 68, 68, .4);
        border: 2px solid white;
    }

    /* --- Dark Mode Toggle --- */
    #dg-darkmode-btn {
        position: fixed;
        bottom: 80px;
        right: 18px;
        z-index: 9999;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        background: var(--dg-primary);
        color: #fff;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(99, 102, 241, .4);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--dg-transition);
    }

    #dg-darkmode-btn:hover {
        transform: scale(1.12);
    }

    /* --- Mobile Bottom Nav compatibility --- */
    @media(max-width:767px) {
        .dg-wrap {
            padding-bottom: 80px;
        }
    }

    /* --- Table in dark mode --- */
    [data-theme="dark"] .table {
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .table-light th {
        background: #1e293b !important;
        color: var(--dg-muted) !important;
    }

    [data-theme="dark"] .card {
        background: var(--dg-card) !important;
        border-color: var(--dg-border) !important;
    }

    [data-theme="dark"] .modal-content {
        background: var(--dg-card) !important;
    }

    [data-theme="dark"] .form-control {
        background: #1e293b !important;
        color: var(--dg-text) !important;
        border-color: var(--dg-border) !important;
    }

    [data-theme="dark"] .list-group-item {
        background: var(--dg-card) !important;
        border-color: var(--dg-border) !important;
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .dropdown-menu {
        background: #1e293b !important;
        border-color: var(--dg-border) !important;
    }

    [data-theme="dark"] .dropdown-item {
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .dropdown-item:hover {
        background: #334155 !important;
    }

    [data-theme="dark"] .text-dark {
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .text-muted {
        color: var(--dg-muted) !important;
    }

    [data-theme="dark"] .bg-light {
        background: #1e293b !important;
    }

    [data-theme="dark"] .bg-white,
    [data-theme="dark"] .card-header.bg-white {
        background: var(--dg-card) !important;
    }

    [data-theme="dark"] .table-hover>tbody>tr:hover>* {
        background: rgba(255, 255, 255, .03) !important;
    }

    /* --- Timeline --- */
    .dg-timeline {
        list-style: none;
        padding: 0;
        margin: 0;
        position: relative;
    }

    .dg-timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--dg-border);
    }

    .dg-timeline-item {
        position: relative;
        padding: 0 0 16px 50px;
    }

    .dg-timeline-dot {
        position: absolute;
        left: 12px;
        top: 4px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .6rem;
        color: #fff;
        font-weight: 700;
        border: 2px solid var(--dg-card);
    }

    /* --- Kehadiran progress --- */
    .dg-hadir-bar {
        height: 6px;
        border-radius: 50px;
        background: var(--dg-border);
        overflow: hidden;
    }

    .dg-hadir-bar-fill {
        height: 100%;
        border-radius: 50px;
        transition: width .8s ease;
    }

    /* --- Kuis card --- */
    .dg-kuis-card {
        border-left: 4px solid var(--dg-warning);
        background: var(--dg-card);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }

    /* --- Pengumuman --- */
    .dg-pengumuman-item {
        border-left: 3px solid var(--dg-primary);
        padding: 10px 14px;
        background: var(--dg-card);
        border-radius: 0 10px 10px 0;
        margin-bottom: 8px;
    }

    /* --- Inbox --- */
    .dg-inbox-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--dg-border);
    }

    .dg-inbox-item:last-child {
        border-bottom: none;
    }

    /* --- Gradient header mobile --- */
    .dg-mobile-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
    }

    /* --- Chart container --- */
    .dg-chart-wrap {
        position: relative;
        height: 200px;
    }

    /* --- Animations --- */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dg-animate {
        animation: fadeInUp .4s ease both;
    }

    .dg-animate-1 {
        animation-delay: .05s;
    }

    .dg-animate-2 {
        animation-delay: .1s;
    }

    .dg-animate-3 {
        animation-delay: .15s;
    }

    .dg-animate-4 {
        animation-delay: .2s;
    }

    .dg-animate-5 {
        animation-delay: .25s;
    }

    /* --- Scrollable table fix --- */
    .dg-table-scroll {
        max-height: 320px;
        overflow-y: auto;
    }

    .dg-table-scroll thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: var(--dg-card);
    }

    /* --- Quick Search Dropdown Floating Fix --- */
    .dg-search-card-wrapper {
        position: relative !important;
        z-index: 100 !important;
    }

    #quickSearchResults,
    #quickSearchResultsMobile {
        background: #ffffff !important;
        border: 1px solid var(--dg-border, #e2e8f0) !important;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2) !important;
    }

    [data-theme="dark"] #quickSearchResults,
    [data-theme="dark"] #quickSearchResultsMobile {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    .quick-search-item {
        transition: background 0.15s ease;
    }

    .quick-search-item:hover,
    .quick-search-item:active {
        background: rgba(99, 102, 241, 0.08) !important;
    }

    /* --- Dynamic Realtime Greeting & Celestial Horizon Hero --- */
    .dg-hero-welcome {
        position: relative;
        background: var(--dg-card);
        border: 1px solid var(--dg-border);
        border-radius: 22px;
        padding: 28px 34px;
        margin-bottom: 1.25rem;
        overflow: hidden;
        box-shadow: 0 2px 14px rgba(15, 23, 42, 0.05);
        min-height: 218px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background var(--dg-transition), border-color var(--dg-transition);
    }

    .dg-hero-sky-bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        transition: background 0.8s ease;
        z-index: 0;
    }

    .dg-hero-welcome[data-sky="morning"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 88% 34%, rgba(253, 224, 71, 0.34) 0%, rgba(251, 146, 60, 0.16) 28%, transparent 56%),
            radial-gradient(circle at 92% 96%, rgba(125, 211, 252, 0.35) 0%, transparent 48%);
    }

    .dg-hero-welcome[data-sky="noon"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 87% 28%, rgba(251, 146, 60, 0.22) 0%, rgba(253, 224, 71, 0.16) 22%, transparent 48%),
            radial-gradient(circle at 90% 95%, rgba(186, 230, 253, 0.55) 0%, rgba(224, 242, 254, 0.25) 36%, transparent 58%);
    }

    .dg-hero-welcome[data-sky="afternoon"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 88% 42%, rgba(249, 115, 22, 0.28) 0%, rgba(251, 113, 133, 0.16) 28%, transparent 55%),
            radial-gradient(circle at 92% 96%, rgba(253, 186, 116, 0.36) 0%, transparent 50%);
    }

    .dg-hero-welcome[data-sky="night"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 88% 30%, rgba(99, 102, 241, 0.26) 0%, rgba(30, 27, 75, 0.14) 36%, transparent 62%),
            radial-gradient(circle at 92% 96%, rgba(56, 189, 248, 0.20) 0%, transparent 48%);
    }

    [data-theme="dark"] .dg-hero-welcome[data-sky="night"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 88% 30%, rgba(129, 140, 248, 0.30) 0%, rgba(15, 23, 42, 0.20) 38%, transparent 64%),
            radial-gradient(circle at 92% 96%, rgba(56, 189, 248, 0.22) 0%, transparent 50%);
    }

    .dg-hero-left {
        position: relative;
        z-index: 3;
        max-width: 54%;
    }

    @media (max-width: 1199px) {
        .dg-hero-left {
            max-width: 58%;
        }
    }

    .dg-hero-eyebrow {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--dg-muted);
        margin-bottom: 6px;
    }

    .dg-hero-title {
        font-size: 1.85rem;
        font-weight: 800;
        color: var(--dg-text);
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .dg-hero-subtitle {
        font-size: 0.92rem;
        color: var(--dg-muted);
        margin-bottom: 14px;
    }

    .dg-hero-datetime {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.86rem;
        font-weight: 500;
        color: var(--dg-muted);
        margin-bottom: 14px;
    }

    .dg-hero-clock {
        font-variant-numeric: tabular-nums;
        font-weight: 600;
        color: var(--dg-text);
        letter-spacing: 0.02em;
    }

    .dg-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 10px;
        border: 1px solid var(--dg-border);
        background: var(--dg-card);
        color: var(--dg-text);
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .dg-hero-celestial {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 310px;
        height: 218px;
        pointer-events: none;
        z-index: 1;
        overflow: hidden;
    }

    /* Animated Teacher Avatar & Dynamic Speech Bubble beside Sun/Moon */
    .dg-avatar-stage {
        position: absolute;
        right: 212px;
        bottom: -2px;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        user-select: none;
    }

    .dg-avatar-bubble {
        position: relative;
        background: var(--dg-card);
        color: var(--dg-text);
        border: 1px solid rgba(99, 102, 241, 0.25);
        border-radius: 14px;
        padding: 6px 12px;
        font-size: 0.74rem;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        margin-bottom: 4px;
        transition: transform 0.2s ease, opacity 0.2s ease;
        animation: dgBubbleFloat 4s ease-in-out infinite;
    }

    .dg-avatar-bubble::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        transform: translateX(-50%) rotate(45deg);
        width: 10px;
        height: 10px;
        background: var(--dg-card);
        border-right: 1px solid rgba(99, 102, 241, 0.25);
        border-bottom: 1px solid rgba(99, 102, 241, 0.25);
    }

    .dg-avatar-stage:hover .dg-avatar-bubble {
        transform: translateY(-3px) scale(1.03);
    }

    .dg-avatar-svg {
        width: 122px;
        height: 132px;
        display: block;
        filter: drop-shadow(0 6px 12px rgba(15, 23, 42, 0.14));
        animation: dgAvatarBob 3.6s ease-in-out infinite;
    }

    .dg-av-wave-arm {
        transform-origin: 104px 104px;
        animation: dgAvatarWave 2.8s ease-in-out infinite;
    }

    .dg-av-head {
        transform-origin: 75px 76px;
        animation: dgAvatarHeadTilt 5s ease-in-out infinite;
    }

    .dg-av-eyes {
        transform-origin: 75px 52px;
        animation: dgAvatarBlink 4.8s ease-in-out infinite;
    }

    @keyframes dgAvatarBob {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-4px); }
    }

    @keyframes dgBubbleFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-3px); }
    }

    @keyframes dgAvatarWave {
        0%, 55%, 100% { transform: rotate(0deg); }
        63% { transform: rotate(-18deg); }
        71% { transform: rotate(10deg); }
        79% { transform: rotate(-16deg); }
        87% { transform: rotate(6deg); }
    }

    @keyframes dgAvatarHeadTilt {
        0%, 100% { transform: rotate(0deg); }
        30% { transform: rotate(-2.5deg); }
        70% { transform: rotate(2.5deg); }
    }

    @keyframes dgAvatarBlink {
        0%, 92%, 100% { transform: scaleY(1); }
        96% { transform: scaleY(0.12); }
    }

    @media (max-width: 1099px) {
        .dg-avatar-stage {
            right: 175px;
        }
        .dg-avatar-bubble {
            font-size: 0.68rem;
            padding: 5px 10px;
        }
        .dg-avatar-svg {
            width: 104px;
            height: 112px;
        }
    }

    @media (max-width: 920px) {
        .dg-avatar-stage {
            display: none;
        }
    }

    /* --- Mobile Realtime Hero Card with Avatar + Sun/Moon + Earth --- */
    .dg-mobile-hero-wrap {
        padding: 12px 12px 0;
    }

    .dg-mobile-hero-card {
        position: relative;
        background: var(--dg-card);
        border: 1px solid var(--dg-border);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        margin-bottom: 12px;
    }

    .dg-mobile-hero-card .dg-hero-sky-bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        transition: background 0.8s ease;
    }

    .dg-mobile-hero-card[data-sky="morning"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 86% 68%, rgba(253, 224, 71, 0.36) 0%, rgba(251, 146, 60, 0.16) 34%, transparent 64%),
            radial-gradient(circle at 90% 100%, rgba(125, 211, 252, 0.36) 0%, transparent 54%);
    }

    .dg-mobile-hero-card[data-sky="noon"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 85% 62%, rgba(251, 146, 60, 0.22) 0%, rgba(253, 224, 71, 0.16) 28%, transparent 56%),
            radial-gradient(circle at 88% 100%, rgba(186, 230, 253, 0.52) 0%, transparent 58%);
    }

    .dg-mobile-hero-card[data-sky="afternoon"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 86% 70%, rgba(249, 115, 22, 0.30) 0%, rgba(251, 113, 133, 0.16) 32%, transparent 62%),
            radial-gradient(circle at 90% 100%, rgba(253, 186, 116, 0.38) 0%, transparent 56%);
    }

    .dg-mobile-hero-card[data-sky="night"] .dg-hero-sky-bg {
        background:
            radial-gradient(circle at 86% 66%, rgba(99, 102, 241, 0.28) 0%, rgba(30, 27, 75, 0.14) 38%, transparent 66%),
            radial-gradient(circle at 90% 100%, rgba(56, 189, 248, 0.22) 0%, transparent 54%);
    }

    .dg-mobile-hero-top {
        position: relative;
        z-index: 2;
        padding: 16px 16px 8px;
    }

    .dg-mobile-scene-row {
        position: relative;
        z-index: 2;
        height: 146px;
        margin-top: 2px;
        overflow: hidden;
    }

    .dg-mobile-avatar-stage {
        position: absolute;
        left: 12px;
        bottom: -2px;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        cursor: pointer;
        user-select: none;
        max-width: 56%;
    }

    .dg-mobile-avatar-bubble {
        position: relative;
        background: var(--dg-card);
        color: var(--dg-text);
        border: 1px solid rgba(99, 102, 241, 0.25);
        border-radius: 12px;
        padding: 5px 10px;
        font-size: 0.7rem;
        font-weight: 600;
        line-height: 1.25;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        margin-bottom: 3px;
        animation: dgBubbleFloat 4s ease-in-out infinite;
    }

    .dg-mobile-avatar-bubble::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 34px;
        transform: rotate(45deg);
        width: 8px;
        height: 8px;
        background: var(--dg-card);
        border-right: 1px solid rgba(99, 102, 241, 0.25);
        border-bottom: 1px solid rgba(99, 102, 241, 0.25);
    }

    .dg-mobile-avatar-svg {
        width: 96px;
        height: 104px;
        display: block;
        filter: drop-shadow(0 5px 10px rgba(15, 23, 42, 0.14));
        animation: dgAvatarBob 3.6s ease-in-out infinite;
    }

    .dg-mobile-celestial {
        position: absolute;
        right: -8px;
        bottom: 0;
        width: 225px;
        height: 152px;
        pointer-events: none;
        z-index: 1;
    }

    .dg-celestial-svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .dg-sun-group,
    .dg-moon-group {
        transition: transform 0.8s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.5s ease;
    }

    .dg-sun-float {
        animation: dgCelestialFloat 4.2s ease-in-out infinite;
    }

    .dg-sun-rays {
        transform-box: fill-box;
        transform-origin: center;
        animation: dgSunRaysSpin 28s linear infinite;
    }

    .dg-moon-float {
        animation: dgCelestialFloat 4.8s ease-in-out infinite;
    }

    .dg-star-twinkle {
        animation: dgStarTwinkle 2.6s ease-in-out infinite;
    }

    .dg-star-twinkle.s2 { animation-delay: 0.8s; }
    .dg-star-twinkle.s3 { animation-delay: 1.5s; }
    .dg-star-twinkle.s4 { animation-delay: 0.4s; }

    @keyframes dgCelestialFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
    }

    @keyframes dgSunRaysSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes dgStarTwinkle {
        0%, 100% { opacity: 0.35; transform: scale(0.9); }
        50% { opacity: 1; transform: scale(1.15); }
    }

    .dg-mobile-realtime-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 500;
        margin-bottom: 10px;
        backdrop-filter: blur(6px);
    }

    /* --- Prominent Quick Search Siswa Box (Desktop) --- */
    .dg-quick-search-box {
        background: linear-gradient(135deg, #eef2ff 0%, #ffffff 55%, #eff6ff 100%);
        border: 1.5px solid rgba(79, 70, 229, 0.28) !important;
        border-left: 5px solid #4f46e5 !important;
        border-radius: 18px !important;
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.08) !important;
        overflow: visible !important;
    }

    [data-theme="dark"] .dg-quick-search-box {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.18) 0%, #1e293b 55%, rgba(37, 99, 235, 0.15) 100%);
        border-color: rgba(129, 140, 248, 0.35) !important;
        border-left-color: #6366f1 !important;
    }

    .dg-qs-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #4f46e5, #2563eb);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .dg-qs-input-shell {
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 2px solid #c7d2fe;
        border-radius: 14px;
        padding: 4px 6px 4px 16px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .dg-qs-input-shell:focus-within {
        border-color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
    }

    [data-theme="dark"] .dg-qs-input-shell {
        background: #0f172a;
        border-color: #4338ca;
    }

    .dg-qs-kbd {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px 7px;
        font-size: 0.72rem;
        font-weight: 700;
        border-radius: 6px;
        background: rgba(79, 70, 229, 0.08);
        color: #4f46e5;
        border: 1px solid rgba(79, 70, 229, 0.22);
    }

    [data-theme="dark"] .dg-qs-kbd {
        background: rgba(129, 140, 248, 0.18);
        color: #c7d2fe;
        border-color: rgba(129, 140, 248, 0.3);
    }

    .dg-qs-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    /* --- Berita Website Resmi Sekolah --- */
    .dg-news-featured {
        border: 1px solid var(--dg-border);
        border-radius: 14px;
        overflow: hidden;
        background: var(--dg-bg);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .dg-news-featured:hover {
        transform: translateY(-2px);
        border-color: rgba(79, 70, 229, 0.35);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    .dg-news-featured-cover {
        position: relative;
        width: 100%;
        height: 165px;
        background: linear-gradient(135deg, #1e1b4b, #4338ca);
        overflow: hidden;
    }

    .dg-news-featured-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .dg-news-featured:hover .dg-news-featured-cover img {
        transform: scale(1.04);
    }

    .dg-news-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.18s ease, transform 0.18s ease;
        border: 1px solid transparent;
    }

    .dg-news-item:hover {
        background: rgba(99, 102, 241, 0.06);
        border-color: rgba(99, 102, 241, 0.18);
    }

    .dg-news-thumb {
        width: 78px;
        height: 58px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        background: linear-gradient(135deg, #312e81, #4f46e5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.75);
    }

    .dg-news-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .dg-line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .dg-article-body {
        line-height: 1.82;
        font-size: 0.96rem;
        color: var(--dg-text);
    }

    .dg-article-body p {
        margin-bottom: 1rem;
    }

    .dg-article-body img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 1rem 0;
    }

    .dg-article-body blockquote {
        border-left: 4px solid #f59e0b;
        padding: 0.5rem 1rem;
        margin: 1rem 0;
        background: var(--dg-bg);
        border-radius: 0 8px 8px 0;
    }

    /* --- Modern Leaderboard Cards (Prestasi & Pelanggaran) --- */
    .dg-lb-card {
        overflow: hidden;
    }

    .dg-lb-header {
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-bottom: 1px solid var(--dg-border);
    }

    .dg-lb-header.lb-reward {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12) 0%, rgba(245, 158, 11, 0.09) 100%);
    }

    .dg-lb-header.lb-violation {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12) 0%, rgba(249, 115, 22, 0.08) 100%);
    }

    .dg-lb-header-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        color: #ffffff;
        flex-shrink: 0;
    }

    .dg-lb-header-icon.lb-reward {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.28);
    }

    .dg-lb-header-icon.lb-violation {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        box-shadow: 0 3px 10px rgba(239, 68, 68, 0.28);
    }

    .dg-lb-list {
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .dg-lb-row {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 7px 9px;
        border-radius: 11px;
        text-decoration: none;
        color: var(--dg-text);
        border: 1px solid transparent;
        transition: background 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
    }

    .dg-lb-row:hover {
        background: rgba(99, 102, 241, 0.05);
        border-color: var(--dg-border);
        transform: translateX(2px);
        color: var(--dg-text);
    }

    .dg-lb-row.is-top3-reward {
        background: rgba(16, 185, 129, 0.045);
    }

    .dg-lb-row.is-top3-violation {
        background: rgba(239, 68, 68, 0.045);
    }

    .dg-lb-rank {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 800;
        flex-shrink: 0;
        background: var(--dg-bg);
        color: var(--dg-muted);
    }

    .dg-lb-rank.rank-gold {
        background: linear-gradient(135deg, #fbbf24, #d97706);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(217, 119, 6, 0.35);
    }

    .dg-lb-rank.rank-silver {
        background: linear-gradient(135deg, #94a3b8, #64748b);
        color: #ffffff;
    }

    .dg-lb-rank.rank-bronze {
        background: linear-gradient(135deg, #fb923c, #c2410c);
        color: #ffffff;
    }

    .dg-lb-rank.rank-crit-1 {
        background: linear-gradient(135deg, #ef4444, #b91c1c);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.32);
    }

    .dg-lb-rank.rank-crit-2 {
        background: linear-gradient(135deg, #f97316, #c2410c);
        color: #ffffff;
    }

    .dg-lb-rank.rank-crit-3 {
        background: linear-gradient(135deg, #f59e0b, #b45309);
        color: #ffffff;
    }

    .dg-lb-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid var(--dg-card);
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.12);
    }

    .dg-lb-avatar-init {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .dg-lb-info {
        min-width: 0;
        flex: 1 1 auto;
    }

    .dg-lb-name {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--dg-text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.25;
    }

    .dg-lb-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 3px;
    }

    .dg-lb-kelas {
        font-size: 0.67rem;
        font-weight: 600;
        color: var(--dg-muted);
        white-space: nowrap;
    }

    .dg-lb-bar {
        flex: 1;
        height: 4px;
        border-radius: 999px;
        background: var(--dg-border);
        overflow: hidden;
        min-width: 28px;
    }

    .dg-lb-bar-fill {
        height: 100%;
        border-radius: 999px;
    }

    .dg-lb-pts {
        flex-shrink: 0;
        padding: 3px 8px;
        border-radius: 8px;
        font-size: 0.71rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .dg-lb-pts.pts-reward {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.24);
    }

    .dg-lb-pts.pts-violation {
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.24);
    }

    [data-theme="dark"] .dg-lb-pts.pts-reward {
        color: #34d399;
    }

    [data-theme="dark"] .dg-lb-pts.pts-violation {
        color: #f87171;
    }

    .dg-lb-footer {
        padding: 8px 12px 12px;
    }
</style>

<!-- ================================================
     DARK MODE TOGGLE BUTTON (Floating)
     ================================================ -->
<button id="dg-darkmode-btn" title="Toggle Dark Mode">
    <i class="bi bi-moon-fill" id="dg-darkmode-icon"></i>
</button>

<!-- ================================================
     MOBILE LAYOUT
     ================================================ -->
<div class="dg-wrap d-block d-md-none" id="dg-mobile-root">
    <!-- Dynamic Realtime Mobile Hero Header -->
    <div class="dg-mobile-hero-wrap">
        <div class="dg-mobile-hero-card dg-animate" id="dgHeroWelcomeMobile" data-sky="<?= htmlspecialchars($dg_sky_init) ?>">
            <div class="dg-hero-sky-bg"></div>

            <div class="dg-mobile-hero-top">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="position-relative flex-shrink-0">
                        <img src="<?= base_url('assets/foto_guru/' . $guru_foto_display) ?>"
                            class="rounded-circle border border-2 border-white shadow-sm"
                            style="width: 48px; height: 48px; object-fit: cover; background: #fff;"
                            onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($this->session->userdata('nama') ?? $this->session->userdata('username')) ?>&background=6366f1&color=fff';">
                        <span class="position-absolute bg-success rounded-circle border border-2 border-white"
                            style="width: 12px; height: 12px; bottom: 0; right: 0;"></span>
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-uppercase fw-bold text-muted" style="font-size: 0.62rem; letter-spacing: 0.09em;">
                            SELAMAT DATANG DI DASHBOARD
                        </div>
                        <h5 class="fw-bold mb-0 text-truncate" style="font-size: 1.15rem; color: var(--dg-text);">
                            <span id="dgGreetingMobile"><?= htmlspecialchars($dg_salam_init) ?></span>, <?= htmlspecialchars($dg_nama_depan) ?>
                        </h5>
                        <div class="text-muted text-truncate" style="font-size: 0.74rem;"><?= htmlspecialchars($informasi_guru) ?></div>
                    </div>
                </div>

                <!-- Realtime Date, Clock & Phase -->
                <div class="d-flex align-items-center flex-wrap gap-2 mb-2" style="font-size: 0.76rem; color: var(--dg-muted);">
                    <span id="dgLiveDateMobile"><?= htmlspecialchars($dg_tgl_init) ?></span>
                    <span id="dgLiveClockMobile" class="fw-bold" style="color: var(--dg-text); font-variant-numeric: tabular-nums;"><?= htmlspecialchars($dg_clock_init) ?></span>
                    <span id="dgPhaseBadgeMobile" class="badge rounded-pill bg-warning bg-opacity-10 text-warning-emphasis fw-semibold" style="font-size: 0.66rem;">
                        <?= $dg_sky_init === 'night' ? '🌙 Malam Hari' : ($dg_sky_init === 'afternoon' ? '🌇 Menjelang Sore' : ($dg_sky_init === 'morning' ? '🌅 Pagi Cerah' : '☀️ Siang Hari')) ?>
                    </span>
                </div>

                <!-- Period & Role Pills -->
                <div class="d-flex flex-wrap gap-2">
                    <span class="dg-hero-pill" style="padding: 4px 10px; font-size: 0.72rem; border-radius: 8px;">
                        <i class="bi bi-calendar3 text-muted"></i>
                        <span><?= htmlspecialchars($dg_ta_label . ' / ' . $dg_semester_label) ?></span>
                    </span>
                    <?php if ($is_walikelas): ?>
                        <span class="dg-hero-pill" style="padding: 4px 10px; font-size: 0.72rem; border-radius: 8px; border-color: rgba(34,197,94,0.35); color: #15803d;">
                            <i class="bi bi-person-badge-fill text-success"></i>
                            <span>Wali Kelas</span>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Interactive Animated Avatar + Speech Bubble + Sun/Moon & Earth -->
            <div class="dg-mobile-scene-row">
                <div class="dg-mobile-avatar-stage" id="dgAvatarStageMobile"
                    title="<?= htmlspecialchars($dg_avatar_tooltip) ?>"
                    onclick="cycleDgAvatarBubble()">
                    <div class="dg-mobile-avatar-bubble" id="dgAvatarBubbleMobile"><?= htmlspecialchars($dg_bubble_init) ?></div>
                    <?= $render_teacher_avatar_svg('M') ?>
                </div>

                <div class="dg-mobile-celestial" aria-hidden="true">
                    <?= $render_celestial_svg('M') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-3">

        <!-- Mobile Check-in / Check-out Ruangan (Scan QR) -->
        <div class="dg-card border-0 p-3 mb-3 dg-animate shadow-sm"
            style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border-left: 4px solid #059669 !important; border-radius: 16px;">
            <div class="d-flex align-items-center gap-2.5 mb-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white flex-shrink-0"
                    style="width: 38px; height: 38px; background: linear-gradient(135deg, #059669, #0d9488); font-size: 1.1rem;">
                    <i class="bi bi-qr-code-scan"></i>
                </span>
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">Check-in / Check-out Ruangan</div>
                    <div class="text-muted" id="dgCheckinStatusTextMobile" style="font-size: 0.76rem;">Memeriksa status ruangan...</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold flex-grow-1" onclick="openGuruQrCheckin()">
                    <i class="bi bi-qr-code-scan me-1"></i> Scan QR Check-in
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold d-none" id="dgBtnCheckoutMobile" onclick="guruCheckoutRoom()">
                    <i class="bi bi-box-arrow-right me-1"></i> Checkout
                </button>
            </div>
        </div>

        <!-- Notif Ulang Tahun Guru & Siswa -->
        <?php if ($ada_ultah): ?>
            <div class="dg-card border-0 p-3 mb-3 dg-animate shadow-sm"
                style="background:linear-gradient(135deg,#fdf2f8,#fce7f3);border-left:4px solid #ec4899 !important; border-radius: 16px;">
                <div class="d-flex align-items-start gap-3">
                    <span style="font-size:2rem; line-height: 1;">🎂</span>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1.5">
                            <span class="fw-bold" style="color:#be185d; font-size: 0.9rem;">Ulang Tahun Hari Ini! 🎉</span>
                            <span class="badge rounded-pill"
                                style="background:#fce7f3; color:#be185d; font-size:0.65rem;">Keluarga SMAN 4</span>
                        </div>
                        <div class="d-flex flex-wrap gap-1.5 align-items-center mb-2.5">
                            <?php if (!empty($guru_ultah_hari_ini)): ?>
                                <?php foreach ($guru_ultah_hari_ini as $gu): ?>
                                    <span
                                        class="badge bg-white text-dark border border-warning-subtle rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1">
                                        <span>👨‍🏫</span> <?= htmlspecialchars($gu->guru_namalengkap) ?> <span
                                            class="text-warning-emphasis">(Guru)</span>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php
                            $list_siswa_ultah_m = !empty($siswa_ultah_hari_ini) ? $siswa_ultah_hari_ini : $siswa_ultah_kelas_guru;
                            foreach ($list_siswa_ultah_m as $su):
                                $is_my_class = in_array($su->nim, $my_class_nims);
                                ?>
                                <a href="<?= base_url('siswa/detail/' . $su->nim) ?>" class="text-decoration-none">
                                    <span
                                        class="badge bg-white text-dark <?= $is_my_class ? 'border border-danger border-opacity-50' : 'border border-primary-subtle' ?> rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1">
                                        <span>🎓</span> <span
                                            style="color: <?= $is_my_class ? '#be185d' : 'inherit' ?>;"><?= htmlspecialchars($su->nama) ?></span>
                                        <span
                                            class="badge <?= $is_my_class ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' ?> rounded-pill"
                                            style="font-size: 0.65rem;">
                                            <?= htmlspecialchars($su->rombel_nama ?? '') ?>        <?= $is_my_class ? ' • Kelas Anda ⭐' : '' ?>
                                        </span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <!-- Action Buttons Mobile -->
                        <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color: rgba(236,72,153,0.2) !important;">
                            <button type="button" class="btn btn-sm btn-light border shadow-sm fw-bold rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1.5 btn-copy-ultah-action" onclick="copyUcapanUltah()" style="color: #be185d; border-color: #fbcfe8; background: #fff; font-size: 0.78rem;">
                                <i class="bi bi-clipboard-check-fill" style="color: #be185d;"></i>
                                <span>Salin Ucapan</span>
                            </button>
                            <button type="button" class="btn btn-sm text-white fw-bold rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1.5" onclick="openModalUcapanUltah()" style="background: #25D366; border: none; font-size: 0.78rem;">
                                <i class="bi bi-whatsapp"></i>
                                <span>Kirim / Pratinjau</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Pencarian Cepat Siswa -->
        <div class="dg-card border-0 mb-3 dg-animate dg-animate-1 dg-search-card-wrapper"
            style="border-left:5px solid #ef4444 !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:40px;height:40px;flex-shrink:0;">
                        <i class="bi bi-search"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="font-size:.9rem;">Pencarian Cepat Siswa</h6>
                        <div class="text-muted" style="font-size:.75rem;">Reward, Kasus, Izin</div>
                    </div>
                </div>
                <div class="position-relative" style="z-index: 101;">
                    <input type="text" id="quickSearchStudentMobile" class="form-control border-0 shadow-none"
                        style="background:var(--dg-bg);border-radius:8px;padding-right:40px;height:42px;"
                        placeholder="Ketik nama/NIS..." autocomplete="off">
                    <button type="button" id="btnClearSearchMobile"
                        class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y"
                        style="display:none;z-index:10;"><i class="bi bi-x-lg"></i></button>
                    <div id="quickSearchResultsMobile" class="list-group position-absolute w-100 shadow-lg border"
                        style="z-index: 1050; display:none; max-height:280px; overflow-y:auto; top:100%; border-radius:12px; margin-top:4px; -webkit-overflow-scrolling: touch;">
                    </div>
                </div>
                <div id="quickActionsContainerMobile" class="mt-3 pt-3 border-top" style="display:none;">
                    <div class="d-flex align-items-center mb-2">
                        <img id="qa-student-photo-mobile" src="" class="rounded-circle me-2 border"
                            style="width:40px;height:40px;object-fit:cover;">
                        <div>
                            <div id="qa-student-name-mobile" class="fw-bold" style="font-size:.9rem;"></div>
                            <small id="qa-student-kelas-mobile" class="text-muted"></small>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a id="qa-btn-reward-mobile" href="javascript:void(0)"
                            class="btn btn-sm btn-success rounded-pill px-3"><i class="bi bi-trophy me-1"></i>Reward</a>
                        <a id="qa-btn-pelanggaran-mobile" href="javascript:void(0)"
                            class="btn btn-sm btn-danger rounded-pill px-3"><i
                                class="bi bi-exclamation-triangle me-1"></i>Kasus</a>
                        <a id="qa-btn-surat-input-mobile" href="javascript:void(0)"
                            class="btn btn-sm btn-warning rounded-pill px-3 text-dark"><i
                                class="bi bi-pencil-square me-1"></i>Izin</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- PPP Kedisiplinan -->
        <div class="dg-card border-0 mb-3 dg-animate dg-animate-2"
            style="background:linear-gradient(135deg,#1e1b4b,#312e81);color:#fff;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:66px;height:66px;background:conic-gradient(#f59e0b <?= $ppp_score ?? 0 ?>%,rgba(255,255,255,.1) 0);position:relative;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:52px;height:52px;background:#312e81;">
                                <span class="fw-bold text-white"
                                    style="font-size:.95rem;"><?= $ppp_score ?? 0 ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:.6rem;font-weight:700;letter-spacing:1px;color:rgba(255,255,255,.5);">
                            KEDISIPLINAN INPUT PPP</div>
                        <h5 class="fw-bold text-warning mb-0" style="font-size:1rem;">
                            <?= $ppp_label ?? 'BELUM ADA DATA' ?></h5>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill px-2 py-1"
                        style="background:rgba(255,255,255,.1);font-size:.7rem;"><i
                            class="bi bi-check-circle text-success me-1"></i><?= $ppp_actual ?? 0 ?>/<?= $ppp_target ?? 0 ?>
                        Sesi</span>
                    <span class="badge rounded-pill px-2 py-1"
                        style="background:rgba(255,255,255,.1);font-size:.7rem;"><i
                            class="bi bi-calendar text-warning me-1"></i><?= count($jadwal_guru) ?> Jadwal</span>
                </div>
            </div>
        </div>

        <!-- Kuis Aktif (Mobile) -->
        <?php if (!empty($pending_kuis)): ?>
            <div class="dg-section-header"><span class="dg-section-title"><i class="bi bi-lightning me-1"></i>Kuis Sedang
                    Berjalan</span></div>
            <div class="mb-3 dg-animate dg-animate-4">
                <?php foreach ($pending_kuis as $kq):
                    $pct_kq = $kq->total_siswa > 0 ? round($kq->sudah_kerjakan / $kq->total_siswa * 100) : 0;
                    ?>
                    <div class="dg-kuis-card">
                        <div class="fw-bold mb-1" style="font-size:.85rem;"><?= htmlspecialchars($kq->judul) ?></div>
                        <div class="text-muted mb-1" style="font-size:.72rem;"><?= htmlspecialchars($kq->nama_mapel) ?> —
                            <?= htmlspecialchars($kq->rombel_nama) ?></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div style="font-size:.72rem;color:var(--dg-muted);">
                                <i class="bi bi-people me-1"></i><?= $kq->sudah_kerjakan ?>/<?= $kq->total_siswa ?> mengerjakan
                            </div>
                            <span class="badge rounded-pill"
                                style="background:<?= $pct_kq >= 80 ? '#22c55e' : '#f59e0b' ?>;font-size:.65rem;"><?= $pct_kq ?>%</span>
                        </div>
                        <div class="dg-hadir-bar mt-1">
                            <div class="dg-hadir-bar-fill" style="width:<?= $pct_kq ?>%;background:var(--dg-warning);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Layanan Guru (Grid Icon) -->
        <div class="dg-section-header mt-1"><span class="dg-section-title"><i class="bi bi-grid me-1"></i>Layanan
                Guru</span></div>
        <div class="row g-2 mb-3 dg-animate dg-animate-5">
            <?php
            $menus = [
                ['url' => 'akademik', 'icon' => 'bi-book', 'color' => '#6366f1', 'bg' => 'rgba(99,102,241,.1)', 'label' => 'Mapel'],
                ['url' => 'akademik/semua_materi', 'icon' => 'bi-journal-text', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,.1)', 'label' => 'Materi'],
                ['url' => 'akademik/semua_kuis', 'icon' => 'bi-lightning-fill', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.1)', 'label' => 'Kuis'],
                ['url' => 'nilai', 'icon' => 'bi-pencil-square', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,.1)', 'label' => 'Nilai'],
                ['url' => 'reward', 'icon' => 'bi-star-fill', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,.1)', 'label' => 'Reward'],
                ['url' => 'pelanggaran', 'icon' => 'bi-exclamation-triangle', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.1)', 'label' => 'Funishment'],
                ['url' => 'absensi_ppp', 'icon' => 'bi-sun', 'color' => '#06b6d4', 'bg' => 'rgba(6,182,212,.1)', 'label' => 'PPP'],
                ['url' => 'surat', 'icon' => 'bi-envelope-open', 'color' => '#8b5cf6', 'bg' => 'rgba(139,92,246,.1)', 'label' => 'Izin Siswa'],
            ];
            if ($is_walikelas) {
                $menus[] = ['url' => 'walikelas', 'icon' => 'bi-person-badge', 'color' => '#0ea5e9', 'bg' => 'rgba(14,165,233,.1)', 'label' => 'Wali Kelas'];
            }
            foreach ($menus as $m):
                ?>
                <div class="col-3">
                    <a href="<?= base_url($m['url']) ?>"
                        class="dg-card d-flex flex-column align-items-center justify-content-center text-decoration-none py-3 px-1 h-100"
                        style="gap:6px;">
                        <div class="d-flex align-items-center justify-content-center rounded-4"
                            style="width:44px;height:44px;background:<?= $m['bg'] ?>;">
                            <i class="bi <?= $m['icon'] ?>" style="font-size:1.2rem;color:<?= $m['color'] ?>;"></i>
                        </div>
                        <span
                            style="font-size:.62rem;font-weight:700;color:var(--dg-text);text-align:center;"><?= $m['label'] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Jadwal Mengajar (Mobile) -->
        <div class="dg-section-header"><span class="dg-section-title"><i class="bi bi-calendar3 me-1"></i>Jadwal
                Mengajar</span></div>
        <?php if (!empty($jadwal_guru)): ?>
            <div class="dg-card border-0 mb-3 p-0" style="overflow:hidden;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Jadwal & Kelas</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwal_guru as $j):
                                $is_ppp = (strtolower(trim($j->nama_mapel)) == 'ppp' || strpos(strtolower($j->nama_mapel), 'pembiasaan') !== false);
                                $is_kep = (strtolower(trim($j->nama_mapel)) == 'keputrian');
                                $url_abs = base_url('akademik/proses_absen/' . $j->id);
                                if ($is_ppp)
                                    $url_abs = base_url('absensi_ppp/kelola/' . $j->id);
                                if ($is_kep)
                                    $url_abs = base_url('absensi_keputrian/kelola/' . $j->id);
                                $is_today_m = strtolower($j->hari) == strtolower($hari_ini_str);
                                ?>
                                <tr class="<?= $is_today_m ? 'table-primary' : '' ?>">
                                    <td class="ps-3">
                                        <div class="fw-bold" style="font-size:.9rem;color:var(--dg-primary);">
                                            <?= htmlspecialchars($j->nama_mapel) ?></div>
                                        <div class="fw-bold" style="font-size:.8rem;">Kelas
                                            <?= htmlspecialchars($j->rombel_nama) ?></div>
                                        <div style="font-size:.72rem;color:var(--dg-muted);">
                                            <span
                                                class="badge bg-secondary rounded-pill me-1"><?= htmlspecialchars($j->hari) ?></span>
                                            <i class="bi bi-clock me-1"></i><?= htmlspecialchars($j->jam_mulai) ?>
                                            <?php if ($is_today_m): ?><span class="badge ms-1 rounded-pill"
                                                    style="background:rgba(99,102,241,.15);color:#6366f1;">Hari
                                                    Ini</span><?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary rounded-pill px-3" type="button"
                                                data-bs-toggle="dropdown">
                                                Aksi <i class="bi bi-chevron-down ms-1"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4"
                                                style="font-size:.85rem;">
                                                <li><a class="dropdown-item py-2" href="<?= $url_abs ?>"><i
                                                            class="bi bi-qr-code-scan text-danger me-2"></i>Absen</a></li>
                                                <?php if (!$is_ppp): ?>
                                                    <li><a class="dropdown-item py-2"
                                                            href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"><i
                                                                class="bi bi-star-fill text-warning me-2"></i>Nilai</a></li>
                                                    <li><a class="dropdown-item py-2"
                                                            href="<?= base_url('akademik/materi/' . $j->id) ?>"><i
                                                                class="bi bi-journal-bookmark text-success me-2"></i>Materi</a></li>
                                                    <li><a class="dropdown-item py-2"
                                                            href="<?= base_url('akademik/kuis/' . $j->id) ?>"><i
                                                                class="bi bi-lightning-fill text-warning me-2"></i>Kuis</a></li>
                                                <?php endif; ?>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li><a class="dropdown-item py-2"
                                                        href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>"><i
                                                            class="bi bi-search text-secondary me-2"></i>Detail</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="dg-card border-0 mb-3 text-center p-4"><i class="bi bi-calendar-x fs-1 text-muted"></i>
                <p class="mt-2 text-muted">Belum ada jadwal.</p>
            </div>
        <?php endif; ?>

        <!-- Berita Website Resmi (Mobile) -->
        <?php if (!empty($berita_web_list)): ?>
            <div class="dg-section-header d-flex justify-content-between align-items-center mt-2">
                <span class="dg-section-title"><i class="bi bi-newspaper me-1"></i>Berita Web Resmi</span>
                <a href="<?= base_url('berita') ?>" target="_blank" class="small fw-semibold text-primary text-decoration-none">Semua ↗</a>
            </div>
            <div class="dg-card border-0 mb-3 p-2">
                <?php foreach (array_slice($berita_web_list, 0, 4) as $bm):
                    $bm_img = $resolve_berita_img($bm->gambar ?? '');
                    $bm_tgl = $fmt_berita_tgl(!empty($bm->tanggal) ? $bm->tanggal : ($bm->created_at ?? ''));
                ?>
                    <div class="dg-news-item" onclick="openBeritaReaderModal(<?= (int) $bm->id ?>)">
                        <div class="dg-news-thumb">
                            <?php if ($bm_img !== ''): ?>
                                <img src="<?= htmlspecialchars($bm_img) ?>" alt="" loading="lazy"
                                    onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'bi bi-newspaper fs-4\'></i>';">
                            <?php else: ?>
                                <i class="bi bi-newspaper fs-4"></i>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill mb-1" style="font-size: 0.62rem;"><?= htmlspecialchars($bm->kategori ?: 'Berita') ?></span>
                            <div class="fw-bold dg-line-clamp-2" style="font-size: 0.8rem; line-height: 1.3;"><?= htmlspecialchars($bm->judul ?? '') ?></div>
                            <div class="text-muted mt-1" style="font-size: 0.68rem;">
                                <i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($bm_tgl) ?> &bull;
                                <i class="bi bi-eye me-1"></i><span class="dg-berita-views-<?= (int) $bm->id ?>"><?= number_format((int) ($bm->dibaca ?? 0)) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div><!-- /container-fluid mobile -->
</div><!-- /mobile wrap -->


<!-- ================================================
     DESKTOP LAYOUT
     ================================================ -->
<div class="dg-wrap d-none d-md-block pengguna-body" id="dg-desktop-root" style="padding:1.5rem;">

    <!-- DYNAMIC REALTIME GREETING & CELESTIAL HORIZON HERO -->
    <div class="dg-hero-welcome dg-animate" id="dgHeroWelcome" data-sky="<?= htmlspecialchars($dg_sky_init) ?>">
        <div class="dg-hero-sky-bg"></div>

        <div class="dg-hero-left">
            <div class="dg-hero-eyebrow">SELAMAT DATANG DI DASHBOARD</div>
            <h2 class="dg-hero-title">
                <span id="dgGreetingText"><?= htmlspecialchars($dg_salam_init) ?></span>, <?= htmlspecialchars($dg_nama_depan) ?>
            </h2>
            <div class="dg-hero-subtitle">
                Ringkasan data kelas, jadwal, dan aktivitas mengajar Anda &bull; <?= htmlspecialchars($informasi_guru) ?>
            </div>
            <div class="dg-hero-datetime">
                <span id="dgLiveDateDesktop"><?= htmlspecialchars($dg_tgl_init) ?></span>
                <span id="dgLiveClockDesktop" class="dg-hero-clock"><?= htmlspecialchars($dg_clock_init) ?></span>
                <span id="dgPhaseBadge" class="badge rounded-pill bg-warning bg-opacity-10 text-warning-emphasis fw-semibold" style="font-size: 0.72rem;"></span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="dg-hero-pill">
                    <i class="bi bi-calendar3 text-muted"></i>
                    <span><?= htmlspecialchars($dg_ta_label . ' / ' . $dg_semester_label) ?></span>
                </span>
                <?php if ($is_walikelas): ?>
                    <span class="dg-hero-pill" style="border-color: rgba(34,197,94,0.35); color: #15803d;">
                        <i class="bi bi-person-badge-fill text-success"></i>
                        <span>Wali Kelas</span>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Animated Teacher Avatar + Dynamic Speech Bubble beside Sun/Moon -->
        <div class="dg-avatar-stage" id="dgAvatarStage"
            title="<?= htmlspecialchars($dg_avatar_tooltip) ?>"
            onclick="cycleDgAvatarBubble()">
            <div class="dg-avatar-bubble" id="dgAvatarBubble"><?= htmlspecialchars($dg_bubble_init) ?></div>
            <?= $render_teacher_avatar_svg('') ?>
        </div>

        <!-- Celestial Sun/Moon + Curved Earth Horizon Visual -->
        <div class="dg-hero-celestial" aria-hidden="true">
            <?= $render_celestial_svg('') ?>
        </div>
    </div>

    <!-- ROW 1 BARIS 2 KOLOM: CHECK-IN RUANGAN & ULANG TAHUN HARI INI -->
    <div class="row g-3 mb-3 align-items-stretch">
        <!-- KOLOM 1: WIDGET CHECK-IN / CHECK-OUT RUANGAN (SCAN QR) -->
        <div class="<?= $ada_ultah ? 'col-md-6' : 'col-12' ?>">
            <div class="dg-animate dg-card border-0 h-100 p-3 d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-sm"
                style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border-left: 5px solid #059669 !important; border-radius: 16px;">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white flex-shrink-0"
                        style="width: 44px; height: 44px; background: linear-gradient(135deg, #059669, #0d9488); font-size: 1.3rem;">
                        <i class="bi bi-qr-code-scan"></i>
                    </span>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">Check-in / Check-out Ruangan Real-Time</div>
                        <div class="text-muted small" id="dgCheckinStatusText">Memeriksa status ruangan aktif Anda...</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-nowrap" onclick="openGuruQrCheckin()">
                        <i class="bi bi-qr-code-scan me-1"></i> Scan QR Check-in
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold d-none text-nowrap" id="dgBtnCheckout" onclick="guruCheckoutRoom()">
                        <i class="bi bi-box-arrow-right me-1"></i> Checkout
                    </button>
                </div>
            </div>
        </div>

        <!-- KOLOM 2: BIRTHDAY BANNER (GURU & SISWA) -->
        <?php if ($ada_ultah): ?>
            <div class="col-md-6">
                <div class="dg-animate dg-card border-0 h-100 p-3 d-flex align-items-center gap-3 shadow-sm"
                    style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 40%, #fef3c7 100%); border-left: 5px solid #ec4899 !important; border-radius: 16px;">
                    <span style="font-size: 2rem; line-height: 1;" class="flex-shrink-0">🎂</span>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2 flex-wrap">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-bold" style="color: #9d174d; font-size: 0.92rem;">Ulang Tahun Hari Ini! 🎉</span>
                                <span class="badge rounded-pill px-2 py-1"
                                    style="background: #fce7f3; color: #be185d; font-size: 0.68rem; font-weight: 600;">
                                    Keluarga SMAN 4
                                </span>
                            </div>
                            <!-- Action Buttons Desktop -->
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-light border shadow-sm fw-bold rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1 btn-copy-ultah-action text-nowrap" onclick="copyUcapanUltah()" title="Salin teks ucapan ke clipboard" style="color: #be185d; border-color: #fbcfe8; background: #fff; font-size: 0.76rem;">
                                    <i class="bi bi-clipboard-check-fill" style="color: #be185d;"></i>
                                    <span>Salin Ucapan</span>
                                </button>
                                <button type="button" class="btn btn-sm text-white fw-bold rounded-pill px-2.5 py-1 shadow-sm d-inline-flex align-items-center gap-1 text-nowrap" onclick="openModalUcapanUltah()" title="Lihat pratinjau teks & kirim via WhatsApp" style="background: #25D366; border: none; font-size: 0.76rem;">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>Kirim / Pratinjau</span>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-1 align-items-center">
                            <!-- Bapak/Ibu Guru & Staf -->
                            <?php if (!empty($guru_ultah_hari_ini)): ?>
                                <?php foreach ($guru_ultah_hari_ini as $gu): ?>
                                    <span
                                        class="badge bg-white text-dark border border-warning-subtle rounded-pill px-2 py-1 fw-bold shadow-sm d-inline-flex align-items-center gap-1"
                                        style="font-size: 0.76rem;">
                                        <span>👨‍🏫</span>
                                        <span style="color: #1e293b;"><?= htmlspecialchars($gu->guru_namalengkap) ?></span>
                                        <span class="badge bg-warning bg-opacity-25 text-warning-emphasis px-2 py-0 rounded-pill"
                                            style="font-size: 0.66rem; font-weight: 600;">Guru</span>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <!-- Siswa/i -->
                            <?php
                            $list_siswa_ultah = !empty($siswa_ultah_hari_ini) ? $siswa_ultah_hari_ini : $siswa_ultah_kelas_guru;
                            foreach ($list_siswa_ultah as $su):
                                $is_my_class = in_array($su->nim, $my_class_nims);
                                ?>
                                <a href="<?= base_url('siswa/detail/' . $su->nim) ?>" class="text-decoration-none">
                                    <span
                                        class="badge bg-white text-dark <?= $is_my_class ? 'border border-danger border-opacity-50' : 'border border-primary-subtle' ?> rounded-pill px-2 py-1 fw-bold shadow-sm d-inline-flex align-items-center gap-1"
                                        style="font-size: 0.76rem;">
                                        <span>🎓</span>
                                        <span
                                            style="color: <?= $is_my_class ? '#be185d' : '#1e293b' ?>;"><?= htmlspecialchars($su->nama) ?></span>
                                        <span
                                            class="badge <?= $is_my_class ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' ?> px-2 py-0 rounded-pill"
                                            style="font-size: 0.66rem; font-weight: 600;">
                                            <?= htmlspecialchars($su->rombel_nama ?? 'Siswa') ?>
                                            <?= $is_my_class ? ' • Kelas Anda ⭐' : '' ?>
                                        </span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- QUICK SEARCH SISWA (DESKTOP) -->
    <div class="dg-card dg-quick-search-box mb-3 dg-animate dg-search-card-wrapper">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="dg-qs-icon">
                        <i class="bi bi-search"></i>
                    </span>
                    <div>
                        <div class="fw-bold text-dark d-flex align-items-center gap-2" style="font-size: 0.98rem;">
                            <span>Pencarian Cepat Siswa</span>
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold" style="font-size: 0.68rem;">Aksi Instan</span>
                        </div>
                        <div class="text-muted small">Cari siswa berdasarkan nama, NIS, atau NISN untuk input cepat</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="dg-qs-tag bg-success bg-opacity-10 text-success"><i class="bi bi-trophy-fill"></i> Reward</span>
                    <span class="dg-qs-tag bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Pelanggaran</span>
                    <span class="dg-qs-tag bg-warning bg-opacity-10 text-warning-emphasis"><i class="bi bi-envelope-paper-fill"></i> Izin / Sakit</span>
                    <span class="dg-qs-kbd ms-1 d-none d-xl-inline-flex" title="Tekan tombol / pada keyboard untuk langsung mencari">Tekan /</span>
                </div>
            </div>

            <div class="position-relative" style="z-index: 101;">
                <div class="dg-qs-input-shell">
                    <i class="bi bi-person-badge-fill text-primary fs-5 me-2"></i>
                    <input type="text" id="quickSearchStudent" class="form-control border-0 shadow-none bg-transparent py-2"
                        style="font-size: 0.96rem; font-weight: 500;"
                        placeholder="Ketik minimal 2 huruf nama siswa atau NIS / NISN..." autocomplete="off">
                    <button type="button" id="btnClearSearch"
                        class="btn btn-sm btn-link text-muted text-decoration-none px-2"
                        style="display:none;" title="Bersihkan pencarian">
                        <i class="bi bi-x-circle-fill fs-5"></i>
                    </button>
                    <button type="button" id="btnTriggerSearchDesktop"
                        class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold shadow-sm text-nowrap ms-1"
                        style="background: linear-gradient(135deg, #4f46e5, #2563eb); border: none;">
                        <i class="bi bi-search me-1"></i> Cari Siswa
                    </button>
                </div>
                <div id="quickSearchResults" class="list-group position-absolute w-100 shadow-lg border"
                    style="z-index: 1050; display:none; max-height:320px; overflow-y:auto; top:100%; margin-top:8px; border-radius:14px;">
                </div>
            </div>

            <div id="quickActionsContainer" class="mt-3 pt-3 border-top" style="display:none; border-color: rgba(79,70,229,0.16) !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-4 shadow-sm border mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <img id="qa-student-photo" src="" class="rounded-circle border border-2 border-primary border-opacity-25 shadow-sm"
                            style="width:52px;height:52px;object-fit:cover;">
                        <div>
                            <div class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em;">Siswa Terpilih</div>
                            <h6 id="qa-student-name" class="fw-bold mb-0 text-dark"></h6>
                            <small id="qa-student-kelas" class="text-primary fw-semibold"></small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a id="qa-btn-profil" href="javascript:void(0)" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                            <i class="bi bi-person-vcard me-1"></i>Detail Profil
                        </a>
                        <button type="button" id="qa-btn-photo" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                            <i class="bi bi-image me-1"></i>Lihat Foto
                        </button>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a id="qa-btn-reward" href="javascript:void(0)"
                        class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm"><i class="bi bi-trophy-fill me-1"></i>Input Reward</a>
                    <a id="qa-btn-reward-cek" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"><i class="bi bi-star me-1"></i>Cek Pengajuan Reward</a>
                    <a id="qa-btn-pelanggaran" href="javascript:void(0)"
                        class="btn btn-sm btn-danger rounded-pill px-3 fw-semibold shadow-sm"><i class="bi bi-exclamation-triangle-fill me-1"></i>Input Pelanggaran</a>
                    <a id="qa-btn-surat-input" href="javascript:void(0)"
                        class="btn btn-sm btn-warning text-dark rounded-pill px-3 fw-semibold shadow-sm"><i class="bi bi-pencil-square me-1"></i>Input Izin/Sakit</a>
                    <a id="qa-btn-surat-cek" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold"><i class="bi bi-card-checklist me-1"></i>Cek Pengajuan Izin</a>
                </div>
            </div>
            <form id="form-qa-reward" action="<?= base_url('reward/pilih_reward') ?>" method="post"
                style="display:none;"><input type="hidden" name="siswa_id" id="qa-reward-siswa-id"></form>
            <form id="form-qa-pelanggaran" action="<?= base_url('pelanggaran/pilih_pelanggaran') ?>" method="post"
                style="display:none;"><input type="hidden" name="siswa_id" id="qa-pelanggaran-siswa-id"></form>
            <form id="form-qa-surat-input" action="<?= base_url('surat/proses_surat_izin') ?>" method="post"
                style="display:none;"><input type="hidden" name="nim[]" id="qa-surat-input-nim"></form>
        </div>
    </div>

    <!-- QUICK STATS ROW -->
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-1">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3" style="cursor:pointer;"
                data-bs-toggle="modal" data-bs-target="#modal-reward">
                <div class="dg-stat-icon" style="background:rgba(34,197,94,.12);color:#22c55e;"><i
                        class="bi bi-trophy-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Data Reward</div>
                    <div class="fw-bold fs-4"><?= number_format(count($master_reward ?? [])) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#22c55e;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-2">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3" style="cursor:pointer;"
                data-bs-toggle="modal" data-bs-target="#modal-pelanggaran">
                <div class="dg-stat-icon" style="background:rgba(239,68,68,.12);color:#ef4444;"><i
                        class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="text-muted small">Pelanggaran Aktif</div>
                    <div class="fw-bold fs-4"><?= number_format($jumlah_pelanggaran_aktif ?? 0) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#ef4444;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-3">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3">
                <div class="dg-stat-icon" style="background:rgba(6,182,212,.12);color:#06b6d4;"><i
                        class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Siswa Aktif</div>
                    <div class="fw-bold fs-4"><?= number_format($jumlah_siswa ?? 0) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#06b6d4;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-4">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3">
                <div class="dg-stat-icon" style="background:rgba(99,102,241,.12);color:#6366f1;"><i
                        class="bi bi-book-fill"></i></div>
                <div>
                    <div class="text-muted small">Jadwal Mapel (Anda)</div>
                    <div class="fw-bold fs-4"><?= count($jadwal_guru) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#6366f1;"></div>
            </div>
        </div>
    </div>

    <!-- MAIN GRID: 3 COLUMN -->
    <div class="row g-3">

        <!-- ===== COL LEFT (Jadwal + Kokurikuler + Demografi + Tren Kelas) ===== -->
        <div class="col-lg-5">

            <!-- Jadwal Mengajar -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-1">
                <div
                    class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0"><i class="bi bi-calendar3 text-primary me-2"></i>Jadwal Mengajar</h6>
                    <span class="badge rounded-pill"
                        style="background:rgba(99,102,241,.12);color:#6366f1;font-size:.7rem;"><?= $hari_ini_str ?>,
                        <?= date('d M Y') ?></span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive dg-table-scroll">
                        <table class="table table-hover align-middle mb-0" style="font-size:.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Hari/Jam</th>
                                    <th>Mapel & Kelas</th>
                                    <th class="text-center pe-3" style="min-width:160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal_guru)): ?>
                                    <?php foreach ($jadwal_guru as $j):
                                        $is_ppp = (strtolower(trim($j->nama_mapel)) == 'ppp' || strpos(strtolower($j->nama_mapel), 'pembiasaan') !== false);
                                        $is_kep = (strtolower(trim($j->nama_mapel)) == 'keputrian');
                                        $url_abs = base_url('akademik/proses_absen/' . $j->id);
                                        if ($is_ppp)
                                            $url_abs = base_url('absensi_ppp/kelola/' . $j->id);
                                        if ($is_kep)
                                            $url_abs = base_url('absensi_keputrian/kelola/' . $j->id);
                                        $is_today = strtolower($j->hari) == strtolower($hari_ini_str);
                                        ?>
                                        <tr class="<?= $is_today ? 'table-primary' : '' ?>">
                                            <td class="ps-3">
                                                <span class="badge bg-secondary rounded-pill"
                                                    style="font-size:.65rem;"><?= htmlspecialchars($j->hari) ?></span>
                                                <div class="text-muted mt-1" style="font-size:.7rem;"><i
                                                        class="bi bi-clock me-1"></i><?= htmlspecialchars($j->jam_mulai ?? '') ?>-<?= htmlspecialchars($j->jam_selesai ?? '') ?>
                                                </div>
                                                <?php if ($is_today): ?><span class="badge rounded-pill mt-1"
                                                        style="background:rgba(99,102,241,.15);color:#6366f1;font-size:.6rem;">Hari
                                                        Ini</span><?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold" style="color:var(--dg-primary);font-size:.85rem;">
                                                    <?= htmlspecialchars($j->nama_mapel) ?></div>
                                                <div class="text-muted" style="font-size:.75rem;">Kelas
                                                    <?= htmlspecialchars($j->rombel_nama) ?></div>
                                            </td>
                                            <td class="pe-3">
                                                <div class="action-group">
                                                    <a href="<?= $url_abs ?>" class="btn-action-sm bg-primary text-white"
                                                        title="Input Absensi"><i class="bi bi-qr-code-scan"></i></a>
                                                    <?php if (!$is_ppp && !$is_kep): ?>
                                                        <a href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"
                                                            class="btn-action-sm bg-warning text-white" title="Nilai"><i
                                                                class="bi bi-star-fill"></i></a>
                                                        <a href="<?= base_url('akademik/materi/' . $j->id) ?>"
                                                            class="btn-action-sm bg-info text-white" title="Materi"><i
                                                                class="bi bi-journal-bookmark"></i></a>
                                                        <a href="<?= base_url('akademik/kuis/' . $j->id) ?>"
                                                            class="btn-action-sm bg-danger text-white" title="Kuis"><i
                                                                class="bi bi-lightning-fill"></i></a>
                                                        <a href="<?= base_url('akademik/kelompok/' . $j->id) ?>"
                                                            class="btn-action-sm text-white position-relative"
                                                            style="background:#6366f1;" title="Kelompok">
                                                            <i class="bi bi-people-fill"></i><span class="badge-new">NEW</span>
                                                        </a>
                                                    <?php endif; ?>
                                                    <div class="dropdown">
                                                        <button class="btn-action-sm bg-light text-dark" type="button"
                                                            data-bs-toggle="dropdown"><i
                                                                class="bi bi-three-dots-vertical"></i></button>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4"
                                                            style="font-size:.83rem;">
                                                            <?php if ($is_ppp): ?>
                                                                <li><a class="dropdown-item py-2"
                                                                        href="<?= base_url('absensi_ppp/rekap_ranking') ?>"><i
                                                                            class="bi bi-trophy me-2 text-warning"></i>Rekap Ranking
                                                                        PPP</a></li>
                                                            <?php else: ?>
                                                                <li><a class="dropdown-item py-2"
                                                                        href="<?= base_url('akademik/rekap_absen/' . $j->id) ?>"><i
                                                                            class="bi bi-clipboard2-check me-2 text-success"></i>Rekap
                                                                        Absensi</a></li>
                                                                <li><a class="dropdown-item py-2"
                                                                        href="<?= base_url('akademik/portofolio_pembelajaran/' . $j->id) ?>"><i
                                                                            class="bi bi-briefcase me-2 text-dark"></i>Portofolio &
                                                                        Ketuntasan</a></li>
                                                            <?php endif; ?>
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li><a class="dropdown-item py-2"
                                                                    href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>"><i
                                                                        class="bi bi-search me-2 text-primary"></i>Detail
                                                                    Lengkap</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada jadwal mengajar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kokurikuler -->
            <?php if (!empty($kokurikuler_tugas)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-2">
                    <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                        <h6 class="fw-bold mb-0"><i class="bi bi-compass text-info me-2"></i>Tugas Ko-Kurikuler</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size:.82rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Kelas</th>
                                        <th>Peran</th>
                                        <th class="text-center pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kokurikuler_tugas as $kt): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold">Kelas <?= htmlspecialchars($kt->rombel_nama) ?></td>
                                            <td>
                                                <?php if ($kt->peran == 'koordinator'): ?>
                                                    <span class="badge rounded-pill px-3 py-2"
                                                        style="font-size:.68rem;color:#4f46e5;background:rgba(79,70,229,.1);">
                                                        <i class="bi bi-shield-shaded me-1"></i>Koordinator
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge rounded-pill px-3 py-2"
                                                        style="font-size:.68rem;color:#0d9488;background:rgba(13,148,136,.1);">
                                                        <i class="bi bi-people-fill me-1"></i>Fasilitator
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-3">
                                                <div class="action-group">
                                                    <a href="<?= base_url('kokurikuler/input_nilai/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm text-white" style="background:#6366f1;"
                                                        title="Input Nilai"><i class="bi bi-pencil-square"></i></a>
                                                    <a href="<?= base_url('kokurikuler/proses_absen/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm bg-success text-white" title="Input Presensi"><i
                                                            class="bi bi-person-check-fill"></i></a>
                                                    <a href="<?= base_url('kokurikuler/jurnal/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm bg-info text-white" title="Jurnal"><i
                                                            class="bi bi-journal-text"></i></a>
                                                    <a href="<?= base_url('kokurikuler/rekap_absen/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm bg-warning text-white" title="Rekap Absen"><i
                                                            class="bi bi-table"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Demografi Siswa -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-3">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill text-info me-2"></i>Demografi Siswa per
                        Kelas</h6>
                </div>
                <div class="card-body p-2">
                    <?php
                    $demo = [];
                    if (!empty($demografi_siswa)) {
                        foreach ($demografi_siswa as $d) {
                            $kelas = $d->rombel_nama;
                            $jk = strtolower(trim($d->jenis_kelamin));
                            if (!isset($demo[$kelas]))
                                $demo[$kelas] = ['l' => 0, 'p' => 0, 'total' => 0];
                            if ($jk === 'l' || strpos($jk, 'laki') !== false)
                                $demo[$kelas]['l'] += $d->jumlah;
                            elseif ($jk === 'p' || strpos($jk, 'perempuan') !== false)
                                $demo[$kelas]['p'] += $d->jumlah;
                            $demo[$kelas]['total'] += $d->jumlah;
                        }
                    }
                    ?>
                    <div class="table-responsive dg-table-scroll">
                        <table class="table table-bordered table-hover text-center align-middle mb-0"
                            style="font-size:.8rem;">
                            <thead class="table-light">
                                <tr>
                                    <th rowspan="2" class="align-middle text-start ps-3">Kelas</th>
                                    <th colspan="2">Jenis Kelamin</th>
                                    <th rowspan="2" class="align-middle"
                                        style="background:var(--dg-primary);color:#fff;">Total</th>
                                </tr>
                                <tr>
                                    <th style="color:var(--dg-primary);">Laki (L)</th>
                                    <th style="color:var(--dg-danger);">Perempuan (P)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($demo)):
                                    $gl = 0;
                                    $gp = 0;
                                    $gt = 0;
                                    foreach ($demo as $k => $v):
                                        $gl += $v['l'];
                                        $gp += $v['p'];
                                        $gt += $v['total'];
                                        ?>
                                        <tr>
                                            <td class="fw-bold text-start ps-3"><?= htmlspecialchars($k) ?></td>
                                            <td><?= $v['l'] ?></td>
                                            <td><?= $v['p'] ?></td>
                                            <td class="fw-bold"><?= $v['total'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-active fw-bold">
                                        <td class="text-start ps-3">Total</td>
                                        <td style="color:var(--dg-primary);"><?= $gl ?></td>
                                        <td style="color:var(--dg-danger);"><?= $gp ?></td>
                                        <td><?= $gt ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-muted py-4">Data belum tersedia.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Chart Tren 6 Bulan -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-4">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Tren Kelas Anda (6
                        Bln)</h6>
                </div>
                <div class="card-body py-2 px-3">
                    <div class="dg-chart-wrap"><canvas id="chartGuruTren"></canvas></div>
                    <div class="d-flex justify-content-center gap-3 mt-2" style="font-size:.7rem;">
                        <span><span class="d-inline-block rounded-circle me-1"
                                style="width:10px;height:10px;background:#ef4444;"></span>Pelanggaran</span>
                        <span><span class="d-inline-block rounded-circle me-1"
                                style="width:10px;height:10px;background:#22c55e;"></span>Reward</span>
                    </div>
                </div>
            </div>

        </div><!-- /col left -->

        <!-- ===== COL MIDDLE (PPP + Kuis + Pengumuman + Inbox + Berita) ===== -->
        <div class="col-lg-4">

            <!-- PPP Score Card -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-1"
                style="background:linear-gradient(135deg,#1e1b4b,#4338ca);color:#fff;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div style="font-size:.65rem;font-weight:700;letter-spacing:1px;color:rgba(255,255,255,.5);">
                            KEDISIPLINAN INPUT PPP — <?= date('F Y') ?></div>
                        <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-sm rounded-pill text-white"
                            style="background:rgba(255,255,255,.15);font-size:.7rem;border:none;">Detail</a>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="position-relative" style="flex-shrink:0;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:72px;height:72px;background:conic-gradient(#f59e0b <?= $ppp_score ?? 0 ?>%,rgba(255,255,255,.1) 0);">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:56px;height:56px;background:#1e1b4b;">
                                    <span class="fw-bold text-white fs-5"><?= $ppp_score ?? 0 ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold text-warning mb-1"><?= $ppp_label ?? 'BELUM ADA DATA' ?></h5>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill px-2"
                                    style="background:rgba(255,255,255,.1);font-size:.68rem;"><i
                                        class="bi bi-check-circle text-success me-1"></i><?= $ppp_actual ?? 0 ?>/<?= $ppp_target ?? 0 ?>
                                    Sesi</span>
                                <span class="badge rounded-pill px-2"
                                    style="background:rgba(255,255,255,.1);font-size:.68rem;"><i
                                        class="bi bi-calendar text-warning me-1"></i><?= count($jadwal_guru) ?>
                                    Jadwal</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kuis Aktif -->
            <?php if (!empty($pending_kuis)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-3">
                    <div
                        class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-lightning-fill text-warning me-2"></i>Kuis Sedang Berjalan
                        </h6>
                        <span class="badge rounded-pill"
                            style="background:rgba(245,158,11,.12);color:#f59e0b;font-size:.68rem;"><?= count($pending_kuis) ?>
                            Aktif</span>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach ($pending_kuis as $kq):
                            $pct_kq = $kq->total_siswa > 0 ? round($kq->sudah_kerjakan / $kq->total_siswa * 100) : 0;
                            $sisa_hari = max(0, (int) ((strtotime($kq->tanggal_selesai) - time()) / 86400));
                            ?>
                            <div class="mb-3 pb-2 border-bottom" style="border-color:var(--dg-border)!important;">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold" style="font-size:.83rem;"><?= htmlspecialchars($kq->judul) ?></div>
                                    <span class="badge rounded-pill ms-1 flex-shrink-0"
                                        style="font-size:.62rem;background:<?= $sisa_hari <= 1 ? '#ef4444' : '#f59e0b' ?>;color:#fff;"><?= $sisa_hari ?>h
                                        lagi</span>
                                </div>
                                <div class="text-muted mb-1" style="font-size:.72rem;"><?= htmlspecialchars($kq->nama_mapel) ?>
                                    — <?= htmlspecialchars($kq->rombel_nama) ?></div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span style="font-size:.72rem;color:var(--dg-muted);"><i
                                            class="bi bi-people me-1"></i><?= $kq->sudah_kerjakan ?>/<?= $kq->total_siswa ?>
                                        mengerjakan</span>
                                    <span class="fw-bold"
                                        style="font-size:.75rem;color:<?= $pct_kq >= 80 ? '#22c55e' : '#f59e0b' ?>;"><?= $pct_kq ?>%</span>
                                </div>
                                <div class="dg-hadir-bar">
                                    <div class="dg-hadir-bar-fill"
                                        style="width:<?= $pct_kq ?>%;background:<?= $pct_kq >= 80 ? '#22c55e' : '#f59e0b' ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Pengumuman Sekolah -->
            <?php if (!empty($pengumuman_list)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                        <h6 class="fw-bold mb-0"><i class="bi bi-megaphone-fill text-primary me-2"></i>Pengumuman Sekolah
                        </h6>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach (array_slice($pengumuman_list, 0, 4) as $pg): ?>
                            <div class="dg-pengumuman-item mb-2">
                                <div class="fw-bold" style="font-size:.82rem;"><?= htmlspecialchars($pg->judul ?? '') ?></div>
                                <div class="text-muted" style="font-size:.72rem;">
                                    <?= htmlspecialchars(substr($pg->konten ?? '', 0, 80)) ?>...</div>
                                <div class="text-muted" style="font-size:.68rem;"><i
                                        class="bi bi-clock me-1"></i><?= date('d M Y', strtotime($pg->created_at ?? 'now')) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Inbox Pesan -->
            <?php if (!empty($pesan_masuk_guru)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-5">
                    <div
                        class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-envelope-fill text-primary me-2"></i>Pesan Masuk</h6>
                        <?php if ($unread_pesan_guru > 0): ?>
                            <span class="badge rounded-pill bg-danger"><?= $unread_pesan_guru ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach (array_slice($pesan_masuk_guru, 0, 4) as $pm):
                            $pm_nama_raw = trim((string) ($pm->nama_siswa ?? $pm->nama_pengirim ?? ''));
                            if ($pm_nama_raw === '' && !empty($pm->pengirim_nim)) {
                                $pm_nama_raw = 'NIS ' . $pm->pengirim_nim;
                            }
                            $pm_nama = $pm_nama_raw !== '' ? ucwords(strtolower($pm_nama_raw)) : 'Pengirim';
                            $pm_words = preg_split('/\s+/', $pm_nama);
                            $pm_init = strtoupper(substr($pm_words[0] ?? 'P', 0, 1) . (isset($pm_words[1]) ? substr($pm_words[1], 0, 1) : ''));
                            $pm_foto = (!empty($pm->foto_siswa) && file_exists(FCPATH . 'assets/foto_siswa/' . $pm->foto_siswa))
                                ? base_url('assets/foto_siswa/' . $pm->foto_siswa) : '';
                            $pm_kelas = trim((string) ($pm->rombel_nama ?? ''));
                            $pm_isi = trim((string) ($pm->isi_pesan ?? $pm->pesan ?? ''));
                            $pm_status = strtolower((string) ($pm->status ?? ''));
                            $pm_unread = ($pm_status === 'unread') || (isset($pm->is_read) && !$pm->is_read);
                            ?>
                            <div class="dg-inbox-item" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalInboxGuru" title="Klik untuk membaca & membalas DM">
                                <?php if ($pm_foto !== ''): ?>
                                    <img src="<?= htmlspecialchars($pm_foto) ?>" alt="" loading="lazy"
                                        class="rounded-circle flex-shrink-0"
                                        style="width:38px;height:38px;object-fit:cover;border:2px solid rgba(99,102,241,.18);">
                                <?php else: ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                        style="width:38px;height:38px;background:rgba(99,102,241,.12);color:#4f46e5;font-size:.78rem;">
                                        <?= htmlspecialchars($pm_init) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-1 overflow-hidden">
                                            <span class="fw-bold text-truncate" style="font-size:.82rem;">
                                                <?= htmlspecialchars($pm_nama) ?>
                                            </span>
                                            <?php if ($pm_kelas !== ''): ?>
                                                <span class="badge rounded-pill flex-shrink-0"
                                                    style="background:rgba(99,102,241,.1);color:#4f46e5;font-size:.62rem;font-weight:600;">
                                                    <?= htmlspecialchars($pm_kelas) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="text-muted flex-shrink-0" style="font-size:.66rem;">
                                            <?= date('d M H:i', strtotime($pm->created_at ?? 'now')) ?>
                                        </span>
                                    </div>
                                    <div class="text-muted text-truncate mt-1" style="font-size:.74rem;">
                                        <?= $pm_isi !== '' ? htmlspecialchars($pm_isi) : '<em>(Tidak ada pratinjau pesan)</em>' ?>
                                    </div>
                                    <?php if ($pm_status === 'replied'): ?>
                                        <div class="mt-1" style="font-size:.65rem;color:#059669;font-weight:600;">
                                            <i class="bi bi-check2-all me-1"></i>Sudah dibalas
                                        </div>
                                    <?php elseif ($pm_unread): ?>
                                        <div class="mt-1" style="font-size:.65rem;color:#2563eb;font-weight:600;">
                                            <i class="bi bi-circle-fill me-1" style="font-size:.45rem;vertical-align:middle;"></i>Pesan baru
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <a href="<?= base_url('pesan') ?>" class="btn btn-sm w-100 rounded-pill mt-2 fw-semibold"
                            style="background:rgba(99,102,241,.1);color:#4f46e5;border:none;font-size:.75rem;">Lihat Semua
                            Pesan</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Berita Terbaru Website Resmi Sekolah -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-5">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-2 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-newspaper text-primary me-2"></i>Berita Website Resmi</h6>
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary" style="font-size: 0.66rem;">Publikasi Sekolah</span>
                    </div>
                    <a href="<?= base_url('berita') ?>" target="_blank" class="btn btn-sm btn-link text-decoration-none fw-semibold p-0" style="font-size: 0.78rem;">
                        Web Resmi <i class="bi bi-box-arrow-up-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body pt-1 pb-3 px-3">
                    <?php if (!empty($berita_web_list)): ?>
                        <?php
                        $featured = $berita_web_list[0];
                        $feat_img = $resolve_berita_img($featured->gambar ?? '');
                        $feat_tgl = $fmt_berita_tgl(!empty($featured->tanggal) ? $featured->tanggal : ($featured->created_at ?? ''));
                        $feat_excerpt = trim(strip_tags((string) (!empty($featured->ringkasan) ? $featured->ringkasan : ($featured->isi ?? ''))));
                        if (strlen($feat_excerpt) > 135) {
                            $feat_excerpt = substr($feat_excerpt, 0, 135) . '...';
                        }
                        ?>
                        <!-- Berita Utama (#1) -->
                        <div class="dg-news-featured mb-3" onclick="openBeritaReaderModal(<?= (int) $featured->id ?>)">
                            <div class="dg-news-featured-cover">
                                <?php if ($feat_img !== ''): ?>
                                    <img src="<?= htmlspecialchars($feat_img) ?>" alt="<?= htmlspecialchars($featured->judul ?? '') ?>" loading="lazy"
                                        onerror="this.style.display='none';">
                                <?php endif; ?>
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge rounded-pill bg-primary shadow-sm px-2.5 py-1" style="font-size: 0.68rem;">
                                        <?= htmlspecialchars($featured->kategori ?: 'Berita Utama') ?>
                                    </span>
                                </div>
                                <div class="position-absolute bottom-0 end-0 m-2">
                                    <span class="badge rounded-pill bg-dark bg-opacity-75 text-white px-2.5 py-1" style="font-size: 0.68rem;">
                                        <i class="bi bi-book-half me-1"></i>Baca Langsung
                                    </span>
                                </div>
                            </div>
                            <div class="p-3">
                                <div class="fw-bold dg-line-clamp-2 mb-1" style="font-size: 0.92rem; line-height: 1.38;">
                                    <?= htmlspecialchars($featured->judul ?? '') ?>
                                </div>
                                <?php if ($feat_excerpt !== ''): ?>
                                    <p class="text-muted dg-line-clamp-2 mb-2" style="font-size: 0.78rem; line-height: 1.45;">
                                        <?= htmlspecialchars($feat_excerpt) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.72rem;">
                                    <span>
                                        <i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($feat_tgl) ?>
                                        <span class="mx-1">&bull;</span>
                                        <i class="bi bi-person me-1"></i><?= htmlspecialchars(trim((string) ($featured->penulis ?: 'Tim Publikasi'))) ?>
                                    </span>
                                    <span>
                                        <i class="bi bi-eye me-1"></i><span class="dg-berita-views-<?= (int) $featured->id ?>"><?= number_format((int) ($featured->dibaca ?? 0)) ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Berita Terbaru Lainnya -->
                        <?php if (count($berita_web_list) > 1): ?>
                            <div class="d-flex flex-column gap-1">
                                <?php foreach (array_slice($berita_web_list, 1, 5) as $b):
                                    $b_img = $resolve_berita_img($b->gambar ?? '');
                                    $b_tgl = $fmt_berita_tgl(!empty($b->tanggal) ? $b->tanggal : ($b->created_at ?? ''));
                                ?>
                                    <div class="dg-news-item" onclick="openBeritaReaderModal(<?= (int) $b->id ?>)">
                                        <div class="dg-news-thumb">
                                            <?php if ($b_img !== ''): ?>
                                                <img src="<?= htmlspecialchars($b_img) ?>" alt="" loading="lazy"
                                                    onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'bi bi-newspaper fs-4\'></i>';">
                                            <?php else: ?>
                                                <i class="bi bi-newspaper fs-4"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-bold dg-line-clamp-2 mb-1" style="font-size: 0.82rem; line-height: 1.35;">
                                                <?= htmlspecialchars($b->judul ?? '') ?>
                                            </div>
                                            <div class="d-flex align-items-center flex-wrap gap-2 text-muted" style="font-size: 0.7rem;">
                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.64rem;"><?= htmlspecialchars($b->kategori ?: 'Berita') ?></span>
                                                <span><i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($b_tgl) ?></span>
                                                <span><i class="bi bi-eye me-1"></i><span class="dg-berita-views-<?= (int) $b->id ?>"><?= number_format((int) ($b->dibaca ?? 0)) ?></span></span>
                                            </div>
                                        </div>
                                        <span class="text-primary align-self-center flex-shrink-0" title="Baca berita ini">
                                            <i class="bi bi-chevron-right"></i>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <a href="<?= base_url('berita') ?>" target="_blank" class="btn btn-sm w-100 rounded-pill mt-3 fw-semibold"
                            style="background: rgba(79, 70, 229, 0.1); color: #4f46e5; border: none; font-size: 0.78rem;">
                            <i class="bi bi-globe2 me-1"></i> Lihat Semua Berita di Website Resmi
                        </a>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-newspaper fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada berita yang dipublikasikan di website resmi.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /col middle -->

        <!-- ===== COL RIGHT (Top 10 Prestasi & Pelanggaran) ===== -->
        <div class="col-lg-3">

            <!-- Top 10 Reward -->
            <div class="dg-card dg-lb-card border-0 mb-3 dg-animate dg-animate-2">
                <div class="dg-lb-header lb-reward">
                    <div class="d-flex align-items-center gap-2">
                        <span class="dg-lb-header-icon lb-reward">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem;">10 Besar Prestasi</h6>
                            <div class="text-muted" style="font-size: 0.68rem;">Poin reward tertinggi siswa</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success fw-bold" style="font-size: 0.66rem;">
                        Top <?= !empty($top_10_reward_siswa) ? count($top_10_reward_siswa) : 0 ?>
                    </span>
                </div>
                <div class="dg-lb-list">
                    <?php if (!empty($top_10_reward_siswa)):
                        $max_rew_pt = max(1, (int) ($top_10_reward_siswa[0]->total_point ?? 1));
                        $no = 1;
                        foreach ($top_10_reward_siswa as $r):
                            $foto_r = !empty($r->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $r->foto) ? base_url('assets/foto_siswa/' . $r->foto) : '';
                            $words = preg_split('/\s+/', trim((string) $r->nama));
                            $init = strtoupper(substr($words[0] ?? 'S', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            $rank_cls = ($no === 1) ? 'rank-gold' : (($no === 2) ? 'rank-silver' : (($no === 3) ? 'rank-bronze' : ''));
                            $pct = min(100, max(12, round(((int) $r->total_point / $max_rew_pt) * 100)));
                            $nama_clean = ucwords(strtolower(trim((string) $r->nama)));
                            ?>
                            <a href="<?= base_url('siswa/detail/' . $r->nim) ?>" class="dg-lb-row <?= $no <= 3 ? 'is-top3-reward' : '' ?>"
                                title="<?= htmlspecialchars($r->nama) ?> (<?= htmlspecialchars($r->rombel_nama) ?>) — <?= (int) $r->total_point ?> Pts">
                                <span class="dg-lb-rank <?= $rank_cls ?>">
                                    <?= $no === 1 ? '<i class="bi bi-award-fill"></i>' : $no ?>
                                </span>
                                <?php if ($foto_r): ?>
                                    <img src="<?= htmlspecialchars($foto_r) ?>" class="dg-lb-avatar" alt="" loading="lazy">
                                <?php else: ?>
                                    <span class="dg-lb-avatar-init" style="background: rgba(16, 185, 129, 0.13); color: #059669;">
                                        <?= htmlspecialchars($init) ?>
                                    </span>
                                <?php endif; ?>
                                <div class="dg-lb-info">
                                    <div class="dg-lb-name"><?= htmlspecialchars($nama_clean) ?></div>
                                    <div class="dg-lb-meta">
                                        <span class="dg-lb-kelas"><?= htmlspecialchars($r->rombel_nama) ?></span>
                                        <div class="dg-lb-bar">
                                            <div class="dg-lb-bar-fill" style="width: <?= $pct ?>%; background: linear-gradient(90deg, #10b981, #34d399);"></div>
                                        </div>
                                    </div>
                                </div>
                                <span class="dg-lb-pts pts-reward">+<?= number_format((int) $r->total_point) ?></span>
                            </a>
                            <?php $no++; endforeach; else: ?>
                        <div class="text-center text-muted py-4 small">
                            <i class="bi bi-trophy fs-3 d-block mb-1 opacity-25"></i>
                            Belum ada data prestasi.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="dg-lb-footer">
                    <a href="<?= base_url('reward') ?>" class="btn btn-sm w-100 rounded-pill fw-semibold"
                        style="background: rgba(16, 185, 129, 0.1); color: #059669; border: none; font-size: 0.74rem;">
                        Lihat Data Prestasi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Top 10 Pelanggaran -->
            <div class="dg-card dg-lb-card border-0 dg-animate dg-animate-3">
                <div class="dg-lb-header lb-violation">
                    <div class="d-flex align-items-center gap-2">
                        <span class="dg-lb-header-icon lb-violation">
                            <i class="bi bi-shield-exclamation"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem;">10 Besar Pelanggaran</h6>
                            <div class="text-muted" style="font-size: 0.68rem;">Prioritas pembinaan siswa</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger fw-bold" style="font-size: 0.66rem;">
                        Top <?= !empty($top_10_pelanggaran_siswa) ? count($top_10_pelanggaran_siswa) : 0 ?>
                    </span>
                </div>
                <div class="dg-lb-list">
                    <?php if (!empty($top_10_pelanggaran_siswa)):
                        $max_pel_pt = max(1, (int) ($top_10_pelanggaran_siswa[0]->total_point ?? 1));
                        $no = 1;
                        foreach ($top_10_pelanggaran_siswa as $p):
                            $foto_p = !empty($p->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $p->foto) ? base_url('assets/foto_siswa/' . $p->foto) : '';
                            $words = preg_split('/\s+/', trim((string) $p->nama));
                            $init = strtoupper(substr($words[0] ?? 'S', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            $rank_cls = ($no === 1) ? 'rank-crit-1' : (($no === 2) ? 'rank-crit-2' : (($no === 3) ? 'rank-crit-3' : ''));
                            $pct = min(100, max(12, round(((int) $p->total_point / $max_pel_pt) * 100)));
                            $nama_clean = ucwords(strtolower(trim((string) $p->nama)));
                            ?>
                            <a href="<?= base_url('siswa/detail/' . $p->nim) ?>" class="dg-lb-row <?= $no <= 3 ? 'is-top3-violation' : '' ?>"
                                title="<?= htmlspecialchars($p->nama) ?> (<?= htmlspecialchars($p->rombel_nama) ?>) — <?= (int) $p->total_point ?> Pts">
                                <span class="dg-lb-rank <?= $rank_cls ?>">
                                    <?= $no ?>
                                </span>
                                <?php if ($foto_p): ?>
                                    <img src="<?= htmlspecialchars($foto_p) ?>" class="dg-lb-avatar" alt="" loading="lazy">
                                <?php else: ?>
                                    <span class="dg-lb-avatar-init" style="background: rgba(239, 68, 68, 0.13); color: #dc2626;">
                                        <?= htmlspecialchars($init) ?>
                                    </span>
                                <?php endif; ?>
                                <div class="dg-lb-info">
                                    <div class="dg-lb-name"><?= htmlspecialchars($nama_clean) ?></div>
                                    <div class="dg-lb-meta">
                                        <span class="dg-lb-kelas"><?= htmlspecialchars($p->rombel_nama) ?></span>
                                        <div class="dg-lb-bar">
                                            <div class="dg-lb-bar-fill" style="width: <?= $pct ?>%; background: linear-gradient(90deg, #ef4444, #f97316);"></div>
                                        </div>
                                    </div>
                                </div>
                                <span class="dg-lb-pts pts-violation"><?= number_format((int) $p->total_point) ?></span>
                            </a>
                            <?php $no++; endforeach; else: ?>
                        <div class="text-center text-muted py-4 small">
                            <i class="bi bi-check-circle fs-3 d-block mb-1 opacity-25 text-success"></i>
                            Belum ada data pelanggaran.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="dg-lb-footer">
                    <a href="<?= base_url('pelanggaran') ?>" class="btn btn-sm w-100 rounded-pill fw-semibold"
                        style="background: rgba(239, 68, 68, 0.1); color: #dc2626; border: none; font-size: 0.74rem;">
                        Lihat Data Pelanggaran <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

        </div><!-- /col right -->
    </div><!-- /row main grid -->
</div><!-- /desktop wrap -->


<!-- ============================================================
     MODALS
     ============================================================ -->

<!-- Modal Master Reward -->
<div class="modal fade" id="modal-reward" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <div class="modal-header border-bottom-0" style="background:rgba(34,197,94,.08);">
                <h5 class="modal-title fw-bold text-success"><i class="bi bi-trophy-fill me-2"></i>Daftar Prestasi
                    (Reward)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Prestasi</th>
                                <th class="text-center pe-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_reward)):
                                $nr = 1;
                                foreach ($master_reward as $mr): ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-bold"><?= $nr++ ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($mr->reward_nama) ?></td>
                                        <td class="text-center pe-4"><span
                                                class="badge bg-success rounded-pill px-3">+<?= $mr->reward_point ?></span></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Master Pelanggaran -->
<div class="modal fade" id="modal-pelanggaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <div class="modal-header border-bottom-0" style="background:rgba(239,68,68,.08);">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Daftar
                    Pelanggaran Aktif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Bentuk Pelanggaran</th>
                                <th class="text-center pe-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_pelanggaran)):
                                foreach ($master_pelanggaran as $mp): ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-bold"><?= htmlspecialchars($mp->pelanggaran_id) ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($mp->pelanggaran_nama) ?></td>
                                        <td class="text-center pe-4">
                                            <?php if (!empty($mp->pelanggaran_point) && $mp->pelanggaran_point > 0): ?>
                                                <span
                                                    class="badge bg-danger rounded-pill px-3">-<?= $mp->pelanggaran_point ?></span>
                                            <?php else: ?>
                                                <div class="d-flex justify-content-center gap-1">
                                                    <span class="badge bg-danger rounded-pill px-2">-<?= $mp->point_1 ?? 0 ?></span>
                                                    <span class="badge bg-danger rounded-pill px-2">-<?= $mp->point_2 ?? 0 ?></span>
                                                    <span class="badge bg-danger rounded-pill px-2">-<?= $mp->point_3 ?? 0 ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Notif Piket -->
<?php if (isset($is_piket_hari_ini) && $is_piket_hari_ini): ?>
    <div class="modal fade" id="modalNotifPiket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-bell-fill me-2 text-warning"></i>Pengingat Jadwal Piket
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <i class="bi bi-calendar-check text-primary" style="font-size:4rem;"></i>
                    <h5 class="fw-bold mt-3 mb-2">Anda Memiliki Jadwal Piket Hari Ini!</h5>
                    <p class="text-muted mb-4">Silakan buka Jurnal Piket Harian untuk mencatat kejadian, absensi guru, dan
                        absensi siswa.</p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('piket/jurnal') ?>" class="btn btn-primary btn-lg rounded-pill fw-bold"><i
                                class="bi bi-journal-check me-2"></i>Buka Jurnal Piket</a>
                        <button type="button" class="btn btn-light rounded-pill fw-bold" data-bs-dismiss="modal">Nanti
                            Saja</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            if (!sessionStorage.getItem('piket_modal_shown')) {
                new bootstrap.Modal(document.getElementById('modalNotifPiket')).show();
                sessionStorage.setItem('piket_modal_shown', '1');
            }
        });
    </script>
<?php endif; ?>

<?php $this->load->view('dashboard/modal_petugas'); ?>

<?php if ($ada_ultah): ?>
<!-- ============================================================
     MODAL PRATINJAU & KIRIM UCAPAN ULANG TAHUN
     ============================================================ -->
<div class="modal fade" id="modalUcapanUltah" tabindex="-1" aria-labelledby="modalUcapanUltahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 p-3 px-4" style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 100%); border-bottom: 1px solid #fce7f3 !important;">
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size: 1.6rem; line-height: 1;">🎂</span>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalUcapanUltahLabel" style="color: #9d174d;">Ucapan Ulang Tahun Hari Ini</h6>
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
                    <button type="button" class="btn btn-link text-decoration-none p-0 text-muted extra-small" onclick="resetUcapanUltah()" style="font-size: 0.75rem;">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Teks
                    </button>
                </div>
                <textarea id="textareaUcapanUltah" class="form-control p-3 mb-3" rows="8" style="font-size: 0.9rem; line-height: 1.6; border-radius: 12px; border: 1.5px solid #fce7f3; background: #fffdfd; font-family: inherit; resize: vertical;"><?= htmlspecialchars($default_teks_ucapan) ?></textarea>
                <div class="alert alert-light border small p-2.5 mb-0 text-muted d-flex align-items-center gap-2" style="border-radius: 10px; font-size: 0.78rem;">
                    <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                    <div>Teks sudah diformat otomatis. Anda dapat menyesuaikan isi pesan di atas sebelum menyalin atau mengirimkannya.</div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 px-4 bg-light d-flex justify-content-between">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-bold" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm btn-copy-ultah-action" onclick="copyUcapanUltah()" style="color: #be185d; border-color: #fbcfe8; background: #fff;">
                        <i class="bi bi-clipboard-check-fill me-1" style="color: #be185d;"></i> Salin Teks
                    </button>
                    <button type="button" class="btn btn-success text-white rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm" onclick="sendWhatsAppUcapanUltah()" style="background: #25D366; border: none;">
                        <i class="bi bi-whatsapp me-1"></i> Kirim ke WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const DEFAULT_TEKS_UCAPAN_ULTAH = <?= json_encode($default_teks_ucapan) ?>;

    function resetUcapanUltah() {
        const textarea = document.getElementById('textareaUcapanUltah');
        if (textarea) {
            textarea.value = DEFAULT_TEKS_UCAPAN_ULTAH;
        }
    }

    function openModalUcapanUltah() {
        const modalEl = document.getElementById('modalUcapanUltah');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }
    }

    function sendWhatsAppUcapanUltah() {
        const textarea = document.getElementById('textareaUcapanUltah');
        const text = textarea ? textarea.value : DEFAULT_TEKS_UCAPAN_ULTAH;
        const url = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(text);
        window.open(url, '_blank');
    }

    function copyUcapanUltah() {
        const textarea = document.getElementById('textareaUcapanUltah');
        const text = textarea ? textarea.value : DEFAULT_TEKS_UCAPAN_ULTAH;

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
                fallbackCopyUltah(text, showSuccessFeedback);
            });
        } else {
            fallbackCopyUltah(text, showSuccessFeedback);
        }
    }

    function fallbackCopyUltah(text, callback) {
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


<!-- ============================================================
     SCRIPTS
     ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>

<script>
    /* ---- Flash Messages ---- */
    <?php if ($this->session->flashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Gagal', text: '<?= $this->session->flashdata('error') ?>', timer: 3000, confirmButtonText: 'OK' });
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil', text: '<?= $this->session->flashdata('success') ?>', timer: 3000, confirmButtonText: 'OK' });
    <?php endif; ?>

        /* ---- Dark Mode ---- */
        (function () {
            const root = document.documentElement;
            const btn = document.getElementById('dg-darkmode-btn');
            const icon = document.getElementById('dg-darkmode-icon');
            const saved = localStorage.getItem('sasti_theme') || 'light';
            if (saved === 'dark') {
                root.setAttribute('data-theme', 'dark');
                icon.className = 'bi bi-sun-fill';
            }
            btn.addEventListener('click', () => {
                const isDark = root.getAttribute('data-theme') === 'dark';
                root.setAttribute('data-theme', isDark ? 'light' : 'dark');
                icon.className = isDark ? 'bi bi-moon-fill' : 'bi bi-sun-fill';
                localStorage.setItem('sasti_theme', isDark ? 'light' : 'dark');
            });
        })();

    /* ---- Chart: Tren 6 Bulan Kelas Guru ---- */
    (function () {
        const canvas = document.getElementById('chartGuruTren');
        if (!canvas) return;
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.05)';
        const tickColor = isDark ? '#94a3b8' : '#64748b';

        const labels = <?= json_encode($grafik_guru_bulan ?? []) ?>;
        const dataPel = <?= json_encode($grafik_guru_pelanggaran ?? []) ?>;
        const dataRew = <?= json_encode($grafik_guru_reward ?? []) ?>;

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pelanggaran',
                        data: dataPel,
                        backgroundColor: 'rgba(239,68,68,.7)',
                        borderRadius: 6,
                        borderSkipped: false,
                    },
                    {
                        label: 'Reward',
                        data: dataRew,
                        backgroundColor: 'rgba(34,197,94,.7)',
                        borderRadius: 6,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { cornerRadius: 8 } },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 9 } } },
                    y: { grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 9 }, stepSize: 1 }, beginAtZero: true }
                }
            }
        });
    })();

    /* ---- Quick Search Siswa ---- */
    let searchTimer;

    $('#quickSearchStudent, #quickSearchStudentMobile').on('input', function () {
        clearTimeout(searchTimer);
        const query = $(this).val();
        const isMobile = $(this).attr('id') === 'quickSearchStudentMobile';
        const resultsContainer = isMobile ? $('#quickSearchResultsMobile') : $('#quickSearchResults');
        if (query.length < 2) { resultsContainer.hide(); return; }

        searchTimer = setTimeout(() => {
            $.ajax({
                url: '<?= base_url("home/search_siswa_ajax") ?>',
                data: { q: query },
                dataType: 'json',
                success: function (res) {
                    resultsContainer.empty();
                    if (res.length > 0) {
                        res.forEach(item => {
                            const fotoUrl = item.foto
                                ? `<?= base_url('assets/foto_siswa/') ?>${item.foto}`
                                : `https://ui-avatars.com/api/?name=${encodeURIComponent(item.nama)}&background=6366f1&color=fff`;
                            const html = `
                            <a href="#" class="list-group-item list-group-item-action quick-search-item"
                                data-nim="${item.nim}" data-nama="${item.nama}"
                                data-kelas="${item.rombel_nama || 'Tidak ada kelas'}" data-foto="${fotoUrl}">
                                <div class="d-flex align-items-center">
                                    <img src="${fotoUrl}" class="rounded-circle me-3" style="width:38px;height:38px;object-fit:cover;">
                                    <div>
                                        <h6 class="mb-0 fw-bold" style="font-size:.88rem;">${item.nama}</h6>
                                        <small class="text-muted" style="font-size:.72rem;">${item.nim} — ${item.rombel_nama || 'Belum ada kelas'}</small>
                                    </div>
                                </div>
                            </a>`;
                            resultsContainer.append(html);
                        });
                        resultsContainer.show();
                    } else {
                        resultsContainer.html('<div class="list-group-item text-muted text-center py-3">Siswa tidak ditemukan</div>').show();
                    }
                }
            });
        }, 300);
    });

    function selectStudent(nim, nama, kelas, foto) {
        $('#quickSearchResults, #quickSearchResultsMobile').hide();
        $('#quickSearchStudent, #quickSearchStudentMobile').val(nama);
        $('#btnClearSearch, #btnClearSearchMobile').show();
        $('#quickActionsContainer').slideDown();
        $('#quickActionsContainerMobile').slideDown();

        $('#qa-student-name, #qa-student-name-mobile').text(nama);
        $('#qa-student-kelas, #qa-student-kelas-mobile').text(kelas);
        $('#qa-student-photo, #qa-student-photo-mobile').attr('src', foto);

        $('#qa-btn-photo, #qa-student-photo-mobile').off('click').on('click', function () {
            Swal.fire({ title: nama, text: kelas, imageUrl: foto, imageWidth: 200, imageHeight: 200, imageAlt: 'Foto', confirmButtonText: 'Tutup', customClass: { image: 'rounded-circle shadow' } });
        });

        $('#qa-btn-reward, #qa-btn-reward-mobile').off('click').on('click', function () {
            $('#qa-reward-siswa-id').val(nim); $('#form-qa-reward').submit();
        });
        $('#qa-btn-reward-cek').attr('href', `<?= base_url('reward/approval?nim=') ?>${nim}`);
        $('#qa-btn-pelanggaran, #qa-btn-pelanggaran-mobile').off('click').on('click', function () {
            $('#qa-pelanggaran-siswa-id').val(nim); $('#form-qa-pelanggaran').submit();
        });
        $('#qa-btn-surat-input, #qa-btn-surat-input-mobile').off('click').on('click', function () {
            $('#qa-surat-input-nim').val(nim); $('#form-qa-surat-input').submit();
        });
        $('#qa-btn-surat-cek').attr('href', `<?= base_url('surat/daftar_pengajuan?nim=') ?>${nim}`);
        $('#qa-btn-profil').attr('href', `<?= base_url('siswa/detail/') ?>${nim}`);
    }

    $('#btnTriggerSearchDesktop').on('click', function () {
        const $inp = $('#quickSearchStudent');
        $inp.focus();
        if (($inp.val() || '').trim().length >= 2) {
            $inp.trigger('input');
        }
    });

    $(document).on('keydown', function (e) {
        if (e.key === '/' && !$(e.target).is('input, textarea, select, [contenteditable="true"]')) {
            const $inp = $('#quickSearchStudent');
            if ($inp.is(':visible')) {
                e.preventDefault();
                $inp.focus();
            }
        }
    });

    $(document).on('click', '.quick-search-item', function (e) {
        e.preventDefault();
        const nim = $(this).data('nim'), nama = $(this).data('nama'), kelas = $(this).data('kelas'), foto = $(this).data('foto');
        sessionStorage.setItem('sasti_last_student', JSON.stringify({ nim, nama, kelas, foto }));
        selectStudent(nim, nama, kelas, foto);
    });

    $(document).ready(function () {
        const saved = sessionStorage.getItem('sasti_last_student');
        if (saved) {
            try {
                const d = JSON.parse(saved);
                if (d.nim && d.nama) {
                    $('#quickSearchStudent, #quickSearchStudentMobile').val(d.nama);
                    $('#btnClearSearch, #btnClearSearchMobile').show();
                    selectStudent(d.nim, d.nama, d.kelas, d.foto);
                }
            } catch (e) { console.error(e); }
        }
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.position-relative').length) {
            $('#quickSearchResults, #quickSearchResultsMobile').hide();
        }
    });

    $('#btnClearSearch, #btnClearSearchMobile').on('click', function () {
        $('#quickSearchStudent, #quickSearchStudentMobile').val('');
        $('#quickActionsContainer, #quickActionsContainerMobile').slideUp();
        $('#btnClearSearch, #btnClearSearchMobile').hide();
        sessionStorage.removeItem('sasti_last_student');
    });
</script>

<!-- Modal Scan QR Check-in Ruangan (Dashboard Guru) -->
<div class="modal fade" id="modalQrScannerGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 p-3 px-4 text-white" style="background: linear-gradient(135deg, #059669, #0d9488);">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-qr-code-scan me-2"></i>Scan QR Check-in Ruangan</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopGuruQrScanner()"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Keperluan / Aktivitas</label>
                    <input type="text" id="dgCheckinKeperluan" class="form-control form-control-sm" value="KBM / Mengajar">
                </div>
                <div id="dgQrReaderWrap" class="rounded-3 overflow-hidden border bg-dark mb-3" style="min-height: 220px;">
                    <div id="dgQrReader" style="width:100%;"></div>
                </div>
                <div id="dgQrScanMsg" class="small text-muted text-center mb-3">Arahkan kamera ke QR Code pintu ruangan untuk check-in otomatis.</div>
                <div class="border-top pt-3">
                    <div class="small fw-semibold text-muted mb-1">Atau pilih ruangan manual:</div>
                    <div class="input-group input-group-sm">
                        <select id="dgManualRoomSelect" class="form-select"></select>
                        <button type="button" class="btn btn-success fw-semibold px-3" onclick="submitGuruManualCheckin()">Check-in</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let dgQrScanner = null;

    function loadGuruCheckinStatus() {
        fetch('<?= base_url("live/api_my_checkin") ?>')
            .then(r => r.json())
            .then(res => {
                const targets = [
                    { txt: document.getElementById('dgCheckinStatusText'), btn: document.getElementById('dgBtnCheckout') },
                    { txt: document.getElementById('dgCheckinStatusTextMobile'), btn: document.getElementById('dgBtnCheckoutMobile') }
                ];
                targets.forEach(({ txt, btn }) => {
                    if (!txt) return;
                    if (res.status === 'ok' && res.data) {
                        txt.innerHTML = 'Sedang berada di <b class="text-success">' + res.data.ruangan_nama + '</b> (' + (res.data.keperluan || 'Aktif') + ') • sejak ' + String(res.data.checkin_at || '').slice(11, 16);
                        if (btn) btn.classList.remove('d-none');
                    } else {
                        txt.textContent = 'Anda belum check-in di ruangan manapun saat ini.';
                        if (btn) btn.classList.add('d-none');
                    }
                });
            }).catch(() => {});
    }

    function populateGuruRoomsDropdown() {
        const sel = document.getElementById('dgManualRoomSelect');
        if (!sel || sel.options.length > 0) return;
        fetch('<?= base_url("live/api_state") ?>')
            .then(r => r.json())
            .then(res => {
                const opts = [];
                (res.rooms || []).forEach(r => opts.push({ name: r.rombel_nama, id: r.rombel_id }));
                (res.facilities || []).forEach(f => opts.push({ name: f.label, id: 0 }));
                sel.innerHTML = opts.map(o => `<option value="${o.name}" data-rombel="${o.id}">${o.name}</option>`).join('');
            }).catch(() => {});
    }

    function sendGuruCheckin(roomName, rombelId) {
        const kep = document.getElementById('dgCheckinKeperluan').value || 'KBM / Mengajar';
        const body = new URLSearchParams({
            ruangan_nama: roomName,
            rombel_id: rombelId || 0,
            keperluan: kep,
            durasi: 90
        });
        fetch('<?= base_url("live/api_checkin") ?>', { method: 'POST', body: body })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'ok') {
                    stopGuruQrScanner();
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalQrScannerGuru')).hide();
                    loadGuruCheckinStatus();
                } else {
                    alert(res.message || 'Gagal check-in.');
                }
            })
            .catch(() => alert('Gagal menghubungi server.'));
    }

    function submitGuruManualCheckin() {
        const sel = document.getElementById('dgManualRoomSelect');
        if (!sel || !sel.value) return;
        const opt = sel.options[sel.selectedIndex];
        sendGuruCheckin(sel.value, opt ? opt.getAttribute('data-rombel') : 0);
    }

    function guruCheckoutRoom() {
        fetch('<?= base_url("live/api_checkout") ?>', { method: 'POST' })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'ok') loadGuruCheckinStatus();
            });
    }

    function stopGuruQrScanner() {
        if (dgQrScanner) {
            dgQrScanner.stop().then(() => { dgQrScanner.clear(); dgQrScanner = null; }).catch(() => { dgQrScanner = null; });
        }
    }

    function openGuruQrCheckin() {
        populateGuruRoomsDropdown();
        const modalEl = document.getElementById('modalQrScannerGuru');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        modalEl.addEventListener('hidden.bs.modal', stopGuruQrScanner, { once: true });

        if (typeof Html5Qrcode !== 'undefined') {
            setTimeout(() => {
                if (dgQrScanner) return;
                dgQrScanner = new Html5Qrcode('dgQrReader');
                dgQrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 200, height: 200 } },
                    (decodedText) => {
                        let roomName = decodedText;
                        try {
                            const u = new URL(decodedText);
                            if (u.searchParams.get('room')) roomName = u.searchParams.get('room');
                        } catch (e) {}
                        document.getElementById('dgQrScanMsg').innerHTML = '<span class="text-success fw-bold">QR Terbaca: ' + roomName + '</span>';
                        sendGuruCheckin(roomName, 0);
                    }
                ).catch(() => {
                    document.getElementById('dgQrScanMsg').textContent = 'Kamera tidak tersedia/diizinkan. Silakan pilih ruangan manual di bawah.';
                });
            }, 300);
        }
    }

    let dgCurrentSkyPhase = '<?= htmlspecialchars($dg_sky_init) ?>';
    let dgBubbleClickIdx = 0;

    const dgAvatarQuotesBySky = {
        morning: [
            'Semangat mengajar hari ini! ✨',
            'Pagi cerah, siap menginspirasi! 🌅',
            'Semoga kelas hari ini seru & berkah! 📚'
        ],
        noon: [
            'Tetap semangat & jaga stamina! ☀️',
            'Jangan lupa minum air ya! 💧',
            'Ilmu hari ini jadi amal jariyah ✨'
        ],
        afternoon: [
            'Terima kasih atas dedikasinya! 🌇',
            'Hebat! Aktivitas mengajar hampir tuntas 👏',
            'Sempatkan rehat sejenak ya! ☕'
        ],
        night: [
            'Waktunya santai bersama keluarga 🌙',
            'Selamat beristirahat, recharge energi! ✨',
            'Siap sambut hari esok penuh semangat! 🌟'
        ]
    };

    function cycleDgAvatarBubble() {
        const list = dgAvatarQuotesBySky[dgCurrentSkyPhase] || dgAvatarQuotesBySky.noon;
        dgBubbleClickIdx = (dgBubbleClickIdx + 1) % list.length;
        ['dgAvatarBubble', 'dgAvatarBubbleMobile'].forEach((id) => {
            const bubbleEl = document.getElementById(id);
            if (!bubbleEl) return;
            bubbleEl.style.opacity = '0.35';
            setTimeout(() => {
                bubbleEl.textContent = list[dgBubbleClickIdx];
                bubbleEl.style.opacity = '1';
            }, 120);
        });
    }

    function updateDashboardRealtimeHero() {
        const now = new Date();
        const hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const h = now.getHours();
        const m = now.getMinutes();
        const pad2 = (n) => (n < 10 ? '0' + n : '' + n);

        const dateStr = hariNames[now.getDay()] + ', ' + now.getDate() + ' ' + bulanNames[now.getMonth()] + ' ' + now.getFullYear();
        const clockStr = pad2(h) + '.' + pad2(m);

        let greeting = 'Selamat malam';
        let sky = 'night';
        let phaseLabel = '🌙 Malam Hari';

        if (h >= 4 && h < 11) {
            greeting = 'Selamat pagi';
            sky = 'morning';
            phaseLabel = '🌅 Pagi Cerah';
        } else if (h >= 11 && h < 15) {
            greeting = 'Selamat siang';
            sky = 'noon';
            phaseLabel = '☀️ Siang Hari';
        } else if (h >= 15 && h < 18) {
            greeting = 'Selamat sore';
            sky = 'afternoon';
            phaseLabel = '🌇 Menjelang Sore';
        }

        // Update speech bubble otomatis saat fase waktu berubah (Desktop & Mobile)
        if (sky !== dgCurrentSkyPhase) {
            dgCurrentSkyPhase = sky;
            dgBubbleClickIdx = 0;
            ['dgAvatarBubble', 'dgAvatarBubbleMobile'].forEach((id) => {
                const bubbleEl = document.getElementById(id);
                if (bubbleEl && dgAvatarQuotesBySky[sky]) {
                    bubbleEl.textContent = dgAvatarQuotesBySky[sky][0];
                }
            });
        }

        // Update Desktop & Mobile text
        const elGreetD = document.getElementById('dgGreetingText');
        const elDateD = document.getElementById('dgLiveDateDesktop');
        const elClockD = document.getElementById('dgLiveClockDesktop');
        const elPhase = document.getElementById('dgPhaseBadge');
        const elHero = document.getElementById('dgHeroWelcome');

        if (elGreetD) elGreetD.textContent = greeting;
        if (elDateD) elDateD.textContent = dateStr;
        if (elClockD) elClockD.textContent = clockStr;
        if (elPhase) elPhase.textContent = phaseLabel;
        if (elHero) elHero.setAttribute('data-sky', sky);

        const elGreetM = document.getElementById('dgGreetingMobile');
        const elDateM = document.getElementById('dgLiveDateMobile');
        const elClockM = document.getElementById('dgLiveClockMobile');
        const elPhaseM = document.getElementById('dgPhaseBadgeMobile');
        const elHeroM = document.getElementById('dgHeroWelcomeMobile');

        if (elGreetM) elGreetM.textContent = greeting;
        if (elDateM) elDateM.textContent = dateStr;
        if (elClockM) elClockM.textContent = clockStr;
        if (elPhaseM) elPhaseM.textContent = phaseLabel;
        if (elHeroM) elHeroM.setAttribute('data-sky', sky);

        // Update Celestial SVG Position & Palette dynamically for BOTH Desktop ('') and Mobile ('M')
        const decHour = h + (m / 60);
        ['', 'M'].forEach((sfx) => {
            const sunEl = document.getElementById('dgCelestialSun' + sfx);
            const moonEl = document.getElementById('dgCelestialMoon' + sfx);
            const starsEl = document.getElementById('dgNightStars' + sfx);

            if (!sunEl || !moonEl) return;

            if (sky === 'night') {
                sunEl.style.opacity = '0';
                moonEl.style.opacity = '1';
                if (starsEl) starsEl.style.opacity = '1';

                const nightHours = (decHour >= 18) ? (decHour - 18) : (decHour + 6);
                const progress = Math.max(0, Math.min(1, nightHours / 10));
                const mx = 178 + (progress * 96);
                const my = 104 - Math.sin(progress * Math.PI) * 34;
                moonEl.setAttribute('transform', 'translate(' + mx.toFixed(1) + ', ' + my.toFixed(1) + ')');
            } else {
                sunEl.style.opacity = '1';
                moonEl.style.opacity = '0';
                if (starsEl) starsEl.style.opacity = '0';

                const dayProgress = Math.max(0, Math.min(1, (decHour - 5) / 13));
                const sx = 170 + (dayProgress * 116);
                const sy = 114 - Math.sin(dayProgress * Math.PI) * 44;
                sunEl.setAttribute('transform', 'translate(' + sx.toFixed(1) + ', ' + sy.toFixed(1) + ')');

                const halo1 = document.getElementById('dgHaloStop1' + sfx);
                const body3 = document.getElementById('dgSunBodyStop3' + sfx);
                const ray2 = document.getElementById('dgRayStop2' + sfx);
                if (sky === 'morning') {
                    if (halo1) halo1.setAttribute('stop-color', '#fbbf24');
                    if (body3) body3.setAttribute('stop-color', '#f59e0b');
                    if (ray2) ray2.setAttribute('stop-color', '#f59e0b');
                } else if (sky === 'afternoon') {
                    if (halo1) halo1.setAttribute('stop-color', '#ea580c');
                    if (body3) body3.setAttribute('stop-color', '#ea580c');
                    if (ray2) ray2.setAttribute('stop-color', '#dc2626');
                } else {
                    if (halo1) halo1.setAttribute('stop-color', '#fb923c');
                    if (body3) body3.setAttribute('stop-color', '#f59e0b');
                    if (ray2) ray2.setAttribute('stop-color', '#f97316');
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadGuruCheckinStatus();
        updateDashboardRealtimeHero();
        setInterval(updateDashboardRealtimeHero, 1000);
    });

    function openBeritaReaderModal(beritaId) {
        const modalEl = document.getElementById('modalBacaBeritaGuru');
        if (!modalEl) return;

        const loadingEl = document.getElementById('dgBeritaLoading');
        const contentEl = document.getElementById('dgBeritaContentWrap');
        const errorEl = document.getElementById('dgBeritaError');
        const webLinkEl = document.getElementById('dgBeritaWebLink');

        loadingEl.classList.remove('d-none');
        contentEl.classList.add('d-none');
        errorEl.classList.add('d-none');
        if (webLinkEl) webLinkEl.setAttribute('href', '<?= base_url("berita") ?>');

        bootstrap.Modal.getOrCreateInstance(modalEl).show();

        fetch('<?= base_url("home/berita_detail_ajax/") ?>' + encodeURIComponent(beritaId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(res => {
            loadingEl.classList.add('d-none');
            if (!res || !res.success || !res.data) {
                errorEl.textContent = (res && res.message) ? res.message : 'Gagal memuat isi berita.';
                errorEl.classList.remove('d-none');
                return;
            }
            const d = res.data;
            document.getElementById('dgBeritaKategori').textContent = d.kategori || 'Berita Sekolah';
            document.getElementById('dgBeritaJudul').textContent = d.judul || '-';
            document.getElementById('dgBeritaPenulis').textContent = d.penulis || 'Tim Publikasi';
            document.getElementById('dgBeritaTanggal').textContent = d.tanggal || '-';
            document.getElementById('dgBeritaViews').textContent = Number(d.dibaca || 0).toLocaleString('id-ID');

            const coverWrap = document.getElementById('dgBeritaCoverWrap');
            const coverImg = document.getElementById('dgBeritaCoverImg');
            if (d.gambar_url) {
                coverImg.onerror = function () {
                    if (d.gambar_fallback && coverImg.src !== d.gambar_fallback) {
                        coverImg.src = d.gambar_fallback;
                    } else {
                        coverWrap.classList.add('d-none');
                    }
                };
                coverImg.src = d.gambar_url;
                coverWrap.classList.remove('d-none');
            } else {
                coverWrap.classList.add('d-none');
            }

            document.getElementById('dgBeritaIsi').innerHTML = d.isi_html || '<p class="text-muted">Konten berita kosong.</p>';
            if (webLinkEl && d.web_url) {
                webLinkEl.setAttribute('href', d.web_url);
            }

            // Sinkronkan jumlah dibaca pada kartu dashboard
            document.querySelectorAll('.dg-berita-views-' + d.id).forEach(el => {
                el.textContent = Number(d.dibaca || 0).toLocaleString('id-ID');
            });

            contentEl.classList.remove('d-none');
        })
        .catch(() => {
            loadingEl.classList.add('d-none');
            errorEl.textContent = 'Terjadi kesalahan jaringan saat mengambil isi berita.';
            errorEl.classList.remove('d-none');
        });
    }

    function copyBeritaWebLink() {
        const webLinkEl = document.getElementById('dgBeritaWebLink');
        const url = webLinkEl ? webLinkEl.getAttribute('href') : '';
        if (!url) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(() => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'success', title: 'Link disalin!', text: url, timer: 1400, showConfirmButton: false });
                }
            });
        }
    }
</script>

<!-- Modal Baca Berita Website Resmi Langsung di Dashboard -->
<div class="modal fade" id="modalBacaBeritaGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 px-4 py-3 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                        <i class="bi bi-newspaper fs-5"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold mb-0">Berita Website Resmi Sekolah</h6>
                        <small style="color: rgba(255,255,255,0.8);">Baca langsung tanpa meninggalkan dashboard</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="dgBeritaLoading" class="text-center py-5">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <div class="text-muted small">Memuat isi berita...</div>
                </div>
                <div id="dgBeritaError" class="alert alert-danger border-0 rounded-4 d-none mb-0"></div>
                <div id="dgBeritaContentWrap" class="d-none">
                    <div class="mb-2">
                        <span id="dgBeritaKategori" class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-1 fw-semibold"></span>
                    </div>
                    <h4 id="dgBeritaJudul" class="fw-bold mb-2" style="line-height: 1.35;"></h4>
                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mb-3 pb-3 border-bottom">
                        <span><i class="bi bi-person-circle me-1"></i><span id="dgBeritaPenulis"></span></span>
                        <span><i class="bi bi-calendar3 me-1"></i><span id="dgBeritaTanggal"></span></span>
                        <span><i class="bi bi-eye me-1"></i><span id="dgBeritaViews"></span> kali dibaca</span>
                    </div>
                    <div id="dgBeritaCoverWrap" class="rounded-4 overflow-hidden mb-3 shadow-sm d-none">
                        <img id="dgBeritaCoverImg" src="" alt="Gambar Berita" class="w-100" style="max-height: 360px; object-fit: cover;">
                    </div>
                    <div id="dgBeritaIsi" class="dg-article-body"></div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3 bg-light d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" onclick="copyBeritaWebLink()">
                    <i class="bi bi-link-45deg me-1"></i> Salin Link
                </button>
                <div class="d-flex gap-2">
                    <a id="dgBeritaWebLink" href="<?= base_url('berita') ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Web Resmi
                    </a>
                    <button type="button" class="btn btn-sm btn-dark rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>