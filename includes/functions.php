<?php
function getAuthors($pdo) {
    $stmt = $pdo->query("SELECT * FROM authors ORDER BY id ASC");   // ← added ORDER BY id
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC"); // ← added ORDER BY id
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBooks($pdo) {
    $stmt = $pdo->query("
        SELECT b.id, b.title, b.year, a.name AS author, c.name AS category
        FROM books b
        JOIN authors a ON b.author_id = a.id
        JOIN categories c ON b.category_id = c.id
        ORDER BY b.id ASC   -- ← sort by ID instead of title
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBook($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>