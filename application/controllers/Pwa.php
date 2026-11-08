<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pwa extends CI_Controller
{
    private function json($data, $status = 200)
    {
        $this->output->set_status_header($status)->set_content_type('application/json')
            ->set_header('Cache-Control: no-store')->set_output(json_encode($data));
    }

    private function authorize($post = false)
    {
        if (!$this->session->userdata('user_id')) {
            $this->json(array('message' => 'Silakan login kembali.'), 401);
            return false;
        }
        if ($post && ($this->input->method() !== 'post' ||
            !is_string($this->session->userdata('pwa_csrf')) ||
            !hash_equals($this->session->userdata('pwa_csrf'), (string) $this->input->get_request_header('X-PWA-CSRF')))) {
            $this->json(array('message' => 'Permintaan tidak valid. Muat ulang halaman.'), 403);
            return false;
        }
        return true;
    }

    public function config()
    {
        if (!$this->authorize()) return;
        if (!$this->session->userdata('pwa_csrf')) $this->session->set_userdata('pwa_csrf', bin2hex(random_bytes(32)));
        $this->load->library('Pwa_push');
        $enabled = $this->pwa_push->enabled();
        $this->json(array('enabled' => $enabled, 'public_key' => $enabled ? $this->pwa_push->public_key() : '',
            'csrf' => $this->session->userdata('pwa_csrf')));
    }

    public function subscribe()
    {
        if (!$this->authorize(true)) return;
        $this->load->library('Pwa_push');
        if (!$this->pwa_push->enabled()) {
            $this->json(array('message' => 'Notifikasi belum diaktifkan oleh pengelola.'), 503);
            return;
        }
        $body = $this->input->raw_input_stream;
        $data = strlen($body) <= 4096 ? json_decode($body, true) : null;
        if (!Pwa_push::valid_subscription($data)) {
            $this->json(array('message' => 'Data langganan notifikasi tidak valid.'), 422);
            return;
        }
        $hash = $this->Pwa_model->save_subscription($this->session->userdata('user_id'), $data);
        if (!$hash) {
            $this->json(array('message' => 'Pengaturan belum tersimpan. Coba lagi.'), 500);
            return;
        }
        $this->session->set_userdata('pwa_subscription_hash', $hash);
        $this->json(array('success' => true));
    }

    public function unsubscribe()
    {
        if (!$this->authorize(true)) return;
        $this->load->model('Pwa_model');
        if ($this->Pwa_model->ready()) {
            $data = json_decode($this->input->raw_input_stream, true);
            $hash = isset($data['endpoint']) && is_string($data['endpoint']) && $data['endpoint'] !== '' ?
                hash('sha256', $data['endpoint']) : $this->session->userdata('pwa_subscription_hash');
            if ($hash) $this->Pwa_model->remove_subscription($this->session->userdata('user_id'), $hash);
        }
        $this->session->unset_userdata('pwa_subscription_hash');
        $this->json(array('success' => true));
    }

    public function pengumuman($id = null)
    {
        if (!$this->session->userdata('user_id')) { redirect('auth'); return; }
        $this->load->model('Pengumuman_model');
        $data = $this->Pengumuman_model->get_by_id((int) $id);
        $level = $this->session->userdata('level');
        if (!$data || $data['status'] !== 'aktif' || ($data['target_level'] !== 'semua' && $data['target_level'] !== $level)) {
            show_404(); return;
        }
        $this->output->set_header('Cache-Control: no-store');
        $this->load->view('head');
        $this->load->view('pengumuman/pwa_detail', array('pengumuman' => $data));
        $this->load->view('footer');
    }

    // CLI only: run every minute with PHP 8.2+ and APP_BASE_URL configured.
    public function send()
    {
        if (!$this->input->is_cli_request()) { show_404(); return; }
        $lock = fopen(APPPATH . 'cache/pwa-sender.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) return;
        try {
            if (!getenv('APP_BASE_URL') || parse_url(getenv('APP_BASE_URL'), PHP_URL_SCHEME) !== 'https') {
                throw new RuntimeException('Set APP_BASE_URL ke URL HTTPS aplikasi sebelum mengirim push.');
            }
            $this->load->library('Pwa_push');
            echo 'Push terkirim: ' . $this->pwa_push->send_pending() . PHP_EOL;
        } catch (Throwable $error) {
            fwrite(STDERR, $error->getMessage() . PHP_EOL);
            exit(1);
        } finally { flock($lock, LOCK_UN); fclose($lock); }
    }
}
