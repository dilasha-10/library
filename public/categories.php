<?php
require_once '../includes/init.php';
requireAdmin();  // only admin can manage categories

include '../includes/header.php';

$categories = getCategories($pdo);

$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editCategory = null;
if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$editId]);
    $editCategory = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $message = "Category name is required.";
    } else {
        $checkStmt = $pdo->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
        $checkStmt->execute([$name, $editId]);
        if ($checkStmt->fetch()) {
            $message = "This category name already exists.";
        } else {
            if ($editId > 0) {
                $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
                $stmt->execute([$name, $editId]);
                header("Location: categories.php?message=Category updated successfully");
                exit;
            } else {
                $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
                $stmt->execute([$name]);
                header("Location: categories.php?message=Category added successfully");
                exit;
            }
        }
    }
}
?>

<h2>Manage Categories</h2>

<?php if ($message): ?>
    <div class="alert success"><?= $message ?></div>
<?php endif; ?>

<h3><?= $editCategory ? 'Edit Category' : 'Add New Category' ?></h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $editId ?>">
    <label>Category Name:</label><br>
    <input type="text" name="name" value="<?= $editCategory ? htmlspecialchars($editCategory['name']) : '' ?>" required style="width: 400px; padding: 8px;">
    <br><br>
    <button type="submit" class="btn primary"><?= $editCategory ? 'Update' : 'Add' ?></button>
    <?php if ($editCategory): ?>
        <a href="categories.php" class="btn secondary">Cancel</a>
    <?php endif; ?>
</form>

<br>

<?php if (empty($categories)): ?>
    <p class="info">No categories found.</p>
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
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td>
                        <a href="?edit=<?= $cat['id'] ?>" class="btn edit">Edit</a>
                        <?php
                        $check = $pdo->prepare("SELECT COUNT(*) FROM books WHERE category_id = ?");
                        $check->execute([$cat['id']]);
                        $inUse = $check->fetchColumn() > 0;
                        ?>
                        <?php if ($inUse): ?>
                            <span class="text-muted">Cannot delete</span>
                        <?php else: ?>
                            <a href="delete.php?id=<?= $cat['id'] ?>&type=category"
                               onclick="return confirm('Delete category <?= htmlspecialchars(addslashes($cat['name'])) ?>?');"
                               class="btn delete">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>