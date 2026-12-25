<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigerConnexion()
{
    if (empty($_SESSION['user_id'])) {
        http_response_code(403);
        exit('Vous devez vous connecter.');
    }
}

function exigerAdmin()
{
    exigerConnexion();

    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
}