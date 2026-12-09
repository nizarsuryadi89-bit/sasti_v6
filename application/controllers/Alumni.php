<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Alumni extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // Daftar method yang boleh diakses tanpa login (Public)
        $public_methods = ['index', 'get_alumni_data', 'get_detail', 'modal_view', 'tracer', 'verifikasi_tracer', 'update_mandiri', 'simpan_baru'];
        $current_method = $this->router->fetch_method();

        if (!in_array($current_method, $public_methods)) {
            if (!$this->session->userdata('user_id')) {
                redirect('auth');
            }
        }

        $this->load->model(['Siswa_model', 'Pelanggaran_model']);
        date_default_timezone_set('Asia/Jakarta');

        // AUTO-MIGRATION: Pastikan kolom yang dibutuhkan ada
        $this->_check_database_columns();
    }

    /**
     * Simpan Data Alumni Baru (Manual untuk Angkatan Lama)
     */
    public function simpan_baru()
    {
        $nama = $this->input->post('nama');
        $nis = $this->input->post('nis');
        $jk = $this->input->post('jenis_kelamin');
        $tahun_lulus = $this->input->post('tahun_lulus');
        $status_alumni = $this->input->post('status_alumni');
        $detail_alumni = $this->input->post('detail_alumni');

        if (empty($nama)) {
            echo json_encode(['success' => false, 'message' => 'Nama Lengkap wajib diisi.']);
            return;
        }

        // Cek duplikasi NIS jika diisi
        if (!empty($nis)) {
            $check = $this->db->get_where('tbl_siswa', ['nim' => $nis])->row();
            if ($check) {
                echo json_encode(['success' => false, 'message' => 'NIS sudah terdaftar. Silakan gunakan fitur verifikasi di halaman awal.']);
                return;
            }
        }

        $data = [
            'nama' => strtoupper($nama),
            'nim' => !empty($nis) ? $nis : 'AL-' . time(), // Auto-generate if empty
            'jenis_kelamin' => $jk,
            'tahun_lulus' => $tahun_lulus,
            'status' => 2, // Otomatis Alumni
            'status_alumni' => $status_alumni,
            'detail_alumni' => $detail_alumni,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->db->insert('tbl_siswa', $data);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Terima kasih! Data Anda berhasil kami arsipkan sebagai alumni.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data.']);
        }
    }

    private function _check_database_columns()
    {
        $this->load->dbforge();
        if (!$this->db->field_exists('status_alumni', 'tbl_siswa')) {
            $fields = [
                'status_alumni' => ['type' => 'ENUM("kuliah", "kerja", "wirausaha", "mencari_kerja", "lainnya")', 'default' => 'mencari_kerja', 'null' => TRUE],
                'detail_alumni' => ['type' => 'TEXT', 'null' => TRUE],
                'tahun_lulus'   => ['type' => 'INT', 'constraint' => 4, 'null' => TRUE],
                'updated_at'    => ['type' => 'DATETIME', 'null' => TRUE]
            ];
            $this->dbforge->add_column('tbl_siswa', $fields);
        }
    }

    /**
     * Halaman Utama Database Alumni
     */
    public function index()
    {
        // Fail-safe: Arahkan ke portal E-Alumni website resmi SMAN 4 Tasikmalaya
        // Ini memastikan jika routes.php belum ter-update di hosting, halaman tetap membuka tampilan web resmi
        if (!$this->input->get('internal')) {
            redirect('web/alumni');
            return;
        }

        $this->load->model('Guru_model');
        
        $angkatan_filter = $this->input->get('angkatan');
        $status_filter = $this->input->get('status_alumni');

        // Get Stats (Status 2 = Alumni)
        $this->db->where('status', 2);
        $total = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'jenis_kelamin' => 'l']);
        $laki = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'jenis_kelamin' => 'p']);
        $perempuan = $this->db->count_all_results('tbl_siswa');

        // Stats per Career Path
        $this->db->where(['status' => 2, 'status_alumni' => 'kuliah']);
        $kuliah = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'status_alumni' => 'kerja']);
        $kerja = $this->db->count_all_results('tbl_siswa');

        $this->db->where(['status' => 2, 'status_alumni' => 'wirausaha']);
        $wirausaha = $this->db->count_all_results('tbl_siswa');

        // Stats per year
        $this->db->select('SUBSTRING(nim, 1, 2) as angkatan, COUNT(*) as jumlah');
        $this->db->from('tbl_siswa');
        $this->db->where('status', 2);
        $this->db->group_by('angkatan');
        $this->db->order_by('angkatan', 'DESC');
        $res_tahun = $this->db->get()->result();

        $tahun_stats = [];
        $list_angkatan = [];
        foreach($res_tahun as $rt) {
            $thn = '20' . $rt->angkatan;
            $tahun_stats[$thn] = $rt->jumlah;
            $list_angkatan[] = $rt->angkatan;
        }

        $tracer_labels = [
            'kuliah' => 'Studi lanjut',
            'kerja' => 'Bekerja',
            'wirausaha' => 'Berwirausaha',
            'mencari_kerja' => 'Mencari kerja',
            'lainnya' => 'Lainnya',
            'belum_diisi' => 'Belum terkonfirmasi'
        ];
        $tracer_counts = array_fill_keys(array_keys($tracer_labels), 0);
        $status_expression = "CASE
            WHEN status_alumni IS NULL OR TRIM(status_alumni) = '' THEN 'belum_diisi'
            WHEN status_alumni = 'mencari_kerja' AND (detail_alumni IS NULL OR TRIM(detail_alumni) = '') THEN 'belum_diisi'
            WHEN status_alumni IN ('kuliah', 'kerja', 'wirausaha', 'mencari_kerja', 'lainnya') THEN status_alumni
            ELSE 'belum_diisi'
        END";

        $tracer_status_rows = $this->db->query(
            "SELECT {$status_expression} AS status_key, COUNT(*) AS jumlah
             FROM tbl_siswa
             WHERE status = ?
             GROUP BY status_key",
            [2]
        )->result();

        foreach ($tracer_status_rows as $row) {
            if (array_key_exists($row->status_key, $tracer_counts)) {
                $tracer_counts[$row->status_key] = (int) $row->jumlah;
            }
        }

        $tracer_year_rows = $this->db->query(
            "SELECT tahun_lulus, {$status_expression} AS status_key, COUNT(*) AS jumlah
             FROM tbl_siswa
             WHERE status = ?
               AND tahun_lulus REGEXP '^[0-9]{4}$'
               AND CAST(tahun_lulus AS UNSIGNED) BETWEEN 1900 AND 2100
             GROUP BY tahun_lulus, status_key
             ORDER BY CAST(tahun_lulus AS UNSIGNED) ASC",
            [2]
        )->result();

        $tracer_year_labels = [];
        $tracer_year_data = [];
        foreach ($tracer_year_rows as $row) {
            $year = (string) $row->tahun_lulus;
            if (!isset($tracer_year_data[$year])) {
                $tracer_year_labels[] = $year;
                $tracer_year_data[$year] = array_fill_keys(array_keys($tracer_labels), 0);
            }
            if (array_key_exists($row->status_key, $tracer_year_data[$year])) {
                $tracer_year_data[$year][$row->status_key] = (int) $row->jumlah;
            }
        }

        $data = [
            'judul' => 'Database Alumni',
            'angkatan_filter' => $angkatan_filter,
            'status_filter' => $status_filter,
            'list_angkatan' => $list_angkatan,
            'tracer' => [
                'labels' => $tracer_labels,
                'counts' => $tracer_counts,
                'total' => array_sum($tracer_counts),
                'year_labels' => $tracer_year_labels,
                'year_data' => $tracer_year_data
            ],
            'stats' => [
                'total' => $total,
                'laki' => $laki,
                'perempuan' => $perempuan,
                'kuliah' => $kuliah,
                'kerja' => $kerja,
                'wirausaha' => $wirausaha,
                'tahun_stats' => $tahun_stats
            ]
        ];

        $this->load->view('head', $data);
        $this->load->view('alumni', $data);
        $this->load->view('footer', $data);
    }

    public function get_alumni_data()
    {
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        if ($length < 1) $length = 10;
        
        $search = $this->input->post('search')['value'] ?? '';
        $angkatan_filter = $this->input->get('angkatan');
        $status_filter = $this->input->get('status_alumni');

        // Build base query
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.status', 2);
        if (!empty($angkatan_filter)) {
            $this->db->where("SUBSTRING(s.nim, 1, 2) =", $angkatan_filter);
        }
        if (!empty($status_filter)) {
            $this->db->where('s.status_alumni', $status_filter);
        }

        // Count total records (without search)
        $recordsTotal = $this->db->count_all_results('', false);

        // Apply search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.nama', $search);
            $this->db->or_like('s.nim', $search);
            $this->db->or_like('r.rombel_nama', $search);
            $this->db->group_end();
        }

        // Count filtered records
        $recordsFiltered = $this->db->count_all_results('', false);

        // Fetch Data
        $this->db->select('s.*, r.rombel_nama');
        $this->db->order_by('s.nim', 'DESC');
        $this->db->limit($length, $start);
        $alumni = $this->db->get()->result();

        $data = [];
        $no = $start + 1;
        $level = $this->session->userdata('level');

        foreach ($alumni as $row) {
            // Photo logic
            $has_foto = !empty($row->foto);
            
            $nama_parts = explode(' ', trim($row->nama));
            $inisial = strtoupper(substr($nama_parts[0], 0, 1));
            if (count($nama_parts) > 1) {
                $inisial .= strtoupper(substr($nama_parts[1], 0, 1));
            }
            
            if ($has_foto) {
                $foto_url = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($row->foto);
                $fallback_avatar = 'https://ui-avatars.com/api/?name=' . urlencode($row->nama) . '&background=002366&color=fff&size=100';
                $img_html = "<img src='{$foto_url}' class='rounded-circle shadow-sm' style='width: 40px; height: 40px; object-fit: cover;' onerror=\"this.onerror=null;this.src='{$fallback_avatar}';\">";
                $img_html_mobile = "<img src='{$foto_url}' alt='Foto' class='rounded-circle border border-2 border-white shadow-sm' style='width: 50px; height: 50px; object-fit: cover;' onerror=\"this.onerror=null;this.src='{$fallback_avatar}';\">";
            } else {
                $colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-secondary'];
                $color = $colors[strlen($row->nama) % count($colors)];
                $text_class = in_array($color, ['bg-warning', 'bg-info']) ? 'text-dark' : 'text-white';
                $img_html = "<div class='rounded-circle shadow-sm {$color} {$text_class} d-flex align-items-center justify-content-center fw-bold' style='width: 40px; height: 40px; font-size: 14px;'>{$inisial}</div>";
                $img_html_mobile = "<div class='rounded-circle border border-2 border-white shadow-sm {$color} {$text_class} d-flex align-items-center justify-content-center fw-bold' style='width: 50px; height: 50px; font-size: 18px;'>{$inisial}</div>";
            }

            // Detail line
            $detail_html = "<div class='d-flex align-items-center gap-3'>";
            $detail_html .= $img_html;
            $detail_html .= "<div><h6 class='fw-bold mb-0'>" . htmlspecialchars($row->nama) . "</h6>";
            if (!empty($row->detail_alumni)) {
                $detail_html .= "<span class='text-muted small'><i class='bi bi-geo-alt'></i> " . htmlspecialchars($row->detail_alumni) . "</span>";
            }
            $detail_html .= "</div></div>";

            // Status Badge
            $status = $row->status_alumni ?? 'mencari_kerja';
            $badge_class = 'bg-secondary';
            $status_text = 'Mencari Kerja';
            if ($status == 'kuliah') { $badge_class = 'bg-primary'; $status_text = 'Kuliah'; }
            elseif ($status == 'kerja') { $badge_class = 'bg-success'; $status_text = 'Bekerja'; }
            elseif ($status == 'wirausaha') { $badge_class = 'bg-warning text-dark'; $status_text = 'Wirausaha'; }
            
            $status_html = "<span class='badge {$badge_class} bg-opacity-10 " . (strpos($badge_class, 'text-dark') === false ? 'text-'.substr($badge_class, 3) : '') . " rounded-pill px-3 py-2'>{$status_text}</span>";

            // Gender
            $jk_html = "<span class='badge bg-light text-primary border rounded-circle p-2'>" . strtoupper($row->jenis_kelamin) . "</span>";
            
            // Year (Lulus)
            $prefix = substr($row->nim, 0, 2);
            $tahun_lulus = is_numeric($prefix) ? (int)('20' . $prefix) + 3 : (isset($row->tahun_lulus) ? $row->tahun_lulus : '-');
            $lulus_html = "<span class='fw-bold text-dark'>{$tahun_lulus}</span>";

            // Action Buttons
            $action_html = "<div class='d-flex gap-1 justify-content-center'>";
            $action_html .= "<button class='btn btn-light btn-sm rounded-3 btn-view-alumni' data-nim='{$row->nim}' title='Detail'><i class='bi bi-eye'></i></button>";
            if ($level == 'administrator') {
                $action_html .= "<button class='btn btn-light btn-sm rounded-3 text-primary btn-edit-alumni' data-nim='{$row->nim}' data-nama='" . htmlspecialchars($row->nama) . "' data-status='{$status}' data-detail='" . htmlspecialchars($row->detail_alumni ?? '') . "' title='Edit Karir'><i class='bi bi-pencil-square'></i></button>";
                $action_html .= "<button class='btn btn-light btn-sm rounded-3 text-warning btn-aktifkan' data-nim='{$row->nim}' data-nama='" . htmlspecialchars($row->nama) . "' title='Aktifkan'><i class='bi bi-arrow-counterclockwise'></i></button>";
            }
            $action_html .= "</div>";

            // Mobile Card HTML
            $mobile_html = "
            <div class='p-card mb-3 border-0 shadow-sm card-mobile-alumni'>
                <div class='card-body p-3'>
                    <div class='d-flex align-items-center gap-3 mb-3'>
                        <div class='position-relative'>
                            {$img_html_mobile}
                        </div>
                        <div class='flex-grow-1'>
                            <h6 class='fw-bold mb-1 text-dark small'>" . htmlspecialchars($row->nama) . "</h6>
                            <div class='d-flex gap-1 flex-wrap'>
                                <span class='badge bg-dark bg-opacity-5 text-muted extra-small rounded-pill'>NIS: {$row->nim}</span>
                                <span class='badge bg-accent bg-opacity-10 text-dark extra-small rounded-pill'>Grad '{$prefix}</span>
                                {$status_html}
                            </div>
                        </div>
                        <div class='dropdown'>
                            <button class='btn btn-light btn-sm rounded-circle p-0' style='width:28px; height:28px;' data-bs-toggle='dropdown'>
                                <i class='bi bi-three-dots-vertical' style='font-size: 0.7rem;'></i>
                            </button>
                            <ul class='dropdown-menu dropdown-menu-end border-0 shadow-sm small'>
                                <li><a class='dropdown-item py-2 btn-view-alumni' href='javascript:void(0)' data-nim='{$row->nim}'><i class='bi bi-eye me-2'></i> Detail</a></li>";
            
            if ($level == 'administrator') {
                $mobile_html .= "
                                <li><a class='dropdown-item py-2 text-primary btn-edit-alumni' href='javascript:void(0)' data-nim='{$row->nim}' data-nama='" . htmlspecialchars($row->nama) . "' data-status='{$status}' data-detail='" . htmlspecialchars($row->detail_alumni ?? '') . "'><i class='bi bi-pencil-square me-2'></i> Edit Karir</a></li>
                                <li><a class='dropdown-item py-2 text-warning btn-aktifkan' href='javascript:void(0)' data-nim='{$row->nim}' data-nama='" . htmlspecialchars($row->nama) . "'><i class='bi bi-arrow-counterclockwise me-2'></i> Aktifkan</a></li>";
            }
            
            $mobile_html .= "
                            </ul>
                        </div>
                    </div>
                </div>
            </div>";

            $data[] = [
                $no++,
                "<b>{$row->nim}</b><br><small class='text-muted'>NIS</small>",
                $detail_html,
                $jk_html,
                $lulus_html,
                $status_html,
                "<span class='badge bg-light text-dark border'>".($row->rombel_nama ?? '-')."</span>",
                $action_html,
                $mobile_html // Extra column for mobile view
            ];
        }

        echo json_encode([
            "draw" => $draw,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ]);
    }

    /**
     * Memperbarui status karir alumni (Kuliah, Kerja, Wirausaha)
     * Diakses oleh Alumni dari Dashboard mereka
     */
    public function update_status()
    {
        // Hanya siswa/alumni yang bisa mengakses
        if ($this->session->userdata('level') != 'siswa') {
            redirect('home');
        }

        $username = $this->session->userdata('username');
        $status = $this->input->post('status_alumni');
        $detail = $this->input->post('detail_alumni');

        // Pastikan siswa ini memang alumni (Status 2)
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa || $siswa['status'] != 2) {
            $this->session->set_flashdata('error', 'Akses ditolak. Fitur ini hanya untuk Alumni.');
            redirect('home');
        }

        $data = [
            'status_alumni' => $status,
            'detail_alumni' => $detail,
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        $this->db->where('nim', $username);
        $this->db->update('tbl_siswa', $data);

        $this->session->set_flashdata('success', 'Data karir Alumni berhasil diperbarui! Sukses selalu! 🎓✨');
        redirect('home');
    }

    /**
     * Menampilkan modal detail alumni
     */
    public function modal_view()
    {
        $nim = $this->input->get('nim');
        $this->db->select('s.*, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.nim', $nim);
        $data['siswa'] = $this->db->get()->row_array();
        
        $this->load->view('modal/modal_view_alumni', $data);
    }

    /**
     * Mengambil detail alumni dalam format JSON
     */
    public function get_detail()
    {
        $nim = $this->input->post('nim');
        $this->db->select('s.*, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.nim', $nim);
        $siswa = $this->db->get()->row_array();
        
        if ($siswa) {
            $siswa['has_foto'] = !empty($siswa['foto']);
            $siswa['foto_url'] = !empty($siswa['foto']) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($siswa['foto']) : '';
            echo json_encode(['success' => true, 'data' => $siswa]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
        }
    }

    /**
     * Halaman Portal Tracer Study Publik (Tanpa Login)
     */
    public function tracer()
    {
        $data = [
            'judul' => 'Portal Alumni - Tracer Study'
        ];
        
        $this->load->view('alumni/tracer_portal', $data);
    }

    /**
     * Verifikasi Data Alumni untuk Update Mandiri
     */
    public function verifikasi_tracer()
    {
        $nama = $this->input->post('nama');
        $nis = $this->input->post('nis');

        if (empty($nama) || empty($nis)) {
            echo json_encode(['success' => false, 'message' => 'Nama dan NIS wajib diisi.']);
            return;
        }

        // Cari alumni yang cocok
        $this->db->group_start();
            $this->db->where('nama', $nama);
            $this->db->or_where('nama', strtoupper($nama));
        $this->db->group_end();
        $this->db->where('nim', $nis);
        $this->db->where('status', 2); // Harus alumni
        $alumni = $this->db->get('tbl_siswa')->row();

        if ($alumni) {
            echo json_encode([
                'success' => true, 
                'data' => [
                    'nim' => $alumni->nim,
                    'nama' => $alumni->nama,
                    'status_alumni' => $alumni->status_alumni,
                    'detail_alumni' => $alumni->detail_alumni
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan. Pastikan Nama Lengkap dan NIS sudah benar sesuai data kelulusan.']);
        }
    }

    /**
     * Memperbarui data alumni oleh Admin
     */
    public function update_admin()
    {
        // Hanya administrator yang bisa mengakses
        if ($this->session->userdata('level') != 'administrator') {
            echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
            return;
        }

        $nim = $this->input->post('nim');
        $status = $this->input->post('status_alumni');
        $detail = $this->input->post('detail_alumni');

        if (empty($nim)) {
            echo json_encode(['success' => false, 'message' => 'NIM tidak valid.']);
            return;
        }

        $data = [
            'status_alumni' => $status,
            'detail_alumni' => $detail,
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        $this->db->where('nim', $nim);
        $result = $this->db->update('tbl_siswa', $data);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Data alumni berhasil diperbarui oleh Admin.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
    }

    /**
     * Update data karir oleh alumni secara mandiri (Tracer Study)
     */
    public function update_mandiri()
    {
        $nim = $this->input->post('nim');
        $status = $this->input->post('status_alumni');
        $detail = $this->input->post('detail_alumni');

        if (empty($nim)) {
            echo json_encode(['success' => false, 'message' => 'NIM tidak valid.']);
            return;
        }

        // Pastikan NIM ini memang alumni
        $this->db->where(['nim' => $nim, 'status' => 2]);
        $check = $this->db->get('tbl_siswa')->row();

        if (!$check) {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan atau bukan alumni.']);
            return;
        }

        $data = [
            'status_alumni' => $status,
            'detail_alumni' => $detail,
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        $this->db->where('nim', $nim);
        $result = $this->db->update('tbl_siswa', $data);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Terima kasih! Data karir Anda berhasil diperbarui. Sukses selalu!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
    }

}
