<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluasi_model extends CI_Model
{
    protected $table_evaluasi = 'tbl_evaluasi_guru';
    protected $table_log = 'tbl_evaluasi_siswa_log';

    public function __construct()
    {
        parent::__construct();
        $this->ensure_tables_exist();
    }

    private function ensure_tables_exist()
    {
        $this->load->dbforge();

        // Tabel untuk menampung skor dan komentar anonim
        if (!$this->db->table_exists($this->table_evaluasi)) {
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'tahun_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'guru_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'aspek_1_skor' => [ // Kedisiplinan & Kehadiran
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                ],
                'aspek_2_skor' => [ // Profesionalisme & Mengajar
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                ],
                'aspek_3_skor' => [ // Keadilan & Etika
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                ],
                'komentar' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table($this->table_evaluasi, TRUE);
        }

        // Tabel untuk melacak siswa yang sudah mengisi (agar tidak double submit)
        if (!$this->db->table_exists($this->table_log)) {
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'tahun_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'guru_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'nim' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table($this->table_log, TRUE);
        }
    }

    public function insert_evaluasi($data_evaluasi, $data_log)
    {
        $this->db->trans_start();
        $this->db->insert($this->table_evaluasi, $data_evaluasi);
        $this->db->insert($this->table_log, $data_log);
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function cek_sudah_evaluasi($nim, $guru_id, $tahun_id)
    {
        $this->db->where('nim', $nim);
        $this->db->where('guru_id', $guru_id);
        $this->db->where('tahun_id', $tahun_id);
        return $this->db->get($this->table_log)->num_rows() > 0;
    }

    public function get_guru_mengajar($rombel_id)
    {
        // Ambil daftar unik guru yang mengajar di kelas ini berdasarkan jadwal
        $this->db->select('tbl_jadwal.guru_id, tbl_guru.guru_namalengkap, tbl_guru.foto, MAX(tbl_mapel.nama_mapel) as mapel');
        $this->db->from('tbl_jadwal');
        $this->db->join('tbl_guru', 'tbl_jadwal.guru_id = tbl_guru.guru_id');
        $this->db->join('tbl_mapel', 'tbl_jadwal.mapel_id = tbl_mapel.id');
        $this->db->where('tbl_jadwal.rombel_id', $rombel_id);
        $this->db->where('tbl_jadwal.guru_id IS NOT NULL');
        $this->db->group_by('tbl_jadwal.guru_id');
        return $this->db->get()->result_array();
    }

    public function get_rekap_evaluasi($tahun_id)
    {
        $this->db->select('tbl_guru.guru_id, tbl_guru.guru_namalengkap, tbl_guru.foto,
            COUNT(tbl_evaluasi_guru.id) as total_responden,
            AVG(aspek_1_skor) as avg_aspek_1,
            AVG(aspek_2_skor) as avg_aspek_2,
            AVG(aspek_3_skor) as avg_aspek_3,
            AVG((aspek_1_skor + aspek_2_skor + aspek_3_skor) / 3) as skor_akhir
        ');
        $this->db->from('tbl_guru');
        $this->db->join('tbl_evaluasi_guru', 'tbl_guru.guru_id = tbl_evaluasi_guru.guru_id AND tbl_evaluasi_guru.tahun_id = ' . $this->db->escape($tahun_id), 'left');
        $this->db->group_by('tbl_guru.guru_id');
        $this->db->order_by('skor_akhir', 'DESC');
        return $this->db->get()->result_array();
    }
    
    public function get_komentar_guru($guru_id, $tahun_id)
    {
        $this->db->select('komentar, created_at, aspek_1_skor, aspek_2_skor, aspek_3_skor');
        $this->db->from('tbl_evaluasi_guru');
        $this->db->where('guru_id', $guru_id);
        $this->db->where('tahun_id', $tahun_id);
        $this->db->where('komentar IS NOT NULL');
        $this->db->where('komentar !=', '');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get()->result_array();
    }
}
