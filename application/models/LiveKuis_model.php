<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LiveKuis_model extends CI_Model {

    public function create_session($kuis_id, $guru_id) {
        // Generate unique 6 digit PIN
        $pin = $this->generate_pin();
        
        $data = [
            'kuis_id' => $kuis_id,
            'guru_id' => $guru_id,
            'pin' => $pin,
            'status' => 'waiting',
            'current_soal_index' => 0
        ];

        $this->db->insert('tbl_live_kuis_session', $data);
        return $this->db->insert_id();
    }

    private function generate_pin() {
        $pin = mt_rand(100000, 999999);
        // Check if exists
        $exists = $this->db->get_where('tbl_live_kuis_session', ['pin' => $pin])->row();
        if ($exists) {
            return $this->generate_pin();
        }
        return $pin;
    }

    public function get_session_by_id($id) {
        $this->db->select('s.*, k.judul as kuis_judul, k.deskripsi as kuis_deskripsi, k.jadwal_id');
        $this->db->from('tbl_live_kuis_session s');
        $this->db->join('tbl_kuis k', 's.kuis_id = k.id');
        $this->db->where('s.id', $id);
        return $this->db->get()->row();
    }

    public function get_session_by_pin($pin) {
        $this->db->select('s.*, k.judul as kuis_judul');
        $this->db->from('tbl_live_kuis_session s');
        $this->db->join('tbl_kuis k', 's.kuis_id = k.id');
        $this->db->where('s.pin', $pin);
        return $this->db->get()->row();
    }

    public function update_session($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_live_kuis_session', $data);
    }

    public function add_participant($session_id, $nim) {
        // Check if already joined
        $exists = $this->db->get_where('tbl_live_kuis_participant', [
            'session_id' => $session_id,
            'siswa_nim' => $nim
        ])->row();

        if (!$exists) {
            $this->db->insert('tbl_live_kuis_participant', [
                'session_id' => $session_id,
                'siswa_nim' => $nim,
                'score' => 0
            ]);
            return true;
        }
        return false;
    }

    public function get_participants($session_id) {
        $this->db->select('p.*, s.nama');
        $this->db->from('tbl_live_kuis_participant p');
        $this->db->join('tbl_siswa s', 'p.siswa_nim = s.nim');
        $this->db->where('p.session_id', $session_id);
        $this->db->order_by('p.score', 'DESC');
        return $this->db->get()->result();
    }

    public function get_soal_by_index($kuis_id, $index) {
        $this->db->where('kuis_id', $kuis_id);
        $this->db->order_by('id', 'ASC');
        $all_soal = $this->db->get('tbl_kuis_soal')->result();
        
        if (isset($all_soal[$index])) {
            return $all_soal[$index];
        }
        return null;
    }

    public function get_total_soal($kuis_id) {
        $this->db->where('kuis_id', $kuis_id);
        return $this->db->count_all_results('tbl_kuis_soal');
    }

    public function save_answer($session_id, $nim, $soal_id, $is_correct, $points) {
        // Prevent duplicate answers for same question
        $exists = $this->db->get_where('tbl_live_kuis_answer', [
            'session_id' => $session_id,
            'siswa_nim' => $nim,
            'soal_id' => $soal_id
        ])->row();

        if ($exists) return false;

        $this->db->insert('tbl_live_kuis_answer', [
            'session_id' => $session_id,
            'siswa_nim' => $nim,
            'soal_id' => $soal_id,
            'is_correct' => $is_correct ? 1 : 0,
            'points_earned' => $points
        ]);

        if ($is_correct) {
            // Add points to participant
            $this->db->where('session_id', $session_id);
            $this->db->where('siswa_nim', $nim);
            $this->db->set('score', 'score+'.$points, FALSE);
            $this->db->update('tbl_live_kuis_participant');
        }

        return true;
    }

    public function get_answer_stats($session_id, $soal_id) {
        $this->db->where('session_id', $session_id);
        $this->db->where('soal_id', $soal_id);
        return $this->db->count_all_results('tbl_live_kuis_answer');
    }

    public function finalize_scores($session_id, $kuis_id) {
        $participants = $this->get_participants($session_id);
        // Copy scores to tbl_kuis_hasil
        foreach ($participants as $p) {
            // Avoid duplicate entry if played multiple times
            $exists = $this->db->get_where('tbl_kuis_hasil', [
                'kuis_id' => $kuis_id,
                'siswa_nim' => $p->siswa_nim
            ])->row();

            if (!$exists) {
                $this->db->insert('tbl_kuis_hasil', [
                    'kuis_id' => $kuis_id,
                    'siswa_nim' => $p->siswa_nim,
                    'skor' => $p->score, // This is relative points, might need scaling to 100
                    'waktu_selesai' => date('Y-m-d H:i:s'),
                    'status' => 'selesai'
                ]);
            } else {
                // Optionally update if score is higher
                if ($p->score > $exists->skor) {
                    $this->db->where('id', $exists->id);
                    $this->db->update('tbl_kuis_hasil', ['skor' => $p->score, 'waktu_selesai' => date('Y-m-d H:i:s')]);
                }
            }
        }
    }

    public function get_active_sessions_by_guru($guru_id) {
        $this->db->select('s.*, k.judul as kuis_judul, j.mapel_id, j.rombel_id, m.nama_mapel, r.rombel_nama');
        $this->db->select('(SELECT COUNT(*) FROM tbl_live_kuis_participant p WHERE p.session_id = s.id) as total_participants');
        $this->db->from('tbl_live_kuis_session s');
        $this->db->join('tbl_kuis k', 's.kuis_id = k.id');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.guru_id', $guru_id);
        $this->db->where_in('s.status', ['waiting', 'active']);
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_active_sessions() {
        $this->db->select('s.*, k.judul as kuis_judul, j.mapel_id, j.rombel_id, m.nama_mapel, r.rombel_nama');
        $this->db->select('(SELECT COUNT(*) FROM tbl_live_kuis_participant p WHERE p.session_id = s.id) as total_participants');
        $this->db->from('tbl_live_kuis_session s');
        $this->db->join('tbl_kuis k', 's.kuis_id = k.id');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->where_in('s.status', ['waiting', 'active']);
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }
}
