<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kepsek_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    // 1. Ringkasan Pelanggaran berdasarkan periode & semester aktif
    public function get_pelanggaran_periode($start_date = null, $end_date = null, $semester = 'active') {
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $this->db->select('COUNT(id) as total_pelanggaran, SUM(pelanggaran_point) as total_poin');
        $this->db->from('tbl_pelanggaran_siswa');
        if (!empty($start_date)) {
            $this->db->where('pelanggaran_tgl >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('pelanggaran_tgl <=', $end_date);
        }
        if ($semester !== 'all' && $semester !== null && $semester !== '' && $this->Pelanggaran_model->has_semester_column()) {
            $target_sem = ($semester === 'active') ? get_semester_aktif($this) : normalize_semester_name($semester, get_semester_aktif($this));
            $this->db->where('semester', $target_sem);
        }
        return $this->db->get()->row();
    }

    public function get_pelanggaran_mingguan() {
        return $this->get_pelanggaran_periode(date('Y-m-d', strtotime('-7 days')));
    }

    // 2. Ringkasan Reward berdasarkan periode
    public function get_reward_periode($start_date = null, $end_date = null) {
        $this->db->select('COUNT(pr.id) as total_reward, SUM(r.reward_point) as total_poin');
        $this->db->from('tbl_pengajuan_reward pr');
        $this->db->join('tbl_reward r', 'r.reward_id = pr.reward_id', 'left');
        $this->db->where('pr.status', 'approved');
        if (!empty($start_date)) {
            $this->db->where('pr.tanggal_pengajuan >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('pr.tanggal_pengajuan <=', $end_date);
        }
        return $this->db->get()->row();
    }

    public function get_reward_mingguan() {
        return $this->get_reward_periode(date('Y-m-d', strtotime('-7 days')));
    }

    // 3. Ringkasan Absensi PPP oleh guru di kelas berdasarkan periode
    public function get_absensi_ppp_periode($start_date = null, $end_date = null) {
        $this->db->select('g.guru_namalengkap, COUNT(DISTINCT a.tanggal, a.jadwal_id) as total_sesi');
        $this->db->from('tbl_absensi_ppp a');
        $this->db->join('tbl_jadwal j', 'a.jadwal_id = j.id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        if (!empty($start_date)) {
            $this->db->where('a.tanggal >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('a.tanggal <=', $end_date);
        }
        $this->db->where('g.guru_namalengkap IS NOT NULL');
        $this->db->group_by('g.guru_id');
        $this->db->order_by('total_sesi', 'DESC');
        $this->db->limit(10);
        return $this->db->get()->result();
    }

    public function get_absensi_ppp_mingguan() {
        return $this->get_absensi_ppp_periode(date('Y-m-d', strtotime('-7 days')));
    }

    // 4. Ringkasan kehadiran siswa berdasarkan periode
    public function get_kehadiran_siswa_periode($start_date = null, $end_date = null) {
        $this->db->select('keterangan, COUNT(id) as total');
        $this->db->from('absensi_siswa');
        if (!empty($start_date)) {
            $this->db->where('tanggal >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('tanggal <=', $end_date);
        }
        $this->db->group_by('keterangan');
        $result = $this->db->get()->result();
        
        $summary = [
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0
        ];
        
        foreach($result as $r) {
            $ket = strtolower(trim($r->keterangan));
            if(isset($summary[$ket])) {
                $summary[$ket] += $r->total;
            } else if ($ket == 'bolos') {
                $summary['alpa'] += $r->total;
            } else {
                $summary['hadir'] += $r->total;
            }
        }
        return $summary;
    }

    public function get_kehadiran_siswa_mingguan() {
        return $this->get_kehadiran_siswa_periode(date('Y-m-d', strtotime('-7 days')));
    }

    // 5. Ringkasan ketidakhadiran guru berdasarkan periode
    public function get_ketidakhadiran_guru_periode($start_date = null, $end_date = null) {
        $this->db->select('keterangan, COUNT(id) as total');
        $this->db->from('tbl_piket_guru_absen');
        if (!empty($start_date)) {
            $this->db->where('tanggal >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('tanggal <=', $end_date);
        }
        $this->db->group_by('keterangan');
        $result = $this->db->get()->result();
        
        $summary = [
            'sakit' => 0,
            'izin' => 0,
            'dinas luar' => 0,
            'tanpa keterangan' => 0
        ];
        
        foreach($result as $r) {
            $ket = strtolower(trim($r->keterangan));
            if(isset($summary[$ket])) {
                $summary[$ket] += $r->total;
            }
        }
        return $summary;
    }

    public function get_ketidakhadiran_guru_mingguan() {
        return $this->get_ketidakhadiran_guru_periode(date('Y-m-d', strtotime('-7 days')));
    }

    // 6. Ringkasan guru menggunakan aplikasi akademik
    public function get_penggunaan_aplikasi_guru() {
        // Guru aktif
        $this->db->where('status', 1);
        $total_guru = $this->db->count_all_results('tbl_guru');
        
        // Guru yang sudah menggunakan (menginput absensi mapel)
        $this->db->select('COUNT(DISTINCT j.guru_id) as guru_aktif');
        $this->db->from('tbl_absensi_mapel am');
        $this->db->join('tbl_jadwal j', 'am.mapel_id = j.mapel_id AND am.rombel_id = j.rombel_id', 'inner');
        $this->db->where('am.tanggal >=', date('Y-m-d', strtotime('-7 days')));
        $row = $this->db->get()->row();
        
        $guru_aktif = $row ? $row->guru_aktif : 0;
        
        return [
            'total_guru' => $total_guru,
            'sudah_menggunakan' => $guru_aktif,
            'belum_menggunakan' => max(0, $total_guru - $guru_aktif)
        ];
    }

    // 7. Status Monitoring PPP Hari Ini
    public function get_status_ppp_hari_ini() {
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hari_ini = $hari_map[date('l')] ?? date('l');
        $tanggal_ini = date('Y-m-d');

        $this->db->select('j.id as jadwal_id, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "' . $tanggal_ini . '") as sudah_input');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();
        $this->db->where('j.hari', $hari_ini);

        $res = $this->db->get()->result();
        $total = count($res);
        $sudah = 0;
        foreach ($res as $r) {
            if ($r->sudah_input > 0) $sudah++;
        }

        return [
            'hari' => $hari_ini,
            'tanggal' => $tanggal_ini,
            'total_kelas' => $total,
            'sudah_input' => $sudah,
            'belum_input' => max(0, $total - $sudah),
            'persen' => $total > 0 ? round(($sudah / $total) * 100) : 0
        ];
    }

    // 8. Live Status KBM Hari Ini (Ringkasan)
    public function get_status_kbm_hari_ini() {
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hari_ini = $hari_map[date('l')] ?? date('l');
        $tanggal_ini = date('Y-m-d');

        // Total jadwal hari ini
        $this->db->from('tbl_jadwal');
        $this->db->where('hari', $hari_ini);
        $total_jadwal = $this->db->count_all_results();

        // Jadwal yang sudah terisi absen mapel hari ini
        $this->db->select('COUNT(DISTINCT CONCAT(mapel_id, "-", rombel_id)) as total_terlaksana');
        $this->db->from('tbl_absensi_mapel');
        $this->db->where('tanggal', $tanggal_ini);
        $row = $this->db->get()->row();
        $terlaksana = $row ? (int)$row->total_terlaksana : 0;

        return [
            'hari' => $hari_ini,
            'tanggal' => $tanggal_ini,
            'total_jadwal' => $total_jadwal,
            'terlaksana' => $terlaksana,
            'belum' => max(0, $total_jadwal - $terlaksana),
            'persen' => $total_jadwal > 0 ? round(($terlaksana / $total_jadwal) * 100) : 0
        ];
    }

    // 9. Laporan Kebersihan & Kerapihan Kelas berdasarkan periode (Harian, Mingguan, Bulanan)
    public function get_laporan_kebersihan($limit = 10, $start_date = null, $end_date = null) {
        // Cek tabel ada atau buat jika belum ada
        if (!$this->db->table_exists('tbl_pelanggaran_kelas')) {
            $this->db->query("CREATE TABLE IF NOT EXISTS tbl_pelanggaran_kelas (
                id INT AUTO_INCREMENT PRIMARY KEY,
                rombel_id INT NOT NULL,
                tipe ENUM('pelanggaran', 'reward') NOT NULL,
                point INT NOT NULL,
                keterangan TEXT,
                tanggal DATE NOT NULL,
                guru_nip VARCHAR(50),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        }

        // Ambil data log kelas dengan filter periode tanggal
        $this->db->select('pk.*, r.rombel_nama, g.guru_namalengkap');
        $this->db->from('tbl_pelanggaran_kelas pk');
        $this->db->join('tbl_rombel r', 'pk.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'pk.guru_nip = g.guru_nip', 'left');
        if (!empty($start_date)) {
            $this->db->where('pk.tanggal >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('pk.tanggal <=', $end_date);
        }
        $this->db->order_by('pk.tanggal', 'DESC');
        $this->db->order_by('pk.id', 'DESC');
        $all_logs = $this->db->get()->result();

        $total_catatan = count($all_logs);
        $total_bersih_reward = 0;
        $total_kotor_pelanggaran = 0;
        $poin_reward = 0;
        $poin_pelanggaran = 0;

        $kelas_score = [];
        $kebersihan_logs = [];

        foreach ($all_logs as $log) {
            $ket = strtolower($log->keterangan ?? '');
            $is_kebersihan = (
                strpos($ket, 'bersih') !== false ||
                strpos($ket, 'rapi') !== false ||
                strpos($ket, 'sampah') !== false ||
                strpos($ket, 'kotor') !== false ||
                strpos($ket, 'lingkungan') !== false
            );

            if ($is_kebersihan || $total_catatan <= 15) {
                $kebersihan_logs[] = $log;
            }

            if ($log->tipe === 'reward') {
                $total_bersih_reward++;
                $poin_reward += (int)$log->point;
            } else {
                $total_kotor_pelanggaran++;
                $poin_pelanggaran += (int)$log->point;
            }

            $rid = $log->rombel_id;
            if (!isset($kelas_score[$rid])) {
                $kelas_score[$rid] = [
                    'rombel_id' => $rid,
                    'rombel_nama' => $log->rombel_nama ?: 'Kelas ' . $rid,
                    'reward_poin' => 0,
                    'pelanggaran_poin' => 0,
                    'net_poin' => 0,
                    'count_reward' => 0,
                    'count_pelanggaran' => 0
                ];
            }

            if ($log->tipe === 'reward') {
                $kelas_score[$rid]['reward_poin'] += (int)$log->point;
                $kelas_score[$rid]['count_reward']++;
                $kelas_score[$rid]['net_poin'] += (int)$log->point;
            } else {
                $kelas_score[$rid]['pelanggaran_poin'] += (int)$log->point;
                $kelas_score[$rid]['count_pelanggaran']++;
                $kelas_score[$rid]['net_poin'] -= (int)$log->point;
            }
        }

        // Kelas Terbersih (Net Poin Tertinggi)
        $kelas_terbersih = array_values($kelas_score);
        usort($kelas_terbersih, function($a, $b) {
            return $b['net_poin'] <=> $a['net_poin'];
        });

        // Kelas Perlu Perhatian / Pembinaan
        $kelas_perlu_perhatian = array_filter($kelas_score, function($item) {
            return $item['count_pelanggaran'] > 0;
        });
        usort($kelas_perlu_perhatian, function($a, $b) {
            return $b['pelanggaran_poin'] <=> $a['pelanggaran_poin'];
        });

        // Ambil data laporan publik dari tbl_kebersihan_harian (fallback ke tbl_kebersihan)
        $lapor_publik = [];
        $total_lapor_publik = 0;
        $total_lapor_menunggu = 0;
        $total_lapor_proses = 0;
        $total_lapor_selesai = 0;

        $table_kebersihan = $this->db->table_exists('tbl_kebersihan_harian') ? 'tbl_kebersihan_harian' : 'tbl_kebersihan';

        if ($this->db->table_exists($table_kebersihan)) {
            $this->db->select('k.*, r.rombel_nama');
            $this->db->from($table_kebersihan . ' k');
            $this->db->join('tbl_rombel r', 'k.rombel_id = r.rombel_id', 'left');
            if (!empty($start_date)) {
                $this->db->where('k.tanggal >=', $start_date);
            }
            if (!empty($end_date)) {
                $this->db->where('k.tanggal <=', $end_date);
            }
            $this->db->order_by('k.tanggal', 'DESC');
            $this->db->order_by('k.id', 'DESC');
            if ($limit > 0) {
                $this->db->limit($limit);
            }
            $lapor_publik = $this->db->get()->result();

            // Total count pengaduan dengan filter periode
            $this->db->from($table_kebersihan);
            if (!empty($start_date)) $this->db->where('tanggal >=', $start_date);
            if (!empty($end_date)) $this->db->where('tanggal <=', $end_date);
            $total_lapor_publik = $this->db->count_all_results();

            $this->db->from($table_kebersihan);
            $this->db->where('status', 'menunggu');
            if (!empty($start_date)) $this->db->where('tanggal >=', $start_date);
            if (!empty($end_date)) $this->db->where('tanggal <=', $end_date);
            $total_lapor_menunggu = $this->db->count_all_results();

            $this->db->from($table_kebersihan);
            $this->db->where('status', 'proses');
            if (!empty($start_date)) $this->db->where('tanggal >=', $start_date);
            if (!empty($end_date)) $this->db->where('tanggal <=', $end_date);
            $total_lapor_proses = $this->db->count_all_results();

            $this->db->from($table_kebersihan);
            $this->db->where('status', 'selesai');
            if (!empty($start_date)) $this->db->where('tanggal >=', $start_date);
            if (!empty($end_date)) $this->db->where('tanggal <=', $end_date);
            $total_lapor_selesai = $this->db->count_all_results();

            // Total keseluruhan tanpa filter periode
            $total_lapor_semua = $this->db->count_all($table_kebersihan);
        }

        return [
            'total_catatan' => $total_catatan,
            'total_bersih_reward' => $total_bersih_reward,
            'total_kotor_pelanggaran' => $total_kotor_pelanggaran,
            'poin_reward' => $poin_reward,
            'poin_pelanggaran' => $poin_pelanggaran,
            'kelas_terbersih' => array_slice($kelas_terbersih, 0, 5),
            'kelas_perlu_perhatian' => array_slice(array_values($kelas_perlu_perhatian), 0, 5),
            'recent_logs' => array_slice(!empty($kebersihan_logs) ? $kebersihan_logs : $all_logs, 0, $limit),
            'lapor_publik' => $lapor_publik,
            'total_lapor_publik' => $total_lapor_publik,
            'total_lapor_semua' => $total_lapor_semua ?? 0,
            'total_lapor_menunggu' => $total_lapor_menunggu,
            'total_lapor_proses' => $total_lapor_proses,
            'total_lapor_selesai' => $total_lapor_selesai
        ];
    }

    public function get_rombel_list() {
        return $this->db->order_by('rombel_nama', 'ASC')->get('tbl_rombel')->result();
    }

    public function simpan_kebersihan($data) {
        $table_kebersihan = $this->db->table_exists('tbl_kebersihan_harian') ? 'tbl_kebersihan_harian' : 'tbl_kebersihan';
        $saved = $this->db->insert($table_kebersihan, $data);

        // Jika laporan ditujukan spesifik untuk sebuah rombel/kelas, sinkronkan juga ke tbl_pelanggaran_kelas
        if ($saved && !empty($data['rombel_id'])) {
            if (!$this->db->table_exists('tbl_pelanggaran_kelas')) {
                $this->db->query("CREATE TABLE IF NOT EXISTS tbl_pelanggaran_kelas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    rombel_id INT NOT NULL,
                    tipe ENUM('pelanggaran', 'reward') NOT NULL,
                    point INT NOT NULL,
                    keterangan TEXT,
                    tanggal DATE NOT NULL,
                    guru_nip VARCHAR(50),
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
            }

            $skor = (int)($data['skor'] ?? 2);
            $tipe = ($skor >= 4) ? 'reward' : 'pelanggaran';
            $poin = ($tipe === 'reward') ? 10 : 10;
            $this->db->insert('tbl_pelanggaran_kelas', [
                'rombel_id'   => $data['rombel_id'],
                'tipe'        => $tipe,
                'point'       => $poin,
                'keterangan'  => '[Lapor Kebersihan] ' . ($data['area_nama'] ?? '') . ': ' . ($data['keterangan'] ?? ''),
                'tanggal'     => $data['tanggal'] ?? date('Y-m-d'),
                'guru_nip'    => $data['petugas_nama'] ?? 'Lapor Publik',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        }

        return $saved;
    }

    public function update_status_kebersihan($id, $status) {
        $table_kebersihan = $this->db->table_exists('tbl_kebersihan_harian') ? 'tbl_kebersihan_harian' : 'tbl_kebersihan';
        if ($this->db->table_exists($table_kebersihan)) {
            $this->db->where('id', $id)->update($table_kebersihan, ['status' => $status]);
            return true;
        }
        return false;
    }

    // 10. Cek Guru Ulang Tahun Hari Ini
    public function get_guru_ultah_hari_ini() {
        $guru_ultah = [];
        $semua_guru = $this->db->get_where('tbl_guru', ['status' => 1])->result();
        $hari_ini_md = date('md');

        foreach ($semua_guru as $g) {
            $is_ultah = false;
            if (isset($g->guru_tgl_lahir) && !empty($g->guru_tgl_lahir) && $g->guru_tgl_lahir != '0000-00-00' && $g->guru_tgl_lahir != '1970-01-01') {
                if (date('md', strtotime($g->guru_tgl_lahir)) == $hari_ini_md) {
                    $is_ultah = true;
                }
            } else {
                $nip = preg_replace('/[^0-9]/', '', (string)$g->guru_nip);
                if (strlen($nip) >= 18) {
                    $bulan = substr($nip, 4, 2);
                    $tanggal = substr($nip, 6, 2);
                    if ($bulan . $tanggal == $hari_ini_md) {
                        $is_ultah = true;
                    }
                }
            }
            if ($is_ultah) {
                $guru_ultah[] = $g;
            }
        }
        return $guru_ultah;
    }

    // 11. Cek Siswa Ulang Tahun Hari Ini
    public function get_siswa_ultah_hari_ini() {
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('MONTH(tbl_siswa.tgl_lahir) =', (int)date('m'));
        $this->db->where('DAY(tbl_siswa.tgl_lahir) =', (int)date('d'));
        $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        return $this->db->get()->result();
    }

    // 12. Fitur Live KBM Guru Sedang Mengajar Beserta Foto & Lokasi Kelas untuk Kepala Sekolah
    public function get_guru_live_mengajar($tanggal = null, $jam_target = null) {
        if (empty($tanggal)) {
            $tanggal = date('Y-m-d');
        }
        if (empty($jam_target)) {
            $jam_target = date('H:i');
        }

        $hari_map = [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
            'Sunday'    => 'Minggu'
        ];
        $hari_ini = $hari_map[date('l', strtotime($tanggal))] ?? date('l', strtotime($tanggal));

        // Sinkronkan absensi guru hari ini ke tbl_monitoring_kbm jika Kbm_model ada
        if (file_exists(APPPATH . 'models/Kbm_model.php')) {
            $this->load->model('Kbm_model');
            if (method_exists($this->Kbm_model, 'sync_absensi_guru_ke_monitoring')) {
                $this->Kbm_model->sync_absensi_guru_ke_monitoring($tanggal);
            }
        }

        // Ambil tahun ajaran aktif
        $ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $ta_id = $ta ? $ta->tahun_id : null;

        $sql = "
            SELECT 
                j.id as jadwal_id,
                j.rombel_id,
                r.rombel_nama,
                j.guru_id,
                g.guru_namalengkap,
                g.guru_nip,
                g.guru_nohp,
                g.foto,
                j.mapel_id,
                m.nama_mapel,
                j.hari,
                j.jam_mulai,
                j.jam_selesai,
                j.hari_2,
                j.jam_mulai_2,
                j.jam_selesai_2,
                mk.id as monitoring_id,
                mk.status as kbm_status,
                mk.keterangan as kbm_keterangan,
                mk.reported_by,
                mk.updated_at as kbm_waktu_lapor,
                am.total_absen_mapel,
                ap.total_absen_ppp,
                jp.total_jurnal_ppp
            FROM tbl_jadwal j
            INNER JOIN tbl_rombel r ON j.rombel_id = r.rombel_id
            LEFT JOIN tbl_guru g ON j.guru_id = g.guru_id
            LEFT JOIN tbl_mapel m ON j.mapel_id = m.id
            LEFT JOIN tbl_monitoring_kbm mk ON mk.jadwal_id = j.id AND mk.tanggal = '{$tanggal}'
            LEFT JOIN (
                SELECT mapel_id, rombel_id, COUNT(*) as total_absen_mapel 
                FROM tbl_absensi_mapel 
                WHERE tanggal = '{$tanggal}' 
                GROUP BY mapel_id, rombel_id
            ) am ON am.mapel_id = j.mapel_id AND am.rombel_id = j.rombel_id
            LEFT JOIN (
                SELECT jadwal_id, COUNT(*) as total_absen_ppp 
                FROM tbl_absensi_ppp 
                WHERE tanggal = '{$tanggal}' 
                GROUP BY jadwal_id
            ) ap ON ap.jadwal_id = j.id
            LEFT JOIN (
                SELECT jadwal_id, COUNT(*) as total_jurnal_ppp 
                FROM tbl_jurnal_ppp 
                WHERE tanggal = '{$tanggal}' 
                GROUP BY jadwal_id
            ) jp ON jp.jadwal_id = j.id
            WHERE (j.hari = '{$hari_ini}' OR j.hari_2 = '{$hari_ini}')
            " . ($ta_id ? " AND r.tahun_id = '{$ta_id}'" : "") . "
            ORDER BY 
                CASE WHEN j.hari = '{$hari_ini}' THEN j.jam_mulai ELSE j.jam_mulai_2 END ASC,
                SUBSTRING_INDEX(r.rombel_nama, ' - ', 1) ASC,
                CAST(SUBSTRING_INDEX(r.rombel_nama, ' - ', -1) AS UNSIGNED) ASC
        ";

        $records = $this->db->query($sql)->result();

        $daftar_slot = [];
        $jadwal_list = [];
        $slot_aktif = null;
        $status_sesi = 'selesai_kbm';
        $keterangan_sesi = 'Di luar jam KBM sekolah';

        // 1. Kumpulkan seluruh slot waktu yang ada hari ini
        foreach ($records as $rec) {
            $jm = ($rec->hari == $hari_ini) ? trim($rec->jam_mulai) : trim($rec->jam_mulai_2);
            $js = ($rec->hari == $hari_ini) ? trim($rec->jam_selesai) : trim($rec->jam_selesai_2);

            if (empty($jm) || empty($js)) continue;

            $slot_key = $jm . ' - ' . $js;
            if (!isset($daftar_slot[$slot_key])) {
                $daftar_slot[$slot_key] = [
                    'slot'        => $slot_key,
                    'jam_mulai'   => $jm,
                    'jam_selesai' => $js,
                    'total_kelas' => 0,
                    'total_masuk' => 0,
                    'total_ada_tugas' => 0,
                    'total_tanpa_tugas' => 0,
                    'total_belum' => 0,
                ];
            }
        }

        // Urutkan daftar slot berdasarkan jam_mulai
        uasort($daftar_slot, function($a, $b) {
            return strcmp($a['jam_mulai'], $b['jam_mulai']);
        });

        // 2. Tentukan sesi aktif saat ini berdasarkan jam_target
        $slot_keys = array_keys($daftar_slot);
        if (!empty($slot_keys)) {
            $first_slot = reset($daftar_slot);
            $last_slot  = end($daftar_slot);

            if ($jam_target < $first_slot['jam_mulai']) {
                $status_sesi = 'sebelum_kbm';
                $slot_aktif  = $first_slot['slot'];
                $keterangan_sesi = 'KBM belum dimulai. Sesi pertama dimulai pukul ' . $first_slot['jam_mulai'] . ' WIB';
            } elseif ($jam_target > $last_slot['jam_selesai']) {
                $status_sesi = 'selesai_kbm';
                $slot_aktif  = $last_slot['slot'];
                $keterangan_sesi = 'KBM hari ini telah selesai (berakhir pukul ' . $last_slot['jam_selesai'] . ' WIB)';
            } else {
                $found_active = false;
                $prev_slot = null;
                $next_slot = null;

                foreach ($daftar_slot as $slot_info) {
                    if ($jam_target >= $slot_info['jam_mulai'] && $jam_target <= $slot_info['jam_selesai']) {
                        $status_sesi = 'aktif';
                        $slot_aktif  = $slot_info['slot'];
                        $keterangan_sesi = 'Sesi KBM Sedang Berlangsung (' . $slot_info['slot'] . ' WIB)';
                        $found_active = true;
                        break;
                    }

                    if ($jam_target < $slot_info['jam_mulai'] && !$next_slot) {
                        $next_slot = $slot_info;
                    }
                    if ($jam_target > $slot_info['jam_selesai']) {
                        $prev_slot = $slot_info;
                    }
                }

                if (!$found_active) {
                    $status_sesi = 'istirahat';
                    $slot_aktif  = $next_slot ? $next_slot['slot'] : ($prev_slot ? $prev_slot['slot'] : $first_slot['slot']);
                    $istirahat_info = '';
                    if ($prev_slot && $next_slot) {
                        $istirahat_info = " ({$prev_slot['jam_selesai']} - {$next_slot['jam_mulai']})";
                    }
                    $keterangan_sesi = 'Saat ini Jam Istirahat' . $istirahat_info . ' • Sesi berikutnya: ' . ($next_slot ? $next_slot['slot'] : $slot_aktif);
                }
            }
        }

        // 3. Normalisasi data jadwal, foto guru, status kehadiran
        $summary = [
            'total_guru_mengajar'  => 0,
            'total_ada_tugas'      => 0,
            'total_tanpa_tugas'    => 0,
            'total_belum_lapor'    => 0,
            'total_kbm_slot_aktif' => 0,
            'total_semua_jadwal'   => count($records)
        ];

        foreach ($records as $row) {
            $jm = ($row->hari == $hari_ini) ? trim($row->jam_mulai) : trim($row->jam_mulai_2);
            $js = ($row->hari == $hari_ini) ? trim($row->jam_selesai) : trim($row->jam_selesai_2);
            if (empty($jm) || empty($js)) continue;

            $slot_key = $jm . ' - ' . $js;
            $row->slot = $slot_key;
            $row->jam_mulai_efektif = $jm;
            $row->jam_selesai_efektif = $js;

            // Auto-detect kehadiran jika guru sudah menginput absensi di kelas
            $guru_sudah_absen = (!empty($row->total_absen_mapel) && $row->total_absen_mapel > 0)
                             || (!empty($row->total_absen_ppp) && $row->total_absen_ppp > 0)
                             || (!empty($row->total_jurnal_ppp) && $row->total_jurnal_ppp > 0);

            if ($guru_sudah_absen && empty($row->kbm_status)) {
                $row->kbm_status = 'masuk';
                if (!empty($row->total_absen_mapel)) {
                    $row->kbm_keterangan = 'Hadir di kelas (' . $row->total_absen_mapel . ' siswa diabsen guru)';
                } elseif (!empty($row->total_absen_ppp)) {
                    $row->kbm_keterangan = 'Hadir di kelas (' . $row->total_absen_ppp . ' siswa diabsen PPP)';
                } else {
                    $row->kbm_keterangan = 'Hadir di kelas (Jurnal PPP diisi guru)';
                }
            }

            if (empty($row->kbm_status)) {
                $row->kbm_status = 'belum';
            }

            // Normalisasi URL Foto Guru
            $foto_file = $row->foto;
            $foto_path = FCPATH . 'assets/foto_guru/' . $foto_file;
            if (!empty($foto_file) && file_exists($foto_path) && is_file($foto_path)) {
                $row->foto_url = base_url('assets/foto_guru/' . $foto_file);
            } else {
                $nama_clean = urlencode($row->guru_namalengkap ?: 'Guru SMAN 4');
                $row->foto_url = 'https://ui-avatars.com/api/?name=' . $nama_clean . '&background=4f46e5&color=fff&size=128&bold=true';
            }

            // Ekstrak tingkat rombel
            $rombel_parts = explode('-', $row->rombel_nama);
            $row->tingkat = trim($rombel_parts[0] ?? '');

            // Hitung statistik slot
            if (isset($daftar_slot[$slot_key])) {
                $daftar_slot[$slot_key]['total_kelas']++;
                if ($row->kbm_status == 'masuk') {
                    $daftar_slot[$slot_key]['total_masuk']++;
                } elseif ($row->kbm_status == 'ada_tugas') {
                    $daftar_slot[$slot_key]['total_ada_tugas']++;
                } elseif ($row->kbm_status == 'tanpa_tugas') {
                    $daftar_slot[$slot_key]['total_tanpa_tugas']++;
                } else {
                    $daftar_slot[$slot_key]['total_belum']++;
                }
            }

            $is_current = ($slot_key === $slot_aktif);
            $row->is_current_slot = $is_current;

            if ($is_current) {
                $summary['total_kbm_slot_aktif']++;
                if ($row->kbm_status == 'masuk') {
                    $summary['total_guru_mengajar']++;
                } elseif ($row->kbm_status == 'ada_tugas') {
                    $summary['total_ada_tugas']++;
                } elseif ($row->kbm_status == 'tanpa_tugas') {
                    $summary['total_tanpa_tugas']++;
                } else {
                    $summary['total_belum_lapor']++;
                }
            }

            $jadwal_list[] = $row;
        }

        return [
            'tanggal'         => $tanggal,
            'tanggal_label'   => date('d M Y', strtotime($tanggal)),
            'hari'            => $hari_ini,
            'jam_sekarang'    => $jam_target,
            'status_sesi'     => $status_sesi,
            'slot_aktif'      => $slot_aktif,
            'keterangan_sesi' => $keterangan_sesi,
            'daftar_slot'     => array_values($daftar_slot),
            'jadwal_list'     => $jadwal_list,
            'summary'         => $summary
        ];
    }
}
