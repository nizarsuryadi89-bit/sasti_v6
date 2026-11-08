<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Persuratan_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensure_tables_exist();
    }

    /**
     * Memastikan tabel-tabel persuratan otomatis dibuat jika belum ada di database
     */
    public function ensure_tables_exist()
    {
        $this->load->dbforge();

        // 1. TABEL PENGATURAN FORMAT & COUNTER PENOMORAN SURAT
        if (!$this->db->table_exists('tbl_surat_setting')) {
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'jenis_surat' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'unique' => TRUE
                ],
                'nama_jenis' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100
                ],
                'kode_klasifikasi' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'default' => '800'
                ],
                'format_nomor' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'default' => '{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}'
                ],
                'panjang_digit' => [
                    'type' => 'INT',
                    'constraint' => 4,
                    'default' => 3
                ],
                'last_number' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'default' => 0
                ],
                'tahun_counter' => [
                    'type' => 'INT',
                    'constraint' => 4,
                    'default' => 2026
                ],
                'reset_tahunan' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 1
                ],
                'keterangan_default' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ];

            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tbl_surat_setting', TRUE);

            // Inisialisasi setting default sesuai format Pemprov Jabar / Cadisdik Wilayah XII
            $default_settings = [
                [
                    'jenis_surat' => 'tugas_guru',
                    'nama_jenis' => 'Surat Perintah Tugas Guru / GTK',
                    'kode_klasifikasi' => '800',
                    'format_nomor' => '{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}',
                    'panjang_digit' => 3,
                    'last_number' => 0,
                    'tahun_counter' => (int)date('Y'),
                    'reset_tahunan' => 1,
                    'keterangan_default' => 'Surat tugas kedinasan, diklat, pelatihan, pengawas ujian, dan kegiatan dinas guru.',
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'jenis_surat' => 'dispen_siswa',
                    'nama_jenis' => 'Surat Dispensasi Siswa',
                    'kode_klasifikasi' => '421.3',
                    'format_nomor' => '{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}',
                    'panjang_digit' => 3,
                    'last_number' => 0,
                    'tahun_counter' => (int)date('Y'),
                    'reset_tahunan' => 1,
                    'keterangan_default' => 'Dispensasi mengikuti lomba OSN/O2SN/FLS2N, turnamen olahraga, kegiatan OSIS, dan event resmi.',
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'jenis_surat' => 'keterangan_siswa',
                    'nama_jenis' => 'Surat Keterangan Siswa (Aktif / Kelakuan Baik)',
                    'kode_klasifikasi' => '421.7',
                    'format_nomor' => '{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}',
                    'panjang_digit' => 3,
                    'last_number' => 0,
                    'tahun_counter' => (int)date('Y'),
                    'reset_tahunan' => 1,
                    'keterangan_default' => 'Surat keterangan siswa aktif bersekolah, keterangan berkelakuan baik, atau rekomendasi beasiswa.',
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'jenis_surat' => 'keterangan_guru',
                    'nama_jenis' => 'Surat Keterangan Aktif Bertugas & Berkelakuan Baik (Guru/GTK)',
                    'kode_klasifikasi' => 'KPG.11.01',
                    'format_nomor' => '{NOMOR}/{KODE}/SMAN4TSM',
                    'panjang_digit' => 4,
                    'last_number' => 1259,
                    'tahun_counter' => (int)date('Y'),
                    'reset_tahunan' => 1,
                    'keterangan_default' => 'Surat keterangan aktif bertugas dan berkelakuan baik untuk guru / GTK.',
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'jenis_surat' => 'umum',
                    'nama_jenis' => 'Surat Dinas Umum / Lainnya',
                    'kode_klasifikasi' => '421',
                    'format_nomor' => '{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}',
                    'panjang_digit' => 3,
                    'last_number' => 0,
                    'tahun_counter' => (int)date('Y'),
                    'reset_tahunan' => 1,
                    'keterangan_default' => 'Surat kedinasan resmi sekolah untuk perihal umum.',
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            ];

            $this->db->insert_batch('tbl_surat_setting', $default_settings);
        }

        // 2. TABEL ARSIP SURAT KELUAR RESMI
        if (!$this->db->table_exists('tbl_surat_keluar')) {
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'jenis_surat' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'default' => 'tugas_guru'
                ],
                'nomor_surat' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150
                ],
                'no_agenda' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'default' => 1
                ],
                'tanggal_surat' => [
                    'type' => 'DATE'
                ],
                'perihal' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255
                ],
                'tujuan_surat' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                ],
                'dasar_hukum' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'kegiatan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                ],
                'waktu_pelaksanaan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                ],
                'tempat_pelaksanaan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                ],
                'isi_surat' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'penutup_surat' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'penandatangan_nama' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                    'null' => TRUE
                ],
                'penandatangan_nip' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE
                ],
                'penandatangan_pangkat' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE
                ],
                'penandatangan_jabatan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE
                ],
                'tembusan' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'status' => [
                    'type' => 'ENUM("draft","published","arsip")',
                    'default' => 'published'
                ],
                'created_by' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ];

            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('nomor_surat');
            $this->dbforge->add_key('jenis_surat');
            $this->dbforge->create_table('tbl_surat_keluar', TRUE);
        } else {
            // Pastikan kolom baru tetap ada jika tabel sudah ada dari versi sebelumnya
            $existing_fields = $this->db->list_fields('tbl_surat_keluar');
            $cols_to_check = [
                'tujuan_surat' => 'VARCHAR(255) NULL',
                'kegiatan' => 'VARCHAR(255) NULL',
                'waktu_pelaksanaan' => 'VARCHAR(255) NULL',
                'tempat_pelaksanaan' => 'VARCHAR(255) NULL',
                'isi_surat' => 'TEXT NULL',
                'penutup_surat' => 'TEXT NULL'
            ];
            foreach ($cols_to_check as $col => $type) {
                if (!in_array($col, $existing_fields)) {
                    $this->db->query("ALTER TABLE tbl_surat_keluar ADD $col $type");
                }
            }
        }

        // 3. TABEL PENERIMA TUGAS / SISWA DISPENSASI (MULTI RECIPIENTS)
        if (!$this->db->table_exists('tbl_surat_penerima')) {
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'surat_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE
                ],
                'tipe_penerima' => [
                    'type' => 'ENUM("guru","siswa","lainnya")',
                    'default' => 'guru'
                ],
                'identitas_id' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE
                ],
                'nama' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150
                ],
                'pangkat_gol' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE
                ],
                'jabatan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE
                ],
                'peran_tugas' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                    'null' => TRUE
                ],
                'detail_json' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'urutan' => [
                    'type' => 'INT',
                    'constraint' => 4,
                    'default' => 1
                ]
            ];

            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('surat_id');
            $this->dbforge->create_table('tbl_surat_penerima', TRUE);
        }

        // 4. DAFTARKAN SUBMENU DI SISTEM SASTI JIKA BELUM ADA
        if ($this->db->table_exists('tbl_submenu')) {
            $cek_sub = $this->db->get_where('tbl_submenu', ['url' => 'persuratan'])->row();
            if (!$cek_sub) {
                $this->db->insert('tbl_submenu', [
                    'menu_id' => 9,
                    'kategori_submenu' => 'Administrasi Persuratan',
                    'title' => 'Persuratan Kedinasan',
                    'url' => 'persuratan',
                    'akses_role' => 'administrator,operator,admin,superadmin,guru,kepsek',
                    'is_active' => 1,
                    'urutan' => 1
                ]);
            }
        }
    }

    /**
     * Konversi angka bulan (1-12) ke angka romawi
     */
    public function bulan_ke_romawi($bulan)
    {
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $b = (int)$bulan;
        return isset($romawi[$b]) ? $romawi[$b] : 'I';
    }

    /**
     * Generate Nomor Surat Resmi Berurutan Berdasarkan Template Format
     * @param string $jenis_surat (e.g. 'tugas_guru', 'dispen_siswa', 'keterangan_siswa')
     * @param string $tanggal_surat (Format 'Y-m-d')
     * @param bool $increment_counter (Jika true, akan menaikkan counter nomor di database)
     * @return array [nomor_surat, no_agenda, setting]
     */
    public function generate_nomor_surat($jenis_surat, $tanggal_surat = null, $increment_counter = false)
    {
        if (empty($tanggal_surat)) {
            $tanggal_surat = date('Y-m-d');
        }

        $tahun_surat = (int)date('Y', strtotime($tanggal_surat));
        $bulan_surat = (int)date('m', strtotime($tanggal_surat));
        $bulan_romawi = $this->bulan_ke_romawi($bulan_surat);
        $bulan_2digit = sprintf('%02d', $bulan_surat);

        // Ambil pengaturan jenis surat
        $setting = $this->get_setting_by_jenis($jenis_surat);
        if (!$setting) {
            $setting = (object)[
                'jenis_surat' => $jenis_surat,
                'kode_klasifikasi' => '800',
                'format_nomor' => '{KODE}/{NOMOR}/SMAN.4-Cadisdik.XII/{BULAN_ROMAWI}/{TAHUN}',
                'panjang_digit' => 3,
                'last_number' => 0,
                'tahun_counter' => $tahun_surat,
                'reset_tahunan' => 1
            ];
        }

        // Cek reset tahunan jika tahun surat berbeda dengan tahun counter
        $last_number = (int)$setting->last_number;
        if (!empty($setting->reset_tahunan) && (int)$setting->tahun_counter !== $tahun_surat) {
            $last_number = 0;
        }

        $next_agenda = $last_number + 1;
        $nomor_padded = str_pad($next_agenda, (int)$setting->panjang_digit, '0', STR_PAD_LEFT);

        // Replace tag format
        $nomor_terformat = str_replace(
            ['{KODE}', '{NOMOR}', '{BULAN_ROMAWI}', '{BULAN}', '{TAHUN}'],
            [$setting->kode_klasifikasi, $nomor_padded, $bulan_romawi, $bulan_2digit, $tahun_surat],
            $setting->format_nomor
        );

        if ($increment_counter && isset($setting->id)) {
            $this->db->where('id', $setting->id);
            $this->db->update('tbl_surat_setting', [
                'last_number' => $next_agenda,
                'tahun_counter' => $tahun_surat,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        return [
            'nomor_surat' => $nomor_terformat,
            'no_agenda' => $next_agenda,
            'setting' => $setting
        ];
    }

    /**
     * Get seluruh data setting format surat
     */
    public function get_all_settings()
    {
        return $this->db->order_by('id', 'ASC')->get('tbl_surat_setting')->result();
    }

    /**
     * Get setting format spesifik jenis surat
     */
    public function get_setting_by_jenis($jenis_surat)
    {
        return $this->db->get_where('tbl_surat_setting', ['jenis_surat' => $jenis_surat])->row();
    }

    /**
     * Update setting format nomor surat
     */
    public function update_setting($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('tbl_surat_setting', $data);
    }

    /**
     * Get daftar surat keluar dengan filter & pencarian
     */
    public function get_surat_keluar($limit = null, $start = 0, $jenis_surat = null, $keyword = null)
    {
        $this->db->select('s.*, COUNT(p.id) as total_penerima');
        $this->db->from('tbl_surat_keluar s');
        $this->db->join('tbl_surat_penerima p', 'p.surat_id = s.id', 'left');

        if (!empty($jenis_surat)) {
            $this->db->where('s.jenis_surat', $jenis_surat);
        }

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('s.nomor_surat', $keyword);
            $this->db->or_like('s.perihal', $keyword);
            $this->db->or_like('s.kegiatan', $keyword);
            $this->db->or_like('s.tujuan_surat', $keyword);
            $this->db->or_like('p.nama', $keyword);
            $this->db->group_end();
        }

        $this->db->group_by('s.id');
        $this->db->order_by('s.tanggal_surat', 'DESC');
        $this->db->order_by('s.no_agenda', 'DESC');

        if ($limit !== null) {
            $this->db->limit($limit, $start);
        }

        return $this->db->get();
    }

    /**
     * Hitung total surat keluar
     */
    public function count_surat_keluar($jenis_surat = null, $keyword = null)
    {
        $this->db->from('tbl_surat_keluar s');
        if (!empty($jenis_surat)) {
            $this->db->where('s.jenis_surat', $jenis_surat);
        }
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('s.nomor_surat', $keyword);
            $this->db->or_like('s.perihal', $keyword);
            $this->db->or_like('s.kegiatan', $keyword);
            $this->db->or_like('s.tujuan_surat', $keyword);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    /**
     * Ambil data surat lengkap beserta daftar penerima berdasarkan ID
     */
    public function get_surat_by_id($id)
    {
        $surat = $this->db->get_where('tbl_surat_keluar', ['id' => $id])->row();
        if (!$surat) return null;

        $penerima = $this->db->where('surat_id', $id)
            ->order_by('urutan', 'ASC')
            ->get('tbl_surat_penerima')
            ->result();

        $surat->penerima = $penerima;
        return $surat;
    }

    /**
     * Simpan surat baru
     */
    public function simpan_surat($data_surat, $data_penerima = [])
    {
        $this->db->trans_start();

        $data_surat['created_at'] = date('Y-m-d H:i:s');
        $data_surat['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('tbl_surat_keluar', $data_surat);
        $surat_id = $this->db->insert_id();

        if (!empty($data_penerima) && is_array($data_penerima)) {
            foreach ($data_penerima as $p) {
                $p['surat_id'] = $surat_id;
                $this->db->insert('tbl_surat_penerima', $p);
            }
        }

        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE) ? $surat_id : FALSE;
    }

    /**
     * Update data surat yang sudah ada
     */
    public function update_surat($id, $data_surat, $data_penerima = null)
    {
        $this->db->trans_start();

        $data_surat['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        $this->db->update('tbl_surat_keluar', $data_surat);

        if ($data_penerima !== null && is_array($data_penerima)) {
            // Hapus penerima lama lalu masukkan penerima baru
            $this->db->where('surat_id', $id)->delete('tbl_surat_penerima');
            foreach ($data_penerima as $p) {
                $p['surat_id'] = $id;
                $this->db->insert('tbl_surat_penerima', $p);
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Hapus surat keluar beserta penerima
     */
    public function hapus_surat($id)
    {
        $this->db->trans_start();
        $this->db->where('surat_id', $id)->delete('tbl_surat_penerima');
        $this->db->where('id', $id)->delete('tbl_surat_keluar');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Statistik ringkas surat keluar
     */
    public function get_stats()
    {
        $total = $this->db->count_all('tbl_surat_keluar');
        $tugas_guru = $this->db->where('jenis_surat', 'tugas_guru')->count_all_results('tbl_surat_keluar');
        $dispen_siswa = $this->db->where('jenis_surat', 'dispen_siswa')->count_all_results('tbl_surat_keluar');
        $keterangan_guru = $this->db->where('jenis_surat', 'keterangan_guru')->count_all_results('tbl_surat_keluar');
        $keterangan_siswa = $this->db->where('jenis_surat', 'keterangan_siswa')->count_all_results('tbl_surat_keluar');

        return [
            'total' => $total,
            'tugas_guru' => $tugas_guru,
            'dispen_siswa' => $dispen_siswa,
            'keterangan_guru' => $keterangan_guru,
            'keterangan_siswa' => $keterangan_siswa
        ];
    }
}
