<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {
	public function __construct() {
		parent::__construct();
		if (!$this->session->userdata('username')) {
			redirect('auth');
		}
		date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
	}

	public function index()
	{
		$this->load->model('Guru_model');

		$data = array(
			'guru' => $this->Guru_model->get_all_guru(true)->result(),
			'guru_pensiun' => $this->Guru_model->get_retired_guru()->result(),
		);

		$this->load->view('head', $data);
		$this->load->view('guru', $data);
		$this->load->view('footer', $data);
	}

	private function _collect_guru_payload($is_update = false) {
		$tgl_lahir = trim((string) $this->input->post('guru_tgl_lahir', TRUE));
		$payload = [
			'guru_nip'                => trim((string) $this->input->post('guru_nip', TRUE)),
			'guru_namalengkap'        => trim((string) $this->input->post('guru_namalengkap', TRUE)),
			'guru_nuptk'              => trim((string) $this->input->post('guru_nuptk', TRUE)),
			'guru_nik'                => trim((string) $this->input->post('guru_nik', TRUE)),
			'guru_jk'                 => trim((string) $this->input->post('guru_jk', TRUE)),
			'guru_tempat_lahir'       => trim((string) $this->input->post('guru_tempat_lahir', TRUE)),
			'guru_tgl_lahir'          => ($tgl_lahir !== '' && $tgl_lahir !== '0000-00-00') ? $tgl_lahir : null,
			'guru_mapel'              => trim((string) $this->input->post('guru_mapel', TRUE)),
			'guru_jabatan'            => trim((string) $this->input->post('guru_jabatan', TRUE)),
			'guru_status_kepegawaian' => trim((string) $this->input->post('guru_status_kepegawaian', TRUE)),
			'guru_golongan'           => trim((string) $this->input->post('guru_golongan', TRUE)),
			'guru_pendidikan'         => trim((string) $this->input->post('guru_pendidikan', TRUE)),
			'guru_nohp'               => trim((string) $this->input->post('guru_nohp', TRUE)),
			'guru_email'              => trim((string) $this->input->post('guru_email', TRUE)),
			'guru_alamat'             => trim((string) $this->input->post('guru_alamat', TRUE)),
		];

		if ($is_update) {
			$payload['status'] = $this->input->post('status') !== null ? (int) $this->input->post('status') : 1;
		} else {
			$payload['guru_password'] = md5('123456');
			$payload['kepegawaian_id'] = 1;
			$payload['status'] = 1;
		}

		$table_fields = $this->db->list_fields('tbl_guru');
		return array_intersect_key($payload, array_flip($table_fields));
	}

	private function _handle_foto_upload($identifier, $remove_requested = false) {
		if (!empty($_FILES['foto']['name'])) {
			$upload_dir = FCPATH . 'assets/foto_guru/';
			if (!is_dir($upload_dir)) {
				@mkdir($upload_dir, 0775, true);
			}
			$safe_id = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $identifier);
			$config = [
				'upload_path'   => $upload_dir,
				'allowed_types' => 'gif|jpg|jpeg|png|webp',
				'max_size'      => 2048,
				'file_name'     => 'guru_' . ($safe_id !== '' ? $safe_id : 'profil') . '_' . time()
			];
			$this->load->library('upload');
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('foto')) {
				return [
					'ok'         => false,
					'error'      => strip_tags($this->upload->display_errors('', '')),
					'foto'       => null,
					'delete_old' => false
				];
			}

			$upload_data = $this->upload->data();
			return [
				'ok'         => true,
				'error'      => null,
				'foto'       => $upload_data['file_name'],
				'delete_old' => true
			];
		}

		if ($remove_requested) {
			return [
				'ok'         => true,
				'error'      => null,
				'foto'       => 'default.png',
				'delete_old' => true
			];
		}

		return [
			'ok'         => true,
			'error'      => null,
			'foto'       => null,
			'delete_old' => false
		];
	}

	private function _delete_guru_foto_file($filename) {
		$filename = trim((string) $filename);
		if ($filename === '' || $filename === 'default.png' || $filename === 'default.jpg') {
			return;
		}
		$path = FCPATH . 'assets/foto_guru/' . basename($filename);
		if (is_file($path)) {
			@unlink($path);
		}
	}

	public function aksi_tambah() {
		if ($this->session->userdata('level') !== 'administrator') {
			$this->session->set_flashdata('error', 'Akses ditolak.');
			redirect('guru');
			return;
		}

		if ($this->input->method() === 'post') {
			$this->load->model('Guru_model');
			$data = $this->_collect_guru_payload(false);

			if (empty($data['guru_namalengkap'])) {
				$this->session->set_flashdata('error', 'Nama Lengkap wajib diisi.');
				redirect('guru');
				return;
			}

			if (!empty($data['guru_nip']) && $this->Guru_model->get_guru_by_nip($data['guru_nip'])) {
				$this->session->set_flashdata('error', 'NIP sudah terdaftar pada data GTK lain.');
				redirect('guru');
				return;
			}

			$upload = $this->_handle_foto_upload(!empty($data['guru_nip']) ? $data['guru_nip'] : 'baru_' . time(), false);
			if (!$upload['ok']) {
				$this->session->set_flashdata('error', 'Upload foto gagal: ' . $upload['error']);
				redirect('guru');
				return;
			}

			$data['foto'] = $upload['foto'] ?: 'default.png';

			if ($this->Guru_model->insert_guru($data)) {
				$this->session->set_flashdata('success', 'Data GTK berhasil ditambahkan.');
			} else {
				if (!empty($upload['foto'])) {
					$this->_delete_guru_foto_file($upload['foto']);
				}
				$this->session->set_flashdata('error', 'Gagal menambahkan data GTK.');
			}
		}
		redirect('guru');
	}

	/**
	 * Delete guru (hanya untuk administrator)
	 */
	public function delete($guru_id = null) {
		// Cek apakah user adalah administrator
		if ($this->session->userdata('level') !== 'administrator') {
			// Jika AJAX request, return JSON
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')->set_output(json_encode([
					'success' => false,
					'message' => 'Akses ditolak. Hanya administrator yang dapat menghapus data guru.'
				]));
				return;
			}
			$this->session->set_flashdata('error', 'Akses ditolak. Hanya administrator yang dapat menghapus data guru.');
			redirect('guru');
			return;
		}

		// Cek apakah request method adalah POST atau GET dengan parameter
		if ($this->input->method() === 'post') {
			$guru_id = $this->input->post('guru_id');
		} elseif (empty($guru_id)) {
			// Jika AJAX request, return JSON
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')->set_output(json_encode([
					'success' => false,
					'message' => 'ID guru tidak ditemukan.'
				]));
				return;
			}
			$this->session->set_flashdata('error', 'ID guru tidak ditemukan.');
			redirect('guru');
			return;
		}

		// Validasi input
		if (empty($guru_id)) {
			// Jika AJAX request, return JSON
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')->set_output(json_encode([
					'success' => false,
					'message' => 'ID guru harus diisi.'
				]));
				return;
			}
			$this->session->set_flashdata('error', 'ID guru harus diisi.');
			redirect('guru');
			return;
		}

		$this->load->model('Guru_model');

		try {
			// Cek apakah guru ada
			$guru = $this->Guru_model->get_guru_by_id($guru_id);
			if (!$guru) {
				// Jika AJAX request, return JSON
				if ($this->input->is_ajax_request()) {
					$this->output->set_content_type('application/json')->set_output(json_encode([
						'success' => false,
						'message' => 'Data guru tidak ditemukan.'
					]));
					return;
				}
				$this->session->set_flashdata('error', 'Data guru tidak ditemukan.');
				redirect('guru');
				return;
			}

			// Hapus foto jika ada (selain default)
			if (!empty($guru->foto) && $guru->foto != 'default.jpg' && $guru->foto != 'default.png') {
				$foto_path = FCPATH . 'assets/foto_guru/' . $guru->foto;
				if (file_exists($foto_path)) {
					@unlink($foto_path);
				}
			}

			// Hapus data guru
			$result = $this->Guru_model->delete_guru($guru_id);

			if ($result) {
				$message = 'Data guru ' . htmlspecialchars($guru->guru_namalengkap) . ' berhasil dihapus.';
				$this->session->set_flashdata('success', $message);
				log_message('info', 'Admin berhasil menghapus guru: ' . $guru->guru_namalengkap . ' (ID: ' . $guru_id . ')');
				
				// Jika AJAX request, return JSON
				if ($this->input->is_ajax_request()) {
					$this->output->set_content_type('application/json')->set_output(json_encode([
						'success' => true,
						'message' => $message
					]));
					return;
				}
			} else {
				$message = 'Gagal menghapus data guru.';
				$this->session->set_flashdata('error', $message);
				
				// Jika AJAX request, return JSON
				if ($this->input->is_ajax_request()) {
					$this->output->set_content_type('application/json')->set_output(json_encode([
						'success' => false,
						'message' => $message
					]));
					return;
				}
			}
		} catch (Exception $e) {
			log_message('error', 'Error in Guru delete: ' . $e->getMessage());
			$message = 'Terjadi kesalahan sistem. Silakan coba lagi.';
			$this->session->set_flashdata('error', $message);
			
			// Jika AJAX request, return JSON
			if ($this->input->is_ajax_request()) {
				$this->output->set_content_type('application/json')->set_output(json_encode([
					'success' => false,
					'message' => $message
				]));
				return;
			}
		}

		// Redirect untuk non-AJAX request
		if (!$this->input->is_ajax_request()) {
			redirect('guru');
		}
	}

	public function update() {
		if ($this->session->userdata('level') !== 'administrator') {
			$this->session->set_flashdata('error', 'Akses ditolak.');
			redirect('guru');
			return;
		}

		if ($this->input->method() === 'post') {
			$this->load->model('Guru_model');
			$guru_id = (int) $this->input->post('guru_id');
			$data_update = $this->_collect_guru_payload(true);
			$nip = $data_update['guru_nip'] ?? '';
			$nama = $data_update['guru_namalengkap'] ?? '';
			$status = isset($data_update['status']) ? (int) $data_update['status'] : 1;

			if ($guru_id <= 0 || $nama === '') {
				$this->session->set_flashdata('error', 'Nama Lengkap wajib diisi.');
				redirect('guru');
				return;
			}

			$guru = $this->Guru_model->get_guru_by_id($guru_id);
			if (!$guru) {
				$this->session->set_flashdata('error', 'Data guru tidak ditemukan.');
				redirect('guru');
				return;
			}

			$old_nip = (string) ($guru->guru_nip ?? '');

			// Jika NIP diubah, lakukan validasi keunikan
			if ($nip !== $old_nip && $nip !== '') {
				$cek_nip = $this->Guru_model->get_guru_by_nip($nip);
				if ($cek_nip && (int) $cek_nip['guru_id'] !== $guru_id) {
					$this->session->set_flashdata('error', 'NIP baru sudah digunakan oleh guru lain.');
					redirect('guru');
					return;
				}

				$this->load->model('User_model');
				$cek_user = $this->User_model->get_user_by_username($nip);
				if ($cek_user && $cek_user->username !== $old_nip) {
					$this->session->set_flashdata('error', 'NIP baru sudah digunakan sebagai username akun lain.');
					redirect('guru');
					return;
				}
			}

			$remove_foto = $this->input->post('hapus_foto') == '1';
			$upload = $this->_handle_foto_upload($nip !== '' ? $nip : 'id_' . $guru_id, $remove_foto);
			if (!$upload['ok']) {
				$this->session->set_flashdata('error', 'Upload foto gagal: ' . $upload['error']);
				redirect('guru');
				return;
			}

			if ($upload['foto'] !== null) {
				$data_update['foto'] = $upload['foto'];
			}

			$this->db->trans_start();

			// 1. Update tbl_guru
			$this->Guru_model->update_guru($guru_id, $data_update);

			// 2. Sinkronisasi username / nama di tabel users & tbl_role_akses
			$active_username = $nip !== '' ? $nip : $old_nip;
			if ($old_nip !== '' && $nip !== $old_nip) {
				$this->db->where('username', $old_nip);
				$this->db->update('users', ['username' => $nip]);

				$this->db->where('username', $old_nip);
				$this->db->update('tbl_role_akses', ['username' => $nip]);
			}

			$user_fields = $this->db->list_fields('users');
			if ($active_username !== '' && in_array('nama', $user_fields, true)) {
				$this->db->where('username', $active_username);
				$this->db->update('users', ['nama' => $nama]);
			}

			// 3. Jika guru diset pensiun (status = 0), nonaktifkan akun loginnya secara otomatis
			if ($status === 0 && $active_username !== '') {
				$this->db->where('username', $active_username);
				$this->db->update('users', ['aktif' => 0]);
			}

			$this->db->trans_complete();

			if ($this->db->trans_status() === TRUE) {
				if ($upload['delete_old'] && !empty($guru->foto) && $guru->foto !== $upload['foto']) {
					$this->_delete_guru_foto_file($guru->foto);
				}
				$session_username = (string) $this->session->userdata('username');
				if ($session_username !== '' && ($session_username === $old_nip || $session_username === $nip)) {
					$this->session->set_userdata('nama', $nama);
				}
				$this->session->set_flashdata('success', 'Data lengkap & foto profil GTK berhasil diperbarui.');
			} else {
				if (!empty($upload['foto']) && $upload['foto'] !== 'default.png') {
					$this->_delete_guru_foto_file($upload['foto']);
				}
				$this->session->set_flashdata('error', 'Gagal memperbarui data GTK.');
			}
		}
		redirect('guru');
	}

	/**
	 * Update cepat nomor WhatsApp guru via AJAX
	 */
	public function update_nohp_ajax()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}

		$guru_id = $this->input->post('guru_id', TRUE);
		$nohp = trim($this->input->post('guru_nohp', TRUE) ?: '');

		if (empty($guru_id)) {
			echo json_encode(['status' => false, 'message' => 'ID Guru tidak valid.']);
			return;
		}

		$this->load->model('Guru_model');
		$update = $this->Guru_model->update_guru($guru_id, ['guru_nohp' => $nohp]);

		if ($update) {
			echo json_encode(['status' => true, 'message' => 'Nomor WhatsApp guru berhasil disimpan!', 'guru_nohp' => $nohp]);
		} else {
			echo json_encode(['status' => false, 'message' => 'Gagal menyimpan nomor WhatsApp guru.']);
		}
	}

	/**
	 * Preview pesan jadwal mengajar guru sebelum dikirim via WA
	 */
	public function preview_jadwal_wa()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}

		$guru_id = $this->input->post('guru_id', TRUE);
		if (empty($guru_id)) {
			echo json_encode(['status' => false, 'message' => 'ID Guru tidak valid.']);
			return;
		}

		$this->load->model('Guru_model');
		$guru = $this->Guru_model->get_guru_by_id($guru_id);
		if (!$guru) {
			echo json_encode(['status' => false, 'message' => 'Data guru tidak ditemukan.']);
			return;
		}

		$jadwal_list = $this->Guru_model->get_jadwal_guru($guru_id);
		if (empty($jadwal_list)) {
			echo json_encode([
				'status' => false, 
				'message' => "Guru {$guru->guru_namalengkap} belum memiliki jadwal mengajar aktif di sistem.",
				'guru_nama' => $guru->guru_namalengkap,
				'guru_nohp' => $guru->guru_nohp ?? ''
			]);
			return;
		}

		$this->load->model('Sekolah_model');
		$sekolah = $this->Sekolah_model->get_sekolah_data()->row();
		$nama_sekolah = $sekolah->sekolah ?? 'SMAN 4 Tasikmalaya';

		$pesan = $this->Guru_model->format_jadwal_wa($guru, $jadwal_list, $nama_sekolah);

		echo json_encode([
			'status' => true,
			'guru_id' => $guru->guru_id,
			'guru_nama' => $guru->guru_namalengkap,
			'guru_nip' => $guru->guru_nip,
			'guru_nohp' => $guru->guru_nohp ?? '',
			'jadwal_count' => count($jadwal_list),
			'pesan' => $pesan
		]);
	}

	/**
	 * Kirim jadwal mengajar ke WhatsApp Guru melalui WA Gateway
	 */
	public function kirim_jadwal_wa()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}

		$guru_id = $this->input->post('guru_id', TRUE);
		$target_nohp = trim($this->input->post('target_nohp', TRUE) ?: '');
		$pesan = $this->input->post('pesan');

		if (empty($target_nohp)) {
			echo json_encode(['status' => false, 'message' => 'Nomor WhatsApp tujuan tidak boleh kosong.']);
			return;
		}

		$this->load->model('Guru_model');
		$guru = $this->Guru_model->get_guru_by_id($guru_id);

		// Jika nomor HP guru baru diinputkan saat kirim, otomatis simpan ke profil guru
		if ($guru && (empty($guru->guru_nohp) || $guru->guru_nohp !== $target_nohp)) {
			$this->Guru_model->update_guru($guru_id, ['guru_nohp' => $target_nohp]);
		}

		// Jika pesan kosong, generate otomatis
		if (empty($pesan) && $guru) {
			$jadwal_list = $this->Guru_model->get_jadwal_guru($guru_id);
			$this->load->model('Sekolah_model');
			$sekolah = $this->Sekolah_model->get_sekolah_data()->row();
			$nama_sekolah = $sekolah->sekolah ?? 'SMAN 4 Tasikmalaya';
			$pesan = $this->Guru_model->format_jadwal_wa($guru, $jadwal_list, $nama_sekolah);

			$catatan_tambahan = trim($this->input->post('catatan_tambahan', TRUE) ?: '');
			if (!empty($catatan_tambahan) && !empty($pesan)) {
				$pesan = str_replace(
					"──────────────────────────\nSemoga kegiatan KBM",
					"📢 *Catatan Kurikulum / Sekolah:*\n" . $catatan_tambahan . "\n\n──────────────────────────\nSemoga kegiatan KBM",
					$pesan
				);
			}
		}

		if (empty($pesan)) {
			echo json_encode(['status' => false, 'message' => 'Pesan jadwal tidak boleh kosong.']);
			return;
		}

		$this->load->helper('wa');
		$res = send_wa($target_nohp, $pesan, null, 'Jadwal Mengajar Guru');

		$is_success = ($res && isset($res['status']) && ($res['status'] === true || $res['status'] === 'true'));
		$detail = $res['detail'] ?? ($res['message'] ?? ($res['reason'] ?? ''));

		if ($is_success) {
			echo json_encode([
				'status' => true,
				'message' => "Jadwal mengajar berhasil dikirim ke WhatsApp {$target_nohp}!",
				'detail' => $detail
			]);
		} else {
			echo json_encode([
				'status' => false,
				'message' => "Gagal mengirim pesan WhatsApp: {$detail}",
				'detail' => $detail
			]);
		}
	}

	/**
	 * Mengambil antrean guru untuk pengiriman broadcast jadwal mengajar massal
	 */
	public function get_broadcast_queue()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}

		$this->load->model('Guru_model');
		$guru_list = $this->Guru_model->get_all_guru(true)->result();

		$queue = [];
		$total_ready = 0;
		$total_no_nohp = 0;
		$total_no_jadwal = 0;

		foreach ($guru_list as $g) {
			$raw_nohp = trim($g->guru_nohp ?? '');
			$has_nohp = !empty($raw_nohp) && strlen(preg_replace('/[^0-9]/', '', $raw_nohp)) >= 8;
			
			$jadwals = $this->Guru_model->get_jadwal_guru($g->guru_id);
			$jadwal_count = count($jadwals);

			$status = 'ready';
			if (!$has_nohp && $jadwal_count == 0) {
				$status = 'not_ready';
				$total_no_nohp++;
				$total_no_jadwal++;
			} elseif (!$has_nohp) {
				$status = 'no_nohp';
				$total_no_nohp++;
			} elseif ($jadwal_count == 0) {
				$status = 'no_jadwal';
				$total_no_jadwal++;
			} else {
				$total_ready++;
			}

			$queue[] = [
				'guru_id' => $g->guru_id,
				'guru_nama' => $g->guru_namalengkap,
				'guru_nip' => $g->guru_nip,
				'guru_mapel' => $g->guru_mapel,
				'guru_nohp' => $g->guru_nohp ?? '',
				'jadwal_count' => $jadwal_count,
				'status' => $status
			];
		}

		echo json_encode([
			'status' => true,
			'total_guru' => count($guru_list),
			'total_ready' => $total_ready,
			'total_no_nohp' => $total_no_nohp,
			'total_no_jadwal' => $total_no_jadwal,
			'queue' => $queue
		]);
	}
}