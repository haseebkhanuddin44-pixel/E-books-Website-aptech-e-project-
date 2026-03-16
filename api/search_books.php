<?php
require_once '../config.php';

header('Content-Type: application/json');

$query = filter_input(INPUT_GET, 'query', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';
$category = filter_input(INPUT_GET, 'category', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';
$author = filter_input(INPUT_GET, 'author', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';

$sql = "SELECT id, title, author, category, brief_description, cover_image, price, type FROM books WHERE 1=1";
$params = [];

if ($query) {
    $sql .= " AND (title LIKE ? OR brief_description LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
}
if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($author) {
    $sql .= " AND author LIKE ?";
    $params[] = "%$author%";
}

$sql .= " ORDER BY title ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $results]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
