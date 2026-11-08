<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Pilketos extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->library(['session', 'form_validation']);
		$this->load->helper(['url','form']);
		$this->load->model('Pilketos_model');
		$this->load->library('user_agent');
		date_default_timezone_set('Asia/Jakarta');
		
		// Log aktivitas user
		$this->log_activity();
	}

	private function log_activity() {
		$user_id = $this->session->userdata('user_id');
		$username = $this->session->userdata('username');
		$ip_address = $this->input->ip_address();
		$user_agent = $this->agent->agent_string();
		$current_url = current_url();
		
		$log_data = [
			'user_id' => $user_id,
			'username' => $username,
			'ip_address' => $ip_address,
			'user_agent' => $user_agent,
			'url' => $current_url,
			'created_at' => date('Y-m-d H:i:s')
		];
		
		// Simpan log ke database jika ada tabel log
		// $this->db->insert('tbl_activity_log', $log_data);
	}

	public function index() {
		// Halaman daftar calon & tombol pilih
		if (!$this->session->userdata('user_id')) { 
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('auth'); 
		}
		
		try {
			$data['candidates'] = $this->Pilketos_model->get_candidates();
			$data['has_voted'] = $this->Pilketos_model->has_voted($this->session->userdata('user_id'));
			$data['my_vote'] = $this->Pilketos_model->get_user_vote($this->session->userdata('user_id'));
			$data['setting'] = $this->Pilketos_model->get_setting();
			$data['total_voters'] = $this->Pilketos_model->get_total_voters();
			$data['csrf_token'] = $this->generate_csrf_token();
			
			$this->load->view('head');
			$this->load->view('pilketos/index', $data);
			$this->load->view('footer');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos index: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
			redirect('dashboard');
		}
	}

	public function vote() {
		// Debug: Log semua data yang diterima
		log_message('info', 'Vote method called with POST data: ' . json_encode($this->input->post()));
		
		if (!$this->session->userdata('user_id')) { 
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('auth'); 
		}
		
		// Validasi CSRF menggunakan CodeIgniter 3 built-in protection
		if (!$this->input->post('csrf_token') || $this->input->post('csrf_token') !== $this->session->userdata('csrf_token')) {
			log_message('error', 'CSRF token validation failed. Expected: ' . $this->session->userdata('csrf_token') . ', Received: ' . $this->input->post('csrf_token'));
			$this->session->set_flashdata('error', 'Token keamanan tidak valid. Silakan coba lagi.');
			redirect('pilketos');
		}
		
		// Validasi input
		$this->form_validation->set_rules('candidate_id', 'Calon', 'required|numeric|greater_than[0]');
		
		if ($this->form_validation->run() === FALSE) {
			log_message('error', 'Form validation failed: ' . validation_errors());
			$this->session->set_flashdata('error', validation_errors());
			redirect('pilketos');
		}
		
		try {
			// Debug: Log data yang akan diproses
			$userId = $this->session->userdata('user_id');
			$username = $this->session->userdata('username');
			$candidateId = (int)$this->input->post('candidate_id');
			
			log_message('info', "Processing vote - User ID: {$userId}, Username: {$username}, Candidate ID: {$candidateId}");
			
			// Validasi voting system status
			if (!$this->Pilketos_model->is_voting_open()) {
				log_message('info', 'Voting system is not open');
				$this->session->set_flashdata('error', 'Pemilihan belum dibuka atau sudah ditutup.');
				redirect('pilketos');
			}
			
			// Validasi calon exists
			if (!$this->Pilketos_model->candidate_exists($candidateId)) {
				log_message('error', "Candidate ID {$candidateId} does not exist");
				$this->session->set_flashdata('error', 'Calon yang dipilih tidak valid.');
				redirect('pilketos');
			}
			
			// Cek apakah user sudah voting
			if ($this->Pilketos_model->has_voted($userId)) {
				log_message('info', "User {$username} (ID: {$userId}) already voted");
				$this->session->set_flashdata('error', 'Anda sudah memberikan suara.');
				redirect('pilketos');
			}
			
			// Proses voting
			log_message('info', "Attempting to cast vote for user {$username} (ID: {$userId}) to candidate ID: {$candidateId}");
			
			$ok = $this->Pilketos_model->cast_vote($userId, $username, $candidateId);
			
			if ($ok) {
				log_message('info', "Vote successfully recorded for user {$username} (ID: {$userId}) to candidate ID: {$candidateId}");
				
				// Set flash message untuk halaman login
				$this->session->set_flashdata('success', 'Terima kasih, suara Anda telah direkam dengan aman. Anda telah logout otomatis untuk keamanan.');
				
				// Logout otomatis setelah voting berhasil
				$this->session->unset_userdata(['user_id', 'username', 'level', 'nama_lengkap', 'email']);
				$this->session->sess_destroy();
				
				// Redirect ke halaman login
				redirect('auth');
			} else {
				log_message('error', "Failed to record vote for user {$username} (ID: {$userId}) to candidate ID: {$candidateId}");
				$this->session->set_flashdata('error', 'Gagal merekam suara, coba lagi.');
			}
			
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos vote: ' . $e->getMessage());
			log_message('error', 'Stack trace: ' . $e->getTraceAsString());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
		}
		
		redirect('pilketos');
	}

	public function hasil() {
		if (!$this->session->userdata('user_id')) { 
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('auth'); 
		}

		// Hanya admin, superadmin, dan administrator yang boleh melihat hasil
		$level = $this->session->userdata('level');
		if (!in_array($level, ['admin', 'superadmin', 'administrator'])) {
			$this->session->set_flashdata('error', 'Akses ditolak. Hanya administrator yang dapat melihat hasil.');
			redirect('pilketos');
		}
		
		try {
			$data['results'] = $this->Pilketos_model->results();
			$data['total_voters'] = $this->Pilketos_model->get_total_voters();
			$data['voting_percentage'] = $this->Pilketos_model->get_voting_percentage();
			$data['setting'] = $this->Pilketos_model->get_setting();
			
			$this->load->view('head');
			$this->load->view('pilketos/hasil', $data);
			$this->load->view('footer');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos hasil: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
			redirect('pilketos');
		}
	}

	// ================= ADMIN CRUD CANDIDATE =================
	private function require_admin() {
		if ($this->session->userdata('level') !== 'administrator') {
			$this->session->set_flashdata('error', 'Akses ditolak. Anda tidak memiliki izin administrator.');
			redirect('auth');
		}
	}

	public function admin() {
		$this->require_admin();
		
		try {
			$data['candidates'] = $this->Pilketos_model->get_candidates();
			$data['setting'] = $this->Pilketos_model->get_setting();
			$data['total_voters'] = $this->Pilketos_model->get_total_voters();
			$data['voting_percentage'] = $this->Pilketos_model->get_voting_percentage();
			$data['voter_stats'] = $this->Pilketos_model->get_voter_stats_by_group();
			$data['csrf_token'] = $this->generate_csrf_token();
			
			$this->load->view('head');
			$this->load->view('pilketos/admin_index', $data);
			$this->load->view('footer');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos admin: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
			redirect('dashboard');
		}
	}
	
	public function laporan_pemilih() {
		$this->require_admin();
		
		try {
			$data['active_classes_stats'] = $this->Pilketos_model->get_voter_stats_active_classes();
			
			$this->load->view('head');
			$this->load->view('pilketos/laporan_pemilih', $data);
			$this->load->view('footer');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos laporan_pemilih: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
			redirect('pilketos/admin');
		}
	}
	
	public function get_laporan_pemilih_data() {
		$this->require_admin();
		try {
			$stats = $this->Pilketos_model->get_voter_stats_active_classes();
			$this->output->set_content_type('application/json');
			echo json_encode($stats);
		} catch (Exception $e) {
			$this->output->set_status_header(500);
			echo json_encode(['error' => 'Internal server error']);
		}
	}

	public function create() {
		$this->require_admin();
		$data['candidate'] = null;
		$data['csrf_token'] = $this->generate_csrf_token();
		
		// Ambil data siswa aktif
		$this->db->select('tbl_siswa.nama, tbl_rombel.rombel_nama');
		$this->db->from('tbl_siswa');
		$this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
		$this->db->where('tbl_siswa.status', '1');
		$this->db->order_by('tbl_siswa.nama', 'ASC');
		$data['siswa'] = $this->db->get()->result();
		
		$this->load->view('head');
		$this->load->view('pilketos/admin_form', $data);
		$this->load->view('footer');
	}

	public function store() {
		$this->require_admin();
		
		// Validasi CSRF
		if (!$this->validate_csrf_token($this->input->post('csrf_token'))) {
			$this->session->set_flashdata('error', 'Token keamanan tidak valid. Silakan coba lagi.');
			redirect('pilketos/create');
		}
		
		// Validasi input
		$this->form_validation->set_rules('no_urut', 'Nomor Urut', 'required|numeric|greater_than[0]|is_unique[tbl_pilketos_candidate.no_urut]');
		$this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]|max_length[100]|trim');
		$this->form_validation->set_rules('slogan', 'Slogan', 'required|min_length[10]|max_length[500]|trim');
		
		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('pilketos/create');
		}
		
		try {
			$no_urut = (int)$this->input->post('no_urut');
			$nama = trim($this->input->post('nama'));
			$slogan = trim($this->input->post('slogan'));
			$foto = null;
			
			// Ambil foto dari data siswa
			$this->db->select('foto');
			$this->db->where('nama', $nama);
			$siswa = $this->db->get('tbl_siswa')->row();
			
			if ($siswa && !empty($siswa->foto)) {
				$source_path = FCPATH . 'assets/foto_siswa/' . $siswa->foto;
				if (file_exists($source_path)) {
					$ext = pathinfo($source_path, PATHINFO_EXTENSION);
					if (empty($ext)) $ext = 'jpg';
					$foto = md5(time() . $nama) . '.' . $ext;
					$dest_path = FCPATH . 'assets/pilketos/' . $foto;
					
					if (!is_dir(FCPATH . 'assets/pilketos/')) { 
						mkdir(FCPATH . 'assets/pilketos/', 0777, true); 
					}
					
					copy($source_path, $dest_path);
				}
			}
			
			$ok = $this->Pilketos_model->add_candidate([
				'no_urut' => $no_urut,
				'nama' => $nama,
				'slogan' => $slogan,
				'foto' => $foto,
				'created_at' => date('Y-m-d H:i:s')
			]);
			
			if ($ok) {
				$this->session->set_flashdata('success', 'Calon berhasil ditambahkan.');
				log_message('info', "Admin berhasil menambahkan calon: {$nama} (No. {$no_urut})");
			} else {
				$this->session->set_flashdata('error', 'Gagal menambah calon.');
			}
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos store: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
		}
		
		redirect('pilketos/admin');
	}

	public function edit($id) {
		$this->require_admin();
		
		try {
			$data['candidate'] = $this->Pilketos_model->get_candidate($id);
			if (!$data['candidate']) { 
				$this->session->set_flashdata('error', 'Calon tidak ditemukan.');
				redirect('pilketos/admin'); 
			}
			
			$data['csrf_token'] = $this->generate_csrf_token();
			
			// Ambil data siswa aktif
			$this->db->select('tbl_siswa.nama, tbl_rombel.rombel_nama');
			$this->db->from('tbl_siswa');
			$this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
			$this->db->where('tbl_siswa.status', '1');
			$this->db->order_by('tbl_siswa.nama', 'ASC');
			$data['siswa'] = $this->db->get()->result();
			
			$this->load->view('head');
			$this->load->view('pilketos/admin_form', $data);
			$this->load->view('footer');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos edit: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
			redirect('pilketos/admin');
		}
	}

	public function update($id) {
		$this->require_admin();
		
		// Validasi CSRF
		if (!$this->validate_csrf_token($this->input->post('csrf_token'))) {
			$this->session->set_flashdata('error', 'Token keamanan tidak valid. Silakan coba lagi.');
			redirect('pilketos/edit/'.$id);
		}
		
		// Validasi input
		$this->form_validation->set_rules('no_urut', 'Nomor Urut', 'required|numeric|greater_than[0]');
		$this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]|max_length[100]|trim');
		$this->form_validation->set_rules('slogan', 'Slogan', 'required|min_length[10]|max_length[500]|trim');
		
		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('pilketos/edit/'.$id);
		}
		
		try {
			$no_urut = (int)$this->input->post('no_urut');
			$nama = trim($this->input->post('nama'));
			$slogan = trim($this->input->post('slogan'));
			
			// Cek duplikasi nomor urut kecuali untuk calon yang sedang diedit
			if ($this->Pilketos_model->is_duplicate_no_urut($no_urut, $id)) {
				$this->session->set_flashdata('error', 'Nomor urut sudah digunakan oleh calon lain.');
				redirect('pilketos/edit/'.$id);
			}
			
			$update = [
				'no_urut' => $no_urut,
				'nama' => $nama,
				'slogan' => $slogan,
				'updated_at' => date('Y-m-d H:i:s')
			];
			
			// Ambil foto dari data siswa jika nama berubah atau foto lama kosong
			$candidate_old = $this->Pilketos_model->get_candidate($id);
			if (!$candidate_old || $candidate_old->nama !== $nama || empty($candidate_old->foto)) {
				$this->db->select('foto');
				$this->db->where('nama', $nama);
				$siswa = $this->db->get('tbl_siswa')->row();
				
				if ($siswa && !empty($siswa->foto)) {
					$source_path = FCPATH . 'assets/foto_siswa/' . $siswa->foto;
					if (file_exists($source_path)) {
						$ext = pathinfo($source_path, PATHINFO_EXTENSION);
						if (empty($ext)) $ext = 'jpg';
						$foto = md5(time() . $nama) . '.' . $ext;
						$dest_path = FCPATH . 'assets/pilketos/' . $foto;
						
						if (!is_dir(FCPATH . 'assets/pilketos/')) { 
							mkdir(FCPATH . 'assets/pilketos/', 0777, true); 
						}
						
						if (copy($source_path, $dest_path)) {
							$update['foto'] = $foto;
							
							// Hapus foto lama
							if ($candidate_old && !empty($candidate_old->foto)) {
								$old_path = FCPATH . 'assets/pilketos/' . $candidate_old->foto;
								if (file_exists($old_path)) {
									unlink($old_path);
								}
							}
						}
					}
				}
			}
			
			$ok = $this->Pilketos_model->update_candidate($id, $update);
			
			if ($ok) {
				$this->session->set_flashdata('success', 'Calon berhasil diupdate.');
				log_message('info', "Admin berhasil mengupdate calon ID: {$id} - {$nama}");
			} else {
				$this->session->set_flashdata('error', 'Gagal mengupdate calon.');
			}
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos update: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
		}
		
		redirect('pilketos/admin');
	}

	// Setting voting open/close time
	public function setting() {
		$this->require_admin();
		
		try {
			$data['setting'] = $this->Pilketos_model->get_setting();
			$data['csrf_token'] = $this->generate_csrf_token();
			
			$this->load->view('head');
			$this->load->view('pilketos/setting', $data);
			$this->load->view('footer');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos setting: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
			redirect('pilketos/admin');
		}
	}

	public function save_setting() {
		$this->require_admin();
		
		// Validasi CSRF
		if (!$this->validate_csrf_token($this->input->post('csrf_token'))) {
			$this->session->set_flashdata('error', 'Token keamanan tidak valid. Silakan coba lagi.');
			redirect('pilketos/setting');
		}
		
		// Validasi input
		$this->form_validation->set_rules('start_at', 'Waktu Mulai', 'required');
		$this->form_validation->set_rules('end_at', 'Waktu Selesai', 'required');
		
		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('pilketos/setting');
		}
		
		try {
			$is_active = $this->input->post('is_active') ? 1 : 0;
			$start_at = $this->input->post('start_at');
			$end_at = $this->input->post('end_at');
			
			// Validasi waktu
			if (strtotime($start_at) >= strtotime($end_at)) {
				$this->session->set_flashdata('error', 'Waktu selesai harus lebih besar dari waktu mulai.');
				redirect('pilketos/setting');
			}
			
			$ok = $this->Pilketos_model->save_setting([
				'is_active' => $is_active,
				'start_at' => $start_at,
				'end_at' => $end_at,
				'updated_at' => date('Y-m-d H:i:s')
			]);
			
			if ($ok) {
				$this->session->set_flashdata('success', 'Pengaturan berhasil disimpan.');
				log_message('info', "Admin berhasil mengubah pengaturan pemilihan OSIS");
			} else {
				$this->session->set_flashdata('error', 'Gagal menyimpan pengaturan.');
			}
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos save_setting: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
		}
		
		redirect('pilketos/admin');
	}

	public function delete($id) {
		$this->require_admin();
		
		try {
			$candidate = $this->Pilketos_model->get_candidate($id);
			if (!$candidate) {
				$this->session->set_flashdata('error', 'Calon tidak ditemukan.');
				redirect('pilketos/admin');
			}
			
			$ok = $this->Pilketos_model->delete_candidate($id);
			
			if ($ok) {
				$this->session->set_flashdata('success', 'Calon berhasil dihapus.');
				log_message('info', "Admin berhasil menghapus calon: {$candidate->nama} (ID: {$id})");
			} else {
				$this->session->set_flashdata('error', 'Gagal menghapus calon.');
			}
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos delete: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
		}
		
		redirect('pilketos/admin');
	}
	
	// Reset voting (untuk testing atau reset sistem)
	public function reset_voting() {
		$this->require_admin();
		
		try {
			$ok = $this->Pilketos_model->reset_voting();
			
			if ($ok) {
				$this->session->set_flashdata('success', 'Sistem voting berhasil direset.');
				log_message('info', "Admin berhasil mereset sistem voting OSIS");
			} else {
				$this->session->set_flashdata('error', 'Gagal mereset sistem voting.');
			}
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos reset_voting: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
		}
		
		redirect('pilketos/admin');
	}
	
	// Export hasil voting ke Excel/PDF
	public function export_results() {
		$this->require_admin();
		
		try {
			$data['results'] = $this->Pilketos_model->results();
			$data['setting'] = $this->Pilketos_model->get_setting();
			$data['total_voters'] = $this->Pilketos_model->get_total_voters();
			
			// Load library untuk export
			$this->load->library('pdf');
			
			$html = $this->load->view('pilketos/export_pdf', $data, true);
			$this->pdf->createPDF($html, 'hasil_pemilihan_osis_' . date('Y-m-d_H-i-s'), true);
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos export_results: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Terjadi kesalahan saat export.');
			redirect('pilketos/admin');
		}
	}
	
	// Helper function untuk resize gambar
	private function resize_image($file_path) {
		$config['image_library'] = 'gd2';
		$config['source_image'] = $file_path;
		$config['maintain_ratio'] = TRUE;
		$config['width'] = 400;
		$config['height'] = 400;
		$config['quality'] = 85;
		
		$this->load->library('image_lib', $config);
		$this->image_lib->resize();
	}
	
	// API untuk real-time updates
	public function get_recent_activity() {
		if (!$this->session->userdata('user_id')) { 
			$this->output->set_status_header(401);
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}
		
		try {
			$activities = $this->Pilketos_model->get_recent_activity_data(5);
			
			$this->output->set_content_type('application/json');
			echo json_encode($activities);
		} catch (Exception $e) {
			log_message('error', 'Error in get_recent_activity: ' . $e->getMessage());
			$this->output->set_status_header(500);
			echo json_encode(['error' => 'Internal server error']);
		}
	}
	
	public function get_stats() {
		if (!$this->session->userdata('user_id')) { 
			$this->output->set_status_header(401);
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}
		
		try {
			$stats = $this->Pilketos_model->get_voting_stats();
			
			$this->output->set_content_type('application/json');
			echo json_encode($stats);
		} catch (Exception $e) {
			log_message('error', 'Error in get_stats: ' . $e->getMessage());
			$this->output->set_status_header(500);
			echo json_encode(['error' => 'Internal server error']);
		}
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

	// ================= HELPER METHODS =================
	
	// Generate CSRF token
	private function generate_csrf_token() {
		$token = md5(uniqid(rand(), true));
		$this->session->set_userdata('csrf_token', $token);
		return $token;
	}
	
	// Validate CSRF token
	private function validate_csrf_token($token) {
		$session_token = $this->session->userdata('csrf_token');
		return $token && $session_token && $token === $session_token;
	}
	
	public function reset_data() {
		$this->require_admin();
		
		// Validasi CSRF
		if (!$this->validate_csrf_token($this->input->post('csrf_token'))) {
			$this->session->set_flashdata('error', 'Token keamanan tidak valid. Silakan coba lagi.');
			redirect('pilketos/setting');
		}
		
		try {
			$this->Pilketos_model->reset_data();
			$this->session->set_flashdata('success', 'Data Pemilihan berhasil direset. Sistem telah dinonaktifkan. Silakan tambahkan kandidat baru untuk pemilihan tahun ini.');
			log_message('info', 'Admin melakukan reset data Pilketos.');
		} catch (Exception $e) {
			log_message('error', 'Error in Pilketos reset_data: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'Gagal mereset data. Terjadi kesalahan sistem.');
		}
		
		redirect('pilketos/admin');
	}
}

?>