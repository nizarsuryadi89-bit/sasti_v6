<?php
define('ENVIRONMENT', 'development');
$system_path = 'system';
$application_folder = 'application';
$view_folder = '';
define('BASEPATH', str_replace('\\', '/', $system_path).'/');
define('APPPATH', $application_folder.'/');
require_once(BASEPATH.'core/CodeIgniter.php');
