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
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$offset = ($page - 1) * $limit;

$query = "SELECT id, order_number, total_amount, status, payment_status, created_at 
          FROM orders 
          WHERE user_id = $user_id 
          ORDER BY created_at DESC 
          LIMIT $limit OFFSET $offset";

$result = $conn->query($query);
$orders = array();

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Get total count
$count_query = "SELECT COUNT(*) as total FROM orders WHERE user_id = $user_id";
$count_result = $conn->query($count_query);
$count_row = $count_result->fetch_assoc();

http_response_code(200);
echo json_encode(array(
    'success' => true,
    'orders' => $orders,
    'pagination' => array(
        'current_page' => $page,
        'total_items' => $count_row['total'],
        'total_pages' => ceil($count_row['total'] / $limit)
    )
));

$conn->close();
?>