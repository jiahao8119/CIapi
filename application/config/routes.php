<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// --- Custom API Routes ---
$route['api/hello'] = 'api/hello';   // GET /api/hello
$route['api/users'] = 'api/users';   // GET /api/users
