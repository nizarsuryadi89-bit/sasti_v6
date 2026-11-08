<?php
// Mock CI
class CI_Controller {
    protected $db;
    protected $input;
    public function __construct() {
        $this->db = new stdClass();
        $this->input = new stdClass();
    }
    protected function _response($data) {
        echo json_encode($data);
        exit;
    }
}
// Well it's hard to mock CI. I will just make a curl request!
