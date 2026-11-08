<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kantin_model extends CI_Model {
    
    /**
     * Get all barang kantin yang aktif
     */
    public function get_all_barang($kategori = null) {
        $this->db->where('status', 'aktif');
        if ($kategori) {
            $this->db->where('kategori', $kategori);
        }
        $this->db->order_by('kategori', 'ASC');
        $this->db->order_by('nama_barang', 'ASC');
        return $this->db->get('tbl_kantin_barang');
    }
    
    /**
     * Get barang by ID
     */
    public function get_barang_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('tbl_kantin_barang')->row();
    }
    
    /**
     * Get barang by ID (hanya aktif)
     */
    public function get_barang_by_id_aktif($id) {
        $this->db->where('id', $id);
        $this->db->where('status', 'aktif');
        return $this->db->get('tbl_kantin_barang')->row();
    }
    
    /**
     * Get kategori barang
     */
    public function get_kategori() {
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->where('status', 'aktif');
        $this->db->where('kategori IS NOT NULL');
        $this->db->where('kategori !=', '');
        $this->db->order_by('kategori', 'ASC');
        return $this->db->get('tbl_kantin_barang');
    }
    
    /**
     * Cek stok barang
     */
    public function cek_stok($barang_id, $jumlah) {
        $this->db->where('id', $barang_id);
        $this->db->where('status', 'aktif');
        $barang = $this->db->get('tbl_kantin_barang')->row();
        
        if (!$barang) {
            return false;
        }
        
        return $barang->stok >= $jumlah;
    }
    
    /**
     * Kurangi stok barang
     */
    public function kurangi_stok($barang_id, $jumlah) {
        $this->db->where('id', $barang_id);
        $this->db->set('stok', 'stok - ' . (int)$jumlah, FALSE);
        return $this->db->update('tbl_kantin_barang');
    }
    
    /**
     * Tambah stok barang
     */
    public function tambah_stok($barang_id, $jumlah) {
        $this->db->where('id', $barang_id);
        $this->db->set('stok', 'stok + ' . (int)$jumlah, FALSE);
        return $this->db->update('tbl_kantin_barang');
    }
    
    /**
     * Simpan transaksi pembelian
     */
    public function simpan_transaksi($data) {
        try {
            if ($this->db->insert('tbl_kantin_transaksi', $data)) {
                return $this->db->insert_id();
            }
            
            // Log error jika insert gagal
            $db_error = $this->db->error();
            if (!empty($db_error['message'])) {
                log_message('error', 'Gagal insert transaksi kantin: ' . $db_error['message'] . ' | Data: ' . json_encode($data));
            }
            
            return false;
        } catch (Exception $e) {
            log_message('error', 'Exception di simpan_transaksi: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get transaksi by ID
     */
    public function get_transaksi_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('tbl_kantin_transaksi')->row();
    }
    
    /**
     * Get transaksi by kode transaksi
     */
    public function get_transaksi_by_kode($kode) {
        $this->db->where('kode_transaksi', $kode);
        return $this->db->get('tbl_kantin_transaksi')->row();
    }
    
    /**
     * Get semua transaksi by kode transaksi
     */
    public function get_all_transaksi_by_kode($kode) {
        $this->db->where('kode_transaksi', $kode);
        $this->db->order_by('id', 'ASC');
        return $this->db->get('tbl_kantin_transaksi')->result();
    }
    
    /**
     * Generate kode transaksi
     */
    public function generate_kode_transaksi($attempt = 0) {
        $max_attempts = 10; // Mencegah infinite loop
        
        if ($attempt >= $max_attempts) {
            log_message('error', 'Gagal generate kode transaksi setelah ' . $max_attempts . ' percobaan');
            return false;
        }
        
        // Gunakan microtime untuk memastikan kode benar-benar unik
        $date = date('Ymd');
        $microtime = substr(str_replace('.', '', microtime(true)), -6); // 6 digit terakhir dari microtime
        $random = strtoupper(substr(md5(uniqid(rand(), true) . microtime(true)), 0, 4));
        $kode = 'KNT-' . $date . '-' . $microtime . $random;
        
        try {
            // Cek apakah kode sudah ada (cek langsung ke database, bahkan dalam transaction)
            $this->db->where('kode_transaksi', $kode);
            $query = $this->db->get('tbl_kantin_transaksi', 1);
            
            if ($query && $query->num_rows() > 0) {
                // Jika ada, generate ulang dengan microtime baru
                log_message('debug', 'Kode transaksi sudah ada, generate ulang: ' . $kode);
                // Reset query builder
                $this->db->reset_query();
                return $this->generate_kode_transaksi($attempt + 1);
            }
            
            // Reset query builder setelah cek
            $this->db->reset_query();
        } catch (Exception $e) {
            log_message('error', 'Error cek kode transaksi: ' . $e->getMessage());
            // Reset query builder
            $this->db->reset_query();
            // Jika error, tetap return kode yang sudah di-generate (dengan microtime, sangat kecil kemungkinan duplicate)
            return $kode;
        }
        
        return $kode;
    }
    
    /**
     * Get riwayat transaksi siswa
     */
    public function get_riwayat_transaksi($nim, $limit = 20) {
        $this->db->where('nim', $nim);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('tbl_kantin_transaksi');
    }
    
    /**
     * Get riwayat transaksi siswa dikelompokkan per hari
     */
    public function get_riwayat_per_hari($nim, $limit = 30) {
        $this->db->select('DATE(created_at) as tanggal, COUNT(DISTINCT kode_transaksi) as jumlah_transaksi, SUM(total_harga) as total_harian');
        $this->db->where('nim', $nim);
        $this->db->where('status', 'selesai');
        $this->db->group_by('DATE(created_at)');
        $this->db->order_by('tanggal', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('tbl_kantin_transaksi');
    }
    
    /**
     * Get detail transaksi per hari
     */
    public function get_detail_transaksi_per_hari($nim, $tanggal) {
        $this->db->where('nim', $nim);
        $this->db->where('DATE(created_at) =', $tanggal);
        $this->db->where('status', 'selesai');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_kantin_transaksi');
    }
    
    /**
     * Get statistik penjualan
     */
    public function get_statistik_penjualan($tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        
        $this->db->select('COUNT(*) as total_transaksi, SUM(total_harga) as total_pendapatan');
        $this->db->where('status', 'selesai');
        $this->db->where('DATE(created_at)', $tanggal);
        return $this->db->get('tbl_kantin_transaksi')->row();
    }
    
    /**
     * Get all barang (termasuk non-aktif untuk admin)
     */
    public function get_all_barang_admin($kategori = null) {
        if ($kategori) {
            $this->db->where('kategori', $kategori);
        }
        $this->db->order_by('kategori', 'ASC');
        $this->db->order_by('nama_barang', 'ASC');
        return $this->db->get('tbl_kantin_barang');
    }
    
    /**
     * Tambah barang baru
     */
    public function tambah_barang($data) {
        return $this->db->insert('tbl_kantin_barang', $data);
    }
    
    /**
     * Update barang
     */
    public function update_barang($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_kantin_barang', $data);
    }
    
    /**
     * Hapus barang (soft delete dengan mengubah status)
     */
    public function hapus_barang($id) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_kantin_barang', ['status' => 'nonaktif']);
    }
    
    /**
     * Simpan pembelian barang (tambah stok)
     */
    public function simpan_pembelian($data) {
        // Insert ke tabel pembelian (jika ada) atau langsung update stok
        // Untuk sementara, langsung update stok dan simpan log
        if (isset($data['barang_id']) && isset($data['jumlah'])) {
            // Tambah stok
            $this->tambah_stok($data['barang_id'], $data['jumlah']);
            
            // Simpan log pembelian jika ada tabel tbl_kantin_pembelian
            // Untuk sementara skip, bisa ditambahkan nanti
        }
        return true;
    }
    
    /**
     * Simpan stok opname
     */
    public function simpan_stok_opname($barang_id, $stok_fisik, $selisih, $keterangan = '') {
        $this->db->where('id', $barang_id);
        $barang = $this->db->get('tbl_kantin_barang')->row();
        
        if (!$barang) {
            return false;
        }
        
        // Update stok menjadi stok fisik
        $this->db->where('id', $barang_id);
        $this->db->update('tbl_kantin_barang', ['stok' => $stok_fisik]);
        
        // Simpan log opname jika ada tabel tbl_kantin_opname
        // Untuk sementara return true
        return true;
    }
    
    /**
     * Get semua transaksi penjualan
     */
    public function get_all_transaksi($limit = 100, $offset = 0, $tanggal = null) {
        $this->db->select('t.*, b.nama_barang, s.nama as nama_siswa');
        $this->db->from('tbl_kantin_transaksi t');
        $this->db->join('tbl_kantin_barang b', 'b.id = t.barang_id');
        $this->db->join('tbl_siswa s', 's.nim = t.nim', 'left');
        if ($tanggal) {
            $this->db->where('DATE(t.created_at)', $tanggal);
        }
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get();
    }
}

