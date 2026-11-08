<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Enable only after installing the SQL tables, keys, sender dependency and cron.
$keys_file = APPPATH . 'config/pwa_keys.php';
$keys = is_readable($keys_file) ? require $keys_file : array();
$config['enabled'] = getenv('PWA_PUSH_ENABLED') === '1';
$config['public_key'] = getenv('PWA_VAPID_PUBLIC_KEY') ?: ($keys['publicKey'] ?? '');
$config['private_key'] = getenv('PWA_VAPID_PRIVATE_KEY') ?: ($keys['privateKey'] ?? '');
$config['subject'] = getenv('PWA_VAPID_SUBJECT') ?: 'https://siaga.sman4-tsm.sch.id/';
