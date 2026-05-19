<?php
include '../../config/config.php';
$conn = include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'message' => 'Method not allowed'));
    exit();
}

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('success' => false, 'message' => 'Not authenticated'));
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT c.id, c.product_id, c.quantity, p.name, p.price, p.discount_price, p.image_url, 
                 (c.quantity * COALESCE(p.discount_price, p.price)) as subtotal 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = $user_id";

$result = $conn->query($query);
$cart_items = array();
$total = 0;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['subtotal'];
}

http_response_code(200);
echo json_encode(array(
    'success' => true,
    'items' => $cart_items,
    'total' => $total,
    'item_count' => count($cart_items)
));

$conn->close();
?>