<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kreasi_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensure_tables();
    }

    /**
     * Pastikan tabel-tabel Tim Kreasi tersedia di database.
     */
    public function ensure_tables()
    {
        if (!$this->db->table_exists('tbl_kreasi_anggota')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tbl_kreasi_anggota` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `username` VARCHAR(64) NOT NULL,
                    `nama` VARCHAR(150) NOT NULL,
                    `jabatan_tim` VARCHAR(100) NOT NULL DEFAULT 'Anggota Tim Kreasi',
                    `tipe_user` VARCHAR(30) NOT NULL DEFAULT 'guru',
                    `is_koordinator` TINYINT(1) NOT NULL DEFAULT 0,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_username` (`username`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('tbl_kreasi_editorial')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tbl_kreasi_editorial` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `judul` VARCHAR(255) NOT NULL,
                    `deskripsi` TEXT NULL,
                    `tanggal_tayang` DATE NOT NULL,
                    `jam_tayang` TIME NULL,
                    `tanggal_deadline` DATE NULL,
                    `platform` VARCHAR(50) NOT NULL DEFAULT 'Instagram',
                    `format_konten` VARCHAR(50) NOT NULL DEFAULT 'Feed / Carousel',
                    `kategori` VARCHAR(50) NOT NULL DEFAULT 'Kegiatan Sekolah',
                    `status` VARCHAR(30) NOT NULL DEFAULT 'ide',
                    `prioritas` VARCHAR(20) NOT NULL DEFAULT 'sedang',
                    `pic_username` VARCHAR(64) NULL,
                    `pic_nama` VARCHAR(150) NULL,
                    `link_aset` VARCHAR(500) NULL,
                    `link_publikasi` VARCHAR(500) NULL,
                    `catatan_revisi` TEXT NULL,
                    `created_by` VARCHAR(64) NULL,
                    `created_by_name` VARCHAR(150) NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_tanggal_tayang` (`tanggal_tayang`),
                    KEY `idx_status` (`status`),
                    KEY `idx_platform` (`platform`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('tbl_kreasi_request')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tbl_kreasi_request` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `judul` VARCHAR(255) NOT NULL,
                    `deskripsi` TEXT NULL,
                    `tanggal_kebutuhan` DATE NOT NULL,
                    `platform` VARCHAR(50) NOT NULL DEFAULT 'Instagram',
                    `format_konten` VARCHAR(50) NOT NULL DEFAULT 'Feed / Carousel',
                    `kategori` VARCHAR(50) NOT NULL DEFAULT 'Kegiatan Sekolah',
                    `link_materi` VARCHAR(500) NULL,
                    `pemohon_username` VARCHAR(64) NOT NULL,
                    `pemohon_nama` VARCHAR(150) NOT NULL,
                    `pemohon_peran` VARCHAR(50) NOT NULL DEFAULT 'Siswa',
                    `status_approval` VARCHAR(20) NOT NULL DEFAULT 'pending',
                    `catatan_approval` TEXT NULL,
                    `approved_by` VARCHAR(64) NULL,
                    `approved_by_name` VARCHAR(150) NULL,
                    `approved_at` DATETIME NULL,
                    `editorial_id` INT(11) NULL,
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_status_approval` (`status_approval`),
                    KEY `idx_pemohon` (`pemohon_username`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }
    }

    public function get_member($username)
    {
        if (empty($username)) {
            return null;
        }
        return $this->db->get_where('tbl_kreasi_anggota', ['username' => $username])->row();
    }

    public function is_member($username)
    {
        return (bool) $this->get_member($username);
    }

    public function is_coordinator($username)
    {
        $m = $this->get_member($username);
        return $m && (int) $m->is_koordinator === 1;
    }

    public function get_anggota()
    {
        return $this->db
            ->order_by('is_koordinator', 'DESC')
            ->order_by('nama', 'ASC')
            ->get('tbl_kreasi_anggota')
            ->result();
    }

    public function add_anggota($data)
    {
        $existing = $this->get_member($data['username']);
        if ($existing) {
            $this->db->where('id', $existing->id)->update('tbl_kreasi_anggota', [
                'nama'           => $data['nama'],
                'jabatan_tim'    => $data['jabatan_tim'],
                'tipe_user'      => $data['tipe_user'],
                'is_koordinator' => $data['is_koordinator'],
            ]);
            return $existing->id;
        }
        $this->db->insert('tbl_kreasi_anggota', $data);
        return $this->db->insert_id();
    }

    public function remove_anggota($id)
    {
        return $this->db->delete('tbl_kreasi_anggota', ['id' => (int) $id]);
    }

    /**
     * Cari user (guru, siswa aktif, atau staff/admin) untuk ditambahkan ke Tim Kreasi.
     */
    public function search_users($keyword = '')
    {
        $keyword = trim((string) $keyword);
        $results = [];

        // 1. Cari dari Guru
        $this->db->select('u.username, COALESCE(g.guru_namalengkap, u.username) AS nama, u.level');
        $this->db->from('users u');
        $this->db->join('tbl_guru g', 'u.username = g.guru_nip', 'left');
        $this->db->where_in('u.level', ['guru', 'admin', 'administrator', 'superadmin', 'kepsek']);
        if ($keyword !== '') {
            $this->db->group_start()
                ->like('u.username', $keyword)
                ->or_like('g.guru_namalengkap', $keyword)
                ->group_end();
        }
        $this->db->limit(15);
        foreach ($this->db->get()->result() as $row) {
            $results[$row->username] = [
                'username'  => $row->username,
                'nama'      => $row->nama,
                'tipe_user' => $row->level ?: 'guru',
            ];
        }

        // 2. Cari dari Siswa aktif
        $this->db->select('u.username, s.nama, r.rombel_nama');
        $this->db->from('users u');
        $this->db->join('tbl_siswa s', 'u.username = s.nim');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('u.level', 'siswa');
        $this->db->where('s.status', '1');
        if ($keyword !== '') {
            $this->db->group_start()
                ->like('u.username', $keyword)
                ->or_like('s.nama', $keyword)
                ->group_end();
        }
        $this->db->limit(15);
        foreach ($this->db->get()->result() as $row) {
            $label_kelas = !empty($row->rombel_nama) ? ' (' . $row->rombel_nama . ')' : '';
            $results[$row->username] = [
                'username'  => $row->username,
                'nama'      => $row->nama . $label_kelas,
                'tipe_user' => 'siswa',
            ];
        }

        return array_values($results);
    }

    public function get_editorial($filters = [])
    {
        if (!empty($filters['bulan']) && !empty($filters['tahun'])) {
            $start = sprintf('%04d-%02d-01', (int) $filters['tahun'], (int) $filters['bulan']);
            $end = date('Y-m-t', strtotime($start));
            $this->db->where('tanggal_tayang >=', $start);
            $this->db->where('tanggal_tayang <=', $end);
        }

        if (!empty($filters['platform']) && $filters['platform'] !== 'semua') {
            $this->db->where('platform', $filters['platform']);
        }
        if (!empty($filters['status']) && $filters['status'] !== 'semua') {
            $this->db->where('status', $filters['status']);
        }
        if (!empty($filters['pic_username']) && $filters['pic_username'] !== 'semua') {
            $this->db->where('pic_username', $filters['pic_username']);
        }
        if (!empty($filters['search'])) {
            $q = trim($filters['search']);
            $this->db->group_start()
                ->like('judul', $q)
                ->or_like('deskripsi', $q)
                ->or_like('pic_nama', $q)
                ->group_end();
        }

        return $this->db
            ->order_by('tanggal_tayang', 'ASC')
            ->order_by('jam_tayang', 'ASC')
            ->order_by('id', 'ASC')
            ->get('tbl_kreasi_editorial')
            ->result();
    }

    public function get_editorial_by_id($id)
    {
        return $this->db->get_where('tbl_kreasi_editorial', ['id' => (int) $id])->row();
    }

    public function get_stats($bulan, $tahun)
    {
        $start = sprintf('%04d-%02d-01', (int) $tahun, (int) $bulan);
        $end = date('Y-m-t', strtotime($start));

        $rows = $this->db
            ->select('status, COUNT(*) AS total')
            ->where('tanggal_tayang >=', $start)
            ->where('tanggal_tayang <=', $end)
            ->group_by('status')
            ->get('tbl_kreasi_editorial')
            ->result();

        $stats = [
            'total'       => 0,
            'ide'         => 0,
            'produksi'    => 0,
            'review'      => 0,
            'siap_tayang' => 0,
            'terbit'      => 0,
        ];

        foreach ($rows as $r) {
            $st = $r->status;
            $cnt = (int) $r->total;
            if (isset($stats[$st])) {
                $stats[$st] = $cnt;
            }
            $stats['total'] += $cnt;
        }

        return $stats;
    }

    public function save_editorial($data, $id = null)
    {
        if ($id) {
            $this->db->where('id', (int) $id)->update('tbl_kreasi_editorial', $data);
            return (int) $id;
        }
        $this->db->insert('tbl_kreasi_editorial', $data);
        return $this->db->insert_id();
    }

    public function update_status($id, $status)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update('tbl_kreasi_editorial', ['status' => $status]);
    }

    public function delete_editorial($id)
    {
        return $this->db->delete('tbl_kreasi_editorial', ['id' => (int) $id]);
    }

    /**
     * Ambil daftar hari besar nasional, pendidikan, dan hari libur resmi
     * untuk bulan & tahun tertentu (gabungan preset lokal + API libur nasional).
     *
     * @return array<string, array<int, array{nama: string, jenis: string}>>
     */
    public function get_hari_besar_bulan($bulan, $tahun)
    {
        $bulan = (int) $bulan;
        $tahun = (int) $tahun;
        $prefix = sprintf('%04d-%02d-', $tahun, $bulan);
        $result = [];

        $add_item = function ($date, $nama, $jenis) use (&$result) {
            if (!isset($result[$date])) {
                $result[$date] = [];
            }
            foreach ($result[$date] as $existing) {
                if (strcasecmp($existing['nama'], $nama) === 0) {
                    return;
                }
            }
            $result[$date][] = [
                'nama'  => $nama,
                'jenis' => $jenis,
            ];
        };

        // 1. Preset Hari Besar Nasional, Pendidikan, & Sekolah (tetap setiap tahun)
        $presets = [
            '01-10' => 'Hari Gerakan Satu Juta Pohon',
            '01-25' => 'Hari Gizi Nasional',
            '02-09' => 'Hari Pers Nasional',
            '02-21' => 'Hari Peduli Sampah Nasional',
            '03-08' => 'Hari Perempuan Internasional',
            '03-21' => 'Hari Hutan & Puisi Sedunia',
            '03-22' => 'Hari Air Sedunia',
            '03-24' => 'Hari Bandung Lautan Api',
            '03-30' => 'Hari Film Nasional',
            '04-02' => 'Hari Buku Anak Sedunia',
            '04-21' => 'Hari Kartini',
            '04-22' => 'Hari Bumi',
            '04-23' => 'Hari Buku Sedunia',
            '05-02' => 'Hari Pendidikan Nasional',
            '05-17' => 'Hari Buku Nasional',
            '05-20' => 'Hari Kebangkitan Nasional',
            '05-31' => 'Hari Tanpa Tembakau Sedunia',
            '06-01' => 'Hari Lahir Pancasila',
            '06-05' => 'Hari Lingkungan Hidup Sedunia',
            '07-23' => 'Hari Anak Nasional',
            '08-14' => 'Hari Pramuka',
            '08-17' => 'Hari Kemerdekaan RI',
            '09-08' => 'Hari Literasi Internasional',
            '09-09' => 'Hari Olahraga Nasional',
            '09-17' => 'Hari Palang Merah Indonesia',
            '10-01' => 'Hari Kesaktian Pancasila',
            '10-02' => 'Hari Batik Nasional',
            '10-05' => 'Hari TNI',
            '10-22' => 'Hari Santri Nasional',
            '10-28' => 'Hari Sumpah Pemuda',
            '11-10' => 'Hari Pahlawan',
            '11-12' => 'Hari Kesehatan Nasional',
            '11-25' => 'Hari Guru Nasional',
            '12-01' => 'Hari AIDS Sedunia',
            '12-09' => 'Hari Antikorupsi Sedunia',
            '12-10' => 'Hari Hak Asasi Manusia',
            '12-22' => 'Hari Ibu',
        ];

        $mm_prefix = sprintf('%02d-', $bulan);
        foreach ($presets as $mm_dd => $nama) {
            if (strpos($mm_dd, $mm_prefix) === 0) {
                $date = sprintf('%04d-%s', $tahun, $mm_dd);
                $jenis = ($mm_dd === '08-17' || $mm_dd === '06-01') ? 'libur' : 'peringatan';
                $add_item($date, $nama, $jenis);
            }
        }

        // 2. Data Libur Nasional & Cuti Bersama dari API publik (dengan cache lokal 7 hari)
        $api_data = $this->_fetch_national_holidays_cached();
        if (is_array($api_data)) {
            foreach ($api_data as $date => $info) {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date)) {
                    continue;
                }
                if (strpos($date, $prefix) !== 0 || !is_array($info)) {
                    continue;
                }
                if (!empty($info['summary']) && is_array($info['summary'])) {
                    $nama = trim((string) $info['summary'][0]);
                    if ($nama !== '') {
                        $is_holiday = !empty($info['holiday']);
                        $add_item($date, $nama, $is_holiday ? 'libur' : 'peringatan');
                    }
                }
            }
        }

        return $result;
    }

    private function _fetch_national_holidays_cached()
    {
        $cache_file = APPPATH . 'cache/hari_libur_id.json';
        $cache_ttl = 7 * 86400; // 7 hari

        if (is_file($cache_file) && (time() - filemtime($cache_file)) < $cache_ttl) {
            $cached = @file_get_contents($cache_file);
            $decoded = json_decode((string) $cached, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        $url = 'https://raw.githubusercontent.com/guangrei/APIHariLibur_V2/main/calendar.min.json';
        $raw = null;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 4,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'SASTI-Kreasi-Calendar/1.0',
            ]);
            $res = @curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && is_string($res) && $res !== '') {
                $raw = $res;
            }
        }

        if ($raw === null) {
            $ctx = stream_context_create(['http' => ['timeout' => 4]]);
            $res = @file_get_contents($url, false, $ctx);
            if (is_string($res) && $res !== '') {
                $raw = $res;
            }
        }

        if ($raw !== null) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                @file_put_contents($cache_file, $raw);
                return $decoded;
            }
        }

        // Fallback ke cache lama jika gagal fetch
        if (is_file($cache_file)) {
            $cached = @file_get_contents($cache_file);
            $decoded = json_decode((string) $cached, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    // =========================================================
    // PENGAJUAN & APPROVAL KONTEN (PEMBINA / ORANG TUA / SISWA)
    // =========================================================

    public function create_request($data)
    {
        $this->db->insert('tbl_kreasi_request', $data);
        return $this->db->insert_id();
    }

    public function get_requests($status = null, $pemohon_username = null)
    {
        $this->db->select('r.*, e.status AS editorial_status, e.tanggal_tayang AS editorial_tanggal, e.link_publikasi');
        $this->db->from('tbl_kreasi_request r');
        $this->db->join('tbl_kreasi_editorial e', 'r.editorial_id = e.id', 'left');
        if ($status && $status !== 'semua') {
            $this->db->where('r.status_approval', $status);
        }
        if ($pemohon_username) {
            $this->db->where('r.pemohon_username', $pemohon_username);
        }
        $this->db->order_by("FIELD(r.status_approval, 'pending', 'approved', 'rejected')", '', false);
        $this->db->order_by('r.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_request_by_id($id)
    {
        return $this->db->get_where('tbl_kreasi_request', ['id' => (int) $id])->row();
    }

    public function count_pending_requests()
    {
        return (int) $this->db->where('status_approval', 'pending')->count_all_results('tbl_kreasi_request');
    }

    public function approve_request($request_id, $editorial_data, $approver_username, $approver_name, $catatan = '')
    {
        $this->db->trans_start();
        $this->db->insert('tbl_kreasi_editorial', $editorial_data);
        $editorial_id = $this->db->insert_id();

        $this->db->where('id', (int) $request_id)->update('tbl_kreasi_request', [
            'status_approval'  => 'approved',
            'catatan_approval' => $catatan,
            'approved_by'      => $approver_username,
            'approved_by_name' => $approver_name,
            'approved_at'      => date('Y-m-d H:i:s'),
            'editorial_id'     => $editorial_id,
        ]);
        $this->db->trans_complete();
        return $this->db->trans_status() ? $editorial_id : false;
    }

    public function reject_request($request_id, $approver_username, $approver_name, $catatan = '')
    {
        return $this->db->where('id', (int) $request_id)->update('tbl_kreasi_request', [
            'status_approval'  => 'rejected',
            'catatan_approval' => $catatan,
            'approved_by'      => $approver_username,
            'approved_by_name' => $approver_name,
            'approved_at'      => date('Y-m-d H:i:s'),
        ]);
    }
}
