<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LiveKuis extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('LiveKuis_model');
        $this->load->model('Kuis_model');
        $this->load->library('PusherClient');
    }

    // --- HOST FUNCTIONS (GURU) ---

    public function create_session($kuis_id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $guru_id = null;
        if ($level == 'guru') {
            $this->load->model('Guru_model');
            $nip = $this->session->userdata('username');
            $guru = $this->Guru_model->get_guru_by_nip($nip);
            if ($guru) {
                $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
            }
        }
        
        if (!$guru_id) {
            $guru_id = $this->session->userdata('user_id');
        }

        $session_id = $this->LiveKuis_model->create_session($kuis_id, $guru_id);
        
        redirect('livekuis/lobby/' . $session_id);
    }

    public function lobby($session_id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session || $session->status != 'waiting') {
            redirect('akademik/jadwal');
            return;
        }

        $data['session'] = $session;
        // Load pusher config for JS
        $this->config->load('pusher', TRUE);
        $data['pusher_key'] = $this->config->item('pusher')['key'];
        $data['pusher_cluster'] = $this->config->item('pusher')['cluster'];

        $this->load->view('head', $data);
        $this->load->view('akademik/live/host_lobby', $data);
        $this->load->view('footer', $data);
    }

    public function get_lobby_participants($session_id) {
        $participants = $this->LiveKuis_model->get_participants($session_id);
        echo json_encode($participants);
    }

    public function start_quiz($session_id) {
        $this->LiveKuis_model->update_session($session_id, ['status' => 'active', 'current_soal_index' => 0]);
        
        // Trigger event ke channel session
        $this->pusherclient->trigger('live-kuis-'.$session_id, 'quiz_started', ['message' => 'Go!']);
        
        redirect('livekuis/host_active/' . $session_id);
    }

    public function host_active($session_id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session || $session->status != 'active') {
            redirect('akademik/jadwal');
            return;
        }

        $soal = $this->LiveKuis_model->get_soal_by_index($session->kuis_id, $session->current_soal_index);
        
        if (!$soal) {
            // No more questions, end quiz
            redirect('livekuis/end_quiz/' . $session_id);
            return;
        }

        $data['session'] = $session;
        $data['soal'] = $soal;
        $data['total_soal'] = $this->LiveKuis_model->get_total_soal($session->kuis_id);
        
        // Load pusher config for JS
        $this->config->load('pusher', TRUE);
        $data['pusher_key'] = $this->config->item('pusher')['key'];
        $data['pusher_cluster'] = $this->config->item('pusher')['cluster'];

        $this->load->view('head', $data);
        $this->load->view('akademik/live/host_active', $data);
        $this->load->view('footer', $data);
    }

    public function get_answer_stats($session_id, $soal_id) {
        $count = $this->LiveKuis_model->get_answer_stats($session_id, $soal_id);
        $total = count($this->LiveKuis_model->get_participants($session_id));
        echo json_encode(['answered' => $count, 'total' => $total]);
    }

    public function next_question($session_id) {
        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        $next_index = $session->current_soal_index + 1;
        
        $this->LiveKuis_model->update_session($session_id, ['current_soal_index' => $next_index]);
        
        // Trigger event ke siswa
        $this->pusherclient->trigger('live-kuis-'.$session_id, 'next_question', ['index' => $next_index]);
        
        redirect('livekuis/host_active/' . $session_id);
    }

    public function end_quiz($session_id) {
        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        $this->LiveKuis_model->update_session($session_id, ['status' => 'finished']);
        
        // Finalize scores
        $this->LiveKuis_model->finalize_scores($session_id, $session->kuis_id);
        
        // Trigger event
        $this->pusherclient->trigger('live-kuis-'.$session_id, 'quiz_ended', ['message' => 'Finish']);
        
        $data['session'] = $session;
        $data['participants'] = $this->LiveKuis_model->get_participants($session_id);
        
        $this->load->view('head', $data);
        $this->load->view('akademik/live/host_results', $data);
        $this->load->view('footer', $data);
    }

    // --- PLAYER FUNCTIONS (SISWA) ---

    public function join() {
        if ($this->session->userdata('level') != 'siswa') {
            redirect('auth');
            return;
        }

        $this->load->view('head');
        $this->load->view('akademik/live/player_join');
        $this->load->view('footer');
    }

    public function join_submit() {
        if ($this->session->userdata('level') != 'siswa') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $pin = $this->input->post('pin');
        $nim = $this->session->userdata('username');
        $nama = $this->session->userdata('nama');

        $session = $this->LiveKuis_model->get_session_by_pin($pin);
        
        if (!$session) {
            echo json_encode(['success' => false, 'message' => 'PIN Kuis tidak ditemukan.']);
            return;
        }

        if ($session->status != 'waiting') {
            echo json_encode(['success' => false, 'message' => 'Kuis sudah dimulai atau selesai.']);
            return;
        }

        $added = $this->LiveKuis_model->add_participant($session->id, $nim);
        
        if ($added) {
            // Trigger pusher ke host
            $this->pusherclient->trigger('live-kuis-'.$session->id, 'player_joined', [
                'nim' => $nim,
                'nama' => $nama
            ]);
        }

        // Set session
        $this->session->set_userdata('live_kuis_session_id', $session->id);
        
        echo json_encode(['success' => true, 'redirect' => base_url('livekuis/waiting_room')]);
    }

    public function waiting_room() {
        $session_id = $this->session->userdata('live_kuis_session_id');
        if (!$session_id) {
            redirect('livekuis/join');
            return;
        }

        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session) {
            $this->session->unset_userdata('live_kuis_session_id');
            redirect('livekuis/join');
            return;
        }
        if ($session->status == 'active') {
            redirect('livekuis/play');
            return;
        }

        $data['session'] = $session;
        
        $nim = $this->session->userdata('username');
        $this->db->where('session_id', $session_id);
        $this->db->where('siswa_nim', $nim);
        $participant = $this->db->get('tbl_live_kuis_participant')->row();
        $data['score'] = $participant ? $participant->score : 0;

        $this->config->load('pusher', TRUE);
        $data['pusher_key'] = $this->config->item('pusher')['key'];
        $data['pusher_cluster'] = $this->config->item('pusher')['cluster'];

        $this->load->view('head', $data);
        $this->load->view('akademik/live/player_waiting', $data);
        $this->load->view('footer', $data);
    }

    public function play() {
        $session_id = $this->session->userdata('live_kuis_session_id');
        if (!$session_id) {
            redirect('livekuis/join');
            return;
        }

        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session) {
            $this->session->unset_userdata('live_kuis_session_id');
            redirect('livekuis/join');
            return;
        }
        if ($session->status == 'finished') {
            redirect('livekuis/result');
            return;
        }

        $data['session'] = $session;
        $data['soal'] = $this->LiveKuis_model->get_soal_by_index($session->kuis_id, $session->current_soal_index);
        
        $nim = $this->session->userdata('username');
        $this->db->where('session_id', $session_id);
        $this->db->where('siswa_nim', $nim);
        $participant = $this->db->get('tbl_live_kuis_participant')->row();
        $data['score'] = $participant ? $participant->score : 0;
        
        $this->config->load('pusher', TRUE);
        $data['pusher_key'] = $this->config->item('pusher')['key'];
        $data['pusher_cluster'] = $this->config->item('pusher')['cluster'];

        $this->load->view('head', $data);
        $this->load->view('akademik/live/player_active', $data);
        $this->load->view('footer', $data);
    }

    public function get_current_soal_ajax() {
        $session_id = $this->session->userdata('live_kuis_session_id');
        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session) {
            echo json_encode(['error' => 'No session']);
            return;
        }
        $soal = $this->LiveKuis_model->get_soal_by_index($session->kuis_id, $session->current_soal_index);
        
        // Hide the correct answer from student API
        if ($soal) {
            unset($soal->jawaban_benar);
        }
        
        echo json_encode($soal);
    }

    public function check_status() {
        $session_id = $this->session->userdata('live_kuis_session_id');
        if (!$session_id) {
            echo json_encode(['status' => 'error']);
            return;
        }
        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session) {
            echo json_encode(['status' => 'error']);
            return;
        }
        echo json_encode([
            'status' => $session->status,
            'current_soal_index' => $session->current_soal_index
        ]);
    }

    public function submit_answer() {
        $session_id = $this->session->userdata('live_kuis_session_id');
        $nim = $this->session->userdata('username');
        $soal_id = $this->input->post('soal_id');
        $answer = $this->input->post('answer');
        $time_left = $this->input->post('time_left'); // milliseconds remaining (max points if answered fast)

        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session) {
            echo json_encode(['success' => false]);
            return;
        }
        
        // Cek jawaban benar di DB
        $this->db->where('id', $soal_id);
        $soal = $this->db->get('tbl_kuis_soal')->row();
        
        $is_correct = ($soal && strtolower($soal->jawaban_benar) === strtolower($answer));
        
        // Simple point calculation: base 100 + time bonus
        $points = 0;
        if ($is_correct) {
            $base_points = 600;
            $time_bonus = round(($time_left / 1000) * 10); // Example
            $points = $base_points + $time_bonus;
        }

        $saved = $this->LiveKuis_model->save_answer($session_id, $nim, $soal_id, $is_correct, $points);

        if ($saved) {
            // Trigger host event
            $this->pusherclient->trigger('live-kuis-'.$session_id, 'player_answered', [
                'nim' => $nim
            ]);
        }

        echo json_encode(['success' => true, 'is_correct' => $is_correct, 'points' => $points]);
    }

    public function result() {
        $session_id = $this->session->userdata('live_kuis_session_id');
        $nim = $this->session->userdata('username');
        
        $session = $this->LiveKuis_model->get_session_by_id($session_id);
        if (!$session) {
            $this->session->unset_userdata('live_kuis_session_id');
            redirect('livekuis/join');
            return;
        }
        
        $this->db->where('session_id', $session_id);
        $this->db->where('siswa_nim', $nim);
        $participant = $this->db->get('tbl_live_kuis_participant')->row();

        $data['session'] = $session;
        $data['score'] = $participant ? $participant->score : 0;
        
        // Remove from session so they can play another game later
        $this->session->unset_userdata('live_kuis_session_id');

        $this->load->view('head', $data);
        $this->load->view('akademik/live/player_result', $data);
        $this->load->view('footer', $data);
    }
}
