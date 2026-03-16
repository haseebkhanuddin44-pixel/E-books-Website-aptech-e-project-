<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $book_id = (int)$_POST['book_id'];

    try {
        // Start transaction to handle related records
        $pdo->beginTransaction();

        // 1. Delete reviews
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE book_id = ?");
        $stmt->execute([$book_id]);

        // 2. Delete wishlist items
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE book_id = ?");
        $stmt->execute([$book_id]);

        // 3. Delete orders (or potentially mark as orphaned if history must be kept)
        // For this portal, we'll allow deletion as it's a management action
        $stmt = $pdo->prepare("DELETE FROM orders WHERE book_id = ?");
        $stmt->execute([$book_id]);

        // 4. Finally delete the book
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$book_id]);

        $pdo->commit();
        header('Location: manage_books.php?msg=deleted');
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Book Deletion Failed: " . $e->getMessage());
        die("Error deleting book. It may be referenced in critical records.");
    }
}

header('Location: manage_books.php');
exit;
