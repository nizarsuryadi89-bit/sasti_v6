<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Materi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->ensure_schema();
    }

    private function ensure_schema() {
        $fields_to_add = [];
        if (!$this->db->field_exists('tipe_materi', 'tbl_materi')) {
            $fields_to_add['tipe_materi'] = [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'dokumen',
                'null' => true
            ];
        }
        if (!$this->db->field_exists('jenis_lab', 'tbl_materi')) {
            $fields_to_add['jenis_lab'] = [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'default' => null
            ];
        }
        if (!$this->db->field_exists('lab_url', 'tbl_materi')) {
            $fields_to_add['lab_url'] = [
                'type' => 'TEXT',
                'null' => true
            ];
        }
        if (!$this->db->field_exists('konten_interaktif', 'tbl_materi')) {
            $fields_to_add['konten_interaktif'] = [
                'type' => 'LONGTEXT',
                'null' => true
            ];
        }
        if (!empty($fields_to_add)) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_materi', $fields_to_add);
        }
    }

    public function get_materi_by_jadwal($jadwal_id, $status = null) {
        $this->db->select('tbl_materi.*, (SELECT COUNT(*) FROM tbl_materi_respon WHERE tbl_materi_respon.materi_id = tbl_materi.id) as total_respon');
        $this->db->from('tbl_materi');
        if (is_array($jadwal_id)) {
            $this->db->where_in('tbl_materi.jadwal_id', $jadwal_id);
        } else {
            $this->db->where('tbl_materi.jadwal_id', $jadwal_id);
        }
        if ($status !== null) {
            $this->db->where('tbl_materi.status', $status);
        }
        $this->db->order_by('tbl_materi.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function insert_materi($data) {
        return $this->db->insert('tbl_materi', $data);
    }

    public function delete_materi($id) {
        return $this->db->delete('tbl_materi', ['id' => $id]);
    }

    public function update_materi($id, $data) {
        return $this->db->update('tbl_materi', $data, ['id' => $id]);
    }

    public function get_materi_by_id($id) {
        return $this->db->get_where('tbl_materi', ['id' => $id])->row();
    }
    public function get_bank_materi($mapel_id, $guru_id, $exclude_jadwal_id) {
        $this->db->select('tbl_materi.*, r.rombel_nama as nama_kelas');
        $this->db->from('tbl_materi');
        $this->db->join('tbl_jadwal j', 'tbl_materi.jadwal_id = j.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->where('j.mapel_id', $mapel_id);
        $this->db->where('j.guru_id', $guru_id);
        $this->db->where('tbl_materi.jadwal_id !=', $exclude_jadwal_id);
        $this->db->order_by('tbl_materi.created_at', 'DESC');
        return $this->db->get()->result();
    }
    public function get_all_materi($guru_id = null) {
        $this->db->select('tbl_materi.*, m.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_materi');
        $this->db->join('tbl_jadwal j', 'tbl_materi.jadwal_id = j.id');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        if ($guru_id) {
            $this->db->where('tbl_materi.guru_id', $guru_id);
        }
        $this->db->order_by('tbl_materi.created_at', 'DESC');
        return $this->db->get()->result();
    }
    public function get_respon_by_siswa($materi_id, $siswa_nim) {
        return $this->db->get_where('tbl_materi_respon', ['materi_id' => $materi_id, 'siswa_nim' => $siswa_nim])->row();
    }

    public function insert_materi_respon($data) {
        $exists = $this->get_respon_by_siswa($data['materi_id'], $data['siswa_nim']);
        if ($exists) {
            return $this->db->update('tbl_materi_respon', $data, ['id' => $exists->id]);
        }
        return $this->db->insert('tbl_materi_respon', $data);
    }

    public function get_all_respon_by_materi($materi_id) {
        $this->db->select('tbl_materi_respon.*, COALESCE(tbl_siswa.nama, tbl_materi_respon.siswa_nim) as nama, tbl_siswa.foto, COALESCE(tbl_rombel.rombel_nama, "Simulasi Guru") as kelas, g.nama_kelompok');
        $this->db->from('tbl_materi_respon');
        $this->db->join('tbl_siswa', 'tbl_materi_respon.siswa_nim = tbl_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->join('tbl_materi m', 'tbl_materi_respon.materi_id = m.id', 'left');
        $this->db->join(
            '(SELECT ks.siswa_nim, k.jadwal_id, MAX(k.nama_kelompok) AS nama_kelompok
              FROM tbl_kelompok_siswa ks
              LEFT JOIN tbl_kelompok k ON ks.kelompok_id = k.id
              GROUP BY ks.siswa_nim, k.jadwal_id) g',
            'g.siswa_nim = tbl_materi_respon.siswa_nim AND g.jadwal_id = m.jadwal_id',
            'left'
        );
        $this->db->where('tbl_materi_respon.materi_id', $materi_id);
        $this->db->order_by('tbl_materi_respon.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function update_skor_respon($id, $skor) {
        return $this->db->update('tbl_materi_respon', ['skor' => $skor], ['id' => $id]);
    }

    public function update_feedback_respon($id, $feedback) {
        return $this->db->update('tbl_materi_respon', ['feedback' => $feedback], ['id' => $id]);
    }

    // Siswa yang BELUM merespon materi tertentu, berdasarkan rombel
    public function get_siswa_belum_respon($materi_id, $rombel_id) {
        $this->db->select('s.nim, s.nama, s.foto');
        $this->db->from('tbl_siswa s');
        $this->db->where('s.rombel_id', $rombel_id);
        $this->db->where('s.status', '1');
        $this->db->where("s.nim NOT IN (SELECT siswa_nim FROM tbl_materi_respon WHERE materi_id = " . intval($materi_id) . ")", null, false);
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }
}
