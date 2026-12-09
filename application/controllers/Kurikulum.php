<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Kurikulum Center — SASTI v6
 * SMAN 4 Tasikmalaya
 *
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Upload $upload
 * @property CI_DB_query_builder $db
 * @property Kurikulum_model $Kurikulum_model
 * @property Jadwal_model $Jadwal_model
 * @property Guru_model $Guru_model
 * @property Kbm_model $Kbm_model
 * @property Dokumen_model $Dokumen_model
 * @property Pengumuman_model $Pengumuman_model
 */
class Kurikulum extends CI_Controller
{
    protected $is_kurikulum = false;
    protected $guru_id = null;
    protected $current_user = null;

    public function __construct()
    {
        parent::__construct();

        // 1. Cek Login
        if (!$this->session->userdata('user_id') && !$this->session->userdata('username')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu untuk mengakses Kurikulum Center.');
            redirect('auth');
            return;
        }

        // 2. Load Models
        $this->load->model('Kurikulum_model');
        $this->load->model('Jadwal_model');
        $this->load->model('Guru_model');
        $this->load->model('Kbm_model');
        $this->load->model('Dokumen_model');
        $this->load->model('Pengumuman_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form', 'download']);

        // 3. Identifikasi User, Guru ID, dan Hak Akses Kurikulum / Pimpinan
        $level = $this->session->userdata('level');
        $c_role = $this->session->userdata('current_role') ?: $level;
        $roles = $this->session->userdata('roles') ?: [];

        $kurikulum_allowed_roles = ['kurikulum', 'wakasek', 'admin', 'administrator', 'superadmin', 'kepsek'];
        if (in_array($c_role, $kurikulum_allowed_roles) || in_array($level, $kurikulum_allowed_roles) || array_intersect($roles, $kurikulum_allowed_roles)) {
            $this->is_kurikulum = true;
        }

