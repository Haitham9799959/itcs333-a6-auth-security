<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $message = 'Invalid or missing CSRF token.';

    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            http_response_code(400);
            $message = 'Username and password are required.';

        } elseif (strlen($username) > 50) {
            http_response_code(400);
            $message = 'Username must be 50 characters or fewer.';

        } elseif (user_create($username, $password)) {
            header('Location: login.php', true, 302);
            exit;

        } else {
            http_response_code(400);
            $message = 'Registration failed. The username may already be taken.';
        }
    }
}

$token = csrf_token();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>

    <h1>Register</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

        <label>
            Username
            <input name="username" required>
        </label>
        <br>

        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <br>

        <button type="submit">Register</button>

    </form>

</body>
</html>
