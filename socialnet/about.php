<?php

require_once __DIR__ . '/../includes/auth.php';

require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet - About</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="page-shell">
    <main class="container">
        <section class="card header-card">
            <h1>About Page</h1>
            <p class="subtle">Static student information.</p>
        </section>

        <?php require __DIR__ . '/../includes/menubar.php'; ?>

        <section class="card">
            <h2>Developer Information</h2>
            <div class="meta-row">
                <strong>Student name</strong>
                <span>Huu Hoa Do</span>
            </div>
            <div class="meta-row">
                <strong>Student number</strong>
                <span>YOUR_STUDENT_NUMBER</span>
            </div>
        </section>
    </main>
</div>
</body>
</html>
