<?php
define('BASEPATH', true);
require 'application/config/database.php';
$conn = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);
$res = $conn->query("SELECT rombel_nama, no_urut FROM tbl_rombel ORDER BY no_urut ASC");
while ($row = $res->fetch_assoc()) {
    echo $row['rombel_nama'] . " (" . $row['no_urut'] . ")\n";
}
