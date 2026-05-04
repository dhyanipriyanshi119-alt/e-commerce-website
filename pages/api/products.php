<?php
/**
 * API: Products - JSON endpoint for React frontend
 * Mirrors index.php DB query exactly (no business logic changes)
 */

include '../config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

$conn = getDBConnection();
$sql = "SELECT id, name, description, price, image, category, stock FROM products";

if ($category !== 'all') {
    $sql .= " WHERE category = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
} else {
    $sql .= " ORDER BY category, name";
    $stmt = $conn->prepare($sql);
}

if (isset($limit)) {
    $sql .= " LIMIT ?";
    if ($category !== 'all') {
        $stmt->bind_param("si", $category, $limit);
    } else {
        $stmt->bind_param("i", $limit);
    }
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode([
    'success' => true,
    'count' => count($products),
    'data' => $products
]);
?>

