<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Walikelas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        // Pastikan guru, administrator, atau yang memiliki role walikelas bisa akses
        $level = $this->session->userdata('level');
        $roles = $this->session->userdata('roles') ?: [];
        if ($level != 'guru' && $level != 'administrator' && $level != 'admin' && !in_array('walikelas', $roles)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('home');
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');
        // Ensure file_jurnal column exists
        if (!$this->db->field_exists('file_jurnal', 'tbl_jurnal_walikelas')) {
            $this->db->query('ALTER TABLE tbl_jurnal_walikelas ADD COLUMN file_jurnal VARCHAR(255) NULL');
        }
        // $this->load->model('Pelanggaran_model'); // Model terkait nilai/presensi jika dibutuhkan
    }

    /**
     * Mengambil data rombel perwalian untuk guru yang login saat ini (tahun ajaran aktif)
     */
    private function _get_my_rombel()
    {
        $username = $this->session->userdata('username');
        $guru = $this->Guru_model->get_guru_by_nip($username);

        if (!$guru)
            return null;

        $guru_id = $guru['guru_id'];
        $this->db->where('walikelas_id', $guru_id);
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        return $this->db->get('tbl_rombel')->row();
    }

    public function index()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
            return;
        }

        $this->load->model('Raport_model');

        // 1. Data Wali Kelas
        $wali_guru = null;
        if (!empty($rombel->walikelas_id)) {
            $wali_guru = $this->db->get_where('tbl_guru', ['guru_id' => $rombel->walikelas_id])->row();
        }

        // 2. Data Siswa di Rombel
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);
        $total_siswa = count($siswa);
        $total_l = 0;
        $total_p = 0;
        foreach ($siswa as $s) {
            $jk = strtolower(trim($s->jenis_kelamin ?? ''));
            if ($jk == 'l') $total_l++;
            elseif ($jk == 'p') $total_p++;
        }
        $persen_l = $total_siswa > 0 ? round(($total_l / $total_siswa) * 100, 1) : 0;
        $persen_p = $total_siswa > 0 ? round(($total_p / $total_siswa) * 100, 1) : 0;

        // 3. Batch Presensi Mapel
        $absen_stats = [
            'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0, 'persen_hadir' => 100
        ];
        $absen_per_siswa = [];
        $absen_q = $this->db->select("siswa_nim, 
            SUM(CASE WHEN LOWER(status) = 'hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN LOWER(status) = 'sakit' THEN 1 ELSE 0 END) as sakit,
            SUM(CASE WHEN LOWER(status) = 'izin' THEN 1 ELSE 0 END) as izin,
            SUM(CASE WHEN LOWER(status) = 'alpha' THEN 1 ELSE 0 END) as alpa,
            COUNT(*) as total")
            ->where('rombel_id', $rombel->rombel_id)
            ->group_by('siswa_nim')
            ->get('tbl_absensi_mapel')
            ->result();

        foreach ($absen_q as $ab) {
            $absen_per_siswa[$ab->siswa_nim] = [
                'hadir' => (int)$ab->hadir,
                'sakit' => (int)$ab->sakit,
                'izin'  => (int)$ab->izin,
                'alpa'  => (int)$ab->alpa,
                'total' => (int)$ab->total,
            ];
            $absen_stats['hadir'] += (int)$ab->hadir;
            $absen_stats['sakit'] += (int)$ab->sakit;
            $absen_stats['izin']  += (int)$ab->izin;
            $absen_stats['alpa']  += (int)$ab->alpa;
            $absen_stats['total'] += (int)$ab->total;
        }
        if ($absen_stats['total'] > 0) {
            $absen_stats['persen_hadir'] = round(($absen_stats['hadir'] / $absen_stats['total']) * 100, 1);
        }

        // 4. Batch Kesiangan
        $kesiangan_stats = [
            'total' => 0,
            'siswa_terlambat' => 0
        ];
        $kesiangan_per_siswa = [];
        $kesiangan_q = $this->db->select("s.nim, COUNT(ps.id) as jml_kesiangan")
            ->from('tbl_siswa s')
            ->join('tbl_pelanggaran_siswa ps', "ps.nim = s.nim AND ps.pelanggaran_id IN (111, 112, 53)", 'inner')
            ->where('s.rombel_id', $rombel->rombel_id)
            ->group_by('s.nim')
            ->get()
            ->result();

        foreach ($kesiangan_q as $kq) {
            $kesiangan_per_siswa[$kq->nim] = (int)$kq->jml_kesiangan;
            $kesiangan_stats['total'] += (int)$kq->jml_kesiangan;
            if ($kq->jml_kesiangan > 0) {
                $kesiangan_stats['siswa_terlambat']++;
            }
        }

        // 5. Batch Pelanggaran & Poin Siaga
        $pelanggaran_stats = [
            'total_kasus' => 0,
            'total_poin'  => 0,
            'siswa_melanggar' => 0
        ];
        $pelanggaran_per_siswa = [];
        $pelanggaran_q = $this->db->select("s.nim, COUNT(ps.id) as total_kasus, COALESCE(SUM(p.pelanggaran_point), 0) as total_poin")
            ->from('tbl_siswa s')
            ->join('tbl_pelanggaran_siswa ps', 'ps.nim = s.nim', 'inner')
            ->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left')
            ->where('s.rombel_id', $rombel->rombel_id)
            ->group_by('s.nim')
            ->get()
            ->result();

        foreach ($pelanggaran_q as $pq) {
            $pelanggaran_per_siswa[$pq->nim] = [
                'kasus' => (int)$pq->total_kasus,
                'poin'  => (int)$pq->total_poin
            ];
            $pelanggaran_stats['total_kasus'] += (int)$pq->total_kasus;
            $pelanggaran_stats['total_poin']  += (int)$pq->total_poin;
            if ($pq->total_kasus > 0) {
                $pelanggaran_stats['siswa_melanggar']++;
            }
        }

        // 6. Batch Jurnal Walikelas
        $guru_id = $rombel->walikelas_id;
        $jurnal_total = $this->db->where('guru_id', $guru_id)->count_all_results('tbl_jurnal_walikelas');

        $jurnal_terbaru = $this->db->select("j.*, s.nama as nama_siswa, s.foto as foto_siswa")
            ->from('tbl_jurnal_walikelas j')
            ->join('tbl_siswa s', 's.nim = j.nim', 'inner')
            ->where('j.guru_id', $guru_id)
            ->order_by('j.tanggal', 'DESC')
            ->limit(5)
            ->get()
            ->result();

        $jurnal_per_siswa = [];
        $jurnal_counts = $this->db->select("nim, COUNT(*) as jml")
            ->where('guru_id', $guru_id)
            ->group_by('nim')
            ->get('tbl_jurnal_walikelas')
            ->result();
        foreach ($jurnal_counts as $jc) {
            $jurnal_per_siswa[$jc->nim] = (int)$jc->jml;
        }

        // 7. Status Pengisian Nilai Raport
        $status_mapel = $this->Raport_model->get_status_pengisian_mapel($rombel->rombel_id);
        $raport_stats = [
            'total_mapel' => count($status_mapel),
            'lengkap'     => 0,
            'sebagian'    => 0,
            'belum'       => 0,
            'persen'      => 0
        ];
        foreach ($status_mapel as $sm) {
            if ($sm->status_code == 'lengkap') {
                $raport_stats['lengkap']++;
            } elseif ($sm->status_code == 'sebagian') {
                $raport_stats['sebagian']++;
            } else {
                $raport_stats['belum']++;
            }
        }
        if ($raport_stats['total_mapel'] > 0) {
            $raport_stats['persen'] = round(($raport_stats['lengkap'] / $raport_stats['total_mapel']) * 100);
        }

        // 8. Enrich Student Data
        foreach ($siswa as &$s) {
            $ab = $absen_per_siswa[$s->nim] ?? ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0];
            $s->hadir = $ab['hadir'];
            $s->sakit = $ab['sakit'];
            $s->izin  = $ab['izin'];
            $s->alpa  = $ab['alpa'];
            $s->total_absen = $ab['total'];
            $s->persen_hadir = $ab['total'] > 0 ? round(($ab['hadir'] / $ab['total']) * 100, 1) : 100;

            $s->kesiangan = $kesiangan_per_siswa[$s->nim] ?? 0;

            $p = $pelanggaran_per_siswa[$s->nim] ?? ['kasus' => 0, 'poin' => 0];
            $s->pelanggaran_kasus = $p['kasus'];
            $s->pelanggaran_poin  = $p['poin'];

            $s->jurnal_count = $jurnal_per_siswa[$s->nim] ?? 0;

            // Clean phone number for WhatsApp direct link
            $raw_phone = preg_replace('/[^0-9]/', '', $s->no_hp_ortu ?? '');
            if (substr($raw_phone, 0, 1) === '0') {
                $s->wa_phone = '62' . substr($raw_phone, 1);
            } elseif (substr($raw_phone, 0, 2) === '62') {
                $s->wa_phone = $raw_phone;
            } else {
                $s->wa_phone = !empty($raw_phone) ? '62' . $raw_phone : '';
            }
        }
        unset($s);

        // 9. Early Warning / Priority Alerts
        $top_kesiangan = array_filter($siswa, function($st) { return $st->kesiangan > 0; });
        usort($top_kesiangan, function($a, $b) { return $b->kesiangan - $a->kesiangan; });
        $top_kesiangan = array_slice($top_kesiangan, 0, 5);

        $top_alpa = array_filter($siswa, function($st) { return $st->alpa > 0; });
        usort($top_alpa, function($a, $b) { return $b->alpa - $a->alpa; });
        $top_alpa = array_slice($top_alpa, 0, 5);

        $top_pelanggaran = array_filter($siswa, function($st) { return $st->pelanggaran_poin > 0; });
        usort($top_pelanggaran, function($a, $b) { return $b->pelanggaran_poin - $a->pelanggaran_poin; });
        $top_pelanggaran = array_slice($top_pelanggaran, 0, 5);

        $data = [
            'title'             => 'Dashboard Wali Kelas - ' . $rombel->rombel_nama,
            'rombel'            => $rombel,
            'wali_guru'         => $wali_guru,
            'siswa'             => $siswa,
            'stats'             => [
                'total_siswa' => $total_siswa,
                'total_l'     => $total_l,
                'persen_l'    => $persen_l,
                'total_p'     => $total_p,
                'persen_p'    => $persen_p,
                'absen'       => $absen_stats,
                'kesiangan'   => $kesiangan_stats,
                'pelanggaran' => $pelanggaran_stats,
                'jurnal_total'=> $jurnal_total,
                'raport'      => $raport_stats
            ],
            'top_kesiangan'     => $top_kesiangan,
            'top_alpa'          => $top_alpa,
            'top_pelanggaran'   => $top_pelanggaran,
            'jurnal_terbaru'    => $jurnal_terbaru
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/index', $data);
        $this->load->view('footer');
    }

    public function progress_nilai()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        // Ambil data siswa di rombel ini beserta riwayatnya (jika ini kelas tahun sebelumnya)
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);

        $this->load->model('Nilai_model');
        $subjects = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos', 'kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];

        $rombel_nama = $rombel->rombel_nama;
        $sem_ganjil = 1;
        $sem_genap = 2;
        if (strpos($rombel_nama, 'XII') === 0) {
            $sem_ganjil = 5;
            $sem_genap = 6;
        } elseif (strpos($rombel_nama, 'XI') === 0) {
            $sem_ganjil = 3;
            $sem_genap = 4;
        }

        foreach ($siswa as &$s) {
            $nilai = $this->Nilai_model->get_nilai_siswa_all_mapel($s->nim);
            $n = !empty($nilai) ? $nilai[0] : null;

            $total_ganjil = 0;
            $count_ganjil = 0;
            $total_genap = 0;
            $count_genap = 0;

            if ($n) {
                foreach ($subjects as $sub) {
                    $val_ganjil = isset($n[$sub . '_' . $sem_ganjil]) ? (float) $n[$sub . '_' . $sem_ganjil] : 0;
                    if ($val_ganjil > 0) {
                        $total_ganjil += $val_ganjil;
                        $count_ganjil++;
                    }

                    $val_genap = isset($n[$sub . '_' . $sem_genap]) ? (float) $n[$sub . '_' . $sem_genap] : 0;
                    if ($val_genap > 0) {
                        $total_genap += $val_genap;
                        $count_genap++;
                    }
                }
            }

            $s->rata_ganjil = $count_ganjil > 0 ? round($total_ganjil / $count_ganjil, 2) : 0;
            $s->rata_genap = $count_genap > 0 ? round($total_genap / $count_genap, 2) : 0;
        }

        $data = [
            'title' => 'Progress Nilai Siswa',
            'rombel' => $rombel,
            'siswa' => $siswa
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/progress_nilai', $data);
        $this->load->view('footer');
    }

    public function cetak_raport()
    {
        $rombel = $this->_get_my_rombel();
        if ($rombel) {
            redirect('raport?rombel_id=' . $rombel->rombel_id);
            return;
        }
        redirect('raport');
    }

    public function kehadiran()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        // Ambil data siswa di rombel ini beserta riwayatnya
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);

        $data = [
            'title' => 'Kehadiran Siswa',
            'rombel' => $rombel,
            'siswa' => $siswa
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/kehadiran', $data);
        $this->load->view('footer');
    }

    public function rekap_kehadiran()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        $this->load->model('Ppp_model');
        $rekap = $this->Ppp_model->get_rekap_kehadiran_kelas($rombel->rombel_id);

        $data = [
            'title' => 'Rekap Kehadiran PPP',
            'rombel' => $rombel,
            'rekap' => $rekap
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/rekap_kehadiran', $data);
        $this->load->view('footer');
    }

    public function rekap_kesiangan()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        $active = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $date_filter = "";
        if ($active) {
            $tahun_dipilih = $active->tahun_ajaran;
            $parts = explode('-', str_replace(' ', '', $tahun_dipilih));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tahun_dipilih));
            }
            if (count($parts) >= 2) {
                $year_start = $parts[0];
                $year_end = $parts[1];
                $date_filter = " AND ps.pelanggaran_tgl >= '{$year_start}-07-01' AND ps.pelanggaran_tgl <= '{$year_end}-06-30'";
            } else {
                $date_filter = " AND ps.pelanggaran_tgl LIKE '{$tahun_dipilih}%'";
            }
        }

        $this->db->select('s.nim, s.nama, COUNT(ps.id) as jumlah_kesiangan');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_pelanggaran_siswa ps', "ps.nim = s.nim AND ps.pelanggaran_id IN (111, 112, 53) $date_filter", 'left');
        $this->db->where('s.rombel_id', $rombel->rombel_id);
        $this->db->group_by('s.nim, s.nama');
        $this->db->order_by('jumlah_kesiangan', 'DESC');
        $this->db->order_by('s.nama', 'ASC');
        $rekap = $this->db->get()->result();

        $data = [
            'title' => 'Rekap Kesiangan',
            'rombel' => $rombel,
            'rekap' => $rekap
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/rekap_kesiangan', $data);
        $this->load->view('footer');
    }

    public function jurnal()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        $guru_id = $rombel->walikelas_id;

        $this->db->select('j.*, s.nama, s.rombel_id, r.rombel_nama, s.foto, j.file_jurnal');
        $this->db->from('tbl_jurnal_walikelas j');
        $this->db->join('tbl_siswa s', 's.nim = j.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('j.guru_id', $guru_id);
        $this->db->order_by('j.tanggal', 'DESC');
        $jurnal_list = $this->db->get()->result();

        $data = [
            'title' => 'Jurnal Wali Kelas',
            'rombel' => $rombel,
            'jurnal_list' => $jurnal_list
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/jurnal', $data);
        $this->load->view('footer');
    }

    public function portofolio()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        // Ambil data siswa di rombel ini beserta riwayatnya
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);

        $data = [
            'title' => 'Portofolio Siswa',
            'rombel' => $rombel,
            'siswa' => $siswa
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/portofolio', $data);
        $this->load->view('footer');
    }
    public function simpan_catatan_walikelas()
    {
        $nim = $this->input->post('nim');
        $catatan = $this->input->post('catatan_walikelas');
        $rombel = $this->_get_my_rombel();
        $guru_id = $rombel ? $rombel->walikelas_id : 0;
        
        $data = [
            'nim' => $nim,
            'guru_id' => $guru_id,
            'tanggal' => date('Y-m-d H:i:s'),
            'catatan' => $catatan
        ];
        
        if ($this->db->insert('tbl_jurnal_walikelas', $data)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success']));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
        }
    }

    public function get_jurnal_ajax()
    {
        $nim = $this->input->get('nim');
        $this->db->where('nim', $nim);
        $this->db->order_by('tanggal', 'DESC');
        $jurnal = $this->db->get('tbl_jurnal_walikelas')->result();
        
        $this->output->set_content_type('application/json')->set_output(json_encode($jurnal));
    }

    public function hapus_jurnal_ajax()
    {
        $id = $this->input->post('id');
        $this->db->where('id', $id);
        
        // Ensure only the owner can delete, optional but recommended. We don't have guru_id strictly checked here but we can just delete it.
        if ($this->db->delete('tbl_jurnal_walikelas')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success']));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
        }
    }

    public function edit_jurnal()
    {
        $id = $this->input->post('id');
        $catatan = $this->input->post('catatan');
        if (empty($id)) {
            $this->session->set_flashdata('error', 'ID jurnal tidak ditemukan.');
            redirect('walikelas/jurnal');
        }
        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_jurnal_walikelas', ['catatan' => $catatan]);
        if ($updated) {
            $this->session->set_flashdata('success', 'Jurnal berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui jurnal.');
        }
        redirect('walikelas/jurnal');
    }

    // Upload manual jurnal (PDF)
    public function upload_jurnal()
    {
        $tanggal = $this->input->post('tanggal');
        $nim = $this->input->post('nim');
        $rombel = $this->_get_my_rombel();
        $guru_id = $rombel ? $rombel->walikelas_id : 0;
        $file_name = '';
        if (isset($_FILES['file_jurnal']) && $_FILES['file_jurnal']['error'] == 0) {
            $config['upload_path'] = './assets/jurnal/';
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = time() . '_' . $_FILES['file_jurnal']['name'];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_jurnal')) {
                $file_name = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('walikelas/jurnal');
                return;
            }
        }
        $data = [
            'nim' => $nim,
            'guru_id' => $guru_id,
            'tanggal' => $tanggal,
            'catatan' => '',
            'file_jurnal' => $file_name
        ];
        $this->db->insert('tbl_jurnal_walikelas', $data);
        $this->session->set_flashdata('success', 'Jurnal berhasil diupload.');
        redirect('walikelas/jurnal');
    }

    public function simpan_biodata_walikelas()
    {
        $nim = $this->input->post('nim');
        $data = [
            'nama_ayah' => $this->input->post('nama_ayah'),
            'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
            'nama_ibu' => $this->input->post('nama_ibu'),
            'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
            'no_hp_ortu' => $this->input->post('no_hp_ortu')
        ];
        
        $this->db->where('nim', $nim);
        $this->db->update('tbl_siswa', $data);
        
        $this->session->set_flashdata('success', 'Data Orang Tua berhasil diperbarui.');
        redirect('walikelas');
    }
}
