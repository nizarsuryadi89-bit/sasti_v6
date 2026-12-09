<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Penugasan Guru & Penerbitan SK Kepala Sekolah
 * (Pembagian Tugas Mengajar, Guru Wali, Tugas Tambahan Utama & TTLE - Permendikdasmen No. 11/2025)
 */
class Penugasan_guru extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        if (!$this->session->userdata('username') && !$this->session->userdata('user_id')) {
            redirect('auth');
            return;
        }

        $this->load->model('Penugasan_guru_model');
        $this->load->model('Sekolah_model');
        $this->load->helper(['url', 'form']);

        $this->Penugasan_guru_model->ensure_menu_registered();

        if (!$this->_has_module_access()) {
            show_error('Anda tidak memiliki hak akses ke modul Penugasan & SK Guru.', 403, 'Akses Ditolak');
        }
    }

    private function _has_module_access()
    {
        $level = strtolower((string) $this->session->userdata('level'));
        $current_role = strtolower((string) ($this->session->userdata('current_role') ?: $level));
        $roles = array_map('strtolower', (array) ($this->session->userdata('roles') ?: []));
        $allowed = ['administrator', 'superadmin', 'admin', 'kurikulum', 'wakasek', 'operator', 'kepsek'];

        if (in_array($level, $allowed, true) || in_array($current_role, $allowed, true) || !empty(array_intersect($roles, $allowed))) {
            return true;
        }

        // Hormati pemberian akses perorangan di Pengaturan Menu
        if ($this->db->table_exists('tbl_submenu')) {
            $sub = $this->db->where('url', 'penugasan_guru')->get('tbl_submenu')->row();
            if ($sub && isset($sub->akses_users) && trim((string) $sub->akses_users) !== '') {
                $uid = (string) ($this->session->userdata('user_id') ?? '');
                $uname = (string) ($this->session->userdata('username') ?? '');
                $users_allowed = array_filter(array_map('trim', explode(',', (string) $sub->akses_users)), 'strlen');
                if (($uid !== '' && in_array($uid, $users_allowed, true)) || ($uname !== '' && in_array($uname, $users_allowed, true))) {
                    return true;
                }
            }
        }
        return false;
    }

    private function _get_sekolah_obj()
    {
        $q = $this->Sekolah_model->get_sekolah_data();
        if ($q && $q->num_rows() > 0) {
            return $q->row();
        }
        return (object) $this->Sekolah_model->get_sekolah_data_default();
    }

    public function index()
    {
        $sekolah = $this->_get_sekolah_obj();
        $sk_id_param = $this->input->get('sk_id');
        $active_tab = $this->input->get('tab', TRUE) ?: 'penugasan';

        if ($sk_id_param) {
            $sk = $this->Penugasan_guru_model->get_sk((int) $sk_id_param);
        } else {
            $sk = $this->Penugasan_guru_model->get_or_create_active_sk($sekolah, (string) $this->session->userdata('username'));
        }

        if (!$sk) {
            $sk = $this->Penugasan_guru_model->get_or_create_active_sk($sekolah, (string) $this->session->userdata('username'));
        }

        $filters = [
            'rombel_id' => $this->input->get('rombel_id', TRUE),
            'tingkat'   => $this->input->get('tingkat', TRUE),
            'guru_id'   => $this->input->get('guru_id', TRUE),
            'q'         => $this->input->get('q', TRUE),
        ];

        $tugas_filters = [
            'jenis_tugas'  => $this->input->get('jenis_tugas', TRUE),
            'program_nama' => $this->input->get('program_nama', TRUE),
            'q'            => $this->input->get('tq', TRUE),
        ];

        $data = [
            'title'               => 'Penugasan Guru & SK Kepala Sekolah',
            'sekolah'             => $sekolah,
            'sk'                  => $sk,
            'sk_list'             => $this->Penugasan_guru_model->get_all_sk(),
            'active_tab'          => $active_tab,
            'filters'             => $filters,
            'tugas_filters'       => $tugas_filters,
            'program_list'        => $this->Penugasan_guru_model->get_distinct_programs($sk->id),
            'stats'               => $this->Penugasan_guru_model->get_siswa_stats($sk->id),
            'rombels'             => $this->Penugasan_guru_model->get_active_rombels(),
            'gurus'               => $this->Penugasan_guru_model->get_active_gurus(),
            'summary_guru_wali'   => $this->Penugasan_guru_model->get_guru_wali_summary($sk->id),
            'siswa_list'          => $this->Penugasan_guru_model->get_siswa_with_assignment($sk->id, $filters),
            'tugas_tambahan_list' => $this->Penugasan_guru_model->get_tugas_tambahan($sk->id, $tugas_filters),
            'default_template'    => $this->Penugasan_guru_model->get_default_template($sekolah, $sk->tahun_pelajaran, $sk->semester),
        ];

        $this->load->view('head', $data);
        $this->load->view('penugasan_guru/index', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_sk()
    {
        if ($this->input->method() !== 'post') {
            redirect('penugasan_guru');
            return;
        }

        $sk_id = (int) $this->input->post('sk_id');
        if ($sk_id <= 0) {
            $this->session->set_flashdata('error', 'SK tidak ditemukan.');
            redirect('penugasan_guru');
            return;
        }

        $sekolah = $this->_get_sekolah_obj();
        $semester = strtoupper(trim((string) $this->input->post('semester', TRUE))) === 'GENAP' ? 'GENAP' : 'GANJIL';
        $tahun_pelajaran = trim((string) $this->input->post('tahun_pelajaran', TRUE));

        if ($this->input->post('reset_template') == '1') {
            $tpl = $this->Penugasan_guru_model->get_default_template($sekolah, $tahun_pelajaran ?: null, $semester);
            $this->Penugasan_guru_model->update_sk($sk_id, $tpl);
            $this->session->set_flashdata('success', 'Naskah SK berhasil dikembalikan ke template resmi Permendikdasmen No. 11 Tahun 2025.');
            redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=naskah');
            return;
        }

        $menimbang_raw = $this->input->post('menimbang', TRUE);
        $mengingat_raw = $this->input->post('mengingat', TRUE);

        $menimbang = is_array($menimbang_raw)
            ? array_values(array_filter(array_map('trim', $menimbang_raw), 'strlen'))
            : [];
        $mengingat = is_array($mengingat_raw)
            ? array_values(array_filter(array_map('trim', $mengingat_raw), 'strlen'))
            : [];

        $data = [
            'nomor_sk'            => trim((string) $this->input->post('nomor_sk', TRUE)),
            'tentang'             => trim((string) $this->input->post('tentang', TRUE)),
            'judul_lampiran'      => trim((string) $this->input->post('judul_lampiran', TRUE)),
            'semester'            => $semester,
            'tahun_pelajaran'     => $tahun_pelajaran,
            'tempat_tetap'        => trim((string) $this->input->post('tempat_tetap', TRUE)) ?: 'Tasikmalaya',
            'tanggal_tetap'       => trim((string) $this->input->post('tanggal_tetap', TRUE)) ?: date('Y-m-d'),
            'kepsek_nama'         => trim((string) $this->input->post('kepsek_nama', TRUE)),
            'kepsek_nip'          => trim((string) $this->input->post('kepsek_nip', TRUE)),
            'menimbang_json'      => json_encode($menimbang, JSON_UNESCAPED_UNICODE),
            'mengingat_json'      => json_encode($mengingat, JSON_UNESCAPED_UNICODE),
            'diktum_pertama'      => trim((string) $this->input->post('diktum_pertama', TRUE)),
            'diktum_kedua'        => trim((string) $this->input->post('diktum_kedua', TRUE)),
            'diktum_ketiga'       => trim((string) $this->input->post('diktum_ketiga', TRUE)),
            'diktum_keempat'      => trim((string) $this->input->post('diktum_keempat', TRUE)),
            'diktum_kelima'       => trim((string) $this->input->post('diktum_kelima', TRUE)),
            'mode_nomor_lampiran' => $this->input->post('mode_nomor_lampiran') === 'global' ? 'global' : 'per_guru',
            'is_active'           => $this->input->post('is_active') ? 1 : 0,
        ];

        $this->Penugasan_guru_model->update_sk($sk_id, $data);
        $this->session->set_flashdata('success', 'Naskah Surat Keputusan berhasil disimpan.');
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=naskah');
    }

    public function buat_sk()
    {
        if ($this->input->method() !== 'post') {
            redirect('penugasan_guru');
            return;
        }

        $sekolah = $this->_get_sekolah_obj();
        $semester = strtoupper(trim((string) $this->input->post('semester', TRUE))) === 'GENAP' ? 'GENAP' : 'GANJIL';
        $tahun_pelajaran = trim((string) $this->input->post('tahun_pelajaran', TRUE));
        $tpl = $this->Penugasan_guru_model->get_default_template($sekolah, $tahun_pelajaran ?: null, $semester);

        $nomor_sk = trim((string) $this->input->post('nomor_sk', TRUE));
        $tentang = trim((string) $this->input->post('tentang', TRUE));
        $judul_lampiran = trim((string) $this->input->post('judul_lampiran', TRUE));
        $tanggal_tetap = trim((string) $this->input->post('tanggal_tetap', TRUE));

        if ($nomor_sk !== '') $tpl['nomor_sk'] = $nomor_sk;
        if ($tentang !== '') $tpl['tentang'] = $tentang;
        if ($judul_lampiran !== '') $tpl['judul_lampiran'] = $judul_lampiran;
        if ($tanggal_tetap !== '') $tpl['tanggal_tetap'] = $tanggal_tetap;

        $tpl['is_active'] = 1;
        $tpl['created_by'] = (string) $this->session->userdata('username');

        $new_id = $this->Penugasan_guru_model->create_sk($tpl);
        $copy_from = (int) $this->input->post('copy_from_sk_id');
        if ($copy_from > 0 && $new_id > 0) {
            $this->Penugasan_guru_model->copy_sk_assignments($copy_from, $new_id);
        }

        $this->session->set_flashdata('success', 'Dokumen SK baru berhasil dibuat dan diaktifkan.');
        redirect('penugasan_guru?sk_id=' . $new_id . '&tab=penugasan');
    }

    public function aktifkan_sk($sk_id)
    {
        $sk_id = (int) $sk_id;
        if ($this->Penugasan_guru_model->set_active_sk($sk_id)) {
            $this->session->set_flashdata('success', 'SK diaktifkan sebagai SK utama.');
        }
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=arsip');
    }

    public function hapus_sk($sk_id)
    {
        $sk_id = (int) $sk_id;
        $all = $this->Penugasan_guru_model->get_all_sk();
        if (count($all) <= 1) {
            $this->session->set_flashdata('error', 'Minimal harus terdapat 1 dokumen SK.');
            redirect('penugasan_guru?tab=arsip');
            return;
        }
        $this->Penugasan_guru_model->delete_sk($sk_id);
        $this->session->set_flashdata('success', 'Dokumen SK berhasil dihapus.');
        redirect('penugasan_guru?tab=arsip');
    }

    public function assign_guru_wali()
    {
        if ($this->input->method() !== 'post') {
            redirect('penugasan_guru');
            return;
        }

        $sk_id = (int) $this->input->post('sk_id');
        $action_mode = $this->input->post('action_mode', TRUE) ?: 'assign';
        $siswa_nims = $this->input->post('siswa_nims');

        $qs = $this->_build_filter_qs($sk_id);

        if (!is_array($siswa_nims) || empty($siswa_nims)) {
            $this->session->set_flashdata('error', 'Pilih minimal 1 murid terlebih dahulu.');
            redirect('penugasan_guru' . $qs);
            return;
        }

        if ($action_mode === 'unassign') {
            $removed = $this->Penugasan_guru_model->unassign_by_nims($sk_id, $siswa_nims);
            $this->session->set_flashdata('success', "{$removed} murid berhasil dilepas dari penugasan Guru Wali.");
            redirect('penugasan_guru' . $qs);
            return;
        }

        $guru_id = (int) $this->input->post('guru_id');
        if ($guru_id <= 0) {
            $this->session->set_flashdata('error', 'Pilih Guru Wali tujuan terlebih dahulu.');
            redirect('penugasan_guru' . $qs);
            return;
        }

        $count = $this->Penugasan_guru_model->assign_guru_wali_batch($sk_id, $guru_id, $siswa_nims);
        $this->session->set_flashdata('success', "{$count} murid berhasil ditetapkan ke Guru Wali terpilih.");
        redirect('penugasan_guru' . $qs);
    }

    public function auto_distribute()
    {
        if ($this->input->method() !== 'post') {
            redirect('penugasan_guru');
            return;
        }

        $sk_id = (int) $this->input->post('sk_id');
        $guru_ids = (array) $this->input->post('guru_ids');
        $rombel_ids = (array) $this->input->post('rombel_ids');
        $sort_mode = $this->input->post('sort_mode') === 'urut_nis' ? 'urut_nis' : 'urut_kelas';
        $overwrite = $this->input->post('overwrite') == '1';

        $res = $this->Penugasan_guru_model->auto_distribute_guru_wali($sk_id, $guru_ids, $rombel_ids, $sort_mode, $overwrite);
        if (!empty($res['error'])) {
            $this->session->set_flashdata('error', $res['error']);
        } else {
            $this->session->set_flashdata('success', "Berhasil membagi {$res['assigned']} murid secara merata ke " . count(array_unique(array_filter(array_map('intval', $guru_ids)))) . " Guru Wali.");
        }
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=guru_wali');
    }

    public function clear_guru($sk_id, $guru_id)
    {
        $sk_id = (int) $sk_id;
        $guru_id = (int) $guru_id;
        $deleted = $this->Penugasan_guru_model->clear_guru_wali_by_guru($sk_id, $guru_id);
        $this->session->set_flashdata('success', "Penugasan {$deleted} murid untuk guru tersebut telah dikosongkan.");
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=guru_wali');
    }

    public function reset_semua_wali($sk_id)
    {
        $sk_id = (int) $sk_id;
        $deleted = $this->Penugasan_guru_model->clear_all_guru_wali($sk_id);
        $this->session->set_flashdata('success', "Seluruh penugasan Guru Wali ({$deleted} murid) berhasil direset.");
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=guru_wali');
    }

    public function simpan_tugas_tambahan()
    {
        $this->simpan_tugas_batch();
    }

    public function simpan_tugas_batch()
    {
        if ($this->input->method() !== 'post') {
            redirect('penugasan_guru');
            return;
        }

        $sk_id = (int) $this->input->post('sk_id');
        $guru_ids = (array) $this->input->post('guru_ids');
        $single_guru = (int) $this->input->post('guru_id');
        if ($single_guru > 0 && empty($guru_ids)) {
            $guru_ids = [$single_guru];
        }

        $jenis_tugas = trim((string) $this->input->post('jenis_tugas', TRUE)) ?: 'Program Sekolah';
        $program_preset = trim((string) $this->input->post('program_preset', TRUE));
        $program_custom = trim((string) $this->input->post('program_custom', TRUE));
        $program_nama = ($program_preset === '__custom__') ? $program_custom : ($program_preset !== '' ? $program_preset : trim((string) $this->input->post('program_nama', TRUE)));

        $nama_tugas = trim((string) $this->input->post('nama_tugas', TRUE));
        $keterangan = trim((string) $this->input->post('keterangan', TRUE));
        $jp = (int) $this->input->post('ekuivalensi_jp');

        if ($program_nama === '') {
            $program_nama = $nama_tugas;
        }
        if ($nama_tugas === '') {
            $nama_tugas = $program_nama;
        }

        $clean_gurus = array_values(array_unique(array_filter(array_map('intval', $guru_ids))));
        if ($sk_id <= 0 || empty($clean_gurus) || $nama_tugas === '') {
            $this->session->set_flashdata('error', 'Pilih minimal 1 guru serta Program / Rincian Tugas.');
            redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=penugasan');
            return;
        }

        $inserted = $this->Penugasan_guru_model->insert_tugas_tambahan_batch(
            $sk_id,
            $clean_gurus,
            $jenis_tugas,
            $program_nama,
            $nama_tugas,
            $keterangan,
            max(0, $jp)
        );

        $this->session->set_flashdata('success', "{$inserted} penugasan guru pada program \"{$program_nama}\" berhasil ditambahkan.");
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=penugasan&program_nama=' . urlencode($program_nama));
    }

    public function hapus_tugas_tambahan($id, $sk_id)
    {
        $this->Penugasan_guru_model->delete_tugas_tambahan((int) $id, (int) $sk_id);
        $this->session->set_flashdata('success', 'Penugasan berhasil dihapus.');
        redirect('penugasan_guru?sk_id=' . (int) $sk_id . '&tab=penugasan');
    }

    public function clear_tugas($sk_id)
    {
        $sk_id = (int) $sk_id;
        $jenis = trim((string) $this->input->get('jenis', TRUE));
        $deleted = $this->Penugasan_guru_model->clear_tugas_tambahan($sk_id, $jenis !== '' ? $jenis : null);
        $this->session->set_flashdata('success', "{$deleted} data penugasan berhasil dikosongkan.");
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=penugasan');
    }

    public function sync_walikelas($sk_id)
    {
        $this->sync_sumber($sk_id, 'walikelas');
    }

    public function sync_sumber($sk_id, $sumber = 'semua')
    {
        $sk_id = (int) $sk_id;
        $sumber = strtolower(trim((string) $sumber));
        $details = [];
        $total = 0;

        if ($sumber === 'jadwal' || $sumber === 'semua') {
            $n = $this->Penugasan_guru_model->sync_jadwal_mengajar($sk_id);
            $total += $n;
            $details[] = "Jadwal Mengajar ({$n})";
        }
        if ($sumber === 'walikelas' || $sumber === 'semua') {
            $n = $this->Penugasan_guru_model->sync_walikelas_to_tugas_tambahan($sk_id);
            $total += $n;
            $details[] = "Wali Kelas & BK ({$n})";
        }
        if ($sumber === 'kokurikuler' || $sumber === 'semua') {
            $n = $this->Penugasan_guru_model->sync_kokurikuler($sk_id);
            $total += $n;
            $details[] = "Kokurikuler ({$n})";
        }
        if ($sumber === 'role_akses' || $sumber === 'semua') {
            $n = $this->Penugasan_guru_model->sync_role_akses($sk_id);
            $total += $n;
            $details[] = "Role Jabatan ({$n})";
        }
        if ($sumber === 'guru_wali' || $sumber === 'semua') {
            $n = $this->Penugasan_guru_model->sync_rekap_guru_wali($sk_id);
            $total += $n;
            $details[] = "Rekap Guru Wali ({$n})";
        }

        $this->session->set_flashdata('success', "Sinkronisasi selesai: {$total} penugasan baru ditambahkan (" . implode(', ', $details) . ").");
        redirect('penugasan_guru?sk_id=' . $sk_id . '&tab=penugasan');
    }

    public function cetak_sk($sk_id = null)
    {
        $sekolah = $this->_get_sekolah_obj();
        $sk = $this->Penugasan_guru_model->get_sk($sk_id);
        if (!$sk) {
            $sk = $this->Penugasan_guru_model->get_or_create_active_sk($sekolah, (string) $this->session->userdata('username'));
        }

        $bagian = $this->input->get('bagian', TRUE) ?: 'semua';
        $nomor_mode = $this->input->get('nomor', TRUE) ?: ($sk->mode_nomor_lampiran ?: 'per_guru');
        $program_filter = trim((string) $this->input->get('program', TRUE));

        $tugas_filters = [];
        if ($program_filter !== '') {
            $tugas_filters['program_nama'] = $program_filter;
        }

        $data = [
            'sekolah'             => $sekolah,
            'sk'                  => $sk,
            'lampiran_wali'       => $this->Penugasan_guru_model->get_lampiran_guru_wali($sk->id),
            'summary_guru_wali'   => $this->Penugasan_guru_model->get_guru_wali_summary($sk->id),
            'tugas_tambahan_list' => $this->Penugasan_guru_model->get_tugas_tambahan($sk->id, $tugas_filters),
            'program_list'        => $this->Penugasan_guru_model->get_distinct_programs($sk->id),
            'program_filter'      => $program_filter,
            'bagian'              => $bagian,
            'nomor_mode'          => $nomor_mode,
        ];

        $this->load->view('penugasan_guru/cetak_sk', $data);
    }

    public function export_lampiran_csv($sk_id = null)
    {
        $sekolah = $this->_get_sekolah_obj();
        $sk = $this->Penugasan_guru_model->get_sk($sk_id);
        if (!$sk) {
            $sk = $this->Penugasan_guru_model->get_or_create_active_sk($sekolah, (string) $this->session->userdata('username'));
        }

        $rows = $this->Penugasan_guru_model->get_lampiran_guru_wali($sk->id);
        $nomor_mode = $this->input->get('nomor', TRUE) ?: ($sk->mode_nomor_lampiran ?: 'per_guru');

        $filename = 'Lampiran_SK_Guru_Wali_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $sk->tahun_pelajaran) . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, ['NO', 'NISN', 'NIS', 'NAMA MURID', 'JK', 'KELAS', 'GURU WALI']);

        $global_no = 0;
        $per_guru_no = 0;
        $prev_guru_id = null;
        foreach ($rows as $r) {
            $global_no++;
            if ($prev_guru_id !== (int) $r->guru_id) {
                $per_guru_no = 1;
                $prev_guru_id = (int) $r->guru_id;
            } else {
                $per_guru_no++;
            }
            $no = ($nomor_mode === 'global') ? $global_no : $per_guru_no;
            fputcsv($out, [
                $no,
                $r->nisn,
                $r->nim,
                $r->nama_murid,
                strtoupper((string) $r->jenis_kelamin),
                $r->rombel_nama,
                $r->guru_wali,
            ]);
        }
        fclose($out);
    }

    private function _build_filter_qs($sk_id)
    {
        $params = ['sk_id' => (int) $sk_id, 'tab' => 'guru_wali'];
        foreach (['rombel_id', 'tingkat', 'guru_id', 'q'] as $k) {
            $v = trim((string) $this->input->post('filter_' . $k, TRUE));
            if ($v !== '') {
                $params[$k] = $v;
            }
        }
        return '?' . http_build_query($params);
    }
}
