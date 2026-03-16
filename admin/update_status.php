<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $allowed_statuses = ['Pending', 'Confirmed', 'Paid', 'Shipped', 'Delivered'];

    if (in_array($status, $allowed_statuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $order_id]);
            header('Location: manage_orders.php?msg=status_updated');
            exit;
        } catch (PDOException $e) {
            error_log("Order Status Update Failed: " . $e->getMessage());
            die("Error updating order status.");
        }
    }
}
header('Location: manage_orders.php');
exit;
?>
// Logic for email triggers could be added here
    // sendStatusUpdateEmail($order_id, $status);
