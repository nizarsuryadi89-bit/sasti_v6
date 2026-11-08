<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemetaan_admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('level') !== 'administrator' && $this->session->userdata('level') !== 'guru') {
            redirect('auth');
        }
        $this->load->model('Pemetaan_model');
    }

    public function index()
    {
        $data['title'] = "Setting Pemetaan Siswa";
        $data['setting'] = $this->Pemetaan_model->get_setting();
        $this->load->view('head', $data);
        $this->load->view('pemetaan/admin_setting', $data);
        $this->load->view('footer');
    }

    public function update_setting()
    {
        $data = [
            'is_kuesioner_active' => $this->input->post('is_kuesioner_active'),
            'is_tes_active' => $this->input->post('is_tes_active'),
            'waktu_tes' => $this->input->post('waktu_tes'),
            'token_tes' => $this->input->post('token_tes')
        ];
        $this->Pemetaan_model->update_setting($data);
        $this->session->set_flashdata('success', 'Pengaturan pemetaan berhasil diperbarui.');
        redirect('pemetaan_admin');
    }

    public function opsi()
    {
        $data['title'] = "Opsi Kuesioner Pemetaan";
        $data['opsi'] = $this->Pemetaan_model->get_all_opsi();
        $this->load->view('head', $data);
        $this->load->view('pemetaan/admin_opsi', $data);
        $this->load->view('footer');
    }

    public function simpan_opsi()
    {
        $data = [
            'kategori' => $this->input->post('kategori'),
            'nama_opsi' => $this->input->post('nama_opsi')
        ];
        $this->Pemetaan_model->simpan_opsi($data);
        $this->session->set_flashdata('success', 'Opsi berhasil ditambahkan.');
        redirect('pemetaan_admin/opsi');
    }

    public function hapus_opsi($id)
    {
        $this->Pemetaan_model->hapus_opsi($id);
        $this->session->set_flashdata('success', 'Opsi berhasil dihapus.');
        redirect('pemetaan_admin/opsi');
    }

    public function soal()
    {
        $data['title'] = "Bank Soal Pemetaan";
        $data['soal'] = $this->Pemetaan_model->get_all_soal();
        $data['kuis_list'] = $this->Pemetaan_model->get_all_kuis();
        $this->load->view('head', $data);
        $this->load->view('pemetaan/admin_soal', $data);
        $this->load->view('footer');
    }

    public function simpan_soal()
    {
        $id_soal = $this->input->post('id_soal');
        $data = [
            'kategori' => $this->input->post('kategori'),
            'pertanyaan' => $this->input->post('pertanyaan'),
            'opsi_a' => $this->input->post('opsi_a'),
            'opsi_b' => $this->input->post('opsi_b'),
            'opsi_c' => $this->input->post('opsi_c'),
            'opsi_d' => $this->input->post('opsi_d'),
            'opsi_e' => $this->input->post('opsi_e'),
            'jawaban_benar' => $this->input->post('jawaban_benar')
        ];

        // Intersep gambar base64
        $this->load->helper('base64_image');
        $text_fields = ['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e'];
        foreach ($text_fields as $tf) {
            if (isset($data[$tf]) && strpos($data[$tf], 'data:image') !== false) {
                $data[$tf] = extract_base64_images($data[$tf]);
            }
        }

        if (empty($id_soal)) {
            $this->Pemetaan_model->insert_soal($data);
            $this->session->set_flashdata('success', 'Soal berhasil ditambahkan.');
        } else {
            $this->Pemetaan_model->update_soal($id_soal, $data);
            $this->session->set_flashdata('success', 'Soal berhasil diupdate.');
        }
        redirect('pemetaan_admin/soal');
    }

    public function hapus_soal($id_soal)
    {
        $this->Pemetaan_model->delete_soal($id_soal);
        $this->session->set_flashdata('success', 'Soal berhasil dihapus.');
        redirect('pemetaan_admin/soal');
    }

    public function import_kuis()
    {
        $kuis_id = $this->input->post('kuis_id');
        $kategori = $this->input->post('kategori');

        if (empty($kuis_id) || empty($kategori)) {
            $this->session->set_flashdata('error', 'Kuis atau kategori belum dipilih.');
            redirect('pemetaan_admin/soal');
        }

        $soal_kuis = $this->Pemetaan_model->get_soal_pg_by_kuis($kuis_id);

        if (empty($soal_kuis)) {
            $this->session->set_flashdata('error', 'Tidak ada soal pilihan ganda pada kuis yang dipilih.');
            redirect('pemetaan_admin/soal');
        }

        $batch_data = [];
        foreach ($soal_kuis as $sk) {
            $batch_data[] = [
                'kategori' => $kategori,
                'pertanyaan' => $sk->pertanyaan,
                'opsi_a' => $sk->opsi_a,
                'opsi_b' => $sk->opsi_b,
                'opsi_c' => $sk->opsi_c,
                'opsi_d' => $sk->opsi_d,
                'opsi_e' => $sk->opsi_e,
                'jawaban_benar' => strtoupper(trim($sk->jawaban_benar))
            ];
        }

        if ($this->Pemetaan_model->insert_batch_soal($batch_data)) {
            $this->session->set_flashdata('success', count($batch_data) . ' soal berhasil di-import dari Kuis.');
        } else {
            $this->session->set_flashdata('error', 'Gagal meng-import soal.');
        }

        redirect('pemetaan_admin/soal');
    }

    public function simulasi_tes()
    {
        $data['title'] = "Tes Pemetaan: Literasi & Numerasi";
        $data['sisa_waktu'] = 3600; // 1 Jam simulasi
        $data['soal'] = $this->Pemetaan_model->get_all_soal();
        $data['is_simulasi'] = true;
        
        $this->load->view('head', $data);
        $this->load->view('pemetaan/siswa_tes', $data);
        $this->load->view('footer');
    }

    public function laporan()
    {
        $data['title'] = "Laporan Pemetaan Siswa Kelas X";
        $data['laporan'] = $this->Pemetaan_model->get_laporan_lengkap();
        $this->load->view('head', $data);
        $this->load->view('pemetaan/admin_hasil', $data);
        $this->load->view('footer');
    }

    public function export_laporan()
    {
        $status = $this->input->get('status') ?: 'semua';
        $laporan = $this->Pemetaan_model->get_laporan_lengkap();
        require_once APPPATH . 'third_party/SimpleXLSXGen.php';
        
        $data = [
            ['NIM', 'Nama Lengkap', 'Jenis Kelamin', 'Kelas', 'Minat Mapel', 'Cita-Cita', 'Rencana Lanjutan', 'Jurusan Diminati', 'Peringkat 10 Besar SMP', 'Analisis Passion', 'Rekomendasi Kelas', 'Status Tes', 'Skor Literasi', 'Skor Numerasi', 'Skor Exact', 'Skor Bahasa']
        ];

        foreach ($laporan as $row) {
            $status_kuesioner = !empty($row->minat_mapel) ? 'sudah' : 'belum';
            $status_tes = ($row->is_selesai == '1') ? 'sudah' : 'belum';

            if ($status === 'sudah') {
                if ($status_kuesioner !== 'sudah') continue;
            } elseif ($status === 'belum') {
                if ($status_kuesioner !== 'belum') continue;
            } elseif ($status === 'sudah_kuesioner_dan_tes') {
                if ($status_kuesioner !== 'sudah' || $status_tes !== 'sudah') continue;
            } elseif ($status === 'rencana_kuliah') {
                if ($row->minat_kuliah !== 'Melanjutkan Kuliah') continue;
            } elseif ($status === 'rencana_kerja') {
                if ($row->minat_kuliah !== 'Bekerja') continue;
            }

            $data[] = [
                $row->nim,
                $row->nama,
                strtoupper($row->jenis_kelamin),
                $row->kelas,
                $row->minat_mapel,
                $row->minat_citacita,
                $row->minat_kuliah,
                $row->jurusan_kuliah,
                $row->peringkat_smp,
                $row->passion,
                $row->rekomendasi_kelas,
                ($row->is_selesai == '1' ? 'Selesai' : ($row->waktu_mulai ? 'Sedang Mengerjakan' : 'Belum Mulai')),
                $row->skor_literasi,
                $row->skor_numerasi,
                $row->skor_exact,
                $row->skor_bahasa
            ];
        }

        $filename = 'Laporan_Pemetaan_Kelas_X_' . date('Y-m-d') . '.xlsx';
        $xlsx = Shuchkin\SimpleXLSXGen::fromArray( $data );
        $xlsx->downloadAs($filename);
    }

    public function reset_siswa($nim)
    {
        if ($nim) {
            $this->Pemetaan_model->reset_data_siswa($nim);
            $this->session->set_flashdata('success', 'Data pemetaan siswa berhasil di-reset. Siswa tersebut kini dapat mengulangi tes dari awal.');
        } else {
            $this->session->set_flashdata('error', 'NIM tidak valid.');
        }
        redirect('pemetaan_admin/laporan');
    }

    public function cetak_kuesioner()
    {
        $status = $this->input->get('status');
        $laporan = $this->Pemetaan_model->get_laporan_lengkap();
        
        $data_cetak = [];
        $total_semua = count($laporan);
        $sudah_semua = 0;
        
        foreach ($laporan as $row) {
            $status_kuesioner = !empty($row->minat_mapel) ? 'sudah' : 'belum';
            $status_tes = ($row->is_selesai == '1') ? 'sudah' : 'belum';
            
            if ($status_kuesioner === 'sudah') {
                $sudah_semua++;
            }
            
            if ($status === 'semua') {
                $data_cetak[] = $row;
            } elseif ($status === 'sudah_kuesioner_dan_tes') {
                if ($status_kuesioner === 'sudah' && $status_tes === 'sudah') {
                    $data_cetak[] = $row;
                }
            } elseif ($status === 'rencana_kuliah') {
                if ($row->minat_kuliah === 'Melanjutkan Kuliah') {
                    $data_cetak[] = $row;
                }
            } elseif ($status === 'rencana_kerja') {
                if ($row->minat_kuliah === 'Bekerja') {
                    $data_cetak[] = $row;
                }
            } else {
                if ($status === $status_kuesioner) {
                    $data_cetak[] = $row;
                }
            }
        }
        
        $data['title'] = "Laporan Hasil Pemetaan Siswa Kelas X";
        $data['laporan'] = $data_cetak;
        $data['status_filter'] = $status;
        $data['stat_total'] = $total_semua;
        $data['stat_sudah'] = $sudah_semua;
        $data['stat_belum'] = $total_semua - $sudah_semua;
        
        $this->load->view('pemetaan/cetak_kuesioner', $data);
    }
}
