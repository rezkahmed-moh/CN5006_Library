<?php

// εκκινηση ασφαλους session
function start_app_session(): void {

    if (session_status() == PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('LIBRARYSESSID');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}


// ελεγχους αν ο χρηστης εχει συνδεθει
function require_login(): void {

start_app_session();
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

}

// ελεγχος ρολου χρηστη (αλλιως 403)
function require_role(int $role_id): void {

    require_login();

    if ($_SESSION['role_id'] != $role_id) {

 http_response_code(403);

 echo 'Forbidden Action';

 exit;
    }

}