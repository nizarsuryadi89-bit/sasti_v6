<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Piket_model extends CI_Model {
    
    public function get_jadwal() {
        $this->db->select('j.*, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal_piket j');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        return $this->db->get()->result();
    }

    public function get_jadwal_grouped_by_hari() {
        $jadwal = $this->get_jadwal();
        $grouped = [];
        foreach ($jadwal as $j) {
            $grouped[$j->hari][] = $j;
        }
        return $grouped;
    }

    public function get_jadwal_by_hari($hari) {
        $this->db->select('j.*, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal_piket j');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.hari', $hari);
        return $this->db->get()->result();
    }

    public function simpan_jadwal($data) {
        return $this->db->insert('tbl_jadwal_piket', $data);
    }

    public function hapus_jadwal_by_hari($hari) {
        $this->db->where('hari', $hari);
        return $this->db->delete('tbl_jadwal_piket');
    }

    public function is_piket_hari_ini($guru_id, $hari) {
        $this->db->where('guru_id', $guru_id);
        $this->db->where('hari', $hari);
        $query = $this->db->get('tbl_jadwal_piket');
        return $query->num_rows() > 0;
    }

    public function simpan_pelanggaran($data) {
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa') && empty($data['semester'])) {
            $data['semester'] = get_semester_aktif($this);
        }
        return $this->db->insert('tbl_pelanggaran_siswa', $data);
    }

    public function simpan_guru_absen($data) {
        return $this->db->insert('tbl_piket_guru_absen', $data);
    }

    public function get_guru_absen($tanggal) {
        $this->db->select('p.*, g.guru_namalengkap as nama_guru, pencatat.guru_namalengkap as nama_pencatat, r.rombel_nama');
        $this->db->from('tbl_piket_guru_absen p');
        $this->db->join('tbl_guru g', 'p.guru_id_absen = g.guru_id', 'left');
        $this->db->join('tbl_guru pencatat', 'p.guru_pencatat = pencatat.guru_id', 'left');
        $this->db->join('tbl_rombel r', 'p.rombel_id = r.rombel_id', 'left');
        $this->db->where('p.tanggal', $tanggal);
        return $this->db->get()->result();
    }

    public function simpan_siswa_absen($data) {
        return $this->db->insert('tbl_piket_siswa_absen', $data);
    }

    public function get_siswa_absen($tanggal) {
        $this->db->select('p.*, s.nama as nama_siswa, r.rombel_nama, pencatat.guru_namalengkap as nama_pencatat');
        $this->db->from('tbl_piket_siswa_absen p');
        $this->db->join('tbl_siswa s', 'p.nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru pencatat', 'p.guru_pencatat = pencatat.guru_id', 'left');
        $this->db->where('p.tanggal', $tanggal);
        return $this->db->get()->result();
    }

    public function hapus_guru_absen($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_piket_guru_absen');
    }

    public function hapus_siswa_absen($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_piket_siswa_absen');
    }
}
