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

if (empty($input['product_id']) || empty($input['quantity'])) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Product ID and quantity required'));
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($input['product_id']);
$quantity = intval($input['quantity']);

// Check if already in cart
$check_query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
$check_result = $conn->query($check_query);

if ($check_result->num_rows > 0) {
    // Update quantity
    $cart_item = $check_result->fetch_assoc();
    $new_quantity = $cart_item['quantity'] + $quantity;
    $update_query = "UPDATE cart SET quantity = $new_quantity WHERE user_id = $user_id AND product_id = $product_id";
    
    if ($conn->query($update_query)) {
        http_response_code(200);
        echo json_encode(array('success' => true, 'message' => 'Cart updated'));
    } else {
        http_response_code(500);
        echo json_encode(array('success' => false, 'message' => $conn->error));
    }
} else {
    // Add to cart
    $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
    
    if ($conn->query($insert_query)) {
        http_response_code(201);
        echo json_encode(array('success' => true, 'message' => 'Added to cart', 'cart_id' => $conn->insert_id));
    } else {
        http_response_code(500);
        echo json_encode(array('success' => false, 'message' => $conn->error));
    }
}

$conn->close();
?>