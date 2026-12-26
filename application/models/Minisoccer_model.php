<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Minisoccer_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensure_table();
    }

    public function ensure_table()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS tbl_minisoccer_guest (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(120) NOT NULL,
            keterangan VARCHAR(120) NULL DEFAULT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_by VARCHAR(100) NULL DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX (is_active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS tbl_minisoccer (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tanggal DATE NOT NULL,
            guru_id INT NULL DEFAULT NULL,
            guest_id INT NULL DEFAULT NULL,
            jumlah_main INT NOT NULL DEFAULT 1,
            jumlah_gol INT NOT NULL DEFAULT 0,
            hasil ENUM('menang','seri','kalah') NOT NULL DEFAULT 'menang',
            poin INT NOT NULL DEFAULT 0,
            catatan VARCHAR(255) NULL DEFAULT NULL,
            created_by VARCHAR(100) NULL DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX (guru_id),
            INDEX (guest_id),
            INDEX (tanggal)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Migrasi aman untuk tabel lama yang belum memiliki kolom guest_id / guru_id nullable
        if (!$this->db->field_exists('guest_id', 'tbl_minisoccer')) {
            $this->db->query("ALTER TABLE tbl_minisoccer MODIFY COLUMN guru_id INT NULL DEFAULT NULL");
            $this->db->query("ALTER TABLE tbl_minisoccer ADD COLUMN guest_id INT NULL DEFAULT NULL AFTER guru_id, ADD INDEX idx_minisoccer_guest (guest_id)");
        }
    }

    public function ensure_menu_registered()
    {
        if (!$this->db->table_exists('tbl_menu') || !$this->db->table_exists('tbl_submenu')) {
            return;
        }
        $exists = $this->db->where('url', 'minisoccer')->get('tbl_submenu')->row();
        if ($exists) {
            return;
        }

        $parent = $this->db->where('title', 'Layanan Sekolah')->get('tbl_menu')->row();
        if (!$parent) {
            $parent = $this->db->where('url', '#')->where('is_active', 1)->order_by('urutan', 'ASC')->get('tbl_menu')->row();
        }
        if (!$parent) {
            return;
        }

        $fields = $this->db->list_fields('tbl_submenu');
        $row = [
            'menu_id'          => (int) $parent->id,
            'kategori_submenu' => in_array('kategori_submenu', $fields, true) ? 'Olahraga & Kebersamaan' : null,
            'title'            => 'Mini Soccer Guru',
            'url'              => 'minisoccer',
            'akses_role'       => 'administrator,superadmin,admin,guru,kurikulum,wakasek,operator,kepsek',
            'urutan'           => 15,
            'is_active'        => 1,
        ];
        if (in_array('akses_users', $fields, true)) {
            $row['akses_users'] = '';
        }
        $this->db->insert('tbl_submenu', array_intersect_key($row, array_flip($fields)));
    }

    public function get_guru_laki_aktif()
    {
        $this->db->from('tbl_guru');
        if ($this->db->field_exists('guru_status', 'tbl_guru')) {
            $this->db->where('LOWER(COALESCE(guru_status, "aktif")) =', 'aktif');
        }

        $gender_col = null;
        foreach (['guru_jk', 'guru_jenkel', 'guru_kelamin', 'jenis_kelamin', 'kelamin', 'jenkel', 'jk'] as $col) {
            if ($this->db->field_exists($col, 'tbl_guru')) {
                $gender_col = $col;
                break;
            }
        }
        if ($gender_col !== null) {
            $this->db->where_in("LOWER(TRIM(COALESCE({$gender_col}, '')))", ['l', 'laki-laki', 'laki laki', 'pria']);
        }

        $this->db->order_by('guru_namalengkap', 'ASC');
        return $this->db->get()->result();
    }

    public function get_guests_aktif()
    {
        return $this->db->from('tbl_minisoccer_guest')
            ->where('is_active', 1)
            ->order_by('nama', 'ASC')
            ->get()->result();
    }

    public function get_all_guests()
    {
        return $this->db->select('g.*, COUNT(m.id) AS total_catatan, COALESCE(SUM(m.poin), 0) AS total_poin', FALSE)
            ->from('tbl_minisoccer_guest g')
            ->join('tbl_minisoccer m', 'm.guest_id = g.id', 'left')
            ->group_by('g.id')
            ->order_by('g.is_active', 'DESC')
            ->order_by('g.nama', 'ASC')
            ->get()->result();
    }

    public function find_guest_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get('tbl_minisoccer_guest')->row();
    }

    public function find_guest_by_name($nama)
    {
        return $this->db->where('LOWER(TRIM(nama))', strtolower(trim((string) $nama)))
            ->get('tbl_minisoccer_guest')->row();
    }

    public function insert_guest($data)
    {
        $this->db->insert('tbl_minisoccer_guest', $data);
        return $this->db->insert_id();
    }

    public function update_guest($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('tbl_minisoccer_guest', $data);
    }

    public function delete_or_deactivate_guest($id)
    {
        $id = (int) $id;
        $has_matches = $this->db->where('guest_id', $id)->count_all_results('tbl_minisoccer') > 0;
        if ($has_matches) {
            $this->db->where('id', $id)->update('tbl_minisoccer_guest', ['is_active' => 0]);
            return 'deactivated';
        }
        $this->db->where('id', $id)->delete('tbl_minisoccer_guest');
        return 'deleted';
    }

    public function get_klasemen()
    {
        $gurus = $this->get_guru_laki_aktif();
        $guests = $this->db->from('tbl_minisoccer_guest')->order_by('nama', 'ASC')->get()->result();

        // Statistik untuk Guru
        $guru_rows = $this->db->select("
                guru_id,
                SUM(jumlah_main) AS total_main,
                SUM(CASE WHEN hasil = 'menang' THEN jumlah_main ELSE 0 END) AS total_menang,
                SUM(CASE WHEN hasil = 'seri' THEN jumlah_main ELSE 0 END) AS total_seri,
                SUM(CASE WHEN hasil = 'kalah' THEN jumlah_main ELSE 0 END) AS total_kalah,
                SUM(jumlah_gol) AS total_gol,
                SUM(poin) AS total_poin
            ")
            ->from('tbl_minisoccer')
            ->where('guru_id IS NOT NULL', null, false)
            ->where('guru_id >', 0)
            ->group_by('guru_id')
            ->get()->result();

        $guru_stat_map = [];
        foreach ($guru_rows as $r) {
            $guru_stat_map[(int) $r->guru_id] = $r;
        }

        // Statistik untuk Guest
        $guest_rows = $this->db->select("
                guest_id,
                SUM(jumlah_main) AS total_main,
                SUM(CASE WHEN hasil = 'menang' THEN jumlah_main ELSE 0 END) AS total_menang,
                SUM(CASE WHEN hasil = 'seri' THEN jumlah_main ELSE 0 END) AS total_seri,
                SUM(CASE WHEN hasil = 'kalah' THEN jumlah_main ELSE 0 END) AS total_kalah,
                SUM(jumlah_gol) AS total_gol,
                SUM(poin) AS total_poin
            ")
            ->from('tbl_minisoccer')
            ->where('guest_id IS NOT NULL', null, false)
            ->where('guest_id >', 0)
            ->group_by('guest_id')
            ->get()->result();

        $guest_stat_map = [];
        foreach ($guest_rows as $r) {
            $guest_stat_map[(int) $r->guest_id] = $r;
        }

        $klasemen = [];

        foreach ($gurus as $g) {
            $st = $guru_stat_map[(int) $g->guru_id] ?? null;
            $klasemen[] = (object) [
                'player_type'      => 'guru',
                'player_key'       => 'guru:' . (int) $g->guru_id,
                'guru_id'          => (int) $g->guru_id,
                'guest_id'         => null,
                'guru_namalengkap' => $g->guru_namalengkap,
                'keterangan'       => '',
                'guru_nip'         => $g->guru_nip ?? '-',
                'guru_photo'       => $g->guru_foto ?? ($g->foto ?? ($g->guru_photo ?? '')),
                'total_main'       => $st ? (int) $st->total_main : 0,
                'total_menang'     => $st ? (int) $st->total_menang : 0,
                'total_seri'       => $st ? (int) $st->total_seri : 0,
                'total_kalah'      => $st ? (int) $st->total_kalah : 0,
                'total_gol'        => $st ? (int) $st->total_gol : 0,
                'total_poin'       => $st ? (int) $st->total_poin : 0,
            ];
        }

        foreach ($guests as $gst) {
            $st = $guest_stat_map[(int) $gst->id] ?? null;
            $has_played = $st && ((int) $st->total_main > 0);
            if ((int) $gst->is_active !== 1 && !$has_played) {
                continue;
            }
            $klasemen[] = (object) [
                'player_type'      => 'guest',
                'player_key'       => 'guest:' . (int) $gst->id,
                'guru_id'          => null,
                'guest_id'         => (int) $gst->id,
                'guru_namalengkap' => $gst->nama,
                'keterangan'       => trim((string) ($gst->keterangan ?? '')),
                'guru_nip'         => 'GUEST',
                'guru_photo'       => '',
                'total_main'       => $st ? (int) $st->total_main : 0,
                'total_menang'     => $st ? (int) $st->total_menang : 0,
                'total_seri'       => $st ? (int) $st->total_seri : 0,
                'total_kalah'      => $st ? (int) $st->total_kalah : 0,
                'total_gol'        => $st ? (int) $st->total_gol : 0,
                'total_poin'       => $st ? (int) $st->total_poin : 0,
            ];
        }

        usort($klasemen, function ($a, $b) {
            if ($b->total_poin !== $a->total_poin) {
                return $b->total_poin <=> $a->total_poin;
            }
            $a_played = $a->total_main > 0 ? 1 : 0;
            $b_played = $b->total_main > 0 ? 1 : 0;
            if ($b_played !== $a_played) {
                return $b_played <=> $a_played;
            }
            if ($b->total_gol !== $a->total_gol) {
                return $b->total_gol <=> $a->total_gol;
            }
            if ($b->total_menang !== $a->total_menang) {
                return $b->total_menang <=> $a->total_menang;
            }
            if ($b->total_main !== $a->total_main) {
                return $b->total_main <=> $a->total_main;
            }
            return strcmp((string) $a->guru_namalengkap, (string) $b->guru_namalengkap);
        });

        return $klasemen;
    }

    public function get_riwayat($limit = 100)
    {
        $photo_select = "'' AS guru_photo";
        foreach (['guru_foto', 'foto', 'guru_photo'] as $pcol) {
            if ($this->db->field_exists($pcol, 'tbl_guru')) {
                $photo_select = "COALESCE(g.{$pcol}, '') AS guru_photo";
                break;
            }
        }
        return $this->db->select("
                m.*,
                COALESCE(g.guru_namalengkap, gst.nama, 'Pemain') AS guru_namalengkap,
                CASE WHEN m.guest_id IS NOT NULL AND m.guest_id > 0 THEN 'guest' ELSE 'guru' END AS player_type,
                COALESCE(gst.keterangan, '') AS guest_keterangan,
                {$photo_select}
            ", FALSE)
            ->from('tbl_minisoccer m')
            ->join('tbl_guru g', 'g.guru_id = m.guru_id', 'left')
            ->join('tbl_minisoccer_guest gst', 'gst.id = m.guest_id', 'left')
            ->order_by('m.tanggal', 'DESC')
            ->order_by('m.id', 'DESC')
            ->limit((int) $limit)
            ->get()->result();
    }

    public function insert_match($data)
    {
        $this->db->insert('tbl_minisoccer', $data);
        return $this->db->insert_id();
    }

    public function find_match_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get('tbl_minisoccer')->row();
    }

    public function update_match($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('tbl_minisoccer', $data);
    }

    public function delete_match($id)
    {
        return $this->db->where('id', (int) $id)->delete('tbl_minisoccer');
    }

    public function get_inputted_guru_ids_by_date($tanggal)
    {
        $rows = $this->db->select('DISTINCT(guru_id) as guru_id', FALSE)
            ->from('tbl_minisoccer')
            ->where('tanggal', $tanggal)
            ->where('guru_id IS NOT NULL', null, false)
            ->where('guru_id >', 0)
            ->get()->result();
        return array_map(function ($r) {
            return (int) $r->guru_id;
        }, $rows);
    }

    public function get_inputted_player_keys_by_date($tanggal, $exclude_match_id = 0)
    {
        $this->db->select('guru_id, guest_id')
            ->from('tbl_minisoccer')
            ->where('tanggal', $tanggal);
        if ((int) $exclude_match_id > 0) {
            $this->db->where('id !=', (int) $exclude_match_id);
        }
        $rows = $this->db->get()->result();

        $keys = [];
        foreach ($rows as $r) {
            if (!empty($r->guest_id) && (int) $r->guest_id > 0) {
                $keys[] = 'guest:' . (int) $r->guest_id;
            } elseif (!empty($r->guru_id) && (int) $r->guru_id > 0) {
                $keys[] = 'guru:' . (int) $r->guru_id;
            }
        }
        return array_values(array_unique($keys));
    }
}
