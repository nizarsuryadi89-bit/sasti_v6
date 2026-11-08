<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_keputrian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->model('Jadwal_model');
        $this->load->model('Keputrian_model');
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
        
        // Filter mapel Keputrian
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'Keputrian');
        $this->db->group_end();
        
        if (!$is_admin) {
            $this->db->where('j.guru_id', $guru_id);
        }

        $data['jadwal_keputrian'] = $this->db->get()->result();
        $data['is_admin'] = $is_admin;
        $data['current_role'] = $current_role;

        $this->load->view('head', $data);
        $this->load->view('keputrian/index', $data);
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
        $hari_ini = $hari_map[$hari_ini_en];
        
        // Cek pekan ke berapa jika hari Jumat (Keputrian)
        if ($hari_ini == 'Jumat') {
            $week_number = ceil(date('j', strtotime($tanggal_ini)) / 7);
            if ($week_number > 4) $week_number = 4; // Asumsikan pekan 5 ikut pekan 4
            $hari_ini = 'Jumat Pekan ' . $week_number;
        }
        
        $data['hari_ini'] = $hari_ini;
        $data['tanggal_ini'] = $tanggal_ini;
        
        $this->db->select('j.id as jadwal_id, r.rombel_nama, g.guru_namalengkap as nama_guru, (SELECT COUNT(id) FROM tbl_jurnal_keputrian WHERE jadwal_id = j.id AND tanggal = "'.$tanggal_ini.'") as sudah_input');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'Keputrian');
        $this->db->group_end();
        $this->db->where('j.hari', $data['hari_ini']);
        
        $monitoring = $this->db->get()->result();
        
        usort($monitoring, function($a, $b) {
            $get_weight = function($nama) {
                if (strpos($nama, 'XII') === 0) return 3;
                if (strpos($nama, 'XI') === 0) return 2;
                if (strpos($nama, 'X') === 0) return 1;
                return 99; // others
            };
            
            $wA = $get_weight($a->rombel_nama);
            $wB = $get_weight($b->rombel_nama);
            
            if ($wA != $wB) {
                return $wA - $wB;
            }
            
            preg_match('/[-\s]+(\d+)/', $a->rombel_nama, $mA);
            preg_match('/[-\s]+(\d+)/', $b->rombel_nama, $mB);
            
            $numA = isset($mA[1]) ? (int)$mA[1] : 0;
            $numB = isset($mB[1]) ? (int)$mB[1] : 0;
            
            if ($numA != $numB && $numA > 0 && $numB > 0) {
                return $numA - $numB;
            }
            
            return strcmp($a->rombel_nama, $b->rombel_nama);
        });
        
        $data['monitoring_hari_ini'] = $monitoring;
        
        $this->load->view('head', $data);
        $this->load->view('keputrian/monitoring', $data);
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

        if (!$is_admin && $jadwal->guru_id != $guru_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk mengelola jadwal kelas ini.');
            redirect('absensi_keputrian');
            return;
        }

        $tanggal = ($is_admin && $this->input->get('tanggal')) ? $this->input->get('tanggal') : date('Y-m-d');

        $data['jadwal'] = $jadwal;
        $data['tanggal'] = $tanggal;

        // Get female students directly from tbl_siswa based on rombel_id
        $this->db->select('s.nama, s.nim, s.jenis_kelamin, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('s.rombel_id', $jadwal->rombel_id);
        $this->db->where('s.jenis_kelamin', 'p'); // KEPUTRIAN FILTER
        $this->db->where('s.status', '1');
        $this->db->order_by('s.nama', 'ASC');
        $data['siswa'] = $this->db->get()->result();

        // Get absensi
        $data['absensi'] = $this->Keputrian_model->get_absensi($jadwal_id, $tanggal);

        // Get jurnal
        $data['jurnal'] = $this->Keputrian_model->get_jurnal($jadwal_id, $tanggal);

        $day_number = date('N', strtotime($tanggal)); // 1 (Mon) - 7 (Sun)
        $data['day_number'] = $day_number;

        $this->load->view('head', $data);
        $this->load->view('keputrian/kelola', $data);
        $this->load->view('footer');
    }

    public function simpan_absen()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $tanggal = $this->input->post('tanggal');
        $nim_status = $this->input->post('absensi'); // array: nim => status

        if ($this->Keputrian_model->simpan_absensi($jadwal_id, $tanggal, $nim_status)) {
            $this->session->set_flashdata('success', 'Absensi Keputrian berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan absensi Keputrian.');
        }
        redirect('absensi_keputrian/kelola/' . $jadwal_id . '?tanggal=' . $tanggal);
    }

    public function simpan_jurnal()
    {
        $guru_id = $this->session->userdata('guru_id');
        
        if (empty($guru_id)) {
            $username = $this->session->userdata('username');
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $guru_id = $guru['guru_id'];
                $this->session->set_userdata('guru_id', $guru_id);
            }
        }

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
            'materi_keputrian' => $this->input->post('materi_keputrian') ? 1 : 0,
            'membaca_alquran' => $this->input->post('membaca_alquran') ? 1 : 0,
            'diskusi' => $this->input->post('diskusi') ? 1 : 0,
            'shalat_dzuhur' => $this->input->post('shalat_dzuhur') ? 1 : 0,
            'keterangan' => $this->input->post('keterangan'),
        ];

        if ($this->Keputrian_model->simpan_jurnal($data)) {
            $this->session->set_flashdata('success', 'Jurnal Keputrian berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan Jurnal Keputrian.');
        }
        redirect('absensi_keputrian/kelola/' . $data['jadwal_id'] . '?tanggal=' . $data['tanggal']);
    }

    private function _ensure_mapel_keputrian()
    {
        $this->db->like('nama_mapel', 'Keputrian');
        $mapel = $this->db->get('tbl_mapel')->row();
        
        if ($mapel) {
            return $mapel->id;
        } else {
            $this->db->insert('tbl_mapel', [
                'nama_mapel' => 'Keputrian',
                'kode_mapel' => 'KPT'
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
        
        $data['mapel_id'] = $this->_ensure_mapel_keputrian();
        
        // Ambil semua rombel aktif
        $this->db->select('r.*');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran t', 'r.tahun_id = t.tahun_id');
        $this->db->where('t.status', 'Aktif');
        $rombel_list = $this->db->get()->result();
        
        usort($rombel_list, function($a, $b) {
            $get_weight = function($nama) {
                if (strpos($nama, 'XII') === 0) return 3;
                if (strpos($nama, 'XI') === 0) return 2;
                if (strpos($nama, 'X') === 0) return 1;
                return 99; // others
            };
            
            $wA = $get_weight($a->rombel_nama);
            $wB = $get_weight($b->rombel_nama);
            
            if ($wA != $wB) {
                return $wA - $wB;
            }
            
            preg_match('/[-\s]+(\d+)/', $a->rombel_nama, $mA);
            preg_match('/[-\s]+(\d+)/', $b->rombel_nama, $mB);
            
            $numA = isset($mA[1]) ? (int)$mA[1] : 0;
            $numB = isset($mB[1]) ? (int)$mB[1] : 0;
            
            if ($numA != $numB && $numA > 0 && $numB > 0) {
                return $numA - $numB;
            }
            
            return strcmp($a->rombel_nama, $b->rombel_nama);
        });
        
        $data['rombel'] = $rombel_list;
        
        $this->db->select('guru_id, guru_namalengkap as nama');
        $this->db->group_start();
        $this->db->where('guru_jk', 'p'); // Hanya guru perempuan
        $this->db->or_where('guru_jk', 'P');
        $this->db->or_where('guru_jk', 'Perempuan'); // jaga-jaga kalau ada yang beda format
        $this->db->group_end();
        $this->db->order_by('guru_namalengkap', 'asc');
        $data['guru'] = $this->db->get('tbl_guru')->result();
        
        // Ambil jadwal Keputrian yang sudah ada
        $this->db->where('mapel_id', $data['mapel_id']);
        $jadwal_raw = $this->db->get('tbl_jadwal')->result();
        
        $data['jadwal_keputrian'] = [];
        foreach($jadwal_raw as $j) {
            $data['jadwal_keputrian'][$j->rombel_id][strtolower($j->hari)] = $j->guru_id;
        }
        $data['hari_valid'] = ['jumat pekan 1', 'jumat pekan 2', 'jumat pekan 3', 'jumat pekan 4'];
        
        $this->load->view('head', $data);
        $this->load->view('keputrian/penugasan', $data);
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
        
        $hari_valid = ['jumat_pekan_1', 'jumat_pekan_2', 'jumat_pekan_3', 'jumat_pekan_4'];
        
        $this->db->trans_start();
        
        foreach($penugasan as $rombel_id => $hari_guru) {
            foreach($hari_guru as $hari => $guru_id) {
                if (in_array(strtolower($hari), $hari_valid)) {
                    $hari_db = str_replace('_', ' ', ucwords(strtolower($hari)));
                    
                    // Cek apakah sudah ada
                    $this->db->where('rombel_id', $rombel_id);
                    $this->db->where('mapel_id', $mapel_id);
                    $this->db->where('hari', $hari_db);
                    $existing = $this->db->get('tbl_jadwal')->row();
                
                    if (!empty($guru_id)) {
                        if ($existing) {
                            $this->db->where('id', $existing->id);
                            $this->db->update('tbl_jadwal', ['guru_id' => $guru_id]);
                        } else {
                            $this->db->insert('tbl_jadwal', [
                                'mapel_id' => $mapel_id,
                                'rombel_id' => $rombel_id,
                                'guru_id' => $guru_id,
                                'hari' => $hari_db,
                                'jam_mulai' => '11:30',
                                'jam_selesai' => '12:30'
                            ]);
                        }
                    } else {
                        if ($existing) {
                            $this->db->where('id', $existing->id);
                            $this->db->delete('tbl_jadwal');
                        }
                    }
                }
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status()) {
            $this->session->set_flashdata('success', 'Penugasan Jadwal Keputrian berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan penugasan.');
        }
        
        redirect('absensi_keputrian/penugasan');
    }

    public function rekap_kehadiran()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($current_role, ['admin', 'superadmin', 'administrator', 'kepsek'])) {
            show_404();
        }

        $this->db->select('r.*');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran t', 'r.tahun_id = t.tahun_id');
        $this->db->where('t.status', 'Aktif');
        $rombel_list = $this->db->get()->result();
        
        usort($rombel_list, function($a, $b) {
            $partsA = explode(' ', $a->rombel_nama);
            $partsB = explode(' ', $b->rombel_nama);
            $romanA = $partsA[0];
            $romanB = $partsB[0];
            $numA = isset($partsA[1]) ? (int)$partsA[1] : 0;
            $numB = isset($partsB[1]) ? (int)$partsB[1] : 0;
            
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
            $data['rekap'] = $this->Keputrian_model->get_rekap_kehadiran_kelas($rombel_id);
            $data['rombel_terpilih'] = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        } else {
            $data['rekap'] = [];
            $data['rombel_terpilih'] = null;
        }

        $this->load->view('head', $data);
        $this->load->view('keputrian/rekap_kehadiran', $data);
        $this->load->view('footer');
    }

    public function kalender_siswa()
    {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            show_404();
        }
        
        $nim = $this->session->userdata('username');
        
        // Ensure student is female before showing anything, otherwise redirect to dashboard
        $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
        if ($siswa && $siswa->jenis_kelamin != 'p') {
            redirect('dashboard');
        }

        $data['absensi'] = $this->Keputrian_model->get_absensi_siswa($nim);
        
        $hadir_count = 0;
        $total = count($data['absensi']);
        foreach ($data['absensi'] as $a) {
            if ($a['status'] == 'Hadir') $hadir_count++;
        }
        $data['hadir_count'] = $hadir_count;
        $data['total'] = $total;

        $this->load->view('head');
        $this->load->view('keputrian/kalender_siswa', $data);
        $this->load->view('footer');
    }
}
