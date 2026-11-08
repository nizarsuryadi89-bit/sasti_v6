<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Output $output
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Form_validation $form_validation
 * @property CI_Pagination $pagination
 * @property CI_Upload $upload
 * @property CI_URI $uri
 * @property Pelanggaran_model $Pelanggaran_model
 * @property Guru_model $Guru_model
 * @property Siswa_model $Siswa_model
 * @property Sekolah_model $Sekolah_model
 */
class Siswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
    }

    public function edit($nim)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('siswa');
            return;
        }

        $this->load->model('Siswa_model');
        $this->load->model('Guru_model');

        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        
        if (!$siswa) {
            show_404();
            return;
        }

        // Object conversion if needed, but get_siswa_by_nim returns array
        // We need to convert it to object because the view expects $siswa->...
        $siswa_obj = (object) $siswa;

        $rombel = ($this->Guru_model->rombel_aktif())->result();

        $data = array(
            'siswa' => $siswa_obj,
            'rombel' => $rombel
        );

        $this->load->view('head', $data);
        $this->load->view('siswa_edit');
        $this->load->view('footer'); // If footer exists, assuming head loads layout
    }

    public function index()
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : '2025';

        // Get all students
        $all_siswa = ($this->Pelanggaran_model->get_all_siswa())->result();

        // Initialize counters
        $jumlah_x = 0;
        $jumlah_xi = 0;
        $jumlah_xii = 0;
        $jumlah_laki = 0;
        $jumlah_perempuan = 0;

        // Process each student
        foreach ($all_siswa as $siswa_item) {
            // Hanya hitung siswa aktif (status = '1')
            if (isset($siswa_item->status) && $siswa_item->status != '1') {
                continue;
            }

            // Count by gender
            if (strtolower($siswa_item->jenis_kelamin) == 'l') {
                $jumlah_laki++;
            } elseif (strtolower($siswa_item->jenis_kelamin) == 'p') {
                $jumlah_perempuan++;
            }

            // Count by grade from kelas
            if ($siswa_item->kelas == 'X') {
                $jumlah_x++;
            } elseif ($siswa_item->kelas == 'XI') {
                $jumlah_xi++;
            } elseif ($siswa_item->kelas == 'XII') {
                $jumlah_xii++;
            }
        }

        $data = array(
            'siswa' => $all_siswa,
            'jumlah_x' => $jumlah_x,
            'jumlah_xi' => $jumlah_xi,
            'jumlah_xii' => $jumlah_xii,
            'jumlah_laki' => $jumlah_laki,
            'jumlah_perempuan' => $jumlah_perempuan,
            'rombel' => ($this->Guru_model->rombel_aktif())->result()
        );

        $this->load->view('head', $data);
        $this->load->view('siswa', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Cetak Data Siswa dengan QR Code
     */
    public function print_data()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('siswa');
            return;
        }

        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $this->load->model('Sekolah_model');

        $kelas = $this->input->get('kelas', TRUE);   // e.g. 'x', 'xi', 'xii', 'X', 'XI', 'XII'
        $rombel = $this->input->get('rombel', TRUE); // e.g. 'X IPA 1' or rombel_id / rombel_nama

        $all_siswa = ($this->Pelanggaran_model->get_all_siswa())->result();
        
        $filtered_siswa = [];
        foreach ($all_siswa as $s) {
            // Filter Tingkat / Kelas (X, XI, XII)
            if (!empty($kelas) && strtolower($kelas) !== 'semua') {
                if (strtolower($s->kelas) !== strtolower($kelas)) {
                    continue;
                }
            }

            // Filter Rombel
            if (!empty($rombel) && strtolower($rombel) !== 'semua') {
                if (isset($s->rombel_id) && $s->rombel_id == $rombel) {
                    // Match by id
                } elseif (isset($s->rombel_nama) && strtolower($s->rombel_nama) == strtolower($rombel)) {
                    // Match by name
                } else {
                    continue;
                }
            }

            $filtered_siswa[] = $s;
        }

        $data['siswa'] = $filtered_siswa;
        $data['selected_kelas'] = $kelas;
        $data['selected_rombel'] = $rombel;
        
        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $data['sekolah'] = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();

        $this->load->view('print_data_siswa', $data);
    }

    public function cetak_pas_foto()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('siswa');
            return;
        }

        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $this->load->model('Sekolah_model');

        $kelas = $this->input->get('kelas', TRUE);
        $rombel = $this->input->get('rombel', TRUE);

        if ($kelas == "1") $kelas = "X";
        else if ($kelas == "2") $kelas = "XI";
        else if ($kelas == "3") $kelas = "XII";

        $all_siswa = ($this->Pelanggaran_model->get_all_siswa())->result();
        
        $filtered_siswa = [];
        foreach ($all_siswa as $s) {
            if (!empty($kelas) && strtolower($kelas) !== 'semua') {
                if (strtolower($s->kelas) !== strtolower($kelas)) {
                    continue;
                }
            }
            if (!empty($rombel) && strtolower($rombel) !== 'semua') {
                if (isset($s->rombel_id) && $s->rombel_id == $rombel) {
                } elseif (isset($s->rombel_nama) && strtolower($s->rombel_nama) == strtolower($rombel)) {
                } else {
                    continue;
                }
            }
            $filtered_siswa[] = $s;
        }

        $data['siswa'] = $filtered_siswa;
        
        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $data['sekolah'] = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();
        
        $data['rombel_nama'] = "Semua";
        if (!empty($rombel) && strtolower($rombel) !== 'semua') {
            foreach($filtered_siswa as $s) {
                if(isset($s->rombel_id) && $s->rombel_id == $rombel) {
                    $data['rombel_nama'] = $s->rombel_nama;
                    break;
                }
            }
        }
        
        $data['kelas_nama'] = empty($kelas) || strtolower($kelas) === 'semua' ? 'Semua Kelas' : 'Kelas ' . strtoupper($kelas);

        $this->load->view('cetak_pas_foto', $data);
    }

    /**
     * Download Semua QR Code Siswa (.zip)
     */
    public function download_all_qr()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('siswa');
            return;
        }

        $this->load->model('Pelanggaran_model');
        $this->load->library('zip');

        $kelas = $this->input->get('kelas', TRUE);
        $rombel = $this->input->get('rombel', TRUE);

        $all_siswa = ($this->Pelanggaran_model->get_all_siswa())->result();
        
        $filtered_siswa = [];
        foreach ($all_siswa as $s) {
            // Filter Tingkat / Kelas
            if (!empty($kelas) && strtolower($kelas) !== 'semua') {
                if (strtolower($s->kelas) !== strtolower($kelas)) {
                    continue;
                }
            }

            // Filter Rombel
            if (!empty($rombel) && strtolower($rombel) !== 'semua') {
                if (isset($s->rombel_id) && $s->rombel_id == $rombel) {
                    // Match by id
                } elseif (isset($s->rombel_nama) && strtolower($s->rombel_nama) == strtolower($rombel)) {
                    // Match by name
                } else {
                    continue;
                }
            }

            $filtered_siswa[] = $s;
        }

        if (empty($filtered_siswa)) {
            $this->session->set_flashdata('error', 'Tidak ada data siswa untuk diunduh QR Codenya.');
            echo "<script>alert('Tidak ada data siswa yang cocok dengan filter yang dipilih.'); window.close();</script>";
            return;
        }

        // Mulai menambahkan QR Code ke zip
        foreach ($filtered_siswa as $s) {
            if (empty($s->nim)) continue;
            
            $nim = $s->nim;
            // Generate QR Code URL (menggunakan API yang sama dengan fitur cetak)
            $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($nim) . "&margin=1";
            
            // Ambil gambar menggunakan file_get_contents
            // Supaya tidak gagal jika API memblokir request berturut-turut, kita gunakan stream context
            $context = stream_context_create([
                "http" => [
                    "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
                ]
            ]);
            $image_data = @file_get_contents($qr_url, false, $context);
            
            if ($image_data !== false) {
                // Tambahkan file ke dalam zip (misal: "12345.png")
                $filename = $nim . '.png';
                $this->zip->add_data($filename, $image_data);
            }
        }

        // Generate dan Force Download zip
        $zip_filename = 'QR_Code_Siswa_' . date('Ymd_His') . '.zip';
        if (!empty($rombel) && strtolower($rombel) !== 'semua') {
            $zip_filename = 'QR_Code_Rombel_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $rombel) . '_' . date('Ymd_His') . '.zip';
        } elseif (!empty($kelas) && strtolower($kelas) !== 'semua') {
            $zip_filename = 'QR_Code_Kelas_' . strtoupper($kelas) . '_' . date('Ymd_His') . '.zip';
        }

        $this->zip->download($zip_filename);
    }

    /**
     * Halaman update RFID siswa
     */
    public function update_rfid()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('siswa');
            return;
        }

        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');

        // Get all students
        $all_siswa = ($this->Pelanggaran_model->get_all_siswa())->result();
        $rombel = ($this->Guru_model->rombel_aktif())->result();

        $data = array(
            'siswa' => $all_siswa,
            'rombel' => $rombel
        );

        $this->load->view('head', $data);
        $this->load->view('siswa_update_rfid', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses update RFID siswa
     */
    public function proses_update_rfid()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('rfid', 'Kode RFID', 'required|max_length[50]|callback_check_rfid_unique');

        if ($this->form_validation->run() === FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => validation_errors(' ', ' ')
            ]));
            return;
        }

        $nim = $this->input->post('nim');
        $rfid = trim($this->input->post('rfid'));

        // Update RFID
        $this->db->where('nim', $nim);
        $result = $this->db->update('tbl_siswa', array('rfid' => $rfid));

        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Kode RFID berhasil diupdate!'
            ]));
        } else {
            $db_error = $this->db->error();
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal mengupdate RFID: ' . $db_error['message']
            ]));
        }
    }

    /**
     * Callback untuk validasi RFID unik
     */
    public function check_rfid_unique($rfid)
    {
        $nim = $this->input->post('nim');

        // Jika RFID kosong, skip validasi (boleh kosong)
        if (empty($rfid)) {
            return true;
        }

        // Cek apakah RFID sudah digunakan oleh siswa lain
        $this->db->where('rfid', $rfid);
        $this->db->where('nim !=', $nim);
        $this->db->where('status', '1');
        $query = $this->db->get('tbl_siswa');

        if ($query->num_rows() > 0) {
            $this->form_validation->set_message('check_rfid_unique', 'Kode RFID sudah digunakan oleh siswa lain');
            return false;
        }

        return true;
    }

    /**
     * Get data siswa by NIM untuk update RFID (AJAX)
     * Method terpisah untuk menghindari konflik dengan method get_siswa_by_nim yang sudah ada
     */
    public function get_siswa_rfid()
    {
        $keyword = $this->input->get('nim');

        if (empty($keyword)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Kata kunci pencarian tidak boleh kosong'
            ]));
            return;
        }

        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');

        // Search by NIM (Exact) or Nama (Like)
        $this->db->group_start();
        $this->db->where('tbl_siswa.nim', $keyword);
        $this->db->or_like('tbl_siswa.nama', $keyword);
        $this->db->group_end();

        $this->db->where('tbl_siswa.status', '1');
        $query = $this->db->get();
        $num_rows = $query->num_rows();

        if ($num_rows === 1) {
            $siswa = $query->row();
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'siswa' => array(
                    'nim' => $siswa->nim,
                    'nama' => $siswa->nama,
                    'rombel_nama' => isset($siswa->rombel_nama) ? $siswa->rombel_nama : '-',
                    'rfid' => isset($siswa->rfid) ? $siswa->rfid : '',
                    'face_registered' => !empty($siswa->face_descriptor)
                )
            ]));
        } elseif ($num_rows > 1) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => "Ditemukan $num_rows siswa dengan kata kunci tersebut. Harap gunakan Nama yang lebih spesifik atau NIM."
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            ]));
        }
    }

    public function kartu_siswa()
    {
        $this->load->model('Pelanggaran_model');
        $this->load->library('pagination');

        // Ambil parameter pencarian dan filter
        $search = $this->input->get('search');
        $rombel_filter = $this->input->get('rombel');
        $per_page = $this->input->get('per_page');

        // Simpan preferensi di session
        if ($search !== null) {
            $this->session->set_userdata('kartu_search', $search);
        } else {
            $search = $this->session->userdata('kartu_search');
        }

        if ($rombel_filter !== null) {
            $this->session->set_userdata('kartu_rombel', $rombel_filter);
        } else {
            $rombel_filter = $this->session->userdata('kartu_rombel');
        }

        if ($per_page !== null) {
            $this->session->set_userdata('kartu_per_page', $per_page);
        } else {
            $per_page = $this->session->userdata('kartu_per_page') ?: 12;
        }

        // Konfigurasi pagination dengan parameter pencarian
        $config['base_url'] = site_url('siswa/kartu_siswa');
        $config['per_page'] = $per_page; // Jumlah kartu per halaman
        $config['uri_segment'] = 3;

        // Tambahkan parameter pencarian ke URL pagination
        $params = array();
        if ($search) {
            $params[] = 'search=' . urlencode($search);
        }
        if ($rombel_filter) {
            $params[] = 'rombel=' . urlencode($rombel_filter);
        }
        if ($per_page) {
            $params[] = 'per_page=' . urlencode($per_page);
        }

        if (!empty($params)) {
            $config['suffix'] = '?' . implode('&', $params);
        }

        // Hitung total rows berdasarkan filter
        $config['total_rows'] = $this->Pelanggaran_model->count_all_siswa_filtered($search, $rombel_filter);

        // Styling pagination
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center mb-0">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');

        // Text untuk pagination
        $config['first_link'] = 'Pertama';
        $config['last_link'] = 'Terakhir';
        $config['next_link'] = 'Selanjutnya';
        $config['prev_link'] = 'Sebelumnya';

        $this->pagination->initialize($config);

        // Ambil data siswa dengan pagination dan filter
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['siswa'] = $this->Pelanggaran_model->get_all_siswa_paginated_filtered($config['per_page'], $page, $search, $rombel_filter)->result();
        $data['pagination'] = $this->pagination->create_links();
        $data['total_rows'] = $config['total_rows'];
        $data['per_page'] = $config['per_page'];
        $data['current_page'] = $page;
        $data['search'] = $search;
        $data['rombel_filter'] = $rombel_filter;

        // Load rombel data untuk dropdown
        $this->load->model('Guru_model');
        $data['rombel'] = $this->Guru_model->rombel_aktif()->result();

        $this->load->view('head', $data);
        $this->load->view('kartu_siswa', $data);
        $this->load->view('footer', $data);
    }

    public function cetak_kartu($nim = null)
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Sekolah_model');

        // Get school data
        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $sekolah_data = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();

        if ($nim) {
            // Cetak kartu individual
            $siswa_data = $this->Pelanggaran_model->get_siswa($nim)->row();
            if (!$siswa_data) {
                show_404();
            }

            log_activity('CETAK_KARTU', 'Mencetak kartu siswa untuk ' . $siswa_data->nama . ' (NIM: ' . $nim . ')');

            $data = array(
                'siswa' => array($siswa_data), // Wrap in array for foreach loop
                'sekolah' => $sekolah_data
            );
        } else {
            // Cetak kartu berdasarkan filter
            $rombel_filter = $this->input->get('rombel');
            $search = $this->input->get('search');

            // Ambil semua data siswa
            $all_siswa = $this->Pelanggaran_model->get_all_siswa()->result();

            // Filter data berdasarkan parameter
            $filtered_siswa = array();
            foreach ($all_siswa as $siswa) {
                $include = true;

                // Filter berdasarkan rombel
                if ($rombel_filter && $siswa->rombel_id != $rombel_filter) {
                    $include = false;
                }

                // Filter berdasarkan pencarian
                if ($search && $include) {
                    $search_lower = strtolower($search);
                    $nama_lower = strtolower($siswa->nama);
                    $nim = $siswa->nim;

                    if (strpos($nama_lower, $search_lower) === false && strpos($nim, $search) === false) {
                        $include = false;
                    }
                }

                if ($include) {
                    $filtered_siswa[] = $siswa;
                }
            }

            // Jika tidak ada filter, tampilkan semua siswa
            if (empty($rombel_filter) && empty($search)) {
                $filtered_siswa = $all_siswa;
            }

            // Validasi jika tidak ada siswa yang ditemukan
            if (empty($filtered_siswa)) {
                $data = array(
                    'siswa' => array(),
                    'sekolah' => $sekolah_data
                );
            } else {
                $data = array(
                    'siswa' => $filtered_siswa,
                    'sekolah' => $sekolah_data
                );
            }
        }



        $this->load->view('cetak_kartu', $data);
    }

    public function cetak_raport()
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : '2025';
        $data = array(
            'siswa' => ($this->Pelanggaran_model->get_all_siswa())->result(),
            'rombel' => ($this->Guru_model->rombel_aktif())->result(),
        );

        $this->load->view('head', $data);
        $this->load->view('laporan_siswa', $data);
        $this->load->view('footer', $data);
    }


    public function modal_point()
    {
        $this->load->model('Siswa_model');
        $this->load->model('Pelanggaran_model');
        $nim = $this->input->get('nim');
        $data['point'] = ($this->Siswa_model->get_point($nim))->result();
        $data['reward'] = ($this->Pelanggaran_model->get_reward_siswa($nim))->result();
        $this->load->view('modal/modal_point', $data);
    }

    public function modal_view()
    {
        $this->load->model('Siswa_model');
        $nim = $this->input->get('nim');
        $data['siswa'] = ($this->Siswa_model->get_siswa($nim))->row_array();
        $this->load->view('modal/modal_view', $data);
    }

    public function modal_update()
    {
        $this->load->model('Siswa_model');
        $nim = $this->input->get('nim');
        $data['siswa'] = ($this->Siswa_model->get_siswa($nim))->row_array();
        $this->load->view('modal/modal_update', $data);
    }

    public function detail($siswa)
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        $is_bk = $this->session->userdata('is_bk');

        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : '';

        // Ambil data siswa terlebih dahulu
        $siswa_data = ($this->Pelanggaran_model->get_siswa($siswa))->row_array();

        // Pastikan $siswa_data tidak kosong
        if (!$siswa_data) {
            show_error("Data siswa tidak ditemukan.");
        }

        // --- ACCESS CONTROL ---
        $allowed = false;
        $is_my_walikelas = false;
        if ($level == 'administrator') {
            $allowed = true;
        } elseif ($level == 'guru') {
            // Semua guru diizinkan mengakses halaman detail/raport siswa
            $allowed = true;
            
            // Tetap cek apakah guru ini wali kelasnya (untuk fitur-fitur spesifik wali kelas)
            $current_guru = $this->Guru_model->get_guru_by_nip($username);
            if ($current_guru) {
                $my_id = $current_guru['guru_id'];
                if ($my_id == $siswa_data['walikelas_id']) {
                    $is_my_walikelas = true;
                }
            }
        } elseif ($level == 'siswa' && $username == $siswa) {
            // Siswa boleh melihat raportnya sendiri
            $allowed = true;
        }

        if (!$allowed) {
            // Jika tidak diizinkan, tampilkan pesan error yang informatif
            $this->load->view('head');
            echo "<div class='container mt-5 pt-5'><div class='alert alert-danger'>
                    <h4 class='alert-heading'><i class='bi bi-exclamation-octagon me-2'></i>Akses Dibatasi</h4>
                    <p>Mohon maaf, Anda tidak memiliki otoritas untuk melihat atau mencetak raport siswa ini.</p>
                    <hr>
                    <p class='mb-0'>Hanya <strong>Administrator</strong>, <strong>Guru BK</strong>, atau <strong>Wali Kelas</strong> yang bersangkutan yang dapat mengakses halaman ini.</p>
                  </div>
                  <button onclick='history.back()' class='btn btn-secondary'><i class='bi bi-arrow-left me-2'></i>Kembali</button>
                  </div>";
            $this->load->view('footer');
            return; // Hentikan eksekusi
        }
        // ----------------------

        // Ambil data wali kelas berdasarkan walikelas_id
        $walikelas = ($this->Pelanggaran_model->get_guru($siswa_data['walikelas_id']))->row_array();
        $bp = (isset($siswa_data['gurubp_id'])) ? ($this->Pelanggaran_model->get_guru($siswa_data['gurubp_id']))->row_array() : null;

        // Ambil riwayat Jurnal Wali Kelas untuk siswa ini
        $this->db->select('tbl_jurnal_walikelas.*, tbl_guru.guru_namalengkap as penulis');
        $this->db->from('tbl_jurnal_walikelas');
        $this->db->join('tbl_guru', 'tbl_jurnal_walikelas.guru_id = tbl_guru.guru_id', 'left');
        $this->db->where('tbl_jurnal_walikelas.nim', $siswa);
        $this->db->order_by('tbl_jurnal_walikelas.tanggal', 'DESC');
        $jurnal_walikelas = $this->db->get()->result();

        // Cari tahun ajaran aktif untuk membatasi data yang tampil hanya untuk tahun aktif
        $active_tahun = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        
        $pelanggaran_siswa = [];
        $reward_siswa = [];

        if (!empty($tanggal)) {
            $pelanggaran_siswa = ($this->Pelanggaran_model->get_pelanggaran_siswa($siswa, $tanggal))->result();
            $reward_siswa = ($this->Pelanggaran_model->get_reward_siswa($siswa, $tanggal))->result();
        } else {
            if ($active_tahun) {
                $tahun_dipilih = $active_tahun->tahun_ajaran;
                $parts = explode('-', str_replace(' ', '', $tahun_dipilih));
                if (count($parts) == 1) {
                    $parts = explode('/', str_replace(' ', '', $tahun_dipilih));
                }
                if (count($parts) > 1) {
                    $startYear = $parts[0] . '-07-01';
                    $endYear = $parts[1] . '-06-30';
                } else {
                    $startYear = $tahun_dipilih . '-01-01';
                    $endYear = $tahun_dipilih . '-12-31';
                }
                
                $pelanggaran_siswa = ($this->Pelanggaran_model->get_pelanggaran_siswa_period($siswa, $startYear, $endYear))->result();
                $reward_siswa = ($this->Pelanggaran_model->get_reward_siswa_period($siswa, $startYear, $endYear))->result();
            } else {
                $pelanggaran_siswa = ($this->Pelanggaran_model->get_pelanggaran_siswa($siswa))->result();
                $reward_siswa = ($this->Pelanggaran_model->get_reward_siswa($siswa))->result();
            }
        }

        // Siapkan data ke view
        $data = array(
            'siswa' => $siswa_data,
            'pelanggaran_siswa' => $pelanggaran_siswa,
            'reward_siswa' => $reward_siswa,
            'walikelas' => $walikelas,
            'bp' => $bp,
            'is_my_walikelas' => $is_my_walikelas,
            'jurnal_walikelas' => $jurnal_walikelas
        );

        // Load view
        $this->load->view('head', $data);
        $this->load->view('cetak_raport', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_catatan_walikelas()
    {
        $nim = $this->input->post('nim');
        $catatan = $this->input->post('catatan_walikelas');
        
        $this->db->where('nim', $nim);
        $this->db->update('tbl_siswa', ['catatan_walikelas' => $catatan]);
        
        $this->session->set_flashdata('success', 'Informasi Pribadi/Catatan Siswa berhasil disimpan.');
        redirect('siswa/detail/' . $nim);
    }

    public function jumlah_siswa()
    {
        $this->load->model('Pelanggaran_model');
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        $jumlah_laki = ($this->db->where('jenis_kelamin', 'l'))->count_all_results();
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        $jumlah_perempuan = ($this->db->where('jenis_kelamin', 'p'))->count_all_results();

        // Kelas X
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        $this->db->like('rombel_id', 'X', 'after');
        $jumlah_x = ($this->db)->count_all_results();
        // Kelas XI
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        $this->db->like('rombel_id', 'XI', 'after');
        $jumlah_xi = ($this->db)->count_all_results();
        // Kelas XII
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        $this->db->like('rombel_id', 'XII', 'after');
        $jumlah_xii = ($this->db)->count_all_results();

        $result = [
            'jumlah_x' => $jumlah_x,
            'jumlah_xi' => $jumlah_xi,
            'jumlah_xii' => $jumlah_xii,
            'jumlah_laki' => $jumlah_laki,
            'jumlah_perempuan' => $jumlah_perempuan
        ];
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    // Method untuk menambah siswa baru
    public function tambah_siswa()
    {
        try {
            // Cek apakah request method adalah POST
            if ($this->input->method() !== 'post') {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Method tidak diizinkan'
                ]));
                return;
            }

            // Load model yang diperlukan
            $this->load->model('Siswa_model');

            // Validasi input
            $this->load->library('form_validation');

            // Set error delimiter
            $this->form_validation->set_error_delimiters('', '');

            // Set rules validasi
            $this->form_validation->set_rules('nim', 'NIM', 'required|max_length[20]|callback_check_nim_unique');
            $this->form_validation->set_rules('nik', 'NIK', 'max_length[16]');
            $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[100]');
            $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|in_list[l,p]');
            $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|max_length[100]');
            $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
            $this->form_validation->set_rules('rombel_id', 'Kelas', 'required|numeric');
            $this->form_validation->set_rules('no_hp_ortu', 'No HP WA Ortu', 'max_length[20]');
            $this->form_validation->set_rules('alamat_lengkap', 'Alamat', 'max_length[255]');

            // Jalankan validasi
            $validation_result = $this->form_validation->run();

            if ($validation_result === FALSE) {
                $errors = validation_errors(' ', ' ');
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => $errors
                ]));
                return;
            }

            // Siapkan data untuk disimpan
            $data = array(
                'nim' => $this->input->post('nim'),
                'nik' => $this->input->post('nik'),
                'nama' => $this->input->post('nama'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'tempat_lahir' => $this->input->post('tempat_lahir'),
                'tgl_lahir' => $this->input->post('tgl_lahir'),
                'rombel_id' => $this->input->post('rombel_id'),
                'no_hp_ortu' => $this->input->post('no_hp_ortu'),
                'alamat_lengkap' => $this->input->post('alamat_lengkap'),
                'latitude' => $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude'),
                'status' => '1' // Status aktif
            );

            // Handle upload foto jika ada
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './assets/foto_siswa/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = 'siswa_' . time() . '_' . $this->input->post('nim');

                // Buat direktori jika belum ada
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];
                } else {
                    $upload_error = $this->upload->display_errors('', '');
                    $this->output->set_content_type('application/json')->set_output(json_encode([
                        'success' => false,
                        'message' => 'Gagal upload foto: ' . $upload_error
                    ]));
                    return;
                }
            } else {
                $data['foto'] = 'default.jpg'; // Foto default
            }

            // Coba simpan data siswa

            // Cek apakah tabel ada
            if (!$this->db->table_exists('tbl_siswa')) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Tabel tbl_siswa tidak ditemukan'
                ]));
                return;
            }

            // Cek koneksi database
            if (!$this->db->conn_id) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Koneksi database tidak tersedia'
                ]));
                return;
            }

            // Panggil model untuk menyimpan data
            $result = $this->Siswa_model->tambah_siswa($data);

            if ($result === FALSE) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan data siswa ke database'
                ]));
                return;
            }

            if ($result) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => true,
                    'message' => 'Data siswa berhasil disimpan!'
                ]));
            } else {
                // Ambil error database
                $db_error = $this->db->error();
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan data siswa: ' . $db_error['message']
                ]));
            }

        } catch (Exception $e) {
            // Kirim response error
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]));
        }
    }








    // Method untuk update data siswa
    public function update_siswa()
    {
        // Cek apakah request method adalah POST
        if ($this->input->method() !== 'post') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Method tidak diizinkan'
            ]));
            return;
        }

        // Load model yang diperlukan
        $this->load->model('Siswa_model');

        // Validasi input
        $this->load->library('form_validation');

        // Set error delimiter
        $this->form_validation->set_error_delimiters('', '');

        $this->form_validation->set_rules('nim_old', 'NIM Lama', 'required');
        $this->form_validation->set_rules('nim', 'NIM', 'required|max_length[20]|callback_check_nim_unique_update');
        $this->form_validation->set_rules('nik', 'NIK', 'max_length[16]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[100]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|in_list[l,p]');
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|max_length[100]');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('rombel_id', 'Kelas', 'required|numeric');
        $this->form_validation->set_rules('no_hp_ortu', 'No HP WA Ortu', 'max_length[20]');
        $this->form_validation->set_rules('alamat_lengkap', 'Alamat', 'max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => validation_errors(' ', ' ')
            ]));
            return;
        }

        // Siapkan data untuk diupdate
        $data = array(
            'nim' => $this->input->post('nim'),
            'nik' => $this->input->post('nik'),
            'nama' => $this->input->post('nama'),
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tgl_lahir' => $this->input->post('tgl_lahir'),
            'rombel_id' => $this->input->post('rombel_id'),
            'no_hp_ortu' => $this->input->post('no_hp_ortu'),
            'alamat_lengkap' => $this->input->post('alamat_lengkap'),
            'latitude' => $this->input->post('latitude'),
            'longitude' => $this->input->post('longitude'),

            // Pribadi & Fisik
            'anak_ke' => $this->input->post('anak_ke'),
            'dari_saudara' => $this->input->post('dari_saudara'),
            'jml_saudara_kandung' => $this->input->post('jml_saudara_kandung'),
            'jml_saudara_tiri' => $this->input->post('jml_saudara_tiri'),
            'jml_saudara_angkat' => $this->input->post('jml_saudara_angkat'),
            'status_yatim' => $this->input->post('status_yatim'),
            'bahasa_sehari_hari' => $this->input->post('bahasa_sehari_hari'),
            'agama' => $this->input->post('agama'),
            'jenis_tinggal' => $this->input->post('jenis_tinggal'),
            'jarak_ke_sekolah' => $this->input->post('jarak_ke_sekolah'),
            'alat_transportasi' => $this->input->post('alat_transportasi'),
            'berat_badan' => $this->input->post('berat_badan'),
            'tinggi_badan' => $this->input->post('tinggi_badan'),
            'golongan_darah' => $this->input->post('golongan_darah'),
            'riwayat_penyakit' => $this->input->post('riwayat_penyakit'),
            'kelainan_jasmani' => $this->input->post('kelainan_jasmani'),
            'sekolah_asal' => $this->input->post('sekolah_asal'),

            // Ortu & Wali
            'nama_ayah' => $this->input->post('nama_ayah'),
            'nik_ayah' => $this->input->post('nik_ayah'),
            'tahun_lahir_ayah' => $this->input->post('tahun_lahir_ayah'),
            'pendidikan_ayah' => $this->input->post('pendidikan_ayah'),
            'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
            'penghasilan_ayah' => $this->input->post('penghasilan_ayah'),
            
            'nama_ibu' => $this->input->post('nama_ibu'),
            'nik_ibu' => $this->input->post('nik_ibu'),
            'tahun_lahir_ibu' => $this->input->post('tahun_lahir_ibu'),
            'pendidikan_ibu' => $this->input->post('pendidikan_ibu'),
            'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
            'penghasilan_ibu' => $this->input->post('penghasilan_ibu'),
            
            'alamat_ortu' => $this->input->post('alamat_ortu'),
            
            'nama_wali' => $this->input->post('nama_wali'),
            'tahun_lahir_wali' => $this->input->post('tahun_lahir_wali'),
            'pendidikan_wali' => $this->input->post('pendidikan_wali'),
            'pekerjaan_wali' => $this->input->post('pekerjaan_wali'),
            'penghasilan_wali' => $this->input->post('penghasilan_wali'),
            'alamat_wali' => $this->input->post('alamat_wali')
        );

        // Handle upload foto jika ada
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './assets/foto_siswa/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = 'siswa_' . time() . '_' . $this->input->post('nim');

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data['foto'] = $upload_data['file_name'];

                // Hapus foto lama jika bukan default.jpg
                $siswa_lama = ($this->Siswa_model->get_siswa($this->input->post('nim')))->row_array();
                if ($siswa_lama && $siswa_lama['foto'] && $siswa_lama['foto'] !== 'default.jpg') {
                    $old_file = './assets/foto_siswa/' . $siswa_lama['foto'];
                    if (file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
            } else {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal upload foto: ' . $this->upload->display_errors('', '')
                ]));
                return;
            }
        }

        // Coba update data siswa
        try {
            // Cek apakah tabel ada
            if (!$this->db->table_exists('tbl_siswa')) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Tabel tbl_siswa tidak ditemukan'
                ]));
                return;
            }

            // Cek koneksi database
            if (!$this->db->conn_id) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Koneksi database tidak tersedia'
                ]));
                return;
            }

            $result = $this->Siswa_model->update_siswa($this->input->post('nim_old'), $data);

            if ($result === FALSE) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal mengupdate data siswa ke database'
                ]));
                return;
            }

            if ($result) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => true,
                    'message' => 'Data siswa berhasil diupdate!'
                ]));
            } else {
                // Ambil error database
                $db_error = $this->db->error();
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal mengupdate data siswa: ' . $db_error['message']
                ]));
            }
        } catch (Exception $e) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]));
        }
    }

    // Method untuk mendapatkan data siswa by NIM (JSON response untuk AJAX)
    public function get_siswa_by_nim($nim = null)
    {
        // Jika NIM tidak diberikan via URL segment, ambil dari GET parameter
        if (empty($nim)) {
            $nim = $this->input->get('nim');
        }

        if (empty($nim)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'NIM tidak boleh kosong'
            ]));
            return;
        }

        // Load model
        $this->load->model('Siswa_model');

        // Get siswa data
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);

        if ($siswa === FALSE || empty($siswa)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            ]));
            return;
        }

        // Add face_registered status (Fix: Treat $siswa as Array)
        if (isset($siswa['face_descriptor'])) {
            $siswa['face_registered'] = !empty($siswa['face_descriptor']);
        } else {
            $siswa['face_registered'] = false;
        }

        // Return JSON response
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'success' => true,
            'siswa' => $siswa
        ]));
    }

    // Method untuk hapus siswa
    public function hapus_siswa()
    {
        // Cek apakah request method adalah POST
        if ($this->input->method() !== 'post') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Method tidak diizinkan'
            ]));
            return;
        }

        // Load model yang diperlukan
        $this->load->model('Siswa_model');

        $nim = $this->input->post('nim');

        if (empty($nim)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'NIM tidak boleh kosong'
            ]));
            return;
        }

        // Coba hapus data siswa
        try {
            // Cek apakah tabel ada
            if (!$this->db->table_exists('tbl_siswa')) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Tabel tbl_siswa tidak ditemukan'
                ]));
                return;
            }

            // Cek koneksi database
            if (!$this->db->conn_id) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Koneksi database tidak tersedia'
                ]));
                return;
            }

            $result = $this->Siswa_model->hapus_siswa($nim);



            if ($result === FALSE) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menghapus data siswa dari database'
                ]));
                return;
            }

            if ($result) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => true,
                    'message' => 'Data siswa berhasil dihapus!'
                ]));
            } else {
                // Ambil error database
                $db_error = $this->db->error();
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal menghapus data siswa: ' . $db_error['message']
                ]));
            }
        } catch (Exception $e) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]));
        }
    }

    // Callback function untuk validasi NIM yang unik
    public function check_nim_unique($nim)
    {
        try {
            // Cek apakah tabel ada
            if (!$this->db->table_exists('tbl_siswa')) {
                $this->form_validation->set_message('check_nim_unique', 'Tabel tbl_siswa tidak ditemukan');
                return FALSE;
            }

            // Reset query builder untuk memastikan tidak ada konflik
            $this->db->reset_query();

            // Cek data yang ada di database untuk NIM ini dengan status = 1
            $existing_data = ($this->db->where('nim', $nim)
                ->where('status', '1')
                ->get('tbl_siswa'))->result();

            if (count($existing_data) > 0) {
                $this->form_validation->set_message('check_nim_unique', 'NIM sudah digunakan oleh siswa lain');
                return FALSE;
            }

            return TRUE;
        } catch (Exception $e) {
            $this->form_validation->set_message('check_nim_unique', 'Terjadi kesalahan: ' . $e->getMessage());
            return FALSE;
        }
    }

    // Callback function untuk validasi NIM yang unik saat update (exclude current ID)
    public function check_nim_unique_update($nim)
    {
        try {
            $nim_old = $this->input->post('nim_old');

            // Cek apakah tabel ada
            if (!$this->db->table_exists('tbl_siswa')) {
                $this->form_validation->set_message('check_nim_unique_update', 'Tabel tbl_siswa tidak ditemukan');
                return FALSE;
            }

            // Reset query builder untuk memastikan tidak ada konflik
            $this->db->reset_query();

            // Cek data yang ada di database untuk NIM ini (exclude current ID) dengan status = 1
            $existing_data = ($this->db->where('nim', $nim)
                ->where('nim !=', $nim_old)
                ->where('status', '1')
                ->get('tbl_siswa'))->result();

            if (count($existing_data) > 0) {
                $this->form_validation->set_message('check_nim_unique_update', 'NIM sudah digunakan oleh siswa lain');
                return FALSE;
            }

            return TRUE;
        } catch (Exception $e) {
            $this->form_validation->set_message('check_nim_unique_update', 'Terjadi kesalahan: ' . $e->getMessage());
            return FALSE;
        }


    }
















    /**
     * Halaman Data Alumni
     */
    public function alumni()
    {
        redirect('alumni');
    }

    /**
     * Proses meluluskan siswa (set status = 2)
     */
    public function proses_luluskan()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Hanya administrator yang dapat meluluskan siswa'
            ]));
            return;
        }

        $nim = $this->input->post('nim');
        if (empty($nim)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'NIM tidak ditemukan'
            ]));
            return;
        }

        // Calculate graduation year based on NIM (e.g., 21 -> 2021 + 3 = 2024)
        $tahun_lulus = date('Y'); // Fallback
        if (strlen($nim) >= 2) {
            $prefix = substr($nim, 0, 2);
            if (is_numeric($prefix)) {
                $tahun_lulus = (int) ('20' . $prefix) + 3;
            }
        }

        $this->db->where('nim', $nim);
        $result = $this->db->update('tbl_siswa', [
            'status' => '2',
            'tahun_lulus' => $tahun_lulus
        ]);

        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Siswa berhasil diluluskan menjadi alumni!'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal memproses data'
            ]));
        }
    }

    /**
     * Proses meluluskan siswa yang dipilih secara masal (set status = 2)
     */
    public function proses_luluskan_masal()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Hanya administrator yang dapat meluluskan siswa secara masal'
            ]));
            return;
        }

        $nims = $this->input->post('nims');
        if (empty($nims) || !is_array($nims)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Tidak ada siswa yang dipilih'
            ]));
            return;
        }

        $berhasil = 0;
        foreach ($nims as $nim) {
            $tahun_lulus = date('Y'); // Fallback
            if (strlen($nim) >= 2) {
                $prefix = substr($nim, 0, 2);
                if (is_numeric($prefix)) {
                    $tahun_lulus = (int) ('20' . $prefix) + 3;
                }
            }

            $this->db->where('nim', $nim);
            if ($this->db->update('tbl_siswa', ['status' => '2', 'tahun_lulus' => $tahun_lulus])) {
                $berhasil++;
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'success' => true,
            'message' => "Berhasil meluluskan $berhasil siswa yang dipilih!"
        ]));
    }

    /**
     * Proses aktifkan kembali siswa dari alumni (set status = 1)
     */
    public function proses_aktifkan()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Hanya administrator yang dapat mengaktifkan siswa'
            ]));
            return;
        }

        $nim = $this->input->post('nim');
        if (empty($nim)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'NIM tidak ditemukan'
            ]));
            return;
        }

        $this->db->where('nim', $nim);
        $result = $this->db->update('tbl_siswa', ['status' => '1']);

        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Siswa berhasil diaktifkan kembali!'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal memproses data'
            ]));
        }
    }

    public function simpan_wajah()
    {
        if ($this->input->method() !== 'post') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Invalid Method']));
            return;
        }

        $nim = $this->input->post('nim');
        $descriptor = $this->input->post('face_descriptor');

        if (empty($nim) || empty($descriptor)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Data tidak lengkap']));
            return;
        }

        $data = ['face_descriptor' => $descriptor];
        $this->db->where('nim', $nim);
        $update = $this->db->update('tbl_siswa', $data);

        if ($update) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['success' => true]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Database error']));
        }
    }
    public function download_template_siswa()
    {
        require_once APPPATH . 'third_party/SimpleXLSXGen.php';
        
        $data = [
            ['nim', 'nisn', 'nama', 'jenis_kelamin (l/p)', 'agama', 'tempat_lahir', 'tgl_lahir (YYYY-MM-DD)', 'alamat_lengkap'],
            ['242510001', '0012345678', 'Ahmad Budi', 'l', 'Islam', 'Jakarta', '2008-05-12', 'Jl. Merdeka No. 1'],
            ['242510002', '0012345679', 'Siti Aminah', 'p', 'Islam', 'Bandung', '2008-08-20', 'Jl. Asia Afrika No. 2']
        ];
        
        $xlsx = Shuchkin\SimpleXLSXGen::fromArray( $data );
        $xlsx->downloadAs('template_import_siswa.xlsx');
    }

    public function import_siswa_excel()
    {
        // Cek level akses
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Hanya administrator yang diizinkan untuk import data.');
            redirect('siswa');
            return;
        }

        $rombel_id = $this->input->post('rombel_id');
        if (!$rombel_id) {
            $this->session->set_flashdata('error', 'Silakan pilih Rombel tujuan terlebih dahulu.');
            redirect('siswa');
            return;
        }

        if (!empty($_FILES['file_excel']['name'])) {
            $file = $_FILES['file_excel']['tmp_name'];
            $ext = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);
            
            if (strtolower($ext) == 'xlsx') {
                require_once APPPATH . 'third_party/SimpleXLSX.php';
                if ( $xlsx = Shuchkin\SimpleXLSX::parse($file) ) {
                    $rows = $xlsx->rows();
                    $count = 0;
                    $skip = 0;
                    $this->load->model('Siswa_model');
                    
                    foreach ($rows as $index => $row) {
                        if ($index == 0) continue; // skip header
                        
                        // Pastikan ada NIM minimal (kolom 0)
                        if (empty($row[0])) continue;
                        
                        $nim = $row[0];
                        
                        // Cek apakah NIM sudah ada
                        $cek = $this->db->get_where('tbl_siswa', ['nim' => $nim])->num_rows();
                        if ($cek > 0) {
                            $skip++;
                            continue; // Skip jika sudah ada
                        }
                        
                        $data = [
                            'nim'            => $nim,
                            'nisn'           => isset($row[1]) ? $row[1] : '',
                            'nama'           => isset($row[2]) ? $row[2] : '',
                            'jenis_kelamin'  => isset($row[3]) && strtolower(trim($row[3])) == 'p' ? 'p' : 'l',
                            'agama'          => isset($row[4]) && !empty($row[4]) ? ucfirst(strtolower(trim($row[4]))) : 'Islam',
                            'tempat_lahir'   => isset($row[5]) ? $row[5] : '',
                            'tgl_lahir'      => isset($row[6]) && !empty($row[6]) ? $row[6] : date('Y-m-d'),
                            'alamat_lengkap' => isset($row[7]) ? $row[7] : '',
                            'rombel_id'      => $rombel_id,
                            'status'         => '1',
                            'password'       => password_hash($nim, PASSWORD_DEFAULT), // Default password is NIM
                            'foto'           => 'default.jpg'
                        ];
                        
                        $this->Siswa_model->tambah_siswa($data);
                        $count++;
                    }
                    
                    $msg = "$count Data siswa berhasil diimport ke rombel yang dipilih.";
                    if ($skip > 0) {
                        $msg .= " ($skip data dilewati karena NIM sudah ada).";
                    }
                    $this->session->set_flashdata('success', $msg);
                } else {
                    $this->session->set_flashdata('error', 'Gagal membaca file Excel: ' . Shuchkin\SimpleXLSX::parseError());
                }
            } else {
                $this->session->set_flashdata('error', 'Format file tidak didukung. Harap upload file .xlsx');
            }
        } else {
            $this->session->set_flashdata('error', 'Tidak ada file yang diunggah.');
        }
        
        redirect('siswa');
    }

    public function export_siswa_excel()
    {
        // Cek level akses
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Hanya administrator yang diizinkan untuk export data.');
            redirect('siswa');
            return;
        }

        $this->load->model('Siswa_model');
        // Filter by rombel if provided via GET, otherwise all
        $rombel_id = $this->input->get('rombel');
        if ($rombel_id) {
            $siswa = $this->Siswa_model->get_siswa_by_kelas($rombel_id);
            $siswa = $siswa ? $siswa->result() : [];
        } else {
            $siswa = $this->Siswa_model->get_all_siswa_aktif()->result();
        }

        require_once APPPATH . 'third_party/SimpleXLSXGen.php';
        
        $data = [
            ['NIM', 'NISN', 'Nama Lengkap', 'Jenis Kelamin', 'Agama', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat Lengkap', 'Rombel']
        ];

        foreach ($siswa as $s) {
            $data[] = [
                $s->nim,
                $s->nisn,
                $s->nama,
                strtoupper($s->jenis_kelamin),
                $s->agama,
                $s->tempat_lahir,
                $s->tgl_lahir,
                $s->alamat_lengkap,
                isset($s->rombel_nama) ? $s->rombel_nama : ''
            ];
        }

        $filename = 'Export_Data_Siswa_' . date('Y-m-d') . '.xlsx';
        $xlsx = Shuchkin\SimpleXLSXGen::fromArray( $data );
        $xlsx->downloadAs($filename);
    }

    /**
     * Fitur Buku Induk Siswa
     */
    public function buku_induk($nim)
    {
        $this->load->model('Siswa_model');
        $this->load->model('Sekolah_model');

        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        
        if (empty($siswa)) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan.');
            redirect('siswa');
        }

        $data['siswa'] = is_array($siswa) ? (object)$siswa : $siswa;
        
        $sekolah_query = $this->Sekolah_model->get_sekolah_data();
        $sekolah = $sekolah_query->row();
        $data['sekolah'] = is_array($sekolah) ? (object)$sekolah : $sekolah;
        
        $this->load->view('buku_induk', $data);
    }

    /**
     * Fitur Cetak Buku Induk Masal
     */
    public function buku_induk_masal()
    {
        $nims = $this->input->post('nims');
        if (empty($nims) || !is_array($nims)) {
            $this->session->set_flashdata('error', 'Tidak ada siswa yang dipilih.');
            redirect('siswa');
        }

        $this->load->model('Siswa_model');
        $this->load->model('Sekolah_model');

        $siswa_list = [];
        foreach ($nims as $nim) {
            $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
            if (!empty($siswa)) {
                $siswa_list[] = is_array($siswa) ? (object)$siswa : $siswa;
            }
        }

        if (empty($siswa_list)) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan.');
            redirect('siswa');
        }

        $sekolah_query = $this->Sekolah_model->get_sekolah_data();
        $sekolah = $sekolah_query->row();
        $data['sekolah'] = is_array($sekolah) ? (object)$sekolah : $sekolah;
        $data['siswa_list'] = $siswa_list;
        
        $this->load->view('buku_induk_masal', $data);
    }
}

