<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uks_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Mengambil daftar obat beserta total stok yang tersedia
     */
    public function get_all_obat()
    {
        $this->db->select('o.*, IFNULL(SUM(sb.stok_sisa), 0) as total_stok');
        $this->db->from('tbl_uks_obat o');
        $this->db->join('tbl_uks_stok_batch sb', 'o.id_obat = sb.id_obat AND sb.stok_sisa > 0 AND sb.tgl_kadaluarsa >= CURDATE()', 'left');
        $this->db->group_by('o.id_obat');
        return $this->db->get()->result();
    }

    /**
     * Logic FEFO (First Expired First Out)
     */
    public function beri_obat($id_kunjungan, $id_obat, $jumlah_diminta, $aturan_pakai)
    {
        $this->db->trans_start();

        $sql = "SELECT id_stok, stok_sisa 
                FROM tbl_uks_stok_batch 
                WHERE id_obat = ? AND stok_sisa > 0 AND tgl_kadaluarsa >= CURDATE()
                ORDER BY tgl_kadaluarsa ASC FOR UPDATE";

        $batches = $this->db->query($sql, array($id_obat))->result();
        $sisa_diminta = $jumlah_diminta;

        foreach ($batches as $batch) {
            if ($sisa_diminta <= 0)
                break;

            $potong = min($batch->stok_sisa, $sisa_diminta);
            $sisa_diminta -= $potong;

            $sql_update = "UPDATE tbl_uks_stok_batch SET stok_sisa = stok_sisa - ? WHERE id_stok = ?";
            $this->db->query($sql_update, array($potong, $batch->id_stok));

            $data_pemberian = array(
                'id_kunjungan' => $id_kunjungan,
                'id_obat' => $id_obat,
                'id_stok' => $batch->id_stok,
                'jumlah' => $potong,
                'aturan_pakai' => $aturan_pakai
            );
            $this->db->insert('tbl_uks_pemberian_obat', $data_pemberian);
        }

        if ($sisa_diminta > 0) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function tambah_kunjungan($data)
    {
        $this->db->insert('tbl_uks_kunjungan', $data);
        return $this->db->insert_id();
    }

    public function get_dashboard_alert()
    {
        $sql = "SELECT o.nama_obat, sb.stok_sisa, sb.tgl_kadaluarsa 
                FROM tbl_uks_stok_batch sb
                JOIN tbl_uks_obat o ON o.id_obat = sb.id_obat
                WHERE sb.stok_sisa <= 5 OR sb.tgl_kadaluarsa <= DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                ORDER BY sb.tgl_kadaluarsa ASC";
        return $this->db->query($sql)->result();
    }

    public function get_kunjungan_by_id($id)
    {
        $this->db->select('k.*, s.nama, r.rombel_nama');
        $this->db->from('tbl_uks_kunjungan k');
        $this->db->join('tbl_siswa s', 's.nim = k.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('k.id_kunjungan', $id);
        return $this->db->get()->row();
    }

    public function get_top_keluhan($limit = 5)
    {
        $this->db->select('keluhan, COUNT(*) as jumlah');
        $this->db->from('tbl_uks_kunjungan');
        // Filter agar keluhan yang kosong tidak masuk hitungan
        $this->db->where('keluhan !=', '');
        $this->db->where('keluhan IS NOT NULL');
        $this->db->group_by('keluhan');
        $this->db->order_by('jumlah', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * Mengambil jumlah siswa berdasarkan tindakan hari ini
     */
    public function get_status_count($tindakan)
    {
        $this->db->where('tindakan', $tindakan);
        $this->db->where('DATE(tgl_kunjungan)', date('Y-m-d'));
        return $this->db->count_all_results('tbl_uks_kunjungan');
    }

    /**
     * Mengambil detail kunjungan berdasarkan status tindakan hari ini
     */
    public function get_kunjungan_by_status($tindakan)
    {
        $this->db->select('k.*, s.nama, r.rombel_nama');
        $this->db->from('tbl_uks_kunjungan k');
        $this->db->join('tbl_siswa s', 's.nim = k.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('k.tindakan', $tindakan);
        $this->db->where('DATE(k.tgl_kunjungan)', date('Y-m-d'));
        $this->db->order_by('k.tgl_kunjungan', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Cek apakah siswa sudah terdaftar kunjungan hari ini
     */
    public function cek_kunjungan_hari_ini($nim)
    {
        $this->db->where('nim', $nim);
        $this->db->where('DATE(tgl_kunjungan)', date('Y-m-d'));
        return $this->db->count_all_results('tbl_uks_kunjungan') > 0;
    }
    /**
     * Manajemen CRUD Obat
     */
    public function get_obat_by_id($id)
    {
        return $this->db->get_where('tbl_uks_obat', ['id_obat' => $id])->row();
    }

    public function tambah_obat($data)
    {
        return $this->db->insert('tbl_uks_obat', $data);
    }

    public function update_obat($id, $data)
    {
        $this->db->where('id_obat', $id);
        return $this->db->update('tbl_uks_obat', $data);
    }

    public function hapus_obat($id)
    {
        // Cek apakah ada riwayat penggunaan obat ini
        $count = $this->db->where('id_obat', $id)->count_all_results('tbl_uks_pemberian_obat');
        if ($count > 0)
            return false;

        $this->db->where('id_obat', $id);
        return $this->db->delete('tbl_uks_obat');
    }

    /**
     * Manajemen Stok Batch
     */
    public function tambah_batch($data)
    {
        return $this->db->insert('tbl_uks_stok_batch', $data);
    }

    public function get_all_batches()
    {
        $this->db->select('sb.*, o.nama_obat');
        $this->db->from('tbl_uks_stok_batch sb');
        $this->db->join('tbl_uks_obat o', 'o.id_obat = sb.id_obat');
        $this->db->order_by('sb.tgl_kadaluarsa', 'ASC');
        return $this->db->get()->result();
    }
}
