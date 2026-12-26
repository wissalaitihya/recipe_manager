
<?php

// Configure secure PHP sessions before starting the session
if (session_status() === PHP_SESSION_NONE) {

    $isHttps = (
        isset($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

class Auth
{
    public static function exigerConnexion()
    {
        if (empty($_SESSION['user_id'])) {
            http_response_code(403);
            exit('Vous devez vous connecter.');
        }
    }

    public static function exigerAdmin()
    {
        self::exigerConnexion();

        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Accès réservé aux administrateurs.');
        }
    }
}
