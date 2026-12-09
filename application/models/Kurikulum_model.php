<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Kurikulum_model
 * Model Pusat Kurikulum & Jurnal KBM Digital SASTI v6
 * SMAN 4 Tasikmalaya
 */
class Kurikulum_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->_ensure_tables();
    }

    /**
     * Memastikan tabel dan kolom pendukung Modul Kurikulum Center tersedia di database
     */
    private function _ensure_tables()
    {
        $this->load->dbforge();

        // 1. Tabel Academic Periods (Konteks Tahun Ajaran, Semester, & Blok Pembelajaran)
        if (!$this->db->table_exists('tbl_academic_periods')) {
            $fields = [
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'academic_year_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'semester' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Ganjil', 'Genap'],
                    'default'    => 'Ganjil',
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'start_date' => [
                    'type' => 'DATE',
                ],
                'end_date' => [
                    'type' => 'DATE',
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['aktif', 'non aktif'],
                    'default'    => 'non aktif',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('academic_year_id');
            $this->dbforge->add_key('status');
            $this->dbforge->create_table('tbl_academic_periods', TRUE);

            // Inisialisasi Periode Default jika kosong
            $active_ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
            $ta_id = $active_ta ? $active_ta->tahun_id : 1;

            $this->db->insert('tbl_academic_periods', [
                'academic_year_id' => $ta_id,
                'semester'         => 'Ganjil',
                'name'             => 'Blok 2',
                'start_date'       => '2026-11-02',
                'end_date'         => '2026-11-27',
                'status'           => 'aktif',
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        // 2. Tabel Jurnal KBM Digital Guru
        if (!$this->db->table_exists('tbl_jurnal_kbm')) {
            $fields = [
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'jadwal_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'guru_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'rombel_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'mapel_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'academic_period_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => TRUE,
                ],
                'tanggal' => [
                    'type' => 'DATE',
                ],
                'jam_mulai' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                    'null'       => TRUE,
                ],
                'jam_selesai' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                    'null'       => TRUE,
                ],
                'pertemuan_ke' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 1,
                ],
                'topik' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'tujuan_pembelajaran' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
                'kegiatan_pembelajaran' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
                'jumlah_hadir' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'jumlah_sakit' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'jumlah_izin' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'jumlah_alpa' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'catatan_kelas' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
                'tindak_lanjut' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
                'lampiran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['draft', 'selesai'],
                    'default'    => 'selesai',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('jadwal_id');
            $this->dbforge->add_key(['guru_id', 'tanggal']);
            $this->dbforge->add_key(['rombel_id', 'tanggal']);
            $this->dbforge->create_table('tbl_jurnal_kbm', TRUE);
        }

        // 3. Pastikan kolom ruangan ada di tbl_jadwal
        if ($this->db->table_exists('tbl_jadwal') && !$this->db->field_exists('ruangan', 'tbl_jadwal')) {
            $this->dbforge->add_column('tbl_jadwal', [
                'ruangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => TRUE,
                    'default'    => NULL,
                ]
            ]);
        }

        // 4. Pastikan Menu Kurikulum Center terdaftar di tbl_menu jika tabel tersedia
        if ($this->db->table_exists('tbl_menu')) {
            $check_menu = $this->db->get_where('tbl_menu', ['url' => 'kurikulum'])->row();
            if (!$check_menu) {
                $check_title = $this->db->get_where('tbl_menu', ['title' => 'Kurikulum Center'])->row();
                if (!$check_title) {
                    $this->db->insert('tbl_menu', [
                        'kategori'   => 'AKADEMIK',
                        'title'      => 'Kurikulum Center',
                        'icon'       => 'bi bi-mortarboard-fill',
                        'url'        => 'kurikulum',
                        'akses_role' => 'administrator,superadmin,admin,guru,operator,walikelas,bk,kepsek,wakasek,kurikulum',
                        'urutan'     => 5,
                        'is_active'  => 1
                    ]);
                }
            }
        }
    }

    /**
     * Dapatkan Konteks Akademik Aktif (Tahun Ajaran, Semester, Blok Pembelajaran)
     */
    public function get_active_academic_context()
    {
        $this->db->select('ap.*, ta.tahun_ajaran');
        $this->db->from('tbl_academic_periods ap');
        $this->db->join('tbl_tahunajaran ta', 'ap.academic_year_id = ta.tahun_id', 'left');
        $this->db->where('ap.status', 'aktif');
        $this->db->order_by('ap.id', 'DESC');
        $context = $this->db->get()->row();

        if (!$context) {
            // Fallback jika belum diset
            $ta_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
            $ta_label = $ta_aktif ? $ta_aktif->tahun_ajaran : (date('Y') . '/' . (date('Y') + 1));
            return (object) [
                'id'               => 0,
                'academic_year_id' => $ta_aktif ? $ta_aktif->tahun_id : 1,
                'tahun_ajaran'     => $ta_label,
                'semester'         => (date('n') >= 7 && date('n') <= 12) ? 'Ganjil' : 'Genap',
                'name'             => 'Blok Reguler',
                'start_date'       => date('Y-m-01'),
                'end_date'         => date('Y-m-t'),
                'status'           => 'aktif'
            ];
        }

        return $context;
    }

    /**
     * Dapatkan semua periode akademik
     */
    public function get_all_periods()
    {
        $this->db->select('ap.*, ta.tahun_ajaran');
        $this->db->from('tbl_academic_periods ap');
        $this->db->join('tbl_tahunajaran ta', 'ap.academic_year_id = ta.tahun_id', 'left');
        $this->db->order_by('ap.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Aktifkan satu periode akademik (menonaktifkan yang lain)
     */
    public function set_active_period($id)
    {
        $this->db->trans_start();
        $this->db->update('tbl_academic_periods', ['status' => 'non aktif']);
        $this->db->where('id', $id)->update('tbl_academic_periods', [
            'status'     => 'aktif',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Simpan / Update Periode Akademik
     */
    public function save_period($data, $id = null)
    {
        if ($id) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $id)->update('tbl_academic_periods', $data);
            return $id;
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->insert('tbl_academic_periods', $data);
            return $this->db->insert_id();
        }
    }

    /**
     * Konversi tanggal (Y-m-d) ke nama hari Indonesia
     */
    public function get_hari_indonesia($date = null)
    {
        $day_en = date('l', $date ? strtotime($date) : time());
        $map = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];
        return $map[$day_en] ?? 'Senin';
    }

    /**
     * Format tanggal lengkap Indonesia (e.g. Kamis, 21 November 2026)
     */
    public function get_tanggal_indonesia($date = null)
    {
        $tgl = $date ? strtotime($date) : time();
        $hari = $this->get_hari_indonesia($date);
        $d = date('j', $tgl);
        $m = (int) date('n', $tgl);
        $y = date('Y', $tgl);

        $bulan_map = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $nama_bulan = $bulan_map[$m] ?? '';

        return "{$hari}, {$d} {$nama_bulan} {$y}";
    }

    /**
     * Dapatkan daftar ruangan unik dari jadwal dan sarpras (jika ada)
     */
    public function get_distinct_ruangan()
    {
        $ruangan = [];

        // Dari tbl_jadwal
        $query_jadwal = $this->db->distinct()
            ->select('ruangan')
            ->where('ruangan IS NOT NULL', null, false)
            ->where('ruangan !=', '')
            ->get('tbl_jadwal')->result();
        foreach ($query_jadwal as $r) {
            if (!empty(trim($r->ruangan))) {
                $ruangan[trim($r->ruangan)] = trim($r->ruangan);
            }
        }

        // Dari sarpras_ruangan jika tabel ada
        if ($this->db->table_exists('sarpras_ruangan')) {
            $query_sarpras = $this->db->select('nama_ruangan')->get('sarpras_ruangan')->result();
            foreach ($query_sarpras as $r) {
                if (!empty(trim($r->nama_ruangan))) {
                    $ruangan[trim($r->nama_ruangan)] = trim($r->nama_ruangan);
                }
            }
        }

        // Ruangan default sekolah yang lazim jika belum ada di database
        $default_rooms = ['Lab Komputer 1', 'Lab Komputer 2', 'Lab Komputer 3', 'Lab Fisika', 'Lab Biologi', 'Lab Kimia', 'Ruang Multimedia', 'Perpustakaan'];
        foreach ($default_rooms as $dr) {
            $ruangan[$dr] = $dr;
        }

        ksort($ruangan);
        return array_values($ruangan);
    }

    /**
     * Dapatkan Jadwal Guru (dengan filter hari, guru, kelas, ruangan, dan status jurnal hari ini)
     */
    public function get_jadwal_guru($guru_id = null, $hari = null, $filters = [], $tanggal_check = null)
    {
        $tanggal_check = $tanggal_check ?: date('Y-m-d');
        if (!$hari && $tanggal_check) {
            $hari = $this->get_hari_indonesia($tanggal_check);
        }

        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, m.jp, r.rombel_nama, r.kelas as rombel_kelas, g.guru_namalengkap as nama_guru, g.foto as guru_foto, g.guru_nip');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');

        if ($guru_id) {
            $this->db->where('j.guru_id', $guru_id);
        }

        if ($hari && $hari != 'Semua') {
            $this->db->where('j.hari', $hari);
        }

        if (!empty($filters['rombel_id'])) {
            $this->db->where('j.rombel_id', $filters['rombel_id']);
        }

        if (!empty($filters['mapel_id'])) {
            $this->db->where('j.mapel_id', $filters['mapel_id']);
        }

        if (!empty($filters['ruangan'])) {
            $this->db->where('j.ruangan', $filters['ruangan']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $this->db->group_start();
            $this->db->like('m.nama_mapel', $search);
            $this->db->or_like('r.rombel_nama', $search);
            $this->db->or_like('g.guru_namalengkap', $search);
            $this->db->group_end();
        }

        // Urutan hari & jam
        $this->db->order_by("CASE j.hari 
            WHEN 'Senin' THEN 1 
            WHEN 'Selasa' THEN 2 
            WHEN 'Rabu' THEN 3 
            WHEN 'Kamis' THEN 4 
            WHEN 'Jumat' THEN 5 
            WHEN 'Sabtu' THEN 6 
            ELSE 7 END", 'ASC');
        $this->db->order_by('j.jam_mulai', 'ASC');

        $jadwal_list = $this->db->get()->result();

        // Attach info Jurnal KBM untuk tanggal bersangkutan
        foreach ($jadwal_list as &$j) {
            $j->ruangan_display = !empty($j->ruangan) ? $j->ruangan : 'Kelas ' . $j->rombel_nama;
            $jurnal = $this->db->get_where('tbl_jurnal_kbm', [
                'jadwal_id' => $j->id,
                'tanggal'   => $tanggal_check
            ])->row();

            $j->jurnal_id = $jurnal ? $jurnal->id : null;
            $j->has_jurnal = ($jurnal !== null);
            $j->jurnal_data = $jurnal;
        }

        return $jadwal_list;
    }

    /**
     * Dapatkan Jadwal Mingguan per Rombel Kelas
     */
    public function get_jadwal_kelas($rombel_id)
    {
        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, m.jp, r.rombel_nama, g.guru_namalengkap as nama_guru, g.foto as guru_foto');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.rombel_id', $rombel_id);

        $this->db->order_by("CASE j.hari 
            WHEN 'Senin' THEN 1 
            WHEN 'Selasa' THEN 2 
            WHEN 'Rabu' THEN 3 
            WHEN 'Kamis' THEN 4 
            WHEN 'Jumat' THEN 5 
            WHEN 'Sabtu' THEN 6 
            ELSE 7 END", 'ASC');
        $this->db->order_by('j.jam_mulai', 'ASC');

        $list = $this->db->get()->result();

        // Kelompokkan per hari
        $jadwal_per_hari = [
            'Senin'  => [],
            'Selasa' => [],
            'Rabu'   => [],
            'Kamis'  => [],
            'Jumat'  => [],
            'Sabtu'  => []
        ];

        foreach ($list as $item) {
            $item->ruangan_display = !empty($item->ruangan) ? $item->ruangan : 'Kelas ' . $item->rombel_nama;
            if (isset($jadwal_per_hari[$item->hari])) {
                $jadwal_per_hari[$item->hari][] = $item;
            }
        }

        return $jadwal_per_hari;
    }

    /**
     * Dapatkan Jadwal Ruang (menampilkan siapa yang memakai ruangan pada jam tertentu)
     */
    public function get_jadwal_ruang($ruangan, $hari = null)
    {
        $this->db->select('j.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        $this->db->where('j.ruangan', $ruangan);
        $this->db->or_where('r.rombel_nama', $ruangan);
        $this->db->group_end();

        if ($hari && $hari != 'Semua') {
            $this->db->where('j.hari', $hari);
        }

        $this->db->order_by("CASE j.hari 
            WHEN 'Senin' THEN 1 
            WHEN 'Selasa' THEN 2 
            WHEN 'Rabu' THEN 3 
            WHEN 'Kamis' THEN 4 
            WHEN 'Jumat' THEN 5 
            WHEN 'Sabtu' THEN 6 
            ELSE 7 END", 'ASC');
        $this->db->order_by('j.jam_mulai', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Dapatkan data detail satu jadwal pelajaran beserta rombel, mapel, & guru
     */
    public function get_jadwal_detail($jadwal_id)
    {
        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, m.jp, r.rombel_nama, r.kelas as rombel_kelas, g.guru_namalengkap as nama_guru, g.guru_nip, g.foto as guru_foto');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.id', $jadwal_id);
        $row = $this->db->get()->row();

        if ($row) {
            $row->ruangan_display = !empty($row->ruangan) ? $row->ruangan : 'Kelas ' . $row->rombel_nama;
        }

        return $row;
    }

    /**
     * Hitung Otomatis Rekap Presensi Siswa dari tbl_absensi_mapel
     * Aturan: JANGAN input jumlah hadir manual jika dapat dihitung otomatis dari modul presensi existing!
     */
    public function get_presensi_otomatis_kbm($rombel_id, $mapel_id, $tanggal)
    {
        // 1. Cek apakah ada data di tbl_absensi_mapel untuk tanggal & rombel & mapel ini
        $this->db->select("
            COUNT(CASE WHEN LOWER(status) = 'hadir' THEN 1 END) as hadir,
            COUNT(CASE WHEN LOWER(status) = 'sakit' THEN 1 END) as sakit,
            COUNT(CASE WHEN LOWER(status) = 'izin' THEN 1 END) as izin,
            COUNT(CASE WHEN LOWER(status) = 'alpha' OR LOWER(status) = 'alpa' THEN 1 END) as alpa,
            COUNT(*) as total_absen
        ");
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('tanggal', $tanggal);
        $res = $this->db->get('tbl_absensi_mapel')->row();

        // 2. Hitung total siswa aktif di kelas tersebut
        $total_siswa_kelas = $this->db->where('rombel_id', $rombel_id)
            ->where('status', '1')
            ->count_all_results('tbl_siswa');

        if ($res && $res->total_absen > 0) {
            // Data presensi sudah tercatat di tbl_absensi_mapel
            return [
                'is_auto'      => true,
                'total_siswa'  => $total_siswa_kelas,
                'jumlah_hadir' => (int) $res->hadir,
                'jumlah_sakit' => (int) $res->sakit,
                'jumlah_izin'  => (int) $res->izin,
                'jumlah_alpa'  => (int) $res->alpa,
                'source'       => 'tbl_absensi_mapel (Presensi Siswa Tercatat)'
            ];
        }

        // Jika guru belum memproses form absensi siswa secara detail,
        // berikan default hadir = seluruh siswa kelas (0 sakit, 0 izin, 0 alpa) yang bisa diatur guru
        return [
            'is_auto'      => false,
            'total_siswa'  => $total_siswa_kelas,
            'jumlah_hadir' => $total_siswa_kelas,
            'jumlah_sakit' => 0,
            'jumlah_izin'  => 0,
            'jumlah_alpa'  => 0,
            'source'       => 'Default (Seluruh Siswa Kelas)'
        ];
    }

    /**
     * Simpan / Perbarui Jurnal KBM Digital
     */
    public function save_jurnal_kbm($data, $id = null)
    {
        $this->db->trans_start();

        if ($id) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $id)->update('tbl_jurnal_kbm', $data);
            $jurnal_id = $id;
        } else {
            // Cek apakah sudah pernah ada jurnal untuk jadwal & tanggal ini (cegah duplikat)
            $existing = $this->db->get_where('tbl_jurnal_kbm', [
                'jadwal_id' => $data['jadwal_id'],
                'tanggal'   => $data['tanggal']
            ])->row();

            if ($existing) {
                $data['updated_at'] = date('Y-m-d H:i:s');
                $this->db->where('id', $existing->id)->update('tbl_jurnal_kbm', $data);
                $jurnal_id = $existing->id;
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $data['updated_at'] = date('Y-m-d H:i:s');
                $this->db->insert('tbl_jurnal_kbm', $data);
                $jurnal_id = $this->db->insert_id();
            }
        }

        // Sinkronisasi otomatis ke tbl_monitoring_kbm (Tandai guru 'masuk' pada monitoring pimpinan)
        if ($this->db->table_exists('tbl_monitoring_kbm') && !empty($data['jadwal_id'])) {
            $mk_exist = $this->db->get_where('tbl_monitoring_kbm', [
                'jadwal_id' => $data['jadwal_id'],
                'tanggal'   => $data['tanggal']
            ])->row();

            $mk_data = [
                'jadwal_id'   => $data['jadwal_id'],
                'tanggal'     => $data['tanggal'],
                'rombel_id'   => $data['rombel_id'],
                'guru_id'     => $data['guru_id'],
                'mapel_id'    => $data['mapel_id'],
                'status'      => 'masuk',
                'keterangan'  => 'Jurnal KBM terisi: ' . substr($data['topik'], 0, 100),
                'reported_by' => 'Guru (Jurnal KBM)',
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            if ($mk_exist) {
                $this->db->where('id', $mk_exist->id)->update('tbl_monitoring_kbm', $mk_data);
            } else {
                $mk_data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('tbl_monitoring_kbm', $mk_data);
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? $jurnal_id : false;
    }

    /**
     * Dapatkan detail satu Jurnal KBM
     */
    public function get_jurnal_by_id($id)
    {
        $this->db->select('jk.*, j.hari, j.jam_mulai as jadwal_jam_mulai, j.jam_selesai as jadwal_jam_selesai, j.ruangan, m.nama_mapel, m.kode_mapel, r.rombel_nama, r.kelas as rombel_kelas, g.guru_namalengkap as nama_guru, g.guru_nip, g.foto as guru_foto, ap.name as nama_blok, ap.semester, ta.tahun_ajaran');
        $this->db->from('tbl_jurnal_kbm jk');
        $this->db->join('tbl_jadwal j', 'jk.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'jk.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'jk.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'jk.guru_id = g.guru_id', 'left');
        $this->db->join('tbl_academic_periods ap', 'jk.academic_period_id = ap.id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'ap.academic_year_id = ta.tahun_id', 'left');
        $this->db->where('jk.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Dapatkan Jurnal KBM berdasarkan jadwal dan tanggal
     */
    public function get_jurnal_by_jadwal_date($jadwal_id, $tanggal)
    {
        return $this->db->get_where('tbl_jurnal_kbm', [
            'jadwal_id' => $jadwal_id,
            'tanggal'   => $tanggal
        ])->row();
    }

    /**
     * Dapatkan Riwayat Jurnal Guru (dengan pagination / limit / filter)
     */
    public function get_riwayat_jurnal_guru($guru_id = null, $limit = 50, $filters = [])
    {
        $this->db->select('jk.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru, j.ruangan');
        $this->db->from('tbl_jurnal_kbm jk');
        $this->db->join('tbl_jadwal j', 'jk.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'jk.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'jk.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'jk.guru_id = g.guru_id', 'left');

        if ($guru_id) {
            $this->db->where('jk.guru_id', $guru_id);
        }

        if (!empty($filters['rombel_id'])) {
            $this->db->where('jk.rombel_id', $filters['rombel_id']);
        }

        if (!empty($filters['mapel_id'])) {
            $this->db->where('jk.mapel_id', $filters['mapel_id']);
        }

        if (!empty($filters['tanggal_mulai']) && !empty($filters['tanggal_selesai'])) {
            $this->db->where('jk.tanggal >=', $filters['tanggal_mulai']);
            $this->db->where('jk.tanggal <=', $filters['tanggal_selesai']);
        } elseif (!empty($filters['tanggal'])) {
            $this->db->where('jk.tanggal', $filters['tanggal']);
        }

        $this->db->order_by('jk.tanggal', 'DESC');
        $this->db->order_by('jk.created_at', 'DESC');

        if ($limit) {
            $this->db->limit($limit);
        }

        return $this->db->get()->result();
    }

    /**
     * Monitoring Jurnal Guru untuk Kurikulum & Pimpinan
     * Membandingkan jadwal yang harus terlaksana pada tanggal tersebut vs jurnal yang sudah diisi
     */
    public function get_monitoring_jurnal($tanggal = null, $filters = [])
    {
        $tanggal = $tanggal ?: date('Y-m-d');
        $hari = $this->get_hari_indonesia($tanggal);

        // Ambil semua jadwal yang dijadwalkan pada hari ini
        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, r.rombel_nama, r.kelas as rombel_kelas, g.guru_namalengkap as nama_guru, g.guru_nip, g.foto as guru_foto');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');
        $this->db->where('j.hari', $hari);

        if (!empty($filters['guru_id'])) {
            $this->db->where('j.guru_id', $filters['guru_id']);
        }

        if (!empty($filters['rombel_id'])) {
            $this->db->where('j.rombel_id', $filters['rombel_id']);
        }

        if (!empty($filters['tingkat'])) {
            $this->db->where('r.kelas', $filters['tingkat']);
        }

        $this->db->order_by('j.jam_mulai', 'ASC');
        $jadwal_list = $this->db->get()->result();

        $total_jadwal = count($jadwal_list);
        $total_terisi = 0;
        $total_belum = 0;

        foreach ($jadwal_list as &$j) {
            $j->ruangan_display = !empty($j->ruangan) ? $j->ruangan : 'Kelas ' . $j->rombel_nama;
            $jurnal = $this->db->get_where('tbl_jurnal_kbm', [
                'jadwal_id' => $j->id,
                'tanggal'   => $tanggal
            ])->row();

            if ($jurnal) {
                $j->status_jurnal = 'terisi';
                $j->jurnal = $jurnal;
                $total_terisi++;
            } else {
                $j->status_jurnal = 'belum';
                $j->jurnal = null;
                $total_belum++;
            }
        }

        // Filter status jika diminta
        if (!empty($filters['status_jurnal'])) {
            if ($filters['status_jurnal'] == 'terisi') {
                $jadwal_list = array_filter($jadwal_list, function($item) { return $item->status_jurnal == 'terisi'; });
            } elseif ($filters['status_jurnal'] == 'belum') {
                $jadwal_list = array_filter($jadwal_list, function($item) { return $item->status_jurnal == 'belum'; });
            }
        }

        $persen = $total_jadwal > 0 ? round(($total_terisi / $total_jadwal) * 100, 1) : 0;

        return [
            'tanggal'        => $tanggal,
            'hari'           => $hari,
            'summary'        => [
                'total_jadwal' => $total_jadwal,
                'total_terisi' => $total_terisi,
                'total_belum'  => $total_belum,
                'persen'       => $persen
            ],
            'items'          => array_values($jadwal_list)
        ];
    }

    /**
     * Statistik Ringkasan untuk Dashboard Kurikulum Center
     */
    public function get_dashboard_stats($guru_id = null, $is_kurikulum = false)
    {
        $today = date('Y-m-d');
        $hari_today = $this->get_hari_indonesia($today);

        // Jadwal hari ini
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id');
        $this->db->where('ta.status', 'aktif');
        $this->db->where('j.hari', $hari_today);
        if (!$is_kurikulum && $guru_id) {
            $this->db->where('j.guru_id', $guru_id);
        }
        $total_jadwal_today = $this->db->count_all_results();

        // Jurnal terisi hari ini
        $this->db->from('tbl_jurnal_kbm');
        $this->db->where('tanggal', $today);
        if (!$is_kurikulum && $guru_id) {
            $this->db->where('guru_id', $guru_id);
        }
        $total_jurnal_today = $this->db->count_all_results();

        // Total seluruh jurnal bulan ini
        $this->db->from('tbl_jurnal_kbm');
        $this->db->where('MONTH(tanggal)', date('m'));
        $this->db->where('YEAR(tanggal)', date('Y'));
        if (!$is_kurikulum && $guru_id) {
            $this->db->where('guru_id', $guru_id);
        }
        $total_jurnal_bulan = $this->db->count_all_results();

        // Dokumen kurikulum
        $total_dokumen = 0;
        if ($this->db->table_exists('tbl_dokumen_sekolah')) {
            $total_dokumen = $this->db->where('kategori', 'Kurikulum')->count_all_results('tbl_dokumen_sekolah');
            if ($total_dokumen == 0) {
                $total_dokumen = $this->db->count_all('tbl_dokumen_sekolah');
            }
        }

        // Pengumuman kurikulum
        $total_pengumuman = 0;
        if ($this->db->table_exists('tbl_pengumuman')) {
            $total_pengumuman = $this->db->where('status', 'aktif')
                ->group_start()
                    ->where('tipe', 'akademik')
                    ->or_where('tipe', 'semua')
                ->group_end()
                ->count_all_results('tbl_pengumuman');
        }

        return [
            'jadwal_hari_ini'    => $total_jadwal_today,
            'jurnal_terisi_today'=> $total_jurnal_today,
            'jurnal_bulan_ini'   => $total_jurnal_bulan,
            'total_dokumen'      => $total_dokumen,
            'total_pengumuman'   => $total_pengumuman,
        ];
    }
}
