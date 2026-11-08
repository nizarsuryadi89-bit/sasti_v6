<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karya_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Ambil daftar karya siswa dengan filter & join data siswa
     */
    public function get_karya_list($filters = [], $limit = 50, $offset = 0)
    {
        $this->db->select('k.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama as rombel_terbaru');
        $this->db->from('tbl_karya_siswa k');
        $this->db->join('tbl_siswa s', 'k.siswa_nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');

        if (!empty($filters['kategori'])) {
            $this->db->where('k.kategori', $filters['kategori']);
        }
        if (!empty($filters['rombel_id'])) {
            $this->db->where('k.rombel_id', $filters['rombel_id']);
        }
        if (!empty($filters['tahun_id'])) {
            $this->db->where('k.tahun_id', $filters['tahun_id']);
        }
        if (!empty($filters['siswa_nim'])) {
            $this->db->where('k.siswa_nim', $filters['siswa_nim']);
        }
        if (!empty($filters['guru_nip'])) {
            $this->db->where('k.guru_nip', $filters['guru_nip']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('k.status', $filters['status']);
        }
        if (!empty($filters['featured'])) {
            $this->db->where('k.status', 'featured');
        }
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $this->db->group_start();
            $this->db->like('k.judul_karya', $s);
            $this->db->or_like('k.deskripsi', $s);
            $this->db->or_like('s.nama', $s);
            $this->db->or_like('k.siswa_nim', $s);
            $this->db->or_like('k.mapel_nama', $s);
            $this->db->or_like('k.guru_nama', $s);
            $this->db->group_end();
        }

        $this->db->order_by('k.created_at', 'DESC');
        if ($limit > 0) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Hitung total karya berdasarkan filter
     */
    public function count_karya($filters = [])
    {
        $this->db->from('tbl_karya_siswa k');
        $this->db->join('tbl_siswa s', 'k.siswa_nim = s.nim', 'left');

        if (!empty($filters['kategori'])) {
            $this->db->where('k.kategori', $filters['kategori']);
        }
        if (!empty($filters['rombel_id'])) {
            $this->db->where('k.rombel_id', $filters['rombel_id']);
        }
        if (!empty($filters['tahun_id'])) {
            $this->db->where('k.tahun_id', $filters['tahun_id']);
        }
        if (!empty($filters['siswa_nim'])) {
            $this->db->where('k.siswa_nim', $filters['siswa_nim']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('k.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $this->db->group_start();
            $this->db->like('k.judul_karya', $s);
            $this->db->or_like('k.deskripsi', $s);
            $this->db->or_like('s.nama', $s);
            $this->db->or_like('k.siswa_nim', $s);
            $this->db->or_like('k.mapel_nama', $s);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    /**
     * Ambil 1 karya by ID
     */
    public function get_karya_by_id($id)
    {
        $this->db->select('k.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama as rombel_terbaru');
        $this->db->from('tbl_karya_siswa k');
        $this->db->join('tbl_siswa s', 'k.siswa_nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('k.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Ambil karya by materi_respon_id
     */
    public function get_karya_by_materi_respon($materi_respon_id)
    {
        return $this->db->get_where('tbl_karya_siswa', ['materi_respon_id' => $materi_respon_id])->row();
    }

    /**
     * Ambil array ID respon yang sudah diinventarisasi pada suatu materi
     */
    public function get_curated_respon_ids_by_materi($materi_id)
    {
        $this->db->select('materi_respon_id');
        $this->db->from('tbl_karya_siswa');
        $this->db->where('materi_id', $materi_id);
        $this->db->where('materi_respon_id IS NOT NULL');
        $res = $this->db->get()->result();

        $ids = [];
        foreach ($res as $r) {
            $ids[] = (int)$r->materi_respon_id;
        }
        return $ids;
    }

    /**
     * Simpan respon materi siswa ke inventaris karya siswa
     */
    public function simpan_karya_dari_respon($materi_respon_id, $custom_data = [])
    {
        // 1. Ambil data respon
        $this->db->select('mr.*, m.judul as judul_materi, m.deskripsi as deskripsi_materi, m.jadwal_id, j.mapel_id, j.rombel_id, j.guru_id, mp.nama_mapel, rom.rombel_nama, rom.tahun_id, g.guru_nip, g.guru_namalengkap');
        $this->db->from('tbl_materi_respon mr');
        $this->db->join('tbl_materi m', 'mr.materi_id = m.id', 'left');
        $this->db->join('tbl_jadwal j', 'm.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel mp', 'j.mapel_id = mp.id', 'left');
        $this->db->join('tbl_rombel rom', 'j.rombel_id = rom.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('mr.id', $materi_respon_id);
        $data_respon = $this->db->get()->row();

        if (!$data_respon) {
            return ['status' => false, 'message' => 'Data respon tugas tidak ditemukan'];
        }

        // 2. Ekstrak link eksternal jika ada di teks jawaban
        $link_eksternal = null;
        if (preg_match('/(https?:\/\/[^\s<>]+)/i', $data_respon->jawaban, $match)) {
            $link_eksternal = $match[0];
        }

        // 3. Tentukan tipe sumber
        $has_file = !empty($data_respon->file_respon);
        $has_link = !empty($link_eksternal);
        if ($has_file && $has_link) {
            $tipe_sumber = 'kombinasi';
        } elseif ($has_file) {
            $tipe_sumber = 'file_upload';
        } elseif ($has_link) {
            $tipe_sumber = 'link_eksternal';
        } else {
            $tipe_sumber = 'teks';
        }

        // 4. Data insert/update
        $kategori = !empty($custom_data['kategori']) ? $custom_data['kategori'] : 'proyek_tugas';
        $judul_karya = !empty($custom_data['judul_karya']) ? $custom_data['judul_karya'] : $data_respon->judul_materi;
        $deskripsi = !empty($custom_data['deskripsi']) ? $custom_data['deskripsi'] : $data_respon->jawaban;
        $status = !empty($custom_data['status']) ? $custom_data['status'] : 'approved';
        $visibilitas = !empty($custom_data['visibilitas']) ? $custom_data['visibilitas'] : 'publik';

        $payload = [
            'materi_respon_id' => $materi_respon_id,
            'materi_id'        => $data_respon->materi_id,
            'siswa_nim'        => $data_respon->siswa_nim,
            'judul_karya'      => $judul_karya,
            'deskripsi'        => $deskripsi,
            'kategori'         => $kategori,
            'tipe_sumber'      => $tipe_sumber,
            'file_karya'       => $data_respon->file_respon,
            'link_eksternal'   => $link_eksternal,
            'mapel_nama'       => $data_respon->nama_mapel,
            'guru_nip'         => $data_respon->guru_nip,
            'guru_nama'        => $data_respon->guru_namalengkap,
            'rombel_id'        => $data_respon->rombel_id,
            'rombel_nama'      => $data_respon->rombel_nama,
            'tahun_id'         => $data_respon->tahun_id,
            'skor'             => $data_respon->skor,
            'feedback'         => $data_respon->feedback,
            'status'           => $status,
            'visibilitas'      => $visibilitas,
        ];

        // Cek apakah sudah pernah ada
        $exists = $this->db->get_where('tbl_karya_siswa', ['materi_respon_id' => $materi_respon_id])->row();
        if ($exists) {
            $this->db->where('id', $exists->id);
            $this->db->update('tbl_karya_siswa', $payload);
            $karya_id = $exists->id;
        } else {
            $this->db->insert('tbl_karya_siswa', $payload);
            $karya_id = $this->db->insert_id();
        }

        return [
            'status'   => true,
            'karya_id' => $karya_id,
            'message'  => 'Karya siswa berhasil diinventarisasi!'
        ];
    }

    /**
     * Hapus karya dari inventaris berdasarkan materi_respon_id
     */
    public function hapus_karya_by_respon($materi_respon_id)
    {
        return $this->db->delete('tbl_karya_siswa', ['materi_respon_id' => $materi_respon_id]);
    }

    /**
     * Hapus karya dari inventaris berdasarkan ID karya
     */
    public function hapus_karya($karya_id)
    {
        return $this->db->delete('tbl_karya_siswa', ['id' => $karya_id]);
    }

    /**
     * Ambil daftar materi yang memiliki respon untuk keperluan tarik massal
     */
    public function get_materi_list_with_respon($guru_id = null, $mapel_id = null, $rombel_id = null)
    {
        $this->db->select('m.id, m.judul, m.created_at, mp.nama_mapel, rom.rombel_nama, g.guru_namalengkap,
            COUNT(mr.id) as total_respon,
            SUM(CASE WHEN mr.file_respon IS NOT NULL AND mr.file_respon != "" THEN 1 ELSE 0 END) as total_file,
            SUM(CASE WHEN mr.jawaban LIKE "%http%" THEN 1 ELSE 0 END) as total_link,
            (SELECT COUNT(*) FROM tbl_karya_siswa ks WHERE ks.materi_id = m.id) as total_terkurasi
        ');
        $this->db->from('tbl_materi m');
        $this->db->join('tbl_jadwal j', 'm.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel mp', 'j.mapel_id = mp.id', 'left');
        $this->db->join('tbl_rombel rom', 'j.rombel_id = rom.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->join('tbl_materi_respon mr', 'm.id = mr.materi_id', 'inner');

        if ($guru_id) {
            $this->db->where('j.guru_id', $guru_id);
        }
        if ($mapel_id) {
            $this->db->where('j.mapel_id', $mapel_id);
        }
        if ($rombel_id) {
            $this->db->where('j.rombel_id', $rombel_id);
        }

        $this->db->group_by('m.id');
        $this->db->order_by('m.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Ambil respon kandidat karya dari suatu materi beserta status kurasinya
     */
    public function get_respon_candidates_by_materi($materi_id)
    {
        $this->db->select('mr.*, s.nama as nama_siswa, s.foto as foto_siswa, rom.rombel_nama, ks.id as karya_id, ks.kategori, ks.status as karya_status');
        $this->db->from('tbl_materi_respon mr');
        $this->db->join('tbl_siswa s', 'mr.siswa_nim = s.nim', 'left');
        $this->db->join('tbl_rombel rom', 's.rombel_id = rom.rombel_id', 'left');
        $this->db->join('tbl_karya_siswa ks', 'mr.id = ks.materi_respon_id', 'left');
        $this->db->where('mr.materi_id', $materi_id);
        $this->db->order_by('mr.skor', 'DESC');
        $this->db->order_by('mr.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Import massal respon materi ke inventaris karya
     */
    public function bulk_import_from_materi($materi_id, $respon_ids = [], $kategori = 'proyek_tugas')
    {
        if (empty($respon_ids)) {
            return ['status' => false, 'message' => 'Tidak ada respon siswa yang dipilih'];
        }

        $success_count = 0;
        foreach ($respon_ids as $rid) {
            $res = $this->simpan_karya_dari_respon($rid, ['kategori' => $kategori]);
            if ($res['status']) {
                $success_count++;
            }
        }

        return [
            'status' => true,
            'count'  => $success_count,
            'message' => "Berhasil menginventarisasi {$success_count} karya siswa!"
        ];
    }
}
