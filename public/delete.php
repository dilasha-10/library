<?php
require_once '../includes/init.php';
requireAdmin();  // only admin can delete

if (!isset($_GET['id']) || !isset($_GET['type'])) {
    header("Location: index.php");
    exit;
}

$id   = (int)$_GET['id'];
$type = $_GET['type'];

if ($id <= 0 || !in_array($type, ['book', 'author', 'category'])) {
    header("Location: index.php");
    exit;
}

switch ($type) {
    case 'book':
        $table = 'books';
        $stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php");
        exit;

    case 'author':
        $table = 'authors';
        $fk_column = 'author_id';
        $redirect = 'authors.php';
        break;

    case 'category':
        $table = 'categories';
        $fk_column = 'category_id';
        $redirect = 'categories.php';
        break;

    default:
        header("Location: index.php");
        exit;
}

// Check if in use
$check = $pdo->prepare("SELECT COUNT(*) FROM books WHERE $fk_column = ?");
$check->execute([$id]);
$inUse = $check->fetchColumn() > 0;

if ($inUse) {
    $msg = urlencode(ucfirst($type) . " is used in one or more books. Cannot delete.");
    header("Location: $redirect?message=$msg");
    exit;
}

// Safe delete
$stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
$stmt->execute([$id]);

$msg = urlencode(ucfirst($type) . " deleted successfully.");
header("Location: $redirect?message=$msg");
exit;