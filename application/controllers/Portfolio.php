<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portfolio extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('Siswa_model');
        $this->load->model('Pelanggaran_model');
        $this->load->model('Nilai_model');
        $this->load->model('Jurnal_ramadhan_model');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index($nim = null)
    {
        $level = $this->session->userdata('level');
        $session_nim = $this->session->userdata('username');

        // If not admin/guru and trying to see other's portfolio, redirect to own
        if (($level != 'administrator' && $level != 'guru') && ($nim !== null && $nim != $session_nim)) {
            redirect('portfolio');
        }

        $target_nim = ($nim === null) ? $session_nim : $nim;
        $siswa = $this->Siswa_model->get_siswa_by_nim($target_nim);

        if (!$siswa) {
            show_404();
        }

        // 1. Get Basic Stats
        $rewards = $this->Siswa_model->get_reward_by_user_username($target_nim);
        $violations = $this->Siswa_model->get_pelanggaran_by_user_username($target_nim);

        // 2. Get Academic Years History (Grouped)
        $history = $this->_get_history($target_nim);

        // 3. Get Ramadhan Activities
        $user_id = $this->_get_user_id_by_nim($target_nim);
        $ramadhan_stats = $this->db->select('SUM(infak) as total_infak, COUNT(*) as total_hari')
            ->where('user_id', $user_id)
            ->get('jurnal_ramadhan_ekologi')->row();

        // 4. Get Values/Grades
        $grades = $this->db->where('nim', $target_nim)->get('tbl_nilai')->result();

        // 5. Get Curated Works / Karya Siswa
        $this->load->model('Karya_model');
        $karya_siswa = $this->Karya_model->get_karya_list(['siswa_nim' => $target_nim]);

        $data = [
            'judul' => 'Portofolio Siswa - ' . $siswa['nama'],
            'siswa' => $siswa,
            'rewards' => $rewards,
            'violations' => $violations,
            'history' => $history,
            'ramadhan_stats' => $ramadhan_stats,
            'grades' => $grades,
            'karya_siswa' => $karya_siswa,
            'is_own' => ($target_nim == $session_nim)
        ];

        $this->load->view('portfolio/index', $data);
        $this->load->view('footer');
    }

    private function _get_history($nim)
    {
        // Fetch all rewards
        $rs = $this->db->select('rs.*, r.reward_nama, r.reward_point, r.reward_ket')
            ->from('tbl_reward_siswa rs')
            ->join('tbl_reward r', 'r.reward_id = rs.reward_id')
            ->where('rs.nim', $nim)
            ->order_by('reward_tgl', 'DESC')
            ->get()->result();

        // Fetch all violations
        $ps = $this->db->select('ps.*, p.pelanggaran_nama, p.pelanggaran_point, p.pelanggaran_ket')
            ->from('tbl_pelanggaran_siswa ps')
            ->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id')
            ->where('ps.nim', $nim)
            ->order_by('pelanggaran_tgl', 'DESC')
            ->get()->result();

        $merged = [];
        foreach ($rs as $r) {
            $merged[] = [
                'tgl' => $r->reward_tgl,
                'nama' => $r->reward_nama,
                'point' => $r->reward_point,
                'type' => 'reward',
                'ket' => $r->keterangan
            ];
        }
        foreach ($ps as $p) {
            $merged[] = [
                'tgl' => $p->pelanggaran_tgl,
                'nama' => $p->pelanggaran_nama,
                'point' => $p->pelanggaran_point,
                'type' => 'pelanggaran',
                'ket' => $p->keterangan
            ];
        }

        usort($merged, function ($a, $b) {
            return strtotime($b['tgl']) - strtotime($a['tgl']);
        });

        return $merged;
    }

    private function _get_user_id_by_nim($nim)
    {
        $user = $this->db->get_where('users', ['username' => $nim])->row();
        return $user ? $user->id : 0;
    }
}
