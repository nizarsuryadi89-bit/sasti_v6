<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_ppp extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->model('Jadwal_model');
        $this->load->model('Ppp_model');
        date_default_timezone_set('Asia/Jakarta');

        // Dynamically resolve guru_id session variable if missing
        if (!$this->session->userdata('guru_id')) {
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
                $this->session->set_userdata('guru_id', $guru_id);
            }
        }
    }

    /** Only admins and accounts explicitly granted Poe Ibu access see this shortcut. */
    private function _can_access_poeibu()
    {
        $roles = [
            strtolower((string) $this->session->userdata('current_role')),
            strtolower((string) $this->session->userdata('level'))
        ];
        if (array_intersect($roles, ['admin', 'superadmin', 'administrator'])) {
            return true;
        }
        $user_id = (string) $this->session->userdata('user_id');
        $username = (string) $this->session->userdata('username');
        if ($user_id === '' && $username === '') {
            return false;
        }

        $has_grant = function ($url, $akses_users) use ($user_id, $username) {
            $path = trim((string) parse_url((string) $url, PHP_URL_PATH), '/');
            $segments = array_values(array_filter(explode('/', strtolower($path)), 'strlen'));
            $segments = array_values(array_filter($segments, function ($segment) {
                return $segment !== 'index.php';
            }));
            if (!in_array('poeibu', $segments, true)) return false;

            $grants = array_filter(array_map('trim', explode(',', (string) $akses_users)), 'strlen');
            return ($user_id !== '' && in_array($user_id, $grants, true))
                || ($username !== '' && in_array($username, $grants, true));
        };

        if ($this->db->table_exists('tbl_menu') && $this->db->field_exists('akses_users', 'tbl_menu')) {
            $menus = $this->db->select('url, akses_users')->where('is_active', 1)->get('tbl_menu')->result();
            foreach ($menus as $menu) {
                if ($has_grant($menu->url, $menu->akses_users)) return true;
            }
        }

        if ($this->db->table_exists('tbl_submenu') && $this->db->field_exists('akses_users', 'tbl_submenu')) {
            $submenus = $this->db->select('sm.url, sm.akses_users')
                ->from('tbl_submenu sm')
                ->join('tbl_menu m', 'm.id = sm.menu_id', 'inner')
                ->where('m.is_active', 1)
                ->where('sm.is_active', 1)
                ->get()->result();
            foreach ($submenus as $submenu) {
                if ($has_grant($submenu->url, $submenu->akses_users)) return true;
            }
        }

        return false;
    }

    public function index()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $username = $this->session->userdata('username');

        $is_admin = in_array($current_role, ['admin', 'superadmin', 'administrator']);

        $guru_id = $this->session->userdata('guru_id');
        if (!$is_admin && empty($guru_id)) {
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
                $this->session->set_userdata('guru_id', $guru_id);
            } else {
                $guru_id = -1;
            }
        }

        $this->db->select('j.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');

        // Filter mapel PPP
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();

        if (!$is_admin) {
            $this->db->where('j.guru_id', $guru_id);
        }

        $data['jadwal_ppp'] = $this->db->get()->result();
        $data['is_admin'] = $is_admin;
        $data['current_role'] = $current_role;
        $data['can_access_poeibu'] = $this->_can_access_poeibu();

        $this->load->view('head', $data);
        $this->load->view('ppp/index', $data);
        $this->load->view('footer');
    }

    public function monitoring()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator', 'kepsek', 'operator', 'guru', 'piket'])) {
            show_404();
        }

        $tanggal_ini = $this->input->get('tanggal');
        if (empty($tanggal_ini)) {
            $tanggal_ini = date('Y-m-d');
        }

        $hari_ini_en = date('l', strtotime($tanggal_ini));
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $data['hari_ini'] = $hari_map[$hari_ini_en];
        $data['tanggal_ini'] = $tanggal_ini;

        // 1. Dapatkan map siswa yang tertahan di piket / kesiangan hari ini (berhak MBG)
        $piket_map = $this->_get_piket_kesiangan_map($tanggal_ini);

        // 2. Query jadwal kegiatan PPP hari ini
        $this->db->select('j.id as jadwal_id, j.rombel_id, r.rombel_nama, g.guru_namalengkap as nama_guru, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "' . $tanggal_ini . '") as sudah_input');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();
        $this->db->where('j.hari', $data['hari_ini']);

        $monitoring = $this->db->get()->result();

        // 3. Ambil data siswa aktif untuk seluruh rombel yang ada pada jadwal
        $rombel_ids = array_unique(array_filter(array_column($monitoring, 'rombel_id')));
        $siswa_by_rombel = [];
        if (!empty($rombel_ids)) {
            $this->db->select('nim, nama, jenis_kelamin, rombel_id');
            $this->db->where_in('rombel_id', $rombel_ids);
            $this->db->where('status', '1');
            $this->db->order_by('nama', 'ASC');
            $res_siswa = $this->db->get('tbl_siswa')->result_array();
            foreach ($res_siswa as $s) {
                $siswa_by_rombel[$s['rombel_id']][] = $s;
            }
        }

        // 4. Ambil data absensi PPP untuk jadwal-jadwal hari ini
        $jadwal_ids = array_unique(array_filter(array_column($monitoring, 'jadwal_id')));
        $abs_by_jadwal = [];
        if (!empty($jadwal_ids)) {
            $this->db->select('jadwal_id, siswa_nim, status');
            $this->db->where('tanggal', $tanggal_ini);
            $this->db->where_in('jadwal_id', $jadwal_ids);
            $res_abs = $this->db->get('tbl_absensi_ppp')->result_array();
            foreach ($res_abs as $a) {
                $abs_by_jadwal[$a['jadwal_id']][$a['siswa_nim']] = $a['status'];
            }
        }

        // 5. Kalkulasi MBG per kelas dan grand total seluruh sekolah
        $grand_total_siswa = 0;
        $grand_hadir_ppp = 0;
        $grand_tertahan_piket = 0;
        $grand_total_mbg = 0;
        $grand_tidak_hadir = 0;
        $grand_sudah_input = 0;
        $grand_belum_input = 0;

        foreach ($monitoring as $m) {
            $students = isset($siswa_by_rombel[$m->rombel_id]) ? $siswa_by_rombel[$m->rombel_id] : [];
            $abs_map = isset($abs_by_jadwal[$m->jadwal_id]) ? $abs_by_jadwal[$m->jadwal_id] : [];

            $hadir_ppp = 0;
            $tertahan_piket = 0;
            $tidak_hadir = 0;
            $detail_siswa = [];

            foreach ($students as $s) {
                $nim = $s['nim'];
                $status_ppp = isset($abs_map[$nim]) ? $abs_map[$nim] : null;
                $catatan_piket = isset($piket_map[$nim]) ? $piket_map[$nim] : null;

                $is_mbg = false;
                $kategori_mbg = 'tidak_hadir';

                if ($status_ppp === 'Hadir') {
                    $hadir_ppp++;
                    $is_mbg = true;
                    $kategori_mbg = 'hadir_ppp';
                } elseif (!empty($catatan_piket)) {
                    // Siswa di PPP 'Tidak Hadir' atau belum diabsen, tetapi tercatat di piket kesiangan -> hadir sekolah & berhak MBG
                    $tertahan_piket++;
                    $is_mbg = true;
                    $kategori_mbg = 'tertahan_piket';
                } else {
                    $tidak_hadir++;
                    $is_mbg = false;
                    $kategori_mbg = 'tidak_hadir';
                }

                $detail_siswa[] = [
                    'nim' => $nim,
                    'nama' => $s['nama'],
                    'jenis_kelamin' => $s['jenis_kelamin'],
                    'status_ppp' => $status_ppp,
                    'catatan_piket' => $catatan_piket,
                    'is_mbg' => $is_mbg,
                    'kategori_mbg' => $kategori_mbg
                ];
            }

            $total_mbg = $hadir_ppp + $tertahan_piket;
            $m->total_siswa = count($students);
            $m->hadir_ppp = $hadir_ppp;
            $m->tertahan_piket = $tertahan_piket;
            $m->total_mbg = $total_mbg;
            $m->tidak_hadir = $tidak_hadir;
            $m->detail_siswa = $detail_siswa;

            if ($m->sudah_input > 0) {
                $grand_sudah_input++;
            } else {
                $grand_belum_input++;
            }

            $grand_total_siswa += $m->total_siswa;
            $grand_hadir_ppp += $hadir_ppp;
            $grand_tertahan_piket += $tertahan_piket;
            $grand_total_mbg += $total_mbg;
            $grand_tidak_hadir += $tidak_hadir;
        }

        // Urutkan kelas berdasarkan tingkat X, XI, XII
        usort($monitoring, function ($a, $b) {
            $get_weight = function ($nama) {
                if (strpos($nama, 'XII') === 0)
                    return 3;
                if (strpos($nama, 'XI') === 0)
                    return 2;
                if (strpos($nama, 'X') === 0)
                    return 1;
                return 99; // others
            };

            $wA = $get_weight($a->rombel_nama);
            $wB = $get_weight($b->rombel_nama);

            if ($wA != $wB) {
                return $wA - $wB;
            }

            preg_match('/[-\s]+(\d+)/', $a->rombel_nama, $mA);
            preg_match('/[-\s]+(\d+)/', $b->rombel_nama, $mB);

            $numA = isset($mA[1]) ? (int) $mA[1] : 0;
            $numB = isset($mB[1]) ? (int) $mB[1] : 0;

            if ($numA != $numB && $numA > 0 && $numB > 0) {
                return $numA - $numB;
            }

            return strcmp($a->rombel_nama, $b->rombel_nama);
        });

        $data['monitoring_hari_ini'] = $monitoring;
        $data['grand_total_siswa'] = $grand_total_siswa;
        $data['grand_hadir_ppp'] = $grand_hadir_ppp;
        $data['grand_tertahan_piket'] = $grand_tertahan_piket;
        $data['grand_total_mbg'] = $grand_total_mbg;
        $data['grand_tidak_hadir'] = $grand_tidak_hadir;
        $data['grand_sudah_input'] = $grand_sudah_input;
        $data['grand_belum_input'] = $grand_belum_input;
        $data['persen_mbg'] = $grand_total_siswa > 0 ? round(($grand_total_mbg / $grand_total_siswa) * 100, 1) : 0;
        $data['persen_input'] = count($monitoring) > 0 ? round(($grand_sudah_input / count($monitoring)) * 100, 1) : 0;

        $this->load->view('head', $data);
        $this->load->view('ppp/monitoring', $data);
        $this->load->view('footer');
    }

    private function _get_piket_kesiangan_map($tanggal)
    {
        $piket_map = [];

        // 1. Ambil ID jenis pelanggaran yang terkait keterlambatan / kesiangan
        $res_viol = $this->db->select('pelanggaran_id')
            ->group_start()
                ->like('pelanggaran_nama', 'terlambat masuk')
                ->or_like('pelanggaran_nama', 'terlambat kurang')
                ->or_like('pelanggaran_nama', 'terlambat lebih')
                ->or_like('pelanggaran_nama', 'kesiangan')
            ->group_end()
            ->get('tbl_pelanggaran')->result_array();

        $viol_ids = !empty($res_viol) ? array_map('intval', array_column($res_viol, 'pelanggaran_id')) : [53, 111, 112];

        // 2. Ambil catatan siswa di tbl_pelanggaran_siswa
        if (!empty($viol_ids)) {
            $this->db->select('ps.nim, p.pelanggaran_nama');
            $this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id');
            $this->db->where('ps.pelanggaran_tgl', $tanggal);
            $this->db->where_in('ps.pelanggaran_id', $viol_ids);
            $res1 = $this->db->get('tbl_pelanggaran_siswa ps')->result_array();
            foreach ($res1 as $r) {
                $piket_map[$r['nim']] = $r['pelanggaran_nama'];
            }
        }

        // 3. Ambil catatan absensi_siswa dengan keterangan kesiangan / dispensasi / hadir
        $this->db->select('nim, keterangan');
        $this->db->where('tanggal', $tanggal);
        $this->db->where_in('keterangan', ['kesiangan', 'dispensasi', 'hadir']);
        $res2 = $this->db->get('absensi_siswa')->result_array();
        foreach ($res2 as $r) {
            if (!isset($piket_map[$r['nim']])) {
                $piket_map[$r['nim']] = 'Piket: ' . ucfirst($r['keterangan']);
            }
        }

        // 4. Ambil catatan tbl_piket_siswa_absen (catatan piket guru dengan kata kunci terlambat/kesiangan/dispensasi)
        $this->db->select('nim, keterangan');
        $this->db->where('tanggal', $tanggal);
        $this->db->group_start()
            ->like('keterangan', 'terlambat')
            ->or_like('keterangan', 'kesiangan')
            ->or_like('keterangan', 'dispensasi')
        ->group_end();
        $res3 = $this->db->get('tbl_piket_siswa_absen')->result_array();
        foreach ($res3 as $r) {
            if (!isset($piket_map[$r['nim']])) {
                $piket_map[$r['nim']] = 'Piket: ' . ucfirst($r['keterangan']);
            }
        }

        return $piket_map;
    }

    public function kelola($jadwal_id)
    {
        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            show_404();
        }

        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $is_admin = in_array($current_role, ['admin', 'superadmin', 'administrator']);

        $guru_id = $this->session->userdata('guru_id');
        if (!$is_admin && empty($guru_id)) {
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
                $this->session->set_userdata('guru_id', $guru_id);
            }
        }

        // If not admin, check if this schedule belongs to the teacher
        if (!$is_admin && $jadwal->guru_id != $guru_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk mengelola jadwal kelas ini.');
            redirect('absensi_ppp');
            return;
        }

        $tanggal = ($is_admin && $this->input->get('tanggal')) ? $this->input->get('tanggal') : date('Y-m-d');

        $data['jadwal'] = $jadwal;
        $data['tanggal'] = $tanggal;
        $data['can_access_poeibu'] = $this->_can_access_poeibu();

        // Get students directly from tbl_siswa based on rombel_id
        $this->db->select('s.nama, s.nim, s.jenis_kelamin, s.foto, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('s.rombel_id', $jadwal->rombel_id);
        $this->db->where('s.status', '1');
        $this->db->order_by('s.nama', 'ASC');
        $data['siswa'] = $this->db->get()->result();

        // Get absensi
        $data['absensi'] = $this->Ppp_model->get_absensi($jadwal_id, $tanggal);

        // Get jurnal
        $data['jurnal'] = $this->Ppp_model->get_jurnal($jadwal_id, $tanggal);

        // Determine day name for journal logic
        $day_number = date('N', strtotime($tanggal)); // 1 (Mon) - 7 (Sun)
        $data['day_number'] = $day_number;

        // Fetch appearance violations for "Kelengkapan" check
        $this->db->group_start()
            ->like('pelanggaran_nama', 'seragam')
            ->or_like('pelanggaran_nama', 'baju')
            ->or_like('pelanggaran_nama', 'sepatu')
            ->or_like('pelanggaran_nama', 'atribut')
            ->or_like('pelanggaran_nama', 'lengkap')
            ->or_like('pelanggaran_nama', 'dasi')
            ->or_like('pelanggaran_nama', 'topi')
            ->or_like('pelanggaran_nama', 'rambut')
            ->or_like('pelanggaran_nama', 'make up')
            ->or_like('pelanggaran_nama', 'kalung')
            ->or_like('pelanggaran_nama', 'gelang')
            ->or_like('pelanggaran_nama', 'cincin')
            ->group_end();
        $this->db->order_by('pelanggaran_nama', 'ASC');
        $data['list_pelanggaran'] = $this->db->get('tbl_pelanggaran')->result();

        // Fetch recorded students for completeness today
        $this->db->select('nim');
        $this->db->where('pelanggaran_tgl', $tanggal);
        $this->db->group_start()
            ->where('keterangan', 'Dilaporkan dari Pengecekan Kelengkapan PPP')
            ->or_where('keterangan', 'Dilaporkan dari Pengecekan Kelengkapan KBM')
            ->group_end();
        $recorded = $this->db->get('tbl_pelanggaran_siswa')->result_array();

        $data['recorded_kelengkapan'] = array_column($recorded, 'nim');

        // Fetch jadwal tadarus
        $data['jadwal_tadarus'] = $this->Ppp_model->get_jadwal_tadarus($tanggal);

        // Fetch piket kesiangan map (indikator siswa terlambat/tertahan di piket yang berhak MBG)
        $data['piket_kesiangan_map'] = $this->_get_piket_kesiangan_map($tanggal);

        // Fetch data akumulasi Poe Ibu kelas pada jadwal & tanggal ini
        $this->load->model('Poeibu_model');
        $data['poeibu_kelas'] = $this->Poeibu_model->get_setoran_kelas($jadwal_id, $tanggal);

        $this->load->view('head', $data);
        $this->load->view('ppp/kelola', $data);
        $this->load->view('footer');
    }

    public function simpan_absen()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $tanggal = $this->input->post('tanggal');
        $nim_status = $this->input->post('absensi'); // array: nim => status
        $poeibu_jml = (int) $this->input->post('poeibu_jumlah_siswa');
        $poeibu_nom = $this->input->post('poeibu_total_nominal');
        $poeibu_ket = (string) $this->input->post('poeibu_keterangan', true);

        if ($this->Ppp_model->simpan_absensi($jadwal_id, $tanggal, $nim_status)) {
            // Simpan akumulasi Gerakan Rereongan Poe Ibu per kelas bersamaan dengan absensi PPP
            $this->load->model('Poeibu_model');
            $jadwal_row = $this->db->select('rombel_id, guru_id')->where('id', (int) $jadwal_id)->get('tbl_jadwal')->row();
            $rombel_id = $jadwal_row ? (int) $jadwal_row->rombel_id : 0;
            $guru_id = $jadwal_row ? (int) $jadwal_row->guru_id : (int) $this->session->userdata('guru_id');
            $poeibu_res = $this->Poeibu_model->simpan_setoran_kelas(
                $jadwal_id,
                $rombel_id,
                $guru_id,
                $tanggal,
                $poeibu_jml,
                $poeibu_nom,
                $poeibu_ket
            );

            // Otomatis tandai guru hadir (status: masuk) di Monitoring KBM
            $this->load->model('Kbm_model');
            $this->Kbm_model->sync_single_jadwal($jadwal_id, $tanggal);
            $msg = 'Absensi PPP berhasil disimpan.';
            if (!empty($poeibu_res['total_nominal'])) {
                $msg .= ' Akumulasi Poe Ibu kelas: Rp ' . number_format($poeibu_res['total_nominal'], 0, ',', '.') . ($poeibu_res['jumlah_siswa_ikut'] > 0 ? ' (' . $poeibu_res['jumlah_siswa_ikut'] . ' siswa).' : '.');
            }
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan absensi PPP.');
        }
        redirect('absensi_ppp/kelola/' . $jadwal_id . '?tanggal=' . $tanggal);
    }

    public function simpan_jurnal()
    {
        $guru_id = $this->session->userdata('guru_id');

        // Fallback 1: Resolve from username/NIP session
        if (empty($guru_id)) {
            $username = $this->session->userdata('username');
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $guru_id = $guru['guru_id'];
                $this->session->set_userdata('guru_id', $guru_id);
            }
        }

        // Fallback 2: Resolve from tbl_jadwal (schedule)
        if (empty($guru_id)) {
            $jadwal_id = $this->input->post('jadwal_id');
            $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
            if ($jadwal) {
                $guru_id = $jadwal->guru_id;
            }
        }

        $data = [
            'jadwal_id' => $this->input->post('jadwal_id'),
            'tanggal' => $this->input->post('tanggal'),
            'guru_id' => $guru_id,
            'membaca_alquran' => $this->input->post('membaca_alquran') ? 1 : 0,
            'senam' => $this->input->post('senam') ? 1 : 0,
            'sarapan' => $this->input->post('sarapan') ? 1 : 0,
            'shalat_dhuha' => $this->input->post('shalat_dhuha') ? 1 : 0,
            'pengajian' => $this->input->post('pengajian') ? 1 : 0,
            'berseka' => $this->input->post('berseka') ? 1 : 0,
        ];

        if ($this->Ppp_model->simpan_jurnal($data)) {
            // Otomatis tandai guru hadir (status: masuk) di Monitoring KBM
            $this->load->model('Kbm_model');
            $this->Kbm_model->sync_single_jadwal($data['jadwal_id'], $data['tanggal']);
            $this->session->set_flashdata('success', 'Jurnal PPP berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan Jurnal PPP.');
        }
        redirect('absensi_ppp/kelola/' . $data['jadwal_id'] . '?tanggal=' . $data['tanggal']);
    }

    public function rekap_ranking()
    {
        $limit = 50; // Top 50
        $data['terajin'] = $this->Ppp_model->get_ranking_terajin($limit);
        $data['termalas'] = $this->Ppp_model->get_ranking_termalas($limit);

        $this->load->view('head', $data);
        $this->load->view('ppp/ranking', $data);
        $this->load->view('footer');
    }

    private function _ensure_mapel_ppp()
    {
        $this->db->like('nama_mapel', 'Pembiasaan Positif Pagi');
        $this->db->or_like('nama_mapel', 'PPP');
        $mapel = $this->db->get('tbl_mapel')->row();

        if ($mapel) {
            return $mapel->id;
        } else {
            $this->db->insert('tbl_mapel', [
                'nama_mapel' => 'Pembiasaan Positif Pagi (PPP)',
                'kode_mapel' => 'PPP'
            ]);
            return $this->db->insert_id();
        }
    }

    public function penugasan()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator'])) {
            show_404();
        }

        $data['mapel_id'] = $this->_ensure_mapel_ppp();

        // Ambil semua rombel aktif
        $this->db->select('r.*');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran t', 'r.tahun_id = t.tahun_id');
        $this->db->where('t.status', 'Aktif');
        $rombel_list = $this->db->get()->result();

        // Custom sort by roman numeral then number
        usort($rombel_list, function ($a, $b) {
            $get_weight = function ($nama) {
                if (strpos($nama, 'XII') === 0)
                    return 3;
                if (strpos($nama, 'XI') === 0)
                    return 2;
                if (strpos($nama, 'X') === 0)
                    return 1;
                return 99; // others
            };

            $wA = $get_weight($a->rombel_nama);
            $wB = $get_weight($b->rombel_nama);

            if ($wA != $wB) {
                return $wA - $wB;
            }

            preg_match('/[-\s]+(\d+)/', $a->rombel_nama, $mA);
            preg_match('/[-\s]+(\d+)/', $b->rombel_nama, $mB);

            $numA = isset($mA[1]) ? (int) $mA[1] : 0;
            $numB = isset($mB[1]) ? (int) $mB[1] : 0;

            if ($numA != $numB && $numA > 0 && $numB > 0) {
                return $numA - $numB;
            }

            return strcmp($a->rombel_nama, $b->rombel_nama);
        });

        $data['rombel'] = $rombel_list;

        // Ambil daftar guru
        $this->db->select('guru_id, guru_namalengkap as nama');
        $this->db->order_by('guru_namalengkap', 'asc');
        $data['guru'] = $this->db->get('tbl_guru')->result();

        // Ambil jadwal PPP yang sudah ada
        $this->db->where('mapel_id', $data['mapel_id']);
        $jadwal_raw = $this->db->get('tbl_jadwal')->result();

        // Mapping jadwal: $jadwal[rombel_id][hari] = guru_id
        $data['jadwal_ppp'] = [];
        foreach ($jadwal_raw as $j) {
            $data['jadwal_ppp'][$j->rombel_id][strtolower($j->hari)] = $j->guru_id;
        }

        $this->load->view('head', $data);
        $this->load->view('ppp/penugasan', $data);
        $this->load->view('footer');
    }

    public function simpan_penugasan()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator'])) {
            show_404();
        }

        $mapel_id = $this->input->post('mapel_id');
        $penugasan = $this->input->post('guru'); // array: rombel_id => [hari => guru_id]

        $hari_valid = ['selasa', 'rabu', 'kamis', 'jumat'];

        $this->db->trans_start();

        foreach ($penugasan as $rombel_id => $hari_guru) {
            foreach ($hari_valid as $hari) {
                $guru_id = isset($hari_guru[$hari]) ? $hari_guru[$hari] : '';

                // Cari jadwal yg sudah ada
                $this->db->where('mapel_id', $mapel_id);
                $this->db->where('rombel_id', $rombel_id);
                $this->db->where('hari', ucfirst($hari));
                $existing = $this->db->get('tbl_jadwal')->row();

                if (!empty($guru_id)) {
                    if ($existing) {
                        $this->db->where('id', $existing->id);
                        $this->db->update('tbl_jadwal', ['guru_id' => $guru_id]);
                    } else {
                        // Insert new jadwal
                        // Kita beri default jam mulai
                        $this->db->insert('tbl_jadwal', [
                            'mapel_id' => $mapel_id,
                            'rombel_id' => $rombel_id,
                            'guru_id' => $guru_id,
                            'hari' => ucfirst($hari),
                            'jam_mulai' => '07:00',
                            'jam_selesai' => '07:30'
                        ]);
                    }
                } else {
                    // Jika dikosongkan, hapus jadwal jika ada
                    if ($existing) {
                        $this->db->where('id', $existing->id);
                        $this->db->delete('tbl_jadwal');
                    }
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            $this->session->set_flashdata('success', 'Penugasan Jadwal PPP berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan penugasan.');
        }

        redirect('absensi_ppp/penugasan');
    }

    public function ajax_simpan_pelanggaran_absen()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $nim = $this->input->post('nim');
        $pelanggaran_ids = $this->input->post('pelanggaran_ids'); // array
        $tanggal = $this->input->post('tanggal');

        if (empty($nim) || empty($pelanggaran_ids)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            return;
        }

        $this->load->model('Pelanggaran_model');

        $guru_nip = $this->session->userdata('username');
        if (empty($guru_nip)) {
            $guru_nip = $this->session->userdata('user_id'); // fallback
        }
        if (empty($guru_nip)) {
            $guru_nip = 'SYSTEM';
        }

        foreach ($pelanggaran_ids as $pid) {
            // Cek apakah sudah diinput di hari yang sama
            $exists = $this->db->where('nim', $nim)
                ->where('pelanggaran_id', $pid)
                ->where('pelanggaran_tgl', $tanggal)
                ->count_all_results('tbl_pelanggaran_siswa');
            if ($exists > 0)
                continue;

            $type = $this->db->where('pelanggaran_id', $pid)->get('tbl_pelanggaran')->row();
            if (!$type)
                continue;

            $repetition = $this->Pelanggaran_model->count_violation_repetition($nim, $pid);
            $next_repetition = $repetition + 1;

            if ($next_repetition == 1) {
                $final_point = $type->point_1;
            } elseif ($next_repetition == 2) {
                $final_point = $type->point_2;
            } else {
                $final_point = $type->point_3;
            }

            $data = [
                'nim' => $nim,
                'pelanggaran_id' => $pid,
                'pelanggaran_tgl' => $tanggal,
                'pelanggaran_point' => $final_point,
                'keterangan' => 'Dilaporkan dari Pengecekan Kelengkapan PPP',
                'guru_nip' => $guru_nip,
                'update_data' => date('Y-m-d H:i:s')
            ];
            $this->Pelanggaran_model->insert_pelanggaran_siswa($data);
        }

        echo json_encode(['status' => 'success', 'message' => 'Berhasil dicatat']);
    }

    public function rekap_kehadiran()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator', 'kepsek'])) {
            show_404();
        }

        // Ambil semua rombel aktif
        $this->db->select('r.*');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran t', 'r.tahun_id = t.tahun_id');
        $this->db->where('t.status', 'Aktif');
        $rombel_list = $this->db->get()->result();

        // Custom sort by roman numeral then number
        usort($rombel_list, function ($a, $b) {
            $partsA = explode(' ', $a->rombel_nama);
            $partsB = explode(' ', $b->rombel_nama);
            $romanA = $partsA[0];
            $romanB = $partsB[0];
            $numA = isset($partsA[1]) ? (int) $partsA[1] : 0;
            $numB = isset($partsB[1]) ? (int) $partsB[1] : 0;

            $val = ['X' => 10, 'XI' => 11, 'XII' => 12];
            $vA = isset($val[$romanA]) ? $val[$romanA] : 0;
            $vB = isset($val[$romanB]) ? $val[$romanB] : 0;

            if ($vA == $vB) {
                return $numA - $numB;
            }
            return $vA - $vB;
        });

        $data['rombel_list'] = $rombel_list;

        $rombel_id = $this->input->get('rombel_id');
        if ($rombel_id) {
            $data['rekap'] = $this->Ppp_model->get_rekap_kehadiran_kelas($rombel_id);
            $data['rombel_terpilih'] = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        } else {
            $data['rekap'] = [];
            $data['rombel_terpilih'] = null;
        }

        $this->load->view('head', $data);
        $this->load->view('ppp/rekap_kehadiran', $data);
        $this->load->view('footer');
    }

    public function jadwal_tadarus()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator'])) {
            show_404();
        }

        $data['jadwal_tadarus'] = $this->Ppp_model->get_all_jadwal_tadarus();

        // Fetch Surat List dari API menggunakan PHP untuk menghindari masalah CORS/Browser
        $surat_list = [];
        $api_url = 'https://equran.id/api/v2/surat';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $decoded = json_decode($response, true);
            if (isset($decoded['code']) && $decoded['code'] == 200) {
                $surat_list = $decoded['data'];
            }
        }
        $data['surat_list'] = $surat_list;

        $this->load->view('head', $data);
        $this->load->view('ppp/jadwal_tadarus', $data);
        $this->load->view('footer');
    }

    public function simpan_jadwal_tadarus()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator'])) {
            show_404();
        }

        $data = [
            'id' => $this->input->post('id'),
            'tanggal' => $this->input->post('tanggal'),
            'surat' => $this->input->post('surat'),
            'ayat' => $this->input->post('ayat')
        ];

        // Cek jika tanggal sudah ada (untuk insert baru)
        if (empty($data['id'])) {
            $existing = $this->db->get_where('tbl_jadwal_tadarus', ['tanggal' => $data['tanggal']])->row();
            if ($existing) {
                $this->session->set_flashdata('error', 'Jadwal tadarus untuk tanggal tersebut sudah ada.');
                redirect('absensi_ppp/jadwal_tadarus');
                return;
            }
        }

        if ($this->Ppp_model->simpan_jadwal_tadarus($data)) {
            $this->session->set_flashdata('success', 'Jadwal Tadarus berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan Jadwal Tadarus.');
        }

        redirect('absensi_ppp/jadwal_tadarus');
    }

    public function hapus_jadwal_tadarus($id)
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator'])) {
            show_404();
        }

        if ($this->Ppp_model->hapus_jadwal_tadarus($id)) {
            $this->session->set_flashdata('success', 'Jadwal Tadarus berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus Jadwal Tadarus.');
        }

        redirect('absensi_ppp/jadwal_tadarus');
    }

    public function kalender_siswa()
    {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            show_404();
        }

        $nim = $this->session->userdata('username');

        $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
        if (!$siswa) {
            redirect('dashboard');
        }

        $data['absensi'] = $this->Ppp_model->get_absensi_siswa($nim);

        $hadir_count = 0;
        $total = count($data['absensi']);
        foreach ($data['absensi'] as $a) {
            if ($a['status'] == 'Hadir')
                $hadir_count++;
        }
        $data['hadir_count'] = $hadir_count;
        $data['total'] = $total;

        // Pass data for SOP
        $tanggal_hari_ini = date('Y-m-d');
        $data['day_number'] = date('N', strtotime($tanggal_hari_ini));
        $data['jadwal_tadarus'] = $this->Ppp_model->get_jadwal_tadarus($tanggal_hari_ini);

        $this->load->view('head');
        $this->load->view('ppp/kalender_siswa', $data);
        $this->load->view('footer');
    }
}
