<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property Ekskul_model $Ekskul_model
 * @property Siswa_model $Siswa_model
 */
class Ekskul extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        $this->load->model('Ekskul_model');
        $this->load->model('Siswa_model');
    }

    public function index() {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        
        // Jika siswa, redirect ke halaman pendaftaran
        if ($level == 'siswa' || $current_role == 'siswa') {
            redirect('ekskul/pendaftaran');
            return;
        }

        // Jika orangtua, redirect ke riwayat absensi
        if ($level == 'orangtua' || $current_role == 'orangtua') {
            redirect('ekskul/riwayat_absensi');
            return;
        }

        $guru_id = null;
        $is_admin_view = ($current_role == 'administrator' || $current_role == 'admin');
        
        if (!$is_admin_view) {
            $username = $this->session->userdata('username');
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru) {
                $guru_id = $guru->guru_id;
            }
        }

        $ekskuls = $this->Ekskul_model->get_all_ekskul($guru_id)->result();

        // Jika pembina hanya memegang 1 ekskul, langsung arahkan ke halaman detail (anggota)
        if (!$is_admin_view && count($ekskuls) == 1) {
            redirect('ekskul/detail/' . $ekskuls[0]->ekskul_id);
            return;
        }

        $ekskul_ber_proker = 0;
        $ajuan_anggaran_menunggu = 0;

        if ($is_admin_view) {
            $ekskul_ber_proker = $this->db->query("SELECT COUNT(DISTINCT ekskul_id) as total FROM tbl_ekskul_proker")->row()->total;
            $ajuan_anggaran_menunggu = $this->db->query("SELECT COUNT(*) as total FROM tbl_ekskul_anggaran WHERE status = 'menunggu'")->row()->total;
        }

        $data = array(
            'ekskul' => $ekskuls,
            'ekskul_ber_proker' => $ekskul_ber_proker,
            'ajuan_anggaran_menunggu' => $ajuan_anggaran_menunggu,
            'is_admin_view' => $is_admin_view
        );

        $this->load->view('head', $data);
        $this->load->view('ekskul', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Cek apakah user saat ini adalah Pembina (Guru/Admin) atau Ketua/Pengurus Ekskul
     */
    public function is_pembina_or_ketua($ekskul_id) {
        $level = $this->session->userdata('level');
        if ($level == 'administrator') {
            return true;
        }

        if ($level == 'guru') {
            return true;
        }

        if ($level == 'siswa') {
            $username = $this->session->userdata('username');
            if (empty($username)) return false;

            $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
            if (!$ekskul) return false;

            // Cek jika siswa terdaftar sebagai Ketua, Wakil, Sekretaris, atau Bendahara di tbl_ekskul
            if ((!empty($ekskul->ketua_nis) && $ekskul->ketua_nis == $username) ||
                (!empty($ekskul->wakil_nis) && $ekskul->wakil_nis == $username) ||
                (!empty($ekskul->sekretaris_nis) && $ekskul->sekretaris_nis == $username) ||
                (!empty($ekskul->bendahara_nis) && $ekskul->bendahara_nis == $username)) {
                return true;
            }

            // Cek juga di tbl_ekskul_rombel berdasarkan jabatan_id
            $rombel = $this->db->get_where('tbl_ekskul_rombel', [
                'ekskul_id' => $ekskul_id,
                'nis' => $username,
                'status' => 'approved'
            ])->row();

            if ($rombel && in_array(strtolower(trim($rombel->jabatan_id)), ['ketua', 'ketua ekskul', 'wakil ketua', 'sekretaris', 'bendahara', 'pengurus'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah user memiliki izin untuk mengubah data ekskul (termasuk status kunci)
     */
    public function can_edit_ekskul($ekskul_id) {
        $level = $this->session->userdata('level');
        if ($level == 'administrator') {
            return true; // Admin selalu bisa mengedit
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if (!$ekskul) return false;

        // Jika ekskul dikunci oleh admin, hanya admin yang boleh mengedit
        if (isset($ekskul->is_locked) && $ekskul->is_locked == '1') {
            return false;
        }

        return $this->is_pembina_or_ketua($ekskul_id);
    }

    public function detail($ekskul_id) {
        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        
        // Fetch pengurus names
        $pengurus = [
            'ketua' => null,
            'wakil' => null,
            'sekretaris' => null,
            'bendahara' => null
        ];
        
        if (!empty($ekskul->ketua_nis)) {
            $pengurus['ketua'] = $this->db->get_where('tbl_siswa', ['nim' => $ekskul->ketua_nis])->row();
        }
        if (!empty($ekskul->wakil_nis)) {
            $pengurus['wakil'] = $this->db->get_where('tbl_siswa', ['nim' => $ekskul->wakil_nis])->row();
        }
        if (!empty($ekskul->sekretaris_nis)) {
            $pengurus['sekretaris'] = $this->db->get_where('tbl_siswa', ['nim' => $ekskul->sekretaris_nis])->row();
        }
        if (!empty($ekskul->bendahara_nis)) {
            $pengurus['bendahara'] = $this->db->get_where('tbl_siswa', ['nim' => $ekskul->bendahara_nis])->row();
        }

        // Ambil siswa aktif hanya pada tahun ajaran yang sedang aktif (alumni dan tahun lalu dikecualikan)
        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_tahunajaran.tahun_id = tbl_rombel.tahun_id');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('LOWER(TRIM(tbl_tahunajaran.status))', 'aktif');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        $all_siswa = $this->db->get()->result();

        $is_pembina_or_ketua = $this->is_pembina_or_ketua($ekskul_id);
        $can_edit = $this->can_edit_ekskul($ekskul_id);

        $data = array(
            'ekskul'              => $ekskul,
            'anggota'             => $this->Ekskul_model->get_anggota_by_ekskul($ekskul_id)->result(),
            'prestasi'            => $this->Ekskul_model->get_prestasi_by_ekskul($ekskul_id)->result(),
            'proker'              => $this->Ekskul_model->get_proker_by_ekskul($ekskul_id)->result(),
            'anggaran'            => $this->Ekskul_model->get_anggaran_by_ekskul($ekskul_id)->result(),
            'lpj'                 => $this->Ekskul_model->get_lpj_by_ekskul($ekskul_id)->result(),
            'pengurus'            => (object) $pengurus,
            'all_siswa'           => $all_siswa,
            'is_pembina_or_ketua' => $is_pembina_or_ketua,
            'can_edit'            => $can_edit
        );

        $this->load->view('head', $data);
        $this->load->view('detail_ekskul', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Edit Profil Ekskul (Banner, Logo, Deskripsi)
     */
    public function edit_profil_ekskul() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $ekskul_deskripsi = $this->input->post('ekskul_deskripsi');
        $deskripsi = $this->input->post('deskripsi');

        $data = [
            'ekskul_deskripsi' => $ekskul_deskripsi,
            'deskripsi' => $deskripsi
        ];

        // Upload configuration
        $config['upload_path'] = './assets/img/ekskul/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size'] = 2048; // 2MB
        
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->load->library('upload', $config);
        
        // Handle logo upload
        if (!empty($_FILES['logo']['name'])) {
            $config['file_name'] = 'logo_' . $ekskul_id . '_' . time();
            $this->upload->initialize($config);
            if ($this->upload->do_upload('logo')) {
                $uploadData = $this->upload->data();
                $data['logo'] = $uploadData['file_name'];
            }
        }

        // Handle foto_header upload
        if (!empty($_FILES['foto_header']['name'])) {
            $config['file_name'] = 'header_' . $ekskul_id . '_' . time();
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_header')) {
                $uploadData = $this->upload->data();
                $data['foto_header'] = $uploadData['file_name'];
            }
        }

        // Handle upload SK Ekskul
        if (!empty($_FILES['sk_ekskul']['name'])) {
            $config_sk = $config;
            $config_sk['allowed_types'] = 'pdf';
            $config_sk['file_name'] = 'sk_' . $ekskul_id . '_' . date('Y');
            $this->upload->initialize($config_sk);
            if ($this->upload->do_upload('sk_ekskul')) {
                $uploadData = $this->upload->data();
                $data['sk_ekskul'] = $uploadData['file_name'];
            }
        }

        // Handle upload Proker PDF
        if (!empty($_FILES['proker_pdf']['name'])) {
            $config_proker = $config;
            $config_proker['allowed_types'] = 'pdf';
            $config_proker['file_name'] = 'proker_' . $ekskul_id . '_' . date('Y');
            $this->upload->initialize($config_proker);
            if ($this->upload->do_upload('proker_pdf')) {
                $uploadData = $this->upload->data();
                $data['proker_pdf'] = $uploadData['file_name'];
            }
        }

        $this->db->where('ekskul_id', $ekskul_id);
        if ($this->db->update('tbl_ekskul', $data)) {
            $this->session->set_flashdata('success', 'Profil Ekskul berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui Profil Ekskul.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Edit Struktur Organisasi Ekskul
     */
    public function edit_pengurus() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $ketua_nis = $this->input->post('ketua_nis');
        $wakil_nis = $this->input->post('wakil_nis');
        $sekretaris_nis = $this->input->post('sekretaris_nis');
        $bendahara_nis = $this->input->post('bendahara_nis');

        $data = [
            'ketua_nis' => empty($ketua_nis) ? null : $ketua_nis,
            'wakil_nis' => empty($wakil_nis) ? null : $wakil_nis,
            'sekretaris_nis' => empty($sekretaris_nis) ? null : $sekretaris_nis,
            'bendahara_nis' => empty($bendahara_nis) ? null : $bendahara_nis
        ];

        $this->db->where('ekskul_id', $ekskul_id);
        if ($this->db->update('tbl_ekskul', $data)) {
            // Sinkronisasi status jabatan di tbl_ekskul_rombel
            $roles_map = [
                $ketua_nis => 'Ketua',
                $wakil_nis => 'Wakil Ketua',
                $sekretaris_nis => 'Sekretaris',
                $bendahara_nis => 'Bendahara'
            ];
            foreach ($roles_map as $nis_val => $jabatan) {
                if (!empty($nis_val)) {
                    $cek_rombel = $this->db->get_where('tbl_ekskul_rombel', ['ekskul_id' => $ekskul_id, 'nis' => $nis_val])->row();
                    if ($cek_rombel) {
                        $this->db->where('ekskul_rombel_id', $cek_rombel->ekskul_rombel_id);
                        $this->db->update('tbl_ekskul_rombel', ['jabatan_id' => $jabatan, 'status' => 'approved']);
                    } else {
                        $this->db->insert('tbl_ekskul_rombel', [
                            'ekskul_id' => $ekskul_id,
                            'nis' => $nis_val,
                            'jabatan_id' => $jabatan,
                            'status' => 'approved',
                            'tanggal_daftar' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }
            $this->session->set_flashdata('success', 'Struktur organisasi berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui struktur organisasi.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Proses approve anggota ekskul oleh Pembina / Admin / Ketua Ekskul
     */
    public function approve_anggota($ekskul_id, $nis) {
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        if ($this->Ekskul_model->approve_anggota($ekskul_id, $nis)) {
            $this->session->set_flashdata('success', 'Anggota berhasil disetujui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui anggota.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Tambah anggota ekskul secara manual oleh Admin/Pembina
     */
    /**
     * Kunci/Buka Akses Pengisian Data Ekskul
     */
    public function toggle_lock($ekskul_id) {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak! Hanya Admin yang dapat mengunci ekskul.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if ($ekskul) {
            $new_status = (isset($ekskul->is_locked) && $ekskul->is_locked == '1') ? '0' : '1';
            $this->db->where('ekskul_id', $ekskul_id);
            $this->db->update('tbl_ekskul', ['is_locked' => $new_status]);
            $msg = ($new_status == '1') ? 'Ekskul berhasil dikunci! Pembina kini tidak bisa mengubah data.' : 'Kunci ekskul berhasil dibuka!';
            $this->session->set_flashdata('success', $msg);
        }
        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Kunci/Buka Akses Pengisian Data Semua Ekskul Sekaligus (Khusus Admin)
     */
    public function set_lock_all($status) {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak! Hanya Admin yang dapat melakukan ini.');
            redirect('ekskul');
            return;
        }
        $status_val = ($status == '1') ? '1' : '0';
        $this->db->update('tbl_ekskul', ['is_locked' => $status_val]);
        
        $msg = ($status_val == '1') ? 'Semua Ekskul berhasil dikunci serentak!' : 'Kunci Semua Ekskul berhasil dibuka serentak!';
        $this->session->set_flashdata('success', $msg);
        redirect('ekskul');
    }

    public function tambah_anggota() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $nis = $this->input->post('nis');

        if (empty($nis) || empty($ekskul_id)) {
            $this->session->set_flashdata('error', 'Pilih siswa terlebih dahulu!');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        // Cek apakah sudah terdaftar
        if ($this->Ekskul_model->is_siswa_terdaftar($nis, $ekskul_id)) {
            $this->session->set_flashdata('error', 'Siswa tersebut sudah menjadi anggota di ekskul ini.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $data = [
            'ekskul_id' => $ekskul_id,
            'nis' => $nis,
            'jabatan_id' => 'Anggota',
            'status' => 'approved'
        ];

        if ($this->Ekskul_model->daftar_ekskul($data)) {
            $this->session->set_flashdata('success', 'Anggota berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan anggota.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Hapus (Keluarkan) Anggota Ekskul
     */
    public function hapus_anggota($ekskul_id, $nis) {
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        // Jangan biarkan Ketua Ekskul mengeluarkan dirinya sendiri jika sedang memimpin
        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if ($this->session->userdata('level') == 'siswa' && $nis == $this->session->userdata('username') && $ekskul && $ekskul->ketua_nis == $nis) {
            $this->session->set_flashdata('error', 'Ketua ekskul tidak dapat mengeluarkan dirinya sendiri.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        if ($this->Ekskul_model->hapus_pendaftaran($nis, $ekskul_id)) {
            $this->session->set_flashdata('success', 'Anggota berhasil dikeluarkan dari ekskul.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengeluarkan anggota.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Tambah program kerja ekskul
     */
    public function tambah_proker() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $judul_proker = $this->input->post('judul_proker');
        $deskripsi = $this->input->post('deskripsi');
        $tanggal_pelaksanaan = $this->input->post('tanggal_pelaksanaan');

        $data = [
            'ekskul_id' => $ekskul_id,
            'judul_proker' => $judul_proker,
            'deskripsi' => $deskripsi,
            'tanggal_pelaksanaan' => $tanggal_pelaksanaan,
            'status' => 'rencana',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('username')
        ];

        if ($this->Ekskul_model->insert_proker($data)) {
            $this->session->set_flashdata('success', 'Program kerja berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan program kerja.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Get detail program kerja untuk AJAX Edit
     */
    public function get_proker_detail($proker_id) {
        $proker = $this->Ekskul_model->get_proker_by_id($proker_id)->row();
        echo json_encode(['proker' => $proker]);
    }

    /**
     * Edit program kerja ekskul
     */
    public function edit_proker() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $proker_id = $this->input->post('proker_id');
        $judul_proker = $this->input->post('judul_proker');
        $deskripsi = $this->input->post('deskripsi');
        $tanggal_pelaksanaan = $this->input->post('tanggal_pelaksanaan');

        $data = [
            'judul_proker' => $judul_proker,
            'deskripsi' => $deskripsi,
            'tanggal_pelaksanaan' => $tanggal_pelaksanaan
        ];

        if ($this->Ekskul_model->update_proker($proker_id, $data)) {
            $this->session->set_flashdata('success', 'Program kerja berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui program kerja.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Hapus program kerja ekskul
     */
    public function hapus_proker($ekskul_id, $proker_id) {
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        if ($this->Ekskul_model->delete_proker($proker_id)) {
            $this->session->set_flashdata('success', 'Program kerja berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus program kerja.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Tambah pengajuan anggaran ekskul
     */
    public function tambah_anggaran() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $proker_id = $this->input->post('proker_id');
        $keterangan = $this->input->post('keterangan');

        $uraian = $this->input->post('uraian');
        $volume = $this->input->post('volume');
        $satuan = $this->input->post('satuan');
        $harga_satuan = $this->input->post('harga_satuan');

        $total_anggaran = 0;
        $rincian_data = [];

        if (!empty($uraian)) {
            foreach ($uraian as $i => $u) {
                if (!empty($u)) {
                    $vol = (double)str_replace(',', '.', $volume[$i]);
                    $harga = (double)preg_replace("/[^0-9]/", "", $harga_satuan[$i]);
                    $subtotal = $vol * $harga;
                    $total_anggaran += $subtotal;

                    $rincian_data[] = [
                        'uraian' => $u,
                        'volume' => $vol,
                        'satuan' => $satuan[$i],
                        'harga_satuan' => $harga,
                        'total' => $subtotal
                    ];
                }
            }
        }

        $data = [
            'ekskul_id' => $ekskul_id,
            'proker_id' => $proker_id,
            'total_anggaran' => $total_anggaran,
            'keterangan' => $keterangan,
            'status' => 'menunggu',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('username')
        ];

        $this->db->trans_start();
        $this->db->insert('tbl_ekskul_anggaran', $data);
        $anggaran_id = $this->db->insert_id();

        if (!empty($rincian_data)) {
            foreach ($rincian_data as &$r) {
                $r['anggaran_id'] = $anggaran_id;
            }
            $this->Ekskul_model->insert_anggaran_rincian_batch($rincian_data);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE) {
            $this->session->set_flashdata('success', 'Pengajuan anggaran berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengajukan anggaran.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Get detail anggaran untuk AJAX Edit
     */
    public function get_anggaran_detail($anggaran_id) {
        $anggaran = $this->Ekskul_model->get_anggaran_by_id($anggaran_id)->row();
        $rincian = $this->Ekskul_model->get_rincian_by_anggaran_id($anggaran_id)->result();
        echo json_encode(['anggaran' => $anggaran, 'rincian' => $rincian]);
    }

    /**
     * Edit pengajuan anggaran ekskul
     */
    public function edit_anggaran() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $anggaran_id = $this->input->post('anggaran_id');
        $proker_id = $this->input->post('proker_id');
        $keterangan = $this->input->post('keterangan');

        $uraian = $this->input->post('uraian');
        $volume = $this->input->post('volume');
        $satuan = $this->input->post('satuan');
        $harga_satuan = $this->input->post('harga_satuan');

        $total_anggaran = 0;
        $rincian_data = [];

        if (!empty($uraian)) {
            foreach ($uraian as $i => $u) {
                if (!empty($u)) {
                    $vol = (double)str_replace(',', '.', $volume[$i]);
                    $harga = (double)preg_replace("/[^0-9]/", "", $harga_satuan[$i]);
                    $subtotal = $vol * $harga;
                    $total_anggaran += $subtotal;

                    $rincian_data[] = [
                        'anggaran_id' => $anggaran_id,
                        'uraian' => $u,
                        'volume' => $vol,
                        'satuan' => $satuan[$i],
                        'harga_satuan' => $harga,
                        'total' => $subtotal
                    ];
                }
            }
        }

        $data = [
            'proker_id' => $proker_id,
            'total_anggaran' => $total_anggaran,
            'keterangan' => $keterangan
        ];

        $this->db->trans_start();
        $this->Ekskul_model->update_anggaran($anggaran_id, $data);
        $this->Ekskul_model->delete_rincian_by_anggaran_id($anggaran_id);
        if (!empty($rincian_data)) {
            $this->Ekskul_model->insert_anggaran_rincian_batch($rincian_data);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE) {
            $this->session->set_flashdata('success', 'Pengajuan anggaran berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui anggaran.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Hapus pengajuan anggaran ekskul
     */
    public function hapus_anggaran($ekskul_id, $anggaran_id) {
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        if ($this->Ekskul_model->delete_anggaran($anggaran_id)) {
            $this->session->set_flashdata('success', 'Pengajuan anggaran berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pengajuan anggaran.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }
    
    /**
     * Cetak dokumen fisik pengajuan anggaran (RAB)
     */
    public function cetak_anggaran($ekskul_id, $anggaran_id) {
        if (!$this->is_pembina_or_ketua($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        $anggaran = $this->Ekskul_model->get_anggaran_by_id($anggaran_id)->row();
        $rincian = $this->Ekskul_model->get_rincian_by_anggaran_id($anggaran_id)->result();
        $proker = $this->Ekskul_model->get_proker_by_id($anggaran->proker_id)->row();
        
        $data = [
            'ekskul' => $ekskul,
            'anggaran' => $anggaran,
            'rincian' => $rincian,
            'proker' => $proker
        ];
        
        // Memuat view cetak (tanpa head & footer reguler)
        $this->load->view('cetak_anggaran', $data);
    }

    /**
     * Tambah data LPJ
     */
    public function tambah_lpj() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $proker_id = $this->input->post('proker_id');
        $judul_laporan = $this->input->post('judul_laporan');
        $tanggal_laporan = $this->input->post('tanggal_laporan');
        $deskripsi_kegiatan = $this->input->post('deskripsi_kegiatan');
        
        $realisasi_anggaran_raw = $this->input->post('realisasi_anggaran');
        $realisasi_anggaran = preg_replace("/[^0-9]/", "", $realisasi_anggaran_raw);

        $foto_kegiatan = NULL;
        $uploaded_files = [];
        
        if (!empty($_FILES['foto_kegiatan']['name'])) {
            $is_multi = is_array($_FILES['foto_kegiatan']['name']);
            $names = $is_multi ? array_filter($_FILES['foto_kegiatan']['name']) : array_filter([$_FILES['foto_kegiatan']['name']]);
            $total_files = count($names);

            if ($total_files > 6) {
                $this->session->set_flashdata('error', 'Maksimal 6 foto/berkas per kegiatan.');
                redirect('ekskul/detail/' . $ekskul_id);
                return;
            }

            if ($total_files > 0) {
                $upload_path = './assets/img/ekskul/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, TRUE);
                }

                $this->load->library('upload');

                $keys = $is_multi ? array_keys($_FILES['foto_kegiatan']['name']) : [0];
                $idx = 0;
                foreach ($keys as $k) {
                    $orig_name = $is_multi ? $_FILES['foto_kegiatan']['name'][$k] : $_FILES['foto_kegiatan']['name'];
                    if (empty($orig_name)) continue;

                    $_FILES['single_lpj']['name']     = $is_multi ? $_FILES['foto_kegiatan']['name'][$k] : $_FILES['foto_kegiatan']['name'];
                    $_FILES['single_lpj']['type']     = $is_multi ? $_FILES['foto_kegiatan']['type'][$k] : $_FILES['foto_kegiatan']['type'];
                    $_FILES['single_lpj']['tmp_name'] = $is_multi ? $_FILES['foto_kegiatan']['tmp_name'][$k] : $_FILES['foto_kegiatan']['tmp_name'];
                    $_FILES['single_lpj']['error']    = $is_multi ? $_FILES['foto_kegiatan']['error'][$k] : $_FILES['foto_kegiatan']['error'];
                    $_FILES['single_lpj']['size']     = $is_multi ? $_FILES['foto_kegiatan']['size'][$k] : $_FILES['foto_kegiatan']['size'];

                    $config = [
                        'upload_path'   => $upload_path,
                        'allowed_types' => 'gif|jpg|jpeg|png|pdf',
                        'max_size'      => 10240, // 10MB
                        'file_name'     => 'lpj_' . time() . '_' . $idx . '_' . rand(100, 999)
                    ];

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('single_lpj')) {
                        $upData = $this->upload->data();
                        $uploaded_files[] = $upData['file_name'];
                        $idx++;
                    } else {
                        $this->session->set_flashdata('error', 'Gagal mengupload berkas ' . htmlspecialchars($orig_name) . ': ' . $this->upload->display_errors('', ''));
                        redirect('ekskul/detail/' . $ekskul_id);
                        return;
                    }
                }

                if (!empty($uploaded_files)) {
                    $foto_kegiatan = json_encode($uploaded_files);
                }
            }
        }

        $data = [
            'ekskul_id' => $ekskul_id,
            'proker_id' => $proker_id,
            'judul_laporan' => $judul_laporan,
            'tanggal_laporan' => $tanggal_laporan,
            'deskripsi_kegiatan' => $deskripsi_kegiatan,
            'realisasi_anggaran' => (double)$realisasi_anggaran,
            'foto_kegiatan' => $foto_kegiatan,
            'status' => 'menunggu',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('username')
        ];

        if ($this->Ekskul_model->insert_lpj($data)) {
            $this->session->set_flashdata('success', 'LPJ berhasil dikirim!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim LPJ.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Get detail LPJ untuk AJAX Edit
     */
    public function get_lpj_detail($lpj_id) {
        $lpj = $this->Ekskul_model->get_lpj_by_id($lpj_id)->row();
        echo json_encode(['lpj' => $lpj]);
    }

    /**
     * Edit data LPJ
     */
    public function edit_lpj() {
        $ekskul_id = $this->input->post('ekskul_id');
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $lpj_id = $this->input->post('lpj_id');
        $proker_id = $this->input->post('proker_id');
        $judul_laporan = $this->input->post('judul_laporan');
        $tanggal_laporan = $this->input->post('tanggal_laporan');
        $deskripsi_kegiatan = $this->input->post('deskripsi_kegiatan');
        
        $realisasi_anggaran_raw = $this->input->post('realisasi_anggaran');
        $realisasi_anggaran = preg_replace("/[^0-9]/", "", $realisasi_anggaran_raw);

        $data = [
            'proker_id' => $proker_id,
            'judul_laporan' => $judul_laporan,
            'tanggal_laporan' => $tanggal_laporan,
            'deskripsi_kegiatan' => $deskripsi_kegiatan,
            'realisasi_anggaran' => (double)$realisasi_anggaran
        ];
        
        if (!empty($_FILES['foto_kegiatan']['name'])) {
            $is_multi = is_array($_FILES['foto_kegiatan']['name']);
            $names = $is_multi ? array_filter($_FILES['foto_kegiatan']['name']) : array_filter([$_FILES['foto_kegiatan']['name']]);
            $total_files = count($names);

            if ($total_files > 6) {
                $this->session->set_flashdata('error', 'Maksimal 6 foto/berkas per kegiatan.');
                redirect('ekskul/detail/' . $ekskul_id);
                return;
            }

            if ($total_files > 0) {
                $upload_path = './assets/img/ekskul/';
                if (!is_dir($upload_path)) {
                    mkdir($upload_path, 0777, TRUE);
                }

                $this->load->library('upload');
                $uploaded_files = [];

                $keys = $is_multi ? array_keys($_FILES['foto_kegiatan']['name']) : [0];
                $idx = 0;
                foreach ($keys as $k) {
                    $orig_name = $is_multi ? $_FILES['foto_kegiatan']['name'][$k] : $_FILES['foto_kegiatan']['name'];
                    if (empty($orig_name)) continue;

                    $_FILES['single_lpj']['name']     = $is_multi ? $_FILES['foto_kegiatan']['name'][$k] : $_FILES['foto_kegiatan']['name'];
                    $_FILES['single_lpj']['type']     = $is_multi ? $_FILES['foto_kegiatan']['type'][$k] : $_FILES['foto_kegiatan']['type'];
                    $_FILES['single_lpj']['tmp_name'] = $is_multi ? $_FILES['foto_kegiatan']['tmp_name'][$k] : $_FILES['foto_kegiatan']['tmp_name'];
                    $_FILES['single_lpj']['error']    = $is_multi ? $_FILES['foto_kegiatan']['error'][$k] : $_FILES['foto_kegiatan']['error'];
                    $_FILES['single_lpj']['size']     = $is_multi ? $_FILES['foto_kegiatan']['size'][$k] : $_FILES['foto_kegiatan']['size'];

                    $config = [
                        'upload_path'   => $upload_path,
                        'allowed_types' => 'gif|jpg|jpeg|png|pdf',
                        'max_size'      => 10240, // 10MB
                        'file_name'     => 'lpj_' . time() . '_' . $idx . '_' . rand(100, 999)
                    ];

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('single_lpj')) {
                        $upData = $this->upload->data();
                        $uploaded_files[] = $upData['file_name'];
                        $idx++;
                    } else {
                        $this->session->set_flashdata('error', 'Gagal mengupload berkas ' . htmlspecialchars($orig_name) . ': ' . $this->upload->display_errors('', ''));
                        redirect('ekskul/detail/' . $ekskul_id);
                        return;
                    }
                }

                if (!empty($uploaded_files)) {
                    $data['foto_kegiatan'] = json_encode($uploaded_files);
                }
            }
        }

        if ($this->Ekskul_model->update_lpj($lpj_id, $data)) {
            $this->session->set_flashdata('success', 'LPJ berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui LPJ.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Hapus LPJ
     */
    public function hapus_lpj($ekskul_id, $lpj_id) {
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        if ($this->Ekskul_model->delete_lpj($lpj_id)) {
            $this->session->set_flashdata('success', 'LPJ berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus LPJ.');
        }

        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Halaman pendaftaran ekskul untuk siswa
     */
    public function pendaftaran() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('ekskul');
            return;
        }

        $username = $this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        // Ambil ekskul yang sudah didaftar
        $ekskul_terdaftar = $this->Ekskul_model->get_ekskul_by_siswa($username)->result();
        $jumlah_terdaftar = count($ekskul_terdaftar);

        // Ambil semua ekskul yang tersedia
        $all_ekskul = $this->Ekskul_model->get_all_ekskul()->result();
        
        // Filter ekskul yang belum didaftar
        $ekskul_available = [];
        $ekskul_ids_terdaftar = array_column($ekskul_terdaftar, 'ekskul_id');
        
        foreach ($all_ekskul as $ekskul) {
            if (!in_array($ekskul->ekskul_id, $ekskul_ids_terdaftar)) {
                $ekskul_available[] = $ekskul;
            }
        }

        $data = array(
            'siswa' => $siswa,
            'ekskul_terdaftar' => $ekskul_terdaftar,
            'ekskul_available' => $ekskul_available,
            'jumlah_terdaftar' => $jumlah_terdaftar,
            'max_ekskul' => 3
        );

        $this->load->view('head', $data);
        $this->load->view('ekskul_pendaftaran', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Riwayat dan Nilai Absensi Ekskul Siswa
     */
    public function riwayat_absensi() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa' && $level != 'orangtua') {
            redirect('ekskul');
            return;
        }

        $username = $this->session->userdata('username');
        if ($level == 'orangtua') {
            $username = $this->session->userdata('active_anak') ? $this->session->userdata('active_anak') : str_replace('ortu_', '', $username);
        }

        $siswa = $this->Siswa_model->get_siswa_by_user($username);

        $data = array(
            'siswa' => $siswa,
            'rekap_nilai' => $this->Ekskul_model->get_rekap_nilai_ekskul_siswa($username)->result(),
            'riwayat_absen' => $this->Ekskul_model->get_riwayat_absen_siswa($username)->result()
        );

        $this->load->view('head', $data);
        $this->load->view('ekskul_riwayat', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses pendaftaran ekskul
     */
    public function daftar() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('ekskul');
            return;
        }

        $username = $this->session->userdata('username');
        $ekskul_id = $this->input->post('ekskul_id');

        if (!$ekskul_id) {
            $this->session->set_flashdata('error', 'Ekskul harus dipilih!');
            redirect('ekskul/pendaftaran');
            return;
        }

        // Cek apakah siswa sudah terdaftar di ekskul ini
        if ($this->Ekskul_model->is_siswa_terdaftar($username, $ekskul_id)) {
            $this->session->set_flashdata('error', 'Anda sudah terdaftar di ekskul ini!');
            redirect('ekskul/pendaftaran');
            return;
        }

        // Cek jumlah ekskul yang sudah didaftar
        $jumlah_terdaftar = $this->Ekskul_model->count_ekskul_siswa($username);
        if ($jumlah_terdaftar >= 3) {
            $this->session->set_flashdata('error', 'Anda sudah mencapai batas maksimal 3 ekskul!');
            redirect('ekskul/pendaftaran');
            return;
        }

        // Daftar ekskul
        $data = array(
            'ekskul_id' => $ekskul_id,
            'nis' => $username,
            'jabatan_id' => 'Anggota',
            'status' => 'approved',
            'tanggal_daftar' => date('Y-m-d H:i:s')
        );

        if ($this->Ekskul_model->daftar_ekskul($data)) {
            $this->session->set_flashdata('success', 'Pendaftaran ekskul berhasil!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mendaftar ekskul. Silakan coba lagi.');
        }

        redirect('ekskul/pendaftaran');
    }

    /**
     * Hapus pendaftaran ekskul
     */
    public function hapus_daftar($ekskul_id) {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('ekskul');
            return;
        }

        $username = $this->session->userdata('username');

        // Cek apakah siswa terdaftar di ekskul ini
        if (!$this->Ekskul_model->is_siswa_terdaftar($username, $ekskul_id)) {
            $this->session->set_flashdata('error', 'Anda tidak terdaftar di ekskul ini!');
            redirect('ekskul/pendaftaran');
            return;
        }

        if ($this->Ekskul_model->hapus_pendaftaran($username, $ekskul_id)) {
            $this->session->set_flashdata('success', 'Pendaftaran ekskul berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pendaftaran. Silakan coba lagi.');
        }

        redirect('ekskul/pendaftaran');
    }

    /**
     * Absensi Ekskul - Halaman untuk siswa absen
     */
    public function absensi() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('ekskul');
            return;
        }

        $username = $this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        // Ambil ekskul yang sudah didaftar
        $ekskul_terdaftar = $this->Ekskul_model->get_ekskul_by_siswa($username)->result();
        
        // Ambil absensi hari ini untuk setiap ekskul
        $absen_hari_ini = array();
        foreach ($ekskul_terdaftar as $ekskul) {
            $absen = $this->Ekskul_model->get_absen_ekskul_siswa($username, $ekskul->ekskul_id)->row();
            $absen_hari_ini[$ekskul->ekskul_id] = $absen ? true : false;
        }

        $data = array(
            'siswa' => $siswa,
            'ekskul_terdaftar' => $ekskul_terdaftar,
            'absen_hari_ini' => $absen_hari_ini
        );

        $this->load->view('head', $data);
        $this->load->view('ekskul_absensi', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses absensi ekskul siswa
     */
    public function proses_absen() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Akses ditolak'
            )));
            return;
        }

        $username = $this->session->userdata('username');
        $ekskul_id = $this->input->post('ekskul_id');

        if (!$ekskul_id) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Ekskul harus dipilih!'
            )));
            return;
        }

        // Cek apakah siswa terdaftar di ekskul ini
        if (!$this->Ekskul_model->is_siswa_terdaftar($username, $ekskul_id)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Anda tidak terdaftar di ekskul ini!'
            )));
            return;
        }

        // Cek apakah sudah absen hari ini
        if ($this->Ekskul_model->cek_absen_ekskul($username, $ekskul_id)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Anda sudah absen di ekskul ini hari ini!'
            )));
            return;
        }

        // Input absensi
        $data = array(
            'nim' => $username,
            'ekskul_id' => $ekskul_id,
            'tanggal' => date('Y-m-d'),
            'waktu_absen' => date('H:i:s'),
            'status' => 'hadir'
        );

        if ($this->Ekskul_model->input_absen_ekskul($data)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Absensi berhasil!',
                'waktu' => date('H:i:s'),
                'tanggal' => date('d M Y')
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal melakukan absensi. Silakan coba lagi.'
            )));
        }
    }

    /**
     * Halaman monitoring absensi ekskul (untuk admin/guru/ketua ekskul)
     */
    public function monitoring_absen($ekskul_id = null) {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        
        $is_admin = ($level == 'administrator');
        $is_guru = ($level == 'guru');
        $is_siswa = ($level == 'siswa');

        if (!$is_admin && !$is_guru && !$is_siswa) {
            redirect('ekskul');
            return;
        }

        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

        if ($is_siswa) {
            // Ambil semua ekskul di mana siswa ini adalah ketua/wakil/sekretaris/bendahara atau pengurus
            $this->db->distinct();
            $this->db->select('e.*');
            $this->db->from('tbl_ekskul e');
            $this->db->join('tbl_ekskul_rombel r', 'r.ekskul_id = e.ekskul_id AND r.nis = ' . $this->db->escape($username) . ' AND r.status = "approved"', 'left');
            $this->db->where("(e.ketua_nis = " . $this->db->escape($username) . " 
                            OR e.wakil_nis = " . $this->db->escape($username) . " 
                            OR e.sekretaris_nis = " . $this->db->escape($username) . " 
                            OR e.bendahara_nis = " . $this->db->escape($username) . " 
                            OR LOWER(TRIM(r.jabatan_id)) IN ('ketua', 'ketua ekskul', 'wakil ketua', 'sekretaris', 'bendahara', 'pengurus'))", NULL, FALSE);
            $all_ekskul = $this->db->get()->result();

            if (empty($all_ekskul)) {
                $this->session->set_flashdata('error', 'Fitur absensi latihan hanya dapat diakses oleh Pembina atau Ketua/Pengurus Ekskul.');
                redirect('ekskul/pendaftaran');
                return;
            }
        } elseif ($is_guru) {
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            $guru_id = $guru ? $guru->guru_id : null;
            $all_ekskul = $this->Ekskul_model->get_all_ekskul($guru_id)->result();
        } else {
            // Administrator
            $all_ekskul = $this->Ekskul_model->get_all_ekskul()->result();
        }

        // Jika ekskul_id tidak dipilih, ambil dari GET atau ekskul pertama
        $ekskul_id_get = $this->input->get('ekskul_id');
        if ($ekskul_id === null && $ekskul_id_get) {
            $ekskul_id = $ekskul_id_get;
        }

        // Validasi kepemilikan ekskul
        $is_allowed = false;
        if ($ekskul_id) {
            foreach ($all_ekskul as $e) {
                if ($e->ekskul_id == $ekskul_id) {
                    $is_allowed = true;
                    break;
                }
            }
        }
        
        if (!$is_allowed && !empty($all_ekskul)) {
            $ekskul_id = $all_ekskul[0]->ekskul_id;
        } else if (empty($all_ekskul)) {
            $ekskul_id = null;
        }

        $data = array(
            'tanggal'    => $tanggal,
            'ekskul_id'  => $ekskul_id,
            'all_ekskul' => $all_ekskul,
            'sesi_aktif' => $ekskul_id ? $this->Ekskul_model->get_sesi_aktif_ekskul($ekskul_id) : null,
        );

        if ($ekskul_id) {
            $data['ekskul']     = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
            $data['absen']      = $this->Ekskul_model->get_absen_ekskul($ekskul_id, $tanggal)->result();
            $data['statistik']  = $this->Ekskul_model->get_statistik_absen_ekskul($ekskul_id, $tanggal);
            $data['belum_absen']= $this->Ekskul_model->get_siswa_belum_absen($ekskul_id, $tanggal);
        }

        $this->load->view('head', $data);
        $this->load->view('ekskul_monitoring_absen', $data);
        $this->load->view('footer', $data);
    }

    /**
     * API untuk get data absensi realtime (AJAX)
     */
    public function get_absen_realtime() {
        $ekskul_id = $this->input->get('ekskul_id');
        $tanggal   = $this->input->get('tanggal') ?: date('Y-m-d');

        if (!$ekskul_id || !$this->is_pembina_or_ketua($ekskul_id)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Ekskul ID diperlukan atau akses ditolak'
            )));
            return;
        }

        $absen      = $this->Ekskul_model->get_absen_ekskul($ekskul_id, $tanggal)->result();
        $statistik  = $this->Ekskul_model->get_statistik_absen_ekskul($ekskul_id, $tanggal);
        $belum_absen= $this->Ekskul_model->get_siswa_belum_absen($ekskul_id, $tanggal);

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success'      => true,
            'absen'        => $absen,
            'statistik'    => $statistik,
            'belum_absen'  => $belum_absen,
            'timestamp'    => date('H:i:s')
        )));
    }

    // ================================================================
    // SISTEM ABSENSI QR CODE
    // ================================================================

    /**
     * Buka sesi absensi QR (admin/guru/ketua ekskul)
     */
    public function buka_sesi() {
        $ekskul_id = $this->input->post('ekskul_id');
        $durasi    = (int) $this->input->post('durasi') ?: 30;

        if (!$ekskul_id) {
            $this->session->set_flashdata('error', 'Pilih ekskul terlebih dahulu!');
            redirect('ekskul/monitoring_absen');
            return;
        }

        if (!$this->is_pembina_or_ketua($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('ekskul');
            return;
        }

        // Tutup sesi lama jika masih aktif
        $sesi_lama = $this->Ekskul_model->get_sesi_aktif_ekskul($ekskul_id);
        if ($sesi_lama) {
            $this->Ekskul_model->tutup_sesi($sesi_lama->sesi_id);
        }

        // Generate token aman: raw token dikirim ke QR, hash disimpan di DB
        $raw_token  = bin2hex(random_bytes(32)); // 64 char hex
        $token_hash = hash('sha256', $raw_token);

        $sesi_data = array(
            'ekskul_id'   => $ekskul_id,
            'token'       => $token_hash,
            'dibuka_oleh' => $this->session->userdata('user_id'),
            'waktu_buka'  => date('Y-m-d H:i:s'),
            'waktu_tutup' => date('Y-m-d H:i:s', strtotime("+{$durasi} minutes")),
            'status'      => 'aktif',
        );

        $sesi_id = $this->Ekskul_model->buka_sesi($sesi_data);

        if ($sesi_id) {
            redirect('ekskul/tampil_qr/' . $raw_token);
        } else {
            $this->session->set_flashdata('error', 'Gagal membuka sesi absensi!');
            redirect('ekskul/monitoring_absen/' . $ekskul_id);
        }
    }

    /**
     * Halaman tampil QR Code (untuk guru/admin/ketua ekskul)
     */
    public function tampil_qr($raw_token) {
        $token_hash = hash('sha256', $raw_token);
        $sesi       = $this->Ekskul_model->get_sesi_by_token($token_hash);

        if (!$sesi) {
            $this->session->set_flashdata('error', 'Sesi tidak ditemukan!');
            redirect('ekskul/monitoring_absen');
            return;
        }

        if (!$this->is_pembina_or_ketua($sesi->ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('ekskul');
            return;
        }

        $scan_url = base_url('ekskul/scan/' . $raw_token);
        $ekskul   = $this->Ekskul_model->get_ekskul_by_id($sesi->ekskul_id)->row();

        $data = array(
            'sesi'      => $sesi,
            'scan_url'  => $scan_url,
            'ekskul'    => $ekskul,
            'raw_token' => $raw_token,
            'absen'     => $this->Ekskul_model->get_absen_ekskul($sesi->ekskul_id, date('Y-m-d'))->result(),
            'statistik' => $this->Ekskul_model->get_statistik_absen_ekskul($sesi->ekskul_id, date('Y-m-d')),
        );

        $this->load->view('head', $data);
        $this->load->view('ekskul_qr_sesi', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses scan QR oleh siswa
     */
    public function scan($raw_token = null) {
        // Harus login
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('redirect_url', 'ekskul/scan/' . $raw_token);
            redirect('auth');
            return;
        }

        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->session->set_flashdata('error', 'Fitur ini hanya untuk siswa!');
            redirect('ekskul');
            return;
        }

        $result = array('status' => 'invalid', 'message' => 'QR Code tidak valid.', 'ekskul_nama' => '', 'waktu' => '');

        if (!$raw_token) {
            $data = array('result' => $result);
            $this->load->view('head', $data);
            $this->load->view('ekskul_scan_result', $data);
            $this->load->view('footer', $data);
            return;
        }

        $username   = $this->session->userdata('username');
        $token_hash = hash('sha256', $raw_token);
        $sesi       = $this->Ekskul_model->get_sesi_by_token($token_hash);

        if (!$sesi) {
            $result['status']  = 'invalid';
            $result['message'] = 'QR Code tidak valid atau tidak ditemukan.';

        } elseif ($sesi->status != 'aktif' || strtotime($sesi->waktu_tutup) < time()) {
            $result['status']      = 'expired';
            $result['message']     = 'Sesi absensi sudah berakhir atau ditutup oleh guru.';
            $result['ekskul_nama'] = $sesi->ekskul_nama;

        } elseif (!$this->Ekskul_model->is_siswa_terdaftar($username, $sesi->ekskul_id)) {
            $result['status']      = 'not_member';
            $result['message']     = 'Anda tidak terdaftar sebagai anggota ekskul ini.';
            $result['ekskul_nama'] = $sesi->ekskul_nama;

        } elseif ($this->Ekskul_model->cek_absen_ekskul($username, $sesi->ekskul_id)) {
            $result['status']      = 'already';
            $result['message']     = 'Anda sudah melakukan absensi ekskul ini hari ini!';
            $result['ekskul_nama'] = $sesi->ekskul_nama;

        } else {
            // Simpan absensi
            $absen_data = array(
                'nim'        => $username,
                'ekskul_id'  => $sesi->ekskul_id,
                'sesi_id'    => $sesi->sesi_id,
                'tanggal'    => date('Y-m-d'),
                'waktu_absen'=> date('H:i:s'),
                'status'     => 'hadir',
                'metode'     => 'qr_scan',
                'ip_address' => $this->input->ip_address(),
            );

            if ($this->Ekskul_model->input_absen_ekskul($absen_data)) {
                $result['status']      = 'success';
                $result['message']     = 'Absensi berhasil dicatat!';
                $result['ekskul_nama'] = $sesi->ekskul_nama;
                $result['waktu']       = date('H:i:s');
            } else {
                $result['status']  = 'error';
                $result['message'] = 'Gagal menyimpan absensi. Silakan coba lagi.';
            }
        }

        $data = array('result' => $result);
        $this->load->view('head', $data);
        $this->load->view('ekskul_scan_result', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Tutup sesi absensi (admin/guru/ketua ekskul)
     */
    public function tutup_sesi($sesi_id) {
        $sesi = $this->Ekskul_model->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            $this->session->set_flashdata('error', 'Sesi tidak ditemukan!');
            redirect('ekskul/monitoring_absen');
            return;
        }

        if (!$this->is_pembina_or_ketua($sesi->ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('ekskul');
            return;
        }

        $this->Ekskul_model->tutup_sesi($sesi_id);
        $this->session->set_flashdata('success', 'Sesi absensi berhasil ditutup!');
        redirect('ekskul/monitoring_absen/' . $sesi->ekskul_id);
    }

    /**
     * API: status sesi + daftar absen realtime (AJAX polling dari tampil_qr)
     */
    public function get_status_sesi() {
        $sesi_id = $this->input->get('sesi_id');
        $sesi    = $this->Ekskul_model->get_sesi_by_id($sesi_id);

        if (!$sesi || !$this->is_pembina_or_ketua($sesi->ekskul_id)) {
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false)));
            return;
        }

        $tanggal   = date('Y-m-d');
        $absen     = $this->Ekskul_model->get_absen_ekskul($sesi->ekskul_id, $tanggal)->result();
        $statistik = $this->Ekskul_model->get_statistik_absen_ekskul($sesi->ekskul_id, $tanggal);
        $masih_aktif = ($sesi->status == 'aktif' && strtotime($sesi->waktu_tutup) > time());

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success'      => true,
            'sesi_status'  => $sesi->status,
            'aktif'        => $masih_aktif,
            'waktu_tutup'  => $sesi->waktu_tutup,
            'sisa_detik'   => max(0, strtotime($sesi->waktu_tutup) - time()),
            'absen'        => $absen,
            'statistik'    => $statistik,
            'timestamp'    => date('H:i:s'),
        )));
    }

    /**
     * Tambah ekskul baru (admin only)
     */
    public function tambah() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini!');
            redirect('ekskul');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ekskul_nama', 'Nama Ekskul', 'required|trim');
        $this->form_validation->set_rules('pembina_1', 'Pembina Utama', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->model('Guru_model');
            $data = array(
                'guru_list' => $this->Guru_model->guru_list()->result(),
                'pelatih_list' => $this->db->get('tbl_pelatih')->result(),
            );
            $this->load->view('head', $data);
            $this->load->view('ekskul_tambah', $data);
            $this->load->view('footer', $data);
        } else {
            $data = array(
                'ekskul_nama' => $this->input->post('ekskul_nama'),
                'pembina_1' => (int) $this->input->post('pembina_1'),
                'pembina_2' => (int) $this->input->post('pembina_2') ?: 0,
                'pelatih' => (int) $this->input->post('pelatih') ?: 0,
                'ekskul_jadwal' => $this->input->post('ekskul_jadwal'),
                'ekskul_deskripsi' => $this->input->post('ekskul_deskripsi'),
                'deskripsi' => $this->input->post('deskripsi'),
                'ekskul_status' => $this->input->post('ekskul_status') === '0' ? '0' : '1',
            );

            if ($this->Ekskul_model->insert_ekskul($data)) {
                log_activity('TAMBAH_EKSKUL', 'Menambahkan ekstrakurikuler baru: ' . $data['ekskul_nama']);
                $this->session->set_flashdata('success', 'Ekstrakurikuler berhasil ditambahkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan ekstrakurikuler!');
            }
            redirect('ekskul');
        }
    }

    /**
     * Edit ekskul (admin only)
     */
    public function edit($ekskul_id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini!');
            redirect('ekskul');
            return;
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if (!$ekskul) {
            $this->session->set_flashdata('error', 'Data ekstrakurikuler tidak ditemukan!');
            redirect('ekskul');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ekskul_nama', 'Nama Ekskul', 'required|trim');
        $this->form_validation->set_rules('pembina_1', 'Pembina Utama', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->model('Guru_model');
            $data = array(
                'ekskul' => $ekskul,
                'guru_list' => $this->Guru_model->guru_list()->result(),
                'pelatih_list' => $this->db->get('tbl_pelatih')->result(),
            );
            $this->load->view('head', $data);
            $this->load->view('ekskul_edit', $data);
            $this->load->view('footer', $data);
        } else {
            $data = array(
                'ekskul_nama' => $this->input->post('ekskul_nama'),
                'pembina_1' => (int) $this->input->post('pembina_1'),
                'pembina_2' => (int) $this->input->post('pembina_2') ?: 0,
                'pelatih' => (int) $this->input->post('pelatih') ?: 0,
                'ekskul_jadwal' => $this->input->post('ekskul_jadwal'),
                'ekskul_deskripsi' => $this->input->post('ekskul_deskripsi'),
                'deskripsi' => $this->input->post('deskripsi'),
                'ekskul_status' => $this->input->post('ekskul_status') === '0' ? '0' : '1',
            );

            if ($this->Ekskul_model->update_ekskul($ekskul_id, $data)) {
                $status_label = ($data['ekskul_status'] === '1') ? 'Aktif' : 'Non-Aktif';
                log_activity('UPDATE_EKSKUL', 'Memperbarui data ekstrakurikuler: ' . $data['ekskul_nama'] . ' (Status: ' . $status_label . ')');
                $this->session->set_flashdata('success', 'Ekstrakurikuler berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui ekstrakurikuler!');
            }
            redirect('ekskul');
        }
    }

    /**
     * Hapus ekskul (admin only)
     */
    public function hapus($ekskul_id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke tindakan ini!');
            redirect('ekskul');
            return;
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if (!$ekskul) {
            $this->session->set_flashdata('error', 'Data ekstrakurikuler tidak ditemukan!');
            redirect('ekskul');
            return;
        }

        if ($this->Ekskul_model->delete_ekskul($ekskul_id)) {
            log_activity('HAPUS_EKSKUL', 'Menghapus data ekstrakurikuler: ' . $ekskul->ekskul_nama);
            $this->session->set_flashdata('success', 'Ekstrakurikuler berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus ekstrakurikuler!');
        }
        redirect('ekskul');
    }

    /**
     * Tambah Prestasi Ekskul (Admin, Guru/Pembina & Ketua Ekskul)
     */
    public function tambah_prestasi($ekskul_id) {
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('prestasi_nama', 'Nama Prestasi', 'required|trim');
        $this->form_validation->set_rules('tahun', 'Tahun', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('tingkat', 'Tingkat', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $data = array(
                'ekskul_id' => $ekskul_id,
                'prestasi_nama' => $this->input->post('prestasi_nama'),
                'tahun' => $this->input->post('tahun'),
                'tingkat' => $this->input->post('tingkat'),
                'deskripsi' => $this->input->post('deskripsi')
            );

            if ($this->Ekskul_model->insert_prestasi($data)) {
                $this->session->set_flashdata('success', 'Prestasi ekskul berhasil ditambahkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan prestasi ekskul!');
            }
        }
        redirect('ekskul/detail/' . $ekskul_id);
    }

    /**
     * Hapus Prestasi Ekskul (Admin, Guru/Pembina & Ketua Ekskul)
     */
    public function hapus_prestasi($prestasi_id) {
        $prestasi = $this->Ekskul_model->get_prestasi_by_id($prestasi_id)->row();
        if (!$prestasi) {
            $this->session->set_flashdata('error', 'Prestasi tidak ditemukan!');
            redirect('ekskul');
            return;
        }

        $ekskul_id = $prestasi->ekskul_id;
        if (!$this->can_edit_ekskul($ekskul_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak atau pengisian data ekskul sedang dikunci oleh Administrator.');
            redirect('ekskul/detail/' . $ekskul_id);
            return;
        }

        if ($this->Ekskul_model->delete_prestasi($prestasi_id)) {
            $this->session->set_flashdata('success', 'Prestasi ekskul berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus prestasi ekskul!');
        }
        redirect('ekskul/detail/' . $ekskul_id);
    }
}

