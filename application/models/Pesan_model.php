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

    // Ambil semua pesan (Untuk Administrator / Monitoring)
    public function get_all_pesan() {
        $this->db->select('p.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama, g.guru_namalengkap as nama_guru, g.foto as foto_guru');
        $this->db->from('tbl_pesan p');
        $this->db->join('tbl_siswa s', 'p.pengirim_nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'p.penerima_nip = g.guru_nip', 'left');
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Resolusi NIP/Username resmi pengguna yang sedang login
    public function get_user_nips($username, $guru_id = null) {
        $nips = [$username];
        if (!empty($guru_id)) {
            $g = $this->db->select('guru_nip')->get_where('tbl_guru', ['guru_id' => $guru_id])->row();
            if ($g && !empty($g->guru_nip)) {
                $nips[] = $g->guru_nip;
            }
        }
        $g2 = $this->db->select('guru_nip')->get_where('tbl_guru', ['guru_nip' => $username])->row();
        if ($g2 && !empty($g2->guru_nip)) {
            $nips[] = $g2->guru_nip;
        }
        return array_values(array_unique(array_filter($nips)));
    }

    // Ambil pesan masuk KHUSUS untuk guru/pengguna login (Berdasarkan NIP / Array NIP)
    public function get_pesan_masuk_guru($nip) {
        $this->db->select('p.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama');
        $this->db->from('tbl_pesan p');
        $this->db->join('tbl_siswa s', 'p.pengirim_nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        if (is_array($nip)) {
            $this->db->where_in('p.penerima_nip', $nip);
        } else {
            $this->db->where('p.penerima_nip', $nip);
        }
        $this->db->order_by("CASE WHEN p.status = 'unread' THEN 1 WHEN p.status = 'read' THEN 2 ELSE 3 END", "ASC");
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Hitung jumlah pesan belum dibaca khusus guru login
    public function count_unread_guru($nip) {
        if (is_array($nip)) {
            $this->db->where_in('penerima_nip', $nip);
        } else {
            $this->db->where('penerima_nip', $nip);
        }
        $this->db->where('status', 'unread');
        return $this->db->count_all_results('tbl_pesan');
    }

    // Hitung jumlah pesan sudah dibaca (belum dibalas) khusus guru login
    public function count_read_guru($nip) {
        if (is_array($nip)) {
            $this->db->where_in('penerima_nip', $nip);
        } else {
            $this->db->where('penerima_nip', $nip);
        }
        $this->db->where('status', 'read');
        return $this->db->count_all_results('tbl_pesan');
    }

    // Hitung jumlah pesan sudah dibalas khusus guru login
    public function count_replied_guru($nip) {
        if (is_array($nip)) {
            $this->db->where_in('penerima_nip', $nip);
        } else {
            $this->db->where('penerima_nip', $nip);
        }
        $this->db->where('status', 'replied');
        return $this->db->count_all_results('tbl_pesan');
    }

    // Hitung jumlah pesan sudah dibalas untuk siswa (unread by siswa)
    public function count_replied_siswa($nim) {
        $this->db->where('pengirim_nim', $nim);
        $this->db->where('status', 'replied');
        return $this->db->count_all_results('tbl_pesan');
    }

    // Hitung pesan belum dibaca untuk navbar notification (HANYA untuk user yg sedang login)
    public function count_unread_navbar($username, $level = 'guru', $guru_id = null) {
        if ($level === 'siswa') {
            return $this->count_replied_siswa($username);
        } else {
            $nips = $this->get_user_nips($username, $guru_id);
            return $this->count_unread_guru($nips);
        }
    }

    // Ambil pesan terbaru untuk dropdown notifikasi navbar (HANYA untuk user yg sedang login, maks limit)
    public function get_recent_pesan_navbar($username, $level = 'guru', $limit = 5, $guru_id = null) {
        if ($level === 'siswa') {
            $this->db->select('p.*, g.guru_namalengkap as sender_name, g.foto as sender_foto, "Guru" as sender_badge');
            $this->db->from('tbl_pesan p');
            $this->db->join('tbl_guru g', 'p.penerima_nip = g.guru_nip', 'left');
            $this->db->where('p.pengirim_nim', $username);
            $this->db->order_by("CASE WHEN p.status = 'replied' THEN 1 ELSE 2 END", "ASC");
            $this->db->order_by('p.updated_at', 'DESC');
            $this->db->order_by('p.created_at', 'DESC');
            $this->db->limit($limit);
            return $this->db->get()->result();
        } else {
            $nips = $this->get_user_nips($username, $guru_id);
            $this->db->select('p.*, s.nama as sender_name, s.foto as sender_foto, r.rombel_nama as sender_badge');
            $this->db->from('tbl_pesan p');
            $this->db->join('tbl_siswa s', 'p.pengirim_nim = s.nim', 'left');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
            $this->db->where_in('p.penerima_nip', $nips);
            $this->db->order_by("CASE WHEN p.status = 'unread' THEN 1 WHEN p.status = 'read' THEN 2 ELSE 3 END", "ASC");
            $this->db->order_by('p.created_at', 'DESC');
            $this->db->limit($limit);
            return $this->db->get()->result();
        }
    }

    // Tandai semua pesan unread milik user login menjadi read
    public function tandai_semua_dibaca_user($nips) {
        if (empty($nips)) return false;
        if (is_array($nips)) {
            $this->db->where_in('penerima_nip', $nips);
        } else {
            $this->db->where('penerima_nip', $nips);
        }
        $this->db->where('status', 'unread');
        return $this->db->update('tbl_pesan', ['status' => 'read']);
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
