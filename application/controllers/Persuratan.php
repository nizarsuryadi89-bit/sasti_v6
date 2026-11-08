<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Manajemen Persuratan Sekolah
 * (Surat Tugas Guru, Surat Dispensasi Siswa, Surat Keterangan Siswa, dll)
 * Terintegrasi dengan Penomoran Berurutan & Konfigurasi Format Nomor Kedinasan
 * 
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Persuratan_model $Persuratan_model
 * @property Sekolah_model $Sekolah_model
 * @property Guru_model $Guru_model
 * @property Siswa_model $Siswa_model
 */
class Persuratan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        $this->load->model('Persuratan_model');
        $this->load->model('Sekolah_model');
        $this->load->model('Siswa_model');

        // Autentikasi Pengguna
        $user_id = $this->session->userdata('user_id');
        $level = $this->session->userdata('level');

        if (!$user_id) {
            redirect('auth');
            return;
        }

        // Cek hak akses staf / admin / guru
        $allowed_roles = ['administrator', 'admin', 'operator', 'guru', 'piket', 'superadmin', 'kepsek'];
        if (!in_array($level, $allowed_roles)) {
            $this->session->set_flashdata('error', 'Akses ditolak. Anda tidak memiliki izin mengelola persuratan sekolah.');
            redirect('home');
            return;
        }
    }

    /**
     * Halaman Utama / Arsip Surat Keluar
     */
    public function index()
    {
        $jenis_filter = $this->input->get('jenis', TRUE);
        $keyword = trim($this->input->get('q', TRUE));

        $data['judul'] = 'Manajemen Persuratan Resmi';
        $data['jenis_filter'] = $jenis_filter;
        $data['keyword'] = $keyword;

        // Ambil Data Surat
        $data['surat_list'] = $this->Persuratan_model->get_surat_keluar(null, 0, $jenis_filter, $keyword)->result();
        $data['stats'] = $this->Persuratan_model->get_stats();
        $data['settings'] = $this->Persuratan_model->get_all_settings();

        $this->load->view('head', $data);
        $this->load->view('persuratan/index', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Form Pembuatan Surat Baru
     */
    public function buat($jenis = 'tugas_guru')
    {
        $valid_jenis = ['tugas_guru', 'dispen_siswa', 'keterangan_guru', 'keterangan_siswa', 'umum'];
        if (!in_array($jenis, $valid_jenis)) {
            $jenis = 'tugas_guru';
        }

        $data['judul'] = 'Buat Surat Baru';
        $data['mode'] = 'tambah';
        $data['jenis_surat'] = $jenis;
        $data['surat'] = null;

        // Preview Nomor Surat
        $preview = $this->Persuratan_model->generate_nomor_surat($jenis, date('Y-m-d'), false);
        $data['preview_nomor'] = $preview['nomor_surat'];
        $data['no_agenda_preview'] = $preview['no_agenda'];

        // Data Sekolah & Kepala Sekolah Default
        $sekolah_raw = $this->Sekolah_model->get_sekolah_data();
        $data['sekolah'] = ($sekolah_raw && $sekolah_raw->num_rows() > 0) ? $sekolah_raw->row() : (object)$this->Sekolah_model->get_sekolah_data_default();

        // Data Guru & Siswa untuk pilihan penerima
        $this->load->model('Guru_model');
        $data['guru_list'] = $this->db->select('guru_id, guru_nip, guru_namalengkap, guru_mapel')
            ->from('tbl_guru')
            ->where('status', 1)
            ->order_by('guru_namalengkap', 'ASC')
            ->get()->result();

        $data['rombel_list'] = $this->db->order_by('rombel_nama', 'ASC')->get('tbl_rombel')->result();
        $data['settings'] = $this->Persuratan_model->get_all_settings();

        $this->load->view('head', $data);
        $this->load->view('persuratan/form_surat', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Form Edit Surat yang Sudah Ada
     */
    public function edit($id)
    {
        $surat = $this->Persuratan_model->get_surat_by_id($id);
        if (!$surat) {
            $this->session->set_flashdata('error', 'Data surat tidak ditemukan.');
            redirect('persuratan');
            return;
        }

        $data['judul'] = 'Edit Surat Keluar';
        $data['mode'] = 'edit';
        $data['jenis_surat'] = $surat->jenis_surat;
        $data['surat'] = $surat;
        $data['preview_nomor'] = $surat->nomor_surat;
        $data['no_agenda_preview'] = $surat->no_agenda;

        $sekolah_raw = $this->Sekolah_model->get_sekolah_data();
        $data['sekolah'] = ($sekolah_raw && $sekolah_raw->num_rows() > 0) ? $sekolah_raw->row() : (object)$this->Sekolah_model->get_sekolah_data_default();

        $data['guru_list'] = $this->db->select('guru_id, guru_nip, guru_namalengkap, guru_mapel')
            ->from('tbl_guru')
            ->where('status', 1)
            ->order_by('guru_namalengkap', 'ASC')
            ->get()->result();

        $data['rombel_list'] = $this->db->order_by('rombel_nama', 'ASC')->get('tbl_rombel')->result();
        $data['settings'] = $this->Persuratan_model->get_all_settings();

        $this->load->view('head', $data);
        $this->load->view('persuratan/form_surat', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Simpan Surat Baru ke Database
     */
    public function simpan()
    {
        $jenis_surat = $this->input->post('jenis_surat', TRUE);
        $tanggal_surat = $this->input->post('tanggal_surat', TRUE) ?: date('Y-m-d');
        $perihal = trim($this->input->post('perihal', TRUE));

        if (empty($perihal)) {
            $this->session->set_flashdata('error', 'Perihal surat wajib diisi.');
            redirect('persuratan/buat/' . $jenis_surat);
            return;
        }

        // Generate Nomor Surat Resmi & Naikkan Counter
        $generate = $this->Persuratan_model->generate_nomor_surat($jenis_surat, $tanggal_surat, true);
        $nomor_surat = $this->input->post('custom_nomor_surat', TRUE) ?: $generate['nomor_surat'];
        $no_agenda = $generate['no_agenda'];

        $data_surat = [
            'jenis_surat' => $jenis_surat,
            'nomor_surat' => $nomor_surat,
            'no_agenda' => $no_agenda,
            'tanggal_surat' => $tanggal_surat,
            'perihal' => $perihal,
            'tujuan_surat' => $this->input->post('tujuan_surat', TRUE),
            'dasar_hukum' => $this->input->post('dasar_hukum', TRUE),
            'kegiatan' => $this->input->post('kegiatan', TRUE),
            'waktu_pelaksanaan' => $this->input->post('waktu_pelaksanaan', TRUE),
            'tempat_pelaksanaan' => $this->input->post('tempat_pelaksanaan', TRUE),
            'isi_surat' => $this->input->post('isi_surat', TRUE),
            'penutup_surat' => $this->input->post('penutup_surat', TRUE),
            'penandatangan_nama' => $this->input->post('penandatangan_nama', TRUE),
            'penandatangan_nip' => $this->input->post('penandatangan_nip', TRUE),
            'penandatangan_pangkat' => $this->input->post('penandatangan_pangkat', TRUE),
            'penandatangan_jabatan' => $this->input->post('penandatangan_jabatan', TRUE),
            'tembusan' => $this->input->post('tembusan', TRUE),
            'status' => 'published',
            'created_by' => $this->session->userdata('username')
        ];

        // Format data penerima tugas / dispensasi
        $penerima = $this->_parse_penerima_post($jenis_surat);

        $surat_id = $this->Persuratan_model->simpan_surat($data_surat, $penerima);

        if ($surat_id) {
            $this->session->set_flashdata('success', 'Surat berhasil diterbitkan dengan nomor: ' . $nomor_surat);
            redirect('persuratan/cetak/' . $surat_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data surat ke database.');
            redirect('persuratan');
        }
    }

    /**
     * Update Surat yang Diedit
     */
    public function update($id)
    {
        $surat = $this->Persuratan_model->get_surat_by_id($id);
        if (!$surat) {
            $this->session->set_flashdata('error', 'Surat tidak ditemukan.');
            redirect('persuratan');
            return;
        }

        $jenis_surat = $this->input->post('jenis_surat', TRUE) ?: $surat->jenis_surat;
        $nomor_surat = trim($this->input->post('nomor_surat', TRUE)) ?: $surat->nomor_surat;
        $tanggal_surat = $this->input->post('tanggal_surat', TRUE) ?: $surat->tanggal_surat;
        $perihal = trim($this->input->post('perihal', TRUE));

        $data_surat = [
            'jenis_surat' => $jenis_surat,
            'nomor_surat' => $nomor_surat,
            'tanggal_surat' => $tanggal_surat,
            'perihal' => $perihal,
            'tujuan_surat' => $this->input->post('tujuan_surat', TRUE),
            'dasar_hukum' => $this->input->post('dasar_hukum', TRUE),
            'kegiatan' => $this->input->post('kegiatan', TRUE),
            'waktu_pelaksanaan' => $this->input->post('waktu_pelaksanaan', TRUE),
            'tempat_pelaksanaan' => $this->input->post('tempat_pelaksanaan', TRUE),
            'isi_surat' => $this->input->post('isi_surat', TRUE),
            'penutup_surat' => $this->input->post('penutup_surat', TRUE),
            'penandatangan_nama' => $this->input->post('penandatangan_nama', TRUE),
            'penandatangan_nip' => $this->input->post('penandatangan_nip', TRUE),
            'penandatangan_pangkat' => $this->input->post('penandatangan_pangkat', TRUE),
            'penandatangan_jabatan' => $this->input->post('penandatangan_jabatan', TRUE),
            'tembusan' => $this->input->post('tembusan', TRUE)
        ];

        $penerima = $this->_parse_penerima_post($jenis_surat);

        $ok = $this->Persuratan_model->update_surat($id, $data_surat, $penerima);

        if ($ok) {
            $this->session->set_flashdata('success', 'Perubahan surat berhasil disimpan.');
            redirect('persuratan/cetak/' . $id);
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui surat.');
            redirect('persuratan');
        }
    }

    /**
     * Hapus Surat
     */
    public function hapus($id)
    {
        $surat = $this->Persuratan_model->get_surat_by_id($id);
        if ($surat) {
            $this->Persuratan_model->hapus_surat($id);
            $this->session->set_flashdata('success', 'Surat nomor ' . $surat->nomor_surat . ' berhasil dihapus.');
        }
        redirect('persuratan');
    }

    /**
     * Tampilan Cetak Kertas Standar A4 Resmi (Kop Dinas Pemprov Jabar)
     */
    public function cetak($id)
    {
        $surat = $this->Persuratan_model->get_surat_by_id($id);
        if (!$surat) {
            show_404();
            return;
        }

        $sekolah_raw = $this->Sekolah_model->get_sekolah_data();
        $data['sekolah'] = ($sekolah_raw && $sekolah_raw->num_rows() > 0) ? $sekolah_raw->row() : (object)$this->Sekolah_model->get_sekolah_data_default();
        $data['surat'] = $surat;

        $this->load->view('persuratan/cetak_surat', $data);
    }

    /**
     * Halaman Pengaturan Format Nomor Surat & Counter Berurutan
     */
    public function setting()
    {
        $data['judul'] = 'Pengaturan Format Nomor Surat';
        $data['settings'] = $this->Persuratan_model->get_all_settings();

        $this->load->view('head', $data);
        $this->load->view('persuratan/setting', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Simpan Pengaturan Format Nomor Surat
     */
    public function simpan_setting()
    {
        $id = $this->input->post('id', TRUE);
        $format_nomor = trim($this->input->post('format_nomor', TRUE));
        $kode_klasifikasi = trim($this->input->post('kode_klasifikasi', TRUE));
        $panjang_digit = (int)$this->input->post('panjang_digit', TRUE);
        $last_number = (int)$this->input->post('last_number', TRUE);
        $reset_tahunan = (int)$this->input->post('reset_tahunan', TRUE);

        if (empty($id) || empty($format_nomor)) {
            $this->session->set_flashdata('error', 'Format nomor surat tidak boleh kosong.');
            redirect('persuratan/setting');
            return;
        }

        $data_update = [
            'format_nomor' => $format_nomor,
            'kode_klasifikasi' => $kode_klasifikasi,
            'panjang_digit' => ($panjang_digit > 0) ? $panjang_digit : 3,
            'last_number' => $last_number,
            'reset_tahunan' => $reset_tahunan
        ];

        $this->Persuratan_model->update_setting($id, $data_update);

        $this->session->set_flashdata('success', 'Pengaturan format penomoran surat berhasil diperbarui.');
        redirect('persuratan/setting');
    }

    /**
     * AJAX Live Preview Nomor Surat
     */
    public function api_preview_nomor()
    {
        header('Content-Type: application/json');
        $jenis_surat = $this->input->post('jenis_surat', TRUE);
        $tanggal_surat = $this->input->post('tanggal_surat', TRUE) ?: date('Y-m-d');

        $result = $this->Persuratan_model->generate_nomor_surat($jenis_surat, $tanggal_surat, false);
        echo json_encode([
            'success' => true,
            'nomor_surat' => $result['nomor_surat'],
            'no_agenda' => $result['no_agenda']
        ]);
    }

    /**
     * AJAX Cari Siswa Aktif untuk Input Surat
     */
    public function api_search_siswa()
    {
        header('Content-Type: application/json');
        $q = trim($this->input->get('q', TRUE));

        $this->db->select('s.nim, s.nama, s.nisn, s.tgl_lahir, s.tempat_lahir, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('s.status', '1');

        if (!empty($q)) {
            $this->db->group_start();
            $this->db->like('s.nama', $q);
            $this->db->or_like('s.nim', $q);
            $this->db->or_like('s.nisn', $q);
            $this->db->group_end();
        }

        $this->db->limit(20);
        $res = $this->db->get()->result();

        echo json_encode($res);
    }

    /**
     * Helper internal untuk mem-parse array penerima dari form POST
     */
    private function _parse_penerima_post($jenis_surat)
    {
        $penerima = [];
        $nama_arr = $this->input->post('penerima_nama');
        $identitas_arr = $this->input->post('penerima_identitas');
        $pangkat_arr = $this->input->post('penerima_pangkat');
        $jabatan_arr = $this->input->post('penerima_jabatan');
        $peran_arr = $this->input->post('penerima_peran');

        if (!empty($nama_arr) && is_array($nama_arr)) {
            foreach ($nama_arr as $i => $nama) {
                $nama_clean = trim($nama);
                if (empty($nama_clean)) continue;

                $tipe = 'guru';
                if ($jenis_surat === 'dispen_siswa' || $jenis_surat === 'keterangan_siswa') {
                    $tipe = 'siswa';
                }

                $penerima[] = [
                    'tipe_penerima' => $tipe,
                    'identitas_id' => isset($identitas_arr[$i]) ? trim($identitas_arr[$i]) : '',
                    'nama' => $nama_clean,
                    'pangkat_gol' => isset($pangkat_arr[$i]) ? trim($pangkat_arr[$i]) : '',
                    'jabatan' => isset($jabatan_arr[$i]) ? trim($jabatan_arr[$i]) : '',
                    'peran_tugas' => isset($peran_arr[$i]) ? trim($peran_arr[$i]) : '',
                    'urutan' => $i + 1
                ];
            }
        }

        return $penerima;
    }
}
