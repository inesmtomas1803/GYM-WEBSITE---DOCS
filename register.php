<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/init.php';

// recover previous page: register.php stores error, email and other fields from last try
$form = $_SESSION['register_form'] ?? [];
unset($_SESSION['register_form']);

$error = $form['error'] ?? '';
$fields = $form['fields'] ?? [];
$token = auth_form_token();
$name = $fields['name'] ?? '';
$phone = $fields['phone'] ?? '';
$email = $fields['email'] ?? '';
$date_birth = $fields['date_birth'] ?? '';

require __DIR__ . '/../templates/header_tpl.php';
require __DIR__ . '/templates/register_tpl.php';
require __DIR__ . '/../templates/footer_tpl.php'; 
?>
