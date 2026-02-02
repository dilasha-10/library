<?php
require_once '../config/db.php';

header('Content-Type: application/json');

if (isset($_GET['term'])) {
    $term = '%' . $_GET['term'] . '%';
    $stmt = $pdo->prepare("SELECT title FROM books WHERE title LIKE ? LIMIT 10");
    $stmt->execute([$term]);
    $titles = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode($titles);
}
?>