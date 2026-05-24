<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

// DEFENSE (ATT-1, ATT-6, ATT-7): CSP blocks inline script execution
header("Content-Security-Policy: default-src 'self'; script-src 'self'");

$message  = '';
$is_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // DEFENSE (ATT-1, ATT-2): Validate CSRF token before processing any state change
    csrf_verify();

    $description = trim($_POST['description'] ?? '');

    // DEFENSE (ATT-3): Parameterized UPDATE — input can never escape the data context
    $stmt = $pdo->prepare(
        'UPDATE account
         SET description = :description
         WHERE id = :id'
    );
    $stmt->execute([
        ':description' => $description,
        ':id'          => $_SESSION['account_id'],
    ]);

    $message = 'Profile Page content has been saved.';
}

$stmt = $pdo->prepare(
    'SELECT username, fullname, description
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet - Setting</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="page-shell">
    <main class="container">
        <section class="card header-card">
            <h1>Setting Page</h1>
            <p class="subtle">Edit the content displayed on your Profile Page.</p>
        </section>

        <?php require __DIR__ . '/../includes/menubar.php'; ?>

        <section class="card">
            <?php if ($message !== ''): ?>
                <p class="message <?php echo $is_error ? 'error' : ''; ?>"><?php echo h($message); ?></p>
            <?php endif; ?>

            <form method="POST" action="setting.php">
                <!-- DEFENSE (ATT-1, ATT-2): CSRF token hidden field — forged cross-site requests will fail -->
                <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">

                <label>
                    Profile Page content
                    <textarea name="description" placeholder="Write something about yourself..."><?php echo h($current_user['description']); ?></textarea>
                </label>

                <button type="submit">Save Setting</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>
