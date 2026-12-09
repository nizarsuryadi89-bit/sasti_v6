<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekskul_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        // Cek dan tambahkan kolom status & tanggal_daftar jika belum ada untuk fitur pendaftaran ekskul
        if ($this->db->table_exists('tbl_ekskul_rombel')) {
            if (!$this->db->field_exists('status', 'tbl_ekskul_rombel')) {
                $this->db->query("ALTER TABLE tbl_ekskul_rombel ADD COLUMN status ENUM('pending', 'approved') DEFAULT 'approved'");
            }
            if (!$this->db->field_exists('tanggal_daftar', 'tbl_ekskul_rombel')) {
                $this->db->query("ALTER TABLE tbl_ekskul_rombel ADD COLUMN tanggal_daftar DATETIME NULL DEFAULT CURRENT_TIMESTAMP");
            }
            // Pastikan jabatan_id memiliki default 'Anggota'
            @$this->db->query("ALTER TABLE tbl_ekskul_rombel MODIFY COLUMN jabatan_id VARCHAR(30) NOT NULL DEFAULT 'Anggota'");
        }
        // Cek dan buat tabel tbl_ekskul_prestasi jika belum ada
        if (!$this->db->table_exists('tbl_ekskul_prestasi')) {
            $this->db->query("
                CREATE TABLE tbl_ekskul_prestasi (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    ekskul_id INT NOT NULL,
                    prestasi_nama VARCHAR(255) NOT NULL,
                    tahun VARCHAR(4) NOT NULL,
                    tingkat VARCHAR(100) NOT NULL,
                    deskripsi TEXT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }

        // Pastikan kolom foto_kegiatan di tbl_ekskul_lpj bertipe TEXT agar muat hingga 6 foto / JSON array
        if ($this->db->table_exists('tbl_ekskul_lpj')) {
            @$this->db->query("ALTER TABLE `tbl_ekskul_lpj` MODIFY `foto_kegiatan` TEXT NULL");
        }
    }
    public function get_all_ekskul($guru_id = null) {
        $this->db->select("
            tbl_ekskul.*,
            tbl_pelatih.nama_pelatih,
            tbl_guru.guru_namalengkap,
            tbl_guru.foto as guru_foto,
            (SELECT COUNT(DISTINCT er.nis) 
             FROM tbl_ekskul_rombel er
             JOIN tbl_siswa s ON s.nim = er.nis
             JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
             JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
             WHERE er.ekskul_id = tbl_ekskul.ekskul_id
               AND s.status = '1'
               AND LOWER(TRIM(ta.status)) = 'aktif') as jumlah_anggota,
            (SELECT COUNT(*) FROM tbl_ekskul_prestasi WHERE tbl_ekskul_prestasi.ekskul_id = tbl_ekskul.ekskul_id) as jumlah_prestasi,
            (SELECT COUNT(*) FROM tbl_ekskul_proker WHERE tbl_ekskul_proker.ekskul_id = tbl_ekskul.ekskul_id) as jumlah_proker,
            (SELECT COUNT(*) FROM tbl_ekskul_anggaran WHERE tbl_ekskul_anggaran.ekskul_id = tbl_ekskul.ekskul_id) as jumlah_rab
        ", FALSE);
        $this->db->join('tbl_pelatih', 'tbl_pelatih.pelatih_id = tbl_ekskul.pelatih', 'left');
        $this->db->join('tbl_guru', 'tbl_guru.guru_id = tbl_ekskul.pembina_1', 'left');
        
        if ($guru_id !== null) {
            $this->db->where('tbl_ekskul.pembina_1', $guru_id);
        }
        
        $this->db->group_by('tbl_ekskul.ekskul_id');
        return $this->db->get('tbl_ekskul');
    }

    public function get_ekskul_by_id($ekskul_id) {
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->join('tbl_pelatih', 'tbl_pelatih.pelatih_id = tbl_ekskul.pelatih','left');
        $this->db->join('tbl_guru', 'tbl_guru.guru_id = tbl_ekskul.pembina_1', 'left');
        return $this->db->get('tbl_ekskul');
    }

    public function get_anggota_by_ekskul($ekskul_id) {
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama, tbl_ekskul_rombel.status as ekskul_status, tbl_ekskul_rombel.jabatan_id');
        $this->db->from('tbl_ekskul_rombel');
        $this->db->where('tbl_ekskul_rombel.ekskul_id', $ekskul_id);
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_ekskul_rombel.nis');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_tahunajaran.tahun_id = tbl_rombel.tahun_id');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('LOWER(TRIM(tbl_tahunajaran.status))', 'aktif');
        $this->db->order_by('tbl_rombel.rombel_nama', 'asc');
        $this->db->order_by('tbl_siswa.nama', 'asc');
        return $this->db->get();
    }

    /**
     * Get ekskul yang sudah didaftar oleh siswa
     */
    public function get_ekskul_by_siswa($nim) {
        $this->db->select('tbl_ekskul_rombel.*, tbl_ekskul.ekskul_nama, tbl_ekskul.deskripsi, tbl_ekskul.ketua_nis, tbl_ekskul.wakil_nis, tbl_ekskul.sekretaris_nis, tbl_ekskul.bendahara_nis, tbl_ekskul.logo, tbl_ekskul.is_locked, tbl_guru.guru_namalengkap as pembina');
        $this->db->from('tbl_ekskul_rombel');
        $this->db->join('tbl_ekskul', 'tbl_ekskul.ekskul_id = tbl_ekskul_rombel.ekskul_id');
        $this->db->join('tbl_guru', 'tbl_guru.guru_id = tbl_ekskul.pembina_1', 'left');
        $this->db->where('tbl_ekskul_rombel.nis', $nim);
        $this->db->order_by('tbl_ekskul.ekskul_nama', 'asc');
        return $this->db->get();
    }

    /**
     * Count jumlah ekskul yang sudah didaftar siswa
     */
    public function count_ekskul_siswa($nim) {
        $this->db->where('nis', $nim);
        return $this->db->count_all_results('tbl_ekskul_rombel');
    }

    /**
     * Cek apakah siswa sudah terdaftar di ekskul tertentu
     */
    public function is_siswa_terdaftar($nim, $ekskul_id) {
        $this->db->where('nis', $nim);
        $this->db->where('ekskul_id', $ekskul_id);
        return $this->db->get('tbl_ekskul_rombel')->num_rows() > 0;
    }

    /**
     * Daftar siswa ke ekskul
     */
    public function daftar_ekskul($data) {
        return $this->db->insert('tbl_ekskul_rombel', $data);
    }

    /**
     * Hapus pendaftaran ekskul siswa
     */
    public function hapus_pendaftaran($nim, $ekskul_id) {
        $this->db->where('nis', $nim);
        $this->db->where('ekskul_id', $ekskul_id);
        return $this->db->delete('tbl_ekskul_rombel');
    }

    /**
     * Setujui pendaftaran anggota (ubah status jadi approved)
     */
    public function approve_anggota($ekskul_id, $nis) {
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->where('nis', $nis);
        return $this->db->update('tbl_ekskul_rombel', ['status' => 'approved']);
    }

    /**
     * Absensi Ekskul Methods
     */
    
    /**
     * Cek apakah siswa sudah absen ekskul hari ini
     */
    public function cek_absen_ekskul($nim, $ekskul_id, $tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        $this->db->where('nim', $nim);
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->where('tanggal', $tanggal);
        return $this->db->get('tbl_absen_ekskul')->num_rows() > 0;
    }

    /**
     * Input absensi ekskul
     */
    public function input_absen_ekskul($data) {
        return $this->db->insert('tbl_absen_ekskul', $data);
    }

    /**
     * Get absensi ekskul per ekskul dan tanggal
     */
    public function get_absen_ekskul($ekskul_id, $tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        $this->db->select('ae.*, s.nama, s.nim, r.rombel_nama, e.ekskul_nama');
        $this->db->from('tbl_absen_ekskul ae');
        $this->db->join('tbl_siswa s', 's.nim = ae.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = ae.ekskul_id');
        $this->db->where('ae.ekskul_id', $ekskul_id);
        $this->db->where('ae.tanggal', $tanggal);
        $this->db->order_by('ae.waktu_absen', 'DESC');
        return $this->db->get();
    }

    /**
     * Get riwayat absensi ekskul siswa
     */
    public function get_riwayat_absen_siswa($nim) {
        $this->db->select('ae.*, e.ekskul_nama');
        $this->db->from('tbl_absen_ekskul ae');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = ae.ekskul_id');
        $this->db->where('ae.nim', $nim);
        $this->db->order_by('ae.waktu_absen', 'DESC');
        return $this->db->get();
    }

    /**
     * Get rekap kehadiran (nilai) ekskul siswa
     */
    public function get_rekap_nilai_ekskul_siswa($nim) {
        $this->db->select('e.ekskul_nama, e.ekskul_id, COUNT(ae.tanggal) as total_hadir, er.status');
        $this->db->from('tbl_ekskul_rombel er');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = er.ekskul_id');
        $this->db->join('tbl_absen_ekskul ae', 'ae.ekskul_id = er.ekskul_id AND ae.nim = er.nis', 'left');
        $this->db->where('er.nis', $nim);
        $this->db->group_by('e.ekskul_id');
        return $this->db->get();
    }

    /**
     * Get absensi ekskul siswa
     */
    public function get_absen_ekskul_siswa($nim, $ekskul_id = null, $tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        $this->db->select('ae.*, e.ekskul_nama');
        $this->db->from('tbl_absen_ekskul ae');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = ae.ekskul_id');
        $this->db->where('ae.nim', $nim);
        $this->db->where('ae.tanggal', $tanggal);
        if ($ekskul_id !== null) {
            $this->db->where('ae.ekskul_id', $ekskul_id);
        }
        $this->db->order_by('ae.waktu_absen', 'DESC');
        return $this->db->get();
    }

    /**
     * Get statistik absensi ekskul
     */
    public function get_statistik_absen_ekskul($ekskul_id, $tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        
        // Total anggota ekskul aktif di tahun ajaran aktif
        $this->db->from('tbl_ekskul_rombel er');
        $this->db->join('tbl_siswa s', 's.nim = er.nis');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
        $this->db->where('er.ekskul_id', $ekskul_id);
        $this->db->where('s.status', '1');
        $this->db->where('LOWER(TRIM(ta.status))', 'aktif');
        $total_anggota = $this->db->count_all_results();
        
        // Total yang sudah absen
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->where('tanggal', $tanggal);
        $this->db->distinct('nim');
        $sudah_absen = $this->db->count_all_results('tbl_absen_ekskul');
        
        // Belum absen
        $belum_absen = $total_anggota - $sudah_absen;
        
        return array(
            'total_anggota' => $total_anggota,
            'sudah_absen' => $sudah_absen,
            'belum_absen' => $belum_absen,
            'persentase' => $total_anggota > 0 ? round(($sudah_absen / $total_anggota) * 100, 2) : 0
        );
    }

    /**
     * Get siswa yang belum absen di ekskul tertentu
     */
    public function get_siswa_belum_absen($ekskul_id, $tanggal = null) {
        if ($tanggal === null) {
            $tanggal = date('Y-m-d');
        }
        
        // Ambil semua anggota ekskul aktif di tahun ajaran aktif
        $this->db->select('er.nis, s.nama, r.rombel_nama');
        $this->db->from('tbl_ekskul_rombel er');
        $this->db->join('tbl_siswa s', 's.nim = er.nis');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
        $this->db->where('er.ekskul_id', $ekskul_id);
        $this->db->where('s.status', '1');
        $this->db->where('LOWER(TRIM(ta.status))', 'aktif');
        $all_anggota = $this->db->get()->result();
        
        // Ambil yang sudah absen
        $this->db->select('nim');
        $this->db->from('tbl_absen_ekskul');
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->where('tanggal', $tanggal);
        $sudah_absen = $this->db->get()->result();
        $nim_sudah_absen = array_column($sudah_absen, 'nim');
        
        // Filter yang belum absen
        $belum_absen = array();
        foreach ($all_anggota as $anggota) {
            if (!in_array($anggota->nis, $nim_sudah_absen)) {
                $belum_absen[] = $anggota;
            }
        }
        
        return $belum_absen;
    }

    // ================================================================
    // SESI QR ABSENSI
    // ================================================================

    /**
     * Buka sesi absensi QR baru
     */
    public function buka_sesi($data) {
        $this->db->insert('tbl_sesi_ekskul', $data);
        return $this->db->insert_id();
    }

    /**
     * Get sesi berdasarkan token hash (dipakai saat siswa scan QR)
     */
    public function get_sesi_by_token($token_hash) {
        $this->db->select('ts.*, e.ekskul_nama');
        $this->db->from('tbl_sesi_ekskul ts');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = ts.ekskul_id');
        $this->db->where('ts.token', $token_hash);
        return $this->db->get()->row();
    }

    /**
     * Get sesi berdasarkan sesi_id
     */
    public function get_sesi_by_id($sesi_id) {
        $this->db->select('ts.*, e.ekskul_nama');
        $this->db->from('tbl_sesi_ekskul ts');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = ts.ekskul_id');
        $this->db->where('ts.sesi_id', $sesi_id);
        return $this->db->get()->row();
    }

    /**
     * Tutup sesi (set status = tutup)
     */
    public function tutup_sesi($sesi_id) {
        $this->db->where('sesi_id', $sesi_id);
        return $this->db->update('tbl_sesi_ekskul', array('status' => 'tutup'));
    }

    /**
     * Get sesi aktif yang sedang berjalan untuk ekskul tertentu
     */
    public function get_sesi_aktif_ekskul($ekskul_id) {
        $this->db->select('ts.*, e.ekskul_nama');
        $this->db->from('tbl_sesi_ekskul ts');
        $this->db->join('tbl_ekskul e', 'e.ekskul_id = ts.ekskul_id');
        $this->db->where('ts.ekskul_id', $ekskul_id);
        $this->db->where('ts.status', 'aktif');
        $this->db->where('ts.waktu_tutup >', date('Y-m-d H:i:s'));
        $this->db->order_by('ts.waktu_buka', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    /**
     * Tambah data ekskul baru
     */
    public function insert_ekskul($data) {
        return $this->db->insert('tbl_ekskul', $data);
    }

    /**
     * Update data ekskul
     */
    public function update_ekskul($ekskul_id, $data) {
        $this->db->where('ekskul_id', $ekskul_id);
        return $this->db->update('tbl_ekskul', $data);
    }

    /**
     * Hapus data ekskul beserta relasinya
     */
    public function delete_ekskul($ekskul_id) {
        $this->db->trans_start();
        
        // Hapus relasi rombel siswa ekskul
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->delete('tbl_ekskul_rombel');
        
        // Hapus relasi sesi QR
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->delete('tbl_sesi_ekskul');
        
        // Hapus relasi absensi
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->delete('tbl_absen_ekskul');
        
        // Hapus prestasi ekskul
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->delete('tbl_ekskul_prestasi');
        
        // Hapus data utama ekskul
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->delete('tbl_ekskul');
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Get list prestasi berdasarkan ekskul_id
     */
    public function get_prestasi_by_ekskul($ekskul_id) {
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->order_by('tahun', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_ekskul_prestasi');
    }

    /**
     * Tambah data prestasi ekskul
     */
    public function insert_prestasi($data) {
        return $this->db->insert('tbl_ekskul_prestasi', $data);
    }

    /**
     * Hapus data prestasi ekskul
     */
    public function delete_prestasi($prestasi_id) {
        $this->db->where('id', $prestasi_id);
        return $this->db->delete('tbl_ekskul_prestasi');
    }

    /**
     * Get data prestasi berdasarkan id
     */
    public function get_prestasi_by_id($prestasi_id) {
        $this->db->where('id', $prestasi_id);
        return $this->db->get('tbl_ekskul_prestasi');
    }

    /**
     * Get list program kerja berdasarkan ekskul_id
     */
    public function get_proker_by_ekskul($ekskul_id) {
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->order_by('tanggal_pelaksanaan', 'ASC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_ekskul_proker');
    }

    /**
     * Get program kerja berdasarkan ID
     */
    public function get_proker_by_id($proker_id) {
        $this->db->where('id', $proker_id);
        return $this->db->get('tbl_ekskul_proker');
    }

    /**
     * Update data program kerja ekskul
     */
    public function update_proker($proker_id, $data) {
        $this->db->where('id', $proker_id);
        return $this->db->update('tbl_ekskul_proker', $data);
    }

    /**
     * Tambah data program kerja ekskul
     */
    public function insert_proker($data) {
        return $this->db->insert('tbl_ekskul_proker', $data);
    }

    /**
     * Hapus data program kerja ekskul
     */
    public function delete_proker($proker_id) {
        $this->db->where('id', $proker_id);
        return $this->db->delete('tbl_ekskul_proker');
    }

    /**
     * Get list anggaran berdasarkan ekskul_id
     */
    public function get_anggaran_by_ekskul($ekskul_id) {
        $this->db->select('a.*, p.judul_proker, p.tanggal_pelaksanaan');
        $this->db->from('tbl_ekskul_anggaran a');
        $this->db->join('tbl_ekskul_proker p', 'p.id = a.proker_id', 'left');
        $this->db->where('a.ekskul_id', $ekskul_id);
        $this->db->order_by('a.created_at', 'DESC');
        return $this->db->get();
    }

    /**
     * Tambah pengajuan anggaran
     */
    public function insert_anggaran($data) {
        return $this->db->insert('tbl_ekskul_anggaran', $data);
    }

    /**
     * Get anggaran berdasarkan ID
     */
    public function get_anggaran_by_id($anggaran_id) {
        $this->db->where('id', $anggaran_id);
        return $this->db->get('tbl_ekskul_anggaran');
    }

    /**
     * Update pengajuan anggaran
     */
    public function update_anggaran($anggaran_id, $data) {
        $this->db->where('id', $anggaran_id);
        return $this->db->update('tbl_ekskul_anggaran', $data);
    }

    /**
     * Delete rincian anggaran by anggaran_id
     */
    public function delete_rincian_by_anggaran_id($anggaran_id) {
        $this->db->where('anggaran_id', $anggaran_id);
        return $this->db->delete('tbl_ekskul_anggaran_rincian');
    }

    /**
     * Hapus pengajuan anggaran
     */
    public function delete_anggaran($anggaran_id) {
        $this->db->where('id', $anggaran_id);
        $this->db->delete('tbl_ekskul_anggaran');
        
        $this->db->where('anggaran_id', $anggaran_id);
        return $this->db->delete('tbl_ekskul_anggaran_rincian');
    }

    /**
     * Get Rincian Anggaran
     */
    public function get_rincian_by_anggaran_id($anggaran_id) {
        $this->db->where('anggaran_id', $anggaran_id);
        return $this->db->get('tbl_ekskul_anggaran_rincian');
    }

    /**
     * Insert batch Rincian Anggaran
     */
    public function insert_anggaran_rincian_batch($data) {
        if (!empty($data)) {
            return $this->db->insert_batch('tbl_ekskul_anggaran_rincian', $data);
        }
        return false;
    }

    /**
     * Get list LPJ berdasarkan ekskul_id
     */
    public function get_lpj_by_ekskul($ekskul_id) {
        $this->db->select('l.*, p.judul_proker');
        $this->db->from('tbl_ekskul_lpj l');
        $this->db->join('tbl_ekskul_proker p', 'p.id = l.proker_id', 'left');
        $this->db->where('l.ekskul_id', $ekskul_id);
        $this->db->order_by('l.created_at', 'DESC');
        return $this->db->get();
    }

    /**
     * Get LPJ berdasarkan ID
     */
    public function get_lpj_by_id($lpj_id) {
        $this->db->where('id', $lpj_id);
        return $this->db->get('tbl_ekskul_lpj');
    }

    /**
     * Update data LPJ
     */
    public function update_lpj($lpj_id, $data) {
        $this->db->where('id', $lpj_id);
        return $this->db->update('tbl_ekskul_lpj', $data);
    }

    /**
     * Tambah data LPJ
     */
    public function insert_lpj($data) {
        return $this->db->insert('tbl_ekskul_lpj', $data);
    }

    /**
     * Hapus LPJ
     */
    public function delete_lpj($lpj_id) {
        $this->db->where('id', $lpj_id);
        return $this->db->delete('tbl_ekskul_lpj');
    }
}
