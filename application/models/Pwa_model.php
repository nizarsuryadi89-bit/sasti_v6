<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pwa_model extends CI_Model
{
    public function ready()
    {
        return $this->db->table_exists('tbl_pwa_subscriptions') && $this->db->table_exists('tbl_pwa_queue');
    }

    public function save_subscription($user_id, $subscription)
    {
        $hash = hash('sha256', $subscription['endpoint']);
        // Clear queued deliveries when the same device switches accounts.
        $old = $this->db->get_where('tbl_pwa_subscriptions', array('endpoint_hash' => $hash))->row_array();
        if ($old && (!hash_equals($old['p256dh'], $subscription['keys']['p256dh']) ||
            !hash_equals($old['auth'], $subscription['keys']['auth']))) return false;
        if ($old && (int) $old['user_id'] !== (int) $user_id) {
            $this->db->delete('tbl_pwa_queue', array('subscription_id' => $old['id']));
        }
        $result = $this->db->query(
            'INSERT INTO tbl_pwa_subscriptions (user_id, endpoint_hash, endpoint, p256dh, auth, updated_at)
             VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE user_id = VALUES(user_id),
             p256dh = VALUES(p256dh), auth = VALUES(auth), updated_at = VALUES(updated_at)',
            array($user_id, $hash, $subscription['endpoint'], $subscription['keys']['p256dh'],
                $subscription['keys']['auth'], date('Y-m-d H:i:s'))
        );
        return $result ? $hash : false;
    }

    public function remove_subscription($user_id, $hash)
    {
        $row = $this->db->get_where('tbl_pwa_subscriptions', array('user_id' => $user_id, 'endpoint_hash' => $hash))->row_array();
        if ($row) $this->remove_by_id($row['id']);
    }

    public function remove_by_id($id)
    {
        $this->db->delete('tbl_pwa_queue', array('subscription_id' => $id));
        $this->db->delete('tbl_pwa_subscriptions', array('id' => $id));
    }

    public function enqueue($id, $target)
    {
        $active = $this->db->field_exists('aktif', 'users') ? ' AND u.aktif = 1' : '';
        return $this->db->query(
            'INSERT IGNORE INTO tbl_pwa_queue (pengumuman_id, subscription_id, available_at)
             SELECT ?, s.id, ? FROM tbl_pwa_subscriptions s JOIN users u ON u.id = s.user_id
             WHERE (? = \'semua\' OR u.level = ?)' . $active,
            array($id, date('Y-m-d H:i:s'), $target, $target)
        );
    }

    public function pending()
    {
        $active = $this->db->field_exists('aktif', 'users') ? 'u.aktif AS user_active' : '1 AS user_active';
        $this->db->select($active, false);
        return $this->db->select('q.*, s.endpoint, s.p256dh, s.auth, u.level, p.status, p.target_level')
            ->from('tbl_pwa_queue q')
            ->join('tbl_pwa_subscriptions s', 's.id = q.subscription_id')
            ->join('users u', 'u.id = s.user_id')
            ->join('tbl_pengumuman p', 'p.id = q.pengumuman_id')
            ->where('q.attempts <', 5)->where('q.available_at <=', date('Y-m-d H:i:s'))
            ->order_by('q.id')->limit(50)->get()->result_array();
    }

    public function complete($id)
    {
        $this->db->delete('tbl_pwa_queue', array('id' => $id));
    }

    public function retry($job)
    {
        $attempts = (int) $job['attempts'] + 1;
        $this->db->where('id', $job['id'])->update('tbl_pwa_queue', array(
            'attempts' => $attempts,
            'available_at' => date('Y-m-d H:i:s', time() + min(3600, 60 * pow(2, $attempts)))
        ));
    }
}
