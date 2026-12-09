<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->ensure_columns_exist();
    }

    private function ensure_columns_exist() {
        if (!$this->db->table_exists('tbl_guru')) {
            return;
        }
        $this->load->dbforge();
        $columns = [
            'guru_nohp'              => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE, 'default' => NULL],
            'guru_tgl_lahir'         => ['type' => 'DATE', 'null' => TRUE, 'default' => NULL],
            'guru_tempat_lahir'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_nuptk'             => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE, 'default' => NULL],
            'guru_nik'               => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE, 'default' => NULL],
            'guru_jabatan'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_status_kepegawaian'=> ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'guru_golongan'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'guru_pendidikan'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE, 'default' => NULL],
            'guru_email'             => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_alamat'            => ['type' => 'TEXT', 'null' => TRUE, 'default' => NULL],
            'guru_provinsi'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_kota'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_kecamatan'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_kelurahan'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE, 'default' => NULL],
            'guru_alamat_detail'     => ['type' => 'TEXT', 'null' => TRUE, 'default' => NULL],
        ];
        $existing = $this->db->list_fields('tbl_guru');
        foreach ($columns as $col => $def) {
            if (!in_array($col, $existing, true)) {
                $this->dbforge->add_column('tbl_guru', [$col => $def]);
            }
        }
    }

    function get_all_guru($active_only = true){
        if ($active_only) {
            $this->db->where('status', 1);
        }
        $this->db->order_by("CASE WHEN guru_nip REGEXP '^[0-9]+$' THEN 1 ELSE 2 END ASC, guru_nip ASC, guru_namalengkap ASC", '', FALSE);
        return $this->db->get('tbl_guru');
    }

    function get_retired_guru(){
        $this->db->where('status', 0);
        $this->db->order_by("CASE WHEN guru_nip REGEXP '^[0-9]+$' THEN 1 ELSE 2 END ASC, guru_nip ASC, guru_namalengkap ASC", '', FALSE);
        return $this->db->get('tbl_guru');
    }

    function rombel_walikelas($tahun_id = null){
        // Cek apakah kolom gurubp_id ada di tabel siswa
        try {
            $columns = $this->db->list_fields('tbl_siswa');
            $has_gurubp = in_array('gurubp_id', $columns);
        } catch (Exception $e) {
            $has_gurubp = false;
        }
        
        $this->db->select('
            tbl_rombel.*,
            tbl_guru.guru_namalengkap,
            tbl_guru.foto as guru_foto,
            (
                (SELECT COUNT(*) FROM tbl_siswa WHERE tbl_siswa.rombel_id = tbl_rombel.rombel_id AND tbl_siswa.status = "1") 
                + 
                (SELECT COUNT(*) FROM tbl_riwayat_kelas r WHERE r.rombel_id = tbl_rombel.rombel_id AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = tbl_rombel.rombel_id AND status = "1"))
            ) as jumlah_siswa,
            (
                (SELECT COUNT(*) FROM tbl_siswa WHERE tbl_siswa.rombel_id = tbl_rombel.rombel_id AND tbl_siswa.status = "1" AND tbl_siswa.jenis_kelamin = "l")
                +
                (SELECT COUNT(*) FROM tbl_riwayat_kelas r JOIN tbl_siswa s ON r.nim = s.nim WHERE r.rombel_id = tbl_rombel.rombel_id AND s.jenis_kelamin = "l" AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = tbl_rombel.rombel_id AND status = "1"))
            ) as jumlah_siswa_laki,
            (
                (SELECT COUNT(*) FROM tbl_siswa WHERE tbl_siswa.rombel_id = tbl_rombel.rombel_id AND tbl_siswa.status = "1" AND tbl_siswa.jenis_kelamin = "p")
                +
                (SELECT COUNT(*) FROM tbl_riwayat_kelas r JOIN tbl_siswa s ON r.nim = s.nim WHERE r.rombel_id = tbl_rombel.rombel_id AND s.jenis_kelamin = "p" AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = tbl_rombel.rombel_id AND status = "1"))
            ) as jumlah_siswa_perempuan
        ');
        
        if ($has_gurubp) {
            $this->db->select('
                (SELECT s.gurubp_id FROM tbl_siswa s 
                 WHERE s.rombel_id = tbl_rombel.rombel_id AND s.status = "1" AND s.gurubp_id IS NOT NULL 
                 LIMIT 1) as guru_bk_id,
                (SELECT g.guru_namalengkap FROM tbl_guru g 
                 WHERE g.guru_id = (
                     SELECT s.gurubp_id FROM tbl_siswa s 
                     WHERE s.rombel_id = tbl_rombel.rombel_id AND s.status = "1" AND s.gurubp_id IS NOT NULL 
                     LIMIT 1
                 ) LIMIT 1) as guru_bk_nama,
                (SELECT g.foto FROM tbl_guru g 
                 WHERE g.guru_id = (
                     SELECT s.gurubp_id FROM tbl_siswa s 
                     WHERE s.rombel_id = tbl_rombel.rombel_id AND s.status = "1" AND s.gurubp_id IS NOT NULL 
                     LIMIT 1
                 ) LIMIT 1) as guru_bk_foto
            ', false);
        } else {
            $this->db->select('NULL as guru_bk_id, NULL as guru_bk_nama, NULL as guru_bk_foto', false);
        }
        
        $this->db->from('tbl_rombel');
        $this->db->join('tbl_guru', 'tbl_rombel.walikelas_id = tbl_guru.guru_id', 'left');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        if ($tahun_id !== null) {
            $this->db->where('tbl_rombel.tahun_id', $tahun_id);
        } else {
            $this->db->where('tbl_tahunajaran.status', 'Aktif');
        }
        $this->db->order_by("SUBSTRING_INDEX(tbl_rombel.rombel_nama, ' - ', 1) ASC, CAST(SUBSTRING_INDEX(tbl_rombel.rombel_nama, ' - ', -1) AS UNSIGNED) ASC", '', FALSE);
        return $this->db->get();
    }

    function rombel_aktif(){
        $this->db->from('tbl_rombel');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        // $this->db->where('tbl_rombel.status', '1');
        $this->db->order_by("SUBSTRING_INDEX(tbl_rombel.rombel_nama, ' - ', 1) ASC, CAST(SUBSTRING_INDEX(tbl_rombel.rombel_nama, ' - ', -1) AS UNSIGNED) ASC", '', FALSE);
        return $this->db->get();
    }

    function get_guru_by_nip($nip) {
        $this->db->where('guru_nip', $nip);
        return $this->db->get('tbl_guru')->row_array();
    }

    function update_guru_profile($nip, $data)
    {
        try {
            $this->db->reset_query();

            if (!$this->db->table_exists('tbl_guru')) {
                log_message('error', 'Tabel tbl_guru tidak ditemukan');
                return FALSE;
            }

            $allowed_fields = [
                'guru_namalengkap',
                'guru_nuptk',
                'guru_nik',
                'guru_nohp',
                'guru_email',
                'guru_jk',
                'guru_tempat_lahir',
                'guru_tgl_lahir',
                'guru_mapel',
                'guru_jabatan',
                'guru_status_kepegawaian',
                'guru_golongan',
                'guru_pendidikan',
                'guru_provinsi',
                'guru_kota',
                'guru_kecamatan',
                'guru_kelurahan',
                'guru_alamat_detail',
                'guru_alamat',
                'foto'
            ];
            $update_data = array_intersect_key($data, array_flip($allowed_fields));

            if (empty($update_data)) {
                log_message('error', 'Tidak ada data guru yang valid untuk diupdate');
                return FALSE;
            }

            $this->db->where('guru_nip', $nip);
            $result = $this->db->update('tbl_guru', $update_data);

            if ($result === FALSE) {
                log_message('error', 'Gagal update profil guru: ' . $this->db->error()['message']);
                return FALSE;
            }

            log_message('info', 'Profil guru berhasil diupdate: ' . $nip);
            return TRUE;
        } catch (Exception $e) {
            log_message('error', 'Error in update_guru_profile: ' . $e->getMessage());
            return FALSE;
        }
    }

    function get_guru_by_id($guru_id) {
        $this->db->where('guru_id', $guru_id);
        return $this->db->get('tbl_guru')->row();
    }

    function update_guru($guru_id, $data) {
        $this->db->where('guru_id', $guru_id);
        return $this->db->update('tbl_guru', $data);
    }

    function insert_guru($data) {
        return $this->db->insert('tbl_guru', $data);
    }

    function delete_guru($guru_id) {
        $this->db->where('guru_id', $guru_id);
        return $this->db->delete('tbl_guru');
    }

    function guru_list(){
        $this->db->order_by('guru_namalengkap', 'asc');
        return $this->db->get('tbl_guru');
    }

    function jumlah_rombel(){
        $this->db->from('tbl_rombel');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        return $this->db->get()->num_rows();
    }

    function jumlah_siswa(){
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        return $this->db->get()->num_rows();
    }   

    function jumlah_guru(){
        $this->db->from('tbl_guru');
        $this->db->where('kepegawaian_id', '1');
        return $this->db->get()->num_rows();
    }

    /**
     * Get guru BK berdasarkan rombel_id
     */
    function get_guru_bk_by_rombel($rombel_id) {
        try {
            // Cek apakah kolom gurubp_id ada
            $columns = $this->db->list_fields('tbl_siswa');
            if (!in_array('gurubp_id', $columns)) {
                return null;
            }

            // Ambil gurubp_id dari siswa pertama di rombel
            $this->db->select('gurubp_id');
            $this->db->from('tbl_siswa');
            $this->db->where('rombel_id', $rombel_id);
            $this->db->where('status', '1');
            $this->db->where('gurubp_id IS NOT NULL');
            $this->db->limit(1);
            $siswa = $this->db->get()->row();
            
            if ($siswa && $siswa->gurubp_id) {
                // Ambil data guru berdasarkan gurubp_id
                return $this->db->get_where('tbl_guru', ['guru_id' => $siswa->gurubp_id])->row_array();
            }
            
            return null;
        } catch (Exception $e) {
            log_message('error', 'Error in get_guru_bk_by_rombel: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Update guru BK untuk semua siswa di rombel
     */
    function update_guru_bk_rombel($rombel_id, $guru_bk_id) {
        try {
            // Cek apakah kolom gurubp_id ada
            $columns = $this->db->list_fields('tbl_siswa');
            if (!in_array('gurubp_id', $columns)) {
                log_message('error', 'Kolom gurubp_id tidak ditemukan di tabel tbl_siswa');
                return false;
            }

            // Siapkan data untuk update
            $gurubp_value = ($guru_bk_id == 0 || $guru_bk_id === '0' || $guru_bk_id === null) ? NULL : (int)$guru_bk_id;
            
            log_message('info', 'Update guru BK - Rombel ID: ' . $rombel_id . ', Guru BK ID: ' . ($gurubp_value === NULL ? 'NULL' : $gurubp_value));

            // Update guru BK di tbl_rombel
            $this->db->where('rombel_id', $rombel_id);
            $this->db->update('tbl_rombel', array('gurubp_id' => $gurubp_value));

            // Update semua siswa di rombel dengan guru BK baru
            $data = array('gurubp_id' => $gurubp_value);
            $this->db->where('rombel_id', $rombel_id);
            $this->db->where('status', '1');
            $result = $this->db->update('tbl_siswa', $data);
            
            // Cek apakah ada error
            if ($this->db->error()['code'] != 0) {
                log_message('error', 'Database error: ' . $this->db->error()['message']);
                return false;
            }
            
            // Cek berapa banyak baris yang terupdate
            $affected_rows = $this->db->affected_rows();
            log_message('info', 'Jumlah siswa yang diupdate: ' . $affected_rows);
            
            return $result !== false;
        } catch (Exception $e) {
            log_message('error', 'Error in update_guru_bk_rombel: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mengambil daftar jadwal mengajar untuk guru tertentu
     */
    public function get_jadwal_guru($guru_id)
    {
        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, r.rombel_nama');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');
        $this->db->where('j.guru_id', $guru_id);
        $this->db->order_by("CASE 
            WHEN j.hari = 'Senin' THEN 1 
            WHEN j.hari = 'Selasa' THEN 2 
            WHEN j.hari = 'Rabu' THEN 3 
            WHEN j.hari = 'Kamis' THEN 4 
            WHEN j.hari = 'Jumat' THEN 5 
            WHEN j.hari = 'Sabtu' THEN 6 
            ELSE 7 END ASC, j.jam_mulai ASC");
        
        $res = $this->db->get()->result();

        // Fallback jika tidak ada filter ta.status aktif atau belum diset
        if (empty($res)) {
            $this->db->select('j.*, m.nama_mapel, m.kode_mapel, r.rombel_nama');
            $this->db->from('tbl_jadwal j');
            $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
            $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
            $this->db->where('j.guru_id', $guru_id);
            $this->db->order_by("CASE 
                WHEN j.hari = 'Senin' THEN 1 
                WHEN j.hari = 'Selasa' THEN 2 
                WHEN j.hari = 'Rabu' THEN 3 
                WHEN j.hari = 'Kamis' THEN 4 
                WHEN j.hari = 'Jumat' THEN 5 
                WHEN j.hari = 'Sabtu' THEN 6 
                ELSE 7 END ASC, j.jam_mulai ASC");
            $res = $this->db->get()->result();
        }

        return $res;
    }

    /**
     * Format jadwal pelajaran menjadi teks WhatsApp yang rapi dan menarik
     */
    public function format_jadwal_wa($guru, $jadwal_list, $nama_sekolah = 'SMAN 4 Tasikmalaya')
    {
        if (empty($jadwal_list)) {
            return null;
        }

        $waktu = date('d-m-Y H:i');
        $msg = "📅 *JADWAL MENGAJAR GURU*\n";
        $msg .= "🏫 *{$nama_sekolah}*\n";
        $msg .= "⏱️ _Diperbarui: {$waktu} WIB_\n\n";
        $msg .= "Yth. Bapak/Ibu *{$guru->guru_namalengkap}*\n";
        if (!empty($guru->guru_nip)) {
            $msg .= "NIP: `{$guru->guru_nip}`\n";
        }
        $msg .= "Mata Pelajaran: *{$guru->guru_mapel}*\n";
        $msg .= "──────────────────────────\n\n";

        $grouped = [];
        foreach ($jadwal_list as $j) {
            $hari = !empty($j->hari) ? ucfirst(strtolower($j->hari)) : 'Lainnya';
            $grouped[$hari][] = $j;
        }

        foreach ($grouped as $hari => $items) {
            $msg .= "📌 *HARI {$hari}*\n";
            foreach ($items as $item) {
                $jam = (!empty($item->jam_mulai) && !empty($item->jam_selesai)) 
                    ? "{$item->jam_mulai} - {$item->jam_selesai}" 
                    : "Jam Reguler";
                $msg .= "• {$jam} | *{$item->rombel_nama}* | {$item->nama_mapel}\n";
            }
            $msg .= "\n";
        }

        $msg .= "──────────────────────────\n";
        $msg .= "Semoga kegiatan KBM berjalan lancar, tertib, dan berkah. Terima kasih atas dedikasi Bapak/Ibu guru.\n\n";
        $msg .= "_Pesan otomatis Sistem Informasi SASTI v6_";

        return $msg;
    }
}
