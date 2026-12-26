<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Output $output
 * @property CI_Session $session
 * @property Pelanggaran_model $Pelanggaran_model
 * @property Guru_model $Guru_model
 * @property Siswa_model $Siswa_model
 */
class Pelanggaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
        $this->load->model('Pelanggaran_model');
        $this->load->helper('wa');
    }

    public function index()
    {
        $data = array(
            'pelanggaran' => $this->Pelanggaran_model->get_all_pelanggaran()->result(),
            'is_admin' => ($this->session->userdata('level') === 'administrator')
        );

        $this->load->view('head', $data);
        $this->load->view('pelanggaran', $data);
        $this->load->view('footer', $data);
    }

    public function tambah_pelanggaran()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('pelanggaran');
            return;
        }

        $nama = $this->input->post('pelanggaran_nama');
        $p1 = $this->input->post('point_1');
        $p2 = $this->input->post('point_2');
        $p3 = $this->input->post('point_3');
        $ket = $this->input->post('pelanggaran_ket');

        if (!$nama || $p1 === null || $p2 === null || $p3 === null) {
            $this->session->set_flashdata('error', 'Data tidak lengkap.');
            redirect('pelanggaran');
            return;
        }

        $data = [
            'pelanggaran_nama' => $nama,
            'point_1' => $p1,
            'point_2' => $p2,
            'point_3' => $p3,
            'pelanggaran_ket' => $ket,
            'update_at' => date('Y-m-d H:i:s')
        ];

        if ($this->db->insert('tbl_pelanggaran', $data)) {
            $this->session->set_flashdata('success', 'Jenis pelanggaran baru berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data.');
        }
        redirect('pelanggaran');
    }

    public function input_pelanggaran()
    {
        $siswa_result = $this->Pelanggaran_model->get_all_siswa();

        if (!$siswa_result) {
            $this->session->set_flashdata('error', 'Gagal memuat data siswa.');
            redirect('pelanggaran');
            return;
        }

        $siswa_data = $siswa_result->result();

        if (empty($siswa_data)) {
            $this->session->set_flashdata('error', 'Tidak ada data siswa yang ditemukan.');
            redirect('pelanggaran');
            return;
        }

        $data = array(
            'siswa' => $siswa_data
        );

        $this->load->view('head', $data);
        $this->load->view('input_pelanggaran', $data);
        $this->load->view('footer', $data);
    }

    function search_siswa()
    {

        $query = $this->input->get('q');
        $data = $this->Pelanggaran_model->search_siswa($query);
        echo json_encode($data);
    }

    function rekap_pelanggaran()
    {
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $kelas = $this->input->get('kelas');
        
        $active_tahun = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $default_tahun = $active_tahun ? $active_tahun->tahun_ajaran : date('Y');
        
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : $default_tahun;

        $semester_aktif = get_semester_aktif($this);
        $get_semester = trim((string) $this->input->get('semester'));
        if ($get_semester === 'all') {
            $semester_filter = 'all';
        } elseif ($get_semester !== '') {
            $semester_filter = normalize_semester_name($get_semester, $semester_aktif);
        } else {
            $semester_filter = $semester_aktif;
        }

        if ($kelas) {
            $rekap = $this->Pelanggaran_model->get_rekap_pelanggaran_by_kelas($kelas, $tanggal, $semester_filter)->result();
        } else {
            $rekap = $this->Pelanggaran_model->get_rekap_pelanggaran($tanggal, $semester_filter)->result();
        }

        $list_tahun = $this->db->get('tbl_tahunajaran')->result();

        // Siapkan data top pelanggaran untuk diagram
        $start = null;
        $end = null;
        if (!empty($tanggal)) {
            $parts = explode('-', str_replace(' ', '', $tanggal));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tanggal));
            }
            if (count($parts) >= 2) {
                $start = $parts[0] . '-07-01';
                $end = $parts[1] . '-06-30';
            } else {
                $start = $tanggal . '-07-01';
                $end = $tanggal . '-12-31';
            }
        }
        $top_types = $this->Pelanggaran_model->get_top_pelanggaran_types($start, $end, $kelas, 10, $semester_filter)->result();

        $data = array(
            'kelas' => $kelas,
            'tanggal' => $tanggal,
            'semester_filter' => $semester_filter,
            'semester_aktif' => $semester_aktif,
            'active_tahun' => $active_tahun ? $active_tahun->tahun_ajaran : 'Semua Tahun',
            'list_tahun' => $list_tahun,
            'rombel' => $this->Guru_model->rombel_walikelas()->result(),
            'rekap' => $rekap,
            'top_types' => $top_types,
        );
        $this->load->view('head', $data);
        $this->load->view('rekap_pelanggaran', $data);
        $this->load->view('footer', $data);
    }

    function cetak_rekap_pelanggaran()
    {
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $kelas = $this->input->get('kelas');
        
        $active_tahun = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $default_tahun = $active_tahun ? $active_tahun->tahun_ajaran : date('Y');
        
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : $default_tahun;

        $semester_aktif = get_semester_aktif($this);
        $get_semester = trim((string) $this->input->get('semester'));
        if ($get_semester === 'all') {
            $semester_filter = 'all';
        } elseif ($get_semester !== '') {
            $semester_filter = normalize_semester_name($get_semester, $semester_aktif);
        } else {
            $semester_filter = $semester_aktif;
        }

        if ($kelas) {
            $rekap = $this->Pelanggaran_model->get_rekap_pelanggaran_by_kelas($kelas, $tanggal, $semester_filter)->result();
        } else {
            $rekap = $this->Pelanggaran_model->get_rekap_pelanggaran($tanggal, $semester_filter)->result();
        }

        // Siapkan data top pelanggaran untuk diagram
        $start = null;
        $end = null;
        if (!empty($tanggal)) {
            $parts = explode('-', str_replace(' ', '', $tanggal));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tanggal));
            }
            if (count($parts) >= 2) {
                $start = $parts[0] . '-07-01';
                $end = $parts[1] . '-06-30';
            } else {
                $start = $tanggal . '-07-01';
                $end = $tanggal . '-12-31';
            }
        }
        $top_types = $this->Pelanggaran_model->get_top_pelanggaran_types($start, $end, $kelas, 10, $semester_filter)->result();

        $this->db->select_min('b.pelanggaran_tgl', 'min_tgl');
        $this->db->select_max('b.pelanggaran_tgl', 'max_tgl');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        
        if (!empty($start)) {
            $this->db->where('b.pelanggaran_tgl >=', $start);
        }
        if (!empty($end)) {
            $this->db->where('b.pelanggaran_tgl <=', $end);
        }
        if (!empty($kelas)) {
            $this->db->where('a.rombel_id', $kelas);
        }
        if ($semester_filter !== 'all' && $this->Pelanggaran_model->has_semester_column()) {
            $this->db->where('b.semester', $semester_filter);
        }
        
        $range_tgl = $this->db->get()->row();
        $min_tgl = $range_tgl ? $range_tgl->min_tgl : null;
        $max_tgl = $range_tgl ? $range_tgl->max_tgl : null;

        $data = array(
            'kelas' => $kelas,
            'tanggal' => $tanggal,
            'start' => $start,
            'end' => $end,
            'min_tgl' => $min_tgl,
            'max_tgl' => $max_tgl,
            'rekap' => $rekap,
            'top_types' => $top_types,
        );
        $this->load->view('cetak_rekap_pelanggaran', $data);
    }

    // Laporan gabungan pelanggaran & reward dengan diagram top pelanggaran
    public function laporan_pelanggaran_reward()
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');

        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        $user_id = $this->session->userdata('user_id');

        $kelas = $this->input->get('kelas');
        $tahun_id = $this->input->get('tahun_id');

        // Jika tidak ada tahun yang dipilih, ambil tahun ajaran aktif
        if (empty($tahun_id)) {
            $active_tahun = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
            if ($active_tahun) {
                $tahun_id = $active_tahun->tahun_id;
            }
        }
        
        $tahunajaran_list = $this->db->order_by('tahun_id', 'desc')->get('tbl_tahunajaran')->result();

        $selected_tahun = $this->db->where('tahun_id', $tahun_id)->get('tbl_tahunajaran')->row();
        $start = null;
        $end = null;
        if ($selected_tahun) {
            $tahun_parts = explode('-', $selected_tahun->tahun_ajaran);
            if (count($tahun_parts) == 1) {
                $tahun_parts = explode('/', $selected_tahun->tahun_ajaran);
            }
            if (count($tahun_parts) >= 2) {
                $start_year = trim($tahun_parts[0]);
                $end_year = trim($tahun_parts[1]);
                $start = $start_year . '-07-01';
                $end = $end_year . '-06-30';
            }
        }

        // Jika user adalah siswa, hanya tampilkan data siswa tersebut
        if ($level == 'siswa') {
            // Ambil data siswa
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            if (!$siswa) {
                show_error('Data siswa tidak ditemukan.');
                return;
            }

            // Ambil seluruh riwayat pelanggaran & reward siswa pada tahun ajaran (history tetap utuh)
            $this->load->helper('semester');
            $sem_aktif = get_semester_aktif($this);
            $pelanggaran_siswa = $this->Pelanggaran_model->get_pelanggaran_siswa_period($username, $start, $end, 'all')->result();
            $reward_siswa = $this->Pelanggaran_model->get_reward_siswa_period($username, $start, $end)->result();

            // Poin pelanggaran aktif dihitung hanya untuk semester aktif (mulai 0 di semester baru), history tetap tampil
            $total_pelanggaran = 0;
            $total_pelanggaran_history = 0;
            $total_reward = 0;
            foreach ($pelanggaran_siswa as $p) {
                $pt = (int) $p->pelanggaran_point;
                $total_pelanggaran_history += $pt;
                if (($p->semester ?? 'Ganjil') === $sem_aktif) {
                    $total_pelanggaran += $pt;
                }
            }
            foreach ($reward_siswa as $r) {
                $total_reward += (int) $r->reward_point;
            }

            $data = array(
                'is_siswa' => true,
                'siswa' => $siswa,
                'tahun_id' => $tahun_id,
                'tahunajaran_list' => $tahunajaran_list,
                'semester_aktif' => $sem_aktif,
                'pelanggaran_siswa' => $pelanggaran_siswa,
                'reward_siswa' => $reward_siswa,
                'total_pelanggaran' => $total_pelanggaran,
                'total_pelanggaran_history' => $total_pelanggaran_history,
                'total_reward' => $total_reward,
            );

            $this->load->view('head', $data);
            $this->load->view('laporan_pelanggaran_reward_siswa', $data);
            $this->load->view('footer', $data);
        } else {
            // Untuk admin/guru/piket, tampilkan semua data
            $rekap_pelanggaran = $this->Pelanggaran_model->get_rekap_pelanggaran_period($start, $end, $kelas)->result();
            $rekap_reward = $this->Pelanggaran_model->get_rekap_reward_period($start, $end, $kelas)->result();
            $top_types = $this->Pelanggaran_model->get_top_pelanggaran_types($start, $end, $kelas, 10)->result();

            $data = array(
                'is_siswa' => false,
                'kelas' => $kelas,
                'tahun_id' => $tahun_id,
                'tahunajaran_list' => $tahunajaran_list,
                'rombel' => $this->Guru_model->rombel_walikelas($tahun_id)->result(),
                'rekap_pelanggaran' => $rekap_pelanggaran,
                'rekap_reward' => $rekap_reward,
                'top_types' => $top_types,
            );

            $this->load->view('head', $data);
            $this->load->view('laporan_pelanggaran_reward', $data);
            $this->load->view('footer', $data);
        }
    }

    public function ajax_detail_siswa($nim)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $this->load->model('Pelanggaran_model');
        $this->load->model('Siswa_model');
        
        $tahun_id = $this->input->get('tahun_id');
        if (empty($tahun_id)) {
            $active_tahun = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
            if ($active_tahun) {
                $tahun_id = $active_tahun->tahun_id;
            }
        }
        
        $selected_tahun = $this->db->where('tahun_id', $tahun_id)->get('tbl_tahunajaran')->row();
        $start = null;
        $end = null;
        if ($selected_tahun) {
            $tahun_parts = explode('-', $selected_tahun->tahun_ajaran);
            if (count($tahun_parts) == 1) {
                $tahun_parts = explode('/', $selected_tahun->tahun_ajaran);
            }
            if (count($tahun_parts) >= 2) {
                $start_year = trim($tahun_parts[0]);
                $end_year = trim($tahun_parts[1]);
                $start = $start_year . '-07-01';
                $end = $end_year . '-06-30';
            }
        }

        $siswa = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
                          ->from('tbl_siswa')
                          ->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left')
                          ->where('tbl_siswa.nim', $nim)
                          ->get()->row();

        if (!$siswa) {
            echo json_encode(['status' => false, 'message' => 'Siswa tidak ditemukan']);
            return;
        }

        $pelanggaran = $this->Pelanggaran_model->get_pelanggaran_siswa_period($nim, $start, $end)->result();
        $reward = $this->Pelanggaran_model->get_reward_siswa_period($nim, $start, $end)->result();

        $html = $this->load->view('pelanggaran/modal_detail_siswa', array(
            'siswa' => $siswa,
            'pelanggaran' => $pelanggaran,
            'reward' => $reward
        ), TRUE);

        echo json_encode(['status' => true, 'html' => $html]);
    }

    public function detail_pelanggaran_siswa($nim)
    {
        $this->load->model('Pelanggaran_model');

        // Ambil parameter periode dari URL jika ada
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');

        // Set periode default: Juli tahun berjalan sampai sekarang
        $current_year = date('Y');
        $current_month = date('n'); // 1-12

        // Jika sekarang sudah Juli atau setelahnya, gunakan tahun berjalan
        // Jika belum Juli, gunakan tahun sebelumnya
        if ($current_month >= 7) {
            $start_year = $current_year;
        } else {
            $start_year = $current_year - 1;
        }

        // Gunakan parameter dari URL atau default
        if (empty($start_date)) {
            $start_date = $start_year . '-07-01'; // 1 Juli
        }
        if (empty($end_date)) {
            $end_date = date('Y-m-d'); // Hari ini
        }

        // Cek apakah user adalah administrator
        $level = $this->session->userdata('level');
        $is_admin = $this->session->userdata('is_admin') || in_array($level, ['administrator', 'admin', 'superadmin']);

        $data = array(
            'start_date' => $start_date,
            'end_date' => $end_date,
            'start_year' => $start_year,
            'current_year' => $current_year,
            'siswa' => $this->Pelanggaran_model->get_siswa_by_nim($nim),
            'pelanggaran' => $this->Pelanggaran_model->get_pelanggaran_siswa_period($nim, $start_date, $end_date)->result(),
            'is_admin' => $is_admin
        );

        $this->load->view('head', $data);
        $this->load->view('detail_pelanggaran_siswa', $data);
        $this->load->view('footer', $data);
    }



    public function reset_pelanggaran_siswa($nim) {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'admin', 'superadmin'])) {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya admin yang dapat melakukan reset.']);
            return;
        }
        
        $tanggal = $this->input->get('tanggal'); 
        if (!empty($tanggal)) {
            $this->db->like('pelanggaran_tgl', $tanggal);
        }
        $this->db->where('nim', $nim);
        $this->db->delete('tbl_pelanggaran_siswa');
        
        echo json_encode(['status' => 'success', 'message' => 'Semua pelanggaran siswa pada periode tersebut berhasil dihapus.']);
    }

    public function pilih_pelanggaran()
    {
        $siswa_ids = $this->input->post('siswa_id'); // Now an array
        if (empty($siswa_ids)) {
            $this->session->set_flashdata('error', 'Siswa belum dipilih.');
            redirect('pelanggaran/input_pelanggaran');
            return;
        }
        
        // Pastikan formatnya array
        if (!is_array($siswa_ids)) {
            $siswa_ids = [$siswa_ids];
        }

        $siswa_list = $this->Pelanggaran_model->get_siswa_by_nim($siswa_ids);
        if (empty($siswa_list)) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan.');
            redirect('pelanggaran/input_pelanggaran');
            return;
        }

        $pelanggaran_types = $this->Pelanggaran_model->get_active_pelanggaran()->result();
        if (empty($pelanggaran_types)) {
            $this->session->set_flashdata('error', 'Data jenis pelanggaran tidak ditemukan.');
            redirect('pelanggaran/input_pelanggaran');
            return;
        }

        // Karena multi-select, kita tidak bisa menampilkan satu repetition preview secara pasti untuk semua siswa.
        // Kita bypass saja.
        foreach ($pelanggaran_types as $p) {
            $p->display_point = $p->point_1 . " - " . $p->point_3 . " (Sesuai histori)";
        }

        $data = [
            'siswa_list' => $siswa_list,
            'siswa_ids_json' => json_encode($siswa_ids),
            'pelanggaran_types' => $pelanggaran_types
        ];
        
        $this->load->view('head', $data);
        $this->load->view('pilih_pelanggaran', $data);
        $this->load->view('footer');
    }

    public function simpan_pelanggaran()
    {
        $siswa_ids = $this->input->post('siswa_id'); // Array of siswa_id
        $pelanggaran_ids = $this->input->post('pelanggaran_ids'); // Array of IDs
        $pelanggaran_tgl = $this->input->post('pelanggaran_tgl');
        $keterangan = $this->input->post('keterangan');
        $guru_nip = $this->session->userdata('username');

        if (empty($siswa_ids) || empty($pelanggaran_ids) || !$pelanggaran_tgl) {
            $this->session->set_flashdata('error', 'Data tidak lengkap. Silakan pilih minimal satu pelanggaran.');
            redirect('pelanggaran/input_pelanggaran');
            return;
        }

        // Pastikan format array
        if (!is_array($siswa_ids)) {
            $siswa_ids = [$siswa_ids];
        }

        $total_success_count = 0;

        // Start Transaction
        $this->db->trans_start();

        foreach ($siswa_ids as $siswa_id) {
            $total_final_points = 0;
            $violation_names = []; // Array to store violation names for WA for THIS student
            
            foreach ($pelanggaran_ids as $p_id) {
                // Get violation type details
                $this->db->where('pelanggaran_id', $p_id);
                $type = $this->db->get('tbl_pelanggaran')->row();
    
                if (!$type)
                    continue;
    
                // Determine dynamic points based on history FOR THIS STUDENT
                $repetition = $this->Pelanggaran_model->count_violation_repetition($siswa_id, $p_id);
                $next_repetition = $repetition + 1;
    
                if ($next_repetition == 1) {
                    $final_point = $type->point_1;
                } elseif ($next_repetition == 2) {
                    $final_point = $type->point_2;
                } else {
                    $final_point = $type->point_3;
                }
    
                $data = [
                    'nim' => $siswa_id,
                    'pelanggaran_id' => $p_id,
                    'pelanggaran_tgl' => $pelanggaran_tgl,
                    'pelanggaran_point' => $final_point,
                    'keterangan' => $keterangan,
                    'guru_nip' => $guru_nip,
                    'update_data' => date('Y-m-d H:i:s')
                ];
    
                if ($this->Pelanggaran_model->insert_pelanggaran_siswa($data)) {
                    $total_final_points += $final_point;
                    $total_success_count++;
                    
                    // Collect violation names for WA message
                    $violation_names[] = $type->pelanggaran_nama . " (Poin: " . $final_point . ")";
                }
            }

            // Send WA Notification to this specific student
            if (!empty($violation_names)) {
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $siswa_id])->row();
                if ($siswa && !empty($siswa->no_hp_ortu)) {
                    $pesan = "INFORMASI KEDISIPLINAN - SMAN 4 TASIKMALAYA\n\n";
                    $pesan .= "Yth. Orang Tua / Wali dari:\n";
                    $pesan .= "Nama : " . $siswa->nama . "\n";
                    $pesan .= "NIS : " . $siswa->nim . "\n\n";
                    $pesan .= "Dengan ini kami memberitahukan bahwa ananda telah melakukan pelanggaran kedisiplinan pada tanggal " . date('d-m-Y', strtotime($pelanggaran_tgl)) . " dengan rincian:\n";
                    
                    foreach ($violation_names as $index => $v_name) {
                        $pesan .= ($index + 1) . ". " . $v_name . "\n";
                    }
                    
                    $pesan .= "\nMohon bantuan Bapak/Ibu untuk memberikan bimbingan kepada ananda di rumah.\n\n";
                    $pesan .= "Hormat kami,\nBimbingan Konseling (BK) SMAN 4 Tasikmalaya";
                    
                    // Fire and forget WA message
                    send_wa($siswa->no_hp_ortu, $pesan, null, 'Catatan Pelanggaran');
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE || $total_success_count === 0) {
            $this->session->set_flashdata('error', 'Gagal menyimpan data pelanggaran.');
        } else {
            $this->session->set_flashdata('success', "Berhasil mencatat $total_success_count pelanggaran ke siswa yang dipilih!");
        }

        redirect('pelanggaran/input_pelanggaran');
    }

    public function update()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('pelanggaran');
            return;
        }

        $pelanggaran_id = $this->input->post('pelanggaran_id');
        $pelanggaran_nama = $this->input->post('pelanggaran_nama');
        $p1 = $this->input->post('point_1');
        $p2 = $this->input->post('point_2');
        $p3 = $this->input->post('point_3');
        $ket = $this->input->post('pelanggaran_ket');
        $status = $this->input->post('status') ? $this->input->post('status') : 'aktif';

        if (!$pelanggaran_id || !$pelanggaran_nama) {
            $this->session->set_flashdata('error', 'Data tidak lengkap.');
            redirect('pelanggaran');
            return;
        }

        $data = [
            'pelanggaran_nama' => $pelanggaran_nama,
            'point_1' => $p1,
            'point_2' => $p2,
            'point_3' => $p3,
            'pelanggaran_ket' => $ket,
            'status' => $status,
            'update_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->Pelanggaran_model->update_pelanggaran($pelanggaran_id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Data pelanggaran berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate data pelanggaran.');
        }
        redirect('pelanggaran');
    }
    
    public function hapus_master($id) {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('pelanggaran');
            return;
        }

        // Optional: Check if there are existing violations with this ID before deleting
        $this->db->where('pelanggaran_id', $id);
        $count = $this->db->count_all_results('tbl_pelanggaran_siswa');
        
        if ($count > 0) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus jenis pelanggaran ini karena sudah digunakan oleh siswa. Total data: ' . $count);
            redirect('pelanggaran');
            return;
        }

        if ($this->Pelanggaran_model->delete_pelanggaran($id)) {
            $this->session->set_flashdata('success', 'Jenis pelanggaran berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jenis pelanggaran.');
        }
        redirect('pelanggaran');
    }

    // Method untuk hapus pelanggaran (hanya untuk administrator)
    public function hapus_pelanggaran()
    {
        // Cek apakah request method adalah POST
        if ($this->input->method() !== 'post') {
            $response = [
                'success' => false,
                'message' => 'Method tidak diizinkan'
            ];

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($response));
            $this->output->_display();
            exit;
        }

        // Cek apakah user memiliki hak akses admin
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'admin', 'superadmin'])) {
            $response = [
                'success' => false,
                'message' => 'Akses ditolak. Hanya admin yang dapat menghapus pelanggaran.'
            ];

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($response));
            $this->output->_display();
            exit;
        }

        // Ambil data dari request
        $input_data = json_decode(file_get_contents('php://input'), true);
        $id = isset($input_data['id']) ? $input_data['id'] : null;
        $nim = isset($input_data['nim']) ? $input_data['nim'] : null;

        // Validasi input
        if (empty($id) || empty($nim)) {
            $response = [
                'success' => false,
                'message' => 'ID pelanggaran dan NIM siswa harus diisi'
            ];

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($response));
            $this->output->_display();
            exit;
        }

        try {
            // Cek apakah pelanggaran ada dan milik siswa yang benar
            $pelanggaran = $this->db->get_where('tbl_pelanggaran_siswa', [
                'id' => $id,
                'nim' => $nim
            ])->row();

            if (!$pelanggaran) {
                $response = [
                    'success' => false,
                    'message' => 'Data pelanggaran tidak ditemukan atau tidak sesuai dengan siswa'
                ];

                $this->output->set_content_type('application/json');
                $this->output->set_output(json_encode($response));
                $this->output->_display();
                exit;
            }

            // Ambil informasi pelanggaran sebelum dihapus untuk logging
            $jenis_pelanggaran = $this->db->get_where('tbl_pelanggaran', [
                'pelanggaran_id' => $pelanggaran->pelanggaran_id
            ])->row();

            $nama_pelanggaran = $jenis_pelanggaran ? $jenis_pelanggaran->pelanggaran_nama : 'Tidak diketahui';

            // Hapus pelanggaran
            $this->db->where('id', $id);
            $this->db->where('nim', $nim);
            $result = $this->db->delete('tbl_pelanggaran_siswa');

            if ($result) {
                // Log aktivitas administrator (dengan error handling)
                try {
                    $admin_id = $this->session->userdata('user_id');
                    $admin_nama = $this->session->userdata('nama');
                    $log_data = [
                        'admin_id' => ($admin_id !== NULL) ? $admin_id : 'UNKNOWN',
                        'admin_nama' => ($admin_nama !== NULL) ? $admin_nama : 'Administrator',
                        'aksi' => 'hapus_pelanggaran',
                        'detail' => "Menghapus pelanggaran ID: $id, Jenis: $nama_pelanggaran, Siswa: $nim, Tanggal: " . $pelanggaran->pelanggaran_tgl,
                        'waktu' => date('Y-m-d H:i:s'),
                        'ip_address' => $this->input->ip_address()
                    ];

                    // Cek apakah tabel admin_log ada sebelum insert
                    if ($this->db->table_exists('tbl_admin_log')) {
                        $this->db->insert('tbl_admin_log', $log_data);
                    }
                } catch (Exception $log_error) {
                    // Jika logging gagal, lanjutkan saja
                    log_message('warning', 'Gagal menyimpan log admin: ' . $log_error->getMessage());
                }

                $response = [
                    'success' => true,
                    'message' => "Pelanggaran '$nama_pelanggaran' berhasil dihapus dari data siswa $nim",
                    'reload' => true
                ];

                // Pastikan output clean
                $this->output->set_content_type('application/json');
                $this->output->set_output(json_encode($response));
                $this->output->_display();
                exit;
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Gagal menghapus pelanggaran. Silakan coba lagi.'
                ];

                $this->output->set_content_type('application/json');
                $this->output->set_output(json_encode($response));
                $this->output->_display();
                exit;
            }

        } catch (Exception $e) {
            log_message('error', 'Error hapus_pelanggaran: ' . $e->getMessage());
            $response = [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ];

            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode($response));
            $this->output->_display();
            exit;
        }
    }
}