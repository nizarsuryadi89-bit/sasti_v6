<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PusherClient {
    private $app_id;
    private $key;
    private $secret;
    private $cluster;
    private $host;

    public function __construct() {
        $CI =& get_instance();
        $CI->config->load('pusher', TRUE, TRUE);
        $config = $CI->config->item('pusher');
        
        if (empty($config)) {
            // Default empty or fallback if config fails to load
            $this->app_id = '';
            $this->key = '';
            $this->secret = '';
            $this->cluster = 'ap1';
        } else {
            $this->app_id = $config['app_id'];
            $this->key = $config['key'];
            $this->secret = $config['secret'];
            $this->cluster = $config['cluster'];
        }
        
        $this->host = "http://api-" . $this->cluster . ".pusher.com";
    }

    public function trigger($channels, $event, $data) {
        if (empty($this->app_id) || $this->app_id == 'ISI_APP_ID_DISINI') {
            // Log error or silently fail if Pusher is not configured
            log_message('error', 'Pusher is not configured properly.');
            return false;
        }

        if (is_string($channels)) {
            $channels = array($channels);
        }

        $post_payload = json_encode(array(
            'name' => $event,
            'data' => json_encode($data),
            'channels' => $channels
        ));

        $path = "/apps/" . $this->app_id . "/events";
        $auth_timestamp = time();
        $auth_version = "1.0";
        $body_md5 = md5($post_payload);

        // Parameters must be sorted alphabetically
        $auth_signature_string = implode("\n", array(
            "POST",
            $path,
            "auth_key=" . $this->key . "&auth_timestamp=" . $auth_timestamp . "&auth_version=" . $auth_version . "&body_md5=" . $body_md5
        ));

        $auth_signature = hash_hmac('sha256', $auth_signature_string, $this->secret);

        $auth_query_string = "auth_key=" . $this->key . "&auth_timestamp=" . $auth_timestamp . "&auth_version=" . $auth_version . "&body_md5=" . $body_md5 . "&auth_signature=" . $auth_signature;

        $full_url = $this->host . $path . "?" . $auth_query_string;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $full_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_payload);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status != 200) {
            log_message('error', 'Pusher trigger failed. HTTP Status: ' . $status . ' Response: ' . $response);
            return false;
        }

        return true;
    }
}
