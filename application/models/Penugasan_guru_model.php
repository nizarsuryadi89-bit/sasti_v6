<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model Penugasan Guru & SK Kepala Sekolah (Guru Wali, Tugas Tambahan Utama & TTLE)
 * Mengacu pada Permendikdasmen Nomor 11 Tahun 2025 & Template SK Resmi Sekolah.
 */
class Penugasan_guru_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->_ensure_tables();
    }

    private function _ensure_tables()
    {
        $this->load->dbforge();

        // 1. Header & Naskah SK Penugasan Guru
        if (!$this->db->table_exists('tbl_sk_penugasan')) {
            $this->dbforge->add_field([
                'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'nomor_sk'             => ['type' => 'VARCHAR', 'constraint' => 150],
                'tentang'              => ['type' => 'VARCHAR', 'constraint' => 255],
                'judul_lampiran'       => ['type' => 'VARCHAR', 'constraint' => 255],
                'semester'             => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'GANJIL'],
                'tahun_pelajaran'      => ['type' => 'VARCHAR', 'constraint' => 30],
                'tempat_tetap'         => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'Tasikmalaya'],
                'tanggal_tetap'        => ['type' => 'DATE'],
                'kepsek_nama'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => TRUE],
                'kepsek_nip'           => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => TRUE],
                'menimbang_json'       => ['type' => 'TEXT', 'null' => TRUE],
                'mengingat_json'       => ['type' => 'TEXT', 'null' => TRUE],
                'diktum_pertama'       => ['type' => 'TEXT', 'null' => TRUE],
                'diktum_kedua'         => ['type' => 'TEXT', 'null' => TRUE],
                'diktum_ketiga'        => ['type' => 'TEXT', 'null' => TRUE],
                'diktum_keempat'       => ['type' => 'TEXT', 'null' => TRUE],
                'diktum_kelima'        => ['type' => 'TEXT', 'null' => TRUE],
                'mode_nomor_lampiran'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'per_guru'],
                'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_by'           => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => TRUE],
                'created_at'           => ['type' => 'DATETIME', 'null' => TRUE],
                'updated_at'           => ['type' => 'DATETIME', 'null' => TRUE],
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('is_active');
            $this->dbforge->create_table('tbl_sk_penugasan', TRUE);
        }

        // 2. Lampiran Penugasan Guru Wali <-> Murid
        if (!$this->db->table_exists('tbl_sk_guru_wali')) {
            $this->dbforge->add_field([
                'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'sk_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE],
                'guru_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE],
                'siswa_nim'  => ['type' => 'VARCHAR', 'constraint' => 30],
                'rombel_id'  => ['type' => 'INT', 'constraint' => 11, 'null' => TRUE],
                'urutan'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'created_at' => ['type' => 'DATETIME', 'null' => TRUE],
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('sk_id');
            $this->dbforge->add_key('guru_id');
            $this->dbforge->add_key('siswa_nim');
            $this->dbforge->create_table('tbl_sk_guru_wali', TRUE);
        }

        // 3. Tugas Tambahan Utama, Program Sekolah & TTLE
        if (!$this->db->table_exists('tbl_sk_tugas_tambahan')) {
            $this->dbforge->add_field([
                'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'sk_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE],
                'guru_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE],
                'jenis_tugas'    => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'TTLE'],
                'program_nama'   => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => TRUE],
                'nama_tugas'     => ['type' => 'VARCHAR', 'constraint' => 150],
                'keterangan'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE],
                'ekuivalensi_jp' => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
                'urutan'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'created_at'     => ['type' => 'DATETIME', 'null' => TRUE],
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('sk_id');
            $this->dbforge->add_key('guru_id');
            $this->dbforge->create_table('tbl_sk_tugas_tambahan', TRUE);
        } elseif (!$this->db->field_exists('program_nama', 'tbl_sk_tugas_tambahan')) {
            $this->dbforge->add_column('tbl_sk_tugas_tambahan', [
                'program_nama' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => TRUE, 'after' => 'jenis_tugas']
            ]);
        }
    }

    public function ensure_menu_registered()
    {
        if (!$this->db->table_exists('tbl_menu') || !$this->db->table_exists('tbl_submenu')) {
            return;
        }

        $exists = $this->db->where('url', 'penugasan_guru')->get('tbl_submenu')->row();
        if ($exists) {
            return;
        }

        // Prioritaskan di bawah Kurikulum Center atau Layanan Sekolah
        $parent = $this->db->where('title', 'Kurikulum Center')->get('tbl_menu')->row();
        if (!$parent) {
            $parent = $this->db->where('url', '#')->where('is_active', 1)->like('title', 'Kurikulum')->get('tbl_menu')->row();
        }
        if (!$parent) {
            $parent = $this->db->where('title', 'Layanan Sekolah')->get('tbl_menu')->row();
        }
        if (!$parent) {
            $parent = $this->db->where('url', '#')->where('is_active', 1)->order_by('urutan', 'ASC')->get('tbl_menu')->row();
        }
        if (!$parent) {
            return;
        }

        $fields = $this->db->list_fields('tbl_submenu');
        $row = [
            'menu_id'          => (int) $parent->id,
            'kategori_submenu' => in_array('kategori_submenu', $fields, true) ? 'Kepegawaian & SK' : null,
            'title'            => 'Penugasan & SK Guru',
            'url'              => 'penugasan_guru',
            'akses_role'       => 'administrator,superadmin,admin,kurikulum,wakasek,operator,kepsek',
            'urutan'           => 9,
            'is_active'        => 1,
        ];
        if (in_array('akses_users', $fields, true)) {
            $row['akses_users'] = '';
        }
        $filtered = array_intersect_key($row, array_flip($fields));
        $this->db->insert('tbl_submenu', $filtered);
    }

    public function get_default_template($sekolah = null, $tahun_pelajaran = null, $semester = 'GANJIL')
    {
        if (!$tahun_pelajaran) {
            $ta = $this->db->where("LOWER(status) = 'aktif'", null, false)->get('tbl_tahunajaran')->row();
            if (!$ta) {
                $ta = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->row();
            }
            $tahun_pelajaran = ($ta && !empty($ta->tahun_ajaran)) ? $ta->tahun_ajaran : date('Y') . '/' . (date('Y') + 1);
        }

        $nama_sekolah = 'SMA Negeri 4 Tasikmalaya';
        $kota = 'Tasikmalaya';
        $kepsek = 'Dra. Hj. Wiwin Widaniawati, M.Pd.';
        $nip = '19691030 199303 2 004';
        if ($sekolah) {
            if (!empty($sekolah->sekolah) && stripos($sekolah->sekolah, 'Tasikmalaya') === false && !empty($sekolah->lokasi)) {
                $nama_sekolah = trim($sekolah->sekolah . ' ' . $sekolah->lokasi);
            } elseif (!empty($sekolah->sekolah)) {
                $nama_sekolah = $sekolah->sekolah;
            }
            $kota = !empty($sekolah->kota) ? $sekolah->kota : $kota;
            $kepsek = !empty($sekolah->kepsek) ? $sekolah->kepsek : $kepsek;
            $nip = !empty($sekolah->nip) ? $sekolah->nip : $nip;
        }

        return [
            'nomor_sk'        => '932/TU.01.02-KPG/SMAN4TSM',
            'tentang'         => 'PEMBAGIAN TUGAS MENGAJAR DAN TUGAS TAMBAHAN GURU',
            'judul_lampiran'  => 'PEMBAGIAN TUGAS GURU SEBAGAI GURU WALI',
            'semester'        => strtoupper($semester),
            'tahun_pelajaran' => $tahun_pelajaran,
            'tempat_tetap'    => $kota,
            'tanggal_tetap'   => date('Y-m-d'),
            'kepsek_nama'     => $kepsek,
            'kepsek_nip'      => $nip,
            'menimbang_json'  => json_encode([
                'Bahwa proses belajar mengajar merupakan inti proses penyelenggaraan pendidikan pada satuan pendidikan;',
                'Bahwa untuk menjamin kelancaran pelaksanaan proses belajar mengajar di Sekolah, perlu ditetapkan pembagian tugas mengajar/ bimbingan dan tugas tambahan lain bagi guru sesuai dengan kompetensi dan beban kerja yang ditetapkan;',
            ], JSON_UNESCAPED_UNICODE),
            'mengingat_json'  => json_encode([
                'Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;',
                'Undang-Undang Nomor 14 Tahun 2005 tentang Guru dan Dosen;',
                'Peraturan Pemerintah Nomor 19 Tahun 2017 tentang Guru;',
                'Peraturan Pemerintah Nomor 4 Tahun 2022 tentang Standar Nasional Pendidikan;',
                'Peraturan Menteri Pendayagunaan Aparatur Negara dan Reformasi Birokrasi Nomor 1 Tahun 2023 tentang Jabatan Fungsional;',
                'Peraturan Menteri Pendidikan, Dasar dan Menengah Nomor 13 Tahun 2025 tentang Kurikulum pada Pendidikan Anak Usia Dini, Jenjang Pendidikan Dasar, dan Jenjang Pendidikan Menengah;',
                'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 11 Tahun 2025 tentang Pemenuhan Beban Kerja Guru;',
                'Peraturan Menteri Pendidikan dan Kebudayaan Nomor 111 Tahun 2014 tentang Bimbingan dan Konseling pada Pendidikan Dasar dan Menengah.',
            ], JSON_UNESCAPED_UNICODE),
            'diktum_pertama'  => "Pembagian tugas mengajar guru dalam kegiatan proses belajar mengajar (KBM) pada {$nama_sekolah} Tahun Pelajaran {$tahun_pelajaran} sebagaimana tercantum dalam Lampiran Keputusan ini;",
            'diktum_kedua'    => 'Menugaskan guru untuk melaksanakan tugas tambahan selain tugas mengajar sebagaimana tercantum dalam Lampiran Keputusan ini. Tugas tambahan sebagaimana dimaksud mencakup tugas tambahan utama dan tugas tambahan Lain Ekuivalensi (TTLE) yang sesuai dengan ketentuan dalam Permendikdasmen Nomor 11 Tahun 2025;',
            'diktum_ketiga'   => 'Setiap guru wajib melaksanakan tugas-tugas sebagaimana dimaksud pada Diktum PERTAMA dan KEDUA dengan penuh tanggung jawab dan melaporkan pelaksanaannya kepada Kepala Sekolah secara berkala;',
            'diktum_keempat'  => 'Segala biaya yang timbul akibat pelaksanaan Keputusan ini, dibebankan pada anggaran yang sesuai;',
            'diktum_kelima'   => 'Keputusan ini berlaku sejak tanggal ditetapkan, dengan ketentuan apabila di kemudian hari terdapat kekeliruan dalam penetapannya akan diadakan perbaikan sebagaimana mestinya.',
            'mode_nomor_lampiran' => 'per_guru',
        ];
    }

    public function get_all_sk()
    {
        return $this->db->order_by('is_active', 'DESC')
            ->order_by('id', 'DESC')
            ->get('tbl_sk_penugasan')
            ->result();
    }

    public function get_sk($sk_id = null)
    {
        if ($sk_id) {
            $row = $this->db->get_where('tbl_sk_penugasan', ['id' => (int) $sk_id])->row();
            if ($row) {
                return $row;
            }
        }
        $row = $this->db->order_by('is_active', 'DESC')->order_by('id', 'DESC')->get('tbl_sk_penugasan')->row();
        return $row ?: null;
    }

    public function get_or_create_active_sk($sekolah = null, $created_by = 'system')
    {
        $row = $this->get_sk();
        if ($row) {
            return $row;
        }
        $tpl = $this->get_default_template($sekolah);
        $tpl['is_active'] = 1;
        $tpl['created_by'] = $created_by;
        $tpl['created_at'] = date('Y-m-d H:i:s');
        $tpl['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('tbl_sk_penugasan', $tpl);
        return $this->get_sk($this->db->insert_id());
    }

    public function create_sk($data)
    {
        $now = date('Y-m-d H:i:s');
        $data['created_at'] = $now;
        $data['updated_at'] = $now;
        if (!empty($data['is_active'])) {
            $this->db->update('tbl_sk_penugasan', ['is_active' => 0]);
        }
        $this->db->insert('tbl_sk_penugasan', $data);
        return (int) $this->db->insert_id();
    }

    public function update_sk($sk_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        if (!empty($data['is_active'])) {
            $this->db->where('id !=', (int) $sk_id)->update('tbl_sk_penugasan', ['is_active' => 0]);
        }
        return $this->db->where('id', (int) $sk_id)->update('tbl_sk_penugasan', $data);
    }

    public function set_active_sk($sk_id)
    {
        $this->db->trans_start();
        $this->db->update('tbl_sk_penugasan', ['is_active' => 0]);
        $this->db->where('id', (int) $sk_id)->update('tbl_sk_penugasan', ['is_active' => 1, 'updated_at' => date('Y-m-d H:i:s')]);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete_sk($sk_id)
    {
        $sk_id = (int) $sk_id;
        $this->db->trans_start();
        $this->db->where('sk_id', $sk_id)->delete('tbl_sk_guru_wali');
        $this->db->where('sk_id', $sk_id)->delete('tbl_sk_tugas_tambahan');
        $this->db->where('id', $sk_id)->delete('tbl_sk_penugasan');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function copy_sk_assignments($source_sk_id, $target_sk_id)
    {
        $source_sk_id = (int) $source_sk_id;
        $target_sk_id = (int) $target_sk_id;
        $now = date('Y-m-d H:i:s');

        $wali = $this->db->order_by('urutan', 'ASC')->order_by('id', 'ASC')
            ->get_where('tbl_sk_guru_wali', ['sk_id' => $source_sk_id])->result();
        if (!empty($wali)) {
            $batch = [];
            foreach ($wali as $w) {
                $batch[] = [
                    'sk_id'      => $target_sk_id,
                    'guru_id'    => (int) $w->guru_id,
                    'siswa_nim'  => $w->siswa_nim,
                    'rombel_id'  => $w->rombel_id,
                    'urutan'     => (int) $w->urutan,
                    'created_at' => $now,
                ];
            }
            $this->db->insert_batch('tbl_sk_guru_wali', $batch);
        }

        $tambahan = $this->db->order_by('urutan', 'ASC')->order_by('id', 'ASC')
            ->get_where('tbl_sk_tugas_tambahan', ['sk_id' => $source_sk_id])->result();
        if (!empty($tambahan)) {
            $batch2 = [];
            foreach ($tambahan as $t) {
                $batch2[] = [
                    'sk_id'          => $target_sk_id,
                    'guru_id'        => (int) $t->guru_id,
                    'jenis_tugas'    => $t->jenis_tugas,
                    'nama_tugas'     => $t->nama_tugas,
                    'keterangan'     => $t->keterangan,
                    'ekuivalensi_jp' => (int) $t->ekuivalensi_jp,
                    'urutan'         => (int) $t->urutan,
                    'created_at'     => $now,
                ];
            }
            $this->db->insert_batch('tbl_sk_tugas_tambahan', $batch2);
        }
    }

    public function get_active_rombels()
    {
        $this->db->select('r.rombel_id, r.rombel_nama, r.no_urut, r.walikelas_id, ta.tahun_ajaran as tahun_ajaran, g.guru_namalengkap as walikelas_nama');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
        $this->db->where("LOWER(COALESCE(ta.status, '')) = 'aktif'", null, false);
        $this->db->order_by('r.no_urut', 'ASC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $rows = $this->db->get()->result();

        if (empty($rows)) {
            $this->db->select('r.rombel_id, r.rombel_nama, r.no_urut, r.walikelas_id, "" as tahun_ajaran, g.guru_namalengkap as walikelas_nama');
            $this->db->from('tbl_rombel r');
            $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
            $this->db->order_by('r.no_urut', 'ASC');
            $this->db->order_by('r.rombel_nama', 'ASC');
            $rows = $this->db->get()->result();
        }
        return $rows;
    }

    public function get_active_gurus()
    {
        return $this->db->where('status', 1)
            ->order_by('guru_namalengkap', 'ASC')
            ->get('tbl_guru')
            ->result();
    }

    /**
     * Daftar seluruh siswa aktif dengan status penugasan Guru Wali pada SK tertentu
     */
    public function get_siswa_with_assignment($sk_id, $filters = [])
    {
        $sk_id = (int) $sk_id;
        $this->db->select('s.nisn, s.nim, s.nama, s.jenis_kelamin, s.rombel_id, r.rombel_nama, r.no_urut, gw.id as assign_id, gw.guru_id, g.guru_namalengkap as guru_wali_nama, g.guru_nip as guru_wali_nip');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->join('tbl_sk_guru_wali gw', "gw.siswa_nim = s.nim AND gw.sk_id = {$sk_id}", 'left', false);
        $this->db->join('tbl_guru g', 'gw.guru_id = g.guru_id', 'left');
        $this->db->where('s.status', '1');
        $this->db->where("(LOWER(COALESCE(ta.status, '')) = 'aktif' OR ta.tahun_id IS NULL)", null, false);

        if (!empty($filters['rombel_id'])) {
            $this->db->where('s.rombel_id', (int) $filters['rombel_id']);
        }
        if (!empty($filters['tingkat'])) {
            $tingkat = $this->db->escape_str($filters['tingkat']);
            $this->db->where("(r.rombel_nama LIKE '{$tingkat}-%' OR r.rombel_nama LIKE '{$tingkat} %')", null, false);
        }
        if (!empty($filters['guru_id'])) {
            if ($filters['guru_id'] === 'unassigned') {
                $this->db->where('gw.guru_id IS NULL', null, false);
            } else {
                $this->db->where('gw.guru_id', (int) $filters['guru_id']);
            }
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start()
                ->like('s.nama', $q)
                ->or_like('s.nisn', $q)
                ->or_like('s.nim', $q)
                ->or_like('r.rombel_nama', $q)
                ->or_like('g.guru_namalengkap', $q)
                ->group_end();
        }

        $this->db->order_by('r.no_urut', 'ASC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Daftar penugasan Guru Wali terurut per kelompok Guru Wali untuk Lampiran SK Resmi
     */
    public function get_lampiran_guru_wali($sk_id)
    {
        $sk_id = (int) $sk_id;
        $sql = "SELECT gw.id, gw.guru_id, gw.siswa_nim, gw.urutan,
                       s.nisn, s.nim, s.nama AS nama_murid, s.jenis_kelamin,
                       r.rombel_nama, r.no_urut,
                       g.guru_namalengkap AS guru_wali, g.guru_nip
                FROM tbl_sk_guru_wali gw
                INNER JOIN tbl_siswa s ON gw.siswa_nim = s.nim
                LEFT JOIN tbl_rombel r ON s.rombel_id = r.rombel_id
                INNER JOIN tbl_guru g ON gw.guru_id = g.guru_id
                INNER JOIN (
                    SELECT guru_id, MIN(urutan) AS first_urutan
                    FROM tbl_sk_guru_wali
                    WHERE sk_id = ?
                    GROUP BY guru_id
                ) grp ON grp.guru_id = gw.guru_id
                WHERE gw.sk_id = ?
                ORDER BY grp.first_urutan ASC, g.guru_namalengkap ASC, r.no_urut ASC, gw.urutan ASC, s.nama ASC";
        return $this->db->query($sql, [$sk_id, $sk_id])->result();
    }

    /**
     * Rekap beban siswa bimbingan per Guru Wali
     */
    public function get_guru_wali_summary($sk_id)
    {
        $sk_id = (int) $sk_id;
        $sql = "SELECT g.guru_id, g.guru_namalengkap, g.guru_nip, g.guru_mapel,
                       COUNT(gw.id) AS total_siswa,
                       SUM(CASE WHEN LOWER(COALESCE(s.jenis_kelamin,'')) = 'l' THEN 1 ELSE 0 END) AS total_l,
                       SUM(CASE WHEN LOWER(COALESCE(s.jenis_kelamin,'')) = 'p' THEN 1 ELSE 0 END) AS total_p,
                       GROUP_CONCAT(DISTINCT r.rombel_nama ORDER BY r.no_urut ASC SEPARATOR ', ') AS kelas_binaan
                FROM tbl_sk_guru_wali gw
                INNER JOIN tbl_guru g ON gw.guru_id = g.guru_id
                INNER JOIN tbl_siswa s ON gw.siswa_nim = s.nim
                LEFT JOIN tbl_rombel r ON s.rombel_id = r.rombel_id
                WHERE gw.sk_id = ?
                GROUP BY g.guru_id, g.guru_namalengkap, g.guru_nip, g.guru_mapel
                ORDER BY MIN(r.no_urut) ASC, MIN(gw.urutan) ASC, g.guru_namalengkap ASC";
        return $this->db->query($sql, [$sk_id])->result();
    }

    public function get_siswa_stats($sk_id)
    {
        $sk_id = (int) $sk_id;
        $total_aktif = (int) $this->db->from('tbl_siswa s')
            ->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner')
            ->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left')
            ->where('s.status', '1')
            ->where("(LOWER(COALESCE(ta.status, '')) = 'aktif' OR ta.tahun_id IS NULL)", null, false)
            ->count_all_results();

        $assigned = (int) $this->db->where('sk_id', $sk_id)->count_all_results('tbl_sk_guru_wali');
        $guru_count = (int) $this->db->select('COUNT(DISTINCT guru_id) as cnt')->where('sk_id', $sk_id)->get('tbl_sk_guru_wali')->row()->cnt;
        $tambahan_count = (int) $this->db->where('sk_id', $sk_id)->count_all_results('tbl_sk_tugas_tambahan');

        return [
            'total_siswa_aktif' => $total_aktif,
            'total_terbagi'     => $assigned,
            'belum_terbagi'     => max(0, $total_aktif - $assigned),
            'total_guru_wali'   => $guru_count,
            'total_tugas_lain'  => $tambahan_count,
        ];
    }

    public function assign_guru_wali_batch($sk_id, $guru_id, $siswa_nims)
    {
        $sk_id = (int) $sk_id;
        $guru_id = (int) $guru_id;
        if ($sk_id <= 0 || $guru_id <= 0 || empty($siswa_nims)) {
            return 0;
        }

        $clean_nims = array_values(array_unique(array_filter(array_map('trim', $siswa_nims), 'strlen')));
        if (empty($clean_nims)) {
            return 0;
        }

        $siswa_rows = $this->db->select('nim, rombel_id')
            ->where_in('nim', $clean_nims)
            ->get('tbl_siswa')
            ->result();
        $rombel_map = [];
        foreach ($siswa_rows as $sr) {
            $rombel_map[$sr->nim] = $sr->rombel_id;
        }

        $max_row = $this->db->select_max('urutan')->where('sk_id', $sk_id)->get('tbl_sk_guru_wali')->row();
        $next_urutan = $max_row ? ((int) $max_row->urutan + 1) : 1;
        $now = date('Y-m-d H:i:s');

        $this->db->trans_start();
        $this->db->where('sk_id', $sk_id)->where_in('siswa_nim', $clean_nims)->delete('tbl_sk_guru_wali');

        $batch = [];
        foreach ($clean_nims as $nim) {
            $batch[] = [
                'sk_id'      => $sk_id,
                'guru_id'    => $guru_id,
                'siswa_nim'  => $nim,
                'rombel_id'  => $rombel_map[$nim] ?? null,
                'urutan'     => $next_urutan++,
                'created_at' => $now,
            ];
        }
        $this->db->insert_batch('tbl_sk_guru_wali', $batch);
        $this->db->trans_complete();

        return $this->db->trans_status() ? count($batch) : 0;
    }

    public function auto_distribute_guru_wali($sk_id, $guru_ids, $rombel_ids = [], $sort_mode = 'urut_kelas', $overwrite = false)
    {
        $sk_id = (int) $sk_id;
        $guru_ids = array_values(array_unique(array_filter(array_map('intval', $guru_ids), function ($id) {
            return $id > 0;
        })));
        if ($sk_id <= 0 || empty($guru_ids)) {
            return ['assigned' => 0, 'error' => 'Pilih minimal 1 guru sebagai Guru Wali.'];
        }

        // Ambil siswa sesuai cakupan rombel
        $this->db->select('s.nim, s.rombel_id');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('s.status', '1');
        $this->db->where("(LOWER(COALESCE(ta.status, '')) = 'aktif' OR ta.tahun_id IS NULL)", null, false);

        if (!empty($rombel_ids)) {
            $clean_rombels = array_values(array_filter(array_map('intval', $rombel_ids), function ($id) {
                return $id > 0;
            }));
            if (!empty($clean_rombels)) {
                $this->db->where_in('s.rombel_id', $clean_rombels);
            }
        }

        if (!$overwrite) {
            $this->db->where("s.nim NOT IN (SELECT siswa_nim FROM tbl_sk_guru_wali WHERE sk_id = {$sk_id})", null, false);
        }

        if ($sort_mode === 'urut_nis') {
            $this->db->order_by('s.nim', 'ASC');
            $this->db->order_by('s.nama', 'ASC');
        } else {
            $this->db->order_by('r.no_urut', 'ASC');
            $this->db->order_by('r.rombel_nama', 'ASC');
            $this->db->order_by('s.nama', 'ASC');
        }

        $students = $this->db->get()->result();
        if (empty($students)) {
            return ['assigned' => 0, 'error' => 'Tidak ada siswa yang memenuhi kriteria distribusi.'];
        }

        $total_students = count($students);
        $total_gurus = count($guru_ids);
        $base_quota = intdiv($total_students, $total_gurus);
        $remainder = $total_students % $total_gurus;

        $this->db->trans_start();
        if ($overwrite) {
            $nims = array_map(function ($st) { return $st->nim; }, $students);
            foreach (array_chunk($nims, 300) as $chunk) {
                $this->db->where('sk_id', $sk_id)->where_in('siswa_nim', $chunk)->delete('tbl_sk_guru_wali');
            }
        }

        $max_row = $this->db->select_max('urutan')->where('sk_id', $sk_id)->get('tbl_sk_guru_wali')->row();
        $urutan = $max_row ? ((int) $max_row->urutan + 1) : 1;
        $now = date('Y-m-d H:i:s');

        $batch = [];
        $cursor = 0;
        foreach ($guru_ids as $idx => $gid) {
            $quota = $base_quota + ($idx < $remainder ? 1 : 0);
            for ($k = 0; $k < $quota && $cursor < $total_students; $k++) {
                $st = $students[$cursor++];
                $batch[] = [
                    'sk_id'      => $sk_id,
                    'guru_id'    => $gid,
                    'siswa_nim'  => $st->nim,
                    'rombel_id'  => $st->rombel_id,
                    'urutan'     => $urutan++,
                    'created_at' => $now,
                ];
            }
        }

        foreach (array_chunk($batch, 300) as $chunk) {
            $this->db->insert_batch('tbl_sk_guru_wali', $chunk);
        }

        $this->db->trans_complete();
        return $this->db->trans_status()
            ? ['assigned' => count($batch), 'error' => null]
            : ['assigned' => 0, 'error' => 'Gagal menyimpan distribusi ke database.'];
    }

    public function unassign_by_nims($sk_id, $nims)
    {
        $clean = array_values(array_filter(array_map('trim', (array) $nims), 'strlen'));
        if (empty($clean)) {
            return 0;
        }
        $this->db->where('sk_id', (int) $sk_id)->where_in('siswa_nim', $clean)->delete('tbl_sk_guru_wali');
        return $this->db->affected_rows();
    }

    public function clear_guru_wali_by_guru($sk_id, $guru_id)
    {
        $this->db->where('sk_id', (int) $sk_id)->where('guru_id', (int) $guru_id)->delete('tbl_sk_guru_wali');
        return $this->db->affected_rows();
    }

    public function clear_all_guru_wali($sk_id)
    {
        $this->db->where('sk_id', (int) $sk_id)->delete('tbl_sk_guru_wali');
        return $this->db->affected_rows();
    }

    // Tugas Tambahan, Program Sekolah, KBM & TTLE
    public function get_tugas_tambahan($sk_id, $filters = [])
    {
        $this->db->select('tt.*, g.guru_namalengkap, g.guru_nip, g.guru_mapel');
        $this->db->from('tbl_sk_tugas_tambahan tt');
        $this->db->join('tbl_guru g', 'tt.guru_id = g.guru_id', 'inner');
        $this->db->where('tt.sk_id', (int) $sk_id);

        if (!empty($filters['jenis_tugas'])) {
            $this->db->where('tt.jenis_tugas', $filters['jenis_tugas']);
        }
        if (!empty($filters['program_nama'])) {
            $this->db->where('tt.program_nama', $filters['program_nama']);
        }
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $this->db->group_start()
                ->like('g.guru_namalengkap', $q)
                ->or_like('tt.nama_tugas', $q)
                ->or_like('tt.program_nama', $q)
                ->or_like('tt.keterangan', $q)
                ->group_end();
        }

        return $this->db->order_by('tt.jenis_tugas', 'ASC')
            ->order_by('tt.program_nama', 'ASC')
            ->order_by('tt.urutan', 'ASC')
            ->order_by('g.guru_namalengkap', 'ASC')
            ->get()
            ->result();
    }

    public function get_distinct_programs($sk_id)
    {
        $rows = $this->db->select('DISTINCT(program_nama) as program_nama', false)
            ->where('sk_id', (int) $sk_id)
            ->where("program_nama IS NOT NULL AND TRIM(program_nama) != ''", null, false)
            ->order_by('program_nama', 'ASC')
            ->get('tbl_sk_tugas_tambahan')
            ->result();
        return array_map(function ($r) { return $r->program_nama; }, $rows);
    }

    public function insert_tugas_tambahan($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('tbl_sk_tugas_tambahan', $data);
    }

    public function insert_tugas_tambahan_batch($sk_id, $guru_ids, $jenis_tugas, $program_nama, $nama_tugas, $keterangan, $jp = 0)
    {
        $sk_id = (int) $sk_id;
        $guru_ids = array_values(array_unique(array_filter(array_map('intval', (array) $guru_ids), function ($id) { return $id > 0; })));
        if ($sk_id <= 0 || empty($guru_ids) || $nama_tugas === '') {
            return 0;
        }
        $now = date('Y-m-d H:i:s');
        $inserted = 0;
        foreach ($guru_ids as $idx => $gid) {
            $exists = $this->db->get_where('tbl_sk_tugas_tambahan', [
                'sk_id'        => $sk_id,
                'guru_id'      => $gid,
                'jenis_tugas'  => $jenis_tugas,
                'program_nama' => $program_nama,
                'nama_tugas'   => $nama_tugas,
            ])->row();
            if ($exists) {
                continue;
            }
            $this->db->insert('tbl_sk_tugas_tambahan', [
                'sk_id'          => $sk_id,
                'guru_id'        => $gid,
                'jenis_tugas'    => $jenis_tugas,
                'program_nama'   => $program_nama,
                'nama_tugas'     => $nama_tugas,
                'keterangan'     => $keterangan,
                'ekuivalensi_jp' => max(0, (int) $jp),
                'urutan'         => $idx + 1,
                'created_at'     => $now,
            ]);
            $inserted++;
        }
        return $inserted;
    }

    public function delete_tugas_tambahan($id, $sk_id)
    {
        return $this->db->where('id', (int) $id)->where('sk_id', (int) $sk_id)->delete('tbl_sk_tugas_tambahan');
    }

    public function clear_tugas_tambahan($sk_id, $jenis_tugas = null)
    {
        $this->db->where('sk_id', (int) $sk_id);
        if (!empty($jenis_tugas)) {
            $this->db->where('jenis_tugas', $jenis_tugas);
        }
        $this->db->delete('tbl_sk_tugas_tambahan');
        return $this->db->affected_rows();
    }

    private function _insert_unique_tugas($sk_id, $guru_id, $jenis_tugas, $program_nama, $nama_tugas, $keterangan, $jp, $urutan = 0)
    {
        $exists = $this->db->get_where('tbl_sk_tugas_tambahan', [
            'sk_id'       => (int) $sk_id,
            'guru_id'     => (int) $guru_id,
            'jenis_tugas' => $jenis_tugas,
            'nama_tugas'  => $nama_tugas,
        ])->row();
        if ($exists) {
            return false;
        }
        return $this->db->insert('tbl_sk_tugas_tambahan', [
            'sk_id'          => (int) $sk_id,
            'guru_id'        => (int) $guru_id,
            'jenis_tugas'    => $jenis_tugas,
            'program_nama'   => $program_nama,
            'nama_tugas'     => $nama_tugas,
            'keterangan'     => $keterangan,
            'ekuivalensi_jp' => max(0, (int) $jp),
            'urutan'         => (int) $urutan,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function sync_walikelas_to_tugas_tambahan($sk_id)
    {
        $sk_id = (int) $sk_id;
        $rombels = $this->get_active_rombels();
        $inserted = 0;

        foreach ($rombels as $idx => $r) {
            if (!empty($r->walikelas_id)) {
                if ($this->_insert_unique_tugas(
                    $sk_id,
                    (int) $r->walikelas_id,
                    'Utama',
                    'Wali Kelas',
                    'Wali Kelas ' . $r->rombel_nama,
                    'Pembina & Pengelola Rombel ' . $r->rombel_nama,
                    2,
                    $idx + 1
                )) {
                    $inserted++;
                }
            }
        }

        // Tarik Guru BP/BK per rombel jika kolom gurubp_id ada
        if ($this->db->field_exists('gurubp_id', 'tbl_rombel')) {
            $sql = "SELECT r.gurubp_id, GROUP_CONCAT(DISTINCT r.rombel_nama ORDER BY r.no_urut ASC SEPARATOR ', ') AS kelas_binaan
                    FROM tbl_rombel r
                    LEFT JOIN tbl_tahunajaran ta ON r.tahun_id = ta.tahun_id
                    WHERE r.gurubp_id IS NOT NULL AND r.gurubp_id > 0
                      AND (LOWER(COALESCE(ta.status, '')) = 'aktif' OR ta.tahun_id IS NULL)
                    GROUP BY r.gurubp_id";
            foreach ($this->db->query($sql)->result() as $bk) {
                if ($this->_insert_unique_tugas(
                    $sk_id,
                    (int) $bk->gurubp_id,
                    'Utama',
                    'Bimbingan Konseling',
                    'Guru Bimbingan & Konseling (BP/BK)',
                    'Kelas binaan: ' . $bk->kelas_binaan,
                    24,
                    0
                )) {
                    $inserted++;
                }
            }
        }
        return $inserted;
    }

    public function sync_jadwal_mengajar($sk_id)
    {
        $sk_id = (int) $sk_id;
        if (!$this->db->table_exists('tbl_jadwal') || !$this->db->table_exists('tbl_mapel')) {
            return 0;
        }
        $sql = "SELECT j.guru_id, m.nama_mapel,
                       GROUP_CONCAT(DISTINCT r.rombel_nama ORDER BY r.no_urut ASC SEPARATOR ', ') AS daftar_kelas,
                       COUNT(DISTINCT j.rombel_id) AS jml_kelas
                FROM tbl_jadwal j
                INNER JOIN tbl_mapel m ON j.mapel_id = m.id
                INNER JOIN tbl_rombel r ON j.rombel_id = r.rombel_id
                LEFT JOIN tbl_tahunajaran ta ON r.tahun_id = ta.tahun_id
                WHERE j.guru_id IS NOT NULL AND j.guru_id > 0
                  AND (LOWER(COALESCE(ta.status, '')) = 'aktif' OR ta.tahun_id IS NULL)
                GROUP BY j.guru_id, m.id, m.nama_mapel
                ORDER BY j.guru_id ASC, m.nama_mapel ASC";
        $rows = $this->db->query($sql)->result();
        $inserted = 0;
        foreach ($rows as $idx => $row) {
            if ($this->_insert_unique_tugas(
                $sk_id,
                (int) $row->guru_id,
                'Mengajar',
                'Tugas Mengajar (KBM)',
                'Guru Mata Pelajaran ' . $row->nama_mapel,
                'Kelas: ' . $row->daftar_kelas . ' (' . (int) $row->jml_kelas . ' rombel)',
                0,
                $idx + 1
            )) {
                $inserted++;
            }
        }
        return $inserted;
    }

    public function sync_kokurikuler($sk_id)
    {
        $sk_id = (int) $sk_id;
        if (!$this->db->table_exists('tbl_kokurikuler_tugas')) {
            return 0;
        }
        $sql = "SELECT t.guru_id, t.peran,
                       GROUP_CONCAT(DISTINCT r.rombel_nama ORDER BY r.no_urut ASC SEPARATOR ', ') AS daftar_kelas
                FROM tbl_kokurikuler_tugas t
                INNER JOIN tbl_rombel r ON t.rombel_id = r.rombel_id
                LEFT JOIN tbl_tahunajaran ta ON r.tahun_id = ta.tahun_id
                WHERE (LOWER(COALESCE(ta.status, '')) = 'aktif' OR ta.tahun_id IS NULL)
                GROUP BY t.guru_id, t.peran";
        $rows = $this->db->query($sql)->result();
        $inserted = 0;
        foreach ($rows as $idx => $row) {
            $peran = ucfirst(trim((string) ($row->peran ?: 'Fasilitator')));
            if ($this->_insert_unique_tugas(
                $sk_id,
                (int) $row->guru_id,
                'Program Sekolah',
                'Kokurikuler / P5',
                $peran . ' Kokurikuler',
                'Kelas: ' . $row->daftar_kelas,
                2,
                $idx + 1
            )) {
                $inserted++;
            }
        }
        return $inserted;
    }

    public function sync_role_akses($sk_id)
    {
        $sk_id = (int) $sk_id;
        if (!$this->db->table_exists('tbl_role_akses')) {
            return 0;
        }
        $role_labels = [
            'wakasek'           => ['Utama', 'Pimpinan Sekolah', 'Wakil Kepala Sekolah', 12],
            'kurikulum'         => ['Utama', 'Manajemen Kurikulum', 'Tim Pengembang Kurikulum', 6],
            'piket'             => ['TTLE', 'Ketertiban & Piket', 'Guru Piket Harian', 2],
            'perpustakaan'      => ['Utama', 'Perpustakaan Sekolah', 'Kepala / Pengelola Perpustakaan', 12],
            'pembina'           => ['Program Sekolah', 'Kesiswaan & Pembinaan', 'Pembina Kegiatan Siswa', 2],
            'pelatih'           => ['Program Sekolah', 'Ekstrakurikuler', 'Pelatih Ekstrakurikuler', 2],
            'wakasek_kesiswaan' => ['Utama', 'Kesiswaan', 'Wakil Kepala Sekolah Bidang Kesiswaan', 12],
        ];

        $sql = "SELECT g.guru_id, ra.role
                FROM tbl_role_akses ra
                INNER JOIN tbl_guru g ON ra.username = g.guru_nip
                WHERE g.status = 1";
        $rows = $this->db->query($sql)->result();
        $inserted = 0;
        foreach ($rows as $idx => $row) {
            $key = strtolower(trim((string) $row->role));
            if (!isset($role_labels[$key])) {
                continue;
            }
            list($jenis, $program, $nama, $jp) = $role_labels[$key];
            if ($this->_insert_unique_tugas($sk_id, (int) $row->guru_id, $jenis, $program, $nama, 'Berdasarkan penetapan role sistem', $jp, $idx + 1)) {
                $inserted++;
            }
        }
        return $inserted;
    }

    public function sync_rekap_guru_wali($sk_id)
    {
        $sk_id = (int) $sk_id;
        $summary = $this->get_guru_wali_summary($sk_id);
        $inserted = 0;
        foreach ($summary as $idx => $sg) {
            if ($this->_insert_unique_tugas(
                $sk_id,
                (int) $sg->guru_id,
                'TTLE',
                'Guru Wali',
                'Guru Wali (Permendikdasmen No. 11/2025)',
                'Membimbing ' . (int) $sg->total_siswa . ' murid (' . $sg->kelas_binaan . ')',
                2,
                $idx + 1
            )) {
                $inserted++;
            }
        }
        return $inserted;
    }
}
