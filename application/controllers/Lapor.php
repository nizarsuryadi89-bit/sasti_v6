<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Lapor Publik / QR (Anonim & Semua Akun)
 * Memungkinkan siswa, guru, staf, atau warga sekolah melaporkan
 * area kotor, sampah menumpuk, atau kerusakan fasilitas tanpa harus login.
 */
class Lapor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library(['session']);
        $this->load->helper(['url', 'form']);
        $this->load->model(['Sekolah_model', 'Kepsek_model']);
    }

    /**
     * Halaman Utama Form Lapor (Bebas Akses / Publik via Scan QR)
     */
    public function index()
    {
        $sekolah_info = $this->Sekolah_model->get_sekolah_data()->row();
        $rombel_list = $this->Kepsek_model->get_rombel_list();

        // Parameter lokasi awal dari QR Code spesifik (opsional)
        // Contoh QR di toilet: ?lokasi=Toilet+Siswa+Lt+1
        $preset_lokasi = $this->input->get('lokasi') ?: $this->input->get('area');
        $preset_rombel = $this->input->get('rombel_id');

        // Cek status login pengakses
        $is_logged_in = !empty($this->session->userdata('user_id'));
        $user_nama = $is_logged_in ? ($this->session->userdata('nama') ?: $this->session->userdata('username')) : '';
        $user_role = $is_logged_in ? ($this->session->userdata('current_role') ?: ($this->session->userdata('level') ?: 'pengguna')) : 'tamu';

        $role_map = [
            'kepsek'        => 'Kepala Sekolah',
            'guru'          => 'Guru',
            'guru_umum'     => 'Guru',
            'walikelas'     => 'Wali Kelas',
            'siswa'         => 'Siswa',
            'piket'         => 'Guru Piket',
            'admin'         => 'Administrator',
            'superadmin'    => 'Super Administrator',
            'orangtua'      => 'Orang Tua Siswa'
        ];
        $user_role_display = $role_map[strtolower($user_role)] ?? ucfirst($user_role);

        $data = [
            'judul'             => 'Layanan Pengaduan & Lapor Kebersihan Sekolah',
            'sekolah_info'      => $sekolah_info,
            'rombel_list'       => $rombel_list,
            'preset_lokasi'     => $preset_lokasi,
            'preset_rombel'     => $preset_rombel,
            'is_logged_in'      => $is_logged_in,
            'user_nama'         => $user_nama,
            'user_role'         => $user_role,
            'user_role_display' => $user_role_display
        ];

        $this->load->view('lapor/index', $data);
    }

    /**
     * Proses Kirim Laporan Kebersihan / Kerusakan
     */
    public function kirim()
    {
        if ($this->input->method() !== 'post') {
            redirect('lapor');
            return;
        }

        $kategori = $this->input->post('kategori') ?: 'kebersihan';
        $area_nama = trim($this->input->post('area_nama'));
        $rombel_id = $this->input->post('rombel_id') ? (int)$this->input->post('rombel_id') : null;
        $nama_siswa_terlapor = trim((string) $this->input->post('nama_siswa_terlapor'));
        $kondisi_pilihan = $this->input->post('kondisi'); // array opsi ceklis
        $catatan_tambahan = trim($this->input->post('keterangan'));
        $urgensi = $this->input->post('urgensi') ?: 'sedang';
        $is_anonim = $this->input->post('is_anonim');
        $input_nama = trim($this->input->post('nama_pelapor'));
        $kontak = trim($this->input->post('kontak'));

        if (empty($area_nama)) {
            $this->session->set_flashdata('error', 'Silakan tentukan nama area, ruangan, atau kelas.');
            redirect('lapor');
            return;
        }

        // Susun teks keterangan dari pilihan ceklis + catatan tambahan
        $keterangan_parts = [];
        if (!empty($kondisi_pilihan) && is_array($kondisi_pilihan)) {
            $keterangan_parts[] = implode(', ', array_map('htmlspecialchars', $kondisi_pilihan));
        }
        if (!empty($catatan_tambahan)) {
            $keterangan_parts[] = htmlspecialchars($catatan_tambahan);
        }

        if (empty($keterangan_parts)) {
            $this->session->set_flashdata('error', 'Silakan pilih minimal satu kondisi masalah (ceklis) atau tuliskan keterangan.');
            redirect('lapor');
            return;
        }

        $final_keterangan = implode(' - ', $keterangan_parts);
        if ($kategori === 'pelanggaran_siswa' && !empty($nama_siswa_terlapor)) {
            $final_keterangan = 'Siswa/Terlapor: ' . htmlspecialchars($nama_siswa_terlapor) . ' | ' . $final_keterangan;
        }

        // Tentukan Nama Pelapor & Status Akun
        $user_id_login = $this->session->userdata('user_id') ?: null;
        $role_curr = $this->session->userdata('current_role') ?: $this->session->userdata('level');

        if ($is_anonim || empty($input_nama)) {
            $nama_pelapor = 'Anonim (Warga Sekolah)';
            $user_id_login = null; // Tidak mengaitkan ID akun jika mode anonim atau nama kosong
            $petugas_nama_final = 'Anonim [QR Publik]';
        } else {
            $nama_pelapor = htmlspecialchars($input_nama);
            if (!empty($user_id_login)) {
                $role_badge = $role_curr ? ' [' . strtoupper(str_replace('_', ' ', $role_curr)) . ']' : ' [Akun SASTI]';
                $petugas_nama_final = $nama_pelapor . $role_badge;
            } else {
                $petugas_nama_final = $nama_pelapor . ' [QR Publik]';
            }
        }

        // Tentukan Skor Berdasarkan Kategori & Urgensi
        // Skor 1-2 otomatis masuk zona "Spot Perhatian / Darurat" di Dashboard Kepsek
        if ($urgensi === 'darurat') {
            $skor = 1; // Sangat kotor / rusak parah
        } elseif ($urgensi === 'tinggi' || $kategori === 'kerusakan') {
            $skor = 2; // Rusak / Perlu perbaikan
        } else {
            $skor = 2; // Cukup bermasalah
        }

        // Format Prefix Kategori pada Area Nama
        $tag_map = [
            'kebersihan'        => '[KEBERSIHAN]',
            'kerusakan'         => '[KERUSAKAN FASILITAS]',
            'toilet'            => '[SANITASI/TOILET]',
            'pelanggaran_siswa' => '[PELANGGARAN SISWA]',
            'lainnya'           => '[LAPORAN LAIN]'
        ];
        $tag = $tag_map[$kategori] ?? '[PENGADUAN]';
        $final_area_nama = $tag . ' ' . $area_nama;

        // Upload Foto Bukti
        $foto_name = null;
        if (!empty($_FILES['foto']['name'])) {
            $upload_path = FCPATH . 'assets/uploads/kebersihan/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp|gif';
            $config['max_size']      = 10240; // 10MB
            $config['file_name']     = 'publik_' . date('Ymd_His') . '_' . rand(100, 999);

            $this->load->library('upload');
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $foto_name = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah foto: ' . $this->upload->display_errors('', ''));
                redirect('lapor');
                return;
            }
        }

        // Detail Keterangan (tambahkan nomor WhatsApp jika diisi)
        if (!empty($kontak)) {
            $final_keterangan .= ' (Kontak WA: ' . $kontak . ')';
        }

        $data_insert = [
            'tanggal'       => date('Y-m-d'),
            'rombel_id'     => $rombel_id,
            'area_nama'     => $final_area_nama,
            'skor'          => $skor,
            'keterangan'    => $final_keterangan,
            'petugas_id'    => $user_id_login,
            'petugas_nama'  => $petugas_nama_final,
            'foto'          => $foto_name,
            'created_at'    => date('Y-m-d H:i:s')
        ];

        if ($this->Kepsek_model->simpan_kebersihan($data_insert)) {
            // Simpan juga ke tabel khusus pelanggaran laporan warga sekolah jika kategori pelanggaran_siswa
            if ($kategori === 'pelanggaran_siswa') {
                $this->_simpan_log_pelanggaran_lapor([
                    'tanggal'             => date('Y-m-d'),
                    'nama_siswa_terlapor' => $nama_siswa_terlapor !== '' ? htmlspecialchars($nama_siswa_terlapor) : null,
                    'rombel_id'           => $rombel_id,
                    'lokasi'              => htmlspecialchars($area_nama),
                    'jenis_pelanggaran'   => !empty($kondisi_pilihan) && is_array($kondisi_pilihan) ? implode(', ', array_map('htmlspecialchars', $kondisi_pilihan)) : 'Lainnya',
                    'keterangan'          => htmlspecialchars($catatan_tambahan),
                    'urgensi'             => $urgensi,
                    'foto'                => $foto_name,
                    'pelapor_id'          => $user_id_login,
                    'pelapor_nama'        => $petugas_nama_final,
                    'created_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            $report_ref = 'LAP-' . strtoupper(substr(md5(uniqid()), 0, 6));
            $this->session->set_flashdata('sukses_lapor', [
                'ref'       => $report_ref,
                'area'      => $area_nama,
                'kategori'  => $kategori === 'pelanggaran_siswa' ? 'Pelanggaran Siswa' : ucfirst($kategori),
                'nama'      => $nama_pelapor,
                'foto'      => $foto_name
            ]);
            redirect('lapor/sukses');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan sistem saat menyimpan laporan. Silakan coba lagi.');
            redirect('lapor');
        }
    }

    /**
     * Halaman Sukses Setelah Mengirim Laporan
     */
    public function sukses()
    {
        $info_lapor = $this->session->flashdata('sukses_lapor');
        $sekolah_info = $this->Sekolah_model->get_sekolah_data()->row();

        $data = [
            'judul' => 'Laporan Berhasil Terkirim',
            'sekolah_info' => $sekolah_info,
            'info_lapor' => $info_lapor
        ];

        $this->load->view('lapor/sukses', $data);
    }

    /**
     * Halaman Poster Siap Cetak (A4 / A5) Berisi QR Code Lapor Kebersihan
     */
    public function poster_qr()
    {
        $sekolah_info = $this->Sekolah_model->get_sekolah_data()->row();
        $target_url = base_url('lapor');

        $data = [
            'judul' => 'Poster QR Code Lapor Sekolah Siaga (Kebersihan, Fasilitas & Pelanggaran)',
            'sekolah_info' => $sekolah_info,
            'target_url' => $target_url
        ];

        $this->load->view('lapor/poster_qr', $data);
    }

    private function _simpan_log_pelanggaran_lapor($data)
    {
        if (!$this->db->table_exists('tbl_lapor_pelanggaran')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tbl_lapor_pelanggaran` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `tanggal` DATE NOT NULL,
                    `nama_siswa_terlapor` VARCHAR(150) NULL,
                    `rombel_id` INT(11) NULL,
                    `lokasi` VARCHAR(200) NOT NULL,
                    `jenis_pelanggaran` VARCHAR(255) NOT NULL,
                    `keterangan` TEXT NULL,
                    `urgensi` VARCHAR(20) NOT NULL DEFAULT 'sedang',
                    `foto` VARCHAR(255) NULL,
                    `pelapor_id` INT(11) NULL,
                    `pelapor_nama` VARCHAR(150) NOT NULL,
                    `status_tindak_lanjut` VARCHAR(30) NOT NULL DEFAULT 'baru',
                    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `idx_tanggal` (`tanggal`),
                    KEY `idx_status` (`status_tindak_lanjut`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }
        return $this->db->insert('tbl_lapor_pelanggaran', $data);
    }
}