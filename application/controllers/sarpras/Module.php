<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Gerbang menu Step 1.5; halaman CRUD ditambahkan pada sub-step berikutnya. */
class Module extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Sarpras_access');
    }

    public function index($section = 'dashboard')
    {
        if (!$this->sarpras_access->require_permission('view')) {
            return;
        }
        if ($this->input->method() !== 'get') {
            $this->output->set_header('Allow: GET');
            show_error('Halaman ini hanya menerima GET.', 405);
            return;
        }
        $menu = $this->sarpras_access->menu_items();
        if (!is_string($section) || !isset($menu[$section])) {
            show_404();
            return;
        }
        $data = [
            'title' => $menu[$section]['label'],
            'subtitle' => 'Sarana Prasarana SMA Negeri 4 Tasikmalaya',
            'sarpras_section' => $section,
            'sarpras_section_info' => $menu[$section],
            'sarpras_menu' => $menu
        ];
        $this->load->view('head', $data);
        $this->load->view('sarpras/module', $data);
        $this->load->view('footer', $data);
    }
}
