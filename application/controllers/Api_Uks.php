<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api_Uks extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('user_id') && !$this->session->userdata('username')) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        $this->load->model('Siswa_model');
    }

    /**
     * Endpoint untuk mencari data siswa (digunakan oleh Select2 / Typeahead JS)
     */
    public function cari_siswa()
    {
        error_reporting(0);
        header('Content-Type: application/json');

        $keyword = $this->input->get('q');

        if (empty($keyword)) {
            echo json_encode([]);
            return;
        }

        // Cari berdasarkan NIM atau NAMA menggunakan model Siswa bawaan Sasti
        $this->db->select('nim, nama, rombel_id');
        $this->db->from('tbl_siswa');
        $this->db->where('status', '1');
        $this->db->group_start();
        $this->db->like('nim', $keyword);
        $this->db->or_like('nama', $keyword);
        $this->db->group_end();
        $this->db->limit(10);

        $query = $this->db->get();
        $result = $query->result();

        // Join manual nama rombel agar respon json lebih ringan (jika di-select secara parsial)
        if (!empty($result)) {
            $this->load->database();
            foreach ($result as &$row) {
                // Ambil rombel
                $rombel = $this->db->select('rombel_nama')->where('rombel_id', $row->rombel_id)->get('tbl_rombel')->row();
                $rombel_nama = $rombel ? $rombel->rombel_nama : 'Tidak ada kelas';

                // Format agar dikenali oleh UI autocomplete/Select2
                $row->text = $row->nim . ' - ' . $row->nama . ' (' . $rombel_nama . ')';
                $row->id = $row->nim;
            }
        }

        echo json_encode($result);
    }
}
