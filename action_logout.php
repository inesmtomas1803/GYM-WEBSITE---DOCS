<?php
require_once __DIR__ . '/includes/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

if (!valid_form_token()) {
    redirect_to('/index.php');
}

$_SESSION = [];
session_regenerate_id(true);

$_SESSION['success_message'] = 'Successfully logged out!';

redirect_to('/index.php');