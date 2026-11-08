<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uks extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Uks_model');
    }

    /**
     * Dashboard UKS
     */
    public function index()
    {
        $data['title'] = 'Dashboard UKS Sasti';
        $data['level'] = $this->session->userdata('level');

        // Contoh element informatif (Alert Stok Tipis)
        $data['alerts'] = $this->Uks_model->get_dashboard_alert();

        // Data Statistik Keluhan untuk Chart.js
        $data['top_keluhan'] = $this->Uks_model->get_top_keluhan(5);

        // Hitung Status Siswa Hari Ini
        $data['count_istirahat'] = $this->Uks_model->get_status_count('Istirahat UKS');
        $data['count_pulang'] = $this->Uks_model->get_status_count('Rujuk');
        $data['count_kembali'] = $this->Uks_model->get_status_count('Kembali ke Kelas');

        // List NIM siswa yang sudah berkunjung hari ini (untuk peringatan frontend)
        $this->db->select('nim');
        $this->db->where('DATE(tgl_kunjungan)', date('Y-m-d'));
        $visitors = $this->db->get('tbl_uks_kunjungan')->result();
        $data['sudah_berkunjung'] = array_column($visitors, 'nim');

        // Memuat semua data siswa agar Select2 tidak perlu AJAX (lebih stabil)
        $this->load->model('Siswa_model');
        $query_siswa = $this->Siswa_model->get_all_siswa_aktif();
        $data['siswa_aktif'] = $query_siswa ? $query_siswa->result() : [];

        // Data Stok Obat Aktif
        $data['obat_list'] = $this->Uks_model->get_all_obat();

        // Memuat view dashboard Sasti
        $this->load->view('head', $data);
        $this->load->view('uks/dashboard', $data);
        $this->load->view('footer');
    }

    /**
     * Menyimpan Data Kunjungan & Proses Pemberian Obat
     */
    public function berikan_obat()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'admin_uks'])) {
            show_error('Akses ditolak. Anda tidak memiliki izin untuk menginput data kunjungan.', 403, 'Akses Dilarang');
            return;
        }

        $nim = $this->input->post('nim', TRUE);
        $keluhan = $this->input->post('keluhan', TRUE);
        $tindakan = $this->input->post('tindakan', TRUE);

        $id_obat = $this->input->post('id_obat', TRUE);
        $jumlah_diminta = (int) $this->input->post('jumlah', TRUE);

        // 0. Validasi Duplikasi Kunjungan Hari Ini
        if ($this->Uks_model->cek_kunjungan_hari_ini($nim)) {
            $this->session->set_flashdata('error', 'Siswa tersebut sudah terdaftar melakukan kunjungan UKS hari ini. Tidak diperbolehkan duplikasi data.');
            redirect('uks');
            return;
        }

        // 1. Simpan Kunjungan Baru
        $data_kunjungan = [
            'nim' => $nim,
            'keluhan' => $keluhan,
            'tindakan' => $tindakan,
            'tgl_kunjungan' => date('Y-m-d H:i:s')
        ];

        $id_kunjungan = $this->Uks_model->tambah_kunjungan($data_kunjungan);

        // 1b. Jika Siswa Istirahat di UKS atau Dirujuk, buatkan otomatis Surat Sakit (Tercatat di Absen)
        $print_btn = "";
        if (in_array($tindakan, ['Istirahat UKS', 'Rujuk'])) {
            $data_absen_sakit = [
                'nis' => $nim,
                'tanggal_absen' => date('Y-m-d'),
                'waktu_absen' => date('Y-m-d H:i:s'),
                'keterangan_absen' => 's', // 's' untuk Sakit
                'alasan' => 'Tindakan UKS (' . $tindakan . '): ' . $keluhan,
                'jenis_izin' => 'sakit',
                'status_approval' => 'approved',
                'tanggal_pengajuan' => date('Y-m-d H:i:s'),
                'piket_nip' => $this->session->userdata('username') ?? 'sistem'
            ];
            $this->db->insert('tbl_absen', $data_absen_sakit);

            // Tambahkan link cetak di pesan success
            $url_print = site_url('uks/cetak_surat/' . $id_kunjungan);
            $print_btn = " <br><a href='$url_print' target='_blank' class='btn btn-sm btn-dark mt-2'><i class='bi bi-printer'></i> Cetak Surat Izin UKS</a>";
            $msg_surat = " & Memo absen sakit otomatis dibuat.";
        } else {
            $msg_surat = "";
        }

        // 2. Jika ada obat yang dipilih, berikan obat
        if (!empty($id_obat) && $jumlah_diminta > 0) {
            $aturan_pakai = 'Sesuai kebutuhan (Default)';
            $sukses = $this->Uks_model->beri_obat($id_kunjungan, $id_obat, $jumlah_diminta, $aturan_pakai);

            if ($sukses) {
                $this->session->set_flashdata('success', 'Kunjungan berhasil dicatat, Obat diberikan (FEFO)' . $msg_surat . $print_btn);
            } else {
                $this->session->set_flashdata('error', 'Kunjungan dicatat' . $msg_surat . ', tetapi STOK OBAT GAGAL terpotong (Habis/Kadaluarsa).' . $print_btn);
            }
        } else {
            $this->session->set_flashdata('success', 'Kunjungan berhasil dicatat (Tanpa Obat)' . $msg_surat . $print_btn);
        }

        // Kembali ke halaman dashboard UKS
        redirect('uks');
    }

    /**
     * Cetak Surat Keterangan Sakit / Izin UKS
     */
    public function cetak_surat($id)
    {
        $data['kunjungan'] = $this->Uks_model->get_kunjungan_by_id($id);
        if (!$data['kunjungan']) {
            show_404();
        }
        $this->load->view('uks/cetak_surat_uks', $data);
    }

    /**
     * Menampilkan List Siswa berdasarkan Status (Tindakan)
     */
    public function list_kunjungan($status_encoded)
    {
        $status = urldecode($status_encoded);
        $data['title'] = 'Data Kunjungan: ' . $status;
        $data['status_label'] = $status;
        $data['kunjungan'] = $this->Uks_model->get_kunjungan_by_status($status);

        $this->load->view('head', $data);
        $this->load->view('uks/list_kunjungan', $data);
        $this->load->view('footer');
    }

    /* ================= MANAJEMEN OBAT & STOK (ADMIN) ================= */

    /**
     * List Master Obat
     */
    public function obat()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'admin_uks'])) {
            show_error('Akses ditolak. Hanya admin yang dapat mengelola master obat.', 403, 'Akses Dilarang');
            return;
        }

        $data['title'] = 'Master Data Obat UKS';
        $data['obat'] = $this->Uks_model->get_all_obat();

        $this->load->view('head', $data);
        $this->load->view('uks/obat_index', $data);
        $this->load->view('footer');
    }

    public function simpan_obat()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'admin_uks'])) {
            show_error('Akses ditolak.', 403, 'Akses Dilarang');
            return;
        }

        $id_obat = $this->input->post('id_obat');
        $data = [
            'nama_obat' => $this->input->post('nama_obat', TRUE),
            'jenis_obat' => $this->input->post('jenis_obat', TRUE),
            'satuan' => $this->input->post('satuan', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE)
        ];

        if ($id_obat) {
            $this->Uks_model->update_obat($id_obat, $data);
            $this->session->set_flashdata('success', 'Update data obat berhasil.');
        } else {
            $this->Uks_model->tambah_obat($data);
            $this->session->set_flashdata('success', 'Obat baru berhasil ditambahkan.');
        }
        redirect('uks/obat');
    }

    public function hapus_obat($id)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'admin_uks'])) {
            show_error('Akses ditolak.', 403, 'Akses Dilarang');
            return;
        }

        if ($this->Uks_model->hapus_obat($id)) {
            $this->session->set_flashdata('success', 'Obat berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal: Obat ini sudah pernah diberikan ke siswa/stok tersedia.');
        }
        redirect('uks/obat');
    }

    /**
     * Manajemen Stok (BATCH)
     */
    public function stok()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'admin_uks'])) {
            show_error('Akses ditolak. Hanya admin yang dapat mengelola stok obat.', 403, 'Akses Dilarang');
            return;
        }

        $data['title'] = 'Manajemen Stok & Batch Obat';
        $data['obat'] = $this->Uks_model->get_all_obat();
        $data['batch'] = $this->Uks_model->get_all_batches();

        $this->load->view('head', $data);
        $this->load->view('uks/obat_stok', $data);
        $this->load->view('footer');
    }

    public function simpan_stok()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'admin_uks'])) {
            show_error('Akses ditolak.', 403, 'Akses Dilarang');
            return;
        }

        $data = [
            'id_obat' => $this->input->post('id_obat'),
            'no_batch' => $this->input->post('no_batch', TRUE),
            'stok_awal' => $this->input->post('stok', TRUE),
            'stok_sisa' => $this->input->post('stok', TRUE),
            'tgl_masuk' => date('Y-m-d'),
            'tgl_kadaluarsa' => $this->input->post('tgl_kadaluarsa', TRUE)
        ];

        $this->Uks_model->tambah_batch($data);
        $this->session->set_flashdata('success', 'Stok Batch baru berhasil divalidasi ke gudang UKS.');
        redirect('uks/stok');
    }
}
