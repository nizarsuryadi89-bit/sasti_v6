<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Piket extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->model('Piket_model');
        $this->load->model('Siswa_model');
        $this->load->model('Guru_model');
        $this->load->model('Pelanggaran_model');

        date_default_timezone_set('Asia/Jakarta');

        // Dynamically resolve guru_id session variable if missing (termasuk admin yang merangkap guru)
        if (!$this->session->userdata('guru_id') && $this->session->userdata('username')) {
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                $this->session->set_userdata('guru_id', $guru['guru_id']);
            }
        }
    }

    public function index()
    {
        $level = $this->session->userdata('level');
        if (in_array($level, ['admin', 'superadmin', 'administrator', 'guru', 'operator'])) {
            redirect('piket/jurnal');
        } else {
            show_404();
        }
    }

    public function jadwal()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['admin', 'superadmin', 'administrator', 'operator'])) {
            show_404();
        }

        $data['guru'] = $this->Guru_model->get_all_guru(true)->result();
        $data['jadwal_piket'] = $this->Piket_model->get_jadwal_grouped_by_hari();

        $this->load->view('head', $data);
        $this->load->view('piket/jadwal', $data);
        $this->load->view('footer');
    }

    public function simpan_jadwal()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['admin', 'superadmin', 'administrator', 'operator'])) {
            show_404();
        }

        $hari_valid = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        $this->db->trans_start();
        $this->db->empty_table('tbl_jadwal_piket');

        foreach ($hari_valid as $hari) {
            $guru_ids = $this->input->post(strtolower($hari));
            if (!empty($guru_ids) && is_array($guru_ids)) {
                foreach ($guru_ids as $guru_id) {
                    if (!empty($guru_id)) {
                        $this->Piket_model->simpan_jadwal([
                            'hari' => $hari,
                            'guru_id' => $guru_id
                        ]);
                    }
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            $this->session->set_flashdata('success', 'Jadwal Piket berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan jadwal piket.');
        }

        redirect('piket/jadwal');
    }

    public function jurnal()
    {
        $level = $this->session->userdata('level');
        $guru_id = $this->session->userdata('guru_id');

        $tanggal_ini = $this->input->get('tanggal') ? $this->input->get('tanggal') : date('Y-m-d');
        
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

        $is_admin = in_array($level, ['admin', 'superadmin', 'administrator', 'operator']);
        $is_piket = $guru_id ? $this->Piket_model->is_piket_hari_ini($guru_id, $hari_ini) : false;

        if (!$is_admin && !$is_piket) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki jadwal piket hari ini.');
            redirect('dashboard');
        }

        $mode = $this->input->get('mode');
        if ($level === 'operator') {
            $show_admin_view = false;
        } elseif ($is_admin && $is_piket) {
            // Guru yang juga Administrator: utamakan mode input piket, kecuali memilih ?mode=admin
            $show_admin_view = ($mode === 'admin');
        } elseif ($is_admin) {
            $show_admin_view = ($mode !== 'input');
        } else {
            $show_admin_view = false;
        }

        $data['is_admin'] = $is_admin;
        $data['is_piket'] = $is_piket;
        $data['current_mode'] = $show_admin_view ? 'admin' : 'input';

        $data['hari_ini'] = $hari_ini;
        $data['tanggal_ini'] = $tanggal_ini;

        $data['siswa'] = $this->Siswa_model->get_all_siswa_aktif()->result();
        $data['guru'] = $this->Guru_model->get_all_guru(true)->result();
        $data['pelanggaran'] = $this->Pelanggaran_model->get_active_pelanggaran()->result();

        // Ambil rombel yang aktif pada tahun ajaran ini saja
        $academic_info = $this->get_active_academic_info();
        if (!empty($academic_info['tahun_id'])) {
            $this->db->where('tahun_id', $academic_info['tahun_id']);
        }
        $data['rombel'] = $this->db->get('tbl_rombel')->result();

        $data['guru_absen'] = $this->Piket_model->get_guru_absen($tanggal_ini);
        $data['siswa_absen'] = $this->Piket_model->get_siswa_absen($tanggal_ini);

        // SOP Petugas Piket Status
        $sop = [
            'kesiangan' => 'belum',
            'penampilan' => 'belum',
            'guru' => 'belum',
            'siswa' => 'belum'
        ];

        $guru_nip_login = $this->session->userdata('username');

        // Dapatkan semua ID pelanggaran yang berkaitan dengan kesiangan/terlambat
        $kesiangan_ids = $this->get_kesiangan_ids();
        $data['kesiangan_ids'] = $kesiangan_ids;
        $data['kesiangan_jenis'] = $this->db->where_in('pelanggaran_id', $kesiangan_ids)->where('status', 'aktif')->get('tbl_pelanggaran')->result();

        // 1. Kesiangan
        $this->db->select('tbl_pelanggaran_siswa.*, tbl_siswa.nama, tbl_rombel.rombel_nama, tbl_guru.guru_namalengkap as pencatat_guru, users.nama as pencatat_admin');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pelanggaran_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->join('tbl_guru', 'tbl_guru.guru_nip = tbl_pelanggaran_siswa.guru_nip', 'left');
        $this->db->join('users', 'users.username = tbl_pelanggaran_siswa.guru_nip', 'left');
        $this->db->where('pelanggaran_tgl', $tanggal_ini);
        $this->db->where_in('tbl_pelanggaran_siswa.pelanggaran_id', $kesiangan_ids);
        $this->db->order_by('tbl_pelanggaran_siswa.id', 'DESC');
        $k_data = $this->db->get('tbl_pelanggaran_siswa')->result();
        $data['kesiangan_hari_ini'] = $k_data;
        foreach ($k_data as $k) {
            if ($k->guru_nip == $guru_nip_login) {
                $sop['kesiangan'] = 'saya';
                break;
            }
            $sop['kesiangan'] = 'orang_lain';
        }

        // 2. Penampilan
        $this->db->where('pelanggaran_tgl', $tanggal_ini);
        $this->db->where_not_in('pelanggaran_id', $kesiangan_ids);
        $p_data = $this->db->get('tbl_pelanggaran_siswa')->result();
        foreach ($p_data as $p) {
            if ($p->guru_nip == $guru_nip_login) {
                $sop['penampilan'] = 'saya';
                break;
            }
            $sop['penampilan'] = 'orang_lain';
        }

        // 3. Guru Absen
        $this->db->where('tanggal', $tanggal_ini);
        $g_data = $this->db->get('tbl_piket_guru_absen')->result();
        foreach ($g_data as $g) {
            if ($g->guru_pencatat == $guru_id) {
                $sop['guru'] = 'saya';
                break;
            }
            $sop['guru'] = 'orang_lain';
        }

        // 4. Siswa Absen
        $this->db->where('tanggal', $tanggal_ini);
        $s_data = $this->db->get('tbl_piket_siswa_absen')->result();
        foreach ($s_data as $s) {
            if ($s->guru_pencatat == $guru_id) {
                $sop['siswa'] = 'saya';
                break;
            }
            $sop['siswa'] = 'orang_lain';
        }

        $data['sop'] = $sop;

        if ($show_admin_view) {
            // Gunakan data kesiangan yang sudah di-fetch di atas
            $data['kesiangan'] = $data['kesiangan_hari_ini'];

            // Ambil data detail Penampilan hari ini
            $this->db->select('tbl_pelanggaran_siswa.*, tbl_siswa.nama, tbl_rombel.rombel_nama, tbl_pelanggaran.pelanggaran_nama, tbl_guru.guru_namalengkap as pencatat_guru, users.nama as pencatat_admin');
            $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pelanggaran_siswa.nim', 'left');
            $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
            $this->db->join('tbl_pelanggaran', 'tbl_pelanggaran.pelanggaran_id = tbl_pelanggaran_siswa.pelanggaran_id', 'left');
            $this->db->join('tbl_guru', 'tbl_guru.guru_nip = tbl_pelanggaran_siswa.guru_nip', 'left');
            $this->db->join('users', 'users.username = tbl_pelanggaran_siswa.guru_nip', 'left');
            $this->db->where('pelanggaran_tgl', $tanggal_ini);
            $this->db->where_not_in('tbl_pelanggaran_siswa.pelanggaran_id', $kesiangan_ids);
            $this->db->order_by('id', 'DESC');
            $data['penampilan'] = $this->db->get('tbl_pelanggaran_siswa')->result();

            // 5. Rekap Per Kelas
            if (empty($kesiangan_ids)) {
                $kesiangan_ids_str = "''";
            } else {
                $kesiangan_ids_str = implode(',', $kesiangan_ids);
            }
            
            $this->db->select('tbl_rombel.rombel_nama as kelas');
            $this->db->select('tbl_rombel.no_urut');
            $this->db->select('SUM(CASE WHEN tbl_pelanggaran_siswa.pelanggaran_id IN ('.$kesiangan_ids_str.') THEN 1 ELSE 0 END) as jumlah_kesiangan');
            $this->db->select('SUM(CASE WHEN tbl_pelanggaran_siswa.pelanggaran_id NOT IN ('.$kesiangan_ids_str.') THEN 1 ELSE 0 END) as jumlah_penampilan');
            $this->db->from('tbl_pelanggaran_siswa');
            $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pelanggaran_siswa.nim', 'left');
            $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
            $this->db->where('pelanggaran_tgl', $tanggal_ini);
            $this->db->group_by(['tbl_rombel.rombel_id', 'tbl_rombel.no_urut']);
            $this->db->order_by('tbl_rombel.no_urut', 'ASC');
            $data['rekap_kelas'] = $this->db->get()->result();

            // Lakukan pengurutan sekunder di PHP untuk memastikan urutan benar
            usort($data['rekap_kelas'], function($a, $b) {
                if ($a->no_urut == $b->no_urut) {
                    // Jika no_urut sama, urutkan berdasarkan nama kelas alfabetis
                    return strcmp($a->kelas, $b->kelas);
                }
                return $a->no_urut - $b->no_urut;
            });

            $this->load->view('head', $data);
            $this->load->view('piket/jurnal_admin', $data);
            $this->load->view('footer');
        } else {
            $this->load->view('head', $data);
            $this->load->view('piket/jurnal', $data);
            $this->load->view('footer');
        }
    }

    private function get_active_academic_info()
    {
        $tahun = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        // tbl_semester tidak ada di database, set ke 0
        return [
            'tahun_id' => $tahun ? $tahun->tahun_id : 0,
            'semester_id' => 0
        ];
    }

    private function get_kesiangan_ids() {
        $this->db->select('pelanggaran_id');
        $this->db->like('pelanggaran_nama', 'Terlambat');
        $this->db->or_like('pelanggaran_nama', 'Kesiangan');
        $res = $this->db->get('tbl_pelanggaran')->result();
        
        $ids = [];
        foreach($res as $r) {
            $ids[] = $r->pelanggaran_id;
        }
        if (empty($ids)) {
            $ids = [53]; // Fallback
        }
        return $ids;
    }

    public function simpan_pelanggaran()
    {
        $guru_id = $this->session->userdata('guru_id');
        if (empty($guru_id)) {
            // Fallback using nip
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            $guru_id = $guru ? $guru['guru_id'] : 0;
        }

        $jenis_form = $this->input->post('jenis_form');
        $nim = $this->input->post('nim');
        $pelanggaran_id = $this->input->post('pelanggaran_id'); // may be empty if kesiangan
        $keterangan = $this->input->post('keterangan');
        $tanggal = date('Y-m-d');

        $academic = $this->get_active_academic_info();
        $pelanggaran_point = 0;

        if ($jenis_form == 'kesiangan') {
            $pelanggaran_id = 53; // Hardcoded "Terlambat masuk"

            // Hitung sudah berapa kali siswa ini kesiangan
            $this->db->where('nim', $nim);
            $this->db->where('pelanggaran_id', 53);
            $jumlah_kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa');

            $p = $this->db->get_where('tbl_pelanggaran', ['pelanggaran_id' => 53])->row();
            if ($p) {
                if ($jumlah_kesiangan == 0) {
                    $pelanggaran_point = $p->point_1;
                } else if ($jumlah_kesiangan == 1) {
                    $pelanggaran_point = $p->point_2;
                } else {
                    $pelanggaran_point = $p->point_3;
                }
            }
        } else {
            // Untuk penampilan/lainnya, ambil poin standar
            $p = $this->db->get_where('tbl_pelanggaran', ['pelanggaran_id' => $pelanggaran_id])->row();
            if ($p) {
                $pelanggaran_point = $p->pelanggaran_point;
            }
        }

        $data = [
            'nim' => $nim,
            'pelanggaran_tgl' => $tanggal,
            'pelanggaran_id' => $pelanggaran_id,
            'pelanggaran_point' => $pelanggaran_point,
            'guru_nip' => $this->session->userdata('username'),
            'semester_id' => $academic['semester_id'],
            'tahun_id' => $academic['tahun_id'],
            'keterangan' => $keterangan,
            'update_data' => date('Y-m-d H:i:s')
        ];

        if ($this->Piket_model->simpan_pelanggaran($data)) {
            // Notifikasi WA ke Orang Tua (jika kesiangan)
            if ($jenis_form == 'kesiangan') {
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
                if ($siswa && !empty($siswa->no_hp_ortu)) {
                    $this->load->helper('wa');
                    $waktu = date('H:i');
                    $tgl_indo = date('d-m-Y');
                    $msg = "Yth. Orang Tua/Wali dari *{$siswa->nama}*,\n\nKami informasikan bahwa ananda tercatat *Kesiangan* tiba di sekolah pada hari ini, {$tgl_indo} pukul {$waktu}.\n\nMohon kerjasamanya agar ananda dapat berangkat lebih awal. Terima kasih.\n\n_Pesan otomatis dari Sistem Informasi SMAN 4 Tasikmalaya_";
                    send_wa($siswa->no_hp_ortu, $msg, null, 'Piket Kesiangan');
                }
            }

            $this->session->set_flashdata('success', 'Catatan pelanggaran (Piket) berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan catatan pelanggaran.');
        }

        redirect('piket/jurnal');
    }

    public function simpan_pelanggaran_ajax()
    {
        // Hanya menerima request via AJAX
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $guru_id = $this->session->userdata('guru_id');
        if (empty($guru_id)) {
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            $guru_id = $guru ? $guru['guru_id'] : 0;
        }

        $nim = $this->input->post('nim');
        $keterangan = $this->input->post('keterangan');
        $tanggal = date('Y-m-d');

        $academic = $this->get_active_academic_info();
        $pelanggaran_id = $this->input->post('pelanggaran_id') ? $this->input->post('pelanggaran_id') : 53; 

        // Dapatkan info siswa
        $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
        if (!$siswa) {
            echo json_encode(['status' => 'error', 'message' => 'Siswa tidak ditemukan!']);
            return;
        }

        // Cek duplikasi hari ini
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $this->db->where('pelanggaran_tgl', $tanggal);
        $sudah_kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa');
        if ($sudah_kesiangan > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Siswa ini sudah dicatat kesiangan hari ini. Tidak boleh duplikat!']);
            return;
        }

        // Hitung sudah berapa kali siswa ini kesiangan
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $jumlah_kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa');

        $pelanggaran_point = 0;
        $p = $this->db->get_where('tbl_pelanggaran', ['pelanggaran_id' => $pelanggaran_id])->row();
        if ($p) {
            if ($jumlah_kesiangan == 0) {
                $pelanggaran_point = $p->point_1;
            } else if ($jumlah_kesiangan == 1) {
                $pelanggaran_point = $p->point_2;
            } else {
                $pelanggaran_point = $p->point_3;
            }
        }

        $data = [
            'nim' => $nim,
            'pelanggaran_tgl' => $tanggal,
            'pelanggaran_id' => $pelanggaran_id,
            'pelanggaran_point' => $pelanggaran_point,
            'guru_nip' => $this->session->userdata('username'),
            'semester_id' => $academic['semester_id'],
            'tahun_id' => $academic['tahun_id'],
            'keterangan' => $keterangan,
            'update_data' => date('Y-m-d H:i:s')
        ];

        if ($this->Piket_model->simpan_pelanggaran($data)) {
            // Notifikasi WA ke Orang Tua
            $this->load->helper('wa');
            if (!empty($siswa->no_hp_ortu)) {
                $waktu = date('H:i');
                $tgl_indo = date('d-m-Y');
                $msg = "Yth. Orang Tua/Wali dari *{$siswa->nama}*,\n\nKami informasikan bahwa ananda tercatat *Kesiangan* tiba di sekolah pada hari ini, {$tgl_indo} pukul {$waktu}.\n\nMohon kerjasamanya agar ananda dapat berangkat lebih awal. Terima kasih.\n\n_Pesan otomatis dari Sistem Informasi SMAN 4 Tasikmalaya_";
                send_wa($siswa->no_hp_ortu, $msg, null, 'Piket Kesiangan');
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Berhasil mencatat Kesiangan: ' . $siswa->nama . ' (' . $pelanggaran_point . ' Poin)',
                'data' => [
                    'nim' => $siswa->nim,
                    'nama' => $siswa->nama,
                    'poin' => $pelanggaran_point,
                    'keterangan' => $keterangan,
                    'waktu' => date('H:i:s')
                ]
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan catatan pelanggaran.']);
        }
    }

    public function simpan_guru_absen()
    {
        $guru_id_pencatat = $this->session->userdata('guru_id');

        $data = [
            'tanggal' => date('Y-m-d'),
            'guru_id_absen' => $this->input->post('guru_id_absen'),
            'rombel_id' => $this->input->post('rombel_id') ?: null,
            'jam_ke' => $this->input->post('jam_ke'),
            'keterangan' => $this->input->post('keterangan'),
            'tugas' => $this->input->post('tugas'),
            'guru_pencatat' => $guru_id_pencatat
        ];

        if ($this->Piket_model->simpan_guru_absen($data)) {
            $this->session->set_flashdata('success', 'Catatan guru tidak hadir berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan catatan guru.');
        }
        redirect('piket/jurnal');
    }

    public function simpan_siswa_absen()
    {
        $guru_id_pencatat = $this->session->userdata('guru_id');

        $data = [
            'tanggal' => date('Y-m-d'),
            'nim' => $this->input->post('nim'),
            'keterangan' => $this->input->post('keterangan'),
            'guru_pencatat' => $guru_id_pencatat
        ];

        // Sinkronisasi dengan tabel absensi_siswa (Rekap Absensi)
        $keterangan_absensi = strtolower($data['keterangan']);
        if ($keterangan_absensi == 'bolos') {
            $keterangan_absensi = 'alpa';
        }

        $absen_data = [
            'nim' => $data['nim'],
            'tanggal' => $data['tanggal'],
            'jam' => date('H:i:s'),
            'keterangan' => $keterangan_absensi,
            'alasan' => 'Input Jurnal Piket (' . $data['keterangan'] . ')',
            'foto' => 'piket.jpg' // penanda gambar default atau kosong
        ];

        // Cek apakah siswa sudah punya data absensi hari ini
        $this->db->where('nim', $absen_data['nim']);
        $this->db->where('tanggal', $absen_data['tanggal']);
        $cek_absen = $this->db->get('absensi_siswa')->row();

        if ($cek_absen) {
            // Update data yang ada
            $this->db->where('id', $cek_absen->id);
            $this->db->update('absensi_siswa', [
                'keterangan' => $absen_data['keterangan'],
                'alasan' => $absen_data['alasan']
            ]);
        } else {
            // Insert data baru
            $this->db->insert('absensi_siswa', $absen_data);
        }

        if ($this->Piket_model->simpan_siswa_absen($data)) {
            $this->session->set_flashdata('success', 'Catatan siswa tidak hadir di kelas berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan catatan siswa.');
        }
        redirect('piket/jurnal');
    }

    public function hapus_guru_absen($id)
    {
        $this->Piket_model->hapus_guru_absen($id);
        $this->session->set_flashdata('success', 'Catatan berhasil dihapus.');
        redirect('piket/jurnal');
    }

    public function hapus_siswa_absen($id)
    {
        $this->Piket_model->hapus_siswa_absen($id);
        $this->session->set_flashdata('success', 'Catatan berhasil dihapus.');
        redirect('piket/jurnal');
    }

    public function hapus_pelanggaran_siswa($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('tbl_pelanggaran_siswa');
        $this->session->set_flashdata('success', 'Catatan pelanggaran berhasil dihapus.');
        redirect('piket/jurnal');
    }

    public function simpan_siswa_absen_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $guru_id_pencatat = $this->session->userdata('guru_id');
        $nim = $this->input->post('nim');
        $keterangan = $this->input->post('keterangan');
        $tanggal = date('Y-m-d');

        if ($keterangan == 'batal') {
            // Hapus dari tbl_piket_siswa_absen
            $this->db->where('nim', $nim);
            $this->db->where('tanggal', $tanggal);
            $this->db->delete('tbl_piket_siswa_absen');

            // Hapus dari absensi_siswa
            $this->db->where('nim', $nim);
            $this->db->where('tanggal', $tanggal);
            $this->db->delete('absensi_siswa');

            echo json_encode(['status' => true, 'message' => 'Berhasil dibatalkan']);
            return;
        }

        $data = [
            'tanggal' => $tanggal,
            'nim' => $nim,
            'keterangan' => $keterangan,
            'guru_pencatat' => $guru_id_pencatat
        ];

        // Sinkronisasi dengan tabel absensi_siswa
        $keterangan_absensi = strtolower($keterangan);
        if ($keterangan_absensi == 'bolos') {
            $keterangan_absensi = 'alpa';
        }

        $absen_data = [
            'nim' => $nim,
            'tanggal' => $tanggal,
            'jam' => date('H:i:s'),
            'keterangan' => $keterangan_absensi,
            'alasan' => 'Input Jurnal Piket (' . $keterangan . ')',
            'foto' => 'piket.jpg'
        ];

        // Cek absensi
        $this->db->where('nim', $nim);
        $this->db->where('tanggal', $tanggal);
        $cek_absen = $this->db->get('absensi_siswa')->row();

        if ($cek_absen) {
            $this->db->where('id', $cek_absen->id);
            $this->db->update('absensi_siswa', ['keterangan' => $keterangan_absensi, 'alasan' => $absen_data['alasan']]);
        } else {
            $this->db->insert('absensi_siswa', $absen_data);
        }

        // Cek piket
        $this->db->where('nim', $nim);
        $this->db->where('tanggal', $tanggal);
        $cek_piket = $this->db->get('tbl_piket_siswa_absen')->row();

        if ($cek_piket) {
            $this->db->where('id', $cek_piket->id);
            $this->db->update('tbl_piket_siswa_absen', ['keterangan' => $keterangan]);
        } else {
            $this->db->insert('tbl_piket_siswa_absen', $data);
        }

        echo json_encode(['status' => true, 'message' => 'Berhasil disimpan']);
    }
}
