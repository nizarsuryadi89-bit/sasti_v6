<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Website Resmi SMAN 4 Tasikmalaya
 * Terintegrasi penuh dengan ekosistem SASTI
 * 
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Web_model $Web_model
 * @property Sekolah_model $Sekolah_model
 */
class Web extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library('session');
        $this->load->helper(['url', 'text', 'form']);
        $this->load->model('Web_model');
        $this->load->model('Sekolah_model');
    }

    private function _common_data($title = '')
    {
        $sekolah = $this->Sekolah_model->get_sekolah_data()->row();
        $profil = $this->Web_model->get_profil();
        $stats = $this->Web_model->get_stats();

        return [
            'page_title' => $title ? $title . ' - SMAN 4 Tasikmalaya' : 'SMAN 4 Tasikmalaya - Patas Teratas Patas Berkualitas',
            'sekolah' => $sekolah,
            'profil' => $profil,
            'stats' => $stats
        ];
    }

    public function index()
    {
        $data = $this->_common_data();
        $data['banners'] = $this->Web_model->get_banners('aktif');
        $data['berita_terbaru'] = $this->Web_model->get_berita(6);
        $data['pengumuman'] = $this->Web_model->get_pengumuman_web(5);
        $data['agendas'] = $this->Web_model->get_agenda(4);
        $data['guru_list'] = $this->Web_model->get_guru_list(16);
        $data['fasilitas'] = $this->Web_model->get_fasilitas('aktif');
        $data['prestasi'] = $this->Web_model->get_prestasi('aktif');
        $data['ekskul'] = $this->Web_model->get_ekskul_list(12);
        $data['videos'] = $this->Web_model->get_videos('aktif');
        $data['galeri'] = $this->Web_model->get_galeri_list(6);
        $data['galeri_aksi_terbaru'] = $this->Web_model->get_galeri_aksi_photos([], 8, 0);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/index', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function profil($section = 'sejarah')
    {
        $valid_sections = ['sejarah', 'visi_misi', 'arti_logo', 'sambutan', 'mars_himne', 'kurikulum'];
        if (!in_array($section, $valid_sections)) {
            $section = 'sejarah';
        }

        $titles = [
            'sejarah' => 'Sejarah SMAN 4 Tasikmalaya',
            'visi_misi' => 'Visi & Misi Sekolah',
            'arti_logo' => 'Arti & Filosofi Lambang Patas',
            'sambutan' => 'Sambutan Kepala Sekolah',
            'mars_himne' => 'Mars & Himne SMAN 4',
            'kurikulum' => 'Struktur Kurikulum & Pembelajaran'
        ];

        $data = $this->_common_data($titles[$section]);
        $data['active_section'] = $section;

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/profil', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function berita()
    {
        $kategori = $this->input->get('kategori', TRUE) ?: 'Semua';
        $search = $this->input->get('q', TRUE);

        $data = $this->_common_data('Berita & Artikel Sekolah');
        
        if (!empty($search)) {
            $this->db->where('status', 'publish');
            $this->db->group_start();
            $this->db->like('judul', $search);
            $this->db->or_like('isi', $search);
            $this->db->or_like('ringkasan', $search);
            $this->db->group_end();
            $this->db->order_by('tanggal', 'DESC');
            $data['berita_list'] = $this->db->get('tbl_web_berita')->result();
        } else {
            $data['berita_list'] = $this->Web_model->get_berita(20, $kategori);
        }

        $data['selected_kategori'] = $kategori;
        $data['search_keyword'] = $search;

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/berita', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function berita_detail($slug = '')
    {
        if (empty($slug)) {
            redirect('berita');
        }

        $berita = $this->Web_model->get_berita_by_slug($slug);
        if (!$berita) {
            // Coba cari by ID jika numerik
            if (is_numeric($slug)) {
                $berita = $this->Web_model->get_berita_by_id($slug);
            }
            if (!$berita) {
                show_404();
            }
        }

        // Increment Views
        $this->Web_model->increment_berita_views($berita->id);

        $data = $this->_common_data($berita->judul);
        $data['berita'] = $berita;
        $data['related_posts'] = $this->Web_model->get_berita(3, $berita->kategori);
        $data['komentar_list'] = $this->Web_model->get_komentar_approved_by_berita($berita->id);
        $data['total_komentar'] = count($data['komentar_list']);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/berita_detail', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function kirim_komentar()
    {
        if ($this->input->method() !== 'post') {
            redirect('web/berita');
        }

        $berita_id = (int)$this->input->post('berita_id');
        $slug = $this->input->post('slug', TRUE);
        $redirect_url = !empty($slug) ? 'web/berita_detail/' . $slug . '#komentar-section' : 'web/berita';

        // Honeypot spam bot check
        $honeypot = $this->input->post('website_url');
        if (!empty($honeypot)) {
            redirect($redirect_url);
            return;
        }

        $nama = trim($this->input->post('nama', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $isi = trim($this->input->post('isi'));

        if (empty($nama) || empty($email) || empty($isi)) {
            $this->session->set_flashdata('comment_error', 'Nama, email, dan isi komentar wajib diisi.');
            redirect($redirect_url);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('comment_error', 'Format alamat email tidak valid.');
            redirect($redirect_url);
            return;
        }

        if (strlen($nama) < 3 || strlen($nama) > 100) {
            $this->session->set_flashdata('comment_error', 'Nama lengkap harus antara 3 sampai 100 karakter.');
            redirect($redirect_url);
            return;
        }

        if (strlen($isi) < 5 || strlen($isi) > 2000) {
            $this->session->set_flashdata('comment_error', 'Isi komentar harus antara 5 sampai 2000 karakter.');
            redirect($redirect_url);
            return;
        }

        // Pastikan berita ada
        $berita = $this->Web_model->get_berita_by_id($berita_id);
        if (!$berita) {
            $this->session->set_flashdata('comment_error', 'Berita tidak ditemukan.');
            redirect('web/berita');
            return;
        }

        // Rate Limiting per IP (maksimal 5 komentar per 10 menit)
        $ip = $this->input->ip_address();
        $ten_mins_ago = date('Y-m-d H:i:s', strtotime('-10 minutes'));
        $recent_count = $this->db->where('ip_address', $ip)
                                 ->where('created_at >=', $ten_mins_ago)
                                 ->count_all_results('tbl_web_berita_komentar');
        if ($recent_count >= 5) {
            $this->session->set_flashdata('comment_error', 'Anda telah mengirimkan terlalu banyak komentar dalam waktu singkat. Mohon tunggu beberapa saat sebelum mengirim komentar kembali.');
            redirect($redirect_url);
            return;
        }

        $data_komentar = [
            'berita_id' => $berita_id,
            'parent_id' => !empty($this->input->post('parent_id')) ? (int)$this->input->post('parent_id') : null,
            'nama' => htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'),
            'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
            'isi' => strip_tags($isi),
            'ip_address' => $ip,
            'user_agent' => substr((string)$this->input->user_agent(), 0, 255)
        ];

        if ($this->Web_model->insert_komentar($data_komentar)) {
            $this->session->set_flashdata('comment_success', 'Terima kasih! Komentar Anda berhasil dikirim dan akan ditampilkan setelah disetujui (approve) oleh Admin.');
        } else {
            $this->session->set_flashdata('comment_error', 'Gagal mengirim komentar. Silakan coba kembali.');
        }

        redirect($redirect_url);
    }

    public function agenda()
    {
        $data = $this->_common_data('Agenda & Kalender Kegiatan');
        $data['agenda_list'] = $this->Web_model->get_all_agenda();

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/agenda', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function guru()
    {
        $search = $this->input->get('q', TRUE);
        $data = $this->_common_data('Direktori Guru & Tenaga Kependidikan');
        $data['guru_list'] = $this->Web_model->get_guru_list(100, $search);
        $data['search_keyword'] = $search;

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/guru', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function fasilitas()
    {
        $data = $this->_common_data('Fasilitas & Sarana Prasarana');
        $data['fasilitas_list'] = $this->Web_model->get_fasilitas('aktif');

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/fasilitas', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function prestasi()
    {
        $data = $this->_common_data('Prestasi Siswa & Sekolah');
        $data['prestasi_list'] = $this->Web_model->get_prestasi('aktif');

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/prestasi', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function ekskul($id = null)
    {
        if ($id !== null) {
            return $this->ekskul_detail($id);
        }

        $data = $this->_common_data('Ekstrakurikuler & Organisasi Siswa');
        $data['ekskul_list'] = $this->Web_model->get_ekskul_list(50);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/ekskul', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function ekskul_detail($id = null)
    {
        if (empty($id)) {
            redirect('web/ekskul');
            return;
        }

        $ekskul = $this->Web_model->get_ekskul_detail($id);
        if (!$ekskul) {
            show_404();
            return;
        }

        $data = $this->_common_data($ekskul->ekskul_nama . ' - Profil Ekstrakurikuler');
        $data['ekskul'] = $ekskul;
        $data['pengurus'] = $this->Web_model->get_ekskul_pengurus($ekskul);
        $data['prestasi'] = $this->Web_model->get_ekskul_prestasi($id);
        $data['proker'] = $this->Web_model->get_ekskul_proker($id);
        $data['jumlah_anggota'] = $this->Web_model->get_ekskul_active_members_count($id);
        $data['anggota_list'] = $this->Web_model->get_ekskul_active_members($id);
        $data['other_ekskul'] = $this->Web_model->get_other_ekskul($id, 4);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/ekskul_detail', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function galeri($tab = null)
    {
        $tab_active = $this->input->get('tab', TRUE) ?: ($tab ?: 'aksi');
        if (!in_array($tab_active, ['aksi', 'album'])) {
            $tab_active = 'aksi';
        }

        $data = $this->_common_data('Galeri & Dokumentasi Aksi Siswa');
        $data['tab_active'] = $tab_active;

        // Data pendukung Galeri Aksi Siswa
        $data['rombel_list'] = $this->Web_model->get_rombel_list();
        $data['tanggal_list'] = $this->Web_model->get_tanggal_aksi_tersedia(15);
        $data['stats_aksi'] = $this->Web_model->get_stats_galeri_aksi();

        $filters = [
            'kategori' => $this->input->get('kategori', TRUE) ?: 'all',
            'tanggal' => $this->input->get('tanggal', TRUE) ?: '',
            'rombel_id' => $this->input->get('rombel_id', TRUE) ?: '',
            'q' => $this->input->get('q', TRUE) ?: ''
        ];

        $data['filters'] = $filters;
        $data['galeri_aksi'] = $this->Web_model->get_galeri_aksi_photos($filters, 24, 0);
        $data['total_aksi_filtered'] = $this->Web_model->count_galeri_aksi_photos($filters);

        // Data Album Kegiatan Google Photos
        $data['galeri_list'] = $this->Web_model->get_galeri_list(30);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/galeri', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function galeri_aksi()
    {
        return $this->galeri('aksi');
    }

    /**
     * Endpoint API JSON untuk AJAX pagination & live filter galeri aksi
     */
    public function api_galeri_aksi()
    {
        header('Content-Type: application/json');

        $filters = [
            'kategori' => $this->input->get('kategori', TRUE) ?: 'all',
            'tanggal' => $this->input->get('tanggal', TRUE) ?: '',
            'rombel_id' => $this->input->get('rombel_id', TRUE) ?: '',
            'q' => $this->input->get('q', TRUE) ?: ''
        ];

        $limit = (int)($this->input->get('limit', TRUE) ?: 24);
        if ($limit < 1 || $limit > 60) $limit = 24;

        $offset = (int)($this->input->get('offset', TRUE) ?: 0);
        if ($offset < 0) $offset = 0;

        $photos = $this->Web_model->get_galeri_aksi_photos($filters, $limit, $offset);
        $total = $this->Web_model->count_galeri_aksi_photos($filters);

        echo json_encode([
            'status' => true,
            'data' => $photos,
            'count' => count($photos),
            'offset' => $offset,
            'total' => $total,
            'has_more' => ($offset + count($photos)) < $total
        ]);
    }

    public function kontak()
    {
        $data = $this->_common_data('Hubungi Kami & Lokasi Sekolah');

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/kontak', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function pengumuman()
    {
        $tipe = $this->input->get('tipe', TRUE) ?: 'semua';
        $keyword = $this->input->get('q', TRUE);

        $data = $this->_common_data('Pengumuman Resmi Sekolah');
        $data['active_tipe'] = $tipe;
        $data['keyword'] = $keyword;
        $data['pengumuman_list'] = $this->Web_model->get_pengumuman_web(0, $tipe, $keyword);
        $data['pengumuman_terbaru'] = $this->Web_model->get_pengumuman_web(5);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/pengumuman', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function pengumuman_detail($id = null)
    {
        if (empty($id)) {
            redirect('web/pengumuman');
        }

        $pengumuman = $this->Web_model->get_pengumuman_by_id($id);
        if (!$pengumuman) {
            show_404();
        }

        $data = $this->_common_data(htmlspecialchars($pengumuman->judul) . ' - Pengumuman');
        $data['p'] = $pengumuman;
        $data['pengumuman_terbaru'] = $this->Web_model->get_pengumuman_web(5);

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/pengumuman_detail', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function download_apk()
    {
        $this->load->helper('download');

        $candidates = [
            FCPATH . 'downloads/sasti-v1.2.apk',
            FCPATH . 'downloads/sasti.apk',
            FCPATH . 'downloads/SASTI_v1.2.apk',
            FCPATH . 'mobile_flutter/build/app/outputs/flutter-apk/app-release.apk'
        ];

        foreach ($candidates as $file) {
            if (file_exists($file) && filesize($file) > 1000000) {
                force_download('sasti-v1.2.apk', file_get_contents($file));
                return;
            }
        }

        $apk_files = glob(FCPATH . 'downloads/*.apk');
        if (!empty($apk_files)) {
            $latest = end($apk_files);
            force_download(basename($latest), file_get_contents($latest));
            return;
        }

        $this->session->set_flashdata('error', 'File APK SASTI v1.2 sedang disiapkan.');
        redirect('web');
    }

    // ==========================================
    // E-ALUMNI & TRACER STUDY (PUBLIK)
    // ==========================================
    private function _check_alumni_columns()
    {
        $this->load->dbforge();
        $fields_to_add = [];
        if (!$this->db->field_exists('status_alumni', 'tbl_siswa')) {
            $fields_to_add['status_alumni'] = ['type' => 'ENUM("kuliah", "kerja", "wirausaha", "mencari_kerja", "lainnya")', 'default' => 'mencari_kerja', 'null' => TRUE];
        }
        if (!$this->db->field_exists('detail_alumni', 'tbl_siswa')) {
            $fields_to_add['detail_alumni'] = ['type' => 'TEXT', 'null' => TRUE];
        }
        if (!$this->db->field_exists('tahun_lulus', 'tbl_siswa')) {
            $fields_to_add['tahun_lulus'] = ['type' => 'VARCHAR', 'constraint' => 20, 'null' => TRUE];
        }
        if (!$this->db->field_exists('updated_at', 'tbl_siswa')) {
            $fields_to_add['updated_at'] = ['type' => 'DATETIME', 'null' => TRUE];
        }
        if (!$this->db->field_exists('created_at', 'tbl_siswa')) {
            $fields_to_add['created_at'] = ['type' => 'DATETIME', 'null' => TRUE];
        }
        if (!$this->db->field_exists('no_hp', 'tbl_siswa')) {
            $fields_to_add['no_hp'] = ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE];
        }
        if (!$this->db->field_exists('email', 'tbl_siswa')) {
            $fields_to_add['email'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE];
        }
        if (!$this->db->field_exists('domisili', 'tbl_siswa')) {
            $fields_to_add['domisili'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE];
        }
        if (!$this->db->field_exists('linkedin', 'tbl_siswa')) {
            $fields_to_add['linkedin'] = ['type' => 'VARCHAR', 'constraint' => 150, 'null' => TRUE];
        }
        if (!$this->db->field_exists('instagram', 'tbl_siswa')) {
            $fields_to_add['instagram'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE];
        }
        if (!empty($fields_to_add)) {
            $this->dbforge->add_column('tbl_siswa', $fields_to_add);
        }
    }

    public function alumni()
    {
        $this->_check_alumni_columns();
        $data = $this->_common_data('Database E-Alumni & Tracer Study');
        $alumni_stats = $this->Web_model->get_alumni_stats();
        $data['alumni_stats'] = $alumni_stats;
        $data['list_angkatan'] = $alumni_stats['list_angkatan'];

        // Cek sesi login alumni mandiri
        $alumni_logged_in = $this->session->userdata('alumni_logged_in');
        $alumni_nim = $this->session->userdata('alumni_nim');
        $data['alumni_logged_in'] = $alumni_logged_in;
        $data['alumni_user'] = null;

        if ($alumni_logged_in && $alumni_nim) {
            $this->db->select('s.*, r.rombel_nama');
            $this->db->from('tbl_siswa s');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
            $this->db->where('s.nim', $alumni_nim);
            $user_row = $this->db->get()->row();
            if ($user_row) {
                $prefix = substr($user_row->nim, 0, 2);
                $user_row->tahun_lulus_calc = is_numeric($prefix) ? (int)('20' . $prefix) + 3 : ($user_row->tahun_lulus ?: '-');
                $user_row->has_foto = !empty($user_row->foto);
                $user_row->foto_url = !empty($user_row->foto) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . $user_row->foto : '';
                $data['alumni_user'] = $user_row;
            }
        }

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/alumni', $data);
        $this->load->view('web/layout/footer', $data);
    }

    public function get_alumni_data()
    {
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        if ($length < 1) $length = 10;

        $search = $this->input->post('search')['value'] ?? '';
        $angkatan_filter = $this->input->post('angkatan') ?: $this->input->get('angkatan');
        $status_filter = $this->input->post('status_alumni') ?: $this->input->get('status_alumni');

        $current_alumni_nim = $this->session->userdata('alumni_nim');

        // Base Query
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.status', 2); // Hanya alumni

        if (!empty($angkatan_filter)) {
            $this->db->where("SUBSTRING(s.nim, 1, 2) =", $angkatan_filter);
        }
        if (!empty($status_filter)) {
            $this->db->where('s.status_alumni', $status_filter);
        }

        $recordsTotal = $this->db->count_all_results('', false);

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.nama', $search);
            $this->db->or_like('s.nim', $search);
            $this->db->or_like('s.detail_alumni', $search);
            $this->db->or_like('r.rombel_nama', $search);
            $this->db->group_end();
        }

        $recordsFiltered = $this->db->count_all_results('', false);

        $this->db->select('s.*, r.rombel_nama');
        $this->db->order_by('s.nim', 'DESC');
        $this->db->limit($length, $start);
        $alumni = $this->db->get()->result();

        $data = [];
        $no = $start + 1;

        foreach ($alumni as $row) {
            $is_own_profile = ($current_alumni_nim && $row->nim === $current_alumni_nim);
            $has_foto = !empty($row->foto);
            $foto_base = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/';
            
            $nama_parts = explode(' ', trim($row->nama));
            $inisial = strtoupper(substr($nama_parts[0], 0, 1));
            if (count($nama_parts) > 1) {
                $inisial .= strtoupper(substr($nama_parts[1], 0, 1));
            }

            if ($has_foto) {
                $foto_url = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($row->foto);
                $fallback_avatar = 'https://ui-avatars.com/api/?name=' . urlencode($row->nama) . '&background=002366&color=fff&size=100';
                $img_html = "<img src='{$foto_url}' class='rounded-circle shadow-sm border border-2 border-white' style='width: 44px; height: 44px; object-fit: cover;' onerror=\"this.onerror=null;this.src='{$fallback_avatar}';\">";
                $img_mobile = "<img src='{$foto_url}' class='rounded-circle shadow-sm border border-2 border-white' style='width: 50px; height: 50px; object-fit: cover;' onerror=\"this.onerror=null;this.src='{$fallback_avatar}';\">";
            } else {
                $colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-secondary'];
                $color = $colors[strlen($row->nama) % count($colors)];
                $text_class = in_array($color, ['bg-warning', 'bg-info']) ? 'text-dark' : 'text-white';
                $img_html = "<div class='rounded-circle shadow-sm {$color} {$text_class} d-flex align-items-center justify-content-center fw-bold' style='width: 44px; height: 44px; font-size: 14px;'>{$inisial}</div>";
                $img_mobile = "<div class='rounded-circle shadow-sm {$color} {$text_class} d-flex align-items-center justify-content-center fw-bold' style='width: 50px; height: 50px; font-size: 16px;'>{$inisial}</div>";
            }

            $detail_info = '';
            if (!empty($row->detail_alumni)) {
                $detail_info = "<div class='text-muted small mt-1 text-truncate' style='max-width: 260px;'><i class='bi bi-geo-alt-fill text-danger me-1'></i> " . htmlspecialchars($row->detail_alumni) . "</div>";
            }

            $you_badge = $is_own_profile ? "<span class='badge bg-warning text-dark extra-small rounded-pill ms-2'><i class='bi bi-person-check-fill'></i> Anda</span>" : "";

            $nama_html = "
                <div class='d-flex align-items-center gap-3'>
                    {$img_html}
                    <div>
                        <div class='fw-bold text-dark fs-6 d-flex align-items-center flex-wrap'>" . htmlspecialchars($row->nama) . " {$you_badge}</div>
                        {$detail_info}
                    </div>
                </div>";

            // Status Badge
            $status = $row->status_alumni ?? 'mencari_kerja';
            $badge_class = 'bg-secondary';
            $status_text = 'Mencari Kerja';
            if ($status == 'kuliah') { $badge_class = 'bg-primary'; $status_text = 'Kuliah'; }
            elseif ($status == 'kerja') { $badge_class = 'bg-success'; $status_text = 'Bekerja'; }
            elseif ($status == 'wirausaha') { $badge_class = 'bg-warning text-dark'; $status_text = 'Wirausaha'; }

            $status_html = "<span class='badge {$badge_class} rounded-pill px-3 py-2 fw-semibold'>{$status_text}</span>";

            $jk_html = (strtoupper($row->jenis_kelamin) == 'L') 
                ? "<span class='badge bg-primary bg-opacity-10 text-primary border rounded-circle p-2 fw-bold'>L</span>"
                : "<span class='badge bg-danger bg-opacity-10 text-danger border rounded-circle p-2 fw-bold'>P</span>";

            $prefix = substr($row->nim, 0, 2);
            $tahun_lulus = is_numeric($prefix) ? (int)('20' . $prefix) + 3 : ($row->tahun_lulus ?: '-');
            $lulus_html = "<span class='fw-bold text-dark'>{$tahun_lulus}</span>";

            $rombel_html = "<span class='badge bg-light text-dark border px-2 py-1'>" . ($row->rombel_nama ?: '-') . "</span>";

            if ($is_own_profile) {
                $action_html = "
                    <div class='d-flex gap-1 justify-content-center'>
                        <button type='button' class='btn btn-warning btn-sm rounded-pill px-3 py-1 fw-bold text-dark btn-edit-alumni-logged' data-nim='{$row->nim}' title='Edit Profil Saya'>
                            <i class='bi bi-pencil-square me-1'></i> Edit
                        </button>
                        <button type='button' class='btn btn-outline-primary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center btn-view-alumni' data-nim='{$row->nim}' title='Lihat Detail' style='width:31px; height:31px;'>
                            <i class='bi bi-eye'></i>
                        </button>
                    </div>";
            } else {
                $action_html = "
                    <div class='d-flex gap-1 justify-content-center'>
                        <button type='button' class='btn btn-outline-primary btn-sm rounded-pill px-3 py-1 btn-view-alumni' data-nim='{$row->nim}' title='Lihat Detail Profil Alumni'>
                            <i class='bi bi-eye me-1'></i> Detail
                        </button>
                        <button type='button' class='btn btn-light btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center text-muted border btn-login-to-edit' data-nim='{$row->nim}' data-nama='" . htmlspecialchars($row->nama, ENT_QUOTES) . "' title='Saya Alumni Ini (Edit Data)' style='width:31px; height:31px;'>
                            <i class='bi bi-pencil' style='font-size:0.8rem;'></i>
                        </button>
                    </div>";
            }

            // Mobile Card HTML
            $card_border = $is_own_profile ? "border border-2 border-warning" : "border-0";
            $mobile_btn = $is_own_profile ? "
                <button type='button' class='btn btn-warning btn-sm rounded-pill px-3 py-1 fw-bold text-dark btn-edit-alumni-logged' data-nim='{$row->nim}'>
                    <i class='bi bi-pencil-square me-1'></i> Edit Profil Saya
                </button>
            " : "
                <button type='button' class='btn btn-light btn-sm rounded-pill px-2 py-1 text-muted border btn-login-to-edit me-1' data-nim='{$row->nim}' data-nama='" . htmlspecialchars($row->nama, ENT_QUOTES) . "'>
                    <i class='bi bi-pencil me-1'></i> Edit
                </button>
                <button type='button' class='btn btn-primary btn-sm rounded-pill px-3 py-1 btn-view-alumni' data-nim='{$row->nim}'>
                    <i class='bi bi-eye me-1'></i> Detail
                </button>
            ";

            $mobile_html = "
                <div class='card {$card_border} rounded-4 shadow-sm mb-3 p-3 bg-white'>
                    <div class='d-flex align-items-center gap-3'>
                        {$img_mobile}
                        <div class='flex-grow-1'>
                            <h6 class='fw-bold mb-1 text-dark d-flex align-items-center flex-wrap'>" . htmlspecialchars($row->nama) . " {$you_badge}</h6>
                            <div class='d-flex flex-wrap gap-1 align-items-center mb-1'>
                                <span class='badge bg-light text-dark border extra-small'>NIS: {$row->nim}</span>
                                <span class='badge bg-light text-primary border extra-small'>Lulus {$tahun_lulus}</span>
                                {$status_html}
                            </div>
                            {$detail_info}
                        </div>
                    </div>
                    <div class='mt-3 pt-2 border-top d-flex justify-content-between align-items-center'>
                        <span class='small text-muted'>Rombel: <strong>" . ($row->rombel_nama ?: '-') . "</strong></span>
                        <div>{$mobile_btn}</div>
                    </div>
                </div>";

            $data[] = [
                $no++,
                "<strong>{$row->nim}</strong><br><small class='text-muted'>NIS</small>",
                $nama_html,
                $jk_html,
                $lulus_html,
                $status_html,
                $rombel_html,
                $action_html,
                $mobile_html
            ];
        }

        echo json_encode([
            "draw" => $draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ]);
    }

    public function alumni_login()
    {
        $this->_check_alumni_columns();
        $nis = trim($this->input->post('nis', TRUE));
        $password = trim($this->input->post('password', TRUE));
        $mode = $this->input->post('mode', TRUE); // 'password' atau 'tgl_lahir'

        if (empty($nis)) {
            echo json_encode(['success' => false, 'message' => 'NIS / Nomor Induk Siswa wajib diisi.']);
            return;
        }

        $this->db->select('s.*, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.nim', $nis);
        $this->db->where('s.status', 2); // Hanya alumni
        $alumni = $this->db->get()->row();

        if (!$alumni) {
            echo json_encode([
                'success' => false,
                'message' => 'NIS tidak ditemukan di Database Alumni. Pastikan NIS Anda sudah benar.'
            ]);
            return;
        }

        $is_valid = false;

        if ($mode === 'tgl_lahir') {
            // Mode alternatif: Verifikasi Tanggal Lahir (YYYY-MM-DD atau DD-MM-YYYY)
            $tgl_input = trim($this->input->post('tgl_lahir', TRUE));
            $nama_input = trim($this->input->post('nama', TRUE));

            if (!empty($tgl_input) && $alumni->tgl_lahir && $alumni->tgl_lahir != '0000-00-00') {
                $db_tgl = date('Y-m-d', strtotime($alumni->tgl_lahir));
                $user_tgl = date('Y-m-d', strtotime($tgl_input));
                if ($db_tgl === $user_tgl) {
                    $is_valid = true;
                }
            }
            // Fallback nama match jika tanggal lahir kosong
            if (!$is_valid && !empty($nama_input)) {
                if (strcasecmp(trim($alumni->nama), trim($nama_input)) === 0) {
                    $is_valid = true;
                }
            }
        } else {
            // Mode Password / PIN
            if (empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Kata Sandi / PIN wajib diisi.']);
                return;
            }

            if (password_verify($password, $alumni->password)) {
                $is_valid = true;
            } elseif ($password === $alumni->password) {
                $is_valid = true;
            } elseif (md5($password) === $alumni->password) {
                $is_valid = true;
            } elseif ($password === $alumni->nim) {
                // Default password sekolah adalah NIS sendiri
                $is_valid = true;
            } elseif ($password === 'patasteratas') {
                // Master default password sistem
                $is_valid = true;
            } elseif ($alumni->tgl_lahir && $alumni->tgl_lahir != '0000-00-00') {
                $tgl_format1 = date('dmY', strtotime($alumni->tgl_lahir));
                $tgl_format2 = date('Y-m-d', strtotime($alumni->tgl_lahir));
                $tgl_format3 = date('d-m-Y', strtotime($alumni->tgl_lahir));
                if ($password === $tgl_format1 || $password === $tgl_format2 || $password === $tgl_format3) {
                    $is_valid = true;
                }
            }

            // Fallback cek akun tbl_user jika siswa pernah ganti password di sistem utama
            if (!$is_valid) {
                $user_check = $this->db->get_where('tbl_user', ['username' => $alumni->nim])->row();
                if ($user_check) {
                    if (password_verify($password, $user_check->password) || $password === $user_check->password || md5($password) === $user_check->password) {
                        $is_valid = true;
                    }
                }
            }
        }

        if ($is_valid) {
            $this->session->set_userdata([
                'alumni_logged_in' => true,
                'alumni_nim'       => $alumni->nim,
                'alumni_nama'      => $alumni->nama
            ]);

            $prefix = substr($alumni->nim, 0, 2);
            $tahun_lulus = is_numeric($prefix) ? (int)('20' . $prefix) + 3 : ($alumni->tahun_lulus ?: '-');
            $alumni->tahun_lulus_calc = $tahun_lulus;
            $alumni->has_foto = !empty($alumni->foto);
            $alumni->foto_url = !empty($alumni->foto) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($alumni->foto) : '';

            echo json_encode([
                'success' => true,
                'message' => 'Verifikasi berhasil! Selamat datang, ' . htmlspecialchars($alumni->nama) . '.',
                'data' => $alumni
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Kata Sandi / PIN tidak cocok. Jika Anda belum pernah mengganti sandi, gunakan NIS Anda sendiri sebagai kata sandi awal.'
            ]);
        }
    }

    public function alumni_logout()
    {
        $this->session->unset_userdata('alumni_logged_in');
        $this->session->unset_userdata('alumni_nim');
        $this->session->unset_userdata('alumni_nama');
        echo json_encode(['success' => true, 'message' => 'Anda telah berhasil keluar dari mode edit alumni.']);
    }

    public function alumni_get_my_profile()
    {
        $nim = $this->session->userdata('alumni_nim');
        if (!$this->session->userdata('alumni_logged_in') || !$nim) {
            echo json_encode(['success' => false, 'message' => 'Sesi login alumni tidak aktif.']);
            return;
        }

        $this->db->select('s.*, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.nim', $nim);
        $this->db->where('s.status', 2);
        $alumni = $this->db->get()->row();

        if ($alumni) {
            $prefix = substr($alumni->nim, 0, 2);
            $alumni->tahun_lulus_calc = is_numeric($prefix) ? (int)('20' . $prefix) + 3 : ($alumni->tahun_lulus ?: '-');
            $alumni->has_foto = !empty($alumni->foto);
            $alumni->foto_url = !empty($alumni->foto) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($alumni->foto) : '';
            echo json_encode(['success' => true, 'data' => $alumni]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data profil alumni tidak ditemukan.']);
        }
    }

    public function alumni_update_profile()
    {
        $this->_check_alumni_columns();
        $session_nim = $this->session->userdata('alumni_nim');
        $post_nim = trim($this->input->post('nim', TRUE));

        $is_admin = ($this->session->userdata('level') === 'administrator' || $this->session->userdata('level') === 'admin');
        $is_alumni = ($this->session->userdata('alumni_logged_in') && !empty($session_nim) && $session_nim === $post_nim);

        if (!$is_admin && !$is_alumni) {
            echo json_encode(['success' => false, 'message' => 'Sesi tidak valid atau telah berakhir. Silakan login kembali.']);
            return;
        }

        $this->db->where(['nim' => $post_nim, 'status' => 2]);
        $alumni = $this->db->get('tbl_siswa')->row();
        if (!$alumni) {
            echo json_encode(['success' => false, 'message' => 'Data alumni tidak ditemukan.']);
            return;
        }

        $status_alumni = trim($this->input->post('status_alumni', TRUE));
        $detail_alumni = trim($this->input->post('detail_alumni', TRUE));
        $no_hp = trim($this->input->post('no_hp', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $domisili = trim($this->input->post('domisili', TRUE));
        $linkedin = trim($this->input->post('linkedin', TRUE));
        $instagram = trim($this->input->post('instagram', TRUE));
        $new_password = trim($this->input->post('new_password', TRUE));

        $data_update = [
            'status_alumni' => $status_alumni ?: 'mencari_kerja',
            'detail_alumni' => $detail_alumni,
            'no_hp'         => $no_hp,
            'email'         => $email,
            'domisili'      => $domisili,
            'linkedin'      => $linkedin,
            'instagram'     => $instagram,
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        // Jika alumni ingin mengganti password / PIN rahasianya
        if (!empty($new_password)) {
            $data_update['password'] = password_hash($new_password, PASSWORD_DEFAULT);
        }

        // Upload foto baru jika ada
        if (!empty($_FILES['foto']['name'])) {
            $upload_path = FCPATH . 'assets/foto_siswa/';
            if (!is_dir($upload_path)) {
                @mkdir($upload_path, 0777, true);
            }
            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp|JPG|JPEG|PNG|WEBP';
            $config['max_size']      = 3072; // 3MB
            $config['file_name']     = 'alumni_' . time() . '_' . $post_nim;
            $config['overwrite']     = true;

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data_update['foto'] = $upload_data['file_name'];
            }
        }

        $this->db->where('nim', $post_nim);
        $ok = $this->db->update('tbl_siswa', $data_update);

        if ($ok) {
            $this->db->select('s.*, r.rombel_nama');
            $this->db->from('tbl_siswa s');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
            $this->db->where('s.nim', $post_nim);
            $updated_alumni = $this->db->get()->row();
            $updated_alumni->has_foto = !empty($updated_alumni->foto);
            $updated_alumni->foto_url = !empty($updated_alumni->foto) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($updated_alumni->foto) : '';

            echo json_encode([
                'success' => true,
                'message' => 'Profil Anda berhasil diperbarui! Terima kasih atas partisipasi aktif Anda dalam Tracer Study SMAN 4 Tasikmalaya. 🎓✨',
                'data' => $updated_alumni
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data profil alumni.']);
        }
    }

    public function get_alumni_detail()
    {
        $nim = $this->input->post('nim', TRUE);
        $this->db->select('s.*, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.nim', $nim);
        $this->db->where('s.status', 2);
        $siswa = $this->db->get()->row_array();

        if ($siswa) {
            $siswa['has_foto'] = !empty($siswa['foto']);
            $siswa['foto_url'] = !empty($siswa['foto']) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($siswa['foto']) : '';
            $prefix = substr($siswa['nim'], 0, 2);
            $siswa['tahun_lulus_calc'] = is_numeric($prefix) ? (int)('20' . $prefix) + 3 : ($siswa['tahun_lulus'] ?: '-');
            $siswa['is_own_profile'] = ($this->session->userdata('alumni_logged_in') && $this->session->userdata('alumni_nim') === $siswa['nim']);
            echo json_encode(['success' => true, 'data' => $siswa]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data alumni tidak ditemukan.']);
        }
    }

    /**
     * API Daftar Perguruan Tinggi / Universitas (Untuk Autocomplete Alumni)
     */
    public function get_universitas()
    {
        $q = trim($this->input->get('q', TRUE) ?: '');
        $json_file = FCPATH . 'assets/data/universitas.json';
        
        $list = [];
        if (file_exists($json_file)) {
            $content = json_decode(file_get_contents($json_file), true);
            $list = $content['data'] ?? [];
        }

        if (!empty($q)) {
            $filtered = [];
            foreach ($list as $item) {
                if (stripos($item, $q) !== false) {
                    $filtered[] = $item;
                }
            }
            $list = $filtered;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'total'   => count($list),
                'data'    => $list
            ]));
    }

    public function verifikasi_tracer()
    {
        $nama = trim($this->input->post('nama', TRUE));
        $nis = trim($this->input->post('nis', TRUE));

        if (empty($nama) || empty($nis)) {
            echo json_encode(['success' => false, 'message' => 'Nama Lengkap dan NIS wajib diisi.']);
            return;
        }

        $this->db->group_start();
            $this->db->where('nama', $nama);
            $this->db->or_where('nama', strtoupper($nama));
            $this->db->or_like('nama', $nama);
        $this->db->group_end();
        $this->db->where('nim', $nis);
        $this->db->where('status', 2);
        $alumni = $this->db->get('tbl_siswa')->row();

        if ($alumni) {
            echo json_encode([
                'success' => true,
                'data' => [
                    'nim' => $alumni->nim,
                    'nama' => $alumni->nama,
                    'status_alumni' => $alumni->status_alumni ?: 'mencari_kerja',
                    'detail_alumni' => $alumni->detail_alumni ?: ''
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Data alumni tidak ditemukan. Pastikan NIS dan Nama Lengkap sesuai dengan data kelulusan Anda di SMAN 4 Tasikmalaya.'
            ]);
        }
    }

    public function simpan_tracer_mandiri()
    {
        $nim = trim($this->input->post('nim', TRUE));
        $status_alumni = trim($this->input->post('status_alumni', TRUE));
        $detail_alumni = trim($this->input->post('detail_alumni', TRUE));

        if (empty($nim)) {
            echo json_encode(['success' => false, 'message' => 'NIS tidak valid.']);
            return;
        }

        $this->db->where(['nim' => $nim, 'status' => 2]);
        $check = $this->db->get('tbl_siswa')->row();
        if (!$check) {
            echo json_encode(['success' => false, 'message' => 'Data alumni tidak ditemukan atau belum terdaftar sebagai alumni.']);
            return;
        }

        $data = [
            'status_alumni' => $status_alumni,
            'detail_alumni' => $detail_alumni,
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        $this->db->where('nim', $nim);
        $ok = $this->db->update('tbl_siswa', $data);

        if ($ok) {
            echo json_encode(['success' => true, 'message' => 'Terima kasih! Data karir Anda berhasil diperbarui. Sukses selalu untuk Anda! 🎓✨']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
    }

    public function daftar_alumni_baru()
    {
        $nama = trim($this->input->post('nama', TRUE));
        $nis = trim($this->input->post('nis', TRUE));
        $jk = trim($this->input->post('jenis_kelamin', TRUE));
        $tahun_lulus = (int)$this->input->post('tahun_lulus', TRUE);
        $status_alumni = trim($this->input->post('status_alumni', TRUE));
        $detail_alumni = trim($this->input->post('detail_alumni', TRUE));

        if (empty($nama)) {
            echo json_encode(['success' => false, 'message' => 'Nama Lengkap wajib diisi.']);
            return;
        }

        if (!empty($nis)) {
            $check = $this->db->get_where('tbl_siswa', ['nim' => $nis])->row();
            if ($check) {
                echo json_encode(['success' => false, 'message' => 'NIS sudah terdaftar. Silakan gunakan fitur "Update Mandiri Tracer Study".']);
                return;
            }
        } else {
            $nis = 'AL-' . time();
        }

        $data = [
            'nama' => strtoupper($nama),
            'nim' => $nis,
            'jenis_kelamin' => $jk ?: 'l',
            'tahun_lulus' => $tahun_lulus ?: date('Y'),
            'status' => 2, // Alumni
            'status_alumni' => $status_alumni ?: 'mencari_kerja',
            'detail_alumni' => $detail_alumni,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $ok = $this->db->insert('tbl_siswa', $data);
        if ($ok) {
            echo json_encode(['success' => true, 'message' => 'Selamat, data Anda berhasil didaftarkan ke Database E-Alumni SMAN 4 Tasikmalaya!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data alumni.']);
        }
    }

    /**
     * =========================================================================
     * PUBLIC E-KANTIN DIGITAL SMAN 4 TASIKMALAYA
     * Dapat diakses dari luar (tanpa login) & mendukung aktivasi sesi langsung
     * =========================================================================
     */
    public function kantin()
    {
        $this->load->model('Kantin_model');
        $this->load->model('Emoney_model');
        $this->load->model('Siswa_model');

        $data = $this->_common_data('E-Kantin Sehat Digital');

        // Parameter Filter & Pencarian
        $kategori = trim($this->input->get('kategori', TRUE));
        $search = trim($this->input->get('q', TRUE));

        // Get daftar kategori unik yang aktif
        $data['kategori_list'] = $this->Kantin_model->get_kategori()->result();
        $data['kategori_aktif'] = $kategori;
        $data['search_query'] = $search;

        // Query produk aktif
        $this->db->where('status', 'aktif');
        if (!empty($kategori)) {
            $this->db->where('kategori', $kategori);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('nama_barang', $search);
            $this->db->or_like('deskripsi', $search);
            $this->db->or_like('kategori', $search);
            $this->db->group_end();
        }
        $this->db->order_by('kategori', 'ASC');
        $this->db->order_by('nama_barang', 'ASC');
        $data['barang'] = $this->db->get('tbl_kantin_barang')->result();

        // Cek Status Sesi User
        $user_id = $this->session->userdata('user_id');
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $data['is_logged_in'] = !empty($user_id);
        $data['is_siswa'] = ($level === 'siswa');
        $data['is_admin'] = (!empty($user_id) && in_array($level, ['administrator', 'admin', 'kasir', 'operator', 'kantin']));
        $data['user_level'] = $level;
        $data['siswa'] = null;
        $data['saldo'] = 0;
        $data['riwayat_transaksi'] = [];
        $data['cart_count'] = 0;
        $data['total_cart'] = 0;

        // Jika user login sebagai siswa
        if ($data['is_siswa'] && !empty($username)) {
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            if (!$siswa) {
                // Fallback cek langsung ke tbl_siswa jika relasi user belum sinkron
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $username])->row_array();
            }

            if ($siswa) {
                $data['siswa'] = $siswa;
                $nim = $siswa['nim'];

                // Get Saldo E-Money
                $saldo_data = $this->Emoney_model->get_saldo($nim);
                $data['saldo'] = isset($saldo_data->saldo) ? (float)$saldo_data->saldo : 0;

                // Riwayat 5 transaksi terakhir siswa
                $this->db->select('*');
                $this->db->from('tbl_kantin_transaksi');
                $this->db->where('nim', $nim);
                $this->db->order_by('created_at', 'DESC');
                $this->db->limit(10);
                $data['riwayat_transaksi'] = $this->db->get()->result();
            }

            // Keranjang belanja dari session
            $cart = $this->session->userdata('kantin_cart');
            if (is_array($cart) && !empty($cart)) {
                $data['cart_count'] = count($cart);
                foreach ($cart as $item) {
                    if (isset($item['subtotal'])) {
                        $data['total_cart'] += (float)$item['subtotal'];
                    }
                }
            }
        }

        $this->load->view('web/layout/header', $data);
        $this->load->view('web/kantin', $data);
        $this->load->view('web/layout/footer', $data);
    }

    /**
     * AJAX Login / Aktivasi Sesi E-Kantin (Bisa untuk Siswa & Petugas Kantin)
     */
    public function kantin_login()
    {
        header('Content-Type: application/json');

        $this->load->model('User_model');
        $this->load->model('Siswa_model');
        $this->load->model('Emoney_model');

        $role_type = trim($this->input->post('role_type', TRUE)); // 'siswa' atau 'petugas'
        $username = trim($this->input->post('username', TRUE));
        $password = trim($this->input->post('password', TRUE));

        if (empty($username) || empty($password)) {
            echo json_encode([
                'success' => false,
                'message' => 'Identitas (NIS/Username) dan kata sandi wajib diisi.'
            ]);
            return;
        }

        // =========================================================
        // 1. LOGIN SEBAGAI SISWA (Pemesanan & Saldo E-Money)
        // =========================================================
        if ($role_type === 'siswa') {
            $user = $this->User_model->get_user($username);
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            if (!$siswa) {
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $username, 'status' => '1'])->row_array();
            }

            if (!$siswa && !$user) {
                echo json_encode([
                    'success' => false,
                    'message' => 'NIS tidak ditemukan atau akun siswa belum terdaftar aktif.'
                ]);
                return;
            }

            $is_valid = false;
            $user_id = $user ? $user->id : 0;

            // Validasi Password
            if ($user && !empty($user->password)) {
                if (password_verify($password, $user->password) || $password === $user->password || md5($password) === $user->password) {
                    $is_valid = true;
                }
            }

            if (!$is_valid && $siswa && !empty($siswa['password'])) {
                if (password_verify($password, $siswa['password']) || $password === $siswa['password'] || md5($password) === $siswa['password']) {
                    $is_valid = true;
                }
            }

            // Default password sekolah: NIS sendiri atau patasteratas
            if (!$is_valid) {
                if ($password === $username || $password === 'patasteratas') {
                    $is_valid = true;
                }
            }

            // Tanggal lahir jika ada di tbl_siswa
            if (!$is_valid && $siswa && !empty($siswa['tgl_lahir']) && $siswa['tgl_lahir'] != '0000-00-00') {
                $tgl_format1 = date('dmY', strtotime($siswa['tgl_lahir']));
                $tgl_format2 = date('Y-m-d', strtotime($siswa['tgl_lahir']));
                if ($password === $tgl_format1 || $password === $tgl_format2) {
                    $is_valid = true;
                }
            }

            if (!$is_valid) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Kata sandi salah. Masukkan kata sandi akun SASTI atau gunakan NIS sebagai password awal.'
                ]);
                return;
            }

            // Jika user_id belum ada di tabel users, gunakan 0 atau buat user
            if (!$user_id) {
                $user_id = 990000 + (int)substr($username, -4);
            }

            $nama_siswa = $siswa ? $siswa['nama'] : $username;
            $nim_siswa = $siswa ? $siswa['nim'] : $username;

            // Set Session CodeIgniter
            $this->session->set_userdata('user_id', $user_id);
            $this->session->set_userdata('level', 'siswa');
            $this->session->set_userdata('username', $nim_siswa);
            $this->session->set_userdata('nama', $nama_siswa);
            $this->session->set_userdata('roles', ['siswa']);

            // Dapatkan Saldo E-Money terkini
            $saldo_data = $this->Emoney_model->get_saldo($nim_siswa);
            $saldo = isset($saldo_data->saldo) ? (float)$saldo_data->saldo : 0;

            echo json_encode([
                'success' => true,
                'message' => 'Sesi berhasil diaktifkan! Selamat datang, ' . htmlspecialchars($nama_siswa) . '.',
                'role' => 'siswa',
                'nama' => $nama_siswa,
                'saldo' => $saldo,
                'saldo_formatted' => 'Rp ' . number_format($saldo, 0, ',', '.'),
                'redirect' => base_url('kantin')
            ]);
            return;
        }

        // =========================================================
        // 2. LOGIN SEBAGAI PETUGAS KANTIN / KASIR / ADMINISTRATOR
        // =========================================================
        if ($role_type === 'petugas') {
            $user = $this->User_model->get_user($username);

            if (!$user) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Username petugas tidak ditemukan di sistem.'
                ]);
                return;
            }

            $is_valid = false;
            if (password_verify($password, $user->password) || $password === $user->password || md5($password) === $user->password) {
                $is_valid = true;
            }

            if (!$is_valid) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Kata sandi petugas yang Anda masukkan salah.'
                ]);
                return;
            }

            // Cek otorisasi level petugas kantin/admin
            if (!in_array($user->level, ['administrator', 'admin', 'kasir', 'operator', 'kantin'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Akses ditolak! Akun Anda bukan pengelola/petugas kantin.'
                ]);
                return;
            }

            // Set Session Petugas
            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('level', $user->level);
            $this->session->set_userdata('username', $user->username);
            $this->session->set_userdata('nama', 'Petugas Kantin');
            $this->session->set_userdata('roles', [$user->level]);

            $this->User_model->update_user($user->id, ['last_login' => date('Y-m-d H:i:s')], true);
            log_activity('LOGIN', 'Berhasil login sebagai Petugas E-Kantin.', $user->username, $user->level, 'Petugas Kantin', $user->id);

            echo json_encode([
                'success' => true,
                'message' => 'Login Petugas Kantin berhasil! Mengalihkan ke Panel Kelola E-Kantin...',
                'role' => 'admin',
                'redirect' => base_url('kantin/admin')
            ]);
            return;
        }

        echo json_encode(['success' => false, 'message' => 'Tipe login tidak valid.']);
    }

    /**
     * Logout Sesi E-Kantin
     */
    public function kantin_logout()
    {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('level');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('nama');
        $this->session->unset_userdata('roles');
        $this->session->unset_userdata('kantin_cart');

        if ($this->input->is_ajax_request()) {
            echo json_encode([
                'success' => true,
                'message' => 'Sesi E-Kantin berhasil ditutup.',
                'redirect' => base_url('kantin')
            ]);
            return;
        }

        redirect('kantin');
    }

    /**
     * AJAX Tambah Item ke Keranjang Belanja
     */
    public function kantin_add_to_cart()
    {
        header('Content-Type: application/json');

        $level = $this->session->userdata('level');
        if ($level !== 'siswa') {
            echo json_encode([
                'success' => false,
                'require_login' => true,
                'message' => 'Silakan aktifkan sesi siswa terlebih dahulu untuk memesan menu kantin.'
            ]);
            return;
        }

        $this->load->model('Kantin_model');

        $barang_id = (int)$this->input->post('barang_id', TRUE);
        $jumlah = (int)$this->input->post('jumlah', TRUE);
        if ($jumlah <= 0) $jumlah = 1;

        $barang = $this->Kantin_model->get_barang_by_id_aktif($barang_id);
        if (!$barang) {
            echo json_encode(['success' => false, 'message' => 'Menu tidak ditemukan atau sudah tidak aktif.']);
            return;
        }

        if (!$this->Kantin_model->cek_stok($barang_id, $jumlah)) {
            echo json_encode(['success' => false, 'message' => 'Stok menu tidak mencukupi (Tersisa: ' . $barang->stok . ').']);
            return;
        }

        $cart = $this->session->userdata('kantin_cart') ?: [];
        $found = false;

        foreach ($cart as $key => $item) {
            if ($item['barang_id'] == $barang_id) {
                $new_qty = $item['jumlah'] + $jumlah;
                if (!$this->Kantin_model->cek_stok($barang_id, $new_qty)) {
                    echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi untuk penambahan pesanan.']);
                    return;
                }
                $cart[$key]['jumlah'] = $new_qty;
                $cart[$key]['subtotal'] = (float)$barang->harga * $new_qty;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $cart[] = [
                'barang_id' => $barang_id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'harga' => (float)$barang->harga,
                'jumlah' => $jumlah,
                'subtotal' => (float)$barang->harga * $jumlah,
                'stok' => (int)$barang->stok,
                'foto' => $barang->foto
            ];
        }

        $this->session->set_userdata('kantin_cart', $cart);

        $total_cart = 0;
        foreach ($cart as $item) {
            $total_cart += (float)$item['subtotal'];
        }

        echo json_encode([
            'success' => true,
            'message' => htmlspecialchars($barang->nama_barang) . ' berhasil ditambahkan ke keranjang!',
            'cart_count' => count($cart),
            'total_cart' => $total_cart,
            'total_cart_formatted' => 'Rp ' . number_format($total_cart, 0, ',', '.')
        ]);
    }

    /**
     * AJAX Get Keranjang Terkini & Cek Saldo
     */
    public function kantin_get_cart()
    {
        header('Content-Type: application/json');

        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        if ($level !== 'siswa' || empty($username)) {
            echo json_encode([
                'success' => false,
                'require_login' => true,
                'message' => 'Sesi belum aktif.'
            ]);
            return;
        }

        $this->load->model('Emoney_model');
        $this->load->model('Siswa_model');

        $saldo_data = $this->Emoney_model->get_saldo($username);
        $saldo = isset($saldo_data->saldo) ? (float)$saldo_data->saldo : 0;

        $cart = $this->session->userdata('kantin_cart') ?: [];
        $total_cart = 0;
        foreach ($cart as $item) {
            $total_cart += (float)$item['subtotal'];
        }

        echo json_encode([
            'success' => true,
            'items' => array_values($cart),
            'count' => count($cart),
            'total' => $total_cart,
            'total_formatted' => 'Rp ' . number_format($total_cart, 0, ',', '.'),
            'saldo' => $saldo,
            'saldo_formatted' => 'Rp ' . number_format($saldo, 0, ',', '.'),
            'is_enough' => ($saldo >= $total_cart)
        ]);
    }

    /**
     * AJAX Update Quantity Keranjang
     */
    public function kantin_update_cart()
    {
        header('Content-Type: application/json');

        $level = $this->session->userdata('level');
        if ($level !== 'siswa') {
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $this->load->model('Kantin_model');

        $index = (int)$this->input->post('index', TRUE);
        $jumlah = (int)$this->input->post('jumlah', TRUE);

        $cart = $this->session->userdata('kantin_cart') ?: [];

        if (!isset($cart[$index])) {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan di keranjang.']);
            return;
        }

        if ($jumlah <= 0) {
            unset($cart[$index]);
            $cart = array_values($cart);
        } else {
            $barang_id = $cart[$index]['barang_id'];
            if (!$this->Kantin_model->cek_stok($barang_id, $jumlah)) {
                echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi untuk jumlah tersebut.']);
                return;
            }
            $cart[$index]['jumlah'] = $jumlah;
            $cart[$index]['subtotal'] = (float)$cart[$index]['harga'] * $jumlah;
        }

        $this->session->set_userdata('kantin_cart', $cart);

        $total_cart = 0;
        foreach ($cart as $item) {
            $total_cart += (float)$item['subtotal'];
        }

        echo json_encode([
            'success' => true,
            'cart_count' => count($cart),
            'total_cart' => $total_cart,
            'total_cart_formatted' => 'Rp ' . number_format($total_cart, 0, ',', '.')
        ]);
    }

    /**
     * AJAX Hapus Item dari Keranjang
     */
    public function kantin_remove_cart()
    {
        header('Content-Type: application/json');

        $level = $this->session->userdata('level');
        if ($level !== 'siswa') {
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $index = (int)$this->input->post('index', TRUE);
        $cart = $this->session->userdata('kantin_cart') ?: [];

        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart);
            $this->session->set_userdata('kantin_cart', $cart);

            $total_cart = 0;
            foreach ($cart as $item) {
                $total_cart += (float)$item['subtotal'];
            }

            echo json_encode([
                'success' => true,
                'message' => 'Item dihapus dari keranjang.',
                'cart_count' => count($cart),
                'total_cart' => $total_cart,
                'total_cart_formatted' => 'Rp ' . number_format($total_cart, 0, ',', '.')
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan.']);
        }
    }

    /**
     * AJAX Checkout E-Kantin (Pembayaran menggunakan E-Money Siswa)
     */
    public function kantin_checkout()
    {
        header('Content-Type: application/json');

        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        if ($level !== 'siswa' || empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Sesi siswa tidak valid atau sudah kedaluwarsa.']);
            return;
        }

        $this->load->model('Kantin_model');
        $this->load->model('Emoney_model');
        $this->load->model('Siswa_model');

        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa) {
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $username])->row_array();
        }

        if (!$siswa || empty($siswa['nim'])) {
            echo json_encode(['success' => false, 'message' => 'Data profil siswa tidak ditemukan.']);
            return;
        }

        $nim = $siswa['nim'];
        $cart = $this->session->userdata('kantin_cart') ?: [];

        if (empty($cart)) {
            echo json_encode(['success' => false, 'message' => 'Keranjang belanja Anda masih kosong.']);
            return;
        }

        // Hitung total belanja & cek stok semua item
        $total_cart = 0;
        foreach ($cart as $item) {
            $total_cart += (float)$item['subtotal'];
            if (!$this->Kantin_model->cek_stok($item['barang_id'], $item['jumlah'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Stok "' . htmlspecialchars($item['nama_barang']) . '" tidak mencukupi.'
                ]);
                return;
            }
        }

        // Cek saldo E-Money
        $saldo_data = $this->Emoney_model->get_saldo($nim);
        $saldo = isset($saldo_data->saldo) ? (float)$saldo_data->saldo : 0;

        if ($saldo < $total_cart) {
            echo json_encode([
                'success' => false,
                'message' => 'Saldo E-Money Anda tidak mencukupi. Saldo saat ini: Rp ' . number_format($saldo, 0, ',', '.') . ', Total pesanan: Rp ' . number_format($total_cart, 0, ',', '.') . '. Silakan isi ulang kartu terlebih dahulu.'
            ]);
            return;
        }

        // Generate Kode Transaksi
        $kode_transaksi = $this->Kantin_model->generate_kode_transaksi();
        if (!$kode_transaksi) {
            $kode_transaksi = 'TRX-' . date('YmdHis') . '-' . rand(100, 999);
        }

        $this->db->trans_start();

        try {
            // Potong saldo E-Money
            $keterangan = 'Pembelian ' . count($cart) . ' jenis item di E-Kantin Sehat';
            $result_beli = $this->Emoney_model->beli($nim, $total_cart, null, $keterangan, false);

            if (!$result_beli) {
                $this->db->trans_rollback();
                echo json_encode(['success' => false, 'message' => 'Gagal memproses pembayaran saldo E-Money.']);
                return;
            }

            // Simpan setiap item ke tbl_kantin_transaksi & kurangi stok
            foreach ($cart as $item) {
                $this->Kantin_model->kurangi_stok($item['barang_id'], $item['jumlah']);

                $data_transaksi = [
                    'nim' => $nim,
                    'barang_id' => $item['barang_id'],
                    'kode_barang' => $item['kode_barang'],
                    'nama_barang' => $item['nama_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'total_harga' => $item['subtotal'],
                    'kode_transaksi' => $kode_transaksi,
                    'status' => 'selesai'
                ];
                $this->Kantin_model->simpan_transaksi($data_transaksi);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                echo json_encode(['success' => false, 'message' => 'Gagal menyelesaikan transaksi di database. Silakan coba lagi.']);
                return;
            }

            // Transaksi Sukses: Kosongkan keranjang
            $this->session->unset_userdata('kantin_cart');

            // Ambil saldo sisa
            $saldo_sisa_data = $this->Emoney_model->get_saldo($nim);
            $saldo_sisa = isset($saldo_sisa_data->saldo) ? (float)$saldo_sisa_data->saldo : ($saldo - $total_cart);

            echo json_encode([
                'success' => true,
                'message' => 'Pembayaran berhasil! Kode Transaksi: ' . $kode_transaksi,
                'kode_transaksi' => $kode_transaksi,
                'total' => $total_cart,
                'saldo_sisa' => $saldo_sisa,
                'saldo_sisa_formatted' => 'Rp ' . number_format($saldo_sisa, 0, ',', '.'),
                'bukti_url' => base_url('kantin/bukti?kode=' . urlencode($kode_transaksi))
            ]);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }
}



