<?php

// VULNERABLE: No HttpOnly / SameSite flags on session cookie
// This allows JavaScript to read the session cookie (enables ATT-6 session hijacking)
// and allows session fixation via XSS (ATT-7)
ini_set('session.cookie_httponly', 0);
ini_set('session.cookie_samesite', '');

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

// VULNERABLE: No output escaping helper used consistently.
// h() exists but is intentionally NOT applied to description output in profile.php (see ATT-1, ATT-6, ATT-7)
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
