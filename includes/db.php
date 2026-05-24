<?php

$host    = 'localhost';
$dbname  = 'socialnet';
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
            // DEFENSE (ATT-4, ATT-5): Native prepared statements — prevents ALL SQLi
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // DEFENSE: Never expose raw DB error to the browser
    error_log('DB connection error: ' . $e->getMessage());
    die('Database connection failed. Please contact the administrator.');
}
