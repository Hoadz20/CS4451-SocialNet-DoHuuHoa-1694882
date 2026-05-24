<?php

// DEFENSE (ATT-6, ATT-7): HttpOnly prevents JS from reading session cookie (blocks cookie theft via XSS)
// DEFENSE (ATT-7): SameSite=Strict prevents cross-site requests from carrying the session cookie
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.cookie_secure', 0); // Set to 1 if HTTPS is enabled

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

// DEFENSE (ATT-1, ATT-6, ATT-7): Always escape output with ENT_QUOTES to prevent XSS
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// DEFENSE (ATT-1, ATT-2): CSRF token generation and validation
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('CSRF validation failed. Please go back and try again.');
    }
}
