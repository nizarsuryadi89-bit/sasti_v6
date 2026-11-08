<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Emoney_model extends CI_Model {
    
    /**
     * Get saldo emoney siswa berdasarkan NIM
     */
    public function get_saldo($nim) {
        try {
            // Cek apakah tabel ada
            if (!$this->db->table_exists('tbl_emoney_saldo')) {
                return (object)['saldo' => 0.00];
            }
            
            $this->db->where('nim', $nim);
            $query = $this->db->get('tbl_emoney_saldo');
            
            if ($query->num_rows() > 0) {
                return $query->row();
            } else {
                // Jika belum ada, buat saldo baru dengan nilai 0
                $this->create_saldo($nim);
                return (object)['saldo' => 0.00];
            }
        } catch (Exception $e) {
            // Jika ada error (misalnya tabel belum dibuat), return saldo 0
            return (object)['saldo' => 0.00];
        }
    }
    
    /**
     * Create saldo baru untuk siswa
     */
    public function create_saldo($nim, $saldo_awal = 0.00) {
        $data = array(
            'nim' => $nim,
            'saldo' => $saldo_awal
        );
        return $this->db->insert('tbl_emoney_saldo', $data);
    }
    
    /**
     * Update saldo emoney
     */
    public function update_saldo($nim, $saldo) {
        $this->db->where('nim', $nim);
        return $this->db->update('tbl_emoney_saldo', array('saldo' => $saldo));
    }
    
    /**
     * Tambah saldo (topup)
     */
    public function topup($nim, $jumlah, $keterangan = 'Top up saldo') {
        $this->db->trans_start();
        
        // Get saldo saat ini
        $saldo_data = $this->get_saldo($nim);
        $saldo_sebelum = (float)$saldo_data->saldo;
        $saldo_sesudah = $saldo_sebelum + (float)$jumlah;
        
        // Update saldo
        $this->update_saldo($nim, $saldo_sesudah);
        
        // Simpan transaksi
        $transaksi = array(
            'nim' => $nim,
            'jenis' => 'topup',
            'jumlah' => $jumlah,
            'saldo_sebelum' => $saldo_sebelum,
            'saldo_sesudah' => $saldo_sesudah,
            'keterangan' => $keterangan
        );
        $this->db->insert('tbl_emoney_transaksi', $transaksi);
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }
    
    /**
     * Kurangi saldo (beli)
     * @param bool $use_transaction Jika true, gunakan transaction sendiri. Jika false, asumsikan transaction sudah di-handle di level atas.
     */
    public function beli($nim, $jumlah, $kantin_id = null, $keterangan = 'Pembelian di kantin', $use_transaction = true) {
        try {
            if ($use_transaction) {
                $this->db->trans_start();
            }
            
            // Get saldo saat ini
            $saldo_data = $this->get_saldo($nim);
            
            if (!$saldo_data || !isset($saldo_data->saldo)) {
                if ($use_transaction) {
                    $this->db->trans_rollback();
                }
                log_message('error', 'Gagal mendapatkan saldo untuk NIM: ' . $nim);
                return false;
            }
            
            $saldo_sebelum = (float)$saldo_data->saldo;
            
            // Cek apakah saldo cukup
            if ($saldo_sebelum < (float)$jumlah) {
                if ($use_transaction) {
                    $this->db->trans_rollback();
                }
                return false; // Saldo tidak cukup
            }
            
            $saldo_sesudah = $saldo_sebelum - (float)$jumlah;
            
            // Update saldo
            log_message('debug', 'Emoney beli: Update saldo NIM: ' . $nim . ', Saldo baru: ' . $saldo_sesudah);
            $result_update = $this->update_saldo($nim, $saldo_sesudah);
            
            if (!$result_update) {
                $db_error = $this->db->error();
                $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown error';
                log_message('error', 'Gagal update saldo untuk NIM: ' . $nim . ', Error: ' . $error_msg);
                if ($use_transaction) {
                    $this->db->trans_rollback();
                }
                return false;
            }
            
            log_message('debug', 'Emoney beli: Update saldo berhasil untuk NIM: ' . $nim);
            
            // Simpan transaksi
            $transaksi = array(
                'nim' => $nim,
                'jenis' => 'beli',
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldo_sebelum,
                'saldo_sesudah' => $saldo_sesudah,
                'kantin_id' => $kantin_id,
                'keterangan' => $keterangan
            );
            
            log_message('debug', 'Emoney beli: Insert transaksi - Data: ' . json_encode($transaksi));
            $result_insert = $this->db->insert('tbl_emoney_transaksi', $transaksi);
            
            if (!$result_insert) {
                $db_error = $this->db->error();
                $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown error';
                $error_code = isset($db_error['code']) ? $db_error['code'] : 'Unknown code';
                log_message('error', 'Gagal insert transaksi emoney - Error: ' . $error_msg . ' (Code: ' . $error_code . ') - Data: ' . json_encode($transaksi));
                if ($use_transaction) {
                    $this->db->trans_rollback();
                }
                return false;
            }
            
            log_message('debug', 'Emoney beli: Insert transaksi berhasil untuk NIM: ' . $nim);
            
            if ($use_transaction) {
                $this->db->trans_complete();
                return $this->db->trans_status();
            }
            
            return true;
        } catch (Exception $e) {
            log_message('error', 'Exception di beli(): ' . $e->getMessage());
            if ($use_transaction) {
                $this->db->trans_rollback();
            }
            return false;
        }
    }
    
    /**
     * Get riwayat transaksi siswa
     */
    public function get_riwayat_transaksi($nim, $limit = 50, $offset = 0) {
        $this->db->where('nim', $nim);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get('tbl_emoney_transaksi');
    }
    
    /**
     * Get total transaksi hari ini
     */
    public function get_total_transaksi_hari_ini($nim) {
        $this->db->select_sum('jumlah');
        $this->db->where('nim', $nim);
        $this->db->where('jenis', 'beli');
        $this->db->where('DATE(created_at)', date('Y-m-d'));
        $query = $this->db->get('tbl_emoney_transaksi');
        return $query->row()->jumlah ?? 0;
    }
    
    /**
     * Get statistik transaksi
     */
    public function get_statistik($nim, $bulan = null, $tahun = null) {
        if ($bulan === null) $bulan = date('m');
        if ($tahun === null) $tahun = date('Y');
        
        $this->db->select('jenis, SUM(jumlah) as total, COUNT(*) as jumlah_transaksi');
        $this->db->where('nim', $nim);
        $this->db->where('MONTH(created_at)', $bulan);
        $this->db->where('YEAR(created_at)', $tahun);
        $this->db->group_by('jenis');
        return $this->db->get('tbl_emoney_transaksi');
    }

    /**
     * Get riwayat topup (untuk admin/kasir)
     */
    public function get_riwayat_topup($limit = 50) {
        $this->db->select('t.*, s.nama, r.rombel_nama');
        $this->db->from('tbl_emoney_transaksi t');
        $this->db->join('tbl_siswa s', 's.nim = t.nim', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('t.jenis', 'topup');
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get();
    }
}

