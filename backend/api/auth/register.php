<?php
include '../../config/config.php';
$conn = include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'message' => 'Method not allowed'));
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($input['first_name']) || empty($input['email']) || empty($input['password'])) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Missing required fields'));
    exit();
}

$first_name = $conn->real_escape_string($input['first_name']);
$last_name = $conn->real_escape_string($input['last_name'] ?? '');
$email = $conn->real_escape_string($input['email']);
$password = password_hash($input['password'], PASSWORD_BCRYPT);
$phone = $conn->real_escape_string($input['phone'] ?? '');
user_type = 'customer';

// Check if email already exists
$check_query = "SELECT id FROM users WHERE email = '$email'";
$check_result = $conn->query($check_query);

if ($check_result->num_rows > 0) {
    http_response_code(409);
    echo json_encode(array('success' => false, 'message' => 'Email already registered'));
    exit();
}

// Insert new user
$insert_query = "INSERT INTO users (first_name, last_name, email, password, phone, user_type) 
                 VALUES ('$first_name', '$last_name', '$email', '$password', '$phone', 'customer')";

if ($conn->query($insert_query) === TRUE) {
    $user_id = $conn->insert_id;
    $_SESSION['user_id'] = $user_id;
    $_SESSION['email'] = $email;
    $_SESSION['user_type'] = 'customer';
    
    http_response_code(201);
    echo json_encode(array(
        'success' => true,
        'message' => 'Registration successful',
        'user_id' => $user_id
    ));
} else {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => 'Registration failed: ' . $conn->error));
}

$conn->close();
?>