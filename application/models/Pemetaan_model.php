<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemetaan_model extends CI_Model {

    // --- SETTING ---
    public function get_setting() {
        return $this->db->get('tbl_pemetaan_setting')->row();
    }

    public function update_setting($data) {
        $this->db->where('id', 1);
        return $this->db->update('tbl_pemetaan_setting', $data);
    }

    // --- OPSI KUESIONER ---
    public function get_opsi_by_kategori($kategori) {
        return $this->db->where('kategori', $kategori)->get('tbl_pemetaan_opsi')->result();
    }

    public function get_all_opsi() {
        return $this->db->order_by('kategori', 'ASC')->get('tbl_pemetaan_opsi')->result();
    }

    public function simpan_opsi($data) {
        return $this->db->insert('tbl_pemetaan_opsi', $data);
    }

    public function hapus_opsi($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_pemetaan_opsi');
    }

    // --- SOAL ---
    public function get_all_soal() {
        $this->db->order_by('kategori', 'ASC');
        $this->db->order_by('id_soal', 'ASC');
        return $this->db->get('tbl_pemetaan_soal')->result();
    }

    public function get_soal_by_id($id_soal) {
        return $this->db->get_where('tbl_pemetaan_soal', ['id_soal' => $id_soal])->row();
    }

    public function insert_soal($data) {
        return $this->db->insert('tbl_pemetaan_soal', $data);
    }

    public function update_soal($id_soal, $data) {
        $this->db->where('id_soal', $id_soal);
        return $this->db->update('tbl_pemetaan_soal', $data);
    }

    public function delete_soal($id_soal) {
        $this->db->where('id_soal', $id_soal);
        return $this->db->delete('tbl_pemetaan_soal');
    }

    public function insert_batch_soal($data) {
        return $this->db->insert_batch('tbl_pemetaan_soal', $data);
    }

    // --- IMPORT KUIS ---
    public function get_all_kuis() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_kuis')->result();
    }

    public function get_soal_pg_by_kuis($kuis_id) {
        $this->db->where('kuis_id', $kuis_id);
        $this->db->where('tipe_soal', 'pilihan_ganda');
        return $this->db->get('tbl_kuis_soal')->result();
    }

    // --- KUESIONER ---
    public function get_kuesioner($nim) {
        return $this->db->get_where('tbl_pemetaan_kuesioner', ['nim' => $nim])->row();
    }

    public function save_kuesioner($data) {
        $cek = $this->get_kuesioner($data['nim']);
        if ($cek) {
            $this->db->where('nim', $data['nim']);
            return $this->db->update('tbl_pemetaan_kuesioner', $data);
        } else {
            return $this->db->insert('tbl_pemetaan_kuesioner', $data);
        }
    }

    // --- HASIL & TES ---
    public function get_hasil($nim) {
        return $this->db->get_where('tbl_pemetaan_hasil', ['nim' => $nim])->row();
    }

    public function init_hasil($nim) {
        $cek = $this->get_hasil($nim);
        if (!$cek) {
            $data = [
                'nim' => $nim,
                'waktu_mulai' => date('Y-m-d H:i:s'),
                'is_selesai' => '0'
            ];
            $this->db->insert('tbl_pemetaan_hasil', $data);
        }
        return $this->get_hasil($nim);
    }

    public function analyze_rekomendasi($mapel_str, $citacita, $literasi, $numerasi) {
        $mipa_list = ['Matematika', 'Fisika', 'Biologi', 'Kimia'];
        $ips_list = ['Ekonomi', 'Geografi', 'Sosiologi', 'Sejarah'];
        
        $mapel_arr = explode(', ', $mapel_str);
        
        $mipa_score = 0;
        $ips_score = 0;
        
        foreach ($mapel_arr as $m) {
            if (in_array(trim($m), $mipa_list)) $mipa_score++;
            if (in_array(trim($m), $ips_list)) $ips_score++;
        }
        
        $rekomendasi_kelas = 'Campuran / Lintas Minat';
        $passion = 'Belum Terpetakan';
        
        if ($mipa_score > $ips_score) {
            $rekomendasi_kelas = 'MIPA (Sains)';
            $passion = 'Sains & Teknologi / Analitik';
        } elseif ($ips_score > $mipa_score) {
            $rekomendasi_kelas = 'IPS (Sosial)';
            $passion = 'Sosial & Humaniora / Bisnis';
        } else {
            // Jika seimbang, gunakan hasil tes psikotes
            if ($numerasi > $literasi) {
                $rekomendasi_kelas = 'MIPA (Sains)';
                $passion = 'Sains & Teknologi / Logika Numerik';
            } elseif ($literasi > $numerasi) {
                $rekomendasi_kelas = 'IPS / Bahasa';
                $passion = 'Sosial & Komunikasi / Bahasa';
            }
        }
        
        return [
            'rekomendasi_kelas' => $rekomendasi_kelas,
            'passion' => $passion
        ];
    }

    public function update_hasil($nim, $data) {
        $this->db->where('nim', $nim);
        return $this->db->update('tbl_pemetaan_hasil', $data);
    }

    public function get_laporan_lengkap() {
        // Get active tahun_id
        $this->db->select('tahun_id');
        $this->db->from('tbl_tahunajaran');
        $this->db->where('status', 'Aktif');
        $active_tahun = $this->db->get()->row();
        $tahun_id = $active_tahun ? $active_tahun->tahun_id : 0;

        $this->db->select('s.nim, s.nama, s.jenis_kelamin, r.rombel_nama as kelas, k.minat_mapel, k.minat_citacita, k.minat_kuliah, k.jurusan_kuliah, k.peringkat_smp, h.skor_literasi, h.skor_numerasi, h.skor_exact, h.skor_bahasa, h.is_selesai, h.waktu_mulai');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_pemetaan_kuesioner k', 's.nim = k.nim', 'left');
        $this->db->join('tbl_pemetaan_hasil h', 's.nim = h.nim', 'left');
        $this->db->where('s.status', '1'); // Memperbaiki dari status_siswa ke status = 1
        $this->db->where('r.tahun_id', $tahun_id);
        $this->db->group_start();
        $this->db->like('r.rombel_nama', 'X', 'after');
        $this->db->or_like('r.rombel_nama', 'CMB', 'both');
        $this->db->group_end();
        $this->db->not_like('r.rombel_nama', 'XI', 'after');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('s.nama', 'ASC');
        $result = $this->db->get()->result();
        
        foreach ($result as $row) {
            $analisis = $this->analyze_rekomendasi(
                $row->minat_mapel ?? '', 
                $row->minat_citacita ?? '', 
                $row->skor_literasi ?? 0, 
                $row->skor_numerasi ?? 0
            );
            $row->rekomendasi_kelas = $analisis['rekomendasi_kelas'];
            $row->passion = $analisis['passion'];
        }
        
        return $result;
    }

    public function reset_data_siswa($nim) {
        // Hapus data kuesioner
        $this->db->where('nim', $nim);
        $this->db->delete('tbl_pemetaan_kuesioner');
        
        // Hapus data hasil tes psikotes
        $this->db->where('nim', $nim);
        $this->db->delete('tbl_pemetaan_hasil');
    }
}
