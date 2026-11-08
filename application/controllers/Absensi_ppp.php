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

        $this->load->view('head', $data);
        $this->load->view('ppp/index', $data);
        $this->load->view('footer');
    }

    public function monitoring()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator', 'kepsek'])) {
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

        $this->db->select('j.id as jadwal_id, r.rombel_nama, g.guru_namalengkap as nama_guru, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "' . $tanggal_ini . '") as sudah_input');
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

        $this->load->view('head', $data);
        $this->load->view('ppp/monitoring', $data);
        $this->load->view('footer');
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

        $this->load->view('head', $data);
        $this->load->view('ppp/kelola', $data);
        $this->load->view('footer');
    }

    public function simpan_absen()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $tanggal = $this->input->post('tanggal');
        $nim_status = $this->input->post('absensi'); // array: nim => status

        if ($this->Ppp_model->simpan_absensi($jadwal_id, $tanggal, $nim_status)) {
            $this->session->set_flashdata('success', 'Absensi PPP berhasil disimpan.');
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
