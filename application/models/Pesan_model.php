<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesan_model extends CI_Model {

    // Simpan pesan baru dari siswa
    public function kirim_pesan($data) {
        return $this->db->insert('tbl_pesan', $data);
    }

    // Ambil semua pesan untuk seorang siswa (Berdasarkan NIM)
    public function get_pesan_siswa($nim) {
        $this->db->select('p.*, g.guru_namalengkap as nama_guru, g.foto as foto_guru');
        $this->db->from('tbl_pesan p');
        $this->db->join('tbl_guru g', 'p.penerima_nip = g.guru_nip', 'left');
        $this->db->where('p.pengirim_nim', $nim);
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Ambil pesan masuk untuk guru (Berdasarkan NIP)
    public function get_pesan_masuk_guru($nip) {
        $this->db->select('p.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama');
        $this->db->from('tbl_pesan p');
        $this->db->join('tbl_siswa s', 'p.pengirim_nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('p.penerima_nip', $nip);
        $this->db->order_by("CASE WHEN p.status = 'unread' THEN 1 WHEN p.status = 'read' THEN 2 ELSE 3 END", "ASC");
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Hitung jumlah pesan belum dibaca untuk guru
    public function count_unread_guru($nip) {
        $this->db->where('penerima_nip', $nip);
        $this->db->where('status', 'unread');
        return $this->db->count_all_results('tbl_pesan');
    }

    // Hitung jumlah pesan sudah dibalas untuk siswa (unread by siswa)
    // Siswa tidak punya status_siswa_baca di tabel (tabel hanya punya status unread/read/replied)
    // Tapi kita bisa asumsikan pesan dengan status 'replied' perlu diperiksa siswa
    // Sebagai penyederhanaan, kita bisa hitung total pesan 'replied'
    public function count_replied_siswa($nim) {
        $this->db->where('pengirim_nim', $nim);
        $this->db->where('status', 'replied');
        return $this->db->count_all_results('tbl_pesan');
    }

    // Ambil detail satu pesan
    public function get_pesan($pesan_id) {
        return $this->db->get_where('tbl_pesan', ['pesan_id' => $pesan_id])->row();
    }

    // Guru balas pesan
    public function balas_pesan($pesan_id, $balasan) {
        $this->db->where('pesan_id', $pesan_id);
        return $this->db->update('tbl_pesan', [
            'balasan_pesan' => $balasan,
            'status' => 'replied',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    // Tandai pesan sebagai dibaca (oleh guru)
    public function tandai_dibaca($pesan_id) {
        $this->db->where('pesan_id', $pesan_id);
        $this->db->where('status', 'unread');
        return $this->db->update('tbl_pesan', ['status' => 'read']);
    }

    // Ambil daftar guru tujuan
    public function get_guru_tujuan($siswa_nim = null) {
        $this->db->select('guru_nip, guru_namalengkap, foto, guru_mapel');
        $this->db->from('tbl_guru');
        $this->db->where('status', '1');
        $this->db->order_by('guru_namalengkap', 'ASC');
        return $this->db->get()->result();
    }
}
