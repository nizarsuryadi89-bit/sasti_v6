<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_log_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function add_log($data)
    {
        return $this->db->insert('tbl_activity_logs', $data);
    }

    public function get_logs($limit = 20, $offset = 0, $role = null, $action = null, $search = null, $date_start = null, $date_end = null)
    {
        $this->_apply_filters($role, $action, $search, $date_start, $date_end);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get('tbl_activity_logs')->result_array();
    }

    public function count_logs($role = null, $action = null, $search = null, $date_start = null, $date_end = null)
    {
        $this->_apply_filters($role, $action, $search, $date_start, $date_end);
        return $this->db->count_all_results('tbl_activity_logs');
    }

    private function _apply_filters($role = null, $action = null, $search = null, $date_start = null, $date_end = null)
    {
        if (!empty($role)) {
            $this->db->where('role', $role);
        }
        if (!empty($action)) {
            $this->db->where('action', $action);
        }
        if (!empty($date_start)) {
            $this->db->where('DATE(created_at) >=', $date_start);
        }
        if (!empty($date_end)) {
            $this->db->where('DATE(created_at) <=', $date_end);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('username', $search);
            $this->db->or_like('nama_user', $search);
            $this->db->or_like('description', $search);
            $this->db->or_like('action', $search);
            $this->db->group_end();
        }
    }

    public function get_distinct_roles()
    {
        $this->db->distinct();
        $this->db->select('role');
        $this->db->where('role IS NOT NULL');
        $this->db->where("role != ''");
        $this->db->order_by('role', 'ASC');
        return $this->db->get('tbl_activity_logs')->result_array();
    }

    public function get_distinct_actions()
    {
        $this->db->distinct();
        $this->db->select('action');
        $this->db->order_by('action', 'ASC');
        return $this->db->get('tbl_activity_logs')->result_array();
    }

    public function delete_old_logs($days = 90)
    {
        $cutoff = date('Y-m-d H:i:s', strtotime("-$days days"));
        $this->db->where('created_at <', $cutoff);
        return $this->db->delete('tbl_activity_logs');
    }

    public function clear_all_logs()
    {
        return $this->db->empty_table('tbl_activity_logs');
    }
}
