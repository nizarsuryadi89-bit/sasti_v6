<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }

    function get_siswa_by_user($username) {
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

    // Method untuk menambah siswa baru
    public function tambah_siswa($data) {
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
    public function get_siswa($nim) {
        try {
            // Reset query builder
            $this->db->reset_query();
            
            $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.nim', $nim);
            $this->db->where('tbl_siswa.status', '1');
            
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

    // Method untuk update data siswa
    public function update_siswa($nim_old, $data) {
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
    public function update_siswa_profile($username, $data) {
        try {
            // Reset query builder
            $this->db->reset_query();
            
            // Cek apakah tabel siswa ada
            if (!$this->db->table_exists('tbl_siswa')) {
                log_message('error', 'Tabel tbl_siswa tidak ditemukan');
                return FALSE;
            }
            
            // Hanya update field yang diizinkan
            $allowed_fields = ['nama', 'tempat_lahir', 'tgl_lahir', 'alamat_lengkap', 'nama_ayah', 'nama_ibu', 'agama', 'jenis_kelamin'];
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
    public function hapus_siswa($nim) {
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
    public function get_all_siswa_aktif() {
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
    public function get_point($nim) {
        try {
            // Reset query builder
            $this->db->reset_query();
            
            $this->db->select('*');
            $this->db->from('tbl_pelanggaran');
            $this->db->where('nim', $nim);
            $this->db->where('status', '1');
            $this->db->order_by('tanggal', 'desc');
            
            // Cek apakah tabel pelanggaran ada
            if (!$this->db->table_exists('tbl_pelanggaran')) {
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
    public function cek_nim_exists($nim, $exclude_id = null) {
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
    public function get_statistik_siswa() {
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
    public function get_siswa_by_kelas($rombel_id) {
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

    // Method untuk search siswa
    public function search_siswa($keyword) {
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

    // Method untuk mendapatkan absen berdasarkan username dan bulan
    public function get_absen_by_user_username($username, $bulan = null) {
        try {
            $this->db->select('a.*');
            $this->db->from('absensi_siswa a');
            $this->db->where('a.nim', $username);
            
            if ($bulan) {
                $this->db->like('a.tanggal', date('Y') . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT));
            }
            
            $this->db->order_by('a.tanggal', 'desc');
            $this->db->order_by('a.jam', 'desc');
            
            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_absen_by_user_username: ' . $e->getMessage());
            return $this->db->get('absensi_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan reward berdasarkan user_id
    public function get_reward_by_user($user_id) {
        try {
            $this->db->select('r.*, rs.reward_tgl, rs.nim');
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
    public function get_pelanggaran_by_user($user_id) {
        try {
            $this->db->select('p.*, ps.pelanggaran_tgl, ps.nim');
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

    // Method untuk mendapatkan absen berdasarkan user_id
    public function get_absen_by_user($user_id) {
        try {
            $this->db->select('a.*');
            $this->db->from('absensi_siswa a');
            $this->db->join('users u', 'u.username = a.nim');
            $this->db->where('u.id', $user_id);
            $this->db->order_by('a.tanggal', 'desc');
            $this->db->order_by('a.jam', 'desc');
            
            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_absen_by_user: ' . $e->getMessage());
            return $this->db->get('absensi_siswa'); // Return empty result
        }
    }

    // Method untuk menghitung reward per bulan
    public function count_reward_user_month($user_id, $tahun, $bulan) {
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
    public function count_pelanggaran_user_month($user_id, $tahun, $bulan) {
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

    // Method untuk menghitung izin per bulan
    public function count_izin_user_month($user_id, $tahun, $bulan) {
        try {
            $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
            $this->db->select('COUNT(*) as total');
            $this->db->from('tbl_absen is');
            $this->db->join('users u', 'u.username = is.nis');
            $this->db->where('u.id', $user_id);
            $this->db->like('is.tanggal_absen', "$tahun-$bulan");
            
            $result = $this->db->get()->row();
            return $result ? $result->total : 0;
        } catch (Exception $e) {
            log_message('error', 'Error in count_izin_user_month: ' . $e->getMessage());
            return 0;
        }
    }

    // Method untuk mendapatkan reward berdasarkan range tanggal
    public function get_reward_by_user_range($user_id, $start, $end) {
        try {
            $this->db->select('r.*, rs.reward_tgl, rs.nim');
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
    public function get_pelanggaran_by_user_range($user_id, $start, $end) {
        try {
            $this->db->select('p.*, ps.pelanggaran_tgl, ps.nim');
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
    public function get_izin_by_user_range($user_id, $start, $end) {
        try {
            $this->db->select('i.*, is.izin_tgl, is.nim');
            $this->db->from('tbl_absen is');
            $this->db->join('tbl_izin i', 'i.izin_id = is.izin_id');
            $this->db->join('users u', 'u.username = is.nim');
            $this->db->where('u.id', $user_id);
            $this->db->where('is.tanggal_absen >=', $start);
            $this->db->where('is.tanggal_absen <=', $end);
            $this->db->order_by('is.tanggal_absen', 'desc');
            
            return $this->db->get();
        } catch (Exception $e) {
            log_message('error', 'Error in get_izin_by_user_range: ' . $e->getMessage());
            return $this->db->get('tbl_izin_siswa'); // Return empty result
        }
    }

    // Method untuk mendapatkan reward berdasarkan username
    public function get_reward_by_user_username($username) {
        try {
            $this->db->select('r.*, rs.reward_tgl, rs.nim');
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
    public function get_pelanggaran_by_user_username($username) {
        try {
            $this->db->select('p.*, ps.pelanggaran_tgl, ps.nim');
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

}
