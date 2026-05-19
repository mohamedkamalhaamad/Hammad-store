<?php
include '../../config/config.php';
$conn = include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'message' => 'Method not allowed'));
    exit();
}

if (empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Product ID required'));
    exit();
}

$product_id = intval($_GET['id']);

$query = "SELECT * FROM products WHERE id = $product_id AND is_active = 1";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(array('success' => false, 'message' => 'Product not found'));
    exit();
}

$product = $result->fetch_assoc();

// Get reviews
$reviews_query = "SELECT r.id, r.rating, r.comment, r.created_at, u.first_name 
                  FROM reviews r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id = $product_id 
                  ORDER BY r.created_at DESC";

$reviews_result = $conn->query($reviews_query);
$reviews = array();
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}

http_response_code(200);
echo json_encode(array(
    'success' => true,
    'product' => $product,
    'reviews' => $reviews
));

$conn->close();
?>