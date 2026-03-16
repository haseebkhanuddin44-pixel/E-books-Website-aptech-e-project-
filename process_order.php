<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'], $_POST['payment_method'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['book_id'];
    $payment_method = $_POST['payment_method'];
    
    // Fetch book details
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
    
    if (!$book) {
        die("Book not found.");
    }
    
    $shipping_cost = 0;
    if ($book['type'] !== 'PDF') {
        // Simple shipping calculation logic
        $shipping_cost = $book['weight'] * 5.0; // Example rate
    }
    
    $total_amount = $book['price'] + $shipping_cost;
    
    if (!$user_id) {
        // Log the current session state for debugging
        error_log("Order Process Failed: user_id is empty in session. Session ID: " . session_id());
        die("User session invalid. Please log in again. Your session may have expired.");
    }
    
    // Double check if the user actually exists in the database
    $user_check = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $user_check->execute([$user_id]);
    if (!$user_check->fetch()) {
        error_log("Order Process Failed: user_id $user_id from session does not exist in users table.");
        // Clear the invalid session
        session_unset();
        session_destroy();
        die("Error: Your user account was not found. Please log in again.");
    }
    
    // Create order
    $order_type = 'Purchase';
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, book_id, order_type, status, payment_method, shipping_cost, total_amount, shipping_address) VALUES (?, ?, ?, 'Pending', ?, ?, ?, ?)");
    $shipping_address = $_POST['shipping_address'] ?? 'Digital Delivery';
    
    try {
        $stmt->execute([$user_id, $book_id, $order_type, $payment_method, $shipping_cost, $total_amount, $shipping_address]);
        $order_id = $pdo->lastInsertId();
        header('Location: dashboard.php?order=success&id=' . $order_id);
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            error_log("FK Error: user_id $user_id or book_id $book_id not found. Error: " . $e->getMessage());
            die("Error processing order: Related record not found. Please ensure you are logged in correctly and the book still exists.");
        }
        throw $e;
    }
}
?>
