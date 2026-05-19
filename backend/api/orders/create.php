<?php
include '../../config/config.php';
$conn = include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'message' => 'Method not allowed'));
    exit();
}

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('success' => false, 'message' => 'Not authenticated'));
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
if (empty($input['items']) || !is_array($input['items'])) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Invalid order items'));
    exit();
}

$user_id = $_SESSION['user_id'];
$order_number = 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999);
$shipping_address = $conn->real_escape_string($input['shipping_address'] ?? '');
$total_amount = 0;

// Calculate total
foreach ($input['items'] as $item) {
    $total_amount += $item['subtotal'];
}

$shipping_cost = floatval($input['shipping_cost'] ?? 0);
$tax_amount = floatval($input['tax_amount'] ?? 0);
$total_amount += $shipping_cost + $tax_amount;

// Create order
$order_query = "INSERT INTO orders (order_number, user_id, total_amount, shipping_address, shipping_cost, tax_amount) 
               VALUES ('$order_number', $user_id, $total_amount, '$shipping_address', $shipping_cost, $tax_amount)";

if (!$conn->query($order_query)) {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => 'Order creation failed: ' . $conn->error));
    exit();
}

$order_id = $conn->insert_id;

// Insert order items
foreach ($input['items'] as $item) {
    $product_id = intval($item['product_id']);
    $quantity = intval($item['quantity']);
    $price = floatval($item['price']);
    $subtotal = floatval($item['subtotal']);
    
    $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) 
                   VALUES ($order_id, $product_id, $quantity, $price, $subtotal)";
    
    if (!$conn->query($item_query)) {
        http_response_code(500);
        echo json_encode(array('success' => false, 'message' => 'Failed to add order item'));
        exit();
    }
    
    // Update product stock
    $update_stock = "UPDATE products SET stock_quantity = stock_quantity - $quantity WHERE id = $product_id";
    $conn->query($update_stock);
}

http_response_code(201);
echo json_encode(array(
    'success' => true,
    'message' => 'Order created successfully',
    'order_id' => $order_id,
    'order_number' => $order_number,
    'total_amount' => $total_amount
));

$conn->close();
?>