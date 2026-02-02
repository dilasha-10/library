<?php
// Start session and load dependencies
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';     // <--- this must exist

include '../includes/header.php';

// Get all books (everyone can see the list)
$books = getBooks($pdo);
?>

<div style="max-width: 1100px; margin: 0 auto; padding: 0 15px;">

    <h2 style="text-align: center; margin: 1.5rem 0 1rem;">All Books</h2>

    <?php if (isAdmin()): ?>
    <!-- Only admin sees the "Add New Book" button -->
    <div style="text-align: right; margin-bottom: 1.5rem;">
        <a href="add.php" style="
            display: inline-block;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            box-shadow: 0 2px 6px rgba(40,167,69,0.25);
        ">+ Add New Book</a>
    </div>
    <?php endif; ?>

    <?php if (empty($books)): ?>
        <p style="text-align: center; color: #6c757d; font-style: italic; padding: 2rem 0;">
            No books found in the library.
        </p>
    <?php else: ?>
        <table style="
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        ">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 14px 12px; text-align: center; font-weight: 600; color: #343a40; border-bottom: 2px solid #dee2e6;">ID</th>
                    <th style="padding: 14px 12px; text-align: left;   font-weight: 600; color: #343a40; border-bottom: 2px solid #dee2e6;">Title</th>
                    <th style="padding: 14px 12px; text-align: left;   font-weight: 600; color: #343a40; border-bottom: 2px solid #dee2e6;">Author</th>
                    <th style="padding: 14px 12px; text-align: left;   font-weight: 600; color: #343a40; border-bottom: 2px solid #dee2e6;">Category</th>
                    <th style="padding: 14px 12px; text-align: center; font-weight: 600; color: #343a40; border-bottom: 2px solid #dee2e6;">Year</th>
                    <?php if (isAdmin()): ?>
                    <th style="padding: 14px 12px; text-align: center; font-weight: 600; color: #343a40; border-bottom: 2px solid #dee2e6;">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr style="transition: background 0.15s;">
                        <td style="padding: 14px 12px; text-align: center; border-bottom: 1px solid #eee;"><?php echo $book['id']; ?></td>
                        <td style="padding: 14px 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($book['title']); ?></td>
                        <td style="padding: 14px 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($book['author']); ?></td>
                        <td style="padding: 14px 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($book['category']); ?></td>
                        <td style="padding: 14px 12px; text-align: center; border-bottom: 1px solid #eee;"><?php echo $book['year']; ?></td>

                        <?php if (isAdmin()): ?>
                        <td style="padding: 14px 12px; text-align: center; border-bottom: 1px solid #eee; white-space: nowrap;">
                            <a href="edit.php?id=<?php echo $book['id']; ?>" style="
                                color: #007bff;
                                text-decoration: none;
                                margin-right: 16px;
                                font-weight: 500;
                            ">Edit</a>
                            <a href="delete.php?id=<?php echo $book['id']; ?>&type=book"
                               onclick="return confirm('Delete \"<?php echo htmlspecialchars(addslashes($book['title'])); ?>\"?');"
                               style="color: #dc3545; text-decoration: none; font-weight: 500;">
                                Delete
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>