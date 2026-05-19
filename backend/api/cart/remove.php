<?php
include '../../config/config.php';
$conn = include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] != 'DELETE') {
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

if (empty($input['cart_id'])) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Cart ID required'));
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($input['cart_id']);

$delete_query = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";

if ($conn->query($delete_query)) {
    http_response_code(200);
    echo json_encode(array('success' => true, 'message' => 'Item removed from cart'));
} else {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => $conn->error));
}

$conn->close();
?>