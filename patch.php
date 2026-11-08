<?php
define('ENVIRONMENT', 'development');
$system_path = 'system';
$application_folder = 'application';
$view_folder = '';

define('BASEPATH', str_replace('\\', '/', $system_path));
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', $application_folder . DIRECTORY_SEPARATOR);
define('VIEWPATH', $view_folder . DIRECTORY_SEPARATOR);

require_once BASEPATH . 'core/CodeIgniter.php';
