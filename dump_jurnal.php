<?php
define('ENVIRONMENT', 'development');
$_SERVER['REQUEST_METHOD'] = 'GET';
$ch = curl_init('http://localhost/sasti_v5/piket/jurnal');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// Need to handle session? The page probably redirects to login!
// Let's just run it through CI index.php by mocking it? No, just use curl but wait... it redirects to login.
