<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Modul Simulasi Pembelajaran Game 3D (EduQuest 3D) — SASTI v6
 * Mengelola Misi 3D, Pos Target Pembelajaran, Sesi Eksplorasi Siswa,
 * Penilaian Otomatis/Guru, dan Sinkronisasi ke tbl_nilai_mapel.
 */
class Game3d_model extends CI_Model
{
    private static $tables_checked = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensure_tables();
    }

    /**
     * Memastikan 4 tabel utama modul Game 3D tersedia tanpa merusak tabel eksisting.
     */
    public function ensure_tables()
    {
        if (self::$tables_checked) {
            return;
        }
        self::$tables_checked = true;

        $queries = [
            "CREATE TABLE IF NOT EXISTS `tbl_game3d_misi` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `kode_misi` VARCHAR(20) NOT NULL,
                `judul` VARCHAR(200) NOT NULL,
                `deskripsi` TEXT NULL,
                `tema_dunia` VARCHAR(40) NOT NULL DEFAULT 'kampus',
                `mode_game` VARCHAR(30) NOT NULL DEFAULT 'diorama',
                `jadwal_id` INT(11) NULL DEFAULT NULL,
                `mapel_id` INT(11) NULL DEFAULT NULL,
                `rombel_id` INT(11) NULL DEFAULT NULL,
                `guru_id` INT(11) NULL DEFAULT NULL,
                `guru_nama` VARCHAR(150) NULL DEFAULT NULL,
                `kkm` INT(11) NOT NULL DEFAULT 75,
                `target_slot_nilai` VARCHAR(20) NOT NULL DEFAULT 'tugas1',
                `waktu_menit` INT(11) NOT NULL DEFAULT 30,
                `max_percobaan` INT(11) NOT NULL DEFAULT 3,
                `urutan_ketat` TINYINT(1) NOT NULL DEFAULT 0,
                `status` ENUM('draft','aktif','selesai') NOT NULL DEFAULT 'aktif',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_kode_misi` (`kode_misi`),
                KEY `idx_guru` (`guru_id`),
                KEY `idx_jadwal` (`jadwal_id`),
                KEY `idx_rombel_status` (`rombel_id`, `status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `tbl_game3d_pos` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `misi_id` INT(11) NOT NULL,
                `urutan` INT(11) NOT NULL DEFAULT 1,
                `judul_target` VARCHAR(200) NOT NULL,
                `kompetensi` VARCHAR(255) NULL DEFAULT NULL,
                `tipe_tantangan` ENUM('pilihan_ganda','isian_singkat','eksplorasi_materi','studi_kasus') NOT NULL DEFAULT 'pilihan_ganda',
                `materi_ringkas` TEXT NULL,
                `pertanyaan` TEXT NULL,
                `opsi_a` VARCHAR(255) NULL DEFAULT NULL,
                `opsi_b` VARCHAR(255) NULL DEFAULT NULL,
                `opsi_c` VARCHAR(255) NULL DEFAULT NULL,
                `opsi_d` VARCHAR(255) NULL DEFAULT NULL,
                `jawaban_benar` VARCHAR(255) NULL DEFAULT NULL,
                `pembahasan` TEXT NULL,
                `bobot_skor` INT(11) NOT NULL DEFAULT 25,
                `pos_x` FLOAT NOT NULL DEFAULT 0,
                `pos_z` FLOAT NOT NULL DEFAULT 0,
                `warna_marker` VARCHAR(20) NOT NULL DEFAULT '#3b82f6',
                `ikon_objek` VARCHAR(30) NOT NULL DEFAULT 'kristal',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_misi_urutan` (`misi_id`, `urutan`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `tbl_game3d_sesi` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `misi_id` INT(11) NOT NULL,
                `siswa_nim` VARCHAR(50) NOT NULL,
                `siswa_nama` VARCHAR(150) NULL DEFAULT NULL,
                `rombel_id` INT(11) NULL DEFAULT NULL,
                `rombel_nama` VARCHAR(100) NULL DEFAULT NULL,
                `percobaan_ke` INT(11) NOT NULL DEFAULT 1,
                `target_selesai` INT(11) NOT NULL DEFAULT 0,
                `total_target` INT(11) NOT NULL DEFAULT 0,
                `skor_otomatis` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `nilai_guru` DECIMAL(5,2) NULL DEFAULT NULL,
                `nilai_akhir` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `catatan_guru` TEXT NULL,
                `status` ENUM('berjalan','selesai') NOT NULL DEFAULT 'berjalan',
                `waktu_mulai` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `waktu_selesai` DATETIME NULL DEFAULT NULL,
                `durasi_detik` INT(11) NOT NULL DEFAULT 0,
                `synced_to_nilai` TINYINT(1) NOT NULL DEFAULT 0,
                `synced_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_misi_siswa` (`misi_id`, `siswa_nim`),
                KEY `idx_siswa` (`siswa_nim`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS `tbl_game3d_jawaban` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `sesi_id` INT(11) NOT NULL,
                `misi_id` INT(11) NOT NULL,
                `pos_id` INT(11) NOT NULL,
                `siswa_nim` VARCHAR(50) NOT NULL,
                `jawaban_siswa` TEXT NULL,
                `is_benar` TINYINT(1) NOT NULL DEFAULT 0,
                `skor_diperoleh` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `skor_maks` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `waktu_jawab` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_sesi_pos` (`sesi_id`, `pos_id`),
                KEY `idx_misi_pos` (`misi_id`, `pos_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];

        foreach ($queries as $sql) {
            $this->db->query($sql);
        }

        // Pastikan kolom mode_game tersedia jika tabel sudah dibuat sebelumnya
        if ($this->db->table_exists('tbl_game3d_misi') && !$this->db->field_exists('mode_game', 'tbl_game3d_misi')) {
            $this->db->query("ALTER TABLE `tbl_game3d_misi` ADD COLUMN `mode_game` VARCHAR(30) NOT NULL DEFAULT 'diorama' AFTER `tema_dunia`");
        }
    }

    /**
     * Pilihan mode gameplay 3D yang dapat dipilih guru.
     */
    public function get_mode_options()
    {
        return [
            'diorama' => [
                'label' => 'Simulator Diorama 3D (Isometrik)',
                'icon'  => 'bi-house-heart-fill',
                'badge' => '#f59e0b',
                'desc'  => 'Ruang belajar 3D isometrik hidup, NPC datang membawa target belajar, level, bintang penguasaan & upgrade ruang 3D',
            ],
            'eksplorasi' => [
                'label' => 'Eksplorasi Dunia 3D (Petualangan)',
                'icon'  => 'bi-compass-fill',
                'badge' => '#3b82f6',
                'desc'  => 'Siswa menggerakkan avatar 3D berkeliling peta menuju tiap pos target bercahaya',
            ],
        ];
    }

    /**
     * Daftar tema dunia 3D yang tersedia.
     */
    public function get_tema_options()
    {
        return [
            'kampus'  => ['label' => 'Pojok Belajar & Kampus', 'icon' => 'bi-tree-fill', 'badge' => '#10b981', 'desc' => 'Ruang belajar hangat beratap genteng, taman kampus cerah & rak buku'],
            'pulau'   => ['label' => 'Paviliun Ekologi Tropis', 'icon' => 'bi-water', 'badge' => '#0ea5e9', 'desc' => 'Paviliun tepi pantai, laut biru berkilau, kelapa & alam tropis'],
            'lab'     => ['label' => 'Lab Sains Futuristik', 'icon' => 'bi-cpu-fill', 'badge' => '#6366f1', 'desc' => 'Ruang riset modern, grid neon hologram & konsol sains'],
            'angkasa' => ['label' => 'Observatorium Angkasa', 'icon' => 'bi-stars', 'badge' => '#8b5cf6', 'desc' => 'Stasiun orbit galaksi, bintang berkelip & planet bercincin'],
        ];
    }

    /**
     * Daftar kolom slot nilai yang valid di tbl_nilai_mapel.
     */
    public function get_slot_nilai_options()
    {
        $slots = [];
        for ($i = 1; $i <= 15; $i++) {
            $slots['tugas' . $i] = 'Tugas ' . $i;
        }
        $slots['uh1'] = 'Ulangan Harian 1 (UH1)';
        $slots['uh2'] = 'Ulangan Harian 2 (UH2)';
        return $slots;
    }

    /**
     * Generate kode misi unik 6 karakter (mis. Q3D7K2).
     */
    public function generate_kode_misi()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        for ($try = 0; $try < 20; $try++) {
            $code = 'Q3';
            for ($i = 0; $i < 4; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $exists = $this->db->where('kode_misi', $code)->count_all_results('tbl_game3d_misi');
            if ($exists == 0) {
                return $code;
            }
        }
        return 'Q3' . strtoupper(substr(uniqid(), -4));
    }

    /**
     * Daftar misi untuk Dashboard Guru / Admin beserta statistik ringkas.
     */
    public function get_misi_by_guru($guru_id = null, $is_admin = false)
    {
        $this->db->select('m.*, mp.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_game3d_misi m');
        $this->db->join('tbl_mapel mp', 'm.mapel_id = mp.id', 'left');
        $this->db->join('tbl_rombel r', 'm.rombel_id = r.rombel_id', 'left');
        if (!$is_admin && !empty($guru_id)) {
            $this->db->where('m.guru_id', (int)$guru_id);
        }
        $this->db->order_by('m.created_at', 'DESC');
        $list = $this->db->get()->result_array();

        foreach ($list as &$row) {
            $mid = (int)$row['id'];
            $row['jumlah_pos'] = (int)$this->db->where('misi_id', $mid)->count_all_results('tbl_game3d_pos');

            $stat = $this->db->query("
                SELECT
                    COUNT(DISTINCT siswa_nim) AS total_peserta,
                    SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) AS total_sesi_selesai
                FROM tbl_game3d_sesi
                WHERE misi_id = ?
            ", [$mid])->row_array();

            $avg_row = $this->db->query("
                SELECT AVG(best_score) AS rata_nilai,
                       SUM(CASE WHEN best_score >= ? THEN 1 ELSE 0 END) AS jumlah_tuntas
                FROM (
                    SELECT siswa_nim, MAX(nilai_akhir) AS best_score
                    FROM tbl_game3d_sesi
                    WHERE misi_id = ? AND status = 'selesai'
                    GROUP BY siswa_nim
                ) t
            ", [(int)$row['kkm'], $mid])->row_array();

            $row['total_peserta'] = (int)($stat['total_peserta'] ?? 0);
            $row['total_sesi_selesai'] = (int)($stat['total_sesi_selesai'] ?? 0);
            $row['rata_nilai'] = isset($avg_row['rata_nilai']) && $avg_row['rata_nilai'] !== null ? round((float)$avg_row['rata_nilai'], 1) : 0;
            $row['jumlah_tuntas'] = (int)($avg_row['jumlah_tuntas'] ?? 0);
        }
        unset($row);

        return $list;
    }

    /**
     * Ambil detail 1 misi berdasarkan ID.
     */
    public function get_misi_by_id($id)
    {
        $this->db->select('m.*, mp.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_game3d_misi m');
        $this->db->join('tbl_mapel mp', 'm.mapel_id = mp.id', 'left');
        $this->db->join('tbl_rombel r', 'm.rombel_id = r.rombel_id', 'left');
        $this->db->where('m.id', (int)$id);
        return $this->db->get()->row_array();
    }

    /**
     * Cari misi aktif berdasarkan kode misi.
     */
    public function get_misi_by_kode($kode)
    {
        $kode = strtoupper(trim((string)$kode));
        if ($kode === '') {
            return null;
        }
        $this->db->select('m.*, mp.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_game3d_misi m');
        $this->db->join('tbl_mapel mp', 'm.mapel_id = mp.id', 'left');
        $this->db->join('tbl_rombel r', 'm.rombel_id = r.rombel_id', 'left');
        $this->db->where('UPPER(m.kode_misi)', $kode);
        return $this->db->get()->row_array();
    }

    /**
     * Daftar misi aktif yang dapat dimainkan oleh seorang siswa.
     */
    public function get_misi_for_siswa($nim, $rombel_id = null)
    {
        $this->db->select('m.*, mp.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_game3d_misi m');
        $this->db->join('tbl_mapel mp', 'm.mapel_id = mp.id', 'left');
        $this->db->join('tbl_rombel r', 'm.rombel_id = r.rombel_id', 'left');
        $this->db->where('m.status', 'aktif');
        $this->db->group_start();
        $this->db->where('m.rombel_id IS NULL', null, false);
        $this->db->or_where('m.rombel_id', 0);
        if (!empty($rombel_id)) {
            $this->db->or_where('m.rombel_id', (int)$rombel_id);
        }
        $this->db->group_end();
        $this->db->order_by('m.created_at', 'DESC');
        $list = $this->db->get()->result_array();

        foreach ($list as &$m) {
            $mid = (int)$m['id'];
            $m['jumlah_pos'] = (int)$this->db->where('misi_id', $mid)->count_all_results('tbl_game3d_pos');

            $sesi_list = $this->db->where('misi_id', $mid)
                ->where('siswa_nim', (string)$nim)
                ->order_by('id', 'DESC')
                ->get('tbl_game3d_sesi')->result_array();

            $best_score = null;
            $active_sesi = null;
            $completed_count = 0;
            foreach ($sesi_list as $s) {
                if ($s['status'] === 'berjalan' && $active_sesi === null) {
                    $active_sesi = $s;
                }
                if ($s['status'] === 'selesai') {
                    $completed_count++;
                    $val = (float)$s['nilai_akhir'];
                    if ($best_score === null || $val > $best_score) {
                        $best_score = $val;
                    }
                }
            }
            $m['total_percobaan'] = count($sesi_list);
            $m['percobaan_selesai'] = $completed_count;
            $m['skor_terbaik'] = $best_score;
            $m['sesi_aktif'] = $active_sesi;
            $m['is_tuntas'] = ($best_score !== null && $best_score >= (int)$m['kkm']);
        }
        unset($m);

        return $list;
    }

    /**
     * Simpan atau perbarui misi.
     */
    public function save_misi($data, $id = null)
    {
        if (!empty($id)) {
            $this->db->where('id', (int)$id)->update('tbl_game3d_misi', $data);
            return (int)$id;
        }
        if (empty($data['kode_misi'])) {
            $data['kode_misi'] = $this->generate_kode_misi();
        }
        $this->db->insert('tbl_game3d_misi', $data);
        return (int)$this->db->insert_id();
    }

    /**
     * Hapus misi beserta seluruh pos, sesi, dan jawabannya.
     */
    public function delete_misi($id)
    {
        $id = (int)$id;
        $this->db->where('misi_id', $id)->delete('tbl_game3d_jawaban');
        $this->db->where('misi_id', $id)->delete('tbl_game3d_sesi');
        $this->db->where('misi_id', $id)->delete('tbl_game3d_pos');
        $this->db->where('id', $id)->delete('tbl_game3d_misi');
        return true;
    }

    /**
     * Ambil semua pos target dalam sebuah misi.
     */
    public function get_pos_by_misi($misi_id)
    {
        return $this->db->where('misi_id', (int)$misi_id)
            ->order_by('urutan', 'ASC')
            ->order_by('id', 'ASC')
            ->get('tbl_game3d_pos')
            ->result_array();
    }

    /**
     * Ambil 1 pos berdasarkan ID.
     */
    public function get_pos_by_id($pos_id)
    {
        return $this->db->where('id', (int)$pos_id)->get('tbl_game3d_pos')->row_array();
    }

    /**
     * Menghitung koordinat 3D otomatis yang rapi melingkar di sekitar titik awal (0, 0).
     */
    public function get_auto_coordinates($misi_id, $urutan = null)
    {
        $existing = $this->get_pos_by_misi($misi_id);
        $index = ($urutan !== null && $urutan > 0) ? ((int)$urutan - 1) : count($existing);
        $presets = [
            ['x' => 0,   'z' => -16],
            ['x' => 17,  'z' => -8],
            ['x' => 15,  'z' => 14],
            ['x' => -15, 'z' => 14],
            ['x' => -18, 'z' => -7],
            ['x' => 0,   'z' => 23],
            ['x' => 24,  'z' => 4],
            ['x' => -24, 'z' => 4],
        ];
        if (isset($presets[$index])) {
            return $presets[$index];
        }
        $angle = ($index * 1.15) - (M_PI / 2);
        $radius = 16 + (($index % 3) * 4);
        return [
            'x' => round(cos($angle) * $radius, 1),
            'z' => round(sin($angle) * $radius, 1),
        ];
    }

    /**
     * Simpan atau perbarui pos target.
     */
    public function save_pos($data, $pos_id = null)
    {
        if (!empty($pos_id)) {
            $this->db->where('id', (int)$pos_id)->update('tbl_game3d_pos', $data);
            return (int)$pos_id;
        }
        $this->db->insert('tbl_game3d_pos', $data);
        return (int)$this->db->insert_id();
    }

    /**
     * Hapus 1 pos target.
     */
    public function delete_pos($pos_id)
    {
        $pos_id = (int)$pos_id;
        $this->db->where('pos_id', $pos_id)->delete('tbl_game3d_jawaban');
        $this->db->where('id', $pos_id)->delete('tbl_game3d_pos');
        return true;
    }

    /**
     * Buat misi contoh siap main dengan 4 pos target agar guru dapat langsung demo/adaptasi.
     */
    public function create_sample_misi($guru_id, $guru_nama, $jadwal = null, $mode_game = 'diorama')
    {
        $misi_data = [
            'kode_misi'         => $this->generate_kode_misi(),
            'judul'             => 'Simulasi Belajar 3D: Ekosistem & Energi Berkelanjutan (Contoh)',
            'deskripsi'         => 'Siswa menyelesaikan 4 target pembelajaran pada simulator 3D untuk memahami ekosistem, energi terbarukan, prinsip 3R, dan analisis solusi ramah lingkungan.',
            'tema_dunia'        => 'kampus',
            'mode_game'         => in_array($mode_game, ['diorama', 'eksplorasi'], true) ? $mode_game : 'diorama',
            'jadwal_id'         => $jadwal ? (int)$jadwal['id'] : null,
            'mapel_id'          => $jadwal ? (int)$jadwal['mapel_id'] : null,
            'rombel_id'         => $jadwal ? (int)$jadwal['rombel_id'] : null,
            'guru_id'           => $guru_id ? (int)$guru_id : null,
            'guru_nama'         => $guru_nama ?: 'Guru',
            'kkm'               => 75,
            'target_slot_nilai' => 'tugas1',
            'waktu_menit'       => 25,
            'max_percobaan'     => 3,
            'urutan_ketat'      => 0,
            'status'            => 'aktif',
        ];
        $misi_id = $this->save_misi($misi_data);

        $sample_pos = [
            [
                'misi_id'        => $misi_id,
                'urutan'         => 1,
                'judul_target'   => 'Pos 1: Peran Produsen di Ekosistem',
                'kompetensi'     => 'Mengidentifikasi komponen biotik produsen dalam rantai makanan',
                'tipe_tantangan' => 'pilihan_ganda',
                'materi_ringkas' => 'Produsen adalah organisme autotrof yang mampu membuat makanannya sendiri melalui fotosintesis dengan bantuan cahaya matahari, air, dan karbon dioksida. Contohnya tumbuhan hijau, alga, dan fitoplankton.',
                'pertanyaan'     => 'Manakah organisme berikut yang berperan sebagai produsen utama dalam ekosistem darat?',
                'opsi_a'         => 'Jamur dan bakteri pengurai',
                'opsi_b'         => 'Tumbuhan hijau yang berfotosintesis',
                'opsi_c'         => 'Belalang dan ulat pemakan daun',
                'opsi_d'         => 'Elang sebagai predator puncak',
                'jawaban_benar'  => 'B',
                'pembahasan'     => 'Tepat! Tumbuhan hijau mengubah energi matahari menjadi energi kimia melalui fotosintesis sehingga menjadi sumber energi dasar rantai makanan.',
                'bobot_skor'     => 25,
                'pos_x'          => 0,
                'pos_z'          => -16,
                'warna_marker'   => '#10b981',
                'ikon_objek'     => 'kristal',
            ],
            [
                'misi_id'        => $misi_id,
                'urutan'         => 2,
                'judul_target'   => 'Pos 2: Energi Terbarukan',
                'kompetensi'     => 'Menyebutkan proses atau sumber energi ramah lingkungan',
                'tipe_tantangan' => 'isian_singkat',
                'materi_ringkas' => 'Panel surya memanfaatkan energi cahaya dari matahari untuk menghasilkan listrik tanpa emisi gas rumah kaca. Energi yang terus tersedia di alam disebut energi terbarukan.',
                'pertanyaan'     => 'Sumber energi terbarukan utama yang ditangkap oleh panel surya berasal dari ... (tuliskan 1 kata)',
                'opsi_a'         => '',
                'opsi_b'         => '',
                'opsi_c'         => '',
                'opsi_d'         => '',
                'jawaban_benar'  => 'matahari,surya,cahaya matahari,sinar matahari',
                'pembahasan'     => 'Benar! Matahari (energi surya) adalah sumber energi terbarukan yang melimpah di Indonesia.',
                'bobot_skor'     => 25,
                'pos_x'          => 17,
                'pos_z'          => -6,
                'warna_marker'   => '#f59e0b',
                'ikon_objek'     => 'terminal',
            ],
            [
                'misi_id'        => $misi_id,
                'urutan'         => 3,
                'judul_target'   => 'Pos 3: Eksplorasi Prinsip 3R',
                'kompetensi'     => 'Memahami penerapan Reduce, Reuse, Recycle di lingkungan sekolah',
                'tipe_tantangan' => 'eksplorasi_materi',
                'materi_ringkas' => "Prinsip pengelolaan sampah berkelanjutan dikenal dengan 3R:\n1. Reduce: Mengurangi penggunaan barang sekali pakai (bawa tumbler).\n2. Reuse: Menggunakan kembali barang yang masih layak pakai.\n3. Recycle: Mendaur ulang limbah menjadi produk bermanfaat atau kompos.",
                'pertanyaan'     => 'Tuliskan 1 kebiasaan nyata 3R yang sudah atau akan kamu lakukan di sekolah minggu ini sebagai bukti penyelesaian target!',
                'opsi_a'         => '',
                'opsi_b'         => '',
                'opsi_c'         => '',
                'opsi_d'         => '',
                'jawaban_benar'  => '',
                'pembahasan'     => 'Target eksplorasi tuntas! Komitmen kecil yang konsisten membawa dampak besar bagi lingkungan sekolah.',
                'bobot_skor'     => 25,
                'pos_x'          => 13,
                'pos_z'          => 15,
                'warna_marker'   => '#3b82f6',
                'ikon_objek'     => 'buku',
            ],
            [
                'misi_id'        => $misi_id,
                'urutan'         => 4,
                'judul_target'   => 'Pos 4: Studi Kasus Hemat Energi Sekolah',
                'kompetensi'     => 'Menganalisis masalah pemborosan energi dan merumuskan solusi',
                'tipe_tantangan' => 'studi_kasus',
                'materi_ringkas' => 'Di beberapa ruang kelas, lampu dan kipas/AC sering tetap menyala saat jam istirahat atau setelah pulang sekolah sehingga tagihan listrik dan jejak karbon meningkat.',
                'pertanyaan'     => 'Usulkan minimal 2 langkah konkret yang dapat diterapkan pengurus kelas agar penggunaan listrik kelas lebih hemat dan terukur!',
                'opsi_a'         => '',
                'opsi_b'         => '',
                'opsi_c'         => '',
                'opsi_d'         => '',
                'jawaban_benar'  => '',
                'pembahasan'     => 'Analisis berhasil disimpan! Guru dapat meninjau jawabanmu dan menambahkan apresiasi atau koreksi nilai akhir.',
                'bobot_skor'     => 25,
                'pos_x'          => -15,
                'pos_z'          => 12,
                'warna_marker'   => '#8b5cf6',
                'ikon_objek'     => 'portal',
            ],
        ];

        foreach ($sample_pos as $p) {
            $this->save_pos($p);
        }

        return $misi_id;
    }

    /**
     * Mulai sesi baru atau lanjutkan sesi berjalan untuk siswa.
     */
    public function get_active_or_create_sesi($misi, $siswa_nim, $siswa_nama, $rombel_id, $rombel_nama, $force_new = false)
    {
        $misi_id = (int)$misi['id'];
        $pos_list = $this->get_pos_by_misi($misi_id);
        $total_target = count($pos_list);

        if (!$force_new) {
            $berjalan = $this->db->where('misi_id', $misi_id)
                ->where('siswa_nim', (string)$siswa_nim)
                ->where('status', 'berjalan')
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get('tbl_game3d_sesi')->row_array();
            if ($berjalan) {
                if ((int)$berjalan['total_target'] !== $total_target) {
                    $this->db->where('id', (int)$berjalan['id'])->update('tbl_game3d_sesi', ['total_target' => $total_target]);
                    $berjalan['total_target'] = $total_target;
                }
                return ['ok' => true, 'sesi' => $berjalan];
            }
        }

        $count_existing = (int)$this->db->where('misi_id', $misi_id)
            ->where('siswa_nim', (string)$siswa_nim)
            ->count_all_results('tbl_game3d_sesi');

        $max_try = (int)($misi['max_percobaan'] ?? 3);
        if ($max_try > 0 && $count_existing >= $max_try) {
            $last = $this->db->where('misi_id', $misi_id)
                ->where('siswa_nim', (string)$siswa_nim)
                ->order_by('nilai_akhir', 'DESC')
                ->limit(1)
                ->get('tbl_game3d_sesi')->row_array();
            return [
                'ok'      => false,
                'reason'  => 'max_attempts',
                'message' => 'Batas percobaan (' . $max_try . 'x) untuk misi ini sudah tercapai.',
                'sesi'    => $last,
            ];
        }

        $sesi_data = [
            'misi_id'        => $misi_id,
            'siswa_nim'      => (string)$siswa_nim,
            'siswa_nama'     => $siswa_nama ?: (string)$siswa_nim,
            'rombel_id'      => $rombel_id ? (int)$rombel_id : null,
            'rombel_nama'    => $rombel_nama ?: '',
            'percobaan_ke'   => $count_existing + 1,
            'target_selesai' => 0,
            'total_target'   => $total_target,
            'skor_otomatis'  => 0,
            'nilai_akhir'    => 0,
            'status'         => 'berjalan',
            'waktu_mulai'    => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('tbl_game3d_sesi', $sesi_data);
        $sesi_data['id'] = (int)$this->db->insert_id();

        return ['ok' => true, 'sesi' => $sesi_data];
    }

    public function get_sesi_by_id($sesi_id)
    {
        return $this->db->where('id', (int)$sesi_id)->get('tbl_game3d_sesi')->row_array();
    }

    /**
     * Ambil jawaban sesi terindeks berdasarkan pos_id.
     */
    public function get_jawaban_by_sesi($sesi_id)
    {
        $rows = $this->db->where('sesi_id', (int)$sesi_id)->get('tbl_game3d_jawaban')->result_array();
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r['pos_id']] = $r;
        }
        return $map;
    }

    /**
     * Evaluasi dan simpan jawaban siswa pada 1 pos target, lalu hitung ulang skor sesi.
     */
    public function submit_pos_jawaban($sesi, $pos, $jawaban_raw)
    {
        $sesi_id = (int)$sesi['id'];
        $misi_id = (int)$sesi['misi_id'];
        $pos_id  = (int)$pos['id'];
        $bobot   = max(1, (float)$pos['bobot_skor']);
        $jawaban = trim((string)$jawaban_raw);

        // Cek apakah pos ini sudah pernah diselesaikan pada sesi ini
        $existing = $this->db->where('sesi_id', $sesi_id)->where('pos_id', $pos_id)->get('tbl_game3d_jawaban')->row_array();
        if ($existing) {
            $recalc = $this->recalculate_sesi($sesi_id);
            return [
                'already_answered' => true,
                'is_benar'         => (int)$existing['is_benar'] === 1,
                'skor_diperoleh'   => (float)$existing['skor_diperoleh'],
                'skor_maks'        => (float)$existing['skor_maks'],
                'pembahasan'       => (string)($pos['pembahasan'] ?? ''),
                'sesi'             => $recalc,
            ];
        }

        $tipe = $pos['tipe_tantangan'];
        $is_benar = 0;
        $skor_diperoleh = 0.0;

        if ($tipe === 'pilihan_ganda') {
            $kunci = strtoupper(trim((string)$pos['jawaban_benar']));
            if (strtoupper($jawaban) === $kunci && $kunci !== '') {
                $is_benar = 1;
                $skor_diperoleh = $bobot;
            }
        } elseif ($tipe === 'isian_singkat') {
            $kunci_list = array_filter(array_map('trim', explode(',', mb_strtolower((string)$pos['jawaban_benar']))));
            $ans_low = mb_strtolower($jawaban);
            foreach ($kunci_list as $k) {
                if ($k !== '' && ($ans_low === $k || (mb_strlen($k) >= 4 && mb_strpos($ans_low, $k) !== false))) {
                    $is_benar = 1;
                    $skor_diperoleh = $bobot;
                    break;
                }
            }
        } elseif ($tipe === 'eksplorasi_materi') {
            if (mb_strlen($jawaban) >= 3) {
                $is_benar = 1;
                $skor_diperoleh = $bobot;
            }
        } elseif ($tipe === 'studi_kasus') {
            $len = mb_strlen($jawaban);
            if ($len >= 15) {
                $is_benar = 1;
                // Skor awal otomatis 85% bobot, guru dapat menyempurnakan hingga 100% di rekap
                $skor_diperoleh = round($bobot * 0.85, 2);
            } elseif ($len >= 5) {
                $is_benar = 1;
                $skor_diperoleh = round($bobot * 0.60, 2);
            }
        }

        $this->db->insert('tbl_game3d_jawaban', [
            'sesi_id'        => $sesi_id,
            'misi_id'        => $misi_id,
            'pos_id'         => $pos_id,
            'siswa_nim'      => (string)$sesi['siswa_nim'],
            'jawaban_siswa'  => $jawaban,
            'is_benar'       => $is_benar,
            'skor_diperoleh' => $skor_diperoleh,
            'skor_maks'      => $bobot,
            'waktu_jawab'    => date('Y-m-d H:i:s'),
        ]);

        $recalc = $this->recalculate_sesi($sesi_id);

        return [
            'already_answered' => false,
            'is_benar'         => ($is_benar === 1),
            'skor_diperoleh'   => $skor_diperoleh,
            'skor_maks'        => $bobot,
            'pembahasan'       => (string)($pos['pembahasan'] ?? ''),
            'sesi'             => $recalc,
        ];
    }

    /**
     * Hitung ulang skor otomatis (skala 0-100) & status penyelesaian sesi.
     */
    public function recalculate_sesi($sesi_id, $force_finish = false)
    {
        $sesi = $this->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            return null;
        }
        $pos_list = $this->get_pos_by_misi($sesi['misi_id']);
        $total_target = count($pos_list);
        $total_bobot = 0.0;
        foreach ($pos_list as $p) {
            $total_bobot += max(1, (float)$p['bobot_skor']);
        }

        $jawabans = $this->db->where('sesi_id', (int)$sesi_id)->get('tbl_game3d_jawaban')->result_array();
        $target_selesai = count($jawabans);
        $sum_diperoleh = 0.0;
        foreach ($jawabans as $j) {
            $sum_diperoleh += (float)$j['skor_diperoleh'];
        }

        $skor_otomatis = $total_bobot > 0 ? round(($sum_diperoleh / $total_bobot) * 100, 2) : 0.0;
        if ($skor_otomatis > 100) {
            $skor_otomatis = 100.0;
        }

        $nilai_akhir = ($sesi['nilai_guru'] !== null && $sesi['nilai_guru'] !== '')
            ? (float)$sesi['nilai_guru']
            : $skor_otomatis;

        $is_complete = $force_finish || ($total_target > 0 && $target_selesai >= $total_target);
        $update = [
            'target_selesai' => $target_selesai,
            'total_target'   => $total_target,
            'skor_otomatis'  => $skor_otomatis,
            'nilai_akhir'    => $nilai_akhir,
        ];

        if ($is_complete && $sesi['status'] !== 'selesai') {
            $now = date('Y-m-d H:i:s');
            $durasi = max(1, strtotime($now) - strtotime($sesi['waktu_mulai']));
            $update['status'] = 'selesai';
            $update['waktu_selesai'] = $now;
            $update['durasi_detik'] = $durasi;
        }

        $this->db->where('id', (int)$sesi_id)->update('tbl_game3d_sesi', $update);
        return $this->get_sesi_by_id($sesi_id);
    }

    /**
     * Rekap nilai seluruh siswa pada 1 misi (menggabungkan daftar siswa rombel + peserta misi).
     */
    public function get_rekap_misi($misi)
    {
        $misi_id = (int)$misi['id'];
        $kkm = (int)($misi['kkm'] ?? 75);

        // Ambil seluruh sesi misi, lalu ambil sesi terbaik per siswa (utamakan selesai & nilai_akhir tertinggi)
        $all_sesi = $this->db->where('misi_id', $misi_id)
            ->order_by("CASE WHEN status = 'selesai' THEN 0 ELSE 1 END ASC, nilai_akhir DESC, id DESC", '', false)
            ->get('tbl_game3d_sesi')->result_array();

        $best_by_nim = [];
        $attempts_by_nim = [];
        foreach ($all_sesi as $s) {
            $nim = (string)$s['siswa_nim'];
            $attempts_by_nim[$nim] = ($attempts_by_nim[$nim] ?? 0) + 1;
            if (!isset($best_by_nim[$nim])) {
                $best_by_nim[$nim] = $s;
            }
        }

        $rows = [];
        $seen_nim = [];

        // Jika misi terikat rombel, muat seluruh siswa rombel agar guru juga tahu siapa yang belum mengerjakan
        if (!empty($misi['rombel_id'])) {
            $this->load->model('Siswa_model');
            $siswa_kelas = $this->Siswa_model->get_siswa_by_kelas((int)$misi['rombel_id']);
            if (is_array($siswa_kelas)) {
                foreach ($siswa_kelas as $sk) {
                    $nim = is_array($sk) ? ($sk['nim'] ?? '') : ($sk->nim ?? '');
                    $nama = is_array($sk) ? ($sk['nama'] ?? '') : ($sk->nama ?? '');
                    if ($nim === '') continue;
                    $seen_nim[$nim] = true;
                    $sesi = $best_by_nim[$nim] ?? null;
                    $rows[] = $this->_format_rekap_row($nim, $nama, $misi['rombel_nama'] ?? '', $sesi, $attempts_by_nim[$nim] ?? 0, $kkm);
                }
            }
        }

        // Tambahkan peserta lain (mis. misi lintas kelas atau siswa luar rombel)
        foreach ($best_by_nim as $nim => $sesi) {
            if (isset($seen_nim[$nim])) continue;
            $rows[] = $this->_format_rekap_row($nim, $sesi['siswa_nama'] ?: $nim, $sesi['rombel_nama'] ?: '-', $sesi, $attempts_by_nim[$nim] ?? 1, $kkm);
        }

        usort($rows, function ($a, $b) {
            return strcasecmp($a['nama'], $b['nama']);
        });

        return $rows;
    }

    private function _format_rekap_row($nim, $nama, $rombel_nama, $sesi, $attempts, $kkm)
    {
        $nilai_akhir = $sesi ? (float)$sesi['nilai_akhir'] : null;
        $status_kerja = 'belum';
        if ($sesi) {
            $status_kerja = $sesi['status'];
        }
        return [
            'nim'             => $nim,
            'nama'            => $nama,
            'rombel_nama'     => $rombel_nama,
            'sesi_id'         => $sesi ? (int)$sesi['id'] : null,
            'percobaan'       => (int)$attempts,
            'target_selesai'  => $sesi ? (int)$sesi['target_selesai'] : 0,
            'total_target'    => $sesi ? (int)$sesi['total_target'] : 0,
            'skor_otomatis'   => $sesi ? (float)$sesi['skor_otomatis'] : null,
            'nilai_guru'      => ($sesi && $sesi['nilai_guru'] !== null) ? (float)$sesi['nilai_guru'] : null,
            'nilai_akhir'     => $nilai_akhir,
            'catatan_guru'    => $sesi ? (string)($sesi['catatan_guru'] ?? '') : '',
            'durasi_detik'    => $sesi ? (int)$sesi['durasi_detik'] : 0,
            'status'          => $status_kerja,
            'is_tuntas'       => ($status_kerja === 'selesai' && $nilai_akhir !== null && $nilai_akhir >= $kkm),
            'synced_to_nilai' => $sesi ? ((int)$sesi['synced_to_nilai'] === 1) : false,
            'synced_at'       => $sesi ? $sesi['synced_at'] : null,
            'waktu_selesai'   => $sesi ? $sesi['waktu_selesai'] : null,
        ];
    }

    /**
     * Detail jawaban siswa per pos untuk diperiksa guru.
     */
    public function get_detail_sesi_jawaban($sesi_id)
    {
        $sesi = $this->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            return null;
        }
        $pos_list = $this->get_pos_by_misi($sesi['misi_id']);
        $jawabans = $this->get_jawaban_by_sesi($sesi_id);

        $items = [];
        foreach ($pos_list as $p) {
            $pid = (int)$p['id'];
            $j = $jawabans[$pid] ?? null;
            $items[] = [
                'urutan'         => (int)$p['urutan'],
                'judul_target'   => $p['judul_target'],
                'kompetensi'     => $p['kompetensi'],
                'tipe_tantangan' => $p['tipe_tantangan'],
                'pertanyaan'     => $p['pertanyaan'],
                'jawaban_benar'  => $p['jawaban_benar'],
                'bobot_skor'     => (float)$p['bobot_skor'],
                'jawaban_siswa'  => $j ? $j['jawaban_siswa'] : null,
                'is_benar'       => $j ? ((int)$j['is_benar'] === 1) : false,
                'skor_diperoleh' => $j ? (float)$j['skor_diperoleh'] : 0,
                'waktu_jawab'    => $j ? $j['waktu_jawab'] : null,
            ];
        }

        return [
            'sesi'  => $sesi,
            'items' => $items,
        ];
    }

    /**
     * Guru memperbarui nilai akhir (penilaian manual / penyesuaian) dan catatan umpan balik.
     */
    public function update_nilai_guru($sesi_id, $nilai_guru, $catatan_guru = '')
    {
        $sesi = $this->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            return false;
        }

        $update = ['catatan_guru' => trim((string)$catatan_guru)];
        if ($nilai_guru === '' || $nilai_guru === null) {
            $update['nilai_guru'] = null;
            $update['nilai_akhir'] = (float)$sesi['skor_otomatis'];
        } else {
            $val = max(0, min(100, round((float)$nilai_guru, 2)));
            $update['nilai_guru'] = $val;
            $update['nilai_akhir'] = $val;
        }

        $this->db->where('id', (int)$sesi_id)->update('tbl_game3d_sesi', $update);
        return true;
    }

    /**
     * Sinkronkan nilai akhir siswa yang sudah menyelesaikan misi ke tbl_nilai_mapel.
     */
    public function sync_to_nilai_mapel($misi, $slot_kolom, $jadwal_id_override = null)
    {
        $valid_slots = array_keys($this->get_slot_nilai_options());
        if (!in_array($slot_kolom, $valid_slots, true)) {
            return ['ok' => false, 'message' => 'Kolom target nilai tidak valid.'];
        }

        $jadwal_id = !empty($jadwal_id_override) ? (int)$jadwal_id_override : (int)($misi['jadwal_id'] ?? 0);
        if ($jadwal_id <= 0) {
            return ['ok' => false, 'message' => 'Pilih Jadwal Mapel terlebih dahulu agar nilai dapat disinkronkan ke daftar nilai guru.'];
        }

        if (!$this->db->table_exists('tbl_nilai_mapel')) {
            return ['ok' => false, 'message' => 'Tabel tbl_nilai_mapel tidak ditemukan di database.'];
        }

        if (!$this->db->field_exists($slot_kolom, 'tbl_nilai_mapel')) {
            return ['ok' => false, 'message' => "Kolom {$slot_kolom} belum tersedia pada tbl_nilai_mapel."];
        }

        $rekap = $this->get_rekap_misi($misi);
        $batch = [];
        $sesi_ids = [];
        foreach ($rekap as $r) {
            if (!empty($r['sesi_id']) && $r['nilai_akhir'] !== null && ($r['status'] === 'selesai' || $r['target_selesai'] > 0)) {
                $batch[] = [
                    'jadwal_id'  => $jadwal_id,
                    'siswa_nim'  => $r['nim'],
                    $slot_kolom  => round((float)$r['nilai_akhir']),
                ];
                $sesi_ids[] = (int)$r['sesi_id'];
            }
        }

        if (empty($batch)) {
            return ['ok' => false, 'message' => 'Belum ada nilai siswa yang dapat disinkronkan.'];
        }

        $this->load->model('Nilai_mapel_model');
        $synced = $this->Nilai_mapel_model->simpan_nilai($batch);

        if (!empty($sesi_ids)) {
            $this->db->where_in('id', $sesi_ids)->update('tbl_game3d_sesi', [
                'synced_to_nilai' => 1,
                'synced_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        // Perbarui slot & jadwal default pada misi
        $this->db->where('id', (int)$misi['id'])->update('tbl_game3d_misi', [
            'jadwal_id'         => $jadwal_id,
            'target_slot_nilai' => $slot_kolom,
        ]);

        return [
            'ok'      => true,
            'count'   => $synced,
            'message' => "Berhasil menyinkronkan {$synced} nilai siswa ke kolom " . strtoupper($slot_kolom) . " pada Nilai Mapel.",
        ];
    }

    /**
     * Ambil papan peringkat siswa untuk 1 misi (untuk HUD Peringkat & HP Belajar).
     */
    public function get_leaderboard_misi($misi_id, $limit = 15)
    {
        $rows = $this->db->query("
            SELECT siswa_nim,
                   MAX(siswa_nama) AS siswa_nama,
                   MAX(rombel_nama) AS rombel_nama,
                   MAX(nilai_akhir) AS best_nilai,
                   MAX(target_selesai) AS target_selesai,
                   MIN(CASE WHEN durasi_detik > 0 THEN durasi_detik ELSE 99999 END) AS best_durasi
            FROM tbl_game3d_sesi
            WHERE misi_id = ?
            GROUP BY siswa_nim
            ORDER BY best_nilai DESC, target_selesai DESC, best_durasi ASC
            LIMIT ?
        ", [(int)$misi_id, (int)$limit])->result_array();

        $rank = 1;
        foreach ($rows as &$r) {
            $r['rank'] = $rank++;
            $r['best_nilai'] = round((float)$r['best_nilai'], 1);
            $r['target_selesai'] = (int)$r['target_selesai'];
        }
        unset($r);
        return $rows;
    }
}

