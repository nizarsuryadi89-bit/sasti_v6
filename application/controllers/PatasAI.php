<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PatasAI extends CI_Controller
{

    private $api_key = '';
    private $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent';

    public function __construct()
    {
        parent::__construct();
        $this->api_key = getenv('GEMINI_API_KEY') ?: '';
        // Memuat library atau model yang dibutuhkan
        // $this->load->model('nama_model');
    }

    public function index()
    {
        $data['judul'] = 'PatasAI Assistant';
        $this->load->view('head', $data);
        $this->load->view('ai_chat', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Fungsi utama untuk berkomunikasi dengan Gemini API
     * @param string $prompt Prompt yang akan dikirim ke AI
     * @return mixed Array response dari Gemini atau false jika gagal
     */
    private function _send_to_gemini($prompt)
    {
        if ($this->api_key === '') {
            return ['success' => false, 'error_message' => 'Kunci API Gemini belum dikonfigurasi.'];
        }

        $url = $this->api_url . '?key=' . $this->api_key;

        $data = array(
            "contents" => array(
                array(
                    "parts" => array(
                        array("text" => $prompt)
                    )
                )
            ),
            "generationConfig" => array(
                "temperature" => 0.7,
                "topK" => 40,
                "topP" => 0.95,
                "maxOutputTokens" => 8192,
            )
        );

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['success' => false, 'error_message' => 'cURL Error: ' . $error];
        }

        if ($httpcode >= 200 && $httpcode < 300) {
            $parsed = json_decode($response, true);
            $parsed['success'] = true;
            return $parsed;
        } else if ($httpcode == 429) {
            return ['success' => false, 'error_message' => 'Batas penggunaan API (kuota) telah tercapai. Harap tunggu sekitar 1 menit sebelum mencoba lagi.'];
        } else {
            return ['success' => false, 'error_message' => 'API Error HTTP ' . $httpcode];
        }
    }

    private function _get_erp_context($user_prompt)
    {
        $context = "DATA SISTEM SAAT INI (REAL-TIME):\n";

        // 1. Data Statistik Utama (Siswa Aktif vs Alumni)
        // Berdasarkan sistem, status = '2' adalah siswa yang lulus (Alumni)
        $this->db->where('status !=', '2');
        $total_siswa_aktif = $this->db->count_all_results('tbl_siswa');

        $this->db->where('status', '2');
        $total_alumni = $this->db->count_all_results('tbl_siswa');

        // Data Guru & Pegawai (status = 0 adalah pensiun/purna)
        $this->db->where('status !=', 0);
        $total_guru_aktif = $this->db->count_all_results('tbl_guru');

        $this->db->where('status', 0);
        $total_guru_purna = $this->db->count_all_results('tbl_guru');

        $total_mapel = $this->db->count_all('tbl_mapel');

        $context .= "- Total Siswa Aktif: $total_siswa_aktif\n";
        $context .= "- Total Alumni (Siswa Lulus): $total_alumni\n";
        $context .= "- Total Guru/Pegawai Aktif: $total_guru_aktif\n";
        $context .= "- Total Guru/Pegawai Pensiun/Purna: $total_guru_purna\n";
        $context .= "- Total Mata Pelajaran: $total_mapel\n";

        // 1.5. Daftar Nama Guru (jika user bertanya tentang nama guru)
        if (stripos($user_prompt, 'guru') !== false || stripos($user_prompt, 'pengajar') !== false || stripos($user_prompt, 'pegawai') !== false || stripos($user_prompt, 'siapa') !== false) {
            $this->db->select('guru_namalengkap, status, guru_nip');
            $guru_list = $this->db->get('tbl_guru')->result();
            if (!empty($guru_list)) {
                $context .= "\nDAFTAR NAMA GURU/PEGAWAI:\n";
                foreach ($guru_list as $g) {
                    $status_teks = ($g->status == 0) ? '(Purna/Pensiun)' : '(Aktif)';
                    $context .= "- " . $g->guru_namalengkap . " $status_teks\n";
                }
            }
        }

        // 1.6. Kalkulasi Pensiun/Purna (Berbasis NIP)
        if (stripos($user_prompt, 'purna') !== false || stripos($user_prompt, 'pensiun') !== false) {
            $this->db->select('guru_namalengkap, guru_nip');
            $this->db->where('status !=', 0); // Hanya yang masih aktif
            $guru_aktif = $this->db->get('tbl_guru')->result();

            $context .= "\nDATA PREDIKSI PENSIUN GURU/PEGAWAI AKTIF (Berdasarkan NIP & Asumsi Pensiun 60 Tahun):\n";
            $ada_data_nip = false;
            foreach ($guru_aktif as $g) {
                // Bersihkan NIP dari karakter spasi dll
                $nip = preg_replace('/[^0-9]/', '', $g->guru_nip);

                // NIP resmi biasanya 18 digit, 8 digit pertama adalah YYYYMMDD lahir
                if (strlen($nip) >= 18) {
                    $tahun_lahir = substr($nip, 0, 4);
                    $bulan_lahir = substr($nip, 4, 2);
                    $tanggal_lahir = substr($nip, 6, 2);

                    if (is_numeric($tahun_lahir) && $tahun_lahir >= 1940 && $tahun_lahir <= date('Y')) {
                        $tahun_pensiun = $tahun_lahir + 60;
                        $sisa_tahun = $tahun_pensiun - date('Y');

                        $context .= "- {$g->guru_namalengkap} | Tgl Lahir: $tanggal_lahir-$bulan_lahir-$tahun_lahir | Prediksi Pensiun: Tahun $tahun_pensiun (Sekitar $sisa_tahun tahun lagi)\n";
                        $ada_data_nip = true;
                    }
                }
            }
            if (!$ada_data_nip) {
                $context .= "- (Tidak ditemukan guru dengan NIP 18 digit yang valid untuk diprediksi)\n";
            }
        }

        // 2. Data Kehadiran Hari Ini (Jika ada tabel absensi/izin)
        $hari_ini = date('Y-m-d');
        if ($this->db->table_exists('tbl_absensi')) {
            $hadir = $this->db->where('tanggal', $hari_ini)->where('status', 'Hadir')->count_all_results('tbl_absensi');
            $sakit = $this->db->where('tanggal', $hari_ini)->where('status', 'Sakit')->count_all_results('tbl_absensi');
            $izin = $this->db->where('tanggal', $hari_ini)->where('status', 'Izin')->count_all_results('tbl_absensi');
            $alpa = $this->db->where('tanggal', $hari_ini)->where('status', 'Alpa')->count_all_results('tbl_absensi');
            $context .= "- Rekap Absensi Hari Ini ($hari_ini): Hadir=$hadir, Sakit=$sakit, Izin=$izin, Alpa=$alpa\n";
        }

        // Jika user secara spesifik bertanya tentang 'izin keluar'
        if (stripos($user_prompt, 'izin') !== false && $this->db->table_exists('tbl_izin_keluar')) {
            $izin_keluar = $this->db->where('tanggal', $hari_ini)->count_all_results('tbl_izin_keluar');
            $context .= "- Siswa yang izin keluar hari ini: $izin_keluar orang\n";
        }

        // 3. Data Nilai Siswa (Sample jika ditanya)
        if (stripos($user_prompt, 'nilai') !== false && $this->db->table_exists('tbl_nilai_mapel')) {
            $this->db->select('AVG(nilai_pengetahuan) as avg_p, AVG(nilai_keterampilan) as avg_k');
            $avg_nilai = $this->db->get('tbl_nilai_mapel')->row();
            if ($avg_nilai) {
                $context .= "- Rata-rata Nilai Pengetahuan seluruh siswa: " . number_format($avg_nilai->avg_p, 2) . "\n";
                $context .= "- Rata-rata Nilai Keterampilan seluruh siswa: " . number_format($avg_nilai->avg_k, 2) . "\n";
            }
        }

        // 4. Data Pelanggaran dan Reward Siswa
        if (stripos($user_prompt, 'pelanggaran') !== false || stripos($user_prompt, 'hukuman') !== false) {
            if ($this->db->table_exists('tbl_pelanggaran_siswa')) {
                $total_pelanggaran = $this->db->count_all('tbl_pelanggaran_siswa');
                $context .= "- Total catatan pelanggaran siswa: $total_pelanggaran kasus\n";

                // Ambil 20 data pelanggaran terbaru beserta nama siswanya
                $this->db->select('tbl_siswa.nama, tbl_pelanggaran.pelanggaran_nama, tbl_pelanggaran_siswa.pelanggaran_tgl, tbl_pelanggaran_siswa.pelanggaran_point');
                $this->db->from('tbl_pelanggaran_siswa');
                $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pelanggaran_siswa.nim', 'left');
                $this->db->join('tbl_pelanggaran', 'tbl_pelanggaran.pelanggaran_id = tbl_pelanggaran_siswa.pelanggaran_id', 'left');
                $this->db->order_by('tbl_pelanggaran_siswa.pelanggaran_tgl', 'DESC');
                $this->db->limit(20);
                $pelanggaran_list = $this->db->get()->result();

                if (!empty($pelanggaran_list)) {
                    $context .= "DAFTAR 20 PELANGGARAN TERBARU:\n";
                    foreach ($pelanggaran_list as $p) {
                        $nama = $p->nama ?: 'Siswa Tidak Diketahui';
                        $jenis = $p->pelanggaran_nama ?: 'Pelanggaran Tidak Diketahui';
                        $tgl = $p->pelanggaran_tgl ?: '-';
                        $poin = $p->pelanggaran_point ?: '0';
                        $context .= "- [$tgl] $nama melakukan pelanggaran: $jenis (Poin minus: $poin)\n";
                    }
                }
            }
        }

        if (stripos($user_prompt, 'reward') !== false || stripos($user_prompt, 'penghargaan') !== false || stripos($user_prompt, 'prestasi') !== false) {
            if ($this->db->table_exists('tbl_reward_siswa')) {
                $total_reward = $this->db->count_all('tbl_reward_siswa');
                $context .= "- Total catatan reward/prestasi siswa: $total_reward kasus\n";

                // Ambil 20 data reward terbaru beserta nama siswanya
                $this->db->select('tbl_siswa.nama, tbl_reward.reward_nama, tbl_reward_siswa.reward_tgl, tbl_reward.reward_point');
                $this->db->from('tbl_reward_siswa');
                $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_reward_siswa.nim', 'left');
                $this->db->join('tbl_reward', 'tbl_reward.reward_id = tbl_reward_siswa.reward_id', 'left');
                $this->db->order_by('tbl_reward_siswa.reward_tgl', 'DESC');
                $this->db->limit(20);
                $reward_list = $this->db->get()->result();

                if (!empty($reward_list)) {
                    $context .= "DAFTAR 20 REWARD/PRESTASI TERBARU:\n";
                    foreach ($reward_list as $r) {
                        $nama = $r->nama ?: 'Siswa Tidak Diketahui';
                        $jenis = $r->reward_nama ?: 'Reward Tidak Diketahui';
                        $tgl = $r->reward_tgl ?: '-';
                        $poin = $r->reward_point ?: '0';
                        $context .= "- [$tgl] $nama mendapatkan reward: $jenis (Poin plus: $poin)\n";
                    }
                }
            }
        }

        // 5. Data Absensi PPP & Jurnal PPP
        if (stripos($user_prompt, 'ppp') !== false) {
            if ($this->db->table_exists('tbl_absensi_ppp')) {
                $total_absensi_ppp = $this->db->count_all('tbl_absensi_ppp');
                $context .= "- Total catatan absensi PPP (Profil Pelajar Pancasila): $total_absensi_ppp record\n";

                $this->db->select('tbl_siswa.nama, tbl_absensi_ppp.*');
                $this->db->from('tbl_absensi_ppp');
                $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_absensi_ppp.siswa_nim', 'left');
                $this->db->order_by('tbl_absensi_ppp.tanggal', 'DESC');
                $this->db->limit(10);
                $ppp_list = $this->db->get()->result();

                if (!empty($ppp_list)) {
                    $context .= "DAFTAR 10 ABSENSI PPP TERBARU:\n";
                    foreach ($ppp_list as $p) {
                        $nama = $p->nama ?: 'Siswa Tidak Diketahui';
                        $tgl = isset($p->tanggal) ? $p->tanggal : '-';
                        $status = isset($p->status) ? $p->status : (isset($p->keterangan) ? $p->keterangan : 'Tercatat');
                        $context .= "- [$tgl] $nama (Status/Ket: $status)\n";
                    }
                }
            }
            if ($this->db->table_exists('tbl_jurnal_ppp')) {
                $total_jurnal_ppp = $this->db->count_all('tbl_jurnal_ppp');
                $context .= "- Total Jurnal PPP tercatat: $total_jurnal_ppp record\n";
            }

            // Tambahan: Jadwal PPP Guru
            if ($this->db->table_exists('tbl_jadwal')) {
                $this->db->select('j.hari, r.rombel_nama, g.guru_namalengkap as nama_guru, m.nama_mapel');
                $this->db->from('tbl_jadwal j');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
                $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
                $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
                $this->db->group_start();
                $this->db->like('m.nama_mapel', 'PPP');
                $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
                $this->db->group_end();
                $this->db->limit(15);
                $jadwal_ppp = $this->db->get()->result();

                if (!empty($jadwal_ppp)) {
                    $context .= "DAFTAR BEBERAPA JADWAL PPP (GURU PENGAMPU):\n";
                    foreach ($jadwal_ppp as $jdw) {
                        $guru = $jdw->nama_guru ?: 'Belum diset';
                        $hari = $jdw->hari ?: '-';
                        $kls = $jdw->rombel_nama ?: '-';
                        $mapel = $jdw->nama_mapel ?: 'PPP';
                        $context .= "- Hari $hari: Kelas $kls diajar oleh $guru ($mapel)\n";
                    }
                }
            }

            // Tambahan: Cross-check Jadwal PPP Hari Ini vs Jurnal PPP Masuk
            $hari_ini_en = date('l');
            $hari_map = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            $hari_indo = isset($hari_map[$hari_ini_en]) ? $hari_map[$hari_ini_en] : 'Senin';
            $tanggal_ini = date('Y-m-d');

            if ($this->db->table_exists('tbl_jadwal') && $this->db->table_exists('tbl_jurnal_ppp')) {
                // Ambil jadwal PPP hari ini
                $this->db->select('j.id as jadwal_id, g.guru_namalengkap as nama_guru, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "' . $tanggal_ini . '") as sudah_input');
                $this->db->from('tbl_jadwal j');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
                $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
                $this->db->where('j.hari', $hari_indo);
                $this->db->group_start();
                $this->db->like('m.nama_mapel', 'PPP');
                $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
                $this->db->group_end();
                $jadwal_hari_ini = $this->db->get()->result();

                $total_jadwal_hari_ini = count($jadwal_hari_ini);
                $sudah_mengisi = 0;
                $belum_mengisi = 0;
                $daftar_belum_mengisi = [];

                foreach ($jadwal_hari_ini as $jdw) {
                    if ($jdw->sudah_input > 0) {
                        $sudah_mengisi++;
                    } else {
                        $belum_mengisi++;
                        $guru = $jdw->nama_guru ?: 'Guru Tidak Diketahui';
                        if (!in_array($guru, $daftar_belum_mengisi)) {
                            $daftar_belum_mengisi[] = $guru;
                        }
                    }
                }

                if ($total_jadwal_hari_ini > 0) {
                    $persentase = round(($sudah_mengisi / $total_jadwal_hari_ini) * 100);
                    $context .= "\nCROSS-CHECK JURNAL PPP HARI INI ($hari_indo, $tanggal_ini):\n";
                    $context .= "- Total Jadwal PPP Hari Ini: $total_jadwal_hari_ini kelas\n";
                    $context .= "- Sudah Mengisi Jurnal: $sudah_mengisi kelas ($persentase%)\n";
                    $context .= "- Belum Mengisi Jurnal: $belum_mengisi kelas\n";
                    if ($belum_mengisi > 0) {
                        $context .= "- Daftar Guru yang belum mengisi Jurnal PPP hari ini: " . implode(', ', $daftar_belum_mengisi) . "\n";
                    }
                } else {
                    $context .= "\nCROSS-CHECK JURNAL PPP HARI INI ($hari_indo, $tanggal_ini): Tidak ada jadwal PPP untuk hari ini.\n";
                }
            }
        }

        $context .= "\nGunakan data-data di atas sebagai referensi mutlak saat Anda menjawab pertanyaan pengguna terkait data sistem.\n\n";
        return $context;
    }

    public function ask()
    {
        $user_prompt = $this->input->post('prompt') ?: $this->input->get('prompt');

        if (empty($user_prompt)) {
            echo json_encode(['status' => false, 'message' => 'Prompt tidak boleh kosong.']);
            return;
        }

        // Mengambil context dari Database secara Live
        $live_data_context = $this->_get_erp_context($user_prompt);

        $system_context = "Anda adalah AI Agent bernama PatasAI yang bertugas untuk menganalisis data, memberikan rekomendasi otomatisasi, dan menjawab pertanyaan terkait sistem ERP/Aplikasi ini. Berikan jawaban yang profesional, terstruktur, dan analitis.\n\n";

        $full_prompt = $system_context . $live_data_context . "Pertanyaan/Tugas: " . $user_prompt;

        $result = $this->_send_to_gemini($full_prompt);

        if (isset($result['success']) && $result['success'] === true && isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $ai_response = $result['candidates'][0]['content']['parts'][0]['text'];
            echo json_encode([
                'status' => true,
                'data' => $ai_response
            ]);
        } else {
            $msg = isset($result['error_message']) ? $result['error_message'] : 'Gagal mendapatkan respon dari AI.';
            echo json_encode([
                'status' => false,
                'message' => $msg,
                'debug_info' => $result
            ]);
        }
    }

    /**
     * Contoh fungsi untuk menganalisis data spesifik dari Database
     */
    public function analyze_data()
    {
        // Contoh: Mengambil data laporan penjualan, stok barang, atau absensi
        // $data_transaksi = $this->db->get('tbl_transaksi')->result_array();

        // Dummy data untuk contoh
        $data_contoh = [
            ['tanggal' => '2026-08-01', 'item' => 'Banner Flexy', 'jumlah' => 150, 'status' => 'Selesai'],
            ['tanggal' => '2026-08-02', 'item' => 'Cetak A3', 'jumlah' => 500, 'status' => 'Pending'],
            ['tanggal' => '2026-08-03', 'item' => 'Sticker Vinyl', 'jumlah' => 300, 'status' => 'Selesai'],
        ];

        // Format data menjadi JSON atau teks agar mudah dipahami Gemini
        $data_json = json_encode($data_contoh);

        $prompt = "Saya memiliki data transaksi terbaru dari sistem sebagai berikut:\n" . $data_json . "\n\n" .
            "Tolong analisis data tersebut. Berikan saya ringkasan: (1) Total produksi yang selesai vs pending, (2) Rekomendasi otomatisasi atau langkah tindak lanjut yang perlu saya ambil berdasarkan status tersebut.";

        $result = $this->_send_to_gemini($prompt);

        if (isset($result['success']) && $result['success'] === true && isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $ai_response = $result['candidates'][0]['content']['parts'][0]['text'];
            echo json_encode([
                'status' => true,
                'insight' => $ai_response
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Analisis data gagal.',
                'debug_info' => $result
            ]);
        }
    }
}
