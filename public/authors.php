<?php
require_once '../includes/init.php';
requireAdmin();

include '../includes/header.php';

$authors = getAuthors($pdo);

$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editAuthor = null;
if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM authors WHERE id = ?");
    $stmt->execute([$editId]);
    $editAuthor = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $message = "Author name is required.";
    } else {
        $checkStmt = $pdo->prepare("SELECT id FROM authors WHERE name = ? AND id != ?");
        $checkStmt->execute([$name, $editId]);
        if ($checkStmt->fetch()) {
            $message = "This author name already exists.";
        } else {
            if ($editId > 0) {
                $stmt = $pdo->prepare("UPDATE authors SET name = ? WHERE id = ?");
                $stmt->execute([$name, $editId]);
                header("Location: authors.php?message=Author updated successfully");
                exit;
            } else {
                $stmt = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
                $stmt->execute([$name]);
                header("Location: authors.php?message=Author added successfully");
                exit;
            }
        }
    }
}
?>

<h2>Manage Authors</h2>

<?php if ($message): ?>
    <div class="alert success"><?= $message ?></div>
<?php endif; ?>

<h3><?= $editAuthor ? 'Edit Author' : 'Add New Author' ?></h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $editId ?>">
    <label>Author Name:</label><br>
    <input type="text" name="name" value="<?= $editAuthor ? htmlspecialchars($editAuthor['name']) : '' ?>" required style="width: 400px; padding: 8px;">
    <br><br>
    <button type="submit" class="btn primary"><?= $editAuthor ? 'Update' : 'Add' ?></button>
    <?php if ($editAuthor): ?>
        <a href="authors.php" class="btn secondary">Cancel</a>
    <?php endif; ?>
</form>

<br>

<?php if (empty($authors)): ?>
    <p class="info">No authors found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($authors as $author): ?>
                <tr>
                    <td><?= $author['id'] ?></td>
                    <td><?= htmlspecialchars($author['name']) ?></td>
                    <td>
                        <a href="?edit=<?= $author['id'] ?>" class="btn edit">Edit</a>
                        <?php
                        $check = $pdo->prepare("SELECT COUNT(*) FROM books WHERE author_id = ?");
                        $check->execute([$author['id']]);
                        $inUse = $check->fetchColumn() > 0;
                        ?>
                        <?php if ($inUse): ?>
                            <span class="text-muted">Cannot delete</span>
                        <?php else: ?>
                            <a href="delete.php?id=<?= $author['id'] ?>&type=author"
                               onclick="return confirm('Delete author <?= htmlspecialchars(addslashes($author['name'])) ?>?');"
                               class="btn delete">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>