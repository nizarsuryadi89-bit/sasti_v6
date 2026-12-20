<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class Dompdf_library {
    public function __construct() {
        require_once APPPATH . '../vendor/autoload.php';
    }

    public function load() {
        $options = new Options();
        $options->setIsHtml5ParserEnabled(true);

        $writable_dir = $this->_resolve_writable_dir();
        if ($writable_dir !== null) {
            $options->setTempDir($writable_dir);
            $options->setFontCache($writable_dir);
        } else {
            // Fallback agar Cpdf::processFont tidak memanggil tempnam() pada direktori read-only
            $options->setIsFontSubsettingEnabled(false);
        }

        return new Dompdf($options);
    }

    private function _resolve_writable_dir() {
        $cache_dompdf = rtrim(APPPATH, '/\\') . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'dompdf';
        if (!is_dir($cache_dompdf)) {
            @mkdir($cache_dompdf, 0777, true);
            @chmod($cache_dompdf, 0777);
        }

        $candidates = array(
            $cache_dompdf,
            rtrim(APPPATH, '/\\') . DIRECTORY_SEPARATOR . 'cache',
            '/tmp',
            sys_get_temp_dir(),
        );

        foreach ($candidates as $dir) {
            if (empty($dir) || !is_dir($dir) || !is_writable($dir)) {
                continue;
            }
            $probe = @tempnam($dir, 'dompdf_chk_');
            if ($probe !== false && $probe !== '') {
                @unlink($probe);
                $real = realpath($dir);
                return $real !== false ? $real : $dir;
            }
        }

        return null;
    }
}
