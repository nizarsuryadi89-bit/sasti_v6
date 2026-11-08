import os

file_path = "application/controllers/api/Mobile.php"
with open(file_path, "r") as f:
    content = f.read()

# find the last closing brace
last_brace_idx = content.rfind("}")

new_methods = """

    // ==========================================
    // PIKET JURNAL MOBILE APIS
    // ==========================================

    private function _get_kesiangan_ids() {
        $this->db->select('pelanggaran_id');
        $this->db->like('pelanggaran_nama', 'Terlambat');
        $this->db->or_like('pelanggaran_nama', 'Kesiangan');
        $res = $this->db->get('tbl_pelanggaran')->result();
        
        $ids = [];
        foreach($res as $r) {
            $ids[] = $r->pelanggaran_id;
        }
        if (empty($ids)) {
            $ids = [53]; // Fallback
        }
        return $ids;
    }

    public function get_piket_data()
    {
        $payload = $this->_check_token();
        $tanggal_ini = date('Y-m-d');
        $kesiangan_ids = $this->_get_kesiangan_ids();
        
        // Jenis Kesiangan
        $this->db->where_in('pelanggaran_id', $kesiangan_ids);
        $this->db->where('status', 'aktif');
        $kesiangan_jenis = $this->db->get('tbl_pelanggaran')->result();

        // Siswa Kesiangan Hari Ini
        $this->db->select('tbl_pelanggaran_siswa.*, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pelanggaran_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->where('pelanggaran_tgl', $tanggal_ini);
        $this->db->where_in('tbl_pelanggaran_siswa.pelanggaran_id', $kesiangan_ids);
        $this->db->order_by('tbl_pelanggaran_siswa.id', 'DESC');
        $kesiangan_hari_ini = $this->db->get('tbl_pelanggaran_siswa')->result_array();

        // Rombel (for dropdown)
        // Ambil tahun ajaran aktif
        $tahun_aktif = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        if ($tahun_aktif) {
            $this->db->where('tahun_id', $tahun_aktif->tahun_id);
        }
        $rombel = $this->db->get('tbl_rombel')->result();

        $this->_response([
            'success' => true,
            'data' => [
                'kesiangan_jenis' => $kesiangan_jenis,
                'kesiangan_hari_ini' => $kesiangan_hari_ini,
                'rombel' => $rombel
            ]
        ]);
    }

    public function get_siswa_by_rombel()
    {
        $payload = $this->_check_token();
        $rombel_id = $this->input->get('rombel_id');
        
        if (empty($rombel_id)) {
            $this->_response(['success' => false, 'message' => 'rombel_id is required'], 400);
        }

        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', 'Aktif');
        $this->db->order_by('nama', 'ASC');
        $siswa = $this->db->get('tbl_siswa')->result();

        $this->_response([
            'success' => true,
            'data' => $siswa
        ]);
    }

    public function save_piket_kesiangan()
    {
        $payload = $this->_check_token();
        
        // Cek request method
        if ($this->input->method() !== 'post') {
            if ($this->input->method() === 'options') {
                $this->_response(['success' => true]);
            }
            $this->_response(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        // Parse JSON body
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $input = $this->input->post();
        }

        $nim = isset($input['nim']) ? $input['nim'] : null;
        $pelanggaran_id = isset($input['pelanggaran_id']) ? $input['pelanggaran_id'] : 53;
        
        if (empty($nim)) {
            $this->_response(['success' => false, 'message' => 'NIM wajib diisi']);
        }

        $tanggal = date('Y-m-d');
        
        // Cek duplicate
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $this->db->where('pelanggaran_tgl', $tanggal);
        $sudah = $this->db->count_all_results('tbl_pelanggaran_siswa');
        
        if ($sudah > 0) {
            $this->_response(['success' => false, 'message' => 'Siswa ini sudah dicatat kesiangan hari ini. Tidak boleh duplikat!']);
        }

        // Ambil info akademik aktif
        $tahun_aktif = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;
        $semester_id = 0; // standard based on Piket.php

        // Hitung point
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $jumlah_kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa');

        $pelanggaran_point = 0;
        $p = $this->db->get_where('tbl_pelanggaran', ['pelanggaran_id' => $pelanggaran_id])->row();
        if ($p) {
            if ($jumlah_kesiangan == 0) {
                $pelanggaran_point = $p->point_1;
            } else if ($jumlah_kesiangan == 1) {
                $pelanggaran_point = $p->point_2;
            } else {
                $pelanggaran_point = $p->point_3;
            }
        }

        $data = [
            'nim' => $nim,
            'pelanggaran_tgl' => $tanggal,
            'pelanggaran_id' => $pelanggaran_id,
            'pelanggaran_point' => $pelanggaran_point,
            'guru_nip' => $payload->username,
            'semester_id' => $semester_id,
            'tahun_id' => $tahun_id,
            'keterangan' => 'Dari Aplikasi Mobile'
        ];

        if ($this->db->insert('tbl_pelanggaran_siswa', $data)) {
            // Get student info for response
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
            $this->_response([
                'success' => true,
                'message' => 'Berhasil mencatat Kesiangan: ' . ($siswa ? $siswa->nama : $nim) . ' (' . $pelanggaran_point . ' Poin)',
                'data' => [
                    'nim' => $nim,
                    'nama' => $siswa ? $siswa->nama : '',
                    'poin' => $pelanggaran_point,
                    'waktu' => date('H:i:s')
                ]
            ]);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan catatan.']);
        }
    }
"""

new_content = content[:last_brace_idx] + new_methods + content[last_brace_idx:]
with open(file_path, "w") as f:
    f.write(new_content)
print("Methods appended.")
