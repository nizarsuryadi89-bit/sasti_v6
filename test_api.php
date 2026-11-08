<?php
define('BASEPATH', true);
require 'application/config/database.php';
$conn = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);
$res = $conn->query("SELECT * FROM tbl_jadwal LIMIT 1");
if ($row = $res->fetch_assoc()) {
    print_r(array_keys($row));
}
