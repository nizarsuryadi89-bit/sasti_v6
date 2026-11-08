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

	public function aksi_tambah() {
		if ($this->session->userdata('level') !== 'administrator') {
			$this->session->set_flashdata('error', 'Akses ditolak.');
			redirect('guru');
			return;
		}

		if ($this->input->method() === 'post') {
			$data = [
				'guru_nip' => $this->input->post('guru_nip'),
				'guru_namalengkap' => $this->input->post('guru_namalengkap'),
				'guru_jk' => $this->input->post('guru_jk'),
				'guru_mapel' => $this->input->post('guru_mapel'),
				'guru_password' => md5('123456'), // Default password
				'foto' => 'default.png',
				'kepegawaian_id' => 1 // Default status
			];

			$this->load->model('Guru_model');
			if ($this->Guru_model->insert_guru($data)) {
				$this->session->set_flashdata('success', 'Data GTK berhasil ditambahkan.');
			} else {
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
			$guru_id = $this->input->post('guru_id');
			$nip = trim($this->input->post('guru_nip'));
			$nama = trim($this->input->post('guru_namalengkap'));
			$mapel = trim($this->input->post('guru_mapel'));
			$status = $this->input->post('status') !== null ? (int)$this->input->post('status') : 1;

			if (empty($guru_id) || empty($nama)) {
				$this->session->set_flashdata('error', 'Nama Lengkap wajib diisi.');
				redirect('guru');
				return;
			}

			$this->load->model('Guru_model');
			$guru = $this->Guru_model->get_guru_by_id($guru_id);
			if (!$guru) {
				$this->session->set_flashdata('error', 'Data guru tidak ditemukan.');
				redirect('guru');
				return;
			}

			$old_nip = $guru->guru_nip;

			// Jika NIP diubah, lakukan validasi keunikan
			if ($nip !== $old_nip) {
				if (!empty($nip)) {
					$cek_nip = $this->Guru_model->get_guru_by_nip($nip);
					if ($cek_nip) {
						$this->session->set_flashdata('error', 'NIP baru sudah digunakan oleh guru lain.');
						redirect('guru');
						return;
					}
					
					// Cek juga keunikan di tabel users
					$this->load->model('User_model');
					$cek_user = $this->User_model->get_user_by_username($nip);
					if ($cek_user && $cek_user->username !== $old_nip) {
						$this->session->set_flashdata('error', 'NIP baru sudah digunakan sebagai username akun lain.');
						redirect('guru');
						return;
					}
				}
			}

			$data_update = [
				'guru_nip' => $nip,
				'guru_namalengkap' => $nama,
				'guru_mapel' => $mapel,
				'guru_jk' => $this->input->post('guru_jk'),
				'status' => $status
			];

			$this->db->trans_start();

			// 1. Update tbl_guru
			$this->Guru_model->update_guru($guru_id, $data_update);

			// 2. Jika NIP (username) berubah, update tabel users dan tbl_role_akses
			if (!empty($old_nip) && $nip !== $old_nip) {
				// Update username di tabel users
				$this->db->where('username', $old_nip);
				$this->db->update('users', ['username' => $nip]);

				// Update username di tabel tbl_role_akses
				$this->db->where('username', $old_nip);
				$this->db->update('tbl_role_akses', ['username' => $nip]);
			}

			// 3. Jika guru diset pensiun (status = 0), nonaktifkan akun loginnya secara otomatis
			if ($status === 0) {
				$this->db->where('username', !empty($nip) ? $nip : $old_nip);
				$this->db->update('users', ['aktif' => 0]);
			}

			$this->db->trans_complete();

			if ($this->db->trans_status() === TRUE) {
				$this->session->set_flashdata('success', 'Data GTK berhasil diperbarui.');
			} else {
				$this->session->set_flashdata('error', 'Gagal memperbarui data GTK.');
			}
		}
		redirect('guru');
	}
}