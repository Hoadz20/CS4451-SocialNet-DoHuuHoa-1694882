<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$owner = trim($_GET['owner'] ?? '');

if ($owner === '') {
    $stmt = $pdo->prepare(
        'SELECT username, fullname, description
         FROM account
         WHERE id = :id
         LIMIT 1'
    );
    $stmt->execute([':id' => $_SESSION['account_id']]);
} else {
    $stmt = $pdo->prepare(
        'SELECT username, fullname, description
         FROM account
         WHERE username = :username
         LIMIT 1'
    );
    $stmt->execute([':username' => $owner]);
}

$profile_owner = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet - Profile</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="page-shell">
    <main class="container">
        <section class="card header-card">
            <h1>Profile Page</h1>
            <p class="subtle">Profile owner is selected by the optional owner query string.</p>
        </section>

        <?php require __DIR__ . '/../includes/menubar.php'; ?>

        <section class="card">
            <?php if (!$profile_owner): ?>
                <h2>Profile not found</h2>
                <p class="subtle">The requested owner does not exist.</p>
            <?php else: ?>
                <h2>Owner: <?php echo h($profile_owner['fullname']); ?></h2>
                <div class="meta-row">
                    <strong>Username</strong>
                    <span>@<?php echo h($profile_owner['username']); ?></span>
                </div>
                <div class="meta-row">
                    <strong>Full name</strong>
                    <span><?php echo h($profile_owner['fullname']); ?></span>
                </div>

                <h3 style="margin-top: 24px;">Profile Page content</h3>
                <div class="profile-box"><?php echo h($profile_owner['description'] ?: 'This user has not written any profile content yet.'); ?></div>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
