<?php
require_once '../includes/init.php';
include '../includes/header.php';

$results = [];
$keyword = trim($_POST['keyword'] ?? '');
$cat     = $_POST['category'] ?? '';
$year    = trim($_POST['year'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "SELECT b.title, a.name author, c.name category, b.year
              FROM books b JOIN authors a ON b.author_id = a.id
                           JOIN categories c ON b.category_id = c.id
              WHERE 1=1";
    $params = [];

    if ($keyword !== '') {
        $query .= " AND b.title LIKE ?";
        $params[] = "%$keyword%";
    }
    if ($cat !== '') {
        $query .= " AND b.category_id = ?";
        $params[] = $cat;
    }
    if ($year !== '' && is_numeric($year)) {
        $query .= " AND b.year = ?";
        $params[] = $year;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$categories = getCategories($pdo);
?>

<h2>Search Books</h2>

<form method="post">
    <label>Keyword (title):</label><br>
    <input type="text" id="keyword" name="keyword" value="<?= htmlspecialchars($keyword) ?>" autocomplete="off"><br>
    <div id="suggestions"></div><br>

    <label>Genre/Category:</label><br>
    <select name="category">
        <option value="">Any</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $cat ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Year:</label><br>
    <input type="number" name="year" value="<?= htmlspecialchars($year) ?>" min="1000" max="<?= date('Y') ?>"><br><br>

    <button type="submit" class="btn primary">Search</button>
</form>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <h3>Results</h3>
    <?php if (empty($results)): ?>
        <p class="info">No books found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Title</th><th>Author</th><th>Category</th><th>Year</th></tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['title']) ?></td>
                        <td><?= htmlspecialchars($r['author']) ?></td>
                        <td><?= htmlspecialchars($r['category']) ?></td>
                        <td><?= $r['year'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<script>
// your autocomplete script remains unchanged
document.getElementById('keyword').addEventListener('input', function() {
    let val = this.value.trim();
    let box = document.getElementById('suggestions');
    box.innerHTML = '';
    if (val.length < 2) return;
    fetch('autocomplete.php?term=' + encodeURIComponent(val))
        .then(res => res.json())
        .then(data => {
            data.forEach(item => {
                let div = document.createElement('div');
                div.textContent = item;
                div.onclick = () => {
                    document.getElementById('keyword').value = item;
                    box.innerHTML = '';
                };
                box.appendChild(div);
            });
        });
});
</script>

<?php include '../includes/footer.php'; ?>