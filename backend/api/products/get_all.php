<?php
include '../../config/config.php';
$conn = include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'message' => 'Method not allowed'));
    exit();
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 12;
$offset = ($page - 1) * $limit;
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : null;

// Build query
$where = "WHERE is_active = 1";
if ($category) {
    $where .= " AND category = '$category'";
}

$query = "SELECT id, name, description, price, discount_price, category, image_url, rating 
          FROM products 
          $where 
          ORDER BY created_at DESC 
          LIMIT $limit OFFSET $offset";

$result = $conn->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => $conn->error));
    exit();
}

$products = array();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Get total count
$count_query = "SELECT COUNT(*) as total FROM products $where";
$count_result = $conn->query($count_query);
$count_row = $count_result->fetch_assoc();

http_response_code(200);
echo json_encode(array(
    'success' => true,
    'products' => $products,
    'pagination' => array(
        'current_page' => $page,
        'total_items' => $count_row['total'],
        'total_pages' => ceil($count_row['total'] / $limit)
    )
));

$conn->close();
?>