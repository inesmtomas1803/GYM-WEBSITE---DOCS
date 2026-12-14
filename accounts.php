<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin');
require_once __DIR__ . '/database/users.php';

$accounts = find_pending_accounts();

require __DIR__ . '/templates/header_tpl.php';
require __DIR__ . '/templates/accounts_tpl.php';
require __DIR__ . '/templates/footer_tpl.php'; 
?>