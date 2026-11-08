<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Manajemen Website SMAN 4 Tasikmalaya di dalam SASTI
 * Hak Akses: Administrator, Superadmin, Admin
 * 
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property CI_Upload $upload
 * @property Web_model $Web_model
 * @property Sekolah_model $Sekolah_model
 */
class Kelola_web extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form', 'text']);
        $this->load->model('Web_model');
        $this->load->model('Sekolah_model');

        // Proteksi: Hanya administrator
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['administrator', 'superadmin', 'admin']) && !in_array($level, ['administrator', 'superadmin', 'admin'])) {
            show_error('Anda tidak memiliki wewenang untuk mengelola website utama.', 403, 'Akses Ditolak');
        }
    }

    private function _get_upload_path()
    {
        $path = FCPATH . 'assets/web/';
        if (!is_dir($path)) {
            @mkdir($path, 0777, true);
        }
        return $path;
    }

    // ==========================================
    // 1. DASHBOARD & RINGKASAN WEB
    // ==========================================
    public function index()
    {
        $data['title'] = 'Pusat Manajemen Website Utama SMAN 4';
        $data['profil'] = $this->Web_model->get_profil();
        $data['total_banner'] = count($this->Web_model->get_all_banners());
        $data['total_berita'] = count($this->Web_model->get_all_berita());
        $data['total_agenda'] = count($this->Web_model->get_all_agenda());
        $data['total_fasilitas'] = count($this->Web_model->get_all_fasilitas());
        $data['total_prestasi'] = count($this->Web_model->get_all_prestasi());
        $data['total_video'] = count($this->Web_model->get_all_videos());
        $data['total_komentar'] = $this->Web_model->count_komentar();
        $data['total_komentar_pending'] = $this->Web_model->count_pending_komentar();
        $data['berita_terbaru'] = $this->Web_model->get_berita(5);
        $data['banners'] = $this->Web_model->get_all_banners();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/index', $data);
        $this->load->view('footer');
    }

    // ==========================================
    // 2. PROFIL & SAMBUTAN KEPALA SEKOLAH
    // ==========================================
    public function profil()
    {
        $data['title'] = 'Kelola Profil & Sambutan Kepala Sekolah';
        $data['profil'] = $this->Web_model->get_profil();
        $data['sekolah'] = $this->Sekolah_model->get_sekolah_data()->row();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/profil', $data);
        $this->load->view('footer');
    }

    public function simpan_profil()
    {
        $update_data = [
            'nama_kepsek' => $this->input->post('nama_kepsek', TRUE),
            'nip_kepsek' => $this->input->post('nip_kepsek', TRUE),
            'sambutan_kepsek' => $this->input->post('sambutan_kepsek'),
            'visi' => $this->input->post('visi'),
            'misi' => $this->input->post('misi'),
            'tujuan' => $this->input->post('tujuan'),
            'sejarah' => $this->input->post('sejarah'),
            'arti_logo' => $this->input->post('arti_logo'),
            'mars_himne' => $this->input->post('mars_himne'),
            'kurikulum_info' => $this->input->post('kurikulum_info'),
            'running_text' => $this->input->post('running_text', TRUE),
            'sosmed_fb' => $this->input->post('sosmed_fb', TRUE),
            'sosmed_ig' => $this->input->post('sosmed_ig', TRUE),
            'sosmed_yt' => $this->input->post('sosmed_yt', TRUE),
            'sosmed_wa' => $this->input->post('sosmed_wa', TRUE),
            'maps_embed' => $this->input->post('maps_embed')
        ];

        // Upload foto kepsek jika ada
        if (!empty($_FILES['foto_kepsek']['name'])) {
            $config['upload_path'] = $this->_get_upload_path();
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 3072;
            $config['file_name'] = 'kepsek_' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto_kepsek')) {
                $upload_data = $this->upload->data();
                $update_data['foto_kepsek'] = 'assets/web/' . $upload_data['file_name'];
            }
        }

        $this->Web_model->update_profil($update_data);
        $this->session->set_flashdata('success', 'Profil dan sambutan kepala sekolah berhasil diperbarui!');
        redirect('kelola_web/profil');
    }

    // ==========================================
    // 3. BANNER / SLIDER
    // ==========================================
    public function banner()
    {
        $data['title'] = 'Kelola Slider Hero Website';
        $data['banners'] = $this->Web_model->get_all_banners();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/banner', $data);
        $this->load->view('footer');
    }

    public function simpan_banner()
    {
        $id = $this->input->post('id');
        $judul = $this->input->post('judul', TRUE);
        $subjudul = $this->input->post('subjudul', TRUE);
        $link_url = $this->input->post('link_url', TRUE) ?: '#';
        $urutan = $this->input->post('urutan', TRUE) ?: 1;
        $status = $this->input->post('status', TRUE) ?: 'aktif';

        $data_banner = [
            'judul' => $judul,
            'subjudul' => $subjudul,
            'link_url' => $link_url,
            'urutan' => $urutan,
            'status' => $status
        ];

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = $this->_get_upload_path();
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 5120;
            $config['file_name'] = 'banner_' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data_banner['gambar'] = 'assets/web/' . $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal upload gambar: ' . $this->upload->display_errors());
                redirect('kelola_web/banner');
                return;
            }
        }

        if ($id) {
            $this->Web_model->update_banner($id, $data_banner);
            $this->session->set_flashdata('success', 'Banner berhasil diperbarui!');
        } else {
            if (empty($data_banner['gambar'])) {
                $this->session->set_flashdata('error', 'Silakan pilih gambar banner!');
                redirect('kelola_web/banner');
                return;
            }
            $this->Web_model->insert_banner($data_banner);
            $this->session->set_flashdata('success', 'Banner baru berhasil ditambahkan!');
        }
        redirect('kelola_web/banner');
    }

    public function hapus_banner($id)
    {
        $this->Web_model->delete_banner($id);
        $this->session->set_flashdata('success', 'Banner berhasil dihapus!');
        redirect('kelola_web/banner');
    }

    public function toggle_status_banner($id = null)
    {
        if (!$id) {
            $id = $this->input->post('id');
        }
        $banner = $this->Web_model->get_banner($id);
        if (!$banner) {
            if ($this->input->is_ajax_request()) {
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['status' => 'error', 'message' => 'Banner tidak ditemukan']));
            }
            $this->session->set_flashdata('error', 'Banner tidak ditemukan');
            redirect('kelola_web/banner');
            return;
        }

        $new_status = ($banner->status == 'aktif') ? 'nonaktif' : 'aktif';
        $this->Web_model->update_banner($id, ['status' => $new_status]);

        if ($this->input->is_ajax_request()) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => 'success',
                    'new_status' => $new_status,
                    'badge_html' => '<span class="badge ' . (($new_status == 'aktif') ? 'bg-success' : 'bg-secondary') . ' rounded-pill">' . ucfirst($new_status) . '</span>',
                    'message' => 'Status banner diubah menjadi ' . ucfirst($new_status)
                ]));
        }

        $this->session->set_flashdata('success', 'Status banner berhasil diubah menjadi ' . ucfirst($new_status));
        redirect('kelola_web/banner');
    }

    // ==========================================
    // 4. BERITA & ARTIKEL
    // ==========================================
    public function berita()
    {
        $data['title'] = 'Kelola Berita & Publikasi Sekolah';
        $data['berita_list'] = $this->Web_model->get_all_berita();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/berita', $data);
        $this->load->view('footer');
    }

    public function tambah_berita()
    {
        $data['title'] = 'Tambah Berita / Artikel Baru';
        $data['berita'] = null;

        $this->load->view('head', $data);
        $this->load->view('kelola_web/form_berita', $data);
        $this->load->view('footer');
    }

    public function edit_berita($id)
    {
        $berita = $this->Web_model->get_berita_by_id($id);
        if (!$berita) {
            show_404();
        }

        $data['title'] = 'Edit Berita: ' . $berita->judul;
        $data['berita'] = $berita;

        $this->load->view('head', $data);
        $this->load->view('kelola_web/form_berita', $data);
        $this->load->view('footer');
    }

    public function simpan_berita()
    {
        $id = $this->input->post('id');
        $judul = $this->input->post('judul', TRUE);
        $kategori = $this->input->post('kategori', TRUE) ?: 'Berita Utama';
        $penulis = $this->input->post('penulis', TRUE) ?: $this->session->userdata('nama');
        $tanggal = $this->input->post('tanggal', TRUE) ?: date('Y-m-d');
        $status = $this->input->post('status', TRUE) ?: 'publish';
        $ringkasan = $this->input->post('ringkasan', TRUE);
        $isi = $this->input->post('isi');

        // Generate slug
        $base_slug = url_title($judul, '-', TRUE);
        $slug = $base_slug;
        if (!$id) {
            $check = $this->Web_model->get_berita_by_slug($slug);
            if ($check) {
                $slug = $base_slug . '-' . time();
            }
        }

        $data_berita = [
            'judul' => $judul,
            'kategori' => $kategori,
            'penulis' => $penulis,
            'tanggal' => $tanggal,
            'status' => $status,
            'ringkasan' => $ringkasan,
            'isi' => $isi
        ];

        if (!$id) {
            $data_berita['slug'] = $slug;
        }

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = $this->_get_upload_path();
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 4096;
            $config['file_name'] = 'berita_' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data_berita['gambar'] = 'assets/web/' . $upload_data['file_name'];
            }
        }

        if ($id) {
            $this->Web_model->update_berita($id, $data_berita);
            $this->session->set_flashdata('success', 'Berita berhasil diperbarui!');
        } else {
            $this->Web_model->insert_berita($data_berita);
            $this->session->set_flashdata('success', 'Berita berhasil diterbitkan!');
        }
        redirect('kelola_web/berita');
    }

    public function hapus_berita($id)
    {
        $this->Web_model->delete_berita($id);
        $this->session->set_flashdata('success', 'Berita berhasil dihapus!');
        redirect('kelola_web/berita');
    }

    public function upload_image()
    {
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = $this->_get_upload_path();
            $config['allowed_types'] = 'jpg|jpeg|png|webp|gif';
            $config['max_size'] = 5120;
            $config['file_name'] = 'content_' . time() . '_' . rand(100, 999);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $url = base_url('assets/web/' . $upload_data['file_name']);
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['url' => $url]));
            } else {
                return $this->output
                    ->set_status_header(400)
                    ->set_output($this->upload->display_errors('', ''));
            }
        }
    }

    // ==========================================
    // 5. AGENDA SEKOLAH
    // ==========================================
    public function agenda()
    {
        $data['title'] = 'Kelola Agenda & Kalender Kegiatan';
        $data['agenda_list'] = $this->Web_model->get_all_agenda();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/agenda', $data);
        $this->load->view('footer');
    }

    public function simpan_agenda()
    {
        $id = $this->input->post('id');
        $data_agenda = [
            'judul' => $this->input->post('judul', TRUE),
            'tanggal_mulai' => $this->input->post('tanggal_mulai', TRUE),
            'tanggal_selesai' => $this->input->post('tanggal_selesai', TRUE) ?: null,
            'waktu' => $this->input->post('waktu', TRUE),
            'lokasi' => $this->input->post('lokasi', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'status' => $this->input->post('status', TRUE) ?: 'aktif'
        ];

        if ($id) {
            $this->Web_model->update_agenda($id, $data_agenda);
            $this->session->set_flashdata('success', 'Agenda berhasil diperbarui!');
        } else {
            $this->Web_model->insert_agenda($data_agenda);
            $this->session->set_flashdata('success', 'Agenda baru berhasil ditambahkan!');
        }
        redirect('kelola_web/agenda');
    }

    public function hapus_agenda($id)
    {
        $this->Web_model->delete_agenda($id);
        $this->session->set_flashdata('success', 'Agenda berhasil dihapus!');
        redirect('kelola_web/agenda');
    }

    public function toggle_status_agenda($id = null)
    {
        if (!$id) {
            $id = $this->input->post('id');
        }
        $agenda = $this->Web_model->get_agenda_by_id($id);
        if (!$agenda) {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Agenda tidak ditemukan']));
            }
            $this->session->set_flashdata('error', 'Agenda tidak ditemukan');
            redirect('kelola_web/agenda');
            return;
        }

        $new_status = ($agenda->status == 'aktif') ? 'nonaktif' : 'aktif';
        $this->Web_model->update_agenda($id, ['status' => $new_status]);

        if ($this->input->is_ajax_request()) {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'success',
                'new_status' => $new_status,
                'badge_html' => '<span class="badge ' . (($new_status == 'aktif') ? 'bg-success' : 'bg-secondary') . ' rounded-pill">' . ucfirst($new_status) . '</span>',
                'message' => 'Status agenda diubah menjadi ' . ucfirst($new_status)
            ]));
        }

        $this->session->set_flashdata('success', 'Status agenda berhasil diubah menjadi ' . ucfirst($new_status));
        redirect('kelola_web/agenda');
    }

    // ==========================================
    // 6. FASILITAS
    // ==========================================
    public function fasilitas()
    {
        $data['title'] = 'Kelola Fasilitas & Sarana Web';
        $data['fasilitas_list'] = $this->Web_model->get_all_fasilitas();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/fasilitas', $data);
        $this->load->view('footer');
    }

    public function simpan_fasilitas()
    {
        $id = $this->input->post('id');
        $data_fas = [
            'nama_fasilitas' => $this->input->post('nama_fasilitas', TRUE),
            'kategori' => $this->input->post('kategori', TRUE) ?: 'Fasilitas Utama',
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'urutan' => $this->input->post('urutan', TRUE) ?: 1,
            'status' => $this->input->post('status', TRUE) ?: 'aktif'
        ];

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = $this->_get_upload_path();
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 4096;
            $config['file_name'] = 'fas_' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data_fas['gambar'] = 'assets/web/' . $upload_data['file_name'];
            }
        }

        if ($id) {
            $this->Web_model->update_fasilitas($id, $data_fas);
            $this->session->set_flashdata('success', 'Fasilitas berhasil diperbarui!');
        } else {
            if (empty($data_fas['gambar'])) {
                $this->session->set_flashdata('error', 'Silakan pilih gambar fasilitas!');
                redirect('kelola_web/fasilitas');
                return;
            }
            $this->Web_model->insert_fasilitas($data_fas);
            $this->session->set_flashdata('success', 'Fasilitas baru berhasil ditambahkan!');
        }
        redirect('kelola_web/fasilitas');
    }

    public function hapus_fasilitas($id)
    {
        $this->Web_model->delete_fasilitas($id);
        $this->session->set_flashdata('success', 'Fasilitas berhasil dihapus!');
        redirect('kelola_web/fasilitas');
    }

    public function toggle_status_fasilitas($id = null)
    {
        if (!$id) {
            $id = $this->input->post('id');
        }
        $fasilitas = $this->Web_model->get_fasilitas($id);
        if (!$fasilitas) {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Fasilitas tidak ditemukan']));
            }
            $this->session->set_flashdata('error', 'Fasilitas tidak ditemukan');
            redirect('kelola_web/fasilitas');
            return;
        }

        $new_status = ($fasilitas->status == 'aktif') ? 'nonaktif' : 'aktif';
        $this->Web_model->update_fasilitas($id, ['status' => $new_status]);

        if ($this->input->is_ajax_request()) {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'success',
                'new_status' => $new_status,
                'badge_html' => '<span class="badge ' . (($new_status == 'aktif') ? 'bg-success' : 'bg-secondary') . ' rounded-pill">' . ucfirst($new_status) . '</span>',
                'message' => 'Status fasilitas diubah menjadi ' . ucfirst($new_status)
            ]));
        }

        $this->session->set_flashdata('success', 'Status fasilitas berhasil diubah menjadi ' . ucfirst($new_status));
        redirect('kelola_web/fasilitas');
    }

    // ==========================================
    // 7. PRESTASI
    // ==========================================
    public function prestasi()
    {
        $data['title'] = 'Kelola Prestasi Siswa & Sekolah';
        $data['prestasi_list'] = $this->Web_model->get_all_prestasi();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/prestasi', $data);
        $this->load->view('footer');
    }

    public function simpan_prestasi()
    {
        $id = $this->input->post('id');
        $data_pres = [
            'judul_prestasi' => $this->input->post('judul_prestasi', TRUE),
            'peraih' => $this->input->post('peraih', TRUE),
            'tingkat' => $this->input->post('tingkat', TRUE),
            'tahun' => $this->input->post('tahun', TRUE),
            'kategori' => $this->input->post('kategori', TRUE) ?: 'Non-Akademik',
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'urutan' => $this->input->post('urutan', TRUE) ?: 1,
            'status' => $this->input->post('status', TRUE) ?: 'aktif'
        ];

        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = $this->_get_upload_path();
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 4096;
            $config['file_name'] = 'pres_' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data_pres['gambar'] = 'assets/web/' . $upload_data['file_name'];
            }
        }

        if ($id) {
            $this->Web_model->update_prestasi($id, $data_pres);
            $this->session->set_flashdata('success', 'Prestasi berhasil diperbarui!');
        } else {
            $this->Web_model->insert_prestasi($data_pres);
            $this->session->set_flashdata('success', 'Prestasi berhasil ditambahkan!');
        }
        redirect('kelola_web/prestasi');
    }

    public function hapus_prestasi($id)
    {
        $this->Web_model->delete_prestasi($id);
        $this->session->set_flashdata('success', 'Prestasi berhasil dihapus!');
        redirect('kelola_web/prestasi');
    }

    // ==========================================
    // 8. VIDEO YOUTUBE
    // ==========================================
    public function video()
    {
        $data['title'] = 'Kelola Video Dokumentasi YouTube';
        $data['video_list'] = $this->Web_model->get_all_videos();

        $this->load->view('head', $data);
        $this->load->view('kelola_web/video', $data);
        $this->load->view('footer');
    }

    public function simpan_video()
    {
        $id = $this->input->post('id');
        $judul = $this->input->post('judul', TRUE);
        $url = $this->input->post('youtube_url', TRUE);
        $urutan = $this->input->post('urutan', TRUE) ?: 1;
        $status = $this->input->post('status', TRUE) ?: 'aktif';

        // Extract YouTube ID
        $youtube_id = '';
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $url, $matches)) {
            $youtube_id = $matches[1];
        } else {
            $youtube_id = trim($url);
        }

        $data_vid = [
            'judul' => $judul,
            'youtube_url' => $url,
            'youtube_id' => $youtube_id,
            'urutan' => $urutan,
            'status' => $status
        ];

        if ($id) {
            $this->Web_model->update_video($id, $data_vid);
            $this->session->set_flashdata('success', 'Video berhasil diperbarui!');
        } else {
            $this->Web_model->insert_video($data_vid);
            $this->session->set_flashdata('success', 'Video baru berhasil ditambahkan!');
        }
        redirect('kelola_web/video');
    }

    public function hapus_video($id)
    {
        $this->Web_model->delete_video($id);
        $this->session->set_flashdata('success', 'Video berhasil dihapus!');
        redirect('kelola_web/video');
    }

    // ==========================================
    // 9. MODERASI & KELOLA KOMENTAR BERITA
    // ==========================================
    public function komentar($status = 'all')
    {
        $status_get = $this->input->get('status', TRUE);
        if (!empty($status_get)) {
            $status = $status_get;
        }

        $berita_id = $this->input->get('berita_id', TRUE);
        $berita_id = !empty($berita_id) ? (int)$berita_id : null;

        $data['title'] = 'Moderasi & Kelola Komentar Berita';
        $data['current_status'] = $status;
        $data['berita_id'] = $berita_id;

        $data['selected_berita'] = $berita_id ? $this->Web_model->get_berita_by_id($berita_id) : null;
        $data['komentar_list'] = $this->Web_model->get_all_komentar($status, $berita_id);

        // Hitung total untuk badge tab
        $data['count_all'] = $this->Web_model->count_komentar('all', $berita_id);
        $data['count_pending'] = $this->Web_model->count_komentar('pending', $berita_id);
        $data['count_approved'] = $this->Web_model->count_komentar('approved', $berita_id);
        $data['count_rejected'] = $this->Web_model->count_komentar('rejected', $berita_id);

        $this->load->view('head', $data);
        $this->load->view('kelola_web/komentar', $data);
        $this->load->view('footer');
    }

    public function approve_komentar($id)
    {
        $admin_user = $this->session->userdata('nama') ?: $this->session->userdata('username') ?: 'Admin';
        $this->Web_model->update_status_komentar((int)$id, 'approved', $admin_user);
        $this->session->set_flashdata('success', 'Komentar berhasil disetujui (Approved) dan sudah tayang di website publik!');

        $referer = $this->input->server('HTTP_REFERER');
        redirect($referer ? $referer : 'kelola_web/komentar');
    }

    public function reject_komentar($id)
    {
        $admin_user = $this->session->userdata('nama') ?: $this->session->userdata('username') ?: 'Admin';
        $this->Web_model->update_status_komentar((int)$id, 'rejected', $admin_user);
        $this->session->set_flashdata('success', 'Komentar berhasil ditolak (Rejected) dan tidak akan ditampilkan.');

        $referer = $this->input->server('HTTP_REFERER');
        redirect($referer ? $referer : 'kelola_web/komentar');
    }

    public function hapus_komentar($id)
    {
        $this->Web_model->delete_komentar((int)$id);
        $this->session->set_flashdata('success', 'Komentar berhasil dihapus secara permanen.');

        $referer = $this->input->server('HTTP_REFERER');
        redirect($referer ? $referer : 'kelola_web/komentar');
    }

    public function bulk_komentar()
    {
        $aksi = $this->input->post('bulk_action', TRUE);
        $ids = $this->input->post('komentar_ids');

        if (empty($ids) || !is_array($ids)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu komentar terlebih dahulu dengan mencentang kotak checkbox.');
            $referer = $this->input->server('HTTP_REFERER');
            redirect($referer ? $referer : 'kelola_web/komentar');
            return;
        }

        $admin_user = $this->session->userdata('nama') ?: $this->session->userdata('username') ?: 'Admin';
        $count = count($ids);

        if ($aksi === 'approve') {
            foreach ($ids as $id) {
                $this->Web_model->update_status_komentar((int)$id, 'approved', $admin_user);
            }
            $this->session->set_flashdata('success', "Sebanyak {$count} komentar berhasil disetujui (Approved)!");
        } elseif ($aksi === 'reject') {
            foreach ($ids as $id) {
                $this->Web_model->update_status_komentar((int)$id, 'rejected', $admin_user);
            }
            $this->session->set_flashdata('success', "Sebanyak {$count} komentar berhasil ditolak (Rejected)!");
        } elseif ($aksi === 'hapus') {
            foreach ($ids as $id) {
                $this->Web_model->delete_komentar((int)$id);
            }
            $this->session->set_flashdata('success', "Sebanyak {$count} komentar berhasil dihapus permanen!");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak valid.');
        }

        $referer = $this->input->server('HTTP_REFERER');
        redirect($referer ? $referer : 'kelola_web/komentar');
    }
}
