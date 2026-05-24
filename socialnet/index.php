<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

header("Content-Security-Policy: default-src 'self'; script-src 'self'");

$stmt = $pdo->prepare(
    'SELECT id, username, fullname
     FROM account
     WHERE id = :id
     LIMIT 1'
);
$stmt->execute([':id' => $_SESSION['account_id']]);
$current_user = $stmt->fetch();

if (!$current_user) {
    $_SESSION = [];
    session_destroy();
    header('Location: signin.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT username, fullname
     FROM account
     WHERE id <> :id
     ORDER BY fullname ASC, username ASC'
);
$stmt->execute([':id' => $_SESSION['account_id']]);
$other_users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet - Home</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="page-shell">
    <main class="container">
        <section class="card header-card">
            <h1>Home Page</h1>
            <p class="subtle">Welcome back, <?php echo h($current_user['fullname']); ?>.</p>
        </section>

        <?php require __DIR__ . '/../includes/menubar.php'; ?>

        <section class="grid">
            <div class="card">
                <h2>Your Information</h2>
                <div class="meta-row">
                    <strong>Username</strong>
                    <span><?php echo h($current_user['username']); ?></span>
                </div>
                <div class="meta-row">
                    <strong>Full name</strong>
                    <span><?php echo h($current_user['fullname']); ?></span>
                </div>
            </div>

            <div class="card">
                <h2>Other Users</h2>
                <?php if (count($other_users) === 0): ?>
                    <p class="subtle">No other users exist yet.</p>
                <?php else: ?>
                    <ul class="user-list">
                        <?php foreach ($other_users as $user): ?>
                            <li>
                                <span>
                                    <strong><?php echo h($user['fullname']); ?></strong><br>
                                    <span class="subtle">@<?php echo h($user['username']); ?></span>
                                </span>
                                <a class="small-link" href="profile.php?owner=<?php echo urlencode($user['username']); ?>">View Profile</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>
    </main>
</div>
</body>
</html>
