<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Upload $upload
 * @property CI_Image_lib $image_lib
 * @property CI_DB_query_builder $db
 * @property Jurnal_harian_model $Jurnal_harian_model
 * @property Guru_model $Guru_model
 * @property Siswa_model $Siswa_model
 */
class Jurnal_harian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('auth');
        }
        $this->load->model('Jurnal_harian_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->library('upload');
        $this->load->library('image_lib');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['jurnal_list'] = $this->Jurnal_harian_model->get_all($user_id);
        $data['stats'] = $this->Jurnal_harian_model->get_stats($user_id);
        $data['already_filled_today'] = $this->Jurnal_harian_model->check_duplicate($user_id, date('Y-m-d'));

        $total_isi = isset($data['stats']['total_jurnal']) ? (int)$data['stats']['total_jurnal'] : 0;
        $total_kebiasaan = isset($data['stats']['total_kebiasaan']) ? (int)$data['stats']['total_kebiasaan'] : 0;

        // Grading logic based on habit performance
        $grade = 'C';
        if ($total_isi >= 20 && $total_kebiasaan >= 120) {
            $grade = 'A+';
        } elseif ($total_isi >= 14 && $total_kebiasaan >= 70) {
            $grade = 'A';
        } elseif ($total_isi >= 7 && $total_kebiasaan >= 35) {
            $grade = 'B';
        }

        $data['grade'] = $grade;
        $data['nim'] = $this->session->userdata('username');

        $this->load->view('head');
        $this->load->view('jurnal_harian/index', $data);
        $this->load->view('footer');
    }

    public function tambah()
    {
        $user_id = $this->session->userdata('user_id');
        $data['existing_dates'] = array_column($this->Jurnal_harian_model->get_all($user_id), 'tanggal');

        $this->load->view('head');
        $this->load->view('jurnal_harian/form', $data);
        $this->load->view('footer');
    }

    public function simpan()
    {
        $user_id = $this->session->userdata('user_id');
        $tanggal = $this->input->post('tanggal') ?: date('Y-m-d');
        $today = date('Y-m-d');

        // Prevent Future Dating
        if ($tanggal > $today) {
            $this->session->set_flashdata('error', 'Gagal: Tidak dapat mengisi jurnal untuk tanggal di masa depan!');
            redirect('jurnal_harian/tambah');
        }

        // Validasi Unique Date per User
        if ($this->Jurnal_harian_model->check_duplicate($user_id, $tanggal)) {
            $this->session->set_flashdata('error', 'Jurnal Harian untuk tanggal ' . date('d-m-Y', strtotime($tanggal)) . ' sudah pernah diisi!');
            redirect('jurnal_harian/tambah');
        }

        $data = [
            'user_id' => $user_id,
            'tanggal' => $tanggal,
            'kebiasaan_1' => $this->input->post('kebiasaan_1') ? 1 : 0,
            'kebiasaan_2' => $this->input->post('kebiasaan_2') ? 1 : 0,
            'kebiasaan_3' => $this->input->post('kebiasaan_3') ? 1 : 0,
            'kebiasaan_4' => $this->input->post('kebiasaan_4') ? 1 : 0,
            'kebiasaan_5' => $this->input->post('kebiasaan_5') ? 1 : 0,
            'kebiasaan_6' => $this->input->post('kebiasaan_6') ? 1 : 0,
            'kebiasaan_7' => $this->input->post('kebiasaan_7') ? 1 : 0,
            'catatan_refleksi' => $this->input->post('catatan_refleksi')
        ];

        if ($this->Jurnal_harian_model->insert($data)) {
            $this->session->set_flashdata('success', 'Jurnal Harian 7 Kebiasaan Anak Hebat berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan jurnal!');
        }

        redirect('jurnal_harian');
    }

    public function detail($id)
    {
        $jurnal = $this->Jurnal_harian_model->get_by_id($id);
        if (!$jurnal || ($jurnal['user_id'] != $this->session->userdata('user_id') && !in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator']))) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('jurnal_harian');
        }

        $data['jurnal'] = $jurnal;
        $this->load->view('head');
        $this->load->view('jurnal_harian/detail', $data);
        $this->load->view('footer');
    }

    public function statistik()
    {
        $tanggal_start = $this->input->get('start_date');
        $tanggal_end = $this->input->get('end_date');

        $data['summary'] = $this->Jurnal_harian_model->get_dashboard_stats($tanggal_start, $tanggal_end);
        $class_stats = $this->Jurnal_harian_model->get_class_comparison($tanggal_start, $tanggal_end);

        $angkatan_stats = [];
        foreach ($class_stats as &$c) {
            $c['persen_partisipasi'] = ($c['total_siswa'] > 0) ? ($c['jumlah_mengisi'] / $c['total_siswa']) * 100 : 0;

            $parts = explode(' ', $c['rombel_nama']);
            $angkatan = $parts[0];

            if (!isset($angkatan_stats[$angkatan])) {
                $angkatan_stats[$angkatan] = [
                    'nama' => $angkatan,
                    'total_siswa' => 0,
                    'jumlah_mengisi' => 0,
                    'total_aksi' => 0
                ];
            }

            $angkatan_stats[$angkatan]['total_siswa'] += $c['total_siswa'];
            $angkatan_stats[$angkatan]['jumlah_mengisi'] += $c['jumlah_mengisi'];
            $angkatan_stats[$angkatan]['total_aksi'] += $c['total_aksi'];
        }

        foreach ($angkatan_stats as &$a) {
            $a['persen_partisipasi'] = ($a['total_siswa'] > 0) ? ($a['jumlah_mengisi'] / $a['total_siswa']) * 100 : 0;
        }

        $data['class_stats'] = $class_stats;
        $data['angkatan_stats'] = $angkatan_stats;
        $data['leaderboard'] = $this->Jurnal_harian_model->get_top_contributors();

        $data['filter'] = [
            'start_date' => $tanggal_start,
            'end_date' => $tanggal_end
        ];

        $this->load->view('head');
        $this->load->view('jurnal_harian/statistik', $data);
        $this->load->view('footer');
    }

    public function rekap()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');

        $data['is_admin'] = ($level == 'administrator' || $level == 'operator');
        $data['rombel_list'] = [];
        $data['selected_rombel'] = $this->input->get('rombel_id');
        $data['selected_status'] = $this->input->get('status_isi');
        $data['start_date'] = $this->input->get('start_date');
        $data['end_date'] = $this->input->get('end_date');

        if ($data['is_admin']) {
            $data['rombel_list'] = $this->Guru_model->rombel_aktif()->result_array();
        } else {
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
                $this->db->where('tbl_rombel.walikelas_id', $guru['guru_id']);
                $this->db->where('tbl_tahunajaran.status', 'Aktif');
                $data['rombel_list'] = $this->db->get('tbl_rombel')->result_array();

                if (empty($data['selected_rombel']) && !empty($data['rombel_list'])) {
                    $data['selected_rombel'] = $data['rombel_list'][0]['rombel_id'];
                }
            }
        }

        $data['students'] = [];
        if ($data['selected_rombel'] && $data['selected_rombel'] != 'all') {
            $data['students'] = $this->Jurnal_harian_model->get_rekap_siswa($data['selected_rombel'], $data['selected_status'], $data['start_date'], $data['end_date']);
        } elseif ($data['is_admin']) {
            $data['students'] = $this->Jurnal_harian_model->get_rekap_siswa(null, $data['selected_status'], $data['start_date'], $data['end_date']);
            if (empty($data['selected_rombel'])) {
                $data['selected_rombel'] = 'all';
            }
        }

        $this->load->view('head');
        $this->load->view('jurnal_harian/rekap', $data);
        $this->load->view('footer');
    }

    public function rekap_harian()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');

        $data['is_admin'] = ($level == 'administrator' || $level == 'operator');
        $data['rombel_list'] = [];
        $data['selected_rombel'] = $this->input->get('rombel_id');
        $data['start_date'] = $this->input->get('start_date');
        $data['end_date'] = $this->input->get('end_date');

        if ($data['is_admin']) {
            $data['rombel_list'] = $this->Guru_model->rombel_aktif()->result_array();
        } else {
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                $this->db->where('walikelas_id', $guru['guru_id']);
                $data['rombel_list'] = $this->db->get('tbl_rombel')->result_array();

                if (empty($data['selected_rombel']) && !empty($data['rombel_list'])) {
                    $data['selected_rombel'] = $data['rombel_list'][0]['rombel_id'];
                }
            }
        }

        $data['rekap'] = ['students' => [], 'dates' => [], 'entries' => []];
        if ($data['selected_rombel']) {
            $data['rekap'] = $this->Jurnal_harian_model->get_rekap_harian($data['selected_rombel'], $data['start_date'], $data['end_date']);
        }

        $this->load->view('head');
        $this->load->view('jurnal_harian/rekap_harian', $data);
        $this->load->view('footer');
    }

    public function rekap_siswa($nim)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Siswa_model');
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Siswa tidak ditemukan.');
            redirect('jurnal_harian/rekap');
        }

        $user = $this->db->where('username', $nim)->get('users')->row();
        if (!$user) {
            $this->session->set_flashdata('error', 'User account not found.');
            redirect('jurnal_harian/rekap');
        }

        $data['siswa'] = $siswa;
        $data['jurnals'] = $this->Jurnal_harian_model->get_jurnal_siswa_detailed($user->id);

        $this->load->view('head');
        $this->load->view('jurnal_harian/rekap_siswa', $data);
        $this->load->view('footer');
    }

    public function sertifikat($nim)
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        if (!in_array($level, ['administrator', 'guru', 'operator']) && $username != $nim) {
            redirect('home');
        }

        $this->load->model('Siswa_model');
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Siswa tidak ditemukan.');
            redirect('jurnal_harian/rekap');
        }

        $user = $this->db->where('username', $nim)->get('users')->row();
        if (!$user) {
            $this->session->set_flashdata('error', 'User account not found.');
            redirect('jurnal_harian/rekap');
        }

        $stats = $this->Jurnal_harian_model->get_stats($user->id);
        $total_isi = isset($stats['total_jurnal']) ? (int)$stats['total_jurnal'] : 0;
        $total_kebiasaan = isset($stats['total_kebiasaan']) ? (int)$stats['total_kebiasaan'] : 0;

        $grade = 'C';
        if ($total_isi >= 20 && $total_kebiasaan >= 120) {
            $grade = 'A+';
        } elseif ($total_isi >= 14 && $total_kebiasaan >= 70) {
            $grade = 'A';
        } elseif ($total_isi >= 7 && $total_kebiasaan >= 35) {
            $grade = 'B';
        }

        $data['siswa'] = $siswa;
        $data['total_isi'] = $total_isi;
        $data['total_kebiasaan'] = $total_kebiasaan;
        $data['grade'] = $grade;
        $data['tanggal_cetak'] = date('d F Y');

        $this->load->view('jurnal_harian/sertifikat', $data);
    }

    public function sertifikat_masal($rombel_id = null)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $students = $this->Jurnal_harian_model->get_rekap_siswa($rombel_id, 'sudah');

        if (empty($students)) {
            $this->session->set_flashdata('error', 'Tidak ada data siswa yang telah mengisi jurnal harian.');
            redirect('jurnal_harian/rekap');
        }

        foreach ($students as &$s) {
            $total_isi = (int)$s['total_isi'];
            $total_kebiasaan = (int)$s['total_kebiasaan'];

            $grade = 'C';
            if ($total_isi >= 20 && $total_kebiasaan >= 120) {
                $grade = 'A+';
            } elseif ($total_isi >= 14 && $total_kebiasaan >= 70) {
                $grade = 'A';
            } elseif ($total_isi >= 7 && $total_kebiasaan >= 35) {
                $grade = 'B';
            }
            
            $s['grade'] = $grade;
        }

        $data['students'] = $students;
        $data['tanggal_cetak'] = date('d F Y');

        $this->load->view('jurnal_harian/sertifikat_masal', $data);
    }

    public function update_approval_ajax()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $id = $this->input->post('id');
        $nilai = $this->input->post('nilai');
        $keterangan = $this->input->post('keterangan');
        $is_approved = $this->input->post('is_approved');

        $data = [
            'nilai' => $nilai,
            'keterangan_guru' => $keterangan,
            'is_approved' => $is_approved,
            'approver_id' => $this->session->userdata('user_id'),
            'approval_tanggal' => date('Y-m-d H:i:s')
        ];

        if ($this->Jurnal_harian_model->update_approval($id, $data)) {
            echo json_encode(['status' => true, 'message' => 'Berhasil diperbarui']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal memperbarui']);
        }
    }

    public function get_jurnal_siswa_ajax($nim)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $user = $this->db->where('username', $nim)->get('users')->row();
        if (!$user) {
            echo json_encode(['status' => false, 'message' => 'User not found']);
            return;
        }

        $jurnals = $this->Jurnal_harian_model->get_jurnal_siswa_detailed($user->id);

        echo json_encode([
            'status' => true,
            'data' => $jurnals
        ]);
    }

    public function approve_bulk_ajax()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $nims = $this->input->post('nims');
        if (empty($nims)) {
            echo json_encode(['status' => false, 'message' => 'Tidak ada siswa yang dipilih']);
            return;
        }

        $data = [
            'nilai' => 100,
            'is_approved' => 1,
            'approver_id' => $this->session->userdata('user_id'),
            'approval_tanggal' => date('Y-m-d H:i:s'),
            'keterangan_guru' => 'Approved via Bulk System'
        ];

        if ($this->Jurnal_harian_model->bulk_approve_by_nims($nims, $data)) {
            echo json_encode(['status' => true, 'message' => 'Berhasil menyetujui jurnal terpilih']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menyetujui atau tidak ada jurnal pending']);
        }
    }

    public function print_rekap_harian($rombel_id)
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $tanggal_start = $this->input->get('start_date');
        $tanggal_end = $this->input->get('end_date');

        if ($rombel_id == 'all') {
            $data['rombel'] = ['rombel_nama' => 'Semua Kelas'];
        } else {
            $this->db->where('rombel_id', $rombel_id);
            $data['rombel'] = $this->db->get('tbl_rombel')->row_array();

            if (empty($data['rombel'])) {
                show_404();
            }
        }

        $data['rekap'] = $this->Jurnal_harian_model->get_rekap_harian($rombel_id, $tanggal_start, $tanggal_end);
        $data['start_date'] = $tanggal_start;
        $data['end_date'] = $tanggal_end;

        $data['walikelas'] = null;
        if ($rombel_id != 'all' && !empty($data['rombel']['walikelas_id'])) {
            $this->db->where('guru_id', $data['rombel']['walikelas_id']);
            $data['walikelas'] = $this->db->get('tbl_guru')->row_array();
        }

        $this->load->view('jurnal_harian/print_rekap_harian', $data);
    }

    public function print_rekap_global()
    {
        if ($this->session->userdata('level') != 'administrator' && $this->session->userdata('level') != 'operator') {
            redirect('home');
        }

        $tanggal_start = $this->input->get('start_date');
        $tanggal_end = $this->input->get('end_date');

        $data['summary'] = $this->Jurnal_harian_model->get_class_comparison($tanggal_start, $tanggal_end);
        $data['stats'] = $this->Jurnal_harian_model->get_participation_stats('all');
        $data['filter'] = [
            'start_date' => $tanggal_start,
            'end_date' => $tanggal_end
        ];

        $this->load->view('jurnal_harian/print_rekap_global', $data);
    }

    public function delete_ajax($id)
    {
        if ($this->session->userdata('level') != 'administrator') {
            echo json_encode(['status' => false, 'message' => 'Hanya Administrator yang dapat menghapus data.']);
            return;
        }

        if ($this->Jurnal_harian_model->delete_entry($id)) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus data.']);
        }
    }

    public function get_gallery_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $rombel_id = $this->input->get('rombel_id');
        $photos = $this->Jurnal_harian_model->get_recent_photos($tanggal, $tanggal, $rombel_id);

        $html = '';

        if (empty($photos)) {
            $html .= '<div class="text-center py-5">
                        <i class="bi bi-camera-fill text-muted display-1 opacity-25"></i>
                        <p class="text-muted fw-bold mt-3">Belum ada foto kegiatan pada tanggal ' . date('d/m/Y', strtotime($tanggal)) . '.</p>
                      </div>';
        } else {
            $html .= '<div class="row g-3">';
            $remote_base = 'https://siaga.sman4-tsm.sch.id/assets/uploads/jurnal/';
            foreach ($photos as $p) {
                if ($p['foto_kegiatan']) {
                    $fn = $p['foto_kegiatan'];
                    $url = file_exists(FCPATH . 'assets/uploads/jurnal/' . $fn) ? base_url('assets/uploads/jurnal/' . $fn) : $remote_base . $fn;
                    $fallback = $remote_base . $fn;
                    $title = 'Bukti Kebiasaan - ' . htmlspecialchars($p['nama']) . ' (' . htmlspecialchars($p['rombel_nama']) . ')';
                    $nama = htmlspecialchars($p['nama']);
                    $rombel = htmlspecialchars($p['rombel_nama']);
                    $html .= '<div class="col-6 col-md-3 col-lg-2">
                                <div class="collage-item" onclick="viewPhoto(\'' . $url . '\', \'' . addslashes($title) . '\')">
                                    <img src="' . $url . '" loading="lazy" onerror="if(this.src!=\'' . $fallback . '\'){this.src=\'' . $fallback . '\';}">
                                    <div class="collage-overlay">
                                        <p class="extra-small fw-bold mb-0">' . $nama . '</p>
                                        <small class="extra-small opacity-75">Kebiasaan &bull; ' . $rombel . '</small>
                                    </div>
                                </div>
                              </div>';
                }
            }
            $html .= '</div>';
        }

        echo json_encode(['status' => true, 'html' => $html]);
    }

    private function _resize_image($file_path)
    {
        $config['image_library'] = 'gd2';
        $config['source_image'] = $file_path;
        $config['maintain_ratio'] = TRUE;
        $config['width'] = 1000;
        $config['height'] = 1000;
        $config['quality'] = 70;

        $this->image_lib->initialize($config);
        $this->image_lib->resize();
        $this->image_lib->clear();
    }
}
