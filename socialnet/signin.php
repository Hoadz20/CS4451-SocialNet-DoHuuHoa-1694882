<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirect_if_logged_in();

$message = '';
$is_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Username and password are required.';
        $is_error = true;
    } else {
        // VULNERABLE (ATT-5): Raw string concatenation — allows UNION-based SQLi
        // Attacker payload: ' AND 1=0 UNION SELECT 'u','u','Full','<hash>'-- 
        $sql = "SELECT id, username, fullname, password
                FROM account
                WHERE username = '" . $username . "'
                LIMIT 1";
        $result = $pdo->query($sql);
        $account = $result ? $result->fetch() : null;

        if ($account && password_verify($password, $account['password'])) {
            // VULNERABLE (ATT-7): No session_regenerate_id() — enables session fixation
            $_SESSION['account_id'] = $account['id'];
            $_SESSION['username']   = $account['username'];
            $_SESSION['fullname']   = $account['fullname'];

            header('Location: index.php');
            exit;
        }

        $message = 'Invalid username or password.';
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
