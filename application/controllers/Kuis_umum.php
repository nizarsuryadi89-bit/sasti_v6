<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Kuis Siswa Umum / Eksternal
 * Memfasilitasi Try Out, Olimpiade, Ujian Masuk, atau Lomba Terbuka
 * untuk peserta non-SMAN 4 dengan akun temporer mandiri.
 * 
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property CI_Output $output
 * @property Kuis_model $Kuis_model
 */
class Kuis_umum extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'text']);
        $this->load->model('Kuis_model');
    }

    /**
     * Remap untuk menangani variasi URL seperti:
     * - /kuis_umum (panggil index)
     * - /kuis_umum/423 (langsung panggil ikut/423)
     * - /kuis_umum/ikuti atau /kuis_umum/ikut (panggil ikut)
     * - /kuis_umum/cari
     */
    public function _remap($method, $params = [])
    {
        if (method_exists($this, $method)) {
            return call_user_func_array([$this, $method], $params);
        }

        // Jika segment method ternyata angka ID kuis (cth: /kuis_umum/423)
        if (is_numeric($method)) {
            return $this->ikut($method);
        }

        // Jika tidak dikenali, arahkan ke index portal kuis
        return $this->index();
    }

    /**
     * Portal Daftar Seluruh Kuis & Ujian Terbuka
     */
    public function index($kuis_id = null)
    {
        $id = $kuis_id ?: $this->input->get('id', TRUE) ?: $this->input->get('kuis_id', TRUE);
        if (!empty($id)) {
            return $this->ikut($id);
        }

        $data['kuis_publik'] = $this->Kuis_model->get_all_kuis_publik();
        $this->load->view('kuis_umum/portal', $data);
    }

    /**
     * Alias untuk ikut()
     */
    public function ikuti($kuis_id = null)
    {
        return $this->ikut($kuis_id);
    }

    /**
     * Pencarian Kuis Terbuka Berdasarkan ID atau Token
     */
    public function cari()
    {
        $kode = trim((string)($this->input->post('kode', TRUE) ?: $this->input->get('kode', TRUE)));
        if (empty($kode)) {
            $this->session->set_flashdata('error', 'Silakan masukkan ID Kuis atau Token ujian yang valid.');
            redirect('kuis_umum');
            return;
        }

        $kuis = $this->Kuis_model->get_kuis_publik_by_code_or_id($kode);
        if (!$kuis) {
            $this->session->set_flashdata('error', 'Kuis dengan ID atau Token "' . htmlspecialchars($kode) . '" tidak ditemukan.');
            redirect('kuis_umum');
            return;
        }

        redirect('kuis_umum/ikut/' . $kuis->id);
    }

    /**
     * Halaman Landing Pendaftaran / Login Kuis Terbuka
     */
    public function ikut($kuis_id = null)
    {
        if (empty($kuis_id)) {
            $kuis_id = $this->input->get('id', TRUE) ?: $this->input->get('kuis_id', TRUE);
        }

        if (empty($kuis_id)) {
            return $this->index();
        }

        // Cari kuis berdasarkan ID atau Token
        $kuis = null;
        if (is_numeric($kuis_id)) {
            $kuis = $this->Kuis_model->get_kuis_by_id((int)$kuis_id);
        }
        if (!$kuis) {
            $kuis = $this->Kuis_model->get_kuis_publik_by_code_or_id($kuis_id);
        }

        if (!$kuis) {
            $this->session->set_flashdata('error', 'Kuis #' . htmlspecialchars((string)$kuis_id) . ' tidak ditemukan atau tautan sudah tidak aktif.');
            redirect('kuis_umum');
            return;
        }

        // Cek jika peserta sudah login di kuis ini
        if ($this->session->userdata('is_peserta_umum') && (int)$this->session->userdata('kuis_id') === (int)$kuis->id) {
            redirect('kuis_umum/ruang/' . $kuis->id);
            return;
        }

        $data['kuis'] = $kuis;
        $data['total_soal'] = count($this->Kuis_model->get_soal_by_kuis($kuis->id));
        $data['total_peserta'] = $this->Kuis_model->count_peserta_umum_by_kuis($kuis->id);

        $now = date('Y-m-d H:i:s');
        $data['is_started'] = empty($kuis->waktu_mulai) || $now >= $kuis->waktu_mulai;
        $data['is_ended'] = !empty($kuis->waktu_selesai) && $now > $kuis->waktu_selesai;

        $this->load->view('kuis_umum/landing', $data);
    }

    /**
     * Proses Pendaftaran Akun Temporer Peserta Baru
     */
    public function daftar()
    {
        $kuis_id = (int)$this->input->post('kuis_id');
        $nama_lengkap = trim($this->input->post('nama_lengkap', TRUE));
        $asal_sekolah = trim($this->input->post('asal_sekolah', TRUE));
        $no_wa = preg_replace('/[^0-9]/', '', (string)$this->input->post('no_wa', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $password = $this->input->post('password');

        if (!$kuis_id || empty($nama_lengkap) || empty($asal_sekolah) || empty($no_wa) || empty($password)) {
            $this->session->set_flashdata('error', 'Semua kolom bertanda bintang (*) wajib diisi dengan lengkap.');
            redirect('kuis_umum/ikut/' . $kuis_id);
            return;
        }

        // Cek apakah kuis sudah berakhir
        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            $this->session->set_flashdata('error', 'Kuis tidak ditemukan.');
            redirect('kuis_umum');
            return;
        }
        $now = date('Y-m-d H:i:s');
        if (!empty($kuis->waktu_selesai) && $now > $kuis->waktu_selesai) {
            $this->session->set_flashdata('error', 'Pendaftaran ditutup karena waktu pelaksanaan kuis telah berakhir pada: ' . date('d M Y, H:i', strtotime($kuis->waktu_selesai)) . ' WIB.');
            redirect('kuis_umum/ikut/' . $kuis_id);
            return;
        }

        // Cek apakah No WA sudah terdaftar di kuis ini
        $existing = $this->Kuis_model->get_peserta_umum($kuis_id, $no_wa);
        if ($existing) {
            $this->session->set_flashdata('error', 'Nomor WhatsApp ' . htmlspecialchars($no_wa) . ' sudah terdaftar pada kuis ini. Silakan langsung masuk menggunakan nomor WhatsApp dan kata sandi Anda.');
            redirect('kuis_umum/ikut/' . $kuis_id);
            return;
        }

        // Generate Nomor Peserta Unik (Format: UMUM-{kuis_id}-{seq})
        $count = $this->Kuis_model->count_peserta_umum_by_kuis($kuis_id) + 1;
        $nomor_peserta = 'UMUM-' . $kuis_id . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        // Jika nomor peserta kebetulan bentrok, beri suffix acak
        while ($this->Kuis_model->get_peserta_umum($kuis_id, $nomor_peserta)) {
            $nomor_peserta = 'UMUM-' . $kuis_id . '-' . rand(1000, 9999);
        }

        $insert_data = [
            'kuis_id' => $kuis_id,
            'nomor_peserta' => $nomor_peserta,
            'nama_lengkap' => $nama_lengkap,
            'asal_sekolah' => $asal_sekolah,
            'no_wa' => $no_wa,
            'email' => !empty($email) ? $email : null,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'last_login' => date('Y-m-d H:i:s')
        ];

        $peserta_id = $this->Kuis_model->insert_peserta_umum($insert_data);
        if ($peserta_id) {
            // Set Sesi Peserta Umum
            $this->session->set_userdata([
                'is_peserta_umum' => true,
                'peserta_id' => $peserta_id,
                'nomor_peserta' => $nomor_peserta,
                'nama' => $nama_lengkap,
                'asal_sekolah' => $asal_sekolah,
                'no_wa' => $no_wa,
                'kuis_id' => $kuis_id
            ]);

            $this->session->set_flashdata('success', 'Pendaftaran berhasil! Selamat datang, ' . htmlspecialchars($nama_lengkap) . '. Simpan Nomor Peserta Anda: <strong>' . $nomor_peserta . '</strong>');
            redirect('kuis_umum/ruang/' . $kuis_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal mendaftar. Silakan coba kembali beberapa saat lagi.');
            redirect('kuis_umum/ikut/' . $kuis_id);
        }
    }

    /**
     * Proses Login Peserta Lama
     */
    public function login()
    {
        $kuis_id = (int)$this->input->post('kuis_id');
        $identitas = trim($this->input->post('identitas', TRUE)); // bisa No WA atau Nomor Peserta
        $password = $this->input->post('password');

        if (!$kuis_id || empty($identitas) || empty($password)) {
            $this->session->set_flashdata('error', 'Masukkan No. WhatsApp / Nomor Peserta dan Kata Sandi.');
            redirect('kuis_umum/ikut/' . $kuis_id);
            return;
        }

        // Cari peserta berdasarkan nomor peserta atau no WA
        $clean_wa = preg_replace('/[^0-9]/', '', $identitas);
        $peserta = $this->Kuis_model->get_peserta_umum($kuis_id, $identitas);
        if (!$peserta && !empty($clean_wa)) {
            $peserta = $this->Kuis_model->get_peserta_umum($kuis_id, $clean_wa);
        }

        if (!$peserta || !password_verify($password, $peserta->password)) {
            $this->session->set_flashdata('error', 'No. WhatsApp / Nomor Peserta atau Kata Sandi salah!');
            redirect('kuis_umum/ikut/' . $kuis_id);
            return;
        }

        // Update last login
        $this->db->where('id', $peserta->id)->update('tbl_kuis_peserta_umum', ['last_login' => date('Y-m-d H:i:s')]);

        // Set Sesi
        $this->session->set_userdata([
            'is_peserta_umum' => true,
            'peserta_id' => $peserta->id,
            'nomor_peserta' => $peserta->nomor_peserta,
            'nama' => $peserta->nama_lengkap,
            'asal_sekolah' => $peserta->asal_sekolah,
            'no_wa' => $peserta->no_wa,
            'kuis_id' => $kuis_id
        ]);

        redirect('kuis_umum/ruang/' . $kuis_id);
    }

    /**
     * Ruang Tunggu & Instruksi Kuis Peserta
     */
    public function ruang($kuis_id)
    {
        $this->_check_auth($kuis_id);

        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            redirect('web');
            return;
        }

        $nomor_peserta = $this->session->userdata('nomor_peserta');
        $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nomor_peserta);

        // Jika sudah selesai, arahkan ke halaman selesai
        if ($status && strtolower(trim((string)$status->status)) === 'selesai') {
            redirect('kuis_umum/selesai/' . $kuis_id);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $is_started = empty($kuis->waktu_mulai) || $now >= $kuis->waktu_mulai;
        $is_ended = !empty($kuis->waktu_selesai) && $now > $kuis->waktu_selesai;
        $seconds_until_start = (!empty($kuis->waktu_mulai) && $now < $kuis->waktu_mulai) ? max(0, strtotime($kuis->waktu_mulai) - time()) : 0;
        $seconds_until_end = !empty($kuis->waktu_selesai) ? max(0, strtotime($kuis->waktu_selesai) - time()) : null;

        $data['kuis'] = $kuis;
        $data['total_soal'] = count($this->Kuis_model->get_soal_by_kuis($kuis_id));
        $data['peserta'] = $this->Kuis_model->get_peserta_umum_by_id($this->session->userdata('peserta_id'));
        $data['hasil'] = $status;
        $data['is_started'] = $is_started;
        $data['is_ended'] = $is_ended;
        $data['seconds_until_start'] = $seconds_until_start;
        $data['seconds_until_end'] = $seconds_until_end;
        $data['now'] = $now;

        $this->load->view('kuis_umum/ruang', $data);
    }

    /**
     * Ruang Pengerjaan Kuis (CBT Interface)
     */
    public function kerjakan($kuis_id)
    {
        $this->_check_auth($kuis_id);

        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Pragma: no-cache');

        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            redirect('web');
            return;
        }

        $nomor_peserta = $this->session->userdata('nomor_peserta');
        $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nomor_peserta);
        $status_value = $status ? strtolower(trim((string) $status->status)) : '';

        if ($status_value === 'selesai') {
            redirect('kuis_umum/selesai/' . $kuis_id);
            return;
        }

        $now = date('Y-m-d H:i:s');

        // Validasi Jadwal 1: Ujian Belum Dimulai (Mendatang)
        if (!empty($kuis->waktu_mulai) && $now < $kuis->waktu_mulai) {
            $this->session->set_flashdata('error', 'Mohon maaf, ujian belum dibuka! Jadwal pelaksanaan kuis dimulai pada: ' . date('d M Y, H:i', strtotime($kuis->waktu_mulai)) . ' WIB.');
            redirect('kuis_umum/ruang/' . $kuis_id);
            return;
        }

        // Validasi Jadwal 2: Waktu Ujian Sudah Berakhir
        if (!empty($kuis->waktu_selesai) && $now > $kuis->waktu_selesai) {
            if ($status && $status_value === 'proses') {
                // Auto-submit jawaban jika waktu kuis telah habis
                $this->db->where('id', $status->id)->update('tbl_kuis_hasil', [
                    'status' => 'selesai',
                    'waktu_selesai' => date('Y-m-d H:i:s')
                ]);
                $this->session->set_flashdata('info', 'Waktu pelaksanaan ujian telah berakhir. Jawaban Anda otomatis dikumpulkan.');
                redirect('kuis_umum/selesai/' . $kuis_id);
                return;
            }

            $this->session->set_flashdata('error', 'Waktu pelaksanaan ujian telah berakhir pada: ' . date('d M Y, H:i', strtotime($kuis->waktu_selesai)) . ' WIB.');
            redirect('kuis_umum/ruang/' . $kuis_id);
            return;
        }

        $all_soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);
        $prepared = $this->Kuis_model->prepare_soal_for_siswa(
            $all_soal,
            $kuis,
            $status && !empty($status->soal_terpilih) ? $status->soal_terpilih : null
        );
        $data['soal'] = $prepared['soal'];
        $saved_order = $prepared['saved_order'];

        if (!$status) {
            $this->db->insert('tbl_kuis_hasil', [
                'kuis_id' => $kuis_id,
                'siswa_nim' => $nomor_peserta,
                'status' => 'proses',
                'soal_terpilih' => json_encode($saved_order),
                'waktu_mulai' => date('Y-m-d H:i:s'),
                'skor' => 0,
                'nilai' => 0
            ]);
            $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nomor_peserta);
        } else {
            $update_fields = [];
            if (empty($status->soal_terpilih)) {
                $update_fields['soal_terpilih'] = json_encode($saved_order);
                $status->soal_terpilih = json_encode($saved_order);
            }
            if (empty($status->waktu_mulai)) {
                $update_fields['waktu_mulai'] = date('Y-m-d H:i:s');
                $status->waktu_mulai = date('Y-m-d H:i:s');
            }
            if (!empty($update_fields)) {
                $this->db->where('id', $status->id)->update('tbl_kuis_hasil', $update_fields);
            }
        }

        $data['kuis'] = $kuis;
        $data['hasil'] = $status;
        $data['peserta'] = $this->Kuis_model->get_peserta_umum_by_id($this->session->userdata('peserta_id'));

        $started_at = $status && !empty($status->waktu_mulai) ? strtotime($status->waktu_mulai) : time();
        $elapsed_seconds = max(0, time() - $started_at);
        $total_seconds = ((int) $kuis->durasi_menit) * 60;
        $remaining_seconds = max(0, $total_seconds - $elapsed_seconds);

        // Jika ada batas waktu_selesai kuis, sisa waktu pengerjaan tidak boleh melebihi batas jadwal ujian
        if (!empty($kuis->waktu_selesai)) {
            $deadline_seconds = max(0, strtotime($kuis->waktu_selesai) - time());
            $remaining_seconds = min($remaining_seconds, $deadline_seconds);
        }

        $data['remaining_seconds'] = $remaining_seconds;

        $this->load->view('kuis_umum/kerjakan', $data);
    }

    /**
     * Autosave Jawaban Siswa (AJAX)
     */
    public function autosave_kuis()
    {
        if (!$this->session->userdata('is_peserta_umum')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
            return;
        }

        $kuis_id = (int)$this->input->post('kuis_id');
        $jawaban = $this->input->post('jawaban');
        $nomor_peserta = $this->session->userdata('nomor_peserta');

        $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nomor_peserta);
        if (!$status || strtolower(trim((string)$status->status)) !== 'proses') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
            return;
        }

        $this->db->where(['kuis_id' => $kuis_id, 'siswa_nim' => $nomor_peserta, 'status' => 'proses']);
        $ok = $this->db->update('tbl_kuis_hasil', [
            'jawaban_json' => json_encode($jawaban ?: [])
        ]);

        $this->output->set_content_type('application/json')->set_output(json_encode(['status' => (bool)$ok]));
    }

    /**
     * Submit Jawaban Akhir & Penilaian Otomatis (Case-Insensitive)
     */
    public function submit_kuis()
    {
        $kuis_id = (int)$this->input->post('kuis_id');
        $this->_check_auth($kuis_id);

        $jawaban = $this->input->post('jawaban') ?: [];
        $nomor_peserta = $this->session->userdata('nomor_peserta');

        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        $current_status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nomor_peserta);

        $soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);
        if ($current_status && !empty($current_status->soal_terpilih)) {
            $selected_ids = json_decode($current_status->soal_terpilih, true);
            if (is_array($selected_ids) && !empty($selected_ids)) {
                $selected_ids = array_map('intval', $selected_ids);
                $soal = array_values(array_filter($soal, function ($s) use ($selected_ids) {
                    return in_array((int) $s->id, $selected_ids, true);
                }));
            }
        }

        $skor_dapat = 0;
        $total_bobot = 0;
        $jumlah_benar = 0;

        if ($soal) {
            foreach ($soal as $s) {
                $user_ans = $jawaban[$s->id] ?? null;
                $bobot = isset($s->bobot) ? floatval($s->bobot) : 1;
                $total_bobot += $bobot;
                $point = 0;

                if ($user_ans !== null) {
                    $has_options = (!empty($s->opsi_a) || !empty($s->opsi_b));
                    if (($s->tipe_soal == 'pilihan_ganda' && $has_options) || $s->tipe_soal == 'benar_salah') {
                        // Perbandingan case-insensitive
                        if (strtoupper(trim((string)$user_ans)) === strtoupper(trim((string)$s->jawaban_benar))) {
                            $point = $bobot;
                            $jumlah_benar++;
                        }
                    } elseif ($s->tipe_soal == 'ceklis') {
                        if (is_array($user_ans)) {
                            $kunci_arr = array_map('trim', explode(',', strtoupper($s->jawaban_benar)));
                            $kunci_arr = array_filter($kunci_arr);
                            $jumlah_kunci = count($kunci_arr);
                            $point_per_ceklis = $jumlah_kunci > 0 ? $bobot / $jumlah_kunci : 0;

                            $ceklis_benar = 0;
                            $ceklis_salah = 0;
                            foreach ($user_ans as $ua) {
                                if (in_array(strtoupper(trim($ua)), $kunci_arr)) {
                                    $ceklis_benar++;
                                } else {
                                    $ceklis_salah++;
                                }
                            }

                            $raw_point = ($ceklis_benar - $ceklis_salah) * $point_per_ceklis;
                            $point = max(0, round($raw_point, 2));
                            if ($ceklis_benar == $jumlah_kunci && $ceklis_salah == 0) {
                                $jumlah_benar++;
                            }
                        }
                    } elseif ($s->tipe_soal == 'isian' || $s->tipe_soal == '' || ($s->tipe_soal == 'pilihan_ganda' && !$has_options)) {
                        if (is_string($user_ans)) {
                            $clean_user = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $user_ans)))));
                            $clean_kunci = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $s->jawaban_benar)))));

                            $is_benar = false;
                            if ($clean_user === $clean_kunci) {
                                $is_benar = true;
                            } else {
                                $pemisah = strpos($clean_kunci, '/') !== false ? '/' : (strpos($clean_kunci, '|') !== false ? '|' : '');
                                if ($pemisah) {
                                    $kunci_arr = explode($pemisah, $clean_kunci);
                                    foreach ($kunci_arr as $k) {
                                        if (trim($k) === $clean_user) {
                                            $is_benar = true;
                                            break;
                                        }
                                    }
                                }
                            }

                            if ($is_benar) {
                                $point = $bobot;
                                $jumlah_benar++;
                            }
                        }
                    }
                }
                $skor_dapat += $point;
            }
        }

        $skor = ($total_bobot > 0) ? round(($skor_dapat / $total_bobot) * 100, 2) : 0;

        $this->db->where(['kuis_id' => $kuis_id, 'siswa_nim' => $nomor_peserta]);
        $this->db->update('tbl_kuis_hasil', [
            'skor' => $skor,
            'nilai' => $skor,
            'jawaban_benar' => $jumlah_benar,
            'jawaban_json' => json_encode($jawaban),
            'status' => 'selesai',
            'waktu_selesai' => date('Y-m-d H:i:s')
        ]);

        redirect('kuis_umum/selesai/' . $kuis_id);
    }

    /**
     * Halaman Selesai Mengerjakan
     */
    public function selesai($kuis_id)
    {
        $this->_check_auth($kuis_id);

        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        $nomor_peserta = $this->session->userdata('nomor_peserta');
        $hasil = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nomor_peserta);

        if (!$hasil || strtolower(trim((string)$hasil->status)) !== 'selesai') {
            redirect('kuis_umum/ruang/' . $kuis_id);
            return;
        }

        $data['kuis'] = $kuis;
        $data['hasil'] = $hasil;
        $data['peserta'] = $this->Kuis_model->get_peserta_umum_by_id($this->session->userdata('peserta_id'));
        $data['tampilkan_nilai'] = isset($kuis->tampilkan_nilai) && (int)$kuis->tampilkan_nilai === 1;

        $this->load->view('kuis_umum/selesai', $data);
    }

    /**
     * Logout Sesi Peserta Umum
     */
    public function logout($kuis_id = null)
    {
        $this->session->unset_userdata([
            'is_peserta_umum',
            'peserta_id',
            'nomor_peserta',
            'nama',
            'asal_sekolah',
            'no_wa',
            'kuis_id'
        ]);

        if ($kuis_id) {
            redirect('kuis_umum/ikut/' . $kuis_id);
        } else {
            redirect('web');
        }
    }

    /**
     * Helper proteksi otentikasi peserta umum
     */
    private function _check_auth($kuis_id)
    {
        if (!$this->session->userdata('is_peserta_umum') || (int)$this->session->userdata('kuis_id') !== (int)$kuis_id) {
            redirect('kuis_umum/ikut/' . $kuis_id);
            exit;
        }
    }
}

