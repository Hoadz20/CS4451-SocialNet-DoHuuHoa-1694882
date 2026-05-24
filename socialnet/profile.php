<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$owner = $_GET['owner'] ?? '';

if ($owner === '') {
    $stmt = $pdo->prepare(
        'SELECT username, fullname, description
         FROM account
         WHERE id = :id
         LIMIT 1'
    );
    $stmt->execute([':id' => $_SESSION['account_id']]);
} else {
    // VULNERABLE (ATT-4): Raw string concatenation on ?owner param — allows UNION SQLi
    // Attacker payload: ?owner=' UNION SELECT username,fullname,password FROM account--
    $sql = "SELECT username, fullname, description
            FROM account
            WHERE username = '" . $owner . "'
            LIMIT 1";
    $result = $pdo->query($sql);
    $profile_owner = $result ? $result->fetch() : null;
    goto render;
}

$profile_owner = $stmt->fetch();

render:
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
                <!-- VULNERABLE (ATT-1, ATT-6, ATT-7): Raw echo without escaping -->
                <!-- Allows stored XSS: attacker stores <script>...</script> in description -->
                <div class="profile-box"><?php echo $profile_owner['description'] ?: 'This user has not written any profile content yet.'; ?></div>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
