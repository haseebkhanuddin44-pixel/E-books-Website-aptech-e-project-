<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['status'])) {
    $user_id = (int)$_POST['user_id'];
    $status = $_POST['status'];
    $allowed_statuses = ['Active', 'Suspended'];

    if (in_array($status, $allowed_statuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$status, $user_id]);
            header('Location: manage_users.php?msg=status_updated');
            exit;
        } catch (PDOException $e) {
            error_log("User Status Update Failed: " . $e->getMessage());
            die("Error updating user status.");
        }
    }
}
header('Location: manage_users.php');
exit;
