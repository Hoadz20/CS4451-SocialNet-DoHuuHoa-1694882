<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void
{
    if (!isset($_SESSION['account_id'])) {
        header('Location: signin.php');
        exit;
    }
}

function redirect_if_logged_in(): void
{
    if (isset($_SESSION['account_id'])) {
        header('Location: index.php');
        exit;
    }
}

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
