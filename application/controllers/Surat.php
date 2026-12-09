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

        $pelanggan = array(
            'nim' => $siswa_id,
            'pelanggaran_tgl' => $tanggal,
            'pelanggaran_id' => $pelanggaran_id,
            'guru_nip' => $guru_nip,
        );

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
                $data_insert = [
                    'nim' => $nim,
                    'pelanggaran_id' => $pelanggaran_id,
                    'pelanggaran_tgl' => $tanggal,
                    'guru_nip' => $guru_nip,
                    'update_data' => date('Y-m-d H:i:s')
                ];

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
        // Hanya data tahun saat ini
        $tahun = date('Y');
        
        $get_semester = $this->input->get('semester');
        // Default ke semester berjalan berdasarkan bulan
        if ($get_semester === NULL) {
            $bulan = date('n');
            $semester = ($bulan >= 7) ? 'ganjil' : 'genap';
        } else {
            $semester = $get_semester;
        }

        $data = array(
            'judul' => 'Rekap Kesiangan per Kelas',
            'rekap_kesiangan_per_kelas' => $this->Pelanggaran_model->get_rekap_kesiangan_per_kelas($tahun, $semester)->result(),
            'tren_bulanan' => $this->Pelanggaran_model->get_tren_kesiangan_bulanan($tahun, $semester),
            'tahun' => $tahun,
            'semester' => $semester,
        );

        $this->load->view('head');
        $this->load->view('rekap_kesiangan', $data);
        $this->load->view('footer');
    }

    public function detail_kesiangan_kelas($rombel_id)
    {
        $get_tahun = $this->input->get('tahun');
        $tahun = ($get_tahun !== NULL) ? $get_tahun : date('Y');
        
        $get_semester = $this->input->get('semester');
        if ($get_semester === NULL) {
            $bulan = date('n');
            $semester = ($bulan >= 7) ? 'ganjil' : 'genap';
        } else {
            $semester = $get_semester;
        }

        // Ambil data detail kesiangan
        $detail_kesiangan = $this->Pelanggaran_model->get_detail_kesiangan_per_kelas($rombel_id, $tahun, $semester)->result();

        // Ambil data rombel dan wali kelas
        $rombel_data = $this->db->select('r.rombel_nama, g.guru_namalengkap as nama_walikelas')
            ->from('tbl_rombel r')
            ->join('tbl_guru g', 'g.guru_id = r.walikelas_id', 'left')
            ->where('r.rombel_id', $rombel_id)
            ->get()
            ->row();

        // Ambil statistik kesiangan per minggu
        $kesiangan_per_minggu = $this->Pelanggaran_model->get_kesiangan_per_minggu($rombel_id, $tahun, $semester)->result();

        $data = array(
            'judul' => 'Detail Kesiangan per Kelas',
            'detail_kesiangan' => $detail_kesiangan,
            'rombel_id' => $rombel_id,
            'rombel_nama' => $rombel_data ? $rombel_data->rombel_nama : '-',
            'nama_walikelas' => $rombel_data ? $rombel_data->nama_walikelas : '-',
            'tahun' => $tahun,
            'semester' => $semester,
            'kesiangan_per_minggu' => $kesiangan_per_minggu,
        );

        $this->load->view('head');
        $this->load->view('detail_kesiangan_kelas', $data);
        $this->load->view('footer');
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
