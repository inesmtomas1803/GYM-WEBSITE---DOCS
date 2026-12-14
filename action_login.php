<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/database/users.php';



if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('\login.php');
}


if (!valid_form_token()) {
    $_SESSION['login_form'] = ['error' => 'Please reload the page and try again.'];
    redirect_to('\login.php');
}


$error = 'Incorrect email or password';
$email = trim(post_field('email')); 
$password = post_field('password');

if (
    $email !== '' && $password !== '' && strlen($password) <= 72 && strpos($password, "\0") === false
) {
    try {
        $user = find_user_for_login($email);

        if ($user && password_verify($password, $user['password'])) {
            if ((int) $user['active'] !== 1) {
                
                $error = 'Your account is not active yet. New accounts must be approved by an administrator.';
            } else {
                // Sucesso:
                session_regenerate_id(true); // novo código de sessão
                unset($_SESSION['auth_form_token']); // token antigo unseted
                $_SESSION['user_id'] = (int) $user['id']; // definie quem está no loged in
                $_SESSION['success_message'] = 'Successfully logged in!';
                redirect_to('/index.php'); // entra na página geral (mas que tem algumas diferenças)
            }
        }
    } catch (RuntimeException $exception) {
        // Problema técnico (BD em falta, bloqueada, etc.). O detalhe vai para o
        // log do servidor; o utilizador só vê uma mensagem genérica.
        error_log($exception->getMessage());
        $error = 'Login is temporarily unavailable.';
    }
}
// O login falhou. Guarda o erro e o email na sessão
$_SESSION['login_form'] = [
    'error' => $error,
    'fields' => ['email' => $email],
];
redirect_to('/login.php');