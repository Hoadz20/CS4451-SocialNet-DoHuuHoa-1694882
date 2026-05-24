<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_if_logged_in();

// DEFENSE (ATT-1, ATT-6, ATT-7): Content Security Policy — blocks inline scripts entirely
header("Content-Security-Policy: default-src 'self'; script-src 'self'");

$message  = '';
$is_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message  = 'Username and password are required.';
        $is_error = true;
    } else {
        // DEFENSE (ATT-5): Parameterized query — input is always treated as data, never SQL
        $stmt = $pdo->prepare(
            'SELECT id, username, fullname, password
             FROM account
             WHERE username = :username
             LIMIT 1'
        );
        $stmt->execute([':username' => $username]);
        $account = $stmt->fetch();

        if ($account && password_verify($password, $account['password'])) {
            // DEFENSE (ATT-7): Regenerate session ID on login — prevents session fixation
            session_regenerate_id(true);
            $_SESSION['account_id'] = $account['id'];
            $_SESSION['username']   = $account['username'];
            $_SESSION['fullname']   = $account['fullname'];

            header('Location: index.php');
            exit;
        }

        $message  = 'Invalid username or password.';
        $is_error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialNet - Sign In</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="page-shell">
    <main class="auth-container">
        <section class="card header-card">
            <h1>SocialNet</h1>
            <p class="subtle">Sign in with an account created by the Admin Page.</p>
        </section>

        <section class="card">
            <h2>SignIn Page</h2>

            <?php if ($message !== ''): ?>
                <p class="message <?php echo $is_error ? 'error' : ''; ?>"><?php echo h($message); ?></p>
            <?php endif; ?>

            <form method="POST" action="signin.php">
                <label>
                    Username
                    <input type="text" name="username" required autofocus>
                </label>

                <label>
                    Password
                    <input type="password" name="password" required>
                </label>

                <button type="submit">Sign In</button>
            </form>

            <p class="subtle" style="margin-top: 18px;">
                Need a user? Create one at <a class="small-link" href="../admin/newuser.php">/admin/newuser.php</a>.
            </p>
        </section>
    </main>
</div>
</body>
</html>
