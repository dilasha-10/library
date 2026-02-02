<?php
require_once '../includes/init.php';
requireAdmin();   // only admin can access this page

include '../includes/header.php';

$authors    = getAuthors($pdo);
$categories = getCategories($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $author = (int)($_POST['author'] ?? 0);
    $cat    = (int)($_POST['category'] ?? 0);
    $year   = (int)($_POST['year'] ?? 0);

    if (empty($title) || $author <= 0 || $cat <= 0 || $year < 1000 || $year > date('Y')) {
        $error = "Please fill all fields correctly.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO books (title, author_id, category_id, year) VALUES (?,?,?,?)");
        $stmt->execute([$title, $author, $cat, $year]);
        header("Location: index.php");
        exit;
    }
}
?>

<h2>Add New Book</h2>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Author:</label><br>
    <select name="author" required>
        <?php foreach ($authors as $a): ?>
            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Category:</label><br>
    <select name="category" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Year:</label><br>
    <input type="number" name="year" min="1000" max="<?= date('Y') ?>" required><br><br>

    <button type="submit" class="btn primary">Add Book</button>
</form>

<?php include '../includes/footer.php'; ?>