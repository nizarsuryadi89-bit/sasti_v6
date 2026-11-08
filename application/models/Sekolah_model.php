<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sekolah_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->ensure_table_exists();
        $this->ensure_columns_exist();
    }

    private function ensure_columns_exist()
    {
        if (!$this->db->field_exists('dashboard_mode', 'tbl_sekolah')) {
            $this->load->dbforge();
            $fields = array(
                'dashboard_mode' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'default' => 'default',
                    'null' => TRUE
                ),
                'ramadhan_start' => array(
                    'type' => 'DATE',
                    'null' => TRUE
                ),
                'ramadhan_end' => array(
                    'type' => 'DATE',
                    'null' => TRUE
                )
            );
            $this->dbforge->add_column('tbl_sekolah', $fields);
        }

        // Separate check for ramadhan columns if dashboard_mode already exists
        if (!$this->db->field_exists('ramadhan_start', 'tbl_sekolah')) {
            $this->load->dbforge();
            $fields = array(
                'ramadhan_start' => array(
                    'type' => 'DATE',
                    'null' => TRUE
                ),
                'ramadhan_end' => array(
                    'type' => 'DATE',
                    'null' => TRUE
                )
            );
            $this->dbforge->add_column('tbl_sekolah', $fields);
        }

        // Role-based dashboard settings columns
        $role_dash_fields = ['dash_siswa', 'dash_guru', 'dash_operator', 'dash_admin'];
        foreach ($role_dash_fields as $role_field) {
            if (!$this->db->field_exists($role_field, 'tbl_sekolah')) {
                $this->load->dbforge();
                $this->dbforge->add_column('tbl_sekolah', array(
                    $role_field => array(
                        'type' => 'VARCHAR',
                        'constraint' => 50,
                        'default' => 'v4', // Default to current modern version
                        'null' => TRUE
                    )
                ));
            }
        }
        // Graduation settings
        if (!$this->db->field_exists('kelulusan_buka', 'tbl_sekolah')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_sekolah', array(
                'kelulusan_buka' => array(
                    'type' => 'DATETIME',
                    'null' => TRUE
                )
            ));
        }

        // Kop Surat & BG Login
        if (!$this->db->field_exists('kop_surat', 'tbl_sekolah')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_sekolah', array(
                'kop_surat' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                )
            ));
        }

        if (!$this->db->field_exists('bg_login', 'tbl_sekolah')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_sekolah', array(
                'bg_login' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                )
            ));
        }
    }

    private function ensure_table_exists()
    {
        $this->load->dbforge();
        if (!$this->db->table_exists('tbl_sekolah')) {
            $fields = array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'lembaga' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'domisili' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'sekolah' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'lokasi' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'alamat' => array('type' => 'TEXT', 'null' => TRUE),
                'kode_pos' => array('type' => 'VARCHAR', 'constraint' => 10, 'null' => TRUE),
                'email' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'telepon' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
                'website' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'kota' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'kepsek' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
                'nip' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
                'logo' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'dinas' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'tanda_tangan' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'stempel' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'desain' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
                'visi_misi' => array('type' => 'TEXT', 'null' => TRUE),
                'kop_surat' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE)
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tbl_sekolah');

            // Insert default data
            $default_data = $this->get_sekolah_data_default();
            $this->db->insert('tbl_sekolah', $default_data);
        }
    }

    public function get_sekolah_data()
    {
        return $this->db->select('*')->from('tbl_sekolah')->limit(1)->get();
    }

    public function update_sekolah($data)
    {
        $this->load->dbforge();
        foreach ($data as $col => $val) {
            if (!$this->db->field_exists($col, 'tbl_sekolah')) {
                $this->dbforge->add_column('tbl_sekolah', array(
                    $col => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE)
                ));
            }
        }

        // Cek apakah ada data
        $check = $this->db->get('tbl_sekolah');
        if ($check->num_rows() > 0) {
            return $this->db->update('tbl_sekolah', $data);
        } else {
            return $this->db->insert('tbl_sekolah', $data);
        }
    }

    public function get_sekolah_data_default()
    {
        // Return default data jika tidak ada di database
        return array(
            'lembaga' => 'PEMERINTAH DAERAH PROVINSI JAWA BARAT',
            'domisili' => 'CABANG DINAS PENDIDIKAN WILAYAH XII',
            'sekolah' => 'SMAN 4',
            'lokasi' => 'TASIKMALAYA',
            'alamat' => 'Jl. Letkol.RE. Djaelani',
            'kode_pos' => '46123',
            'email' => 'info@sman4-tsm.sch.id',
            'telepon' => '(0285) 330015',
            'website' => 'sman4-tsm.sch.id',
            'kota' => 'Tasikmalaya',
            'kepsek' => 'Dra. Sri Mulyani, M.Pd',
            'nip' => '196705131997922001',
            'logo' => 'logo_jabar.png',
            'dinas' => 'logo_patas.png',
            'tanda_tangan' => 'ttd_kepsek.png',
            'stempel' => 'stempel_sma4.png',
            'desain' => 'bg_kartu.jpg',
            'visi_misi' => '<li>Kartu ini merupakan identitas siswa aktif SMAN 4 Tasikmalaya.</li>
                          <li>Kartu ini dapat digunakan untuk meminjam buku di perpustakaan.</li>
                          <li>Kartu ini berfungsi sebagai alat akses aplikasi kehadiran dan pemilihan OSIS.</li>
                          <li>Apabila kartu ini hilang, segera lapor ke bagian kesiswaan.</li>
                          <li>Apabila kartu ini ditemukan, harap kembalikan ke bagian kesiswaan.</li>'
        );
    }
}
