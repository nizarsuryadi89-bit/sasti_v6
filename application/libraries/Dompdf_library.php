<?php
use Dompdf\Dompdf;

class Dompdf_library {
    public function __construct() {
        require_once APPPATH . '../vendor/autoload.php'; // Composer autoload
    }

    public function load() {
        return new Dompdf();
    }
}
