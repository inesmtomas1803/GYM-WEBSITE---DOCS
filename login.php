<?php
require_once __DIR__ . '/includes/auth.php';

// recover previous page: login.php stores error and email from last try
$form = $_SESSION['login_form'] ?? [];
unset($_SESSION['login_form']);

$error = $form['error'] ?? '';
$fields = $form['fields'] ?? [];
$email = $fields['email'] ?? '';
$token = auth_form_token();

require __DIR__ . '/templates/header_tpl.php';
require __DIR__ . '/templates/login_tpl.php';
require __DIR__ . '/templates/footer_tpl.php';