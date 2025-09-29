<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Content-Type: application/json');
    }

    public function hello() {
        echo json_encode([
            "status" => 200,
            "message" => "Hello from CodeIgniter API 🚀"
        ]);
    }
}
