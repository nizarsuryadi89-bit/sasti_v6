<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumen_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        // Cek dan buat tabel tbl_dokumen_sekolah jika belum ada
        if (!$this->db->table_exists('tbl_dokumen_sekolah')) {
            $this->db->query("
                CREATE TABLE tbl_dokumen_sekolah (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nomor_sk VARCHAR(100) DEFAULT NULL,
                    judul VARCHAR(255) NOT NULL,
                    kategori VARCHAR(50) NOT NULL,
                    file_name VARCHAR(255) NOT NULL,
                    file_path VARCHAR(255) NOT NULL,
                    file_hash VARCHAR(64) NOT NULL,
                    file_size INT NOT NULL,
                    file_type VARCHAR(100) NOT NULL,
                    uploaded_by_username VARCHAR(100) NOT NULL,
                    uploaded_by_nama VARCHAR(150) NOT NULL,
                    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }
    }

    public function get_all_dokumen($kategori = null, $search = null) {
        $this->db->select('*');
        $this->db->from('tbl_dokumen_sekolah');
        if ($kategori !== null && $kategori !== '' && $kategori !== 'Semua') {
            $this->db->where('kategori', $kategori);
        }
        if ($search !== null && $search !== '') {
            $this->db->group_start();
            $this->db->like('judul', $search);
            $this->db->or_like('nomor_sk', $search);
            $this->db->group_end();
        }
        $this->db->order_by('uploaded_at', 'DESC');
        return $this->db->get();
    }

    public function get_dokumen_by_id($id) {
        return $this->db->get_where('tbl_dokumen_sekolah', ['id' => $id]);
    }

    public function get_dokumen_by_hash($hash) {
        return $this->db->get_where('tbl_dokumen_sekolah', ['file_hash' => $hash]);
    }

    public function get_references_count_by_path($file_path) {
        $this->db->where('file_path', $file_path);
        return $this->db->count_all_results('tbl_dokumen_sekolah');
    }

    public function insert_dokumen($data) {
        return $this->db->insert('tbl_dokumen_sekolah', $data);
    }

    public function delete_dokumen($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_dokumen_sekolah');
    }
}
