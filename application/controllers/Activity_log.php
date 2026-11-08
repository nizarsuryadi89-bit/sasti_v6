<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Pagination $pagination
 * @property Activity_log_model $Activity_log_model
 */
class Activity_log extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->helper(['url', 'form', 'activity']);
        $this->load->model('Activity_log_model');

        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $role_filter   = $this->input->get('role', TRUE);
        $action_filter = $this->input->get('action', TRUE);
        $search        = $this->input->get('search', TRUE);
        $date_start    = $this->input->get('date_start', TRUE);
        $date_end      = $this->input->get('date_end', TRUE);
        $per_page      = $this->input->get('per_page', TRUE) ? (int)$this->input->get('per_page') : 20;

        // Pagination setup
        $config['base_url']             = site_url('activity_log/index');
        $config['total_rows']           = $this->Activity_log_model->count_logs($role_filter, $action_filter, $search, $date_start, $date_end);
        $config['per_page']             = $per_page;
        $config['page_query_string']    = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string']   = TRUE;

        // Styling
        $config['full_tag_open']   = '<nav><ul class="pagination justify-content-center mb-0">';
        $config['full_tag_close']  = '</ul></nav>';
        $config['first_tag_open']  = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open']   = '<li class="page-item">';
        $config['last_tag_close']  = '</li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']   = '</span></li>';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['attributes']      = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        $page = $this->input->get('page') ? (int)$this->input->get('page') : 0;

        $data['logs']          = $this->Activity_log_model->get_logs($per_page, $page, $role_filter, $action_filter, $search, $date_start, $date_end);
        $data['pagination']    = $this->pagination->create_links();
        $data['total_rows']    = $config['total_rows'];
        $data['per_page']      = $per_page;
        $data['page']          = $page;
        $data['role_filter']   = $role_filter;
        $data['action_filter'] = $action_filter;
        $data['search']        = $search;
        $data['date_start']    = $date_start;
        $data['date_end']      = $date_end;
        $data['roles_list']    = $this->Activity_log_model->get_distinct_roles();
        $data['actions_list']  = $this->Activity_log_model->get_distinct_actions();

        $this->load->view('head', $data);
        $this->load->view('activity_log/index', $data);
        $this->load->view('footer', $data);
    }

    public function clear()
    {
        $level = $this->session->userdata('level');
        if ($level !== 'admin' && $level !== 'operator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk menghapus log.');
            redirect('activity_log');
        }

        $type = $this->input->post('clear_type');
        if ($type === 'old') {
            $this->Activity_log_model->delete_old_logs(90); // 90 days
            log_activity('CLEAR_LOGS', 'Menghapus log aktivitas lebih dari 90 hari.');
            $this->session->set_flashdata('success', 'Log aktivitas lama (lebih dari 90 hari) berhasil dibersihkan.');
        } elseif ($type === 'all') {
            $this->Activity_log_model->clear_all_logs();
            log_activity('CLEAR_LOGS', 'Menghapus seluruh log aktivitas.');
            $this->session->set_flashdata('success', 'Seluruh log aktivitas berhasil dibersihkan.');
        }

        redirect('activity_log');
    }
}
