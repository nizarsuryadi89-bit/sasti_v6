<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karya extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->load->model('Karya_model');
        $this->load->model('Materi_model');
        $this->load->model('Siswa_model');
        $this->load->model('Guru_model');
        date_default_timezone_set('Asia/Jakarta');
    }

    /**
     * Halaman Utama: Galeri & Inventaris Karya Siswa
     */
    public function index()
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        // Filter parameter
        $filters = [
            'kategori'   => $this->input->get('kategori'),
            'rombel_id'  => $this->input->get('rombel_id'),
            'tahun_id'   => $this->input->get('tahun_id'),
            'search'     => $this->input->get('search'),
            'status'     => $this->input->get('status') ?: 'approved',
        ];

        // Jika siswa membuka, bisa melihat semua karya publik atau filternya sendiri
        if ($level == 'siswa' && $this->input->get('saya') == '1') {
            $filters['siswa_nim'] = $username;
        }

        $data['judul'] = 'Inventaris & Galeri Karya Siswa';
        $data['kategori_aktif'] = $filters['kategori'] ?: 'semua';
        $data['search'] = $filters['search'];
        $data['karya_list'] = $this->Karya_model->get_karya_list($filters, 60, 0);
        $data['total_karya'] = $this->Karya_model->count_karya($filters);

        // Stats Ringkasan
        $data['stat_total'] = $this->db->count_all('tbl_karya_siswa');
        $data['stat_p5'] = $this->db->where('kategori', 'proyek_p5')->count_all_results('tbl_karya_siswa');
        $data['stat_featured'] = $this->db->where('status', 'featured')->count_all_results('tbl_karya_siswa');
        $data['stat_kontributor'] = $this->db->select('COUNT(DISTINCT siswa_nim) as c')->get('tbl_karya_siswa')->row()->c ?? 0;

        // Pilihan Rombel & Tahun Ajaran untuk Filter
        $data['rombel_list'] = $this->db->order_by('rombel_nama', 'ASC')->get('tbl_rombel')->result();
        $data['tahun_list'] = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->result();

        $data['is_staff'] = in_array($level, ['administrator', 'superadmin', 'admin', 'guru']);

        $this->load->view('head', $data);
        $this->load->view('karya/index', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Halaman Tarik & Kurasi Massal dari Materi/Tugas Lama
     */
    public function tarik_materi()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin', 'guru'])) {
            redirect('karya');
            return;
        }

        $guru_id = null;
        if ($level == 'guru') {
            $g = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($g) $guru_id = $g['guru_id'];
        }

        $selected_materi_id = $this->input->get('materi_id');

        $data['judul'] = 'Kurasi Karya dari Tugas Materi';
        $data['materi_list'] = $this->Karya_model->get_materi_list_with_respon($guru_id);
        $data['selected_materi_id'] = $selected_materi_id;
        $data['candidates'] = [];
        $data['selected_materi'] = null;

        if ($selected_materi_id) {
            $data['selected_materi'] = $this->Materi_model->get_materi_by_id($selected_materi_id);
            $data['candidates'] = $this->Karya_model->get_respon_candidates_by_materi($selected_materi_id);
        }

        $this->load->view('head', $data);
        $this->load->view('karya/tarik_materi', $data);
        $this->load->view('footer', $data);
    }

    /**
     * AJAX: Simpan / Kurasi 1 Respon Siswa ke Inventaris Karya
     * Bisa dipanggil dari respon_materi.php atau modal kurasi
     */
    public function ajax_simpan_dari_respon()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin', 'guru'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
            return;
        }

        $respon_id = $this->input->post('respon_id');
        if (!$respon_id) {
            echo json_encode(['status' => false, 'message' => 'ID respon tidak valid']);
            return;
        }

        $custom_data = [
            'kategori'    => $this->input->post('kategori') ?: 'proyek_tugas',
            'judul_karya' => $this->input->post('judul_karya'),
            'deskripsi'   => $this->input->post('deskripsi'),
            'status'      => $this->input->post('status') ?: 'approved',
            'visibilitas' => $this->input->post('visibilitas') ?: 'publik',
        ];

        $res = $this->Karya_model->simpan_karya_dari_respon($respon_id, $custom_data);
        echo json_encode($res);
    }

    /**
     * AJAX: Toggle status karya dari respon materi (Simpan / Batalkan)
     */
    public function ajax_toggle_karya()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin', 'guru'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
            return;
        }

        $respon_id = $this->input->post('respon_id');
        $kategori = $this->input->post('kategori') ?: 'proyek_tugas';

        $existing = $this->Karya_model->get_karya_by_materi_respon($respon_id);
        if ($existing) {
            // Hapus dari inventaris
            $this->Karya_model->hapus_karya($existing->id);
            echo json_encode([
                'status' => true,
                'is_curated' => false,
                'message' => 'Karya dihapus dari inventaris karya siswa'
            ]);
        } else {
            // Tambahkan ke inventaris
            $res = $this->Karya_model->simpan_karya_dari_respon($respon_id, ['kategori' => $kategori]);
            $res['is_curated'] = true;
            echo json_encode($res);
        }
    }

    /**
     * AJAX: Import Massal dari Materi
     */
    public function ajax_bulk_import()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin', 'guru'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
            return;
        }

        $materi_id = $this->input->post('materi_id');
        $respon_ids = $this->input->post('respon_ids');
        $kategori = $this->input->post('kategori') ?: 'proyek_tugas';

        if (empty($respon_ids) || !is_array($respon_ids)) {
            echo json_encode(['status' => false, 'message' => 'Pilih minimal satu respon siswa']);
            return;
        }

        $res = $this->Karya_model->bulk_import_from_materi($materi_id, $respon_ids, $kategori);
        echo json_encode($res);
    }

    /**
     * AJAX: Hapus karya dari inventaris
     */
    public function ajax_hapus()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin', 'guru'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
            return;
        }

        $karya_id = $this->input->post('karya_id');
        if ($this->Karya_model->hapus_karya($karya_id)) {
            echo json_encode(['status' => true, 'message' => 'Karya berhasil dihapus dari inventaris']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus karya']);
        }
    }

    /**
     * AJAX: Ambil detail karya untuk modal preview
     */
    public function ajax_detail($id)
    {
        $karya = $this->Karya_model->get_karya_by_id($id);
        if (!$karya) {
            echo json_encode(['status' => false, 'message' => 'Karya tidak ditemukan']);
            return;
        }

        // Increment views counter
        $this->db->set('dilihat', 'dilihat + 1', false)->where('id', $id)->update('tbl_karya_siswa');

        echo json_encode(['status' => true, 'data' => $karya]);
    }

    /**
     * AJAX: Toggle status featured (Karya Pilihan)
     */
    public function ajax_toggle_featured()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin', 'guru'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak']);
            return;
        }

        $id = $this->input->post('id');
        $karya = $this->Karya_model->get_karya_by_id($id);
        if (!$karya) {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan']);
            return;
        }

        $new_status = ($karya->status == 'featured') ? 'approved' : 'featured';
        $this->db->where('id', $id)->update('tbl_karya_siswa', ['status' => $new_status]);

        echo json_encode([
            'status' => true,
            'new_status' => $new_status,
            'message' => $new_status == 'featured' ? 'Karya ditandai sebagai Pilihan Utama (Featured) ⭐' : 'Tanda Featured dicabut'
        ]);
    }
}
