<?php
require_once '../includes/init.php';
requireAdmin();  // only admin can edit books

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$book = getBook($pdo, $_GET['id']);
if (!$book) {
    echo "<p>Book not found.</p>";
    include '../includes/footer.php';
    exit;
}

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
        $stmt = $pdo->prepare("UPDATE books SET title=?, author_id=?, category_id=?, year=? WHERE id=?");
        $stmt->execute([$title, $author, $cat, $year, $book['id']]);
        header("Location: index.php");
        exit;
    }
}
?>

<h2>Edit Book</h2>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required><br><br>

    <label>Author:</label><br>
    <select name="author" required>
        <?php foreach ($authors as $a): ?>
            <option value="<?= $a['id'] ?>" <?= $a['id'] == $book['author_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($a['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Category:</label><br>
    <select name="category" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $book['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Year:</label><br>
    <input type="number" name="year" value="<?= $book['year'] ?>" min="1000" max="<?= date('Y') ?>" required><br><br>

    <button type="submit" class="btn primary">Update Book</button>
</form>

<?php include '../includes/footer.php'; ?>