<?php

if (session_status() === PHP_SESSION_NONE) {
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