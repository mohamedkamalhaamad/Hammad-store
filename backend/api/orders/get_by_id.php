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
    echo json_encode(array('success' => false, 'message' => 'Order ID required'));
    exit();
}

$order_id = intval($_GET['id']);

$query = "SELECT * FROM orders WHERE id = $order_id";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(array('success' => false, 'message' => 'Order not found'));
    exit();
}

$order = $result->fetch_assoc();

// Get order items
$items_query = "SELECT oi.id, oi.product_id, oi.quantity, oi.price, oi.subtotal, p.name, p.image_url 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $order_id";

$items_result = $conn->query($items_query);
$items = array();
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}

http_response_code(200);
echo json_encode(array(
    'success' => true,
    'order' => $order,
    'items' => $items
));

$conn->close();
?>