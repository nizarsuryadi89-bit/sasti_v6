<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Output $output
 * @property CI_Session $session
 * @property Absensi_model $Absensi_model
 * @property Notifikasi_model $Notifikasi_model
 * @property Siswa_model $Siswa_model
 */
class Absensi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Absensi_model');
        $this->load->model('Notifikasi_model');
        $this->load->model('Siswa_model');
    }

    /**
     * Halaman absensi dengan RFID reader (PUBLIC - Tidak perlu login)
     */
    // Ambil data descriptor wajah semua siswa untuk Face Recognition
    public function get_all_descriptors()
    {
        $this->load->database();
        $this->db->select('nim, nama, face_descriptor');
        $this->db->from('tbl_siswa');
        $this->db->where('face_descriptor IS NOT NULL');
        $this->db->where('status', '1');
        $query = $this->db->get();

        $students = [];
        foreach ($query->result() as $row) {
            if (!empty($row->face_descriptor)) {
                $students[] = [
                    'nim' => $row->nim,
                    'label' => $row->nama,
                    'descriptor' => json_decode($row->face_descriptor)
                ];
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'data' => $students
            ]));
    }

    public function index()
    {
        // Halaman absensi public - tidak perlu login
        // Ambil statistik absensi hari ini
        $tanggal = date('Y-m-d');
        $statistik = $this->Absensi_model->get_statistik_absen_hari_ini($tanggal);

        // Ambil absensi terbaru (10 terakhir)
        $absen_terbaru = $this->Absensi_model->get_absen_terbaru(10);

        $data = array(
            'statistik' => $statistik,
            'absen_terbaru' => $absen_terbaru,
            'tanggal' => $tanggal,
            'is_public' => true // Flag untuk view
        );

        // Load view khusus untuk public (tanpa header/footer yang memerlukan login)
        $this->load->view('absensi/absensi_public', $data);
    }

    /**
     * Halaman Izin Keluar (Public)
     */
    function izin_keluar()
    {
        $this->load->view('izin_keluar');
    }

    public function print_izin_keluar()
    {
        $tanggal = $this->input->get('tanggal');
        if (empty($tanggal)) {
            $tanggal = date('Y-m-d');
        }

        // Get daily izin keluar data
        $this->db->select('ik.*, s.nama, r.rombel_nama as kelas');
        $this->db->from('tbl_izin_keluar ik');
        $this->db->join('tbl_siswa s', 's.nim = ik.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('ik.tanggal', $tanggal);
        $this->db->order_by('ik.jam_keluar', 'ASC');
        $data['izin_keluar'] = $this->db->get()->result();
        $data['tanggal'] = $tanggal;

        $this->load->view('cetak_izin_keluar', $data);
    }

    public function rekap_izin_keluar()
    {
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');

        if (empty($start_date))
            $start_date = date('Y-m-d');
        if (empty($end_date))
            $end_date = date('Y-m-d');

        $this->db->select('ik.*, s.nama, r.rombel_nama as kelas');
        $this->db->from('tbl_izin_keluar ik');
        $this->db->join('tbl_siswa s', 's.nim = ik.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('ik.tanggal >=', $start_date);
        $this->db->where('ik.tanggal <=', $end_date);
        $this->db->order_by('ik.tanggal', 'DESC');
        $this->db->order_by('ik.jam_keluar', 'DESC');

        $data['izin_keluar'] = $this->db->get()->result();
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;

        $this->load->view('head');
        $this->load->view('rekap_izin_keluar', $data);
        $this->load->view('footer');
    }

    public function cetak_struk_izin($id)
    {
        $this->db->select('ik.*, s.nama, s.nim, r.rombel_nama as kelas');
        $this->db->from('tbl_izin_keluar ik');
        $this->db->join('tbl_siswa s', 's.nim = ik.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('ik.id', $id);
        $row = $this->db->get()->row();

        if (empty($row)) {
            show_404();
        }

        $data['izin_keluar'] = [$row];
        $data['tanggal'] = $row->tanggal;

        $this->load->view('cetak_izin_keluar', $data);
    }



    /**
     * API untuk Izin Keluar / Masuk (POST)
     */
    public function api_izin_keluar()
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 0);
        header('Content-Type: application/json');

        try {
            $rfid = $this->input->post('rfid');
            $foto_base64 = $this->input->post('foto');

            if (empty($rfid)) {
                throw new Exception("RFID tidak boleh kosong");
            }

            // 1. Cek Siswa
            $siswa = $this->Absensi_model->cek_nim($rfid);
            if (!$siswa) {
                echo json_encode(['success' => false, 'message' => 'Kartu tidak terdaftar']);
                return;
            }
            $nim = $siswa['nim'];

            // 2. Cek status terakhir di tbl_izin_keluar hari ini
            // Cari data terakhir hari ini yang statusnya '0' (sedang keluar)
            $today = date('Y-m-d');
            $this->db->where('nim', $nim);
            $this->db->where('tanggal', $today);
            $this->db->where('status', '0'); // Sedang keluar
            $ongoing = $this->db->get('tbl_izin_keluar')->row();

            $action = '';
            $data_resp = [];

            if ($ongoing) {
                // --- SISWA SEDANG KELUAR -> BERARTI INI 'KEMBALI' ---
                $action = 'kembali';
                $jam_kembali = date('H:i:s');

                // Proses Foto Kembali
                $foto_name_kembali = null;
                if (!empty($foto_base64)) {
                    $image_parts = explode(";base64,", $foto_base64);
                    if (count($image_parts) >= 2) {
                        $image_base64 = base64_decode($image_parts[1]);
                        $foto_name_kembali = 'izin_kembali_' . $nim . '_' . date('YmdHis') . '.png';
                        $upload_path = FCPATH . 'assets/uploads/izin_keluar/';

                        // Buat folder jika belum ada
                        if (!is_dir($upload_path)) {
                            mkdir($upload_path, 0777, true);
                        }

                        file_put_contents($upload_path . $foto_name_kembali, $image_base64);
                    }
                }

                $update_data = [
                    'jam_kembali' => $jam_kembali,
                    'status' => '1', // Sudah kembali
                    'foto_kembali' => $foto_name_kembali
                ];

                $this->db->where('id', $ongoing->id);
                $this->db->update('tbl_izin_keluar', $update_data);

                $data_resp = [
                    'jam_keluar' => $ongoing->jam_keluar,
                    'jam_kembali' => $jam_kembali,
                    'foto_kembali' => $foto_name_kembali
                ];

            } else {
                // --- SISWA BELUM KELUAR (ATAU SUDAH KEMBALI SEBELUMNYA) -> BERARTI INI 'IZIN KELUAR' ---
                $action = 'keluar';
                $jam_keluar = date('H:i:s');

                // Proses Foto
                $foto_name = null;
                if (!empty($foto_base64)) {
                    $image_parts = explode(";base64,", $foto_base64);
                    if (count($image_parts) >= 2) {
                        $image_base64 = base64_decode($image_parts[1]);
                        $foto_name = 'izin_' . $nim . '_' . date('YmdHis') . '.png';
                        $upload_path = FCPATH . 'assets/uploads/izin_keluar/';

                        // Buat folder jika belum ada (dan belum pernah dibuat sebelumnya)
                        if (!is_dir($upload_path)) {
                            mkdir($upload_path, 0777, true);
                        }

                        file_put_contents($upload_path . $foto_name, $image_base64);
                    }
                }

                $insert_data = [
                    'nim' => $nim,
                    'tanggal' => $today,
                    'jam_keluar' => $jam_keluar,
                    'status' => '0', // Sedang keluar
                    'foto_keluar' => $foto_name
                ];

                $this->db->insert('tbl_izin_keluar', $insert_data);

                $data_resp = [
                    'jam_keluar' => $jam_keluar,
                    'foto' => $foto_name
                ];
            }

            echo json_encode([
                'success' => true,
                'action' => $action,
                'siswa' => [
                    'nama' => $siswa['nama'],
                    'nim' => $nim,
                    'kelas' => $siswa['rombel_nama']
                ],
                'izin' => $data_resp
            ]);

        } catch (Exception $e) {
            log_message('error', 'API Izin Keluar Error: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()]);
        }
    }

    /**
     * API Get Recent Izin Keluar (AJAX)
     */
    public function api_get_recent_izin()
    {
        header('Content-Type: application/json');

        $today = date('Y-m-d');

        // Stats
        $this->db->where('tanggal', $today);
        $this->db->where('status', '0');
        $sedang_keluar = $this->db->count_all_results('tbl_izin_keluar');

        $this->db->where('tanggal', $today);
        $this->db->where('status', '1');
        $sudah_kembali = $this->db->count_all_results('tbl_izin_keluar');

        // Recent Data (Join with Siswa & Rombel)
        $this->db->select('ik.*, s.nama, r.rombel_nama as kelas');
        $this->db->from('tbl_izin_keluar ik');
        $this->db->join('tbl_siswa s', 's.nim = ik.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('ik.tanggal', $today);
        $this->db->order_by('ik.jam_keluar', 'DESC'); // Tampilkan yang terbaru keluar
        $this->db->limit(10);
        $recent = $this->db->get()->result();

        echo json_encode([
            'stats' => [
                'sedang_keluar' => $sedang_keluar,
                'sudah_kembali' => $sudah_kembali
            ],
            'recent' => $recent
        ]);
    }

    /**
     * Halaman absensi untuk admin/guru (dengan statistik lengkap)
     */
    public function admin()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('absensi'); // Redirect ke public absensi
            return;
        }

        // Ambil statistik absensi hari ini
        $tanggal = date('Y-m-d');
        $statistik = $this->Absensi_model->get_statistik_absen_hari_ini($tanggal);

        // Ambil absensi terbaru (10 terakhir)
        $absen_terbaru = $this->Absensi_model->get_absen_terbaru(10);

        $data = array(
            'statistik' => $statistik,
            'absen_terbaru' => $absen_terbaru,
            'tanggal' => $tanggal,
            'is_public' => false
        );

        $this->load->view('head', $data);
        $this->load->view('absensi', $data);
        $this->load->view('footer', $data);
    }

    /**
     * API Endpoint untuk RFID Reader (POST)
     * Endpoint ini dipanggil oleh RFID reader hardware
     * PUBLIC ACCESS - Tidak perlu login
     */
    public function api_rfid_scan()
    {
        // Enable error reporting explicitly to debug 500 error
        error_reporting(E_ALL);
        ini_set('display_errors', 0);

        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        try {
            // Blokir hari libur (Sabtu = 6, Minggu = 7)
            if (date('N') >= 6) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Sistem absensi tidak aktif pada hari Sabtu dan Minggu.'
                ]);
                return;
            }

            // Terima data dari RFID reader
            $post_rfid = $this->input->post('rfid');
            $rfid = ($post_rfid !== NULL) ? $post_rfid : $this->input->get('rfid');
            $foto_base64 = $this->input->post('foto'); // Terima foto base64

            if (empty($rfid)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'RFID tidak ditemukan'
                ));
                return;
            }

            // Cek apakah RFID terdaftar
            $siswa = $this->Absensi_model->cek_nim($rfid);

            if (!$siswa) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Kartu tidak terdaftar',
                    'rfid' => $rfid
                ));
                return;
            }

            $nim = $siswa['nim'];
            $tanggal = date('Y-m-d');
            $jam = date('H:i:s');

            // Cek apakah sudah absen hari ini
            $cekabsen = $this->Absensi_model->cek_absen($nim, $tanggal);

            $foto_siswa = (!empty($siswa['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $siswa['foto']))
                ? base_url('assets/foto_siswa/' . $siswa['foto'])
                : base_url('assets/foto_siswa/default.png');

            if ($cekabsen) {
                echo json_encode(array(
                    'success' => false,
                    'is_already' => true,
                    'message' => 'Siswa sudah absen hari ini pukul ' . date('H:i', strtotime($cekabsen['jam'])),
                    'siswa' => array(
                        'nama' => isset($siswa['nama']) ? $siswa['nama'] : '-',
                        'nim' => $nim,
                        'kelas' => isset($siswa['rombel_nama']) ? $siswa['rombel_nama'] : '-',
                        'foto' => $foto_siswa
                    ),
                    'absen_sebelumnya' => array(
                        'tanggal' => $cekabsen['tanggal'],
                        'jam' => $cekabsen['jam'],
                        'status' => isset($cekabsen['keterangan']) ? $cekabsen['keterangan'] : 'hadir'
                    )
                ));
                return;
            }

            // Proses Foto
            $foto_name = null;
            if (!empty($foto_base64)) {
                // Hapus header base64 (data:image/png;base64,)
                $image_parts = explode(";base64,", $foto_base64);

                if (count($image_parts) >= 2) {
                    $image_base64 = base64_decode($image_parts[1]);
                    $foto_name = 'absensi_' . $nim . '_' . date('YmdHis') . '.png';
                    $upload_path = FCPATH . 'assets/uploads/absensi/';

                    if (!is_dir($upload_path)) {
                        if (!mkdir($upload_path, 0777, true)) {
                            throw new Exception("Gagal membuat folder upload: " . $upload_path);
                        }
                    }

                    if (file_put_contents($upload_path . $foto_name, $image_base64) === false) {
                        throw new Exception("Gagal menyimpan file foto at: " . $upload_path);
                    }
                }
            }

            // Tentukan status (kesiangan jika > 06:31:00)
            $jam_masuk = strtotime('06:31:00');
            $jam_absen = strtotime($jam);
            $status = ($jam_absen > $jam_masuk) ? 'kesiangan' : 'hadir';

            // Input absensi
            $data_absen = array(
                'nim' => $nim,
                'tanggal' => $tanggal,
                'jam' => $jam,
                'keterangan' => $status,
                'foto' => $foto_name
            );

            $this->db->db_debug = FALSE;
            $result = $this->db->insert('absensi_siswa', $data_absen);
            $db_error = $this->db->error();
            $this->db->db_debug = TRUE;

            if ($result) {
                // Buat notifikasi untuk siswa dan orang tua
                $this->Notifikasi_model->buat_notifikasi_absen($nim, $status, $jam);

                echo json_encode(array(
                    'success' => true,
                    'message' => ($status == 'kesiangan') ? 'Absen Masuk Tercatat (Kesiangan)' : 'Absensi Berhasil (Tepat Waktu)',
                    'siswa' => array(
                        'nama' => isset($siswa['nama']) ? $siswa['nama'] : '-',
                        'nim' => $nim,
                        'kelas' => isset($siswa['rombel_nama']) ? $siswa['rombel_nama'] : '-',
                        'foto' => $foto_siswa
                    ),
                    'absen' => array(
                        'tanggal' => $tanggal,
                        'jam' => $jam,
                        'status' => $status,
                        'foto' => $foto_name
                    )
                ));
            } else {
                $db_error = $this->db->error();
                throw new Exception("Database Error: " . $db_error['message']);
            }

        } catch (Exception $e) {
            // Log the actual error
            log_message('error', 'API RFID Error: ' . $e->getMessage());

            // Jangan set 500, karena bisa jadi Apache/server meninmpa output dengan HTML error page
            // http_response_code(500); 

            echo json_encode(array(
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ));
        }
    }

    /**
     * Input absensi manual (untuk form)
     * PUBLIC ACCESS - Tidak perlu login
     */
    function input_absen_harian()
    {
        // Public access - tidak perlu cek login

        // Blokir input harian saat hari libur (Sabtu & Minggu)
        if (date('N') >= 6) {
            $this->session->set_flashdata('error', 'Hari libur. Absensi manual dinonaktifkan.');
            redirect('absensi');
            return;
        }

        $rfid = $this->input->post('rfid');

        if (empty($rfid)) {
            $this->session->set_flashdata('error', 'RFID tidak boleh kosong');
            redirect('absensi');
            return;
        }

        // Cek RFID
        $ceknim = $this->Absensi_model->cek_nim($rfid);
        $nim = $ceknim ? $ceknim['nim'] : null;

        if (!$nim) {
            $this->session->set_flashdata('error', 'Kartu tidak terdaftar');
            redirect('absensi');
            return;
        }

        $siswa = $this->Absensi_model->get_siswa_by_nim($nim);
        $cekabsen = $this->Absensi_model->cek_absen($nim, date('Y-m-d'));

        if ($cekabsen) {
            $this->session->set_flashdata('error', 'Siswa sudah absen hari ini.');
            redirect('absensi');
            return;
        }

        // Tentukan status (kesiangan jika > 06:31:00)
        $jam = date('H:i:s');
        $jam_masuk = strtotime('06:31:00');
        $jam_absen = strtotime($jam);
        $status = ($jam_absen > $jam_masuk) ? 'kesiangan' : 'hadir';

        $data = array(
            'nim' => $nim,
            'tanggal' => date('Y-m-d'),
            'jam' => $jam,
            'keterangan' => $status
        );

        if ($this->db->insert('absensi_siswa', $data)) {
            // Buat notifikasi
            $this->Notifikasi_model->buat_notifikasi_absen($nim, $status, $jam);

            $this->session->set_flashdata('success', 'Absen berhasil diinput.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan absensi.');
        }

        redirect('absensi');
    }

    /**
     * Rekap absensi
     */
    function rekap_absensi()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : date('Y-m-d');
        $data['absensi'] = $this->Absensi_model->get_absen_by_tanggal($tanggal);
        $data['tanggal'] = $tanggal;
        $data['statistik'] = $this->Absensi_model->get_statistik_absen_hari_ini($tanggal);

        $this->load->view('head', $data);
        $this->load->view('rekap_absensi', $data);
        $this->load->view('footer', $data);
    }

    /**
     * API untuk get notifikasi real-time (AJAX)
     */
    public function get_notifikasi_realtime()
    {
        header('Content-Type: application/json');

        $nim = $this->input->get('nim');
        $get_tipe = $this->input->get('tipe');
        $tipe = ($get_tipe !== NULL) ? $get_tipe : 'absen_masuk'; // siswa atau ortu

        if (empty($nim)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'NIM tidak ditemukan'
            ));
            return;
        }

        $notifikasi = $this->Notifikasi_model->get_notifikasi_unread($nim, $tipe);

        echo json_encode(array(
            'success' => true,
            'notifikasi' => $notifikasi,
            'count' => count($notifikasi)
        ));
    }

    /**
     * API untuk pencarian siswa (Fallback Kiosk Gerbang jika kartu tertinggal)
     */
    public function api_search_siswa()
    {
        header('Content-Type: application/json');
        $keyword = trim($this->input->get('keyword'));
        if (empty($keyword) || strlen($keyword) < 2) {
            echo json_encode([]);
            return;
        }

        $this->db->select('s.nim, s.nama, s.foto, r.rombel_nama as kelas');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->group_start();
        $this->db->like('s.nama', $keyword);
        $this->db->or_like('s.nim', $keyword);
        $this->db->group_end();
        $this->db->where('s.status', '1');
        $this->db->limit(10);
        $results = $this->db->get()->result();

        $data = [];
        foreach ($results as $row) {
            $foto_url = (!empty($row->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $row->foto))
                ? base_url('assets/foto_siswa/' . $row->foto)
                : base_url('assets/foto_siswa/default.png');
            $data[] = [
                'nim' => $row->nim,
                'nama' => $row->nama,
                'kelas' => $row->kelas ?: '-',
                'foto' => $foto_url
            ];
        }

        echo json_encode($data);
    }

    /**
     * API untuk polling statistik & riwayat terbaru absensi hari ini
     */
    public function api_get_stats()
    {
        header('Content-Type: application/json');
        $tanggal = date('Y-m-d');
        $statistik = $this->Absensi_model->get_statistik_absen_hari_ini($tanggal);
        $absen_terbaru = $this->Absensi_model->get_absen_terbaru(10);

        echo json_encode([
            'success' => true,
            'tanggal' => $tanggal,
            'statistik' => $statistik,
            'recent' => $absen_terbaru
        ]);
    }
}
