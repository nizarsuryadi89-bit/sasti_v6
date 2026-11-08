<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Web_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->ensure_table_komentar_exist();
    }

    // ==========================================
    // PROFIL SEKOLAH & PENGATURAN UMUM WEB
    // ==========================================
    public function get_profil()
    {
        $profil = $this->db->get_where('tbl_web_profil', ['id' => 1])->row();
        if (!$profil) {
            $this->db->insert('tbl_web_profil', [
                'id' => 1,
                'nama_kepsek' => 'Dra. Hj. Wiwin Widaniawati, M.Pd',
                'nip_kepsek' => '19691030 199303 2 004',
                'foto_kepsek' => 'assets/web/kepsek.png',
                'running_text' => 'Selamat Datang di Website Resmi SMAN 4 Tasikmalaya - Patas Teratas Patas Berkualitas',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $profil = $this->db->get_where('tbl_web_profil', ['id' => 1])->row();
        }
        return $profil;
    }

    public function update_profil($data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', 1);
        return $this->db->update('tbl_web_profil', $data);
    }

    // ==========================================
    // BANNER / SLIDER
    // ==========================================
    public function get_banners($status = 'aktif')
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_banner')->result();
    }

    public function get_all_banners()
    {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_banner')->result();
    }

    public function get_banner($id)
    {
        return $this->db->get_where('tbl_web_banner', ['id' => $id])->row();
    }

    public function insert_banner($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('tbl_web_banner', $data);
    }

    public function update_banner($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_banner', $data);
    }

    public function delete_banner($id)
    {
        return $this->db->delete('tbl_web_banner', ['id' => $id]);
    }

    // ==========================================
    // BERITA & ARTIKEL
    // ==========================================
    public function get_berita($limit = 6, $kategori = null, $offset = 0)
    {
        $this->db->where('status', 'publish');
        if (!empty($kategori) && $kategori !== 'Semua') {
            $this->db->where('kategori', $kategori);
        }
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id', 'DESC');
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get('tbl_web_berita')->result();
    }

    public function get_all_berita()
    {
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_web_berita')->result();
    }

    public function get_berita_by_slug($slug)
    {
        return $this->db->get_where('tbl_web_berita', ['slug' => $slug])->row();
    }

    public function get_berita_by_id($id)
    {
        return $this->db->get_where('tbl_web_berita', ['id' => $id])->row();
    }

    public function increment_berita_views($id)
    {
        $this->db->set('dibaca', 'dibaca + 1', FALSE);
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_berita');
    }

    public function insert_berita($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('tbl_web_berita', $data);
    }

    public function update_berita($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_berita', $data);
    }

    public function delete_berita($id)
    {
        return $this->db->delete('tbl_web_berita', ['id' => $id]);
    }

    // ==========================================
    // AGENDA KEGIATAN
    // ==========================================
    public function get_agenda($limit = 5, $only_active = true)
    {
        if ($only_active) {
            $this->db->where('status', 'aktif');
        }
        $this->db->order_by('tanggal_mulai', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('tbl_web_agenda')->result();
    }

    public function get_all_agenda()
    {
        $this->db->order_by('tanggal_mulai', 'DESC');
        return $this->db->get('tbl_web_agenda')->result();
    }

    public function get_agenda_by_id($id)
    {
        return $this->db->get_where('tbl_web_agenda', ['id' => $id])->row();
    }

    public function insert_agenda($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('tbl_web_agenda', $data);
    }

    public function update_agenda($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_agenda', $data);
    }

    public function delete_agenda($id)
    {
        return $this->db->delete('tbl_web_agenda', ['id' => $id]);
    }

    // ==========================================
    // FASILITAS SEKOLAH
    // ==========================================
    public function get_fasilitas($status = 'aktif')
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_fasilitas')->result();
    }

    public function get_all_fasilitas()
    {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_fasilitas')->result();
    }

    public function get_fasilitas_by_id($id)
    {
        return $this->db->get_where('tbl_web_fasilitas', ['id' => $id])->row();
    }

    public function insert_fasilitas($data)
    {
        return $this->db->insert('tbl_web_fasilitas', $data);
    }

    public function update_fasilitas($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_fasilitas', $data);
    }

    public function delete_fasilitas($id)
    {
        return $this->db->delete('tbl_web_fasilitas', ['id' => $id]);
    }

    // ==========================================
    // PRESTASI
    // ==========================================
    public function get_prestasi($status = 'aktif')
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_prestasi')->result();
    }

    public function get_all_prestasi()
    {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_prestasi')->result();
    }

    public function get_prestasi_by_id($id)
    {
        return $this->db->get_where('tbl_web_prestasi', ['id' => $id])->row();
    }

    public function insert_prestasi($data)
    {
        return $this->db->insert('tbl_web_prestasi', $data);
    }

    public function update_prestasi($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_prestasi', $data);
    }

    public function delete_prestasi($id)
    {
        return $this->db->delete('tbl_web_prestasi', ['id' => $id]);
    }

    // ==========================================
    // VIDEO YOUTUBE
    // ==========================================
    public function get_videos($status = 'aktif')
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_video')->result();
    }

    public function get_all_videos()
    {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('tbl_web_video')->result();
    }

    public function get_video_by_id($id)
    {
        return $this->db->get_where('tbl_web_video', ['id' => $id])->row();
    }

    public function insert_video($data)
    {
        return $this->db->insert('tbl_web_video', $data);
    }

    public function update_video($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_video', $data);
    }

    public function delete_video($id)
    {
        return $this->db->delete('tbl_web_video', ['id' => $id]);
    }

    // ==========================================
    // DATA INTEGRASI DARI SASTI (GURU, SISWA, PENGUMUMAN, EKSKUL, GALERI)
    // ==========================================
    public function get_guru_list($limit = 60, $search = null)
    {
        $this->db->select('guru_id, guru_nip, guru_namalengkap, foto, guru_mapel, status');
        // Hanya guru aktif (status = 1, bukan pensiun status = 0)
        $this->db->where('status', 1);
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('guru_namalengkap', $search);
            $this->db->or_like('guru_mapel', $search);
            $this->db->or_like('guru_nip', $search);
            $this->db->group_end();
        }
        $this->db->order_by("CASE WHEN guru_nip REGEXP '^[0-9]+$' THEN 1 ELSE 2 END ASC, guru_nip ASC, guru_namalengkap ASC", '', FALSE);
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('tbl_guru')->result();
    }

    public function get_pengumuman_web($limit = 0, $tipe = null, $keyword = null)
    {
        $this->db->where('status', 'aktif');
        if (!empty($tipe) && $tipe !== 'semua') {
            $this->db->where('tipe', $tipe);
        }
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('judul', $keyword);
            $this->db->or_like('isi', $keyword);
            $this->db->group_end();
        }
        $this->db->order_by('created_at', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('tbl_pengumuman')->result();
    }

    public function get_pengumuman_by_id($id)
    {
        $this->db->where('id', $id);
        $this->db->where('status', 'aktif');
        return $this->db->get('tbl_pengumuman')->row();
    }

    public function get_ekskul_list($limit = 50)
    {
        $this->db->select('e.*, g1.guru_namalengkap as pembina_nama, s.nama as ketua_nama');
        $this->db->from('tbl_ekskul e');
        $this->db->join('tbl_guru g1', 'g1.guru_id = e.pembina_1', 'left');
        $this->db->join('tbl_siswa s', 's.nim = e.ketua_nis', 'left');
        $this->db->where('e.ekskul_status', '1');
        $this->db->order_by('e.ekskul_nama', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }

    public function get_ekskul_detail($ekskul_id)
    {
        $this->db->select('e.*, 
            g1.guru_namalengkap as pembina_nama, g1.guru_nip as pembina_nip, g1.foto as pembina_foto,
            g2.guru_namalengkap as pembina_2_nama, g2.guru_nip as pembina_2_nip, g2.foto as pembina_2_foto,
            p.nama_pelatih, p.no_hp as pelatih_kontak
        ');
        $this->db->from('tbl_ekskul e');
        $this->db->join('tbl_guru g1', 'g1.guru_id = e.pembina_1', 'left');
        $this->db->join('tbl_guru g2', 'g2.guru_id = e.pembina_2', 'left');
        $this->db->join('tbl_pelatih p', 'p.pelatih_id = e.pelatih', 'left');
        $this->db->where('e.ekskul_id', $ekskul_id);
        return $this->db->get()->row();
    }

    public function get_ekskul_active_members_count($ekskul_id)
    {
        $this->db->from('tbl_ekskul_rombel er');
        $this->db->join('tbl_siswa s', 's.nim = er.nis');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
        $this->db->where('er.ekskul_id', $ekskul_id);
        $this->db->where('s.status', '1');
        $this->db->where('LOWER(TRIM(ta.status))', 'aktif');
        return $this->db->count_all_results();
    }

    public function get_ekskul_active_members($ekskul_id)
    {
        $this->db->select('s.nim, s.nama, s.jenis_kelamin, s.foto, r.rombel_nama, ta.tahun_ajaran');
        $this->db->from('tbl_ekskul_rombel er');
        $this->db->join('tbl_siswa s', 's.nim = er.nis');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
        $this->db->where('er.ekskul_id', $ekskul_id);
        $this->db->where('s.status', '1');
        $this->db->where('LOWER(TRIM(ta.status))', 'aktif');
        $this->db->group_by('s.nim');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_ekskul_pengurus($ekskul)
    {
        $pengurus = [
            'ketua' => null,
            'wakil' => null,
            'sekretaris' => null,
            'bendahara' => null
        ];
        $nims = array_filter([
            'ketua' => $ekskul->ketua_nis ?? null,
            'wakil' => $ekskul->wakil_nis ?? null,
            'sekretaris' => $ekskul->sekretaris_nis ?? null,
            'bendahara' => $ekskul->bendahara_nis ?? null
        ]);
        if (!empty($nims)) {
            $this->db->select('s.nim, s.nama, s.foto, r.rombel_nama');
            $this->db->from('tbl_siswa s');
            $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
            $this->db->where_in('s.nim', array_values($nims));
            $rows = $this->db->get()->result();
            $by_nim = [];
            foreach ($rows as $row) {
                $by_nim[$row->nim] = $row;
            }
            foreach ($nims as $jabatan => $nim) {
                if (isset($by_nim[$nim])) {
                    $pengurus[$jabatan] = $by_nim[$nim];
                }
            }
        }
        return (object)$pengurus;
    }

    public function get_ekskul_prestasi($ekskul_id)
    {
        if (!$this->db->table_exists('tbl_ekskul_prestasi')) {
            return [];
        }
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->order_by('tahun', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_ekskul_prestasi')->result();
    }

    public function get_ekskul_proker($ekskul_id)
    {
        if (!$this->db->table_exists('tbl_ekskul_proker')) {
            return [];
        }
        $this->db->where('ekskul_id', $ekskul_id);
        $this->db->order_by('tanggal_pelaksanaan', 'ASC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_ekskul_proker')->result();
    }

    public function get_other_ekskul($current_id, $limit = 4)
    {
        $this->db->select('e.*, g1.guru_namalengkap as pembina_nama, s.nama as ketua_nama');
        $this->db->from('tbl_ekskul e');
        $this->db->join('tbl_guru g1', 'g1.guru_id = e.pembina_1', 'left');
        $this->db->join('tbl_siswa s', 's.nim = e.ketua_nis', 'left');
        $this->db->where('e.ekskul_status', '1');
        $this->db->where('e.ekskul_id !=', $current_id);
        $this->db->order_by('e.ekskul_nama', 'ASC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_galeri_list($limit = 12)
    {
        $this->db->order_by('tanggal_kegiatan', 'DESC');
        $this->db->order_by('id', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('tbl_galeri')->result();
    }

    public function get_stats()
    {
        $cache_file = APPPATH . 'cache/web_stats.json';
        if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 300) {
            $cached = @json_decode(file_get_contents($cache_file), true);
            if (!empty($cached)) {
                return $cached;
            }
        }

        $stats = [
            'total_guru' => 83,
            'total_siswa' => 1424,
            'total_rombel' => 34,
            'total_ekskul' => 24,
            'total_prestasi' => 35
        ];

        try {
            // Guru aktif: status = 1 (bukan pensiun status = 0)
            // Siswa aktif: hanya siswa aktif (status = '1') yang terdaftar di rombel pada tahun ajaran aktif saat ini
            // Rombel aktif: tahun berjalan (status tahun ajaran aktif)
            $row = $this->db->query("SELECT 
                (SELECT COUNT(*) FROM tbl_guru WHERE status = 1) AS total_guru,
                (SELECT COUNT(DISTINCT s.nim) 
                 FROM tbl_siswa s 
                 JOIN tbl_rombel r ON s.rombel_id = r.rombel_id 
                 JOIN tbl_tahunajaran t ON r.tahun_id = t.tahun_id 
                 WHERE TRIM(LOWER(t.status)) = 'aktif' AND TRIM(s.status) = '1') AS total_siswa,
                (SELECT COUNT(*) FROM tbl_rombel r JOIN tbl_tahunajaran t ON r.tahun_id = t.tahun_id WHERE TRIM(LOWER(t.status)) = 'aktif') AS total_rombel,
                (SELECT COUNT(*) FROM tbl_ekskul WHERE ekskul_status = '1') AS total_ekskul,
                (SELECT COUNT(*) FROM tbl_web_prestasi WHERE status = 'aktif') AS total_prestasi
            ")->row();

            if ($row) {
                $stats = [
                    'total_guru' => (int)$row->total_guru ?: 83,
                    'total_siswa' => (int)$row->total_siswa ?: 1424,
                    'total_rombel' => (int)$row->total_rombel ?: 34,
                    'total_ekskul' => (int)$row->total_ekskul ?: 24,
                    'total_prestasi' => (int)$row->total_prestasi ?: 35
                ];
            }
        } catch (Exception $e) {
            // Fallback to defaults
        }

        @file_put_contents($cache_file, json_encode($stats));
        return $stats;
    }

    // ==========================================
    // E-ALUMNI & TRACER STUDY
    // ==========================================
    public function get_alumni_stats()
    {
        // Status 2 = Alumni
        $this->db->where('status', 2);
        $total = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'LOWER(jenis_kelamin)' => 'l']);
        $laki = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'LOWER(jenis_kelamin)' => 'p']);
        $perempuan = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'status_alumni' => 'kuliah']);
        $kuliah = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'status_alumni' => 'kerja']);
        $kerja = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'status_alumni' => 'wirausaha']);
        $wirausaha = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'status_alumni' => 'mencari_kerja']);
        $mencari_kerja = $this->db->count_all_results('tbl_siswa');

        // Statistik per angkatan
        $this->db->select('SUBSTRING(nim, 1, 2) as angkatan, COUNT(*) as jumlah');
        $this->db->from('tbl_siswa');
        $this->db->where('status', 2);
        $this->db->group_by('angkatan');
        $this->db->order_by('angkatan', 'DESC');
        $res_tahun = $this->db->get()->result();

        $tahun_stats = [];
        $list_angkatan = [];
        foreach ($res_tahun as $rt) {
            if (!empty($rt->angkatan) && is_numeric($rt->angkatan)) {
                $thn = '20' . $rt->angkatan;
                $tahun_stats[$thn] = (int)$rt->jumlah;
                $list_angkatan[] = $rt->angkatan;
            }
        }

        return [
            'total' => $total,
            'laki' => $laki,
            'perempuan' => $perempuan,
            'kuliah' => $kuliah,
            'kerja' => $kerja,
            'wirausaha' => $wirausaha,
            'mencari_kerja' => $mencari_kerja,
            'tahun_stats' => $tahun_stats,
            'list_angkatan' => $list_angkatan
        ];
    }

    // ==========================================
    // GALERI AKSI SISWA (EKOLOGI & INFAK POE IBU)
    // ==========================================
    
    /**
     * Mengambil daftar rombel kelas aktif untuk filter galeri aksi
     */
    public function get_rombel_list()
    {
        return $this->db->order_by('rombel_nama', 'ASC')->get('tbl_rombel')->result();
    }

    /**
     * Mengambil tanggal-tanggal kegiatan yang memiliki foto aksi
     */
    public function get_tanggal_aksi_tersedia($limit = 30)
    {
        $this->db->select('tanggal, COUNT(*) as total');
        $this->db->from('jurnal_ramadhan_ekologi');
        $this->db->group_start();
        $this->db->where('foto_infak IS NOT NULL', null, false)->where('foto_infak !=', '');
        $this->db->or_where('foto_ekologi IS NOT NULL', null, false)->where('foto_ekologi !=', '');
        $this->db->group_end();
        $this->db->group_by('tanggal');
        $this->db->order_by('tanggal', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }

    /**
     * Mengambil data foto galeri aksi siswa dengan filter lengkap
     */
    public function get_galeri_aksi_photos($filters = [], $limit = 24, $offset = 0)
    {
        $kategori = isset($filters['kategori']) ? $filters['kategori'] : 'all';
        $tanggal = isset($filters['tanggal']) ? $filters['tanggal'] : '';
        $rombel_id = isset($filters['rombel_id']) ? $filters['rombel_id'] : '';
        $q = isset($filters['q']) ? trim($filters['q']) : '';

        $this->db->select('j.id, j.tanggal, j.infak, j.foto_infak, j.foto_ekologi, j.ekologi_menanam, j.ekologi_bersih_lingkungan, j.ekologi_hemat_energi, j.refleksi_singer, tbl_siswa.nama, tbl_siswa.nim, tbl_rombel.rombel_id, tbl_rombel.rombel_nama');
        $this->db->from('jurnal_ramadhan_ekologi j');
        $this->db->join('users', 'users.id = j.user_id', 'left');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');

        // Filter kategori
        if ($kategori === 'ekologi') {
            $this->db->where('j.foto_ekologi IS NOT NULL', null, false);
            $this->db->where('j.foto_ekologi !=', '');
        } elseif ($kategori === 'infak') {
            $this->db->where('j.foto_infak IS NOT NULL', null, false);
            $this->db->where('j.foto_infak !=', '');
        } else {
            $this->db->group_start();
            $this->db->where('j.foto_infak IS NOT NULL', null, false)->where('j.foto_infak !=', '');
            $this->db->or_where('j.foto_ekologi IS NOT NULL', null, false)->where('j.foto_ekologi !=', '');
            $this->db->group_end();
        }

        // Filter tanggal
        if (!empty($tanggal) && $tanggal !== 'all') {
            $this->db->where('j.tanggal', $tanggal);
        }

        // Filter rombel
        if (!empty($rombel_id) && $rombel_id !== 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }

        // Pencarian keyword
        if (!empty($q)) {
            $this->db->group_start();
            $this->db->like('tbl_siswa.nama', $q);
            $this->db->or_like('tbl_siswa.nim', $q);
            $this->db->or_like('tbl_rombel.rombel_nama', $q);
            $this->db->group_end();
        }

        $this->db->order_by('j.tanggal', 'DESC');
        $this->db->order_by('j.id', 'DESC');
        $this->db->limit($limit, $offset);

        $rows = $this->db->get()->result_array();
        $remote_base = 'https://siaga.sman4-tsm.sch.id/assets/uploads/jurnal/';

        $items = [];
        foreach ($rows as $r) {
            $nama = !empty($r['nama']) ? $r['nama'] : 'Siswa SMAN 4';
            $rombel = !empty($r['rombel_nama']) ? $r['rombel_nama'] : 'Kelas Siswa';
            $tgl_fmt = date('d M Y', strtotime($r['tanggal']));

            // Foto Aksi Ekologi
            if (!empty($r['foto_ekologi']) && ($kategori === 'all' || $kategori === 'ekologi')) {
                $fn = $r['foto_ekologi'];
                $is_local = file_exists(FCPATH . 'assets/uploads/jurnal/' . $fn);
                $url = $is_local ? base_url('assets/uploads/jurnal/' . $fn) : $remote_base . $fn;
                
                $aksi_sub = [];
                if (!empty($r['ekologi_menanam'])) $aksi_sub[] = 'Menanam Tanaman';
                if (!empty($r['ekologi_bersih_lingkungan'])) $aksi_sub[] = 'Bersih Lingkungan';
                if (!empty($r['ekologi_hemat_energi'])) $aksi_sub[] = 'Hemat Energi';
                $detail_text = !empty($aksi_sub) ? implode(', ', $aksi_sub) : 'Aksi Peduli Lingkungan & Ekologi';

                $items[] = [
                    'id' => $r['id'] . '_ekologi',
                    'raw_id' => $r['id'],
                    'tipe' => 'ekologi',
                    'label_tipe' => 'Aksi Ekologi',
                    'badge_color' => 'success',
                    'badge_icon' => 'bi-tree-fill',
                    'foto' => $fn,
                    'url' => $url,
                    'fallback_url' => $remote_base . $fn,
                    'nama' => $nama,
                    'nis' => $r['nim'] ?? '',
                    'rombel' => $rombel,
                    'tanggal' => $r['tanggal'],
                    'tanggal_formatted' => $tgl_fmt,
                    'detail' => $detail_text,
                    'refleksi' => $r['refleksi_singer'] ?? ''
                ];
            }

            // Foto Infak Poe Ibu
            if (!empty($r['foto_infak']) && ($kategori === 'all' || $kategori === 'infak')) {
                $fn = $r['foto_infak'];
                $is_local = file_exists(FCPATH . 'assets/uploads/jurnal/' . $fn);
                $url = $is_local ? base_url('assets/uploads/jurnal/' . $fn) : $remote_base . $fn;
                $nominal = !empty($r['infak']) ? ' (Rp ' . number_format($r['infak'], 0, ',', '.') . ')' : '';

                $items[] = [
                    'id' => $r['id'] . '_infak',
                    'raw_id' => $r['id'],
                    'tipe' => 'infak',
                    'label_tipe' => 'Infak Poe Ibu',
                    'badge_color' => 'danger',
                    'badge_icon' => 'bi-heart-fill',
                    'foto' => $fn,
                    'url' => $url,
                    'fallback_url' => $remote_base . $fn,
                    'nama' => $nama,
                    'nis' => $r['nim'] ?? '',
                    'rombel' => $rombel,
                    'tanggal' => $r['tanggal'],
                    'tanggal_formatted' => $tgl_fmt,
                    'detail' => 'Gerakan Infak Poe Ibu & Peduli Sesama' . $nominal,
                    'refleksi' => $r['refleksi_singer'] ?? ''
                ];
            }
        }

        return $items;
    }

    /**
     * Hitung total foto galeri aksi untuk paginasi & statistik
     */
    public function count_galeri_aksi_photos($filters = [])
    {
        $kategori = isset($filters['kategori']) ? $filters['kategori'] : 'all';
        $tanggal = isset($filters['tanggal']) ? $filters['tanggal'] : '';
        $rombel_id = isset($filters['rombel_id']) ? $filters['rombel_id'] : '';
        $q = isset($filters['q']) ? trim($filters['q']) : '';

        $this->db->from('jurnal_ramadhan_ekologi j');
        $this->db->join('users', 'users.id = j.user_id', 'left');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim', 'left');

        if ($kategori === 'ekologi') {
            $this->db->where('j.foto_ekologi IS NOT NULL', null, false)->where('j.foto_ekologi !=', '');
        } elseif ($kategori === 'infak') {
            $this->db->where('j.foto_infak IS NOT NULL', null, false)->where('j.foto_infak !=', '');
        } else {
            $this->db->group_start();
            $this->db->where('j.foto_infak IS NOT NULL', null, false)->where('j.foto_infak !=', '');
            $this->db->or_where('j.foto_ekologi IS NOT NULL', null, false)->where('j.foto_ekologi !=', '');
            $this->db->group_end();
        }

        if (!empty($tanggal) && $tanggal !== 'all') {
            $this->db->where('j.tanggal', $tanggal);
        }
        if (!empty($rombel_id) && $rombel_id !== 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }
        if (!empty($q)) {
            $this->db->group_start();
            $this->db->like('tbl_siswa.nama', $q);
            $this->db->or_like('tbl_siswa.nim', $q);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    /**
     * Statistik ringkas galeri aksi
     */
    public function get_stats_galeri_aksi()
    {
        $cache_file = APPPATH . 'cache/galeri_aksi_stats.json';
        if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 600) {
            $cached = @json_decode(file_get_contents($cache_file), true);
            if (!empty($cached)) return $cached;
        }

        $total_foto_infak = $this->db->where('foto_infak IS NOT NULL', null, false)->where('foto_infak !=', '')->count_all_results('jurnal_ramadhan_ekologi');
        $total_foto_ekologi = $this->db->where('foto_ekologi IS NOT NULL', null, false)->where('foto_ekologi !=', '')->count_all_results('jurnal_ramadhan_ekologi');
        $total_aksi = $total_foto_infak + $total_foto_ekologi;

        $stats = [
            'total_aksi' => $total_aksi,
            'total_infak' => $total_foto_infak,
            'total_ekologi' => $total_foto_ekologi,
            'total_siswa' => 1250
        ];

        @file_put_contents($cache_file, json_encode($stats));
        return $stats;
    }

    // ==========================================
    // FITUR KOMENTAR BERITA & MODERASI
    // ==========================================
    public function ensure_table_komentar_exist()
    {
        if (!$this->db->table_exists('tbl_web_berita_komentar')) {
            $this->load->dbforge();
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'berita_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE
                ],
                'parent_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => TRUE,
                    'default' => NULL
                ],
                'nama' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150
                ],
                'isi' => [
                    'type' => 'TEXT'
                ],
                'status' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'default' => 'pending' // 'pending', 'approved', 'rejected'
                ],
                'ip_address' => [
                    'type' => 'VARCHAR',
                    'constraint' => 45,
                    'null' => TRUE
                ],
                'user_agent' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ],
                'approved_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ],
                'approved_by' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE
                ]
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('berita_id');
            $this->dbforge->add_key('status');
            $this->dbforge->create_table('tbl_web_berita_komentar', TRUE);
        }
    }

    public function get_komentar_approved_by_berita($berita_id)
    {
        $this->ensure_table_komentar_exist();
        $this->db->where('berita_id', $berita_id);
        $this->db->where('status', 'approved');
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('tbl_web_berita_komentar')->result();
    }

    public function count_komentar_approved($berita_id)
    {
        $this->ensure_table_komentar_exist();
        $this->db->where('berita_id', $berita_id);
        $this->db->where('status', 'approved');
        return $this->db->count_all_results('tbl_web_berita_komentar');
    }

    public function insert_komentar($data)
    {
        $this->ensure_table_komentar_exist();
        $data['status'] = 'pending';
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('tbl_web_berita_komentar', $data);
    }

    public function get_all_komentar($status = null, $berita_id = null, $limit = 200, $offset = 0)
    {
        $this->ensure_table_komentar_exist();
        $this->db->select('k.*, b.judul as berita_judul, b.slug as berita_slug');
        $this->db->from('tbl_web_berita_komentar k');
        $this->db->join('tbl_web_berita b', 'k.berita_id = b.id', 'left');
        if (!empty($status) && $status !== 'all') {
            $this->db->where('k.status', $status);
        }
        if (!empty($berita_id)) {
            $this->db->where('k.berita_id', $berita_id);
        }
        $this->db->order_by('k.created_at', 'DESC');
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get()->result();
    }

    public function count_komentar($status = null, $berita_id = null)
    {
        $this->ensure_table_komentar_exist();
        if (!empty($status) && $status !== 'all') {
            $this->db->where('status', $status);
        }
        if (!empty($berita_id)) {
            $this->db->where('berita_id', $berita_id);
        }
        return $this->db->count_all_results('tbl_web_berita_komentar');
    }

    public function count_pending_komentar()
    {
        $this->ensure_table_komentar_exist();
        $this->db->where('status', 'pending');
        return $this->db->count_all_results('tbl_web_berita_komentar');
    }

    public function get_komentar_by_id($id)
    {
        $this->ensure_table_komentar_exist();
        return $this->db->get_where('tbl_web_berita_komentar', ['id' => $id])->row();
    }

    public function update_status_komentar($id, $status, $admin_username = null)
    {
        $this->ensure_table_komentar_exist();
        $data = [
            'status' => $status,
            'approved_at' => date('Y-m-d H:i:s'),
            'approved_by' => $admin_username
        ];
        $this->db->where('id', $id);
        return $this->db->update('tbl_web_berita_komentar', $data);
    }

    public function delete_komentar($id)
    {
        $this->ensure_table_komentar_exist();
        $this->db->where('id', $id);
        return $this->db->delete('tbl_web_berita_komentar');
    }
}

