<?php
$code = <<<PHP

    // ==========================================
    // API KO-KURIKULER (MOBILE NATIVE)
    // ==========================================

    public function get_kokurikuler_rombels()
    {
        \$payload = \$this->_check_token();
        if (\$payload->level != 'guru' && \$payload->level != 'admin' && \$payload->level != 'administrator' && \$payload->level != 'kepsek') {
            \$this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        \$tahun_aktif = \$this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        \$tahun_id = \$tahun_aktif ? \$tahun_aktif->tahun_id : 0;

        \$guru = \$this->Guru_model->get_guru_by_nip(\$payload->username);
        \$guru_id = is_array(\$guru) ? \$guru['guru_id'] : (\$guru ? \$guru->guru_id : 0);

        \$this->db->select('t.*, r.rombel_nama');
        \$this->db->from('tbl_kokurikuler_tugas t');
        \$this->db->join('tbl_rombel r', 't.rombel_id = r.rombel_id');
        if (\$payload->level == 'guru') {
            \$this->db->where('t.guru_id', \$guru_id);
        }
        \$this->db->where('r.tahun_id', \$tahun_id);
        \$this->db->order_by("CASE WHEN r.kelas = 'X' THEN 1 WHEN r.kelas = 'XI' THEN 2 WHEN r.kelas = 'XII' THEN 3 ELSE 4 END", 'ASC');
        \$this->db->order_by('r.no_urut', 'ASC');
        \$this->db->order_by('r.rombel_nama', 'ASC');
        \$assignments = \$this->db->get()->result();

        \$rombel_map = [];
        foreach (\$assignments as \$a) {
            if (!isset(\$rombel_map[\$a->rombel_id])) {
                \$rombel_map[\$a->rombel_id] = [
                    'rombel_id' => \$a->rombel_id,
                    'rombel_name' => \$a->rombel_nama,
                    'is_coordinator' => false,
                    'is_facilitator' => false
                ];
            }
            if (\$a->peran == 'koordinator') \$rombel_map[\$a->rombel_id]['is_coordinator'] = true;
            if (\$a->peran == 'fasilitator') \$rombel_map[\$a->rombel_id]['is_facilitator'] = true;
        }

        \$rombels = [];
        foreach (\$rombel_map as \$r_id => \$info) {
            // Get coordinators
            \$this->db->select('g.guru_namalengkap');
            \$this->db->from('tbl_kokurikuler_tugas t');
            \$this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
            \$this->db->where(['t.rombel_id' => \$r_id, 't.peran' => 'koordinator']);
            \$coors = \$this->db->get()->result_array();

            // Get facilitators
            \$this->db->select('g.guru_namalengkap');
            \$this->db->from('tbl_kokurikuler_tugas t');
            \$this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
            \$this->db->where(['t.rombel_id' => \$r_id, 't.peran' => 'fasilitator']);
            \$facs = \$this->db->get()->result_array();

            \$info['coordinators'] = array_column(\$coors, 'guru_namalengkap');
            \$info['facilitators'] = array_column(\$facs, 'guru_namalengkap');
            \$rombels[] = \$info;
        }

        \$this->_response(['success' => true, 'data' => \$rombels]);
    }

    public function get_kokurikuler_presensi()
    {
        \$payload = \$this->_check_token();
        \$rombel_id = \$this->input->get('rombel_id');
        \$pertemuan_ke = \$this->input->get('pertemuan_ke');

        if (!\$rombel_id || !\$pertemuan_ke) {
            \$this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
        }

        \$this->db->where('rombel_id', \$rombel_id);
        \$this->db->where('status', '1');
        \$this->db->order_by('nama', 'ASC');
        \$students = \$this->db->get('tbl_siswa')->result();

        \$existing = \$this->db->get_where('tbl_kokurikuler_absensi', [
            'rombel_id' => \$rombel_id,
            'pertemuan_ke' => \$pertemuan_ke
        ])->result();

        \$attendance = [];
        foreach (\$existing as \$e) {
            \$attendance[\$e->siswa_nim] = \$e->status;
        }

        foreach (\$students as &\$s) {
            \$s->status = isset(\$attendance[\$s->nim]) ? \$attendance[\$s->nim] : '';
        }

        \$this->_response(['success' => true, 'data' => \$students]);
    }

    public function save_kokurikuler_presensi()
    {
        \$payload = \$this->_check_token();
        \$input = json_decode(file_get_contents('php://input'), true) ?: \$this->input->post();
        
        \$rombel_id = \$input['rombel_id'] ?? null;
        \$pertemuan_ke = \$input['pertemuan_ke'] ?? null;
        \$tanggal = \$input['tanggal'] ?? date('Y-m-d');
        \$absensi = \$input['absensi'] ?? []; // array [{nim: ..., status: ...}]

        if (!\$rombel_id || !\$pertemuan_ke || empty(\$absensi)) {
            \$this->_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        \$guru = \$this->Guru_model->get_guru_by_nip(\$payload->username);
        \$guru_id = is_array(\$guru) ? \$guru['guru_id'] : (\$guru ? \$guru->guru_id : 1);

        foreach (\$absensi as \$a) {
            \$nim = \$a['nim'];
            \$status = \$a['status'];
            
            \$exist = \$this->db->get_where('tbl_kokurikuler_absensi', [
                'rombel_id' => \$rombel_id,
                'siswa_nim' => \$nim,
                'pertemuan_ke' => \$pertemuan_ke
            ])->row();

            \$data = [
                'guru_id' => \$guru_id,
                'tanggal' => \$tanggal,
                'status' => \$status
            ];

            if (\$exist) {
                \$this->db->where('id', \$exist->id);
                \$this->db->update('tbl_kokurikuler_absensi', \$data);
            } else {
                \$data['rombel_id'] = \$rombel_id;
                \$data['siswa_nim'] = \$nim;
                \$data['pertemuan_ke'] = \$pertemuan_ke;
                \$this->db->insert('tbl_kokurikuler_absensi', \$data);
            }
        }

        \$this->_response(['success' => true, 'message' => 'Presensi berhasil disimpan']);
    }

    public function get_kokurikuler_jurnal()
    {
        \$payload = \$this->_check_token();
        \$rombel_id = \$this->input->get('rombel_id');
        if (!\$rombel_id) \$this->_response(['success' => false, 'message' => 'Missing rombel_id'], 400);

        \$this->db->select('j.*, g.guru_namalengkap as nama_guru');
        \$this->db->from('tbl_kokurikuler_jurnal j');
        \$this->db->join('tbl_guru g', 'j.guru_nip = g.guru_nip', 'left');
        \$this->db->where('j.rombel_id', \$rombel_id);
        \$this->db->order_by('j.pertemuan_ke', 'DESC');
        \$jurnals = \$this->db->get()->result();

        \$this->_response(['success' => true, 'data' => \$jurnals]);
    }

    public function save_kokurikuler_jurnal()
    {
        \$payload = \$this->_check_token();
        \$input = json_decode(file_get_contents('php://input'), true) ?: \$this->input->post();
        
        \$rombel_id = \$input['rombel_id'] ?? null;
        \$pertemuan_ke = \$input['pertemuan_ke'] ?? null;
        \$tanggal = \$input['tanggal'] ?? date('Y-m-d');
        
        if (!\$rombel_id || !\$pertemuan_ke) {
            \$this->_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        \$exist = \$this->db->get_where('tbl_kokurikuler_jurnal', [
            'rombel_id' => \$rombel_id,
            'pertemuan_ke' => \$pertemuan_ke
        ])->row();

        \$data = [
            'tanggal' => \$tanggal,
            'guru_nip' => \$payload->username,
            'materi' => \$input['materi'] ?? '',
            'kegiatan' => \$input['kegiatan'] ?? '',
            'kendala' => \$input['kendala'] ?? '',
            'solusi' => \$input['solusi'] ?? ''
        ];

        if (\$exist) {
            \$this->db->where('id', \$exist->id);
            \$this->db->update('tbl_kokurikuler_jurnal', \$data);
        } else {
            \$data['rombel_id'] = \$rombel_id;
            \$data['pertemuan_ke'] = \$pertemuan_ke;
            \$this->db->insert('tbl_kokurikuler_jurnal', \$data);
        }

        \$this->_response(['success' => true, 'message' => 'Jurnal berhasil disimpan']);
    }

    public function get_kokurikuler_nilai()
    {
        \$payload = \$this->_check_token();
        \$rombel_id = \$this->input->get('rombel_id');
        
        if (!\$rombel_id) \$this->_response(['success' => false, 'message' => 'Missing rombel_id'], 400);

        \$tahun_aktif = \$this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        \$tahun_id = \$tahun_aktif ? \$tahun_aktif->tahun_id : 0;

        \$this->db->where('rombel_id', \$rombel_id);
        \$this->db->where('status', '1');
        \$this->db->order_by('nama', 'ASC');
        \$students = \$this->db->get('tbl_siswa')->result();

        \$existing = \$this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'rombel_id' => \$rombel_id,
            'tahun_id' => \$tahun_id
        ])->result();

        \$jurnal_mingguan = [];
        foreach (\$existing as \$e) {
            \$jurnal_mingguan[\$e->nim][\$e->minggu_ke] = \$e;
        }

        \$hafalan_raw = \$this->db->query("
            SELECT nim, COUNT(*) as tuntas_count
            FROM tbl_numerasi_hafalan
            WHERE tuntas = 1
            GROUP BY nim
        ")->result();
        \$hafalan_status = [];
        foreach (\$hafalan_raw as \$h) {
            \$hafalan_status[\$h->nim] = \$h->tuntas_count;
        }

        foreach (\$students as &\$s) {
            \$s->jurnal_mingguan = isset(\$jurnal_mingguan[\$s->nim]) ? \$jurnal_mingguan[\$s->nim] : [];
            \$s->hafalan_tuntas = isset(\$hafalan_status[\$s->nim]) ? \$hafalan_status[\$s->nim] : 0;
        }

        \$this->_response(['success' => true, 'data' => \$students]);
    }

    public function save_kokurikuler_nilai_mingguan()
    {
        \$payload = \$this->_check_token();
        \$input = json_decode(file_get_contents('php://input'), true) ?: \$this->input->post();
        
        \$nim = \$input['nim'] ?? null;
        \$rombel_id = \$input['rombel_id'] ?? null;
        \$minggu_ke = \$input['minggu_ke'] ?? null;
        \$type = \$input['type'] ?? null; // 'literasi' or 'numerasi'
        \$value = \$input['value'] ?? 0;

        if (!\$nim || !\$rombel_id || !\$minggu_ke || !\$type) {
            \$this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
        }

        \$tahun_aktif = \$this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        \$tahun_id = \$tahun_aktif ? \$tahun_aktif->tahun_id : 0;

        \$exist = \$this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'nim' => \$nim,
            'tahun_id' => \$tahun_id,
            'minggu_ke' => \$minggu_ke
        ])->row();

        if (\$exist) {
            \$this->db->where('id', \$exist->id);
            \$this->db->update('tbl_kokurikuler_jurnal_mingguan', [\$type => \$value]);
        } else {
            \$this->db->insert('tbl_kokurikuler_jurnal_mingguan', [
                'nim' => \$nim,
                'rombel_id' => \$rombel_id,
                'tahun_id' => \$tahun_id,
                'minggu_ke' => \$minggu_ke,
                \$type => \$value
            ]);
        }

        \$this->_response(['success' => true]);
    }

    public function get_kokurikuler_rekap()
    {
        \$payload = \$this->_check_token();
        \$rombel_id = \$this->input->get('rombel_id');
        
        if (!\$rombel_id) \$this->_response(['success' => false, 'message' => 'Missing rombel_id'], 400);

        \$this->db->where('rombel_id', \$rombel_id);
        \$this->db->where('status', '1');
        \$this->db->order_by('nama', 'ASC');
        \$students_raw = \$this->db->get('tbl_siswa')->result();

        \$attendance_raw = \$this->db->get_where('tbl_kokurikuler_absensi', ['rombel_id' => \$rombel_id])->result();
        \$attendance_map = [];
        foreach (\$attendance_raw as \$a) {
            if (!isset(\$attendance_map[\$a->siswa_nim])) {
                \$attendance_map[\$a->siswa_nim] = [];
            }
            \$attendance_map[\$a->siswa_nim][\$a->pertemuan_ke] = \$a->status;
        }

        \$students = [];
        foreach (\$students_raw as \$s) {
            \$record = [
                'nim' => \$s->nim,
                'nama' => \$s->nama,
                'jenis_kelamin' => \$s->jenis_kelamin,
                'absensi' => []
            ];
            for (\$i = 1; \$i <= 20; \$i++) {
                \$record['absensi'][\$i] = isset(\$attendance_map[\$s->nim][\$i]) ? \$attendance_map[\$s->nim][\$i] : '-';
            }
            \$students[] = \$record;
        }

        \$this->_response(['success' => true, 'data' => \$students]);
    }

PHP;
file_put_contents('kokurikuler_api.php', $code);
