<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/database/users.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('/register.php');
}

if (!valid_form_token()) {
    $_SESSION['register_form'] = ['error' => 'Please reload the page and try again.'];
    redirect_to('/register.php');
}

$error = '';

$name = trim(post_field('name'));
$phone = trim(post_field('phone'));
$email = trim(post_field('email'));
$date_birth = post_field('date_birth');
$password = post_field('password');

$password_length = strlen($password);

$birth = DateTime::createFromFormat('!Y-m-d', $date_birth);

if ($name === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !$birth || $birth->format('Y-m-d') !== $date_birth
    || $date_birth > date('Y-m-d')) {
    $error = 'Enter a name, phone number, valid email and birth date.';
} elseif (strpos($password, "\0") !== false) {
    $error = 'Use a password with valid characters.';
} elseif ($password_length < 8) {
    $error = 'Use a password of at least 8 bytes.';
} elseif ($password_length > 72) {
    $error = 'That password is too long. Try a shorter one.';
} else {
    try {
        $db = open_gym_database();
        //adicionar select para ver se o email já existe

        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        create_user($name, $phone, $email, $password_hash, $date_birth);
        $_SESSION['success_message'] =
            'Registration successful! Your account is awaiting administrator approval.';
        redirect_to('/index.php');
    } catch (RuntimeException $exception) {
        if ($exception instanceof PDOException
            && strpos($exception->getMessage(), 'UNIQUE constraint failed: User.email') !== false) {
            $error = 'That email already has an account.';
        } else {
            error_log($exception->getMessage());
            $error = 'Registration is temporarily unavailable.';
        }
    } 
}

$_SESSION['register_form'] = [
    'error' => $error,
    'fields' => ['name' => $name, 'phone' => $phone, 'email' => $email, 'date_birth' => $date_birth],
];
redirect_to('/register.php');