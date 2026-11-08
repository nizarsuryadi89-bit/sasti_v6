<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Monitoring KBM & Presensi Guru oleh Pengurus Kelas (KM / Sekretaris)
 * dan Dashboard Monitoring untuk Kurikulum & Administrator
 * SMAN 4 Tasikmalaya
 *
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Kbm_model $Kbm_model
 * @property Siswa_model $Siswa_model
 */
class Kbm extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->load->model('Kbm_model');
        $this->load->model('Siswa_model');
    }

    /**
     * Cek apakah user saat ini memiliki hak akses Kurikulum / Pimpinan
     */
    private function _is_kurikulum()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $roles = $this->session->userdata('roles') ?: [];

        $allowed = ['kurikulum', 'wakasek', 'admin', 'administrator', 'superadmin', 'kepsek'];

        if (in_array($level, $allowed)) return true;
        if (in_array($current_role, $allowed)) return true;
        if (array_intersect($roles, $allowed)) return true;

        // Cek jika username guru memiliki role wakasek / kurikulum di tbl_role_akses
        $username = $this->session->userdata('username');
        if ($username) {
            $has_role = $this->db->where('username', $username)
                ->where_in('role', $allowed)
                ->get('tbl_role_akses')->num_rows() > 0;
            if ($has_role) return true;
        }

        return false;
    }

    /**
     * Halaman Utama: Siswa Pengurus Kelas (KM / Sekretaris) Melaporkan KBM Guru
     * Jika dibuka oleh Kurikulum/Admin -> auto redirect ke monitoring
     */
    public function index()
    {
        $level = $this->session->userdata('level');

        // Jika kurikulum / admin, arahkan ke dashboard monitoring
        if ($this->_is_kurikulum() && $level != 'siswa') {
            redirect('kbm/monitoring');
            return;
        }

        $username = $this->session->userdata('username');
        $rombel = $this->Kbm_model->is_pengurus_kelas($username);

        $data = [
            'title'       => 'Pelaporan KBM Kelas Hari Ini',
            'is_pengurus' => ($rombel !== false),
            'rombel'      => $rombel,
            'nim'         => $username,
            'nama_siswa'  => $this->session->userdata('nama'),
            'tanggal'     => date('Y-m-d'),
            'hari'        => $this->Kbm_model->get_nama_hari(date('Y-m-d')),
            'jadwal_list' => []
        ];

        if ($rombel) {
            // Tentukan jabatan siswa di rombel
            $jabatan = [];
            if ($rombel->km_nim == $username) {
                $jabatan[] = 'Ketua Murid (KM)';
            }
            if ($rombel->sekretaris_nim == $username) {
                $jabatan[] = 'Sekretaris Kelas';
            }
            $data['jabatan'] = implode(' & ', $jabatan);

            // Ambil jadwal hari ini untuk rombel bersangkutan
            $data['jadwal_list'] = $this->Kbm_model->get_jadwal_hari_ini($rombel->rombel_id, date('Y-m-d'));
        }

        $this->load->view('head');
        $this->load->view('kbm/siswa_lapor', $data);
        $this->load->view('footer');
    }

    /**
     * Endpoint AJAX Simpan / Update Status KBM Guru
     */
    public function ajax_simpan_laporan()
    {
        if ($this->input->method() !== 'post') {
            echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
            return;
        }

        $jadwal_id  = (int)$this->input->post('jadwal_id');
        $status     = $this->input->post('status');
        $keterangan = trim($this->input->post('keterangan'));
        $tanggal    = $this->input->post('tanggal') ?: date('Y-m-d');

        // Validasi status
        $allowed_status = ['masuk', 'ada_tugas', 'tanpa_tugas'];
        if (!in_array($status, $allowed_status)) {
            echo json_encode(['status' => 'error', 'message' => 'Pilihan status kehadiran tidak valid.']);
            return;
        }

        // Ambil data jadwal
        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        if (!$jadwal) {
            echo json_encode(['status' => 'error', 'message' => 'Jadwal pelajaran tidak ditemukan.']);
            return;
        }

        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');

        // Cek otorisasi reporter
        $is_admin_or_kuri = $this->_is_kurikulum();
        if (!$is_admin_or_kuri) {
            // Jika siswa, verifikasi bahwa dia adalah KM atau Sekretaris di rombel tersebut
            $pengurus = $this->Kbm_model->is_pengurus_kelas($username);
            if (!$pengurus || $pengurus->rombel_id != $jadwal->rombel_id) {
                echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki hak untuk melaporkan KBM kelas ini.']);
                return;
            }
            $reported_by = $username;
        } else {
            $reported_by = 'STAFF:' . $username;
        }

        $save_data = [
            'jadwal_id'   => $jadwal_id,
            'tanggal'     => $tanggal,
            'rombel_id'   => $jadwal->rombel_id,
            'guru_id'     => $jadwal->guru_id,
            'mapel_id'    => $jadwal->mapel_id,
            'status'      => $status,
            'keterangan'  => !empty($keterangan) ? $keterangan : null,
            'reported_by' => $reported_by,
        ];

        $id = $this->Kbm_model->simpan_laporan($save_data);

        // Keterangan label untuk response UI
        $status_labels = [
            'masuk'       => 'Guru Masuk Mengajar',
            'ada_tugas'   => 'Guru Tidak Masuk - Ada Tugas',
            'tanpa_tugas' => 'Guru Tidak Masuk - Tanpa Tugas'
        ];

        echo json_encode([
            'status'       => 'success',
            'message'      => 'Status KBM berhasil disimpan: ' . $status_labels[$status],
            'monitoring_id'=> $id,
            'new_status'   => $status,
            'status_label' => $status_labels[$status],
            'updated_at'   => date('H:i') . ' WIB'
        ]);
    }

    /**
     * Dashboard Live Monitoring KBM & Rekapitulasi untuk Kurikulum
     */
    public function monitoring()
    {
        if (!$this->_is_kurikulum()) {
            $this->session->set_flashdata('error', 'Akses terbatas. Halaman ini khusus untuk Kurikulum dan Administrator.');
            redirect('home');
            return;
        }

        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $tingkat = $this->input->get('tingkat') ?: null;
        $bulan   = $this->input->get('bulan') ?: date('m');
        $tahun   = $this->input->get('tahun') ?: date('Y');

        $live_data  = $this->Kbm_model->get_monitoring_live($tanggal, $tingkat);
        $rekap_guru = $this->Kbm_model->get_rekap_guru($bulan, $tahun);

        // Daftar rombel aktif untuk tab pengaturan pengurus kelas
        $ta = $this->Kbm_model->get_tahun_aktif();
        $this->db->select('r.*, g.guru_namalengkap as nama_walikelas, s_km.nama as nama_km, s_sek.nama as nama_sekretaris');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
        $this->db->join('tbl_siswa s_km', 'r.km_nim = s_km.nim', 'left');
        $this->db->join('tbl_siswa s_sek', 'r.sekretaris_nim = s_sek.nim', 'left');
        if ($ta) {
            $this->db->where('r.tahun_id', $ta->tahun_id);
        }
        $this->db->order_by("SUBSTRING_INDEX(r.rombel_nama, ' - ', 1) ASC, CAST(SUBSTRING_INDEX(r.rombel_nama, ' - ', -1) AS UNSIGNED) ASC", '', FALSE);
        $rombels_setting = $this->db->get()->result();

        $data = [
            'title'           => 'Monitoring KBM Guru - Kurikulum',
            'tanggal'         => $tanggal,
            'hari'            => $this->Kbm_model->get_nama_hari($tanggal),
            'tingkat'         => $tingkat,
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'live'            => $live_data,
            'rekap_guru'      => $rekap_guru,
            'rombels_setting' => $rombels_setting,
            'tahun_aktif'     => $ta
        ];

        $this->load->view('head');
        $this->load->view('kbm/monitoring_kurikulum', $data);
        $this->load->view('footer');
    }

    /**
     * AJAX: Ambil daftar siswa di rombel tertentu untuk dropdown KM / Sekretaris
     */
    public function ajax_get_siswa_rombel($rombel_id)
    {
        if (!$this->_is_kurikulum()) {
            echo json_encode([]);
            return;
        }

        $siswa = $this->Kbm_model->get_siswa_rombel((int)$rombel_id);
        echo json_encode($siswa);
    }

    /**
     * AJAX: Simpan Pengurus Kelas (KM & Sekretaris)
     */
    public function ajax_set_pengurus()
    {
        if (!$this->_is_kurikulum() || $this->input->method() !== 'post') {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
            return;
        }

        $rombel_id      = (int)$this->input->post('rombel_id');
        $km_nim         = trim($this->input->post('km_nim'));
        $sekretaris_nim = trim($this->input->post('sekretaris_nim'));

        if (empty($rombel_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Rombel ID wajib diisi.']);
            return;
        }

        $res = $this->Kbm_model->update_pengurus_rombel($rombel_id, $km_nim, $sekretaris_nim);

        if ($res) {
            echo json_encode(['status' => 'success', 'message' => 'Pengurus kelas berhasil diperbarui!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui pengurus kelas.']);
        }
    }

    /**
     * Export Rekapitulasi KBM Guru ke File Excel
     */
    public function export_excel()
    {
        if (!$this->_is_kurikulum()) {
            show_error('Akses ditolak', 403);
            return;
        }

        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');

        $nama_bulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',   '05' => 'Mei',      '06' => 'Juni',
            '07' => 'Juli',    '08' => 'Agustus',  '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $bulan_label = $nama_bulan[str_pad($bulan, 2, '0', STR_PAD_LEFT)] ?? $bulan;

        $rekap = $this->Kbm_model->get_rekap_guru($bulan, $tahun);

        $filename = "Rekap_Kehadiran_Mengajar_Guru_{$bulan_label}_{$tahun}.xls";

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Cache-Control: private", false);

        echo "<html><head><meta charset='utf-8'></head><body>";
        echo "<h3 style='text-align:center;'>REKAPITULASI KEHADIRAN MENGAJAR GURU (KBM)</h3>";
        echo "<h4 style='text-align:center;'>SMAN 4 TASIKMALAYA - PERIODE: {$bulan_label} {$tahun}</h4>";
        echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse; width:100%; font-family:Arial, sans-serif; font-size:12px;'>";
        echo "<tr style='background-color:#002366; color:#ffffff; font-weight:bold; text-align:center;'>
                <th>No</th>
                <th>Nama Guru</th>
                <th>NIP</th>
                <th>Mata Pelajaran</th>
                <th>Total Jam Terjadwal</th>
                <th>Masuk Mengajar</th>
                <th>Tidak Masuk (Ada Tugas)</th>
                <th>Tidak Masuk (Tanpa Tugas)</th>
                <th>% Hadir Masuk</th>
              </tr>";

        $no = 1;
        foreach ($rekap as $r) {
            $warna_persen = $r->persen_masuk >= 90 ? '#198754' : ($r->persen_masuk >= 75 ? '#ffc107' : '#dc3545');
            echo "<tr>
                    <td style='text-align:center;'>{$no}</td>
                    <td>{$r->guru_namalengkap}</td>
                    <td style='text-align:center;'>'{$r->guru_nip}</td>
                    <td>{$r->guru_mapel}</td>
                    <td style='text-align:center;'>{$r->total_laporan}</td>
                    <td style='text-align:center; color:#198754; font-weight:bold;'>{$r->jml_masuk}</td>
                    <td style='text-align:center; color:#ffc107; font-weight:bold;'>{$r->jml_ada_tugas}</td>
                    <td style='text-align:center; color:#dc3545; font-weight:bold;'>{$r->jml_tanpa_tugas}</td>
                    <td style='text-align:center; font-weight:bold; color:{$warna_persen};'>{$r->persen_masuk}%</td>
                  </tr>";
            $no++;
        }

        echo "</table></body></html>";
        exit;
    }
}
