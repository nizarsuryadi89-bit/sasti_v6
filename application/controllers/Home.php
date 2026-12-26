<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Pelanggaran_model $Pelanggaran_model
 * @property Guru_model $Guru_model
 * @property Pilketos_model $Pilketos_model
 * @property Siswa_model $Siswa_model
 * @property Sekolah_model $Sekolah_model
 * @property Pengumuman_model $Pengumuman_model
 * @property Jurnal_ramadhan_model $Jurnal_ramadhan_model
 * @property Emoney_model $Emoney_model
 * @property Nilai_model $Nilai_model
 */
class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$user_id = $this->session->userdata('user_id');
		if (!$user_id) {
			redirect('auth');
		}
		date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
	}

    public function switch_child($nim) {
        if ($this->session->userdata('level') == 'orangtua') {
            $this->session->set_userdata('active_anak', $nim);
        }
        redirect('home');
    }

    public function index()
	{
		$user_id = $this->session->userdata('user_id');
		$base_level = $this->session->userdata('level');
		$current_role = $this->session->userdata('current_role') ?: $base_level;
		$username = $this->session->userdata('username');

		$roles = (array) $this->session->userdata('roles');
		$is_kepsek_session = ($current_role == 'kepsek' || $base_level == 'kepsek' || (bool)$this->session->userdata('is_kepsek'));

		// Jika sesi Kepala Sekolah: bersihkan guru_umum jika kepsek tidak mengajar
		if ($is_kepsek_session) {
			$this->load->model('Guru_model');
			$guru_check = $this->Guru_model->get_guru_by_nip($username);
			$has_teaching = !empty($guru_check['guru_mapel']) && strtolower(trim($guru_check['guru_mapel'])) !== 'kepala sekolah';
			if (!$has_teaching) {
				$roles = array_diff($roles, ['guru_umum', 'guru']);
				$roles = array_values(array_unique($roles));
				if (empty($roles)) {
					$roles = ['kepsek'];
				}
				$this->session->set_userdata('roles', $roles);
				$this->session->set_userdata('current_role', 'kepsek');
				$this->session->set_userdata('is_kepsek', true);
			}
			redirect('kepsek');
			return;
		}

		// Jika guru memiliki role guru_umum dan belum beralih secara manual via switch_role pada sesi ini,
		// pastikan peran aktif dan posisi pertama adalah guru_umum
		$has_guru_role = in_array('guru_umum', $roles) || in_array('guru', $roles) || $base_level == 'guru';
		$is_guru_session = !empty($has_guru_role);
		if ($has_guru_role && !$this->session->userdata('has_switched_role')) {
			if (!in_array('guru_umum', $roles)) {
				$roles[] = 'guru_umum';
			}
			$roles = array_diff($roles, ['guru_umum', 'guru']);
			array_unshift($roles, 'guru_umum');
			$roles = array_values(array_unique($roles));

			$current_role = 'guru_umum';
			$this->session->set_userdata('roles', $roles);
			$this->session->set_userdata('current_role', 'guru_umum');
			$this->session->unset_userdata('is_kepsek');
		}

		// Handle role redirects jika sedang aktif dalam peran khusus
		if ($current_role == 'walikelas') {
			redirect('walikelas');
			return;
		} elseif ($current_role == 'pembina') {
			redirect('ekskul');
			return;
		} elseif (in_array($current_role, ['admin_sarpras', 'petugas_sarpras', 'viewer_sarpras'])) {
			redirect('sarpras');
			return;
		} elseif ($current_role == 'kepsek') {
			redirect('kepsek');
			return;
		}

		// Handle redirect langsung ke Dashboard Kepala Sekolah (Hanya untuk akun Kepala Sekolah murni / peran kepsek)
		if (!$is_guru_session && (!$this->input->get('view') || $this->input->get('view') !== 'admin')) {
			$is_kepsek_home = ($current_role == 'kepsek' || $base_level == 'kepsek');
			if (!$is_kepsek_home && !empty($username) && strtolower($username) == 'kepsek') {
				$is_kepsek_home = true;
			}
			if ($is_kepsek_home) {
				$this->session->set_userdata('is_kepsek', true);
				$this->session->set_userdata('current_role', 'kepsek');
				redirect('kepsek');
				return;
			}
		}

		// Normalisasi peran aktif: guru_umum dipetakan sebagai guru
		$effective_level = $current_role;
		if ($effective_level == 'guru_umum') {
			$effective_level = 'guru';
		} elseif ($effective_level == 'admin') {
			$effective_level = 'administrator';
		}

		$this->load->model(['Pelanggaran_model', 'Guru_model', 'Pilketos_model', 'Siswa_model', 'Sekolah_model', 'Pengumuman_model']);

		// Dashboard Mode & Ramadhan Settings
		$sekolah_info = $this->Sekolah_model->get_sekolah_data()->row();
		$dashboard_mode = $sekolah_info->dashboard_mode ?? 'default';
		$ramadhan_start = $sekolah_info->ramadhan_start ?? null;
		$ramadhan_end = $sekolah_info->ramadhan_end ?? null;
		$today = date('Y-m-d');

		$is_ramadhan = ($dashboard_mode == 'ramadhan') ||
			($ramadhan_start && $ramadhan_end && $today >= $ramadhan_start && $today <= $ramadhan_end);

		$tahun_list = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->result();
        $active_tahun = null;
        foreach ($tahun_list as $t) {
            if ($t->status == 'aktif') {
                $active_tahun = $t;
                break;
            }
        }
        $selected_tahun_id = $this->input->get('tahun_id') ?: ($active_tahun ? $active_tahun->tahun_id : null);
        
        $selected_tahun = null;
        foreach ($tahun_list as $t) {
            if ($t->tahun_id == $selected_tahun_id) {
                $selected_tahun = $t;
                break;
            }
        }

        $start_year = date('Y');
        $end_year = date('Y');
        if ($selected_tahun) {
            preg_match_all('/(\d{4})/', $selected_tahun->tahun_ajaran, $matches);
            if (!empty($matches[0][0])) $start_year = $matches[0][0];
            if (!empty($matches[0][1])) $end_year = $matches[0][1];
            else $end_year = $start_year;
        }

        $start_date = $start_year . '-07-01';
        $end_date = $end_year . '-06-30';

        // Keep $tanggal for backwards compatibility in other roles
		$tanggal = $this->input->get('tanggal') ?: $start_year;

		$data = [
			'judul' => 'Dashboard',
			'user' => $user_id,
			'level' => $effective_level,
			'tanggal' => $tanggal,
            'tahun_id' => $selected_tahun_id,
            'tahunajaran_list' => $tahun_list,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'selected_tahun_label' => $selected_tahun ? $selected_tahun->tahun_ajaran : $start_year,
			'dashboard_mode' => $dashboard_mode,
			'is_ramadhan' => $is_ramadhan,
			'is_admin' => (in_array($effective_level, ['administrator', 'superadmin', 'admin', 'kepsek', 'wakasek']) || ($base_level == 'administrator' && $effective_level != 'bk' && $effective_level != 'guru')),
			'is_bk' => ($effective_level == 'bk'),
			'is_guru' => ($effective_level == 'guru'),
			'is_siswa' => ($effective_level == 'siswa'),
            'is_orangtua' => ($effective_level == 'orangtua'),
			'is_operator' => ($effective_level == 'operator' || $effective_level == 'kantin'),
			'pengumuman_list' => $this->Pengumuman_model->get_active($effective_level),
			'rankings' => [],
			'sekolah_info' => $sekolah_info
		];

		// Determine Dashboard Version based on Role Settings
		$dash_version = 'v4'; // Default
		if ($data['is_admin'])
			$dash_version = $sekolah_info->dash_admin ?? 'v4';
		elseif ($data['is_bk'])
			$dash_version = 'v4';
		elseif ($data['is_guru'])
			$dash_version = $sekolah_info->dash_guru ?? 'v4';
		elseif ($data['is_siswa'] || $data['is_orangtua'])
			$dash_version = $sekolah_info->dash_siswa ?? 'v4';
		elseif ($data['is_operator'])
			$dash_version = $sekolah_info->dash_operator ?? 'v4';

		$view_name = ($dash_version == 'v3') ? 'dashboard_v3' : 'dashboard';
        
        if ($data['is_bk']) {
            $view_name = 'dashboard/bk';
        }
        elseif ($data['is_guru']) {
            $view_name = 'dashboard_guru';
        }

		// RANKING (Only for Staff if enabled)
		if (($dashboard_mode == 'ranking_paralel' || $is_ramadhan) && ($data['is_admin'] || $data['is_guru'])) {
			$data['rankings'] = $this->_get_ranking_paralel($data['tahun_id']);
		}

		// ROLE-BASED OPTIMIZED DATA LOADING
		if ($data['is_bk']) {
			$this->_load_bk_data($data);
		}
		elseif ($data['is_operator']) {
			$this->_load_operator_data($data);
		}
		elseif ($data['is_siswa'] || $data['is_orangtua']) {
            if ($data['is_orangtua']) {
                $siswa_username = $this->session->userdata('active_anak') ? $this->session->userdata('active_anak') : str_replace('ortu_', '', $username);
                // Get siblings
                $this->load->model('Siswa_model');
                $current_siswa = $this->Siswa_model->get_siswa_by_user(str_replace('ortu_', '', $username));
                $data['siblings'] = [];
                if ($current_siswa && !empty($current_siswa['no_hp_ortu'])) {
                    $this->db->where('no_hp_ortu', $current_siswa['no_hp_ortu']);
                    $data['siblings'] = $this->db->get('tbl_siswa')->result_array();
                }
            } else {
                $siswa_username = $username;
            }
			$this->_load_siswa_data($data, $siswa_username, $tanggal);
		}
		else {
            // Default for Administrator, Guru, Kepsek, Wakasek, or any staff role
			$this->_load_admin_data($data, $tanggal);
		}

        // --- Fitur Pesan / DM ---
        $this->load->model('Pesan_model');
        if ($data['is_siswa'] || $this->session->userdata('level') == 'orangtua') {
            $nim_siswa = isset($siswa_username) ? $siswa_username : $username;
            $data['guru_tujuan_pesan'] = $this->Pesan_model->get_guru_tujuan($nim_siswa);
            $data['pesan_siswa'] = $this->Pesan_model->get_pesan_siswa($nim_siswa);
        } elseif ($data['is_guru'] || $data['is_bk'] || $data['is_admin']) {
            $nip_guru = $username;
            $data['pesan_masuk_guru'] = $this->Pesan_model->get_pesan_masuk_guru($nip_guru);
            $data['unread_pesan_guru'] = $this->Pesan_model->count_unread_guru($nip_guru);
        }

        // --- Cek Guru Ulang Tahun Hari Ini ---
        $data['guru_ultah_hari_ini'] = [];
        $semua_guru = $this->db->get_where('tbl_guru', ['status' => 1])->result();
        $hari_ini_md = date('md');

        foreach ($semua_guru as $g) {
            $is_ultah = false;
            // Coba cek kolom guru_tgl_lahir jika ada
            if (isset($g->guru_tgl_lahir) && !empty($g->guru_tgl_lahir) && $g->guru_tgl_lahir != '0000-00-00' && $g->guru_tgl_lahir != '1970-01-01') {
                if (date('md', strtotime($g->guru_tgl_lahir)) == $hari_ini_md) {
                    $is_ultah = true;
                }
            } else {
                // Ekstrak dari NIP
                $nip = preg_replace('/[^0-9]/', '', (string)$g->guru_nip);
                if (strlen($nip) >= 18) {
                    $bulan = substr($nip, 4, 2);
                    $tanggal = substr($nip, 6, 2);
                    if ($bulan . $tanggal == $hari_ini_md) {
                        $is_ultah = true;
                    }
                }
            }
            if ($is_ultah) {
                $data['guru_ultah_hari_ini'][] = $g;
            }
        }

        // --- Cek Siswa Ulang Tahun Hari Ini ---
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('MONTH(tbl_siswa.tgl_lahir) =', (int)date('m'));
        $this->db->where('DAY(tbl_siswa.tgl_lahir) =', (int)date('d'));
        if (isset($data['tahun_id'])) {
            $this->db->where('tbl_rombel.tahun_id', $data['tahun_id']);
        }
        $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        $data['siswa_ultah_hari_ini'] = $this->db->get()->result();
        // -------------------------------------

        // --- Cek Pengajuan Reset Password ---
        $data['reset_requests'] = [];
        if ($data['is_admin']) {
            $this->db->select('r.*, s.nama as nama_siswa, rom.rombel_nama, g.guru_namalengkap');
            $this->db->from('tbl_reset_password r');
            $this->db->join('tbl_siswa s', 'r.username = s.nim', 'left');
            $this->db->join('tbl_rombel rom', 's.rombel_id = rom.rombel_id', 'left');
            $this->db->join('tbl_guru g', 'r.username = g.guru_nip', 'left');
            $this->db->where('r.status', 'pending');
            $data['reset_requests'] = $this->db->get()->result();
        } elseif ($data['is_guru']) {
            $guru_nip = $this->session->userdata('username');
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $guru_nip])->row();
            if ($guru) {
                // Cek apakah walikelas
                $this->db->select('rombel_id');
                $this->db->where('walikelas_id', $guru->guru_id);
                $my_classes = $this->db->get('tbl_rombel')->result_array();
                
                if (!empty($my_classes)) {
                    $class_ids = array_column($my_classes, 'rombel_id');
                    $this->db->select('r.*, s.nama as nama_siswa, rom.rombel_nama');
                    $this->db->from('tbl_reset_password r');
                    $this->db->join('tbl_siswa s', 'r.username = s.nim');
                    $this->db->join('tbl_rombel rom', 's.rombel_id = rom.rombel_id', 'left');
                    $this->db->where('r.status', 'pending');
                    $this->db->where_in('s.rombel_id', $class_ids);
                    $data['reset_requests'] = $this->db->get()->result();
                }
            }
        }
        // -------------------------------------

        // --- Berita Terbaru Website Resmi Sekolah ---
        $data['berita_web_list'] = [];
        if ($this->db->table_exists('tbl_web_berita')) {
            $this->load->model('Web_model');
            $data['berita_web_list'] = $this->Web_model->get_berita(6);
        }
        // -------------------------------------

		$this->load->view('head', $data);
		$this->load->view($view_name, $data);
		$this->load->view('footer', $data);
	}

	private function _load_admin_data(&$data, $tanggal)
	{
        $start_date = $data['start_date'];
        $end_date = $data['end_date'];

        $this->load->helper('semester');
        $sem_aktif = get_semester_aktif($this);
        $has_pel_sem = $this->Pelanggaran_model->has_semester_column();
        $data['semester_aktif'] = $sem_aktif;

		$this->db->where('pelanggaran_tgl >=', $start_date)->where('pelanggaran_tgl <=', $end_date);
        if ($has_pel_sem) {
            $this->db->where('semester', $sem_aktif);
        }
		$data['jumlah_pelanggaran_siswa'] = $this->db->count_all_results('tbl_pelanggaran_siswa');
		$data['jumlah_reward_siswa'] = $this->db->where('reward_tgl >=', $start_date)->where('reward_tgl <=', $end_date)->count_all_results('tbl_reward_siswa');
        
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->where('tbl_rombel.tahun_id', $data['tahun_id']);
		$data['jumlah_siswa'] = $this->db->where('tbl_siswa.status', '1')->count_all_results('tbl_siswa');
		
		// Demografi Siswa
        $this->db->select('r.rombel_nama, s.jenis_kelamin, COUNT(s.nim) as jumlah');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('s.status', '1');
        $this->db->where('r.tahun_id', $data['tahun_id']);
        $this->db->group_by('r.rombel_nama, s.jenis_kelamin');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $data['demografi_siswa'] = $this->db->get()->result();

        $data['jumlah_guru'] = $this->db->count_all_results('tbl_guru');
		$data['rombel'] = $this->Guru_model->rombel_walikelas()->result();

		// Class Rankings
        $this->load->model('Pelanggaran_kelas_model');
        $data['top_class_reward'] = $this->Pelanggaran_kelas_model->get_rank_kelas('reward')->result();
        $data['top_class_pelanggaran'] = $this->Pelanggaran_kelas_model->get_rank_kelas('pelanggaran')->result();

		// Optimized Chart Data (Admin) - Single query for all months (Pelanggaran mengikuti semester aktif agar reset 0 di semester baru, history tetap utuh)
		$this->db->select('MONTH(pelanggaran_tgl) as m, COUNT(*) as c')->where('pelanggaran_tgl >=', $start_date)->where('pelanggaran_tgl <=', $end_date);
        if ($has_pel_sem) {
            $this->db->where('semester', $sem_aktif);
        }
		$p_stats = $this->db->group_by('m')->get('tbl_pelanggaran_siswa')->result_array();
		$r_stats = $this->db->select('MONTH(reward_tgl) as m, COUNT(*) as c')->where('reward_tgl >=', $start_date)->where('reward_tgl <=', $end_date)->group_by('m')->get('tbl_reward_siswa')->result_array();

		$p_map = array_column($p_stats, 'c', 'm');
		$r_map = array_column($r_stats, 'c', 'm');

		for ($i = 0; $i < 12; $i++) {
            $month_num = 7 + $i;
            if ($month_num > 12) $month_num -= 12;

			$data['grafik_bulan'][] = date('M', mktime(0, 0, 0, $month_num, 1));
			$data['grafik_pelanggaran'][] = (int)($p_map[$month_num] ?? 0);
			$data['grafik_reward'][] = (int)($r_map[$month_num] ?? 0);
		}

		$data['top_reward_siswa'] = $this->Pelanggaran_model->get_rekap_reward_period($start_date, $end_date)->row();
		$data['top_pelanggaran_siswa'] = $this->Pelanggaran_model->get_rekap_pelanggaran_period($start_date, $end_date)->row();
		$data['top_pelanggaran_types'] = $this->Pelanggaran_model->get_top_pelanggaran_types($start_date, $end_date, null, 5)->result();

        // Laporan Piket Hari Ini
        $tanggal_ini = date('Y-m-d');
        $hari_map = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        $hari_ini = $hari_map[date('l')];

        if (file_exists(APPPATH . 'models/Piket_model.php')) {
            $this->load->model('Piket_model');
            $data['petugas_piket_hari_ini'] = $this->Piket_model->get_jadwal_by_hari($hari_ini);
        } else {
            $data['petugas_piket_hari_ini'] = [];
        }

        $this->db->select('j.id as jadwal_id, g.guru_id, g.guru_nip, g.guru_namalengkap, g.foto, r.rombel_nama, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "'.$tanggal_ini.'") as sudah_input_jurnal, (SELECT COUNT(id) FROM tbl_absensi_ppp WHERE jadwal_id = j.id AND tanggal = "'.$tanggal_ini.'") as sudah_input_absen');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();
        $this->db->where('j.hari', $hari_ini);
        $data['petugas_ppp_hari_ini'] = $this->db->get()->result();
        $data['hari_ini_nama'] = $hari_ini;

        // Kesiangan
        $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
        $this->db->where('ps.pelanggaran_tgl', $tanggal_ini);
        $this->db->group_start();
        $this->db->like('LOWER(p.pelanggaran_nama)', 'terlambat');
        $this->db->or_like('LOWER(p.pelanggaran_nama)', 'kesiangan');
        $this->db->group_end();
        $kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa ps');

        // Penampilan / Lainnya
        $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
        $this->db->where('ps.pelanggaran_tgl', $tanggal_ini);
        $this->db->group_start();
        $this->db->not_like('LOWER(p.pelanggaran_nama)', 'terlambat');
        $this->db->not_like('LOWER(p.pelanggaran_nama)', 'kesiangan');
        $this->db->group_end();
        $penampilan = $this->db->count_all_results('tbl_pelanggaran_siswa ps');

        $data['piket_summary'] = [
            'kesiangan' => $kesiangan,
            'penampilan' => $penampilan,
            'guru_absen' => $this->db->where('tanggal', $tanggal_ini)->count_all_results('tbl_piket_guru_absen'),
            'siswa_absen' => $this->db->where('tanggal', $tanggal_ini)->where_in('LOWER(keterangan)', ['sakit', 'izin', 'alpa', 'bolos'])->count_all_results('tbl_piket_siswa_absen')
        ];

        if ($data['is_ramadhan']) {
            $data['total_jurnal_hari_ini'] = $this->db->where('tanggal', date('Y-m-d'))->get('jurnal_ramadhan_ekologi')->num_rows();
            $infak = $this->db->select_sum('infak')->where('tanggal', date('Y-m-d'))->get('jurnal_ramadhan_ekologi')->row();
            $data['total_infak_hari_ini'] = $infak->infak ?? 0;
        }

        // Ambil Jadwal Mengajar jika Guru
        if ($data['is_guru']) {
            $username = $this->session->userdata('username');
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru) {
                $this->db->select('j.*, m.nama_mapel, r.rombel_nama');
                $this->db->from('tbl_jadwal j');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
                $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
                $this->db->where('j.guru_id', $guru->guru_id);
                $this->db->where('r.tahun_id', $data['tahun_id']);
                $data['jadwal_guru'] = $this->db->get()->result();

                // Ambil Tugas Ko-Kurikuler Guru
                $this->db->select('t.*, r.rombel_nama');
                $this->db->from('tbl_kokurikuler_tugas t');
                $this->db->join('tbl_rombel r', 't.rombel_id = r.rombel_id');
                $this->db->where('t.guru_id', $guru->guru_id);
                $this->db->where('r.tahun_id', $data['tahun_id']);
                $this->db->order_by("CASE WHEN r.kelas = 'X' THEN 1 WHEN r.kelas = 'XI' THEN 2 WHEN r.kelas = 'XII' THEN 3 ELSE 4 END", 'ASC');
                $this->db->order_by('r.no_urut', 'ASC');
                $this->db->order_by('r.rombel_nama', 'ASC');
                $data['kokurikuler_tugas'] = $this->db->get()->result();

                // === GURU INFO UNTUK VIEW (HAPUS QUERY DI VIEW) ===
                $guru_foto = $guru->foto ?? '';
                $guru_foto_path = FCPATH . 'assets/foto_guru/' . $guru_foto;
                if (empty($guru_foto) || !file_exists($guru_foto_path)) {
                    $guru_foto = 'default.jpg';
                }
                $data['guru_foto_display'] = $guru_foto;

                // Jenis kelamin & usia guru untuk avatar dinamis dashboard
                $raw_jk = strtoupper(trim((string) ($guru->guru_jk ?? 'L')));
                $data['guru_jk'] = ($raw_jk === 'P' || $raw_jk === 'PEREMPUAN' || $raw_jk === 'W') ? 'P' : 'L';
                $guru_umur = null;
                $tgl_lahir_guru = trim((string) ($guru->guru_tgl_lahir ?? ''));
                if ($tgl_lahir_guru !== '' && $tgl_lahir_guru !== '0000-00-00' && $tgl_lahir_guru !== '1970-01-01') {
                    $ts_lahir = strtotime($tgl_lahir_guru);
                    if ($ts_lahir !== false) {
                        $dob = new DateTime(date('Y-m-d', $ts_lahir));
                        $guru_umur = (int) $dob->diff(new DateTime('today'))->y;
                    }
                }
                if ($guru_umur === null) {
                    $clean_nip = preg_replace('/[^0-9]/', '', (string) ($guru->guru_nip ?? ''));
                    if (strlen($clean_nip) >= 8) {
                        $yy = (int) substr($clean_nip, 0, 4);
                        $mm = (int) substr($clean_nip, 4, 2);
                        $dd = (int) substr($clean_nip, 6, 2);
                        if ($yy >= 1945 && $yy <= (int) date('Y') - 18 && checkdate($mm, $dd, $yy)) {
                            $dob = new DateTime(sprintf('%04d-%02d-%02d', $yy, $mm, $dd));
                            $guru_umur = (int) $dob->diff(new DateTime('today'))->y;
                        }
                    }
                }
                $data['guru_umur'] = $guru_umur;
                if ($guru_umur !== null && $guru_umur < 35) {
                    $data['guru_age_group'] = 'young';
                } elseif ($guru_umur !== null && $guru_umur >= 50) {
                    $data['guru_age_group'] = 'senior';
                } else {
                    $data['guru_age_group'] = 'adult';
                }

                // Cek Is Walikelas (pindah dari View)
                $this->db->where('walikelas_id', $guru->guru_id);
                $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
                $this->db->where('tbl_tahunajaran.status', 'Aktif');
                $data['is_walikelas'] = $this->db->get('tbl_rombel')->num_rows() > 0;

                // === WIDGET: KEHADIRAN HARI INI (per kelas yang diajar) ===
                $data['kehadiran_hari_ini'] = [];
                $tanggal_hari_ini = date('Y-m-d');
                $hari_map_guru = [
                    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
                ];
                $hari_guru_ini = $hari_map_guru[date('l')];

                if (!empty($data['jadwal_guru'])) {
                    // Ambil rombel_id unik yang diajar hari ini
                    $rombel_ids_hari_ini = [];
                    foreach ($data['jadwal_guru'] as $jg) {
                        if (strtolower($jg->hari) == strtolower($hari_guru_ini) && !in_array($jg->rombel_id, $rombel_ids_hari_ini)) {
                            $rombel_ids_hari_ini[] = $jg->rombel_id;
                        }
                    }
                    // Juga ambil semua kelas yang pernah diajar untuk summary
                    $all_rombel_ids = array_values(array_unique(array_filter(array_column((array)$data['jadwal_guru'], 'rombel_id'))));

                    if (!empty($all_rombel_ids)) {
                        // Batch total siswa per rombel
                        $siswa_counts = [];
                        $total_res = $this->db->select('rombel_id, COUNT(nim) as total')
                            ->where_in('rombel_id', $all_rombel_ids)
                            ->where('status', '1')
                            ->group_by('rombel_id')
                            ->get('tbl_siswa')->result();
                        foreach ($total_res as $tr) {
                            $siswa_counts[$tr->rombel_id] = (int)$tr->total;
                        }

                        // Batch absensi piket hari ini per rombel (join tbl_siswa untuk dapatkan rombel_id)
                        $piket_stats = [];
                        $piket_res = $this->db->select('s.rombel_id, pa.keterangan, COUNT(pa.id) as cnt')
                            ->from('tbl_piket_siswa_absen pa')
                            ->join('tbl_siswa s', 'pa.nim = s.nim')
                            ->where('pa.tanggal', $tanggal_hari_ini)
                            ->where_in('s.rombel_id', $all_rombel_ids)
                            ->group_by('s.rombel_id, pa.keterangan')
                            ->get()->result();
                        foreach ($piket_res as $pr) {
                            $ket = strtolower(trim($pr->keterangan));
                            if (!isset($piket_stats[$pr->rombel_id])) {
                                $piket_stats[$pr->rombel_id] = ['sakit' => 0, 'izin' => 0, 'alpa' => 0];
                            }
                            if ($ket == 'sakit') {
                                $piket_stats[$pr->rombel_id]['sakit'] += (int)$pr->cnt;
                            } elseif ($ket == 'izin') {
                                $piket_stats[$pr->rombel_id]['izin'] += (int)$pr->cnt;
                            } elseif (in_array($ket, ['alpa', 'bolos', 'a'])) {
                                $piket_stats[$pr->rombel_id]['alpa'] += (int)$pr->cnt;
                            }
                        }

                        foreach ($all_rombel_ids as $rid) {
                            $total_siswa = $siswa_counts[$rid] ?? 0;
                            $sakit = $piket_stats[$rid]['sakit'] ?? 0;
                            $izin  = $piket_stats[$rid]['izin'] ?? 0;
                            $alpa  = $piket_stats[$rid]['alpa'] ?? 0;

                            // Cari nama kelas
                            $rombel_nama = '';
                            foreach ($data['jadwal_guru'] as $jg) {
                                if ($jg->rombel_id == $rid) { $rombel_nama = $jg->rombel_nama; break; }
                            }
                            $data['kehadiran_hari_ini'][] = [
                                'rombel_id'   => $rid,
                                'rombel_nama' => $rombel_nama,
                                'total'       => $total_siswa,
                                'hadir'       => max(0, $total_siswa - $sakit - $izin - $alpa),
                                'sakit'       => $sakit,
                                'izin'        => $izin,
                                'alpa'        => $alpa,
                                'hari_ini'    => in_array($rid, $rombel_ids_hari_ini),
                            ];
                        }
                    }
                }

                // === WIDGET: PENDING KUIS BELUM SELESAI ===
                $data['pending_kuis'] = [];
                if ($this->db->table_exists('tbl_kuis')) {
                    $this->db->select('k.id as kuis_id, k.judul, k.waktu_mulai as tanggal_mulai, k.waktu_selesai as tanggal_selesai, r.rombel_nama, m.nama_mapel,
                        (SELECT COUNT(DISTINCT h.siswa_nim) FROM tbl_kuis_hasil h WHERE h.kuis_id = k.id) as sudah_kerjakan,
                        (SELECT COUNT(s.nim) FROM tbl_siswa s WHERE s.rombel_id = r.rombel_id AND s.status = "1") as total_siswa');
                    $this->db->from('tbl_kuis k');
                    $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id');
                    $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
                    $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
                    $this->db->where('j.guru_id', $guru->guru_id);
                    $this->db->where('k.waktu_selesai >=', date('Y-m-d H:i:s'));
                    $this->db->order_by('k.waktu_selesai', 'ASC');
                    $this->db->limit(5);
                    $data['pending_kuis'] = $this->db->get()->result();
                }

                // === WIDGET: SISWA ULANG TAHUN DARI KELAS YANG DIAJAR ===
                $data['siswa_ultah_kelas_guru'] = [];
                if (!empty($all_rombel_ids ?? [])) {
                    $this->db->select('s.nim, s.nama, s.tgl_lahir, s.foto, r.rombel_nama');
                    $this->db->from('tbl_siswa s');
                    $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
                    $this->db->where('s.status', '1');
                    $this->db->where_in('s.rombel_id', $all_rombel_ids);
                    $this->db->where('MONTH(s.tgl_lahir)', (int)date('m'));
                    $this->db->where('DAY(s.tgl_lahir)', (int)date('d'));
                    $data['siswa_ultah_kelas_guru'] = $this->db->get()->result();
                }

                // === GRAFIK TREN 6 BULAN: Pelanggaran & Reward dari kelas yg diajar ===
                $data['grafik_guru_bulan'] = [];
                $data['grafik_guru_pelanggaran'] = [];
                $data['grafik_guru_reward'] = [];
                $rombel_siswa_ids = []; // nim list dari kelas yang diajar
                if (!empty($all_rombel_ids ?? [])) {
                    $nims = $this->db->select('nim')->where_in('rombel_id', $all_rombel_ids)->where('status','1')->get('tbl_siswa')->result_array();
                    $rombel_siswa_ids = array_column($nims, 'nim');
                }

                $pelanggaran_counts = [];
                $reward_counts = [];
                $start_6mo = date('Y-m-01', strtotime('-5 months'));

                if (!empty($rombel_siswa_ids)) {
                    $this->load->helper('semester');
                    $guru_sem_aktif = get_semester_aktif($this);
                    $this->db->select("DATE_FORMAT(pelanggaran_tgl, '%Y-%m') as ym, COUNT(id) as total")
                        ->where_in('nim', $rombel_siswa_ids)
                        ->where('pelanggaran_tgl >=', $start_6mo);
                    if ($this->Pelanggaran_model->has_semester_column()) {
                        $this->db->where('semester', $guru_sem_aktif);
                    }
                    $p_res = $this->db->group_by("DATE_FORMAT(pelanggaran_tgl, '%Y-%m')")
                        ->get('tbl_pelanggaran_siswa')->result();
                    foreach ($p_res as $pr) {
                        $pelanggaran_counts[$pr->ym] = (int)$pr->total;
                    }

                    $r_res = $this->db->select("DATE_FORMAT(reward_tgl, '%Y-%m') as ym, COUNT(id) as total")
                        ->where_in('nim', $rombel_siswa_ids)
                        ->where('reward_tgl >=', $start_6mo)
                        ->group_by("DATE_FORMAT(reward_tgl, '%Y-%m')")
                        ->get('tbl_reward_siswa')->result();
                    foreach ($r_res as $rr) {
                        $reward_counts[$rr->ym] = (int)$rr->total;
                    }
                }

                for ($gi = 5; $gi >= 0; $gi--) {
                    $month_ts = strtotime("-$gi months");
                    $ym = date('Y-m', $month_ts);
                    $data['grafik_guru_bulan'][] = date('M Y', $month_ts);
                    $data['grafik_guru_pelanggaran'][] = $pelanggaran_counts[$ym] ?? 0;
                    $data['grafik_guru_reward'][] = $reward_counts[$ym] ?? 0;
                }

            } else {
                $data['kokurikuler_tugas'] = [];
                $data['guru_foto_display'] = 'default.jpg';
                $data['guru_jk'] = 'L';
                $data['guru_umur'] = null;
                $data['guru_age_group'] = 'adult';
                $data['is_walikelas'] = false;
                $data['kehadiran_hari_ini'] = [];
                $data['pending_kuis'] = [];
                $data['siswa_ultah_kelas_guru'] = [];
                $data['grafik_guru_bulan'] = [];
                $data['grafik_guru_pelanggaran'] = [];
                $data['grafik_guru_reward'] = [];
            }
            
            // Check Piket Status
            $data['is_piket_hari_ini'] = false;
            if ($guru && file_exists(APPPATH . 'models/Piket_model.php')) {
                $this->load->model('Piket_model');
                $hari_map = [
                    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
                ];
                $hari_ini = $hari_map[date('l')];
                $data['is_piket_hari_ini'] = $this->Piket_model->is_piket_hari_ini($guru->guru_id, $hari_ini);
            }
            
            $data['top_10_reward_siswa'] = $this->Pelanggaran_model->get_rekap_reward_period($start_date, $end_date, null, 10)->result();
            $data['top_10_pelanggaran_siswa'] = $this->Pelanggaran_model->get_rekap_pelanggaran_period($start_date, $end_date, null, 10)->result();
            
            $data['jumlah_pelanggaran_aktif'] = $this->db->where('status', 'aktif')->count_all_results('tbl_pelanggaran');
            $data['master_reward'] = $this->db->order_by('reward_point', 'DESC')->get('tbl_reward')->result();
            $data['master_pelanggaran'] = $this->db->where('status', 'aktif')->order_by('pelanggaran_id', 'ASC')->get('tbl_pelanggaran')->result();
            
            // Demografi Siswa query moved to top of _load_admin_data

            // === PPP Performance Stats ===
            $current_month = date('m');
            $current_year = date('Y');
            
            // 1. Get PPP Mapel IDs
            $this->db->select('id');
            $this->db->group_start();
            $this->db->like('nama_mapel', 'PPP');
            $this->db->or_like('nama_mapel', 'Pembiasaan');
            $this->db->group_end();
            $ppp_mapels = $this->db->get('tbl_mapel')->result_array();
            
            $data['ppp_score'] = 0;
            $data['ppp_actual'] = 0;
            $data['ppp_target'] = 0;
            $data['ppp_label'] = 'BELUM ADA DATA';

            if (!empty($ppp_mapels)) {
                $ppp_mapel_ids = array_column($ppp_mapels, 'id');
                
                // 2. Get Jadwal PPP for this guru
                $this->db->select('id');
                $this->db->where('guru_id', $guru->guru_id);
                $this->db->where_in('mapel_id', $ppp_mapel_ids);
                $this->db->where('tahun_id', $data['tahun_id']);
                // join with rombel to filter by tahun_id
                $this->db->join('tbl_rombel', 'tbl_jadwal.rombel_id = tbl_rombel.rombel_id');
                $ppp_jadwals = $this->db->get('tbl_jadwal')->result_array();
                
                if (!empty($ppp_jadwals)) {
                    $jadwal_ids = array_column($ppp_jadwals, 'id');
                    
                    // 3. Calculate target (number of schedules * passed workdays this month)
                    $workdays = 0;
                    $today = (int)date('j');
                    for ($i = 1; $i <= $today; $i++) {
                        $d = date('N', strtotime($current_year . '-' . $current_month . '-' . str_pad($i, 2, '0', STR_PAD_LEFT)));
                        if ($d <= 5) $workdays++;
                    }
                    if ($workdays == 0) $workdays = 1; // Fallback
                    
                    $data['ppp_target'] = count($jadwal_ids) * $workdays;
                    
                    // 4. Calculate actual fills this month
                    $this->db->select('COUNT(DISTINCT CONCAT(jadwal_id, "-", tanggal)) as filled');
                    $this->db->where_in('jadwal_id', $jadwal_ids);
                    $this->db->where('MONTH(tanggal)', $current_month);
                    $this->db->where('YEAR(tanggal)', $current_year);
                    $actual = $this->db->get('tbl_absensi_ppp')->row()->filled;
                    
                    $data['ppp_actual'] = $actual;
                    $data['ppp_score'] = $data['ppp_target'] > 0 ? min(100, round(($actual / $data['ppp_target']) * 100)) : 0;
                    
                    if ($data['ppp_score'] >= 90) $data['ppp_label'] = 'SANGAT DISIPLIN';
                    elseif ($data['ppp_score'] >= 70) $data['ppp_label'] = 'DISIPLIN';
                    elseif ($data['ppp_score'] >= 50) $data['ppp_label'] = 'KURANG DISIPLIN';
                    else $data['ppp_label'] = 'PERLU PERBAIKAN';
                }
            }
        }
    }

	private function _load_siswa_data(&$data, $username, $tanggal)
	{
		$this->load->model(['Emoney_model', 'Kelulusan_model']);
		$siswa_data = $this->Siswa_model->get_siswa_by_user($username);
		$data['siswa_data'] = $siswa_data ?: [];

        // Check Graduation (Class XII only)
        $data['kelulusan_info'] = null;
        if ($siswa_data && strpos($siswa_data['rombel_nama'], 'XII') === 0) {
            $data['kelulusan_info'] = [
                'is_open' => $this->Kelulusan_model->is_open(),
                'opening_time' => $this->Kelulusan_model->get_opening_time(),
                'status' => $this->Kelulusan_model->get_status($username)
            ];
        }

        // Check Pemetaan (Class X only, include CMB)
        $data['pemetaan_info'] = null;
        if ($siswa_data && (
            (strpos($siswa_data['rombel_nama'], 'X') === 0 && strpos($siswa_data['rombel_nama'], 'XI') === false) ||
            strpos($siswa_data['rombel_nama'], 'CMB') !== false
        )) {
            $this->load->model('Pemetaan_model');
            $setting_pemetaan = $this->Pemetaan_model->get_setting();
            
            $kuesioner = $this->Pemetaan_model->get_kuesioner($username);
            $hasil_tes = $this->Pemetaan_model->get_hasil($username);

            $data['pemetaan_info'] = [
                'is_kuesioner_active' => ($setting_pemetaan && $setting_pemetaan->is_kuesioner_active == '1'),
                'is_tes_active' => ($setting_pemetaan && $setting_pemetaan->is_tes_active == '1'),
                'kuesioner_selesai' => $kuesioner ? true : false,
                'tes_selesai' => ($hasil_tes && $hasil_tes->is_selesai == '1') ? true : false,
            ];
        }

		if ($siswa_data && !empty($siswa_data['nim'])) {
			$saldo = $this->Emoney_model->get_saldo($siswa_data['nim']);
			$data['saldo_emoney'] = (float)($saldo->saldo ?? 0);
		}

		$user_rec = $this->db->get_where('users', ['username' => $username])->row();
		$data['is_default_password'] = ($user_rec && password_verify($username, $user_rec->password));
		$data['is_incomplete_profile'] = false;

		if ($siswa_data) {
			$req = ['alamat_lengkap', 'tempat_lahir', 'tgl_lahir', 'nama_ayah', 'nama_ibu'];
			foreach ($req as $f) {
				if (empty($siswa_data[$f]) || $siswa_data[$f] == '-' || $siswa_data[$f] == '0000-00-00') {
					$data['is_incomplete_profile'] = true;
					break;
				}
			}
		}

        $start_date = $data['start_date'];
        $end_date = $data['end_date'];

        $this->db->select('a.reward_point, a.reward_nama, b.reward_tgl, b.keterangan as catatan, b.guru_nip as petugas');
        $this->db->from('tbl_reward a');
        $this->db->join('tbl_reward_siswa b', 'a.reward_id = b.reward_id');
        $this->db->where('b.nim', $username);
        $this->db->where('b.reward_tgl >=', $start_date);
        $this->db->where('b.reward_tgl <=', $end_date);
        $this->db->order_by('b.reward_tgl', 'DESC');
        $rewards = $this->db->get()->result();

        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $sem_aktif_siswa = get_semester_aktif($this);
        $has_pel_sem_col = $this->db->field_exists('semester', 'tbl_pelanggaran_siswa');
        $sem_col_sel = $has_pel_sem_col ? ', b.semester' : ", 'Ganjil' as semester";

        $this->db->select('COALESCE(b.pelanggaran_point, a.pelanggaran_point) as pelanggaran_point, a.pelanggaran_nama, b.pelanggaran_tgl, b.keterangan as catatan, "" as tindak_lanjut, b.guru_nip as petugas' . $sem_col_sel, FALSE);
        $this->db->from('tbl_pelanggaran a');
        $this->db->join('tbl_pelanggaran_siswa b', 'a.pelanggaran_id = b.pelanggaran_id');
        $this->db->where('b.nim', $username);
        $this->db->where('b.pelanggaran_tgl >=', $start_date);
        $this->db->where('b.pelanggaran_tgl <=', $end_date);
        $this->db->order_by('b.pelanggaran_tgl', 'DESC');
        $pels = $this->db->get()->result();

        $total_pel_aktif = 0;
        foreach ($pels as $p_item) {
            if (($p_item->semester ?? 'Ganjil') === $sem_aktif_siswa) {
                $total_pel_aktif += (int) ($p_item->pelanggaran_point ?? 0);
            }
        }

		$data['total_reward_point'] = array_sum(array_column($rewards, 'reward_point'));
		$data['total_pelanggaran_point'] = $total_pel_aktif;
		$data['semester_aktif'] = $sem_aktif_siswa;
		$data['recent_rewards'] = array_slice($rewards, 0, 5);
		$data['recent_pelanggaran'] = array_slice($pels, 0, 5);
        
        $data['master_reward'] = $this->db->order_by('reward_point', 'asc')->get('tbl_reward')->result();
        $data['master_pelanggaran'] = $this->db->order_by('pelanggaran_point', 'asc')->get('tbl_pelanggaran')->result();

		// ACADEMIC GRADES (Realtime from tbl_nilai_mapel)
		$this->load->model('Nilai_mapel_model');
		$rombel_id = $siswa_data['rombel_id'] ?? 0;
		$grades_raw = $this->Nilai_mapel_model->get_subject_grades_by_siswa($siswa_data['nim'], $rombel_id);
		
		$data['student_subjects'] = [];
		foreach ($grades_raw as $g) {
			// Skip PPP / Pembiasaan
			if (stripos($g['nama_mapel'], 'PPP') !== false || stripos($g['nama_mapel'], 'Pembiasaan') !== false) {
				continue;
			}
			
			// Calculate weight-less simple average for display
			$scores = array_filter([$g['uh1'], $g['uh2'], $g['uts'], $g['uas'], $g['tugas1'], $g['tugas2'], $g['tugas3'], $g['tugas4']], function($v) { return $v !== null && $v > 0; });
			$avg = count($scores) > 0 ? array_sum($scores) / count($scores) : 0;
			
			// Get incomplete materials count for this subject
			$incomplete_materi = 0;
			$total_materi = 0;
			
			$this->load->model('Materi_model');
			$all_materi = $this->Materi_model->get_materi_by_jadwal($g['jadwal_id'], 1); // Active only
			$total_materi = count($all_materi);
			
			if ($total_materi > 0) {
				$materi_ids = array_column($all_materi, 'id');
				$completed_materi = $this->db->where('siswa_nim', $siswa_data['nim'])
										   ->where_in('materi_id', $materi_ids)
										   ->count_all_results('tbl_materi_selesai');
				$incomplete_materi = $total_materi - $completed_materi;
			}
			
			$data['student_subjects'][] = [
				'jadwal_id' => $g['jadwal_id'],
				'nama' => $g['nama_mapel'],
				'score' => round($avg, 1),
				'has_score' => (count($scores) > 0),
				'incomplete_materi' => $incomplete_materi,
				'total_materi' => $total_materi,
                'details' => [
                    'UH1' => $g['uh1'], 'UH2' => $g['uh2'],
                    'T1' => $g['tugas1'], 'T2' => $g['tugas2'], 'T3' => $g['tugas3'], 'T4' => $g['tugas4'],
                    'UTS' => $g['uts'], 'UAS' => $g['uas']
                ]
			];
		}

        // QUIZ SHORTCUT (NEW) - Filter only active quizzes
        $current_datetime = date('Y-m-d H:i:s');
        $this->db->select('k.*, m.nama_mapel, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.rombel_id', $rombel_id);
        // Filter: Only show quizzes that are currently active (between waktu_mulai and waktu_selesai) OR has active remedial bypass
        $this->db->where('k.waktu_mulai <=', $current_datetime);
        $nim = $this->session->userdata('username');
        $this->db->group_start();
        $this->db->where('k.waktu_selesai >=', $current_datetime);
        $this->db->or_where("EXISTS (SELECT 1 FROM tbl_kuis_remedial rem WHERE rem.kuis_id = k.id AND rem.siswa_nim = '$nim' AND rem.waktu_selesai_remedial >= '$current_datetime')", NULL, FALSE);
        $this->db->group_end();
        $active_quizzes = $this->db->get()->result();

        // KOKURIKULER QUIZ SHORTCUT (NEW)
        $rombel_info = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        $tahun_id = $rombel_info ? $rombel_info->tahun_id : 0;

        $this->db->select('k.*, "Ko-Kurikuler" as nama_mapel, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_guru g', 'k.guru_id = g.guru_id', 'left');
        $this->db->where('k.is_koku', 1);
        $this->db->where('k.koku_tahun_id', $tahun_id);
        $this->db->where("FIND_IN_SET('$rombel_id', k.koku_rombel) >", 0);
        $this->db->where('k.waktu_mulai <=', $current_datetime);
        $this->db->group_start();
        $this->db->where('k.waktu_selesai >=', $current_datetime);
        $this->db->or_where("EXISTS (SELECT 1 FROM tbl_kuis_remedial rem WHERE rem.kuis_id = k.id AND rem.siswa_nim = '$nim' AND rem.waktu_selesai_remedial >= '$current_datetime')", NULL, FALSE);
        $this->db->group_end();
        $active_koku = $this->db->get()->result();

        $active_quizzes = array_merge($active_quizzes, $active_koku);


        $this->load->model('Kuis_model');
        $data['active_quizzes'] = [];
        foreach ($active_quizzes as $kq) {
            if (!$this->Kuis_model->siswa_can_access_kuis($kq, $siswa_data['nim'])) {
                continue;
            }

            $check = $this->db->get_where('tbl_kuis_hasil', [
                'kuis_id' => $kq->id,
                'siswa_nim' => $siswa_data['nim'],
                'status' => 'selesai'
            ])->row();

            if (!$check) {
                $data['active_quizzes'][] = $kq;
            }
        }
		
		$data['recent_pelanggaran'] = array_slice($pels, 0, 5);
	}

	private function _load_operator_data(&$data)
	{
		$this->load->model('Kantin_model');
		$today = date('Y-m-d');
		$month = date('Y-m');

		$data['total_transaksi_hari_ini'] = $this->db->where('DATE(created_at)', $today)->count_all_results('tbl_kantin_transaksi');
		$penj_hari = $this->db->select_sum('total_harga')->where('DATE(created_at)', $today)->get('tbl_kantin_transaksi')->row();
		$data['total_penjualan_hari_ini'] = (float)($penj_hari->total_harga ?? 0);

		$penj_bln = $this->db->select_sum('total_harga')->where('DATE(created_at) >=', $month . '-01')->where('DATE(created_at) <=', date('Y-m-t'))->get('tbl_kantin_transaksi')->row();
		$data['total_penjualan_bulan_ini'] = (float)($penj_bln->total_harga ?? 0);

		$terjual = $this->db->select_sum('jumlah')->where('DATE(created_at)', $today)->get('tbl_kantin_transaksi')->row();
		$data['total_barang_terjual_hari_ini'] = (int)($terjual->jumlah ?? 0);

		// Optimized Operator Chart
		$start_7d = date('Y-m-d', strtotime("-6 days"));
		$stats_7d = $this->db->select('DATE(created_at) as d, SUM(total_harga) as s')->where('DATE(created_at) >=', $start_7d)->group_by('d')->get('tbl_kantin_transaksi')->result_array();
		$map_7d = array_column($stats_7d, 's', 'd');

		for ($i = 6; $i >= 0; $i--) {
			$d = date('Y-m-d', strtotime("-$i days"));
			$data['grafik_hari'][] = date('d M', strtotime($d));
			$data['grafik_penjualan'][] = (float)($map_7d[$d] ?? 0);
		}

		$data['barang_stok_rendah'] = $this->db->where('status', 'aktif')->where('stok <', 10)->order_by('stok', 'ASC')->get('tbl_kantin_barang')->result();
	}

	private function _load_bk_data(&$data)
	{
		$username = $this->session->userdata('username');
		$level = $this->session->userdata('level');
		$this->load->model(['Guru_model', 'Ekonseling_model', 'Pelanggaran_model']);

		// Get Guru BK Info
		$guru = $this->Guru_model->get_guru_by_nip($username);
		$guru_id = $guru ? (int)$guru['guru_id'] : 0;
		$data['guru_bk'] = $guru;

		// 1. Siswa Binaan BK
		$this->db->select('s.nim, s.nama, s.rombel_id, s.foto, r.rombel_nama');
		$this->db->from('tbl_siswa s');
		$this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
		$this->db->where('s.status', '1');
		if ($guru_id > 0 && $level !== 'administrator') {
			$this->db->group_start();
			$this->db->where('s.gurubp_id', $guru_id);
			$this->db->or_where('r.gurubp_id', $guru_id);
			$this->db->group_end();
		}
		$binaan_list = $this->db->get()->result_array();
		$binaan_nims = array_column($binaan_list, 'nim');
		$data['total_siswa_binaan'] = count($binaan_list);

		// Unique Rombel Binaan
		$rombel_binaan = [];
		foreach ($binaan_list as $bl) {
			if (!empty($bl['rombel_nama']) && !in_array($bl['rombel_nama'], $rombel_binaan)) {
				$rombel_binaan[] = $bl['rombel_nama'];
			}
		}
		sort($rombel_binaan);
		$data['total_rombel_binaan'] = count($rombel_binaan);
		$data['rombel_binaan_list'] = $rombel_binaan;

		// 2. Kasus Konseling Counts
		$this->db->from('tbl_konseling_kasus');
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('nim', $binaan_nims);
		}
		$this->db->where('status_tahap !=', 'Selesai');
		$data['total_kasus_aktif'] = $this->db->count_all_results();

		$this->db->from('tbl_konseling_kasus');
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('nim', $binaan_nims);
		}
		$this->db->where('status_tahap', 'Selesai');
		$data['total_kasus_selesai'] = $this->db->count_all_results();

		$data['total_kasus'] = $data['total_kasus_aktif'] + $data['total_kasus_selesai'];

		// 3. Siswa Prioritas Bimbingan (Watchlist) - Highest Violation Points (Semester Aktif)
		$this->load->helper('semester');
		$this->load->model('Pelanggaran_model');
		$bk_sem_aktif = get_semester_aktif($this);
		$this->db->select("s.nim, s.nama, s.foto, r.rombel_nama, 
			COALESCE(SUM(COALESCE(ps.pelanggaran_point, p.pelanggaran_point)), 0) as total_pelanggaran_poin,
			(SELECT COALESCE(SUM(r2.reward_point), 0) FROM tbl_reward_siswa rs JOIN tbl_reward r2 ON rs.reward_id = r2.reward_id WHERE rs.nim = s.nim) as total_reward_poin,
			(SELECT status_tahap FROM tbl_konseling_kasus kk WHERE kk.nim = s.nim ORDER BY kk.kasus_id DESC LIMIT 1) as status_konseling,
			(SELECT kasus_id FROM tbl_konseling_kasus kk WHERE kk.nim = s.nim ORDER BY kk.kasus_id DESC LIMIT 1) as latest_kasus_id
		");
		$this->db->from('tbl_siswa s');
		$this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
		$this->db->join('tbl_pelanggaran_siswa ps', 'ps.nim = s.nim', 'inner');
		$this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left');
		$this->db->where('s.status', '1');
		if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa')) {
			$this->db->where('ps.semester', $bk_sem_aktif);
		}
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('s.nim', $binaan_nims);
		}
		$this->db->group_by('s.nim, s.nama, s.foto, r.rombel_nama');
		$this->db->order_by('total_pelanggaran_poin', 'DESC');
		$this->db->limit(10);
		$data['siswa_prioritas'] = $this->db->get()->result();

		// Count students needing urgent attention (points >= 50)
		$high_alert_count = 0;
		foreach ($data['siswa_prioritas'] as $sp) {
			if ((int)$sp->total_pelanggaran_poin >= 50) {
				$high_alert_count++;
			}
		}
		$data['total_siswa_perhatian'] = $high_alert_count;

		// 4. Kasus Konseling Terkini
		$this->db->select('k.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama');
		$this->db->from('tbl_konseling_kasus k');
		$this->db->join('tbl_siswa s', 'k.nim = s.nim', 'left');
		$this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('k.nim', $binaan_nims);
		}
		$this->db->order_by('k.kasus_id', 'DESC');
		$this->db->limit(6);
		$data['kasus_terbaru'] = $this->db->get()->result();

		// 5. Kategori Kasus Breakdown
		$this->db->select('kategori, COUNT(*) as jumlah');
		$this->db->from('tbl_konseling_kasus');
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('nim', $binaan_nims);
		}
		$this->db->group_by('kategori');
		$kat_res = $this->db->get()->result_array();
		$data['stats_kategori'] = array_column($kat_res, 'jumlah', 'kategori');

		// 6. Status Tahapan Breakdown
		$this->db->select('status_tahap, COUNT(*) as jumlah');
		$this->db->from('tbl_konseling_kasus');
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('nim', $binaan_nims);
		}
		$this->db->group_by('status_tahap');
		$tahap_res = $this->db->get()->result_array();
		$data['stats_tahap'] = array_column($tahap_res, 'jumlah', 'status_tahap');

		// 7. Tren Pelanggaran & Kasus 6 Bulan Terakhir
		$start_6mo = date('Y-m-01', strtotime('-5 months'));
		$data['grafik_bk_bulan'] = [];
		$data['grafik_bk_pelanggaran'] = [];
		$data['grafik_bk_kasus'] = [];

		$p_counts = [];
		$this->db->select("DATE_FORMAT(pelanggaran_tgl, '%Y-%m') as ym, COUNT(id) as total");
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('nim', $binaan_nims);
		}
		if ($this->Pelanggaran_model->has_semester_column()) {
			$this->db->where('semester', $bk_sem_aktif);
		}
		$this->db->where('pelanggaran_tgl >=', $start_6mo);
		$this->db->group_by("DATE_FORMAT(pelanggaran_tgl, '%Y-%m')");
		$p_res = $this->db->get('tbl_pelanggaran_siswa')->result();
		foreach ($p_res as $pr) {
			$p_counts[$pr->ym] = (int)$pr->total;
		}

		$k_counts = [];
		$this->db->select("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(kasus_id) as total");
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('nim', $binaan_nims);
		}
		$this->db->where('created_at >=', $start_6mo);
		$this->db->group_by("DATE_FORMAT(created_at, '%Y-%m')");
		$k_res = $this->db->get('tbl_konseling_kasus')->result();
		foreach ($k_res as $kr) {
			$k_counts[$kr->ym] = (int)$kr->total;
		}

		for ($i = 5; $i >= 0; $i--) {
			$month_ts = strtotime("-$i months");
			$ym = date('Y-m', $month_ts);
			$data['grafik_bk_bulan'][] = date('M Y', $month_ts);
			$data['grafik_bk_pelanggaran'][] = $p_counts[$ym] ?? 0;
			$data['grafik_bk_kasus'][] = $k_counts[$ym] ?? 0;
		}

		// 8. Pelanggaran & Absensi Piket Hari Ini
		$today = date('Y-m-d');
		$data['pelanggaran_hari_ini'] = $this->db->where('pelanggaran_tgl', $today)->count_all_results('tbl_pelanggaran_siswa');
		
		$this->db->select('ps.*, s.nama, s.foto, r.rombel_nama, p.pelanggaran_nama');
		$this->db->from('tbl_pelanggaran_siswa ps');
		$this->db->join('tbl_siswa s', 'ps.nim = s.nim');
		$this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
		$this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left');
		$this->db->where('ps.pelanggaran_tgl', $today);
		if (!empty($binaan_nims) && $level !== 'administrator') {
			$this->db->where_in('ps.nim', $binaan_nims);
		}
		$this->db->order_by('ps.id', 'DESC');
		$this->db->limit(5);
		$data['pelanggaran_terkini_list'] = $this->db->get()->result();
	}

	public function cetak_raport($siswa)
	{
		$this->load->model('Pelanggaran_model');
		$this->load->model('Guru_model');

		$level = $this->session->userdata('level');
		$username = $this->session->userdata('username');
		$is_bk = $this->session->userdata('is_bk');

		$tanggal = (isset($_GET['tanggal']) ? $_GET['tanggal'] : null) ? $this->input->get('tanggal') : '2025';

		// Ambil data siswa terlebih dahulu
		$siswa_data = $this->Pelanggaran_model->get_siswa($siswa)->row_array();

		// Pastikan $siswa_data tidak kosong
		if (!$siswa_data) {
			show_error("Data siswa tidak ditemukan.");
		}

		// --- ACCESS CONTROL ---
		$allowed = false;
		if ($level == 'administrator') {
			$allowed = true;
		} elseif ($level == 'guru') {
			if ($is_bk) {
				$allowed = true;
			} else {
				$current_guru = $this->Guru_model->get_guru_by_nip($username);
				if ($current_guru) {
					$my_id = $current_guru['guru_id'];
					if ($my_id == $siswa_data['walikelas_id'] || (isset($siswa_data['gurubp_id']) && $my_id == $siswa_data['gurubp_id'])) {
						$allowed = true;
					}
				}
			}
		} elseif ($level == 'siswa' && $username == $siswa) {
			$allowed = true;
		}

		if (!$allowed) {
			$this->load->view('head');
			echo "<div class='container mt-5 pt-5'><div class='alert alert-danger'>
                    <h4 class='alert-heading'><i class='bi bi-exclamation-octagon me-2'></i>Akses Dibatasi</h4>
                    <p>Mohon maaf, Anda tidak memiliki otoritas untuk melihat atau mencetak raport siswa ini.</p>
                    <hr>
                    <p class='mb-0'>Hanya <strong>Administrator</strong>, <strong>Guru BK</strong>, atau <strong>Wali Kelas</strong> yang bersangkutan yang dapat mengakses halaman ini.</p>
                  </div>
                  <button onclick='history.back()' class='btn btn-secondary'><i class='bi bi-arrow-left me-2'></i>Kembali</button>
                  </div>";
			$this->load->view('footer');
			return;
		}
		// ----------------------

		// Ambil data wali kelas berdasarkan walikelas_id
		$walikelas = $this->Pelanggaran_model->get_guru($siswa_data['walikelas_id'])->row_array();
		$bp = (isset($siswa_data['gurubp_id'])) ? $this->Pelanggaran_model->get_guru($siswa_data['gurubp_id'])->row_array() : null;

		// Siapkan data ke view
		$data = array(
			'siswa' => $siswa_data,
			'pelanggaran_siswa' => $this->Pelanggaran_model->get_pelanggaran_siswa($siswa, $tanggal)->result(),
			'reward_siswa' => $this->Pelanggaran_model->get_reward_siswa($siswa, $tanggal)->result(),
			'walikelas' => $walikelas,
			'bp' => $bp,
		);

		// Load view
		$this->load->view('cetak_raport', $data);
	}

	public function cetak_semua()
	{
		date_default_timezone_set('Asia/Jakarta');
		$this->load->model('Pelanggaran_model');
		$this->load->model('Guru_model');

		$level = $this->session->userdata('level');
		$username = $this->session->userdata('username');
		$is_bk = $this->session->userdata('is_bk');

		$kelas_id = $this->input->get('kelas');

		if (!$kelas_id) {
			show_error('Kelas belum dipilih.');
		}

		// --- ACCESS CONTROL ---
		$allowed = false;
		if ($level == 'administrator') {
			$allowed = true;
		} elseif ($level == 'guru') {
			if ($is_bk) {
				$allowed = true;
			} else {
				$current_guru = $this->Guru_model->get_guru_by_nip($username);
				if ($current_guru) {
					$my_id = $current_guru['guru_id'];
					$rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $kelas_id])->row_array();
					if ($rombel && $rombel['walikelas_id'] == $my_id) {
						$allowed = true;
					}
				}
			}
		}

		if (!$allowed) {
			$this->load->view('head');
			echo "<div class='container mt-5 pt-5'><div class='alert alert-danger'>
                    <h4 class='alert-heading'><i class='bi bi-exclamation-octagon me-2'></i>Akses Dibatasi</h4>
                    <p>Mohon maaf, Anda tidak memiliki otoritas untuk melihat atau mencetak raport kelas ini.</p>
                    <hr>
                    <p class='mb-0'>Hanya <strong>Administrator</strong>, <strong>Guru BK</strong>, atau <strong>Wali Kelas</strong> dari rombel ini yang dapat mengakses halaman ini.</p>
                  </div>
                  <button onclick='history.back()' class='btn btn-secondary'><i class='bi bi-arrow-left me-2'></i>Kembali</button>
                  </div>";
			$this->load->view('footer');
			return;
		}
		// ----------------------

		// Default ke tahun berjalan jika tidak ada parameter tanggal
		$tanggal = $this->input->get('tanggal');
		if (empty($tanggal)) {
			$tanggal = date('Y'); // Tahun berjalan
		}

		// Ambil semua data siswa
		$semua_siswa = $this->Pelanggaran_model->get_siswa_all($kelas_id)->result();

		$data = [];
		$rombel_bp_cache = []; // Cache untuk menyimpan data guru BK per rombel

		foreach ($semua_siswa as $siswa) {
			// Ambil data pelengkap per siswa
			$walikelas = $this->Pelanggaran_model->get_guru($siswa->walikelas_id)->row_array();

			// Ambil guru BK berdasarkan rombel_id (bukan dari siswa individual)
			$rombel_id = $siswa->rombel_id;
			if (!isset($rombel_bp_cache[$rombel_id])) {
				$rombel_bp_cache[$rombel_id] = $this->Guru_model->get_guru_bk_by_rombel($rombel_id);
			}
			$bp = $rombel_bp_cache[$rombel_id];

			$data[] = [
				'siswa' => $siswa,
				'pelanggaran_siswa' => $this->Pelanggaran_model->get_pelanggaran_siswa($siswa->nim, $tanggal)->result(),
				'reward_siswa' => $this->Pelanggaran_model->get_reward_siswa($siswa->nim, $tanggal)->result(),
				'walikelas' => $walikelas,
				'bp' => $bp,
			];
		}

		$this->load->view('cetak_raport_semua', [
			'datasiswa' => $data,
			'tahun' => $tanggal
		]);
	}

	public function cetak_pdf_semua()
	{
		$this->load->model('Pelanggaran_model');
		$this->load->model('Guru_model');
		$this->load->library('Dompdf_library');

		// Default ke tahun berjalan jika tidak ada parameter tanggal
		$tanggal = $this->input->get('tanggal');
		if (empty($tanggal)) {
			$tanggal = date('Y'); // Tahun berjalan
		}

		// Ambil semua data siswa
		$datasiswa = $this->Pelanggaran_model->get_all_siswa(); // Pastikan method ini ada

		$data = [];
		$rombel_bp_cache = []; // Cache untuk menyimpan data guru BK per rombel

		foreach ($datasiswa as $s) {
			$siswa = $s->nim;
			$siswa_data = $this->Pelanggaran_model->get_siswa($siswa)->row();

			if ($siswa_data) {
				// Ambil guru BK berdasarkan rombel_id (bukan dari siswa individual)
				$rombel_id = $siswa_data->rombel_id;
				if (!isset($rombel_bp_cache[$rombel_id])) {
					$rombel_bp_cache[$rombel_id] = $this->Guru_model->get_guru_bk_by_rombel($rombel_id);
				}
				$bp = $rombel_bp_cache[$rombel_id];

				$data[] = [
					'siswa' => $siswa_data,
					'pelanggaran_siswa' => $this->Pelanggaran_model->get_pelanggaran_siswa($siswa, $tanggal)->result(),
					'reward_siswa' => $this->Pelanggaran_model->get_reward_siswa($siswa, $tanggal)->result(),
					'walikelas' => $this->Pelanggaran_model->get_guru($siswa_data->walikelas_id)->row_array(),
					'bp' => $bp,
				];
			}
		}

		$html = $this->load->view('cetak_raport_pdf', ['datasiswa' => $data], true);

		$dompdf = $this->dompdf_library->load();
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		$dompdf->stream("raport_siaga_patas.pdf", array("Attachment" => false));
	}




	private function _get_ranking_paralel($tahun_id = null)
	{
        $cache_file = APPPATH . 'cache/ranking_paralel_' . ($tahun_id ?: 'all') . '.json';
        if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 3600) {
            $cached_data = json_decode(file_get_contents($cache_file), true);
            if ($cached_data) return $cached_data;
        }

        $subjects = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos', 'kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];

        $rankings = [
            'X' => [],
            'XI' => [],
            'XII' => []
        ];

        $semesters_map = [
            'XII' => ['sems' => [5, 6], 'where' => "r.rombel_nama LIKE 'XII%'"],
            'XI'  => ['sems' => [3, 4], 'where' => "r.rombel_nama LIKE 'XI%' AND r.rombel_nama NOT LIKE 'XII%'"],
            'X'   => ['sems' => [1, 2], 'where' => "r.rombel_nama LIKE 'X%' AND r.rombel_nama NOT LIKE 'XI%' AND r.rombel_nama NOT LIKE 'XII%'"]
        ];

        foreach ($semesters_map as $kelas => $config) {
            // Build the dynamic sum SQL string for this class
            $sum_sql_parts = [];
            foreach ($subjects as $sub) {
                foreach ($config['sems'] as $sem) {
                    $sum_sql_parts[] = "IFNULL(n.{$sub}_{$sem}, 0)";
                }
            }
            $total_sql = implode(' + ', $sum_sql_parts);

            $this->db->select("n.nim, s.nama as nama_siswa, r.rombel_nama, s.foto, ($total_sql) as total", FALSE);
            $this->db->from('tbl_nilai n');
            $this->db->join('tbl_siswa s', 'n.nim = s.nim', 'left');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
            $this->db->where($config['where'], null, false);
            
            if ($tahun_id) {
                $this->db->where('r.tahun_id', $tahun_id);
            }
            
            $this->db->having('total >', 0);
            $this->db->order_by('total', 'DESC');
            $this->db->limit(3);

            $results = $this->db->get()->result_array();
            
            foreach ($results as $res) {
                $rankings[$kelas][] = [
                    'nim' => $res['nim'],
                    'nama' => $res['nama_siswa'],
                    'rombel' => $res['rombel_nama'],
                    'total' => (float)$res['total'],
                    'foto' => $res['foto']
                ];
            }
        }

        @file_put_contents($cache_file, json_encode($rankings));
        return $rankings;
    }

	public function materi_siswa($jadwal_id)
	{
		if ($this->session->userdata('level') != 'siswa') {
			redirect('home');
			return;
		}

		$this->load->model(['Materi_model', 'Jadwal_model']);
		$jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
		if (!$jadwal) {
			redirect('home');
			return;
		}

		$data['materi'] = $this->Materi_model->get_materi_by_jadwal($jadwal_id, 1); // Only active for students
		$mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
		$data['info'] = [
			'id' => $jadwal->id,
			'mapel' => $mapel ? $mapel->nama_mapel : 'Subject',
		];

		$nim = $this->session->userdata('username');
		$selesai = $this->db->get_where('tbl_materi_selesai', ['siswa_nim' => $nim])->result_array();
		$all_selesai_ids = array_column($selesai, 'materi_id');
		$materi_ids = array_column($data['materi'], 'id');
		$data['selesai_ids'] = array_intersect($all_selesai_ids, $materi_ids);

		$respon = $this->db->get_where('tbl_materi_respon', ['siswa_nim' => $nim])->result_array();
		$data['respon_data'] = array_column($respon, null, 'materi_id');

		// Calculate completion statistics
		$total_materi = count($data['materi']);
		$completed_count = count($data['selesai_ids']);
		$incomplete_count = $total_materi - $completed_count;
		$completion_percentage = $total_materi > 0 ? round(($completed_count / $total_materi) * 100) : 0;

		$data['stats'] = [
			'total' => $total_materi,
			'completed' => $completed_count,
			'incomplete' => $incomplete_count,
			'percentage' => $completion_percentage
		];

		$this->load->view('head', $data);
		$this->load->view('siswa/materi_view', $data);
		$this->load->view('footer', $data);
	}

	public function buka_materi($materi_id)
	{
		$level = $this->session->userdata('level');
		$current_role = $this->session->userdata('current_role') ?: $level;
		$is_guru_or_admin = in_array($level, ['administrator', 'guru', 'admin', 'superadmin']) || in_array($current_role, ['administrator', 'guru', 'admin', 'superadmin']);

		if ($level != 'siswa' && !$is_guru_or_admin) {
			redirect('home');
			return;
		}

		$this->load->model('Materi_model');
		$data['materi'] = $this->Materi_model->get_materi_by_id($materi_id);
		if (!$data['materi']) {
			$this->session->set_flashdata('error', 'Materi tidak ditemukan.');
			redirect('home');
			return;
		}

		if (!$is_guru_or_admin && $data['materi']->status == 0) {
			$this->session->set_flashdata('error', 'Materi belum diaktifkan oleh guru.');
			redirect('home');
			return;
		}

		$data['is_simulasi'] = $is_guru_or_admin;
		$nim = $this->session->userdata('username');
		$data['is_selesai'] = $this->db->get_where('tbl_materi_selesai', ['materi_id' => $materi_id, 'siswa_nim' => $nim])->row();
		$data['respon'] = $this->db->get_where('tbl_materi_respon', ['materi_id' => $materi_id, 'siswa_nim' => $nim])->row();

		$this->load->view('head', $data);
		$this->load->view('siswa/materi_detail_view', $data);
		$this->load->view('footer', $data);
	}

	public function tandai_materi_selesai($materi_id)
	{
		$level = $this->session->userdata('level');
		$current_role = $this->session->userdata('current_role') ?: $level;
		$is_guru_or_admin = in_array($level, ['administrator', 'guru', 'admin', 'superadmin']) || in_array($current_role, ['administrator', 'guru', 'admin', 'superadmin']);

		if ($level != 'siswa' && !$is_guru_or_admin) {
			echo json_encode(['status' => false, 'message' => 'Unauthorized']);
			return;
		}

		$nim = $this->session->userdata('username');
		$check = $this->db->get_where('tbl_materi_selesai', ['materi_id' => $materi_id, 'siswa_nim' => $nim])->row();

		if ($check) {
			$this->db->delete('tbl_materi_selesai', ['id' => $check->id]);
			echo json_encode(['status' => true, 'action' => 'removed']);
		} else {
			$this->db->insert('tbl_materi_selesai', ['materi_id' => $materi_id, 'siswa_nim' => $nim]);
			echo json_encode(['status' => true, 'action' => 'added']);
		}
	}

	public function simpan_respon_materi()
	{
		$level = $this->session->userdata('level');
		$current_role = $this->session->userdata('current_role') ?: $level;
		$is_guru_or_admin = in_array($level, ['administrator', 'guru', 'admin', 'superadmin']) || in_array($current_role, ['administrator', 'guru', 'admin', 'superadmin']);

		if ($level != 'siswa' && !$is_guru_or_admin) {
			echo json_encode(['status' => false, 'message' => 'Unauthorized']);
			return;
		}

		$this->load->model('Materi_model');

		$jawaban = $this->input->post('jawaban');
		$materi_id = $this->input->post('materi_id');
		$siswa_nim = $this->session->userdata('username');

		// Logging for debug
		error_log("Materi Respon: nim=$siswa_nim, id=$materi_id, has_file=" . (!empty($_FILES['file_respon']['name']) ? 'YES' : 'NO'));

		$data = [
			'materi_id' => $materi_id,
			'siswa_nim' => $siswa_nim,
			'jawaban' => $jawaban,
			'created_at' => date('Y-m-d H:i:s')
		];

		// Handle File Upload
		if (!empty($_FILES['file_respon']['name'])) {
			$config['upload_path'] = './assets/materi_respon/';
			$config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
			$config['max_size'] = 5120; // Increase to 5MB for safety
			$config['file_name'] = 'respon_' . time() . '_' . $siswa_nim;

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, true);
			}

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('file_respon')) {
				$data['file_respon'] = $this->upload->data('file_name');
				error_log("Upload Success: " . $data['file_respon']);
			} else {
				$error = $this->upload->display_errors('', '');
				error_log("Upload Error: " . $error);
				echo json_encode(['status' => false, 'message' => 'Gagal upload: ' . $error]);
				return;
			}
		}

		if (empty($jawaban) && empty($data['file_respon'])) {
			echo json_encode(['status' => false, 'message' => 'Harap isi jawaban atau lampirkan file']);
			return;
		}

		if ($this->Materi_model->insert_materi_respon($data)) {
			// Otomatis tandai materi selesai jika siswa berhasil mengumpulkan respon/tugas
			$exists_selesai = $this->db->get_where('tbl_materi_selesai', [
				'materi_id' => $materi_id,
				'siswa_nim' => $siswa_nim
			])->row();

			if (!$exists_selesai) {
				$this->db->insert('tbl_materi_selesai', [
					'materi_id' => $materi_id,
					'siswa_nim' => $siswa_nim,
					'created_at' => date('Y-m-d H:i:s')
				]);
			}

			echo json_encode(['status' => true, 'message' => 'Jawaban & respon materi berhasil dikumpulkan!']);
		} else {
			error_log("Database Error: " . $this->db->error()['message']);
			echo json_encode(['status' => false, 'message' => 'Gagal menyimpan ke database.']);
		}
	}

	public function kuis_siswa($jadwal_id)
	{
		if ($this->session->userdata('level') != 'siswa') {
			redirect('home');
			return;
		}

		$this->load->model(['Kuis_model', 'Jadwal_model']);
		$jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
		if (!$jadwal) {
			redirect('home');
			return;
		}

		$nim = $this->session->userdata('username');
		$data['kuis'] = $this->Kuis_model->get_kuis_visible_for_siswa($jadwal_id, $nim);
		$data['nim'] = $nim;
		$mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
		$data['info'] = [
			'mapel' => $mapel ? $mapel->nama_mapel : 'Subject',
		];

		$this->load->view('head', $data);
		$this->load->view('siswa/kuis_list', $data);
		$this->load->view('footer', $data);
	}

	public function kerjakan_kuis($kuis_id)
	{
		if ($this->session->userdata('level') != 'siswa') {
			redirect('home');
			return;
		}

		$this->load->model('Kuis_model');
		$nim = $this->session->userdata('username');
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		$this->output->set_header('Cache-Control: post-check=0, pre-check=0', false);
		$this->output->set_header('Pragma: no-cache');
		$this->output->set_header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');
		$data['kuis'] = $this->Kuis_model->get_kuis_by_id($kuis_id);
		if (!$data['kuis']) {
			redirect('home');
			return;
		}

		if (!$this->Kuis_model->siswa_can_access_kuis($data['kuis'], $nim)) {
			$this->session->set_flashdata('error', 'Kuis susulan ini hanya untuk siswa yang belum mengikuti ujian utama.');
			redirect('home/kuis_siswa/' . $data['kuis']->jadwal_id);
			return;
		}

		// Validasi Jadwal Waktu Kuis Siswa
		$now = date('Y-m-d H:i:s');
		$has_remedial = $this->db->where('kuis_id', $kuis_id)
			->where('siswa_nim', $nim)
			->where('waktu_selesai_remedial >=', $now)
			->count_all_results('tbl_kuis_remedial') > 0;

		if (!$has_remedial) {
			if (!empty($data['kuis']->waktu_mulai) && $now < $data['kuis']->waktu_mulai) {
				$this->session->set_flashdata('error', 'Kuis belum dibuka! Jadwal kuis dimulai pada: ' . date('d M Y, H:i', strtotime($data['kuis']->waktu_mulai)) . ' WIB.');
				redirect('home');
				return;
			}
			if (!empty($data['kuis']->waktu_selesai) && $now > $data['kuis']->waktu_selesai) {
				$this->session->set_flashdata('error', 'Waktu pengerjaan kuis telah berakhir pada: ' . date('d M Y, H:i', strtotime($data['kuis']->waktu_selesai)) . ' WIB.');
				redirect('home');
				return;
			}
		}

		$status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
		$status_value = $status ? strtolower(trim((string) $status->status)) : '';
		if ($status_value == 'selesai') {
			$this->session->set_flashdata('error', 'Anda sudah mengerjakan kuis ini.');
			redirect('home');
			return;
		}
		if ($status_value == 'diskualifikasi') {
			$this->session->set_flashdata('error', 'Akses kuis dikunci karena Anda terdiskualifikasi. Minta guru untuk reset/izinkan ulang.');
			redirect('home');
			return;
		}

		$all_soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);
		$prepared = $this->Kuis_model->prepare_soal_for_siswa(
			$all_soal,
			$data['kuis'],
			$status && !empty($status->soal_terpilih) ? $status->soal_terpilih : null
		);
		$data['soal'] = $prepared['soal'];
		$saved_order = $prepared['saved_order'];

		if (!$status) {
			$this->db->insert('tbl_kuis_hasil', [
				'kuis_id' => $kuis_id,
				'siswa_nim' => $nim,
				'status' => 'proses',
				'soal_terpilih' => json_encode($saved_order),
				'waktu_mulai' => date('Y-m-d H:i:s')
			]);
			$status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
		} else {
		    // Update soal_terpilih jika belum ada (record lama)
		    $update_fields = [];
		    if (empty($status->soal_terpilih)) {
		        $update_fields['soal_terpilih'] = json_encode($saved_order);
		        $status->soal_terpilih = json_encode($saved_order);
		    }
		    // Update waktu_mulai jika NULL (record lama sebelum fitur timer)
		    if (empty($status->waktu_mulai)) {
		        $update_fields['waktu_mulai'] = date('Y-m-d H:i:s');
		        $status->waktu_mulai = date('Y-m-d H:i:s');
		    }
		    if (!empty($update_fields)) {
		        $this->db->where('id', $status->id)->update('tbl_kuis_hasil', $update_fields);
		    }
		}

		$data['hasil'] = $status;
		$started_at = $status && !empty($status->waktu_mulai) ? strtotime($status->waktu_mulai) : time();
		$elapsed_seconds = max(0, time() - $started_at);
		$total_seconds = ((int) $data['kuis']->durasi_menit) * 60;
		$data['remaining_seconds'] = max(0, $total_seconds - $elapsed_seconds);

		$this->load->view('head', $data);
		$this->load->view('siswa/kerjakan_kuis', $data);
		$this->load->view('footer', $data);
	}

	private function _ensure_kuis_hasil_pelanggaran_cols()
	{
		if (!$this->db->table_exists('tbl_kuis_hasil')) {
			return;
		}
		if (!$this->db->field_exists('jumlah_pelanggaran', 'tbl_kuis_hasil')) {
			$this->db->query("ALTER TABLE tbl_kuis_hasil ADD COLUMN jumlah_pelanggaran INT(4) NOT NULL DEFAULT 0");
		}
		if (!$this->db->field_exists('log_pelanggaran', 'tbl_kuis_hasil')) {
			$this->db->query("ALTER TABLE tbl_kuis_hasil ADD COLUMN log_pelanggaran TEXT NULL");
		}
	}

	public function catat_pelanggaran_kuis()
	{
		if ($this->session->userdata('level') != 'siswa') {
			$this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
			return;
		}

		$this->_ensure_kuis_hasil_pelanggaran_cols();

		$kuis_id = (int) $this->input->post('kuis_id');
		$jumlah = max(1, (int) $this->input->post('jumlah_pelanggaran'));
		$alasan = trim((string) $this->input->post('alasan', TRUE)) ?: 'Terdeteksi meninggalkan halaman ujian';
		$nim = (string) $this->session->userdata('username');
		$now = date('Y-m-d H:i:s');

		$this->load->model('Kuis_model');
		$status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);

		$existing_log = [];
		if ($status && !empty($status->log_pelanggaran)) {
			$decoded = json_decode((string) $status->log_pelanggaran, true);
			if (is_array($decoded)) {
				$existing_log = $decoded;
			}
		}
		$existing_log[] = [
			'waktu'  => $now,
			'alasan' => $alasan,
		];

		if ($status) {
			$prev_count = isset($status->jumlah_pelanggaran) ? (int) $status->jumlah_pelanggaran : 0;
			$this->db->where('id', $status->id)->update('tbl_kuis_hasil', [
				'jumlah_pelanggaran' => max($prev_count + 1, $jumlah),
				'log_pelanggaran'    => json_encode($existing_log, JSON_UNESCAPED_UNICODE),
			]);
		} else {
			$this->db->insert('tbl_kuis_hasil', [
				'kuis_id'            => $kuis_id,
				'siswa_nim'          => $nim,
				'status'             => 'proses',
				'waktu_mulai'        => $now,
				'jumlah_pelanggaran' => $jumlah,
				'log_pelanggaran'    => json_encode($existing_log, JSON_UNESCAPED_UNICODE),
			]);
		}

		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => true]));
	}

	public function diskualifikasi_kuis()
	{
		if ($this->session->userdata('level') != 'siswa') {
			$this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
			return;
		}

		$this->_ensure_kuis_hasil_pelanggaran_cols();
		$kuis_id = $this->input->post('kuis_id');
		$jawaban = $this->input->post('jawaban');
		$jumlah_pelanggaran = (int) $this->input->post('jumlah_pelanggaran');
		$nim = $this->session->userdata('username');
		$now = date('Y-m-d H:i:s');

		$this->load->model('Kuis_model');
		$status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
		$status_value = $status ? strtolower(trim((string) $status->status)) : '';
		if ($status_value == 'selesai') {
			$this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
			return;
		}

		$kuis = $this->db->get_where('tbl_kuis', ['id' => $kuis_id])->row();
		$status_akhir = 'diskualifikasi';
		if ($kuis && isset($kuis->require_guru_izin) && (int)$kuis->require_guru_izin === 0) {
			$status_akhir = 'proses';
		}

		if ($status) {
			$this->db->where(['kuis_id' => $kuis_id, 'siswa_nim' => $nim]);
			$update_data = [
				'jawaban_json' => json_encode($jawaban ?: []),
				'status' => $status_akhir
			];
			if ($status_akhir == 'diskualifikasi') {
				$update_data['skor'] = 0;
				$update_data['waktu_selesai'] = $now;
			}
			if ($jumlah_pelanggaran > 0) {
				$prev_p = isset($status->jumlah_pelanggaran) ? (int) $status->jumlah_pelanggaran : 0;
				$update_data['jumlah_pelanggaran'] = max($prev_p, $jumlah_pelanggaran);
			}
			$ok = $this->db->update('tbl_kuis_hasil', $update_data);
		} else {
			$insert_data = [
				'kuis_id' => $kuis_id,
				'siswa_nim' => $nim,
				'jawaban_json' => json_encode($jawaban ?: []),
				'status' => $status_akhir,
				'waktu_mulai' => $now
			];
			if ($status_akhir == 'diskualifikasi') {
				$insert_data['skor'] = 0;
				$insert_data['waktu_selesai'] = $now;
			}
			$ok = $this->db->insert('tbl_kuis_hasil', $insert_data);
		}

		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => (bool) $ok]));
	}

	public function cek_akses_kuis()
	{
		if ($this->session->userdata('level') != 'siswa') {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'allowed' => false,
				'message' => 'Akses tidak valid.'
			]));
			return;
		}

		$kuis_id = $this->input->post('kuis_id');
		$nim = $this->session->userdata('username');

		$this->load->model('Kuis_model');
		$kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
		if (!$kuis || !$this->Kuis_model->siswa_can_access_kuis($kuis, $nim)) {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'allowed' => false,
				'message' => 'Kuis susulan ini hanya untuk siswa yang belum mengikuti ujian utama.'
			]));
			return;
		}

		$status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
		$status_value = $status ? strtolower(trim((string) $status->status)) : '';

		if ($status_value == 'diskualifikasi') {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'allowed' => false,
				'message' => 'Akses kuis dikunci karena Anda terdiskualifikasi. Minta guru untuk reset/izinkan ulang.'
			]));
			return;
		}

		if ($status_value == 'selesai') {
			$this->output->set_content_type('application/json')->set_output(json_encode([
				'allowed' => false,
				'message' => 'Anda sudah menyelesaikan kuis ini.'
			]));
			return;
		}

		$this->output->set_content_type('application/json')->set_output(json_encode([
			'allowed' => true,
			'message' => 'OK'
		]));
	}

	public function autosave_kuis()
	{
		if ($this->session->userdata('level') != 'siswa') {
			$this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
			return;
		}

		$this->_ensure_kuis_hasil_pelanggaran_cols();
		$kuis_id = $this->input->post('kuis_id');
		$jawaban = $this->input->post('jawaban');
		$jumlah_pelanggaran = (int) $this->input->post('jumlah_pelanggaran');
		$nim = $this->session->userdata('username');

		$this->load->model('Kuis_model');
		$status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
		$status_value = $status ? strtolower(trim((string) $status->status)) : '';
		if (!$status || in_array($status_value, ['selesai', 'diskualifikasi'], true)) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
			return;
		}

		$this->db->where(['kuis_id' => $kuis_id, 'siswa_nim' => $nim, 'status' => 'proses']);
		$ok = $this->db->update('tbl_kuis_hasil', [
			'jawaban_json' => json_encode($jawaban ?: [])
		]);

		$this->output->set_content_type('application/json')->set_output(json_encode(['status' => (bool) $ok]));
	}

	public function submit_kuis()
	{
		$kuis_id = $this->input->post('kuis_id');
		$jawaban = $this->input->post('jawaban') ?: [];
		$nim = $this->session->userdata('username');

		$this->load->model('Kuis_model');
		$kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
		$current_status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
		$current_status_value = $current_status ? strtolower(trim((string) $current_status->status)) : '';
		if ($current_status_value == 'diskualifikasi') {
			$this->session->set_flashdata('error', 'Akses kuis dikunci. Minta guru untuk reset/izinkan ulang.');
			redirect('home');
			return;
		}

		$soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);
		if ($current_status && !empty($current_status->soal_terpilih)) {
			$selected_ids = json_decode($current_status->soal_terpilih, true);
			if (is_array($selected_ids) && !empty($selected_ids)) {
				$selected_ids = array_map('intval', $selected_ids);
				$soal = array_values(array_filter($soal, function ($s) use ($selected_ids) {
					return in_array((int) $s->id, $selected_ids, true);
				}));
			}
		}

		$skor_dapat = 0;
		$total_bobot = 0;

		if ($soal) {
			foreach ($soal as $s) {
				$user_ans = $jawaban[$s->id] ?? null;
				$bobot = isset($s->bobot) ? floatval($s->bobot) : 1;
				$total_bobot += $bobot;
				$point = 0;

				if ($user_ans !== null) {
					$has_options = (!empty($s->opsi_a) || !empty($s->opsi_b));
					if (($s->tipe_soal == 'pilihan_ganda' && $has_options) || $s->tipe_soal == 'benar_salah') {
						if (strtoupper(trim((string)$user_ans)) === strtoupper(trim((string)$s->jawaban_benar))) $point = $bobot;
					} elseif ($s->tipe_soal == 'ceklis') {
						if (is_array($user_ans)) {
							// Bersihkan spasi dan pastikan huruf besar (A, B, C)
							$kunci_arr = array_map('trim', explode(',', strtoupper($s->jawaban_benar)));
							$kunci_arr = array_filter($kunci_arr); // buang elemen kosong
							$jumlah_kunci = count($kunci_arr);
							$point_per_ceklis = $jumlah_kunci > 0 ? $bobot / $jumlah_kunci : 0;

							$ceklis_benar = 0;
							$ceklis_salah = 0;
							foreach ($user_ans as $ua) {
								if (in_array(strtoupper(trim($ua)), $kunci_arr)) {
									$ceklis_benar++;
								} else {
									$ceklis_salah++;
								}
							}

							$raw_point = ($ceklis_benar - $ceklis_salah) * $point_per_ceklis;
							$point = max(0, round($raw_point, 2));
						}
					} elseif ($s->tipe_soal == 'isian' || $s->tipe_soal == '' || ($s->tipe_soal == 'pilihan_ganda' && !$has_options)) {
						if (is_string($user_ans)) {
							$clean_user = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $user_ans)))));
							$clean_kunci = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $s->jawaban_benar)))));
							
							$is_benar = false;
							if ($clean_user === $clean_kunci) {
								$is_benar = true;
							} else {
								$pemisah = strpos($clean_kunci, '/') !== false ? '/' : (strpos($clean_kunci, '|') !== false ? '|' : '');
								if ($pemisah) {
									$kunci_arr = explode($pemisah, $clean_kunci);
									foreach ($kunci_arr as $k) {
										if (trim($k) === $clean_user) {
											$is_benar = true;
											break;
										}
									}
								}
							}

							if ($is_benar) {
								$point = $bobot;
							}
						}
					} elseif ($s->tipe_soal == 'matching') {
						$match_data = json_decode($s->matching_data, true);
						if (isset($match_data['pairs'])) {
							$is_match = true;
							foreach ($match_data['pairs'] as $idx => $p) {
								if (($user_ans[$idx] ?? '') != $p['right']) { $is_match = false; break; }
							}
							if ($is_match) $point = $bobot;
						}
					}
				}
				$skor_dapat += $point;
			}
		}

		$skor = ($total_bobot > 0) ? ($skor_dapat / $total_bobot) * 100 : 0;
		$is_cheating = $this->input->post('is_cheating');
		
		$status_akhir = 'selesai';
		if ($is_cheating == '1') {
			if (!isset($kuis->require_guru_izin) || (int)$kuis->require_guru_izin === 1) {
				$status_akhir = 'diskualifikasi';
			}
		}

		$this->_ensure_kuis_hasil_pelanggaran_cols();
		$jumlah_pelanggaran = (int) $this->input->post('jumlah_pelanggaran');
		$existing_hasil = $this->db->get_where('tbl_kuis_hasil', ['kuis_id' => $kuis_id, 'siswa_nim' => $nim])->row();
		$prev_pelanggaran = ($existing_hasil && isset($existing_hasil->jumlah_pelanggaran)) ? (int) $existing_hasil->jumlah_pelanggaran : 0;
		$final_pelanggaran = max($prev_pelanggaran, $jumlah_pelanggaran);

		$this->db->where(['kuis_id' => $kuis_id, 'siswa_nim' => $nim]);
		$this->db->update('tbl_kuis_hasil', [
			'skor' => $skor,
			'jawaban_json' => json_encode($jawaban),
			'status' => $status_akhir,
			'waktu_selesai' => date('Y-m-d H:i:s'),
			'jumlah_pelanggaran' => $final_pelanggaran
		]);

		$show_nilai = $kuis && isset($kuis->tampilkan_nilai) && (int) $kuis->tampilkan_nilai === 1;
		$message = $show_nilai ? 'Kuis berhasil dikirim! SKOR: ' . round($skor, 0) : 'Kuis berhasil dikirim!';
		$this->session->set_flashdata('success', $message);
		redirect('home/kuis_selesai/' . $kuis_id);
	}

	public function kuis_selesai($kuis_id)
	{
		if ($this->session->userdata('level') != 'siswa') {
			redirect('home');
			return;
		}

		$this->load->model('Kuis_model');
		$data['kuis'] = $this->Kuis_model->get_kuis_by_id($kuis_id);
		$nim = $this->session->userdata('username');
		$data['hasil'] = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);

		if (!$data['hasil'] || $data['hasil']->status != 'selesai') {
			redirect('home');
			return;
		}

		$this->load->view('head', $data);
		$this->load->view('siswa/kuis_selesai', $data);
		$this->load->view('footer', $data);
	}

	public function mapel()
	{
		if ($this->session->userdata('level') != 'siswa') {
			redirect('home');
			return;
		}

		$username = $this->session->userdata('username');
		$this->load->model(['Siswa_model', 'Nilai_mapel_model']);
		$siswa_data = $this->Siswa_model->get_siswa_by_user($username);
		
		$rombel_id = $siswa_data['rombel_id'] ?? 0;
		$grades_raw = $this->Nilai_mapel_model->get_subject_grades_by_siswa($siswa_data['nim'], $rombel_id);
		
		$data['student_subjects'] = [];
		foreach ($grades_raw as $g) {
			// Skip PPP / Pembiasaan
			if (stripos($g['nama_mapel'], 'PPP') !== false || stripos($g['nama_mapel'], 'Pembiasaan') !== false) {
				continue;
			}

			$scores = array_filter([$g['uh1'], $g['uh2'], $g['uts'], $g['uas'], $g['tugas1'], $g['tugas2'], $g['tugas3'], $g['tugas4']], function($v) { return $v !== null && $v > 0; });
			$avg = count($scores) > 0 ? array_sum($scores) / count($scores) : 0;
			
			$data['student_subjects'][] = [
				'jadwal_id' => $g['jadwal_id'],
				'nama' => $g['nama_mapel'],
				'score' => round($avg, 1),
				'has_score' => (count($scores) > 0),
                'details' => [
                    'UH1' => $g['uh1'], 'UH2' => $g['uh2'],
                    'T1' => $g['tugas1'], 'T2' => $g['tugas2'], 'T3' => $g['tugas3'], 'T4' => $g['tugas4'],
                    'UTS' => $g['uts'], 'UAS' => $g['uas']
                ]
			];
		}

		$data['judul'] = 'Daftar Mata Pelajaran';
		$data['siswa_data'] = $siswa_data;

		$this->load->view('head', $data);
		$this->load->view('siswa/mapel_list', $data);
		$this->load->view('footer', $data);
	}

    public function search_siswa_ajax()
    {
        $keyword = $this->input->get('q');
        if (empty($keyword)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([]));
            return;
        }
        
        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_rombel.rombel_nama, tbl_siswa.foto');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->group_start();
        $this->db->like('tbl_siswa.nama', $keyword);
        $this->db->or_like('tbl_siswa.nim', $keyword);
        $this->db->group_end();
        $this->db->where('tbl_siswa.status', '1'); // Aktif
        $this->db->limit(10);
        $result = $this->db->get()->result();
        
        $this->output->set_content_type('application/json')->set_output(json_encode($result));
    }

    public function portal()
    {
        $data['judul'] = 'Layanan Administrasi Digital';
        $this->load->view('head', $data);
        $this->load->view('portal_layanan', $data);
        $this->load->view('footer', $data);
    }

    public function ajax_piket_detail($type)
    {
        $tanggal_ini = date('Y-m-d');
        $html = '';

        if ($type === 'kesiangan') {
            $this->db->select('ps.*, p.pelanggaran_nama, s.nama, s.nim, r.rombel_nama');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
            $this->db->join('tbl_siswa s', 's.nim = ps.nim');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
            $this->db->where('ps.pelanggaran_tgl', $tanggal_ini);
            $this->db->group_start();
            $this->db->like('LOWER(p.pelanggaran_nama)', 'terlambat');
            $this->db->or_like('LOWER(p.pelanggaran_nama)', 'kesiangan');
            $this->db->group_end();
            $data = $this->db->get()->result();

            $html .= '<h5 class="fw-bold mb-3 text-warning"><i class="bi bi-alarm me-2"></i>Siswa Kesiangan Hari Ini</h5>';
            $html .= $this->_generate_table_siswa($data);
        } elseif ($type === 'penampilan') {
            $this->db->select('ps.*, p.pelanggaran_nama, s.nama, s.nim, r.rombel_nama');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
            $this->db->join('tbl_siswa s', 's.nim = ps.nim');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
            $this->db->where('ps.pelanggaran_tgl', $tanggal_ini);
            $this->db->group_start();
            $this->db->not_like('LOWER(p.pelanggaran_nama)', 'terlambat');
            $this->db->not_like('LOWER(p.pelanggaran_nama)', 'kesiangan');
            $this->db->group_end();
            $data = $this->db->get()->result();

            $html .= '<h5 class="fw-bold mb-3 text-danger"><i class="bi bi-scissors me-2"></i>Pelanggaran Penampilan / Lainnya Hari Ini</h5>';
            $html .= $this->_generate_table_siswa($data);
        } elseif ($type === 'siswa_absen') {
            $this->db->select('pa.*, s.nama, s.nim, r.rombel_nama');
            $this->db->from('tbl_piket_siswa_absen pa');
            $this->db->join('tbl_siswa s', 's.nim = pa.nim');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
            $this->db->where('pa.tanggal', $tanggal_ini);
            $this->db->where_in('LOWER(pa.keterangan)', ['sakit', 'izin', 'alpa', 'bolos']);
            $data = $this->db->get()->result();

            $html .= '<h5 class="fw-bold mb-3 text-secondary"><i class="bi bi-person-dash me-2"></i>Siswa Tidak Hadir Hari Ini</h5>';
            $html .= '<div class="table-responsive"><table class="table table-bordered table-striped small">
                        <thead class="table-light"><tr><th>No</th><th>NIM / Nama</th><th>Kelas</th><th>Keterangan</th></tr></thead><tbody>';
            if (empty($data)) {
                $html .= '<tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>';
            } else {
                $no = 1;
                foreach ($data as $row) {
                    $html .= '<tr>';
                    $html .= '<td class="text-center">' . $no++ . '</td>';
                    $html .= '<td><strong>' . htmlspecialchars($row->nama ?? '') . '</strong><br><small class="text-muted">' . htmlspecialchars($row->nim ?? '') . '</small></td>';
                    $html .= '<td>' . htmlspecialchars($row->rombel_nama ?? '') . '</td>';
                    $html .= '<td><span class="badge bg-secondary">' . htmlspecialchars($row->keterangan ?? '') . '</span></td>';
                    $html .= '</tr>';
                }
            }
            $html .= '</tbody></table></div>';
        } elseif ($type === 'guru_absen') {
            $this->db->select('ga.*, g.guru_nama, g.guru_nip');
            $this->db->from('tbl_piket_guru_absen ga');
            $this->db->join('tbl_guru g', 'g.guru_nip = ga.guru_nip', 'left');
            $this->db->where('ga.tanggal', $tanggal_ini);
            $data = $this->db->get()->result();

            $html .= '<h5 class="fw-bold mb-3 text-info"><i class="bi bi-journal-x me-2"></i>Guru Izin / Kosong Hari Ini</h5>';
            $html .= '<div class="table-responsive"><table class="table table-bordered table-striped small">
                        <thead class="table-light"><tr><th>No</th><th>NIP / Nama Guru</th><th>Keterangan</th></tr></thead><tbody>';
            if (empty($data)) {
                $html .= '<tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>';
            } else {
                $no = 1;
                foreach ($data as $row) {
                    $html .= '<tr>';
                    $html .= '<td class="text-center">' . $no++ . '</td>';
                    $html .= '<td><strong>' . htmlspecialchars($row->guru_nama ?? ($row->guru_nip ?? '-')) . '</strong><br><small class="text-muted">' . htmlspecialchars($row->guru_nip ?? '') . '</small></td>';
                    $html .= '<td>' . htmlspecialchars($row->keterangan ?? '') . '</td>';
                    $html .= '</tr>';
                }
            }
            $html .= '</tbody></table></div>';
        }

        echo json_encode(['status' => true, 'html' => $html]);
    }

    private function _generate_table_siswa($data)
    {
        $html = '<div class="table-responsive"><table class="table table-bordered table-striped small">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIM / Nama</th>
                            <th>Kelas</th>
                            <th>Pelanggaran</th>
                        </tr>
                    </thead>
                    <tbody>';
        if (empty($data)) {
            $html .= '<tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>';
        } else {
            $no = 1;
            foreach ($data as $row) {
                $html .= '<tr>';
                $html .= '<td class="text-center">' . $no++ . '</td>';
                $html .= '<td><strong>' . htmlspecialchars($row->nama ?? '') . '</strong><br><small class="text-muted">' . htmlspecialchars($row->nim ?? '') . '</small></td>';
                $html .= '<td>' . htmlspecialchars($row->rombel_nama ?? '') . '</td>';
                $html .= '<td>' . htmlspecialchars($row->pelanggaran_nama ?? '') . '</td>';
                $html .= '</tr>';
            }
        }
        $html .= '</tbody></table></div>';
        return $html;
    }

    public function ajax_ppp_notification()
    {
        $tanggal_ini = date('Y-m-d');
        $hari_map = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        $hari_ini = $hari_map[date('l')];

        $this->db->select('j.id as jadwal_id, g.guru_id, g.guru_nip, g.guru_namalengkap, r.rombel_nama, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "'.$tanggal_ini.'") as sudah_input_jurnal, (SELECT COUNT(id) FROM tbl_absensi_ppp WHERE jadwal_id = j.id AND tanggal = "'.$tanggal_ini.'") as sudah_input_absen');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();
        $this->db->where('j.hari', $hari_ini);
        $petugas_ppp = $this->db->get()->result();

        $current_nama = $this->session->userdata('nama') ?? '';
        $current_nip = $this->session->userdata('username') ?? '';
        $user_belum = false;
        $user_jadwal_id = null;

        $ppp_belum_isi = [];
        foreach($petugas_ppp as $ppp) {
            if($ppp->sudah_input_jurnal == 0 || $ppp->sudah_input_absen == 0) {
                $nama = explode(' ', trim($ppp->guru_namalengkap))[0];
                $ppp_belum_isi[] = "<strong>{$nama}</strong> ({$ppp->rombel_nama})";

                if (!empty($current_nip) && isset($ppp->guru_nip) && $ppp->guru_nip == $current_nip) {
                    $user_belum = true;
                    $user_jadwal_id = $ppp->jadwal_id;
                } elseif (!empty($current_nama) && stripos($ppp->guru_namalengkap, $current_nama) !== false) {
                    $user_belum = true;
                    $user_jadwal_id = $ppp->jadwal_id;
                }
            }
        }

        header('Content-Type: application/json');
        echo json_encode([
            'count' => count($ppp_belum_isi),
            'hari' => $hari_ini,
            'list' => implode(', ', $ppp_belum_isi),
            'user_belum' => $user_belum,
            'user_jadwal_id' => $user_jadwal_id
        ]);
    }

    /**
     * Ambil detail berita website resmi untuk dibaca langsung di dashboard (AJAX)
     */
    public function berita_detail_ajax($id = null)
    {
        $this->output->set_content_type('application/json');

        if (!$this->session->userdata('user_id')) {
            $this->output->set_status_header(401)->set_output(json_encode([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.'
            ]));
            return;
        }

        if (empty($id) || !is_numeric($id)) {
            $this->output->set_status_header(400)->set_output(json_encode([
                'success' => false,
                'message' => 'ID berita tidak valid.'
            ]));
            return;
        }

        if (!$this->db->table_exists('tbl_web_berita')) {
            $this->output->set_status_header(404)->set_output(json_encode([
                'success' => false,
                'message' => 'Data berita belum tersedia.'
            ]));
            return;
        }

        $this->load->model('Web_model');
        $berita = $this->Web_model->get_berita_by_id((int) $id);
        if (!$berita || ($berita->status ?? '') !== 'publish') {
            $this->output->set_status_header(404)->set_output(json_encode([
                'success' => false,
                'message' => 'Berita tidak ditemukan.'
            ]));
            return;
        }

        $this->Web_model->increment_berita_views($berita->id);

        $gambar_url = '';
        $gambar_fallback = '';
        if (!empty($berita->gambar)) {
            $g = ltrim((string) $berita->gambar, '/');
            if (preg_match('#^https?://#i', $g)) {
                $gambar_url = $g;
            } elseif (is_file(FCPATH . $g)) {
                $gambar_url = base_url($g);
            } else {
                $gambar_url = 'https://siaga.sman4-tsm.sch.id/' . $g;
                $gambar_fallback = base_url($g);
            }
        }

        $rendered = (string) ($berita->isi ?? '');
        $rendered = preg_replace('#<script\b[^>]*>(.*?)</script>#is', '', $rendered);
        $rendered = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $rendered);

        if (strpos($rendered, '<p>') === false && strpos($rendered, '<div') === false) {
            if (strpos($rendered, '**') !== false || strpos($rendered, '# ') !== false) {
                $rendered = preg_replace('/^### (.*$)/m', '<h5 class="fw-bold mt-4 mb-2">$1</h5>', $rendered);
                $rendered = preg_replace('/^## (.*$)/m', '<h4 class="fw-bold text-primary mt-4 mb-2">$1</h4>', $rendered);
                $rendered = preg_replace('/^# (.*$)/m', '<h3 class="fw-bold text-primary mt-4 mb-2">$1</h3>', $rendered);
                $rendered = preg_replace('/\*\*(.*?)\*\*/s', '<strong>$1</strong>', $rendered);
                $rendered = preg_replace('/\*(.*?)\*/s', '<em>$1</em>', $rendered);
            }
            $rendered = nl2br($rendered);
        }

        $bulan_indo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tgl_src = !empty($berita->tanggal) ? $berita->tanggal : ($berita->created_at ?? 'now');
        $ts = strtotime($tgl_src);
        $tgl_label = $ts ? ((int) date('j', $ts) . ' ' . ($bulan_indo[(int) date('n', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts)) : '-';

        $slug_or_id = !empty($berita->slug) ? $berita->slug : $berita->id;

        $this->output->set_output(json_encode([
            'success' => true,
            'data' => [
                'id' => (int) $berita->id,
                'slug' => (string) ($berita->slug ?? ''),
                'judul' => (string) ($berita->judul ?? ''),
                'kategori' => (string) ($berita->kategori ?: 'Berita Sekolah'),
                'penulis' => trim((string) ($berita->penulis ?: 'Tim Publikasi Sekolah')),
                'tanggal' => $tgl_label,
                'dibaca' => ((int) ($berita->dibaca ?? 0)) + 1,
                'gambar_url' => $gambar_url,
                'gambar_fallback' => $gambar_fallback,
                'web_url' => base_url('berita/' . $slug_or_id),
                'isi_html' => $rendered,
            ]
        ]));
    }
}
