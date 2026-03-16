<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['book_id'], $_POST['action'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['book_id'];
    $action = $_POST['action'];

    if ($action === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, book_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $book_id]);
        } catch (PDOException $e) {
            // Already in wishlist
        }
    } elseif ($action === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$user_id, $book_id]);
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header('Location: ' . $redirect);
exit;
