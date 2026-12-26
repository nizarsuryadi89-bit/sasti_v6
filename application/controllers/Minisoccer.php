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

    private function _redirect_target()
    {
        $ret = strtolower(trim((string) ($this->input->post('return_to') ?: $this->input->get('return_to'))));
        return ($ret === 'liga') ? 'liga' : 'minisoccer';
    }

    public function login_admin()
    {
        $this->output->set_content_type('application/json');

        if ($this->input->method() !== 'post') {
            echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']);
            return;
        }

        $username = trim((string) $this->input->post('username', TRUE));
        $password = (string) $this->input->post('password');

        if ($username === '' || $password === '') {
            echo json_encode(['status' => 'error', 'message' => 'Username dan password wajib diisi.']);
            return;
        }

        $this->load->model('User_model');
        $user = $this->User_model->get_user($username);
        if (!$user || !password_verify($password, $user->password)) {
            echo json_encode(['status' => 'error', 'message' => 'Username atau password salah.']);
            return;
        }

        if (isset($user->aktif) && (int) $user->aktif === 0) {
            echo json_encode(['status' => 'error', 'message' => 'Akun Anda sedang dinonaktifkan.']);
            return;
        }

        $roles = $this->User_model->get_user_roles($user->username);
        if (empty($roles)) {
            $roles = [$user->level];
        }
        $allowed = ['administrator', 'superadmin', 'admin'];
        $roles_lower = array_map('strtolower', (array) $roles);
        $level_lower = strtolower((string) $user->level);

        if (!in_array($level_lower, $allowed, true) && empty(array_intersect($roles_lower, $allowed))) {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya akun Administrator yang dapat memperbarui klasemen Liga.']);
            return;
        }

        $display_name = !empty($user->nama) ? $user->nama : $user->username;
        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($user->username);
        if ($guru && !empty($guru['guru_namalengkap'])) {
            $display_name = $guru['guru_namalengkap'];
            $this->session->set_userdata('guru_id', $guru['guru_id']);
        }

        $this->session->set_userdata([
            'user_id'      => $user->id,
            'level'        => $user->level,
            'username'     => $user->username,
            'nama'         => $display_name,
            'roles'        => $roles,
            'current_role' => in_array($level_lower, $allowed, true) ? $user->level : 'administrator',
        ]);

        echo json_encode([
            'status'   => 'success',
            'message'  => 'Login berhasil! Anda sekarang dapat memperbarui klasemen.',
            'redirect' => base_url('liga'),
        ]);
    }

    public function logout_liga()
    {
        $this->session->sess_destroy();
        redirect('liga');
    }

    private function _prepare_league_data()
    {
        $klasemen = $this->Minisoccer_model->get_klasemen();
        $riwayat = $this->Minisoccer_model->get_riwayat(200);
        $gurus = $this->Minisoccer_model->get_guru_laki_aktif();
        $guests = $this->Minisoccer_model->get_guests_aktif();
        $all_guests = $this->Minisoccer_model->get_all_guests();

        $top_poin = !empty($klasemen) && $klasemen[0]->total_poin > 0 ? $klasemen[0] : null;
        $top_gol = null;
        $active_players = [];
        $total_gol_musim = 0;

        foreach ($klasemen as $k) {
            $total_gol_musim += (int) $k->total_gol;
            if ((int) $k->total_main > 0) {
                $active_players[] = $k;
            }
            if ((int) $k->total_gol > 0 && ($top_gol === null || (int) $k->total_gol > (int) $top_gol->total_gol || ((int) $k->total_gol === (int) $top_gol->total_gol && (int) $k->total_poin > (int) $top_gol->total_poin))) {
                $top_gol = $k;
            }
        }

        // Top 6 pencetak gol terbanyak
        $top_scorers = array_values(array_filter($klasemen, function ($k) {
            return (int) $k->total_gol > 0;
        }));
        usort($top_scorers, function ($a, $b) {
            if ((int) $b->total_gol !== (int) $a->total_gol) {
                return (int) $b->total_gol <=> (int) $a->total_gol;
            }
            if ((int) $b->total_poin !== (int) $a->total_poin) {
                return (int) $b->total_poin <=> (int) $a->total_poin;
            }
            return strcmp((string) $a->guru_namalengkap, (string) $b->guru_namalengkap);
        });
        $top_scorers = array_slice($top_scorers, 0, 6);

        // Kelompokkan riwayat berdasarkan tanggal (Matchday / Pekan)
        $bulan_id = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $grouped_dates = [];
        foreach ($riwayat as $r) {
            $tgl = (string) ($r->tanggal ?? '');
            if ($tgl === '') {
                continue;
            }
            if (!isset($grouped_dates[$tgl])) {
                $ts = strtotime($tgl);
                $grouped_dates[$tgl] = [
                    'tanggal'        => $tgl,
                    'tanggal_fmt'    => $ts ? (date('j', $ts) . ' ' . ($bulan_id[(int) date('n', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts)) : $tgl,
                    'players'        => [],
                    'total_gol'      => 0,
                    'total_pemain'   => 0,
                    'top_scorer_day' => null,
                ];
            }
            $grouped_dates[$tgl]['players'][] = $r;
            $grouped_dates[$tgl]['total_gol'] += (int) ($r->jumlah_gol ?? 0);
            $grouped_dates[$tgl]['total_pemain']++;
        }

        // Beri nomor pekan kronologis (Pekan 1 = tanggal paling awal)
        ksort($grouped_dates);
        $pekan_num = 1;
        foreach ($grouped_dates as $tgl => &$md) {
            $md['pekan'] = $pekan_num++;
            usort($md['players'], function ($a, $b) {
                if ((int) $b->poin !== (int) $a->poin) {
                    return (int) $b->poin <=> (int) $a->poin;
                }
                if ((int) $b->jumlah_gol !== (int) $a->jumlah_gol) {
                    return (int) $b->jumlah_gol <=> (int) $a->jumlah_gol;
                }
                return strcmp((string) $a->guru_namalengkap, (string) $b->guru_namalengkap);
            });
            $best_day = null;
            foreach ($md['players'] as $mp) {
                if ((int) $mp->jumlah_gol > 0 && ($best_day === null || (int) $mp->jumlah_gol > (int) $best_day->jumlah_gol)) {
                    $best_day = $mp;
                }
            }
            $md['top_scorer_day'] = $best_day;
        }
        unset($md);

        // Urutkan terbaru di depan
        krsort($grouped_dates);
        $matchdays = array_values($grouped_dates);

        $is_logged_in = (bool) ($this->session->userdata('username') || $this->session->userdata('user_id'));

        return [
            'title'               => 'Patas Super League — Mini Soccer SMAN 4 Tasikmalaya',
            'is_logged_in'        => $is_logged_in,
            'is_admin'            => $this->_is_admin(),
            'klasemen'            => $klasemen,
            'active_players'      => $active_players,
            'riwayat'             => $riwayat,
            'matchdays'           => $matchdays,
            'top_scorers'         => $top_scorers,
            'gurus'               => $gurus,
            'guests'              => $guests,
            'all_guests'          => $all_guests,
            'top_poin'            => $top_poin,
            'top_gol'             => $top_gol,
            'season_stats'        => [
                'total_pekan'   => count($matchdays),
                'total_gol'     => $total_gol_musim,
                'total_catatan' => count($riwayat),
                'total_guru'    => count($gurus),
                'total_guest'   => count($guests),
                'total_aktif'   => count($active_players),
            ],
            'inputted_today'      => $this->Minisoccer_model->get_inputted_guru_ids_by_date(date('Y-m-d')),
            'inputted_today_keys' => $this->Minisoccer_model->get_inputted_player_keys_by_date(date('Y-m-d')),
        ];
    }

    public function liga()
    {
        $data = $this->_prepare_league_data();
        $this->load->view('minisoccer/liga', $data);
    }

    public function index()
    {
        $data = $this->_prepare_league_data();
        $data['title'] = 'Mini Soccer Guru & Guest';

        if ($data['is_logged_in']) {
            $this->load->view('head', $data);
            $this->load->view('minisoccer/index', $data);
            $this->load->view('footer', $data);
        } else {
            // Pengunjung publik / belum login otomatis melihat Landing Page I-League
            $this->load->view('minisoccer/liga', $data);
        }
    }

    public function simpan()
    {
        $target = $this->_redirect_target();
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menginput hasil Mini Soccer.');
            redirect($target);
            return;
        }
        if ($this->input->method() !== 'post') {
            redirect($target);
            return;
        }

        $tanggal = trim((string) $this->input->post('tanggal', TRUE)) ?: date('Y-m-d');
        $player_key = trim((string) $this->input->post('player_key', TRUE));
        $legacy_guru_id = (int) $this->input->post('guru_id');
        $jumlah_main = max(1, (int) $this->input->post('jumlah_main'));
        $jumlah_gol = max(0, (int) $this->input->post('jumlah_gol'));
        $hasil = strtolower(trim((string) $this->input->post('hasil', TRUE)));
        $catatan = trim((string) $this->input->post('catatan', TRUE));

        $guru_id = null;
        $guest_id = null;

        if ($player_key !== '' && strpos($player_key, ':') !== false) {
            list($ptype, $pid) = explode(':', $player_key, 2);
            $pid = (int) $pid;
            if ($ptype === 'guru' && $pid > 0) {
                $guru_id = $pid;
                $player_key = 'guru:' . $pid;
            } elseif ($ptype === 'guest' && $pid > 0) {
                $guest_row = $this->Minisoccer_model->find_guest_by_id($pid);
                if ($guest_row) {
                    $guest_id = $pid;
                    $player_key = 'guest:' . $pid;
                }
            }
        } elseif ($legacy_guru_id > 0) {
            $guru_id = $legacy_guru_id;
            $player_key = 'guru:' . $legacy_guru_id;
        }

        if (($guru_id === null && $guest_id === null) || !in_array($hasil, ['menang', 'seri', 'kalah'], true)) {
            $this->session->set_flashdata('error', 'Pilih Nama Pemain (Guru / Guest) dan Hasil Pertandingan (Menang/Seri/Kalah) dengan benar.');
            redirect($target);
            return;
        }

        $already_keys = $this->Minisoccer_model->get_inputted_player_keys_by_date($tanggal);
        if (in_array($player_key, $already_keys, true)) {
            $this->session->set_flashdata('error', 'Pemain tersebut sudah diinput pada tanggal ' . date('d/m/Y', strtotime($tanggal)) . '.');
            redirect($target);
            return;
        }

        $base_poin = ($hasil === 'menang') ? 3 : (($hasil === 'seri') ? 1 : 0);
        $poin = $base_poin * $jumlah_main;

        $this->Minisoccer_model->insert_match([
            'tanggal'     => $tanggal,
            'guru_id'     => $guru_id,
            'guest_id'    => $guest_id,
            'jumlah_main' => $jumlah_main,
            'jumlah_gol'  => $jumlah_gol,
            'hasil'       => $hasil,
            'poin'        => $poin,
            'catatan'     => $catatan ?: null,
            'created_by'  => (string) $this->session->userdata('username'),
        ]);

        $this->session->set_flashdata('success', 'Data main Mini Soccer berhasil disimpan (+' . $poin . ' poin).');
        redirect($target);
    }

    public function update()
    {
        $target = $this->_redirect_target();
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat mengubah catatan Mini Soccer.');
            redirect($target);
            return;
        }
        if ($this->input->method() !== 'post') {
            redirect($target);
            return;
        }

        $id = (int) $this->input->post('id');
        $existing = $this->Minisoccer_model->find_match_by_id($id);
        if (!$existing) {
            $this->session->set_flashdata('error', 'Catatan pertandingan tidak ditemukan.');
            redirect($target);
            return;
        }

        $tanggal = trim((string) $this->input->post('tanggal', TRUE)) ?: (string) $existing->tanggal;
        $player_key = trim((string) $this->input->post('player_key', TRUE));
        $jumlah_main = max(1, (int) $this->input->post('jumlah_main'));
        $jumlah_gol = max(0, (int) $this->input->post('jumlah_gol'));
        $hasil = strtolower(trim((string) $this->input->post('hasil', TRUE)));
        $catatan = trim((string) $this->input->post('catatan', TRUE));

        $guru_id = null;
        $guest_id = null;
        if ($player_key !== '' && strpos($player_key, ':') !== false) {
            list($ptype, $pid) = explode(':', $player_key, 2);
            $pid = (int) $pid;
            if ($ptype === 'guru' && $pid > 0) {
                $guru_id = $pid;
                $player_key = 'guru:' . $pid;
            } elseif ($ptype === 'guest' && $pid > 0) {
                $guest_row = $this->Minisoccer_model->find_guest_by_id($pid);
                if ($guest_row) {
                    $guest_id = $pid;
                    $player_key = 'guest:' . $pid;
                }
            }
        }

        if (($guru_id === null && $guest_id === null) || !in_array($hasil, ['menang', 'seri', 'kalah'], true)) {
            $this->session->set_flashdata('error', 'Pilih Nama Pemain dan Hasil Pertandingan dengan benar.');
            redirect($target);
            return;
        }

        $already_keys = $this->Minisoccer_model->get_inputted_player_keys_by_date($tanggal, $id);
        if (in_array($player_key, $already_keys, true)) {
            $this->session->set_flashdata('error', 'Pemain tersebut sudah memiliki catatan lain pada tanggal ' . date('d/m/Y', strtotime($tanggal)) . '.');
            redirect($target);
            return;
        }

        $base_poin = ($hasil === 'menang') ? 3 : (($hasil === 'seri') ? 1 : 0);
        $poin = $base_poin * $jumlah_main;

        $this->Minisoccer_model->update_match($id, [
            'tanggal'     => $tanggal,
            'guru_id'     => $guru_id,
            'guest_id'    => $guest_id,
            'jumlah_main' => $jumlah_main,
            'jumlah_gol'  => $jumlah_gol,
            'hasil'       => $hasil,
            'poin'        => $poin,
            'catatan'     => $catatan ?: null,
        ]);

        $this->session->set_flashdata('success', 'Catatan pertandingan berhasil diperbarui (+' . $poin . ' poin).');
        redirect($target);
    }

    public function simpan_guest()
    {
        $target = $this->_redirect_target();
        $is_ajax = $this->input->is_ajax_request() || strtolower((string) $this->input->post('ajax')) === '1';

        if (!$this->_is_admin()) {
            if ($is_ajax) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'Hanya Administrator yang dapat menambah pemain guest.'
                ]));
                return;
            }
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menambah pemain guest.');
            redirect($target);
            return;
        }

        if ($this->input->method() !== 'post') {
            redirect($target);
            return;
        }

        $nama = trim((string) $this->input->post('nama', TRUE));
        $keterangan = trim((string) $this->input->post('keterangan', TRUE));

        if ($nama === '' || mb_strlen($nama) < 2) {
            if ($is_ajax) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'Nama pemain guest minimal 2 karakter.'
                ]));
                return;
            }
            $this->session->set_flashdata('error', 'Nama pemain guest minimal 2 karakter.');
            redirect($target);
            return;
        }

        $existing = $this->Minisoccer_model->find_guest_by_name($nama);
        if ($existing) {
            if ((int) $existing->is_active === 0) {
                $this->Minisoccer_model->update_guest($existing->id, [
                    'is_active'  => 1,
                    'keterangan' => $keterangan !== '' ? $keterangan : $existing->keterangan,
                ]);
                if ($is_ajax) {
                    $this->output->set_content_type('application/json')->set_output(json_encode([
                        'status'     => 'success',
                        'message'    => 'Pemain guest diaktifkan kembali.',
                        'guest_id'   => (int) $existing->id,
                        'player_key' => 'guest:' . (int) $existing->id,
                        'nama'       => $existing->nama,
                        'keterangan' => $keterangan !== '' ? $keterangan : (string) ($existing->keterangan ?? ''),
                    ]));
                    return;
                }
                $this->session->set_flashdata('success', 'Pemain guest "' . $existing->nama . '" berhasil diaktifkan kembali.');
                redirect($target);
                return;
            }

            if ($is_ajax) {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Nama guest "' . $existing->nama . '" sudah terdaftar.'
                ]));
                return;
            }
            $this->session->set_flashdata('error', 'Nama guest "' . $existing->nama . '" sudah terdaftar.');
            redirect($target);
            return;
        }

        $new_id = $this->Minisoccer_model->insert_guest([
            'nama'       => $nama,
            'keterangan' => $keterangan !== '' ? $keterangan : null,
            'is_active'  => 1,
            'created_by' => (string) $this->session->userdata('username'),
        ]);

        if ($is_ajax) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status'     => 'success',
                'message'    => 'Pemain guest "' . $nama . '" berhasil ditambahkan.',
                'guest_id'   => (int) $new_id,
                'player_key' => 'guest:' . (int) $new_id,
                'nama'       => $nama,
                'keterangan' => $keterangan,
            ]));
            return;
        }

        $this->session->set_flashdata('success', 'Pemain guest "' . $nama . '" berhasil ditambahkan dan siap masuk klasemen.');
        redirect($target);
    }

    public function toggle_guest($id)
    {
        $target = $this->_redirect_target();
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat mengubah status guest.');
            redirect($target);
            return;
        }
        $gst = $this->Minisoccer_model->find_guest_by_id((int) $id);
        if (!$gst) {
            $this->session->set_flashdata('error', 'Data guest tidak ditemukan.');
            redirect($target);
            return;
        }
        $new_status = ((int) $gst->is_active === 1) ? 0 : 1;
        $this->Minisoccer_model->update_guest((int) $id, ['is_active' => $new_status]);
        $this->session->set_flashdata('success', 'Status guest "' . $gst->nama . '" diubah menjadi ' . ($new_status ? 'Aktif' : 'Nonaktif') . '.');
        redirect($target);
    }

    public function hapus_guest($id)
    {
        $target = $this->_redirect_target();
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menghapus pemain guest.');
            redirect($target);
            return;
        }
        $gst = $this->Minisoccer_model->find_guest_by_id((int) $id);
        if (!$gst) {
            $this->session->set_flashdata('error', 'Data guest tidak ditemukan.');
            redirect($target);
            return;
        }
        $action = $this->Minisoccer_model->delete_or_deactivate_guest((int) $id);
        if ($action === 'deactivated') {
            $this->session->set_flashdata('success', 'Guest "' . $gst->nama . '" dinonaktifkan (tidak dihapus permanen agar riwayat klasemen tetap terjaga).');
        } else {
            $this->session->set_flashdata('success', 'Guest "' . $gst->nama . '" berhasil dihapus.');
        }
        redirect($target);
    }

    public function get_guru_tersedia()
    {
        $tanggal = trim((string) $this->input->get('tanggal', TRUE)) ?: date('Y-m-d');
        $used_keys = $this->Minisoccer_model->get_inputted_player_keys_by_date($tanggal);
        $used_ids = $this->Minisoccer_model->get_inputted_guru_ids_by_date($tanggal);
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'used_keys' => $used_keys,
            'used_ids'  => $used_ids,
        ]));
    }

    public function hapus($id)
    {
        $target = $this->_redirect_target();
        if (!$this->_is_admin()) {
            $this->session->set_flashdata('error', 'Hanya Administrator yang dapat menghapus catatan Mini Soccer.');
            redirect($target);
            return;
        }
        $this->Minisoccer_model->delete_match((int) $id);
        $this->session->set_flashdata('success', 'Catatan pertandingan berhasil dihapus.');
        redirect($target);
    }
}
