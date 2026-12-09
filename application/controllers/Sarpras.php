<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sarpras extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Pulihkan sesi lama yang masih memiliki username tetapi belum menyimpan user_id.
        // Ini mencegah siklus Sarpras -> Auth -> Home -> Sarpras pada sesi legacy.
        $user_id = (int) $this->session->userdata('user_id');
        if ($user_id <= 0) {
            $username = trim((string) $this->session->userdata('username'));
            if ($username !== '') {
                $this->load->model('User_model');
                $session_user = $this->User_model->get_user_by_username($username);
                if ($session_user && !empty($session_user->id)) {
                    $user_id = (int) $session_user->id;
                    $this->session->set_userdata('user_id', $user_id);
                }
            }
        }

        if ($user_id <= 0) {
            redirect('auth');
            return;
        }
        $this->load->model('Sarpras_model');
    }

    public function index() {
        if (!$this->_live_sarpras_tables_ready()) {
            show_error('Data ruangan Sarpras belum tersedia.', 500);
            return;
        }
        $search = trim((string) $this->input->get('q', true));
        $this->db->select('r.id, r.kode_ruangan, r.nama_ruangan, r.jenis_ruangan, r.kapasitas, r.luas_ruangan, r.status, COUNT(a.id) AS jumlah_aset', false)
            ->from('sarpras_ruangan r')
            ->join('sarpras_aset a', "a.ruangan_id = r.id AND a.status_aset != 'DIHAPUSKAN'", 'left')
            ->where('r.status', 'AKTIF');
        if ($search !== '') {
            $this->db->group_start()->like('r.nama_ruangan', $search)->or_like('r.kode_ruangan', $search)->or_like('r.jenis_ruangan', $search)->group_end();
        }
        $data['rooms'] = $this->db->group_by('r.id')->order_by('r.nama_ruangan', 'ASC')->get()->result_array();
        $data['search'] = $search;
        $data['can_manage'] = $this->_can_manage_live_assets(false);
        $data['title'] = 'Data Ruangan Sarpras';
        $data['subtitle'] = 'Daftar ruangan yang digunakan Live 3D';

        $this->load->view('head', $data);
        $this->load->view('sarpras/rooms_live', $data);
        $this->load->view('footer', $data);
    }

    /** Legacy Sarpras screen retained for the existing master-data forms. */
    public function manage() {
        $data['sarpras'] = $this->Sarpras_model->get_all_sarpras()->result();
        // Ambil data sarana dari tabel tbl_sarana jika tabel tersebut ada
        if ($this->db->table_exists('tbl_sarana')) {
            $data['sarana_list'] = $this->db->get('tbl_sarana')->result();
        } else {
            $data['sarana_list'] = [];
        }

        // Hitung statistik untuk dashboard
        $data['total_ruangan'] = count($data['sarpras']);
        $data['total_barang'] = 0;
        $data['barang_baik'] = 0;
        $data['barang_rusak_ringan'] = 0;
        $data['barang_rusak_berat'] = 0;

        foreach ($data['sarana_list'] as $s) {
            $data['total_barang'] += $s->jumlah;
            if ($s->kondisi === 'Baik') {
                $data['barang_baik'] += $s->jumlah;
            } elseif ($s->kondisi === 'Rusak Ringan') {
                $data['barang_rusak_ringan'] += $s->jumlah;
            } elseif ($s->kondisi === 'Rusak Berat') {
                $data['barang_rusak_berat'] += $s->jumlah;
            }
        }
        
        $this->load->view('head', $data);
        $this->load->view('sarpras', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Keep the old module URL working for existing bookmarks and shortcuts.
     */
    public function module() {
        redirect('sarpras/dashboard');
    }

    /** Read and manage the same room and asset records used by Live 3D. */
    public function manage_live() {
        if (!$this->_can_manage_live_assets(true)) {
            $this->session->set_flashdata('error', 'Akun Anda tidak memiliki akses untuk melihat inventaris Sarpras.');
            redirect('live?mode=sarana');
            return;
        }
        if (!$this->_live_sarpras_tables_ready()) {
            show_error('Tabel inventaris Live belum tersedia.', 500);
            return;
        }

        $q = trim((string) $this->input->get('q', true));
        $room_id = (int) $this->input->get('ruangan_id');
        $condition = trim((string) $this->input->get('kondisi', true));

        $this->db->select('a.*, b.nama_barang, b.merk, b.tipe, b.satuan, k.nama_kategori, r.nama_ruangan')
            ->from('sarpras_aset a')
            ->join('sarpras_barang b', 'b.id = a.barang_id', 'inner')
            ->join('sarpras_kategori_barang k', 'k.id = b.kategori_id', 'left')
            ->join('sarpras_ruangan r', 'r.id = a.ruangan_id', 'left')
            ->where('a.status_aset !=', 'DIHAPUSKAN');
        if ($q !== '') {
            $this->db->group_start()
                ->like('a.kode_aset', $q)
                ->or_like('a.nomor_inventaris', $q)
                ->or_like('a.nomor_seri', $q)
                ->or_like('b.nama_barang', $q)
                ->or_like('r.nama_ruangan', $q)
                ->group_end();
        }
        if ($room_id > 0) $this->db->where('a.ruangan_id', $room_id);
        if (in_array($condition, ['SANGAT_BAIK', 'BAIK', 'PERLU_PERAWATAN', 'RUSAK_RINGAN', 'RUSAK_BERAT', 'TIDAK_DIGUNAKAN'], true)) {
            $this->db->where('a.kondisi', $condition);
        }
        $data['assets'] = $this->db->order_by('r.nama_ruangan', 'ASC')->order_by('b.nama_barang', 'ASC')->order_by('a.id', 'DESC')->get()->result_array();
        $quantity_rows = $this->db->select('barang_id, ruangan_id, kondisi, status_aset, COUNT(*) AS jumlah', false)
            ->from('sarpras_aset')->where('status_aset !=', 'DIHAPUSKAN')
            ->group_by(['barang_id', 'ruangan_id', 'kondisi', 'status_aset'])->get()->result_array();
        $quantity_map = [];
        foreach ($quantity_rows as $quantity_row) {
            $key = implode('|', [(int)$quantity_row['barang_id'], (int)$quantity_row['ruangan_id'], $quantity_row['kondisi'], $quantity_row['status_aset']]);
            $quantity_map[$key] = (int) $quantity_row['jumlah'];
        }
        $grouped_assets = [];
        foreach ($data['assets'] as $asset_row) {
            $key = implode('|', [(int)$asset_row['barang_id'], (int)$asset_row['ruangan_id'], $asset_row['kondisi'], $asset_row['status_aset']]);
            $asset_row['jumlah'] = $quantity_map[$key] ?? 1;
            if (!isset($grouped_assets[$key])) {
                $asset_row['kode_aset_list'] = [];
                $grouped_assets[$key] = $asset_row;
            }
            $grouped_assets[$key]['kode_aset_list'][] = $asset_row['kode_aset'];
        }
        $data['assets'] = array_values($grouped_assets);
        $data['rooms'] = $this->db->where('status', 'AKTIF')->order_by('nama_ruangan', 'ASC')->get('sarpras_ruangan')->result_array();
        $data['selected_room'] = null;
        if ($room_id > 0) {
            foreach ($data['rooms'] as $room) {
                if ((int) $room['id'] === $room_id) {
                    $data['selected_room'] = $room;
                    break;
                }
            }
            if ($data['selected_room'] === null) $room_id = 0;
        }
        $data['items'] = $this->db->where('status', 'AKTIF')->order_by('nama_barang', 'ASC')->get('sarpras_barang')->result_array();
        $data['categories'] = $this->db->where('status', 'AKTIF')->order_by('nama_kategori', 'ASC')->get('sarpras_kategori_barang')->result_array();
        $data['filters'] = ['q' => $q, 'ruangan_id' => $room_id, 'kondisi' => $condition];
        $data['can_edit'] = $this->_can_manage_live_assets(false);
        $data['title'] = 'Kelola Inventaris Sarpras';
        $data['subtitle'] = 'Data yang sama dengan Live 3D';

        $this->load->view('head', $data);
        $this->load->view('sarpras/manage_live', $data);
        $this->load->view('footer', $data);
    }

    public function save_live_asset() {
        if (!$this->_can_manage_live_assets(false) || !$this->_live_sarpras_tables_ready()) {
            show_error('Akses ditolak atau tabel inventaris tidak tersedia.', 403);
            return;
        }
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $id = (int) $this->input->post('id');
        $room_id = (int) $this->input->post('ruangan_id');
        $barang_id = (int) $this->input->post('barang_id');
        $quantity = (int) $this->input->post('jumlah');
        $condition = strtoupper(trim((string) $this->input->post('kondisi', true)));
        $status = strtoupper(trim((string) $this->input->post('status_aset', true)));
        $valid_conditions = ['SANGAT_BAIK', 'BAIK', 'PERLU_PERAWATAN', 'RUSAK_RINGAN', 'RUSAK_BERAT', 'TIDAK_DIGUNAKAN'];
        $valid_statuses = ['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG'];
        if ($room_id < 1 || $barang_id < 1 || $quantity < 1 || $quantity > 1000 || !in_array($condition, $valid_conditions, true) || !in_array($status, $valid_statuses, true)) {
            $this->session->set_flashdata('error', 'Barang, ruangan, jumlah (1–1000), kondisi, dan status harus diisi dengan benar.');
            redirect('sarpras/manage_live?ruangan_id=' . $room_id);
            return;
        }

        $asset_code = trim((string) $this->input->post('kode_aset', true));
        if ($asset_code === '') $asset_code = $this->_generate_live_asset_code();
        $this->db->from('sarpras_aset')->where('kode_aset', $asset_code);
        if ($id > 0) $this->db->where('id !=', $id);
        if ($this->db->count_all_results() > 0) {
            $this->session->set_flashdata('error', 'Kode aset sudah digunakan. Masukkan kode lain.');
            redirect('sarpras/manage_live?ruangan_id=' . $room_id);
            return;
        }
        $year = trim((string) $this->input->post('tahun_perolehan', true));
        $user_id = (int) $this->session->userdata('user_id');
        $current_asset = $id > 0 ? $this->db->get_where('sarpras_aset', ['id' => $id])->row_array() : null;
        $uploaded_photo = null;
        if (!empty($_FILES['foto']['name'])) {
            $upload_dir = FCPATH . 'assets/uploads/sarpras_aset/';
            if (!is_dir($upload_dir)) @mkdir($upload_dir, 0755, true);
            $upload_config = [
                'upload_path' => $upload_dir,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size' => 4096,
                'encrypt_name' => true,
                'file_ext_tolower' => true,
            ];
            $this->load->library('upload');
            $this->upload->initialize($upload_config, true);
            if (!$this->upload->do_upload('foto')) {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', '')));
                redirect('sarpras/manage_live?ruangan_id=' . $room_id);
                return;
            }
            $uploaded_photo = $this->upload->data('file_name');
        }
        $asset_data = [
            'barang_id' => $barang_id,
            'ruangan_id' => $room_id,
            'kode_aset' => $asset_code,
            'nomor_inventaris' => trim((string) $this->input->post('nomor_inventaris', true)) ?: null,
            'nomor_seri' => trim((string) $this->input->post('nomor_seri', true)) ?: null,
            'tahun_perolehan' => preg_match('/^\d{4}$/', $year) ? (int) $year : null,
            'sumber_dana' => trim((string) $this->input->post('sumber_dana', true)) ?: null,
            'kondisi' => $condition,
            'status_aset' => $status,
            'foto' => $uploaded_photo ?: ($current_asset['foto'] ?? null),
            'keterangan' => trim((string) $this->input->post('keterangan', true)) ?: null,
            'updated_by' => $user_id ?: null,
        ];

        $this->db->trans_begin();
        if ($id > 0) {
            $saved = $this->db->where('id', $id)->where('status_aset !=', 'DIHAPUSKAN')->update('sarpras_aset', $asset_data);
            $group = $this->db->where('barang_id', $barang_id)->where('ruangan_id', $room_id)
                ->where('kondisi', $condition)->where('status_aset', $status)
                ->where('status_aset !=', 'DIHAPUSKAN')->order_by('id', 'DESC')->get('sarpras_aset')->result_array();
            $current_quantity = count($group);
            if ($quantity > $current_quantity) {
                for ($i = $current_quantity; $i < $quantity; $i++) {
                    $extra = $asset_data;
                    $extra['kode_aset'] = $this->_generate_live_asset_code();
                    $extra['nomor_inventaris'] = null;
                    $extra['nomor_seri'] = null;
                    $extra['created_by'] = $user_id ?: null;
                    if (!$this->db->insert('sarpras_aset', $extra)) { $saved = false; break; }
                }
            } elseif ($quantity < $current_quantity) {
                $to_archive = $current_quantity - $quantity;
                foreach ($group as $row) {
                    if ((int)$row['id'] === $id) continue;
                    $this->db->where('id', (int)$row['id'])->update('sarpras_aset', ['status_aset' => 'DIHAPUSKAN', 'updated_by' => $user_id ?: null]);
                    if ($this->db->affected_rows() > 0) $to_archive--;
                    if ($to_archive <= 0) break;
                }
                if ($to_archive > 0) $saved = false;
            }
            $message = 'Data aset dan jumlah unit berhasil diperbarui.';
        } else {
            $saved = true;
            for ($i = 0; $i < $quantity; $i++) {
                $new_asset = $asset_data;
                $new_asset['kode_aset'] = $i === 0 ? $asset_code : $this->_generate_live_asset_code();
                if ($i > 0) {
                    $new_asset['nomor_inventaris'] = null;
                    $new_asset['nomor_seri'] = null;
                }
                $new_asset['created_by'] = $user_id ?: null;
                if (!$this->db->insert('sarpras_aset', $new_asset)) { $saved = false; break; }
            }
            $message = $quantity === 1 ? 'Aset berhasil ditambahkan dan langsung tampil di Live.' : $quantity . ' unit aset berhasil ditambahkan ke Live.';
        }
        if ($saved && $this->db->trans_status()) $this->db->trans_commit();
        else {
            $this->db->trans_rollback();
            $saved = false;
            if ($uploaded_photo && is_file(FCPATH . 'assets/uploads/sarpras_aset/' . $uploaded_photo)) @unlink(FCPATH . 'assets/uploads/sarpras_aset/' . $uploaded_photo);
        }
        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? $message : 'Perubahan aset gagal disimpan.');
        redirect('sarpras/manage_live?ruangan_id=' . $room_id);
    }

    public function save_live_item() {
        if (!$this->_can_manage_live_assets(false) || !$this->_live_sarpras_tables_ready()) {
            show_error('Akses ditolak atau tabel inventaris tidak tersedia.', 403);
            return;
        }
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $name = trim((string) $this->input->post('nama_barang', true));
        $code = trim((string) $this->input->post('kode_barang', true));
        $category_id = (int) $this->input->post('kategori_id');
        if ($name === '' || $code === '' || $category_id < 1) {
            $this->session->set_flashdata('error', 'Nama, kode, dan kategori barang wajib diisi.');
            redirect('sarpras/manage_live');
            return;
        }
        if ($this->db->where('kode_barang', $code)->count_all_results('sarpras_barang') > 0) {
            $this->session->set_flashdata('error', 'Kode barang sudah digunakan. Masukkan kode lain.');
            redirect('sarpras/manage_live');
            return;
        }
        $user_id = (int) $this->session->userdata('user_id');
        $saved = $this->db->insert('sarpras_barang', [
            'kategori_id' => $category_id,
            'kode_barang' => $code,
            'nama_barang' => $name,
            'merk' => trim((string) $this->input->post('merk', true)) ?: null,
            'tipe' => trim((string) $this->input->post('tipe', true)) ?: null,
            'satuan' => trim((string) $this->input->post('satuan', true)) ?: 'Unit',
            'status' => 'AKTIF',
            'created_by' => $user_id ?: null,
            'updated_by' => $user_id ?: null,
        ]);
        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? 'Master barang ditambahkan. Sekarang barang dapat dipilih saat mengisi aset.' : 'Master barang gagal ditambahkan. Pastikan kode barang belum digunakan.');
        redirect('sarpras/manage_live');
    }

    public function archive_live_asset($id) {
        if (!$this->_can_manage_live_assets(false) || !$this->_live_sarpras_tables_ready()) {
            show_error('Akses ditolak atau tabel inventaris tidak tersedia.', 403);
            return;
        }
        if ($this->input->method() !== 'post') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }
        $room_id = (int) $this->input->post('ruangan_id');
        $this->db->where('id', (int) $id)->update('sarpras_aset', [
            'status_aset' => 'DIHAPUSKAN',
            'updated_by' => (int) $this->session->userdata('user_id') ?: null,
        ]);
        $this->session->set_flashdata($this->db->affected_rows() > 0 ? 'success' : 'error', $this->db->affected_rows() > 0 ? 'Aset diarsipkan dan tidak lagi muncul di Live.' : 'Aset tidak ditemukan atau gagal diarsipkan.');
        redirect('sarpras/manage_live?ruangan_id=' . $room_id);
    }

    private function _can_manage_live_assets($allow_viewer) {
        $allowed_roles = ['administrator', 'admin', 'superadmin', 'admin_sarpras', 'petugas_sarpras'];
        if ($allow_viewer) $allowed_roles[] = 'viewer_sarpras';
        $role = strtolower((string) ($this->session->userdata('current_role') ?: $this->session->userdata('level')));
        $level = strtolower((string) $this->session->userdata('level'));
        return in_array($role, $allowed_roles, true) || in_array($level, ['administrator', 'admin', 'superadmin'], true);
    }

    private function _live_sarpras_tables_ready() {
        foreach (['sarpras_ruangan', 'sarpras_barang', 'sarpras_kategori_barang', 'sarpras_aset'] as $table) {
            if (!$this->db->table_exists($table)) return false;
        }
        return true;
    }

    private function _generate_live_asset_code() {
        return 'AST-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    public function aksi_tambah() {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('sarpras/manage');
            return;
        }

        if ($this->input->method() === 'post') {
            $data = [
                'nama_sarpras' => $this->input->post('nama_sarpras'),
                'kategori' => $this->input->post('kategori'),
                'kondisi' => $this->input->post('kondisi'),
                'keterangan' => $this->input->post('keterangan'),
                'daftar_sarana' => $this->input->post('daftar_sarana'),
                'latitude' => $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude')
            ];

            // Handle upload foto if needed, for simplicity set null or handle it
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './assets/foto_sarpras/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;
                $config['file_name'] = time() . '_' . $_FILES['foto']['name'];

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $uploadData = $this->upload->data();
                    $data['foto'] = $uploadData['file_name'];
                }
            }

            if ($this->Sarpras_model->insert_sarpras($data)) {
                $this->session->set_flashdata('success', 'Data Sarana Prasarana berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data Sarana Prasarana.');
            }
        }
        redirect('sarpras/manage');
    }

    public function update() {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('sarpras/manage');
            return;
        }

        if ($this->input->method() === 'post') {
            $id = $this->input->post('id');
            $data = [
                'nama_sarpras' => $this->input->post('nama_sarpras'),
                'kategori' => $this->input->post('kategori'),
                'kondisi' => $this->input->post('kondisi'),
                'keterangan' => $this->input->post('keterangan'),
                'daftar_sarana' => $this->input->post('daftar_sarana'),
                'latitude' => $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude')
            ];

            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './assets/foto_sarpras/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;
                $config['file_name'] = time() . '_' . $_FILES['foto']['name'];

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $uploadData = $this->upload->data();
                    $data['foto'] = $uploadData['file_name'];

                    // Delete old photo
                    $sarpras = $this->Sarpras_model->get_sarpras_by_id($id);
                    if ($sarpras->foto && file_exists('./assets/foto_sarpras/' . $sarpras->foto)) {
                        unlink('./assets/foto_sarpras/' . $sarpras->foto);
                    }
                }
            }

            if ($this->Sarpras_model->update_sarpras($id, $data)) {
                $this->session->set_flashdata('success', 'Data Sarana Prasarana berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data Sarana Prasarana.');
            }
        }
        redirect('sarpras/manage');
    }

    public function delete($id) {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('sarpras/manage');
            return;
        }

        $sarpras = $this->Sarpras_model->get_sarpras_by_id($id);
        if ($sarpras->foto && file_exists('./assets/foto_sarpras/' . $sarpras->foto)) {
            unlink('./assets/foto_sarpras/' . $sarpras->foto);
        }

        if ($this->Sarpras_model->delete_sarpras($id)) {
            $this->session->set_flashdata('success', 'Data Sarana Prasarana berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data Sarana Prasarana.');
        }
        redirect('sarpras/manage');
    }
}
