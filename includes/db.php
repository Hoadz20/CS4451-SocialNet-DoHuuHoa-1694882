<?php

$host = 'localhost';
$dbname = 'socialnet';
$db_user = 'hoa_user';
$db_pass = '123456';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // VULNERABLE: Emulated prepares ON — allows certain SQLi bypasses
            PDO::ATTR_EMULATE_PREPARES   => true,
        ]
    );
} catch (PDOException $e) {
    // VULNERABLE: Exposes raw error message — leaks DB info to attacker
    die('Database connection failed: ' . $e->getMessage());
}
