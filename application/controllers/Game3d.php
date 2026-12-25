<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Modul Simulasi Pembelajaran Game 3D (EduQuest 3D) — SASTI v6
 *
 * Fitur:
 * - Dashboard Guru: Buat Misi 3D multi-mapel, atur Pos Target Pembelajaran,
 *   Pratinjau 3D, Rekap Nilai, Penilaian Manual, & Sinkronisasi ke tbl_nilai_mapel.
 * - Portal Siswa: Daftar Misi 3D, Gabung via Kode Misi, Arena Eksplorasi 3D WebGL (Three.js)
 *   yang ringan untuk HP & Laptop, serta penyimpanan progres & skor otomatis.
 *
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Game3d_model $Game3d_model
 * @property Guru_model $Guru_model
 * @property Siswa_model $Siswa_model
 */
class Game3d extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
            return;
        }
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->model('Game3d_model');
        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');
    }

    private function _is_admin()
    {
        $level = strtolower((string)($this->session->userdata('level') ?: ''));
        $role  = strtolower((string)($this->session->userdata('current_role') ?: ''));
        $admin_roles = ['administrator', 'superadmin', 'admin', 'kurikulum', 'wakasek', 'kepsek'];
        return in_array($level, $admin_roles, true) || in_array($role, $admin_roles, true);
    }

    private function _is_teacher_or_admin()
    {
        if ($this->_is_admin()) {
            return true;
        }
        $level = strtolower((string)($this->session->userdata('level') ?: ''));
        $role  = strtolower((string)($this->session->userdata('current_role') ?: ''));
        $teacher_roles = ['guru', 'guru_umum', 'walikelas', 'bk'];
        return in_array($level, $teacher_roles, true) || in_array($role, $teacher_roles, true);
    }

    private function _get_current_guru()
    {
        $nip = (string)$this->session->userdata('username');
        if ($nip !== '') {
            $guru = $this->Guru_model->get_guru_by_nip($nip);
            if ($guru) {
                $guru_id = is_array($guru) ? ($guru['guru_id'] ?? null) : ($guru->guru_id ?? null);
                $guru_nama = is_array($guru) ? ($guru['guru_namalengkap'] ?? $this->session->userdata('nama')) : ($guru->guru_namalengkap ?? $this->session->userdata('nama'));
                return ['guru_id' => $guru_id, 'guru_nama' => $guru_nama];
            }
        }
        return [
            'guru_id'   => $this->session->userdata('user_id'),
            'guru_nama' => $this->session->userdata('nama') ?: 'Guru',
        ];
    }

    private function _get_jadwal_options($guru_id, $is_admin = false)
    {
        if (!$is_admin && !empty($guru_id)) {
            $jadwals = $this->Guru_model->get_jadwal_guru($guru_id);
            if (!empty($jadwals)) {
                return $jadwals;
            }
        }
        $this->db->select('j.id, j.guru_id, j.mapel_id, j.rombel_id, j.hari, j.jam_mulai, m.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('m.nama_mapel', 'ASC');
        $res = $this->db->get()->result();
        if (empty($res)) {
            $this->db->select('j.id, j.guru_id, j.mapel_id, j.rombel_id, j.hari, j.jam_mulai, m.nama_mapel, r.rombel_nama');
            $this->db->from('tbl_jadwal j');
            $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
            $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
            $this->db->order_by('r.rombel_nama', 'ASC');
            $res = $this->db->get()->result();
        }
        return $res;
    }

    private function _get_mapel_options()
    {
        if (!$this->db->table_exists('tbl_mapel')) {
            return [];
        }
        return $this->db->order_by('nama_mapel', 'ASC')->get('tbl_mapel')->result();
    }

    private function _get_rombel_options()
    {
        if (!$this->db->table_exists('tbl_rombel')) {
            return [];
        }
        $this->db->select('r.rombel_id, r.rombel_nama, r.kelas');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $res = $this->db->get()->result();
        if (empty($res)) {
            return $this->db->order_by('rombel_nama', 'ASC')->get('tbl_rombel')->result();
        }
        return $res;
    }

    private function _can_manage_misi($misi)
    {
        if (!$misi) {
            return false;
        }
        if ($this->_is_admin()) {
            return true;
        }
        $guru = $this->_get_current_guru();
        return ((int)$misi['guru_id'] === (int)$guru['guru_id'])
            || ((int)$misi['guru_id'] === (int)$this->session->userdata('user_id'));
    }

    /**
     * Entry point: arahkan otomatis sesuai role.
     */
    public function index()
    {
        if ($this->_is_teacher_or_admin() && strtolower((string)$this->session->userdata('level')) !== 'siswa') {
            redirect('game3d/guru');
            return;
        }
        redirect('game3d/siswa');
    }

    // =========================================================================
    // BAGIAN GURU & ADMIN
    // =========================================================================

    /**
     * Dashboard Kelola Misi Simulasi 3D untuk Guru / Admin.
     */
    public function guru()
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }

        $is_admin = $this->_is_admin();
        $guru = $this->_get_current_guru();
        $misi_list = $this->Game3d_model->get_misi_by_guru($guru['guru_id'], $is_admin);

        // Statistik ringkas
        $total_misi = count($misi_list);
        $misi_aktif = 0;
        $total_peserta = 0;
        $sum_rata = 0;
        $count_rata = 0;
        foreach ($misi_list as $m) {
            if ($m['status'] === 'aktif') $misi_aktif++;
            $total_peserta += (int)$m['total_peserta'];
            if ($m['rata_nilai'] > 0) {
                $sum_rata += (float)$m['rata_nilai'];
                $count_rata++;
            }
        }

        $data = [
            'title'         => 'Simulasi Game 3D Pembelajaran',
            'is_admin'      => $is_admin,
            'guru'          => $guru,
            'misi_list'     => $misi_list,
            'jadwal_list'   => $this->_get_jadwal_options($guru['guru_id'], $is_admin),
            'mapel_list'    => $this->_get_mapel_options(),
            'rombel_list'   => $this->_get_rombel_options(),
            'mode_options'  => $this->Game3d_model->get_mode_options(),
            'tema_options'  => $this->Game3d_model->get_tema_options(),
            'slot_options'  => $this->Game3d_model->get_slot_nilai_options(),
            'stats'         => [
                'total_misi'    => $total_misi,
                'misi_aktif'    => $misi_aktif,
                'total_peserta' => $total_peserta,
                'rata_nilai'    => $count_rata > 0 ? round($sum_rata / $count_rata, 1) : 0,
            ],
        ];

        $this->load->view('head', $data);
        $this->load->view('game3d/guru_dashboard', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Simpan atau perbarui Misi 3D.
     */
    public function simpan_misi()
    {
        if (!$this->_is_teacher_or_admin() || $this->input->method() !== 'post') {
            redirect('game3d/guru');
            return;
        }

        $id = (int)$this->input->post('id');
        if ($id > 0) {
            $existing = $this->Game3d_model->get_misi_by_id($id);
            if (!$this->_can_manage_misi($existing)) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki izin mengubah misi ini.');
                redirect('game3d/guru');
                return;
            }
        }

        $judul = trim((string)$this->input->post('judul', true));
        if ($judul === '') {
            $this->session->set_flashdata('error', 'Judul misi wajib diisi.');
            redirect('game3d/guru');
            return;
        }

        $jadwal_id = (int)$this->input->post('jadwal_id');
        $mapel_id  = (int)$this->input->post('mapel_id');
        $rombel_id = (int)$this->input->post('rombel_id');

        // Jika guru memilih jadwal mengajar, otomatis isi mapel_id & rombel_id
        if ($jadwal_id > 0) {
            $j = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
            if ($j) {
                $mapel_id  = (int)$j->mapel_id;
                $rombel_id = (int)$j->rombel_id;
            }
        }

        $tema_valid = array_keys($this->Game3d_model->get_tema_options());
        $tema = (string)$this->input->post('tema_dunia', true);
        if (!in_array($tema, $tema_valid, true)) {
            $tema = 'kampus';
        }

        $mode_valid = array_keys($this->Game3d_model->get_mode_options());
        $mode_game = (string)$this->input->post('mode_game', true);
        if (!in_array($mode_game, $mode_valid, true)) {
            $mode_game = 'diorama';
        }

        $slot_valid = array_keys($this->Game3d_model->get_slot_nilai_options());
        $slot = (string)$this->input->post('target_slot_nilai', true);
        if (!in_array($slot, $slot_valid, true)) {
            $slot = 'tugas1';
        }

        $status = (string)$this->input->post('status', true);
        if (!in_array($status, ['draft', 'aktif', 'selesai'], true)) {
            $status = 'aktif';
        }

        $guru = $this->_get_current_guru();
        $payload = [
            'judul'             => $judul,
            'deskripsi'         => trim((string)$this->input->post('deskripsi', true)),
            'tema_dunia'        => $tema,
            'mode_game'         => $mode_game,
            'jadwal_id'         => $jadwal_id > 0 ? $jadwal_id : null,
            'mapel_id'          => $mapel_id > 0 ? $mapel_id : null,
            'rombel_id'         => $rombel_id > 0 ? $rombel_id : null,
            'kkm'               => max(0, min(100, (int)$this->input->post('kkm') ?: 75)),
            'target_slot_nilai' => $slot,
            'waktu_menit'       => max(0, min(180, (int)$this->input->post('waktu_menit'))),
            'max_percobaan'     => max(1, min(20, (int)$this->input->post('max_percobaan') ?: 3)),
            'urutan_ketat'      => $this->input->post('urutan_ketat') ? 1 : 0,
            'status'            => $status,
        ];

        if ($id <= 0) {
            $payload['guru_id']   = $guru['guru_id'] ? (int)$guru['guru_id'] : null;
            $payload['guru_nama'] = $guru['guru_nama'];
        }

        $saved_id = $this->Game3d_model->save_misi($payload, $id > 0 ? $id : null);
        $this->session->set_flashdata('success', $id > 0 ? 'Misi 3D berhasil diperbarui.' : 'Misi 3D berhasil dibuat! Silakan tambahkan Pos Target Pembelajaran.');

        if ($id <= 0) {
            redirect('game3d/kelola_pos/' . $saved_id);
            return;
        }
        redirect('game3d/guru');
    }

    /**
     * 1-Klik buat Misi Contoh lengkap dengan 4 Pos Target siap main.
     */
    public function buat_contoh()
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }
        $guru = $this->_get_current_guru();
        $jadwals = $this->_get_jadwal_options($guru['guru_id'], $this->_is_admin());
        $first_jadwal = !empty($jadwals) ? (array)$jadwals[0] : null;
        $mode = (string)$this->input->get('mode', true);
        if (!in_array($mode, ['diorama', 'eksplorasi'], true)) {
            $mode = 'diorama';
        }

        $misi_id = $this->Game3d_model->create_sample_misi($guru['guru_id'], $guru['guru_nama'], $first_jadwal, $mode);
        $this->session->set_flashdata('success', 'Misi Contoh Simulator 3D dengan 4 Pos Target berhasil dibuat! Klik Pratinjau 3D untuk langsung mencoba.');
        redirect('game3d/kelola_pos/' . $misi_id);
    }

    /**
     * Hapus misi 3D.
     */
    public function hapus_misi($id)
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($id);
        if (!$this->_can_manage_misi($misi)) {
            $this->session->set_flashdata('error', 'Tidak memiliki akses untuk menghapus misi ini.');
            redirect('game3d/guru');
            return;
        }
        $this->Game3d_model->delete_misi($id);
        $this->session->set_flashdata('success', 'Misi 3D berhasil dihapus.');
        redirect('game3d/guru');
    }

    /**
     * Halaman Editor Pos Target Pembelajaran + Mini-Peta 2D Dunia 3D.
     */
    public function kelola_pos($misi_id)
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$this->_can_manage_misi($misi)) {
            $this->session->set_flashdata('error', 'Misi tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('game3d/guru');
            return;
        }

        $pos_list = $this->Game3d_model->get_pos_by_misi($misi_id);
        $next_urutan = count($pos_list) + 1;
        $auto_coord = $this->Game3d_model->get_auto_coordinates($misi_id, $next_urutan);

        $total_bobot = 0;
        foreach ($pos_list as $p) {
            $total_bobot += (int)$p['bobot_skor'];
        }

        $data = [
            'title'       => 'Kelola Pos Target: ' . $misi['judul'],
            'misi'        => $misi,
            'pos_list'    => $pos_list,
            'next_urutan' => $next_urutan,
            'auto_coord'  => $auto_coord,
            'total_bobot' => $total_bobot,
            'tema_info'   => $this->Game3d_model->get_tema_options()[$misi['tema_dunia']] ?? null,
        ];

        $this->load->view('head', $data);
        $this->load->view('game3d/guru_pos', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Simpan/Edit Pos Target Pembelajaran.
     */
    public function simpan_pos($misi_id)
    {
        if (!$this->_is_teacher_or_admin() || $this->input->method() !== 'post') {
            redirect('game3d/guru');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$this->_can_manage_misi($misi)) {
            $this->session->set_flashdata('error', 'Tidak memiliki izin mengelola misi ini.');
            redirect('game3d/guru');
            return;
        }

        $pos_id = (int)$this->input->post('pos_id');
        $judul_target = trim((string)$this->input->post('judul_target', true));
        if ($judul_target === '') {
            $this->session->set_flashdata('error', 'Judul pos target wajib diisi.');
            redirect('game3d/kelola_pos/' . $misi_id);
            return;
        }

        $tipe = (string)$this->input->post('tipe_tantangan', true);
        if (!in_array($tipe, ['pilihan_ganda', 'isian_singkat', 'eksplorasi_materi', 'studi_kasus'], true)) {
            $tipe = 'pilihan_ganda';
        }

        $urutan = max(1, (int)$this->input->post('urutan') ?: 1);
        $pos_x_raw = $this->input->post('pos_x');
        $pos_z_raw = $this->input->post('pos_z');

        if ($pos_x_raw === '' || $pos_x_raw === null || $pos_z_raw === '' || $pos_z_raw === null) {
            $coord = $this->Game3d_model->get_auto_coordinates($misi_id, $urutan);
            $pos_x = $coord['x'];
            $pos_z = $coord['z'];
        } else {
            $pos_x = max(-28, min(28, (float)$pos_x_raw));
            $pos_z = max(-28, min(28, (float)$pos_z_raw));
        }

        $ikon = (string)$this->input->post('ikon_objek', true);
        if (!in_array($ikon, ['kristal', 'monumen', 'terminal', 'buku', 'portal'], true)) {
            $ikon = 'kristal';
        }

        $warna = trim((string)$this->input->post('warna_marker', true));
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $warna)) {
            $warna = '#3b82f6';
        }

        $jawaban_benar = trim((string)$this->input->post('jawaban_benar', true));
        if ($tipe === 'pilihan_ganda') {
            $jawaban_benar = strtoupper(trim((string)$this->input->post('jawaban_pg', true)));
            if (!in_array($jawaban_benar, ['A', 'B', 'C', 'D'], true)) {
                $jawaban_benar = 'A';
            }
        }

        $payload = [
            'misi_id'        => (int)$misi_id,
            'urutan'         => $urutan,
            'judul_target'   => $judul_target,
            'kompetensi'     => trim((string)$this->input->post('kompetensi', true)),
            'tipe_tantangan' => $tipe,
            'materi_ringkas' => trim((string)$this->input->post('materi_ringkas')),
            'pertanyaan'     => trim((string)$this->input->post('pertanyaan')),
            'opsi_a'         => trim((string)$this->input->post('opsi_a', true)),
            'opsi_b'         => trim((string)$this->input->post('opsi_b', true)),
            'opsi_c'         => trim((string)$this->input->post('opsi_c', true)),
            'opsi_d'         => trim((string)$this->input->post('opsi_d', true)),
            'jawaban_benar'  => $jawaban_benar,
            'pembahasan'     => trim((string)$this->input->post('pembahasan')),
            'bobot_skor'     => max(1, min(100, (int)$this->input->post('bobot_skor') ?: 25)),
            'pos_x'          => $pos_x,
            'pos_z'          => $pos_z,
            'warna_marker'   => $warna,
            'ikon_objek'     => $ikon,
        ];

        $this->Game3d_model->save_pos($payload, $pos_id > 0 ? $pos_id : null);
        $this->session->set_flashdata('success', $pos_id > 0 ? 'Pos target berhasil diperbarui.' : 'Pos target baru berhasil ditambahkan ke dunia 3D.');
        redirect('game3d/kelola_pos/' . $misi_id);
    }

    /**
     * Hapus 1 Pos Target.
     */
    public function hapus_pos($misi_id, $pos_id)
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$this->_can_manage_misi($misi)) {
            redirect('game3d/guru');
            return;
        }
        $pos = $this->Game3d_model->get_pos_by_id($pos_id);
        if ($pos && (int)$pos['misi_id'] === (int)$misi_id) {
            $this->Game3d_model->delete_pos($pos_id);
            $this->session->set_flashdata('success', 'Pos target berhasil dihapus.');
        }
        redirect('game3d/kelola_pos/' . $misi_id);
    }

    /**
     * Rekap Nilai Siswa, Koreksi Guru, & Sinkronisasi ke tbl_nilai_mapel.
     */
    public function rekap($misi_id)
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$this->_can_manage_misi($misi)) {
            $this->session->set_flashdata('error', 'Misi tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('game3d/guru');
            return;
        }

        $guru = $this->_get_current_guru();
        $rekap = $this->Game3d_model->get_rekap_misi($misi);
        $pos_list = $this->Game3d_model->get_pos_by_misi($misi_id);

        $total_siswa = count($rekap);
        $sudah_selesai = 0;
        $tuntas = 0;
        $sum_nilai = 0;
        $count_nilai = 0;
        foreach ($rekap as $r) {
            if ($r['status'] === 'selesai') $sudah_selesai++;
            if ($r['is_tuntas']) $tuntas++;
            if ($r['nilai_akhir'] !== null && ($r['status'] === 'selesai' || $r['target_selesai'] > 0)) {
                $sum_nilai += (float)$r['nilai_akhir'];
                $count_nilai++;
            }
        }

        $data = [
            'title'        => 'Rekap Nilai 3D: ' . $misi['judul'],
            'misi'         => $misi,
            'pos_list'     => $pos_list,
            'rekap'        => $rekap,
            'jadwal_list'  => $this->_get_jadwal_options($guru['guru_id'], $this->_is_admin()),
            'slot_options' => $this->Game3d_model->get_slot_nilai_options(),
            'summary'      => [
                'total_siswa'   => $total_siswa,
                'sudah_selesai' => $sudah_selesai,
                'tuntas'        => $tuntas,
                'rata_nilai'    => $count_nilai > 0 ? round($sum_nilai / $count_nilai, 1) : 0,
            ],
        ];

        $this->load->view('head', $data);
        $this->load->view('game3d/guru_rekap', $data);
        $this->load->view('footer', $data);
    }

    /**
     * AJAX: Ambil detail jawaban tiap pos dari 1 sesi siswa.
     */
    public function ajax_detail_sesi($sesi_id)
    {
        header('Content-Type: application/json');
        if (!$this->_is_teacher_or_admin()) {
            echo json_encode(['ok' => false, 'message' => 'Akses ditolak']);
            return;
        }
        $detail = $this->Game3d_model->get_detail_sesi_jawaban($sesi_id);
        if (!$detail) {
            echo json_encode(['ok' => false, 'message' => 'Data sesi tidak ditemukan']);
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($detail['sesi']['misi_id']);
        if (!$this->_can_manage_misi($misi)) {
            echo json_encode(['ok' => false, 'message' => 'Akses ditolak']);
            return;
        }
        echo json_encode(['ok' => true, 'data' => $detail]);
    }

    /**
     * AJAX: Simpan koreksi nilai guru dan catatan umpan balik.
     */
    public function ajax_simpan_nilai_guru()
    {
        header('Content-Type: application/json');
        if (!$this->_is_teacher_or_admin() || $this->input->method() !== 'post') {
            echo json_encode(['ok' => false, 'message' => 'Metode tidak valid']);
            return;
        }
        $sesi_id = (int)$this->input->post('sesi_id');
        $nilai_guru = $this->input->post('nilai_guru');
        $catatan = (string)$this->input->post('catatan_guru');

        $sesi = $this->Game3d_model->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            echo json_encode(['ok' => false, 'message' => 'Sesi tidak ditemukan']);
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($sesi['misi_id']);
        if (!$this->_can_manage_misi($misi)) {
            echo json_encode(['ok' => false, 'message' => 'Akses ditolak']);
            return;
        }

        $this->Game3d_model->update_nilai_guru($sesi_id, $nilai_guru, $catatan);
        $updated = $this->Game3d_model->get_sesi_by_id($sesi_id);

        echo json_encode([
            'ok'          => true,
            'message'     => 'Nilai dan catatan guru berhasil disimpan.',
            'nilai_akhir' => (float)$updated['nilai_akhir'],
            'is_tuntas'   => ((float)$updated['nilai_akhir'] >= (int)$misi['kkm']),
        ]);
    }

    /**
     * Sinkronisasi nilai akhir misi 3D ke tabel tbl_nilai_mapel.
     */
    public function sinkron_nilai($misi_id)
    {
        if (!$this->_is_teacher_or_admin() || $this->input->method() !== 'post') {
            redirect('game3d/guru');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$this->_can_manage_misi($misi)) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('game3d/guru');
            return;
        }

        $slot = trim((string)$this->input->post('target_slot_nilai', true));
        $jadwal_id = (int)$this->input->post('jadwal_id');
        $res = $this->Game3d_model->sync_to_nilai_mapel($misi, $slot, $jadwal_id);

        if ($res['ok']) {
            $this->session->set_flashdata('success', $res['message']);
        } else {
            $this->session->set_flashdata('error', $res['message']);
        }
        redirect('game3d/rekap/' . $misi_id);
    }

    /**
     * Export rekap nilai ke CSV (kompatibel Microsoft Excel).
     */
    public function export_csv($misi_id)
    {
        if (!$this->_is_teacher_or_admin()) {
            redirect('game3d/siswa');
            return;
        }
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$this->_can_manage_misi($misi)) {
            redirect('game3d/guru');
            return;
        }

        $rekap = $this->Game3d_model->get_rekap_misi($misi);
        $filename = 'rekap_game3d_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $misi['kode_misi']) . '_' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF"; // UTF-8 BOM untuk Excel

        $out = fopen('php://output', 'w');
        fputcsv($out, ['No', 'NIS/NIM', 'Nama Siswa', 'Kelas', 'Status', 'Target Selesai', 'Total Target', 'Skor Otomatis', 'Nilai Guru', 'Nilai Akhir', 'Ketuntasan (KKM ' . $misi['kkm'] . ')', 'Durasi (Detik)', 'Catatan Guru']);

        $no = 1;
        foreach ($rekap as $r) {
            fputcsv($out, [
                $no++,
                $r['nim'],
                $r['nama'],
                $r['rombel_nama'],
                strtoupper($r['status']),
                $r['target_selesai'],
                $r['total_target'],
                $r['skor_otomatis'] !== null ? $r['skor_otomatis'] : '-',
                $r['nilai_guru'] !== null ? $r['nilai_guru'] : '-',
                $r['nilai_akhir'] !== null ? $r['nilai_akhir'] : '-',
                $r['status'] === 'selesai' ? ($r['is_tuntas'] ? 'TUNTAS' : 'BELUM TUNTAS') : 'BELUM SELESAI',
                $r['durasi_detik'],
                $r['catatan_guru'],
            ]);
        }
        fclose($out);
    }

    // =========================================================================
    // BAGIAN SISWA & ARENA SIMULASI GAME 3D
    // =========================================================================

    /**
     * Daftar Misi Pembelajaran 3D untuk Siswa.
     */
    public function siswa()
    {
        $nim = (string)$this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($nim);
        $rombel_id = is_array($siswa) ? ($siswa['rombel_id'] ?? null) : null;

        $misi_list = $this->Game3d_model->get_misi_for_siswa($nim, $rombel_id);

        $data = [
            'title'        => 'Simulasi Pembelajaran 3D',
            'siswa'        => $siswa,
            'misi_list'    => $misi_list,
            'mode_options' => $this->Game3d_model->get_mode_options(),
            'tema_options' => $this->Game3d_model->get_tema_options(),
        ];

        $this->load->view('head', $data);
        $this->load->view('game3d/siswa_list', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Gabung Misi 3D menggunakan Kode Misi singkat.
     */
    public function gabung_kode()
    {
        $kode = trim((string)$this->input->post('kode_misi', true));
        $misi = $this->Game3d_model->get_misi_by_kode($kode);
        if (!$misi || $misi['status'] !== 'aktif') {
            $this->session->set_flashdata('error', 'Kode misi "' . htmlspecialchars($kode) . '" tidak ditemukan atau sedang tidak aktif.');
            redirect('game3d/siswa');
            return;
        }
        redirect('game3d/main/' . (int)$misi['id']);
    }

    /**
     * Arena Simulasi Game 3D WebGL (Three.js) — Fullscreen Interaktif (HP & Laptop).
     * Mendukung Mode Simulator Diorama 3D Isometrik (play_diorama) & Eksplorasi 3D (play_3d).
     */
    public function main($misi_id)
    {
        $misi = $this->Game3d_model->get_misi_by_id($misi_id);
        if (!$misi) {
            $this->session->set_flashdata('error', 'Misi 3D tidak ditemukan.');
            redirect('game3d');
            return;
        }

        $is_preview = ($this->_is_teacher_or_admin() && strtolower((string)$this->session->userdata('level')) !== 'siswa');
        if (!$is_preview && $misi['status'] !== 'aktif') {
            $this->session->set_flashdata('error', 'Misi ini belum dibuka atau sudah selesai.');
            redirect('game3d/siswa');
            return;
        }

        $pos_list = $this->Game3d_model->get_pos_by_misi($misi_id);
        if (empty($pos_list)) {
            $this->session->set_flashdata('error', 'Misi ini belum memiliki Pos Target Pembelajaran.');
            redirect($is_preview ? 'game3d/kelola_pos/' . $misi_id : 'game3d/siswa');
            return;
        }

        $sesi = null;
        $jawaban_map = [];
        $player_name = (string)($this->session->userdata('nama') ?: 'Peserta');
        $current_nim = (string)$this->session->userdata('username');

        if (!$is_preview) {
            $siswa = $this->Siswa_model->get_siswa_by_user($current_nim);
            $player_name = is_array($siswa) && !empty($siswa['nama']) ? $siswa['nama'] : $player_name;
            $rombel_id   = is_array($siswa) ? ($siswa['rombel_id'] ?? null) : null;
            $rombel_nama = is_array($siswa) ? ($siswa['rombel_nama'] ?? '') : '';

            $force_new = ((int)$this->input->get('ulangi') === 1);
            $res = $this->Game3d_model->get_active_or_create_sesi($misi, $current_nim, $player_name, $rombel_id, $rombel_nama, $force_new);
            if (!$res['ok']) {
                $this->session->set_flashdata('error', $res['message']);
                redirect('game3d/siswa');
                return;
            }
            $sesi = $res['sesi'];
            $jawaban_map = $this->Game3d_model->get_jawaban_by_sesi($sesi['id']);
        }

        // Susun payload pos yang aman untuk frontend (jangan bocorkan kunci jawaban sebelum dijawab!)
        $pos_client = [];
        foreach ($pos_list as $p) {
            $pid = (int)$p['id'];
            $ans = $jawaban_map[$pid] ?? null;
            $pos_client[] = [
                'id'             => $pid,
                'urutan'         => (int)$p['urutan'],
                'judul_target'   => $p['judul_target'],
                'kompetensi'     => (string)($p['kompetensi'] ?? ''),
                'tipe_tantangan' => $p['tipe_tantangan'],
                'materi_ringkas' => (string)($p['materi_ringkas'] ?? ''),
                'pertanyaan'     => (string)($p['pertanyaan'] ?? ''),
                'opsi'           => [
                    'A' => (string)($p['opsi_a'] ?? ''),
                    'B' => (string)($p['opsi_b'] ?? ''),
                    'C' => (string)($p['opsi_c'] ?? ''),
                    'D' => (string)($p['opsi_d'] ?? ''),
                ],
                'bobot_skor'     => (int)$p['bobot_skor'],
                'pos_x'          => (float)$p['pos_x'],
                'pos_z'          => (float)$p['pos_z'],
                'warna_marker'   => $p['warna_marker'] ?: '#3b82f6',
                'ikon_objek'     => $p['ikon_objek'] ?: 'kristal',
                'completed'      => ($ans !== null),
                'is_benar'       => $ans ? ((int)$ans['is_benar'] === 1) : false,
                'skor_diperoleh' => $ans ? (float)$ans['skor_diperoleh'] : 0,
                'jawaban_siswa'  => $ans ? (string)$ans['jawaban_siswa'] : '',
                'pembahasan'     => ($ans || $is_preview) ? (string)($p['pembahasan'] ?? '') : '',
                // Kunci jawaban hanya dikirim pada mode pratinjau guru
                'preview_key'    => $is_preview ? (string)($p['jawaban_benar'] ?? '') : null,
            ];
        }

        // Papan peringkat kelas untuk HUD Peringkat & HP Belajar
        $leaderboard = $this->Game3d_model->get_leaderboard_misi($misi_id, 15);
        $my_rank = null;
        foreach ($leaderboard as $lb) {
            if ((string)$lb['siswa_nim'] === $current_nim) {
                $my_rank = (int)$lb['rank'];
                break;
            }
        }

        // Pilih mode view (override via ?mode=diorama|eksplorasi tersedia untuk pratinjau)
        $mode_override = (string)$this->input->get('mode', true);
        $active_mode = in_array($mode_override, ['diorama', 'eksplorasi'], true)
            ? $mode_override
            : (!empty($misi['mode_game']) ? $misi['mode_game'] : 'diorama');

        $data = [
            'misi'        => $misi,
            'sesi'        => $sesi,
            'pos_client'  => $pos_client,
            'is_preview'  => $is_preview,
            'player_name' => $player_name,
            'leaderboard' => $leaderboard,
            'my_rank'     => $my_rank,
            'active_mode' => $active_mode,
            'back_url'    => $is_preview ? base_url('game3d/kelola_pos/' . (int)$misi['id']) : base_url('game3d/siswa'),
        ];

        if ($active_mode === 'diorama') {
            $this->load->view('game3d/play_diorama', $data);
        } else {
            $this->load->view('game3d/play_3d', $data);
        }
    }

    /**
     * AJAX: Siswa mengirim jawaban pada 1 Pos Target di dunia 3D.
     */
    public function submit_pos()
    {
        header('Content-Type: application/json');
        if ($this->input->method() !== 'post') {
            echo json_encode(['ok' => false, 'message' => 'Metode tidak valid']);
            return;
        }

        $sesi_id = (int)$this->input->post('sesi_id');
        $pos_id  = (int)$this->input->post('pos_id');
        $jawaban = (string)$this->input->post('jawaban');

        $sesi = $this->Game3d_model->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            echo json_encode(['ok' => false, 'message' => 'Sesi tidak ditemukan']);
            return;
        }

        // Pastikan sesi milik siswa yang sedang login
        if ((string)$sesi['siswa_nim'] !== (string)$this->session->userdata('username')) {
            echo json_encode(['ok' => false, 'message' => 'Sesi bukan milik Anda']);
            return;
        }

        $pos = $this->Game3d_model->get_pos_by_id($pos_id);
        if (!$pos || (int)$pos['misi_id'] !== (int)$sesi['misi_id']) {
            echo json_encode(['ok' => false, 'message' => 'Pos target tidak ditemukan']);
            return;
        }

        $res = $this->Game3d_model->submit_pos_jawaban($sesi, $pos, $jawaban);
        echo json_encode(['ok' => true] + $res);
    }

    /**
     * AJAX: Selesaikan sesi secara manual atau saat waktu habis.
     */
    public function selesai_sesi()
    {
        header('Content-Type: application/json');
        if ($this->input->method() !== 'post') {
            echo json_encode(['ok' => false, 'message' => 'Metode tidak valid']);
            return;
        }
        $sesi_id = (int)$this->input->post('sesi_id');
        $sesi = $this->Game3d_model->get_sesi_by_id($sesi_id);
        if (!$sesi || (string)$sesi['siswa_nim'] !== (string)$this->session->userdata('username')) {
            echo json_encode(['ok' => false, 'message' => 'Sesi tidak valid']);
            return;
        }
        $updated = $this->Game3d_model->recalculate_sesi($sesi_id, true);
        echo json_encode(['ok' => true, 'sesi' => $updated]);
    }
}
