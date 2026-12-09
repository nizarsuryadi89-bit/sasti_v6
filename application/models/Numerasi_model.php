<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Numerasi_model extends CI_Model {
    
    public function get_hafalan_by_nim($nim) {
        $this->db->where('nim', $nim);
        $this->db->order_by('perkalian', 'ASC');
        $result = $this->db->get('tbl_numerasi_hafalan')->result();
        
        $data = [];
        foreach($result as $r) {
            $data[$r->perkalian] = $r;
        }
        return $data;
    }

    public function save_hafalan($nim, $perkalian, $status_lancar, $keterangan, $paraf_guru) {
        $this->db->where('nim', $nim);
        $this->db->where('perkalian', $perkalian);
        $exists = $this->db->get('tbl_numerasi_hafalan')->row();

        $data = [
            'nim' => $nim,
            'perkalian' => $perkalian,
            'status_lancar' => $status_lancar,
            'keterangan' => $keterangan,
            'paraf_guru' => $paraf_guru
        ];

        if ($status_lancar == 'L') {
            $data['tanggal'] = date('Y-m-d');
        } else {
            $data['tanggal'] = NULL;
        }

        if ($exists) {
            if ($status_lancar == 'L' && $exists->status_lancar == 'L') {
                unset($data['tanggal']);
            }
            $this->db->where('id', $exists->id);
            return $this->db->update('tbl_numerasi_hafalan', $data);
        } else {
            return $this->db->insert('tbl_numerasi_hafalan', $data);
        }
    }
    
    public function get_catatan($nim) {
        $this->db->where('nim', $nim);
        $row = $this->db->get('tbl_numerasi_catatan')->row();
        return $row ? $row->catatan : '';
    }
    
    public function save_catatan($nim, $catatan) {
        $this->db->where('nim', $nim);
        $exists = $this->db->get('tbl_numerasi_catatan')->row();
        if ($exists) {
            $this->db->where('nim', $nim);
            return $this->db->update('tbl_numerasi_catatan', ['catatan' => $catatan]);
        } else {
            return $this->db->insert('tbl_numerasi_catatan', ['nim' => $nim, 'catatan' => $catatan]);
        }
    }

    public function get_rekap_all_siswa($allowed_rombels = []) {
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;
        
        $this->db->select('s.nim, s.nama, r.rombel_nama as kelas');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('s.status', '1');
        if (!empty($allowed_rombels)) {
            $this->db->where_in('s.rombel_id', $allowed_rombels);
        }
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('s.nama', 'ASC');
        $siswa_list = $this->db->get()->result();
        
        $sql_jurnal = "SELECT nim, numerasi FROM tbl_kokurikuler_jurnal_mingguan WHERE tahun_id = ? AND numerasi IS NOT NULL AND numerasi != ''";
        $jurnal_list = $this->db->query($sql_jurnal, [$tahun_id])->result();
        
        $jurnal_map = [];
        $jurnal_observed = [];
        foreach ($jurnal_list as $j) {
            $data = json_decode($j->numerasi, true);
            if ($data && isset($data['perkalian'])) {
                if (!isset($jurnal_map[$j->nim])) {
                    $jurnal_map[$j->nim] = [];
                }
                foreach ($data['perkalian'] as $k => $v) {
                    // Older journal rows stored this as status_lancar; newer rows store val.
                    $status = '';
                    if (is_array($v)) {
                        $status = !empty($v['val']) ? $v['val'] : ($v['status_lancar'] ?? '');
                    }
                    $status = strtoupper((string) $status);
                    if (in_array($status, ['L', 'C', 'B'], true) && in_array((string) $k, ['2', '3', '4', '5', '6', '7', '8', '9'], true)) {
                        $jurnal_observed[$j->nim] = true;
                    }
                    if ($status === 'L' && in_array((string) $k, ['2', '3', '4', '5', '6', '7', '8', '9'], true)) {
                        $jurnal_map[$j->nim][$k] = true;
                    }
                }
            }
        }
        
        foreach ($siswa_list as $s) {
            $s->tuntas_count = isset($jurnal_map[$s->nim]) ? count($jurnal_map[$s->nim]) : 0;
            $s->numerasi_observed = !empty($jurnal_observed[$s->nim]);
        }
        
        return $siswa_list;
    }

    public function get_rekap_literasi_all_siswa($allowed_rombels = []) {
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;
        
        $this->db->select('s.nim, s.nama, r.rombel_nama as kelas');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('s.status', '1');
        if (!empty($allowed_rombels)) {
            $this->db->where_in('s.rombel_id', $allowed_rombels);
        }
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('s.nama', 'ASC');
        $siswa_list = $this->db->get()->result();
        
        $sql_jurnal = "SELECT nim, literasi FROM tbl_kokurikuler_jurnal_mingguan WHERE tahun_id = ? AND literasi IS NOT NULL AND literasi != ''";
        $jurnal_list = $this->db->query($sql_jurnal, [$tahun_id])->result();
        
        $jurnal_map = [];
        foreach ($jurnal_list as $j) {
            $data = json_decode($j->literasi, true);
            if ($data && isset($data['skor_akhir'])) {
                $jurnal_map[$j->nim] = $data;
            }
        }
        
        foreach ($siswa_list as $s) {
            $s->literasi_data = isset($jurnal_map[$s->nim]) ? $jurnal_map[$s->nim] : null;
        }
        
        return $siswa_list;
    }
}
