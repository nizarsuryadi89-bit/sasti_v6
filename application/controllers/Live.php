<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Live 3D Monitoring Sekolah & KBM — SASTI v6
 * SMAN 4 Tasikmalaya (Layout berbasis peta satelit Jl. Riung Asih - Jl. Sireret 2)
 *
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 */
class Live extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'date']);
        $this->load->model('Sekolah_model');
    }

    private function _is_internal_user()
    {
        if (!$this->session->userdata('user_id')) {
            return false;
        }
        $level = strtolower((string) ($this->session->userdata('level') ?: ''));
        $role  = strtolower((string) ($this->session->userdata('current_role') ?: ''));
        $allowed = ['administrator', 'superadmin', 'admin', 'guru', 'guru_umum', 'operator', 'wakasek', 'kepsek', 'kurikulum', 'walikelas', 'bk', 'admin_sarpras', 'petugas_sarpras', 'viewer_sarpras'];
        return in_array($level, $allowed, true) || in_array($role, $allowed, true);
    }

    /**
     * Halaman Utama Live 3D Monitoring (Mode Publik / Dashboard Pimpinan)
     */
    public function index()
    {
        $this->_ensure_checkin_table();
        $is_internal = $this->_is_internal_user();
        $user_id = $this->session->userdata('user_id');
        $my_checkin = null;
        if ($user_id && $this->db->table_exists('tbl_ruangan_checkin')) {
            $my_checkin = $this->db->where('user_id', (int) $user_id)
                ->where('status', 'aktif')
                ->where('expired_at >=', date('Y-m-d H:i:s'))
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get('tbl_ruangan_checkin')->row_array();
        }

        $data['is_logged_in']        = (bool) $user_id;
        $data['is_internal_live']    = $is_internal;
        $manage_roles = ['administrator', 'admin', 'superadmin', 'admin_sarpras', 'petugas_sarpras'];
        $data['can_manage_sarpras']  = in_array(strtolower((string) ($this->session->userdata('current_role') ?: '')), $manage_roles, true)
            || in_array(strtolower((string) ($this->session->userdata('level') ?: '')), ['administrator', 'admin', 'superadmin'], true);
        $data['my_active_checkin']   = $my_checkin;
        $data['checkin_target_room'] = trim((string) $this->input->get('checkin_room', true));
        $data['user_nama']           = $this->session->userdata('nama') ?: 'Pengunjung Publik';
        $data['user_level']          = $this->session->userdata('level') ?: 'publik';
        $data['today']               = date('Y-m-d');
        $data['now_time']            = date('H:i');
        $data['sekolah']             = $this->Sekolah_model->get_sekolah_data()->row();

        $this->load->view('live/index', $data);
    }

    /**
     * Halaman Cetak QR Code Seluruh Ruangan (Admin / Staf Internal)
     */
    public function qr_ruangan()
    {
        if (!$this->_is_internal_user()) {
            redirect('auth');
            return;
        }
        $ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        if (!$ta) {
            $ta = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->row();
        }
        $this->db->select('r.rombel_id, r.rombel_nama, r.kelas');
        $this->db->from('tbl_rombel r');
        if ($ta) $this->db->where('r.tahun_id', $ta->tahun_id);
        $this->db->order_by("FIELD(r.kelas, 'X', 'XI', 'XII')", '', FALSE);
        $this->db->order_by('r.no_urut', 'ASC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $rombels = $this->db->get()->result_array();

        $rooms = [];
        foreach ($rombels as $idx => $rb) {
            $lok = $this->_map_rombel_to_exact_layout($rb['rombel_nama'], $idx);
            $rooms[] = [
                'nama'     => $rb['rombel_nama'],
                'kategori' => 'Kelas ' . $rb['kelas'],
                'lantai'   => $lok['lantai'],
                'gedung'   => ucfirst($lok['gedung']),
                'url'      => base_url('live/checkin?room=' . urlencode($rb['rombel_nama'])),
            ];
        }
        foreach ($this->_get_campus_facilities() as $fac) {
            $rooms[] = [
                'nama'     => $fac['label'],
                'kategori' => 'Fasilitas / Ruangan',
                'lantai'   => $fac['lantai'],
                'gedung'   => 'Kampus',
                'url'      => base_url('live/checkin?room=' . urlencode($fac['label'])),
            ];
        }

        $data['title']   = 'Cetak QR Code Ruangan';
        $data['sekolah'] = $this->Sekolah_model->get_sekolah_data()->row();
        $data['rooms']   = $rooms;
        $this->load->view('live/qr_ruangan', $data);
    }

    /**
     * Landing URL untuk Scan QR Code Ruangan (mis. /live/checkin?room=Lab.%20Komputer)
     */
    public function checkin()
    {
        $room = trim((string) $this->input->get('room', true));
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
            return;
        }
        redirect('live?checkin_room=' . urlencode($room));
    }

    private function _ensure_checkin_table()
    {
        if ($this->db->table_exists('tbl_ruangan_checkin')) {
            return;
        }
        $this->db->query("CREATE TABLE IF NOT EXISTS `tbl_ruangan_checkin` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_id` INT NOT NULL,
            `role` VARCHAR(40) NOT NULL DEFAULT 'siswa',
            `nama` VARCHAR(150) NOT NULL,
            `ruangan_nama` VARCHAR(120) NOT NULL,
            `rombel_id` INT NULL,
            `keperluan` VARCHAR(180) NOT NULL DEFAULT 'Kegiatan Belajar',
            `checkin_at` DATETIME NOT NULL,
            `checkout_at` DATETIME NULL,
            `expired_at` DATETIME NOT NULL,
            `status` ENUM('aktif','selesai') NOT NULL DEFAULT 'aktif',
            PRIMARY KEY (`id`),
            KEY `idx_checkin_active` (`status`, `expired_at`),
            KEY `idx_checkin_user` (`user_id`, `status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    /**
     * API POST Check-in Ruangan (Guru / Staf / Siswa yang sudah login)
     */
    public function api_checkin()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->_ensure_checkin_table();

        $user_id = (int) $this->session->userdata('user_id');
        if ($user_id <= 0) {
            $this->output->set_status_header(401);
            echo json_encode(['status' => 'unauthorized', 'message' => 'Silakan login terlebih dahulu untuk check-in ruangan.']);
            return;
        }

        $ruangan_nama = trim((string) $this->input->post('ruangan_nama', true));
        $rombel_id    = (int) $this->input->post('rombel_id');
        $keperluan    = trim((string) $this->input->post('keperluan', true)) ?: 'Kegiatan Belajar';
        $durasi_menit = max(15, min(240, (int) ($this->input->post('durasi') ?: 90)));

        if ($ruangan_nama === '') {
            $this->output->set_status_header(400);
            echo json_encode(['status' => 'error', 'message' => 'Nama ruangan wajib dipilih.']);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $exp = date('Y-m-d H:i:s', time() + ($durasi_menit * 60));

        // Otomatis checkout dari ruangan sebelumnya jika masih aktif
        $this->db->where('user_id', $user_id)
            ->where('status', 'aktif')
            ->update('tbl_ruangan_checkin', [
                'status'      => 'selesai',
                'checkout_at' => $now,
            ]);

        $role = strtolower((string) ($this->session->userdata('current_role') ?: $this->session->userdata('level') ?: 'siswa'));
        $nama = (string) ($this->session->userdata('nama') ?: $this->session->userdata('username') ?: 'Pengguna');

        $this->db->insert('tbl_ruangan_checkin', [
            'user_id'      => $user_id,
            'role'         => $role,
            'nama'         => $nama,
            'ruangan_nama' => $ruangan_nama,
            'rombel_id'    => $rombel_id > 0 ? $rombel_id : null,
            'keperluan'    => $keperluan,
            'checkin_at'   => $now,
            'expired_at'   => $exp,
            'status'       => 'aktif',
        ]);
        $new_id = $this->db->insert_id();

        foreach (glob(APPPATH . 'cache/live_state_v4_*.json') ?: [] as $cf) {
            @unlink($cf);
        }

        echo json_encode([
            'status'  => 'ok',
            'message' => 'Berhasil check-in di ' . $ruangan_nama,
            'data'    => [
                'id'           => $new_id,
                'ruangan_nama' => $ruangan_nama,
                'keperluan'    => $keperluan,
                'checkin_at'   => $now,
                'expired_at'   => $exp,
            ],
        ]);
    }

    /**
     * API POST Check-out Ruangan
     */
    public function api_checkout()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->_ensure_checkin_table();

        $user_id = (int) $this->session->userdata('user_id');
        if ($user_id <= 0) {
            $this->output->set_status_header(401);
            echo json_encode(['status' => 'unauthorized', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $this->db->where('user_id', $user_id)
            ->where('status', 'aktif')
            ->update('tbl_ruangan_checkin', [
                'status'      => 'selesai',
                'checkout_at' => date('Y-m-d H:i:s'),
            ]);

        foreach (glob(APPPATH . 'cache/live_state_v4_*.json') ?: [] as $cf) {
            @unlink($cf);
        }

        echo json_encode(['status' => 'ok', 'message' => 'Berhasil check-out dari ruangan.']);
    }

    /**
     * API GET Status Check-in Aktif Pengguna Saat Ini
     */
    public function api_my_checkin()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->_ensure_checkin_table();
        $user_id = (int) $this->session->userdata('user_id');
        if ($user_id <= 0) {
            echo json_encode(['status' => 'ok', 'data' => null]);
            return;
        }
        $row = $this->db->where('user_id', $user_id)
            ->where('status', 'aktif')
            ->where('expired_at >=', date('Y-m-d H:i:s'))
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('tbl_ruangan_checkin')->row_array();
        echo json_encode(['status' => 'ok', 'data' => $row ?: null]);
    }

    /**
     * API GET Daftar Penghuni Aktif di Suatu Ruangan (khusus akun internal; publik hanya melihat jumlah)
     */
    public function api_room_occupants()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->_ensure_checkin_table();

        $ruangan = trim((string) $this->input->get('ruangan', true));
        if ($ruangan === '') {
            echo json_encode(['status' => 'ok', 'count' => 0, 'occupants' => []]);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $nk_target = $this->_norm_room_key($ruangan);
        $rows = $this->db->where('status', 'aktif')
            ->where('expired_at >=', $now)
            ->order_by('checkin_at', 'DESC')
            ->get('tbl_ruangan_checkin')->result_array();

        $matched = [];
        foreach ($rows as $r) {
            if ($this->_norm_room_key($r['ruangan_nama']) === $nk_target) {
                $matched[] = $r;
            }
        }

        $is_internal = $this->_is_internal_user();
        $occupants = [];
        if ($is_internal) {
            foreach ($matched as $m) {
                $occupants[] = [
                    'nama'       => $m['nama'],
                    'role'       => $m['role'],
                    'keperluan'  => $m['keperluan'],
                    'checkin_at' => substr($m['checkin_at'], 11, 5),
                ];
            }
        }

        echo json_encode([
            'status'      => 'ok',
            'ruangan'     => $ruangan,
            'count'       => count($matched),
            'is_internal' => $is_internal,
            'occupants'   => $occupants,
        ]);
    }

    /**
     * API JSON Status Live / Replay KBM seluruh kelas untuk Viewport 3D & Panel Kanan
     */
    public function api_state()
    {
        header('Content-Type: application/json; charset=utf-8');

        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $jam_raw = $this->input->get('jam') ?: date('H:i');
        $jam     = substr(str_replace('.', ':', trim((string) $jam_raw)), 0, 5);
        $today_date = date('Y-m-d');
        $now_hm     = date('H:i');

        $is_internal = $this->_is_internal_user();

        // Cache JSON 20 detik di server (terpisah antara mode publik dan mode internal)
        $cache_dir = APPPATH . 'cache/';
        $safe_key  = ($is_internal ? 'auth_' : 'pub_') . preg_replace('/[^0-9_-]/', '', $tanggal . '_' . str_replace(':', '-', $jam));
        $cache_file = $cache_dir . 'live_state_v4_' . $safe_key . '.json';
        if (is_dir($cache_dir) && file_exists($cache_file) && (time() - filemtime($cache_file)) < 20) {
            echo file_get_contents($cache_file);
            return;
        }

        $hari = $this->_get_hari_indonesia($tanggal);

        // 1. Tahun Ajaran Aktif
        $ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        if (!$ta) {
            $ta = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->row();
        }

        // 2. Slot Jam Pelajaran (JP) Dinamis SMAN 4 Tasikmalaya (Sesuai tbl_waktu_pembelajaran)
        $jp_slots = $this->_get_jp_slots($hari);
        $active_jp = $this->_detect_active_jp($jam, $jp_slots);
        $slot_end = ($active_jp['jp'] !== '-') ? $active_jp['end'] : $jam;
        $session_upper = ($tanggal === $today_date) ? min($slot_end, $now_hm) : $slot_end;

        // 3. Ambil seluruh Rombel Aktif
        $this->db->select('r.rombel_id, r.rombel_nama, r.kelas, r.no_urut');
        $this->db->from('tbl_rombel r');
        if ($ta) {
            $this->db->where('r.tahun_id', $ta->tahun_id);
        }
        $this->db->order_by("FIELD(r.kelas, 'X', 'XI', 'XII')", '', FALSE);
        $this->db->order_by('r.no_urut', 'ASC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $rombels = $this->db->get()->result();

        // 4. Ambil Jadwal pada hari tersebut (termasuk hari_2 jika ada)
        $jadwal_by_rombel = [];
        $has_hari_2 = $this->db->field_exists('hari_2', 'tbl_jadwal');
        $this->db->select('j.*, m.nama_mapel, g.guru_namalengkap as nama_guru, g.foto as guru_foto, g.guru_jk');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        $this->db->where('j.hari', $hari);
        if ($has_hari_2) {
            $this->db->or_where('j.hari_2', $hari);
        }
        $this->db->group_end();
        $this->db->order_by('j.jam_mulai', 'ASC');
        $jadwals = $this->db->get()->result();

        foreach ($jadwals as $jd) {
            if (strcasecmp(trim((string) $jd->hari), $hari) === 0) {
                $jadwal_by_rombel[$jd->rombel_id][] = $jd;
            }
            if ($has_hari_2 && !empty($jd->hari_2) && strcasecmp(trim((string) $jd->hari_2), $hari) === 0 && !empty($jd->jam_mulai_2) && !empty($jd->jam_selesai_2)) {
                $jd2 = clone $jd;
                $jd2->jam_mulai   = $jd->jam_mulai_2;
                $jd2->jam_selesai = $jd->jam_selesai_2;
                if (isset($jd->ruangan_2) && !empty($jd->ruangan_2)) {
                    $jd2->ruangan = $jd->ruangan_2;
                }
                $jadwal_by_rombel[$jd->rombel_id][] = $jd2;
            }
        }

        // 5. Ambil data Monitoring KBM (tbl_monitoring_kbm) pada tanggal tersebut
        $monitoring_map = [];
        if ($this->db->table_exists('tbl_monitoring_kbm')) {
            $mk_rows = $this->db->where('tanggal', $tanggal)->get('tbl_monitoring_kbm')->result();
            foreach ($mk_rows as $mk) {
                $monitoring_map[$mk->jadwal_id] = $mk;
            }
        }

        // 6. Ambil data Jurnal KBM (tbl_jurnal_kbm) pada tanggal tersebut
        $jurnal_map = [];
        if ($this->db->table_exists('tbl_jurnal_kbm')) {
            $jk_rows = $this->db->where('tanggal', $tanggal)->get('tbl_jurnal_kbm')->result();
            foreach ($jk_rows as $jk) {
                $jurnal_map[$jk->jadwal_id] = $jk;
            }
        }

        // 6b. Ambil data Kuis Aktif (tbl_kuis + tbl_kuis_hasil + tbl_live_kuis_session) pada tanggal tersebut
        $kuis_map = [];
        $kuis_by_rombel = [];
        $register_kuis = function ($jadwal_id, $rombel_id, $entry) use (&$kuis_map, &$kuis_by_rombel) {
            if (!isset($kuis_map[$jadwal_id]) || (int)$entry['peserta'] > (int)$kuis_map[$jadwal_id]['peserta'] || $entry['tipe'] === 'live') {
                $kuis_map[$jadwal_id] = $entry;
            }
            if (!empty($rombel_id)) {
                $existing = $kuis_by_rombel[$rombel_id] ?? null;
                if (!$existing || $entry['tipe'] === 'live' || ((int)$entry['peserta'] > (int)$existing['peserta'] && $existing['tipe'] !== 'live')) {
                    $kuis_by_rombel[$rombel_id] = $entry;
                }
            }
        };

        if ($this->db->table_exists('tbl_kuis')) {
            $has_kh = $this->db->table_exists('tbl_kuis_hasil');
            $target_dt_end = $tanggal . ' ' . $jam . ':59';
            $target_dt_start = $tanggal . ' ' . $jam . ':00';
            $target_hm = $tanggal . ' ' . $jam;

            $this->db->select('k.id, k.jadwal_id, k.judul, k.waktu_mulai, k.waktu_selesai, k.created_at, j.rombel_id, j.hari as jadwal_hari, j.jam_mulai as jadwal_jam_mulai, j.jam_selesai as jadwal_jam_selesai, m.nama_mapel, g.guru_namalengkap as nama_guru, g.foto as guru_foto, g.guru_jk');
            $this->db->from('tbl_kuis k');
            $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
            $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
            $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
            $this->db->where('k.jadwal_id IS NOT NULL', null, false);
            $this->db->group_start();
            $this->db->where('DATE(k.waktu_mulai)', $tanggal);
            $this->db->or_group_start();
            $this->db->where('k.waktu_mulai <=', $target_dt_end);
            $this->db->where('k.waktu_selesai >=', $target_dt_start);
            $this->db->group_end();
            $this->db->group_end();
            $k_rows = $this->db->get()->result();

            foreach ($k_rows as $k) {
                $k_start = !empty($k->waktu_mulai) ? substr($k->waktu_mulai, 0, 16) : '';
                $k_end   = !empty($k->waktu_selesai) ? substr($k->waktu_selesai, 0, 16) : '';
                if ($k_start && $k_end) {
                    $is_time_match = ($k_start <= $target_hm && ($target_hm < $k_end || ($k_start === $k_end && $target_hm === $k_end)));
                } else {
                    $j_jm = !empty($k->jadwal_jam_mulai) ? substr(str_replace('.', ':', $k->jadwal_jam_mulai), 0, 5) : '';
                    $j_js = !empty($k->jadwal_jam_selesai) ? substr(str_replace('.', ':', $k->jadwal_jam_selesai), 0, 5) : '';
                    if ($j_jm && $j_js) {
                        $is_time_match = ($jam >= $j_jm && $jam < $j_js);
                    } else {
                        $is_time_match = ($k_start && substr($k->waktu_mulai, 0, 10) === $tanggal && substr($k->waktu_mulai, 11, 5) <= $session_upper);
                    }
                }
                if (!$is_time_match) continue;

                $peserta_cnt = 0;
                if ($has_kh) {
                    $peserta_cnt = (int) $this->db
                        ->where('kuis_id', $k->id)
                        ->where('DATE(waktu_mulai)', $tanggal)
                        ->count_all_results('tbl_kuis_hasil');
                }
                $register_kuis($k->jadwal_id, $k->rombel_id ?? null, [
                    'jadwal_id' => $k->jadwal_id,
                    'tipe'      => 'cbt',
                    'judul'     => $k->judul,
                    'waktu'     => !empty($k->waktu_mulai) ? (substr((string) $k->waktu_mulai, 11, 5) ?: $jam) : $jam,
                    'peserta'   => $peserta_cnt,
                    'pin'       => null,
                    'mapel'     => $k->nama_mapel ?? '',
                    'guru'      => $k->nama_guru ?? '',
                    'guru_foto' => $k->guru_foto ?? '',
                    'guru_jk'   => $k->guru_jk ?? 'L',
                ]);
            }

            // Cek siswa yang sedang mengerjakan kuis pada sesi tanggal & jam tersebut
            if ($has_kh && ($tanggal < $today_date || ($tanggal === $today_date && $jam <= $now_hm))) {
                $has_kh_status = $this->db->field_exists('status', 'tbl_kuis_hasil');
                $has_kh_end    = $this->db->field_exists('waktu_selesai', 'tbl_kuis_hasil');

                $this->db->select('k.jadwal_id, k.id as kuis_id, k.judul, k.waktu_selesai as k_end, j.rombel_id, m.nama_mapel, g.guru_namalengkap as nama_guru, g.foto as guru_foto, g.guru_jk');
                $this->db->select('MIN(h.waktu_mulai) as first_start', false);
                if ($has_kh_status) {
                    $this->db->select("MAX(CASE WHEN h.status = 'proses' THEN 1 ELSE 0 END) as has_proses", false);
                } else {
                    $this->db->select('0 as has_proses', false);
                }
                if ($has_kh_end) {
                    $this->db->select('MAX(COALESCE(h.waktu_selesai, h.waktu_mulai)) as last_activity', false);
                } else {
                    $this->db->select('MAX(h.waktu_mulai) as last_activity', false);
                }
                $this->db->select('COUNT(DISTINCT h.siswa_nim) as jml_peserta', false);
                $kh_rows = $this->db->from('tbl_kuis_hasil h')
                    ->join('tbl_kuis k', 'h.kuis_id = k.id')
                    ->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left')
                    ->join('tbl_mapel m', 'j.mapel_id = m.id', 'left')
                    ->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left')
                    ->where('DATE(h.waktu_mulai)', $tanggal)
                    ->where('k.jadwal_id IS NOT NULL', null, false)
                    ->group_by('k.jadwal_id, k.id, k.judul, k.waktu_selesai, j.rombel_id, m.nama_mapel, g.guru_namalengkap, g.foto, g.guru_jk')
                    ->get()->result();
                foreach ($kh_rows as $kh) {
                    if (!empty($kh->k_end) && substr((string) $kh->k_end, 0, 16) <= $target_hm) {
                        continue;
                    }
                    $first_hm = !empty($kh->first_start) ? substr((string) $kh->first_start, 11, 5) : '';
                    if ($first_hm && $first_hm > $session_upper) {
                        continue;
                    }
                    $last_hm_full = !empty($kh->last_activity) ? substr((string) $kh->last_activity, 0, 16) : '';
                    $still_active_now = ((int) ($kh->has_proses ?? 0) > 0) && $tanggal === $today_date && ($active_jp['jp'] === '-' ? $jam === $now_hm : ($now_hm >= $active_jp['start'] && $now_hm < $active_jp['end']));
                    if (!$still_active_now && $last_hm_full && $last_hm_full < $target_hm) {
                        continue;
                    }

                    $register_kuis($kh->jadwal_id, $kh->rombel_id ?? null, [
                        'jadwal_id' => $kh->jadwal_id,
                        'tipe'      => 'cbt',
                        'judul'     => $kh->judul,
                        'waktu'     => $first_hm ?: $jam,
                        'peserta'   => (int) $kh->jml_peserta,
                        'pin'       => null,
                        'mapel'     => $kh->nama_mapel ?? '',
                        'guru'      => $kh->nama_guru ?? '',
                        'guru_foto' => $kh->guru_foto ?? '',
                        'guru_jk'   => $kh->guru_jk ?? 'L',
                    ]);
                }
            }

            // Cek Live Kuis (tbl_live_kuis_session) - hanya jika aktif/berlangsung di sesi ini
            if ($this->db->table_exists('tbl_live_kuis_session') && ($tanggal < $today_date || ($tanggal === $today_date && $jam <= $now_hm))) {
                $has_lks_created = $this->db->field_exists('created_at', 'tbl_live_kuis_session');
                $this->db->select('lks.id, lks.pin, lks.status, k.jadwal_id, k.judul, j.rombel_id, j.jam_selesai, m.nama_mapel, g.guru_namalengkap as nama_guru, g.foto as guru_foto, g.guru_jk' . ($has_lks_created ? ', lks.created_at' : ''));
                $this->db->from('tbl_live_kuis_session lks');
                $this->db->join('tbl_kuis k', 'lks.kuis_id = k.id');
                $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
                $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
                $this->db->where('k.jadwal_id IS NOT NULL', null, false);
                if ($has_lks_created) {
                    $this->db->where('DATE(lks.created_at)', $tanggal);
                } elseif ($tanggal === $today_date) {
                    $this->db->where_in('lks.status', ['waiting', 'active']);
                } else {
                    $this->db->where('1=0', null, false);
                }
                $lks_rows = $this->db->get()->result();
                foreach ($lks_rows as $lks) {
                    $lks_status = strtolower((string) ($lks->status ?? ''));
                    $is_lks_running = in_array($lks_status, ['waiting', 'active'], true);
                    $lks_hm = $has_lks_created && !empty($lks->created_at) ? substr($lks->created_at, 11, 5) : $jam;
                    $lks_end = !empty($lks->jam_selesai) ? substr(str_replace('.', ':', $lks->jam_selesai), 0, 5) : '';
                    if ($lks_hm > $session_upper) continue;
                    if ($lks_end && $jam >= $lks_end) continue;
                    if (!$is_lks_running && $tanggal === $today_date && $jam >= $now_hm) continue;

                    $peserta_live = $this->db->table_exists('tbl_live_kuis_participant')
                        ? (int) $this->db->where('session_id', $lks->id)->count_all_results('tbl_live_kuis_participant')
                        : 0;
                    $register_kuis($lks->jadwal_id, $lks->rombel_id ?? null, [
                        'jadwal_id' => $lks->jadwal_id,
                        'tipe'      => 'live',
                        'judul'     => $lks->judul,
                        'waktu'     => $lks_hm,
                        'peserta'   => $peserta_live,
                        'pin'       => $lks->pin,
                        'mapel'     => $lks->nama_mapel ?? '',
                        'guru'      => $lks->nama_guru ?? '',
                        'guru_foto' => $lks->guru_foto ?? '',
                        'guru_jk'   => $lks->guru_jk ?? 'L',
                    ]);
                }
            }
        }

        // 7. Susun Data Ruangan & Status KBM
        $rooms = [];
        $summary = [
            'total_kelas'    => count($rombels),
            'checkin'        => 0,
            'kuis'           => 0,
            'belum'          => 0,
            'ada_tugas'      => 0,
            'tanpa_tugas'    => 0,
            'guru_pengganti' => 0,
        ];

        foreach ($rombels as $idx => $r) {
            $r_jadwals = $jadwal_by_rombel[$r->rombel_id] ?? [];
            $selected_jadwal = $this->_pick_jadwal_for_time($r_jadwals, $jam);

            $status_kbm = 'belum';
            $status_label = 'Belum';
            $nama_mapel = 'Tidak ada jadwal aktif';
            $nama_guru  = '-';
            $waktu_checkin = null;
            $topik = '';
            $foto_bukti = base_url('assets/foto_guru/default.jpg');
            $guru_foto_url = base_url('assets/foto_guru/default.jpg');
            $guru_jk = 'L';
            $jam_jadwal = '-';
            $is_kuis = false;
            $kuis_judul = '';
            $kuis_tipe = '';
            $kuis_peserta = 0;

            if ($selected_jadwal) {
                $nama_mapel = $selected_jadwal->nama_mapel ?: 'Mata Pelajaran';
                $nama_guru  = $selected_jadwal->nama_guru ?: 'Guru Pengajar';
                $guru_jk    = strtoupper($selected_jadwal->guru_jk ?? 'L') === 'P' ? 'P' : 'L';
                $jam_jadwal = ($selected_jadwal->jam_mulai ?: '07:00') . ' - ' . ($selected_jadwal->jam_selesai ?: '08:30');

                if (!empty($selected_jadwal->guru_foto)) {
                    $guru_foto_url = $this->_resolve_guru_foto_url($selected_jadwal->guru_foto);
                    $foto_bukti = $guru_foto_url;
                }

                $jk = $jurnal_map[$selected_jadwal->id] ?? null;
                $mk = $monitoring_map[$selected_jadwal->id] ?? null;
                $qz = $kuis_map[$selected_jadwal->id] ?? ($kuis_by_rombel[$r->rombel_id] ?? null);

                // Jika kuis berasal dari jadwal mapel lain di rombel yang sama (misal jadwal ASAS/Ujian Bersama)
                if ($qz && empty($kuis_map[$selected_jadwal->id])) {
                    if (!empty($qz['mapel'])) $nama_mapel = $qz['mapel'];
                    if (!empty($qz['guru']))  $nama_guru  = $qz['guru'];
                    if (!empty($qz['guru_jk'])) $guru_jk = strtoupper($qz['guru_jk']) === 'P' ? 'P' : 'L';
                    if (!empty($qz['guru_foto'])) {
                        $guru_foto_url = $this->_resolve_guru_foto_url($qz['guru_foto']);
                        $foto_bukti = $guru_foto_url;
                    }
                }

                $can_show_checkin = ($tanggal < $today_date) || ($tanggal === $today_date && $jam <= $now_hm);
                $jk_hm = ($jk && !empty($jk->created_at)) ? substr((string) $jk->created_at, 11, 5) : '';
                $mk_hm = ($mk && !empty($mk->created_at)) ? substr((string) $mk->created_at, 11, 5) : '';
                $jk_valid = $can_show_checkin && $jk && ($tanggal < $today_date || ($jk_hm !== '' && $jk_hm <= $session_upper));
                $mk_valid = $can_show_checkin && $mk && ($tanggal < $today_date || ($mk_hm !== '' && $mk_hm <= $session_upper));

                if ($qz) {
                    $is_kuis = true;
                    $kuis_judul = $qz['judul'];
                    $kuis_tipe = $qz['tipe'] === 'live' ? 'Live Kuis' : 'Kuis Kelas';
                    $kuis_peserta = (int) $qz['peserta'];
                }

                if ($qz && ($jk_valid || !$mk_valid || ($mk && $mk->status === 'masuk') || empty($kuis_map[$selected_jadwal->id]))) {
                    $status_kbm = 'kuis';
                    $status_label = $kuis_tipe;
                    $waktu_checkin = $jk_valid ? ($jk_hm ?: $qz['waktu']) : ($mk_valid ? ($mk_hm ?: $qz['waktu']) : $qz['waktu']);
                    $topik = $kuis_judul . ($kuis_peserta > 0 ? ' (' . $kuis_peserta . ' siswa)' : '');
                    if ($jk_valid && !empty($jk->lampiran)) {
                        $lampiran_url = $this->_resolve_lampiran_url($jk->lampiran);
                        if ($lampiran_url) $foto_bukti = $lampiran_url;
                    }
                    $summary['checkin']++;
                    $summary['kuis']++;
                } elseif ($jk_valid) {
                    $status_kbm = 'mengajar';
                    $status_label = 'Mengajar';
                    $waktu_checkin = $jk_hm;
                    $topik = $jk->topik;
                    if (!empty($jk->lampiran)) {
                        $lampiran_url = $this->_resolve_lampiran_url($jk->lampiran);
                        if ($lampiran_url) $foto_bukti = $lampiran_url;
                    }
                    $summary['checkin']++;
                } elseif ($mk_valid) {
                    if ($mk->status == 'masuk') {
                        $status_kbm = 'mengajar';
                        $status_label = 'Mengajar';
                        $waktu_checkin = $mk_hm;
                        $summary['checkin']++;
                    } elseif ($mk->status == 'ada_tugas') {
                        $status_kbm = 'tugas';
                        $status_label = 'Ada Tugas';
                        $waktu_checkin = $mk_hm;
                        $summary['ada_tugas']++;
                    } else {
                        $status_kbm = 'kosong';
                        $status_label = 'Tanpa Tugas';
                        $summary['tanpa_tugas']++;
                    }
                } else {
                    $status_kbm = 'belum';
                    $status_label = 'Belum';
                    $summary['belum']++;
                }
            } elseif (!empty($kuis_by_rombel[$r->rombel_id])) {
                $qz = $kuis_by_rombel[$r->rombel_id];
                $is_kuis = true;
                $kuis_judul = $qz['judul'];
                $kuis_tipe = $qz['tipe'] === 'live' ? 'Live Kuis' : 'Kuis Kelas';
                $kuis_peserta = (int) $qz['peserta'];
                if (!empty($qz['mapel'])) $nama_mapel = $qz['mapel'];
                if (!empty($qz['guru']))  $nama_guru  = $qz['guru'];
                if (!empty($qz['guru_jk'])) $guru_jk = strtoupper($qz['guru_jk']) === 'P' ? 'P' : 'L';
                if (!empty($qz['guru_foto'])) {
                    $guru_foto_url = $this->_resolve_guru_foto_url($qz['guru_foto']);
                    $foto_bukti = $guru_foto_url;
                }
                $status_kbm = 'kuis';
                $status_label = $kuis_tipe;
                $waktu_checkin = $qz['waktu'];
                $topik = $kuis_judul . ($kuis_peserta > 0 ? ' (' . $kuis_peserta . ' siswa)' : '');
                $summary['checkin']++;
                $summary['kuis']++;
            } else {
                $summary['belum']++;
            }

            $lokasi = $this->_map_rombel_to_exact_layout($r->rombel_nama, $idx);
            $checkin_map = $checkin_map ?? $this->_get_active_checkin_map($tanggal, $jam);
            $ck_info = $checkin_map[$this->_norm_room_key($r->rombel_nama)] ?? ['count' => 0, 'guru' => 0, 'siswa' => 0, 'aktivitas' => ''];

            if ($is_internal) {
                $sarana_map = $sarana_map ?? $this->_get_sarana_summary_map();
                $sar_info = $this->_match_sarana_info($sarana_map, $r->rombel_nama);
            } else {
                $sar_info = ['status' => 'hidden', 'total' => 0, 'baik' => 0, 'perawatan' => 0, 'rusak' => 0, 'items' => []];
            }

            $default_avatar = base_url('assets/foto_guru/default.jpg');
            $rooms[] = [
                'rombel_id'        => (int) $r->rombel_id,
                'rombel_nama'      => $r->rombel_nama,
                'tingkat'          => $r->kelas,
                'gedung'           => $lokasi['gedung'],
                'lantai'           => $lokasi['lantai'],
                'x'                => $lokasi['x'],
                'z'                => $lokasi['z'],
                'w'                => $lokasi['w'],
                'd'                => $lokasi['d'],
                'status'           => $status_kbm,
                'status_label'     => $status_label,
                'is_kuis'          => $is_kuis,
                'kuis_judul'       => $is_internal ? $kuis_judul : ($is_kuis ? 'Kuis Berlangsung' : ''),
                'kuis_tipe'        => $kuis_tipe,
                'kuis_peserta'     => $is_internal ? $kuis_peserta : 0,
                'mapel'            => $nama_mapel,
                'guru'             => $is_internal ? $nama_guru : ($selected_jadwal ? 'Guru Pengajar' : '-'),
                'jam_jadwal'       => $jam_jadwal,
                'waktu_checkin'    => $waktu_checkin,
                'topik'            => $is_internal ? $topik : '',
                'foto'             => $is_internal ? $foto_bukti : $default_avatar,
                'guru_foto'        => $is_internal ? $guru_foto_url : $default_avatar,
                'guru_jk'          => $guru_jk,
                'ruangan_nama'     => ($selected_jadwal && !empty($selected_jadwal->ruangan)) ? $selected_jadwal->ruangan : $r->rombel_nama,
                'sarana_status'    => $sar_info['status'],
                'sarana_total'     => $sar_info['total'],
                'sarana_baik'      => $sar_info['baik'],
                'sarana_perawatan' => $sar_info['perawatan'],
                'sarana_rusak'     => $sar_info['rusak'],
                'sarana_items'     => $sar_info['items'] ?? [],
                'checkin_count'    => $ck_info['count'],
                'checkin_guru'     => $ck_info['guru'],
                'checkin_siswa'    => $ck_info['siswa'],
                'checkin_aktivitas'=> $is_internal ? $ck_info['aktivitas'] : ($ck_info['count'] > 0 ? 'Ruangan Terisi' : ''),
            ];
        }

        // Lampirkan status sarana & check-in pada fasilitas non-kelas
        $checkin_map = $checkin_map ?? $this->_get_active_checkin_map($tanggal, $jam);
        $facilities = $this->_get_campus_facilities();
        if ($is_internal) {
            $sarana_map = $sarana_map ?? $this->_get_sarana_summary_map();
            foreach ($facilities as &$fac) {
                $fsar = $this->_match_sarana_info($sarana_map, $fac['label']);
                $fck  = $checkin_map[$this->_norm_room_key($fac['label'])] ?? ['count' => 0, 'guru' => 0, 'siswa' => 0, 'aktivitas' => ''];
                $fac['sarana_status']     = $fsar['status'];
                $fac['sarana_total']      = $fsar['total'];
                $fac['sarana_baik']       = $fsar['baik'];
                $fac['sarana_perawatan']  = $fsar['perawatan'];
                $fac['sarana_rusak']      = $fsar['rusak'];
                $fac['sarana_items']      = $fsar['items'] ?? [];
                $fac['checkin_count']     = $fck['count'];
                $fac['checkin_guru']      = $fck['guru'];
                $fac['checkin_siswa']     = $fck['siswa'];
                $fac['checkin_aktivitas'] = $fck['aktivitas'];
            }
            unset($fac);
        } else {
            foreach ($facilities as &$fac) {
                $fck = $checkin_map[$this->_norm_room_key($fac['label'])] ?? ['count' => 0, 'guru' => 0, 'siswa' => 0, 'aktivitas' => ''];
                $fac['sarana_status']     = 'hidden';
                $fac['sarana_total']      = 0;
                $fac['sarana_baik']       = 0;
                $fac['sarana_perawatan']  = 0;
                $fac['sarana_rusak']      = 0;
                $fac['sarana_items']      = [];
                $fac['checkin_count']     = $fck['count'];
                $fac['checkin_guru']      = $fck['guru'];
                $fac['checkin_siswa']     = $fck['siswa'];
                $fac['checkin_aktivitas'] = $fck['count'] > 0 ? 'Ruangan Terisi' : '';
            }
            unset($fac);
        }

        // Hitung ringkasan Sarana seluruh ruangan (kelas + fasilitas)
        $sarana_summary = ['total_ruangan' => count($rooms) + count($facilities), 'baik' => 0, 'perawatan' => 0, 'rusak' => 0, 'kosong' => 0];
        foreach (array_merge($rooms, $facilities) as $item_s) {
            $st = $item_s['sarana_status'] ?? 'kosong';
            if (isset($sarana_summary[$st])) $sarana_summary[$st]++;
            else $sarana_summary['kosong']++;
        }

        $json_out = json_encode([
            'status'         => 'ok',
            'tanggal'        => $tanggal,
            'tanggal_fmt'    => $this->_format_tanggal_indo($tanggal),
            'hari'           => $hari,
            'jam'            => $jam,
            'server_time'    => date('H:i:s'),
            'active_jp'      => $active_jp,
            'jp_slots'       => $jp_slots,
            'summary'        => $summary,
            'sarana_summary' => $sarana_summary,
            'rooms'          => $rooms,
            'facilities'     => $facilities,
        ]);

        if (is_dir($cache_dir) && is_writable($cache_dir)) {
            @file_put_contents($cache_file, $json_out);
        }

        echo $json_out;
    }

    /**
     * API JSON Kantor AI: Ringkasan Kepsek/Admin/Kurikulum & Tanya-Jawab Berbasis Data Live
     */
    public function api_kantor_ai()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!$this->_is_internal_user()) {
            $this->output->set_status_header(403);
            echo json_encode(['status' => 'forbidden', 'message' => 'Kantor AI hanya dapat diakses oleh akun internal sekolah.']);
            return;
        }

        $tanggal = $this->input->get_post('tanggal') ?: date('Y-m-d');
        $jam     = substr(str_replace('.', ':', trim((string) ($this->input->get_post('jam') ?: date('H:i')))), 0, 5);
        $query   = trim((string) $this->input->get_post('q', true));

        // 1. Ambil state KBM & Sarana dari cache atau hitung langsung
        $cache_file = APPPATH . 'cache/live_state_v4_auth_' . preg_replace('/[^0-9_-]/', '', $tanggal . '_' . str_replace(':', '-', $jam)) . '.json';
        $state = null;
        if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 20) {
            $state = json_decode(file_get_contents($cache_file), true);
        }
        if (!$state) {
            ob_start();
            $_GET['tanggal'] = $tanggal;
            $_GET['jam'] = $jam;
            $this->api_state();
            $raw = ob_get_clean();
            $state = json_decode($raw, true);
        }

        $summary = $state['summary'] ?? [];
        $sarana_summary = $state['sarana_summary'] ?? [];
        $rooms = $state['rooms'] ?? [];

        $kelas_kuis = [];
        $kelas_kosong = [];
        $kelas_tugas = [];
        foreach ($rooms as $r) {
            if (($r['status'] ?? '') === 'kuis') {
                $kelas_kuis[] = $r['rombel_nama'] . ' (' . ($r['kuis_judul'] ?: $r['mapel']) . ')';
            } elseif (($r['status'] ?? '') === 'kosong') {
                $kelas_kosong[] = $r['rombel_nama'] . ' (' . $r['guru'] . ')';
            } elseif (($r['status'] ?? '') === 'tugas') {
                $kelas_tugas[] = $r['rombel_nama'] . ' (' . $r['mapel'] . ')';
            }
        }

        // 2. Ringkasan Absensi Siswa Hari Ini
        $absensi = ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0];
        $ab_table = $this->db->table_exists('tbl_absensi_mapel')
            ? 'tbl_absensi_mapel'
            : ($this->db->table_exists('tbl_absensi') ? 'tbl_absensi' : null);
        if ($ab_table && $this->db->field_exists('tanggal', $ab_table)) {
            $ab_col = $this->db->field_exists('status', $ab_table)
                ? 'status'
                : ($this->db->field_exists('keterangan', $ab_table) ? 'keterangan' : null);
            if ($ab_col) {
                $rows_ab = $this->db->select($ab_col . ' as st, COUNT(*) as jml')
                    ->where('tanggal', $tanggal)
                    ->group_by($ab_col)
                    ->get($ab_table)->result();
                foreach ($rows_ab as $ab) {
                    $st = strtolower((string) $ab->st);
                    if (strpos($st, 'hadir') !== false || $st === 'h') $absensi['hadir'] += (int) $ab->jml;
                    elseif (strpos($st, 'sakit') !== false || $st === 's') $absensi['sakit'] += (int) $ab->jml;
                    elseif (strpos($st, 'izin') !== false || $st === 'i') $absensi['izin'] += (int) $ab->jml;
                    elseif (strpos($st, 'alpa') !== false || strpos($st, 'alpha') !== false || $st === 'a') $absensi['alpa'] += (int) $ab->jml;
                    $absensi['total'] += (int) $ab->jml;
                }
            }
        }

        // 3. Ringkasan Pelanggaran Hari Ini
        $pelanggaran_hari_ini = 0;
        if ($this->db->table_exists('tbl_pelanggaran_siswa')) {
            if ($this->db->field_exists('pelanggaran_tgl', 'tbl_pelanggaran_siswa')) {
                $pelanggaran_hari_ini = (int) $this->db->where('DATE(pelanggaran_tgl)', $tanggal)->count_all_results('tbl_pelanggaran_siswa');
            } elseif ($this->db->field_exists('tanggal', 'tbl_pelanggaran_siswa')) {
                $pelanggaran_hari_ini = (int) $this->db->where('DATE(tanggal)', $tanggal)->count_all_results('tbl_pelanggaran_siswa');
            }
        }

        // 4. Ruangan Sarana Bermasalah
        $sarana_rusak_list = [];
        if ($this->db->table_exists('sarpras_ruangan') && $this->db->table_exists('sarpras_aset') && $this->db->field_exists('kondisi', 'sarpras_aset')) {
            $sr_rows = $this->db->select("r.nama_ruangan, SUM(CASE WHEN a.kondisi IN ('PERLU_PERAWATAN','RUSAK_RINGAN','RUSAK_BERAT') THEN 1 ELSE 0 END) as jml_rusak", false)
                ->from('sarpras_ruangan r')
                ->join('sarpras_aset a', 'a.ruangan_id = r.id', 'left')
                ->group_by('r.id, r.nama_ruangan')
                ->having('jml_rusak >', 0)
                ->order_by('jml_rusak', 'DESC')
                ->limit(6)
                ->get()->result();
            foreach ($sr_rows as $sr) {
                $sarana_rusak_list[] = $sr->nama_ruangan . ' (' . $sr->jml_rusak . ' aset)';
            }
        }

        // 5. Jawab pertanyaan natural language jika ada parameter `q`
        $answer = '';
        if ($query !== '') {
            $ql = strtolower($query);
            if (strpos($ql, 'kuis') !== false || strpos($ql, 'quiz') !== false || strpos($ql, 'ujian') !== false) {
                if (count($kelas_kuis) > 0) {
                    $answer = 'Saat ini ada <b>' . count($kelas_kuis) . ' kelas</b> yang sedang melaksanakan kuis: ' . implode(', ', $kelas_kuis) . '.';
                } else {
                    $answer = 'Belum ada kelas yang terdeteksi melaksanakan kuis pada ' . ($state['tanggal_fmt'] ?? $tanggal) . ' pukul ' . $jam . '.';
                }
            } elseif (strpos($ql, 'kosong') !== false || strpos($ql, 'belum') !== false || strpos($ql, 'tidak ada guru') !== false) {
                $belum_cnt = (int) ($summary['belum'] ?? 0);
                if (count($kelas_kosong) > 0) {
                    $answer = 'Terdapat <b>' . count($kelas_kosong) . ' kelas tanpa tugas</b> (' . implode(', ', $kelas_kosong) . ') dan <b>' . $belum_cnt . ' kelas</b> belum terpantau.';
                } else {
                    $answer = 'Tidak ada kelas berstatus tanpa tugas. Saat ini ada <b>' . $belum_cnt . ' kelas</b> yang belum terpantau dan <b>' . (int)($summary['checkin'] ?? 0) . ' kelas</b> sudah masuk/mengajar.';
                }
            } elseif (strpos($ql, 'sarana') !== false || strpos($ql, 'rusak') !== false || strpos($ql, 'fasilitas') !== false || strpos($ql, 'aset') !== false) {
                $answer = 'Status sarana sekolah: <b>' . (int)($sarana_summary['baik'] ?? 0) . ' ruangan Baik</b>, <b>' . (int)($sarana_summary['perawatan'] ?? 0) . ' Perawatan</b>, dan <b>' . (int)($sarana_summary['rusak'] ?? 0) . ' Rusak</b>.'
                    . (count($sarana_rusak_list) > 0 ? ' Prioritas perbaikan: ' . implode(', ', $sarana_rusak_list) . '.' : '');
            } elseif (strpos($ql, 'absen') !== false || strpos($ql, 'siswa') !== false || strpos($ql, 'pelanggaran') !== false) {
                $answer = 'Rekap presensi siswa pada ' . ($state['tanggal_fmt'] ?? $tanggal) . ': <b>' . $absensi['hadir'] . ' Hadir</b>, <b>' . $absensi['sakit'] . ' Sakit</b>, <b>' . $absensi['izin'] . ' Izin</b>, <b>' . $absensi['alpa'] . ' Alpa</b> (Total tercatat: ' . $absensi['total'] . '). Catatan pelanggaran hari ini: <b>' . $pelanggaran_hari_ini . '</b>.';
            } else {
                $answer = '<b>Ringkasan Kantor AI (' . ($state['tanggal_fmt'] ?? $tanggal) . ' • ' . $jam . ' WIB):</b><br>'
                    . '• KBM: <b>' . (int)($summary['checkin'] ?? 0) . '/' . (int)($summary['total_kelas'] ?? 0) . ' kelas</b> sudah masuk'
                    . ((int)($summary['kuis'] ?? 0) > 0 ? ' (termasuk <b>' . (int)$summary['kuis'] . ' kelas sedang kuis</b>)' : '')
                    . ', ' . (int)($summary['ada_tugas'] ?? 0) . ' ada tugas, ' . (int)($summary['belum'] ?? 0) . ' belum terpantau.<br>'
                    . '• Absensi Siswa: <b>' . $absensi['hadir'] . '</b> hadir, <b>' . $absensi['sakit'] . '</b> sakit, <b>' . $absensi['izin'] . '</b> izin, <b>' . $absensi['alpa'] . '</b> alpa.<br>'
                    . '• Sarana: <b>' . (int)($sarana_summary['baik'] ?? 0) . '</b> baik, <b>' . (int)($sarana_summary['perawatan'] ?? 0) . '</b> perawatan, <b>' . (int)($sarana_summary['rusak'] ?? 0) . '</b> rusak.';
            }
        }

        echo json_encode([
            'status'               => 'ok',
            'tanggal_fmt'          => $state['tanggal_fmt'] ?? $tanggal,
            'jam'                  => $jam,
            'active_jp'            => $state['active_jp'] ?? null,
            'kbm'                  => $summary,
            'kelas_kuis'           => $kelas_kuis,
            'kelas_kosong'         => $kelas_kosong,
            'kelas_tugas'          => $kelas_tugas,
            'absensi'              => $absensi,
            'pelanggaran_hari_ini' => $pelanggaran_hari_ini,
            'sarana'               => $sarana_summary,
            'sarana_rusak_list'    => $sarana_rusak_list,
            'answer'               => $answer,
        ]);
    }

    /**
     * API JSON Cuaca Real-Time SMAN 4 Tasikmalaya (Google Weather API jika key tersedia, atau Open-Meteo via cURL)
     */
    public function api_weather()
    {
        header('Content-Type: application/json; charset=utf-8');
        $cache_file = APPPATH . 'cache/live_weather_v2.json';
        if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 300) {
            echo file_get_contents($cache_file);
            return;
        }

        $weather = 'cerah';
        $temp = null;
        $label = 'Cerah';
        $source = 'fallback';
        $lat = -7.3396;
        $lon = 108.2036;

        $fetchUrl = function ($url) {
            if (function_exists('curl_init')) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 4,
                    CURLOPT_CONNECTTIMEOUT => 3,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);
                $res = curl_exec($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($res && $code >= 200 && $code < 300) {
                    return $res;
                }
            }
            $ctx = stream_context_create(['http' => ['timeout' => 4]]);
            return @file_get_contents($url, false, $ctx);
        };

        // 1. Opsional: Google Maps Platform Weather API (jika GOOGLE_WEATHER_API_KEY diset)
        $gKey = getenv('GOOGLE_WEATHER_API_KEY') ?: '';
        if ($gKey !== '') {
            $gRaw = $fetchUrl('https://weather.googleapis.com/v1/currentConditions:lookup?key=' . urlencode($gKey) . '&location.latitude=' . $lat . '&location.longitude=' . $lon);
            if ($gRaw) {
                $gJson = json_decode($gRaw, true);
                $gType = strtoupper((string) ($gJson['weatherCondition']['type'] ?? ''));
                if (isset($gJson['temperature']['degrees'])) {
                    $temp = round((float) $gJson['temperature']['degrees']);
                }
                if (strpos($gType, 'THUNDER') !== false) {
                    $weather = 'petir'; $label = 'Hujan Petir'; $source = 'google';
                } elseif (strpos($gType, 'RAIN') !== false || strpos($gType, 'DRIZZLE') !== false || strpos($gType, 'SHOWER') !== false) {
                    $weather = 'hujan'; $label = 'Hujan'; $source = 'google';
                } elseif (strpos($gType, 'CLOUD') !== false || strpos($gType, 'OVERCAST') !== false || strpos($gType, 'FOG') !== false) {
                    $weather = 'berawan'; $label = 'Berawan'; $source = 'google';
                } elseif ($gType !== '') {
                    $weather = 'cerah'; $label = 'Cerah'; $source = 'google';
                }
            }
        }

        // 2. Default: Open-Meteo Real-Time (koordinat Kec. Cihideung/Mangkubumi, Tasikmalaya)
        if ($source === 'fallback') {
            $raw = $fetchUrl('https://api.open-meteo.com/v1/forecast?latitude=' . $lat . '&longitude=' . $lon . '&current=temperature_2m,precipitation,rain,showers,weather_code&timezone=Asia%2FJakarta');
            if ($raw) {
                $json = json_decode($raw, true);
                $cur  = $json['current'] ?? [];
                $code = isset($cur['weather_code']) ? (int) $cur['weather_code'] : 0;
                $rain = (float) ($cur['rain'] ?? 0) + (float) ($cur['showers'] ?? 0) + (float) ($cur['precipitation'] ?? 0);
                $temp = isset($cur['temperature_2m']) ? round((float) $cur['temperature_2m']) : null;
                $source = 'open-meteo';

                if ($code >= 95) {
                    $weather = 'petir'; $label = 'Hujan Petir';
                } elseif (($code >= 51 && $code <= 67) || ($code >= 80 && $code <= 82) || $rain > 0.05) {
                    $weather = 'hujan'; $label = 'Hujan';
                } elseif ($code >= 2) {
                    $weather = 'berawan'; $label = 'Berawan';
                } else {
                    $weather = 'cerah'; $label = 'Cerah';
                }
            }
        }

        $out = json_encode([
            'status'  => 'ok',
            'weather' => $weather,
            'label'   => $label,
            'temp'    => $temp,
            'source'  => $source,
        ]);
        if ($source !== 'fallback' && is_dir(APPPATH . 'cache') && is_writable(APPPATH . 'cache')) {
            @file_put_contents($cache_file, $out);
        }
        echo $out;
    }

    /**
     * API JSON Detail Sarana & Aset per Ruangan / Kelas untuk Modal Detail di /live
     */
    public function api_room_sarana()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!$this->_is_internal_user()) {
            $this->output->set_status_header(403);
            echo json_encode(['status' => 'forbidden', 'message' => 'Detail sarana hanya dapat diakses oleh akun internal sekolah.']);
            return;
        }

        $nama      = trim((string) $this->input->get('nama'));
        $rombel_id = (int) $this->input->get('rombel_id');

        $info = [
            'nama_ruangan'    => $nama ?: '-',
            'kode_ruangan'    => '-',
            'kapasitas'       => null,
            'luas_ruangan'    => null,
            'penanggung_jawab'=> '-',
            'jumlah_siswa'    => null,
            'sarpras_ready'   => false,
            'ruangan_id'      => null,
            'counts'          => ['total' => 0, 'baik' => 0, 'perawatan' => 0, 'rusak' => 0],
            'items'           => [],
        ];

        // Jika kelas (rombel), ambil info wali kelas & jumlah siswa aktif
        if ($rombel_id > 0) {
            $rombel = $this->db->select('r.*, g.guru_namalengkap as wali_nama')
                ->from('tbl_rombel r')
                ->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left')
                ->where('r.rombel_id', $rombel_id)
                ->get()->row();
            if ($rombel) {
                $info['nama_ruangan'] = $rombel->rombel_nama;
                $info['penanggung_jawab'] = $rombel->wali_nama ?: '-';
                $info['jumlah_siswa'] = (int) $this->db->where('rombel_id', $rombel_id)->where('status', '1')->count_all_results('tbl_siswa');
            }
        }

        $modern_room_matched = false;
        // Cek apakah modul tabel sarpras tersedia di database
        if ($this->db->table_exists('sarpras_ruangan') && $this->db->table_exists('sarpras_aset') && $this->db->table_exists('sarpras_barang')) {
            $info['sarpras_ready'] = true;
            $norm_target = $this->_norm_room_key($nama);

            $ruangan_rows = $this->db->select('sr.*, g.guru_namalengkap as pj_nama')
                ->from('sarpras_ruangan sr')
                ->join('tbl_guru g', 'sr.penanggung_jawab_id = g.guru_id', 'left')
                ->where('sr.status', 'AKTIF')
                ->get()->result();

            $matched = null;
            foreach ($ruangan_rows as $sr) {
                if (
                    $this->_norm_room_key($sr->nama_ruangan) === $norm_target ||
                    $this->_norm_room_key($sr->kode_ruangan) === $norm_target ||
                    $this->_norm_room_key((string) $sr->svg_id) === $norm_target
                ) {
                    $matched = $sr;
                    break;
                }
            }

            if ($matched) {
                $modern_room_matched = true;
                $info['ruangan_id']   = (int) $matched->id;
                $info['kode_ruangan'] = $matched->kode_ruangan;
                $info['kapasitas']    = $matched->kapasitas ? (int) $matched->kapasitas : null;
                $info['luas_ruangan'] = $matched->luas_ruangan ? (float) $matched->luas_ruangan : null;
                if (!empty($matched->pj_nama)) {
                    $info['penanggung_jawab'] = $matched->pj_nama;
                }

                $qty_expression = $this->db->field_exists('jumlah', 'sarpras_aset')
                    ? 'SUM(COALESCE(a.jumlah, 1))'
                    : 'COUNT(*)';
                $asset_photo_expression = $this->db->field_exists('foto', 'sarpras_aset') ? 'MAX(a.foto)' : 'NULL';
                $catalog_photo_expression = $this->db->field_exists('foto', 'sarpras_barang') ? 'MAX(b.foto)' : 'NULL';
                $aset_rows = $this->db->select("b.nama_barang, b.merk, b.satuan, k.nama_kategori, a.kondisi, a.status_aset, {$asset_photo_expression} as foto, {$catalog_photo_expression} as foto_barang, {$qty_expression} as qty", false)
                    ->from('sarpras_aset a')
                    ->join('sarpras_barang b', 'b.id = a.barang_id', 'inner')
                    ->join('sarpras_kategori_barang k', 'k.id = b.kategori_id', 'left')
                    ->where('a.ruangan_id', $matched->id)
                    ->where('a.status_aset !=', 'DIHAPUSKAN')
                    ->group_by(['b.id', 'a.kondisi', 'a.status_aset'])
                    ->order_by('b.nama_barang', 'ASC')
                    ->get()->result();

                foreach ($aset_rows as $ar) {
                    $qty = (int) $ar->qty;
                    $info['counts']['total'] += $qty;
                    if (in_array($ar->kondisi, ['SANGAT_BAIK', 'BAIK'])) {
                        $info['counts']['baik'] += $qty;
                    } elseif (in_array($ar->kondisi, ['PERLU_PERAWATAN', 'RUSAK_RINGAN'])) {
                        $info['counts']['perawatan'] += $qty;
                    } else {
                        $info['counts']['rusak'] += $qty;
                    }
                    $info['items'][] = [
                        'nama_barang'   => $ar->nama_barang,
                        'merk'          => $ar->merk ?: '-',
                        'kategori'      => $ar->nama_kategori ?: 'Umum',
                        'satuan'        => $ar->satuan ?: 'Unit',
                        'kondisi'       => $ar->kondisi,
                        'status_aset'   => $ar->status_aset,
                        'foto'          => !empty($ar->foto) ? basename((string) $ar->foto) : null,
                        'foto_barang'   => !empty($ar->foto_barang) ? basename((string) $ar->foto_barang) : null,
                        'qty'           => $qty,
                    ];
                }
            }
        }

        if (!$modern_room_matched) {
            // Legacy tables remain a fallback for rooms not migrated to Sarpras.
            $legacy_map = $this->_get_legacy_sarana_summary_map();
            $legacy_info = $this->_match_sarana_info($legacy_map, $nama);
            if ($legacy_info['status'] !== 'kosong') {
                $info['sarpras_ready'] = true;
                $info['counts'] = [
                    'total' => $legacy_info['total'],
                    'baik' => $legacy_info['baik'],
                    'perawatan' => $legacy_info['perawatan'],
                    'rusak' => $legacy_info['rusak'],
                ];
                $info['items'] = [];
                foreach ($legacy_info['items'] as $item) {
                    $kondisi = strtoupper((string) $item['kondisi']);
                    $info['items'][] = [
                        'nama_barang' => $item['nama'],
                        'merk' => '-',
                        'kategori' => 'Umum',
                        'satuan' => 'Unit',
                        'kondisi' => $kondisi,
                        'status_aset' => 'AKTIF',
                        'qty' => $item['qty'],
                    ];
                }
            }
        }

        echo json_encode(['status' => 'ok', 'data' => $info]);
    }

    private function _get_active_checkin_map($tanggal, $jam)
    {
        $map = [];
        if (!$this->db->table_exists('tbl_ruangan_checkin')) {
            return $map;
        }
        $target_dt = $tanggal . ' ' . $jam . ':59';
        $target_start = $tanggal . ' ' . $jam . ':00';

        $this->db->from('tbl_ruangan_checkin');
        $this->db->where('checkin_at <=', $target_dt);
        $this->db->group_start();
        $this->db->where('checkout_at IS NULL', null, false);
        $this->db->or_where('checkout_at >=', $target_start);
        $this->db->group_end();
        $this->db->where('expired_at >=', $target_start);
        if ($tanggal === date('Y-m-d') && $jam >= date('H:i')) {
            $this->db->where('status', 'aktif');
        }
        $rows = $this->db->order_by('checkin_at', 'DESC')->get()->result();

        foreach ($rows as $row) {
            $nk = $this->_norm_room_key($row->ruangan_nama);
            if ($nk === '') continue;
            if (!isset($map[$nk])) {
                $map[$nk] = ['count' => 0, 'guru' => 0, 'siswa' => 0, 'aktivitas' => $row->keperluan];
            }
            $map[$nk]['count']++;
            $rl = strtolower((string) $row->role);
            if (strpos($rl, 'siswa') !== false) {
                $map[$nk]['siswa']++;
            } else {
                $map[$nk]['guru']++;
            }
        }
        return $map;
    }

    private function _norm_room_key($str)
    {
        $s = strtoupper(trim((string) $str));
        $s = preg_replace('/^(KELAS|RUANG|R\.)\s*/', '', $s);
        return preg_replace('/[^A-Z0-9]/', '', $s);
    }

    private function _get_sarana_summary_map()
    {
        $map = $this->_get_legacy_sarana_summary_map();
        if (!$this->db->table_exists('sarpras_ruangan') || !$this->db->table_exists('sarpras_aset')) {
            return $map;
        }
        $asset_quantity = $this->db->field_exists('jumlah', 'sarpras_aset') ? 'COALESCE(a.jumlah, 1)' : '1';
        $rows = $this->db->select("
                sr.id as ruangan_id, sr.nama_ruangan, sr.kode_ruangan, sr.svg_id,
                SUM(CASE WHEN a.id IS NOT NULL THEN {$asset_quantity} ELSE 0 END) as total_aset,
                SUM(CASE WHEN a.kondisi IN ('SANGAT_BAIK', 'BAIK') THEN {$asset_quantity} ELSE 0 END) as jml_baik,
                SUM(CASE WHEN a.kondisi IN ('PERLU_PERAWATAN', 'RUSAK_RINGAN') THEN {$asset_quantity} ELSE 0 END) as jml_perawatan,
                SUM(CASE WHEN a.kondisi IN ('RUSAK_BERAT', 'TIDAK_DIGUNAKAN') THEN {$asset_quantity} ELSE 0 END) as jml_rusak
            ")
            ->from('sarpras_ruangan sr')
            ->join('sarpras_aset a', "a.ruangan_id = sr.id AND a.status_aset != 'DIHAPUSKAN'", 'left')
            ->where('sr.status', 'AKTIF')
            ->group_by('sr.id')
            ->get()->result();

        $items_by_ruangan = [];
        if ($this->db->table_exists('sarpras_barang')) {
            $qty_expr = $this->db->field_exists('jumlah', 'sarpras_aset') ? 'SUM(COALESCE(a.jumlah, 1))' : 'COUNT(a.id)';
            $item_rows = $this->db->select("a.ruangan_id, b.nama_barang, {$qty_expr} as qty, MAX(a.kondisi) as kondisi", false)
                ->from('sarpras_aset a')
                ->join('sarpras_barang b', 'b.id = a.barang_id', 'inner')
                ->where("a.status_aset !=", 'DIHAPUSKAN')
                ->where('a.ruangan_id IS NOT NULL', null, false)
                ->group_by('a.ruangan_id, b.id, b.nama_barang')
                ->order_by('qty', 'DESC')
                ->get()->result();
            foreach ($item_rows as $ir) {
                $items_by_ruangan[(int) $ir->ruangan_id][] = [
                    'nama'    => $ir->nama_barang,
                    'qty'     => (int) $ir->qty,
                    'kondisi' => $ir->kondisi,
                ];
            }
        }

        $modern_keys = [];
        foreach ($rows as $row) {
            $total = (int) $row->total_aset;
            $rusak = (int) $row->jml_rusak;
            $perawatan = (int) $row->jml_perawatan;
            $baik = (int) $row->jml_baik;

            $status = 'kosong';
            if ($total > 0) {
                if ($rusak > 0) $status = 'rusak';
                elseif ($perawatan > 0) $status = 'perawatan';
                else $status = 'baik';
            }

            $entry = [
                'status'    => $status,
                'total'     => $total,
                'baik'      => $baik,
                'perawatan' => $perawatan,
                'rusak'     => $rusak,
                'items'     => $items_by_ruangan[(int) $row->ruangan_id] ?? [],
            ];
            foreach ([$row->nama_ruangan, $row->kode_ruangan, $row->svg_id] as $k) {
                $nk = $this->_norm_room_key($k);
                if ($nk !== '' && !isset($modern_keys[$nk])) {
                    $map[$nk] = $entry;
                    $modern_keys[$nk] = true;
                }
            }
        }
        return $map;
    }

    /** Build the Live room summary from the Sarpras page's legacy tables. */
    private function _get_legacy_sarana_summary_map()
    {
        $map = [];
        if (!$this->db->table_exists('tbl_sarpras') || !$this->db->table_exists('tbl_sarana')) {
            return $map;
        }

        $required_fields = ['nama_barang', 'prasarana_id', 'jumlah', 'kondisi'];
        foreach ($required_fields as $field) {
            if (!$this->db->field_exists($field, 'tbl_sarana')) {
                return $map;
            }
        }
        if (!$this->db->field_exists('nama_sarpras', 'tbl_sarpras')) {
            return $map;
        }

        $rows = $this->db->select('p.nama_sarpras, s.nama_barang, s.jumlah, s.kondisi')
            ->from('tbl_sarana s')
            ->join('tbl_sarpras p', 'p.id = s.prasarana_id', 'inner')
            ->get()->result();

        foreach ($rows as $row) {
            $key = $this->_norm_room_key($row->nama_sarpras);
            if ($key === '') continue;

            if (!isset($map[$key])) {
                $map[$key] = [
                    'status' => 'kosong', 'total' => 0, 'baik' => 0,
                    'perawatan' => 0, 'rusak' => 0, 'items' => [],
                ];
            }

            $qty = max(0, (int) $row->jumlah);
            $condition = strtoupper(trim((string) $row->kondisi));
            if (in_array($condition, ['BAIK', 'SANGAT BAIK', 'SANGAT_BAIK'], true)) {
                $map[$key]['baik'] += $qty;
                $normalized_condition = 'BAIK';
            } elseif (in_array($condition, ['RUSAK RINGAN', 'PERLU_PERAWATAN'], true)) {
                $map[$key]['perawatan'] += $qty;
                $normalized_condition = 'PERLU_PERAWATAN';
            } else {
                $map[$key]['rusak'] += $qty;
                $normalized_condition = 'RUSAK_BERAT';
            }
            $map[$key]['total'] += $qty;
            $map[$key]['items'][] = [
                'nama' => (string) $row->nama_barang,
                'qty' => $qty,
                'kondisi' => $normalized_condition,
            ];
        }

        foreach ($map as &$entry) {
            if ($entry['total'] > 0) {
                if ($entry['rusak'] > 0) $entry['status'] = 'rusak';
                elseif ($entry['perawatan'] > 0) $entry['status'] = 'perawatan';
                else $entry['status'] = 'baik';
            }
        }
        unset($entry);

        return $map;
    }

    private function _match_sarana_info($map, $name)
    {
        $nk = $this->_norm_room_key($name);
        if (isset($map[$nk])) {
            return $map[$nk];
        }
        return ['status' => 'kosong', 'total' => 0, 'baik' => 0, 'perawatan' => 0, 'rusak' => 0, 'items' => []];
    }

    /**
     * Pemetaan koordinat persis sesuai Denah Ruang Belajar SMAN 4 Tasikmalaya 2026-2027 (Lantai 1 & 2)
     */
    private function _map_rombel_to_exact_layout($rombel_nama, $fallback_idx = 0)
    {
        // Normalisasi nama: "X - 1" atau "X 1" -> "X-1"
        $key = strtoupper(preg_replace('/\s*-\s*/', '-', trim($rombel_nama)));

        $map = [
            // === LANTAI 1 ===
            // Baris Utara Atas (Rapat menyatu membentuk gedung 2 lantai yang rapi)
            'X-6'   => ['gedung' => 'utara',   'lantai' => 1, 'x' => -14, 'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'X-5'   => ['gedung' => 'utara',   'lantai' => 1, 'x' => -7,  'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'X-4'   => ['gedung' => 'utara',   'lantai' => 1, 'x' => 3,   'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'X-3'   => ['gedung' => 'utara',   'lantai' => 1, 'x' => 10,  'z' => -28, 'w' => 7.0, 'd' => 5.5],
            // Baris Utara Bawah
            'XII-4' => ['gedung' => 'utara',   'lantai' => 1, 'x' => -28, 'z' => -19, 'w' => 7.0, 'd' => 5.5],
            'XII-5' => ['gedung' => 'utara',   'lantai' => 1, 'x' => -21, 'z' => -19, 'w' => 7.0, 'd' => 5.5],
            'XII-6' => ['gedung' => 'utara',   'lantai' => 1, 'x' => -14, 'z' => -19, 'w' => 7.0, 'd' => 5.5],
            'XII-7' => ['gedung' => 'utara',   'lantai' => 1, 'x' => -4,  'z' => -19, 'w' => 7.0, 'd' => 5.5],
            'X-1'   => ['gedung' => 'utara',   'lantai' => 1, 'x' => 3,   'z' => -19, 'w' => 7.0, 'd' => 5.5],
            'X-2'   => ['gedung' => 'utara',   'lantai' => 1, 'x' => 10,  'z' => -19, 'w' => 7.0, 'd' => 5.5],
            // Sayap Barat (Bawah Parkiran Guru)
            'XII-3' => ['gedung' => 'barat',   'lantai' => 1, 'x' => -26, 'z' => -2,  'w' => 7.0, 'd' => 5.5],
            'XII-2' => ['gedung' => 'barat',   'lantai' => 1, 'x' => -19, 'z' => -2,  'w' => 7.0, 'd' => 5.5],
            'XII-1' => ['gedung' => 'barat',   'lantai' => 1, 'x' => -19, 'z' => 6,   'w' => 7.0, 'd' => 5.5],
            // Sayap Selatan & Tenggara
            'XII-8' => ['gedung' => 'selatan', 'lantai' => 1, 'x' => -2,  'z' => 20,  'w' => 6.8, 'd' => 5.5],
            'XII-9' => ['gedung' => 'selatan', 'lantai' => 1, 'x' => -2,  'z' => 26,  'w' => 6.8, 'd' => 5.5],
            'XII-10'=> ['gedung' => 'selatan', 'lantai' => 1, 'x' => 8,   'z' => 20,  'w' => 6.8, 'd' => 5.5],
            'XII-11'=> ['gedung' => 'selatan', 'lantai' => 1, 'x' => 8,   'z' => 26,  'w' => 6.8, 'd' => 5.5],

            // === LANTAI 2 ===
            // Baris Utara Atas
            'XI-1'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => -21, 'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'XI-2'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => -14, 'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'XI-3'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => -7,  'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'XI-4'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => 3,   'z' => -28, 'w' => 7.0, 'd' => 5.5],
            'XI-5'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => 10,  'z' => -28, 'w' => 7.0, 'd' => 5.5],
            // Baris Utara Bawah
            'XI-7'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => -4,  'z' => -19, 'w' => 7.0, 'd' => 5.5],
            'XI-6'  => ['gedung' => 'utara',   'lantai' => 2, 'x' => 3,   'z' => -19, 'w' => 7.0, 'd' => 5.5],
            // Sayap Barat
            'XI-9'  => ['gedung' => 'barat',   'lantai' => 2, 'x' => -26, 'z' => -2,  'w' => 7.0, 'd' => 5.5],
            'XI-8'  => ['gedung' => 'barat',   'lantai' => 2, 'x' => -19, 'z' => -2,  'w' => 7.0, 'd' => 5.5],
            'XI-10' => ['gedung' => 'barat',   'lantai' => 2, 'x' => -26, 'z' => 6,   'w' => 7.0, 'd' => 5.5],
            'XI-11' => ['gedung' => 'barat',   'lantai' => 2, 'x' => -19, 'z' => 6,   'w' => 7.0, 'd' => 5.5],
            // Poros Tengah (Lantai 2)
            'X-7'   => ['gedung' => 'tengah',  'lantai' => 2, 'x' => -7,  'z' => 1,   'w' => 6.2, 'd' => 5.5],
            'X-8'   => ['gedung' => 'tengah',  'lantai' => 2, 'x' => -7,  'z' => 7,   'w' => 6.2, 'd' => 5.5],
            // Sayap Selatan & Tenggara (Lantai 2)
            'X-9'   => ['gedung' => 'selatan', 'lantai' => 2, 'x' => -2,  'z' => 20,  'w' => 6.8, 'd' => 5.5],
            'X-10'  => ['gedung' => 'selatan', 'lantai' => 2, 'x' => -2,  'z' => 26,  'w' => 6.8, 'd' => 5.5],
            'X-11'  => ['gedung' => 'selatan', 'lantai' => 2, 'x' => 8,   'z' => 20,  'w' => 6.8, 'd' => 5.5],
            'X-12'  => ['gedung' => 'selatan', 'lantai' => 2, 'x' => 8,   'z' => 26,  'w' => 6.8, 'd' => 5.5],
        ];

        if (isset($map[$key])) {
            return $map[$key];
        }

        // Fallback posisi jika ada nama rombel baru
        return [
            'gedung' => 'selatan',
            'lantai' => 1,
            'x'      => 16 + ($fallback_idx % 3) * 7,
            'z'      => 10 + floor($fallback_idx / 3) * 6,
            'w'      => 6.0,
            'd'      => 5.0,
        ];
    }

    /**
     * Daftar Fasilitas Non-Kelas sesuai Denah Resmi SMAN 4 Tasikmalaya 2026-2027
     */
    private function _get_campus_facilities()
    {
        return [
            // Lantai 1
            ['label' => 'R. Tata Usaha', 'lantai' => 1, 'x' => -28, 'z' => -28, 'w' => 7.0, 'd' => 5.5, 'color' => '#cbd5e1'],
            ['label' => 'Gudang TU',     'lantai' => 1, 'x' => -21, 'z' => -28, 'w' => 7.0, 'd' => 5.5, 'color' => '#cbd5e1'],
            ['label' => 'Kantin Utara',  'lantai' => 1, 'x' => 18,  'z' => -24, 'w' => 7.0, 'd' => 12.0,'color' => '#fde68a'],
            ['label' => 'UKS',           'lantai' => 1, 'x' => -26, 'z' => 6,   'w' => 7.0, 'd' => 5.5, 'color' => '#fecaca'],
            ['label' => 'R. Wakasek',    'lantai' => 1, 'x' => -7,  'z' => -11, 'w' => 6.2, 'd' => 3.5, 'color' => '#bfdbfe'],
            ['label' => 'WC Siswa Lt. 1','lantai' => 1, 'x' => -0.5,'z' => -10.5,'w'=> 4.8, 'd' => 5.0, 'color' => '#bae6fd'],
            ['label' => 'R. Kepsek',     'lantai' => 1, 'x' => -7,  'z' => -7,  'w' => 6.2, 'd' => 3.5, 'color' => '#93c5fd'],
            ['label' => 'R. Rapat',      'lantai' => 1, 'x' => -7,  'z' => -3,  'w' => 6.2, 'd' => 3.5, 'color' => '#bfdbfe'],
            ['label' => 'Ruang Guru',    'lantai' => 1, 'x' => -7,  'z' => 4,   'w' => 6.2, 'd' => 9.0, 'color' => '#ddd6fe'],
            ['label' => 'Kantin',        'lantai' => 1, 'x' => -7,  'z' => 12,  'w' => 6.2, 'd' => 4.2, 'color' => '#fde68a'],
            ['label' => 'Lab. Fisika',   'lantai' => 1, 'x' => -9,  'z' => 23,  'w' => 6.0, 'd' => 6.0, 'color' => '#a5f3fc'],
            ['label' => 'Mesjid',        'lantai' => 1, 'x' => -37, 'z' => 22,  'w' => 8.0, 'd' => 13.0,'color' => '#fef08a'],
            // Lantai 2
            ['label' => 'Ruang Server',  'lantai' => 2, 'x' => -35, 'z' => -28, 'w' => 7.0, 'd' => 5.5, 'color' => '#93c5fd', 'is_ai_office' => true],
            ['label' => 'Ruang BP/BK',   'lantai' => 2, 'x' => -28, 'z' => -28, 'w' => 7.0, 'd' => 5.5, 'color' => '#fbcfe8'],
            ['label' => 'Lab. Kimia',    'lantai' => 2, 'x' => -28, 'z' => -19, 'w' => 7.0, 'd' => 5.5, 'color' => '#a5f3fc'],
            ['label' => 'Lab. Komputer', 'lantai' => 2, 'x' => -17.5,'z'=> -19, 'w' => 14.0,'d' => 5.5, 'color' => '#99f6e4'],
            ['label' => 'Lab. Biologi',  'lantai' => 2, 'x' => 10,  'z' => -19, 'w' => 7.0, 'd' => 5.5, 'color' => '#a5f3fc'],
            ['label' => 'Lab. Multimedia','lantai'=> 2, 'x' => -7,  'z' => -7,  'w' => 6.2, 'd' => 8.5, 'color' => '#99f6e4'],
            ['label' => 'WC Siswa Lt. 2','lantai'=> 2, 'x' => -0.5,'z' => -10.5,'w'=> 4.8, 'd' => 5.0, 'color' => '#7dd3fc'],
            ['label' => 'Ruang OSIS',    'lantai' => 2, 'x' => -7,  'z' => 12,  'w' => 6.2, 'd' => 4.2, 'color' => '#fed7aa'],
            ['label' => 'Perpustakaan',  'lantai' => 2, 'x' => -9,  'z' => 23,  'w' => 6.0, 'd' => 6.0, 'color' => '#fde68a'],
        ];
    }

    private function _pick_jadwal_for_time($jadwals, $jam)
    {
        if (empty($jadwals)) return null;
        $jam_norm = substr(str_replace('.', ':', trim((string) $jam)), 0, 5);
        foreach ($jadwals as $j) {
            $jm = substr(str_replace('.', ':', trim((string) ($j->jam_mulai ?: '07:00'))), 0, 5);
            $js = substr(str_replace('.', ':', trim((string) ($j->jam_selesai ?: '08:30'))), 0, 5);
            if ($jam_norm >= $jm && $jam_norm < $js) {
                return $j;
            }
        }
        return null;
    }

    private function _get_jp_slots($hari = null)
    {
        $is_jumat = $hari && strcasecmp(trim((string) $hari), 'Jumat') === 0;
        try {
            if ($this->db->table_exists('tbl_waktu_pembelajaran')) {
                $rows = $this->db->where('hari_tipe', $is_jumat ? 'jumat' : 'reguler')
                    ->where('tipe', 'jam')
                    ->order_by('urutan', 'ASC')
                    ->get('tbl_waktu_pembelajaran')
                    ->result();
                if (!empty($rows)) {
                    $slots = [];
                    foreach ($rows as $r) {
                        $jp_ke = (int) ($r->jam_ke ?? 0);
                        $start = substr(str_replace('.', ':', trim((string) ($r->jam_mulai ?? ''))), 0, 5);
                        $end   = substr(str_replace('.', ':', trim((string) ($r->jam_selesai ?? ''))), 0, 5);
                        if ($jp_ke <= 0 || !$start || !$end) continue;
                        $slots[] = [
                            'jp'    => $jp_ke,
                            'label' => 'JP ' . $jp_ke . ' (' . $start . ' - ' . $end . ')',
                            'start' => $start,
                            'end'   => $end,
                        ];
                    }
                    if (!empty($slots)) return $slots;
                }
            } elseif (file_exists(APPPATH . 'models/Jadwal_model.php')) {
                if (!isset($this->Jadwal_model)) {
                    $this->load->model('Jadwal_model');
                }
                if (isset($this->Jadwal_model) && method_exists($this->Jadwal_model, 'get_waktu_pembelajaran')) {
                    $waktu = $this->Jadwal_model->get_waktu_pembelajaran();
                    if (!empty($waktu['slots'])) {
                        $slots = [];
                        foreach ($waktu['slots'] as $idx => $s) {
                            $start = $is_jumat ? ($s['j_start_colon'] ?? $s['start_colon'] ?? '') : ($s['start_colon'] ?? '');
                            $end   = $is_jumat ? ($s['j_end_colon'] ?? $s['end_colon'] ?? '') : ($s['end_colon'] ?? '');
                            if (!$start || !$end) continue;
                            $slots[] = [
                                'jp'    => (int) $idx,
                                'label' => 'JP ' . (int) $idx . ' (' . $start . ' - ' . $end . ')',
                                'start' => $start,
                                'end'   => $end,
                            ];
                        }
                        if (!empty($slots)) return $slots;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Gunakan fallback slot default bila model/tabel waktu belum tersedia
        }
        return [
            ['jp' => 1,  'label' => 'JP 1 (06:30 - 07:15)',  'start' => '06:30', 'end' => '07:15'],
            ['jp' => 2,  'label' => 'JP 2 (07:15 - 08:00)',  'start' => '07:15', 'end' => '08:00'],
            ['jp' => 3,  'label' => 'JP 3 (08:00 - 08:45)',  'start' => '08:00', 'end' => '08:45'],
            ['jp' => 4,  'label' => 'JP 4 (08:45 - 09:30)',  'start' => '08:45', 'end' => '09:30'],
            ['jp' => 5,  'label' => 'JP 5 (09:45 - 10:30)',  'start' => '09:45', 'end' => '10:30'],
            ['jp' => 6,  'label' => 'JP 6 (10:30 - 11:15)',  'start' => '10:30', 'end' => '11:15'],
            ['jp' => 7,  'label' => 'JP 7 (12:00 - 12:45)',  'start' => '12:00', 'end' => '12:45'],
            ['jp' => 8,  'label' => 'JP 8 (12:45 - 13:30)',  'start' => '12:45', 'end' => '13:30'],
            ['jp' => 9,  'label' => 'JP 9 (13:30 - 14:15)',  'start' => '13:30', 'end' => '14:15'],
            ['jp' => 10, 'label' => 'JP 10 (14:15 - 15:00)', 'start' => '14:15', 'end' => '15:00'],
        ];
    }

    private function _detect_active_jp($jam, $slots)
    {
        $jam_norm = substr(str_replace('.', ':', trim((string) $jam)), 0, 5);
        foreach ($slots as $s) {
            if ($jam_norm >= $s['start'] && $jam_norm < $s['end']) {
                return $s;
            }
        }
        return ['jp' => '-', 'label' => 'Di Luar Jam KBM', 'start' => $jam_norm, 'end' => $jam_norm];
    }

    private function _get_hari_indonesia($tanggal)
    {
        $day_en = date('l', strtotime($tanggal));
        $map = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];
        return $map[$day_en] ?? 'Senin';
    }

    private function _format_tanggal_indo($tanggal)
    {
        $ts = strtotime($tanggal);
        $hari = $this->_get_hari_indonesia($tanggal);
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $hari . ', ' . date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }

    /**
     * Sajikan foto guru untuk WebGL/Canvas same-origin fallback (lokal atau ambil dari SIAGA).
     */
    public function foto_guru()
    {
        $raw = (string) $this->input->get('f');
        $file = basename(str_replace(["\0", '\\'], ['', '/'], rawurldecode($raw)));
        $default_path = FCPATH . 'assets/foto_guru/default.jpg';

        $send_image = function ($bytes, $ext) {
            $mime = 'image/jpeg';
            if ($ext === 'png') $mime = 'image/png';
            elseif ($ext === 'webp') $mime = 'image/webp';
            elseif ($ext === 'gif') $mime = 'image/gif';
            header('Content-Type: ' . $mime);
            header('Cache-Control: public, max-age=86400');
            echo $bytes;
        };

        if ($file !== '' && $file !== '.' && $file !== '..' && $file !== 'default.jpg') {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $local_path = FCPATH . 'assets/foto_guru/' . $file;
            if (is_file($local_path) && is_readable($local_path)) {
                $send_image(file_get_contents($local_path), $ext);
                return;
            }

            $remote_url = 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . rawurlencode($file);
            $bytes = false;
            if (function_exists('curl_init')) {
                $ch = curl_init($remote_url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT        => 5,
                    CURLOPT_CONNECTTIMEOUT => 3,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);
                $res = curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($code === 200 && $res !== false && $res !== '') {
                    $bytes = $res;
                }
            } elseif (ini_get('allow_url_fopen')) {
                $ctx = stream_context_create(['http' => ['timeout' => 5], 'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
                $res = @file_get_contents($remote_url, false, $ctx);
                if ($res !== false && $res !== '') {
                    $bytes = $res;
                }
            }

            if ($bytes !== false) {
                $send_image($bytes, $ext);
                return;
            }
        }

        if (is_file($default_path) && is_readable($default_path)) {
            $send_image(file_get_contents($default_path), 'jpg');
        } else {
            show_404();
        }
    }

    /**
     * Resolve URL foto guru: pakai file lokal jika ada, jika tidak ambil dari server SIAGA.
     */
    private function _resolve_guru_foto_url($foto)
    {
        $foto = trim((string) $foto);
        if ($foto === '' || $foto === 'default.jpg') {
            return base_url('assets/foto_guru/default.jpg');
        }
        if (preg_match('#^https?://#i', $foto)) {
            return $foto;
        }
        $safe_file = ltrim(str_replace('\\', '/', $foto), '/');
        if (strpos($safe_file, 'assets/') === 0) {
            $local_rel = $safe_file;
            $siaga_rel = $safe_file;
        } else {
            $local_rel = 'assets/foto_guru/' . $safe_file;
            $siaga_rel = 'assets/foto_guru/' . implode('/', array_map('rawurlencode', explode('/', $safe_file)));
        }
        if (file_exists(FCPATH . $local_rel)) {
            $encoded_local = implode('/', array_map('rawurlencode', explode('/', $local_rel)));
            return base_url($encoded_local);
        }
        return 'https://siaga.sman4-tsm.sch.id/' . $siaga_rel;
    }

    /**
     * Resolve URL lampiran jurnal KBM: pakai lokal jika ada, jika tidak ambil dari server SIAGA.
     */
    private function _resolve_lampiran_url($lampiran)
    {
        $lampiran = trim((string) $lampiran);
        if ($lampiran === '' || !preg_match('/\.(jpg|jpeg|png|webp)$/i', $lampiran)) {
            return null;
        }
        if (preg_match('#^https?://#i', $lampiran)) {
            return $lampiran;
        }
        $clean = ltrim(str_replace('\\', '/', $lampiran), '/');
        if (file_exists(FCPATH . $clean)) {
            return base_url($clean);
        }
        return 'https://siaga.sman4-tsm.sch.id/' . implode('/', array_map('rawurlencode', explode('/', $clean)));
    }
}
