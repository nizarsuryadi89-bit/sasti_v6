<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->ensure_tahun_lulus_exists();
        $this->ensure_belajarid_columns_exists();
    }

    private function ensure_belajarid_columns_exists()
    {
        if ($this->db->table_exists('tbl_siswa')) {
            $this->load->dbforge();
            $fields = [];
            if (!$this->db->field_exists('belajarid_email', 'tbl_siswa')) {
                $fields['belajarid_email'] = [
                    'type' => 'VARCHAR',
                    'constraint' => '150',
                    'null' => TRUE,
                    'after' => 'nama'
                ];
            }
            if (!$this->db->field_exists('belajarid_password', 'tbl_siswa')) {
                $fields['belajarid_password'] = [
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => TRUE,
                    'after' => 'belajarid_email'
                ];
            }
            if (!$this->db->field_exists('belajarid_status', 'tbl_siswa')) {
                $fields['belajarid_status'] = [
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null' => TRUE,
                    'after' => 'belajarid_password'
                ];
            }
            if (!$this->db->field_exists('belajarid_updated_at', 'tbl_siswa')) {
                $fields['belajarid_updated_at'] = [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                    'after' => 'belajarid_status'
                ];
            }
            if (!empty($fields)) {
                $this->dbforge->add_column('tbl_siswa', $fields);
            }
        }
    }

    private function ensure_tahun_lulus_exists()
    {
        if ($this->db->table_exists('tbl_siswa')) {
            if (!$this->db->field_exists('tahun_lulus', 'tbl_siswa')) {
                $this->load->dbforge();
                $fields = array(
                    'tahun_lulus' => array(
                        'type' => 'VARCHAR',
                        'constraint' => '20',
                        'null' => TRUE,
                        'after' => 'status'
                    )
                );
                $this->dbforge->add_column('tbl_siswa', $fields);
            }
        }
    }

    function get_siswa_by_user($username)
    {
        try {
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.nim', $username);
            $this->db->where('tbl_siswa.status', '1');

            $result = $this->db->get();

            if ($result === FALSE) {
                return FALSE;
            }

            return $result->row_array(); // Return row array instead of query result
        } catch (Exception $e) {
            log_message('error', 'Error in get_siswa_by_user: ' . $e->getMessage());
            return FALSE;
        }
    }

    /**
     * Get siswa by NISN
     */
    function get_siswa_by_nisn($nisn)
    {
        try {
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            // Cek apakah NISN sama dengan NIM atau field terpisah
            $this->db->group_start();
            $this->db->where('tbl_siswa.nim', $nisn);
            $this->db->or_where('tbl_siswa.nisn', $nisn);
            $this->db->group_end();
            $this->db->where('tbl_siswa.status', '1');

            $result = $this->db->get();

            if ($result === FALSE || $result->num_rows() == 0) {
                return FALSE;
            }

            return $result->row_array();
        } catch (Exception $e) {
            log_message('error', 'Error in get_siswa_by_nisn: ' . $e->getMessage());
            return FALSE;
        }
    }

    // Method untuk menambah siswa baru
    public function tambah_siswa($data)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                return FALSE;
            }

            $result = $this->db->insert('tbl_siswa', $data);

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk mendapatkan data siswa berdasarkan NIM
    public function get_siswa($nim)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.nim', $nim);
            $this->db->where_in('tbl_siswa.status', ['1', '2']);

            // Cek apakah tabel rombel ada
            if (!$this->db->table_exists('tbl_rombel')) {
                return FALSE;
            }

            $result = $this->db->get();

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Get siswa by NIM (return array)
     */
    public function get_siswa_by_nim($nim)
    {
        try {
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.nim', $nim);
            $this->db->where_in('tbl_siswa.status', ['1', '2']);

            $result = $this->db->get();

            if ($result === FALSE || $result->num_rows() == 0) {
                return FALSE;
            }

            return $result->row_array();
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Get all siswa
     */
    public function get_all_siswa()
    {
        try {
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.status', '1');
            $this->db->order_by('tbl_siswa.nama', 'ASC');

            return $this->db->get();
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk update data siswa
    public function update_siswa($nim_old, $data)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                return FALSE;
            }

            $this->db->where('nim', $nim_old);

            $result = $this->db->update('tbl_siswa', $data);

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk update profil siswa (hanya field tertentu)
    public function update_siswa_profile($username, $data)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                log_message('error', 'Tabel tbl_siswa tidak ditemukan');
                return FALSE;
            }

            // Hanya update field yang diizinkan
            $allowed_fields = ['nama', 'tempat_lahir', 'tgl_lahir', 'alamat_lengkap', 'nama_ayah', 'nama_ibu', 'agama', 'jenis_kelamin', 'foto'];
            $update_data = array_intersect_key($data, array_flip($allowed_fields));

            if (empty($update_data)) {
                log_message('error', 'Tidak ada data yang valid untuk diupdate');
                return FALSE;
            }

            $this->db->where('nim', $username);
            $this->db->where('status', '1');

            $result = $this->db->update('tbl_siswa', $update_data);

            if ($result === FALSE) {
                log_message('error', 'Gagal update profil siswa: ' . $this->db->error()['message']);
                return FALSE;
            }

            log_message('info', 'Profil siswa berhasil diupdate: ' . $username);
            return TRUE;

        } catch (Exception $e) {
            log_message('error', 'Error in update_siswa_profile: ' . $e->getMessage());
            return FALSE;
        }
    }

    // Method untuk hapus siswa (soft delete)
    public function hapus_siswa($nim)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                return FALSE;
            }

            $this->db->where('nim', $nim);

            $delete_data = ['status' => '0'];

            $result = $this->db->update('tbl_siswa', $delete_data);



            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk mendapatkan semua siswa yang aktif
    public function get_all_siswa_aktif()
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.status', '1');
            $this->db->order_by('tbl_siswa.nama', 'asc');

            // Cek apakah tabel rombel ada
            if (!$this->db->table_exists('tbl_rombel')) {
                return FALSE;
            }

            $result = $this->db->get();

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk mendapatkan point siswa
    public function get_point($nim)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            $this->db->select('*');
            $this->db->from('tbl_pelanggaran_siswa');
            $this->db->where('nim', $nim);
            $this->db->order_by('pelanggaran_tgl', 'desc');

            // Cek apakah tabel pelanggaran ada
            if (!$this->db->table_exists('tbl_pelanggaran_siswa')) {
                return FALSE;
            }

            $result = $this->db->get();

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk cek duplikasi NIM
    public function cek_nim_exists($nim, $exclude_id = null)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                return FALSE;
            }

            // Gunakan query builder yang lebih sederhana
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_siswa');
            $this->db->where('nim', $nim);
            $this->db->where('status', '1');

            if ($exclude_id) {
                $this->db->where('id !=', $exclude_id);
            }



            $query = $this->db->get();

            if ($query === FALSE) {
                return FALSE;
            }

            $row = $query->row();
            $total = $row ? $row->total : 0;

            return $total > 0;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk mendapatkan statistik siswa
    public function get_statistik_siswa()
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                return [
                    'total' => 0,
                    'laki' => 0,
                    'perempuan' => 0
                ];
            }

            // Total siswa aktif
            $total = $this->db->where('status', '1')->count_all_results('tbl_siswa');

            // Reset query builder
            $this->db->reset_query();

            // Total laki-laki
            $laki = $this->db->where('status', '1')->where('jenis_kelamin', 'l')->count_all_results('tbl_siswa');

            // Reset query builder
            $this->db->reset_query();

            // Total perempuan
            $perempuan = $this->db->where('status', '1')->where('jenis_kelamin', 'p')->count_all_results('tbl_siswa');

            $statistik = [
                'total' => $total,
                'laki' => $laki,
                'perempuan' => $perempuan
            ];

            return $statistik;
        } catch (Exception $e) {
            return [
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0
            ];
        }
    }

    // Method untuk mendapatkan siswa berdasarkan kelas
    public function get_siswa_by_kelas($rombel_id)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
            $this->db->where('tbl_siswa.status', '1');
            $this->db->order_by('tbl_siswa.nama', 'asc');

            // Cek apakah tabel rombel ada
            if (!$this->db->table_exists('tbl_rombel')) {
                return FALSE;
            }

            $result = $this->db->get();

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Helper function untuk query sejarah kelas (bisa digunakan sebagai subquery dalam FROM klausa)
    public function get_history_subquery($rombel_id)
    {
        $r = $this->db->escape($rombel_id);
        return "(
            SELECT * FROM tbl_siswa WHERE rombel_id = $r AND status = '1'
            UNION
            SELECT s2.* FROM tbl_riwayat_kelas r 
            JOIN tbl_siswa s2 ON r.nim = s2.nim 
            WHERE r.rombel_id = $r 
            AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = $r AND status = '1')
        )";
    }

    // Method untuk mendapatkan siswa berdasarkan kelas beserta riwayatnya (History)
    public function get_siswa_by_kelas_with_history($rombel_id)
    {
        try {
            $rombel_id_safe = $this->db->escape($rombel_id);
            
            $sql = "
                SELECT s.* FROM tbl_siswa s WHERE s.rombel_id = $rombel_id_safe AND s.status = '1'
                UNION
                SELECT s.* FROM tbl_riwayat_kelas r 
                JOIN tbl_siswa s ON r.nim = s.nim 
                WHERE r.rombel_id = $rombel_id_safe 
                AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = $rombel_id_safe AND status = '1')
                ORDER BY nama ASC
            ";
            
            return $this->db->query($sql)->result();
        } catch (Exception $e) {
            return array();
        }
    }

    // Method untuk search siswa
    public function search_siswa($keyword)
    {
        try {
            // Reset query builder
            $this->db->reset_query();

            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.status', '1');
            $this->db->group_start();
            $this->db->like('tbl_siswa.nim', $keyword);
            $this->db->or_like('tbl_siswa.nama', $keyword);
            $this->db->or_like('tbl_rombel.rombel_id', $keyword);
            $this->db->group_end();
            $this->db->order_by('tbl_siswa.nama', 'asc');

            // Cek apakah tabel rombel ada
            if (!$this->db->table_exists('tbl_rombel')) {
                return FALSE;
            }

            $result = $this->db->get();

            if ($result === FALSE) {
                return FALSE;
            }

            return $result;
        } catch (Exception $e) {
            return FALSE;
        }
    }

    // Method untuk mendapatkan absen berdasarkan username dan bulan dari tbl_absen
    public function get_absen_by_user_username($username, $bulan = null)
    {
        try {
            $this->db->select('a.*, s.nama, r.rombel_nama');
            $this->db->from('tbl_absen a');
            $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->where('a.nis', $username);

            if ($bulan) {
                $this->db->like('a.tanggal_absen', date('Y') . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT));
            }

            $this->db->order_by('a.tanggal_absen', 'desc');
            $this->db->order_by('a.waktu_absen', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_absen_by_user_username: ' . $e->getMessage());
            return $this->db->get('tbl_absen'); // Return empty result
        }
    }

    // Method untuk mendapatkan reward berdasarkan user_id
    public function get_reward_by_user($user_id)
    {
        try {
            $this->db->select('r.*, rs.reward_tgl, rs.nim, rs.keterangan');
            $this->db->from('tbl_reward_siswa rs');
            $this->db->join('tbl_reward r', 'r.reward_id = rs.reward_id');
            $this->db->join('users u', 'u.username = rs.nim');
            $this->db->where('u.id', $user_id);
            $this->db->order_by('rs.reward_tgl', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_reward_by_user: ' . $e->getMessage());
            return $this->db->get('tbl_reward_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan pelanggaran berdasarkan user_id
    public function get_pelanggaran_by_user($user_id)
    {
        try {
            $this->db->select('p.*, ps.pelanggaran_tgl, ps.nim, ps.keterangan');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
            $this->db->join('users u', 'u.username = ps.nim');
            $this->db->where('u.id', $user_id);
            $this->db->order_by('ps.pelanggaran_tgl', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_pelanggaran_by_user: ' . $e->getMessage());
            return $this->db->get('tbl_pelanggaran_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan absen berdasarkan user_id dari tbl_absen
    public function get_absen_by_user($user_id)
    {
        try {
            $this->db->select('a.*, s.nama, r.rombel_nama');
            $this->db->from('tbl_absen a');
            $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->join('users u', 'u.username = a.nis');
            $this->db->where('u.id', $user_id);
            $this->db->order_by('a.tanggal_absen', 'desc');
            $this->db->order_by('a.waktu_absen', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_absen_by_user: ' . $e->getMessage());
            return $this->db->get('tbl_absen'); // Return empty result
        }
    }

    // Method untuk menghitung reward per bulan
    public function count_reward_user_month($user_id, $tahun, $bulan)
    {
        try {
            $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_reward_siswa rs');
            $this->db->join('users u', 'u.username = rs.nim');
            $this->db->where('u.id', $user_id);
            $this->db->like('rs.reward_tgl', "$tahun-$bulan");

            $result = $this->db->get()->row();
            return $result ? $result->total : 0;
        } catch (Exception $e) {
            log_message('error', 'Error in count_reward_user_month: ' . $e->getMessage());
            return 0;
        }
    }

    // Method untuk menghitung pelanggaran per bulan
    public function count_pelanggaran_user_month($user_id, $tahun, $bulan)
    {
        try {
            $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('users u', 'u.username = ps.nim');
            $this->db->where('u.id', $user_id);
            $this->db->like('ps.pelanggaran_tgl', "$tahun-$bulan");

            $result = $this->db->get()->row();
            return $result ? $result->total : 0;
        } catch (Exception $e) {
            log_message('error', 'Error in count_pelanggaran_user_month: ' . $e->getMessage());
            return 0;
        }
    }

    // Method untuk menghitung izin per bulan dari tbl_absen
    public function count_izin_user_month($user_id, $tahun, $bulan)
    {
        try {
            $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_absen a');
            $this->db->join('users u', 'u.username = a.nis');
            $this->db->where('u.id', $user_id);
            $this->db->like('a.tanggal_absen', "$tahun-$bulan");

            $result = $this->db->get()->row();
            return $result ? $result->total : 0;
        } catch (Exception $e) {
            log_message('error', 'Error in count_izin_user_month: ' . $e->getMessage());
            return 0;
        }
    }

    // Method untuk mendapatkan reward berdasarkan range tanggal
    public function get_reward_by_user_range($user_id, $start, $end)
    {
        try {
            $this->db->select('r.*, rs.reward_tgl, rs.nim, rs.keterangan');
            $this->db->from('tbl_reward_siswa rs');
            $this->db->join('tbl_reward r', 'r.reward_id = rs.reward_id');
            $this->db->join('users u', 'u.username = rs.nim');
            $this->db->where('u.id', $user_id);
            $this->db->where('rs.reward_tgl >=', $start);
            $this->db->where('rs.reward_tgl <=', $end);
            $this->db->order_by('rs.reward_tgl', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_reward_by_user_range: ' . $e->getMessage());
            return $this->db->get('tbl_reward_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan pelanggaran berdasarkan range tanggal
    public function get_pelanggaran_by_user_range($user_id, $start, $end)
    {
        try {
            $this->db->select('p.*, ps.pelanggaran_tgl, ps.nim, ps.keterangan');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
            $this->db->join('users u', 'u.username = ps.nim');
            $this->db->where('u.id', $user_id);
            $this->db->where('ps.pelanggaran_tgl >=', $start);
            $this->db->where('ps.pelanggaran_tgl <=', $end);
            $this->db->order_by('ps.pelanggaran_tgl', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_pelanggaran_by_user_range: ' . $e->getMessage());
            return $this->db->get('tbl_pelanggaran_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan izin berdasarkan range tanggal
    public function get_izin_by_user_range($user_id, $start, $end)
    {
        try {
            $this->db->select('a.*, s.nama, r.rombel_nama');
            $this->db->from('tbl_absen a');
            $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->join('users u', 'u.username = a.nis');
            $this->db->where('u.id', $user_id);
            $this->db->where('a.tanggal_absen >=', $start);
            $this->db->where('a.tanggal_absen <=', $end);
            $this->db->order_by('a.tanggal_absen', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_izin_by_user_range: ' . $e->getMessage());
            return $this->db->get('tbl_absen'); // Return empty result
        }
    }

    // Method untuk mendapatkan reward berdasarkan username
    public function get_reward_by_user_username($username)
    {
        try {
            $this->db->select('r.*, rs.reward_tgl, rs.nim, rs.keterangan');
            $this->db->from('tbl_reward_siswa rs');
            $this->db->join('tbl_reward r', 'r.reward_id = rs.reward_id');
            $this->db->where('rs.nim', $username);
            $this->db->order_by('rs.reward_tgl', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_reward_by_user_username: ' . $e->getMessage());
            return $this->db->get('tbl_reward_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan pelanggaran berdasarkan username
    public function get_pelanggaran_by_user_username($username)
    {
        try {
            $this->db->select('p.*, ps.pelanggaran_tgl, ps.nim, ps.keterangan');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id');
            $this->db->where('ps.nim', $username);
            $this->db->order_by('ps.pelanggaran_tgl', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_pelanggaran_by_user_username: ' . $e->getMessage());
            return $this->db->get('tbl_pelanggaran_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan izin berdasarkan username dari tbl_absen
    public function get_izin_by_user_username($username)
    {
        try {
            $this->db->select('a.*, s.nama, r.rombel_nama');
            $this->db->from('tbl_absen a');
            $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->where('a.nis', $username);
            $this->db->order_by('a.tanggal_absen', 'desc');
            $this->db->order_by('a.waktu_absen', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_izin_by_user_username: ' . $e->getMessage());
            return $this->db->get('tbl_absen'); // Return empty result
        }
    }

    // Method untuk mendapatkan izin berdasarkan username dengan filter bulan
    public function get_izin_by_user_username_bulan($username, $bulan = null)
    {
        try {
            $this->db->select('a.*, s.nama, r.rombel_nama');
            $this->db->from('tbl_absen a');
            $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->where('a.nis', $username);

            if ($bulan) {
                $this->db->like('a.tanggal_absen', $bulan);
            }

            $this->db->order_by('a.tanggal_absen', 'desc');
            $this->db->order_by('a.waktu_absen', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_izin_by_user_username_bulan: ' . $e->getMessage());
            return $this->db->get('tbl_absen'); // Return empty result
        }
    }

    // Method untuk mendapatkan absen berdasarkan username dengan range tanggal
    public function get_absen_by_user_username_range($username, $start_date, $end_date)
    {
        try {
            $this->db->select('a.*, s.nama, r.rombel_nama');
            $this->db->from('tbl_absen a');
            $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->where('a.nis', $username);
            $this->db->where('a.tanggal_absen >=', $start_date);
            $this->db->where('a.tanggal_absen <=', $end_date);

            $this->db->order_by('a.tanggal_absen', 'desc');
            $this->db->order_by('a.waktu_absen', 'desc');

            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_absen_by_user_username_range: ' . $e->getMessage());
            return $this->db->get('tbl_absen'); // Return empty result
        }
    }

    // Method untuk cek login orang tua (NIS + Tanggal Lahir)
    public function cek_login_orangtua($nim, $tgl_lahir)
    {
        try {
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.nim', $nim); // Ubah nisn jadi nim
            $this->db->where('tbl_siswa.tgl_lahir', $tgl_lahir);
            $this->db->where('tbl_siswa.status', '1');

            $result = $this->db->get();

            if ($result === FALSE || $result->num_rows() == 0) {
                return FALSE;
            }

            return $result->row();
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Get all alumni (status = 2)
     */
    public function get_all_alumni()
    {
        try {
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.status', '2');
            $this->db->order_by('tbl_siswa.nama', 'ASC');

            return $this->db->get();
        } catch (Exception $e) {
            return FALSE;
        }
    }

    /**
     * Get alumni statistics
     */
    public function get_alumni_statistik()
    {
        try {
            $total = $this->db->where('status', '2')->count_all_results('tbl_siswa');
            $laki = $this->db->where('status', '2')->where('jenis_kelamin', 'l')->count_all_results('tbl_siswa');
            $perempuan = $this->db->where('status', '2')->where('jenis_kelamin', 'p')->count_all_results('tbl_siswa');

            // Statistik per tahun (dari NIM)
            // Karena kita hitung dinamis dari NIM, kita ambil semua NIM alumni
            $alumni_nims = $this->db->select('nim')->where('status', '2')->get('tbl_siswa')->result();
            $tahun_stats = [];
            foreach ($alumni_nims as $row) {
                $prefix = substr($row->nim, 0, 2);
                if (is_numeric($prefix)) {
                    $tahun_lulus = (int) ('20' . $prefix) + 3;

                    // Skip tahun lulus 2026 dan 2021 (kemungkinan pindahan/tidak aktif)
                    if ($tahun_lulus == 2026 || $tahun_lulus == 2021) {
                        continue;
                    }

                    if (!isset($tahun_stats[$tahun_lulus])) {
                        $tahun_stats[$tahun_lulus] = 0;
                    }
                    $tahun_stats[$tahun_lulus]++;
                }
            }
            ksort($tahun_stats);

            return [
                'total' => $total,
                'laki' => $laki,
                'perempuan' => $perempuan,
                'tahun_stats' => $tahun_stats
            ];
        } catch (Exception $e) {
            return ['total' => 0, 'laki' => 0, 'perempuan' => 0, 'tahun_stats' => []];
        }
    }

}
