<?php
$payload = base64_encode(json_encode(['id' => '12345', 'username' => 'siswa01', 'level' => 'siswa']));
$url = 'http://localhost/sasti_v5/api/mobile/submit_kuis_mobile';
$data = ['kuis_id' => '1', 'jawaban' => '{"1":"A"}'];
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Authorization: Bearer ' . $payload]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$res = curl_exec($ch);
echo "Response: " . $res . "\n";
