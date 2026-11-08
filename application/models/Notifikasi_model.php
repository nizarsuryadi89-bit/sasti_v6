<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model {
    
    /**
     * Buat notifikasi absensi
     */
    public function buat_notifikasi_absen($nim, $status, $jam) {
        $judul = '';
        $pesan = '';
        
        if ($status == 'terlambat') {
            $judul = 'Absensi Terlambat';
            $pesan = "Anda melakukan absensi pada pukul {$jam}. Status: Terlambat";
        } else {
            $judul = 'Absensi Masuk';
            $pesan = "Anda melakukan absensi pada pukul {$jam}. Status: Hadir";
        }

        // Ambil data siswa untuk pesan yang lebih detail
        $siswa = $this->db->where('nim', $nim)->get('tbl_siswa')->row();
        if ($siswa) {
            $pesan = "{$siswa->nama} melakukan absensi pada pukul {$jam}. Status: " . ucfirst($status);
        }

        $data = array(
            'nim' => $nim,
            'tipe' => ($status == 'terlambat') ? 'absen_terlambat' : 'absen_masuk',
            'judul' => $judul,
            'pesan' => $pesan,
            'status' => 'unread',
            'dibaca_oleh' => 'keduanya'
        );

        return $this->db->insert('tbl_notifikasi', $data);
    }

    /**
     * Get notifikasi unread untuk siswa atau orang tua
     */
    public function get_notifikasi_unread($nim, $tipe = 'siswa') {
        $this->db->where('nim', $nim);
        $this->db->where('status', 'unread');
        
        // Filter berdasarkan siapa yang membaca
        if ($tipe == 'siswa') {
            $this->db->where_in('dibaca_oleh', array('siswa', 'keduanya'));
        } elseif ($tipe == 'ortu') {
            $this->db->where_in('dibaca_oleh', array('ortu', 'keduanya'));
        }
        
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(20);
        
        return $this->db->get('tbl_notifikasi')->result();
    }

    /**
     * Get semua notifikasi siswa
     */
    public function get_all_notifikasi($nim, $tipe = 'siswa', $limit = 50) {
        $this->db->where('nim', $nim);
        
        // Filter berdasarkan siapa yang membaca
        if ($tipe == 'siswa') {
            $this->db->where_in('dibaca_oleh', array('siswa', 'keduanya'));
        } elseif ($tipe == 'ortu') {
            $this->db->where_in('dibaca_oleh', array('ortu', 'keduanya'));
        }
        
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get('tbl_notifikasi')->result();
    }

    /**
     * Mark notifikasi sebagai read
     */
    public function mark_as_read($id, $tipe = 'siswa') {
        $notifikasi = $this->db->where('id', $id)->get('tbl_notifikasi')->row();
        
        if (!$notifikasi) {
            return false;
        }

        $update_data = array(
            'read_at' => date('Y-m-d H:i:s')
        );

        // Update status berdasarkan siapa yang membaca
        if ($tipe == 'siswa') {
            if ($notifikasi->dibaca_oleh == 'ortu') {
                $update_data['dibaca_oleh'] = 'keduanya';
                $update_data['status'] = 'read';
            } elseif ($notifikasi->dibaca_oleh == 'keduanya') {
                // Jika sudah dibaca siswa, tunggu orang tua
                $update_data['status'] = 'read';
            } else {
                $update_data['dibaca_oleh'] = 'siswa';
                $update_data['status'] = 'read';
            }
        } elseif ($tipe == 'ortu') {
            if ($notifikasi->dibaca_oleh == 'siswa') {
                $update_data['dibaca_oleh'] = 'keduanya';
                $update_data['status'] = 'read';
            } elseif ($notifikasi->dibaca_oleh == 'keduanya') {
                $update_data['status'] = 'read';
            } else {
                $update_data['dibaca_oleh'] = 'ortu';
                $update_data['status'] = 'read';
            }
        }

        $this->db->where('id', $id);
        return $this->db->update('tbl_notifikasi', $update_data);
    }

    /**
     * Mark all as read
     */
    public function mark_all_as_read($nim, $tipe = 'siswa') {
        $notifikasi_list = $this->get_notifikasi_unread($nim, $tipe);
        
        foreach ($notifikasi_list as $notif) {
            $this->mark_as_read($notif->id, $tipe);
        }
        
        return true;
    }

    /**
     * Count notifikasi unread
     */
    public function count_unread($nim, $tipe = 'siswa') {
        $this->db->where('nim', $nim);
        $this->db->where('status', 'unread');
        
        if ($tipe == 'siswa') {
            $this->db->where_in('dibaca_oleh', array('siswa', 'keduanya'));
        } elseif ($tipe == 'ortu') {
            $this->db->where_in('dibaca_oleh', array('ortu', 'keduanya'));
        }
        
        return $this->db->count_all_results('tbl_notifikasi');
    }
}

