<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// DEFENSE (ATT-2): Require a valid authenticated session to access the Admin Page
// Any unauthenticated visitor will be redirected to the Sign-In page
require_login();

// DEFENSE (ATT-1, ATT-6, ATT-7): CSP header
header("Content-Security-Policy: default-src 'self'; script-src 'self'");

$message  = '';
$is_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // DEFENSE (ATT-2): Validate CSRF token on every POST to the admin page
    csrf_verify();

    $username    = trim($_POST['username'] ?? '');
    $fullname    = trim($_POST['fullname'] ?? '');
    $password    = $_POST['password'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if ($username === '' || $fullname === '' || $password === '') {
        $message  = 'Username, fullname, and password are required.';
        $is_error = true;
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $message  = 'Username must be 3-50 characters and only use letters, numbers, or underscore.';
        $is_error = true;
    } elseif (strlen($password) < 6) {
        $message  = 'Password must be at least 6 characters.';
        $is_error = true;
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO account (username, fullname, password, description)
                 VALUES (:username, :fullname, :password, :description)'
            );
            $stmt->execute([
                ':username'    => $username,
                ':fullname'    => $fullname,
                ':password'    => $password_hash,
                ':description' => $description,
            ]);

            $message = 'New user has been created successfully.';
        } catch (PDOException $e) {
            $message  = 'Cannot create user. The username may already exist.';
            $is_error = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - New User</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="page-shell">
    <main class="auth-container">
        <section class="card header-card">
            <h1>Admin Page</h1>
            <p class="subtle">Create a new SocialNet account.</p>
        </section>

        <section class="card">
            <?php if ($message !== ''): ?>
                <p class="message <?php echo $is_error ? 'error' : ''; ?>"><?php echo h($message); ?></p>
            <?php endif; ?>

            <form method="POST" action="newuser.php">
                <!-- DEFENSE (ATT-2): CSRF token — cross-site form submissions will be rejected -->
                <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">

                <label>
                    Username
                    <input type="text" name="username" required maxlength="50" placeholder="example_user">
                </label>

                <label>
                    Full name
                    <input type="text" name="fullname" required maxlength="100" placeholder="Example User">
                </label>

                <label>
                    Password
                    <input type="password" name="password" required minlength="6" placeholder="At least 6 characters">
                </label>

                <label>
                    Initial profile description
                    <textarea name="description" placeholder="Optional profile content"></textarea>
                </label>

                <button type="submit">Create User</button>
            </form>

            <p class="subtle" style="margin-top: 18px;">
                After creating a user, sign in at <a class="small-link" href="../socialnet/signin.php">/socialnet/signin.php</a>.
            </p>
        </section>
    </main>
</div>
</body>
</html>
