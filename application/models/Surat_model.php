<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Surat_model extends CI_Model
{
    public function insert_izin_keluar($data)
    {
        return $this->db->insert('tbl_absen', $data);
    }

    public function get_izin_keluar()
    {
        $bulan = date('Y-m');
        $this->db->select('tbl_absen.*, tbl_siswa.nama, tbl_siswa.nim, tbl_siswa.foto, tbl_rombel.rombel_nama');
        $this->db->from('tbl_absen');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_absen.nis');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');
        $this->db->like('tbl_absen.tanggal_absen', $bulan); // hanya bulan berjalan
        $this->db->order_by('tbl_absen.id', 'DESC');
        return $this->db->get();
    }

    public function get_izin_keluar_siswa($nim)
    {
        $bulan = date('Y-m');
        $this->db->select('tbl_absen.*, tbl_siswa.nama, tbl_siswa.nim, tbl_siswa.foto, tbl_rombel.rombel_nama');
        $this->db->from('tbl_absen');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_absen.nis');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');
        $this->db->like('tbl_absen.tanggal_absen', $bulan); // hanya bulan berjalan
        $this->db->where('tbl_siswa.nim', $nim);
        $this->db->order_by('tbl_absen.id', 'DESC');
        return $this->db->get();
    }

    public function get_izin_masuk($nim)
    {
        $bulan = date('Y-m');
        $this->db->select('tbl_absen.*, tbl_siswa.nama, tbl_siswa.nim, tbl_siswa.foto, tbl_rombel.rombel_nama');
        $this->db->from('tbl_absen');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_absen.nis');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');
        $this->db->like('tbl_absen.tanggal_absen', $bulan);
        $this->db->where('tbl_siswa.nim', $nim);
        $this->db->order_by('tbl_absen.id', 'DESC');
        return $this->db->get();
    }

    public function get_rekap_izin($date = null)
    {
        $this->db->select('tbl_absen.*, tbl_rombel.rombel_nama, tbl_siswa.nim, tbl_siswa.nama');
        $this->db->from('tbl_absen');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_absen.nis');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');

        if ($date) {
            $this->db->where('tbl_absen.tanggal_absen', $date);
        }

        $this->db->order_by('tbl_absen.tanggal_absen', 'DESC');
        return $this->db->get();
    }

    public function get_izin_by_id($id)
    {
        $this->db->select('tbl_absen.*, tbl_siswa.nama, tbl_siswa.nim, tbl_rombel.rombel_nama');
        $this->db->from('tbl_absen');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_absen.nis');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');
        $this->db->where('tbl_absen.id', $id);
        return $this->db->get();
    }

    function get_izin_keluar_siswa_by_nim($nim, $tanggal, $keterangan)
    {
        $hari_ini = date('Y-m-d');
        $this->db->where('nis', $nim);
        $this->db->where('tanggal_absen', $tanggal);
        $this->db->where('keterangan_absen', $keterangan);
        return $this->db->get('tbl_absen')->row_array();
    }

    // =====================================================
    // METHOD UNTUK SISTEM PENGAJUAN IZIN DENGAN APPROVAL
    // =====================================================

    /**
     * Insert pengajuan izin baru
     */
    public function insert_pengajuan_izin($data)
    {
        return $this->db->insert('tbl_absen', $data);
    }

    /**
     * Get pengajuan izin siswa
     */
    public function get_pengajuan_izin_siswa($nim)
    {
        $this->db->select('a.*, s.nama, r.rombel_nama');
        $this->db->from('tbl_absen a');
        $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('a.nis', $nim);
        $this->db->where('a.jenis_izin IS NOT NULL'); // Hanya pengajuan izin
        $this->db->order_by('a.tanggal_pengajuan', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get semua pengajuan izin (untuk piket dan admin)
     * Dikembalikan dalam format terkelompok berdasarkan batch_id
     */
    public function get_pengajuan_izin_all($status = 'pending', $nim = null)
    {
        $this->db->select('a.*, s.nama, s.nim, s.foto, r.rombel_nama, g.guru_namalengkap as nama_piket, u.username as username_approver, u.level as level_approver');
        $this->db->from('tbl_absen a');
        $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'g.guru_nip = a.piket_nip', 'left');
        $this->db->join('users u', 'u.username = a.piket_nip', 'left');
        $this->db->where('a.jenis_izin IS NOT NULL'); // Hanya pengajuan izin

        if ($nim) {
            $this->db->where('a.nis', $nim);
        }

        if ($status != 'all') {
            $this->db->where('a.status_approval', $status);
        }

        $this->db->order_by('a.tanggal_pengajuan', 'DESC');
        $this->db->order_by('a.batch_id', 'DESC');
        $this->db->order_by('a.id', 'ASC');
        $result = $this->db->get()->result();

        // Tambahkan nama approver (admin atau piket)
        foreach ($result as $row) {
            if ($row->piket_nip) {
                if ($row->level_approver == 'administrator') {
                    $row->nama_approver = 'Administrator (' . $row->username_approver . ')';
                } elseif ($row->nama_piket) {
                    $row->nama_approver = $row->nama_piket;
                } else {
                    $row->nama_approver = $row->username_approver;
                }
            } else {
                $row->nama_approver = null;
            }
        }

        // Kelompokkan berdasarkan batch_id
        $grouped = [];
        foreach ($result as $row) {
            $key = $row->batch_id ? $row->batch_id : 'single_' . $row->id;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'batch_id' => $row->batch_id,
                    'is_batch' => !empty($row->batch_id),
                    'items' => []
                ];
            }
            $grouped[$key]['items'][] = $row;
        }

        return $grouped;
    }

    /**
     * Get pengajuan izin by batch_id
     */
    public function get_pengajuan_izin_by_batch($batch_id)
    {
        $this->db->select('a.*, s.nama, s.nim, r.rombel_nama');
        $this->db->from('tbl_absen a');
        $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('a.batch_id', $batch_id);
        $this->db->where('a.jenis_izin IS NOT NULL'); // Hanya pengajuan izin
        $this->db->order_by('s.nama', 'ASC');
        $result = $this->db->get()->result();

        // Log untuk debugging (opsional, bisa dihapus di production)
        if (empty($result)) {
            log_message('debug', 'Batch ID tidak ditemukan: ' . $batch_id);
        } else {
            log_message('debug', 'Ditemukan ' . count($result) . ' pengajuan untuk batch_id: ' . $batch_id);
        }

        return $result;
    }

    /**
     * Cek duplikat pengajuan
     */
    public function cek_pengajuan_duplikat($nim, $tanggal)
    {
        $this->db->where('nis', $nim);
        $this->db->where('tanggal_absen', $tanggal);
        $this->db->where('jenis_izin IS NOT NULL');
        $this->db->where('status_approval', 'pending');
        return $this->db->get('tbl_absen')->num_rows() > 0;
    }

    /**
     * Update pengajuan izin
     */
    public function update_pengajuan_izin($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_absen', $data);
    }

    /**
     * Get pengajuan izin by ID
     */
    public function get_pengajuan_izin_by_id($id)
    {
        $this->db->select('a.*, s.nama, s.nim, r.rombel_nama');
        $this->db->from('tbl_absen a');
        $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('a.id', $id);
        $this->db->where('a.jenis_izin IS NOT NULL'); // Hanya pengajuan izin
        return $this->db->get()->row();
    }

    /**
     * Get absen by batch_id (for direct entries)
     */
    public function get_absen_by_batch($batch_id)
    {
        $this->db->select('a.*, s.nama, s.nim, r.rombel_nama');
        $this->db->from('tbl_absen a');
        $this->db->join('tbl_siswa s', 's.nim = a.nis', 'left');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('a.batch_id', $batch_id);
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }
}
