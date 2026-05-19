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
if (empty($input['email']) || empty($input['password'])) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'message' => 'Email and password required'));
    exit();
}

$email = $conn->real_escape_string($input['email']);
$password = $input['password'];

// Query user
$query = "SELECT id, password, first_name, user_type FROM users WHERE email = '$email' AND is_active = 1";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(array('success' => false, 'message' => 'Invalid credentials'));
    exit();
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(array('success' => false, 'message' => 'Invalid credentials'));
    exit();
}

// Set session
$_SESSION['user_id'] = $user['id'];
$_SESSION['email'] = $email;
$_SESSION['first_name'] = $user['first_name'];
$_SESSION['user_type'] = $user['user_type'];

http_response_code(200);
echo json_encode(array(
    'success' => true,
    'message' => 'Login successful',
    'user_id' => $user['id'],
    'user_type' => $user['user_type']
));

$conn->close();
?>