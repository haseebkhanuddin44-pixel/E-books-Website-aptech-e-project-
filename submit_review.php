<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Login required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'], $_POST['rating'], $_POST['comment'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['book_id'];
    $rating = (int)$_POST['rating'];
    $comment = filter_input(INPUT_POST, 'comment', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($rating < 1 || $rating > 5) {
        die("Invalid rating");
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, book_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $book_id, $rating, $comment]);
        
        header('Location: book_details.php?id=' . $book_id . '&msg=review_success');
        exit;
    } catch (PDOException $e) {
        error_log("Review Submission Failed: " . $e->getMessage());
        die("Error submitting review. You may have already reviewed this book.");
    }
}
?>
