<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Raport PSAS & PSAT dan Monitoring Nilai Wali Kelas
 * SMAN 4 Tasikmalaya
 * 
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property Raport_model $Raport_model
 * @property Siswa_model $Siswa_model
 * @property Guru_model $Guru_model
 * @property Pelanggaran_model $Pelanggaran_model
 */
class Raport extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
            return;
        }

        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $roles = (array) ($this->session->userdata('roles') ?: []);

        $allowed_roles = ['administrator', 'admin', 'superadmin', 'kepsek', 'guru', 'walikelas'];
        $has_access = in_array($level, $allowed_roles) || in_array($current_role, $allowed_roles);
        foreach ($roles as $r) {
            if (in_array($r, $allowed_roles)) {
                $has_access = true;
                break;
            }
        }

        if (!$has_access) {
            $this->session->set_flashdata('error', 'Akses ditolak! Anda tidak memiliki izin untuk modul Raport.');
            redirect('home');
            return;
        }

        $this->load->model('Raport_model');
        $this->load->model('Siswa_model');
        $this->load->model('Guru_model');
        $this->load->model('Pelanggaran_model');
    }

    /**
     * Helper untuk cek apakah user saat ini bertindak sebagai admin/kepsek (bisa lihat seluruh kelas di sekolah).
     * Jika role aktif adalah Walikelas atau Guru, maka WAJIB HANYA menampilkan kelas binaannya saja.
     */
    private function _is_admin()
    {
        $current_role = $this->session->userdata('current_role');
        $level = $this->session->userdata('level');

        // Jika peran aktif yang sedang digunakan adalah walikelas atau guru,
        // maka WAJIB diperlakukan sebagai Wali Kelas murni (hanya kelas binaannya sendiri)
        if (in_array($current_role, ['walikelas', 'guru', 'guru_umum', 'guru_piket', 'pembina'])) {
            return false;
        }

        // Jika peran aktif secara eksplisit adalah administrator, admin, superadmin, atau kepsek
        if (!empty($current_role)) {
            return in_array($current_role, ['administrator', 'admin', 'superadmin', 'kepsek']);
        }

        // Fallback jika belum ada current_role di session
        return in_array($level, ['administrator', 'admin', 'superadmin', 'kepsek']);
    }

    /**
     * Dapatkan guru_id user yang sedang login
     */
    private function _get_current_guru_id()
    {
        $guru_id = $this->session->userdata('guru_id');
        if (!empty($guru_id)) {
            return (int)$guru_id;
        }

        $username = $this->session->userdata('username');
        if (!empty($username)) {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $g_id = is_array($guru) ? (int)$guru['guru_id'] : (int)$guru->guru_id;
                $this->session->set_userdata('guru_id', $g_id);
                return $g_id;
            }
        }

        $user_id = $this->session->userdata('user_id');
        if (!empty($user_id)) {
            $guru = $this->db->get_where('tbl_guru', ['guru_id' => $user_id])->row();
            if ($guru) {
                return (int)$guru->guru_id;
            }
        }

        // Fallback jika nama tersimpan di session
        $nama = $this->session->userdata('nama');
        if (!empty($nama)) {
            $guru = $this->db->like('guru_namalengkap', $nama)->get('tbl_guru')->row();
            if ($guru) {
                $this->session->set_userdata('guru_id', (int)$guru->guru_id);
                return (int)$guru->guru_id;
            }
        }

        return null;
    }

    /**
     * Dashboard Utama Monitoring Nilai & Raport Kelas (PSAS & PSAT)
     */
    public function index()
    {
        $is_admin = $this->_is_admin();
        $guru_id = $this->_get_current_guru_id();

        // Ambil daftar kelas yang berhak diakses (seluruh kelas untuk admin, hanya kelas binaan untuk wali kelas)
        $rombel_list = $this->Raport_model->get_rombel_walikelas($guru_id, $is_admin);

        if (empty($rombel_list)) {
            $data['title'] = 'Monitoring Raport PSAS & PSAT';
            $data['is_admin'] = $is_admin;
            $data['rombel_list'] = [];
            $data['rombel_selected'] = null;
            $data['pesan_error'] = 'Anda belum terdaftar sebagai Wali Kelas pada Tahun Ajaran Aktif saat ini.';
            
            $this->load->view('head', $data);
            $this->load->view('raport/monitoring_walikelas', $data);
            $this->load->view('footer');
            return;
        }

        // Tentukan rombel yang sedang dipilih
        $req_rombel_id = $this->input->get('rombel_id');
        $rombel_selected = null;

        if (!empty($req_rombel_id)) {
            foreach ($rombel_list as $r) {
                if ($r->rombel_id == $req_rombel_id) {
                    $rombel_selected = $r;
                    break;
                }
            }
        }

        if (!$rombel_selected) {
            $rombel_selected = $rombel_list[0];
        }

        $rombel_id = $rombel_selected->rombel_id;

        // Tipe Ujian (Otomatis sesuai Semester Aktif: PSAS untuk Ganjil, PSAT untuk Genap, atau dari URL ?tipe=psas/psat)
        $this->load->helper('semester');
        $default_tipe = get_default_tipe_ujian($this);
        $tipe_ujian = strtolower($this->input->get('tipe') ?: $default_tipe);
        if (!in_array($tipe_ujian, ['psas', 'psat'])) {
            $tipe_ujian = $default_tipe;
        }

        // Tab aktif (status_guru, leger, siswa)
        $active_tab = $this->input->get('tab') ?: 'leger';

        // 1. Data Status Pengisian Nilai Guru Mapel
        $status_mapel = $this->Raport_model->get_status_pengisian_mapel($rombel_id, $tipe_ujian);
        $total_mapel = count($status_mapel);
        $mapel_lengkap = 0;
        $mapel_sebagian = 0;
        $mapel_belum = 0;

        foreach ($status_mapel as $sm) {
            if ($sm->status_code == 'lengkap') {
                $mapel_lengkap++;
            } elseif ($sm->status_code == 'sebagian') {
                $mapel_sebagian++;
            } else {
                $mapel_belum++;
            }
        }

        $persen_lengkap = $total_mapel > 0 ? round(($mapel_lengkap / $total_mapel) * 100) : 0;

        // 2. Data Leger Nilai Kelas
        $leger = $this->Raport_model->get_leger_nilai_kelas($rombel_id, $tipe_ujian);

        // 3. Info Sekolah & Tahun Ajaran
        $sekolah = $this->db->get('tbl_sekolah')->row();
        $tahun_aktif = $this->Raport_model->get_tahun_aktif();

        $data = [
            'title'           => 'Monitoring Nilai & Raport ' . strtoupper($tipe_ujian) . ' - ' . $rombel_selected->rombel_nama,
            'is_admin'        => $is_admin,
            'rombel_list'     => $rombel_list,
            'rombel_selected' => $rombel_selected,
            'tipe_ujian'      => $tipe_ujian,
            'active_tab'      => $active_tab,
            'status_mapel'    => $status_mapel,
            'total_mapel'     => $total_mapel,
            'mapel_lengkap'   => $mapel_lengkap,
            'mapel_sebagian'  => $mapel_sebagian,
            'mapel_belum'     => $mapel_belum,
            'persen_lengkap'  => $persen_lengkap,
            'leger'           => $leger,
            'sekolah'         => $sekolah,
            'tahun_aktif'     => $tahun_aktif,
        ];

        $this->load->view('head', $data);
        $this->load->view('raport/monitoring_walikelas', $data);
        $this->load->view('footer');
    }

    /**
     * AJAX: Ambil detail rincian nilai siswa untuk modal cek nilai wali kelas
     */
    public function ajax_detail_nilai_siswa()
    {
        $this->load->helper('semester');
        $nim = $this->input->post('nim') ?: $this->input->get('nim');
        $rombel_id = $this->input->post('rombel_id') ?: $this->input->get('rombel_id');
        $tipe_ujian = strtolower($this->input->post('tipe_ujian') ?: $this->input->get('tipe_ujian') ?: get_default_tipe_ujian($this));

        if (empty($nim) || empty($rombel_id)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Parameter tidak lengkap.'
            ]));
            return;
        }

        $raport = $this->Raport_model->get_raport_siswa($nim, $rombel_id, $tipe_ujian);
        if (!$raport) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.'
            ]));
            return;
        }

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'success' => true,
            'data'    => $raport
        ]));
    }

    /**
     * AJAX: Ambil data catatan raport siswa (Catatan Wali Kelas, Presensi, Ekskul)
     */
    public function ajax_get_catatan_siswa()
    {
        $this->load->helper('semester');
        $nim = $this->input->get('nim');
        $tipe_ujian = strtolower($this->input->get('tipe_ujian') ?: get_default_tipe_ujian($this));
        $target_sem = ($tipe_ujian === 'psat') ? 'Genap' : 'Ganjil';
        $tahun_aktif = $this->Raport_model->get_tahun_aktif();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $this->db->where('nim', $nim);
        $this->db->where('tahun_id', $tahun_id);
        $this->db->where('tipe_ujian', $tipe_ujian);
        $catatan = $this->db->get('tbl_raport_catatan')->row();

        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);

        // Jika belum ada catatan, siapkan default
        if (!$catatan) {
            // Hitung absensi otomatis dari tbl_absensi_mapel sesuai semester
            $this->load->model('Absensi_mapel_model');
            $sakit = 0; $izin = 0; $alpa = 0;
            $siswa_rombel_id = is_array($siswa) ? ($siswa['rombel_id'] ?? null) : ($siswa->rombel_id ?? null);
            $siswa_catatan = is_array($siswa) ? ($siswa['catatan_walikelas'] ?? '') : ($siswa->catatan_walikelas ?? '');
            if ($siswa && $siswa_rombel_id) {
                $this->db->select('status, COUNT(*) as jml');
                $this->db->where('siswa_nim', $nim);
                $this->db->where('rombel_id', $siswa_rombel_id);
                if ($this->db->field_exists('semester', 'tbl_absensi_mapel')) {
                    $this->db->where('semester', $target_sem);
                }
                $this->db->where_in('status', ['Sakit', 'Izin', 'Alpa']);
                $this->db->group_by('status');
                $absen_q = $this->db->get('tbl_absensi_mapel')->result();
                foreach ($absen_q as $ab) {
                    if (strtolower($ab->status) == 'sakit') $sakit = (int)$ab->jml;
                    if (strtolower($ab->status) == 'izin')  $izin = (int)$ab->jml;
                    if (strtolower($ab->status) == 'alpa')  $alpa = (int)$ab->jml;
                }
            }

            $catatan = (object)[
                'nim'                 => $nim,
                'catatan_walikelas'   => !empty($siswa_catatan) ? $siswa_catatan : 'Tingkatkan terus motivasi dan kedisiplinan belajar untuk mencapai prestasi terbaik di masa depan.',
                'sakit'               => $sakit,
                'izin'                => $izin,
                'alpa'                => $alpa,
                'ekskul_1'            => 'Pramuka',
                'ekskul_1_predikat'   => 'A',
                'ekskul_1_keterangan' => 'Sangat Aktif dalam kegiatan kepramukaan',
                'ekskul_2'            => '',
                'ekskul_2_predikat'   => '',
                'ekskul_2_keterangan' => '',
                'ekskul_3'            => '',
                'ekskul_3_predikat'   => '',
                'ekskul_3_keterangan' => '',
                'kenaikan_kelas'      => 'Naik ke Kelas XI'
            ];
        }

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'success' => true,
            'catatan' => $catatan,
            'siswa'   => $siswa
        ]));
    }

    /**
     * AJAX: Simpan catatan wali kelas, presensi, ekskul, dan kenaikan kelas
     */
    public function ajax_simpan_catatan_siswa()
    {
        $nim = $this->input->post('nim');
        $tipe_ujian = strtolower($this->input->post('tipe_ujian') ?: 'psas');
        $tahun_aktif = $this->Raport_model->get_tahun_aktif();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        if (empty($nim)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'NIM siswa tidak boleh kosong.'
            ]));
            return;
        }

        $data_save = [
            'nim'                 => $nim,
            'tahun_id'            => $tahun_id,
            'tipe_ujian'          => $tipe_ujian,
            'semester'            => ($tipe_ujian == 'psat') ? 'Genap' : 'Ganjil',
            'catatan_walikelas'   => trim($this->input->post('catatan_walikelas')),
            'sakit'               => (int) $this->input->post('sakit'),
            'izin'                => (int) $this->input->post('izin'),
            'alpa'                => (int) $this->input->post('alpa'),
            'ekskul_1'            => trim($this->input->post('ekskul_1')),
            'ekskul_1_predikat'   => trim($this->input->post('ekskul_1_predikat')),
            'ekskul_1_keterangan' => trim($this->input->post('ekskul_1_keterangan')),
            'ekskul_2'            => trim($this->input->post('ekskul_2')),
            'ekskul_2_predikat'   => trim($this->input->post('ekskul_2_predikat')),
            'ekskul_2_keterangan' => trim($this->input->post('ekskul_2_keterangan')),
            'ekskul_3'            => trim($this->input->post('ekskul_3')),
            'ekskul_3_predikat'   => trim($this->input->post('ekskul_3_predikat')),
            'ekskul_3_keterangan' => trim($this->input->post('ekskul_3_keterangan')),
            'kenaikan_kelas'      => trim($this->input->post('kenaikan_kelas')),
            'tanggal_raport'      => $this->input->post('tanggal_raport') ?: date('Y-m-d')
        ];

        $res = $this->Raport_model->simpan_catatan_raport($data_save);

        // Update juga catatan_walikelas di tbl_siswa untuk kompatibilitas data profil
        if (!empty($data_save['catatan_walikelas'])) {
            $this->db->where('nim', $nim)->update('tbl_siswa', ['catatan_walikelas' => $data_save['catatan_walikelas']]);
        }

        if ($res) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Catatan raport siswa berhasil disimpan!'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan catatan raport.'
            ]));
        }
    }

    /**
     * Cetak Raport PSAS (Penilaian Sumatif Akhir Semester - Ganjil) Per Siswa
     */
    public function cetak_psas($nim, $rombel_id = null)
    {
        $this->_cetak_raport_single($nim, $rombel_id, 'psas');
    }

    /**
     * Cetak Raport PSAT (Penilaian Sumatif Akhir Tahun - Genap) Per Siswa
     */
    public function cetak_psat($nim, $rombel_id = null)
    {
        $this->_cetak_raport_single($nim, $rombel_id, 'psat');
    }

    /**
     * Internal handler cetak raport 1 siswa
     */
    private function _cetak_raport_single($nim, $rombel_id, $tipe_ujian)
    {
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            show_404();
            return;
        }

        if (empty($rombel_id)) {
            $rombel_id = is_array($siswa) ? $siswa['rombel_id'] : $siswa->rombel_id;
        }

        // Validasi hak akses walikelas (hanya boleh mencetak kelas binaannya)
        $is_admin = $this->_is_admin();
        $guru_id  = $this->_get_current_guru_id();
        if (!$is_admin && !empty($rombel_id)) {
            $my_rombels = $this->Raport_model->get_rombel_walikelas($guru_id, false);
            $my_ids = array_column($my_rombels, 'rombel_id');
            if (!in_array($rombel_id, $my_ids)) {
                $this->session->set_flashdata('error', 'Akses ditolak! Anda hanya berhak mengakses siswa di kelas binaan Anda.');
                redirect('raport');
                return;
            }
        }

        $raport = $this->Raport_model->get_raport_siswa($nim, $rombel_id, $tipe_ujian);
        if (!$raport) {
            show_404();
            return;
        }

        $data = [
            'raport'        => $raport,
            'is_massal'     => false,
            'tipe_ujian'    => $tipe_ujian,
            'tanggal_cetak' => date('d F Y')
        ];

        $this->load->view('raport/cetak_raport_resmi', $data);
    }

    /**
     * Cetak Raport Massal 1 Kelas (PSAS atau PSAT)
     */
    public function cetak_massal($rombel_id, $tipe_ujian = 'psas')
    {
        @ini_set('max_execution_time', '300');
        @ini_set('memory_limit', '512M');
        if (function_exists('set_time_limit')) {
            @set_time_limit(300);
        }

        $tipe_ujian = strtolower($tipe_ujian);
        if (!in_array($tipe_ujian, ['psas', 'psat'])) {
            $tipe_ujian = 'psas';
        }

        // Validasi hak akses walikelas (hanya boleh mencetak kelas binaannya)
        $is_admin = $this->_is_admin();
        $guru_id  = $this->_get_current_guru_id();
        if (!$is_admin) {
            $my_rombels = $this->Raport_model->get_rombel_walikelas($guru_id, false);
            $my_ids = array_column($my_rombels, 'rombel_id');
            if (!in_array($rombel_id, $my_ids)) {
                $this->session->set_flashdata('error', 'Akses ditolak! Anda hanya berhak mencetak raport untuk kelas binaan Anda.');
                redirect('raport');
                return;
            }
        }

        $rombel = $this->Raport_model->get_detail_rombel($rombel_id);
        if (!$rombel) {
            show_404();
            return;
        }

        // Ambil raport massal seluruh siswa kelas dengan optimasi query batch ultra cepat
        $raport_semua = $this->Raport_model->get_raport_massal($rombel_id, $tipe_ujian);
        if (empty($raport_semua)) {
            $this->session->set_flashdata('error', 'Tidak ada siswa di kelas ini untuk dicetak.');
            redirect('raport?rombel_id=' . $rombel_id . '&tipe=' . $tipe_ujian);
            return;
        }

        $data = [
            'raport_list'   => $raport_semua,
            'rombel'        => $rombel,
            'is_massal'     => true,
            'tipe_ujian'    => $tipe_ujian,
            'tanggal_cetak' => date('d F Y')
        ];

        $this->load->view('raport/cetak_raport_massal', $data);
    }

    public function arsipkan_nilai_semester($rombel_id, $tipe_ujian = 'psas')
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $tipe_ujian = strtolower($tipe_ujian);
        if (!in_array($tipe_ujian, ['psas', 'psat'], TRUE)) {
            $this->session->set_flashdata('error', 'Jenis semester tidak valid.');
            redirect('raport');
            return;
        }

        $is_admin = $this->_is_admin();
        $guru_id = $this->_get_current_guru_id();
        if (!$is_admin) {
            $my_rombels = $this->Raport_model->get_rombel_walikelas($guru_id, FALSE);
            $my_ids = array_column($my_rombels, 'rombel_id');
            if (!in_array($rombel_id, $my_ids)) {
                $this->session->set_flashdata('error', 'Akses ditolak! Anda hanya dapat mengarsipkan nilai kelas binaan Anda.');
                redirect('raport');
                return;
            }
        }

        $count = $this->Raport_model->arsipkan_nilai_semester($rombel_id, $tipe_ujian);
        if ($count === FALSE) {
            $this->session->set_flashdata('error', 'Arsip nilai gagal disimpan. Pastikan data siswa dan mata pelajaran tersedia, lalu coba lagi.');
        } else {
            $this->session->set_flashdata(
                'success',
                'Arsip nilai ' . strtoupper($tipe_ujian) . ' berhasil disimpan untuk ' . $count . ' data siswa dan mata pelajaran.'
            );
        }

        redirect('raport?rombel_id=' . rawurlencode($rombel_id) . '&tipe=' . $tipe_ujian);
    }

    /**
     * Export Leger Nilai Kelas ke Excel (.xls)
     */
    public function export_excel_leger($rombel_id, $tipe_ujian = 'psas')
    {
        $tipe_ujian = strtolower($tipe_ujian);

        // Validasi hak akses walikelas (hanya boleh export kelas binaannya)
        $is_admin = $this->_is_admin();
        $guru_id  = $this->_get_current_guru_id();
        if (!$is_admin) {
            $my_rombels = $this->Raport_model->get_rombel_walikelas($guru_id, false);
            $my_ids = array_column($my_rombels, 'rombel_id');
            if (!in_array($rombel_id, $my_ids)) {
                $this->session->set_flashdata('error', 'Akses ditolak! Anda hanya berhak mengunduh leger untuk kelas binaan Anda.');
                redirect('raport');
                return;
            }
        }

        $rombel = $this->Raport_model->get_detail_rombel($rombel_id);
        if (!$rombel) {
            show_404();
            return;
        }

        $leger = $this->Raport_model->get_leger_nilai_kelas($rombel_id, $tipe_ujian);
        $sekolah = $this->db->get('tbl_sekolah')->row();
        $tahun_aktif = $this->Raport_model->get_tahun_aktif();

        $data = [
            'rombel'      => $rombel,
            'leger'       => $leger,
            'sekolah'     => $sekolah,
            'tahun_aktif' => $tahun_aktif,
            'tipe_ujian'  => $tipe_ujian
        ];

        $filename = "Leger_Nilai_" . strtoupper($tipe_ujian) . "_" . str_replace([' ', '/', '\\'], '_', $rombel->rombel_nama) . ".xls";

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=$filename");
        header("Pragma: no-cache");
        header("Expires: 0");

        $this->load->view('raport/excel_leger', $data);
    }

    /**
     * Mempertahankan kompatibilitas lama (Laporan Pelanggaran & Reward per Kelas)
     */
    public function laporan_per_kelas()
    {
        $this->db->order_by('tahun_id', 'desc');
        $tahun_list = $this->db->get('tbl_tahunajaran')->result();
        
        $tahun_id = $this->input->get('tahun_id');
        $selected_ta = null;
        
        if (empty($tahun_id)) {
            foreach ($tahun_list as $ta) {
                if (strtolower($ta->status) == 'aktif') {
                    $tahun_id = $ta->tahun_id;
                    $selected_ta = $ta;
                    break;
                }
            }
        } else {
            foreach ($tahun_list as $ta) {
                if ($ta->tahun_id == $tahun_id) {
                    $selected_ta = $ta;
                    break;
                }
            }
        }
        
        $start_date = null;
        $end_date = null;
        $tahun_label = date('Y');
        
        if (!empty($selected_ta)) {
            $tahun_label = $selected_ta->tahun_ajaran;
            $parts = preg_split('/[\s\-\/]+/', trim($selected_ta->tahun_ajaran));
            if (count($parts) >= 2) {
                $start_date = $parts[0] . '-07-01';
                $end_date = $parts[1] . '-06-30';
            } else {
                $start_date = $parts[0] . '-01-01';
                $end_date = $parts[0] . '-12-31';
            }
        }
        
        $rombel_list = $this->Guru_model->rombel_walikelas($tahun_id)->result();
        
        $level = $this->session->userdata('level');
        $is_bk = $this->session->userdata('is_bk');
        
        if ($level == 'guru' && !$is_bk && !$this->_is_admin()) {
            $username = $this->session->userdata('username');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $guru_id = $guru['guru_id'];
                $filtered = [];
                foreach ($rombel_list as $rombel) {
                    if ($rombel->walikelas_id == $guru_id) {
                        $filtered[] = $rombel;
                    }
                }
                $rombel_list = $filtered;
            }
        }
        
        $data_laporan = [];
        
        foreach ($rombel_list as $rombel) {
            $pelanggaran_query = $this->Pelanggaran_model->get_pelanggaran_by_rombel($rombel->rombel_id, $start_date, $end_date);
            $jumlah_pelanggaran = $pelanggaran_query->num_rows();
            
            $total_poin_pelanggaran = 0;
            foreach ($pelanggaran_query->result() as $p) {
                $total_poin_pelanggaran += isset($p->pelanggaran_point) ? (int)$p->pelanggaran_point : 0;
            }
            
            $reward_query = $this->Pelanggaran_model->get_reward_by_rombel($rombel->rombel_id, $start_date, $end_date);
            $jumlah_reward = $reward_query->num_rows();
            
            $total_poin_reward = 0;
            foreach ($reward_query->result() as $r) {
                $total_poin_reward += isset($r->reward_point) ? (int)$r->reward_point : 0;
            }
            
            $poin_bersih = $total_poin_reward - $total_poin_pelanggaran;
            
            $data_laporan[] = [
                'rombel_id'              => $rombel->rombel_id,
                'rombel_nama'            => $rombel->rombel_nama,
                'walikelas'              => $rombel->guru_namalengkap ?? 'Belum Ditentukan',
                'jumlah_siswa'           => $rombel->jumlah_siswa ?? 0,
                'jumlah_pelanggaran'     => $jumlah_pelanggaran,
                'total_poin_pelanggaran' => $total_poin_pelanggaran,
                'jumlah_reward'          => $jumlah_reward,
                'total_poin_reward'      => $total_poin_reward,
                'poin_bersih'            => $poin_bersih
            ];
        }
        
        usort($data_laporan, function($a, $b) {
            return $b['poin_bersih'] <=> $a['poin_bersih'];
        });
        
        $data = [
            'judul'                      => 'Laporan Pelanggaran & Reward per Kelas',
            'tanggal'                    => $tahun_label,
            'tahun_list'                 => $tahun_list,
            'tahun_id'                   => $tahun_id,
            'laporan'                    => $data_laporan,
            'total_kelas'                => count($data_laporan),
            'total_pelanggaran_all'      => array_sum(array_column($data_laporan, 'jumlah_pelanggaran')),
            'total_reward_all'           => array_sum(array_column($data_laporan, 'jumlah_reward')),
            'total_poin_pelanggaran_all' => array_sum(array_column($data_laporan, 'total_poin_pelanggaran')),
            'total_poin_reward_all'      => array_sum(array_column($data_laporan, 'total_poin_reward'))
        ];
        
        $this->load->view('head', $data);
        $this->load->view('raport_laporan_per_kelas', $data);
        $this->load->view('footer', $data);
    }
}
