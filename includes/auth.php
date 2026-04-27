<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/helpers.php';

function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

function require_login($baseUrl)
{
    if (!is_logged_in()) {
        redirect($baseUrl . '/pages/login.php');
    }
}
