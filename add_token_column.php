<?php
require_once __DIR__ . '/index.php'; // CI entry point
// This is a hacky way to run a migrate from CLI if I can't access mysql easily
$CI =& get_instance();
$CI->load->database();
$sql = "ALTER TABLE tbl_kuis ADD COLUMN token VARCHAR(10) NULL DEFAULT NULL AFTER durasi_menit";
if ($CI->db->query($sql)) {
    echo "Column 'token' added successfully.";
} else {
    echo "Failed to add column 'token' (it might already exist).";
}
