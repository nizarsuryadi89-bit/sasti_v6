<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kantin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Kantin_model');
        $this->load->model('Emoney_model');
        $this->load->model('Siswa_model');
    }

    /**
     * Halaman utama e-kantin (Bisa diakses publik/tanpa login)
     * Terintegrasi dengan tampilan website utama di Web/kantin
     */
    public function index() {
        redirect('web/kantin');
    }

    /**
     * Tambah barang ke keranjang
     */
    public function add_to_cart() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Silakan login terlebih dahulu untuk menambah pesanan.',
                'require_login' => true
            )));
            return;
        }

        $barang_id = $this->input->post('barang_id');
        $jumlah = (int)$this->input->post('jumlah');

        // Validasi
        if (empty($barang_id) || $jumlah <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data tidak valid'
            )));
            return;
        }

        // Get data barang
        $barang = $this->Kantin_model->get_barang_by_id($barang_id);
        if (!$barang) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            )));
            return;
        }

        // Cek stok
        if (!$this->Kantin_model->cek_stok($barang_id, $jumlah)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Stok barang tidak mencukupi'
            )));
            return;
        }

        // Get cart dari session
        $cart = $this->session->userdata('kantin_cart') ? $this->session->userdata('kantin_cart') : array();

        // Cek apakah barang sudah ada di cart
        $found = false;
        foreach ($cart as $key => $item) {
            if ($item['barang_id'] == $barang_id) {
                // Update jumlah jika sudah ada
                $new_jumlah = $item['jumlah'] + $jumlah;
                
                // Cek stok lagi untuk jumlah baru
                if (!$this->Kantin_model->cek_stok($barang_id, $new_jumlah)) {
                    $this->output->set_content_type('application/json')->set_output(json_encode(array(
                        'success' => false,
                        'message' => 'Stok tidak mencukupi untuk jumlah yang diminta'
                    )));
                    return;
                }
                
                $cart[$key]['jumlah'] = $new_jumlah;
                $cart[$key]['subtotal'] = $barang->harga * $new_jumlah;
                $found = true;
                break;
            }
        }

        // Jika belum ada, tambahkan ke cart
        if (!$found) {
            $cart[] = array(
                'barang_id' => $barang_id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'harga' => $barang->harga,
                'jumlah' => $jumlah,
                'subtotal' => $barang->harga * $jumlah,
                'stok' => $barang->stok
            );
        }

        // Simpan cart ke session
        $this->session->set_userdata('kantin_cart', $cart);

        // Hitung total cart
        $total_cart = 0;
        foreach ($cart as $item) {
            $total_cart += $item['subtotal'];
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'message' => 'Barang berhasil ditambahkan ke keranjang',
            'cart_count' => count($cart),
            'total_cart' => $total_cart
        )));
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove_from_cart() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'require_login' => true
            )));
            return;
        }

        $index = $this->input->post('index');
        $cart = $this->session->userdata('kantin_cart') ? $this->session->userdata('kantin_cart') : array();

        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart); // Re-index array
            $this->session->set_userdata('kantin_cart', $cart);

            $total_cart = 0;
            foreach ($cart as $item) {
                $total_cart += $item['subtotal'];
            }

            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Barang berhasil dihapus dari keranjang',
                'cart_count' => count($cart),
                'total_cart' => $total_cart
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Item tidak ditemukan'
            )));
        }
    }

    /**
     * Update jumlah item di keranjang
     */
    public function update_cart() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'require_login' => true
            )));
            return;
        }

        $index = $this->input->post('index');
        $jumlah = (int)$this->input->post('jumlah');

        if ($jumlah <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jumlah harus lebih dari 0'
            )));
            return;
        }

        $cart = $this->session->userdata('kantin_cart') ? $this->session->userdata('kantin_cart') : array();

        if (isset($cart[$index])) {
            $barang_id = $cart[$index]['barang_id'];
            
            // Cek stok
            if (!$this->Kantin_model->cek_stok($barang_id, $jumlah)) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Stok tidak mencukupi'
                )));
                return;
            }

            $cart[$index]['jumlah'] = $jumlah;
            $cart[$index]['subtotal'] = $cart[$index]['harga'] * $jumlah;
            $this->session->set_userdata('kantin_cart', $cart);

            $total_cart = 0;
            foreach ($cart as $item) {
                $total_cart += $item['subtotal'];
            }

            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Keranjang berhasil diperbarui',
                'cart_count' => count($cart),
                'total_cart' => $total_cart,
                'subtotal' => $cart[$index]['subtotal']
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Item tidak ditemukan'
            )));
        }
    }

    /**
     * Halaman keranjang belanja
     */
    public function cart() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('kantin');
            return;
        }

        $username = $this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        $nim = $siswa['nim'];
        
        // Get saldo emoney
        $saldo_data = $this->Emoney_model->get_saldo($nim);
        $saldo = (float)$saldo_data->saldo;
        
        // Get cart - pastikan selalu fresh dari session
        $cart = $this->session->userdata('kantin_cart');
        
        // Jika cart null atau tidak ada, set sebagai array kosong
        if (!is_array($cart) || empty($cart)) {
            $cart = array();
            // Pastikan session di-set sebagai array kosong
            $this->session->set_userdata('kantin_cart', $cart);
        }
        
        // Hitung total
        $total_cart = 0;
        foreach ($cart as $item) {
            if (isset($item['subtotal'])) {
                $total_cart += $item['subtotal'];
            }
        }

        $data = array(
            'siswa' => $siswa,
            'saldo' => $saldo,
            'cart' => $cart,
            'total_cart' => $total_cart
        );

        $this->load->view('head', $data);
        $this->load->view('kantin_cart', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses checkout (pembayaran semua item di keranjang)
     */
    public function checkout() {
        // Set header untuk JSON response
        header('Content-Type: application/json');
        
        // Inisialisasi variabel
        $nim = '';
        $kode_transaksi = '';
        $transaksi_ids = array();
        $total_cart = 0;
        $saldo_baru_value = 0;
        
        try {
            $level = $this->session->userdata('level');
            if ($level != 'siswa') {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Akses ditolak'
                )));
                return;
            }

            $username = $this->session->userdata('username');
            if (!$username) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Session tidak valid'
                )));
                return;
            }
            
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            
            if (!$siswa || !isset($siswa['nim'])) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Data siswa tidak ditemukan'
                )));
                return;
            }

            $nim = $siswa['nim'];
            
            // Get cart
            $cart = $this->session->userdata('kantin_cart') ? $this->session->userdata('kantin_cart') : array();
            
            if (empty($cart)) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Keranjang belanja kosong'
                )));
                return;
            }

            // Hitung total
            $total_cart = 0;
            foreach ($cart as $item) {
                $total_cart += $item['subtotal'];
                
                // Validasi stok untuk setiap item
                if (!$this->Kantin_model->cek_stok($item['barang_id'], $item['jumlah'])) {
                    $this->output->set_content_type('application/json')->set_output(json_encode(array(
                        'success' => false,
                        'message' => 'Stok ' . $item['nama_barang'] . ' tidak mencukupi'
                    )));
                    return;
                }
            }

            // Cek saldo emoney
            $saldo_data = $this->Emoney_model->get_saldo($nim);
            
            if (!$saldo_data || !isset($saldo_data->saldo)) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Gagal mendapatkan saldo emoney'
                )));
                return;
            }
            
            $saldo = (float)$saldo_data->saldo;
            
            if ($saldo < $total_cart) {
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Saldo emoney tidak mencukupi. Saldo Anda: Rp ' . number_format($saldo, 0, ',', '.') . ', Total: Rp ' . number_format($total_cart, 0, ',', '.')
                )));
                return;
            }

            // Generate kode transaksi untuk semua item
            try {
                $kode_transaksi = $this->Kantin_model->generate_kode_transaksi();
                
                if (!$kode_transaksi || empty($kode_transaksi)) {
                    log_message('error', 'Checkout: generate_kode_transaksi() mengembalikan false atau empty');
                    $this->output->set_content_type('application/json')->set_output(json_encode(array(
                        'success' => false,
                        'message' => 'Gagal generate kode transaksi'
                    )));
                    return;
                }
            } catch (Exception $e) {
                log_message('error', 'Checkout: Exception saat generate kode transaksi - ' . $e->getMessage());
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Gagal generate kode transaksi: ' . $e->getMessage()
                )));
                return;
            }
            
            $transaksi_ids = array();

            // Proses transaksi
            $this->db->trans_start();

            try {
                // Kurangi saldo emoney (sekali untuk semua item)
                // Gunakan use_transaction = false karena transaction sudah di-handle di controller
                $keterangan = 'Pembelian ' . count($cart) . ' jenis barang di E-Kantin';
                
                log_message('debug', 'Checkout: Memanggil beli() dengan NIM: ' . $nim . ', Jumlah: ' . $total_cart);
                $result_beli = $this->Emoney_model->beli($nim, $total_cart, null, $keterangan, false);
                
                if (!$result_beli) {
                    $db_error = $this->db->error();
                    $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown error';
                    log_message('error', 'Checkout: Gagal beli() - NIM: ' . $nim . ', Error: ' . $error_msg);
                    $this->db->trans_rollback();
                    $this->output->set_content_type('application/json')->set_output(json_encode(array(
                        'success' => false,
                        'message' => 'Gagal memproses pembayaran. Saldo tidak cukup atau terjadi kesalahan sistem.',
                        'error_detail' => (ENVIRONMENT === 'development') ? $error_msg : null
                    )));
                    return;
                }
                
                log_message('debug', 'Checkout: beli() berhasil untuk NIM: ' . $nim);

                // Proses setiap item di cart
                foreach ($cart as $item) {
                    // Kurangi stok barang
                    $result_stok = $this->Kantin_model->kurangi_stok($item['barang_id'], $item['jumlah']);
                    
                    if (!$result_stok) {
                        $this->db->trans_rollback();
                        $this->output->set_content_type('application/json')->set_output(json_encode(array(
                            'success' => false,
                            'message' => 'Gagal mengurangi stok barang: ' . $item['nama_barang']
                        )));
                        return;
                    }

                    // Simpan transaksi kantin
                    $data_transaksi = array(
                        'nim' => $nim,
                        'barang_id' => $item['barang_id'],
                        'kode_barang' => $item['kode_barang'],
                        'nama_barang' => $item['nama_barang'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga'],
                        'total_harga' => $item['subtotal'],
                        'kode_transaksi' => $kode_transaksi,
                        'status' => 'selesai'
                    );
                    
                    $transaksi_id = $this->Kantin_model->simpan_transaksi($data_transaksi);
                    
                    if (!$transaksi_id) {
                        // Log error untuk debugging
                        $db_error = $this->db->error();
                        $error_msg = isset($db_error['message']) ? $db_error['message'] : 'Unknown database error';
                        log_message('error', 'Gagal menyimpan transaksi: ' . $error_msg . ' | Data: ' . json_encode($data_transaksi));
                        $this->db->trans_rollback();
                        $this->output->set_content_type('application/json')->set_output(json_encode(array(
                            'success' => false,
                            'message' => 'Gagal menyimpan transaksi untuk barang: ' . $item['nama_barang']
                        )));
                        return;
                    }
                    
                    $transaksi_ids[] = $transaksi_id;
                }

                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->output->set_content_type('application/json')->set_output(json_encode(array(
                        'success' => false,
                        'message' => 'Gagal memproses transaksi. Silakan coba lagi.'
                    )));
                    return;
                }
                
                if (empty($transaksi_ids)) {
                    $this->output->set_content_type('application/json')->set_output(json_encode(array(
                        'success' => false,
                        'message' => 'Tidak ada transaksi yang berhasil disimpan.'
                    )));
                    return;
                }
            } catch (Exception $e) {
            if ($this->db->trans_status() !== FALSE) {
                $this->db->trans_rollback();
            }
            log_message('error', 'Error checkout: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat memproses checkout. Silakan coba lagi atau hubungi administrator.',
                'error_detail' => (ENVIRONMENT === 'development') ? $e->getMessage() : null
            )));
            return;
            } catch (Error $e) {
                if ($this->db->trans_status() !== FALSE) {
                    $this->db->trans_rollback();
                }
                log_message('error', 'Fatal error checkout: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
                $this->output->set_content_type('application/json')->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'Terjadi kesalahan fatal saat memproses checkout. Silakan hubungi administrator.',
                    'error_detail' => (ENVIRONMENT === 'development') ? $e->getMessage() : null
                )));
                return;
            }

            // Clear cart - HARUS dilakukan setelah transaction berhasil
            $this->session->unset_userdata('kantin_cart');
            // Session akan otomatis ter-save oleh CodeIgniter

            // Get saldo baru
            try {
                if (isset($nim) && !empty($nim)) {
                    $saldo_baru = $this->Emoney_model->get_saldo($nim);
                    $saldo_baru_value = ($saldo_baru && isset($saldo_baru->saldo)) ? (float)$saldo_baru->saldo : 0;
                } else {
                    $saldo_baru_value = 0;
                }
            } catch (Exception $e) {
                log_message('error', 'Error get saldo baru: ' . $e->getMessage());
                $saldo_baru_value = 0;
            }
            
            // Pastikan semua variabel terdefinisi sebelum digunakan
            if (!isset($kode_transaksi) || empty($kode_transaksi)) {
                log_message('error', 'Checkout: kode_transaksi tidak terdefinisi atau kosong');
                $kode_transaksi = '';
            }
            if (!isset($transaksi_ids) || !is_array($transaksi_ids)) {
                log_message('error', 'Checkout: transaksi_ids tidak terdefinisi atau bukan array');
                $transaksi_ids = array();
            }
            if (!isset($total_cart)) {
                log_message('error', 'Checkout: total_cart tidak terdefinisi');
                $total_cart = 0;
            }
            
            log_message('debug', 'Checkout berhasil - Cart dikosongkan, Kode: ' . $kode_transaksi);
            
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Pembelian berhasil!',
                'saldo_baru' => $saldo_baru_value,
                'total_harga' => $total_cart,
                'kode_transaksi' => $kode_transaksi,
                'transaksi_ids' => $transaksi_ids,
                'cart_cleared' => true
            )));
        } catch (Exception $e) {
            // Rollback transaction jika masih aktif
            if ($this->db->trans_status() !== FALSE) {
                $this->db->trans_rollback();
            }
            log_message('error', 'Error di checkout (outer catch): ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
                'error_detail' => (ENVIRONMENT === 'development') ? $e->getMessage() : null
            )));
        } catch (Error $e) {
            // Rollback transaction jika masih aktif
            if ($this->db->trans_status() !== FALSE) {
                $this->db->trans_rollback();
            }
            log_message('error', 'Fatal error di checkout (outer catch): ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Terjadi kesalahan fatal. Silakan hubungi administrator.',
                'error_detail' => (ENVIRONMENT === 'development') ? $e->getMessage() : null
            )));
        } catch (Throwable $e) {
            // Rollback transaction jika masih aktif
            if ($this->db->trans_status() !== FALSE) {
                $this->db->trans_rollback();
            }
            log_message('error', 'Throwable error di checkout (outer catch): ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
                'error_detail' => (ENVIRONMENT === 'development') ? $e->getMessage() : null
            )));
        }
    }

    /**
     * Halaman bukti transaksi dengan barcode
     */
    public function bukti($transaksi_id = null) {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('kantin');
            return;
        }

        $username = $this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        $nim = $siswa['nim'];
        $kode_transaksi = null;

        // Cek apakah kode_transaksi dikirim via query string atau URL segment
        if ($this->input->get('kode')) {
            $kode_transaksi = $this->input->get('kode');
        } elseif ($transaksi_id) {
            // Jika transaksi_id diberikan, ambil kode_transaksi dari transaksi tersebut
            $transaksi_temp = $this->Kantin_model->get_transaksi_by_id($transaksi_id);
            if ($transaksi_temp && $transaksi_temp->nim == $nim) {
                $kode_transaksi = $transaksi_temp->kode_transaksi;
            }
        }

        if (!$kode_transaksi) {
            show_error('Kode transaksi tidak ditemukan.');
            return;
        }

        // Get semua transaksi dengan kode yang sama
        $transaksi_list = $this->Kantin_model->get_all_transaksi_by_kode($kode_transaksi);
        
        if (empty($transaksi_list)) {
            show_error('Transaksi tidak ditemukan.');
            return;
        }

        // Validasi bahwa semua transaksi milik siswa yang login
        foreach ($transaksi_list as $t) {
            if ($t->nim != $nim) {
                show_error('Anda tidak memiliki akses ke transaksi ini.');
                return;
            }
        }

        // Gunakan transaksi pertama untuk info umum
        $transaksi = $transaksi_list[0];

        // Hitung total transaksi
        $total_transaksi = 0;
        foreach ($transaksi_list as $t) {
            $total_transaksi += $t->total_harga;
        }

        // Load sekolah data untuk header
        $this->load->model('Sekolah_model');
        $sekolah_query = $this->Sekolah_model->get_sekolah_data();
        
        if ($sekolah_query->num_rows() > 0) {
            $sekolah = $sekolah_query->row_array();
        } else {
            // Gunakan data default jika tidak ada di database
            $sekolah = $this->Sekolah_model->get_sekolah_data_default();
        }

        $data = array(
            'transaksi' => $transaksi,
            'transaksi_list' => $transaksi_list,
            'total_transaksi' => $total_transaksi,
            'siswa' => $siswa,
            'sekolah' => $sekolah
        );

        $this->load->view('kantin_bukti', $data);
    }

    /**
     * Generate barcode image
     */
    public function barcode($kode) {
        // Decode URL
        $kode = urldecode($kode);
        
        // Load barcode library
        $this->load->library('Barcode_lib');
        
        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=3600');
        $this->Barcode_lib->generate($kode);
    }

    /**
     * Halaman admin untuk kelola barang kantin
     */
    public function admin() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'kasir' && $level != 'operator' && $level != 'kantin') {
            redirect('auth/kantin');
            return;
        }

        $data['barang'] = $this->Kantin_model->get_all_barang()->result();
        $data['kategori_list'] = $this->Kantin_model->get_kategori()->result();
        $data['statistik'] = $this->Kantin_model->get_statistik_penjualan();
        $data['transaksi'] = $this->Kantin_model->get_all_transaksi()->result();

        $this->load->view('head', $data);
        $this->load->view('kantin_admin', $data);
        $this->load->view('footer', $data);
    }
    
    /**
     * Halaman kelola kantin lengkap (stok, penjualan, pembelian, opname)
     */
    public function kelola_kantin() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            redirect('kantin');
            return;
        }
        
        $data['barang'] = $this->Kantin_model->get_all_barang_admin()->result();
        $data['kategori_list'] = $this->Kantin_model->get_kategori()->result();
        $data['transaksi'] = $this->Kantin_model->get_all_transaksi(50)->result();
        
        $this->load->view('head', $data);
        $this->load->view('kelola_kantin', $data);
        $this->load->view('footer', $data);
    }
    
    /**
     * AJAX: Tambah/Edit Barang
     */
    public function simpan_barang() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }
        
        $id = $this->input->post('id');
        $data = [
            'nama_barang' => $this->input->post('nama_barang'),
            'kode_barang' => $this->input->post('kode_barang'),
            'kategori' => $this->input->post('kategori'),
            'harga' => $this->input->post('harga'),
            'stok' => $this->input->post('stok'),
            'deskripsi' => $this->input->post('deskripsi'),
            'status' => $this->input->post('status') ?: 'aktif'
        ];
        
        // Handle upload foto
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path']   = FCPATH . 'assets/kantin/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 2048; // 2MB
            $config['file_name']     = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['foto']['name']);

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data['foto'] = $upload_data['file_name'];
                $this->_crop_image($upload_data['full_path']);
            } else {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal upload foto: ' . strip_tags($this->upload->display_errors('', ''))
                ]));
                return;
            }
        }
        
        if ($id) {
            // Update
            $result = $this->Kantin_model->update_barang($id, $data);
            $message = 'Barang berhasil diperbarui';
        } else {
            // Insert
            $result = $this->Kantin_model->tambah_barang($data);
            $message = 'Barang berhasil ditambahkan';
        }
        
        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => $message
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan barang'
            ]));
        }
    }
    
    /**
     * AJAX: Hapus Barang
     */
    public function hapus_barang() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }
        
        $id = $this->input->post('id');
        $result = $this->Kantin_model->hapus_barang($id);
        
        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Barang berhasil dihapus'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menghapus barang'
            ]));
        }
    }
    
    /**
     * AJAX: Masuk Stok
     */
    public function masuk_stok() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }
        
        $barang_id = $this->input->post('barang_id');
        $jumlah = (int)$this->input->post('jumlah');
        $keterangan = $this->input->post('keterangan');
        
        if ($jumlah <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Jumlah harus lebih dari 0'
            ]));
            return;
        }
        
        $result = $this->Kantin_model->tambah_stok($barang_id, $jumlah);
        
        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Stok berhasil ditambahkan'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menambahkan stok'
            ]));
        }
    }
    
    /**
     * AJAX: Simpan Pembelian
     */
    public function simpan_pembelian() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }
        
        // Simpan sebagai barang baru
        $data_barang = [
            'nama_barang' => $this->input->post('nama_barang'),
            'kode_barang' => $this->input->post('kode_barang') ?: '',
            'kategori' => $this->input->post('kategori') ?: '',
            'harga' => $this->input->post('harga'),
            'stok' => $this->input->post('jumlah'),
            'deskripsi' => $this->input->post('deskripsi') ?: '',
            'status' => 'aktif'
        ];
        
        // Handle upload foto
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path']   = FCPATH . 'assets/kantin/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 2048; // 2MB
            $config['file_name']     = time() . '_beli_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['foto']['name']);

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data_barang['foto'] = $upload_data['file_name'];
                $this->_crop_image($upload_data['full_path']);
            } else {
                $this->output->set_content_type('application/json')->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal upload foto: ' . strip_tags($this->upload->display_errors('', ''))
                ]));
                return;
            }
        }
        
        $result = $this->Kantin_model->tambah_barang($data_barang);
        
        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Pembelian berhasil disimpan dan barang baru ditambahkan'
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan pembelian'
            ]));
        }
    }
    
    /**
     * AJAX: Simpan Stok Opname
     */
    public function simpan_opname() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }
        
        $barang_id = $this->input->post('barang_id');
        $stok_fisik = (int)$this->input->post('stok_fisik');
        $stok_sistem = (int)$this->input->post('stok_sistem');
        $keterangan = $this->input->post('keterangan');
        
        $selisih = $stok_fisik - $stok_sistem;
        
        $result = $this->Kantin_model->simpan_stok_opname($barang_id, $stok_fisik, $selisih, $keterangan);
        
        if ($result) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'message' => 'Stok opname berhasil disimpan',
                'selisih' => $selisih
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan stok opname'
            ]));
        }
    }
    
    /**
     * AJAX: Get Barang by ID
     */
    public function get_barang() {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'operator', 'kasir', 'kantin'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Akses ditolak'
            ]));
            return;
        }
        
        $id = $this->input->get('id');
        $barang = $this->Kantin_model->get_barang_by_id($id);
        
        if ($barang) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => true,
                'data' => $barang
            ]));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ]));
        }
    }
    
    /**
     * Get detail transaksi per hari via AJAX
     */
    public function get_detail_riwayat() {
        header('Content-Type: application/json');
        
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Akses ditolak'
            )));
            return;
        }
        
        $username = $this->session->userdata('username');
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa || !isset($siswa['nim'])) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Data siswa tidak ditemukan'
            )));
            return;
        }
        
        $nim = $siswa['nim'];
        $tanggal = $this->input->post('tanggal');
        
        if (!$tanggal) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Tanggal tidak valid'
            )));
            return;
        }
        
        // Get detail transaksi
        $detail = $this->Kantin_model->get_detail_transaksi_per_hari($nim, $tanggal)->result();
        
        // Format data untuk response
        $data = array();
        foreach ($detail as $row) {
            $data[] = array(
                'kode_transaksi' => $row->kode_transaksi,
                'nama_barang' => $row->nama_barang,
                'kode_barang' => $row->kode_barang,
                'jumlah' => $row->jumlah,
                'harga_satuan' => $row->harga_satuan,
                'total_harga' => $row->total_harga,
                'waktu' => date('H:i', strtotime($row->created_at))
            );
        }
        
        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'data' => $data
        )));
    }

    private function _crop_image($full_path) {
        $image_info = getimagesize($full_path);
        if (!$image_info) {
            return false;
        }

        $img_width = $image_info[0];
        $img_height = $image_info[1];

        // 1. Resize Stage: Shorter dimension resized to 1080px
        $config_resize['image_library'] = 'gd2';
        $config_resize['source_image'] = $full_path;
        $config_resize['maintain_ratio'] = TRUE;
        $config_resize['width'] = 1080;
        $config_resize['height'] = 1080;
        
        if ($img_width > $img_height) {
            $config_resize['master_dim'] = 'height';
        } else {
            $config_resize['master_dim'] = 'width';
        }

        $this->load->library('image_lib');
        $this->image_lib->initialize($config_resize);
        
        if (!$this->image_lib->resize()) {
            log_message('error', 'Resize failed: ' . $this->image_lib->display_errors());
            return false;
        }

        $this->image_lib->clear();

        // 2. Crop Stage: Crop perfectly center-aligned to 1080x1080
        $new_info = getimagesize($full_path);
        $new_width = $new_info[0];
        $new_height = $new_info[1];

        $config_crop['image_library'] = 'gd2';
        $config_crop['source_image'] = $full_path;
        $config_crop['maintain_ratio'] = FALSE;
        $config_crop['width'] = 1080;
        $config_crop['height'] = 1080;
        
        $config_crop['x_axis'] = round(($new_width - 1080) / 2);
        $config_crop['y_axis'] = round(($new_height - 1080) / 2);

        $this->image_lib->initialize($config_crop);
        
        if (!$this->image_lib->crop()) {
            log_message('error', 'Crop failed: ' . $this->image_lib->display_errors());
            return false;
        }

        $this->image_lib->clear();
        return true;
    }
}

