<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Output $output
 * @property CI_DB_query_builder $db
 * @property CI_Router $router
 * @property CI_URI $uri
 * @property CI_Form_validation $form_validation
 * @property Siswa_model $Siswa_model
 * @property Surat_model $Surat_model
 * @property Pelanggaran_model $Pelanggaran_model
 * @property Sekolah_model $Sekolah_model
 * @property Dompdf_library $dompdf_library
 */
class Surat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
        $this->load->model('Siswa_model');
        $this->load->model('Surat_model');
        $this->load->model('Pelanggaran_model');

        // Cek login untuk method yang memerlukan autentikasi
        $user_id = $this->session->userdata('user_id');
        $level = $this->session->userdata('level');

        // Method yang bisa diakses tanpa login (jika ada)
        $public_methods = ['cek_rfid', 'pengajuan_public', 'simpan_pengajuan_public', 'search_siswa_public'];

        // Jika bukan method public dan belum login, redirect ke auth
        if (!in_array($this->router->method, $public_methods) && !$user_id) {
            redirect('auth');
        }
    }

    public function izin_masuk()
    {
        $data = array(
            'judul' => 'Izin Masuk',
            'siswa' => $this->Siswa_model->get_all_siswa()->result(),
        );

        $this->load->view('head');
        $this->load->view('izin_masuk');
        $this->load->view('footer');
    }

    public function input_surat_izin()
    {
        $this->load->model('Pelanggaran_model');
        $data['siswa'] = $this->Pelanggaran_model->get_all_siswa()->result();
        $this->load->view('head', $data);
        $this->load->view('input_surat_izin', $data);
        $this->load->view('footer', $data);
    }

    public function proses_surat_izin()
    {
        $nim = $this->input->post('nim');
        $this->load->model('Pelanggaran_model');
        $siswa = $this->Pelanggaran_model->get_siswa_by_nim($nim);
        
        // Ensure $siswa is always an array for the view
        if (!is_array($siswa)) {
            $siswa = [$siswa];
        }

        $data = [
            'siswa_list' => $siswa,
            'is_multi' => count($siswa) > 1
        ];
        $this->load->view('head', $data);
        $this->load->view('form_alasan_izin', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_surat_izin()
    {
        $nims = $this->input->post('nim');
        $alasan = $this->input->post('alasan');
        $tanggal = $this->input->post('tanggal_absen');
        $keterangan_absen = $this->input->post('keterangan_absen');
        $format_cetak = $this->input->post('format_cetak');
        if (empty($format_cetak)) {
            $format_cetak = ($keterangan_absen == 'd') ? 'a4' : 'thermal';
        }

        if (!is_array($nims)) {
            $nims = [$nims];
        }

        $batch_id = null;
        if (count($nims) > 1) {
            $batch_id = 'BATCH_' . date('YmdHis') . '_' . uniqid();
        }

        foreach ($nims as $nim) {
            $data = [
                'nis' => $nim,
                'tanggal_absen' => $tanggal,
                'keterangan_absen' => $keterangan_absen,
                'alasan' => $alasan,
                'waktu_absen' => date('Y-m-d H:i:s'),
                'batch_id' => $batch_id
            ];
            $this->db->insert('tbl_absen', $data);
        }

        $query_str = '?format=' . urlencode($format_cetak);

        // Redirect to print page
        if (count($nims) == 1) {
            redirect('surat/cetak_surat_izin_keluar/' . $nims[0] . $query_str);
        } else {
            // Redirect to batch print for direct input
            redirect('surat/cetak_surat_izin_batch/' . $batch_id . $query_str);
        }
    }

    public function izin_keluar()
    {
        // $data['izin_keluar'] = $this->Surat_model->get_izin_keluar();
        $data = array(
            'judul' => 'Izin Keluar',
            'siswa' => $this->Siswa_model->get_all_siswa_aktif()->result(),
            'izin_keluar' => $this->Surat_model->get_izin_keluar()->result(),
        );

        $data['is_admin'] = $this->session->userdata('level') == 'administrator';

        $this->load->view('head');
        $this->load->view('izin_keluar', $data);
        $this->load->view('footer');
    }

    public function rekap_izin()
    {
        $tanggal_hari_ini = date('Y-m-d');
        $data = array(
            'judul' => 'Rekap Izin Hari Ini',
            'rekap_izin' => $this->Surat_model->get_rekap_izin($tanggal_hari_ini)->result(),
        );

        $this->load->view('head');
        $this->load->view('rekap_izin', $data);
        $this->load->view('footer');
    }

    public function print_surat_izin($id)
    {
        $siswa = $this->Surat_model->get_izin_by_id($id)->row_array();

        if (empty($siswa)) {
            show_404();
        }

        // Map database fields to view expectations if necessary
        // The view expects 'waktu_absen' but model might return 'tanggal_absen'
        if (isset($siswa['tanggal_absen']) && empty($siswa['waktu_absen'])) {
            $siswa['waktu_absen'] = $siswa['tanggal_absen'] . ' ' . date('H:i:s');
        }

        $sekolah = $this->db->get('tbl_sekolah')->row_array();
        $format = $this->input->get('format');
        if (empty($format)) {
            $format = (@$siswa['keterangan_absen'] == 'd') ? 'a4' : 'thermal';
        }

        $data = [
            'siswa' => $siswa,
            'sekolah' => $sekolah,
            'format' => $format
        ];

        $this->load->view('surat_izin_keluar', $data);
    }

    function action_izin_keluar()
    {
        $this->load->model('Surat_model');
        $siswa_id = $this->input->post('nim');
        $tanggal = $this->input->post('tanggal_izin');
        $keterangan = $this->input->post('keterangan_absen');
        $alasan = $this->input->post('alasan');
        $waktu_keluar = date('Y-m-d H:i:s');

        // Validasi input
        if (empty($siswa_id) || empty($tanggal) || empty($alasan)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi.');
            redirect('surat/izin_keluar');
        }

        // Cek apakah siswa sudah absen hari ini
        $cek_absen = $this->Surat_model->get_izin_keluar_siswa($siswa_id, $tanggal, $keterangan);
        if ($cek_absen->num_rows() > 0) {
            $this->session->set_flashdata('error', 'Siswa sudah mengajukan izin keluar hari ini.');
            redirect('surat/izin_keluar');
        }
        // Simpan data izin keluar
        $data = array(
            'nis' => $siswa_id,
            'waktu_absen' => $waktu_keluar,
            'keterangan_absen' => $keterangan,
            'alasan' => $alasan,
        );


        if ($this->Surat_model->insert_izin_keluar($data)) {
            $this->session->set_flashdata('success', 'Izin keluar cek_rfid disimpan.');
            redirect('surat/cetak_surat_izin_keluar/' . $siswa_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan izin keluar.');
            redirect('surat/izin_keluar');
        }
    }

    function action_izin_masuk()
    {
        $this->load->model('Surat_model');
        $siswa_id = $this->input->post('nim');
        $tanggal = date('Y-m-d');
        $keterangan = 'k';
        $alasan = 'kesiangan';
        $waktu_keluar = date('Y-m-d H:i:s');
        // $guru_nip       = $this->session->userdata('guru_nip');
        $guru_nip = 'rizalkusnandar';
        $pelanggaran_id = "53";

        // Validasi input
        if (empty($siswa_id) || empty($tanggal) || empty($alasan)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi.');
            redirect('surat/izin_keluar');
        }

        // Simpan data izin keluar
        $data = array(
            'nis' => $siswa_id,
            'waktu_absen' => $waktu_keluar,
            'keterangan_absen' => $keterangan,
            'alasan' => $alasan,
        );

        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $pelanggan = array(
            'nim' => $siswa_id,
            'pelanggaran_tgl' => $tanggal,
            'pelanggaran_id' => $pelanggaran_id,
            'guru_nip' => $guru_nip,
        );
        if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa')) {
            $pelanggan['semester'] = get_semester_aktif($this);
        }

        if ($this->Surat_model->insert_izin_keluar($data)) {
            // Simpan data pelanggaran siswa
            $this->db->insert('tbl_pelanggaran_siswa', $pelanggan);
            // Redirect ke halaman sukses untuk SweetAlert
            redirect('surat/success_izin_masuk/' . $siswa_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan izin keluar.');
            redirect('surat/izin_keluar');
        }
    }

    public function cetak_surat_izin_keluar($nim)
    {
        $siswa = $this->Surat_model->get_izin_keluar_siswa($nim)->row_array();
        $sekolah = $this->db->get('tbl_sekolah')->row_array();
        $format = $this->input->get('format');
        if (empty($format)) {
            $format = (@$siswa['keterangan_absen'] == 'd') ? 'a4' : 'thermal';
        }

        $data = array(
            'siswa' => $siswa,
            'sekolah' => $sekolah,
            'format' => $format
        );
        $this->load->view('surat_izin_keluar', $data);
    }

    /**
     * Cetak surat izin dari pengajuan yang sudah di-approve
     */
    public function cetak_surat_izin_pengajuan($id)
    {
        // Ambil data pengajuan berdasarkan ID
        $pengajuan = $this->Surat_model->get_pengajuan_izin_by_id($id);

        if (!$pengajuan) {
            show_error('Data pengajuan tidak ditemukan.');
            return;
        }

        // Cek apakah pengajuan sudah di-approve
        if ($pengajuan->status_approval != 'approved') {
            show_error('Pengajuan belum disetujui. Tidak dapat mencetak surat izin.');
            return;
        }

        // Jika ada batch_id, redirect ke method cetak batch
        if (!empty($pengajuan->batch_id)) {
            $format_param = $this->input->get('format') ? '?format=' . $this->input->get('format') : '';
            redirect('surat/cetak_surat_izin_pengajuan_batch/' . $pengajuan->batch_id . $format_param);
            return;
        }

        // Format data untuk view surat_izin_keluar
        // Pastikan format sesuai dengan yang diharapkan view
        // Jika waktu_absen tidak ada, gunakan tanggal_absen dengan waktu default
        if (!empty($pengajuan->waktu_absen)) {
            $waktu_absen = $pengajuan->waktu_absen;
        } else {
            // Gunakan tanggal_absen dengan waktu saat ini
            $waktu_absen = $pengajuan->tanggal_absen . ' ' . date('H:i:s');
        }

        $sekolah = $this->db->get('tbl_sekolah')->row_array();
        $format = $this->input->get('format');
        if (empty($format)) {
            $format = (@$pengajuan->keterangan_absen == 'd') ? 'a4' : 'thermal';
        }

        $data = array(
            'siswa' => array(
                'nama' => $pengajuan->nama,
                'nim' => $pengajuan->nim,
                'rombel_nama' => $pengajuan->rombel_nama,
                'keterangan_absen' => $pengajuan->keterangan_absen,
                'alasan' => $pengajuan->alasan,
                'waktu_absen' => $waktu_absen,
                'tanggal_absen' => $pengajuan->tanggal_absen
            ),
            'sekolah' => $sekolah,
            'format' => $format
        );

        $this->load->view('surat_izin_keluar', $data);
    }

    /**
     * Cetak surat izin untuk batch (multiple siswa)
     */
    public function cetak_surat_izin_pengajuan_batch($batch_id = null)
    {
        // Jika batch_id dari URL segment
        if (empty($batch_id)) {
            $batch_id = $this->uri->segment(3);
        }

        // Decode URL jika perlu
        $batch_id = urldecode($batch_id);

        // Validasi batch_id
        if (empty($batch_id)) {
            show_error('Batch ID tidak ditemukan.');
            return;
        }

        // Ambil semua pengajuan dalam batch
        $pengajuan_list = $this->Surat_model->get_pengajuan_izin_by_batch($batch_id);

        if (empty($pengajuan_list)) {
            show_error('Data pengajuan tidak ditemukan untuk Batch ID: ' . htmlspecialchars($batch_id) . '. Pastikan batch_id sudah tersimpan dengan benar di database.');
            return;
        }

        // Cek apakah semua pengajuan sudah di-approve
        foreach ($pengajuan_list as $p) {
            if ($p->status_approval != 'approved') {
                show_error('Pengajuan belum disetujui. Tidak dapat mencetak surat izin.');
                return;
            }
        }

        // Format data untuk view - ambil data dari pengajuan pertama (semua dalam batch memiliki data yang sama)
        $first_pengajuan = $pengajuan_list[0];

        if (!empty($first_pengajuan->waktu_absen)) {
            $waktu_absen = $first_pengajuan->waktu_absen;
        } else {
            $waktu_absen = $first_pengajuan->tanggal_absen . ' ' . date('H:i:s');
        }

        // Buat list siswa dari semua pengajuan dalam batch
        $siswa_list = [];
        foreach ($pengajuan_list as $p) {
            $siswa_list[] = [
                'nama' => isset($p->nama) ? $p->nama : '-',
                'nim' => isset($p->nim) ? $p->nim : '-',
                'rombel_nama' => isset($p->rombel_nama) ? $p->rombel_nama : '-'
            ];
        }

        $sekolah = $this->db->get('tbl_sekolah')->row_array();
        $format = $this->input->get('format');
        if (empty($format)) {
            $format = (@$first_pengajuan->keterangan_absen == 'd') ? 'a4' : 'thermal';
        }

        $data = [
            'siswa_list' => $siswa_list,
            'tanggal_absen' => $first_pengajuan->tanggal_absen,
            'keterangan_absen' => $first_pengajuan->keterangan_absen,
            'alasan' => $first_pengajuan->alasan,
            'waktu_absen' => $waktu_absen,
            'is_batch' => true,
            'sekolah' => $sekolah,
            'format' => $format
        ];

        $this->load->view('surat_izin_keluar_batch', $data);
    }

    /**
     * Cetak surat izin batch (Direct Input)
     */
    public function cetak_surat_izin_batch($batch_id)
    {
        $this->load->model('Surat_model');
        $absen_list = $this->Surat_model->get_absen_by_batch($batch_id);

        if (empty($absen_list)) {
            show_error('Data batch tidak ditemukan.');
            return;
        }

        $first = $absen_list[0];
        $sekolah = $this->db->get('tbl_sekolah')->row_array();
        $format = $this->input->get('format');
        if (empty($format)) {
            $format = (@$first->keterangan_absen == 'd') ? 'a4' : 'thermal';
        }
        
        $siswa_list = [];
        foreach ($absen_list as $a) {
            $siswa_list[] = [
                'id' => $a->id,
                'nama' => $a->nama,
                'nim' => $a->nim,
                'rombel_nama' => $a->rombel_nama
            ];
        }

        $data = [
            'siswa_list' => $siswa_list,
            'tanggal_absen' => $first->tanggal_absen,
            'keterangan_absen' => $first->keterangan_absen,
            'alasan' => $first->alasan,
            'waktu_absen' => $first->waktu_absen,
            'is_batch' => true,
            'sekolah' => $sekolah,
            'format' => $format
        ];

        $this->load->view('surat_izin_keluar_batch', $data);
    }

    public function cetak_surat_izin_masuk($nim)
    {
        $data = array(
            'siswa' => $this->Surat_model->get_izin_keluar_siswa($nim)->row_array(),
        );
        // $this->load->view('head');
        $this->load->view('surat_izin_masuk', $data);
        // $this->load->view('footer');
    }

    public function cek_rfid()
    {
        $rfid = $this->input->post('rfid');
        $hasil_rfid = null;
        if ($rfid) {
            $siswa = $this->db->get_where('tbl_siswa', ['rfid' => $rfid])->row_array();
            if (!$siswa) {
                $this->session->set_flashdata('error', 'Kode Kartu RFID Anda tidak ditemukan!, silahkan hubungi guru BP atau wali kelas Anda.');
                redirect('home');
            }
            $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $siswa['rombel_id']])->row_array();
            // Contoh logika cek kesiangan (jam_masuk dan batas_jam bisa disesuaikan)
            $jam_masuk = date('H:i:s');
            $batas_jam = '06:45:00';
            $hasil_rfid = [
                'nim' => $siswa['nim'],
                'nama' => $siswa['nama'],
                'rombel_nama' => $rombel['rombel_nama'],
                'jam_masuk' => $jam_masuk,
                'batas_jam' => $batas_jam,
                // 'kesiangan'     => ($jam_masuk > $batas_jam)
            ];
        }
        $data = [
            'siswa' => $this->Siswa_model->get_all_siswa()->result(),
            'hasil_rfid' => $hasil_rfid
        ];
        $this->load->view('head');
        $this->load->view('izin_masuk', $data);
        $this->load->view('footer');
    }

    public function success_izin_masuk($nim)
    {
        $data = ['nim' => $nim];
        $this->load->view('head');
        $this->load->view('success_izin_masuk', $data);
        $this->load->view('footer');
    }

    public function input_kesiangan()
    {
        $this->load->model('Pelanggaran_model');
        $data['siswa'] = $this->Pelanggaran_model->get_all_siswa()->result();
        $this->load->view('head', $data);
        $this->load->view('input_kesiangan', $data);
        $this->load->view('footer', $data);
    }

    public function proses_kesiangan()
    {
        $nims = $this->input->post('nim'); // Sekarang menerima array
        if (!is_array($nims)) {
            $nims = [$nims]; // Fallback jika hanya 1
        }
        
        $this->load->model('Pelanggaran_model');
        $pelanggaran_id = 53; // ID pelanggaran untuk kesiangan
        $tanggal = date('Y-m-d');
        $guru_nip = $this->session->userdata('username');
        $berhasil = 0;

        foreach ($nims as $nim) {
            // Cek apakah sudah ada pelanggaran kesiangan hari ini
            $this->db->where(['nim' => $nim, 'pelanggaran_id' => $pelanggaran_id, 'pelanggaran_tgl' => $tanggal]);
            $sudah_ada = $this->db->get('tbl_pelanggaran_siswa')->num_rows() > 0;
            if (!$sudah_ada) {
                $this->load->helper('semester');
                $this->load->model('Pelanggaran_model');
                $data_insert = [
                    'nim' => $nim,
                    'pelanggaran_id' => $pelanggaran_id,
                    'pelanggaran_tgl' => $tanggal,
                    'guru_nip' => $guru_nip,
                    'update_data' => date('Y-m-d H:i:s')
                ];
                if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa')) {
                    $data_insert['semester'] = get_semester_aktif($this);
                }

                $insert_absen = [
                    'nis' => $nim,
                    'tanggal_absen' => $tanggal,
                    'keterangan_absen' => 'k',
                    'alasan' => 'kesiangan',
                ];

                $this->db->insert('tbl_pelanggaran_siswa', $data_insert);
                $this->db->insert('tbl_absen', $insert_absen);
                $berhasil++;
            }
        }

        if ($berhasil > 0) {
            $this->session->set_flashdata('success', "$berhasil siswa berhasil dicatat kesiangan!");
        } else {
            $this->session->set_flashdata('info', "Siswa yang dipilih sudah tercatat kesiangan hari ini.");
        }
        
        redirect('surat/input_kesiangan');
    }

    public function cetak_surat_izin_masuk_kesiangan($nim)
    {
        $this->load->model('Surat_model');
        $data = array(
            'siswa' => $this->Surat_model->get_izin_masuk($nim)->row_array(),
        );
        $this->load->view('surat_izin_masuk', $data);
    }

    public function cetak_surat_izin_keluar_manual($nim)
    {
        $this->load->model('Surat_model');
        $data = array(
            'siswa' => $this->Surat_model->get_izin_keluar_siswa($nim)->row_array(),
        );
        $this->load->view('surat_izin_keluar', $data);
    }

    public function rekap_kesiangan()
    {
        $filters = $this->_parse_kesiangan_filters();
        $export = $this->input->get('export', TRUE);

        if ($export === 'excel') {
            $this->_export_kesiangan_excel($filters);
            return;
        }
        if ($export === 'pdf') {
            $this->_render_rekap_kesiangan_pdf($filters);
            return;
        }

        $rekap_per_kelas = $this->Pelanggaran_model->get_rekap_kesiangan_per_kelas(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $filters['rombel_id']
        )->result();

        $ringkasan_global = $this->Pelanggaran_model->get_ringkasan_kesiangan_global(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $filters['rombel_id']
        );

        $top_siswa_kesiangan = $this->Pelanggaran_model->get_rekap_kesiangan_per_siswa(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $filters['rombel_id'],
            30
        )->result();

        $tren_bulanan = $this->Pelanggaran_model->get_tren_kesiangan_bulanan(
            $filters['tahun'] === 'semua' ? date('Y') : $filters['tahun'],
            $filters['semester'],
            $filters['rombel_id']
        );

        $rombel_list = $this->Pelanggaran_model->get_rombel_aktif_list();
        $selected_rombel_nama = '';
        if (!empty($filters['rombel_id'])) {
            foreach ($rombel_list as $rb) {
                if ((int) $rb->rombel_id === (int) $filters['rombel_id']) {
                    $selected_rombel_nama = $rb->rombel_nama;
                    break;
                }
            }
        }

        $data = array(
            'judul' => 'Rekap Kesiangan per Kelas',
            'rekap_kesiangan_per_kelas' => $rekap_per_kelas,
            'ringkasan_global' => $ringkasan_global,
            'top_siswa_kesiangan' => $top_siswa_kesiangan,
            'tren_bulanan' => $tren_bulanan,
            'tahun_list' => $this->Pelanggaran_model->get_tahun_kesiangan_tersedia(),
            'rombel_list' => $rombel_list,
            'bulan_list' => $this->_get_nama_bulan_map(),
            'tahun' => $filters['tahun'],
            'semester' => $filters['semester'],
            'bulan' => $filters['bulan'],
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
            'rombel_id' => $filters['rombel_id'],
            'selected_rombel_nama' => $selected_rombel_nama,
            'periode_label' => $filters['periode_label'],
            'filter_query' => $filters['filter_query'],
        );

        $this->load->view('head', $data);
        $this->load->view('rekap_kesiangan', $data);
        $this->load->view('footer', $data);
    }

    public function cetak_rekap_kesiangan_pdf()
    {
        $filters = $this->_parse_kesiangan_filters();
        $this->_render_rekap_kesiangan_pdf($filters);
    }

    public function detail_kesiangan_kelas($rombel_id = null)
    {
        if (empty($rombel_id) || !is_numeric($rombel_id)) {
            $this->session->set_flashdata('error', 'Kelas tidak valid.');
            redirect('surat/rekap_kesiangan');
            return;
        }

        $rombel_id = (int) $rombel_id;
        $filters = $this->_parse_kesiangan_filters($rombel_id);
        $export = $this->input->get('export', TRUE);

        if ($export === 'pdf') {
            $this->_render_rekap_kesiangan_pdf($filters, $rombel_id);
            return;
        }
        if ($export === 'excel') {
            $this->_export_kesiangan_excel($filters, $rombel_id);
            return;
        }

        $detail_kesiangan = $this->Pelanggaran_model->get_detail_kesiangan_per_kelas(
            $rombel_id,
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date']
        )->result();

        $rekap_siswa_kelas = $this->Pelanggaran_model->get_rekap_kesiangan_per_siswa(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $rombel_id,
            null
        )->result();

        $rombel_data = $this->db->select('r.rombel_nama, g.guru_namalengkap as nama_walikelas')
            ->from('tbl_rombel r')
            ->join('tbl_guru g', 'g.guru_id = r.walikelas_id', 'left')
            ->where('r.rombel_id', $rombel_id)
            ->get()
            ->row();

        $kesiangan_per_minggu = $this->Pelanggaran_model->get_kesiangan_per_minggu(
            $rombel_id,
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date']
        )->result();

        $data = array(
            'judul' => 'Detail Kesiangan per Kelas',
            'detail_kesiangan' => $detail_kesiangan,
            'rekap_siswa_kelas' => $rekap_siswa_kelas,
            'rombel_id' => $rombel_id,
            'rombel_nama' => $rombel_data ? $rombel_data->rombel_nama : '-',
            'nama_walikelas' => $rombel_data ? $rombel_data->nama_walikelas : '-',
            'tahun_list' => $this->Pelanggaran_model->get_tahun_kesiangan_tersedia(),
            'bulan_list' => $this->_get_nama_bulan_map(),
            'tahun' => $filters['tahun'],
            'semester' => $filters['semester'],
            'bulan' => $filters['bulan'],
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
            'periode_label' => $filters['periode_label'],
            'filter_query' => $filters['filter_query'],
            'kesiangan_per_minggu' => $kesiangan_per_minggu,
        );

        $this->load->view('head', $data);
        $this->load->view('detail_kesiangan_kelas', $data);
        $this->load->view('footer', $data);
    }

    public function cetak_detail_kesiangan_kelas_pdf($rombel_id = null)
    {
        if (empty($rombel_id) || !is_numeric($rombel_id)) {
            $this->session->set_flashdata('error', 'Kelas tidak valid.');
            redirect('surat/rekap_kesiangan');
            return;
        }

        $rombel_id = (int) $rombel_id;
        $filters = $this->_parse_kesiangan_filters($rombel_id);
        $this->_render_rekap_kesiangan_pdf($filters, $rombel_id);
    }

    private function _get_nama_bulan_map()
    {
        return array(
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        );
    }

    private function _valid_iso_date($val)
    {
        if ($val === NULL || $val === '') {
            return '';
        }
        $val = trim((string) $val);
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $val, $m)) {
            return '';
        }
        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]) ? $val : '';
    }

    private function _parse_kesiangan_filters($forced_rombel_id = null)
    {
        $raw_tahun = $this->input->get('tahun', TRUE);
        if ($raw_tahun === NULL || $raw_tahun === '') {
            $tahun = date('Y');
        } elseif ($raw_tahun === 'semua') {
            $tahun = 'semua';
        } elseif (preg_match('/^\d{4}$/', (string) $raw_tahun)) {
            $tahun = (string) $raw_tahun;
        } else {
            $tahun = date('Y');
        }

        $raw_semester = $this->input->get('semester', TRUE);
        if ($raw_semester === NULL || $raw_semester === '') {
            $bulan_now = (int) date('n');
            $semester = ($bulan_now >= 7) ? 'ganjil' : 'genap';
        } elseif (in_array($raw_semester, array('ganjil', 'genap', 'semua'), true)) {
            $semester = $raw_semester;
        } else {
            $semester = ((int) date('n') >= 7) ? 'ganjil' : 'genap';
        }

        $raw_bulan = $this->input->get('bulan', TRUE);
        $bulan = '';
        if ($raw_bulan !== NULL && $raw_bulan !== '' && is_numeric($raw_bulan)) {
            $b = (int) $raw_bulan;
            if ($b >= 1 && $b <= 12) {
                $bulan = (string) $b;
            }
        }

        $start_date = $this->_valid_iso_date($this->input->get('start_date', TRUE));
        $end_date = $this->_valid_iso_date($this->input->get('end_date', TRUE));
        if ($start_date !== '' && $end_date !== '' && $start_date > $end_date) {
            $tmp = $start_date;
            $start_date = $end_date;
            $end_date = $tmp;
        }

        $rombel_id = '';
        if ($forced_rombel_id !== null && is_numeric($forced_rombel_id)) {
            $rombel_id = (int) $forced_rombel_id;
        } else {
            $raw_rombel = $this->input->get('rombel_id', TRUE);
            if ($raw_rombel !== NULL && $raw_rombel !== '' && is_numeric($raw_rombel)) {
                $rombel_id = (int) $raw_rombel;
            }
        }

        $bulan_map = $this->_get_nama_bulan_map();
        if ($start_date !== '' && $end_date !== '') {
            $periode_label = date('d/m/Y', strtotime($start_date)) . ' s.d. ' . date('d/m/Y', strtotime($end_date));
        } elseif ($start_date !== '') {
            $periode_label = 'Mulai ' . date('d/m/Y', strtotime($start_date));
        } elseif ($end_date !== '') {
            $periode_label = 'Sampai ' . date('d/m/Y', strtotime($end_date));
        } elseif ($bulan !== '') {
            $nama_bulan = isset($bulan_map[(int) $bulan]) ? $bulan_map[(int) $bulan] : $bulan;
            $periode_label = ($tahun === 'semua')
                ? 'Bulan ' . $nama_bulan . ' (Semua Tahun)'
                : 'Bulan ' . $nama_bulan . ' ' . $tahun;
        } elseif ($tahun === 'semua') {
            $periode_label = ($semester === 'semua')
                ? 'Semua Periode'
                : 'Semua Tahun - Semester ' . ucfirst($semester);
        } else {
            $periode_label = ($semester === 'semua')
                ? 'Tahun ' . $tahun . ' (Ganjil & Genap)'
                : 'Semester ' . ucfirst($semester) . ' Tahun ' . $tahun;
        }

        $query_params = array(
            'tahun' => $tahun,
            'semester' => $semester,
        );
        if ($bulan !== '') {
            $query_params['bulan'] = $bulan;
        }
        if ($start_date !== '') {
            $query_params['start_date'] = $start_date;
        }
        if ($end_date !== '') {
            $query_params['end_date'] = $end_date;
        }
        if ($rombel_id !== '' && $forced_rombel_id === null) {
            $query_params['rombel_id'] = $rombel_id;
        }

        return array(
            'tahun' => $tahun,
            'semester' => $semester,
            'bulan' => $bulan,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'rombel_id' => $rombel_id,
            'periode_label' => $periode_label,
            'filter_query' => http_build_query($query_params),
        );
    }

    private function _encode_asset_base64($filename)
    {
        if (empty($filename)) {
            return '';
        }
        $path = FCPATH . 'assets/' . ltrim($filename, '/');
        if (!is_file($path)) {
            return '';
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : (($ext === 'gif') ? 'image/gif' : 'image/png');
        $raw = @file_get_contents($path);
        if ($raw === false) {
            return '';
        }
        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }

    private function _render_rekap_kesiangan_pdf($filters, $rombel_id_override = null)
    {
        $this->load->library('Dompdf_library');
        $this->load->model('Sekolah_model');

        $sekolah = $this->Sekolah_model->get_sekolah_data()->row();
        if (!$sekolah) {
            $sekolah = (object) $this->Sekolah_model->get_sekolah_data_default();
        }

        $tahun_ajaran_row = $this->db->get_where('tbl_tahunajaran', array('status' => 'aktif'))->row();
        $target_rombel = ($rombel_id_override !== null) ? (int) $rombel_id_override : $filters['rombel_id'];
        $mode = ($rombel_id_override !== null) ? 'kelas' : 'sekolah';

        $rekap_per_kelas = $this->Pelanggaran_model->get_rekap_kesiangan_per_kelas(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $target_rombel
        )->result();

        $ringkasan_global = $this->Pelanggaran_model->get_ringkasan_kesiangan_global(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $target_rombel
        );

        $siswa_limit = ($mode === 'kelas' || !empty($target_rombel)) ? null : 50;
        $rekap_per_siswa = $this->Pelanggaran_model->get_rekap_kesiangan_per_siswa(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $target_rombel,
            $siswa_limit
        )->result();

        $rombel_info = null;
        $kesiangan_per_minggu = array();
        $detail_kejadian = array();
        $include_detail = ($mode === 'kelas') || ($this->input->get('detail', TRUE) === '1');

        if ($mode === 'kelas') {
            $rombel_info = $this->db->select('r.rombel_id, r.rombel_nama, g.guru_namalengkap as nama_walikelas, g.guru_nip as nip_walikelas')
                ->from('tbl_rombel r')
                ->join('tbl_guru g', 'g.guru_id = r.walikelas_id', 'left')
                ->where('r.rombel_id', (int) $rombel_id_override)
                ->get()
                ->row();

            $kesiangan_per_minggu = $this->Pelanggaran_model->get_kesiangan_per_minggu(
                (int) $rombel_id_override,
                $filters['tahun'],
                $filters['semester'],
                $filters['bulan'],
                $filters['start_date'],
                $filters['end_date']
            )->result();

            $detail_kejadian = $this->Pelanggaran_model->get_detail_kesiangan_per_kelas(
                (int) $rombel_id_override,
                $filters['tahun'],
                $filters['semester'],
                $filters['bulan'],
                $filters['start_date'],
                $filters['end_date']
            )->result();
        } elseif ($include_detail) {
            $detail_kejadian = $this->Pelanggaran_model->get_detail_kesiangan_filtered(
                $filters['tahun'],
                $filters['semester'],
                $filters['bulan'],
                $filters['start_date'],
                $filters['end_date'],
                $target_rombel,
                300
            )->result();
        }

        $kop_img_data = !empty($sekolah->kop_surat) ? $this->_encode_asset_base64($sekolah->kop_surat) : '';
        $logo_kiri_data = $this->_encode_asset_base64(!empty($sekolah->logo) ? $sekolah->logo : 'logo_jabar.png');
        if ($logo_kiri_data === '') {
            $logo_kiri_data = $this->_encode_asset_base64('logo_jabar.png');
        }
        $logo_kanan_data = $this->_encode_asset_base64(!empty($sekolah->dinas) ? $sekolah->dinas : 'logo_patas.png');
        if ($logo_kanan_data === '') {
            $logo_kanan_data = $this->_encode_asset_base64('logo_patas.png');
        }

        $bulan_map = $this->_get_nama_bulan_map();
        $tgl_cetak = date('j') . ' ' . $bulan_map[(int) date('n')] . ' ' . date('Y');
        $pencetak = $this->session->userdata('nama_lengkap') ?: ($this->session->userdata('username') ?: 'Petugas Kesiswaan / Piket');

        $pdf_data = array(
            'mode' => $mode,
            'sekolah' => $sekolah,
            'tahun_ajaran' => $tahun_ajaran_row ? $tahun_ajaran_row->tahun_ajaran : '-',
            'periode_label' => $filters['periode_label'],
            'tahun' => $filters['tahun'],
            'semester' => $filters['semester'],
            'bulan' => $filters['bulan'],
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
            'target_rombel' => $target_rombel,
            'rombel_info' => $rombel_info,
            'rekap_per_kelas' => $rekap_per_kelas,
            'ringkasan_global' => $ringkasan_global,
            'rekap_per_siswa' => $rekap_per_siswa,
            'kesiangan_per_minggu' => $kesiangan_per_minggu,
            'detail_kejadian' => $detail_kejadian,
            'include_detail' => $include_detail,
            'kop_img_data' => $kop_img_data,
            'logo_kiri_data' => $logo_kiri_data,
            'logo_kanan_data' => $logo_kanan_data,
            'tgl_cetak' => $tgl_cetak,
            'waktu_cetak' => date('d/m/Y H:i') . ' WIB',
            'pencetak' => $pencetak,
        );

        $html = $this->load->view('pdf_rekap_kesiangan', $pdf_data, true);

        $dompdf = $this->dompdf_library->load();
        $dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('defaultFont', 'DejaVu Sans');
        $dompdf->loadHtml($html, 'UTF-8');
        $orient = ($this->input->get('orient', TRUE) === 'landscape') ? 'landscape' : 'portrait';
        $dompdf->setPaper('A4', $orient);
        $dompdf->render();

        $scope_slug = ($mode === 'kelas' && $rombel_info)
            ? preg_replace('/[^A-Za-z0-9_\-]+/', '_', $rombel_info->rombel_nama)
            : (!empty($target_rombel) && !empty($rekap_per_kelas)
                ? preg_replace('/[^A-Za-z0-9_\-]+/', '_', $rekap_per_kelas[0]->rombel_nama)
                : 'Semua_Kelas');
        $filename = 'Rekap_Kesiangan_' . trim($scope_slug, '_') . '_' . date('Ymd_Hi') . '.pdf';
        $download = ($this->input->get('download', TRUE) === '1');

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        $dompdf->stream($filename, array('Attachment' => $download));
    }

    private function _safe_excel_text($val)
    {
        $str = (string) $val;
        if ($str !== '' && in_array($str[0], array('=', '+', '-', '@'), true) && !is_numeric($str)) {
            return "'" . $str;
        }
        return $str;
    }

    private function _export_kesiangan_excel($filters, $rombel_id_override = null)
    {
        require_once APPPATH . 'third_party/SimpleXLSXGen.php';

        $target_rombel = ($rombel_id_override !== null) ? (int) $rombel_id_override : $filters['rombel_id'];
        $rekap_per_kelas = $this->Pelanggaran_model->get_rekap_kesiangan_per_kelas(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $target_rombel
        )->result();

        $rekap_per_siswa = $this->Pelanggaran_model->get_rekap_kesiangan_per_siswa(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $target_rombel,
            null
        )->result();

        $detail_kejadian = $this->Pelanggaran_model->get_detail_kesiangan_filtered(
            $filters['tahun'],
            $filters['semester'],
            $filters['bulan'],
            $filters['start_date'],
            $filters['end_date'],
            $target_rombel,
            2000
        )->result();

        $sheet_kelas = array(
            array('<b>REKAPITULASI KETERLAMBATAN SISWA PER KELAS</b>'),
            array('Periode', $filters['periode_label']),
            array('Tanggal Export', date('d/m/Y H:i') . ' WIB'),
            array(),
            array('<b>No</b>', '<b>Kelas</b>', '<b>Wali Kelas</b>', '<b>Siswa Aktif</b>', '<b>Siswa Terlambat</b>', '<b>< 10 Menit</b>', '<b>> 10 Menit</b>', '<b>Total Kesiangan</b>', '<b>Total Poin</b>'),
        );

        $no = 1;
        $tot_kejadian = 0;
        $tot_siswa = 0;
        $tot_k10 = 0;
        $tot_l10 = 0;
        $tot_poin = 0;
        foreach ($rekap_per_kelas as $row) {
            $sheet_kelas[] = array(
                $no++,
                $this->_safe_excel_text($row->rombel_nama),
                $this->_safe_excel_text($row->nama_walikelas),
                (int) $row->total_siswa_kelas,
                (int) $row->jumlah_siswa,
                (int) $row->jml_kurang_10,
                (int) $row->jml_lebih_10,
                (int) $row->jumlah_kesiangan,
                (int) $row->total_poin,
            );
            $tot_kejadian += (int) $row->jumlah_kesiangan;
            $tot_siswa += (int) $row->jumlah_siswa;
            $tot_k10 += (int) $row->jml_kurang_10;
            $tot_l10 += (int) $row->jml_lebih_10;
            $tot_poin += (int) $row->total_poin;
        }
        $sheet_kelas[] = array('<b>TOTAL</b>', '', '', '', $tot_siswa, $tot_k10, $tot_l10, $tot_kejadian, $tot_poin);

        $sheet_siswa = array(
            array('<b>REKAPITULASI KETERLAMBATAN PER SISWA</b>'),
            array('Periode', $filters['periode_label']),
            array(),
            array('<b>No</b>', '<b>NIM</b>', '<b>Nama Siswa</b>', '<b>Kelas</b>', '<b>< 10 Menit</b>', '<b>> 10 Menit</b>', '<b>Total Kesiangan</b>', '<b>Total Poin</b>', '<b>Terakhir Terlambat</b>'),
        );
        $no = 1;
        foreach ($rekap_per_siswa as $srow) {
            $sheet_siswa[] = array(
                $no++,
                $this->_safe_excel_text($srow->nim),
                $this->_safe_excel_text($srow->nama),
                $this->_safe_excel_text($srow->rombel_nama),
                (int) $srow->jml_kurang_10,
                (int) $srow->jml_lebih_10,
                (int) $srow->jumlah_kesiangan,
                (int) $srow->total_poin,
                $srow->terakhir_terlambat,
            );
        }

        $sheet_detail = array(
            array('<b>DETAIL KEJADIAN KETERLAMBATAN (MAKS 2000 BARIS TERBARU)</b>'),
            array('Periode', $filters['periode_label']),
            array(),
            array('<b>No</b>', '<b>Tanggal</b>', '<b>NIM</b>', '<b>Nama Siswa</b>', '<b>Kelas</b>', '<b>Jenis Keterlambatan</b>', '<b>Poin</b>', '<b>Pencatat</b>', '<b>Keterangan</b>'),
        );
        $no = 1;
        foreach ($detail_kejadian as $drow) {
            $sheet_detail[] = array(
                $no++,
                $drow->pelanggaran_tgl,
                $this->_safe_excel_text($drow->nim),
                $this->_safe_excel_text($drow->nama),
                $this->_safe_excel_text($drow->rombel_nama),
                $this->_safe_excel_text($drow->pelanggaran_nama),
                (int) $drow->pelanggaran_point,
                $this->_safe_excel_text($drow->nama_pencatat),
                $this->_safe_excel_text($drow->keterangan),
            );
        }

        $xlsx = \Shuchkin\SimpleXLSXGen::fromArray($sheet_kelas, 'Rekap Per Kelas');
        $xlsx->addSheet($sheet_siswa, 'Rekap Per Siswa');
        $xlsx->addSheet($sheet_detail, 'Detail Kejadian');

        $filename = 'Rekap_Kesiangan_' . date('Ymd_Hi') . '.xlsx';
        $xlsx->downloadAs($filename);
    }

    // =====================================================
    // SISTEM PENGAJUAN IZIN DENGAN APPROVAL
    // =====================================================

    /**
     * Halaman pengajuan izin untuk siswa
     */
    /**
     * Halaman pengajuan izin/dispen public (tanpa login)
     */
    public function pengajuan_public()
    {
        $this->load->model('Pelanggaran_model');

        // Get siswa dengan rombel_id
        $this->db->select('a.*, b.rombel_nama, b.rombel_id');
        $this->db->from('tbl_siswa a');
        $this->db->join('tbl_rombel b', 'b.rombel_id = a.rombel_id', 'left');
        $this->db->where('a.status', '1');
        $this->db->order_by('b.no_urut', 'asc');
        $this->db->order_by('a.nama', 'asc');
        $data['siswa'] = $this->db->get()->result();

        $data['rombel'] = $this->db->get('tbl_rombel')->result();

        // Load view tanpa head dan footer (atau dengan head/footer khusus)
        $this->load->view('pengajuan_public', $data);
    }

    /**
     * Simpan pengajuan izin/dispen public (tanpa login)
     */
    public function simpan_pengajuan_public()
    {
        $this->load->library('form_validation');

        // Validasi input
        $this->form_validation->set_rules('jenis_pengajuan', 'Jenis Pengajuan', 'required');
        $this->form_validation->set_rules('tanggal_absen', 'Tanggal Absen', 'required');
        $this->form_validation->set_rules('alasan', 'Alasan', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => validation_errors()
            ]));
            return;
        }

        $jenis_pengajuan = $this->input->post('jenis_pengajuan'); // 'single' atau 'multiple'
        $tanggal_absen = $this->input->post('tanggal_absen');
        $alasan = $this->input->post('alasan');
        $keterangan_absen = $this->input->post('keterangan_absen');
        $waktu_absen = $this->input->post('waktu_absen');
        
        $jenis_izin_map = [
            'i' => 'izin',
            's' => 'sakit',
            'd' => 'dispen'
        ];
        $jenis_izin = isset($jenis_izin_map[$keterangan_absen]) ? $jenis_izin_map[$keterangan_absen] : 'dispen';

        $success_count = 0;
        $failed_count = 0;
        $errors = [];

        if ($jenis_pengajuan == 'single') {
            // Pengajuan untuk satu siswa
            $nim = $this->input->post('nim');

            if (empty($nim)) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'NIM siswa harus diisi'
                ]));
                return;
            }

            // Cek apakah siswa ada
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim, 'status' => '1'])->row();
            if (!$siswa) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Siswa tidak ditemukan atau tidak aktif'
                ]));
                return;
            }

            // Cek duplikasi
            $cek_duplikat = $this->db->get_where('tbl_absen', [
                'nis' => $nim,
                'tanggal_absen' => $tanggal_absen,
                'keterangan_absen' => $keterangan_absen
            ])->num_rows();

            if ($cek_duplikat > 0) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Pengajuan untuk siswa ini pada tanggal tersebut sudah ada'
                ]));
                return;
            }

            $data = [
                'nis' => $nim,
                'tanggal_absen' => $tanggal_absen,
                'keterangan_absen' => $keterangan_absen,
                'alasan' => $alasan,
                'waktu_absen' => $waktu_absen,
                'jenis_izin' => $jenis_izin,
                'status_approval' => 'pending',
                'tanggal_pengajuan' => date('Y-m-d H:i:s')
            ];

            if ($this->db->insert('tbl_absen', $data)) {
                $success_count = 1;
            } else {
                $failed_count = 1;
                $errors[] = 'Gagal menyimpan pengajuan';
            }
        } else {
            // Pengajuan untuk beberapa siswa
            $nims = $this->input->post('nims'); // Array of NIMs

            if (empty($nims) || !is_array($nims)) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Pilih minimal satu siswa'
                ]));
                return;
            }

            // Generate batch_id unik untuk mengelompokkan pengajuan multiple siswa
            $batch_id = 'BATCH_' . date('YmdHis') . '_' . uniqid();
            $tanggal_pengajuan = date('Y-m-d H:i:s');

            foreach ($nims as $nim) {
                // Cek apakah siswa ada
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim, 'status' => '1'])->row();
                if (!$siswa) {
                    $failed_count++;
                    $errors[] = "Siswa dengan NIM $nim tidak ditemukan atau tidak aktif";
                    continue;
                }

                // Cek duplikasi
                $cek_duplikat = $this->db->get_where('tbl_absen', [
                    'nis' => $nim,
                    'tanggal_absen' => $tanggal_absen,
                    'keterangan_absen' => $keterangan_absen
                ])->num_rows();

                if ($cek_duplikat > 0) {
                    $failed_count++;
                    $errors[] = "Pengajuan untuk siswa $nim pada tanggal tersebut sudah ada";
                    continue;
                }

                $data = [
                    'nis' => $nim,
                    'tanggal_absen' => $tanggal_absen,
                    'keterangan_absen' => $keterangan_absen,
                    'alasan' => $alasan,
                    'waktu_absen' => $waktu_absen,
                    'jenis_izin' => $jenis_izin,
                    'status_approval' => 'pending',
                    'tanggal_pengajuan' => $tanggal_pengajuan,
                    'batch_id' => $batch_id // Semua siswa dalam batch memiliki batch_id yang sama
                ];

                if ($this->db->insert('tbl_absen', $data)) {
                    $success_count++;
                } else {
                    $failed_count++;
                    $errors[] = "Gagal menyimpan pengajuan untuk siswa $nim";
                }
            }
        }

        if ($success_count > 0) {
            $message = "Berhasil menyimpan $success_count pengajuan";
            if ($failed_count > 0) {
                $message .= ", gagal $failed_count pengajuan";
            }

            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => $message,
                'success_count' => $success_count,
                'failed_count' => $failed_count,
                'errors' => $errors
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan semua pengajuan',
                'errors' => $errors
            ]));
        }
    }

    public function index()
    {
        $level = $this->session->userdata('level');

        // Jika siswa, redirect ke halaman pengajuan
        if ($level == 'siswa') {
            redirect('surat/pengajuan_izin');
            return;
        }

        // Jika piket/guru/admin, redirect ke daftar pengajuan
        if (in_array($level, ['guru', 'administrator', 'piket', 'operator'])) {
            redirect('surat/daftar_pengajuan');
            return;
        }

        // Default redirect
        redirect('home');
    }

    /**
     * Halaman form pengajuan izin untuk siswa
     */
    public function pengajuan_izin()
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        if ($level != 'siswa') {
            redirect('home');
            return;
        }

        // Ambil data siswa
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        // Ambil riwayat pengajuan siswa
        $riwayat = $this->Surat_model->get_pengajuan_izin_siswa($username);

        $data = [
            'siswa' => $siswa,
            'riwayat' => $riwayat
        ];

        $this->load->view('head', $data);
        $this->load->view('pengajuan_izin', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses simpan pengajuan izin
     */
    public function simpan_pengajuan_izin()
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        if ($level != 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }

        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('jenis_izin', 'Jenis Izin', 'required|in_list[dispen,sakit,pulang]');
        $this->form_validation->set_rules('tanggal_absen', 'Tanggal', 'required');
        $this->form_validation->set_rules('alasan', 'Alasan', 'required|min_length[10]');
        $this->form_validation->set_rules('keterangan_absen', 'Keterangan', 'required|in_list[i,s,k]');

        if ($this->form_validation->run() == FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => validation_errors(' ', ' ')
            ]));
            return;
        }

        // Ambil data siswa
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan'
            ]));
            return;
        }

        // Cek apakah sudah ada pengajuan untuk tanggal yang sama
        $tanggal = $this->input->post('tanggal_absen');
        $cek_duplikat = $this->Surat_model->cek_pengajuan_duplikat($username, $tanggal);
        if ($cek_duplikat) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Anda sudah mengajukan izin untuk tanggal tersebut'
            ]));
            return;
        }

        // Simpan pengajuan
        $data = [
            'nis' => $username,
            'tanggal_absen' => $tanggal,
            'keterangan_absen' => $this->input->post('keterangan_absen'),
            'alasan' => $this->input->post('alasan'),
            'jenis_izin' => $this->input->post('jenis_izin'),
            'status_approval' => 'pending',
            'tanggal_pengajuan' => date('Y-m-d H:i:s')
        ];

        if ($this->Surat_model->insert_pengajuan_izin($data)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Pengajuan izin berhasil dikirim. Menunggu approval dari piket.'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan pengajuan izin'
            ]));
        }
    }

    /**
     * Halaman daftar pengajuan untuk piket dan admin
     */
    public function daftar_pengajuan()
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        $is_kesiswaan = false;

        if ($level == 'administrator' || $level == 'operator') {
            $is_kesiswaan = true;
        } elseif ($level == 'guru' || $level == 'piket') {
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru && $guru->hak_id == 10) {
                $is_kesiswaan = true;
            }
        }

        // Hanya Admin dan Wakasek Kesiswaan yang bisa akses
        if (!$is_kesiswaan) {
            $this->session->set_flashdata('error', 'Akses ditolak. Halaman ini hanya untuk Kesiswaan dan Administrator.');
            redirect('home');
            return;
        }

        // Filter status
        $status_filter = $this->input->get('status') ?: 'pending';
        $nim_filter = $this->input->get('nim');

        // Ambil daftar pengajuan
        $pengajuan_raw = $this->Surat_model->get_pengajuan_izin_all($status_filter, $nim_filter);

        // Group by Kelas
        $pengajuan = [];
        foreach ($pengajuan_raw as $key => $group) {
            $kelas = $group['items'][0]->rombel_nama ?? 'Tanpa Kelas';
            if (!isset($pengajuan[$kelas])) {
                $pengajuan[$kelas] = [];
            }
            $pengajuan[$kelas][$key] = $group;
        }
        ksort($pengajuan);

        $data = [
            'pengajuan' => $pengajuan,
            'status_filter' => $status_filter,
            'nim_filter' => $nim_filter,
            'is_admin' => ($level == 'administrator')
        ];

        $this->load->view('head', $data);
        $this->load->view('daftar_pengajuan_izin', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses approval/reject pengajuan
     */
    public function proses_approval()
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        $is_kesiswaan = false;

        if ($level == 'administrator') {
            $is_kesiswaan = true;
        } elseif ($level == 'guru' || $level == 'piket') {
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru && $guru->hak_id == 10) {
                $is_kesiswaan = true;
            }
        }

        // Hanya Admin dan Wakasek Kesiswaan yang bisa approve
        if (!$is_kesiswaan) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Kesiswaan yang berhak melakukan approval.'
            ]));
            return;
        }

        // Validasi input
        $id = $this->input->post('id');
        $action = $this->input->post('action'); // 'approve' atau 'reject'
        $alasan_reject = $this->input->post('alasan_reject');

        if (empty($id) || empty($action)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]));
            return;
        }

        if ($action == 'reject' && empty($alasan_reject)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Alasan penolakan harus diisi'
            ]));
            return;
        }

        // Ambil data pengajuan untuk cek batch_id
        $pengajuan = $this->Surat_model->get_pengajuan_izin_by_id($id);
        if (!$pengajuan) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Pengajuan tidak ditemukan'
            ]));
            return;
        }

        // Update status
        $status = ($action == 'approve') ? 'approved' : 'rejected';
        $data_update = [
            'status_approval' => $status,
            'piket_nip' => $username,
            'tanggal_approval' => date('Y-m-d H:i:s')
        ];

        if ($action == 'reject') {
            $data_update['alasan_reject'] = $alasan_reject;
        }

        // Jika ada batch_id, approve/reject semua pengajuan dalam batch
        if (!empty($pengajuan->batch_id)) {
            $this->db->where('batch_id', $pengajuan->batch_id);
            $this->db->where('status_approval', 'pending'); // Hanya yang masih pending
            $this->db->update('tbl_absen', $data_update);
            $affected_rows = $this->db->affected_rows();

            if ($affected_rows > 0) {
                if ($action == 'approve') {
                    $batch_items = $this->Surat_model->get_pengajuan_izin_by_batch($pengajuan->batch_id);
                    $this->_insert_piket_jurnal($batch_items, $username);
                }

                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => true,
                    'message' => "Berhasil " . ($action == 'approve' ? 'menyetujui' : 'menolak') . " $affected_rows pengajuan dalam batch"
                ]));
            } else {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Tidak ada pengajuan yang dapat diproses'
                ]));
            }
        } else {
            // Pengajuan single siswa
            if ($this->Surat_model->update_pengajuan_izin($id, $data_update)) {
                if ($action == 'approve') {
                    $pengajuan_updated = $this->Surat_model->get_pengajuan_izin_by_id($id);
                    $this->_insert_piket_jurnal([$pengajuan_updated], $username);
                }

                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => true,
                    'message' => 'Pengajuan berhasil ' . ($action == 'approve' ? 'disetujui' : 'ditolak')
                ]));
            } else {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal memproses approval'
                ]));
            }
        }
    }

    private function _insert_piket_jurnal($items, $username)
    {
        $this->load->model('Piket_model');
        $this->load->model('Guru_model');
        
        $guru = $this->Guru_model->get_guru_by_nip($username);
        $guru_id_pencatat = $guru ? $guru['guru_id'] : ($this->session->userdata('guru_id') ?: 0);

        foreach ($items as $item) {
            $nim = $item->nis;
            $tanggal = $item->tanggal_absen;
            
            $ket = 'izin';
            if (strtolower($item->keterangan_absen) == 'sakit' || strtolower($item->keterangan_absen) == 's') $ket = 'sakit';
            elseif (strtolower($item->keterangan_absen) == 'izin' || strtolower($item->keterangan_absen) == 'i') $ket = 'izin';
            
            // 1. Sinkronisasi ke absensi_siswa
            $absen_data = [
                'nim' => $nim,
                'tanggal' => $tanggal,
                'jam' => date('H:i:s'),
                'keterangan' => $ket,
                'alasan' => 'Disetujui dari Pengajuan Izin/Dispen',
                'foto' => 'piket.jpg'
            ];

            $this->db->where('nim', $nim);
            $this->db->where('tanggal', $tanggal);
            $cek_absen = $this->db->get('absensi_siswa')->row();

            if ($cek_absen) {
                $this->db->where('id', $cek_absen->id);
                $this->db->update('absensi_siswa', [
                    'keterangan' => $absen_data['keterangan'],
                    'alasan' => $absen_data['alasan']
                ]);
            } else {
                $this->db->insert('absensi_siswa', $absen_data);
            }

            // 2. Sinkronisasi ke tbl_piket_siswa_absen
            $data_piket = [
                'nim' => $nim,
                'keterangan' => ucfirst($ket), // Sakit, Izin
                'guru_pencatat' => $guru_id_pencatat,
                'tanggal' => $tanggal
            ];
            
            $this->db->where('nim', $nim);
            $this->db->where('tanggal', $tanggal);
            $cek_piket = $this->db->get('tbl_piket_siswa_absen')->row();
            if (!$cek_piket) {
                $this->Piket_model->simpan_siswa_absen($data_piket);
            }
        }
    }

    /**
     * Cetak Surat Panggilan Orang Tua untuk siswa SP 1, 2, 3
     */
    public function panggilan_ortu($nim, $sp_level)
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Sekolah_model');
        
        $siswa = $this->Pelanggaran_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            show_404();
        }

        // Ambil data sekolah
        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $sekolah_data = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();

        // Get total poin untuk ditampilkan di surat
        $rekap = $this->Pelanggaran_model->get_rekap_pelanggaran(null, date('Y'))->result();
        $total_point = 0;
        foreach($rekap as $r) {
            if($r->nim == $nim) {
                $total_point = $r->total_point;
                break;
            }
        }

        $data = [
            'siswa' => $siswa,
            'sp_level' => $sp_level,
            'total_point' => $total_point,
            'sekolah' => $sekolah_data,
            'tanggal' => date('Y-m-d')
        ];

        $this->load->view('surat_panggilan_ortu', $data);
    }

    /**
     * Cetak Surat Penugasan Pembinaan untuk status Penugasan (15-24 Poin)
     */
    public function surat_penugasan($nim)
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Sekolah_model');
        
        $siswa = $this->Pelanggaran_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            show_404();
        }

        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $sekolah_data = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();

        $rekap = $this->Pelanggaran_model->get_rekap_pelanggaran(null, date('Y'))->result();
        $total_point = 0;
        foreach($rekap as $r) {
            if($r->nim == $nim) {
                $total_point = $r->total_point;
                break;
            }
        }

        $data = [
            'siswa' => $siswa,
            'total_point' => $total_point,
            'sekolah' => $sekolah_data,
            'tanggal' => date('Y-m-d')
        ];

        $this->load->view('surat_penugasan', $data);
    }
}
