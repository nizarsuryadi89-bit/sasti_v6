<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Minisoccer extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        $this->load->model('Minisoccer_model');
        $this->load->helper(['url', 'form']);
        $this->Minisoccer_model->ensure_menu_registered();
    }

    private function _is_admin()
    {
        $level = strtolower((string) $this->session->userdata('level'));
        $current_role = strtolower((string) ($this->session->userdata('current_role') ?: $level));
        $roles = array_map('strtolower', (array) ($this->session->userdata('roles') ?: []));
        $allowed = ['administrator', 'superadmin', 'admin'];
        return in_array($level, $allowed, true)
            || in_array($current_role, $allowed, true)
            || !empty(array_intersect($roles, $allowed));
    }

    public function index()
    {
        $klasemen = $this->Minisoccer_model->get_klasemen();
        $riwayat = $this->Minisoccer_model->get_riwayat(100);
        $gurus = $this->Minisoccer_model->get_guru_laki_aktif();

        $top_poin = !empty($klasemen) && $klasemen[0]->total_poin > 0 ? $klasemen[0] : null;
        $top_gol = null;
        foreach ($klasemen as $k) {
            if ($k->total_gol > 0 && ($top_gol === null || $k->total_gol > $top_gol->total_gol)) {
                $top_gol = $k;
            }
        }

        $data = [
            'title' => 'Mini Soccer Guru Laki-laki',
            'is_admin' => $this->_is_admin(),
            'klasemen' => $klasemen,
            'riwayat' => $riwayat,
            'gurus' => $gurus,
            'top_poin' => $top_poin,
            'top_gol' => $top_gol,
            'inputted_today' => $this->Minisoccer_model->get_inputted_guru_ids_by_date(date('Y-m-d')),
        ];

        $is_logged_in = (bool) ($this->session->userdata('username') || $this->session->userdata('user_id'));
        if ($is_logged_in) {
            $this->load->view('head', $data);
            $this->load->view('minisoccer/index', $data);
            $this->load->view('footer', $data);
        } else {
            echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Mini Soccer Guru - SMAN 4 Tasikmalaya</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"></head><body class="bg-light">';
            $this->load->view('minisoccer/index', $data);
            echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
        }
    }

    public function simpan()
    {
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menginput hasil Mini Soccer.');
            redirect('minisoccer');
            return;
        }
        if ($this->input->method() !== 'post') {
            redirect('minisoccer');
            return;
        }

        $tanggal = trim((string) $this->input->post('tanggal', TRUE)) ?: date('Y-m-d');
        $guru_id = (int) $this->input->post('guru_id');
        $jumlah_main = max(1, (int) $this->input->post('jumlah_main'));
        $jumlah_gol = max(0, (int) $this->input->post('jumlah_gol'));
        $hasil = strtolower(trim((string) $this->input->post('hasil', TRUE)));
        $catatan = trim((string) $this->input->post('catatan', TRUE));

        if ($guru_id <= 0 || !in_array($hasil, ['menang', 'seri', 'kalah'], true)) {
            $this->session->set_flashdata('error', 'Pilih Nama Guru dan Hasil Pertandingan (Menang/Seri/Kalah) dengan benar.');
            redirect('minisoccer');
            return;
        }

        $already = $this->Minisoccer_model->get_inputted_guru_ids_by_date($tanggal);
        if (in_array($guru_id, $already, true)) {
            $this->session->set_flashdata('error', 'Guru tersebut sudah diinput pada tanggal ' . date('d/m/Y', strtotime($tanggal)) . '.');
            redirect('minisoccer');
            return;
        }

        $base_poin = ($hasil === 'menang') ? 3 : (($hasil === 'seri') ? 1 : 0);
        $poin = $base_poin * $jumlah_main;

        $this->Minisoccer_model->insert_match([
            'tanggal' => $tanggal,
            'guru_id' => $guru_id,
            'jumlah_main' => $jumlah_main,
            'jumlah_gol' => $jumlah_gol,
            'hasil' => $hasil,
            'poin' => $poin,
            'catatan' => $catatan ?: null,
            'created_by' => (string) $this->session->userdata('username'),
        ]);

        $this->session->set_flashdata('success', 'Data main Mini Soccer berhasil disimpan (+' . $poin . ' poin).');
        redirect('minisoccer');
    }

    public function get_guru_tersedia()
    {
        $tanggal = trim((string) $this->input->get('tanggal', TRUE)) ?: date('Y-m-d');
        $used = $this->Minisoccer_model->get_inputted_guru_ids_by_date($tanggal);
        $this->output->set_content_type('application/json')->set_output(json_encode(['used_ids' => $used]));
    }

    public function hapus($id)
    {
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menghapus catatan Mini Soccer.');
            redirect('minisoccer');
            return;
        }
        $this->Minisoccer_model->delete_match((int) $id);
        $this->session->set_flashdata('success', 'Catatan pertandingan berhasil dihapus.');
        redirect('minisoccer');
    }
}
