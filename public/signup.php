<?php
require_once '../includes/init.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = "Invalid request (CSRF check failed).";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        // Basic + regex validation
        if (empty($username) || empty($password)) {
            $error = "All fields are required.";
        } elseif (strlen($username) < 3 || strlen($username) > 50) {
            $error = "Username must be 3–50 characters.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            $error = "Username can only contain letters, numbers, and underscore.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters long.";
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
            $error = "Password must contain at least one uppercase letter, one lowercase letter, and one number.";
        } elseif ($password !== $password2) {
            $error = "Passwords do not match.";
        } else {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = "Username already taken.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
                $stmt->execute([$username, $hashed]);

                $success = "Account created! You can now <a href='login.php'>log in</a>.";
            }
        }
    }
}

// Fresh CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Library System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div style="max-width:420px; margin:60px auto; padding:2rem; background:white; border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,0.1);">
    <h2 style="text-align:center;">Create Account</h2>

    <?php if ($error): ?>
        <p style="color:#dc3545; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:#28a745; text-align:center;"><?= $success ?></p>
    <?php else: ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <label>Username:</label><br>
            <input type="text" name="username" required autofocus style="width:100%; padding:10px; margin:8px 0;"><br>

            <label>Password:</label><br>
            <input type="password" name="password" required style="width:100%; padding:10px; margin:8px 0;"><br>

            <label>Confirm Password:</label><br>
            <input type="password" name="password2" required style="width:100%; padding:10px; margin:8px 0;"><br><br>

            <button type="submit" class="btn primary" style="width:100%; padding:12px;">Sign Up</button>
        </form>

        <p style="text-align:center; margin-top:1.5rem;">
            Already have an account? <a href="login.php">Login</a>
        </p>
    <?php endif; ?>
</div>

</body>
</html>