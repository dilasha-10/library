<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <!-- This is the critical line – must be correct from public/ folder -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h1>Library Management System</h1>
    <nav>
        <a href="index.php">Home (Books)</a> |
        <a href="search.php">Search Books</a>
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                | <a href="authors.php">Manage Authors</a> |
                <a href="categories.php">Manage Categories</a> |
                <a href="add.php">Add Book</a>
            <?php endif; ?>
            | <span style="color:#2f855a; font-weight:500;"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
            | <a href="logout.php" style="color:#e53e3e;">Logout</a>
        <?php else: ?>
            | <a href="login.php" style="color:#3182ce;">Login</a>
            | <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>
<main>