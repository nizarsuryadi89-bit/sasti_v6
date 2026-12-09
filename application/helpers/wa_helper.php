<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('ensure_tbl_wa_history')) {
    /**
     * Memastikan tabel riwayat pengiriman WA tersedia di database
     */
    function ensure_tbl_wa_history($CI)
    {
        if (isset($CI->db) && !$CI->db->table_exists('tbl_wa_history')) {
            $CI->load->dbforge();
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'target' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => TRUE
                ],
                'pesan' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'modul' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'default' => 'Umum',
                    'null' => TRUE
                ],
                'status' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'default' => 'gagal',
                    'null' => TRUE
                ],
                'response_api' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'sent_by' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ];
            $CI->dbforge->add_field($fields);
            $CI->dbforge->add_key('id', TRUE);
            $CI->dbforge->add_key('target');
            $CI->dbforge->add_key('created_at');
            $CI->dbforge->create_table('tbl_wa_history', TRUE);
        }
    }
}

if (!function_exists('send_wa')) {
    /**
     * Mengirim pesan WhatsApp melalui Fonnte API dan mencatat histori pengiriman
     *
     * @param string $target Nomor tujuan (contoh: 08123456789 atau 628123456789)
     * @param string $message Isi pesan
     * @param string|null $custom_token Token khusus jika ingin override (opsional)
     * @param string $modul Nama modul pengirim (Piket, Pelanggaran, Reward, dll)
     * @return array Response dari API Fonnte
     */
    function send_wa($target, $message, $custom_token = null, $modul = 'Umum')
    {
        $CI =& get_instance();
        
        // Token default (fallback)
        $token = !empty($custom_token) ? trim($custom_token) : 'P4ohzcsCqmN3EKT5VTGM';

        // Jika tidak ada custom_token, ambil dari tbl_sekolah jika tersedia
        if (empty($custom_token) && isset($CI->db) && $CI->db->table_exists('tbl_sekolah')) {
            $sekolah = $CI->db->select('wa_token, wa_status')->get('tbl_sekolah')->row();
            if ($sekolah) {
                // Jika status gateway dinonaktifkan di pengaturan sistem
                if (isset($sekolah->wa_status) && strtolower($sekolah->wa_status) === 'nonaktif') {
                    log_message('info', 'send_wa dilewati: WhatsApp Gateway berstatus nonaktif di pengaturan sistem.');
                    
                    // Catat ke log bahwa pesan dilewati
                    if (isset($CI->db)) {
                        ensure_tbl_wa_history($CI);
                        $sent_by = $CI->session->userdata('nama') ?: ($CI->session->userdata('username') ?: 'Sistem');
                        $CI->db->insert('tbl_wa_history', [
                            'target'       => $target,
                            'pesan'        => $message,
                            'modul'        => $modul,
                            'status'       => 'dilewati',
                            'response_api' => 'WhatsApp Gateway dinonaktifkan di Pengaturan Sistem.',
                            'sent_by'      => $sent_by,
                            'created_at'   => date('Y-m-d H:i:s')
                        ]);
                    }

                    return [
                        'status' => false,
                        'message' => 'WhatsApp Gateway dinonaktifkan di Pengaturan Sistem.'
                    ];
                }
                if (!empty($sekolah->wa_token)) {
                    $token = trim($sekolah->wa_token);
                }
            }
        }

        $curl = curl_init();

        // Pastikan format nomor yang dikirimkan menggunakan kode negara 62
        $target_clean = preg_replace('/[^0-9]/', '', $target);
        if (substr($target_clean, 0, 1) === '0') {
            $target_clean = '62' . substr($target_clean, 1);
        }

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target_clean,
                'message' => $message,
                'countryCode' => '62',
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        $result = [];
        $is_success = false;

        if ($err) {
            log_message('error', 'Fonnte CURL Error: ' . $err);
            $result = [
                'status' => false,
                'message' => 'cURL Error #:' . $err
            ];
            $api_response_str = 'cURL Error: ' . $err;
        } else {
            log_message('debug', 'Fonnte Response: ' . $response);
            $decoded = json_decode($response, true);
            $result = $decoded ?: ['status' => false, 'message' => $response];
            $is_success = ($decoded && isset($decoded['status']) && ($decoded['status'] === true || $decoded['status'] === 'true'));
            $api_response_str = is_string($response) ? $response : json_encode($decoded);
        }

        // Simpan log ke tbl_wa_history
        if (isset($CI->db)) {
            try {
                ensure_tbl_wa_history($CI);
                $sent_by = $CI->session->userdata('nama') ?: ($CI->session->userdata('username') ?: 'Sistem');
                $CI->db->insert('tbl_wa_history', [
                    'target'       => $target,
                    'pesan'        => $message,
                    'modul'        => $modul,
                    'status'       => $is_success ? 'sukses' : 'gagal',
                    'response_api' => $api_response_str,
                    'sent_by'      => $sent_by,
                    'created_at'   => date('Y-m-d H:i:s')
                ]);
            } catch (Exception $e) {
                log_message('error', 'Gagal mencatat tbl_wa_history: ' . $e->getMessage());
            }
        }

        return $result;
    }
}
