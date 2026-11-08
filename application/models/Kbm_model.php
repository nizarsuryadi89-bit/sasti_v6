<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Monitoring KBM & Presensi Guru oleh Pengurus Kelas (KM / Sekretaris)
 * SMAN 4 Tasikmalaya
 */
class Kbm_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->_ensure_table();
    }

    /**
     * Pastikan tabel dan kolom yang dibutuhkan sudah ada
     */
    private function _ensure_table()
    {
        if (!$this->db->table_exists('tbl_monitoring_kbm')) {
            $this->load->dbforge();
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
                'tanggal' => [
                    'type' => 'DATE',
                ],
                'rombel_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'guru_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'mapel_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['masuk', 'ada_tugas', 'tanpa_tugas'],
                    'default'    => 'masuk',
                ],
                'keterangan' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
                'reported_by' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                ],
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key(['jadwal_id', 'tanggal']);
            $this->dbforge->add_key(['rombel_id', 'tanggal']);
            $this->dbforge->add_key(['guru_id', 'tanggal']);
            $this->dbforge->create_table('tbl_monitoring_kbm', TRUE);
        }

        // Pastikan kolom km_nim dan sekretaris_nim ada di tbl_rombel
        if (!$this->db->field_exists('km_nim', 'tbl_rombel')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_rombel', [
                'km_nim' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE]
            ]);
        }
        if (!$this->db->field_exists('sekretaris_nim', 'tbl_rombel')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_rombel', [
                'sekretaris_nim' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE]
            ]);
        }

        // Pastikan submenu Monitoring KBM Guru terdaftar di menu Akademik
        if ($this->db->table_exists('tbl_submenu')) {
            $check_sub = $this->db->get_where('tbl_submenu', ['url' => 'kbm/monitoring'])->row();
            if (!$check_sub) {
                $fields = $this->db->list_fields('tbl_submenu');
                $sub_data = [
                    'menu_id'    => 4,
                    'title'      => 'Monitoring KBM Guru',
                    'url'        => 'kbm/monitoring',
                    'is_active'  => 1,
                    'urutan'     => 14,
                    'akses_role' => 'administrator,superadmin,admin,kurikulum,wakasek',
                ];
                if (in_array('kategori_submenu', $fields)) {
                    $sub_data['kategori_submenu'] = 'PEMBELAJARAN';
                }
                if (in_array('icon', $fields)) {
                    $sub_data['icon'] = 'bi bi-broadcast';
                }
                $this->db->insert('tbl_submenu', $sub_data);
            }
        }
    }

    /**
     * Dapatkan nama hari Indonesia dari tanggal (Y-m-d)
     */
    public function get_nama_hari($tanggal)
    {
        $day_en = date('l', strtotime($tanggal));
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
     * Dapatkan Tahun Ajaran Aktif
     */
    public function get_tahun_aktif()
    {
        $ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        if (!$ta) {
            $ta = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->row();
        }
        return $ta;
    }

    /**
     * Cek apakah siswa (berdasarkan NIM) adalah Ketua Murid (KM) atau Sekretaris Kelas
     * @return object|false Rombel object if yes, false otherwise
     */
    public function is_pengurus_kelas($nim)
    {
        if (empty($nim)) return false;

        $ta = $this->get_tahun_aktif();
        $this->db->select('r.*, g.guru_namalengkap as nama_walikelas');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
        if ($ta) {
            $this->db->where('r.tahun_id', $ta->tahun_id);
        }
        $this->db->group_start();
        $this->db->where('r.km_nim', $nim);
        $this->db->or_where('r.sekretaris_nim', $nim);
        $this->db->group_end();
        
        $rombel = $this->db->get()->row();
        return $rombel ? $rombel : false;
    }

    /**
     * Ambil data jadwal rombel pada tanggal tertentu beserta status monitoring KBM-nya
     */
    public function get_jadwal_hari_ini($rombel_id, $tanggal = null)
    {
        if (empty($tanggal)) {
            $tanggal = date('Y-m-d');
        }
        $hari = $this->get_nama_hari($tanggal);

        $this->db->select('
            j.id as jadwal_id,
            j.rombel_id,
            j.guru_id,
            j.mapel_id,
            j.hari,
            j.jam_mulai,
            j.jam_selesai,
            j.hari_2,
            j.jam_mulai_2,
            j.jam_selesai_2,
            m.nama_mapel,
            m.kelompok,
            g.guru_namalengkap,
            g.guru_nip,
            g.foto as guru_foto,
            mk.id as monitoring_id,
            mk.status as kbm_status,
            mk.keterangan as kbm_keterangan,
            mk.reported_by,
            mk.updated_at as kbm_waktu_lapor,
            s_reporter.nama as nama_reporter
        ');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'inner');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->join('tbl_monitoring_kbm mk', "mk.jadwal_id = j.id AND mk.tanggal = '{$tanggal}'", 'left');
        $this->db->join('tbl_siswa s_reporter', 'mk.reported_by = s_reporter.nim', 'left');
        $this->db->where('j.rombel_id', $rombel_id);
        
        // Filter hari (hari utama atau hari ke-2)
        $this->db->group_start();
        $this->db->where('j.hari', $hari);
        $this->db->or_where('j.hari_2', $hari);
        $this->db->group_end();

        // Urutkan berdasarkan jam mulai
        $this->db->order_by("CASE WHEN j.hari = '{$hari}' THEN j.jam_mulai ELSE j.jam_mulai_2 END", 'ASC', FALSE);
        
        $results = $this->db->get()->result();

        // Normalisasi jam untuk hari yang cocok
        foreach ($results as &$row) {
            if ($row->hari == $hari) {
                $row->jam_efektif_mulai = $row->jam_mulai;
                $row->jam_efektif_selesai = $row->jam_selesai;
            } else {
                $row->jam_efektif_mulai = $row->jam_mulai_2;
                $row->jam_efektif_selesai = $row->jam_selesai_2;
            }
        }
        unset($row);

        return $results;
    }

    /**
     * Simpan / Perbarui Laporan KBM Guru oleh Pengurus Kelas
     */
    public function simpan_laporan($data)
    {
        $existing = $this->db->get_where('tbl_monitoring_kbm', [
            'jadwal_id' => $data['jadwal_id'],
            'tanggal'   => $data['tanggal']
        ])->row();

        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $data['updated_at'] = $now;
            $this->db->where('id', $existing->id)->update('tbl_monitoring_kbm', $data);
            return $existing->id;
        } else {
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $this->db->insert('tbl_monitoring_kbm', $data);
            return $this->db->insert_id();
        }
    }

    /**
     * Dapatkan Live Monitoring KBM Seluruh Rombel untuk Dashboard Kurikulum
     */
    public function get_monitoring_live($tanggal, $tingkat = null)
    {
        $ta = $this->get_tahun_aktif();
        $hari = $this->get_nama_hari($tanggal);

        // Ambil daftar rombel aktif
        $this->db->select('r.*, g.guru_namalengkap as nama_walikelas, s_km.nama as nama_km, s_sek.nama as nama_sekretaris');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
        $this->db->join('tbl_siswa s_km', 'r.km_nim = s_km.nim', 'left');
        $this->db->join('tbl_siswa s_sek', 'r.sekretaris_nim = s_sek.nim', 'left');
        if ($ta) {
            $this->db->where('r.tahun_id', $ta->tahun_id);
        }
        if (!empty($tingkat)) {
            $this->db->like('r.rombel_nama', $tingkat, 'after');
        }
        $this->db->order_by("SUBSTRING_INDEX(r.rombel_nama, ' - ', 1) ASC, CAST(SUBSTRING_INDEX(r.rombel_nama, ' - ', -1) AS UNSIGNED) ASC", '', FALSE);
        $rombels = $this->db->get()->result();

        // Summary counts sekolah
        $summary = [
            'total_rombel'   => count($rombels),
            'total_jadwal'   => 0,
            'total_masuk'    => 0,
            'total_ada_tugas'=> 0,
            'total_tanpa_tugas' => 0,
            'total_belum'    => 0,
        ];

        foreach ($rombels as &$r) {
            $r->jadwal_list = $this->get_jadwal_hari_ini($r->rombel_id, $tanggal);
            
            $r->count_masuk = 0;
            $r->count_ada_tugas = 0;
            $r->count_tanpa_tugas = 0;
            $r->count_belum = 0;
            $r->total_jam = count($r->jadwal_list);

            foreach ($r->jadwal_list as $j) {
                $summary['total_jadwal']++;
                if ($j->kbm_status == 'masuk') {
                    $r->count_masuk++;
                    $summary['total_masuk']++;
                } elseif ($j->kbm_status == 'ada_tugas') {
                    $r->count_ada_tugas++;
                    $summary['total_ada_tugas']++;
                } elseif ($j->kbm_status == 'tanpa_tugas') {
                    $r->count_tanpa_tugas++;
                    $summary['total_tanpa_tugas']++;
                } else {
                    $r->count_belum++;
                    $summary['total_belum']++;
                }
            }
        }
        unset($r);

        return [
            'tanggal'   => $tanggal,
            'hari'      => $hari,
            'rombels'   => $rombels,
            'summary'   => $summary
        ];
    }

    /**
     * Rekapitulasi KBM per Guru untuk Evaluasi Kurikulum
     */
    public function get_rekap_guru($bulan = null, $tahun = null, $guru_id = null)
    {
        if (empty($bulan)) $bulan = date('m');
        if (empty($tahun)) $tahun = date('Y');

        $this->db->select("
            g.guru_id,
            g.guru_namalengkap,
            g.guru_nip,
            g.guru_mapel,
            g.foto as guru_foto,
            COUNT(mk.id) as total_laporan,
            SUM(CASE WHEN mk.status = 'masuk' THEN 1 ELSE 0 END) as jml_masuk,
            SUM(CASE WHEN mk.status = 'ada_tugas' THEN 1 ELSE 0 END) as jml_ada_tugas,
            SUM(CASE WHEN mk.status = 'tanpa_tugas' THEN 1 ELSE 0 END) as jml_tanpa_tugas
        ");
        $this->db->from('tbl_guru g');
        $this->db->join('tbl_monitoring_kbm mk', "mk.guru_id = g.guru_id AND MONTH(mk.tanggal) = '{$bulan}' AND YEAR(mk.tanggal) = '{$tahun}'", 'left');
        
        if (!empty($guru_id)) {
            $this->db->where('g.guru_id', $guru_id);
        }

        $this->db->group_by('g.guru_id');
        $this->db->order_by('jml_masuk', 'DESC');
        $this->db->order_by('g.guru_namalengkap', 'ASC');
        
        $results = $this->db->get()->result();

        foreach ($results as &$r) {
            $tot = (int)$r->total_laporan;
            $r->persen_masuk = $tot > 0 ? round(($r->jml_masuk / $tot) * 100, 1) : 0;
            $r->persen_tugas = $tot > 0 ? round(($r->jml_ada_tugas / $tot) * 100, 1) : 0;
            $r->persen_kosong = $tot > 0 ? round(($r->jml_tanpa_tugas / $tot) * 100, 1) : 0;
        }
        unset($r);

        return $results;
    }

    /**
     * Dapatkan daftar siswa di rombel tertentu untuk pilihan dropdown KM / Sekretaris
     */
    public function get_siswa_rombel($rombel_id)
    {
        $this->db->select('nim, nama, jenis_kelamin');
        $this->db->from('tbl_siswa');
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Update Ketua Murid & Sekretaris untuk 1 Rombel
     */
    public function update_pengurus_rombel($rombel_id, $km_nim, $sekretaris_nim)
    {
        $this->db->where('rombel_id', $rombel_id);
        return $this->db->update('tbl_rombel', [
            'km_nim'         => !empty($km_nim) ? $km_nim : NULL,
            'sekretaris_nim' => !empty($sekretaris_nim) ? $sekretaris_nim : NULL,
        ]);
    }
}
