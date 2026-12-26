<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rombel extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
    }

    public function index()
    {
        $this->load->model('Guru_model');
        $tanggal = $this->input->get('tanggal') ?? '2025';
        $rombel_list = $this->Guru_model->rombel_walikelas()->result();
        
        $assigned_walikelas_ids = [];
        foreach ($rombel_list as $r) {
            if (!empty($r->walikelas_id)) {
                $assigned_walikelas_ids[] = $r->walikelas_id;
            }
        }

        $data = array(
            'rombel' => $rombel_list,
            'guru_list' => $this->Guru_model->guru_list()->result(),
            'tahunajaran_list' => $this->db->order_by('tahun_id', 'desc')->get('tbl_tahunajaran')->result(),
            'jumlah_rombel' => $this->Guru_model->jumlah_rombel(),
            'jumlah_siswa' => $this->Guru_model->jumlah_siswa(),
            'jumlah_guru' => $this->Guru_model->jumlah_guru(),
            'assigned_walikelas_ids' => $assigned_walikelas_ids,
        );

        $this->load->view('head', $data);
        $this->load->view('rombel', $data);
        $this->load->view('footer', $data);
    }


    public function rekap_pelanggaran($rombel_id)
    {
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $active_tahun = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $default_tahun = $active_tahun ? $active_tahun->tahun_ajaran : date('Y');
        $tanggal = $this->input->get('tanggal') ?? $default_tahun;

        $semester_aktif = get_semester_aktif($this);
        $get_semester = trim((string) $this->input->get('semester'));
        if ($get_semester === 'all') {
            $semester_filter = 'all';
        } elseif ($get_semester !== '') {
            $semester_filter = normalize_semester_name($get_semester, $semester_aktif);
        } else {
            $semester_filter = $semester_aktif;
        }
        
        $list_tahun = $this->db->get('tbl_tahunajaran')->result();

        $data = array(
            'rekap' => $this->Pelanggaran_model->get_rekap_pelanggaran_by_kelas($rombel_id, $tanggal, $semester_filter)->result(),
            'rombel_id' => $rombel_id,
            'kelas' => $rombel_id,
            'semester_filter' => $semester_filter,
            'semester_aktif' => $semester_aktif,
            'active_tahun' => $active_tahun ? $active_tahun->tahun_ajaran : 'Semua Tahun',
            'list_tahun' => $list_tahun,
            'tanggal' => $tanggal,
        );

        $this->load->view('head', $data);
        $this->load->view('rekap_pelanggaran', $data);
        $this->load->view('footer', $data);
    }



    public function rekap_reward($rombel_id)
    {
        $this->load->model('Pelanggaran_model');
        $tanggal = $this->input->get('tanggal') ?? '2025';
        $data = array(
            'reward' => $this->Pelanggaran_model->get_reward_by_rombel($rombel_id, $tanggal)->result(),
            'rombel_id' => $rombel_id,
        );
        $this->load->view('head', $data);
        $this->load->view('rekap_reward', $data);
        $this->load->view('footer', $data);
    }

    public function get_portofolio($rombel_id)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $active_tahun = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $tanggal = $active_tahun ? $active_tahun->tahun_ajaran : date('Y');

        // Parse date for filtering
        $year_start = null;
        $year_end = null;
        if ($tanggal) {
            $parts = explode('-', str_replace(' ', '', $tanggal));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tanggal));
            }
            if (count($parts) >= 2) {
                $year_start = $parts[0] . '-07-01';
                $year_end = $parts[1] . '-06-30';
            }
        }

        // Helper function for applying date filter
        $apply_date_filter = function($db, $field) use ($tanggal, $year_start, $year_end) {
            if ($year_start && $year_end) {
                $db->where($field . ' >=', $year_start);
                $db->where($field . ' <=', $year_end);
            } else {
                $db->like($field, $tanggal, 'after');
            }
        };

        // 1. Kesiangan (Semester Aktif — reset 0 di semester baru, history tetap utuh)
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $rombel_sem_aktif = get_semester_aktif($this);
        $rombel_has_sem = $this->Pelanggaran_model->has_semester_column();

        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id', 'left');
        $this->db->where('a.rombel_id', $rombel_id);
        if ($rombel_has_sem) {
            $this->db->where('b.semester', $rombel_sem_aktif);
        }
        $this->db->group_start();
        $this->db->like('c.pelanggaran_nama', 'kesiangan');
        $this->db->or_like('c.pelanggaran_nama', 'terlambat');
        $this->db->group_end();
        $apply_date_filter($this->db, 'b.pelanggaran_tgl');
        $kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa b');

        // 2. Semua Pelanggaran (Kecuali Kesiangan - Semester Aktif)
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id', 'left');
        $this->db->where('a.rombel_id', $rombel_id);
        if ($rombel_has_sem) {
            $this->db->where('b.semester', $rombel_sem_aktif);
        }
        $this->db->group_start();
        $this->db->not_like('c.pelanggaran_nama', 'kesiangan');
        $this->db->not_like('c.pelanggaran_nama', 'terlambat');
        $this->db->group_end();
        $apply_date_filter($this->db, 'b.pelanggaran_tgl');
        $pelanggaran = $this->db->count_all_results('tbl_pelanggaran_siswa b');

        // 3. Prestasi (Reward)
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->where('a.rombel_id', $rombel_id);
        $apply_date_filter($this->db, 'b.reward_tgl');
        $prestasi = $this->db->count_all_results('tbl_reward_siswa b');

        // 4. Siswa Aktif
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $siswa = $this->db->count_all_results('tbl_siswa');
        
        $rombel_info = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        $nama_rombel = $rombel_info ? $rombel_info->rombel_nama : '';

        echo json_encode([
            'success' => true,
            'data' => [
                'nama_rombel' => $nama_rombel,
                'kesiangan' => $kesiangan,
                'pelanggaran' => $pelanggaran,
                'prestasi' => $prestasi,
                'siswa' => $siswa,
                'tahun' => $tanggal
            ]
        ]);
        exit;
    }

    function aksi_tambah()
    {
        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('rombel_nama', 'Nama Rombel', 'required|trim');
        $this->form_validation->set_rules('walikelas_id', 'Wali Kelas', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke halaman rombel
            $this->session->set_flashdata('error', validation_errors());
            redirect('rombel');
        } else {
            // Ambil data dari form
            $rombel_nama = $this->input->post('rombel_nama');
            $walikelas_id = $this->input->post('walikelas_id');

            // Ambil tahun ajaran aktif
            $tahun_ajaran_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
            if (!$tahun_ajaran_aktif) {
                $this->session->set_flashdata('error', 'Tidak ada tahun ajaran aktif!');
                redirect('rombel');
            }

            // Cek apakah nama rombel sudah ada di tahun ajaran yang sama
            $existing_rombel = $this->db->get_where('tbl_rombel', [
                'rombel_nama' => $rombel_nama,
                'tahun_id' => $tahun_ajaran_aktif->tahun_id
            ])->row();
            if ($existing_rombel) {
                $this->session->set_flashdata('error', 'Nama rombel sudah ada di tahun ajaran ini!');
                redirect('rombel');
            }

            // Cek apakah guru sudah menjadi wali kelas di rombel lain pada tahun ajaran yang sama
            $existing_walikelas = $this->db->get_where('tbl_rombel', [
                'walikelas_id' => $walikelas_id,
                'tahun_id' => $tahun_ajaran_aktif->tahun_id
            ])->row();
            if ($existing_walikelas) {
                $this->session->set_flashdata('error', 'Guru ini sudah menjadi wali kelas di rombel lain pada tahun ajaran ini!');
                redirect('rombel');
            }

            // Data untuk insert
            $data = array(
                'rombel_nama' => $rombel_nama,
                'walikelas_id' => $walikelas_id,
                'tahun_id' => $tahun_ajaran_aktif->tahun_id,
                'created_at' => date('Y-m-d H:i:s')
            );

            // Insert ke database
            $result = $this->db->insert('tbl_rombel', $data);

            if ($result) {
                $this->session->set_flashdata('success', 'Rombel berhasil ditambahkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan rombel!');
            }

            redirect('rombel');
        }
    }

    /**
     * Aksi untuk edit guru BK
     */
    function aksi_edit_guru_bk()
    {
        // Hanya administrator yang bisa edit
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk melakukan aksi ini!');
            redirect('rombel');
        }

        $rombel_id = $this->input->post('rombel_id');
        $guru_bk_id = $this->input->post('guru_bk_id');

        // Log untuk debugging
        log_message('info', 'Edit Guru BK - Rombel ID: ' . $rombel_id . ', Guru BK ID: ' . $guru_bk_id);

        // Validasi manual
        if (empty($rombel_id) || !is_numeric($rombel_id)) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Rombel ID tidak valid!'
                ]);
                exit;
            }
            $this->session->set_flashdata('error', 'Rombel ID tidak valid!');
            redirect('rombel');
        }

        // Validasi guru_bk_id - bisa berupa angka atau '0' untuk hapus
        // Perlu diizinkan value '0' untuk menghapus guru BK
        if (($guru_bk_id === '' || $guru_bk_id === null) && $guru_bk_id !== '0') {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Guru BK harus dipilih!'
                ]);
                exit;
            }
            $this->session->set_flashdata('error', 'Guru BK harus dipilih!');
            redirect('rombel');
        }

        // Jika guru_bk_id adalah '0' atau 0, set ke 0 untuk menghapus (akan diubah jadi NULL di model)
        // Jika bukan '0', pastikan itu adalah angka valid
        if ($guru_bk_id != '0' && $guru_bk_id != 0 && !is_numeric($guru_bk_id)) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Guru BK ID tidak valid!'
                ]);
                exit;
            }
            $this->session->set_flashdata('error', 'Guru BK ID tidak valid!');
            redirect('rombel');
        }

        // Convert ke integer jika bukan '0'
        if ($guru_bk_id != '0' && $guru_bk_id != 0) {
            $guru_bk_id = (int) $guru_bk_id;
        } else {
            $guru_bk_id = 0; // Untuk hapus
        }

        // Cek apakah rombel ada
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Rombel tidak ditemukan!'
                ]);
                exit;
            }
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('rombel');
        }

        // Update guru BK untuk semua siswa di rombel
        $this->load->model('Guru_model');
        $result = $this->Guru_model->update_guru_bk_rombel($rombel_id, $guru_bk_id);

        // Cek apakah request via AJAX
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Guru BK berhasil diupdate untuk semua siswa di rombel ini!'
                ]);
            } else {
                // Cek apakah kolom gurubp_id ada
                $columns = $this->db->list_fields('tbl_siswa');
                $errorMsg = 'Gagal mengupdate guru BK!';
                if (!in_array('gurubp_id', $columns)) {
                    $errorMsg = 'Kolom gurubp_id tidak ditemukan di tabel siswa. Silakan hubungi administrator!';
                }

                echo json_encode([
                    'success' => false,
                    'message' => $errorMsg
                ]);
            }
            exit;
        } else {
            // Request biasa (non-AJAX)
            if ($result) {
                $this->session->set_flashdata('success', 'Guru BK berhasil diupdate untuk semua siswa di rombel ini!');
            } else {
                // Cek apakah kolom gurubp_id ada
                $columns = $this->db->list_fields('tbl_siswa');
                if (!in_array('gurubp_id', $columns)) {
                    $this->session->set_flashdata('error', 'Kolom gurubp_id tidak ditemukan di tabel siswa. Silakan hubungi administrator!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate guru BK! Silakan cek log untuk detail error.');
                }
            }
            redirect('rombel');
        }
    }

    /**
     * Aksi untuk Kenaikan Tingkat (Migrasi Siswa ke Rombel Baru di Tahun Ajaran Tujuan)
     */
    function aksi_kenaikan_tingkat()
    {
        // Hanya administrator yang bisa akses
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk melakukan aksi ini!');
            redirect('rombel');
        }

        $rombel_id = $this->input->post('rombel_id');
        $rombel_nama_baru = $this->input->post('rombel_nama');
        $walikelas_id_baru = $this->input->post('walikelas_id');
        $guru_bk_id_baru = $this->input->post('guru_bk_id');
        $tahun_id_baru = $this->input->post('tahun_id');

        // Validasi Input
        if (empty($rombel_id) || empty($rombel_nama_baru) || empty($walikelas_id_baru) || empty($tahun_id_baru)) {
            $this->session->set_flashdata('error', 'Data tidak lengkap! Pastikan Tahun Ajaran Tujuan telah dipilih.');
            redirect('rombel');
        }

        // Cek apakah rombel sumber ada
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel asal tidak ditemukan!');
            redirect('rombel');
        }

        // Cek apakah tahun tujuan ada
        $tahun_tujuan = $this->db->get_where('tbl_tahunajaran', ['tahun_id' => $tahun_id_baru])->row();
        if (!$tahun_tujuan) {
            $this->session->set_flashdata('error', 'Tahun ajaran tujuan tidak ditemukan!');
            redirect('rombel');
        }

        // Cek apakah nama rombel baru sudah digunakan di tahun ajaran tujuan
        $existing_rombel = $this->db->get_where('tbl_rombel', [
            'rombel_nama' => $rombel_nama_baru,
            'tahun_id' => $tahun_id_baru
        ])->row();

        if ($existing_rombel) {
            $this->session->set_flashdata('error', 'Nama rombel ' . $rombel_nama_baru . ' sudah ada di tahun ajaran ' . $tahun_tujuan->tahun_ajaran . '! Silakan gunakan nama lain.');
            redirect('rombel');
        }

        // Start Transaction
        $this->db->trans_start();

        // 1. Buat Rombel Baru di Tahun Ajaran Tujuan
        $data_rombel_baru = [
            'rombel_nama' => $rombel_nama_baru,
            'walikelas_id' => $walikelas_id_baru,
            'tahun_id' => $tahun_id_baru,
            'gurubp_id' => ($guru_bk_id_baru == '0' || $guru_bk_id_baru == 0) ? 0 : (int) $guru_bk_id_baru,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('tbl_rombel', $data_rombel_baru);
        $new_rombel_id = $this->db->insert_id();

        // 1.5 Simpan Riwayat Kelas Siswa Sebelum Dipindah
        $siswa_lama = $this->db->get_where('tbl_siswa', ['rombel_id' => $rombel_id, 'status' => '1'])->result();
        if (!empty($siswa_lama)) {
            $values = [];
            foreach ($siswa_lama as $s) {
                $nim_safe = $this->db->escape($s->nim);
                $rombel_id_safe = $this->db->escape($rombel_id);
                $tahun_id_safe = $this->db->escape($rombel->tahun_id);
                $values[] = "($nim_safe, $rombel_id_safe, $tahun_id_safe)";
            }
            if (!empty($values)) {
                $sql = "INSERT IGNORE INTO tbl_riwayat_kelas (nim, rombel_id, tahun_id) VALUES " . implode(',', $values);
                $this->db->query($sql);
            }
        }

        // 2. Pindahkan Siswa Aktif ke Rombel Baru
        $guru_bk_id_val = ($guru_bk_id_baru == '0' || $guru_bk_id_baru == 0) ? NULL : $guru_bk_id_baru;

        $update_siswa = ['rombel_id' => $new_rombel_id];
        
        // Update kolom gurubp_id jika ada
        if ($this->db->field_exists('gurubp_id', 'tbl_siswa')) {
            $update_siswa['gurubp_id'] = $guru_bk_id_val;
        }

        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1'); // Hanya pindahkan siswa yang masih berstatus aktif
        $this->db->update('tbl_siswa', $update_siswa);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memproses kenaikan tingkat!');
        } else {
            $this->session->set_flashdata('success', 'Kenaikan tingkat berhasil! Rombel baru telah dibuat di ' . $tahun_tujuan->tahun_ajaran . ' dan siswa telah dipindahkan.');
        }

        redirect('rombel');
    }

    /**
     * Aksi untuk Edit Rombel (Nama, Wali Kelas, dan Guru BK)
     */
    function aksi_edit()
    {
        // Hanya administrator yang bisa edit
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk melakukan aksi ini!');
            redirect('rombel');
        }

        $rombel_id = $this->input->post('rombel_id');
        $rombel_nama = $this->input->post('rombel_nama');
        $walikelas_id = $this->input->post('walikelas_id');
        $guru_bk_id = $this->input->post('guru_bk_id');

        if (empty($rombel_id) || empty($rombel_nama) || empty($walikelas_id)) {
            $this->session->set_flashdata('error', 'Data tidak lengkap!');
            redirect('rombel');
        }

        // Cek apakah rombel ada
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('rombel');
        }

        // Cek apakah nama rombel baru sudah digunakan di tahun ajaran yang sama oleh rombel lain
        $existing_rombel = $this->db->get_where('tbl_rombel', [
            'rombel_nama' => $rombel_nama,
            'tahun_id' => $rombel->tahun_id,
            'rombel_id !=' => $rombel_id
        ])->row();

        if ($existing_rombel) {
            $this->session->set_flashdata('error', 'Nama rombel sudah digunakan rombel lain di tahun ajaran ini!');
            redirect('rombel');
        }

        // Start Transaction
        $this->db->trans_start();

        // 1. Update Rombel (Nama & Walikelas & Guru BK)
        $data_update = [
            'rombel_nama' => $rombel_nama,
            'walikelas_id' => $walikelas_id,
            'gurubp_id' => ($guru_bk_id == '0' || $guru_bk_id == 0 || $guru_bk_id === '') ? 0 : (int) $guru_bk_id
        ];
        $this->db->where('rombel_id', $rombel_id);
        $this->db->update('tbl_rombel', $data_update);

        // 2. Update Guru BK untuk semua siswa di rombel ini
        $guru_bk_id_val = ($guru_bk_id == '0' || $guru_bk_id == 0 || $guru_bk_id === '') ? NULL : (int) $guru_bk_id;

        if ($this->db->field_exists('gurubp_id', 'tbl_siswa')) {
            $this->db->where('rombel_id', $rombel_id);
            $this->db->update('tbl_siswa', ['gurubp_id' => $guru_bk_id_val]);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memperbarui rombel!');
        } else {
            $this->session->set_flashdata('success', 'Rombel berhasil diperbarui!');
        }

        redirect('rombel');
    }

    /**
     * Halaman Manajemen Anggota Rombel (Distribusi Siswa)
     */
    public function anggota($rombel_id)
    {
        // Hanya administrator yang bisa akses
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini!');
            redirect('rombel');
        }

        if (empty($rombel_id)) {
            redirect('rombel');
        }

        // Ambil data rombel
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('rombel');
        }

        // Ambil daftar anggota saat ini + riwayat historis jika ini kelas lampau
        $rombel_id_safe = $this->db->escape($rombel_id);
        $sql_anggota = "
            SELECT s.* FROM tbl_siswa s WHERE s.rombel_id = $rombel_id_safe AND s.status = '1'
            UNION
            SELECT s.* FROM tbl_riwayat_kelas r 
            JOIN tbl_siswa s ON r.nim = s.nim 
            WHERE r.rombel_id = $rombel_id_safe 
            AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = $rombel_id_safe AND status = '1')
        ";
        $anggota = $this->db->query($sql_anggota)->result();

        // Ambil daftar SEMUA siswa aktif beserta nama rombelnya saat ini (untuk tabel pencarian)
        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_siswa.jenis_kelamin, tbl_siswa.rombel_id, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('tbl_siswa.status', '1');
        // Filter out siswa yang sudah ada di rombel ini
        $this->db->where("tbl_siswa.rombel_id != '$rombel_id' OR tbl_siswa.rombel_id IS NULL", NULL, FALSE);
        $semua_siswa = $this->db->get()->result();

        $data = array(
            'rombel' => $rombel,
            'anggota' => $anggota,
            'semua_siswa' => $semua_siswa
        );

        $this->load->view('head', $data);
        $this->load->view('rombel_anggota', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Aksi tambah anggota secara massal via checkbox
     */
    public function tambah_anggota_massal()
    {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('rombel');
        }

        $rombel_id = $this->input->post('rombel_id');
        $nim_list = $this->input->post('nim'); // array of NIMs

        if (empty($rombel_id)) {
            $this->session->set_flashdata('error', 'Rombel tidak valid!');
            redirect('rombel');
        }

        if (!empty($nim_list) && is_array($nim_list)) {
            $this->db->trans_start();
            
            // Coba ambil gurubp_id dari salah satu anggota lama di rombel ini agar seragam (opsional)
            $existing_member = $this->db->get_where('tbl_siswa', ['rombel_id' => $rombel_id, 'status' => '1'])->row();
            $gurubp_id = $existing_member && isset($existing_member->gurubp_id) ? $existing_member->gurubp_id : NULL;

            $update_data = ['rombel_id' => $rombel_id];
            if ($this->db->field_exists('gurubp_id', 'tbl_siswa') && $gurubp_id !== NULL) {
                $update_data['gurubp_id'] = $gurubp_id;
            }

            $this->db->where_in('nim', $nim_list);
            $this->db->update('tbl_siswa', $update_data);
            
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat memindahkan siswa.');
            } else {
                $count = count($nim_list);
                $this->session->set_flashdata('success', "$count Siswa berhasil ditambahkan ke rombel!");
            }
        } else {
            $this->session->set_flashdata('error', 'Tidak ada siswa yang dipilih.');
        }

        redirect('rombel/anggota/' . $rombel_id);
    }

    /**
     * Aksi mengeluarkan satu siswa dari rombel
     */
    public function keluarkan_anggota($nim, $rombel_id)
    {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('rombel');
        }

        if (!empty($nim)) {
            // Set rombel_id ke 0 atau NULL (disini diset 0 untuk konsistensi jika kolom int)
            // Cek apakah rombel_id membolehkan NULL, jika tidak gunakan 0
            $update_data = ['rombel_id' => 0]; 
            
            if ($this->db->field_exists('gurubp_id', 'tbl_siswa')) {
                $update_data['gurubp_id'] = NULL;
            }

            $this->db->where('nim', $nim);
            $this->db->update('tbl_siswa', $update_data);
            
            $this->session->set_flashdata('success', 'Siswa berhasil dikeluarkan dari kelas.');
        }

        redirect('rombel/anggota/' . $rombel_id);
    }

    public function delete($id)
    {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('rombel');
        }

        if (!empty($id)) {
            // Unassign students from this rombel
            $this->db->where('rombel_id', $id);
            $update_data = ['rombel_id' => 0];
            if ($this->db->field_exists('gurubp_id', 'tbl_siswa')) {
                $update_data['gurubp_id'] = NULL;
            }
            $this->db->update('tbl_siswa', $update_data);
            
            // Delete the rombel
            $this->db->where('rombel_id', $id);
            $this->db->delete('tbl_rombel');

            $this->session->set_flashdata('success', 'Rombel berhasil dihapus.');
        }

        redirect('rombel');
    }

}