<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pilketos_model extends CI_Model {

	public function get_candidates() {
		$this->db->order_by('no_urut', 'asc');
		return $this->db->get('tbl_pilketos_candidate')->result();
	}

	public function get_candidate($id) {
		return $this->db->get_where('tbl_pilketos_candidate', ['id' => $id])->row();
	}

	public function add_candidate($data) {
		return $this->db->insert('tbl_pilketos_candidate', $data);
	}

	public function update_candidate($id, $data) {
		$this->db->where('id', $id);
		return $this->db->update('tbl_pilketos_candidate', $data);
	}

	public function delete_candidate($id) {
		$this->db->where('id', $id);
		return $this->db->delete('tbl_pilketos_candidate');
	}

	public function has_voted($userId) {
		// Debug: Log query yang akan dijalankan
		log_message('info', "Checking if user ID {$userId} has already voted");
		
		$result = $this->db->get_where('tbl_pilketos_vote', ['user_id' => $userId])->num_rows() > 0;
		
		log_message('info', "User ID {$userId} has voted: " . ($result ? 'YES' : 'NO'));
		
		return $result;
	}

	public function get_user_vote($userId) {
		$this->db->select('v.*, c.nama as candidate_name, c.no_urut');
		$this->db->from('tbl_pilketos_vote v');
		$this->db->join('tbl_pilketos_candidate c', 'c.id = v.candidate_id');
		$this->db->where('v.user_id', $userId);
		return $this->db->get()->row();
	}

	public function cast_vote($userId, $username, $candidateId) {
		// Debug: Log data yang akan diinsert
		log_message('info', "Attempting to insert vote data: " . json_encode([
			'user_id' => $userId,
			'username' => $username,
			'candidate_id' => $candidateId,
			'created_at' => date('Y-m-d H:i:s')
		]));
		
		// Prevent double vote using unique key on user_id; handle gracefully
		$data = array(
			'user_id' => $userId,
			'username' => $username,
			'candidate_id' => $candidateId,
			'created_at' => date('Y-m-d H:i:s'),
		);
		
		// Debug: Log query yang akan dijalankan
		log_message('info', "Inserting into tbl_pilketos_vote: " . json_encode($data));
		
		$result = $this->db->insert('tbl_pilketos_vote', $data);
		
		if ($result) {
			log_message('info', "Vote successfully inserted. Insert ID: " . $this->db->insert_id());
		} else {
			log_message('error', "Failed to insert vote. DB Error: " . $this->db->error()['message']);
		}
		
		return $result;
	}

	public function results() {
		$this->db->select('c.id, c.no_urut, c.nama, c.slogan, c.foto, COUNT(v.id) as jumlah_suara');
		$this->db->from('tbl_pilketos_candidate c');
		$this->db->join('tbl_pilketos_vote v', 'v.candidate_id = c.id', 'left');
		$this->db->group_by('c.id, c.no_urut, c.nama, c.slogan, c.foto');
		$this->db->order_by('jumlah_suara', 'desc');
		$this->db->order_by('c.no_urut', 'asc');
		return $this->db->get()->result();
	}

	// ============ SETTINGS ============
	public function get_setting() {
		return $this->db->get('tbl_pilketos_setting')->row();
	}

	public function save_setting($data) {
		$existing = $this->get_setting();
		if ($existing) {
			$this->db->where('id', $existing->id);
			return $this->db->update('tbl_pilketos_setting', $data);
		}
		return $this->db->insert('tbl_pilketos_setting', $data);
	}

	public function reset_data() {
		// Hapus semua foto kandidat di server
		$candidates = $this->db->get('tbl_pilketos_candidate')->result();
		foreach ($candidates as $c) {
			if (!empty($c->foto)) {
				$path = FCPATH . 'assets/pilketos/' . $c->foto;
				if (file_exists($path)) {
					unlink($path);
				}
			}
		}
		
		// Truncate tables (menghapus semua isi dan mereset auto_increment)
		$this->db->truncate('tbl_pilketos_vote');
		$this->db->truncate('tbl_pilketos_candidate');
		
		// Nonaktifkan sistem agar tidak bisa langsung memvoting tanpa persiapan
		$this->db->update('tbl_pilketos_setting', ['is_active' => 0]);
		
		return true;
	}

	public function is_voting_open() {
		$setting = $this->get_setting();
		if (!$setting) { return false; }
		if ((int)$setting->is_active !== 1) { return false; }
		$now = strtotime(date('Y-m-d H:i:s'));
		$start = strtotime($setting->start_at);
		$end = strtotime($setting->end_at);
		return ($now >= $start && $now <= $end);
	}
	
	// ============ NEW METHODS ============
	
	public function get_voter_stats_by_group() {
		$stats = [];
		
		// 1. Guru
		$total_guru = $this->db->where('level', 'guru')->count_all_results('users');
		
		$this->db->select('COUNT(DISTINCT v.id) as sudah_memilih');
		$this->db->from('users u');
		$this->db->join('tbl_pilketos_vote v', 'v.user_id = u.id');
		$this->db->where('u.level', 'guru');
		$voted_guru = $this->db->get()->row()->sudah_memilih;
		
		$stats['guru'] = [
			'total' => $total_guru,
			'voted' => $voted_guru,
			'percentage' => $total_guru > 0 ? round(($voted_guru / $total_guru) * 100, 2) : 0
		];
		
		// 2. Siswa per kelas
		$this->db->select('r.rombel_nama, COUNT(DISTINCT s.nim) as total_siswa, COUNT(DISTINCT v.id) as sudah_memilih');
		$this->db->from('tbl_rombel r');
		$this->db->join('tbl_siswa s', 's.rombel_id = r.rombel_id AND s.status = "1"', 'left');
		$this->db->join('users u', 'u.username = s.nim', 'left');
		$this->db->join('tbl_pilketos_vote v', 'v.user_id = u.id', 'left');
		$this->db->group_by('r.rombel_id, r.rombel_nama, r.no_urut');
		$this->db->order_by('r.no_urut', 'asc');
		$stats['kelas'] = $this->db->get()->result();
		
		return $stats;
	}
	
	public function get_voter_stats_active_classes() {
		$this->db->select('r.rombel_nama, COUNT(DISTINCT s.nim) as total_siswa, COUNT(DISTINCT v.id) as sudah_memilih');
		$this->db->from('tbl_rombel r');
		$this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
		$this->db->join('tbl_siswa s', 's.rombel_id = r.rombel_id AND s.status = "1"', 'left');
		$this->db->join('users u', 'u.username = s.nim', 'left');
		$this->db->join('tbl_pilketos_vote v', 'v.user_id = u.id', 'left');
		$this->db->where('ta.status', 'Aktif');
		$this->db->group_by('r.rombel_id, r.rombel_nama, r.no_urut');
		$this->db->order_by('r.no_urut', 'asc');
		$stats = $this->db->get()->result();
		
		return $stats;
	}
	
	// Validasi calon exists
	public function candidate_exists($candidateId) {
		return $this->db->get_where('tbl_pilketos_candidate', ['id' => $candidateId])->num_rows() > 0;
	}
	
	// Cek duplikasi nomor urut
	public function is_duplicate_no_urut($no_urut, $exclude_id = null) {
		$this->db->where('no_urut', $no_urut);
		if ($exclude_id) {
			$this->db->where('id !=', $exclude_id);
		}
		return $this->db->get('tbl_pilketos_candidate')->num_rows() > 0;
	}
	
	// Get total voters
	public function get_total_voters() {
		return $this->db->count_all('tbl_pilketos_vote');
	}
	
	// Get total eligible voters
	public function get_total_eligible_voters() {
		// 1. Guru
		$total_guru = $this->db->where('level', 'guru')->count_all_results('users');
		
		// 2. Siswa Aktif (status = 1 dan Tahun Ajaran Aktif)
		$this->db->select('COUNT(DISTINCT s.nim) as total_siswa');
		$this->db->from('tbl_siswa s');
		$this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
		$this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
		$this->db->where('s.status', '1');
		$this->db->where('ta.status', 'Aktif');
		$total_siswa = $this->db->get()->row()->total_siswa;
		
		return $total_guru + $total_siswa;
	}

	// Get voting percentage
	public function get_voting_percentage() {
		$total_eligible = $this->get_total_eligible_voters();
		$total_voters = $this->get_total_voters();
		
		if ($total_eligible == 0) return 0;
		return round(($total_voters / $total_eligible) * 100, 2);
	}
	
	// Get voting statistics
	public function get_voting_stats() {
		$stats = [];
		
		// Total calon
		$stats['total_candidates'] = $this->db->count_all('tbl_pilketos_candidate');
		
		// Total voters
		$stats['total_voters'] = $this->get_total_voters();
		
		// Total users
		$stats['total_users'] = $this->db->count_all('users');
		
		// Voting percentage
		$stats['voting_percentage'] = $this->get_voting_percentage();
		
		// Most voted candidate
		$results = $this->results();
		$stats['winner'] = !empty($results) ? $results[0] : null;
		
		// Voting trend (last 24 hours)
		$yesterday = date('Y-m-d H:i:s', strtotime('-24 hours'));
		$stats['votes_last_24h'] = $this->db->where('created_at >=', $yesterday)
											->count_all_results('tbl_pilketos_vote');
		
		return $stats;
	}
	
	// Get voting history by user
	public function get_user_voting_history($userId) {
		$this->db->select('v.*, c.nama as candidate_name, c.no_urut');
		$this->db->from('tbl_pilketos_vote v');
		$this->db->join('tbl_pilketos_candidate c', 'c.id = v.candidate_id');
		$this->db->where('v.user_id', $userId);
		$this->db->order_by('v.created_at', 'desc');
		return $this->db->get()->result();
	}
	
	// Get real-time voting updates
	public function get_recent_votes($limit = 10) {
		$this->db->select('v.*, c.nama as candidate_name, c.no_urut');
		$this->db->from('tbl_pilketos_vote v');
		$this->db->join('tbl_pilketos_candidate c', 'c.id = v.candidate_id');
		$this->db->order_by('v.created_at', 'desc');
		$this->db->limit($limit);
		return $this->db->get()->result();
	}
	
	// Reset voting system (admin only)
	public function reset_voting() {
		// Hapus semua data voting
		$this->db->truncate('tbl_pilketos_vote');
		
		// Reset pengaturan
		$this->db->update('tbl_pilketos_setting', [
			'is_active' => 0,
			'updated_at' => date('Y-m-d H:i:s')
		]);
		
		return true;
	}
	
	// Export data untuk laporan
	public function get_export_data() {
		$data = [];
		
		// Data calon
		$data['candidates'] = $this->get_candidates();
		
		// Data hasil voting
		$data['results'] = $this->results();
		
		// Data pengaturan
		$data['setting'] = $this->get_setting();
		
		// Data statistik
		$data['stats'] = $this->get_voting_stats();
		
		// Data detail voting (untuk audit) - menggunakan tabel 'users'
		$data['voting_details'] = $this->db->select('v.*, c.nama as candidate_name, u.username')
											->from('tbl_pilketos_vote v')
											->join('tbl_pilketos_candidate c', 'c.id = v.candidate_id')
											->join('users u', 'u.id = v.user_id')
											->order_by('v.created_at', 'asc')
											->get()->result();
		
		return $data;
	}
	
	// Get candidate by no urut
	public function get_candidate_by_no_urut($no_urut) {
		return $this->db->get_where('tbl_pilketos_candidate', ['no_urut' => $no_urut])->row();
	}
	
	// Search candidates
	public function search_candidates($keyword) {
		$this->db->like('nama', $keyword);
		$this->db->or_like('slogan', $keyword);
		$this->db->order_by('no_urut', 'asc');
		return $this->db->get('tbl_pilketos_candidate')->result();
	}
	
	// Get voting period status
	public function get_voting_period_status() {
		$setting = $this->get_setting();
		if (!$setting) return 'not_configured';
		
		if ((int)$setting->is_active !== 1) return 'inactive';
		
		$now = date('Y-m-d H:i:s');
		$start = $setting->start_at;
		$end = $setting->end_at;
		
		if ($now < $start) return 'not_started';
		if ($now > $end) return 'ended';
		return 'active';
	}
	
	// Get time remaining for voting
	public function get_time_remaining() {
		$setting = $this->get_setting();
		if (!$setting || (int)$setting->is_active !== 1) return null;
		
		$now = time();
		$end = strtotime($setting->end_at);
		
		if ($now >= $end) return 0;
		
		return $end - $now;
	}
	
	// Validate voting time
	public function validate_voting_time() {
		$setting = $this->get_setting();
		if (!$setting) return false;
		
		$now = date('Y-m-d H:i:s');
		return ($now >= $setting->start_at && $now <= $setting->end_at);
	}

	// Get recent activity for real-time updates
	public function get_recent_activity_data($limit = 10) {
		$this->db->select('v.created_at, v.username, c.nama as candidate_name, c.no_urut');
		$this->db->from('tbl_pilketos_vote v');
		$this->db->join('tbl_pilketos_candidate c', 'c.id = v.candidate_id');
		$this->db->order_by('v.created_at', 'desc');
		$this->db->limit($limit);
		$votes = $this->db->get()->result();
		
		$activities = [];
		foreach ($votes as $vote) {
			$time_ago = $this->time_elapsed_string($vote->created_at);
			$activities[] = [
				'time' => $time_ago,
				'message' => "{$vote->username} memilih {$vote->candidate_name} (No. {$vote->no_urut})"
			];
		}
		
		return $activities;
	}
	
	// Helper function untuk format waktu
	private function time_elapsed_string($datetime) {
		$now = new DateTime();
		$ago = new DateTime($datetime);
		$diff = $now->diff($ago);
		
		if ($diff->y > 0) {
			return $diff->y . ' tahun yang lalu';
		}
		if ($diff->m > 0) {
			return $diff->m . ' bulan yang lalu';
		}
		if ($diff->d > 0) {
			return $diff->d . ' hari yang lalu';
		}
		if ($diff->h > 0) {
			return $diff->h . ' jam yang lalu';
		}
		if ($diff->i > 0) {
			return $diff->i . ' menit yang lalu';
		}
		return 'Baru saja';
	}
}


