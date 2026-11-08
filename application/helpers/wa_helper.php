<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('send_wa')) {
    /**
     * Mengirim pesan WhatsApp melalui Fonnte API
     *
     * @param string $target Nomor tujuan (contoh: 08123456789 atau 628123456789)
     * @param string $message Isi pesan
     * @return array Response dari API Fonnte
     */
    function send_wa($target, $message)
    {
        // GANTI DENGAN TOKEN FONNTE MILIK ANDA
        $token = 'P4ohzcsCqmN3EKT5VTGM';

        $curl = curl_init();

        // Pastikan format nomor yang dikirimkan menggunakan kode negara 62
        $target = preg_replace('/[^0-9]/', '', $target);
        if (substr($target, 0, 1) === '0') {
            $target = '62' . substr($target, 1);
        }

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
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

        if ($err) {
            log_message('error', 'Fonnte CURL Error: ' . $err);
            return [
                'status' => false,
                'message' => 'cURL Error #:' . $err
            ];
        } else {
            log_message('debug', 'Fonnte Response: ' . $response);
            return json_decode($response, true);
        }
    }
}
