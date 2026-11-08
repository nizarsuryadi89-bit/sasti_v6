<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'xmlhttprequest';
$_POST['nim'] = '202110001';
$_POST['keterangan'] = 'sakit';

// Bootstrap CodeIgniter to test the controller
// This is too complex. Better to just test the Model function or just run a direct insert via CI.
