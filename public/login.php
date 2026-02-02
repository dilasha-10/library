<?php
require_once '../includes/init.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token'] ?? '') {
        $error = "Invalid request (CSRF protection). Please try again.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = "Please fill both fields.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['role']      = $user['role'];

                // Regenerate session ID after successful login (good practice)
                session_regenerate_id(true);

                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        }
    }
}

// Generate new CSRF token for the form
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div style="max-width:420px; margin:80px auto; padding:2rem; background:white; border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,0.1);">
    <h2 style="text-align:center;">Login</h2>

    <?php if ($error): ?>
        <p style="color:#dc3545; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <label>Username:</label><br>
        <input type="text" name="username" required autofocus style="width:100%; padding:10px; margin:8px 0;"><br>

        <label>Password:</label><br>
        <input type="password" name="password" required style="width:100%; padding:10px; margin:8px 0;"><br><br>

        <button type="submit" class="btn primary" style="width:100%; padding:12px;">Login</button>
    </form>

    <p style="text-align:center; margin-top:1.5rem;">
        Don't have an account? <a href="signup.php">Sign up</a>
    </p>
</div>

</body>
</html>