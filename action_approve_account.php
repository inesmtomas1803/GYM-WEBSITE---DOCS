<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin');
require_once __DIR__ . '/database/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('/accounts.php');
}

if (!valid_form_token()) {
    $_SESSION['account_message'] = 'Please reload the page and try again.';
    redirect_to('/accounts.php');
}

$user_id = filter_var(post_field('user_id'), FILTER_VALIDATE_INT);
$role = post_field('role');

if (!$user_id || !in_array($role, ['member', 'trainer', 'admin'], true)) {
    $_SESSION['account_message'] = 'Invalid user or role.';
    redirect_to('/accounts.php');
}

try {
    if (approve_account($user_id, $role)) {
        $_SESSION['account_message'] = 'Account successfully approved!';
    } else {
        $_SESSION['account_message'] = 'This account is no longer awaiting approval.';
    }
} catch (RuntimeException $exception) {
    error_log($exception->getMessage());
    $_SESSION['account_message'] = 'Unable to approve the account.';
}

redirect_to('/accounts.php');