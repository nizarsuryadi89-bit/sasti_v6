<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemetaan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('level') !== 'siswa') {
            redirect('auth');
        }
        $this->load->model('Pemetaan_model');
        $this->load->model('Siswa_model');
        
        // Cek apakah siswa kelas X
        $username = $this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        $is_allowed = false;
        if ($siswa) {
            $rombel = $siswa['rombel_nama'];
            if ((strpos($rombel, 'X') === 0 && strpos($rombel, 'XI') === false) || strpos($rombel, 'CMB') !== false) {
                $is_allowed = true;
            }
        }
        
        if (!$is_allowed) {
            $this->session->set_flashdata('error', 'Fitur Pemetaan hanya untuk siswa kelas X atau CMB.');
            redirect('home');
        }
        
        // Cek apakah ada setting aktif
        $setting = $this->Pemetaan_model->get_setting();
        if (!$setting || ($setting->is_kuesioner_active == '0' && $setting->is_tes_active == '0')) {
            $this->session->set_flashdata('error', 'Sesi pemetaan saat ini sedang ditutup.');
            redirect('home');
        }
    }

    public function index()
    {
        $nim = $this->session->userdata('nim');
        if (!$nim) $nim = $this->session->userdata('username');
        
        $setting = $this->Pemetaan_model->get_setting();
        if (!$setting || $setting->is_kuesioner_active == '0') {
            $this->session->set_flashdata('error', 'Kuesioner pemetaan saat ini sedang ditutup.');
            redirect('home');
        }

        $hasil = $this->Pemetaan_model->get_hasil($nim);
        // Jika sudah selesai kuesioner
        if ($this->Pemetaan_model->get_kuesioner($nim)) {
            $this->session->set_flashdata('info', 'Anda sudah mengisi kuesioner pemetaan.');
            redirect('home');
        }

        // Tampilkan form kuesioner
        $data['title'] = "Kuesioner Minat & Bakat";
        $data['kuesioner'] = $this->Pemetaan_model->get_kuesioner($nim);
        $data['opsi_mapel'] = $this->Pemetaan_model->get_opsi_by_kategori('mapel');
        $data['opsi_citacita'] = $this->Pemetaan_model->get_opsi_by_kategori('citacita');
        $data['opsi_kuliah'] = $this->Pemetaan_model->get_opsi_by_kategori('kuliah');
        
        $this->load->view('head', $data);
        $this->load->view('pemetaan/siswa_kuesioner', $data);
        $this->load->view('footer');
    }

    public function simpan_kuesioner()
    {
        $nim = $this->session->userdata('nim');
        if (!$nim) $nim = $this->session->userdata('username');
        
        // Gabungkan array checkbox menjadi string
        $mapel = $this->input->post('mapel');
        $citacita = $this->input->post('citacita');
        $kuliah = $this->input->post('kuliah');
        
        $data = [
            'nim' => $nim,
            'minat_mapel' => is_array($mapel) ? implode(', ', $mapel) : '',
            'minat_citacita' => $citacita,
            'minat_kuliah' => $kuliah,
            'jurusan_kuliah' => $this->input->post('jurusan_kuliah'),
            'peringkat_smp' => $this->input->post('peringkat_smp')
        ];
        
        $this->Pemetaan_model->save_kuesioner($data);
        $this->session->set_flashdata('success', 'Kuesioner pemetaan berhasil disimpan. Terima kasih!');
        redirect('home');
    }

    public function tes()
    {
        $nim = $this->session->userdata('nim');
        if (!$nim) $nim = $this->session->userdata('username');
        
        $setting = $this->Pemetaan_model->get_setting();
        if (!$setting || $setting->is_tes_active == '0') {
            $this->session->set_flashdata('error', 'Tes psikotes saat ini sedang ditutup.');
            redirect('home');
        }

        // Token Check
        if (!empty($setting->token_tes)) {
            if (!$this->session->userdata('pemetaan_token_verified') || $this->session->userdata('pemetaan_token_verified') !== $setting->token_tes) {
                $data['title'] = "Token Ujian Pemetaan";
                $this->load->view('head', $data);
                $this->load->view('pemetaan/siswa_token', $data);
                $this->load->view('footer');
                return; // Stop execution here
            }
        }
        
        $hasil = $this->Pemetaan_model->get_hasil($nim);
        if ($hasil && $hasil->is_selesai == '1') {
            redirect('pemetaan/selesai');
        }
        
        // Inisialisasi tes jika belum
        if (!$hasil || !$hasil->waktu_mulai) {
            $hasil = $this->Pemetaan_model->init_hasil($nim);
        }
        
        $setting = $this->Pemetaan_model->get_setting();
        
        // Hitung sisa waktu
        $waktu_mulai = strtotime($hasil->waktu_mulai);
        $waktu_batas = $waktu_mulai + ($setting->waktu_tes * 60);
        $sisa_waktu = $waktu_batas - time();
        
        if ($sisa_waktu <= 0) {
            // Waktu habis, otomatis submit kosong
            redirect('pemetaan/submit_tes?timeout=1');
        }

        $data['title'] = "Tes Pemetaan: Literasi & Numerasi";
        $data['sisa_waktu'] = $sisa_waktu;
        $data['soal'] = $this->Pemetaan_model->get_all_soal();
        
        $this->load->view('head', $data);
        $this->load->view('pemetaan/siswa_tes', $data);
        $this->load->view('footer');
    }

    public function verifikasi_token()
    {
        $token_input = $this->input->post('token');
        $setting = $this->Pemetaan_model->get_setting();

        if ($setting && !empty($setting->token_tes)) {
            if (strtoupper(trim($token_input)) === strtoupper(trim($setting->token_tes))) {
                // Token benar
                $this->session->set_userdata('pemetaan_token_verified', $setting->token_tes);
                redirect('pemetaan/tes');
            } else {
                // Token salah
                $this->session->set_flashdata('error', 'Token yang Anda masukkan tidak valid.');
                redirect('pemetaan/tes');
            }
        } else {
            redirect('pemetaan/tes');
        }
    }

    public function submit_tes()
    {
        $nim = $this->session->userdata('nim');
        if (!$nim) $nim = $this->session->userdata('username');
        
        $hasil = $this->Pemetaan_model->get_hasil($nim);
        if (!$hasil || $hasil->is_selesai == '1') {
            redirect('pemetaan');
        }
        
        $jawaban_siswa = $this->input->post('jawaban'); // array [id_soal => A/B/C/D]
        if (!is_array($jawaban_siswa)) $jawaban_siswa = [];
        
        $soal = $this->Pemetaan_model->get_all_soal();
        
        $skor_literasi = 0;
        $skor_numerasi = 0;
        $skor_exact = 0;
        $skor_bahasa = 0;
        
        foreach ($soal as $s) {
            $jwbn = isset($jawaban_siswa[$s->id_soal]) ? $jawaban_siswa[$s->id_soal] : '';
            if ($jwbn == $s->jawaban_benar) {
                if ($s->kategori == 'Literasi') {
                    $skor_literasi++;
                } else if ($s->kategori == 'Numerasi') {
                    $skor_numerasi++;
                } else if ($s->kategori == 'Exact') {
                    $skor_exact++;
                } else if ($s->kategori == 'Bahasa') {
                    $skor_bahasa++;
                }
            }
        }
        
        // Convert to scale 100
        $total_literasi = 0;
        $total_numerasi = 0;
        $total_exact = 0;
        $total_bahasa = 0;
        
        foreach ($soal as $s) {
            if ($s->kategori == 'Literasi') $total_literasi++;
            else if ($s->kategori == 'Numerasi') $total_numerasi++;
            else if ($s->kategori == 'Exact') $total_exact++;
            else if ($s->kategori == 'Bahasa') $total_bahasa++;
        }
        
        $nilai_lit = $total_literasi > 0 ? round(($skor_literasi / $total_literasi) * 100) : 0;
        $nilai_num = $total_numerasi > 0 ? round(($skor_numerasi / $total_numerasi) * 100) : 0;
        $nilai_exact = $total_exact > 0 ? round(($skor_exact / $total_exact) * 100) : 0;
        $nilai_bahasa = $total_bahasa > 0 ? round(($skor_bahasa / $total_bahasa) * 100) : 0;
        
        $data_update = [
            'waktu_selesai' => date('Y-m-d H:i:s'),
            'skor_literasi' => $nilai_lit,
            'skor_numerasi' => $nilai_num,
            'skor_exact' => $nilai_exact,
            'skor_bahasa' => $nilai_bahasa,
            'detail_jawaban' => json_encode($jawaban_siswa),
            'is_selesai' => '1'
        ];
        
        $this->Pemetaan_model->update_hasil($nim, $data_update);
        
        redirect('pemetaan/selesai');
    }

    public function selesai()
    {
        $data['title'] = "Pemetaan Selesai";
        $this->load->view('head', $data);
        $this->load->view('pemetaan/siswa_selesai', $data);
        $this->load->view('footer');
    }
}