        // Dapatkan data guru_id jika user adalah guru
        $username = $this->session->userdata('username');
        if ($this->session->userdata('guru_id')) {
            $this->guru_id = $this->session->userdata('guru_id');
        } else {
            $guru_row = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru_row) {
                $this->guru_id = $guru_row->guru_id;
                $this->session->set_userdata('guru_id', $guru_row->guru_id);
            }
        }
    }

    /**
     * Helper untuk menyiapkan header konteks akademik dan informasi umum
     */
    private function _prepare_base_data($title = 'Kurikulum Center')
    {
        $context = $this->Kurikulum_model->get_active_academic_context();
        return [
            'title'           => $title,
            'context'         => $context,
            'is_kurikulum'    => $this->is_kurikulum,
            'guru_id'         => $this->guru_id,
            'today_date'      => date('Y-m-d'),
            'today_hari'      => $this->Kurikulum_model->get_hari_indonesia(date('Y-m-d')),
            'today_formatted' => $this->Kurikulum_model->get_tanggal_indonesia(date('Y-m-d')),
        ];
    }

    // =========================================================================
    // 1. DASHBOARD KURIKULUM CENTER
    // =========================================================================
    public function index()
    {
        $data = $this->_prepare_base_data('Kurikulum Center — Dashboard');

        // Statistik Quick Action
        $data['stats'] = $this->Kurikulum_model->get_dashboard_stats($this->guru_id, $this->is_kurikulum);

        // Jadwal Hari Ini (untuk guru login atau highlight jadwal sekolah)
        $data['jadwal_hari_ini'] = $this->Kurikulum_model->get_jadwal_guru(
            $this->is_kurikulum ? null : $this->guru_id,
            $data['today_hari'],
            [],
            $data['today_date']
        );

        // Pengumuman Kurikulum Terbaru
        $this->db->where('status', 'aktif');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(3);
        $data['pengumuman_list'] = $this->db->get('tbl_pengumuman')->result_array();

        // Dokumen Kurikulum Terbaru
        $this->db->order_by('uploaded_at', 'DESC');
        $this->db->limit(4);
        $data['dokumen_terbaru'] = $this->db->get('tbl_dokumen_sekolah')->result();

        // Ringkasan Monitoring jika tim Kurikulum
        if ($this->is_kurikulum) {
            $data['monitoring_live'] = $this->Kurikulum_model->get_monitoring_jurnal($data['today_date']);
        }

        // Rangking Paralel per Angkatan (Kelas X, XI, XII) agar dapat dilihat semua guru
        $data['paralel_angkatan'] = $this->_get_paralel_ranking_per_angkatan(15);

        $this->load->view('head', $data);
        $this->load->view('kurikulum/dashboard', $data);
        $this->load->view('footer', $data);
    }

    private function _get_paralel_ranking_per_angkatan($limit_per_tingkat = 15)
    {
        $result = ['X' => [], 'XI' => [], 'XII' => []];
        if (!$this->db->table_exists('tbl_nilai') || !$this->db->table_exists('tbl_siswa')) {
            return $result;
        }

        $subjects = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos', 'kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];

        $rows = $this->db->select('s.nim, s.nama, r.rombel_nama, n.*')
            ->from('tbl_siswa s')
            ->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'inner')
            ->join('tbl_nilai n', 'n.nim = s.nim', 'inner')
            ->where('s.status', '1')
            ->get()->result_array();

        $buckets = ['X' => [], 'XI' => [], 'XII' => []];
        foreach ($rows as $row) {
            $rombel_nama = trim((string) ($row['rombel_nama'] ?? ''));
            $tingkat = null;
            if (strpos($rombel_nama, 'XII') === 0) {
                $tingkat = 'XII';
            } elseif (strpos($rombel_nama, 'XI') === 0) {
                $tingkat = 'XI';
            } elseif (strpos($rombel_nama, 'X') === 0) {
                $tingkat = 'X';
            }
            if (!$tingkat) {
                continue;
            }

            $sem_avgs = [];
            for ($s = 1; $s <= 6; $s++) {
                $sum = 0;
                $cnt = 0;
                foreach ($subjects as $sub) {
                    $v = isset($row[$sub . '_' . $s]) ? (float) $row[$sub . '_' . $s] : 0;
                    if ($v > 0) {
                        $sum += $v;
                        $cnt++;
                    }
                }
                if ($cnt > 0) {
                    $sem_avgs[] = round($sum / $cnt, 2);
                }
            }
            if (empty($sem_avgs)) {
                continue;
            }

            $buckets[$tingkat][] = (object) [
                'nim'          => $row['nim'],
                'nama'         => $row['nama'],
                'rombel_nama'  => $rombel_nama,
                'rata_rata'    => round(array_sum($sem_avgs) / count($sem_avgs), 2),
                'jml_semester' => count($sem_avgs),
            ];
        }

        foreach ($buckets as $tk => $list) {
            usort($list, function ($a, $b) {
                return $b->rata_rata <=> $a->rata_rata;
            });
            $pos = 0;
            $prev = null;
            $rank = 0;
            foreach ($list as $item) {
                $pos++;
                if ($prev === null || $item->rata_rata < $prev) {
                    $rank = $pos;
                    $prev = $item->rata_rata;
                }
                $item->rank = $rank;
            }
            $result[$tk] = [
                'total' => count($list),
                'top'   => array_slice($list, 0, $limit_per_tingkat),
            ];
        }

        return $result;
    }

    // =========================================================================
    // 2. JADWAL GURU
    // =========================================================================
    public function jadwal_guru()
    {
        $data = $this->_prepare_base_data('Jadwal Pelajaran Guru — Kurikulum Center');

        // Parameter Filter
        $hari_filter = $this->input->get('hari') !== null ? $this->input->get('hari') : $data['today_hari'];
        $selected_guru_id = $this->input->get('guru_id');

        // Jika bukan pimpinan/kurikulum, paksa hanya melihat jadwal dirinya sendiri
        if (!$this->is_kurikulum || empty($selected_guru_id)) {
            $target_guru_id = $this->is_kurikulum && !empty($selected_guru_id) ? $selected_guru_id : $this->guru_id;
        } else {
            $target_guru_id = $selected_guru_id;
        }

        $filters = [
            'rombel_id' => $this->input->get('rombel_id'),
            'ruangan'   => $this->input->get('ruangan'),
            'search'    => $this->input->get('search'),
        ];

        $data['selected_hari']    = $hari_filter;
        $data['selected_guru_id'] = $target_guru_id;
        $data['filters']          = $filters;

        // Ambil data jadwal
        $data['jadwal_list'] = $this->Kurikulum_model->get_jadwal_guru(
            $target_guru_id,
            $hari_filter,
            $filters,
            $data['today_date']
        );

        // Master data untuk dropdown filter
        $data['guru_list']    = $this->db->order_by('guru_namalengkap', 'ASC')->get('tbl_guru')->result();
        $data['rombel_list']  = $this->db->order_by('kelas', 'ASC')->order_by('no_urut', 'ASC')->get('tbl_rombel')->result();
        $data['ruangan_list'] = $this->Kurikulum_model->get_distinct_ruangan();

        $this->load->view('head', $data);
        $this->load->view('kurikulum/jadwal_guru', $data);
        $this->load->view('footer', $data);
    }

    // =========================================================================
    // 3. JADWAL KELAS (MINGGUAN)
    // =========================================================================
    public function jadwal_kelas()
    {
        $data = $this->_prepare_base_data('Jadwal Pelajaran Kelas — Kurikulum Center');

        $data['rombel_list'] = $this->db->order_by('kelas', 'ASC')->order_by('no_urut', 'ASC')->get('tbl_rombel')->result();

        // Default rombel terpilih
        $selected_rombel_id = $this->input->get('rombel_id');
        if (empty($selected_rombel_id) && !empty($data['rombel_list'])) {
            $selected_rombel_id = $data['rombel_list'][0]->rombel_id;
        }

        $data['selected_rombel_id'] = $selected_rombel_id;
        $data['selected_rombel'] = $this->db->get_where('tbl_rombel', ['rombel_id' => $selected_rombel_id])->row();

        // Jadwal mingguan per hari
        $data['jadwal_mingguan'] = $selected_rombel_id ? $this->Kurikulum_model->get_jadwal_kelas($selected_rombel_id) : [];

        $this->load->view('head', $data);
        $this->load->view('kurikulum/jadwal_kelas', $data);
        $this->load->view('footer', $data);
    }

    // =========================================================================
    // 4. JADWAL RUANG
    // =========================================================================
    public function jadwal_ruang()
    {
        $data = $this->_prepare_base_data('Jadwal Penggunaan Ruang — Kurikulum Center');

        $data['ruangan_list'] = $this->Kurikulum_model->get_distinct_ruangan();
        $selected_ruang = $this->input->get('ruangan');
        if (empty($selected_ruang) && !empty($data['ruangan_list'])) {
            $selected_ruang = $data['ruangan_list'][0];
        }

        $hari_filter = $this->input->get('hari') ?: 'Semua';

        $data['selected_ruang'] = $selected_ruang;
        $data['selected_hari']  = $hari_filter;
        $data['jadwal_ruang']   = $selected_ruang ? $this->Kurikulum_model->get_jadwal_ruang($selected_ruang, $hari_filter) : [];

        $this->load->view('head', $data);
        $this->load->view('kurikulum/jadwal_ruang', $data);
        $this->load->view('footer', $data);
    }

    // =========================================================================
    // 5. FORM JURNAL KBM DIGITAL (DIBUAT DARI JADWAL)
    // =========================================================================
    public function isi_jurnal($jadwal_id = null)
    {
        if (empty($jadwal_id)) {
            $this->session->set_flashdata('error', 'Pilih jadwal pelajaran terlebih dahulu untuk mengisi Jurnal KBM.');
            redirect('kurikulum/jadwal_guru');
            return;
        }

        $jadwal = $this->Kurikulum_model->get_jadwal_detail($jadwal_id);
        if (!$jadwal) {
            $this->session->set_flashdata('error', 'Data jadwal pelajaran tidak ditemukan.');
            redirect('kurikulum/jadwal_guru');
            return;
        }

        // Cek hak akses jika guru biasa
        if (!$this->is_kurikulum && $this->guru_id && $jadwal->guru_id != $this->guru_id) {
            $this->session->set_flashdata('error', 'Anda hanya dapat mengisi Jurnal KBM untuk jadwal mengajar Anda sendiri.');
            redirect('kurikulum/jadwal_guru');
            return;
        }

        $data = $this->_prepare_base_data('Isi Jurnal KBM Digital — ' . $jadwal->nama_mapel);
        $data['jadwal'] = $jadwal;

        // Tanggal KBM (default hari ini)
        $tanggal_kbm = $this->input->get('tanggal') ?: date('Y-m-d');
        $data['tanggal_kbm'] = $tanggal_kbm;

        // Cek apakah sudah pernah dibuat sebelumnya untuk diedit
        $existing_jurnal = $this->Kurikulum_model->get_jurnal_by_jadwal_date($jadwal_id, $tanggal_kbm);
        $data['jurnal'] = $existing_jurnal;

        // Hitung otomatis presensi siswa dari tbl_absensi_mapel
        $data['presensi_auto'] = $this->Kurikulum_model->get_presensi_otomatis_kbm($jadwal->rombel_id, $jadwal->mapel_id, $tanggal_kbm);

        // Pertemuan ke- (otomatis kalkulasi dari jumlah jurnal sebelumnya + 1)
        if (!$existing_jurnal) {
            $count_pertemuan = $this->db->where('jadwal_id', $jadwal_id)->count_all_results('tbl_jurnal_kbm');
            $data['pertemuan_ke_auto'] = $count_pertemuan + 1;
        } else {
            $data['pertemuan_ke_auto'] = $existing_jurnal->pertemuan_ke;
        }

        $this->load->view('head', $data);
        $this->load->view('kurikulum/jurnal_form', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses Simpan Jurnal KBM (POST)
     */
    public function simpan_jurnal()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $jurnal_id = $this->input->post('jurnal_id');

        if (empty($jadwal_id)) {
            $this->session->set_flashdata('error', 'Jadwal ID tidak valid.');
            redirect('kurikulum/jadwal_guru');
            return;
        }

        $jadwal = $this->Kurikulum_model->get_jadwal_detail($jadwal_id);
        if (!$jadwal) {
            $this->session->set_flashdata('error', 'Jadwal tidak ditemukan.');
            redirect('kurikulum/jadwal_guru');
            return;
        }

        $this->form_validation->set_rules('topik', 'Topik / Materi Pembelajaran', 'required|trim');
        $this->form_validation->set_rules('tanggal', 'Tanggal KBM', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('kurikulum/isi_jurnal/' . $jadwal_id);
            return;
        }

        // Handle upload lampiran jika ada
        $lampiran_name = $this->input->post('lampiran_lama') ?: null;
        if (!empty($_FILES['lampiran']['name'])) {
            $upload_path = FCPATH . 'uploads/jurnal_kbm/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|xls|xlsx|jpg|jpeg|png|webp|zip';
            $config['max_size']      = 20480; // 20 MB
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('lampiran')) {
                $upload_res = $this->upload->data();
                $lampiran_name = 'uploads/jurnal_kbm/' . $upload_res['file_name'];
            } else {
                $this->session->set_flashdata('warning', 'Jurnal tersimpan, namun lampiran gagal diunggah: ' . $this->upload->display_errors('', ''));
            }
        }

        $active_ctx = $this->Kurikulum_model->get_active_academic_context();

        $payload = [
            'jadwal_id'             => $jadwal_id,
            'guru_id'               => $jadwal->guru_id ?: ($this->guru_id ?: 0),
            'rombel_id'             => $jadwal->rombel_id,
            'mapel_id'              => $jadwal->mapel_id,
            'academic_period_id'    => $active_ctx->id ?: null,
            'tanggal'               => $this->input->post('tanggal'),
            'jam_mulai'             => $this->input->post('jam_mulai') ?: $jadwal->jam_mulai,
            'jam_selesai'           => $this->input->post('jam_selesai') ?: $jadwal->jam_selesai,
            'pertemuan_ke'          => (int) $this->input->post('pertemuan_ke') ?: 1,
            'topik'                 => $this->input->post('topik'),
            'tujuan_pembelajaran'   => $this->input->post('tujuan_pembelajaran'),
            'kegiatan_pembelajaran' => $this->input->post('kegiatan_pembelajaran'),
            'jumlah_hadir'          => (int) $this->input->post('jumlah_hadir'),
            'jumlah_sakit'          => (int) $this->input->post('jumlah_sakit'),
            'jumlah_izin'           => (int) $this->input->post('jumlah_izin'),
            'jumlah_alpa'           => (int) $this->input->post('jumlah_alpa'),
            'catatan_kelas'         => $this->input->post('catatan_kelas'),
            'tindak_lanjut'         => $this->input->post('tindak_lanjut'),
            'lampiran'              => $lampiran_name,
            'status'                => $this->input->post('status') ?: 'selesai',
        ];

        $saved_id = $this->Kurikulum_model->save_jurnal_kbm($payload, $jurnal_id);

        if ($saved_id) {
            $this->session->set_flashdata('success', 'Jurnal KBM Digital berhasil disimpan dan tersinkronisasi ke sistem monitoring.');
            redirect('kurikulum/jurnal');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan Jurnal KBM.');
            redirect('kurikulum/isi_jurnal/' . $jadwal_id);
        }
    }

    // =========================================================================
    // 6. RIWAYAT JURNAL GURU
    // =========================================================================
    public function jurnal()
    {
        $data = $this->_prepare_base_data('Riwayat Jurnal KBM Digital — Kurikulum Center');

        $filters = [
            'rombel_id' => $this->input->get('rombel_id'),
            'mapel_id'  => $this->input->get('mapel_id'),
            'tanggal'   => $this->input->get('tanggal'),
        ];

        // Jika guru biasa, hanya melihat jurnalnya sendiri
        $target_guru = $this->is_kurikulum ? $this->input->get('guru_id') : $this->guru_id;

        $data['jurnal_list'] = $this->Kurikulum_model->get_riwayat_jurnal_guru($target_guru, 100, $filters);
        $data['rombel_list'] = $this->db->order_by('kelas', 'ASC')->order_by('no_urut', 'ASC')->get('tbl_rombel')->result();
        $data['mapel_list']  = $this->db->order_by('nama_mapel', 'ASC')->get('tbl_mapel')->result();
        $data['guru_list']   = $this->is_kurikulum ? $this->db->order_by('guru_namalengkap', 'ASC')->get('tbl_guru')->result() : [];

        $data['filters']     = $filters;
        $data['selected_guru'] = $target_guru;

        $this->load->view('head', $data);
        $this->load->view('kurikulum/jurnal_riwayat', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Detail Jurnal KBM (Ajax / Modal View)
     */
    public function ajax_detail_jurnal($id)
    {
        $jurnal = $this->Kurikulum_model->get_jurnal_by_id($id);
        if (!$jurnal) {
            echo '<div class="alert alert-danger">Data jurnal tidak ditemukan.</div>';
            return;
        }

        $data['jurnal'] = $jurnal;
        $this->load->view('kurikulum/jurnal_detail_partial', $data);
    }

    // =========================================================================
    // 7. MONITORING JURNAL GURU (TIM KURIKULUM & PIMPINAN)
    // =========================================================================
    public function monitoring_jurnal()
    {
        if (!$this->is_kurikulum) {
            $this->session->set_flashdata('error', 'Halaman Monitoring Jurnal hanya dapat diakses oleh Tim Kurikulum dan Pimpinan Sekolah.');
            redirect('kurikulum');
            return;
        }

        $data = $this->_prepare_base_data('Monitoring Jurnal KBM Guru — Kurikulum Center');

        $tanggal_filter = $this->input->get('tanggal') ?: date('Y-m-d');
        $filters = [
            'guru_id'       => $this->input->get('guru_id'),
            'rombel_id'     => $this->input->get('rombel_id'),
            'tingkat'       => $this->input->get('tingkat'),
            'status_jurnal' => $this->input->get('status_jurnal'),
        ];

        $data['selected_tanggal'] = $tanggal_filter;
        $data['filters']          = $filters;
        $data['monitoring_data']  = $this->Kurikulum_model->get_monitoring_jurnal($tanggal_filter, $filters);

        $data['guru_list']   = $this->db->order_by('guru_namalengkap', 'ASC')->get('tbl_guru')->result();
        $data['rombel_list'] = $this->db->order_by('kelas', 'ASC')->order_by('no_urut', 'ASC')->get('tbl_rombel')->result();

        $this->load->view('head', $data);
        $this->load->view('kurikulum/monitoring_jurnal', $data);
        $this->load->view('footer', $data);
    }

    // =========================================================================
    // 8. PUSAT DOKUMEN KURIKULUM
    // =========================================================================
    public function dokumen()
    {
        $data = $this->_prepare_base_data('Pusat Dokumen Kurikulum — SMAN 4 Tasikmalaya');

        $kategori_filter = $this->input->get('kategori') ?: 'Semua';
        $search = $this->input->get('search') ?: '';

        // Query dari tbl_dokumen_sekolah
        $this->db->from('tbl_dokumen_sekolah');
        if ($kategori_filter != 'Semua') {
            $this->db->where('kategori', $kategori_filter);
        } else {
            // Tampilkan dokumen kurikulum atau umum
            $this->db->group_start();
            $this->db->where('kategori', 'Kurikulum');
            $this->db->or_where('kategori', 'Silabus/ATP');
            $this->db->or_where('kategori', 'Modul Ajar');
            $this->db->or_where('kategori', 'Kalender Pendidikan');
            $this->db->or_where('kategori', 'SK Kurikulum');
            $this->db->or_where('kategori', 'Panduan Akademik');
            $this->db->or_where('kategori', 'Umum');
            $this->db->group_end();
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('judul', $search);
            $this->db->or_like('nomor_sk', $search);
            $this->db->group_end();
        }

        $this->db->order_by('uploaded_at', 'DESC');
        $data['dokumen_list'] = $this->db->get()->result();

        $data['kategori_filter'] = $kategori_filter;
        $data['search']          = $search;
        $data['kategori_opsi']   = ['Semua', 'CP, TP & ATP', 'Silabus/ATP', 'Modul Ajar', 'Kalender Pendidikan', 'SK Kurikulum', 'Panduan Akademik', 'Kurikulum'];

        // Muat juga Bagan CP, TP & ATP (Kemendikdasmen & Guru) untuk ditampilkan di Pusat Dokumen Kurikulum
        $this->load->model('Dok_akademik_model');
        if ($this->db->table_exists('tbl_cp') && (int) $this->db->count_all('tbl_cp') === 0) {
            $this->Dok_akademik_model->seed_kemendikdasmen_defaults();
        }
        $cp_bagan = [];
        if (in_array($kategori_filter, ['Semua', 'CP, TP & ATP', 'Silabus/ATP'], true)) {
            $all_bagan = $this->Dok_akademik_model->get_bagan_struktur(null, null, 'semua', $this->guru_id);
            if (!empty($search)) {
                $q_lower = strtolower($search);
                foreach ($all_bagan as $cp) {
                    $haystack = strtolower(($cp->nama_mapel ?? '') . ' ' . ($cp->fase ?? '') . ' ' . ($cp->elemen ?? '') . ' ' . ($cp->deskripsi_cp ?? ''));
                    if (strpos($haystack, $q_lower) !== false) {
                        $cp_bagan[] = $cp;
                    }
                }
            } else {
                $cp_bagan = $all_bagan;
            }
        }
        $data['cp_bagan'] = $cp_bagan;

        $this->load->view('head', $data);
        $this->load->view('kurikulum/dokumen', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Upload Dokumen Kurikulum
     */
    public function upload_dokumen()
    {
        if (!$this->is_kurikulum) {
            $this->session->set_flashdata('error', 'Hanya Tim Kurikulum / Administrator yang dapat mengunggah dokumen kurikulum.');
            redirect('kurikulum/dokumen');
            return;
        }

        $this->form_validation->set_rules('judul', 'Judul Dokumen', 'required|trim');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('kurikulum/dokumen');
            return;
        }

        $upload_dir = FCPATH . 'uploads/dokumen/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $config['upload_path']   = $upload_dir;
        $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|ppt|pptx|jpg|jpeg|png|webp|zip|rar';
        $config['max_size']      = 102400; // 100MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('file_dokumen')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('kurikulum/dokumen');
            return;
        }

        $upload_data = $this->upload->data();
        $file_hash = hash_file('sha256', $upload_data['full_path']);

        $payload = [
            'nomor_sk'             => $this->input->post('nomor_sk') ?: null,
            'judul'                => $this->input->post('judul'),
            'kategori'             => $this->input->post('kategori'),
            'file_name'            => $upload_data['orig_name'],
            'file_path'            => 'uploads/dokumen/' . $upload_data['file_name'],
            'file_hash'            => $file_hash,
            'file_size'            => $upload_data['file_size'],
            'file_type'            => $upload_data['file_type'],
            'uploaded_by_username' => $this->session->userdata('username') ?: 'admin',
            'uploaded_by_nama'     => $this->session->userdata('nama') ?: 'Tim Kurikulum',
            'uploaded_at'          => date('Y-m-d H:i:s'),
        ];

        $this->Dokumen_model->insert_dokumen($payload);
        $this->session->set_flashdata('success', 'Dokumen kurikulum berhasil diunggah.');
        redirect('kurikulum/dokumen');
    }

    // =========================================================================
    // 9. PENGUMUMAN KURIKULUM
    // =========================================================================
    public function pengumuman()
    {
        $data = $this->_prepare_base_data('Pengumuman Kurikulum — SMAN 4 Tasikmalaya');

        $this->db->where('status', 'aktif');
        $this->db->group_start();
        $this->db->where('tipe', 'akademik');
        $this->db->or_where('tipe', 'semua');
        $this->db->group_end();
        $this->db->order_by('created_at', 'DESC');
        $data['pengumuman_list'] = $this->db->get('tbl_pengumuman')->result_array();

        $this->load->view('head', $data);
        $this->load->view('kurikulum/pengumuman', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Simpan Pengumuman Kurikulum
     */
    public function simpan_pengumuman()
    {
        if (!$this->is_kurikulum) {
            $this->session->set_flashdata('error', 'Hanya Tim Kurikulum / Administrator yang dapat menerbitkan pengumuman kurikulum.');
            redirect('kurikulum/pengumuman');
            return;
        }

        $judul = $this->input->post('judul');
        $isi   = $this->input->post('isi');

        if (empty($judul) || empty($isi)) {
            $this->session->set_flashdata('error', 'Judul dan isi pengumuman wajib diisi.');
            redirect('kurikulum/pengumuman');
            return;
        }

        $data = [
            'judul'        => $judul,
            'isi'          => $isi,
            'tipe'         => 'akademik',
            'status'       => 'aktif',
            'target_level' => $this->input->post('target_level') ?: 'guru',
            'created_by'   => $this->session->userdata('nama') ?: 'Tim Kurikulum',
            'created_at'   => date('Y-m-d H:i:s')
        ];

        $this->Pengumuman_model->insert($data);
        $this->session->set_flashdata('success', 'Pengumuman Kurikulum berhasil diterbitkan.');
        redirect('kurikulum/pengumuman');
    }

    // =========================================================================
    // 10. ACADEMIC CONTEXT (TAHUN AJARAN, SEMESTER, & BLOK)
    // =========================================================================
    public function periode()
    {
        if (!$this->is_kurikulum) {
            $this->session->set_flashdata('error', 'Hanya Tim Kurikulum / Administrator yang dapat mengelola periode akademik.');
            redirect('kurikulum');
            return;
        }

        $data = $this->_prepare_base_data('Manajemen Konteks Akademik & Blok — Kurikulum Center');

        $data['periods']       = $this->Kurikulum_model->get_all_periods();
        $data['tahun_ajaran']  = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->result();

        $this->load->view('head', $data);
        $this->load->view('kurikulum/periode', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Aktifkan Satu Periode Blok
     */
    public function aktifkan_periode($id)
    {
        if (!$this->is_kurikulum) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('kurikulum');
            return;
        }

        if ($this->Kurikulum_model->set_active_period($id)) {
            $this->session->set_flashdata('success', 'Periode akademik / blok pembelajaran aktif berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status periode.');
        }
        redirect('kurikulum/periode');
    }

    /**
     * Simpan / Tambah Periode Blok
     */
    public function simpan_periode()
    {
        if (!$this->is_kurikulum) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('kurikulum');
            return;
        }

        $this->form_validation->set_rules('name', 'Nama Blok', 'required|trim');
        $this->form_validation->set_rules('academic_year_id', 'Tahun Ajaran', 'required');
        $this->form_validation->set_rules('start_date', 'Tanggal Mulai', 'required');
        $this->form_validation->set_rules('end_date', 'Tanggal Selesai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('kurikulum/periode');
            return;
        }

        $id = $this->input->post('id');
        $set_aktif = $this->input->post('is_active') == '1';

        $payload = [
            'academic_year_id' => $this->input->post('academic_year_id'),
            'semester'         => $this->input->post('semester') ?: 'Ganjil',
            'name'             => $this->input->post('name'),
            'start_date'       => $this->input->post('start_date'),
            'end_date'         => $this->input->post('end_date'),
            'status'           => $set_aktif ? 'aktif' : 'non aktif',
        ];

        if ($set_aktif) {
            $this->db->update('tbl_academic_periods', ['status' => 'non aktif']);
        }

        $this->Kurikulum_model->save_period($payload, $id);
        $this->session->set_flashdata('success', 'Data periode akademik berhasil disimpan.');
        redirect('kurikulum/periode');
    }
}
